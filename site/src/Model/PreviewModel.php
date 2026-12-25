<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Site\Model;

use Joomla\CMS\Factory;
use JoomTheme\Component\JtDemoManager\Site\Service\CatalogOrder;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\Database\ParameterType;

defined('_JEXEC') or die;

/** Direct IDs always use the catalog's publication, category and visitor policy. */
class PreviewModel extends CatalogModel
{
    public function getItem($id = null)
    {
        $id = $id === null ? Factory::getApplication()->getInput()->getInt('id') : (int) $id;

        if ($id < 1) {
            return null;
        }

        $db = $this->getDatabase();
        $query = $this->getVisibleQuery()->where($db->quoteName('a.id') . ' = :id')->bind(':id', $id, ParameterType::INTEGER);

        return $db->setQuery($query)->loadObject() ?: null;
    }

    /** Navigate within the current filtered catalog, without loading the whole list. */
    public function getAdjacent(object $item, bool $previous = false)
    {
        $db = $this->getDatabase();
        $id = (int) $item->id;
        $order = CatalogOrder::fields($this->getState('filter.sort', 'latest'));
        $fields = array_keys($order);
        $query = $this->getListQuery()->clear('order');
        $branches = [];
        foreach ($fields as $index => $field) {
            $ascending = ($order[$field] === 'ASC') !== $previous;
            $direction = $ascending ? 'ASC' : 'DESC';
            $operator = $ascending ? '>' : '<';
            $conditions = [];
            for ($i = 0; $i < $index; $i++) {
                $conditions[] = $db->quoteName('a.' . $fields[$i]) . ' = ' . $db->quote($item->{$fields[$i]});
            }
            $conditions[] = $db->quoteName('a.' . $field) . ' ' . $operator . ' ' . $db->quote($item->$field);
            $branches[] = '(' . implode(' AND ', $conditions) . ')';
            $query->order($db->quoteName('a.' . $field) . ' ' . $direction);
        }
        $query->where('(' . implode(' OR ', $branches) . ')');

        return $db->setQuery($query, 0, 1)->loadObject() ?: null;
    }

    /** Session dedupe + atomic 10-second per-demo throttle; counts are approximate, not unique visitors. */
    public function recordPreview(object $item): void
    {
        $app = Factory::getApplication();
        if ($app->getInput()->getMethod() !== 'GET'
            || !(int) ComponentHelper::getParams('com_jtdemomanager')->get('count_previews', 1)) {
            return;
        }
        // Avoid ordinary crawlers increasing a human-facing popularity signal.
        $userAgent = (string) $app->getInput()->server->getString('HTTP_USER_AGENT', '');
        if ($userAgent === '' || preg_match('/bot|crawler|spider|slurp|preview|facebookexternalhit/i', $userAgent)) {
            return;
        }
        $session = $app->getSession();
        $key = 'com_jtdemomanager.preview.' . (int) $item->id;
        if ($session->get($key, false)) {
            return;
        }
        $id = (int) $item->id;
        // Optional fast path: APCu suppresses repeated UPDATE attempts on the same worker pool.
        // The SQL predicate below remains the authoritative cross-process limit.
        if (function_exists('apcu_enabled') && apcu_enabled()
            && !apcu_add('com_jtdemomanager.preview.cooldown.' . hash('sha256', JPATH_ROOT) . '.' . $id, 1, 10)) {
            $session->set($key, true);
            return;
        }
        $now = gmdate('Y-m-d H:i:s');
        $cutoff = gmdate('Y-m-d H:i:s', time() - 10);
        $db = $this->getDatabase();
        $query = $db->createQuery()->update($db->quoteName('#__jtdemomanager_demos'))
            ->set($db->quoteName('hits') . ' = ' . $db->quoteName('hits') . ' + 1')
            ->set($db->quoteName('last_hit_at') . ' = :now')
            ->where($db->quoteName('id') . ' = :id')
            ->where($db->quoteName('published') . ' = 1')
            ->where('(' . $db->quoteName('last_hit_at') . ' IS NULL OR ' . $db->quoteName('last_hit_at') . ' < :cutoff)')
            ->bind(':id', $id, ParameterType::INTEGER)
            ->bind(':now', $now)
            ->bind(':cutoff', $cutoff);
        $db->setQuery($query)->execute();
        $session->set($key, true);
    }
}
