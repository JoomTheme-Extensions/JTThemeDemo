<?php
/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace JoomTheme\Component\JtDemoManager\Site\Service;

defined('_JEXEC') or die;

final class CatalogOrder
{
    public const MODES = ['latest', 'popular', 'manual'];

    public static function normalize(string $mode): string
    {
        return in_array($mode, self::MODES, true) ? $mode : 'latest';
    }

    /** Keep list pagination and adjacent demo navigation in the same deterministic order. */
    public static function fields(string $mode): array
    {
        return match ($mode) {
            'manual' => ['ordering' => 'ASC', 'id' => 'ASC'],
            'popular' => ['hits' => 'DESC', 'created' => 'DESC', 'id' => 'DESC'],
            default => ['created' => 'DESC', 'id' => 'DESC'],
        };
    }
}
