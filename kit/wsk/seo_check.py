"""Stop the build when the SEO data is not complete.

The check fails when:
  - a page that search engines may index has no <title>, no meta description
    or no canonical address;
  - an old version in /history/ is not "noindex" or its canonical address is
    not the latest page;
  - the addresses in sitemap.xml are not the same as the indexable pages;
  - an address in sitemap.xml, a canonical address or an og:url ends in
    ".html". Cloudflare Pages answers those with a 308 redirect, so search
    engines get a redirect and not the page (see html_util.served_url);
  - a [seo] dynamic page has no title or description, or has a static
    canonical address or og:url (all its query strings would then point to
    one address);
  - a path in [seo] sitemap_extra is not an indexable or dynamic page.
When sitemap.xml is a sitemap index, the check reads all its parts.
"""
import html
import os
import re
import sys
import urllib.parse

from wsk import config, seo, sitemap
from wsk.html_util import pages, read, served_path, served_url

TITLE_RE = re.compile(r"<title[^>]*>\s*\S.*?</title>", re.IGNORECASE | re.DOTALL)
DESC_RE = re.compile(r'<meta name="description" content="([^"]+)">')
CANON_RE = re.compile(r'<link rel="canonical" href="([^"]+)">')
ROBOTS_RE = re.compile(r'<meta name="robots" content="([^"]+)">')
LOC_RE = re.compile(r"<loc>([^<]+)</loc>")
INDEX_RE = re.compile(r"<sitemapindex\b")
OG_URL_RE = re.compile(r'<meta property="og:url" content="([^"]+)">')


def redirects(url):
    """True when Cloudflare Pages answers the address with a 308 redirect."""
    path = urllib.parse.urlsplit(url).path
    return path.endswith(".html")


def run(site, show=20):
    indexer = seo.Indexer(site)
    errors = []
    n_index = n_hist = n_dyn = 0
    served = {}
    for path, rel in pages(site.public):
        text = read(path)
        kind = indexer.kind(rel, text)
        served[urllib.parse.urlsplit(served_url(site.base_url, rel)).path] = kind
        if kind == "dynamic":
            n_dyn += 1
            missing = [name for name, rx in (("title", TITLE_RE), ("description", DESC_RE))
                       if not rx.search(text)]
            if missing:
                errors.append("%s: no %s" % (rel, ", ".join(missing)))
            if CANON_RE.search(text) or OG_URL_RE.search(text):
                errors.append("%s: dynamic page has a static canonical address or og:url" % rel)
        elif kind == "index":
            n_index += 1
            missing = [name for name, rx in (("title", TITLE_RE), ("description", DESC_RE),
                                             ("canonical", CANON_RE)) if not rx.search(text)]
            if missing:
                errors.append("%s: no %s" % (rel, ", ".join(missing)))
            m = CANON_RE.search(text)
            if m and redirects(html.unescape(m.group(1))):
                errors.append("%s: canonical %s ends in .html (a 308 redirect)" % (rel, m.group(1)))
            elif m and html.unescape(m.group(1)) != served_url(site.base_url, rel):
                errors.append("%s: canonical %s is not the page address" % (rel, m.group(1)))
            og = OG_URL_RE.search(text)
            if og and redirects(html.unescape(og.group(1))):
                errors.append("%s: og:url %s ends in .html (a 308 redirect)" % (rel, og.group(1)))
        elif kind == "history":
            n_hist += 1
            r, c = ROBOTS_RE.search(text), CANON_RE.search(text)
            if not r or "noindex" not in r.group(1):
                errors.append("%s: old version is not noindex" % rel)
            want = site.base_url + served_path(indexer.history[rel])
            if c and redirects(html.unescape(c.group(1))):
                errors.append("%s: canonical %s ends in .html (a 308 redirect)" % (rel, c.group(1)))
            elif not c or html.unescape(c.group(1)) != want:
                errors.append("%s: canonical is not the latest page %s" % (rel, want))
    bad = [p for p in sitemap.extra_paths(site)
           if served.get(urllib.parse.urlsplit(p).path) not in ("index", "dynamic")]
    for p in bad[:show]:
        errors.append("sitemap_extra: %s is not an indexable or dynamic page" % p)
    if len(bad) > show:
        errors.append("sitemap_extra: %d more paths are not pages" % (len(bad) - show))
    smap = os.path.join(site.public, "sitemap.xml")
    if os.path.isfile(smap):
        with open(smap, encoding="utf-8") as fh:
            text = fh.read()
        if INDEX_RE.search(text):
            listed = set()
            for part in LOC_RE.findall(text):
                name = html.unescape(part).rsplit("/", 1)[-1]
                ppath = os.path.join(site.public, name)
                if not os.path.isfile(ppath):
                    errors.append("sitemap: part %s not found" % name)
                    continue
                with open(ppath, encoding="utf-8") as fh:
                    locs = LOC_RE.findall(fh.read())
                if len(locs) > 50000:
                    errors.append("sitemap: %s has %d addresses (limit 50,000)" % (name, len(locs)))
                listed |= {html.unescape(u) for u in locs}
        else:
            listed = {html.unescape(u) for u in LOC_RE.findall(text)}
        redirecting = sorted(u for u in listed if redirects(u))
        for u in redirecting[:show]:
            errors.append("sitemap: %s ends in .html (a 308 redirect)" % u)
        if len(redirecting) > show:
            errors.append("sitemap: %d more addresses end in .html" % (len(redirecting) - show))
        want = set(sitemap.all_urls(site))
        for u in sorted(want - listed)[:show]:
            errors.append("sitemap: %s is not in sitemap.xml" % u)
        for u in sorted(listed - want)[:show]:
            errors.append("sitemap: %s is in sitemap.xml but is not an indexable page" % u)
    else:
        errors.append("sitemap.xml not found")
    print("seo_check: %d indexable pages, %d dynamic pages, %d old versions checked"
          % (n_index, n_dyn, n_hist))
    return errors


def main():
    ap = config.parser("Check the SEO data of the build.", public=False)
    ap.add_argument("--public", default=None)
    args = ap.parse_args()
    site = config.load(args)
    config.need_public(site)
    errors = run(site)
    if errors:
        print("seo_check: FAIL, %d problems" % len(errors))
        for e in errors[:50]:
            print("  " + e)
        sys.exit(1)
    print("seo_check: PASS")


if __name__ == "__main__":
    main()
