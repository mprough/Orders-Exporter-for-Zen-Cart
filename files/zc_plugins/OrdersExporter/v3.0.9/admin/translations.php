<?php
declare(strict_types=1);

if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true) {
    die('Illegal Access');
}

// Merchant files survive removal of version folders. Only accept this plugin's keys.
function ordersExporterLabels(bool $menu = false): array
{
    $filename = $menu ? 'lang.orders_exporter_menu.php' : 'lang.orders_exporter.php';
    $labels = require __DIR__ . '/includes/languages/english/' . $filename;
    foreach ($labels as $key => $english) {
        if (defined($key) && is_string(constant($key)) && trim(constant($key)) !== '') {
            $labels[$key] = constant($key);
        }
    }

    $language = $_SESSION['language'] ?? '';
    if (!is_string($language) || !preg_match('/^[A-Za-z0-9_-]+$/D', $language)) {
        return $labels;
    }
    $file = dirname(__DIR__, 2) . '/languages/' . $language
        . ($menu ? '/extra_definitions/' : '/') . $filename;
    if (!is_file($file) || !is_readable($file)) {
        return $labels;
    }
    try {
        $custom = (static function (string $path) { return require $path; })($file);
    } catch (Throwable $error) {
        return $labels;
    }
    if (is_array($custom)) {
        foreach ($labels as $key => $fallback) {
            if (is_string($custom[$key] ?? null) && trim($custom[$key]) !== '') {
                $labels[$key] = $custom[$key];
            }
        }
    }
    return $labels;
}
