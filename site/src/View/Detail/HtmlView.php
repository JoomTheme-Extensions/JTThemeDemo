<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Site\View\Detail;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoUrl;
use JoomTheme\Component\JtDemoManager\Administrator\Service\Gallery;
use JoomTheme\Component\JtDemoManager\Administrator\Service\LocalImage;

defined('_JEXEC') or die;

/** Local product information, rendered inside the active Joomla site template. */
class HtmlView extends BaseHtmlView
{
    public $item;
    public $images;
    public $demoUrl;
    public $buyUrl;

    public function display($tpl = null): void
    {
        $this->item = $this->getModel()->getItem();

        if (!$this->item) {
            throw new \RuntimeException(Text::_('COM_JTDEMOMANAGER_DETAIL_NOT_FOUND'), 404);
        }

        $this->images = array_values(array_filter(Gallery::normalize($this->item->gallery) ?? [],
            static fn (array $image) => LocalImage::exists($image['image'])));
        $thumbnail = LocalImage::normalize((string) $this->item->thumbnail);

        if ($thumbnail && LocalImage::exists($thumbnail)) {
            $primary = ['image' => $thumbnail, 'alt' => $this->item->title, 'caption' => ''];

            foreach ($this->images as $image) {
                if ($image['image'] === $thumbnail) {
                    $primary = $image;
                    break;
                }
            }

            $this->images = array_values(array_filter($this->images, static fn ($image) => $image['image'] !== $thumbnail));
            array_unshift($this->images, $primary);
        }

        $this->demoUrl = DemoUrl::normalize((string) $this->item->demo_url);
        $this->buyUrl = DemoUrl::normalize((string) $this->item->buy_url);
        $this->setDocumentTitle(trim((string) $this->item->meta_title) ?: $this->item->title);
        $description = trim(strip_tags((string) $this->item->meta_description))
            ?: mb_substr(trim(strip_tags((string) $this->item->description)), 0, 160);
        $document = $this->getDocument();
        $document->setDescription($description);
        $canonicalParams = [
            'option' => 'com_jtdemomanager', 'view' => 'detail', 'id' => (int) $this->item->id,
            'alias' => $this->item->alias, 'Itemid' => max(0, Factory::getApplication()->getInput()->getInt('Itemid')),
        ];
        if ($canonicalParams['Itemid'] === 0) {
            unset($canonicalParams['Itemid']);
        }
        $canonical = 'index.php?' . http_build_query($canonicalParams, '', '&', PHP_QUERY_RFC3986);
        $route = Route::link('site', $canonical, false);
        $origin = Uri::getInstance(Uri::root())->toString(['scheme', 'host', 'port']);
        $absoluteUrl = preg_match('~^https?://~i', $route) ? $route
            : (str_starts_with($route, '/') ? $origin . $route : Uri::root() . ltrim($route, '/'));
        $hasCanonical = false;
        foreach ($document->getHeadData()['links'] ?? [] as $link) {
            if (strtolower($link['relation'] ?? '') === 'canonical') {
                $hasCanonical = true;
                break;
            }
        }
        if (!$hasCanonical) {
            $document->addHeadLink($absoluteUrl, 'canonical');
        }
        $pageTitle = trim((string) $this->item->meta_title) ?: (string) $this->item->title;
        $tags = ['og:type' => 'article', 'og:title' => $pageTitle, 'og:url' => $absoluteUrl,
            'og:description' => $description];
        $image = $this->images[0]['image'] ?? null;
        if ($image !== null) {
            $tags['og:image'] = Uri::root() . $image;
            $tags['twitter:card'] = 'summary_large_image';
            $tags['twitter:image'] = Uri::root() . $image;
        } else {
            $tags['twitter:card'] = 'summary';
        }
        $tags['twitter:title'] = $pageTitle;
        $tags['twitter:description'] = $description;
        foreach ($tags as $property => $content) {
            $attribute = str_starts_with($property, 'og:') ? 'property' : 'name';
            $document->addCustomTag('<meta ' . $attribute . '="' . htmlspecialchars($property, ENT_QUOTES, 'UTF-8')
                . '" content="' . htmlspecialchars($content, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">');
        }
        $structured = ['@context' => 'https://schema.org', '@type' => 'CreativeWork',
            'name' => $pageTitle, 'description' => $description, 'url' => $absoluteUrl];
        if ($image !== null) {
            $structured['image'] = Uri::root() . $image;
        }
        $json = json_encode($structured, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        if ($json !== false) {
            $document->addCustomTag('<script type="application/ld+json">' . $json . '</script>');
        }
        $document->getWebAssetManager()
            ->registerAndUseStyle('com_jtdemomanager.detail', 'com_jtdemomanager/detail.css', ['version' => 'auto'])
            ->registerAndUseScript('com_jtdemomanager.detail', 'com_jtdemomanager/detail.js', ['version' => 'auto'], ['type' => 'module']);

        parent::display($tpl);
    }
}
