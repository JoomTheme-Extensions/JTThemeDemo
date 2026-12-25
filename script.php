<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Language\Text;

return new class () implements InstallerScriptInterface {
    public function preflight(string $type, InstallerAdapter $adapter): bool
    {
        // Removing the component must remain possible after a runtime upgrade.
        if ($type === 'uninstall') {
            return true;
        }

        if (version_compare(JVERSION, '6.2.2', '<') || !str_starts_with(JVERSION, '6.')) {
            Factory::getApplication()->enqueueMessage(Text::_('COM_JTDEMOMANAGER_INSTALL_UNSUPPORTED_JOOMLA'), 'error');

            return false;
        }

        if (PHP_VERSION_ID < 80300) {
            Factory::getApplication()->enqueueMessage(Text::_('COM_JTDEMOMANAGER_INSTALL_UNSUPPORTED_PHP'), 'error');

            return false;
        }

        return true;
    }

    public function install(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function update(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function uninstall(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function postflight(string $type, InstallerAdapter $adapter): bool
    {
        return true;
    }
};
