#!/usr/bin/env python3
"""Find large CC0 / public-domain photos of people at work for the homepage, Services and Solutions.

Uses the Openverse API (no key needed). Only licences cc0 and pdm (public domain): free for business use,
no credit required. Saves candidates to docs/plan/raw/people/, writes SOURCES.md and a contact sheet
docs/plan/raw/people/contact-sheet.jpg to choose from. Run from the repo root:
    python3 tools/downloads/people_photos.py
"""
import io, json, sys, time, urllib.parse, urllib.request
from pathlib import Path
from PIL import Image, ImageDraw

OUT = Path('docs/plan/raw/people')
UA = 'website-image-research/1.0'
MIN_WIDTH = 1600
# Only photo libraries that check their own licences (Flickr is left out: uploads there are sometimes
# re-posted with a wrong licence). Same libraries as the existing Solutions/Cybersecurity banners.
SOURCES = 'stocksnap,rawpixel'
PER_QUERY = 4
QUERIES = [
    ('home', 'call center agent headset'),
    ('home', 'african business team office'),
    ('home', 'customer service headset smiling'),
    ('home', 'business team meeting'),
    ('home', 'receptionist phone office'),
    ('services', 'IT technician server room'),
    ('services', 'network engineer cables'),
    ('services', 'video conference meeting room'),
    ('solutions', 'people working laptops office'),
    ('solutions', 'cyber security computer'),
]


def get(url, binary=False):
    req = urllib.request.Request(url, headers={'User-Agent': UA})
    with urllib.request.urlopen(req, timeout=60) as r:
        data = r.read()
    time.sleep(1)
    return data if binary else json.loads(data)


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    rows, thumbs, seen = [], [], set()
    for use, q in QUERIES:
        params = urllib.parse.urlencode({'q': q, 'license': 'cc0,pdm', 'category': 'photograph',
                                         'source': SOURCES,
                                         'aspect_ratio': 'wide', 'page_size': 20})
        results = None
        for attempt in range(4):  # anonymous use is rate-limited: wait and retry
            try:
                results = get('https://api.openverse.org/v1/images/?' + params)['results']
                break
            except Exception as e:
                print(f'{q}: search failed ({e}), waiting', flush=True)
                time.sleep(30 * (attempt + 1))
        if results is None:
            continue
        time.sleep(10)
        got = 0
        for r in results:
            if got >= PER_QUERY:
                break
            if r['id'] in seen or (r.get('width') and r['width'] < MIN_WIDTH):
                continue
            seen.add(r['id'])
            try:
                data = get(r['url'], binary=True)
                im = Image.open(io.BytesIO(data)).convert('RGB')
            except Exception:
                continue
            if im.width < MIN_WIDTH:
                continue
            got += 1
            n = len(thumbs) + 1
            name = f'{n:02d}-{use}.jpg'
            im.save(OUT / name, quality=90)
            rows.append(f"| {name} | {use} | {q} | {r.get('title') or ''} | {r.get('creator') or ''} | "
                        f"{r['license'].upper()} | {r.get('foreign_landing_url') or r['url']} | {im.width}x{im.height} |")
            t = im.copy()
            t.thumbnail((400, 260))
            thumbs.append((n, use, t))
        print(f'{q}: {got} photos', flush=True)

    (OUT / 'SOURCES.md').write_text(
        '# People photos (CC0 / public domain) for homepage, Services and Solutions\n\n'
        'Found with the Openverse API by tools/downloads/people_photos.py. CC0 and PDM need no credit. '
        'Libraries: StockSnap and Rawpixel public domain only. Before publishing a photo: open its source page and '
        'confirm the licence is still CC0/public domain; avoid famous people, visible brand logos and anything '
        'that suggests the people endorse Skywave.\n\n'
        '| File | For | Search | Title | Creator | Licence | Source page | Size |\n|---|---|---|---|---|---|---|---|\n'
        + '\n'.join(rows) + '\n')

    if not thumbs:
        print('no photos found')
        return 1
    cols, w, h = 5, 400, 290
    sheet = Image.new('RGB', (cols * w, ((len(thumbs) + cols - 1) // cols) * h), 'white')
    d = ImageDraw.Draw(sheet)
    for i, (n, use, t) in enumerate(thumbs):
        x, y = (i % cols) * w, (i // cols) * h
        sheet.paste(t, (x, y))
        d.rectangle([x, y + 262, x + 120, y + 286], fill='black')
        d.text((x + 6, y + 266), f'#{n:02d} {use}', fill='white')
    sheet.save(OUT / 'contact-sheet.jpg', quality=80)
    print(f'{len(thumbs)} photos; contact sheet saved')


if __name__ == '__main__':
    sys.exit(main())
