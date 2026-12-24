<?php
declare(strict_types=1);

define('IS_ADMIN_FLAG', true);
$version = require __DIR__ . '/release.php';
$source = dirname(__DIR__) . "/files/zc_plugins/OrdersExporter/v$version/admin";
$root = sys_get_temp_dir() . '/oe-' . bin2hex(random_bytes(8));
$admin = $root . '/v99/admin';
$lang = $root . '/languages/fr_CA';
$defaults = $admin . '/includes/languages/english';
mkdir($defaults, 0700, true);
mkdir($lang . '/extra_definitions', 0700, true);
copy($source . '/translations.php', $admin . '/translations.php');
foreach (glob($source . '/includes/languages/english/lang.*.php') as $file) {
    copy($file, $defaults . '/' . basename($file));
}
require $admin . '/translations.php';
try {
    $_SESSION['language'] = 'fr_CA';
    $file = $lang . '/lang.orders_exporter.php';
    file_put_contents($file, "<?php return ['HEADING_TITLE'=>'Commandes','TEXT_VERSION'=>'wrong','BUTTON_DOWNLOAD_EXPORT'=>[]];");
    file_put_contents($lang . '/extra_definitions/lang.orders_exporter_menu.php', "<?php return ['BOX_TOOLS_ORDERS_EXPORTER'=>'Outils'];");
    $page = ordersExporterLabels();
    $menu = ordersExporterLabels(true);
    if ($page['HEADING_TITLE'] !== 'Commandes' || isset($page['TEXT_VERSION'])
        || $page['BUTTON_DOWNLOAD_EXPORT'] !== 'Download export'
        || $menu['BOX_TOOLS_ORDERS_EXPORTER'] !== 'Outils'
        || $menu['BOX_CONFIGURATION_ORDERS_EXPORTER'] !== 'Orders Exporter') {
        throw new RuntimeException('Shared translations or fallback failed');
    }
    foreach (['english', '../fr_CA', null, []] as $language) {
        $_SESSION['language'] = $language;
        if (ordersExporterLabels()['HEADING_TITLE'] !== 'Orders Exporter') {
            throw new RuntimeException('Invalid language selection');
        }
    }
    $_SESSION['language'] = 'fr_CA';
    file_put_contents($file, '<?php return [');
    if (ordersExporterLabels()['HEADING_TITLE'] !== 'Orders Exporter') {
        throw new RuntimeException('Malformed translation broke fallback');
    }
} finally {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($files as $entry) {
        $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
    }
    rmdir($root);
}
