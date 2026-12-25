<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoAuthorization;

$user = $this->getCurrentUser();
$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn = $this->escape($this->state->get('list.direction'));
$this->getDocument()->getWebAssetManager()->useScript('multiselect');
?>
<form action="<?php echo Route::_('index.php?option=com_jtdemomanager&view=demos'); ?>" method="post" name="adminForm" id="adminForm">
    <div id="j-main-container" class="j-main-container">
        <?php echo LayoutHelper::render('joomla.searchtools.default', ['view' => $this]); ?>
        <?php if (!$this->items) : ?>
            <p class="alert alert-info"><?php echo $this->escape(Text::_('JGLOBAL_NO_MATCHING_RESULTS')); ?></p>
        <?php else : ?>
            <table class="table" id="demoList">
                <caption class="visually-hidden"><?php echo $this->escape(Text::_('COM_JTDEMOMANAGER_DEMOS')); ?></caption>
                <thead>
                    <tr>
                        <td class="w-1"><?php echo HTMLHelper::_('grid.checkall'); ?></td>
                        <th scope="col"><?php echo HTMLHelper::_('searchtools.sort', 'JSTATUS', 'a.published', $listDirn, $listOrder); ?></th>
                        <th scope="col"><?php echo HTMLHelper::_('searchtools.sort', 'JGLOBAL_TITLE', 'a.title', $listDirn, $listOrder); ?></th>
                        <th scope="col"><?php echo $this->escape(Text::_('JCATEGORY')); ?></th>
                        <th scope="col"><?php echo HTMLHelper::_('searchtools.sort', 'JFIELD_ORDERING_LABEL', 'a.ordering', $listDirn, $listOrder); ?></th>
                        <th scope="col"><?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($this->items as $i => $item) : ?>
                        <?php $canEdit = DemoAuthorization::canEdit($user, $item); ?>
                        <tr>
                            <td><?php echo HTMLHelper::_('grid.id', $i, $item->id); ?></td>
                            <td><?php echo HTMLHelper::_('jgrid.published', $item->published, $i, 'demos.', DemoAuthorization::permits($user, 'core.edit.state', (int) $item->catid)); ?></td>
                            <th scope="row">
                                <?php if ($canEdit) : ?>
                                    <a href="<?php echo Route::_('index.php?option=com_jtdemomanager&task=demo.edit&id=' . (int) $item->id); ?>"><?php echo $this->escape($item->title); ?></a>
                                <?php else : ?>
                                    <?php echo $this->escape($item->title); ?>
                                <?php endif; ?>
                                <?php if ($item->checked_out) : ?>
                                    <span class="icon-lock" aria-hidden="true"></span><span class="visually-hidden"><?php echo $this->escape(Text::_('JLIB_HTML_CHECKED_OUT')); ?></span>
                                <?php endif; ?>
                            </th>
                            <td><?php echo $this->escape($item->category_title ?: Text::_('COM_JTDEMOMANAGER_UNASSIGNED')); ?></td>
                            <td><?php echo (int) $item->ordering; ?></td>
                            <td><?php echo (int) $item->id; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php echo $this->pagination->getListFooter(); ?>
        <?php endif; ?>
    </div>
    <input type="hidden" name="task" value="">
    <input type="hidden" name="boxchecked" value="0">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
