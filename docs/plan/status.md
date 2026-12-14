# Task status

Kept up to date by the audit runs (A1, A2, ...). One row per WBS task (`docs/plan/wbs.html`).
The WBS summary says 88 tasks; the task tables hold 87 rows (M4 lists 21, not 22).

Type: D download, W writing, P processing, B build, M mechanical, A audit or check, X needs a person.
Status: todo, in-run, done, partial, blocked, approved. Commit is the done commit on the run branch; checkpoint is the tag that first contains it.

| ID | Task | Change | Type | Run | Status | Commit | Checkpoint | Done when |
|---|---|---|---|---|---|---|---|---|
| 0.1 | Confirm the beta branch is current and set the checkpoint | Foundation (supports all 8) | A | B1 | in-run | - | - | Branch ready; checkpoint m0-start saved |
| 0.2 | Audit the six root pages: what is shared and what differs | Foundation (supports all 8) | A | B1 | in-run | - | - | List of shared parts (head, menu, footer, structured data, chat scripts) and page-specific parts |
| 0.3 | Build the shared head part (title, description, structured data as variables) | Foundation (supports all 8) | B | B1 | in-run | - | - | Head part that every page includes |
| 0.4 | Build the shared header and menu: Home, About, Products, Solutions, Services, Blog, Support, Fish Africa | Foundation (supports all 8) | B | B1 | in-run | - | - | Header part; active-page highlight still works with nav.js |
| 0.5 | Build the shared footer, including the chat scripts | Foundation (supports all 8) | B | B1 | in-run | - | - | Footer part |
| 0.6 | Convert the homepage to the shared parts and compare with the current page | Foundation (supports all 8) | B | B1 | in-run | - | - | Homepage identical to today; before and after screenshots |
| 0.7 | Convert the other five pages (menu and footer updated; Fish Africa content unchanged) | Foundation (supports all 8) | B | B1 | in-run | - | - | All six pages use the shared parts |
| 0.8 | Compare the four typeface options on a test page and choose one | Foundation (supports all 8) | W | W2 | in-run | - | - | One typeface chosen and recorded |
| 0.9 | Set the shared look in one stylesheet: typeface, colours, spacing, button, card, grid, form | Foundation (supports all 8) | B | - | todo | - | - | Site stylesheet used by all pages |
| 0.10 | Correct the company address in the structured data (18 places) | Foundation (supports all 8) | M | B1 | in-run | - | - | Structured data names skywavetech.co.zm; none left |
| 0.11 | Add address rules for /products, /blog, /quote, /support to .htaccess and router.php | Foundation (supports all 8) | B | B1 | in-run | - | - | Rules in both files; a list of routes to test |
| 0.12 | Check all six pages and save checkpoint m0 | Foundation (supports all 8) | A | - | todo | - | - | Checkpoint m0; regression screenshots |
| 1.1 | Confirm the brand and model list | C1 Product catalogue | X | - | todo | - | - | Approved list: brand, category, model |
| 1.2 | Define the product data fields | C1 Product catalogue | W | - | todo | - | - | Field list: brand, category, need tags, slug, summary, benefits, who it is for, grouped specifications, photos, datasheet link |
| 1.3 | Collect official manufacturer photos (3 to 4 per product) | C1 Product catalogue | D | - | todo | - | - | Raw photo folder with the source of each photo |
| 1.4 | Optimise the photos (WebP, sizes, file names) | C1 Product catalogue | P | - | todo | - | - | Product images in the images folder by brand |
| 1.5 | Write the product content: one-line summary, three business benefits, who it is for, grouped specifications, datasheet link | C1 Product catalogue | W | - | todo | - | - | Content for every product |
| 1.6 | Create the product data file (brands, categories, need tags, products) | C1 Product catalogue | P | - | todo | - | - | Data file the pages are built from |
| 1.7 | Build the Products page: browse by brand and by business need | C1 Product catalogue | B | - | todo | - | - | Products page with both ways of browsing |
| 1.8 | Build the brand page: status line (for example Authorized Yeastar Distributor in Zambia), product lines, model grid | C1 Product catalogue | B | - | todo | - | - | Brand page template |
| 1.9 | Build the product tile (photo, name, one-line benefit) and the category grid | C1 Product catalogue | B | - | todo | - | - | Tile and grid used by brand and category pages |
| 1.10 | Build the product page: gallery, benefits, specifications, datasheet, related models, Add to quote button | C1 Product catalogue | B | - | todo | - | - | Product page template |
| 1.11 | Add breadcrumbs and product structured data | C1 Product catalogue | B | - | todo | - | - | Breadcrumbs on all catalogue pages; valid product data |
| 1.12 | Wire the routes /products, /products/{brand}, /products/{product} | C1 Product catalogue | B | - | todo | - | - | Routes work locally and in .htaccess |
| 1.13 | Replace every shop link and "See products" button; link the brand logos | C1 Product catalogue | M | - | todo | - | - | No link to skywavetech.cloud/shop remains |
| 1.14 | Check the catalogue and save checkpoint m1 | C1 Product catalogue | A | - | todo | - | - | Every product has a photo and a benefit; no shop link; mobile checked; checkpoint m1 |
| 2.1 | Define the quote fields and the sizing questions | C2 Quote request | B | - | todo | - | - | Approved list: users, sites, cloud or on-site, installation, contact details |
| 2.2 | Build the basket: add, remove, change quantity, kept while browsing | C2 Quote request | B | - | todo | - | - | Basket that works across pages |
| 2.3 | Connect Add to quote on tiles and product pages | C2 Quote request | B | - | todo | - | - | Button adds the product with quantity |
| 2.4 | Build the quote basket page | C2 Quote request | B | - | todo | - | - | Basket page listing items |
| 2.5 | Build the details page: sizing questions and contact fields, with checks on the entries | C2 Quote request | B | - | todo | - | - | Form with clear error messages |
| 2.6 | Build the quote handler: validate, spam trap, limit on repeated sends, form token | C2 Quote request | B | - | todo | - | - | Handler that accepts good requests and rejects bad ones |
| 2.7 | Generate the reference number (date plus a short code) | C2 Quote request | B | - | todo | - | - | Unique reference such as SWQ-20261215-K7F3 |
| 2.8 | Send the emails: to the sales mailbox and the Odoo CRM address, and an acknowledgement to the customer | C2 Quote request | B | - | todo | - | - | Three emails sent; addresses kept in the settings file, not in the code |
| 2.9 | Build the confirmation page with the reference number | C2 Quote request | B | - | todo | - | - | Confirmation shown after sending |
| 2.10 | Handle a failed send: ask the visitor to use WhatsApp | C2 Quote request | B | - | todo | - | - | Clear message; nothing shown as success |
| 2.11 | Test end to end: good request, bad entries, spam, email arrival | C2 Quote request | A | - | todo | - | - | Test log; email received with every field |
| 2.12 | Remove the raw database error from the booking handler | C2 Quote request | M | M1 | in-run | - | - | Generic error message only |
| 6.1 | Collect the five posts: text, images, dates, authors, old addresses | C6 Blog | D | - | todo | - | - | Content folder with the five posts and a list of the five old addresses |
| 6.2 | Define the post file format: title, address name, date, author, cover image, summary, related products | C6 Blog | W | - | todo | - | - | Format used by every post |
| 6.3 | Build the loader that reads the posts and sorts them by date | C6 Blog | B | - | todo | - | - | Posts available to the pages |
| 6.4 | Build the blog page: card grid | C6 Blog | B | - | todo | - | - | /blog listing |
| 6.5 | Build the post page: author, cover, text, related products, Talk to an expert button, share links | C6 Blog | B | - | todo | - | - | Post template |
| 6.6 | Add article data and page description for each post | C6 Blog | B | - | todo | - | - | Valid article data on every post |
| 6.7 | Move the five posts into the new format with optimised images and product links | C6 Blog | P | - | todo | - | - | Five posts live on the main website |
| 6.8 | Generate the sitemap (pages, products, posts) | C6 Blog | B | - | todo | - | - | sitemap.xml that updates itself |
| 6.9 | Prepare the redirect list: five old addresses to five new addresses | C6 Blog | M | - | todo | - | - | List the Odoo administrator can enter |
| 6.10 | Check the posts on phone and desktop; save checkpoint m3 | C6 Blog | A | - | todo | - | - | Checkpoint m3 |
| 3.1 | Use product or solution imagery in the homepage hero instead of the stock photo | C3 Photos and style | B | - | todo | - | - | Homepage hero with relevant imagery |
| 3.2 | Add product or solution imagery to the Services and Solutions pages | C3 Photos and style | B | - | todo | - | - | Each page carries real content imagery |
| 3.3 | Apply the image rules everywhere: WebP, sizes, lazy loading, descriptive alt text | C3 Photos and style | B | - | todo | - | - | Rules applied; image size per page within budget |
| 4.1 | Draft the homepage headline and three or four specific promise statements | C4 Clear message | W | W1 | in-run | - | - | Draft copy |
| 4.2 | Get the copy approved | C4 Clear message | X | - | todo | - | - | Approved copy |
| 4.3 | Replace the slider with one fixed headline section | C4 Clear message | B | - | todo | - | - | New homepage hero |
| 4.4 | Replace the generic value blocks on the homepage, Services and About | C4 Clear message | B | - | todo | - | - | No page shows only Expertise, Customization, Reliable Support, Proven Track Record |
| 4.5 | Write five or six FAQs for the homepage, Products and Services | C4 Clear message | W | W1 | in-run | - | - | FAQ content |
| 4.6 | Build the FAQ block with its page data | C4 Clear message | B | - | todo | - | - | FAQ on the homepage, Products and Services |
| 5.1 | Get the six-step installation description confirmed | C5 Installation page | X | - | todo | - | - | Approved text |
| 5.2 | Build the Installation & Setup page and add it to the menu | C5 Installation page | B | - | todo | - | - | Page live in the menu |
| 5.3 | Link the page from product pages and the quote confirmation | C5 Installation page | B | - | todo | - | - | Links in place |
| 7.1 | Get the support hours and response targets approved | C7 Support Centre | X | - | todo | - | - | Approved hours and targets |
| 7.2 | Build the Support page: issue-type tiles, hours and targets, what the customer does and what Skywave handles, FAQs by product | C7 Support Centre | B | - | todo | - | - | Support page live in the menu and footer |
| 7.3 | Add the urgent route: phone and WhatsApp buttons | C7 Support Centre | B | - | todo | - | - | Urgent issues go to phone or WhatsApp |
| 7.4 | Option A: button to the Odoo ticket page (if D5 is A) | C7 Support Centre | B | - | todo | - | - | Button opens the ticket page |
| 7.5 | Option B: ticket form and handler, emailed to the Odoo helpdesk address (if D5 is B) | C7 Support Centre | B | - | todo | - | - | Ticket created in Odoo from a test submission |
| 7.6 | Show a confirmation with the expected response time | C7 Support Centre | B | - | todo | - | - | Confirmation message |
| 8.1 | Review and lightly edit the existing About text | C8 About page | W | W1 | in-run | - | - | Approved text |
| 8.2 | Add the customer logos and key figures from the homepage | C8 About page | B | - | todo | - | - | Logos and figures on About |
| 8.3 | Refresh the About layout with the shared look | C8 About page | B | - | todo | - | - | About page in the new style |
| 9.1 | Run the route list on local and on the demo site | Demo checks | A | - | todo | - | - | Every route opens |
| 9.2 | Audit every link: none broken, none to the Odoo shop | Demo checks | A | - | todo | - | - | Clean link report |
| 9.3 | Check key pages on phone and desktop | Demo checks | A | - | todo | - | - | Visual check log; fixes made |
| 9.4 | Test all forms: quote, support, booking, spam and bad entries | Demo checks | A | - | todo | - | - | Test log |
| 9.5 | Check speed on mobile and fix the slowest pages (target: main image shows in under 2.5 s) | Demo checks | A | - | todo | - | - | Speed report; fixes made |
| 9.6 | Publish to the demo site (beta) and verify it | Demo checks | A | - | todo | - | - | Demo site shows the new version |
| 9.7 | Write the walkthrough: one journey from homepage to a submitted quote, one support journey; save checkpoint m5 | Demo checks | A | - | todo | - | - | Walkthrough notes; checkpoint m5 |
| 10.1 | Prepare the release: list of changed files and new settings (recipient addresses) | Release | M | - | todo | - | - | Release list and updated settings template |
| 10.2 | Write the release checklist and rollback steps for the technical team | Release | M | - | todo | - | - | One-page checklist |
| 10.3 | Back up the live site files | Release | X | - | todo | - | - | Backup saved |
| 10.4 | Publish the approved version to cPanel | Release | X | - | todo | - | - | New version on the live host |
| 10.5 | Fill in the settings file on the live host (recipient addresses) | Release | X | - | todo | - | - | Settings in place |
| 10.6 | Confirm the PHP version and email sending on the live host | Release | X | - | todo | - | - | Version is a patched one; test email arrives |
| 10.7 | Test a quote and a support request on the live site | Release | A | - | todo | - | - | Both reach their destination |
| 10.8 | Create the CRM email address (before M2 testing) | Release | X | - | todo | - | - | Address in the settings file |
| 10.9 | Enter the five blog redirects in Odoo (any time after the posts are live) | Release | X | - | todo | - | - | Old addresses open the new posts |
| 10.10 | Send the new sitemap to Google Search Console | Release | A | - | todo | - | - | Sitemap accepted |
| 10.11 | Check that analytics events are recorded | Release | A | - | todo | - | - | Events for quote, support and WhatsApp clicks visible |
| T1 | Test and audit scripts (planning meeting item 4) | Demo checks | T | T1 | in-run | - | - | One command runs syntax, routes, links, leftover-link and screenshot checks |
| 5.1d, 7.1d | Drafts of the installation steps and support hours, for approval | C5, C7 | W | W1 | in-run | - | - | Drafts in docs/plan/drafts.md |
