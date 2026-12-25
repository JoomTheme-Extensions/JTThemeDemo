from pathlib import Path
import hashlib, re, zipfile, xml.etree.ElementTree as ET
root=Path('.')
manifest=ET.parse('jtdemomanager.xml').getroot(); version=manifest.findtext('version')
base='https://raw.githubusercontent.com/JoomTheme-Extensions/JTThemeDemo/main/updates/'
assert manifest.findtext('updateservers/server')==base+'update.xml'
assert manifest.findtext('changelogurl')==base+'changelog.xml'
package=root/'packages'/f'com_jtdemomanager-{version}.zip'
assert hashlib.sha256(package.read_bytes()).hexdigest()==package.with_suffix('.zip.sha256').read_text().split()[0]
with zipfile.ZipFile(package) as z:
 assert z.testzip() is None
 for n in z.namelist():assert z.read(n)==(root/n).read_bytes(),n
 assert 'jtdemomanager.xml' in z.namelist()
 assert not any(n.startswith(('tests/','updates/','.github/','packages/')) for n in z.namelist())
for p in root.rglob('*.xml'):ET.parse(p)
for part in ['site','administrator']:
 def keys(lang):return set(re.findall(r'^([A-Z][A-Z0-9_]+)=',(root/part/'language'/lang/'com_jtdemomanager.ini').read_text(),re.M))
 assert keys('tr-TR')==keys('en-GB')
for driver in ['mysql','postgresql']:
 migration=(root/f'administrator/sql/updates/{driver}/0.8.12.sql').read_text()
 assert "SET DEFAULT 'restricted'" in migration
 assert 'UPDATE ' not in migration
print('PASS: package bytes, checksums, XML, manifest URLs, migration defaults and language parity')

