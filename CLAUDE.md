# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.
OpenCode sessions read `AGENTS.md`, which mirrors this guidance; keep the two files in sync.

## Overview

Marketing website for Skywave Technologies (business telephony / VoIP / contact centres), written in plain PHP, HTML, CSS and vanilla JS. There is no build step, package manager, linter or test suite.

## Running locally

```bash
php -S localhost:8000 router.php
```

The built-in server ignores `.htaccess`, so `router.php` reproduces its extensionless URL rewriting (`/about` → `about.php`, directory → `index.php`). Internal links are written without `.php` (e.g. `href="fishafrica"`), so test through the router. The router is not used in production.

Quick syntax check: `php -l <file>.php`.

## Architecture

There are two separate sites in one repo:

**Main (Zambia) site: repo root.** `index.php`, `about.php`, `products.php`, `services.php`, `solutions.php` and `fishafrica.php` are each a self-contained full HTML document. There are no shared includes, so the navbar, `<head>`, JSON-LD schema blocks and the Odoo live-chat script tags are duplicated in every page. A change to the nav or footer has to be made in each file. Each page has its own `public/css/<page>.css` and `public/js/<page>.js`, plus the shared `public/js/nav.js`, which highlights the active nav tab and the in-view section.

**Malawi site: `malawi/`.** It is self-contained (its own `public/` assets) and served at `/malawi/` or at the `mw.skywavetech.co.zm` subdomain root. Unlike the main site it uses partials: each page sets `$page` to a key in `$PAGE_META` and then requires `malawi/app/partials/header.php` and `footer.php`. The header works out `$base` from `SCRIPT_NAME`, so all Malawi asset and link paths must be prefixed with `<?= $b ?>` to work under both mount points. To add a page, add a `$PAGE_META` entry and a nav link in the header, and update `sitemap.xml` if needed.

**Form handlers.**
- `app/processes/booking_process.php` handles the booking forms on the main site. The page JS (`public/js/{about,products,services,solutions}.js`) posts to it with `fetch`. It inserts into the `bookings` table with `mysqli` prepared statements, sends `mail()` to the admin and the user, and returns JSON.
- `malawi/app/processes/contact_process.php` handles the Malawi contact form. It has a honeypot field named `website` and reads its config from the root `app/config.php`.
- Both read their settings in this order: `app/config.php` (git-ignored; template in `app/config.example.php`), then environment variables (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `ADMIN_EMAIL`), then local defaults (MySQL root, no password).
- The schema is in `app/database/skywave_db.sql`.

## Deployment (`deploy/`, see `deploy/README.md`)

- **The live site is on cPanel**, managed by the technical team, not by the repo author. They publish the approved repo version by hand, so a push to `master` does not by itself change the live site.
- The `deploy/` Docker stack (`php:8.3-apache` plus MariaDB 11, repo checkout bind-mounted read-only as the docroot) runs on a separate server. There a systemd timer runs `deploy/update.sh` every minute, hard-resets to `origin/<branch>` and runs `git clean`, so **pushing to the branch that checkout follows updates that server**. Files edited on the server are overwritten; only `deploy/.env` and `app/config.php` survive. Confirm which environments this server hosts before relying on it.
- Each checkout follows the branch it was cloned on and takes its names (compose project, systemd timer, lock) from its folder name. The `beta` branch runs this way as a demo site at `/opt/skywave-website-beta` on its own port (see `deploy/README.md`).
- The web container is rebuilt only when something under `deploy/` changes, or with `update.sh --force`.
- Mail is sent through msmtp, configured from the `SMTP_*` variables in `deploy/.env`. Without `SMTP_HOST`, `mail()` does nothing, but bookings are still saved.
- `deploy/apache-site.conf` returns 404 for `docs/`, `tools/`, `graphify-out/`, `.playwright-mcp/`, `deploy/`, `app/database/`, `app/config*`, dotfiles and `README.md`/`SECURITY.md`. If you add another non-public directory, add it to this block too.
- `docs/.htaccess` denies web access to `docs/` on Apache/cPanel hosting. `docs/` holds internal planning files; never publish them.
- `.htaccess` also matters for shared/cPanel hosting. It sets the extensionless rewrite, security headers and `LimitRequestBody 1048576`, an interim mitigation for a PHP CVE (see `SECURITY.md`). PHP must be 8.2.35+, 8.3.36+, 8.4.27+ or 8.5.12+.

## Redesign

Planning documents are in `docs/plan/` (HTML sources; the PDFs are git-ignored and regenerated with headless Chrome): `plan.html` (Implementation Plan v2.1, sent to management), `wbs.html` (88-task work breakdown), `task-batches.md` / `.html` (tasks grouped by interruption, dependency, model and download need) and `meeting-agenda.html`. The research notes and the Improvement Report are on the `beta` branch (`docs/redesign-notes.md`, `docs/report/`).

The 8 changes (from the Improvement Report): (1) product catalogue by brand and need, a page per product; (2) quote request instead of a cart; (3) real photos and one consistent style; (4) concrete promises instead of generic value statements; (5) Installation & Setup page; (6) blog on the main site; (7) public Support page; (8) About page.

Decisions made:
- **Scope is the website only.** Of skywavetech.cloud (Odoo) only the shop and the blog move. Tickets, appointments, CRM and live chat stay in Odoo. No change to Odoo data; three settings made by the Odoo administrator: a CRM email address, the blog redirects, and a helpdesk address (support option B only).
- **No public prices.** Quote requests are emailed to the sales mailbox and the Odoo CRM address. No database table; the reference number is the date plus a short code. The existing booking form is unchanged apart from removing its raw database error.
- **Photos:** official manufacturer product photos only. No team, office or installation photos. The Installation & Setup page is a written six-step description (engineers confirm it); About keeps its existing text.
- **No paid font:** a free look-alike of Univia Pro (compare Exo 2, Outfit, Urbanist, Lexend). No stock hero images, no autoplay video.
- **Delivery:** demo first, with real content; management approval is the release decision and the technical team publishes to cPanel. Target demo: Wednesday 16 December 2026 (build starts Monday 14). The work estimate is about 48.5 hours, so the date or the demo scope may change. Branch layout, testing and scope are decided in the planning meeting of 10 December.

Still open: support option A or B (D5), appointments form, Malawi scope, how marketing publishes blog posts, the Odoo CRM address.

## Notes

- `graphify-out/GRAPH_REPORT.md` is a knowledge-graph summary of the repo; read it first for orientation. Check its "Built from commit" against `git rev-parse HEAD`; refresh with `graphify update .`. Never read `graphify-out/cache/`.
- `graphify-out/` and `.playwright-mcp/` hold generated tool output (code graph cache, browser screenshots and logs), not site code. Also ignore `git-pull-cron.log`, `git-pull-cron.sh`, `*.pdf` and `*.png` screenshots in the repo root.
- `public/images/` contains many duplicate/unused logo variants; check which file a page actually references before editing or deleting images.
- `public/css/index.css.bak` is a stale backup and is not referenced by any page.
- Local booking-form testing needs MySQL with `app/database/skywave_db.sql` imported; without `app/config.php` or env vars, `booking_process.php` falls back to MySQL `root` with no password.
