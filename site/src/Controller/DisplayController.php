<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Site\Controller;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Language\Text;
use JoomTheme\Component\JtDemoManager\Site\Service\CatalogLink;

defined('_JEXEC') or die;

/** Public entry point; Joomla retains control of the surrounding site template. */
class DisplayController extends BaseController
{
    protected $default_view = 'catalog';

    /** POST/Redirect/GET avoids exposing form routing fields and CSRF tokens. */
    public function filter(): void
    {
        if ($this->app->getInput()->getMethod() !== 'POST' || !$this->checkToken('post', false)) {
            throw new \RuntimeException(Text::_('JINVALID_TOKEN'), 403);
        }

        $this->app->redirect(CatalogLink::filtered(), 303);
    }
}
