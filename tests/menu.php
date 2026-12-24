<?php
declare(strict_types=1);

$releaseVersion = require __DIR__ . '/release.php';
define('IS_ADMIN_FLAG', true);
class base {}
$admin = dirname(__DIR__) . '/files/zc_plugins/OrdersExporter/v' . $releaseVersion . '/admin';
require $admin . '/includes/functions/extra_functions/orders_exporter_menu.php';
if (defined('BOX_TOOLS_ORDERS_EXPORTER') || defined('BOX_CONFIGURATION_ORDERS_EXPORTER')) {
    throw new RuntimeException('Menu text loaded before language selection');
}
define('BOX_CONFIGURATION_ORDERS_EXPORTER', 'Configuration traduite');
require $admin . '/includes/classes/observers/auto.orders_exporter_admin.php';
new zcObserverOrdersExporterAdmin();
if (BOX_CONFIGURATION_ORDERS_EXPORTER !== 'Configuration traduite' || BOX_TOOLS_ORDERS_EXPORTER !== 'Orders Exporter') {
    throw new RuntimeException('Missing translation or English fallback');
}
$english = require $admin . '/includes/languages/english/lang.orders_exporter.php';
if ($english['TEXT_ORDERS_EXPORTER_VERSION_LABEL'] !== 'Version' || isset($english['TEXT_VERSION'])) {
    throw new RuntimeException('Version number must stay outside translation files');
}
