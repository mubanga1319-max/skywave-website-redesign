#!/usr/bin/env python3
"""Add the Yeastar S-Series PBXs (S20, S50, S412) to docs/plan/raw/yeastar/ (user request, 18 Dec).
Photos: <model>-voip-pbx-<a|b|c...>.png on each model page; datasheet: the shared S-Series PDF.
Appends rows to MODELS.md and SOURCES.md. Run from the repo root."""
import html, io, re, time, urllib.request
from pathlib import Path
from PIL import Image

BASE, OUT = 'https://www.yeastar.com', Path('docs/plan/raw/yeastar')
UA = 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/131 Safari/537.36'
MODELS = ['s50']  # s20 and s412 were added on earlier runs


def get(url, binary=False):
    # curl, not urllib: the site serves a short placeholder page to Python's client
    import subprocess
    r = subprocess.run(['curl', '-sL', '--compressed', '--fail', '-m', '60', '-A', UA, url], capture_output=True, check=True).stdout
    time.sleep(1)
    return r if binary else r.decode('utf-8', 'ignore')


models, sources, ds_done = [], [], False
for m in MODELS:
    page = f'{BASE}/{m}-voip-pbx/'
    s = get(page)
    name = f'S{m[1:]}'
    desc = re.search(r'name="description" content="([^"]*)"', s)
    models.append(f'| IP PBX / phone system (S-Series) | {name} | {m} | {page} | {html.unescape(desc.group(1)) if desc else ""} |')
    n = 0
    for u in dict.fromkeys(re.findall(rf'(/wp-content/uploads/[^" ]*/{m}-voip-pbx-[a-z0-9]\.png)', s)):
        data = get(BASE + u, binary=True)
        w, h = Image.open(io.BytesIO(data)).size
        n += 1
        (OUT / f'{m}-{n}.png').write_bytes(data)
        sources.append(f'| {m}-{n}.png | {BASE + u} | {page} | {w}x{h} | product photo |')
    ds = re.search(r'href="([^"]+S_Series[^"]+\.pdf)"', s)
    if ds:
        data = get(BASE + ds.group(1) if ds.group(1).startswith('/') else ds.group(1), binary=True)
        if data[:4] == b'%PDF':
            (OUT / f'{m}-datasheet.pdf').write_bytes(data)
            sources.append(f'| {m}-datasheet.pdf | {BASE + ds.group(1)} | {page} | PDF | datasheet (shared S-Series) |')
    print(f'{name}: {n} photos, datasheet {"yes" if ds else "no"}')

with open(OUT / 'MODELS.md', 'a') as f:
    f.write('\n## Added 18 Dec (user request): S-Series\n\n| Category | Model | Slug | Official product page | Description |\n|---|---|---|---|---|\n' + '\n'.join(models) + '\n')
with open(OUT / 'SOURCES.md', 'a') as f:
    f.write('\n## S-Series (tools/downloads/yeastar_s.py)\n\n| File | Source URL | Page | Size | Notes |\n|---|---|---|---|---|\n' + '\n'.join(sources) + '\n')
