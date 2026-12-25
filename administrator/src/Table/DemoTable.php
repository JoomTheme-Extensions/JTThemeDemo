<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Table;

use JoomTheme\Component\JtDemoManager\Administrator\Service\PreviewPolicy;
use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Filter\InputFilter;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Event\DispatcherInterface;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoUrl;
use JoomTheme\Component\JtDemoManager\Administrator\Service\LocalImage;
use JoomTheme\Component\JtDemoManager\Administrator\Service\Gallery;

defined('_JEXEC') or die;

/** Category ACL applies to records; item assets are not created. */
class DemoTable extends Table
{
    protected $_supportNullValue = true;

    public function __construct(DatabaseInterface $db, ?DispatcherInterface $dispatcher = null)
    {
        parent::__construct('#__jtdemomanager_demos', 'id', $db, $dispatcher);
    }

    public function check()
    {
        if (!in_array($this->price_badge ?? '', ['free', 'premium'], true)) {
            $this->price_badge = 'none';
        }
        $this->preview_mode = $this->preview_mode ?? 'iframe';
        $this->sandbox_profile = $this->sandbox_profile ?? 'restricted';
        if (!is_string($this->preview_mode) || !is_string($this->sandbox_profile)
            || !PreviewPolicy::valid($this->preview_mode, $this->sandbox_profile)) {
            $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_PREVIEW_POLICY'));
            return false;
        }
        $filter = InputFilter::getInstance();
        $this->title = trim($filter->clean((string) $this->title, 'STRING'));
        $this->description = $filter->clean((string) $this->description, 'STRING');
        // At most 40 KB in utf8mb4, safely within MySQL TEXT's byte limit.
        if (mb_strlen($this->description) > 10000 || strlen($this->description) > 40000) {
            $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_DESCRIPTION_LENGTH'));
            return false;
        }
        $this->alias = ApplicationHelper::stringURLSafe(trim((string) $this->alias) ?: $this->title);
        $url = DemoUrl::normalize((string) $this->demo_url);
        $image = LocalImage::normalize((string) $this->thumbnail);
        $previewImage = LocalImage::normalize((string) ($this->preview_image ?? ''));

        if ($this->title === '' || mb_strlen($this->title) > 255 || $this->alias === '' || strlen($this->alias) > 255) {
            $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_TITLE_ALIAS'));

            return false;
        }

        if ($url === null || $image === null || $previewImage === null) {
            $this->setError(Text::_($url === null ? 'COM_JTDEMOMANAGER_ERROR_DEMO_URL'
                : ($previewImage === null ? 'COM_JTDEMOMANAGER_ERROR_PREVIEW_IMAGE' : 'COM_JTDEMOMANAGER_ERROR_THUMBNAIL')));

            return false;
        }

        // Image mode must be usable at save-time. Never fetch remote screenshots.
        if ($this->preview_mode === 'image'
            && !LocalImage::exists($previewImage ?: $image)) {
            // When the dedicated screenshot was deleted, a valid cover can still act as fallback.
            if (!$image || !LocalImage::exists($image)) {
                $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_PREVIEW_IMAGE_REQUIRED'));
                return false;
            }
        }

        foreach (['details_url', 'buy_url'] as $field) {
            $value = trim((string) $this->$field);
            $normalized = $value === '' ? '' : DemoUrl::normalize($value);

            if ($normalized === null) {
                $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_DEMO_URL'));

                return false;
            }

            $this->$field = $normalized;
        }

        $gallery = Gallery::normalize($this->gallery);

        if ($gallery === null) {
            $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_GALLERY'));

            return false;
        }

        $this->gallery = json_encode($gallery, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        foreach (['template_version' => 64, 'joomla_compat' => 255, 'php_compat' => 255, 'meta_title' => 255, 'meta_description' => 500] as $field => $length) {
            if (!is_scalar($this->$field) && $this->$field !== null) {
                $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_DETAIL_FIELDS'));

                return false;
            }

            $this->$field = trim($filter->clean((string) $this->$field, 'STRING'));

            if (mb_strlen($this->$field) > $length) {
                $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_DETAIL_FIELDS'));

                return false;
            }
        }

        $date = trim((string) $this->release_date);

        if ($date !== '' && (!preg_match('/\A([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})\z/', $date, $parts)
            || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]))) {
            $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_DETAIL_FIELDS'));

            return false;
        }

        $this->release_date = $date === '' ? null : $date;
        $this->demo_url = $url;
        $this->thumbnail = $image;
        $this->preview_image = $previewImage;
        $this->published = (int) $this->published;
        $this->access = (int) $this->access;
        $this->ordering = max(0, (int) $this->ordering);

        if (!in_array($this->published, [-2, 0, 1], true) || $this->access < 1) {
            $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_STATE_ACCESS'));

            return false;
        }

        $db = $this->getDatabase();
        $this->catid = (int) $this->catid;

        if ($this->catid < 0) {
            $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_CATEGORY'));

            return false;
        }

        if ($this->catid) {
            $categoryId = $this->catid;
            $extension = 'com_jtdemomanager';
            $category = $db->createQuery()->select($db->quoteName('id'))->from($db->quoteName('#__categories'))
                ->where($db->quoteName('id') . ' = :category')
                ->where($db->quoteName('extension') . ' = :extension')
                ->where($db->quoteName('published') . ' <> -2')
                ->bind(':category', $categoryId, ParameterType::INTEGER)->bind(':extension', $extension);

            if (!$db->setQuery($category)->loadResult()) {
                $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_CATEGORY'));

                return false;
            }
        }

        $id = (int) $this->id;
        $alias = $this->alias;
        $query = $db->createQuery()->select($db->quoteName('id'))->from($db->quoteName('#__jtdemomanager_demos'))
            ->where($db->quoteName('alias') . ' = :alias')->where($db->quoteName('id') . ' <> :id')
            ->bind(':alias', $alias)->bind(':id', $id, ParameterType::INTEGER);

        if ($db->setQuery($query)->loadResult()) {
            $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_ALIAS_EXISTS'));

            return false;
        }

        $access = $this->access;
        $query = $db->createQuery()->select($db->quoteName('id'))->from($db->quoteName('#__viewlevels'))
            ->where($db->quoteName('id') . ' = :access')->bind(':access', $access, ParameterType::INTEGER);

        if (!$db->setQuery($query)->loadResult()) {
            $this->setError(Text::_('COM_JTDEMOMANAGER_ERROR_STATE_ACCESS'));

            return false;
        }

        return parent::check();
    }
}
