"""Write sitemap.xml and robots.txt from the build output.

Hugo's own sitemap knows only the pages that Hugo makes, not the archived
pages that it copies. This step reads the output folder, so the sitemap has
every page that search engines may index. Old versions, redirect pages, 404
pages and pages with noindex are not in it (see seo.Indexer). Each address is the one
that Cloudflare Pages serves with a 200: "/a/b" for a/b.html and "/a/" for
a/index.html (see html_util.served_url), not an address that redirects.

A site can add more addresses with [seo] sitemap_extra: a text file in the
site folder with one path on each line (for example "/bbs/thread/?id=12").
Use it for the addresses of [seo] dynamic pages, which show different data
for each query string. Empty lines and lines that start with "#" are ignored.

The sitemap protocol allows 50,000 addresses in one file. When there are more
than MAX_PER_FILE addresses, this step writes sitemap-1.xml, sitemap-2.xml,
... and makes sitemap.xml a sitemap index of these files.
"""
import os
import re
import xml.sax.saxutils as sx

from wsk import config, seo
from wsk.html_util import pages, read, served_url

MAX_PER_FILE = 45000
PART_RE = re.compile(r"^sitemap-\d+\.xml$")


def indexable_urls(site):
    indexer = seo.Indexer(site)
    urls = set()
    for path, rel in pages(site.public):
        if indexer.kind(rel, read(path)) == "index":
            urls.add(served_url(site.base_url, rel))
    return sorted(urls)


def extra_paths(site):
    """The paths in the [seo] sitemap_extra file, in file order, no duplicates."""
    name = site["seo"].get("sitemap_extra") or ""
    if not name:
        return []
    path = os.path.join(site.dir, name)
    if not os.path.isfile(path):
        raise SystemExit("sitemap: [seo] sitemap_extra file %s not found" % path)
    out, seen = [], set()
    with open(path, encoding="utf-8") as fh:
        for line in fh:
            p = line.strip()
            if not p or p.startswith("#"):
                continue
            if not p.startswith("/"):
                raise SystemExit("sitemap: %s: the path %r does not start with /" % (name, p))
            if p not in seen:
                seen.add(p)
                out.append(p)
    return out


def all_urls(site):
    """Indexable pages first, then the extra addresses."""
    urls = indexable_urls(site)
    have = set(urls)
    for p in extra_paths(site):
        u = site.base_url + p
        if u not in have:
            have.add(u)
            urls.append(u)
    return urls


def urlset(urls):
    lines = ['<?xml version="1.0" encoding="UTF-8"?>',
             '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">']
    lines += ["  <url><loc>%s</loc></url>" % sx.escape(u) for u in urls]
    lines += ["</urlset>", ""]
    return "\n".join(lines)


def write_sitemaps(site, urls):
    """Write sitemap.xml (and its parts). Returns the file names."""
    for name in os.listdir(site.public):
        if PART_RE.match(name):
            os.remove(os.path.join(site.public, name))
    if len(urls) <= MAX_PER_FILE:
        files = {"sitemap.xml": urlset(urls)}
    else:
        files = {}
        parts = [urls[i:i + MAX_PER_FILE] for i in range(0, len(urls), MAX_PER_FILE)]
        index = ['<?xml version="1.0" encoding="UTF-8"?>',
                 '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">']
        for n, part in enumerate(parts, 1):
            name = "sitemap-%d.xml" % n
            files[name] = urlset(part)
            index.append("  <sitemap><loc>%s/%s</loc></sitemap>" % (sx.escape(site.base_url), name))
        index += ["</sitemapindex>", ""]
        files["sitemap.xml"] = "\n".join(index)
    for name, text in files.items():
        with open(os.path.join(site.public, name), "w", encoding="utf-8") as fh:
            fh.write(text)
    return sorted(files)


def main():
    args = config.parser("Write sitemap.xml and robots.txt.").parse_args()
    site = config.load(args)
    config.need_public(site)
    urls = all_urls(site)
    robots = "User-agent: *\nAllow: /\nSitemap: %s/sitemap.xml\n" % site.base_url
    names = ["sitemap.xml"]
    if not args.check:
        names = write_sitemaps(site, urls)
        with open(os.path.join(site.public, "robots.txt"), "w", encoding="utf-8") as fh:
            fh.write(robots)
    print("sitemap: %d addresses in %s, robots.txt written" % (len(urls), ", ".join(names)))


if __name__ == "__main__":
    main()
