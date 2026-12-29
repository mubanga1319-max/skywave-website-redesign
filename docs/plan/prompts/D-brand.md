# D1 to D5: manufacturer downloads, one run per brand (type D)

Runs: D1 Yeastar, D2 Yealink, D3 Grandstream, D4 Fanvil, D5 Sangoma. Tasks 1.1 (proposed list), 1.3,
datasheets for 1.5, and homepage imagery for 3.1.

## Lane
Write only inside `docs/plan/raw/<brand>/` and `docs/plan/raw/hero/<brand>-*`. No git commands, no
site files. Photos and PDFs stay out of git (see `.gitignore`); `MODELS.md` and `SOURCES.md` are committed later.

## Rules
- **Official sources only:** the manufacturer's own website, its media or press kit, or its official
  product pages. No resellers, no marketplaces, no stock-photo sites, no search-engine image caches.
- Never invent a model, a specification or a source. If something cannot be found, say so.
- Download with `curl -L --fail -o <file> <url>`, with a short pause between files. Check each file is a real
  image or PDF (`file <name>`), and delete HTML error pages saved by mistake.
- No public prices anywhere.

## 1. Choose the models (proposed list for 1.1)
Current models only (not end-of-life), picked for a Zambian business-telephony reseller, in these categories
where the brand makes them: IP PBX / phone systems, call centre, IP desk phones, DECT / cordless,
conference phones and video conferencing, gateways (analog, GSM/LTE, ISDN/E1), headsets. Aim for 8 to 15
models per brand, the brand's main current range rather than every variant. Write `MODELS.md`:

| Category | Model | Slug (lowercase-with-dashes) | Official product page | One-line description in the manufacturer's words |

## 2. Product photos (1.3)
3 to 4 official photos per model: front, angle, side or back, and a scene photo if there is one. Largest size
offered, on a white or transparent background where possible. File names `<slug>-1.<ext>`, `<slug>-2.<ext>`, ...

## 3. Datasheets
The official datasheet PDF for each model, if one is published: `<slug>-datasheet.pdf`.

## 4. Homepage images (3.1)
Up to 4 wide, high-quality images (at least 1600 px wide) from the brand's official marketing material showing
its products in real use: an office, a reception desk, a meeting room, a contact centre. No logos-only
banners, no images with large text baked in. Save as `docs/plan/raw/hero/<brand>-<n>.<ext>`.

## 5. SOURCES.md
One row per downloaded file: | File | Source URL | Page it came from | Pixel size or pages | Notes (any
usage terms the page states) |. Put the homepage images in the same file, marked "hero".

## Report back
Number of models per category, number of photos and datasheets, models with fewer than 3 photos or no
datasheet, the homepage images with one line on what each shows, and anything that looked doubtful.
