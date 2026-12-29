# B1 task 0.2: what the root pages share and what differs

Audited 18 Dec 2026 on claude/demo-build after merging master (429dfce). Ten root pages:
index, about, products, solutions, services, voip, fishafrica, cybersecurity, privacy-policy, malawi-office.

## Shared (identical or nearly identical on every page)
- `<head>`: charset, viewport, Google Fonts preconnect and Poppins 400/500/600/700, favicon, apple-touch-icon.
- Organization structured data. Two versions existed: `"@type": "Company"` (not a schema.org type) with an empty
  Facebook `sameAs` on index, about and fishafrica; `"@type": "Organization"` on the newer pages. voip.php named
  `https://skywave.com`.
- Header: logo, menu (Home, About, Products, Solutions, Services, Why Us, Resources → Odoo blog), hamburger
  button (`navbar`, `navMenu`, `menuBtn` ids used by the page JS and nav.js).
- Footer: same links (plus Malawi Office and Privacy Policy) on every page; "Contact Us" was `#contact` on the
  homepage and `index#contact` elsewhere. Fish Africa's footer also had a Fish Africa link.
- Scripts at the end: one page script, nav.js, two Odoo live-chat scripts, click-to-call.js (not on Fish Africa).

## Differs per page
| Page | Page CSS | Page JS | body class | header class | Page schema |
|---|---|---|---|---|---|
| index | index.css | index.js | - | - | HomePage |
| about | about.css | about.js | - | - | AboutPage (url said products.php) |
| products | fishafrica.css, offerings.css | fishafrica.js | sw-page | transparent (white logo) | WebPage |
| solutions | about.css, solutions.css | about.js | - | - | WebPage |
| services | fishafrica.css, offerings.css | fishafrica.js | sw-page | transparent | WebPage |
| voip | fishafrica.css, offerings.css | fishafrica.js | sw-page | transparent | WebPage |
| fishafrica | fishafrica.css | fishafrica.js | - | transparent | WebPage; page redirects to /solutions (hidden) |
| cybersecurity | about.css, cybersecurity.css | about.js | - | - | WebPage |
| privacy-policy | about.css, privacy.css | about.js | - | - | WebPage |
| malawi-office | fishafrica.css, offerings.css | fishafrica.js | sw-page | transparent | LocalBusiness (Malawi) |

Also per page: title, meta description, canonical (only on 3 pages), the hero and all content between header and footer.
Several pages reuse another page's CSS/JS (fishafrica.*, about.*); left as is, task 0.9 tidies styles.
