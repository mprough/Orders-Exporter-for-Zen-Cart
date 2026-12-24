<?php

declare(strict_types=1);

if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true) {
    die('Illegal Access');
}

// Admin observers load after configuration and the menu registration functions.
class zcObserverOrdersExporterAdmin extends base
{
    public function __construct()
    {
        // Fill individual gaps after Zen Cart has loaded the active admin language.
        require_once dirname(__DIR__, 3) . '/translations.php';
        $defaults = ordersExporterLabels(true);
        foreach ($defaults as $key => $label) {
            if (!defined($key)) {
                define($key, $label);
            }
        }

        if (defined('PLUGIN_ORDERS_EXPORTER_VERSION') && !zen_page_key_exists('ordersExporter')) {
            zen_register_admin_page('ordersExporter', 'BOX_TOOLS_ORDERS_EXPORTER', 'FILENAME_ORDERS_EXPORTER', '', 'tools', 'Y', 17);
        }
    }
}
