<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$this->getDocument()->getWebAssetManager()->useScript('keepalive')->useScript('form.validate');
?>
<form action="<?php echo Route::_('index.php?option=com_jtdemomanager&view=demo&layout=edit&id=' . (int) $this->item->id); ?>"
    method="post" name="adminForm" id="adminForm" class="form-validate">
    <?php echo $this->form->getInput('id'); ?>
    <div class="row title-alias form-vertical mb-3">
        <div class="col-md-6"><?php echo $this->form->renderField('title'); ?></div>
        <div class="col-md-6"><?php echo $this->form->renderField('alias'); ?></div>
    </div>
    <div class="main-card">
        <?php echo HTMLHelper::_('uitab.startTabSet', 'jtDemoTabs', ['active' => 'demo', 'breakpoint' => 768]); ?>
        <?php echo HTMLHelper::_('uitab.addTab', 'jtDemoTabs', 'demo', Text::_('COM_JTDEMOMANAGER_DEMO_DETAILS')); ?>
        <div class="row form-vertical">
            <div class="col-lg-9">
                <?php echo $this->form->renderField('demo_url'); ?>
                <?php echo $this->form->renderField('description'); ?>
                <?php echo $this->form->renderField('preview_mode'); ?>
                <?php echo $this->form->renderField('sandbox_profile'); ?>
            </div>
            <div class="col-lg-3">
                <?php echo $this->form->renderField('published'); ?>
                <?php echo $this->form->renderField('catid'); ?>
                <?php echo $this->form->renderField('access'); ?>
                <?php echo $this->form->renderField('ordering'); ?>
            </div>
        </div>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>

        <?php echo HTMLHelper::_('uitab.addTab', 'jtDemoTabs', 'media', Text::_('COM_JTDEMOMANAGER_MEDIA_LINKS')); ?>
        <div class="row form-vertical">
            <div class="col-lg-6">
                <?php echo $this->form->renderField('thumbnail'); ?>
                <?php echo $this->form->renderField('details_url'); ?>
            </div>
            <div class="col-lg-6">
                <?php echo $this->form->renderField('preview_image'); ?>
                <?php echo $this->form->renderField('buy_url'); ?>
            </div>
        </div>
        <fieldset class="form-vertical" aria-describedby="jt-gallery-help">
            <legend class="h4"><?php echo Text::_('COM_JTDEMOMANAGER_GALLERY'); ?></legend>
            <p id="jt-gallery-help" class="form-text"><?php echo Text::_('COM_JTDEMOMANAGER_GALLERY_DESC'); ?></p>
            <?php echo $this->form->getInput('gallery'); ?>
        </fieldset>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>

        <?php echo HTMLHelper::_('uitab.addTab', 'jtDemoTabs', 'product', Text::_('COM_JTDEMOMANAGER_PRODUCT_INFO')); ?>
        <div class="form-vertical"><?php echo $this->form->renderFieldset('product'); ?></div>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>
        <?php echo HTMLHelper::_('uitab.addTab', 'jtDemoTabs', 'seo', Text::_('COM_JTDEMOMANAGER_SEO')); ?>
        <div class="form-vertical"><?php echo $this->form->renderFieldset('seo'); ?></div>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>
        <?php echo HTMLHelper::_('uitab.endTabSet'); ?>
    </div>
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
