<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use JoomTheme\Component\JtDemoManager\Site\Service\CatalogLink;
use JoomTheme\Component\JtDemoManager\Administrator\Service\PreviewPolicy;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoUrl;
use JoomTheme\Component\JtDemoManager\Site\Service\PreviewImage;

/** @var \JoomTheme\Component\JtDemoManager\Site\View\Catalog\HtmlView $this */
$categories = [
    (object) ['id' => 0, 'title' => Text::_('COM_JTDEMOMANAGER_ALL_CATEGORIES'), 'level' => 1, 'count' => array_sum($this->categoryCounts)],
    (object) ['id' => -1, 'title' => Text::_('COM_JTDEMOMANAGER_UNASSIGNED'), 'level' => 1, 'count' => (int) ($this->categoryCounts[0] ?? 0)],
    ...$this->categories,
];
if ((int) $this->params->get('hide_empty_categories', 0)) {
    $categories = array_filter($categories, fn ($category) => (int) $category->id === 0
        || (int) $category->id === $this->categoryId || $category->count > 0);
}
$categoryLabels = array_column($this->categories, 'title', 'id');
$categoryLabels[0] = Text::_('COM_JTDEMOMANAGER_UNASSIGNED');
$selectedCategoryTitle = Text::_('COM_JTDEMOMANAGER_CATEGORY_FILTER');
foreach ($categories as $category) {
    if ((int) $category->id === $this->categoryId) {
        $selectedCategoryTitle = $category->title;
    }
}
?>
<div class="com-jtdemomanager" data-ratio="<?php echo match ($this->params->get('card_ratio', 'auto')) { 'classic' => 'classic', 'wide' => 'wide', default => 'auto' }; ?>" data-jt-catalog>
    <header class="jt-catalog__header">
    <div class="jt-catalog__intro">
    <?php if ($this->params->get('show_page_heading', 1)) : ?>
        <div class="page-header">
            <h1><?php echo $this->escape($this->params->get('page_heading') ?: Text::_('COM_JTDEMOMANAGER_CATALOG_TITLE')); ?></h1>
        </div>
    <?php endif; ?>
    <p class="jt-catalog__intro-text"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_CATALOG_DESCRIPTION')); ?></p>
    </div>
    <form action="<?php echo CatalogLink::filterAction(); ?>" method="post" class="jt-catalog__filters">
        <div class="jt-catalog__search">
            <label for="demo-search" class="visually-hidden"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_SEARCH')); ?></label>
            <input type="search" id="demo-search" name="search" class="form-control" placeholder="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_SEARCH')); ?>" maxlength="200" value="<?php echo $this->escape($this->search); ?>">
        </div>
        <fieldset class="jt-catalog__sort">
            <legend class="visually-hidden"><?php echo Text::_('COM_JTDEMOMANAGER_SORT'); ?></legend>
            <?php foreach (\JoomTheme\Component\JtDemoManager\Site\Service\CatalogOrder::MODES as $sort) : ?>
            <label><input type="radio" name="sort" value="<?php echo $sort; ?>"<?php echo $this->sort === $sort ? ' checked' : ''; ?>><span><?php echo Text::_('COM_JTDEMOMANAGER_SORT_' . strtoupper($sort)); ?></span></label>
            <?php endforeach; ?>
        </fieldset>
        <details class="jt-catalog__mobile-filter">
            <summary><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_CATEGORY_FILTER') . ': ' . $selectedCategoryTitle); ?></summary>
            <label for="demo-category" class="form-label"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_CATEGORY_FILTER')); ?></label>
            <select name="category_id" id="demo-category" class="form-select">
                <?php foreach ($categories as $category) : ?>
                    <option value="<?php echo (int) $category->id; ?>"<?php echo $this->categoryId === (int) $category->id ? ' selected' : ''; ?>><?php echo $this->escape(str_repeat('– ', max(0, (int) $category->level - 1)) . $category->title . ' (' . (int) $category->count . ')'); ?></option>
                <?php endforeach; ?>
            </select>
        </details>
        <div class="jt-catalog__submit"><button type="submit" class="btn btn-primary"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_FILTER')); ?></button></div>
        <input type="hidden" name="limit" value="<?php echo min(100, max(1, Factory::getApplication()->getInput()->getInt('limit', (int) Factory::getApplication()->get('list_limit', 20)))); ?>">
        <?php echo HTMLHelper::_('form.token'); ?>
    </form>
    </header>
    <div class="jt-catalog__layout">
        <nav class="jt-catalog__sidebar" aria-label="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_CATEGORY_FILTER')); ?>">
            <h2 class="h5"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_CATEGORIES')); ?></h2>
            <ul class="jt-catalog__category-list">
                <?php foreach ($categories as $category) : ?>
                    <li>
                        <a href="<?php echo CatalogLink::build(null, (int) $category->id); ?>"<?php echo $this->categoryId === (int) $category->id ? ' aria-current="page"' : ''; ?> data-jt-category="<?php echo (int) $category->id; ?>">
                            <span><?php echo $this->escape(str_repeat('– ', max(0, (int) $category->level - 1)) . $category->title); ?></span>
                            <span class="jt-catalog__count" aria-label="<?php echo $this->escape(Text::plural('COM_JTDEMOMANAGER_DEMO_COUNT', (int) $category->count)); ?>"><?php echo (int) $category->count; ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <section class="jt-catalog__results" aria-label="<?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_RESULTS')); ?>">
            <?php $countMode = $this->params->get('result_count', 'filtered'); ?>
            <?php if ($countMode === 'always' || ($countMode === 'filtered' && ($this->search !== '' || $this->categoryId !== 0))) : ?>
                <p class="jt-catalog__result-count"><?php echo $this->escape(Text::plural('COM_JTDEMOMANAGER_DEMO_COUNT', (int) $this->pagination->total)); ?></p>
            <?php endif; ?>
    <?php if (!$this->items) : ?>
        <p><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_CATALOG_EMPTY')); ?></p>
    <?php else : ?>
        <div class="jt-catalog__grid jt-catalog__grid--<?php echo (int) $this->columns; ?>">
            <?php foreach ($this->items as $item) : ?>
                <?php $url = DemoUrl::normalize((string) $item->demo_url); ?>
                <?php $externalDetails = DemoUrl::normalize((string) $item->details_url); ?>
                <?php $details = $externalDetails ?: CatalogLink::build((int) $item->id, null, true, (string) $item->alias); ?>
                <?php $externalPreview = PreviewPolicy::external($item); ?>
                <?php $image = PreviewImage::resolve($item, true); ?>
                <div class="jt-catalog__cell">
                    <article class="card h-100 jt-catalog__card" id="jt-demo-<?php echo (int) $item->id; ?>">
                            <?php if ($url) : ?><a class="jt-catalog__image-link" href="<?php echo CatalogLink::build((int) $item->id); ?>" data-jt-preview-link<?php echo $externalPreview ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> aria-label="<?php echo $this->escape(Text::sprintf('COM_JTDEMOMANAGER_PREVIEW_NAMED', $item->title)); ?>"><?php endif; ?>
                            <?php if ($image) : ?>
                            <span class="jt-catalog__canvas">
                                <img class="card-img-top jt-catalog__image" src="<?php echo $this->escape(Uri::root() . $image); ?>" alt="" loading="lazy">
                            </span>
                            <?php else : ?>
                            <div class="jt-catalog__placeholder"><span class="jt-catalog__placeholder-icon" aria-hidden="true"></span><span><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_NO_COVER')); ?></span></div>
                            <?php endif; ?>
                            <?php if ($url) : ?>
                                <span class="jt-catalog__overlay" aria-hidden="true"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></span>
                            </a>
                            <?php endif; ?>
                            <?php if (in_array($item->price_badge ?? '', ['free', 'premium'], true)) : ?>
                                <span class="jt-catalog__price jt-catalog__price--<?php echo $item->price_badge; ?>"><?php echo Text::_($item->price_badge === 'free' ? 'COM_JTDEMOMANAGER_FREE' : 'COM_JTDEMOMANAGER_PREMIUM'); ?></span>
                            <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <?php $cardCategory = (int) ($item->catid ?? 0); ?>
                            <?php if (isset($categoryLabels[$cardCategory])) : ?>
                            <a class="jt-catalog__badge" href="<?php echo CatalogLink::build(null, $cardCategory === 0 ? -1 : $cardCategory); ?>"><?php echo $this->escape($categoryLabels[$cardCategory]); ?></a>
                            <?php endif; ?>
                            <h2 class="card-title h4"><?php echo $this->escape($item->title); ?></h2>
                            <?php if ($item->description) : ?>
                                <p class="card-text jt-catalog__description"><?php echo nl2br($this->escape(mb_strlen($item->description) > 300 ? mb_substr($item->description, 0, 300) . '…' : $item->description)); ?></p>
                            <?php endif; ?>
                            <div class="jt-catalog__actions">
                                <?php if ($url) : ?>
                                    <a class="btn btn-primary" href="<?php echo CatalogLink::build((int) $item->id); ?>" data-jt-preview-link<?php echo $externalPreview ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo $this->escape(Text::_($externalPreview ? 'COM_JTDEMOMANAGER_OPEN_DEMO' : (PreviewPolicy::image($item) ? 'COM_JTDEMOMANAGER_SCREENSHOT_PREVIEW' : 'COM_JTDEMOMANAGER_LIVE_PREVIEW'))); ?><?php if ($externalPreview) : ?><span class="visually-hidden"> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPENS_NEW_TAB')); ?></span><?php endif; ?></a>
                                <?php endif; ?>
                                <?php if ($details) : ?>
                                    <a class="btn btn-outline-secondary" href="<?php echo $externalDetails ? $this->escape($details) : $details; ?>"<?php echo $externalDetails ? ' target="_blank" rel="noopener noreferrer"' : ' data-jt-detail-link'; ?>><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_DETAILS')); ?><?php if ($externalDetails) : ?><span class="visually-hidden"> <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_OPENS_NEW_TAB')); ?></span><?php endif; ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <?php echo $this->pagination->getPagesLinks(); ?>
    <?php endif; ?>
        </section>
    </div>
</div>
