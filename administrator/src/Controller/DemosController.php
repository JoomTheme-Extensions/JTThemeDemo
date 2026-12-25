<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Controller;

use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\Language\Text;

defined('_JEXEC') or die;

/** Core list actions check CSRF; DemoModel checks action permissions. */
class DemosController extends AdminController
{
    protected $text_prefix = 'COM_JTDEMOMANAGER';

    public function execute($task)
    {
        if (!in_array(strtolower((string) $task), ['publish', 'unpublish', 'trash', 'delete'], true)) {
            throw new \InvalidArgumentException(Text::sprintf('JLIB_APPLICATION_ERROR_TASK_NOT_FOUND', $task), 404);
        }

        return parent::execute($task);
    }

    public function getModel($name = 'Demo', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }
}
