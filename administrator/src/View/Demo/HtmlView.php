<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\View\Demo;

use Joomla\CMS\Access\Exception\NotAllowed;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoAuthorization;

defined('_JEXEC') or die;

class HtmlView extends BaseHtmlView
{
    public $form;
    public $item;

    public function display($tpl = null): void
    {
        $model = $this->getModel();
        $this->item = $model->getItem();
        $this->form = $model->getForm();

        if (!$this->item || !$this->form) {
            throw new \RuntimeException(Text::_('COM_JTDEMOMANAGER_ERROR_LOAD_DEMO'), 500);
        }

        $user = $this->getCurrentUser();
        $isNew = !(int) $this->item->id;
        $canSave = $isNew
            ? DemoAuthorization::permits($user, 'core.create', (int) ($this->item->catid ?? 0))
            : DemoAuthorization::canEdit($user, $this->item);

        if (!$canSave) {
            throw new NotAllowed(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        Factory::getApplication()->getInput()->set('hidemainmenu', true);
        $toolbar = $this->getDocument()->getToolbar();
        ToolbarHelper::title(Text::_($isNew ? 'COM_JTDEMOMANAGER_DEMO_NEW' : 'COM_JTDEMOMANAGER_DEMO_EDIT'), 'desktop');
        $toolbar->apply('demo.apply');
        $toolbar->save('demo.save');

        if (DemoAuthorization::firstPermittedCategory($user, 'core.create') !== null) {
            $toolbar->save2new('demo.save2new');
        }

        $toolbar->cancel('demo.cancel', $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE');
        parent::display($tpl);
    }
}
