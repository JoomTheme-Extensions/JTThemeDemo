<?php
/**
 * @copyright Copyright (C) 2026 JoomTheme
 * @license GNU General Public License version 2 or later; SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace JoomTheme\Component\JtDemoManager\Administrator\Service;
defined('_JEXEC') or die;

/** Category assets inherit global/component ACL and honour explicit category DENY. */
final class DemoAuthorization
{
    private static function asset(int $categoryId): string
    {
        return $categoryId > 0 ? 'com_jtdemomanager.category.' . $categoryId : 'com_jtdemomanager';
    }

    public static function permits(object $user, string $action, int $categoryId = 0): bool
    {
        return $categoryId >= 0
            && $user->authorise('core.manage', 'com_jtdemomanager')
            && $user->authorise($action, self::asset($categoryId));
    }

    /** UI discovery only; every mutation still checks its actual category. */
    public static function firstPermittedCategory(object $user, string $action): ?int
    {
        if (!$user->authorise('core.manage', 'com_jtdemomanager')) {
            return null;
        }
        if (self::permits($user, $action)) {
            return 0;
        }
        $db = \Joomla\CMS\Factory::getContainer()->get(\Joomla\Database\DatabaseInterface::class);
        $query = $db->createQuery()->select($db->quoteName('id'))
            ->from($db->quoteName('#__categories'))
            ->where($db->quoteName('extension') . ' = ' . $db->quote('com_jtdemomanager'))
            ->where($db->quoteName('id') . ' > 1')
            ->whereIn($db->quoteName('published'), [0, 1, 2])
            ->order($db->quoteName('lft') . ' ASC');
        foreach ($db->setQuery($query)->loadColumn() as $categoryId) {
            if (self::permits($user, $action, (int) $categoryId)) {
                return (int) $categoryId;
            }
        }
        return null;
    }

    public static function canEdit(object $user, object $record): bool
    {
        $catid = (int) ($record->catid ?? 0);
        return ((int) ($record->id ?? 0)) > 0 && (
            self::permits($user, 'core.edit', $catid)
            || ((int) ($record->created_by ?? 0) === (int) $user->id
                && self::permits($user, 'core.edit.own', $catid))
        );
    }

    public static function canMove(object $user, object $record, int $newCategory): bool
    {
        return self::canEdit($user, $record)
            && ($newCategory === (int) ($record->catid ?? 0)
                || self::permits($user, 'core.create', $newCategory));
    }
}
