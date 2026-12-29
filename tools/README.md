# tools/

Test and audit scripts. Bash and PHP only, no installs. The web server refuses this folder.

## Run

```bash
tools/check.sh                      # every check except the report; exit code 1 if any check fails
tools/check.sh syntax               # one check on its own: syntax | routes | links | leftovers | privacy
tools/check.sh screens <dir>        # screenshots into <dir>
tools/check.sh report <file.md> [screens-dir]   # run everything and write a Markdown report
```

It starts `php -S 127.0.0.1:8099 router.php` itself (set `PORT=` to change) and stops it at the end.
A full run takes about two minutes, mostly the screenshots (the Odoo chat scripts slow headless pages).

## Checks

- **syntax**: `php -l` on every `.php` file outside `tools/`, `graphify-out/`, `.git/`, `.claude/`.
- **routes**: requests every line of `tools/routes.txt` (`path expected-status`; `#` starts a comment) and fails on any other status. Update the expectations when a page is added or hidden. Redirects are not followed, so a hidden page is listed with 302.
- **links**: crawls every internal `href` and `src` on the routes expecting 200 (relative paths resolved, query and fragment dropped) and fails on 404, 500 or no answer. External, `mailto:`, `tel:` and `#` links are ignored.
- **leftovers**: greps site files for `skywave.com` and `skywavetech.cloud/shop`. Reported as INFO; it fails only if the file `tools/strict-leftovers` exists.
- **privacy**: `/privacy-policy` returns 200 and has `id="data-deletion"`; every 200 page (except the separate Malawi site) links to `privacy-policy`.
- **screens**: screenshots of every 200 route at 1280 and 390 px with `google-chrome`, `chromium` or `chromium-browser`, 40 s limit per shot. Skipped with a notice if none is installed.
- **report**: one PASS, FAIL, INFO or SKIP line per check, then the details.
