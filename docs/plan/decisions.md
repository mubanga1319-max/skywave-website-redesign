# Decisions for the overnight runs

Runs read this file. Update it when the user decides something.

font: Poppins (current font kept, user 18 Dec; Outfit test kept for reference)
demo: Wednesday 16 December 2026, full scope (all five brands)
products: start from the manufacturer ranges (Yeastar, Yealink, Grandstream, Fanvil, Sangoma)
quote fields: number of users, number of sites, cloud or on-site, installation needed, contact details
quote recipients: sales@skywavetech.co.zm (already on the homepage), plus the Odoo CRM address when the Odoo
  administrator creates it. Runs keep using the test address from config; the real address goes into
  app/config.php only at task 2.8, after testing.
support response target: 30 minutes (first response; confirm whether it applies to all priorities)
support hours: not confirmed yet (the user is confirming)
support option (D5): not decided yet; recommendation B, A as fallback
merging: runs merge into claude/demo-build only; the user approves merging into beta
menu addition (14 Dec, on master as 7f1874f): a 'Cybersecurity' tab after Fish Africa, linking to /cybersecurity
  (cybersecurity.php + public/css/cybersecurity.css). Merge master into the build and add the tab to the shared menu.
  Do not change Fish Africa's content (marketing's request).
menu change (14 Dec, management, on master as 57b4063): REPLACES the Cybersecurity-tab note above.
  No Fish Africa or Cybersecurity tabs. 'Solutions' opens an overview page (solutions.php) with three wide option
  rows: VoIP (/voip, the former Solutions content), Fish Africa (/fishafrica), Cybersecurity (/cybersecurity).
  No drop-down menu. nav.js highlights Solutions on all three. Merge master into the build before the shared menu work.
v1 (18 Dec, user): management has not answered the approvals, so v1 is built with the W1 drafts and Outfit;
  every [[TO CONFIRM]] stays visible in the drafts. v2 swaps in management's answers.
blog (18 Dec, user): move 4 posts. Skip "VOIP PBX SYSTEM" (old post, its Odoo page gives HTTP 500); no redirect
  needed beyond pointing its old address to /blog.
homepage look (18 Dec, user): wants more attractive images with people, like the feel of x2comms.co.uk.
  Proposed: short X2-style banner with one headline and photo beside the text (not behind), promise cards,
  alternating text/photo sections, logos, latest 3 posts, FAQ. Photos: official manufacturer scene photos with
  people; keep the call-centre photo (hero1.jpg), drop the glass building.
services/solutions images (18 Dec, user): need better pictures; use official software screenshots and
  installation photos from the brands (docs/plan/raw/services/).
brands (18 Dec, user): Skywave does NOT sell Dell or HP; remove their logos from the Products page in v1.
photos (18 Dec, user): no real photos of Skywave engineers are available; use official manufacturer imagery only.
downloads (18 Dec, user): save tokens: use Python scripts (tools/downloads/) instead of agents where possible.
  Fanvil's site (fanvil.com) was down for maintenance on 18 Dec: retry later.
people photos (18 Dec, user): photos of teams/people at work do not have to come from manufacturers. Legal rule:
  CC0 / public domain only, from StockSnap or Rawpixel public domain (no Flickr); record each source in
  docs/plan/raw/people/SOURCES.md; before publishing, re-check the source page; no famous people, no visible
  brand logos, nothing implying the people endorse Skywave. Manufacturer photos: product pages only; skip
  partner-kit/stock images with unclear licences (e.g. Grandstream hero candidates).
  This replaces the earlier "no stock images" rule for these pages; tell management in v2.
look (18 Dec, user): v1 is a SMALL improvement of the current site, not a new design. Keep the current font
  (Poppins) and colours. This replaces "font: Outfit" above; the font test stays for reference only.
brand emphasis (18 Dec, user): Yealink and Yeastar first, Fanvil third, then Grandstream and Sangoma.
  Use this order in menus, brand lists, filters and the Products page.
catalogue additions (18 Dec, user): lower-level Yealink desk phones (T30P, T31G, T31W, T34W, T42U, T44U,
  T44W, T53W) and the Yeastar S-Series PBX (S20, S50, S412) alongside the P-Series.
quote journey (18 Dec, user): no basket or quantities while browsing. "Request a quote" opens /quote, a guided
  journey: 1 what you need, 2 about your business (users, sites, cloud or on-site, installation, current system,
  lines, agents, timeline), 3 suggested products with quantities, 4 contact, 5 check and send. Plus a "special
  request" path (free text) that still sends with a reference. Sales gets an automatic draft quote (items, quantities,
  reasons, no prices); saved in the database too. Default suggestion is always Yeastar (systems, gateways) and
  Yealink (phones, conferencing); every item offers alternatives from the other brands. Sizing rules are a starting
  point for Sales to check.
homepage (18 Dec, user): keep every word the marketing team wrote (slider messages, About, What We Do Best,
  Why Choose, numbers, contacts). Design only: photo beside the text (sharp; the old full-width backgrounds were
  stretched and blurry), glass-building slide replaced by the Yealink office photo, photos on the 3 cards, icons on
  the 4 Why cards, real brand logos in "Partners & Brands" (was empty "Partner" cards), one button style
  (blue main, blue outline second; white/outline on blue banners), one heading style. No new FAQ text.
