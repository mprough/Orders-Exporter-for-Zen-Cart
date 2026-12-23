#!/usr/bin/env python3
"""Build one version of the Zen Cart repository distribution."""
from pathlib import Path
import re
import sys
import zipfile

ROOT = Path(__file__).resolve().parents[1]
KEY = 'OrdersExporter'
history = (ROOT / 'CHANGELOG.md').read_text()
VERSION = re.search(r'^## (\d+\.\d+\.\d+) - ', history, re.M)[1]
PLUGIN_ID = 560
PLUGIN = ROOT / 'files' / 'zc_plugins' / KEY / ('v' + VERSION)
manifest = (PLUGIN / 'manifest.php').read_text()
ids = re.findall(r"'pluginId'\s*=>\s*(\d+)\s*,", manifest)
versions = re.findall(r"'pluginVersion'\s*=>\s*'([^']+)'", manifest)
if ids != [str(PLUGIN_ID)] or versions != ['v' + VERSION]:
    raise SystemExit('Manifest ID or version mismatch')
installer = (PLUGIN / 'Installer' / 'ScriptedInstaller.php').read_text()
if "public string $version = '" + VERSION + "'" not in installer:
    raise SystemExit('Installer version mismatch')

target = Path(sys.argv[1]) if len(sys.argv) > 1 else ROOT / 'dist' / ('Orders-Exporter-v' + VERSION + '.zip')
target.parent.mkdir(parents=True, exist_ok=True)
readme = (ROOT / 'README.md').read_text()
for heading in re.findall(r'^## (.*)$', history, re.M)[:4]:
    if '### ' + heading not in readme:
        raise SystemExit('README history differs from CHANGELOG: ' + heading)
download = 'https://github.com/mprough/Orders-Exporter-for-Zen-Cart/raw/refs/heads/main/dist/Orders-Exporter-v' + VERSION + '.zip'
if download not in readme:
    raise SystemExit('README needs an absolute link to the current release ZIP')
previous = re.findall(r'^## ([0-9.]+) - ', history, re.M)[1]
for guide in [readme, (ROOT / 'docs/INSTALLATION.md').read_text()]:
    if 'through v' + previous not in guide:
        raise SystemExit('Upgrade steps must include the previous version')
paths = list(PLUGIN.rglob('*')) + list((ROOT / 'docs').rglob('*'))
paths += [ROOT / n for n in ['README.md', 'CHANGELOG.md', 'LICENSE', 'NOTICE.md', 'SECURITY.md']]
with zipfile.ZipFile(target, 'w', zipfile.ZIP_DEFLATED) as archive:
    for path in sorted(set(paths)):
        if path.is_file():
            archive.write(path, str(path.relative_to(ROOT)).replace('files/zc_plugins/', 'catalog/zc_plugins/'))
with zipfile.ZipFile(target) as archive:
    names = archive.namelist()
    manifests = [name for name in names if name.endswith('/manifest.php')]
    if archive.testzip() is not None or manifests != ['catalog/zc_plugins/OrdersExporter/v' + VERSION + '/manifest.php']:
        raise SystemExit('Archive integrity or manifest count failed')
    if any(name.startswith('catalog/') and not name.startswith('catalog/zc_plugins/OrdersExporter/v' + VERSION + '/') for name in names):
        raise SystemExit('Archive contains an unexpected installation path')
    if any(name.endswith('.zip') or '/.git/' in name for name in names):
        raise SystemExit('Archive contains a nested archive or Git metadata')
print(str(target))
