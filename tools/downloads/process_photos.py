#!/usr/bin/env python3
"""Task 1.4: turn the raw manufacturer photos into website images.

docs/plan/raw/<brand>/<slug>-<n>.<ext>  ->  public/images/products/<brand>/<slug>-<n>.webp
Each photo is put on a white 4:3 canvas (1000x750) with even padding, so every product card looks the same.
Photos listed in SKIP (diagrams, infographics, other products) and very wide banners are left out; the rest
are renumbered 1, 2, 3... in their original order (photo 1 is the main photo). Writes
public/images/products/photos.json: {slug: [paths]}. Run from the repo root:
    python3 tools/downloads/process_photos.py
"""
import json, re, warnings
from pathlib import Path
from PIL import Image

warnings.filterwarnings('ignore')
RAW = Path('docs/plan/raw')
OUT = Path('public/images/products')
BRANDS = ['yeastar', 'yealink', 'grandstream', 'sangoma', 'fanvil']
W, H, PAD = 1000, 750, 60
SKIP = {
    # Yealink: feature diagrams, infographics, accessories shown on another model's page
    'yealink-cp925-1', 'yealink-cp925-2', 'yealink-cp925-4', 'yealink-cp965-1', 'yealink-cp965-2',
    'yealink-cp965-3', 'yealink-t31p-2', 'yealink-t33g-2', 'yealink-t43u-2', 'yealink-t43u-3',
    'yealink-t46u-2', 'yealink-t46u-3', 'yealink-t74u-2', 'yealink-w73p-2', 'yealink-w79p-2',
    'yealink-w79p-3', 'yealink-w79p-4',
    # Yealink lower-level phones: headsets, USB dongles and the add-on key module shown on the phone's page
    'yealink-t42u-1', 'yealink-t42u-2', 'yealink-t44u-1', 'yealink-t44u-2', 'yealink-t44u-3',
    'yealink-t44w-1', 'yealink-t44w-2', 'yealink-t44u-8', 'yealink-t44u-9',
    # Grandstream: partner-kit graphics
    'gxv3480-4', 'gxw4200-2',
}
MAX_RATIO = 2.6  # wider than this is a banner, not a product photo
PHOTO = re.compile(r'^(?P<slug>.+)-(?P<n>\d+)\.(png|jpe?g|webp)$', re.I)


def flatten(im):
    """Transparent PNGs become white-backed; everything else is plain RGB."""
    im = im.convert('RGBA')
    bg = Image.new('RGBA', im.size, (255, 255, 255, 255))
    return Image.alpha_composite(bg, im).convert('RGB')


def trim(im):
    """Cut away the plain border around the product (near-white or the photo's own corner colour)."""
    from PIL import ImageChops
    corner = im.getpixel((0, 0))
    diff = ImageChops.difference(im, Image.new('RGB', im.size, corner)).convert('L').point(lambda v: 255 if v > 18 else 0)
    box = diff.getbbox()
    return im.crop(box) if box and (box[2] - box[0]) * (box[3] - box[1]) > 0.05 * im.width * im.height else im


def blank(im):
    """True for images that are (almost) one plain colour, e.g. white-on-transparent graphics."""
    from PIL import ImageStat
    return max(ImageStat.Stat(flatten(im).convert('L')).stddev) < 6


def place(im):
    im = trim(flatten(im))
    box_w, box_h = W - 2 * PAD, H - 2 * PAD
    scale = min(box_w / im.width, box_h / im.height, 2.0)  # small photos may grow up to 2x, no more
    im = im.resize((max(1, round(im.width * scale)), max(1, round(im.height * scale))), Image.LANCZOS)
    canvas = Image.new('RGB', (W, H), 'white')
    canvas.paste(im, ((W - im.width) // 2, (H - im.height) // 2))
    return canvas


def main():
    index = {}
    for brand in BRANDS:
        src = RAW / brand
        if not src.is_dir():
            continue
        groups = {}
        for f in sorted(src.iterdir()):
            m = PHOTO.match(f.name)
            if not m or f.stem in SKIP:
                continue
            groups.setdefault(m['slug'], []).append((int(m['n']), f))
        dest = OUT / brand
        dest.mkdir(parents=True, exist_ok=True)
        for old in dest.glob('*.webp'):
            old.unlink()
        for slug, files in sorted(groups.items()):
            site_slug = slug if slug.startswith(brand) else f'{brand}-{slug}'
            paths, wide = [], []
            for _, f in sorted(files):
                try:
                    im = Image.open(f)
                except Exception:
                    continue
                if max(im.size) < 200 or blank(im):
                    continue
                if im.width / im.height > MAX_RATIO:
                    wide.append(im)  # used only if the product has no other photo
                    continue
                out = dest / f'{site_slug}-{len(paths) + 1}.webp'
                place(im).save(out, 'WEBP', quality=82, method=6)
                paths.append('/' + out.as_posix())
            if not paths and wide:
                out = dest / f'{site_slug}-1.webp'
                place(wide[0]).save(out, 'WEBP', quality=82, method=6)
                paths.append('/' + out.as_posix())
            if paths:
                index[site_slug] = paths
        print(f'{brand}: {sum(1 for k in index if k.startswith(brand))} products, '
              f'{sum(len(v) for k, v in index.items() if k.startswith(brand))} photos')
    (OUT / 'photos.json').write_text(json.dumps(index, indent=1))


if __name__ == '__main__':
    main()
