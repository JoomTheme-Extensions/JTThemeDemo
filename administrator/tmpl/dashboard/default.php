<?php
/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoAuthorization;
$user = $this->getCurrentUser();
?>
<div class="com-jtdemomanager">
    <div class="row g-3 mb-4">
        <?php foreach ($this->statistics as $key => $value) : ?>
        <div class="col-6 col-lg"><div class="card h-100"><div class="card-body">
            <h2 class="h6"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_STAT_' . strtoupper($key))); ?></h2>
            <p class="display-6 mb-0"><?php echo (int) $value; ?></p>
        </div></div></div>
        <?php endforeach; ?>
    </div>
    <div class="card mb-4"><div class="card-body">
        <h2 class="h4"><?php echo Text::_('COM_JTDEMOMANAGER_QUICK_ACTIONS'); ?></h2>
        <div class="d-flex flex-wrap gap-2">
            <?php if (DemoAuthorization::firstPermittedCategory($user, 'core.create') !== null) : ?>
            <a class="btn btn-success" href="<?php echo Route::_('index.php?option=com_jtdemomanager&task=demo.add'); ?>">
                <span class="icon-plus me-1" aria-hidden="true"></span>
                <?php echo Text::_('COM_JTDEMOMANAGER_ADD_DEMO'); ?>
            </a>
            <?php endif; ?>
            <a class="btn btn-primary" href="<?php echo Route::_('index.php?option=com_jtdemomanager&view=demos'); ?>">
                <span class="icon-list me-1" aria-hidden="true"></span>
                <?php echo Text::_('COM_JTDEMOMANAGER_MANAGE_DEMOS'); ?>
            </a>
            <a class="btn btn-primary" href="<?php echo Route::_('index.php?option=com_categories&extension=com_jtdemomanager'); ?>">
                <span class="icon-folder me-1" aria-hidden="true"></span>
                <?php echo Text::_('COM_JTDEMOMANAGER_MANAGE_CATEGORIES'); ?>
            </a>
        </div>
    </div></div>
    <div class="card"><div class="card-body">
        <h2 class="h4"><?php echo Text::_('COM_JTDEMOMANAGER_RECENT_DEMOS'); ?></h2>
        <?php if (!$this->recent) : ?>
            <p><?php echo Text::_('COM_JTDEMOMANAGER_DASHBOARD_EMPTY'); ?></p>
        <?php else : ?>
        <div class="table-responsive"><table class="table">
            <caption class="visually-hidden"><?php echo Text::_('COM_JTDEMOMANAGER_RECENT_DEMOS'); ?></caption>
            <thead><tr><th scope="col"><?php echo Text::_('JGLOBAL_TITLE'); ?></th><th scope="col"><?php echo Text::_('JSTATUS'); ?></th><th scope="col"><?php echo Text::_('JDATE'); ?></th></tr></thead>
            <tbody><?php foreach ($this->recent as $item) : ?>
            <tr><th scope="row">
                <?php if (DemoAuthorization::canEdit($user, $item)) : ?>
                <a href="<?php echo Route::_('index.php?option=com_jtdemomanager&task=demo.edit&id=' . (int) $item->id); ?>"><?php echo $this->escape($item->title); ?></a>
                <?php else : echo $this->escape($item->title); endif; ?>
            </th><td><?php echo Text::_([1 => 'JPUBLISHED', 0 => 'JUNPUBLISHED', 2 => 'JARCHIVED', -2 => 'JTRASHED'][(int) $item->published] ?? 'JUNPUBLISHED'); ?></td>
            <td><?php echo HTMLHelper::_('date', $item->created, Text::_('DATE_FORMAT_LC4')); ?></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
        <?php endif; ?>
    </div></div>
    <?php if ($this->missingImages > 0) : ?>
    <div class="alert alert-warning mt-4">
        <h2 class="h5"><?php echo Text::_('COM_JTDEMOMANAGER_MISSING_COVERS'); ?></h2>
        <p><?php echo $this->escape(Text::sprintf('COM_JTDEMOMANAGER_MISSING_COVERS_COUNT', $this->missingImages)); ?></p>
        <a class="alert-link" href="<?php echo Route::_('index.php?option=com_jtdemomanager&view=demos'); ?>"><?php echo Text::_('COM_JTDEMOMANAGER_REVIEW_DEMOS'); ?></a>
    </div>
    <?php endif; ?>
    <div class="card mt-4"><div class="card-body">
        <h2 class="h4"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_HEALTH_TITLE')); ?></h2>
        <p><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_HEALTH_DESC')); ?></p>
        <a class="btn btn-outline-primary" href="<?php echo Route::_('index.php?option=com_jtdemomanager&view=dashboard&health=1'); ?>">
            <?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_HEALTH_RUN')); ?>
        </a>
        <?php if ($this->mediaHealth !== null) : ?>
            <p class="mt-3"><?php echo $this->escape(Text::sprintf('COM_JTDEMOMANAGER_HEALTH_SUMMARY',
                $this->mediaHealth['scanned'], $this->mediaHealth['brokenCovers'],
                $this->mediaHealth['brokenGallery'], $this->mediaHealth['brokenScreenshots'], $this->mediaHealth['httpDemos'])); ?></p>
            <?php if ($this->mediaHealth['limited']) : ?>
                <p class="alert alert-info"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_HEALTH_LIMIT')); ?></p>
            <?php endif; ?>
            <?php if ($this->mediaHealth['examples']) : ?>
                <div class="table-responsive"><table class="table table-sm">
                    <caption><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_HEALTH_EXAMPLES')); ?></caption>
                    <thead><tr><th scope="col"><?php echo $this->escape(Text::_('JGLOBAL_TITLE')); ?></th><th scope="col"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_HEALTH_ISSUE')); ?></th></tr></thead>
                    <tbody>
                    <?php foreach ($this->mediaHealth['examples'] as $example) : ?>
                        <tr><th scope="row"><?php echo $this->escape($example['title']); ?> (#<?php echo (int) $example['id']; ?>)</th>
                        <td><?php echo $this->escape(implode(', ', array_map(static fn ($key) => Text::_($key), $example['issues']))); ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            <?php endif; ?>
        <?php endif; ?>
    </div></div>
    <div class="card mt-4"><div class="card-body">
        <h2 class="h4"><?php echo Text::_('COM_JTDEMOMANAGER_POPULAR_DEMOS'); ?></h2>
        <?php if (!$this->popular) : ?>
            <p><?php echo Text::_('COM_JTDEMOMANAGER_POPULAR_EMPTY'); ?></p>
        <?php else : ?>
        <div class="table-responsive"><table class="table">
            <caption class="visually-hidden"><?php echo Text::_('COM_JTDEMOMANAGER_POPULAR_DEMOS'); ?></caption>
            <thead><tr><th scope="col"><?php echo Text::_('JGLOBAL_TITLE'); ?></th><th scope="col"><?php echo Text::_('COM_JTDEMOMANAGER_STAT_VIEWS'); ?></th></tr></thead>
            <tbody><?php foreach ($this->popular as $item) : ?>
                <tr><th scope="row">
                    <?php if (DemoAuthorization::canEdit($user, $item)) : ?>
                    <a href="<?php echo Route::_('index.php?option=com_jtdemomanager&task=demo.edit&id=' . (int) $item->id); ?>"><?php echo $this->escape($item->title); ?></a>
                    <?php else : echo $this->escape($item->title); endif; ?>
                </th><td><?php echo (int) $item->hits; ?></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
        <?php endif; ?>
    </div></div>
    <section class="card mt-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <h2 class="h4 mb-0"><?php echo Text::_('COM_JTDEMOMANAGER_PROJECT'); ?></h2>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary" href="https://github.com/JoomTheme-Extensions/JTThemeDemo" target="_blank" rel="noopener noreferrer">
                    <?php echo Text::_('COM_JTDEMOMANAGER_REPO'); ?>
                    <span class="icon-external-link ms-1" aria-hidden="true"></span>
                    <span class="visually-hidden"><?php echo Text::_('COM_JTDEMOMANAGER_NEW_TAB'); ?></span>
                </a>
                <a class="btn btn-outline-primary" href="https://github.com/JoomTheme-Extensions/JTThemeDemo/issues" target="_blank" rel="noopener noreferrer">
                    <?php echo Text::_('COM_JTDEMOMANAGER_ISSUES'); ?>
                    <span class="icon-external-link ms-1" aria-hidden="true"></span>
                    <span class="visually-hidden"><?php echo Text::_('COM_JTDEMOMANAGER_NEW_TAB'); ?></span>
                </a>
            </div>
        </div>
    </section>
</div>
