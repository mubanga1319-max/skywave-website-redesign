# Overnight build runs: 14 to 15 December 2026

The scheduled cloud runs follow this file. Each run's prompt names its run ID (R1, A1 and so on); this
file says what that run does. Task IDs match `docs/plan/wbs.html` (the full task list, with the input,
output and "done when" for each task) and `docs/plan/task-batches.md`. Read `CLAUDE.md` first.

## Rules for every run

1. **Base branch.** Start from the latest `origin/claude/demo-build`. Work on your own branch,
   `claude/run-<id>` (for example `claude/run-r1`). Push only that branch. Never push to `master`,
   `beta` or `claude/demo-build`; only the check runs (A1 to A4) push to `claude/demo-build`.
2. **Prerequisites.** If a run you depend on (see the table) is not yet merged into
   `claude/demo-build` but its branch tip is marked done (rule 4), merge that branch into yours first.
   If it is missing or not done, do what you can without it, and write down what is blocked.
3. **Commit early and often**, and push after each task, so that a run cut short still leaves work.
4. **Finish** with a commit whose message starts with `[done <ID>]` (for example `[done R1]`), even if
   some tasks were blocked. Its body lists: tasks done, tasks blocked and why, files changed, and
   anything the reviewer must look at.
5. **Write a run log** at `docs/plan/runs/<id>.md` in that same commit. Give each task: its status
   (done, partial or blocked), how you checked it, and the commands you ran.
6. **Check before finishing.** Run `php -l` on every PHP file you touched. Serve the site with
   `php -S localhost:8000 router.php` and `curl` every page you touched (expect 200). Pages you did not
   own must still return 200.
7. **Stay in your lane.** Edit only the files your run owns (see "Shared conventions") plus your own
   new files. If you must touch another run's file, keep the change small and say so in the done commit.
8. **Never** put secrets, real recipient addresses or passwords in the repo. Email goes to the
   test address in `app/config.example.php` (`QUOTE_TEST_EMAIL`, placeholder
   `quotes-test@example.com`) until the morning review.
9. **Content rules** (decided by management): no public prices; official manufacturer product photos
   only (no stock photos, no team or office photos); no autoplay video; About keeps its existing text.
   Do not invent customer names, figures, certifications or partner statuses. Where a fact is
   needed and not in the repo, leave a visible `[[TO CONFIRM: ...]]` marker and list it in the log.
10. **Privacy Policy.** `privacy-policy.php` is live for Meta's app review. Keep its address and its
    `#data-deletion` anchor, and keep a "Privacy Policy" link in the footer of every page.

## Shared conventions (so parallel runs do not collide)

| What | Where | Owner |
|---|---|---|
| Shared page parts | `app/partials/head.php`, `header.php`, `footer.php` (each page sets `$page`, `$title`, `$description`, optional `$schema` array, `$css` list, `$js` list, then includes them) | R1 |
| Page metadata | inside each page file, before the includes | R1, then each page's run |
| Route rules | `.htaccess` and `router.php`, both kept in step | R1 writes all of the rules below; later runs only add page files |
| Site stylesheet | `public/css/site.css` (tokens, typography, buttons, cards, grid, forms). Font set once in `--font-body` / `--font-head` | R7 (R1 creates an empty file that pages already link) |
| Chosen font | `docs/plan/decisions.md`, line `font: <name>`; default **Outfit** if not set | the user, at Gate 2 |
| Product data | `app/data/products.json` | R8 |
| Product photos (finished) | `public/images/products/<brand>/<product-slug>-<n>.webp` | R8 |
| Raw downloads | `docs/plan/raw/<brand>/` plus `docs/plan/raw/<brand>/SOURCES.md` (URL of every file). `docs/` is never served | R2, R3 |
| Catalogue pages | `products.php` (rebuilt), `product.php`, `brand.php`, `public/css/catalogue.css`, `public/js/catalogue.js` | R9 |
| Blog posts | `app/data/posts/<slug>.json` (title, slug, date, author, cover, summary, body_html, related_products, old_url) | R4 defines and fills; R10 renders |
| Blog pages | `blog.php`, `post.php`, `app/lib/posts.php`, `public/css/blog.css` | R10 |
| Quote | `quote.php` (basket), `quote-details.php`, `quote-sent.php`, `app/processes/quote_process.php`, `public/js/quote.js` | R11 |
| Sitemap | `sitemap.php` served as `/sitemap.xml` | R12 |

Routes R1 sets up (on both Apache and the router):

| Address | Serves |
|---|---|
| `/products` | `products.php` |
| `/products/brand/<brand>` | `brand.php?brand=<brand>` |
| `/products/<product-slug>` | `product.php?slug=<product-slug>` |
| `/blog` | `blog.php` |
| `/blog/<post-slug>` | `post.php?slug=<post-slug>` |
| `/quote`, `/quote/details`, `/quote/sent` | `quote.php`, `quote-details.php`, `quote-sent.php` |
| `/support`, `/installation` | `support.php`, `installation.php` (built on Tuesday; a 404 until then is fine) |
| `/sitemap.xml` | `sitemap.php` |

Pages served from nested addresses (`/products/...`, `/blog/...`) must use root-relative asset and
link paths (`/public/...`, `/about`). The shared parts output root-relative paths everywhere.

## The runs

Times are Africa/Lusaka (UTC+2).

| Run | Starts | Tasks (wbs.html) | Depends on | Summary |
|---|---|---|---|---|
| R1 | Mon 13:00 | 0.1–0.7, 0.10, 0.11 | - | Shared head, header (menu: Home, About, Products, Solutions, Services, Blog, Support, Fish Africa) and footer, including the Odoo live-chat scripts and the Privacy Policy link; convert all seven root pages (the six plus `privacy-policy.php`) to them with the content unchanged; `nav.js` highlighting still works; structured data uses `https://skywavetech.co.zm` (no `skywave.com` left anywhere); all the route rules above; empty `public/css/site.css` linked from every page. Before and after screenshots of each page if a headless Chrome is available. |
| R2 | Mon 13:00 | 1.3 for Yeastar and Yealink | - | See "Photo runs". |
| R3 | Mon 13:00 | 1.3 for Grandstream, Fanvil and Sangoma | - | See "Photo runs". |
| R4 | Mon 13:00 | 6.1, 6.2 | - | Fetch the five posts from `https://www.skywavetech.cloud/blog/our-blog-1` (the public listing and each post page): title, date, author, text, images (save the images under `public/images/blog/<slug>/`). Write one `app/data/posts/<slug>.json` per post in the format in the table above, with `old_url` set. Also write `docs/plan/blog-redirects.md`: each old address and its new `/blog/<slug>`. |
| R5 | Mon 13:00 | 2.12, 4.1, 4.5, 8.1, plus drafts for 5.1 and 7.1 | - | 2.12: in `app/processes/booking_process.php`, log database errors with `error_log` and return only a generic message to the visitor. Then write `docs/plan/drafts.md`: a homepage headline and 3 to 4 specific promises (4.1); 5 to 6 FAQs each for the homepage, Products and Services (4.5); a light edit of the About text (8.1, shown as before and after); the six installation steps (5.1); support hours and response targets (7.1). Base everything on `docs/plan/plan.html` and the current pages. Mark every claim that needs confirmation. These are drafts for approval: do not put them on pages. |
| R6 | Mon 13:00 | 0.8 | - | `docs/plan/font-test.html`: a self-contained page showing Exo 2, Outfit, Urbanist and Lexend (Google Fonts) side by side, using real Skywave text (homepage hero, a product card, a button, a paragraph) at desktop and phone sizes. Also save a PNG screenshot of it to `docs/plan/font-test.png` if headless Chrome is available. |
| A1 | Mon 17:00 | 0.12 | R1–R6 | Check run (see "Check runs"). Tag nothing; record the result in the report. |
| R7 | Mon 19:00 | 0.9 | R1 | Fill `public/css/site.css` (design tokens, type scale, buttons, cards, grid, form fields, focus states), using the font in `docs/plan/decisions.md` (default Outfit) through one variable. Switch the shared parts to it. Leave page-specific CSS in place, but remove the rules that `site.css` now covers. Every page must still look the way it did, apart from the font and consistent buttons and cards. |
| R8 | Mon 19:00 | 1.2, 1.4, 1.5, 1.6 | R2, R3 | Define the product fields (1.2): brand, category, need tags, slug, name, one-line summary, three business benefits, who it is for, grouped specifications, photos, datasheet URL. Convert the raw photos to WebP (max 1200 px wide, plus a 400 px thumbnail) under the finished-photo path (1.4). Write the product content from the datasheets in `docs/plan/raw/` (1.5): plain business language, no prices, no invented specifications. Build `app/data/products.json` (1.6). **Order: Yeastar, Yealink, then Grandstream, Fanvil, Sangoma.** Commit after each brand. |
| A2 | Mon 21:30 | - | R7, R8 | Check run. |
| R9 | Mon 22:00 | 1.7–1.12 | R7, R8 | Products page (browse by brand and by need), brand page (status line only if the repo states it, otherwise a `[[TO CONFIRM]]` marker), product tile and grid, product page (gallery, benefits, specifications, datasheet link, related models, an "Add to quote" button with `data-product-slug`, inactive until R11), breadcrumbs, Product structured data with no price. All pages read `products.json`. |
| R10 | Mon 22:00 | 6.3–6.7 | R4, R7 | Post loader sorted by date, `/blog` card grid, post page (author, date, cover, body, related products if `products.json` exists), Article structured data, the five posts rendering. Add "Blog" to nothing: R1 already put it in the menu. |
| A3 | Tue 00:30 | - | R9, R10 | Check run. |
| R11 | Tue 01:00 | 2.2–2.7, 2.9, 2.10 | R9 | Quote basket in `localStorage` (add, remove, change quantity, kept while browsing); wire every "Add to quote" button; basket page; details page with the approved fields (number of users, number of sites, cloud or on-site, installation needed, name, company, email, phone, message) and clear error messages; handler with server-side validation, a honeypot field named `website`, a form token, and a limit of 5 requests per IP per hour (file-based, under `sys_get_temp_dir()`); reference `SWQ-YYYYMMDD-XXXX`; email through `mail()` to the address from config (`QUOTE_TO_EMAIL`, falling back to `QUOTE_TEST_EMAIL`), never a hardcoded address; confirmation page with the reference; on a failed send, a message pointing to WhatsApp and nothing shown as success. Add the config keys to `app/config.example.php`. Task 2.8 (real recipients) stays for Tuesday. |
| R12 | Tue 01:00 | 1.13, 1.14, 6.8–6.10 | R9, R10 | Replace every link to `skywavetech.cloud/shop` and every "See products" button with catalogue links; link the brand logos to their brand pages. `sitemap.php` served at `/sitemap.xml` listing pages, products and posts (keep the Malawi entries from `sitemap.xml`, then remove the static file); `robots.txt` points to it. Finish `docs/plan/blog-redirects.md`. Check every product has a photo and a summary, and list any that do not. |
| A4 | Tue 04:30 | final | everything | Last check run, plus the morning report. |

## Photo runs (R2, R3)

For each brand, take the current business range from the manufacturer's own website: IP PBX and
cloud PBX systems, IP phones, gateways and headsets where the brand sells them. Aim for 4 to 8 models
per brand, picking current, widely sold models (not end-of-life ones). Write the list to
`docs/plan/raw/<brand>/MODELS.md` first and commit it. For each model, download 3 to 4 official
product photos and the datasheet PDF from the manufacturer's own domain only (for example
yeastar.com, yealink.com, grandstream.com, fanvil.com, sangoma.com). No resellers, Amazon or image
search results. Record every file's source URL in `SOURCES.md`. If a site blocks downloads, record
the product page URL and mark the photo as missing. Do not work around blocks. Commit after each model.

## Check runs (A1 to A4)

1. Fetch every `claude/run-*` branch. For each run due by now, in table order: if its tip commit
   starts with `[done`, merge it into `claude/demo-build`. If a merge conflicts, resolve it only when
   the right answer is obvious. Otherwise leave that branch out and report it.
2. After the merges, run the gate: `php -l` on every PHP file; serve with `router.php` and request
   every route in the table above plus every root page (record each status code); crawl the internal
   links of every page for 404s; check that no `skywave.com` or `skywavetech.cloud/shop` link is left
   (only once R1 and R12 are merged); screenshots of the key pages at 1280 px and 390 px if headless
   Chrome is available, saved under `docs/plan/runs/screens/<check-id>/`.
3. If the gate fails because of one merged branch, revert that merge and report it. Push
   `claude/demo-build` only when the gate passes.
4. Write `docs/plan/runs/<check-id>.md`: what was merged, what was not and why, the gate results, and
   questions for the user. A4 also writes `docs/plan/runs/MORNING-REPORT.md`: a short plain-language
   summary for the user covering what is done, what to look at first, what is blocked, every
   `[[TO CONFIRM]]` marker, and the decisions needed before the Tuesday and Wednesday work.
