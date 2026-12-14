# Skywave website redesign: research notes

Working notes from reviewing other companies' websites. Each entry records what we liked, what we
saw on the real site, and what Skywave should take from it. These notes become the redesign plan
for the `beta` branch and the basis of the improvement report.

Priorities going in:
- **Products section**: needs the biggest improvement (no real products, models or detail today).
- **Images**: too few across the site, and the ones we have are weak.

---

## Sites reviewed

<!-- One section per site, added as we go:

### <Company> — <url>
**What caught your eye:**
**What we saw:**
**Opinion:**
**Takeaway for Skywave:**
-->

---

### Event Flow (South Africa)
**What caught your eye:** Good website overall; nothing disliked.
**What we saw:** Not reviewed. The site couldn't be located (Event-Flo, Flock and the UK Eventflow
didn't match). Revisit if the URL turns up.

### Redstar Africa Networks (Kenya) — https://redstarafrica.com
**What caught your eye** (your list, from browsing the site):
1. **Image quality is very high.** Photos are sharp and professional.
2. **Fonts and layout**: the UI is well organised and stays simple and clean.
3. **PBX features section**: a good presentation of what the phone systems can do.
4. **Products section**: strong overall.
5. **Sliding motion / animation** as you move through the site.
6. **Brand-first product sidebar**: you choose the brand/company first, the site shows that
   company's profile, then its products.
7. **Two ways to browse**: products are categorised **by brand** and **by problem** (business need).
8. **Every product explains why it's good for your business**, not just specs.
9. **Sub-tabs by model** within a product family.

**Verified in a real browser (Playwright, 24 Nov 2026).** Screenshots are in `.playwright-mcp/redstar/`.

How their product journey works, step by step:
1. **Shop** (`/shop`): a top row of category buttons: Business Communication Suite · Odoo Phone
   System · SIP Trunks · Hosting · Services · Offers · **Brands**. Plus search and sort.
2. **Brands**: one button per brand: Yealink · D-Link · Yeastar · Redstar · 3CX · Sennheiser ·
   Poly · Teltonika (56 pages of products in total).
3. **Brand page = company profile** (e.g. Yealink): a big headline "Yealink Collaborative Devices
   *in Kenya*", then **4 picture cards** for the brand's main lines (IP Phones, Headsets, Zoom Rooms,
   Microsoft Teams) each with a one-line benefit, then **sub-tabs** (IP Phones · Headsets ·
   Microsoft · Video Conferencing · Zoom · End of Life), then a grid of models.
4. **Category page** (e.g. Yeastar IP PBX): breadcrumb *Products / Brands / Yeastar / IP PBX*, a short
   intro explaining each product line and who it's for (e.g. "S-Series… small businesses, up to
   50 users"), then **series tabs** (P-Series Appliance · S-Series · P-Series Software · CloudPBX).
5. **Product page** (checked: Yealink T54W, Yeastar P550):
   - Photo gallery (3–4 angles) on the left. Name, plain-language summary and tags on the right.
   - **Business benefits first** (P550): *Improve Productivity · Reduce Costs · Enhance Customer
     Experience · Increase Flexibility · Strengthen Security*, each with one line of explanation.
   - **"Contact Us" button, not a price.** Then a 30-day guarantee, shipping time and T&Cs.
   - **Downloadable datasheet / flyer PDFs.**
   - A longer description, then **Features & Specifications** as icon + heading + bullet groups
     (Users & Concurrent Calls, Audio & Video, Connectivity…) next to **Package Contents**.
   - **Sliding carousels** at the bottom: "Our popular T5 Series models" (cards with a short "ideal
     for…" line and Contact Us) and "Our newest products".

Checking your list:
- 1 Image quality: ✅ Yealink photos are excellent (sharp, consistent angle, light-grey background).
  ⚠️ Not consistent everywhere: many Yeastar items show a blank tile, a plain Yeastar/"Cloud ONE"
  logo or a broken image, and a "Support Ticket" item appears under Brands.
- 2 Fonts and layout: ✅ clean sans-serif, lots of white space, one accent colour (Redstar red).
- 3 PBX features: ✅ the benefits list plus the icon-grouped specs on PBX product pages.
- 4 Products section: ✅
- 5 Sliding motion: ✅ the product carousels with arrows (seen as still images, not in motion).
- 6 Brand first → company profile: ✅ the Yealink brand page. ⚠️ Yeastar's brand page has no profile
  header, so it's inconsistent between brands.
- 7 By brand and by problem: ✅ Brands vs. top categories (Business Communication Suite, SIP
  Trunks, Hosting…).
- 8 Why it's good for your business: ✅ the P550 benefits list. The T54W says "designed for busy
  professionals".
- 9 Sub-tabs by model: ✅ series/model tabs on brand and category pages.
**What we saw:**
- Value-added distributor in Nairobi with nearly the same brands as Skywave: Yeastar, Yealink, 3CX,
  plus D-Link, Teltonika and its own Redstar cabinets.
- Nav: Home · Products (a dropdown of tiles by brand/solution) · Contact us · Helpdesk · Blog.
  The header has search, cart, wishlist, the phone number and sign-in. A WhatsApp button floats on every page.
- Homepage flow: hero ("Networking and Telephony Solutions in East Africa") → short intro →
  Reliability / Performance / Scalability → **Telephony Systems in Kenya** (3CX, Yeastar, Yealink,
  then tiles for IP Phones, Headsets, Video Conferencing, Room Systems with Zoom/Teams buttons) →
  **Networking Solutions in Kenya** (Redstar, D-Link, Teltonika) → "Let's Connect" form.
- Products are organised **by brand, then category** (e.g. Yealink → IP phones / headsets / video /
  Zoom rooms / Teams rooms), with a page per category in an online shop (it looks like Odoo eCommerce).
- Images: **real product photos of named models** (Yealink T44U, VC800, MeetingBar A40 shown in a
  meeting room, a 22U cabinet), plus brand logos. Few or no people or installation photos.
- Each brand is claimed plainly: "official distributor of Yeastar UC Solutions in East Africa",
  "Kenya's top distributor" of Yealink.
- A promo tile: "IP PBX Sale: Get the best prices on Yeastar IP PBX now!"
- Not verified: individual product pages (specs, prices, datasheets). The shop pages didn't load for us.
**Opinion:**
- Strong: it is clearly a *products* company. A visitor sees real devices with model names within
  seconds, and every brand leads somewhere concrete. This is exactly what Skywave's products section lacks.
- Strong: the menu is short and simple, and contact is easy (WhatsApp, phone in the header, helpdesk).
- Strong: the "… in Kenya" headings are good for Google searches like "IP phones Kenya".
- Weak: no client logos, case studies or testimonials. Skywave's ~60 customer logos already beat this.
- Weak: "Reliability / Performance / Scalability" is generic filler, the same problem as Skywave's copy.
**Blog ("Tech Connect Kenya", `/blog`), verified:**
- A banner plus an SEO intro, then a 4-column grid of cards with search: cover image, author, title,
  excerpt, topic tags and date. 2 pages, about 24 posts.
- **Posts at a steady pace**: roughly 1–3 a month from Feb to Oct 2026 (latest 29 Oct 2026).
- **Topics answer the questions buyers actually ask**: "SIP Trunking in Kenya Explained", "What Is
  a Business Softphone?", "How to Choose the Best Business Phone System in Kenya", "6 Best PBX
  Systems for Kenyan Businesses", "Cloud PBX CRM Integration", event news (GITEX Kenya 2026), and
  "Yealink T7 & T8 Series Now In Stock".
- Local examples in the text ("a growing SACCO in Nairobi", "a hotel in Mombasa").
- Weak: about half the cards have **no cover image** (a plain purple block). Posts are written under
  their sister company "Cloud One Ltd", not Redstar.
- Opinion: the blog is what brings Google traffic to the shop. Every post targets a search phrase
  ("… in Kenya") and its tags link to product categories.

**Helpdesk (`/helpdesk`), verified:**
- A single "Submit a Ticket" form: Name*, Email*, Subject*, Description, **Attachment**, Submit.
  It's Odoo Helpdesk, so each submission becomes a tracked ticket. Sign in shows the customer's tickets.
- Weak: very bare. No guidance (support hours, response time, phone for urgent issues), no
  product/issue-type dropdown, no FAQ or knowledge base before the form.
- Opinion: it's useful because it's **in the main menu**. Existing customers can find support in
  one click, which also tells new buyers "we support what we sell".

**Skywave already has the same tools (checked 24 Nov 2026):** the "Resources" link goes to
Skywave's Odoo portal (`skywavetech.cloud/blog/our-blog-1`), which has a blog and a
**"Submit Ticket"** button, the same setup as Redstar. But:
- Only **5 posts in about 18 months** (Apr 2025 to Sep 2026, with a year-long gap), and 4 of 5 have
  no cover image.
- Demand is there anyway: "Yeastar P-Series… Hotels" has **1,001 views**, "Harnessing Big Data…"
  646, "What is SIP Trunking?" 610.
- The portal header shows **no Skywave logo**. It looks unbranded next to the main site.
- The main site's menu calls it "Resources" and never mentions Helpdesk or tickets.

**Takeaway for Skywave:**
0. **Copy the product journey:** Products → (by brand | by need) → brand profile page with picture
   cards + sub-tabs → model grid → product page (gallery, business benefits, Contact/Quote button,
   datasheet PDF, icon-grouped specs, "in the box", related-models carousel).
   **Do better than them:** make every brand page get the same profile header, and never show a
   product without a real photo.
1. Rebuild Products around **brand → category → real models with photos** (Yeastar PBX, Yealink
   phones/headsets/video, Grandstream, Fanvil, gateways), using official product photos.
2. Name the partnership on each brand ("Authorized Yeastar Distributor in Zambia") and repeat it there.
3. Add a meeting-room / video-conferencing category with in-room product photos (Teams/Zoom rooms).
4. Use "… in Zambia" headings for search.
5. Option to consider: Skywave already uses Odoo (live chat), so an Odoo product catalogue or
   quote-request shop is possible later.
6. Keep Skywave's advantage, the customer logos, and add case studies, which Redstar lacks.
7. **Blog**: rename "Resources" to **Blog** in the menu, post 2 a month on buyers' questions
   ("… in Zambia"), give every post a cover photo, and link each post to the matching product
   pages (and back). Feature the latest 3 posts on the homepage.
8. **Helpdesk**: put **Helpdesk / Support** in the main menu, linking to the existing Odoo
   "Submit Ticket". Do better than Redstar with a support page in front of it: support hours,
   expected response time, phone/WhatsApp for urgent issues, and an issue-type choice.
9. Fix the Odoo portal header so it shows the Skywave logo.

---

### Pinnacle ICT (South Africa): https://www.pinnacle.co.za
**What caught your eye:** You love the font. The site feels more B2C (consumer shop) than B2B.
**What we saw (verified in the browser, 24 Nov 2026; screenshots in `.playwright-mcp/pinnacle/`):**
- **Font:** the whole site uses one family, **Univia Pro** (Light 300, Book 400, Medium 500, Bold 700,
  plus italics), self-hosted. Section titles ("Easy Savings", "Unbeatable Software", "Security
  Selection") are **bold italic**, which gives the site its energy. Body text uses the light/regular
  weights. Their logo uses its own custom font.
- **Layout:** a dark top bar with a large central search ("Search entire store here…") and icons
  (delivery, wishlist, account, cart). A white rounded mega-menu bar sits on top of the hero:
  Computing · Networking · Enterprise · Infrastructure · Point of Sale · Security · **On Promo** (in red)
  · Brands · Branches · Help.
- **Hero:** a full-width promo slider (10 slides; "Black November" campaign art with neon lighting),
  left/right arrows and dots.
- **Homepage = rows of products**, each with a bold italic title, a subtitle and "View all >":
  Easy Savings · Earn +750 Perks · Unbeatable Software · Security Selection. Product photos are cut
  out on white with red "SAVE" / "Black November" stickers.
- **"Browse our brands"**: round logo badges (Asus, Dell, Hikvision, HP, Huawei, IBM, Lenovo).
- **"Considering Pinnacle? Here's why you should."**: large photo cards (Rewards programme, "Become a
  reseller with us", "Meet our exceptional team").
- **Service strip:** Help desk · secure payment · free shipping over R1000 · "We fix it!" warranties.
- **Small print:** "*Pricing and online purchasing for Pinnacle registered resellers only*" and
  "*Due to the volatility of the Rand against the US Dollar quotations are only valid for 48 hours.*"
**Opinion:**
- You're right that it *looks* B2C: promo banners, stickers, perks and a cart, like a retail shop.
  But it's actually **B2B dressed as B2C**: only registered resellers can see prices and buy. The
  retail look makes a distributor feel modern and easy to deal with.
- The font works because it's used **consistently** (one family, a few weights), with **bold italic
  titles** for personality and light text for readability. It's a big part of why the site feels
  premium. Skywave's site currently uses a mix of default fonts.
- Too much for Skywave: neon campaign banners, sale stickers everywhere and 10 hero slides. That
  suits a high-volume computer shop, not a solutions company.
- Their small print supports our quote-based decision: even Pinnacle won't hold prices longer than
  48 hours because of the exchange rate.
**YouTube video (verified 24 Nov 2026):**
- One embedded YouTube video on the homepage, in "Considering Pinnacle? Here's why you should": a
  large block beside the "Meet our exceptional team" card.
- The video: "*What's Next – Jacques Liebenberg on AI-powered surveillance and smarter security
  systems*", an interview published by **MyBroadband** (a SA tech news site), not Pinnacle's own
  channel. The thumbnail shows the speaker against a dark branded background. We didn't watch it,
  and haven't confirmed his role (presumably a Pinnacle executive).
- Set to **autoplay muted**.
- In our screenshot it showed as a **plain black box**: the YouTube player hadn't loaded.
**Opinion on the video:**
- Strong idea: a real person, an expert opinion and press coverage build trust in a way photos
  and text can't. It's "social proof" through media.
- Weak execution: an autoplaying YouTube embed loads a lot of extra code and slows the page, a
  serious problem on mobile data in Zambia. If it doesn't load, visitors see a black box. Autoplay
  beside other content distracts. On a third-party channel, YouTube may suggest other companies'
  videos at the end.
**Video takeaways for Skywave:**
- Use **short videos of Skywave's own** (60–90 s): a customer testimonial, an installation or
  call-centre setup time-lapse, "meet the team", a Yeastar/Yealink demo by your engineers.
  Customer video testimonials also fix the missing-testimonials gap.
- On product pages, embed the **manufacturer's official video** (Yeastar/Yealink YouTube) where
  there's no Skywave video yet.
- **Click to play, never autoplay.** Show a thumbnail with a play button, and load YouTube only when
  clicked (fast page, no black box). Use the privacy-friendly `youtube-nocookie.com` embed.
- Host on a **Skywave YouTube channel** and embed the same videos in blog posts. YouTube is a
  search engine too, so it supports the SEO plan.

**Pros and cons of using video on Skywave's site:**

| Pros | Cons / risks |
|---|---|
| Builds trust fast: real people, real installations, real customers | **Effort and cost**: filming, editing and sound take time or an agency budget |
| Customer testimonials on video are more convincing than written quotes | **A poor video is worse than none**: shaky, badly lit or bad sound makes Skywave look amateur |
| Shows expertise (engineer demos) and explains products better than text | **Customer consent** is needed for testimonials (written permission, approval of the final cut) |
| Helps SEO: a YouTube channel is a second search engine and keeps visitors on posts longer | **Goes out of date**: old products, logos or staff in a video look neglected, so they need reviewing and replacing |
| Content can be reused on LinkedIn, WhatsApp and Facebook | **A channel needs regular uploads**, or an empty or stale channel hurts more than it helps |
| Manufacturer videos are free and ready to use on product pages | **Manufacturer videos are generic**: not local, sometimes show other regions or distributors, and YouTube may recommend competitors' videos at the end |
| Click-to-play keeps the page fast | **Still heavy once played**: watching a video uses mobile data; keep videos short (60–90 s) |
| | **Accessibility**: videos need captions/subtitles for people watching without sound (most people on mobile) |
| | **Third-party dependence**: YouTube can change its embed behaviour, ads or recommendations |

**Recommendation:** start small, with 2–3 good videos (one customer testimonial, one "meet the
team", one installation), all click-to-play with captions, rather than a lot of average ones.
Use manufacturer videos only where there's no Skywave video yet.

**Takeaway for Skywave:**
1. **Choose one strong font family and use it everywhere**, with bold (italic) section titles and
   light body text. **Univia Pro is a paid commercial font**, so either buy a web licence or use a
   free look-alike (candidates to test in the beta: Exo 2, Outfit, Urbanist, Lexend; compare
   side by side).
2. Copy the **section rhythm**: a bold title, a one-line subtitle and "View all >" over a row of
   products, e.g. "Business Phone Systems", "IP Phones", "Meeting Rooms", "Call Centre".
3. A large **search bar** in the header once the catalogue has many products.
4. Round **brand badges** row ("Browse our brands") linking to the brand pages.
5. A **"Why Skywave?"** block with big photo cards (team, support, partner programme) and a
   **service strip** (Helpdesk · Installation · Warranty · Local support).
6. Use the retail energy in moderation: at most one promo slot (e.g. "Yeastar P-Series offer"), no
   stickers everywhere.

### TeleDynamics (USA): https://www.teledynamics.com
**What caught your eye (your list, 25 Nov 2026):**
1. The look: clean and corporate, a bit like Cisco.
2. A huge catalogue that's very well organised.
3. The "Need Provisioning?" section.
4. The "Who We Are" section.
5. Their blog.
6. A separate site for support.

**Checked in the browser (25 Nov 2026; screenshots in `.playwright-mcp/teledynamics/`):**
1. **Cisco look: ✅ agreed.** Navy + white, one blue for buttons, the free **Inter** font, lots of white
   space, thin borders and square-ish cards. It looks serious and enterprise without being cold.
2. **Catalogue: ✅ very well organised.**
   - Breadcrumb with live count: *Home › Dealer Catalog › VOIP and UC › **1,316 Products***.
   - A **row of brand logo tiles** at the top of each category (Yealink, Grandstream, Panasonic,
     Ubiquiti, NEC, EnGenius, Cisco, Viking): click a brand to filter.
   - A grid of white tiles: photo, **part number** (blue), brand, short name.
   - Prices hidden: "*To view pricing and more information — Log In or Register to Become a Dealer*".
   - **Product page** (Yealink T73U): breadcrumb down to *SIP Phones*, photo carousel + "**Click to
     Download Hi Res Image**", UPC and part number, a "**Become a dealer to access special pricing**"
     form *on the product page itself*, then **"Accessories for this product"** (PSU, expansion
     module, handset, headset, wall bracket), a features list, **Documents** (datasheet, hi-res
     images), a **structured specification table** (Bluetooth: Yes, Ethernet ports: 2, PoE, SIP
     accounts 10+, warranty 1 year, box dimensions), "**We Recommend**" (sibling models), and an
     "**About Yealink**" brand block at the bottom.
3. **Provisioning page (`/provisioning-services`): ✅ excellent.** Written as plain questions:
   **What?** (we program phones to your network settings) · **How?** (open each box, plug in, load
   settings, quality-check) · **Why?** (saves you time, ships direct to your customer, defects caught
   before delivery, with humour: "*the phones never go back in the box the way you got them out*") ·
   **When?** (same-day shipping if ordered by 1 pm) · **Where?** (in-house team) · **Another How?**
   (order by API or email). Then a list of exactly what they set up (firmware, usernames, passwords,
   VLANs, screen logo, extension labels, your startup guides), a **Provisioning Questionnaire** form
   ("may take up to 3 days"), and a brochure for their self-service device-management tool.
4. **About Us: ✅ strong storytelling.** A short summary (45 years, wholesale supplier, brands incl.
   Yealink, Grandstream, Yeastar), then a **founder story**: "Happy" Feller left the Bell System in
   1981 to sell phones when the FCC allowed customer-owned equipment. It's human, memorable and
   builds credibility.
   ⚠️ Mostly a wall of text with no photos (no team, office or warehouse). The homepage says "over
   40 years" but About says "over 45": inconsistent.
5. **Blog ("Think Tank", on `info.teledynamics.com`, HubSpot): ✅** **A new post every week**
   (every Wednesday, at least Sep 16 → Nov 18 2026), one named author, topics, share buttons
   (X, LinkedIn), comments, "**Receive New Articles by Email**" subscribe box. It uses the same header
   as the main site, so it feels like one site even though it's a separate system.
   ⚠️ Comments are mostly 0. An old "Best in Biz 201x" award badge in the sidebar looks dated.
6. **Separate support site (`support.teledynamics.com`, Freshdesk): ⚠️ partly.** It goes
   **straight to a login page**: nothing is public (no FAQ, no knowledge base, no hours). Its phone
   number, (737) 207-8400, differs from the main site's (800) 847-5629. Good for existing dealers
   tracking tickets; useless for a prospect checking "do they support what they sell?".
**What we saw (homepage, verified in a browser 24 Nov 2026; screenshots in the session scratchpad):**
- **B2B distributor** of VoIP, business equipment and networking ("over 40 years", 8,000+ products,
  250+ partners, Austin, Texas). It says plainly: "*Your trusted B2B partner*".
- **Font:** **Inter**, free (Google Fonts), clean and very readable, with bold headings.
- **Header:** a dark-navy top strip (phone, email, socials). Then the logo, a central **product search**,
  and **Become a Dealer** (red) and **Log In** buttons. Then a short centred menu: Products ▾ ·
  Manufacturers · Support · Think Tank Blog. Only four items.
- **Colours:** navy, white, a bright blue for buttons, a mint/teal for card borders and icons, and red
  only for the main call to action. Calm and corporate.
- **Homepage flow:**
  1. Hero slider (3 slides): "Your trusted B2B partner for over 40 years" + **Become a Dealer**.
     The image is generic stock (server racks, binary code).
  2. **"Why work with TeleDynamics?"**: three cards with round icons: *Fully Provisioned Systems*
     ("send us your requirements and we'll provision complete systems"), *Fast API Ordering*,
     *US-Based Support*.
  3. **Testimonial slider**: short customer quotes with first name + initial ("We left [competitor]
     about 10 years ago, and TeleDynamics is NIGHT and DAY better", Eddie D.).
  4. "Over 8,000 products and 250+ partners…" + a **row of manufacturer logo tiles** (Yealink, Cisco,
     Algo, Snom, Netgear, Omada…).
  5. **"Transform Communication"**: 4 large category cards with sub-links and a button each:
     *Business Equipment* · *Consumer Electronics* · *Computer & Networking* · **VoIP & UC** (IP
     phone systems, SIP phones, service providers, VoIP gateways).
  6. **Featured Products**: 4 tiles showing the **part number**, brand and short name.
  7. **"Need Provisioning? We've got you covered start to finish"**: a big bold banner.
  8. **"Who We Are"**: a short company paragraph + Learn More.
  9. **"Think Tank" blog**: the latest post large, then 3 cards (author, date, title, excerpt, topic
     tags). Posts are weekly and product-focused ("Yeastar Day 2026…", "Grandstream GWN7721
     switches…", "Yealink AX83H and AX86R Wi-Fi phones…").
  10. A full-width navy banner: "**Grow together with TeleDynamics. Bring real results to your
      customers.**" + Become a Dealer, then the footer (products, support, hours, address).
**Opinion:**
- Strong: the **clearest B2B message** of the sites so far. Within one screen you know who they
  serve, why choose them (3 reasons), and what to do next (Become a Dealer). Every section ends
  with one clear button.
- Strong: **"Why work with us" as 3 concrete service promises** (provisioning, fast ordering, local
  support) instead of vague adjectives. Skywave's "Expertise / Customization / Reliable Support" is
  the vague version of this.
- Strong: **provisioning sold as a service**. Skywave does installation/configuration and should
  promote it the same way ("Need it set up? We deliver it ready to work").
- Strong: **testimonials with real-sounding voices**, short and specific. That's the format
  Skywave's testimonials should take, with real customers.
- Strong: a **weekly, product-focused blog**, the same lesson as Redstar.
- Strong: **Inter is free**. It's a safe, professional fallback if the Univia-style fonts don't suit.
- Weak: the **hero image is cliché stock** (server racks and binary). It says nothing specific.
- Weak: featured products show **part numbers** first ("SNO-PWER700800"), fine for dealers, cold
  for Skywave's end customers. Some product photos are small or uneven in their tiles.
- Weak: a bug in the blog excerpts: "&nbsp;" shows up as text.
- Weak: "Consumer Electronics" doesn't fit a business-communications story (not relevant to Skywave).
**Takeaway for Skywave:**
1. A homepage that reads like a pitch: *who we serve → 3 concrete reasons → categories → featured
   products → service banner → about → blog → final call to action*.
2. **"Why Skywave?" as 3 concrete promises**, e.g. *Delivered ready to work* (configured and installed),
   *Authorized Yeastar / Yealink partner*, *Local support in Zambia* (helpdesk, response times).
3. A **"Need it installed? We handle it start to finish"** banner selling installation/provisioning.
4. A **testimonial slider** with short, specific quotes from real customers (name, company, with
   permission).
5. **Large category cards with sub-links** (Phone Systems · IP Phones & Headsets · Meeting Rooms ·
   Call Centre · Networking).
6. A **closing navy banner with one call to action** ("Let's design your communication system →
   Request a quote").
7. Avoid: generic stock hero images, part-number-first product tiles.

**What to keep for Skywave (proposed after checking your six points, 25 Nov 2026):**
- **Keep: the corporate "Cisco" style**: navy/white/one accent colour, generous white space, clean
  cards. It suits a B2B communications company. (Font: our free Univia-like choice, or Inter.)
- **Keep: catalogue structure**: breadcrumb with product count, a brand-logo filter row on every
  category, a consistent white product grid. Combined with Redstar's brand profile pages and
  "why it's good for your business" text.
- **Keep: product page extras we hadn't seen elsewhere**: **"Accessories for this product"**
  (headsets, expansion modules, PSUs, brackets; good for bigger quotes), a **structured spec table**,
  a **datasheet download**, "**We Recommend**" (sibling models), and a short **"About <brand>"** block.
  Swap their dealer form for our **"Add to quote"** button.
- **Keep: a provisioning page → "Installation & Setup" for Skywave**, written in the same plain
  *What? How? Why? When? Where?* style: what we configure (extensions, voicemail, IVR, firmware,
  VLANs, labels with names/extensions), how we test before handover, delivery time, and a **Setup
  Questionnaire** linked to the quote basket.
- **Keep: an About page that tells Skywave's story** (who founded it, why, key milestones, the first
  big customer), but **with photos** of the team, office and real installations. Don't copy their wall of text.
- **Keep: blog habits**: a regular day (e.g. every other Tuesday), a named author, topics, share
  buttons and an **email subscribe** box. Same header as the site.
- **Adapt: support.** Their *separate, login-only* site is a weak point for prospects. Ours: a
  public **Support Centre on the main site** (hours, response times, FAQs, urgent WhatsApp/phone),
  with the ticket system behind it. If customers need a login to track tickets, that portal can stay
  a tool, but **branded as Skywave**, reached from the Support Centre, and with the same phone number.

**Your answers on the keep list (8 Dec 2026):**
1. Corporate "Cisco" style: **just an idea**, not decided. Try it on the beta and see.
2. Catalogue structure (brand filter row, product count, clean grid): **✅ agreed.**
3. Product-page extras (accessories, spec table, datasheet, We Recommend, About brand): **❌ not taken
   from TeleDynamics.** The product page follows the Redstar plan instead (see Redstar takeaway 0).
4. "Installation & Setup" page in the What/How/Why style with a questionnaire: **✅ agreed.**
5. About page with Skywave's story and real photos: **✅ agreed.**
6. Blog habits (fixed day, named author, share, email subscribe): **✅ agreed.**

**TeleDynamics review: done.**

### X2 Communications (UK): https://www.x2comms.co.uk
**Who they are:** a UK **Yeastar distributor** (Sandbach, Cheshire) that also sells Telnyx/Voiceflex
SIP, fibre broadband and Voxtra AI call analytics. **Channel-only**: they sell to resellers, never to
end users. The closest business to Skywave of all the sites so far (same Yeastar/Yealink world).

**What we saw (checked in the browser, 8 Dec 2026; screenshots in `.playwright-mcp/x2/`):**
- **Short, focused site:** 6 menu items (Home, Services, Support Model, Blog, Partner Pricing, Contact).
- **Look:** Inter font, navy-to-blue gradient hero with rounded bottom corners, white rounded cards,
  blue pill buttons, small uppercase blue labels over each heading ("NO TECHNICAL KNOWLEDGE? NO PROBLEM.").
  Modern and clean, close to the "Cisco" style.
- **Positioning in one line:** a badge "🔒 100% Channel-Only. We Never Sell Direct." and the headline
  "Your Clients. Your Brand. Our Technical Firepower." You know who they serve in 3 seconds.
- **Copy that answers the buyer's fear:** "even if you've never touched a PBX in your life",
  "Other distributors sell you a box and wish you luck. X2 is different."
- **Concrete promises as small cards:** Pre-configured handsets, Remote support, **30-day rolling
  contract**, **Same-day PBX provisioning**.
- **Support Model page (the best part):** a **Support Responsibility Matrix** in two cards:
  Level 1 = the partner (add users, password resets, simple call-flow changes, billing questions);
  Level 2 & 3 = X2 (SIP tracing, complex routing, carrier issues, hardware RMA, major incidents).
  Plus "we train you to fix 80% yourself" and a training list (Yeastar Academy, webinars, knowledge base).
- **FAQ accordion on every page** ("What is a Yeastar distributor?", "Do I need technical skills…?").
- **Blog:** 9 posts in about 14 months (roughly monthly), all on buyers' real questions: 3CX → Yeastar
  migration, PSTN switch-off, SIP carriers compared, VoIP in schools, Linkus explained. Card grid with
  category and date; the latest 3 show on the homepage.
- **Partner Pricing:** a separate login-only pricing tool (partners.x2comms.com). No public prices.

**Cons (honest):**
- **Almost no real photos.** Images are partner logos and **free stock photos** (Unsplash); one
  stock photo is reused on two blog posts, and none shows their team, office or installs.
- **No products at all:** no phones, no PBX models, no catalogue. Fine for a distributor talking to
  resellers, but it's the opposite of what Skywave needs.
- **Light grey body text** on white is hard to read.
- The network map on Services showed **empty** in my capture, and Services is very long (about 8 screens).

**Takeaway for Skywave (proposed):**
1. **A clear one-line positioning** at the top of the homepage (who we serve, what we promise).
2. **Concrete promise cards**: e.g. "Installed and configured", "Local support in Zambia",
   "Authorized Yeastar partner", a response time we can keep.
3. **Use their Support Responsibility Matrix idea in our Support Centre:** "What you can do yourself"
   (with guides) vs "What Skywave handles" (with response times by priority). This also helps the
   helpdesk workflow we're designing with marketing.
4. **A short FAQ on each page** (good for Google too).
5. **Blog topics like theirs, made local:** e.g. "Moving from analogue lines to VoIP in Zambia",
   "3CX vs Yeastar for Zambian businesses", "Phone systems for schools/hospitals in Zambia".
6. **If Skywave works with resellers:** a partner page with a tiered support model (open question).
7. **Avoid:** stock photos, logos used as the main images, light grey text.

**✅ Your verdict (8 Dec 2026):** X2 is our model for **marketing**: the clear one-line message, the
concrete promises, the "who does what" support page, the FAQs and the question-answering blog.
Not for photos or products (Redstar stays the model there).

**X2 review: done.**
7. Support: already covered by the **Support Centre** idea below (workflow waiting on marketing).

---

## Decisions

- **24 Nov 2026: font.** No paid font. Use a **free font that feels like Univia Pro** (geometric,
  with strong bold/italic titles). Shortlist to compare on the beta: Exo 2, Outfit, Urbanist, Lexend.
- **24 Nov 2026: move off `skywavetech.cloud`.** Everything public, including the blog and the
  helpdesk, lives on the main website. The "Resources" link to the Odoo portal goes away.
- **Helpdesk: waiting on marketing.** The question is with the marketing lead. We still need to
  design a better support **workflow** (what happens after a customer submits: who receives it,
  ticket number, priority, response time, follow-up, closing). Open technical question: do tickets
  still land in Odoo Helpdesk (e.g. via its email alias or API) or somewhere else?

## Two ideas for the main site (from the blog and helpdesk review)

1. **Blog → "Insights" hub linked to products.** Posts live on the main site with the same card
   design and photo quality as the products. Each product page shows "Guides for this product", and
   each post ends with the matching product cards plus "Talk to an expert".
   - UX: buyers who are still deciding get answers, and the next step is always one click away.
   - UI: one consistent card system for products and posts, and every post has a cover photo.
   - Marketing: "… in Zambia" posts bring in Google traffic, the latest 3 posts show on the
     homepage, and each post can be shared on LinkedIn/WhatsApp.
   - Open: how marketing will publish posts without a developer (workflow to design).
2. **Helpdesk → "Support Centre" on the main site.** "Support" goes in the main menu. The page shows
   support hours, response times and urgent WhatsApp/phone, then self-help (FAQs/guides by product),
   then a better ticket form (product, issue type, attachment). The customer gets a confirmation
   with a ticket number.
   - UX: existing customers get help without searching, and many questions are answered before a ticket.
   - UI: same look as the rest of the site, unlike the separate, logo-less portal.
   - Marketing: visible support reassures new buyers ("we support what we sell"), which Redstar
     doesn't make much of.

## Idea: frequent blog posts as a Google lead channel (your idea, 24 Nov 2026)

Goal: Google searches land on a Skywave post, and the post leads to the main site, a product or Contact.
Verdict: **yes, and it should be the core of the marketing plan.** Notes:
- **Realistic timeline:** posts take weeks to get indexed and usually **3–6 months** to rank well.
  It's a steady investment, not a quick win. Ranking for "every search" isn't realistic; ranking for
  *Zambian business-telephony questions* is, because there's little local competition.
- **Quality and focus beat volume.** 2 good posts a month, each answering one real question
  ("How much does a PBX cost in Zambia?", "Cloud PBX vs on-premise for a Lusaka SME", "Best IP
  phones for call centres in Zambia"), each with a clear next step.
- **Sources of topics:** questions customers ask sales and support, the helpdesk tickets, and
  Google's "People also ask".
- **Technical must-haves on the main site:**
  - Posts on `skywavetech.co.zm` (moving off `.cloud` helps: all Google credit goes to one domain).
  - Clean URLs (`/blog/what-is-sip-trunking-zambia`), a unique title and meta description per post,
    Article schema, cover image with alt text, fast on mobile.
  - `sitemap.xml` that updates itself when a post is added, submitted in **Google Search Console**
    (this is the "connect to Google" step).
  - Fix the existing schema, which points to `skywave.com` instead of `skywavetech.co.zm`.
- **Every post must lead somewhere:** links to 1–2 product pages, a product-card block, and a
  "Talk to an expert" / WhatsApp / contact button.
- **Keep the old posts' value:** move the 5 `.cloud` posts to the main site with **301 redirects**
  from their old URLs, so existing Google rankings and links (e.g. the 1,001-view hotels post) carry over.
- **Measure it:** Search Console (which searches show us and get clicks) plus analytics events on
  contact-form submits and WhatsApp/phone clicks from blog pages. Then we know which posts bring leads.
- **Also:** a Google Business Profile (Maps listing) for local "near me" searches.

## Redstar cart and Skywave's automated-quotation idea (24 Nov 2026)

**What Redstar actually does (verified):**
- There's a real Odoo cart: a cart icon in the header, checkout steps **Order → Address → Payment**,
  and "Quick reorder" for returning customers.
- But **public visitors see no prices**, even on the Offers page. Every product button is
  **"Contact Us"**, which opens the contact form pre-filled with the product name
  (`/contactus?subject=Yealink+CP700…`).
- So for a normal visitor it isn't Amazon-style buying; the cart sits unused. It's probably for
  signed-in resellers with their own prices (not verified; that needs an account).
- Lesson: in B2B telephony, buyers rarely check out online. They want a quote. Redstar's
  "Contact Us" captures the product name but nothing else (quantity, users, sites).

**Your idea: automated quotation.** The visitor picks products or a solution, and the website sends
a quotation to the sales team.
Verdict: **strong idea, better than Redstar's approach.** It's easy for the customer, but the
pricing behind it needs decisions. Proposal:
- **"Quote basket" instead of a shopping cart.** "Add to quote" on every product, with quantities.
  For solutions (PBX, call centre, cloud), a short guided form asks the sizing questions: number of
  users/extensions, sites, cloud vs on-premise, lines/SIM, installation needed?
- **Submit → the customer gets an instant confirmation with a reference number**, and sales gets a
  structured request (products, quantities, sizing answers, company, contact), ideally created
  directly as a **lead / draft quotation in Odoo**, not just an email.
- **Phase 2: priced draft generated automatically.** For standard hardware, the site or Odoo builds
  the draft quotation from a price list. **A salesperson reviews and sends it.**
  Don't auto-send prices to customers at first: exchange rates (ZMW/USD), stock, discounts and
  installation costs change, and a wrong automatic price is hard to take back.
- Why it's good: it captures far more detail than a contact form, sales replies faster with
  everything they need, every request is tracked, and the customer feels served immediately.
- **✅ Agreed (24 Nov 2026):** go with the quote basket + guided sizing questions + Odoo request,
  with automatic drafts approved by sales. **No public prices.** A quotation flow is better for
  Skywave than showing prices. The beta demo will show steps 1–2 (basket → questions → request to
  sales with a reference number).
- **Decisions still needed:**
  1. ~~Show prices publicly?~~ Decided: **no public prices**; quotations only.
  2. Where do requests land: Odoo CRM/Sales (preferred) or email?
  3. Who keeps the price list up to date?
  4. Target response time promised to the customer (e.g. "quote within 24 hours").

## Plan (drafted from the notes above)

_To be filled in once the reviews are done._
