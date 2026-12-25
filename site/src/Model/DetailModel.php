<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Site\Model;

defined('_JEXEC') or die;

/** Reuse direct-ID visibility while loading the full product information once. */
class DetailModel extends PreviewModel
{
    protected function getVisibleQuery()
    {
        $db = $this->getDatabase();

        return parent::getVisibleQuery()->clear('select')->select('a.*')
            ->select($db->quoteName('c.title', 'category_title'))
            ->leftJoin($db->quoteName('#__categories', 'c') . ' ON ' . $db->quoteName('c.id') . ' = ' . $db->quoteName('a.catid'));
    }
}
