<?php
/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace JoomTheme\Component\JtDemoManager\Administrator\Model;

use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use JoomTheme\Component\JtDemoManager\Administrator\Service\LocalImage;
use JoomTheme\Component\JtDemoManager\Administrator\Service\Gallery;

defined('_JEXEC') or die;

class DashboardModel extends BaseDatabaseModel
{
    public function getStatistics(): array
    {
        $db = $this->getDatabase();
        $query = $db->createQuery()->select('COUNT(*) AS total')
            ->select('COALESCE(SUM(CASE WHEN ' . $db->quoteName('published') . ' = 1 THEN 1 ELSE 0 END), 0) AS published')
            ->select('COALESCE(SUM(CASE WHEN ' . $db->quoteName('published') . ' = 0 THEN 1 ELSE 0 END), 0) AS unpublished')
            ->select('COALESCE(SUM(' . $db->quoteName('hits') . '), 0) AS views')
            ->from($db->quoteName('#__jtdemomanager_demos'))
            ->where($db->quoteName('published') . ' <> -2');
        $stats = array_map('intval', $db->setQuery($query)->loadAssoc());
        $query = $db->createQuery()->select('COUNT(*)')->from($db->quoteName('#__categories'))
            ->where($db->quoteName('extension') . ' = ' . $db->quote('com_jtdemomanager'))
            ->where($db->quoteName('id') . ' > 1')->where($db->quoteName('published') . ' <> -2');
        $stats['categories'] = (int) $db->setQuery($query)->loadResult();
        return $stats;
    }

    public function getRecent(): array
    {
        $db = $this->getDatabase();
        $query = $db->createQuery()->select($db->quoteName(['id', 'title', 'published', 'created', 'created_by', 'catid']))
            ->from($db->quoteName('#__jtdemomanager_demos'))
            ->where($db->quoteName('published') . ' <> -2')
            ->order($db->quoteName('created') . ' DESC')->order($db->quoteName('id') . ' DESC');
        return $db->setQuery($query, 0, 5)->loadObjectList();
    }
    /** Actual views only; unviewed and trashed entries are not ranked. */
    public function getPopular(): array
    {
        $db = $this->getDatabase();
        $query = $db->createQuery()->select($db->quoteName(['id', 'title', 'hits', 'created_by', 'catid']))
            ->from($db->quoteName('#__jtdemomanager_demos'))
            ->where($db->quoteName('published') . ' <> -2')
            ->where($db->quoteName('hits') . ' > 0')
            ->order($db->quoteName('hits') . ' DESC')
            ->order($db->quoteName('created') . ' DESC')->order($db->quoteName('id') . ' DESC');
        return $db->setQuery($query, 0, 5)->loadObjectList();
    }

    /** Counts records with no selected cover; does not probe remote URLs. */
    public function getMissingImageCount(): int
    {
        $db = $this->getDatabase();
        $query = $db->createQuery()->select('COUNT(*)')
            ->from($db->quoteName('#__jtdemomanager_demos'))
            ->where($db->quoteName('published') . ' <> -2')
            ->where('TRIM(COALESCE(' . $db->quoteName('thumbnail') . ", '')) = ''");
        return (int) $db->setQuery($query)->loadResult();
    }
    /** Manually initiated local-only audit. Bound CPU/IO and memory for large installations. */
    public function getMediaHealth(): array
    {
        $db = $this->getDatabase();
        $query = $db->createQuery()->select($db->quoteName(['id', 'title', 'thumbnail', 'preview_image', 'preview_mode', 'gallery', 'demo_url']))
            ->from($db->quoteName('#__jtdemomanager_demos'))
            ->where($db->quoteName('published') . ' <> -2')
            ->order($db->quoteName('id') . ' ASC');
        $results = ['scanned' => 0, 'limited' => false, 'brokenCovers' => 0,
            'brokenGallery' => 0, 'brokenScreenshots' => 0, 'httpDemos' => 0, 'examples' => []];
        $limit = 2000;
        foreach ($db->setQuery($query, 0, $limit + 1)->loadObjectList() as $item) {
            if ($results['scanned'] >= $limit) {
                $results['limited'] = true;
                break;
            }
            $results['scanned']++;
            $issues = [];
            if (!LocalImage::exists((string) $item->thumbnail)) {
                $results['brokenCovers']++;
                $issues[] = 'COM_JTDEMOMANAGER_HEALTH_COVER';
            }
            // A dedicated screenshot may disappear after upload; image mode also needs a usable fallback.
            $preview = trim((string) ($item->preview_image ?? ''));
            $previewExists = $preview !== '' && LocalImage::exists($preview);
            $coverExists = LocalImage::exists((string) $item->thumbnail);
            if (($preview !== '' && !$previewExists)
                || (($item->preview_mode ?? 'iframe') === 'image' && !$previewExists && !$coverExists)) {
                $results['brokenScreenshots']++;
                $issues[] = 'COM_JTDEMOMANAGER_HEALTH_SCREENSHOT';
            }
            $gallery = Gallery::normalize($item->gallery);
            if ($gallery === null || count(array_filter($gallery,
                static fn (array $image) => !LocalImage::exists($image['image']))) > 0) {
                $results['brokenGallery']++;
                $issues[] = 'COM_JTDEMOMANAGER_HEALTH_GALLERY';
            }
            if (str_starts_with(strtolower((string) $item->demo_url), 'http://')) {
                $results['httpDemos']++;
                $issues[] = 'COM_JTDEMOMANAGER_HEALTH_HTTP';
            }
            if ($issues && count($results['examples']) < 25) {
                $results['examples'][] = ['id' => (int) $item->id, 'title' => $item->title, 'issues' => $issues];
            }
        }
        return $results;
    }

}
