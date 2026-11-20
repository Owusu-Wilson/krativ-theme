#!/usr/bin/env python3
"""After npm run build and composer install, package runtime files only."""
from pathlib import Path
import json
import sys
import zipfile

root = Path(__file__).resolve().parent.parent
output = Path(sys.argv[1] if len(sys.argv) > 1 else f'/tmp/{root.name}.zip')
required = ['vendor/autoload.php', 'vendor/composer/platform_check.php', 'dist/.vite/manifest.json']
for name in required:
    if not (root / name).is_file():
        raise SystemExit(f'Missing {name}. Install Composer dependencies and build assets first.')
manifest = json.loads((root / 'dist/.vite/manifest.json').read_text())
for entry in manifest.values():
    for name in [entry['file'], *entry.get('css', [])]:
        if not (root / 'dist' / name).is_file():
            raise SystemExit(f'Missing built asset: {name}')
# An allowlist keeps deployment secrets, Git history and local configuration out.
directories = ['assets', 'app', 'acf-json', 'blocks', 'template-parts', 'templates', 'dist', 'vendor']
files = list(root.glob('*.php'))
files += [root / name for name in ['style.css', 'theme.json', 'screenshot.png', 'LICENSE', 'composer.json', 'composer.lock']]
for directory in directories:
    files += [p for p in (root / directory).rglob('*') if p.is_file() and not p.is_symlink()]
with zipfile.ZipFile(output, 'w', zipfile.ZIP_DEFLATED) as archive:
    for path in sorted(set(files)):
        archive.write(path, Path(root.name) / path.relative_to(root))
print(f'Built {output} with {len(set(files))} runtime files; dependencies and compiled assets included.')
