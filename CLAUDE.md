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

- Production runs in Docker: `php:8.3-apache` plus MariaDB 11. The repo checkout is bind-mounted read-only as the docroot.
- A systemd timer runs `deploy/update.sh` every minute. It hard-resets to `origin/master` and runs `git clean`, so **pushing to `master` deploys**. Files edited on the server are overwritten; only `deploy/.env` and `app/config.php` survive.
- Each checkout follows the branch it was cloned on and takes its names (compose project, systemd timer, lock) from its folder name. The `beta` branch runs this way as a demo site at `/opt/skywave-website-beta` on its own port (see `deploy/README.md`).
- The web container is rebuilt only when something under `deploy/` changes, or with `update.sh --force`.
- Mail is sent through msmtp, configured from the `SMTP_*` variables in `deploy/.env`. Without `SMTP_HOST`, `mail()` does nothing, but bookings are still saved.
- `deploy/apache-site.conf` returns 404 for `docs/`, `graphify-out/`, `.playwright-mcp/`, `deploy/`, `app/database/`, `app/config*`, dotfiles and `README.md`/`SECURITY.md`. If you add another non-public directory, add it to this block too.
- `.htaccess` also matters for shared/cPanel hosting. It sets the extensionless rewrite, security headers and `LimitRequestBody 1048576`, an interim mitigation for a PHP CVE (see `SECURITY.md`). PHP must be 8.2.35+, 8.3.36+, 8.4.27+ or 8.5.12+.

## Notes

- `graphify-out/` and `.playwright-mcp/` hold generated tool output (code graph cache, browser screenshots and logs), not site code.
- `public/css/index.css.bak` is a stale backup and is not referenced by any page.
