<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\View\Demos;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoAuthorization;

defined('_JEXEC') or die;

class HtmlView extends BaseHtmlView
{
    public $items;
    public $pagination;
    public $state;
    public $filterForm;
    public $activeFilters;

    public function display($tpl = null): void
    {
        $model = $this->getModel();
        $this->items = $model->getItems();
        $this->pagination = $model->getPagination();
        $this->state = $model->getState();
        $this->filterForm = $model->getFilterForm();
        $this->activeFilters = $model->getActiveFilters();

        if ($this->items === false || !$this->filterForm) {
            throw new \RuntimeException(Text::_('COM_JTDEMOMANAGER_ERROR_LOAD_DEMOS'), 500);
        }

        $user = $this->getCurrentUser();
        $toolbar = $this->getDocument()->getToolbar();
        ToolbarHelper::title(Text::_('COM_JTDEMOMANAGER_DEMOS'), 'desktop');

        if (DemoAuthorization::firstPermittedCategory($user, 'core.create') !== null) {
            $toolbar->addNew('demo.add');
        }

        if (DemoAuthorization::firstPermittedCategory($user, 'core.edit.state') !== null) {
            $toolbar->publish('demos.publish')->listCheck(true);
            $toolbar->unpublish('demos.unpublish')->listCheck(true);
            $toolbar->trash('demos.trash')->listCheck(true);
        }

        if ((string) $this->state->get('filter.published') === '-2' && DemoAuthorization::firstPermittedCategory($user, 'core.delete') !== null) {
            $toolbar->delete('demos.delete')->message('COM_JTDEMOMANAGER_CONFIRM_DELETE')->listCheck(true);
        }

        if ($user->authorise('core.admin', 'com_jtdemomanager') || $user->authorise('core.options', 'com_jtdemomanager')) {
            $toolbar->preferences('com_jtdemomanager');
        }

        parent::display($tpl);
    }
}
