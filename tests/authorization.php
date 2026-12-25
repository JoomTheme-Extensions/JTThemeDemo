<?php
/** Category discovery regression checks with a controlled database double. */
namespace Joomla\CMS {
    final class Factory {
        public static $db;
        public static function getContainer() { return new class { public function get($type) { return Factory::$db; } }; }
    }
}
namespace {
    define('_JEXEC', 1);
    require 'administrator/src/Service/DemoAuthorization.php';
    use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoAuthorization;
    Joomla\CMS\Factory::$db = new class {
        public function createQuery() { return new class { public function __call($name, $args) { return $this; } }; }
        public function quoteName($value) { return $value; }
        public function quote($value) { return "'" . $value . "'"; }
        public function setQuery($query) { return $this; }
        public function loadColumn() { return [12, 13, 14]; }
    };
    $user = new class {
        public $id = 7;
        public $manage = true;
        public $global = false;
        public function authorise($action, $asset) {
            if ($action === 'core.manage') return $this->manage;
            return ($this->global && $asset === 'com_jtdemomanager')
                || ($action === 'core.create' && $asset === 'com_jtdemomanager.category.13');
        }
    };
    $failures = 0;
    $check = static function ($name, $pass) use (&$failures) { echo ($pass ? 'PASS ' : 'FAIL ') . $name . PHP_EOL; $failures += !$pass; };
    $check('New record defaults to first permitted category', DemoAuthorization::firstPermittedCategory($user, 'core.create') === 13);
    $check('No create fallback for another action', DemoAuthorization::firstPermittedCategory($user, 'core.delete') === null);
    $user->global = true;
    $check('Component create allows unassigned default', DemoAuthorization::firstPermittedCategory($user, 'core.create') === 0);
    $user->manage = false;
    $check('No admin UI discovery without core.manage', DemoAuthorization::firstPermittedCategory($user, 'core.create') === null);
    exit($failures ? 1 : 0);
}

