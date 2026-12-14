# Runbook for the scheduled build runs

Every scheduled cloud run follows this file. A run's prompt names its run ID; its exact instructions
are in `docs/plan/prompts/<run-id>.md`. Task IDs match `docs/plan/wbs.html`. Read `CLAUDE.md` first,
then this file, then your prompt file, then `docs/plan/decisions.md`.

## Where things stand

- **Wave 1 (Monday 14 December, 13:00 Lusaka)** is a trial of remote work: runs B1, M1, W1, W2 and T1,
  then the audit A1 at 16:30. The user reviews the result the same afternoon.
- **Downloads (D runs) come next**, still on Monday, after the user approves Wave 1.
- The **editing waves** (stylesheet, catalogue, blog, quote and pages) follow once all downloads are
  in place.

## Task types

| Type | Meaning | Touches site code |
|---|---|---|
| D | Download photos, datasheets, old posts | No: `docs/plan/raw/` only |
| W | Writing: drafts and content | No: text and data files only |
| P | Processing: convert images, build data files | Images and data only |
| B | Build: pages, templates, routes, forms | Yes |
| M | Mechanical: small fixes, search and replace | Yes, a few lines |
| T | Tooling: test and audit scripts | No: `tools/` only |
| A | Audit: check, merge, checkpoint, record | Merges only |

## Rules for every run

1. **Branches.** Start from the checkpoint tag named in your prompt (it is on `claude/demo-build`).
   Work on your own branch, `claude/run-<id>` (lowercase, for example `claude/run-b1`). Push only that
   branch. Never push to `master`, `beta` or `claude/demo-build`, and never move or delete tags. Only
   audit runs merge into `claude/demo-build` and create tags.
2. **One commit per task.** Message format: `[<RUN>][<task id>] <what was done>`, for example
   `[B1][0.4] Build shared header and menu`. Push after every commit, so that a run that is cut short
   still leaves its work.
3. **Stay in your lane.** Edit only the files your prompt lists. If something outside them must
   change, do not change it. Write it in your log as a request.
4. **Check your own work** before finishing: `php -l` on every PHP file you touched; serve the site
   with `php -S localhost:8000 router.php` and `curl` every root page and every page you touched
   (expect 200); note the results in your log.
5. **Run log.** Write `docs/plan/runs/<id>.md`. For each task, give its status (done, partial or
   blocked), what you did, how you checked it, and the commands you ran. Add a section, "Was it
   needed?": for each task, which of the 8 changes it serves (see `docs/plan/checklist.md`). List
   anything you did that is not in your prompt.
6. **Finish** with a commit whose message starts with `[done <ID>]`, even if some tasks were blocked.
   Its body lists: tasks done, tasks blocked and why, and files changed.
7. **Never** commit secrets, passwords or real recipient addresses. Never invent facts: customer
   names, figures, certifications, partner statuses or specifications. Where one is needed and not
   in the repo, write `[[TO CONFIRM: ...]]` and list it in the log.
8. **Content rules from management:** no public prices; official manufacturer photos only; no stock
   images; no autoplay video; About keeps its existing text.
9. **Privacy Policy.** `privacy-policy.php` is live for Meta's app review. Keep its address, its
   `#data-deletion` anchor, its text, and a "Privacy Policy" link in the footer of every page.

## Checkpoints and rollback

- `cp0-start`: the starting point (beta and master merged, plus this runbook).
- Each audit merges every approved run branch with `git merge --no-ff`, one merge per run, so one
  run can be undone with `git revert -m 1 <merge>` without affecting the others. After its gate
  passes, it creates the next tag: `cp1-wave1`, then `cp2-downloads`, and so on.
- **Rollback a whole stage:** reset `claude/demo-build` to the previous tag (done by the user or an
  interactive session, never by a scheduled run).
- **Rebuild a lost run:** start again from the same tag with the same prompt file
  (`docs/plan/prompts/<id>.md`).
- Run branches are kept until the user approves the merge into `beta`.

## Shared conventions (so parallel runs do not collide)

| What | Where | Owner |
|---|---|---|
| Shared page parts | `app/partials/head.php`, `header.php`, `footer.php` | B1 |
| Route rules | `.htaccess` and `router.php`, kept in step | B1 writes them all; later runs add page files |
| Site stylesheet | `public/css/site.css`; font through the `--font-head` and `--font-body` variables | B1 creates an empty one; the stylesheet run fills it |
| Font choice | `docs/plan/decisions.md`, the `font:` line | the user |
| Product data | `app/data/products/<brand>.json` (one file per brand) | writing and processing runs |
| Finished photos | `public/images/products/<brand>/<slug>-<n>.webp` | processing run |
| Raw downloads | `docs/plan/raw/<brand>/`, with `SOURCES.md` and `MODELS.md` | D runs |
| Blog posts | `app/data/posts/<slug>.json` | D6 and the blog run |
| Test scripts | `tools/` (refused by the web server) | T1 |
| Drafts for approval | `docs/plan/drafts.md` | W1 |
| Run logs and audit reports | `docs/plan/runs/` | every run |
| Task status | `docs/plan/status.md` | audits only |

Routes B1 sets up, on both Apache and the router:

| Address | Serves |
|---|---|
| `/products` | `products.php` |
| `/products/brand/<brand>` | `brand.php?brand=<brand>` |
| `/products/<product-slug>` | `product.php?slug=<product-slug>` |
| `/blog`, `/blog/<post-slug>` | `blog.php`, `post.php?slug=<post-slug>` |
| `/quote`, `/quote/details`, `/quote/sent` | `quote.php`, `quote-details.php`, `quote-sent.php` |
| `/support`, `/installation` | `support.php`, `installation.php` |
| `/sitemap.xml` | `sitemap.php` if it exists, otherwise the static file |

A route whose page file does not exist yet returns 404; that is expected. Pages served from nested
addresses need root-relative paths (`/public/...`, `/about`), so the shared parts always output them.

## Audit runs (A)

1. Fetch every `claude/run-*` branch. For each run in the prompt's list, check its tip commit starts
   with `[done`. Review its diff against its base tag: files outside its lane, invented facts, secrets,
   broken pages. Then decide whether to accept it.
2. Merge the accepted branches in the order given, each with `--no-ff` and the message
   `[<audit>] Merge <run>`.
3. Run the gate with T1's scripts (`tools/check.sh`), or by hand if T1 is missing or failed: `php -l`
   on every file; every root page and route returns the expected code; no broken internal links;
   screenshots at 1280 px and 390 px if headless Chrome is available.
4. If one merge breaks the gate, revert that merge and record why. Tag and push `claude/demo-build`
   only when the gate passes.
5. Update `docs/plan/status.md` (status, commit, checkpoint for every task the runs touched) and
   `docs/plan/checklist.md` (tick what is now true, with evidence). Write `docs/plan/runs/<audit>.md`
   with what was merged, what was refused and why, the gate results, every `[[TO CONFIRM]]`, the
   questions for the user, and a short plain-language summary first.
