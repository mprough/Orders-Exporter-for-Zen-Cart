#!/usr/bin/env bash

set -euo pipefail

root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
version="$(php -r 'echo require $argv[1];' "$root/tests/release.php")"
plugin="$root/files/zc_plugins/OrdersExporter/v$version"

required=(
  "$plugin/manifest.php"
  "$plugin/filenames.php"
  "$plugin/Installer/ScriptedInstaller.php"
  "$plugin/Installer/languages/english/main.php"
  "$plugin/admin/orders_exporter.php"
  "$plugin/admin/includes/extra_datafiles/orders_exporter.php"
  "$plugin/admin/includes/functions/extra_functions/orders_exporter_menu.php"
  "$plugin/admin/includes/languages/english/lang.orders_exporter.php"
  "$plugin/admin/includes/languages/english/lang.orders_exporter_menu.php"
)

for file in "${required[@]}"; do
  test -f "$file" || { echo "Missing required file: $file" >&2; exit 1; }
done

php -r "define('IS_ADMIN_FLAG', true); require '$plugin/admin/includes/extra_datafiles/orders_exporter.php'; require '$plugin/filenames.php'; exit(FILENAME_ORDERS_EXPORTER === 'orders_exporter' ? 0 : 1);"
grep -q "define('FILENAME_ORDERS_EXPORTER', 'orders_exporter')" "$plugin/filenames.php"
grep -q "define('FILENAME_ORDERS_EXPORTER', 'orders_exporter')" "$plugin/admin/includes/extra_datafiles/orders_exporter.php"
grep -q "zen_page_key_exists('ordersExporter')" "$plugin/admin/includes/classes/observers/auto.orders_exporter_admin.php"
grep -q "'BOX_TOOLS_ORDERS_EXPORTER' => 'Orders Exporter'" "$plugin/admin/includes/languages/english/lang.orders_exporter_menu.php"

php "$root/tests/menu.php"
php "$root/tests/translations.php"
php -r 'define("IS_ADMIN_FLAG", true); $m = require $argv[1]; if ($m["pluginId"] !== 560 || $m["pluginVersion"] !== "v" . $argv[2]) { fwrite(STDERR, "Manifest ID or version mismatch\n"); exit(1); }' "$plugin/manifest.php" "$version"
echo 'Package checks passed.'
