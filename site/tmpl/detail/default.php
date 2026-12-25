<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
use JoomTheme\Component\JtDemoManager\Site\Service\CatalogLink;
use JoomTheme\Component\JtDemoManager\Administrator\Service\PreviewPolicy;
?>
<article class="com-jtdemomanager jt-detail" data-jt-detail>
    <a href="<?php echo CatalogLink::build() . '#jt-demo-' . (int) $this->item->id; ?>"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_BACK_TO_CATALOG')); ?></a>
    <header class="jt-detail__header">
        <p class="jt-detail__category"><?php echo $this->escape($this->item->category_title ?: Text::_('COM_JTDEMOMANAGER_UNASSIGNED')); ?></p>
        <h1><?php echo $this->escape($this->item->title); ?></h1>
        <div class="jt-detail__actions">
            <?php if ($this->demoUrl) : ?>
                <a class="btn btn-primary" href="<?php echo CatalogLink::build((int) $this->item->id); ?>"<?php echo PreviewPolicy::external($this->item) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo $this->escape(Text::_(PreviewPolicy::external($this->item) ? 'COM_JTDEMOMANAGER_OPEN_DEMO' : (PreviewPolicy::image($this->item) ? 'COM_JTDEMOMANAGER_SCREENSHOT_PREVIEW' : 'COM_JTDEMOMANAGER_LIVE_PREVIEW'))); ?><?php if (PreviewPolicy::external($this->item)) : ?><span class="visually-hidden"> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPENS_NEW_TAB')); ?></span><?php endif; ?></a>
            <?php endif; ?>
            <?php if ($this->buyUrl) : ?>
                <a class="btn btn-outline-primary" href="<?php echo $this->escape($this->buyUrl); ?>" target="_blank" rel="noopener noreferrer"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_BUY_NOW')); ?><span class="visually-hidden"> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPENS_NEW_TAB')); ?></span></a>
            <?php endif; ?>
        </div>
    </header>
    <div class="jt-detail__layout">
        <div class="jt-detail__content">
            <?php if ($this->images) : ?>
                <section class="jt-detail__gallery" aria-label="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_GALLERY')); ?>">
                    <?php $first = $this->images[0]; ?>
                    <figure class="jt-detail__hero">
                        <img src="<?php echo $this->escape(Uri::root() . $first['image']); ?>" alt="<?php echo $this->escape($first['alt'] ?: $this->item->title); ?>" data-jt-main-image>
                        <figcaption aria-live="polite" aria-atomic="true" data-jt-main-caption<?php echo $first['caption'] === '' ? ' hidden' : ''; ?>><?php echo $this->escape($first['caption']); ?></figcaption>
                    </figure>
                    <?php if (count($this->images) > 1) : ?>
                        <div class="jt-detail__thumbnails">
                            <?php foreach ($this->images as $i => $image) : ?>
                                <a href="<?php echo $this->escape(Uri::root() . $image['image']); ?>" target="_blank" rel="noopener noreferrer"
                                    data-jt-gallery-image data-inline-label="<?php echo $this->escape(Text::sprintf('COM_JTDEMOMANAGER_GALLERY_VIEW', $i + 1)); ?>" data-alt="<?php echo $this->escape($image['alt'] ?: $this->item->title); ?>" data-caption="<?php echo $this->escape($image['caption']); ?>"
                                    aria-label="<?php echo $this->escape(Text::sprintf('COM_JTDEMOMANAGER_GALLERY_VIEW', $i + 1) . ' ' . Text::_('COM_JTDEMOMANAGER_OPENS_NEW_TAB')); ?>"<?php echo $i === 0 ? ' aria-current="true"' : ''; ?>>
                                    <img src="<?php echo $this->escape(Uri::root() . $image['image']); ?>" alt="" loading="lazy" width="160" height="100">
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
            <?php if ($this->item->description) : ?>
                <section class="jt-detail__description">
                    <h2><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_DESCRIPTION')); ?></h2>
                    <p><?php echo nl2br($this->escape($this->item->description)); ?></p>
                </section>
            <?php endif; ?>
        </div>
        <?php $information = array_filter([
            'COM_JTDEMOMANAGER_TEMPLATE_VERSION' => $this->item->template_version,
            'COM_JTDEMOMANAGER_JOOMLA_COMPAT' => $this->item->joomla_compat,
            'COM_JTDEMOMANAGER_PHP_COMPAT' => $this->item->php_compat,
            'COM_JTDEMOMANAGER_RELEASE_DATE' => $this->item->release_date,
        ], static fn ($value) => $value !== null && $value !== ''); ?>
        <?php if ($information) : ?>
            <aside class="jt-detail__information">
                <h2><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_PRODUCT_INFO')); ?></h2>
                <dl>
                    <?php foreach ($information as $label => $value) : ?>
                        <dt><?php echo $this->escape(Text::_($label)); ?></dt>
                        <dd><?php echo $this->escape($value); ?></dd>
                    <?php endforeach; ?>
                </dl>
            </aside>
        <?php endif; ?>
    </div>
</article>
