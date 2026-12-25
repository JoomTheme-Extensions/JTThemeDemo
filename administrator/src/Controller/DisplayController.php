<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Controller;

use Joomla\CMS\Access\Exception\NotAllowed;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;

defined('_JEXEC') or die;

/** Administrator entry point; the core dispatcher also enforces core.manage. */
class DisplayController extends BaseController
{
    protected $default_view = 'dashboard';

    public function display($cachable = false, $urlparams = [])
    {
        if (!$this->app->getIdentity()->authorise('core.manage', 'com_jtdemomanager')) {
            throw new NotAllowed(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        // com_categories count links use the component default with category filters.
        $filters = $this->app->getInput()->get('filter', [], 'array');

        if (!$this->app->getInput()->getCmd('view') && isset($filters['category_id'])) {
            $this->app->getInput()->set('view', 'demos');
        }

        $id = $this->app->getInput()->getInt('id');

        if ($this->app->getInput()->getCmd('view', $this->default_view) === 'demo'
            && !$this->checkEditId('com_jtdemomanager.edit.demo', $id)) {
            $this->setMessage(Text::sprintf('JLIB_APPLICATION_ERROR_UNHELD_ID', $id), 'error');
            $this->setRedirect(Route::_('index.php?option=com_jtdemomanager&view=demos', false));

            return false;
        }

        // Never cache administrator output across users with different permissions.
        return parent::display(false, $urlparams);
    }
}
