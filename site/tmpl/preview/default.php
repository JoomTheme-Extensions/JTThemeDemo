<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoUrl;
use JoomTheme\Component\JtDemoManager\Site\Service\CatalogLink;
use JoomTheme\Component\JtDemoManager\Administrator\Service\PreviewPolicy;
use Joomla\CMS\Uri\Uri;

$icon = static function (string $name): string {
    $paths = [
        'desktop' => 'M2 4h20v13H2z M12 17v4 M8 21h8',
        'tablet' => 'M4 2h16v20H4z M11 19h2',
        'mobile' => 'M6 2h12v20H6z M11 19h2',
        'rotate' => 'M3 10a9 9 0 0 1 16-4l2 3 M21 4v5h-5 M21 14a9 9 0 0 1-16 4l-2-3 M3 20v-5h5',
        'full' => 'M3 9V3h6 M15 3h6v6 M21 15v6h-6 M9 21H3v-6',
        'hide' => 'M5 15l7-7 7 7', 'show' => 'M5 9l7 7 7-7',
        'close' => 'M5 5l14 14 M19 5L5 19',
        'buy' => 'M4 7h16l1 14H3z M8 9V6a4 4 0 0 1 8 0v3',
        'info' => 'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0 M12 11v5 M12 7.5v.1',
        'open' => 'M14 3h7v7 M21 3L10 14 M10 4H4v16h16v-6',
    ];
    return '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="' . $paths[$name] . '"/></svg>';
};
$tool = function (string $action, string $key) use ($icon): string {
    $label = $this->escape(Text::_($key));
    return '<button type="button" hidden class="jt-preview__button jt-tool" data-jt-' . $action
        . ' title="' . $label . '" aria-label="' . $label . '">' . $icon($action) . '</button>';
};
$return = CatalogLink::build() . '#jt-demo-' . (int) $this->item->id;
$externalDetails = DemoUrl::normalize((string) $this->item->details_url);
$details = $externalDetails ?: CatalogLink::build((int) $this->item->id, null, true, (string) $this->item->alias);
$buy = DemoUrl::normalize((string) $this->item->buy_url);
?>
<section class="jt-preview" aria-label="<?php echo $this->escape(Text::_($this->startStatic ? 'COM_JTDEMOMANAGER_SCREENSHOT_PREVIEW' : 'COM_JTDEMOMANAGER_LIVE_PREVIEW')); ?>" data-jt-preview>
    <?php echo $tool('show', 'COM_JTDEMOMANAGER_SHOW'); ?>
    <header class="jt-preview__toolbar">
        <nav class="jt-preview__navigation" aria-label="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_DEMO_NAVIGATION')); ?>">
            <?php foreach ([['item' => $this->previous, 'label' => 'COM_JTDEMOMANAGER_PREVIOUS_DEMO', 'points' => '15 6 9 12 15 18'], ['item' => $this->next, 'label' => 'COM_JTDEMOMANAGER_NEXT_DEMO', 'points' => '9 6 15 12 9 18']] as $link) : ?>
                <?php if ($link['item']) : ?>
                    <a class="jt-preview__button jt-preview__arrow" href="<?php echo CatalogLink::build((int) $link['item']->id); ?>"<?php echo PreviewPolicy::external($link['item']) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> aria-label="<?php echo $this->escape(Text::_($link['label'])); ?>" title="<?php echo $this->escape($link['item']->title); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><polyline points="<?php echo $link['points']; ?>" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg></a>
                <?php else : ?>
                    <span class="jt-preview__button jt-preview__arrow" aria-disabled="true" aria-label="<?php echo $this->escape(Text::_($link['label'])); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><polyline points="<?php echo $link['points']; ?>" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <h1 class="jt-preview__title"><?php echo $this->escape($this->item->title); ?></h1>
        <?php if (!$this->imageMode) : ?>
        <div class="jt-preview__devices" role="group" aria-label="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_DEVICE_SIZE')); ?>" hidden data-jt-devices>
            <?php foreach (['desktop' => 'COM_JTDEMOMANAGER_DESKTOP', 'tablet' => 'COM_JTDEMOMANAGER_TABLET', 'mobile' => 'COM_JTDEMOMANAGER_MOBILE'] as $device => $label) : ?>
                <button type="button" class="jt-preview__button" data-jt-device="<?php echo $device; ?>" aria-pressed="<?php echo $device === 'desktop' ? 'true' : 'false'; ?>" aria-controls="jt-demo-frame" title="<?php echo $this->escape(Text::_($label)); ?>" aria-label="<?php echo $this->escape(Text::_($label)); ?>"><?php echo $icon($device); ?></button>
            <?php endforeach; ?>
                <?php echo $tool('rotate', 'COM_JTDEMOMANAGER_ROTATE'); ?>
        </div>
        <?php if ($this->previewImage) : ?>
        <div class="jt-preview__view-switch" role="group" aria-label="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_SCREENSHOT_PREVIEW')); ?>" hidden data-jt-view-switch>
            <button type="button" class="jt-preview__button" data-jt-show-screenshot aria-pressed="false" aria-controls="jt-demo-image"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_SCREENSHOT_SHOW')); ?></button>
            <button type="button" class="jt-preview__button" data-jt-show-live aria-pressed="true" aria-controls="jt-demo-frame" hidden><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_LIVE_SHOW')); ?></button>
        </div>
        <?php endif; ?>
        <?php endif; ?>
        <nav class="jt-preview__actions" aria-label="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_DEMO_ACTIONS')); ?>">
            <?php if ($details) : ?>
                <a class="jt-preview__button" href="<?php echo $externalDetails ? $this->escape($details) : $details; ?>"<?php echo $externalDetails ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo $icon('info'); ?> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_DETAILS')); ?><?php if ($externalDetails) : ?><span class="jt-preview__sr-only"> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPENS_NEW_TAB')); ?></span><?php endif; ?></a>
            <?php endif; ?>
            <?php if ($buy) : ?>
                <a class="jt-preview__button jt-preview__button--primary" href="<?php echo $this->escape($buy); ?>" target="_blank" rel="noopener noreferrer"><?php echo $icon('buy'); ?> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_BUY_NOW')); ?><span class="jt-preview__sr-only"> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPENS_NEW_TAB')); ?></span></a>
            <?php endif; ?>
            <?php echo $tool('full', 'COM_JTDEMOMANAGER_FULL'), $tool('hide', 'COM_JTDEMOMANAGER_HIDE'); ?>
            <a class="jt-preview__button" href="<?php echo $return; ?>" data-jt-close title="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_BACK_TO_CATALOG')); ?>"><?php echo $icon('close'); ?> <span class="jt-preview__sr-only"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_BACK_TO_CATALOG')); ?></span></a>
        </nav>
        <!-- Mobile: a single accessible Details menu keeps the preview visible and all actions reachable. -->
        <details class="jt-preview__mobile-menu" data-jt-mobile-menu>
            <summary class="jt-preview__button jt-preview__mobile-trigger"><?php echo $icon('info'); ?> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_DETAILS')); ?></summary>
            <span class="jt-preview__mobile-backdrop" aria-hidden="true" data-jt-mobile-backdrop></span>
            <nav class="jt-preview__mobile-panel" aria-label="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_DEMO_ACTIONS')); ?>">
                <?php if ($details) : ?>
                    <a class="jt-preview__mobile-action" href="<?php echo $externalDetails ? $this->escape($details) : $details; ?>"<?php echo $externalDetails ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_VIEW_DETAILS')); ?><?php if ($externalDetails) : ?><span class="jt-preview__sr-only"> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPENS_NEW_TAB')); ?></span><?php endif; ?></a>
                <?php endif; ?>
                <?php if ($buy) : ?>
                    <a class="jt-preview__mobile-action" href="<?php echo $this->escape($buy); ?>" target="_blank" rel="noopener noreferrer"><?php echo $icon('buy'); ?> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_BUY_NOW')); ?><span class="jt-preview__sr-only"> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPENS_NEW_TAB')); ?></span></a>
                <?php endif; ?>
            <?php echo $tool('full', 'COM_JTDEMOMANAGER_FULL'), $tool('hide', 'COM_JTDEMOMANAGER_HIDE'); ?>
                <a class="jt-preview__mobile-action" href="<?php echo $return; ?>" data-jt-close title="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_BACK_TO_CATALOG')); ?>"><?php echo $icon('close'); ?> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_BACK_TO_CATALOG')); ?></a>
                <a class="jt-preview__mobile-action" href="<?php echo $this->escape($this->demoUrl); ?>" target="_blank" rel="noopener noreferrer"><?php echo $icon('open'); ?> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPEN_DEMO')); ?><span class="jt-preview__sr-only"> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPENS_NEW_TAB')); ?></span></a>
                <?php if (!$this->imageMode) : ?>
                    <div class="jt-preview__mobile-devices" hidden data-jt-mobile-devices role="group" aria-label="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_DEVICE_SIZE')); ?>">
                        <?php foreach (['desktop' => 'COM_JTDEMOMANAGER_DESKTOP', 'tablet' => 'COM_JTDEMOMANAGER_TABLET', 'mobile' => 'COM_JTDEMOMANAGER_MOBILE'] as $device => $label) : ?>
                            <button type="button" class="jt-preview__button" data-jt-device="<?php echo $device; ?>" aria-pressed="<?php echo $device === 'desktop' ? 'true' : 'false'; ?>" aria-controls="jt-demo-frame" title="<?php echo $this->escape(Text::_($label)); ?>" aria-label="<?php echo $this->escape(Text::_($label)); ?>"><?php echo $icon($device); ?></button>
                        <?php endforeach; ?>
                <?php echo $tool('rotate', 'COM_JTDEMOMANAGER_ROTATE'); ?>
                    </div>
                    <?php if ($this->previewImage) : ?>
                        <div class="jt-preview__mobile-switch" hidden data-jt-mobile-switch role="group" aria-label="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_SCREENSHOT_PREVIEW')); ?>">
                            <button type="button" class="jt-preview__mobile-action" data-jt-show-screenshot aria-pressed="false" aria-controls="jt-demo-image"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_SCREENSHOT_SHOW')); ?></button>
                            <button type="button" class="jt-preview__mobile-action" data-jt-show-live aria-pressed="true" aria-controls="jt-demo-frame" hidden><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_LIVE_SHOW')); ?></button>
                        </div>
                    <?php endif; ?>
                    <details class="jt-preview__mobile-help">
                        <summary><?php echo $icon('info'); ?> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_PREVIEW_GUIDANCE')); ?></summary>
                        <p><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_PREVIEW_COMPATIBILITY')); ?></p>
                    </details>
                    <?php if (str_starts_with($this->demoUrl, 'http://') && str_starts_with(Uri::root(), 'https://')) : ?>
                        <p class="jt-preview__mobile-warning" role="status"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_HTTP_IFRAME_WARNING')); ?></p>
                    <?php endif; ?>
                <?php else : ?>
                    <p class="jt-preview__mobile-static"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_PREVIEW_STATIC_NOTICE')); ?></p>
                <?php endif; ?>
            </nav>
        </details>
    </header>
    <div class="jt-preview__notice">
        <?php if ($this->imageMode) : ?>
            <span class="jt-preview__static-label"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_PREVIEW_STATIC_NOTICE')); ?></span>
        <?php else : ?>
            <details class="jt-preview__help">
                <summary><?php echo $icon('info'); ?> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_PREVIEW_GUIDANCE')); ?></summary>
                <p><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_PREVIEW_COMPATIBILITY')); ?></p>
            </details>
        <?php endif; ?>
        <a href="<?php echo $this->escape($this->demoUrl); ?>" target="_blank" rel="noopener noreferrer"><?php echo $icon('open'); ?> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPEN_DEMO')); ?><span class="jt-preview__sr-only"> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPENS_NEW_TAB')); ?></span></a>
        <?php if (!$this->imageMode && str_starts_with($this->demoUrl, 'http://') && str_starts_with(Uri::root(), 'https://')) : ?>
            <strong role="status"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_HTTP_IFRAME_WARNING')); ?></strong>
        <?php endif; ?>
    </div>
    <div class="jt-preview__stage" data-jt-stage data-device="desktop" data-view="<?php echo $this->startStatic ? 'image' : 'live'; ?>">
        <?php if (!$this->imageMode) : ?>
            <?php // Intentional live-demo embed (JAMSS IFRAME heuristic): validated URL, escaped attributes,
                  // and PreviewPolicy sandbox without same-origin/top-navigation permissions. ?>
            <iframe id="jt-demo-frame" class="jt-preview__frame" <?php echo $this->startStatic ? 'hidden data-live-url' : 'src'; ?>="<?php echo $this->escape($this->demoUrl); ?>"
                title="<?php echo $this->escape(Text::sprintf('COM_JTDEMOMANAGER_FRAME_TITLE', $this->item->title)); ?>"
                sandbox="<?php echo $this->escape($this->sandbox); ?>"
                referrerpolicy="strict-origin-when-cross-origin"></iframe>
        <?php endif; ?>
        <div class="jt-preview__image-wrap" id="jt-demo-image" data-jt-image-wrap<?php echo !$this->startStatic ? ' hidden' : ''; ?>>
            <?php if ($this->previewImage) : ?>
                <figure class="jt-preview__figure">
                    <img class="jt-preview__image" data-jt-preview-image
                        src="<?php echo $this->escape(Uri::root() . $this->previewImage); ?>"
                        alt="<?php echo $this->escape(Text::sprintf('COM_JTDEMOMANAGER_SCREENSHOT_ALT', $this->item->title)); ?>"
                        loading="eager" decoding="async">
                    <figcaption><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_SCREENSHOT_STATIC')); ?></figcaption>
                </figure>
                <p class="jt-preview__image-error" role="status" data-jt-image-error hidden><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_SCREENSHOT_UNAVAILABLE')); ?></p>
            <?php else : ?>
                <p class="jt-preview__image-error" role="status"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_SCREENSHOT_UNAVAILABLE')); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
