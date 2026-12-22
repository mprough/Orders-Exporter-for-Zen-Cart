<?php

declare(strict_types=1);

if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true) {
    die('Illegal Access');
}

// These definitions must exist before Zen Cart constructs the admin menus.
// Keep the fallbacks here as well as in extra_datafiles for compatibility with
// supported Zen Cart releases and different bootstrap sequences.
if (!defined('FILENAME_ORDERS_EXPORTER')) {
    define('FILENAME_ORDERS_EXPORTER', 'orders_exporter');
}
if (!defined('BOX_TOOLS_ORDERS_EXPORTER')) {
    define('BOX_TOOLS_ORDERS_EXPORTER', 'Orders Exporter');
}
if (!defined('BOX_CONFIGURATION_ORDERS_EXPORTER')) {
    define('BOX_CONFIGURATION_ORDERS_EXPORTER', 'Orders Exporter');
}
