<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Rule;

use Joomla\CMS\Form\Form;
use Joomla\CMS\Form\FormRule;
use Joomla\Registry\Registry;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoUrl;

defined('_JEXEC') or die;

class DemourlRule extends FormRule
{
    public function test(\SimpleXMLElement $element, $value, $group = null, ?Registry $input = null, ?Form $form = null)
    {
        if (($value === '' || $value === null) && (string) $element['required'] !== 'true') {
            return true;
        }

        return is_string($value) && DemoUrl::normalize($value) !== null;
    }
}
