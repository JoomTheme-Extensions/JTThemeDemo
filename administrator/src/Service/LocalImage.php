<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Service;

defined('_JEXEC') or die;

/** Accepts an optional raster image from Joomla's local images directory. */
final class LocalImage
{
    public static function normalize(string $value): ?string
    {
        // Joomla's media picker may append #joomlaImage metadata.
        $path = explode('#', trim($value), 2)[0];

        if ($path === '') {
            return '';
        }

        if (strlen($path) > 1024
            || !preg_match('~\Aimages/[\pL\pN_. /-]+\.(?:avif|gif|jpe?g|png|webp)\z~iu', $path)) {
            return null;
        }

        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..' || trim($segment) !== $segment) {
                return null;
            }
        }

        return $path;
    }
    /** Fail closed on deleted files and on symlinks escaping images/. No network access. */
    public static function exists(string $value): bool
    {
        $path = self::normalize($value);
        if ($path === null || $path === '' || !defined('JPATH_ROOT')) {
            return false;
        }
        $root = realpath(JPATH_ROOT . '/images');
        $file = realpath(JPATH_ROOT . '/' . $path);
        return $root !== false && $file !== false && is_file($file)
            && str_starts_with($file, $root . DIRECTORY_SEPARATOR);
    }

}
