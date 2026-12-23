<?php

declare(strict_types=1);

if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true) {
    die('Illegal Access');
}

// Only the route is needed here. Menu text must wait for the active language.
if (!defined('FILENAME_ORDERS_EXPORTER')) {
    define('FILENAME_ORDERS_EXPORTER', 'orders_exporter');
}
