#!/usr/bin/env python3
"""Task 1.6 (first pass): build the product data the pages read, from the downloads.

Reads docs/plan/raw/<brand>/MODELS.md and SOURCES.md and public/images/products/photos.json, writes
app/data/products/<brand>.json. Only products with at least one photo are included.
Fields: slug, brand, name, type, cards (which Products-page cards show it), summary, photos,
datasheet (official manufacturer URL), page (official product page).
Hand-written content (benefits, who it is for, specs) is kept in app/data/products/content/<slug>.json
and is never overwritten by this script. Run from the repo root:
    python3 tools/downloads/build_products.py
"""
import json, re
from pathlib import Path

RAW = Path('docs/plan/raw')
OUT = Path('app/data/products')
# Order decided 18 Dec: Yealink and Yeastar first, Fanvil third
BRANDS = [('yealink', 'Yealink'), ('yeastar', 'Yeastar'), ('fanvil', 'Fanvil'),
          ('grandstream', 'Grandstream'), ('sangoma', 'Sangoma')]


def product_type(category):
    c = category.lower()
    if 'pbx' in c or 'phone system' in c:
        return 'pbx'
    if 'gateway' in c or 'ata' in c:
        return 'gateway'
    if 'conferenc' in c or 'video' in c:
        return 'conference'
    if 'headset' in c:
        return 'headset'
    if 'dect' in c or 'cordless' in c:
        return 'cordless'
    return 'desk-phone'


def cards_for(brand, name, ptype):
    cards = {'pbx': ['pbx'], 'gateway': ['gateways'], 'conference': ['conferencing'],
             'headset': ['call-center'], 'cordless': ['ip-phones'], 'desk-phone': ['ip-phones']}[ptype]
    # Call Center card: the Yeastar P-Series (call-centre features) and headsets (decision 18 Dec)
    if brand == 'yeastar' and re.match(r'P5\d\d', name):
        cards = cards + ['call-center']
    return cards


def short(text, limit=120):
    text = re.sub(r'\s+', ' ', text).strip()
    first = re.split(r'(?<=[.!?])\s', text)[0]
    if len(first) <= limit:
        return first
    return text[:limit].rsplit(' ', 1)[0].rstrip(',;:') + '…'


def nice_name(brand, raw):
    if brand == 'yealink' and raw.startswith('yealink-'):
        n = raw[len('yealink-'):].upper()
        return n.replace('MEETINGBAR-', 'MeetingBar ')
    return re.sub(r'\s*\((?:DECT base station|Wi-Fi cordless|ATA|FXS|FXO|DECT base and handset)\)', '', raw).strip()


def main():
    photos = json.loads((Path('public/images/products/photos.json')).read_text())
    OUT.mkdir(parents=True, exist_ok=True)
    total = 0
    for brand, label in BRANDS:
        models_md = RAW / brand / 'MODELS.md'
        if not models_md.exists():
            continue
        sources = (RAW / brand / 'SOURCES.md').read_text()
        items, seen = [], set()
        for line in models_md.read_text().splitlines():
            c = [x.strip() for x in line.split('|')]
            if len(c) < 6 or c[1] in ('Category', '') or c[1].startswith('-'):
                continue
            slug = c[3] if c[3].startswith(brand) else f'{brand}-{c[3]}'
            if slug in seen or slug not in photos:
                continue
            seen.add(slug)
            name = nice_name(brand, c[2])
            ptype = product_type(c[1])
            ds = re.search(r'\| ' + re.escape(c[3]) + r'-datasheet\.pdf \| (\S+) \|', sources) or \
                 re.search(r'\| ' + re.escape(slug) + r'-datasheet\.pdf \| (\S+) \|', sources)
            items.append({
                'slug': slug,
                'brand': brand,
                'brand_name': label,
                'name': name,
                'type': ptype,
                'cards': cards_for(brand, name, ptype),
                'summary': short(c[5]),
                'photos': photos[slug],
                'datasheet': ds.group(1) if ds else None,
                'page': c[4],
            })
        (OUT / f'{brand}.json').write_text(json.dumps(items, indent=1, ensure_ascii=False) + '\n')
        total += len(items)
        print(f'{label}: {len(items)} products')
    print(f'total {total}')


if __name__ == '__main__':
    main()
