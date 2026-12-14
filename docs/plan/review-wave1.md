# Your visual check: Wave 1

Do this after the audit report (`docs/plan/runs/A1.md`) has arrived, around 16:30.

## Start the site on your computer

```bash
cd /home/skywave-technologies/projects/website-demo
git pull
php -S localhost:8000 router.php
```

Open http://localhost:8000 in your browser. To compare with the site as it was before, open the live
site in a second tab: https://skywavetech.co.zm

Look at each page at full width, and again on a phone: press F12, then Ctrl+Shift+M for the phone
view, and pick a phone size.

## 1. Every page still looks the same (B1)

Tick each page once it matches the old one, apart from the intended changes in section 2.

| Page | Address | Desktop | Phone |
|---|---|---|---|
| Home | http://localhost:8000/ | [ ] | [ ] |
| About | http://localhost:8000/about | [ ] | [ ] |
| Products | http://localhost:8000/products | [ ] | [ ] |
| Solutions | http://localhost:8000/solutions | [ ] | [ ] |
| Services | http://localhost:8000/services | [ ] | [ ] |
| Fish Africa | http://localhost:8000/fishafrica | [ ] | [ ] |
| Privacy Policy | http://localhost:8000/privacy-policy | [ ] | [ ] |

On every page, check that:
- [ ] The logo, colours, pictures and text are the same as before.
- [ ] Nothing is missing, overlapping or out of place.
- [ ] The phone menu (the three lines) opens and closes.
- [ ] The tab of the page you are on is underlined in the menu.
- [ ] The live chat bubble appears in the corner after a few seconds.
- [ ] The footer has the "Privacy Policy" link, and it opens the policy.
- [ ] No error text appears anywhere on the page.

## 2. The intended changes are there (B1)

- [ ] The menu reads: Home, About, Products, Solutions, Services, Blog, Support, Fish Africa.
- [ ] "Blog" and "Support" show a "page not found" for now. That is expected; those pages come later.
- [ ] The Privacy Policy page and http://localhost:8000/privacy-policy#data-deletion still work
      (section 5 should be at the top of the screen).
- [ ] The page title in the browser tab is right for each page.

## 3. Booking form (M1)

- [ ] Open a page with "Book a Consultation" and send a test booking. You see a friendly message,
      never technical error text. (Without a local database, a polite "could not save" message is the
      right result.)

## 4. Font choice (W2)

- [ ] Open `docs/plan/font-test.html` in the browser (drag the file into a tab).
- [ ] Choose one: Exo 2 / Outfit / Urbanist / Lexend. Tell Claude, which records it in
      `docs/plan/decisions.md` for the stylesheet run.

## 5. Drafts for approval (W1)

Open `docs/plan/drafts.md`. For each section, mark it OK, change it, or send it on to the person who
approves it:
- [ ] Homepage headline and promises: management
- [ ] FAQs: Sales and Support
- [ ] About text edits: management
- [ ] Six installation steps: engineers
- [ ] Support hours and response targets: Support
- [ ] Every `[[TO CONFIRM]]` marker has an owner.

## 6. Can we trust remote runs?

Use the audit report (`docs/plan/runs/A1.md`):
- [ ] All five runs finished (each has a `[done` commit).
- [ ] Each run changed only its own files.
- [ ] Nothing was made up: no invented customers, figures or certifications.
- [ ] The checkpoint `cp1-wave1` was saved.
- [ ] Your decision: **go ahead with the downloads tonight**, or **fix things first**.

## If something is wrong

Write down the page, desktop or phone, and what you see (a screenshot helps). Claude can then undo a
single run's merge, or go back to `cp0-start`, without losing the other runs' work.
