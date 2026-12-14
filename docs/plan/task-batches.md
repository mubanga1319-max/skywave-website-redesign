# Task batches: who does what, and in what order

Built from the Work Breakdown Structure. Tasks are grouped by how much they interrupt you, whether they are independent or sequential, which model should do them, and whether they need internet downloads. IDs match the WBS (`docs/plan/wbs.html`).

**Rules used**
- **Cheaper model:** mechanical tasks with a clear written spec and no design or security judgement (downloads, search and replace, moving content, routine checks).
- **Claude:** shared templates, routing, forms, security, emails, anything that other tasks build on.
- **Others:** needs you, management, Sales, Support, engineers, the technical team or the Odoo administrator.
- After each group, Claude reviews the cheaper model's output before the next group starts.

**Effort by who does it:** Claude 30 h, Cheaper model 20 h, Others 0.75 h (total 50.75 h; others' time is not counted).

## Order of work

1. **Gate 1 (your first sitting):** the Gate 1 row in Group A.
2. **In parallel:** Group B (cheaper model downloads), Group C (cheaper model independent tasks) and Group D foundation chain (Claude).
3. **After Group B:** the cheaper model processes the downloads (Group D, second part).
4. **After Group D foundation:** Groups E, F, G and H run side by side. **Gate 2** (your second sitting) happens here.
5. **Gate 3** (your third sitting), then Group I checks and the demo publish.
6. **After approval:** Groups J and K.

## Group A. Needs your input (answer in three sittings)

Mostly decisions and approvals. Ask in three batches so you are interrupted three times, not twenty.

| Sitting | When | What you give or approve | Task |
|---|---|---|---|
| Gate 1 | Before work starts | Whether to start from the manufacturer ranges or wait for Sales' list; the quote fields (users, sites, cloud or on-site, installation); the sales mailbox address; the demo date choice from the WBS note | 1.1, 2.1, 2.8 (address) |
| Gate 2 | Mon to Tue | Choice of typeface after the test page (0.8); homepage copy approval; the CRM email address from the Odoo administrator | 0.8, 4.2, 10.8 |
| Gate 3 | Tue to Wed | Engineers' installation description; support hours and response targets; About text approval; support option A or B (D5) | 5.1, 7.1, 8.1, 7.4 or 7.5 |

| ID | Task | Model | Input | Output | Depends on | Est. h |
|---|---|---|---|---|---|---|
| 1.1 | Confirm the brand and model list | Others | Sales list, or the Yeastar, Yealink, Grandstream, Fanvil and Sangoma ranges | Approved list: brand, category, model | - | 0 |
| 2.1 | Define the quote fields and the sizing questions | Others | Sales: what a quote needs | Approved list: users, sites, cloud or on-site, installation, contact details | - | 0.25 |
| 4.2 | Get the copy approved | Others | 4.1 | Approved copy | 4.1 | 0 |
| 5.1 | Get the six-step installation description confirmed | Others | Draft steps in the plan | Approved text | - | 0 |
| 7.1 | Get the support hours and response targets approved | Others | Draft values | Approved hours and targets | - | 0 |
| 8.1 | Review and lightly edit the existing About text | Others | Current About page | Approved text | - | 0.5 |
| 10.8 | Create the CRM email address (before M2 testing) | Others | - | Address in the settings file | - | 0 |

Subtotal: 0.75 h

## Group B. Internet downloads (do together, one session)

Needs internet access. Run them back to back, with the cheaper model, using a written checklist. Download the manufacturer datasheets in the same session, because task 1.5 needs them. Claude spot-checks that photos are official before use.

| ID | Task | Model | Input | Output | Depends on | Est. h |
|---|---|---|---|---|---|---|
| 1.3 | Collect official manufacturer photos (3 to 4 per product) | Cheaper model | Approved list (1.1); manufacturer websites | Raw photo folder with the source of each photo | 1.1 | 3 |
| 6.1 | Collect the five posts: text, images, dates, authors, old addresses | Cheaper model | Public pages on skywavetech.cloud | Content folder with the five posts and a list of the five old addresses | - | 0.75 |

Subtotal: 3.75 h

## Group C. Independent, no input needed (can start immediately)

No dependency on other tasks, no input from you. Mechanical, so the cheaper model does them while Claude starts Group D.

| ID | Task | Model | Input | Output | Depends on | Est. h |
|---|---|---|---|---|---|---|
| 0.1 | Confirm the beta branch is current and set the checkpoint | Cheaper model | beta and master branches | Branch ready; checkpoint m0-start saved | - | 0.25 |
| 0.2 | Audit the six root pages: what is shared and what differs | Cheaper model | index, about, products, services, solutions, fishafrica | List of shared parts (head, menu, footer, structured data, chat scripts) and page-specific parts | 0.1 | 0.25 |
| 0.10 | Correct the company address in the structured data (18 places) | Cheaper model | Every skywave.com occurrence | Structured data names skywavetech.co.zm; none left | 0.3 | 0.25 |
| 2.12 | Remove the raw database error from the booking handler | Cheaper model | booking_process.php | Generic error message only | - | 0.25 |

Subtotal: 1 h

## Group D. Sequential: foundation chain, then content from the downloads

Claude does the shared-parts chain in order (each step needs the one before). The cheaper model processes the downloaded material once Group B is done.

| ID | Task | Model | Input | Output | Depends on | Est. h |
|---|---|---|---|---|---|---|
| 0.3 | Build the shared head part (title, description, structured data as variables) | Claude | Audit (0.2) | Head part that every page includes | 0.2 | 0.5 |
| 0.4 | Build the shared header and menu: Home, About, Products, Solutions, Services, Blog, Support, Fish Africa | Claude | Audit (0.2); menu in the plan | Header part; active-page highlight still works with nav.js | 0.2 | 0.5 |
| 0.5 | Build the shared footer, including the chat scripts | Claude | Audit (0.2) | Footer part | 0.2 | 0.25 |
| 0.6 | Convert the homepage to the shared parts and compare with the current page | Claude | 0.3 to 0.5 | Homepage identical to today; before and after screenshots | 0.3, 0.4, 0.5 | 0.5 |
| 0.7 | Convert the other five pages (menu and footer updated; Fish Africa content unchanged) | Claude | 0.6 | All six pages use the shared parts | 0.6 | 1 |
| 0.8 | Compare the four typeface options on a test page and choose one | Claude | Shortlist: Exo 2, Outfit, Urbanist, Lexend | One typeface chosen and recorded | 0.6 | 0.5 |
| 0.9 | Set the shared look in one stylesheet: typeface, colours, spacing, button, card, grid, form | Claude | Chosen typeface (0.8) | Site stylesheet used by all pages | 0.8 | 0.75 |
| 0.11 | Add address rules for /products, /blog, /quote, /support to .htaccess and router.php | Claude | 0.7 | Rules in both files; a list of routes to test | 0.7 | 0.5 |
| 0.12 | Check all six pages and save checkpoint m0 | Claude | 0.1 to 0.11 | Checkpoint m0; regression screenshots | 0.1 to 0.11 | 0.25 |
| 1.2 | Define the product data fields | Claude | 1.1 | Field list: brand, category, need tags, slug, summary, benefits, who it is for, grouped specifications, photos, datasheet link | 1.1 | 0.25 |
| 1.4 | Optimise the photos (WebP, sizes, file names) | Cheaper model | 1.3 | Product images in the images folder by brand | 1.3 | 1 |
| 1.5 | Write the product content: one-line summary, three business benefits, who it is for, grouped specifications, datasheet link | Cheaper model | Manufacturer datasheets (1.3) | Content for every product | 1.2, 1.3 | 2 |
| 1.6 | Create the product data file (brands, categories, need tags, products) | Cheaper model | 1.2, 1.5 | Data file the pages are built from | 1.5 | 0.5 |
| 6.2 | Define the post file format: title, address name, date, author, cover image, summary, related products | Claude | 6.1 | Format used by every post | 6.1 | 0.25 |

Subtotal: 8.75 h

## Group E. Sequential: product catalogue build

Needs Group D finished and the data file (1.6). Claude builds the templates in order; the cheaper model does the link replacement and checks.

| ID | Task | Model | Input | Output | Depends on | Est. h |
|---|---|---|---|---|---|---|
| 1.7 | Build the Products page: browse by brand and by business need | Claude | 1.6 | Products page with both ways of browsing | 1.6 | 1 |
| 1.8 | Build the brand page: status line (for example Authorized Yeastar Distributor in Zambia), product lines, model grid | Claude | 1.6 | Brand page template | 1.6 | 0.75 |
| 1.9 | Build the product tile (photo, name, one-line benefit) and the category grid | Claude | 0.9, 1.6 | Tile and grid used by brand and category pages | 1.6 | 0.75 |
| 1.10 | Build the product page: gallery, benefits, specifications, datasheet, related models, Add to quote button | Claude | 1.4, 1.6 | Product page template | 1.9 | 1.5 |
| 1.11 | Add breadcrumbs and product structured data | Claude | 1.8, 1.10 | Breadcrumbs on all catalogue pages; valid product data | 1.10 | 0.5 |
| 1.12 | Wire the routes /products, /products/{brand}, /products/{product} | Claude | 0.11 | Routes work locally and in .htaccess | 1.7, 1.8, 1.10 | 0.5 |
| 1.13 | Replace every shop link and "See products" button; link the brand logos | Cheaper model | 1.12 | No link to skywavetech.cloud/shop remains | 1.12 | 0.5 |
| 1.14 | Check the catalogue and save checkpoint m1 | Cheaper model | 1.1 to 1.13 | Every product has a photo and a benefit; no shop link; mobile checked; checkpoint m1 | 1.13 | 0.5 |

Subtotal: 6 h

## Group F. Sequential: quote request build

Needs the product page (1.10). Claude builds the basket, form, handler and emails in order, because they depend on each other and involve security.

| ID | Task | Model | Input | Output | Depends on | Est. h |
|---|---|---|---|---|---|---|
| 2.2 | Build the basket: add, remove, change quantity, kept while browsing | Claude | Product pages (M1) | Basket that works across pages | 1.10 | 0.75 |
| 2.3 | Connect Add to quote on tiles and product pages | Claude | 2.2 | Button adds the product with quantity | 2.2 | 0.5 |
| 2.4 | Build the quote basket page | Claude | 2.2 | Basket page listing items | 2.2 | 0.75 |
| 2.5 | Build the details page: sizing questions and contact fields, with checks on the entries | Claude | 2.1 | Form with clear error messages | 2.4 | 1 |
| 2.6 | Build the quote handler: validate, spam trap, limit on repeated sends, form token | Claude | 2.5 | Handler that accepts good requests and rejects bad ones | 2.5 | 1 |
| 2.7 | Generate the reference number (date plus a short code) | Claude | 2.6 | Unique reference such as SWQ-20261215-K7F3 | 2.6 | 0.25 |
| 2.8 | Send the emails: to the sales mailbox and the Odoo CRM address, and an acknowledgement to the customer | Claude | Recipient addresses; Odoo CRM address from the Odoo administrator | Three emails sent; addresses kept in the settings file, not in the code | 2.7 | 0.75 |
| 2.9 | Build the confirmation page with the reference number | Claude | 2.7 | Confirmation shown after sending | 2.6 | 0.5 |
| 2.10 | Handle a failed send: ask the visitor to use WhatsApp | Cheaper model | 2.8 | Clear message; nothing shown as success | 2.8 | 0.25 |
| 2.11 | Test end to end: good request, bad entries, spam, email arrival | Claude | 2.1 to 2.10 | Test log; email received with every field | 2.10 | 1 |

Subtotal: 6.75 h

## Group G. Sequential: blog build and migration

Needs Group B (6.1) and the shared look (0.9). Claude builds the templates; the cheaper model moves the posts and builds the sitemap and lists.

| ID | Task | Model | Input | Output | Depends on | Est. h |
|---|---|---|---|---|---|---|
| 6.3 | Build the loader that reads the posts and sorts them by date | Claude | 6.2 | Posts available to the pages | 6.2 | 0.5 |
| 6.4 | Build the blog page: card grid | Claude | 6.3; 0.9 | /blog listing | 6.3 | 0.75 |
| 6.5 | Build the post page: author, cover, text, related products, Talk to an expert button, share links | Claude | 6.3; 1.9 | Post template | 6.3 | 1 |
| 6.6 | Add article data and page description for each post | Claude | 6.5 | Valid article data on every post | 6.5 | 0.5 |
| 6.7 | Move the five posts into the new format with optimised images and product links | Cheaper model | 6.1, 6.5 | Five posts live on the main website | 6.5 | 1 |
| 6.8 | Generate the sitemap (pages, products, posts) | Cheaper model | 1.12, 6.7 | sitemap.xml that updates itself | 6.7 | 0.5 |
| 6.9 | Prepare the redirect list: five old addresses to five new addresses | Cheaper model | 6.1, 6.7 | List the Odoo administrator can enter | 6.7 | 0.25 |
| 6.10 | Check the posts on phone and desktop; save checkpoint m3 | Cheaper model | 6.1 to 6.9 | Checkpoint m3 | 6.9 | 0.5 |

Subtotal: 5 h

## Group H. Pages and messaging (mixed; some need your approval first)

Can run alongside E, F and G once Group D is done. The ones waiting on an approval are marked in Group A.

| ID | Task | Model | Input | Output | Depends on | Est. h |
|---|---|---|---|---|---|---|
| 3.1 | Use product or solution imagery in the homepage hero instead of the stock photo | Claude | Product photos (1.4); existing hero image | Homepage hero with relevant imagery | 1.4 | 0.5 |
| 3.2 | Add product or solution imagery to the Services and Solutions pages | Claude | Product photos (1.4) | Each page carries real content imagery | 1.4 | 0.75 |
| 3.3 | Apply the image rules everywhere: WebP, sizes, lazy loading, descriptive alt text | Cheaper model | All pages | Rules applied; image size per page within budget | 3.1, 3.2 | 1 |
| 4.1 | Draft the homepage headline and three or four specific promise statements | Claude | Examples in the report | Draft copy | - | 0.5 |
| 4.3 | Replace the slider with one fixed headline section | Claude | 4.2; 3.1 | New homepage hero | 4.2 | 0.5 |
| 4.4 | Replace the generic value blocks on the homepage, Services and About | Cheaper model | 4.2 | No page shows only Expertise, Customization, Reliable Support, Proven Track Record | 4.2 | 0.5 |
| 4.5 | Write five or six FAQs for the homepage, Products and Services | Cheaper model | Sales and Support common questions | FAQ content | - | 1 |
| 4.6 | Build the FAQ block with its page data | Claude | 4.5 | FAQ on the homepage, Products and Services | 4.5 | 0.5 |
| 5.2 | Build the Installation & Setup page and add it to the menu | Claude | 5.1; 0.9 | Page live in the menu | 5.1 | 1 |
| 5.3 | Link the page from product pages and the quote confirmation | Cheaper model | 5.2; 1.10; 2.9 | Links in place | 5.2 | 0.25 |
| 7.2 | Build the Support page: issue-type tiles, hours and targets, what the customer does and what Skywave handles, FAQs by product | Claude | 7.1; 0.9 | Support page live in the menu and footer | 7.1 | 1.5 |
| 7.3 | Add the urgent route: phone and WhatsApp buttons | Cheaper model | 7.2 | Urgent issues go to phone or WhatsApp | 7.2 | 0.25 |
| 7.4 | Option A: button to the Odoo ticket page (if D5 is A) | Cheaper model | Odoo ticket page address | Button opens the ticket page | 7.2 | 0.25 |
| 7.5 | Option B: ticket form and handler, emailed to the Odoo helpdesk address (if D5 is B) | Claude | Helpdesk address from the Odoo administrator | Ticket created in Odoo from a test submission | 7.2 | 1.25 |
| 7.6 | Show a confirmation with the expected response time | Cheaper model | 7.5 or 7.4 | Confirmation message | 7.5 | 0.5 |
| 8.2 | Add the customer logos and key figures from the homepage | Cheaper model | Homepage content | Logos and figures on About | 8.1 | 0.5 |
| 8.3 | Refresh the About layout with the shared look | Claude | 0.9 | About page in the new style | 8.2 | 0.75 |
| M4.x | Check the pages and save checkpoint m4 | Cheaper model | 3.1 to 8.3 | Checkpoint m4 | all above | 0.25 |

Subtotal: 11.75 h

## Group I. Checks and demo publish

Everything before it must be finished. The cheaper model runs the routine checks; Claude covers forms, speed and the walkthrough.

| ID | Task | Model | Input | Output | Depends on | Est. h |
|---|---|---|---|---|---|---|
| 9.1 | Run the route list on local and on the demo site | Cheaper model | Route list (0.11) | Every route opens | M4 | 0.5 |
| 9.2 | Audit every link: none broken, none to the Odoo shop | Cheaper model | All pages | Clean link report | M4 | 0.5 |
| 9.3 | Check key pages on phone and desktop | Cheaper model | All new pages | Visual check log; fixes made | M4 | 1 |
| 9.4 | Test all forms: quote, support, booking, spam and bad entries | Claude | Forms | Test log | M4 | 0.75 |
| 9.5 | Check speed on mobile and fix the slowest pages (target: main image shows in under 2.5 s) | Claude | All pages | Speed report; fixes made | M4 | 1 |
| 9.6 | Publish to the demo site (beta) and verify it | Cheaper model | Beta branch | Demo site shows the new version | 9.1 to 9.5 | 0.5 |
| 9.7 | Write the walkthrough: one journey from homepage to a submitted quote, one support journey; save checkpoint m5 | Claude | 9.6 | Walkthrough notes; checkpoint m5 | 9.6 | 0.5 |

Subtotal: 4.75 h

## Group J. Release preparation (after approval)

Starts when management approves the demo.

| ID | Task | Model | Input | Output | Depends on | Est. h |
|---|---|---|---|---|---|---|
| 10.1 | Prepare the release: list of changed files and new settings (recipient addresses) | Claude | Approved demo | Release list and updated settings template | Approval | 0.5 |
| 10.2 | Write the release checklist and rollback steps for the technical team | Cheaper model | 10.1 | One-page checklist | 10.1 | 0.5 |
| 10.7 | Test a quote and a support request on the live site | Claude | 10.5, 10.6 | Both reach their destination | 10.6 | 0.5 |
| 10.10 | Send the new sitemap to Google Search Console | Cheaper model | sitemap.xml | Sitemap accepted | 10.4 | 0.25 |
| 10.11 | Check that analytics events are recorded | Cheaper model | Analytics access | Events for quote, support and WhatsApp clicks visible | 10.4 | 0.5 |

Subtotal: 2.25 h

## Group K. Done by the technical team and Odoo administrator

Not done by Website Development. Listed so nothing is forgotten.

| ID | Task | Model | Input | Output | Depends on | Est. h |
|---|---|---|---|---|---|---|
| 10.3 | Back up the live site files | Others | Live site | Backup saved | 10.2 | 0 |
| 10.4 | Publish the approved version to cPanel | Others | Release from GitHub | New version on the live host | 10.3 | 0 |
| 10.5 | Fill in the settings file on the live host (recipient addresses) | Others | 10.1 | Settings in place | 10.4 | 0 |
| 10.6 | Confirm the PHP version and email sending on the live host | Others | Live host | Version is a patched one; test email arrives | 10.4 | 0 |
| 10.9 | Enter the five blog redirects in Odoo (any time after the posts are live) | Others | Redirect list (6.9) | Old addresses open the new posts | 10.4 | 0 |

Subtotal: 0 h
