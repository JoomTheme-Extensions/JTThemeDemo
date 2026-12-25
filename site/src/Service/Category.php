<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Site\Service;

use Joomla\CMS\Categories\Categories;

defined('_JEXEC') or die;

class Category extends Categories
{
    public function __construct($options = [])
    {
        $options['table'] = '#__jtdemomanager_demos';
        $options['extension'] = 'com_jtdemomanager';
        $options['statefield'] = 'published';
        parent::__construct($options);
    }
}
