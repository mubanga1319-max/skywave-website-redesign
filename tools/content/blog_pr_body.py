"""Build the pull-request description for a blog draft, so reviewers see everything on GitHub:
the cover picture, every product the post links to (photo, name, one-line summary) and other links.
Usage: python3 tools/content/blog_pr_body.py app/data/blog/<slug>.md <branch> > body.md
"""
import json, pathlib, re, sys

root = pathlib.Path(__file__).resolve().parents[2]
post_file, branch = pathlib.Path(sys.argv[1]), sys.argv[2]
repo = "https://github.com/skywave/skywave-website"
raw = lambda path: f"{repo}/blob/{branch}/{path.lstrip('/')}?raw=true"   # shows images to logged-in viewers

text = post_file.read_text()
meta = dict(re.findall(r'^([a-z_]+):\s*"?(.*?)"?\s*$', text.split("---")[1], re.M))
body = text.split("---", 2)[2]
products = {p["slug"]: p for f in (root / "app/data/products").glob("*.json") if f.name != "content.json"
            for p in json.loads(f.read_text())}
texts = json.loads((root / "app/data/products/content.json").read_text())
cards = {"pbx": "VoIP PBX", "call-center": "Call Center Systems", "gateways": "Gateways",
         "conferencing": "Video & Audio Conferencing", "ip-phones": "IP Phones", "all": "All products"}

links = re.findall(r"(?<!!)\[([^\]]+)\]\(([^)\s]+)\)", body)
slugs = [u.split("/products/")[1] for _, u in links if u.startswith("/products/") and u.split("/products/")[1] in products]
for s in (meta.get("related") or "").split(","):
    if s.strip() in products and s.strip() not in slugs:
        slugs.append(s.strip())
other = [(t, u) for t, u in links if not (u.startswith("/products/") and u.split("/products/")[1] in products)]

out = [f"**{meta['title']}**", "", f"> {meta['summary']}", "",
       f"Date: {meta['date']} · Author shown: Skywave Technologies · {len(body.split())} words", "",
       "### Cover picture", "", f'<img src="{raw("/" + meta["cover"].lstrip("/"))}" width="480">', ""]
if slugs:
    out += ["### Products linked or shown under the post", "", "| Photo | Product | What the page says |", "|---|---|---|"]
    for s in slugs:
        p = products[s]
        out.append(f'| <img src="{raw(p["photos"][0])}" width="110"> | **{p["brand_name"]} {p["name"]}**<br>`/products/{s}` '
                   f'| {texts.get(s, {}).get("summary", p["summary"])} |')
    out.append("")
if other:
    out += ["### Other links in the post (quote, contact and our pages)", ""]
    for t, u in other:
        where = f"our page: {cards[u.split('/products/')[1]]}" if u.startswith("/products/") and u.split("/products/")[1] in cards else (
            "our page" if u.startswith("/") else "external site")
        live = f"https://skywavetech.co.zm{u}" if u.startswith("/") else u
        named = {"/quote": "Request a quote (the guided quote form)",
                 "/#contact": "Contact section on the homepage"}.get(u, where)
        out.append(f"- **{t}** → {live} ({named})")
    out.append("")
out += ["### How to review",
        "- Read the article: **Files changed** tab, then the document icon (*Display the rich diff*).",
        "- **Approve:** Merge pull request. **Reject or change:** close it, or comment what to change.",
        "- Links like `/products/...` open on our website once it is live; on GitHub they do not work, so they are listed above.",
        "", "Written by Claude following `docs/blog/WRITING.md`.", "", "🤖 Generated with [Claude Code](https://claude.com/claude-code)"]
print("\n".join(out))
