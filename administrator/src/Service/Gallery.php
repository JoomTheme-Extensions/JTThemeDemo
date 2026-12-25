<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Service;

use Joomla\CMS\Filter\InputFilter;

defined('_JEXEC') or die;

/** Structured local media only; no remote fetching, HTML or executable paths. */
final class Gallery
{
    public static function normalize($value): ?array
    {
        if ($value === null || $value === '') {
            return [];
        }

        if (is_string($value)) {
            if (strlen($value) > 32768) {
                return null;
            }

            $value = json_decode($value, true);
        }

        if (!is_array($value) || count($value) > 8) {
            return null;
        }

        $items = [];
        $filter = InputFilter::getInstance();

        foreach ($value as $row) {
            if (!is_array($row) || !is_string($row['image'] ?? null)
                || !is_string($row['alt'] ?? '') || !is_string($row['caption'] ?? '')) {
                return null;
            }

            $image = LocalImage::normalize($row['image']);
            $alt = trim($filter->clean($row['alt'] ?? '', 'STRING'));
            $caption = trim($filter->clean($row['caption'] ?? '', 'STRING'));

            if ($image === null || mb_strlen($alt) > 255 || mb_strlen($caption) > 255) {
                return null;
            }

            if ($image !== '') {
                $items[] = ['image' => $image, 'alt' => $alt, 'caption' => $caption];
            }
        }

        $encoded = json_encode($items, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return $encoded !== false && strlen($encoded) <= 32768 ? $items : null;
    }
}
