#!/usr/bin/env python3
"""Second pass for tools/downloads/yealink.py: fills in models whose page uses the newer layout.
  - photos: product images in the page banner, read from the page rendered by headless Chrome
  - datasheet: the "<Model>-Datasheet" file on /en/product-resource/<page slug>
Appends to docs/plan/raw/yealink/SOURCES.md. Run from the repo root after yealink.py.
"""
import html, io, re, subprocess, sys, time
from pathlib import Path
from PIL import Image
sys.path.insert(0, str(Path(__file__).parent))
from yealink import MODELS, NEW, OUT, BASE, get, absolute
MODELS = MODELS + [m for m in NEW if m not in MODELS]

rows, problems = [], []
for category, page_slug, slug in MODELS:
    page = f'{BASE}/en/product-detail/{page_slug}'
    have_photos = len(list(OUT.glob(f'{slug}-[0-9].*')))
    have_ds = (OUT / f'{slug}-datasheet.pdf').exists()
    if not have_ds:
        res = f'{BASE}/en/product-resource/{page_slug}'
        try:
            s = get(res)
            cands = re.findall(r'data-url="([^"]+\.pdf)"\s+data-name="([^"]*Datasheet[^"]*)"', s)
            model = slug.replace('yealink-', '').replace('meetingbar-', '').lower()
            pick = next((u for u, n in cands if model in n.lower().replace('-', '')), cands[0][0] if cands else None)
            if pick:
                data = get(absolute(pick), binary=True)
                if data[:4] == b'%PDF':
                    (OUT / f'{slug}-datasheet.pdf').write_bytes(data)
                    rows.append(f'| {slug}-datasheet.pdf | {absolute(pick)} | {res} | PDF | datasheet |')
                    have_ds = True
        except Exception as e:
            problems.append(f'{slug}: resource page failed ({e})')
        if not have_ds:
            problems.append(f'{slug}: no datasheet found')
    if have_photos < 3:
        try:
            dom = subprocess.run(['google-chrome', '--headless=new', '--disable-gpu', '--no-sandbox',
                                  '--virtual-time-budget=15000', '--dump-dom', page],
                                 capture_output=True, text=True, timeout=120).stdout
        except Exception as e:
            dom = ''
            problems.append(f'{slug}: chrome failed ({e})')
        i = dom.find('product-detail-banner')
        seg = dom[i:i + 8000] if i >= 0 else ''
        urls = list(dict.fromkeys(absolute(u) for u in re.findall(r'src="([^"]*attachment/product/image/[^"]+)"', seg)))
        n = have_photos
        for u in urls:
            if n >= 4:
                break
            try:
                data = get(u, binary=True)
                w, h = Image.open(io.BytesIO(data)).size
            except Exception:
                continue
            n += 1
            f = OUT / f'{slug}-{n}.{u.rsplit(".", 1)[-1].lower()}'
            f.write_bytes(data)
            rows.append(f'| {f.name} | {u} | {page} | {w}x{h} | product photo (banner) |')
        if n < 3:
            problems.append(f'{slug}: only {n} photo(s)')
    print(f'{slug}: photos {len(list(OUT.glob(f"{slug}-[0-9].*")))}, datasheet {"yes" if have_ds else "no"}', flush=True)

with open(OUT / 'SOURCES.md', 'a') as fh:
    fh.write('\n## Second pass (tools/downloads/yealink_fill.py)\n\n| File | Source URL | Page | Size | Use |\n|---|---|---|---|---|\n'
             + '\n'.join(rows) + '\n\n### Still missing\n\n' + ('\n'.join(f'- {p}' for p in problems) or '- none') + '\n')
print('\n'.join(problems) or 'nothing missing')
