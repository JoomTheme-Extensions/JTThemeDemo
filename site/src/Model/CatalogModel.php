<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Site\Model;

use Joomla\CMS\Factory;
use JoomTheme\Component\JtDemoManager\Site\Service\CatalogOrder;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;

defined('_JEXEC') or die;

/** Public filters never override publication or visitor access predicates. */
class CatalogModel extends ListModel
{
    private array $countsCache = [];
    protected function populateState($ordering = null, $direction = null)
    {
        $app = Factory::getApplication();
        $this->setState('list.start', max(0, $app->getInput()->getInt('limitstart', $app->getInput()->getInt('start', 0))));
        $this->setState('list.limit', min(100, max(1, $app->getInput()->getInt('limit', (int) $app->get('list_limit', 20)))));
        $sort = $app->getInput()->getCmd('sort', 'latest');
        $this->setState('filter.sort', CatalogOrder::normalize($sort));
        $this->setState('filter.category_id', max(-1, $app->getInput()->getInt('category_id', 0)));
        $this->setState('filter.search', mb_substr(trim($app->getInput()->getString('search', '')), 0, 200));
    }

    protected function getStoreId($id = '')
    {
        return parent::getStoreId($id . ':' . implode(',', $this->getCurrentUser()->getAuthorisedViewLevels())
            . ':' . $this->getState('filter.sort') . ':' . $this->getState('filter.category_id') . ':' . $this->getState('filter.search'));
    }

    /** Include the category itself and every ancestor except Joomla's global root. */
    private function visibleCategoryQuery()
    {
        $db = $this->getDatabase();
        $levels = array_map('intval', $this->getCurrentUser()->getAuthorisedViewLevels());
        $levels = $levels ?: [0];
        $extension = 'com_jtdemomanager';
        $blocked = $db->createQuery()->select('1')->from($db->quoteName('#__categories', 'p'))
            ->where($db->quoteName('p.lft') . ' <= ' . $db->quoteName('c.lft'))
            ->where($db->quoteName('p.rgt') . ' >= ' . $db->quoteName('c.rgt'))
            ->where($db->quoteName('p.id') . ' > 1')
            ->where('(' . $db->quoteName('p.published') . ' <> 1 OR '
                . $db->quoteName('p.access') . ' NOT IN (' . implode(',', $levels) . ') OR '
                . $db->quoteName('p.extension') . ' <> ' . $db->quote($extension) . ')');

        return $db->createQuery()->select($db->quoteName(['c.id', 'c.title', 'c.lft', 'c.rgt', 'c.level']))
            ->from($db->quoteName('#__categories', 'c'))
            ->where($db->quoteName('c.extension') . ' = ' . $db->quote($extension))
            ->where($db->quoteName('c.id') . ' > 1')
            ->where('NOT EXISTS (' . $blocked . ')');
    }

    /** The selector uses exactly the same visibility policy as catalog records. */
    public function getCategories(): array
    {
        $db = $this->getDatabase();

        $categories = $db->setQuery($this->visibleCategoryQuery()->order($db->quoteName('c.lft') . ' ASC'))->loadObjectList();
        $counts = $this->getCategoryCounts();
        $ancestors = [];

        foreach ($categories as $category) {
            $category->count = (int) ($counts[(int) $category->id] ?? 0);

            while ($ancestors && (int) end($ancestors)->rgt < (int) $category->lft) {
                array_pop($ancestors);
            }

            foreach ($ancestors as $ancestor) {
                $ancestor->count += $category->count;
            }

            $ancestors[] = $category;
        }

        return $categories;
    }

    protected function getVisibleQuery()
    {
        $db = $this->getDatabase();
        $visible = $this->visibleCategoryQuery()->clear('select')->select($db->quoteName('c.id'));
        $query = $db->createQuery()
            ->select($db->quoteName(['a.id', 'a.alias', 'a.title', 'a.description', 'a.demo_url', 'a.price_badge', 'a.thumbnail', 'a.gallery', 'a.preview_image', 'a.catid', 'a.ordering', 'a.details_url', 'a.buy_url', 'a.created', 'a.hits', 'a.preview_mode', 'a.sandbox_profile']))
            ->from($db->quoteName('#__jtdemomanager_demos', 'a'))
            ->where($db->quoteName('a.published') . ' = 1')
            ->whereIn($db->quoteName('a.access'), $this->getCurrentUser()->getAuthorisedViewLevels() ?: [0])
            ->where('(' . $db->quoteName('a.catid') . ' = 0 OR ' . $db->quoteName('a.catid') . ' IN (' . $visible . '))');

        return $query;
    }

    protected function getSearchQuery()
    {
        $db = $this->getDatabase();
        $query = $this->getVisibleQuery();
        $search = trim((string) $this->getState('filter.search', ''));

        if ($search !== '') {
            $search = '%' . strtr(mb_strtolower($search), ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $query->where('LOWER(' . $db->quoteName('a.title') . ") LIKE :search ESCAPE '!'")->bind(':search', $search);
        }

        return $query;
    }

    /** Counts include the search but ignore category selection and pagination. */
    public function getCategoryCounts(): array
    {
        $key = serialize([$this->getCurrentUser()->getAuthorisedViewLevels(), $this->getState('filter.search', '')]);

        if (!isset($this->countsCache[$key])) {
            $db = $this->getDatabase();
            $query = $this->getSearchQuery()->clear('select')
                ->select($db->quoteName('a.catid'))->select('COUNT(*) AS ' . $db->quoteName('total'))
                ->group($db->quoteName('a.catid'));
            $this->countsCache[$key] = array_map('intval', $db->setQuery($query)->loadAssocList('catid', 'total'));
        }

        return $this->countsCache[$key];
    }

    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $this->getSearchQuery();
        $categoryId = (int) $this->getState('filter.category_id', 0);

        if ($categoryId === -1) {
            $query->where($db->quoteName('a.catid') . ' = 0');
        } elseif ($categoryId > 0) {
            // Filtering a parent includes its descendants. Invalid/private IDs cannot reveal records.
            $descendants = $db->createQuery()->select($db->quoteName('child.id'))
                ->from($db->quoteName('#__categories', 'child'))
                ->innerJoin($db->quoteName('#__categories', 'selected') . ' ON '
                    . $db->quoteName('child.lft') . ' >= ' . $db->quoteName('selected.lft') . ' AND '
                    . $db->quoteName('child.rgt') . ' <= ' . $db->quoteName('selected.rgt'))
                ->where($db->quoteName('selected.id') . ' = :category')
                ->where($db->quoteName('selected.extension') . ' = ' . $db->quote('com_jtdemomanager'));
            $query->where($db->quoteName('a.catid') . ' IN (' . $descendants . ')')
                ->bind(':category', $categoryId, ParameterType::INTEGER);
        }

        foreach (CatalogOrder::fields($this->getState('filter.sort', 'latest')) as $field => $direction) {
            $query->order($db->quoteName('a.' . $field) . ' ' . $direction);
        }

        return $query;
    }
}
