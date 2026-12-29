#!/usr/bin/env python3
"""Download official Yealink product photos, datasheets and large scene images (task 1.3, D2).

Reads each product page on yealink.com and takes:
  - gallery photos (class temp15-swiper-img)        -> docs/plan/raw/yealink/<slug>-<n>.<ext>
  - the "<model> Datasheet" PDF                      -> docs/plan/raw/yealink/<slug>-datasheet.pdf
  - large scene/background photos (>= 1600 px wide) -> docs/plan/raw/hero/yealink-<slug>-<n>.jpg (candidates)
and writes MODELS.md and SOURCES.md. Needs only Python 3 and Pillow. Run from the repo root:
    python3 tools/downloads/yealink.py
"""
import html, io, re, sys, time, urllib.request
from pathlib import Path

try:
    from PIL import Image
except ImportError:
    Image = None

BASE = 'https://www.yealink.com'
UA = 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131 Safari/537.36'
OUT = Path('docs/plan/raw/yealink')
HERO = Path('docs/plan/raw/hero')

# (category, page slug on yealink.com, our slug)
MODELS = [
    ('IP desk phones', 'ip-phone-t31p', 'yealink-t31p'),
    ('IP desk phones', 'ip-phone-t33g', 'yealink-t33g'),
    ('IP desk phones', 'ip-phone-t43u', 'yealink-t43u'),
    ('IP desk phones', 'ip-phone-t46u', 'yealink-t46u'),
    ('IP desk phones', 'ip-phone-t54w', 'yealink-t54w'),
    ('IP desk phones', 'ip-phone-t57w', 'yealink-t57w'),
    ('IP desk phones', 'ip-phone-t74u', 'yealink-t74u'),
    ('IP desk phones', 'ip-phone-t88w', 'yealink-t88w'),
    ('DECT / cordless', 'dect-phone-w73p', 'yealink-w73p'),
    ('DECT / cordless', 'dect-phone-w79p', 'yealink-w79p'),
    ('Conference phones', 'conference-phone-cp925', 'yealink-cp925'),
    ('Conference phones', 'conference-phone-cp965', 'yealink-cp965'),
    ('Video conferencing', 'microsoft-teams-rooms-meetingbar-a50', 'yealink-meetingbar-a50'),
]
# Added 18 Dec (user request): lower-level desk phones. Run: python3 tools/downloads/yealink.py --new
NEW = [
    ('IP desk phones', 'ip-phone-t30p', 'yealink-t30p'),
    ('IP desk phones', 'ip-phone-t31g', 'yealink-t31g'),
    ('IP desk phones', 'ip-phone-t31w', 'yealink-t31w'),
    ('IP desk phones', 'ip-phone-t34w', 'yealink-t34w'),
    ('IP desk phones', 'ip-phone-t42u', 'yealink-t42u'),
    ('IP desk phones', 'ip-phone-t44u', 'yealink-t44u'),
    ('IP desk phones', 'ip-phone-t44w', 'yealink-t44w'),
    ('IP desk phones', 'ip-phone-t53w', 'yealink-t53w'),
]
ONLY_NEW = '--new' in sys.argv
if not ONLY_NEW:
    MODELS = MODELS + NEW
MAX_PHOTOS = 4


def get(url, binary=False):
    req = urllib.request.Request(url, headers={'User-Agent': UA, 'Accept-Encoding': 'identity'})
    with urllib.request.urlopen(req, timeout=60) as r:
        data = r.read()
    time.sleep(1)  # be polite to the server
    return data if binary else data.decode('utf-8', 'ignore')


def absolute(u):
    u = html.unescape(u)
    return 'https:' + u if u.startswith('//') else (BASE + u if u.startswith('/') else u)


def size_of(data):
    if not Image:
        return None
    try:
        return Image.open(io.BytesIO(data)).size
    except Exception:
        return None


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    HERO.mkdir(parents=True, exist_ok=True)
    models_rows, source_rows, problems = [], [], []
    for category, page_slug, slug in (NEW if ONLY_NEW else MODELS):
        page = f'{BASE}/en/product-detail/{page_slug}'
        try:
            s = get(page)
        except Exception as e:
            problems.append(f'{slug}: page failed ({e})')
            continue
        title = re.search(r'<title>(.*?)</title>', s, re.S)
        name = html.unescape(title.group(1)).split('|')[0].split('-')[0].strip() if title else slug
        desc = re.search(r'<meta name="description" content="([^"]*)"', s)
        desc = html.unescape(desc.group(1)).strip() if desc else ''
        models_rows.append(f'| {category} | {name} | {slug} | {page} | {desc} |')

        # gallery photos
        gallery = []
        for m in re.finditer(r'class="[^"]*temp15-swiper-img[^"]*"[^>]*?src="([^"]+)"|src="([^"]+)"[^>]*?class="[^"]*temp15-swiper-img', s):
            u = absolute(m.group(1) or m.group(2))
            if u not in gallery:
                gallery.append(u)
        n = 0
        for u in gallery[:MAX_PHOTOS]:
            try:
                data = get(u, binary=True)
            except Exception as e:
                problems.append(f'{slug}: photo failed {u} ({e})')
                continue
            dim = size_of(data)
            if Image and dim is None:
                problems.append(f'{slug}: not an image {u}')
                continue
            n += 1
            ext = u.rsplit('.', 1)[-1].lower()
            f = OUT / f'{slug}-{n}.{ext}'
            f.write_bytes(data)
            source_rows.append(f'| {f.name} | {u} | {page} | {dim[0]}x{dim[1] if dim else "?"} | product photo |' if dim else f'| {f.name} | {u} | {page} | ? | product photo |')
        if n < 3:
            problems.append(f'{slug}: only {n} gallery photo(s)')

        # datasheet: the link right after the text "<model> Datasheet"
        ds = re.search(r'Datasheet\s*</[^>]+>\s*(?:<[^>]+>\s*)*?<a[^>]+href="([^"]+\.pdf)"', s) or \
             re.search(r'Datasheet[^<]{0,80}<a[^>]+href="([^"]+\.pdf)"', s)
        if not ds:
            idx = s.find('Datasheet')
            m = re.search(r'href="([^"]+\.pdf)"', s[idx:idx + 2000]) if idx >= 0 else None
            ds = m
        if ds:
            u = absolute(ds.group(1))
            try:
                data = get(u, binary=True)
                if data[:4] == b'%PDF':
                    f = OUT / f'{slug}-datasheet.pdf'
                    f.write_bytes(data)
                    source_rows.append(f'| {f.name} | {u} | {page} | PDF | datasheet |')
                else:
                    problems.append(f'{slug}: datasheet link is not a PDF')
            except Exception as e:
                problems.append(f'{slug}: datasheet failed ({e})')
        else:
            problems.append(f'{slug}: no datasheet link found')

        # large scene images: homepage candidates (skipped with --new)
        h = 0
        for u in [] if ONLY_NEW else dict.fromkeys(absolute(x) for x in re.findall(r'(https?://www\.yealink\.com/website-service/attachment/product/image/[^"\')\s]+\.jpg)', s)):
            try:
                data = get(u, binary=True)
            except Exception:
                continue
            dim = size_of(data)
            if dim and dim[0] >= 1600:
                h += 1
                f = HERO / f'yealink-{slug.replace("yealink-", "")}-{h}.jpg'
                f.write_bytes(data)
                source_rows.append(f'| ../hero/{f.name} | {u} | {page} | {dim[0]}x{dim[1]} | hero candidate (check for people and baked-in text) |')
        print(f'{slug}: {n} photos, datasheet {"yes" if ds else "no"}, {h} large scene images', flush=True)

    if ONLY_NEW:
        with open(OUT / 'MODELS.md', 'a') as f:
            f.write('\n## Added 18 Dec (user request): lower-level desk phones\n\n| Category | Model | Slug | Official product page | Description (manufacturer) |\n|---|---|---|---|---|\n' + '\n'.join(models_rows) + '\n')
        with open(OUT / 'SOURCES.md', 'a') as f:
            f.write('\n## Lower-level desk phones (yealink.py --new)\n\n| File | Source URL | Page | Size | Use |\n|---|---|---|---|---|\n' + '\n'.join(source_rows) + '\n')
        print('\n'.join(problems) or 'no problems')
        return
    (OUT / 'MODELS.md').write_text(
        '# Yealink: proposed models (task 1.1)\n\nSource: yealink.com product pages, read by tools/downloads/yealink.py. '
        'Description = the page\'s own meta description. No prices.\n\n'
        '| Category | Model | Slug | Official product page | Description (manufacturer) |\n|---|---|---|---|---|\n'
        + '\n'.join(models_rows) + '\n')
    (OUT / 'SOURCES.md').write_text(
        '# Yealink: downloaded files\n\nAll from yealink.com. No usage terms are stated on the product pages.\n\n'
        '| File | Source URL | Page | Size | Use |\n|---|---|---|---|---|\n' + '\n'.join(source_rows) + '\n\n'
        '## Problems\n\n' + ('\n'.join(f'- {p}' for p in problems) or '- none') + '\n')
    print('\n'.join(problems) or 'no problems')


if __name__ == '__main__':
    sys.exit(main())
