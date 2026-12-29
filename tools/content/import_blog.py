"""Import the 4 old Odoo blog posts (docs/plan/raw/blog) into the new blog format.
Writes app/data/blog/<slug>.md and public/images/blog/<slug>/*.webp. Words are kept as written;
only titles in capitals, stray formatting and image paths are fixed. Author is always Skywave Technologies.
Run once: python3 tools/content/import_blog.py
"""
import pathlib, re
from PIL import Image

root = pathlib.Path(__file__).resolve().parents[2]
raw = root / "docs/plan/raw/blog"

POSTS = {  # old folder -> (new slug, title, summary, related, cover override)
 "what-is-sip-trunking": ("what-is-sip-trunking", "What Is SIP Trunking?",
   "Replacing traditional phone lines with internet-powered business calling: what SIP trunking is, why businesses choose it and how it works.",
   "pbx", None),
 "short-code-mapping-as-a-service-connecting-your-business-to-the-mobile-network": (
   "short-code-mapping-as-a-service", "Short Code Mapping as a Service: Connecting Your Business to the Mobile Network",
   "How businesses in Zambia can connect their services to mobile network short codes without dealing with each network operator on their own.",
   "", None),
 "harnessing-big-data-for-telecom-innovation-in-zambia": (
   "big-data-for-telecom-innovation-in-zambia", "Harnessing Big Data for Telecom Innovation in Zambia",
   "How telecom data, used securely and responsibly, can improve SIP trunking, technical support and customer insight in Zambia.",
   "", root / "public/images/heroslide/hero3.png"),
 "revolutionizing-hospitality-yeastars-p-series-phone-system-now-empowers-hotels-with-integrated-management": (
   "yeastar-p-series-hotel-management", "Revolutionizing Hospitality: Yeastar's P-Series Phone System Now Empowers Hotels with Integrated Management",
   "Yeastar's Hotel Management module brings check-in, housekeeping, wake-up calls and billing into the P-Series phone system for small and medium hotels.",
   "yeastar-p520,yeastar-p550,yeastar-p560,yeastar-p570", None),
}

def webp(src, dest):
    im = Image.open(src)
    im = im.convert("RGBA") if im.mode in ("P", "LA", "RGBA") else im.convert("RGB")
    if im.width > 1400:
        im = im.resize((1400, round(im.height * 1400 / im.width)))
    dest.parent.mkdir(parents=True, exist_ok=True)
    im.save(dest, "WEBP", quality=82)

def q(v):
    return '"' + v.replace('"', "'") + '"'

for old, (slug, title, summary, related, cover_src) in POSTS.items():
    text = (raw / old / "post.md").read_text()
    meta, body = re.match(r"---\n(.*?)\n---\n(.*)", text, re.S).groups()
    date = re.search(r'date_published:\s*"(\d{4}-\d{2}-\d{2})', meta).group(1)
    old_url = re.search(r"old_url:\s*(\S+)", meta).group(1)
    cover_file = re.search(r"cover_image:\s*(\S+)", meta)
    imgdir = root / "public/images/blog" / slug

    body = re.sub(r"^# .*\n", "", body.strip() + "\n", count=1)                  # title comes from the header
    body = re.sub(r'^\*Subtitle shown under the title:\*\s*"[^"\n]*"\s*\n', "", body, flags=re.M)  # short subtitle = summary
    body = re.sub(r"^\*Subtitle shown under the title:\*\s*", "", body, flags=re.M)  # long one stays as the intro
    body = re.sub(r"^#{3,4}[ \t]*\*\*(.+?)\*\*[ \t]*$", r"### \1", body, flags=re.M)  # '#### **x**' -> '### x'
    body = re.sub(r"^\*\*[ \t]+", "**", body.replace("** **", " "), flags=re.M)      # '** Bold' at line start -> '**Bold'
    body = re.sub(r"\*\*([^*\n]+?)-\*\*", r"**\1:** ", body)                         # '**Cost Efficiency-**' -> '**Cost Efficiency:** '
    body = re.sub(r"\*\*([^*\n]+?)\*\*[ \t]*-[ \t]*", r"**\1:** ", body)            # '**Business Continuity** - ' -> same style
    body = re.sub(r"[ \t]{2,}", " ", body)

    def img(m):
        name = m.group(2)
        out = imgdir / (pathlib.Path(name).stem + ".webp")
        webp(raw / old / name, out)
        return f"![{m.group(1)}](/public/images/blog/{slug}/{out.name})"
    body = re.sub(r"!\[([^\]]*)\]\(([^)/]+)\)", img, body)

    cover = imgdir / "cover.webp"
    webp(cover_src or (raw / old / cover_file.group(1)), cover)

    head = "\n".join([
        "---",
        f"title: {q(title)}",
        f"date: {date}",
        f"summary: {q(summary)}",
        f"cover: /public/images/blog/{slug}/cover.webp",
        f"status: published",
        f"related: {related}",
        f"old_url: {old_url}",
        "---", ""])
    out = root / "app/data/blog" / f"{slug}.md"
    out.parent.mkdir(parents=True, exist_ok=True)
    out.write_text(head + "\n" + body.strip() + "\n")
    print(slug, len(body.split()), "words")
