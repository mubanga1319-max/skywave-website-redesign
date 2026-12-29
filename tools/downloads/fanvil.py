#!/usr/bin/env python3
"""Download Fanvil models, official photos and datasheet links from fanvil.com.

Writes docs/plan/raw/fanvil/{<slug>-<n>.<ext>, MODELS.md, SOURCES.md}, then builds only the Fanvil
website images and app/data/products/fanvil.json (other brands are left untouched).
Run from the repo root: python3 tools/downloads/fanvil.py
"""
import html, json, re, sys, time, urllib.parse, urllib.request
from pathlib import Path

BASE = 'https://www.fanvil.com'
RAW = Path('docs/plan/raw/fanvil')
# (page id, series folder, model name)
MODELS = [
    ('9348', 'v series ip phone', 'V50P'), ('9349', 'v series ip phone', 'V60P'),
    ('9015', 'v series ip phone', 'V62G'), ('7301', 'v series ip phone', 'V64'),
    ('7300', 'v series ip phone', 'V65'), ('7299', 'v series ip phone', 'V67'),
    ('7489', 'xu', 'X3U Pro'), ('5048', 'xu', 'X5U'), ('5040', 'x', 'X210'), ('5038', 'x', 'X2P'),
    ('8366', 'h xiliejiudianhuaji', 'H1'), ('5058', 'h xiliejiudianhuaji', 'H3W'),
]


def get(path):
    url = BASE + urllib.parse.quote(path)
    req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
    for attempt in range(5):
        try:
            return urllib.request.urlopen(req, timeout=60).read()
        except OSError:  # the site is sometimes slow: wait and try again
            if attempt == 4:
                raise
            time.sleep(5 * (attempt + 1))


def records(series):
    """{page id: (data, page path)} from the model list embedded in a product page."""
    index = get(f'/products/p1/{series}/index.html').decode('utf-8', 'replace')
    links = {l.rsplit('/', 1)[1][:-5]: l for l in re.findall(r'href="(/products/p1/[^"]+/\d{8}/\d+\.html)"', index)}
    page = get(sorted(links.values())[0]).decode('utf-8', 'replace')
    out, dec = {}, json.JSONDecoder()
    for m in re.finditer(r'productlist\.push\(', page):
        d = dec.raw_decode(page, m.end())[0]
        if d['id'] in links:
            out[d['id']] = (d, links[d['id']])
    return out


def main():
    RAW.mkdir(parents=True, exist_ok=True)
    cache, models, sources = {}, [], []
    for pid, series, name in MODELS:
        cache.setdefault(series, records(series))
        d, link = cache[series][pid]
        slug = 'fanvil-' + name.lower().replace(' ', '-')
        page = BASE + urllib.parse.quote(link)
        images = [x.split('$$')[0] for x in d['largimg'].split('|') if x][:4]
        for n, img in enumerate(images, 1):
            file = f'{slug}-{n}{Path(img).suffix.lower()}'
            (RAW / file).write_bytes(get(img))
            sources.append(f'| {file} | {BASE}{img} |')
        pdf = d['morefiles'].split('$$')[0]
        if pdf.lower().endswith('.pdf'):
            sources.append(f'| {slug}-datasheet.pdf | {BASE}{urllib.parse.quote(pdf)} |')
        text = html.unescape(re.sub(r'<[^>]+>', ' ', d['summary']))
        text = re.sub(r'\s+', ' ', text).replace('|', '/').strip()
        models.append(f'| IP desk phones | {name} | {slug} | {page} | {text} |')
        print(slug, len(images), 'photos')
    (RAW / 'MODELS.md').write_text('# Fanvil models (task 1.1)\n\nSource: fanvil.com, read by tools/downloads/fanvil.py. '
                                   'No prices.\n\n| Category | Model | Slug | Official product page | Description (manufacturer) |\n'
                                   '|---|---|---|---|---|\n' + '\n'.join(models) + '\n')
    (RAW / 'SOURCES.md').write_text('# Fanvil file sources\n\n| File | URL |\n|---|---|\n' + '\n'.join(sources) + '\n')
    build()


def build():
    """Run the shared photo and data steps for Fanvil only."""
    sys.path.insert(0, str(Path(__file__).resolve().parent))
    import build_products, process_photos
    index_file = process_photos.OUT / 'photos.json'
    before = json.loads(index_file.read_text())
    process_photos.BRANDS = ['fanvil']
    process_photos.main()
    index_file.write_text(json.dumps({**before, **json.loads(index_file.read_text())}, indent=1))
    build_products.BRANDS = [('fanvil', 'Fanvil')]
    build_products.main()


if __name__ == '__main__':
    main()
