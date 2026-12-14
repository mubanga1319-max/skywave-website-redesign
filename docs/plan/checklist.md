# Checklist: is the work needed, and is each change complete?

Audit runs tick items here, each with its evidence (commit, test output or screenshot path). The
user and management approve the final ticks. `[ ]` means not done, `[x]` done, `[~]` partly done,
`[!]` blocked (give the reason).

## Part 1: Was it needed? (checked on every run)

Every piece of work must pass all five, or the audit refuses or questions it:

- [ ] It belongs to a WBS task (`docs/plan/wbs.html`) or to a run's prompt.
- [ ] That task serves one of the 8 changes below, or the foundation they need.
- [ ] It does not add anything management ruled out: public prices, stock or team photos, autoplay
      video, invented facts.
- [ ] It does not change pages or files outside the run's lane.
- [ ] Its result is visible to a visitor, or it is needed by something that is.

## Part 2: Foundation (supports all 8 changes)

- [ ] Every main page uses the shared head, menu and footer (`app/partials/`).
- [ ] Menu: Home, About, Products, Solutions, Services, Blog, Support, Fish Africa.
- [ ] Footer on every page includes the Privacy Policy link.
- [ ] Structured data uses skywavetech.co.zm; no `skywave.com` left.
- [ ] One site stylesheet with the chosen font, used by all pages.
- [ ] Routes for /products, /blog, /quote, /support and /installation exist in both `.htaccess` and
      `router.php`.
- [ ] Every page looks as it did before, apart from the intended changes (screenshots before and after).
- [ ] The Privacy Policy page and its `#data-deletion` anchor are unchanged.

## Part 3: The 8 changes ("complete when")

### C1 Product catalogue (WBS 1)
- [ ] Products page lets visitors browse by brand and by business need.
- [ ] A page for each brand, and a page for each product.
- [ ] Every product has an official photo, a one-line benefit, benefits, specifications and a datasheet link.
- [ ] Breadcrumbs, and product structured data with no price.
- [ ] No link to `skywavetech.cloud/shop` remains; "See products" goes to the catalogue.
- [ ] Works on a phone.

### C2 Quote request (WBS 2)
- [ ] "Add to quote" on product tiles and product pages.
- [ ] Basket keeps items while browsing; quantities can be changed and items removed.
- [ ] Details form asks: number of users, number of sites, cloud or on-site, installation needed, contact details.
- [ ] Bad entries get clear messages; spam trap, form token and send limit work.
- [ ] Confirmation shows a reference like `SWQ-20261215-K7F3`.
- [ ] Email arrives at the test address with every field; real recipients come from config only.
- [ ] A failed send shows the WhatsApp fallback and never shows success.
- [ ] The booking form no longer shows raw database errors (2.12).

### C3 Real photos and one consistent style (WBS 3, 0.8, 0.9)
- [ ] Font chosen by the user and applied site-wide.
- [ ] Homepage hero, Services and Solutions show real product or solution imagery.
- [ ] Images are WebP, sized and lazy-loaded; each page within its size budget.

### C4 Clear message (WBS 4)
- [ ] Draft headline and promises written (4.1) and **approved by management** (4.2).
- [ ] Homepage has one fixed headline section instead of the slider.
- [ ] No page shows only "Expertise, Customization, Reliable Support, Proven Track Record".
- [ ] FAQs on the homepage, Products and Services, with FAQ structured data.

### C5 Installation & Setup page (WBS 5)
- [ ] Six installation steps drafted, then **confirmed by the engineers** (5.1).
- [ ] Page live at /installation and in the menu.
- [ ] Linked from product pages and the quote confirmation.

### C6 Blog on the main site (WBS 6)
- [ ] The five old posts collected with text, images, dates and authors.
- [ ] /blog lists them; each post has its own page with article structured data.
- [ ] Posts link to related products.
- [ ] Sitemap includes pages, products and posts.
- [ ] Redirect list (old address to new) ready for the Odoo administrator.

### C7 Support Centre (WBS 7)
- [ ] Support hours and response targets drafted, then **approved by Support** (7.1).
- [ ] /support page with issue-type tiles, hours and targets, in the menu and footer.
- [ ] Urgent issues go to phone or WhatsApp.
- [ ] Ticket route working (option A or B, decision D5).
- [ ] Confirmation shows the expected response time.

### C8 About page (WBS 8)
- [ ] About text lightly edited (8.1) and **approved by management**.
- [ ] Customer logos and key figures (only ones already on the homepage).
- [ ] Layout uses the shared look.

## Part 4: Demo ready (WBS 9)

- [ ] Every route opens, locally and on the demo site.
- [ ] No broken links, none to the Odoo shop.
- [ ] Key pages checked on phone and desktop.
- [ ] All forms tested: quote, support, booking, spam and bad input.
- [ ] Mobile speed checked and the slowest pages fixed.
- [ ] Demo site updated from `beta` after the user approves the merge.
- [ ] Walkthrough: one journey from the homepage to a submitted quote.
