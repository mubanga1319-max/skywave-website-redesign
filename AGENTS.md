# AGENTS.md

Plain PHP/HTML/CSS/JS marketing site. There is no build step, package manager, linter, CI or test
suite — nothing to `npm`, `composer`, `phpunit` or `make`. Verify edits with `php -l <file>.php`
and by loading the page locally.

## Run locally

```bash
php -S localhost:8000 router.php
```

- Always use the router. Links are extensionless (`href="about"`) and the built-in server ignores
  `.htaccess`; `router.php` reproduces the rewrite (`/about` → `about.php`, directories →
  `index.php`). Production uses Apache + `.htaccess` instead; the router is not deployed.
- Test root pages at `/about`, never `/about/`. Their asset paths and the booking
  `fetch('app/processes/booking_process.php')` are relative to the page URL.

## Two sites

- **Root = Zambia/main site** (`index.php`, `about.php`, `products.php`, `services.php`,
  `solutions.php`, `fishafrica.php`). Each is a whole HTML document: navbar, `<head>`, JSON-LD,
  Odoo live-chat snippet and footer are duplicated, so a nav/footer/schema change means editing
  every page. Each page has `public/css/<page>.css` + `public/js/<page>.js`; `public/js/nav.js`
  (active tab + scroll spy) is shared. Its `NAV_ALIASES` maps products/services/solutions to
  `index#offerings` because those pages have no nav tab of their own.
- **`malawi/`** is a self-contained site (own `public/`) served both at `/malawi/` and at the
  `mw.skywavetech.co.zm` root. It uses partials: a page sets `$page`, requires
  `app/partials/header.php`, then `footer.php`. The header derives `$base` from `SCRIPT_NAME`, so
  every asset/internal link must be prefixed `<?= $b ?>`. A new page needs a `$PAGE_META` entry, a
  nav link in `header.php`, and a `sitemap.xml` entry.
- Forms: `app/processes/booking_process.php` (main site, called by the four page JS files) and
  `malawi/app/processes/contact_process.php` (POST-only, honeypot field `website`). Both insert
  into `bookings` and `mail()`. Settings precedence: `app/config.php` (git-ignored) → `DB_*` /
  `ADMIN_EMAIL` env → localhost MySQL root defaults; Docker supplies env from `deploy/.env`.
- `app/database/skywave_db.sql` runs only when the MariaDB volume is first created, so editing it
  does not migrate an existing database.

## Deploy: the live site is cPanel; pushing updates the staging server

- The live site (skywavetech.co.zm) is on cPanel. The technical team publishes the approved repo
  version there by hand, so no push changes the live site by itself.
- The staging server runs Docker (`php:8.3-apache` + MariaDB 11) with the checkout bind-mounted
  read-only as the docroot. A systemd timer runs `deploy/update.sh` every minute: hard-reset to the
  branch the checkout is on, then `git clean -fd`. Pushing to `master` updates the staging main
  site; the demo checkout at `/opt/skywave-website-beta` follows `beta`. Never fix anything by
  editing files on the server: only `deploy/.env` and `app/config.php` survive an update.
- Check `git branch --show-current` before pushing: a push updates whichever site follows that
  branch (this also means unmerged work on `beta` never reaches production).
- Any change under `deploy/` rebuilds the web container on the next update; `deploy/update.sh
  --force` rebuilds and pulls a patched PHP immediately.
- New non-public directories must be added to the `RedirectMatch 404` block in
  `deploy/apache-site.conf` (it hides `docs/`, `graphify-out/`, `.playwright-mcp/`, `deploy/`,
  `app/database/`, `app/config*`, dotfiles, and the instruction/Markdown files). `docs/.htaccess`
  denies `docs/` for non-Docker/cPanel hosting.
- PHP must stay patched: 8.2.35+ / 8.3.36+ / 8.4.27+ / 8.5.12+ (see `SECURITY.md`); `setup.sh`
  checks 8.3.36+. `php.ini` and `.htaccess` cap request bodies at 1 MB as CVE mitigation — revisit
  before adding uploads.

## Gotchas

- No database exists locally and `app/config.php` is absent, so form POSTs fail unless MySQL is
  running or the config is copied from `app/config.example.php`. Without `SMTP_*`, `mail()`
  silently no-ops, but bookings are still saved.
- `graphify-out/` and `.playwright-mcp/` are committed tool output, not site code;
  `public/css/index.css.bak` is dead.
- Domains are inconsistent: `sitemap.xml` and the main-site JSON-LD use `skywave.com`, while the
  Malawi site, deploy config and admin email use `skywavetech.co.zm`. Do not copy either blindly;
  confirm before "fixing".
- `CLAUDE.md` is the Claude Code copy of this guidance — keep both files in sync.
