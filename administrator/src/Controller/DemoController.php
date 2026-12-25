<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Controller;

use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Language\Text;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoAuthorization;

defined('_JEXEC') or die;

/** Joomla's form controller supplies CSRF, checkout and edit-session handling. */
class DemoController extends FormController
{
    protected $view_list = 'demos';

    public function execute($task)
    {
        // Batch/copy/menu tasks are outside this milestone's form workflow.
        if (!in_array(strtolower((string) $task), ['add', 'edit', 'save', 'apply', 'save2new', 'cancel'], true)) {
            throw new \InvalidArgumentException(Text::sprintf('JLIB_APPLICATION_ERROR_TASK_NOT_FOUND', $task), 404);
        }

        return parent::execute($task);
    }

    protected function allowAdd($data = [])
    {
        $user = $this->app->getIdentity();

        return array_key_exists('catid', $data)
            ? DemoAuthorization::permits($user, 'core.create', (int) $data['catid'])
            : DemoAuthorization::firstPermittedCategory($user, 'core.create') !== null;
    }

    protected function allowEdit($data = [], $key = 'id')
    {
        $user = $this->app->getIdentity();

        $record = $this->getModel()->getItem((int) ($data[$key] ?? 0));

        return $record && DemoAuthorization::canEdit($user, $record);
    }
}
