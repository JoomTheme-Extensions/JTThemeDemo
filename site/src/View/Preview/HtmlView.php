<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Site\View\Preview;

use Joomla\CMS\Factory;
use JoomTheme\Component\JtDemoManager\Administrator\Service\PreviewPolicy;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoUrl;
use JoomTheme\Component\JtDemoManager\Site\Service\PreviewImage;

defined('_JEXEC') or die;

class HtmlView extends BaseHtmlView
{
    public $item;
    public $previous;
    public $next;
    public $demoUrl;
    public $sandbox;
    public $previewImage;
    public $imageMode;
    public bool $startStatic = false;

    public function display($tpl = null): void
    {
        $model = $this->getModel();
        $this->item = $model->getItem();
        $this->demoUrl = $this->item ? DemoUrl::normalize((string) $this->item->demo_url) : null;

        if (!$this->item || !$this->demoUrl) {
            throw new \RuntimeException(Text::_('COM_JTDEMOMANAGER_PREVIEW_NOT_FOUND'), 404);
        }

        if (!PreviewPolicy::external($this->item)) {
            $this->previous = $model->getAdjacent($this->item, true);
            $this->next = $model->getAdjacent($this->item);
        }
        try {
            $model->recordPreview($this->item);
        } catch (\Exception $error) {
            // Optional analytics must not block a permitted demo or leak database details.
            try {
                \Joomla\CMS\Log\Log::add('Preview counter update failed.', \Joomla\CMS\Log\Log::WARNING, 'com_jtdemomanager');
            } catch (\Exception $loggingError) {
                // Logging is best effort too.
            }
        }
        if (PreviewPolicy::external($this->item)) {
            // Only the access-checked stored URL is used; request URLs are never redirect targets.
            Factory::getApplication()->redirect($this->demoUrl, 302);
            return;
        }
        $this->imageMode = PreviewPolicy::image($this->item);
        $this->previewImage = PreviewImage::resolve($this->item);
        $this->startStatic = $this->imageMode || ($this->previewImage
            && (int) \Joomla\CMS\Component\ComponentHelper::getParams('com_jtdemomanager')->get('screenshot_first', 0));
        $this->sandbox = $this->imageMode ? '' : PreviewPolicy::sandbox($this->item);
        $this->setDocumentTitle($this->item->title . ' — ' . Text::_('COM_JTDEMOMANAGER_LIVE_PREVIEW'));
        $this->getDocument()->setMetaData('robots', 'noindex, follow');
        $this->getDocument()->getWebAssetManager()
            ->registerAndUseStyle('com_jtdemomanager.preview', 'com_jtdemomanager/preview.css', ['version' => 'auto'])
            ->registerAndUseScript('com_jtdemomanager.preview', 'com_jtdemomanager/preview.js', ['version' => 'auto'], ['type' => 'module']);

        parent::display($tpl);
    }
}
