<?php

/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license   GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace JoomTheme\Component\JtDemoManager\Administrator\Rule;

use Joomla\CMS\Form\Form;
use Joomla\CMS\Form\FormRule;
use Joomla\Registry\Registry;
use JoomTheme\Component\JtDemoManager\Administrator\Service\LocalImage;

defined('_JEXEC') or die;

class LocalimageRule extends FormRule
{
    public function test(\SimpleXMLElement $element, $value, $group = null, ?Registry $input = null, ?Form $form = null)
    {
        // The Joomla Media field posts null when an optional image has not been
        // selected. An empty screenshot is legitimate; the table separately
        // requires an existing local file only when Screenshot mode is chosen.
        if ($value === null || $value === '') {
            return true;
        }

        // Do not coerce arrays/objects or allow arbitrary URL/path input.
        return is_string($value) && LocalImage::normalize($value) !== null;
    }
}
