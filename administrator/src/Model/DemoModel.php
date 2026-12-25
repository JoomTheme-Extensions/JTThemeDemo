<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\AdminModel;
use JoomTheme\Component\JtDemoManager\Administrator\Service\Gallery;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoAuthorization;

defined('_JEXEC') or die;

class DemoModel extends AdminModel
{
    protected $text_prefix = 'COM_JTDEMOMANAGER';

    public function getTable($name = 'Demo', $prefix = 'Administrator', $options = [])
    {
        return parent::getTable($name, $prefix, $options);
    }

    public function getItem($pk = null)
    {
        $item = parent::getItem($pk);

        if ($item) {
            $item->gallery = Gallery::normalize($item->gallery ?? null) ?? [];
            if (!(int) $item->id) {
                $user = $this->getCurrentUser();
                $requested = Factory::getApplication()->getInput()->getInt('catid', (int) ($item->catid ?? 0));
                $item->catid = DemoAuthorization::permits($user, 'core.create', $requested)
                    ? $requested : (DemoAuthorization::firstPermittedCategory($user, 'core.create') ?? 0);
            }
        }

        return $item;
    }

    public function getForm($data = [], $loadData = true)
    {
        $form = $this->loadForm('com_jtdemomanager.demo', 'demo', ['control' => 'jform', 'load_data' => $loadData]);

        if (!$form) {
            return false;
        }

        $stateRecord = $data ? (object) $data : ($this->getItem() ?: (object) []);
        $editId = (int) ($data['id'] ?? Factory::getApplication()->getInput()->getInt('id'));
        if ($editId > 0) {
            $stateRecord = $this->getItem($editId) ?: $stateRecord;
        }
        if (!$this->canEditState($stateRecord)) {
            foreach (['published', 'ordering', 'access'] as $field) {
                $form->setFieldAttribute($field, 'disabled', 'true');
                $form->setFieldAttribute($field, 'filter', 'unset');
            }
        }

        if (!$this->getCurrentUser()->authorise('core.admin', 'com_jtdemomanager')) {
            // Only component administrators may grant the iframe profile that also permits sandboxed popups.
            $form->setFieldAttribute('sandbox_profile', 'disabled', 'true');
            $form->setFieldAttribute('sandbox_profile', 'filter', 'unset');
        }

        return $form;
    }

    protected function loadFormData()
    {
        return Factory::getApplication()->getUserState('com_jtdemomanager.edit.demo.data', []) ?: $this->getItem();
    }

    protected function canDelete($record)
    {
        return (int) $record->published === -2
            && DemoAuthorization::permits($this->getCurrentUser(), 'core.delete', (int) ($record->catid ?? 0));
    }

    protected function canEditState($record)
    {
        return DemoAuthorization::permits($this->getCurrentUser(), 'core.edit.state', (int) ($record->catid ?? 0));
    }

    public function publish(&$pks, $value = 1)
    {
        if (!in_array($value, [-2, 0, 1, '-2', '0', '1'], true)) {
            $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_STATE_ACCESS'));

            return false;
        }

        return parent::publish($pks, (int) $value);
    }

    public function save($data)
    {
        $user = $this->getCurrentUser();
        $id = (int) ($data['id'] ?? 0);
        $record = $id ? $this->getItem($id) : null;
        $targetCategory = array_key_exists('catid', $data)
            ? (int) $data['catid'] : (int) ($record->catid ?? 0);
        $allowed = $id > 0
            ? $record && (int) ($record->id ?? 0) === $id
                && DemoAuthorization::canMove($user, $record, $targetCategory)
            : DemoAuthorization::permits($user, 'core.create', $targetCategory);

        if ($id < 0 || !$allowed) {
            $this->setError(Text::_('JLIB_APPLICATION_ERROR_SAVE_NOT_PERMITTED'));
            return false;
        }
        if (($data['sandbox_profile'] ?? null) === 'standard'
            && !$user->authorise('core.admin', 'com_jtdemomanager')
            && (!$id || ($record->sandbox_profile ?? 'restricted') !== 'standard')) {
            $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_TRUSTED_PREVIEW'));
            return false;
        }

        // Only editable domain fields may be bound; ownership/timestamps are server-controlled.
        $data = array_intersect_key($data, array_flip(['id', 'title', 'alias', 'description', 'demo_url', 'thumbnail', 'preview_image', 'published', 'access', 'ordering', 'catid', 'details_url', 'buy_url', 'gallery', 'price_badge', 'template_version', 'joomla_compat', 'php_compat', 'release_date', 'meta_title', 'meta_description', 'preview_mode', 'sandbox_profile']));
        $data['id'] = $id;

        // On a move, neither the old nor the target category may be bypassed for state changes.
        if (!$this->canEditState((object) ['catid' => $targetCategory])
            || ($id && !$this->canEditState($record))) {
            unset($data['published'], $data['ordering'], $data['access']);
        }

        if (!$id) {
            $data += ['published' => 0, 'ordering' => 0, 'access' => 1, 'catid' => 0, 'details_url' => '', 'buy_url' => '', 'preview_mode' => 'iframe', 'sandbox_profile' => 'restricted', 'preview_image' => ''];
        }

        return parent::save($data);
    }

    protected function prepareTable($table)
    {
        $user = $this->getCurrentUser();

        if (!$table->id) {
            // Let every supported driver generate the new primary key.
            $table->id = null;
            $table->created = Factory::getDate()->toSql();
            $table->created_by = (int) $user->id;

            if (!$table->ordering) {
                $table->ordering = $table->getNextOrder();
            }
        } else {
            $table->modified = Factory::getDate()->toSql();
            $table->modified_by = (int) $user->id;
        }
    }
}
