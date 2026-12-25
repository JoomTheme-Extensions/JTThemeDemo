<?php
/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace JoomTheme\Component\JtDemoManager\Administrator\Service;
defined('_JEXEC') or die;

/** Browser-enforced policies; all embedded demos keep an opaque origin after redirects. */
final class PreviewPolicy
{
    private const RESTRICTED_SANDBOX = 'allow-scripts allow-forms';
    private const STANDARD_SANDBOX = 'allow-scripts allow-forms allow-popups';

    public static function valid(string $mode, string $profile): bool
    {
        return in_array($mode, ['iframe', 'image', 'external'], true)
            && in_array($profile, ['standard', 'restricted'], true);
    }

    public static function image(object $item): bool
    {
        return ($item->preview_mode ?? 'iframe') === 'image';
    }

    public static function external(object $item): bool
    {
        return ($item->preview_mode ?? 'iframe') === 'external';
    }

    public static function sandbox(object $item): string
    {
        // Never grant allow-same-origin together with allow-scripts: an embedded
        // URL can redirect back to this site's origin AFTER the initial URL
        // check. The browser must therefore preserve an opaque origin for every
        // iframe navigation, including trusted sites and standard-mode popups.
        // Sites needing first-party cookies/storage should use external mode.
        return ($item->sandbox_profile ?? 'restricted') === 'standard'
            ? self::STANDARD_SANDBOX
            : self::RESTRICTED_SANDBOX;
    }
}
