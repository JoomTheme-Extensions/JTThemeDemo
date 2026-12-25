<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\View\Dashboard;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

defined('_JEXEC') or die;

/** Renders inside Atum using Joomla's standard toolbar and layout overrides. */
class HtmlView extends BaseHtmlView
{
    public array $statistics = [];
    public array $recent = [];
    public array $popular = [];
    public int $missingImages = 0;
    public ?array $mediaHealth = null;

    public function display($tpl = null): void
    {
        $model = $this->getModel();
        $this->statistics = $model->getStatistics();
        $this->recent = $model->getRecent();
        $this->popular = $model->getPopular();
        $this->missingImages = $model->getMissingImageCount();
        // A GET request is read-only. Health scanning is explicitly requested, never automatic.
        if (\Joomla\CMS\Factory::getApplication()->getInput()->getInt('health', 0) === 1
            && $this->getCurrentUser()->authorise('core.manage', 'com_jtdemomanager')) {
            $this->mediaHealth = $model->getMediaHealth();
        }
        $toolbar = $this->getDocument()->getToolbar();
        ToolbarHelper::title(Text::_('COM_JTDEMOMANAGER_DASHBOARD_TITLE'), 'desktop');

        $user = $this->getCurrentUser();

        if ($user->authorise('core.admin', 'com_jtdemomanager')
            || $user->authorise('core.options', 'com_jtdemomanager')) {
            $toolbar->preferences('com_jtdemomanager');
        }

        parent::display($tpl);
    }
}
