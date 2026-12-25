<?php
/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace JoomTheme\Component\JtDemoManager\Site\Service;

defined('_JEXEC') or die;

use JoomTheme\Component\JtDemoManager\Administrator\Service\LocalImage;

/** Static screenshot selection; no external fetching, URL probing or image proxy. */
final class PreviewImage
{
    public static function resolve(object $item, bool $cover = false): ?string
    {
        $fields = $cover ? ['thumbnail', 'preview_image'] : ['preview_image', 'thumbnail'];
        foreach ($fields as $field) {
            $path = LocalImage::normalize((string) ($item->$field ?? ''));
            if ($path !== null && $path !== '' && LocalImage::exists($path)) {
                return $path;
            }
        }

        foreach (\JoomTheme\Component\JtDemoManager\Administrator\Service\Gallery::normalize($item->gallery ?? null) ?? [] as $row) {
            if (LocalImage::exists($row['image'])) {
                return $row['image'];
            }
        }

        return null;
    }
}
