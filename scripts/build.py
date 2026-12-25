#!/usr/bin/env python3
"""Build a deterministic Joomla install archive and its SHA-256 checksum."""
from pathlib import Path
import hashlib
import xml.etree.ElementTree as ET
import zipfile
ROOT = Path(__file__).resolve().parents[1]
manifest = ET.parse(ROOT / 'jtdemomanager.xml').getroot()
version = manifest.findtext('version')
paths = [ROOT / n for n in ('LICENSE.txt', 'jtdemomanager.xml', 'script.php')]
for folder in ('administrator', 'site', 'media'):
    paths.extend(p for p in (ROOT / folder).rglob('*') if p.is_file())
package = ROOT / 'packages' / f'com_jtdemomanager-{version}.zip'
package.parent.mkdir(exist_ok=True)
with zipfile.ZipFile(package, 'w', compression=zipfile.ZIP_DEFLATED, compresslevel=9) as archive:
    for path in sorted(paths):
        entry = zipfile.ZipInfo(path.relative_to(ROOT).as_posix(), (2026, 12, 25, 0, 0, 0))
        entry.compress_type = zipfile.ZIP_DEFLATED
        entry.external_attr = 0o100644 << 16
        archive.writestr(entry, path.read_bytes())
sha = hashlib.sha256(package.read_bytes()).hexdigest()
(package.with_suffix('.zip.sha256')).write_text(f'{sha}  {package.name}\n')
# Release metadata is published separately after verifying the GitHub release ZIP.
print(f'{package.name}: {len(paths)} files, SHA-256 {sha}')
