<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Extension;

use Joomla\CMS\Categories\CategoryServiceInterface;
use Joomla\CMS\Categories\CategoryServiceTrait;
use Joomla\CMS\Extension\MVCComponent;
use Joomla\CMS\Component\Router\RouterServiceInterface;
use Joomla\CMS\Component\Router\RouterServiceTrait;

defined('_JEXEC') or die;

/** Delegate category editing, ACL and lifecycle to Joomla's com_categories. */
class JtDemoManagerComponent extends MVCComponent implements CategoryServiceInterface, RouterServiceInterface
{
    use CategoryServiceTrait;
    use RouterServiceTrait;

    protected function getTableNameForSection(?string $section = null)
    {
        return 'jtdemomanager_demos';
    }

    protected function getStateColumnForSection(?string $section = null)
    {
        return 'published';
    }
}
