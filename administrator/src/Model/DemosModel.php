<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Model;

use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;

defined('_JEXEC') or die;

class DemosModel extends ListModel
{
    public function __construct($config = [], ?MVCFactoryInterface $factory = null)
    {
        $config['filter_fields'] = ['id', 'a.id', 'title', 'a.title', 'published', 'a.published', 'ordering', 'a.ordering', 'category_id'];
        parent::__construct($config, $factory);
    }

    protected function populateState($ordering = 'a.ordering', $direction = 'asc')
    {
        parent::populateState($ordering, $direction);
    }

    protected function getStoreId($id = '')
    {
        return parent::getStoreId($id . ':' . $this->getState('filter.search') . ':' . $this->getState('filter.published') . ':' . $this->getState('filter.category_id'));
    }

    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $db->createQuery()->select('a.*')->select($db->quoteName('c.title', 'category_title'))
            ->from($db->quoteName('#__jtdemomanager_demos', 'a'))
            ->leftJoin($db->quoteName('#__categories', 'c') . ' ON ' . $db->quoteName('c.id') . ' = ' . $db->quoteName('a.catid'));
        $categoryId = (int) $this->getState('filter.category_id', 0);

        if ($categoryId > 0 || $categoryId === -1) {
            $catid = $categoryId === -1 ? 0 : $categoryId;
            $query->where($db->quoteName('a.catid') . ' = :category')->bind(':category', $catid, ParameterType::INTEGER);
        }
        $published = (string) $this->getState('filter.published', '');

        if (in_array($published, ['-2', '0', '1'], true)) {
            $state = (int) $published;
            $query->where($db->quoteName('a.published') . ' = :published')->bind(':published', $state, ParameterType::INTEGER);
        } else {
            $query->whereIn($db->quoteName('a.published'), [0, 1]);
        }

        $search = trim((string) $this->getState('filter.search'));

        if ($search !== '') {
            $search = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $query->where($db->quoteName('a.title') . " LIKE :search ESCAPE '!' ")->bind(':search', $search);
        }

        $order = $this->getState('list.ordering', 'a.ordering');
        $order = in_array($order, ['a.id', 'a.title', 'a.published', 'a.ordering'], true) ? $order : 'a.ordering';
        $direction = strtolower((string) $this->getState('list.direction')) === 'desc' ? 'DESC' : 'ASC';

        return $query->order($db->quoteName($order) . ' ' . $direction)->order($db->quoteName('a.id') . ' ASC');
    }
}
