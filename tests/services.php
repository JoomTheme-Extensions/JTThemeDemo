<?php
// Standalone PHP service regression checks; Joomla integration is tested separately.
define('_JEXEC', 1);
$root = $argv[1] ?? '.';
foreach (['DemoUrl', 'LocalImage', 'PreviewPolicy', 'DemoAuthorization'] as $service) {
    require $root . '/administrator/src/Service/' . $service . '.php';
}
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoUrl;
use JoomTheme\Component\JtDemoManager\Administrator\Service\LocalImage;
use JoomTheme\Component\JtDemoManager\Administrator\Service\PreviewPolicy;
use JoomTheme\Component\JtDemoManager\Administrator\Service\DemoAuthorization;
$failures = 0;
function check($name, $pass) { global $failures; echo ($pass ? 'PASS ' : 'FAIL ') . $name . PHP_EOL; $failures += !$pass; }
check('HTTPS URL', DemoUrl::normalize('https://example.com/demo') === 'https://example.com/demo');
check('Host normalization', DemoUrl::normalize('HTTPS://EXAMPLE.COM/Case') === 'https://example.com/Case');
foreach (['javascript:alert(1)', 'data:text/html,x', '//example.com', 'https://u:p@example.com', "https://example.com/\r\nX-Test:x", 'https://example.com/a b', 'https://example.com\\@evil.test/', str_repeat('a', 2049)] as $url) {
    check('Reject URL ' . json_encode($url), DemoUrl::normalize($url) === null);
}
foreach (['images/test.png', 'images/ürün/test.webp', 'images/a b.jpg'] as $path) check('Local raster ' . $path, LocalImage::normalize($path) === $path);
foreach (['images/../secret.png', 'images/./x.jpg', 'images//x.jpg', '/images/a.png', 'https://example.com/a.png', 'images/a.svg', 'images/a.php', 'images/%2e%2e/a.png'] as $path) check('Reject path ' . $path, LocalImage::normalize($path) === null);
check('Media metadata stripped', LocalImage::normalize('images/a.png#joomlaImage://local-images/a.png?width=10') === 'images/a.png');
foreach (['restricted','standard'] as $profile) {
    $sandbox = PreviewPolicy::sandbox((object)['sandbox_profile'=>$profile]);
    check('No origin or top-navigation permission: ' . $profile, !str_contains($sandbox, 'allow-same-origin') && !str_contains($sandbox, 'allow-top-navigation'));
}
$user = new class {
    public $id = 7;
    public function authorise($action, $asset) { return $action === 'core.manage' || ($action === 'core.edit' && $asset === 'com_jtdemomanager.category.12'); }
};
check('Category-only grant is honoured', DemoAuthorization::permits($user, 'core.edit', 12) === true);
check('Other category denied', DemoAuthorization::permits($user, 'core.edit', 13) === false);
check('Negative category denied', DemoAuthorization::permits($user, 'core.edit', -1) === false);
$noManage = new class { public $id = 7; public function authorise($action, $asset) { return $action !== 'core.manage'; } };
check('Management permission remains required', !DemoAuthorization::permits($noManage, 'core.edit', 12));
$owner = new class { public $id = 7; public function authorise($action, $asset) { return $action === 'core.manage' || ($action === 'core.edit.own' && $asset === 'com_jtdemomanager.category.12'); } };
$record = (object) ['id'=>1, 'catid'=>12, 'created_by'=>7];
check('Owner can edit with category grant', DemoAuthorization::canEdit($owner, $record));
check('Owner cannot move without create permission', !DemoAuthorization::canMove($owner, $record, 13));
$record->created_by = 8;
check('Another owner is denied', !DemoAuthorization::canEdit($owner, $record));
$denied = new class { public $id = 7; public function authorise($action, $asset) { return $action === 'core.manage' || $asset === 'com_jtdemomanager'; } };
check('Resolved category DENY overrides component grant', !DemoAuthorization::permits($denied, 'core.edit', 12));
exit($failures ? 1 : 0);

