<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Site\View\Catalog;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\Registry\Registry;
use JoomTheme\Component\JtDemoManager\Site\Service\CatalogLink;

defined('_JEXEC') or die;

/** Published catalog, with menu parameters and template overrides. */
class HtmlView extends BaseHtmlView
{
    protected Registry $params;
    public $items;
    public $pagination;
    public $categories;
    public $categoryId;
    public $search;
    public $categoryCounts;
    public $columns;
    public $sort;

    public function display($tpl = null): void
    {
        $model = $this->getModel();
        $this->items = $model->getItems();
        $this->pagination = $model->getPagination();
        CatalogLink::configurePagination($this->pagination);
        $this->categoryCounts = $model->getCategoryCounts();
        $this->categories = $model->getCategories();
        $this->categoryId = (int) $model->getState('filter.category_id', 0);
        $this->sort = (string) $model->getState('filter.sort', 'latest');
        $this->search = (string) $model->getState('filter.search', '');
        $this->getDocument()->getWebAssetManager()
            ->registerAndUseStyle('com_jtdemomanager.catalog', 'com_jtdemomanager/catalog.css', ['version' => 'auto'])
            ->registerAndUseScript('com_jtdemomanager.catalog', 'com_jtdemomanager/catalog.js', ['version' => 'auto'], ['type' => 'module']);

        if ($this->items === false) {
            throw new \RuntimeException(Text::_('COM_JTDEMOMANAGER_CATALOG_ERROR'), 500);
        }

        // Clone before merging so shared component parameters stay unchanged.
        $this->params = clone ComponentHelper::getParams('com_jtdemomanager');
        $globalColumns = (int) $this->params->get('catalog_columns', 3);
        $globalColumns = in_array($globalColumns, [1, 2, 3, 4], true) ? $globalColumns : 3;
        $menu = Factory::getApplication()->getMenu()->getActive();

        if ($menu && $menu->component === 'com_jtdemomanager') {
            $this->params->merge($menu->getParams());
        }

        $columns = (int) $this->params->get('catalog_columns', $globalColumns);
        $this->columns = in_array($columns, [1, 2, 3, 4], true) ? $columns : $globalColumns;

        $title = $this->params->get('page_title', Text::_('COM_JTDEMOMANAGER_CATALOG_TITLE'));
        $this->setDocumentTitle($title);

        // Respect a canonical already supplied by the site/SEO integration.
        $hasCanonical = false;
        foreach ($this->getDocument()->getHeadData()['links'] ?? [] as $link) {
            if (strtolower($link['relation'] ?? '') === 'canonical') {
                $hasCanonical = true;
                break;
            }
        }
        if (!$hasCanonical) {
            $this->getDocument()->addHeadLink(CatalogLink::canonical(
                (int) $this->pagination->limitstart,
                (int) $this->pagination->limit,
                (int) $this->pagination->total
            ), 'canonical');
        }

        parent::display($tpl);
    }
}
