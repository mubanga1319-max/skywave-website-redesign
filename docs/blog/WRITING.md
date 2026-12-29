# How to write a Skywave blog post (for Claude and for staff)

Every post is one file: `app/data/blog/<slug>.md`. The site shows it at `/blog/<slug>` once it is
approved (merged). Author is always **Skywave Technologies**; never name staff.

## The file

```
---
title: "Plain title, sentence case, under 70 characters"
date: 2027-01-12
summary: "One or two sentences (under 160 characters). Shown on the blog card and in Google."
cover: /public/images/heroslide/hero3.png
status: published
related: pbx
---

Opening paragraph: the business problem in the reader's words.

## A heading

Text, **bold**, *italic*, [a link](/products/pbx), lists with "- ".
```

- `slug`: lowercase words joined by hyphens, from the title (e.g. `cut-call-costs-with-sip-trunking`).
- `date`: the day it should go live (YYYY-MM-DD). A future date means it stays hidden until that day.
- `status`: `published` (shown once the date arrives) or `draft` (never shown).
- `related`: one product type (`pbx`, `call-center`, `gateways`, `conferencing`, `ip-phones`) or up to 4
  product slugs separated by commas (slugs are in `app/data/products/*.json`). Leave empty if none fit.
- `cover`: only an image already on the site. Use one of the approved covers below. Never download pictures
  from the internet for a post (copyright).

Approved covers: `/public/images/heroslide/hero1.jpg` (call centre), `/public/images/heroslide/hero2.png`
(phones and laptop), `/public/images/heroslide/hero3.png` (office building), `/public/images/heroslide/hero7.png`
(laptop and phone on desk), `/public/images/heroslide/solutions.jpg` (team meeting),
`/public/images/blog/what-is-sip-trunking/cover.webp` (network illustration).

## Who we write for

Business owners, managers and finance people in Zambia (and Malawi) who are **not** technical.
They want to know: what does it cost or save, what problem does it solve, what changes for my staff
and customers.

## Rules

1. Plain language. Explain every technical word the first time, in brackets or a short sentence
   ("a PBX, the system that runs your company's phones"). Prefer "calls at once" to "concurrent calls".
2. Value first: start from a business problem (missed calls, high phone bills, customers on hold,
   staff working from home), then the fix, then what to do next.
3. Facts only. Product figures must come from `app/data/products/*.json`, `content.json` or the official
   datasheet. No prices, no invented statistics, no customer names or quotes, no promises of savings in
   numbers. If unsure, leave it out.
4. Local and practical: Zambian context (load-shedding, mobile networks, ZESCO, Kwacha costs in general
   terms, MTN/Airtel/Zamtel) where it really fits. No politics.
5. Length: 500 to 800 words. Short paragraphs (2 to 4 sentences), 3 to 5 `##` headings, one list at most
   two.
6. Link to 1 to 3 of our pages where they help: `/products/<type>`, `/products/<slug>`, `/services`,
   `/solutions`, `/support`, `/quote`, `/#contact`. No links to competitors.
7. End with one short paragraph inviting the reader to talk to Skywave, with both links written exactly like
   this: `[request a quote](/quote)` and `[contact us](/#contact)`. (The page also adds a box with Request a
   quote, Contact us and Book a call.)
8. No other brands than the ones we sell (Yealink, Yeastar, Fanvil, Grandstream, Sangoma) by name.
   Never Dell or HP.
9. Don't repeat a topic already on the blog (check `app/data/blog/`).

## Topic ideas (pick one not yet covered)

- Never miss a customer call again: auto-attendant, queues and voicemail to email
- Keeping your phones working during load-shedding
- Office phones on your mobile: what a softphone app does for staff on the move
- Cloud or on-site phone system: how to choose
- Moving from an old analog switchboard without replacing every phone
- SIM gateways: using mobile lines to cut the cost of calls to mobiles
- Setting up a small call centre: what you actually need
- Meeting rooms that work: hearing everyone on hybrid calls
- What to check before buying business desk phones
- Recording calls for training and disputes: what to consider
- Hotels: running the front desk and rooms from the phone system

## How the automatic drafts work

A scheduled Claude task writes one new post using this guide, on a new branch, and opens a pull request
titled `Blog draft: <title>`. A person reads it on GitHub. Approve = merge the pull request (the site
updates within a minute). Reject = close it, or comment what to change. Nothing goes live without a
person merging it.
