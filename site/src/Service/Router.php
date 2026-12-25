<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Site\Service;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Component\Router\RouterBase;

defined('_JEXEC') or die;

class Router extends RouterBase
{
    public function preprocess($query)
    {
        // Joomla URI serialization decodes query values once. Protect reserved
        // characters so an ampersand/hash in a search remains part of the value.
        if (isset($query['search'])) {
            $query['search'] = rawurlencode((string) $query['search']);
        }

        return $query;
    }

    public function build(&$query)
    {
        if (($query['view'] ?? '') === 'catalog') {
            $item = empty($query['Itemid']) ? null : $this->menu->getItem((int) $query['Itemid']);

            // Let Joomla consume Itemid/option. Keep an explicit view when the
            // selected menu item points to another view or another component.
            if (!$item || ($item->component === 'com_jtdemomanager'
                && ($item->query['view'] ?? 'catalog') === 'catalog')) {
                unset($query['view']);
            }

            return [];
        }

        if (($query['view'] ?? '') !== 'detail' || (int) ($query['id'] ?? 0) < 1) {
            return [];
        }

        $id = (int) $query['id'];
        $alias = ApplicationHelper::stringURLSafe((string) ($query['alias'] ?? ''));
        unset($query['view'], $query['id'], $query['alias']);

        return ['demo', $id . ($alias === '' ? '' : '-' . $alias)];
    }

    public function parse(&$segments)
    {
        if (count($segments) !== 2 || $segments[0] !== 'demo'
            || !preg_match('/\A([1-9][0-9]*)(?:-.+)?\z/u', $segments[1], $matches)) {
            return [];
        }

        $segments = [];

        return ['view' => 'detail', 'id' => (int) $matches[1]];
    }
}
