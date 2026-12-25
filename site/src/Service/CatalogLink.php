<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Site\Service;

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Pagination\Pagination;

defined('_JEXEC') or die;

/** Rebuild only known catalog parameters; never accept a return URL from input. */
final class CatalogLink
{
    public static function build(?int $demoId = null, ?int $categoryId = null, bool $detail = false, string $alias = ''): string
    {
        $params = self::parameters();
        $params['view'] = $demoId === null ? 'catalog' : ($detail ? 'detail' : 'preview');

        if ($categoryId !== null) {
            $params['category_id'] = max(-1, $categoryId);
            $params['limitstart'] = 0;
        }

        if ($demoId !== null) {
            $params['id'] = $demoId;
            if ($detail) {
                $params['alias'] = $alias;
            } else {
                $params['tmpl'] = 'component';
            }
        }

        return self::route($params);
    }

    /** POST action contains routing context only, never stale filter values. */
    public static function filterAction(): string
    {
        return self::route(self::context() + ['task' => 'display.filter']);
    }

    /** The result is a bookmarkable GET URL; changed filters start on page one. */
    public static function filtered(): string
    {
        $params = self::parameters();
        $params['limitstart'] = 0;

        return self::route($params, false);
    }

    /** Only collapse sorting when every result fits on the same page. */
    public static function canonical(int $start, int $limit, int $total): string
    {
        $params = self::parameters();
        $params['limitstart'] = max(0, $start);
        $params['limit'] = $limit;

        if ($start === 0 && $total <= $limit) {
            $params['sort'] = 'latest';
        }

        return self::route($params, true, true);
    }

    /** Joomla pagination only retains registered filter parameters. */
    public static function configurePagination(Pagination $pagination): void
    {
        $params = self::parameters();
        unset($params['limitstart']);
        $normalized = self::normalized($params);

        foreach (array_keys($params) as $name) {
            $pagination->setAdditionalUrlParam($name, $normalized[$name] ?? null);
        }

        $pagination->hideEmptyLimitstart = true;
    }

    private static function context(): array
    {
        $app = Factory::getApplication();
        $input = $app->getInput();
        $menu = $app->getMenu()->getActive();
        $activeId = $menu && $menu->component === 'com_jtdemomanager' ? (int) $menu->id : 0;
        $params = [
            'option' => 'com_jtdemomanager',
            'view' => 'catalog',
            'Itemid' => max(0, $input->getInt('Itemid', $activeId)),
        ];
        $language = $input->getCmd('lang', '');

        if ($language !== '') {
            $params['lang'] = $language;
        }

        return $params;
    }

    private static function parameters(): array
    {
        $app = Factory::getApplication();
        $input = $app->getInput();

        return self::context() + [
            'category_id' => max(-1, $input->getInt('category_id', 0)),
            'sort' => CatalogOrder::normalize($input->getCmd('sort', 'latest')),
            'search' => mb_substr(trim($input->getString('search', '')), 0, 200),
            'limit' => min(100, max(1, $input->getInt('limit', (int) $app->get('list_limit', 20)))),
            'limitstart' => max(0, $input->getInt('limitstart', $input->getInt('start', 0))),
        ];
    }

    private static function normalized(array $params): array
    {
        $defaultLimit = min(100, max(1, (int) Factory::getApplication()->get('list_limit', 20)));

        foreach (['Itemid' => 0, 'category_id' => 0, 'sort' => 'latest', 'search' => '', 'limit' => $defaultLimit, 'limitstart' => 0, 'alias' => ''] as $name => $default) {
            if (array_key_exists($name, $params) && $params[$name] === $default) {
                unset($params[$name]);
            }
        }

        return $params;
    }

    private static function route(array $params, bool $xhtml = true, bool $absolute = false): string
    {
        return Route::_('index.php?' . http_build_query(self::normalized($params), '', '&', PHP_QUERY_RFC3986), $xhtml, Route::TLS_IGNORE, $absolute);
    }
}
