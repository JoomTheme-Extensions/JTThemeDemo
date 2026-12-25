<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Service;

defined('_JEXEC') or die;

/** Validates links only; no network request is made to a demo URL. */
final class DemoUrl
{
    public static function normalize(string $value): ?string
    {
        $value = trim($value);

        if (strlen($value) > 2048 || preg_match('/[[:cntrl:][:space:]]/', $value) || str_contains($value, '\\')
            || !filter_var($value, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($value);

        if (!$parts || !in_array(strtolower($parts['scheme'] ?? ''), ['https', 'http'], true)
            || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        $url = strtolower($parts['scheme']) . '://' . strtolower($parts['host']);
        $url .= isset($parts['port']) ? ':' . $parts['port'] : '';
        $url .= $parts['path'] ?? '';
        $url .= isset($parts['query']) ? '?' . $parts['query'] : '';
        $url .= isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

        return $url;
    }
}
