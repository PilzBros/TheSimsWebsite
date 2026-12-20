#!/usr/bin/env python3
"""Make the JSON data of the community viewer from the raw store.

The script reads the stored Internet Archive captures of the BBS, The Exchange
and MySimPage, and writes the JSON files that the viewer pages load. It also
copies the stored Exchange images. It does not change the raw store.

Usage:
    python3 scripts/build_data.py <raw-store-folder> <site-folder> [--jobs N] [--limit N]

Output (in <site-folder>/static/):
    data/bbs/forums.json            forums, with categories and counts
    data/bbs/forum/<dir>.json       thread list of one forum
    data/bbs/t/<xyz>.json           threads with posts; xyz = first 3 hex characters of the thread id
    data/exchange/<type>.json       item list of one type (sim, lot, story, object, pet)
    data/exchange/i/<type>-<n>.json item details; n = asset id modulo 64
    data/users/index.json           all known user names
    data/users/<n>.json             user details; n = user id modulo 256
    data/stats.json                 counts
    ../sitemap-extra.txt            the viewer addresses for the sitemap
    sims2_exchange/...              the stored Exchange images, at their original paths
"""
import argparse
import collections
import hashlib
import html
import json
import os
import re
import shutil
import sys
from html.parser import HTMLParser
from multiprocessing import Pool
from urllib.parse import parse_qs, unquote, urljoin, urlsplit

THREAD_BUCKET_HEX = 3
ITEM_BUCKETS = 64
USER_BUCKETS = 256
TYPES = ["sim", "lot", "story", "object", "pet"]
WAYBACK = "https://web.archive.org/web/%s/%s"

TAG_RE = re.compile(r"<[^>]+>")
WS_RE = re.compile(r"\s+")
HEX32 = re.compile(r"^[0-9a-f]{32}$")


# ---------------------------------------------------------------- helpers

def text_of(s):
    return WS_RE.sub(" ", html.unescape(TAG_RE.sub(" ", s or ""))).strip()


def read_page(path):
    with open(path, "rb") as fh:
        raw = fh.read()
    try:
        return raw.decode("utf-8")
    except UnicodeDecodeError:
        return raw.decode("cp1252", errors="replace")


def original_url(fetch_url):
    """http://host/path?query from the Wayback id_ address."""
    u = fetch_url.split("id_/", 1)[1]
    u = re.sub(r"^(https?://[^/:]+):80/", r"\1/", u)
    return u


def qs(url):
    q = urlsplit(url).query
    return {k: v[0] for k, v in parse_qs(q, keep_blank_values=True).items()}


def inner_of_div(page, start):
    """Inside of the <div> whose opening tag starts at `start`."""
    i = page.find(">", start) + 1
    depth, tag = 1, re.compile(r"<(/?)div\b[^>]*>", re.I)
    while True:
        m = tag.search(page, i)
        if not m:
            return page[i:]
        depth += -1 if m.group(1) else 1
        if depth == 0:
            return page[i:m.start()]
        i = m.end()


# ---------------------------------------------------------------- link map

EX_DETAIL = re.compile(r"/(?:exchange/)?(sim|lot|story|object|pet)_detail\.php$")


def map_link(href, base, ts):
    """Map a link of a recovered page to the viewer, or to the Wayback Machine.

    Returns (href, internal)."""
    href = html.unescape(href or "").strip()
    if not href or href.startswith("#"):
        return None, False
    low = href.lower()
    if low.startswith(("javascript:", "mailto:", "vbscript:", "data:")):
        return None, False
    try:
        absu = urljoin(base, href)
    except ValueError:
        return None, False
    s = urlsplit(absu)
    if s.scheme not in ("http", "https"):
        return None, False
    host = (s.hostname or "").lower()
    q = {k: v[0] for k, v in parse_qs(s.query, keep_blank_values=True).items()}
    if host in ("bbs.thesims2.ea.com", "thesims2.ea.com", "www.thesims2.ea.com", "thesims2.com", "www.thesims2.com"):
        path = s.path
        if path.endswith("/bbs/messages.php") and HEX32.match(q.get("threadID", "")):
            return "/bbs/thread/?id=" + q["threadID"], True
        if path.endswith("/bbs/start.php"):
            m = re.match(r"item\.(\d+)", q.get("openItemID", ""))
            if m:
                return "/bbs/forum/?id=" + m.group(1), True
            return "/bbs/", True
        if path.endswith("/bbs/profile.php") and q.get("bbs_user_id_profile", "").isdigit():
            return "/user/?id=" + q["bbs_user_id_profile"], True
        m = EX_DETAIL.search(path)
        if m and q.get("asset_id", "").isdigit():
            return "/exchange/item/?id=%s-%s" % (m.group(1), q["asset_id"]), True
        if "/mysimpage/" in path and q.get("user_id", "").isdigit():
            return "/user/?id=" + q["user_id"], True
        if host.startswith("bbs.") and path.rstrip("/") in ("/community/bbs", ""):
            return "/bbs/", True
        if host != "bbs.thesims2.ea.com" and path.startswith("/exchange"):
            return "/exchange/", True
        if host != "bbs.thesims2.ea.com" and path.rstrip("/") in ("", "/index.php", "/index.html"):
            return "https://thesims2.pilzbros.com/", False
        return WAYBACK % (ts[:8], absu), False
    return absu, False


# ---------------------------------------------------------------- sanitizer

ALLOWED = {"a", "b", "strong", "i", "em", "u", "s", "strike", "br", "p", "div", "span",
           "blockquote", "ul", "ol", "li", "hr", "pre", "code", "center", "img",
           "sub", "sup", "small", "big", "h1", "h2", "h3", "h4", "h5", "h6",
           "table", "tr", "td", "th", "tbody"}
VOID = {"br", "hr", "img"}
DROP_CONTENT = {"script", "style", "object", "embed", "iframe", "noscript", "form",
                "select", "textarea", "applet", "head", "title"}
LOCAL_IMG = re.compile(r"^/(?:community/bbs/images/|images/|sims2_exchange/)")


class Sanitizer(HTMLParser):
    def __init__(self, base, ts, images):
        super().__init__(convert_charrefs=True)
        self.base, self.ts, self.images = base, ts, images
        self.out, self.stack, self.drop = [], [], 0

    def handle_starttag(self, tag, attrs):
        if tag in DROP_CONTENT:
            if tag not in VOID and tag not in ("embed",):
                self.drop += 1
            return
        if self.drop or tag not in ALLOWED:
            return
        a = dict(attrs)
        if tag == "a":
            href, internal = map_link(a.get("href"), self.base, self.ts)
            if not href:
                self.out.append("<a>")
            elif internal:
                self.out.append('<a href="%s">' % html.escape(href))
            else:
                self.out.append('<a href="%s" rel="nofollow noopener" target="_blank">' % html.escape(href))
            self.stack.append("a")
            return
        if tag == "img":
            src = a.get("src") or ""
            try:
                absu = urljoin(self.base, html.unescape(src).strip())
            except ValueError:
                return
            s = urlsplit(absu)
            host = (s.hostname or "").lower()
            alt = html.escape(a.get("alt") or a.get("title") or "")
            if host.endswith("thesims2.ea.com") and s.path in self.images:
                self.out.append('<img src="%s" alt="%s">' % (html.escape(s.path), alt))
            elif host.endswith("thesims2.ea.com") and s.path.startswith("/community/bbs/images/"):
                name = re.sub(r"^icon_emot_|\.gif$", "", s.path.rsplit("/", 1)[-1])
                self.out.append(alt or html.escape(":-" + name))
            elif s.scheme in ("http", "https") and not host.endswith("ea.com"):
                self.out.append('<a class="ximg" href="%s" rel="nofollow noopener" target="_blank">[image]</a>'
                                % html.escape(absu))
            return
        if tag in VOID:
            self.out.append("<%s>" % tag)
            return
        self.out.append("<%s>" % tag)
        self.stack.append(tag)

    def handle_startendtag(self, tag, attrs):
        self.handle_starttag(tag, attrs)
        if tag in self.stack and tag not in VOID and self.stack and self.stack[-1] == tag:
            self.handle_endtag(tag)

    def handle_endtag(self, tag):
        if tag in DROP_CONTENT:
            if tag != "embed" and self.drop:
                self.drop -= 1
            return
        if self.drop or tag not in ALLOWED or tag in VOID:
            return
        if tag in self.stack:
            while self.stack:
                t = self.stack.pop()
                self.out.append("</%s>" % t)
                if t == tag:
                    break

    def handle_data(self, data):
        if not self.drop:
            self.out.append(html.escape(data, quote=False))

    def result(self):
        self.close()
        while self.stack:
            self.out.append("</%s>" % self.stack.pop())
        s = "".join(self.out).strip()
        s = re.sub(r"(<br>\s*){3,}", "<br><br>", s)
        return s


def clean_html(fragment, base, ts, images):
    p = Sanitizer(base, ts, images)
    try:
        p.feed(fragment)
        return p.result()
    except Exception:
        return html.escape(text_of(fragment))


# ---------------------------------------------------------------- parsers

POST_SPLIT = re.compile(r'<A\s+NAME="([0-9a-f]{32})"\s*>', re.I)
CRUMB = re.compile(r"The Sims 2 Forum \(BBS\)\s*&gt;\s*(.{1,120}?)\s*&gt;\s*(?:&quot;|\")")


def parse_thread(path, url, ts, images):
    page = read_page(path)
    q = qs(url)
    start = int(q.get("startRow", "1") or 1) if (q.get("startRow", "1") or "1").isdigit() else 1
    chunks = POST_SPLIT.split(page)
    posts = []
    for k in range(1, len(chunks), 2):
        pid, ch = chunks[k], chunks[k + 1]
        author_id = None
        m = re.search(r"bbs_user_id_profile=(\d+)", ch)
        if m:
            author_id = m.group(1)
        author = None
        m = re.search(r'profile\.php[^"]*"[^>]*>\s*([^<]+?)\s*</a>', ch, re.I)
        if m:
            author = text_of(m.group(1))
        else:
            m = re.search(r"title=\"([^\"]*?)'s MySim Page\"", ch)
            if m:
                author = html.unescape(m.group(1))
        date = ""
        m = re.search(r"<B>Date:&nbsp;</B>.*?<FONT[^>]*>(.*?)</FONT>", ch, re.S | re.I)
        if m:
            date = text_of(m.group(1))
        subject = ""
        m = re.search(r"<B>Subject:&nbsp;</B>.*?<FONT[^>]*>(.*?)</FONT>", ch, re.S | re.I)
        if m:
            subject = text_of(m.group(1))
        body = None
        mb = re.search(r'<div class="wrap bbslink"[^>]*>', ch, re.I)
        if mb:
            inner = inner_of_div(ch, mb.start())
            body = clean_html(inner, url, ts, images)
        if body is None and not date:
            continue  # not a post (an anchor in the thread tree)
        posts.append([pid, k // 2, author, author_id, date, subject, body or ""])
    title = ""
    for m in re.finditer(r'<A\s+class="Link"\s+HREF="#[0-9a-f]{32}"[^>]*>(.*?)</A>', page, re.S | re.I):
        cand = text_of(m.group(1))
        if cand:
            title = cand
            break
    forum = None
    m = CRUMB.search(WS_RE.sub(" ", TAG_RE.sub(" ", page[:200000])))
    if m:
        forum = html.unescape(m.group(1)).strip()
    m = re.search(r"Read ([\d,]+) times", page)
    views = int(m.group(1).replace(",", "")) if m else None
    return {"start": start, "posts": posts, "title": title, "forum": forum,
            "views": views, "ts": ts}


def parse_forum_tree(path):
    """Forum names and categories from a start.php page."""
    page = read_page(path)
    out, cat = [], None
    for row in re.findall(r'<TR VALIGN="top">(.*?)</TR>', page, flags=re.S | re.I):
        m = re.search(r"<B class='bbsdirectory'>(.*?)</B>", row, re.S | re.I)
        if not m:
            continue
        name = text_of(m.group(1))
        ml = re.search(r'openItemID=([a-z]+)\.(\d+)', row)
        mc = re.search(r"<b>([\d,]+)</b>\s*total thread", row)
        if not mc:
            cat = name  # a category has no thread count
            continue
        nested = "clear.gif" in row[:max(row.find("<A"), 0)]
        if ml and ml.group(1) == "item":
            out.append((ml.group(2), name, cat if nested else None,
                        int(mc.group(1).replace(",", ""))))
    return out


def detail_fields(page):
    fields = []
    for m in re.finditer(r"<span class=MedBlue>\s*(.*?):</span>\s*(.*?)(?=<span class=MedBlue>|<br|<table|<div id=tab|$)", page, re.S):
        key, val = text_of(m.group(1)), text_of(m.group(2))
        if key and val and key not in ("Rating", "Required Games") and "Created By" not in key and len(key) < 40:
            fields.append([key, val])
    for m in re.finditer(r"<b>\s*([A-Z][A-Za-z /]{1,30}):\s*</b>\s*([^<]*)", page):
        key, val = text_of(m.group(1)), text_of(m.group(2))
        if key and val and key not in ("Description", "Created", "Updated"):
            fields.append([key, val])
    seen, out = set(), []
    for k, v in fields:
        if k not in seen:
            seen.add(k)
            out.append([k, v])
    return out


def parse_item(cands, images):
    """Exchange item from the captures of one item, newest first."""
    for path, url, ts in cands:
        try:
            page = read_page(path)
        except OSError:
            continue
        m = re.search(r'<span class="medtitle">(.*?)</span>', page, re.S)
        if not m or not text_of(m.group(1)):
            continue
        q = qs(url)
        typ = EX_DETAIL.search(urlsplit(url).path).group(1)
        it = {"id": "%s-%s" % (typ, q["asset_id"]), "type": typ, "title": text_of(m.group(1))}
        m = re.search(r"uploads\.php\?user_id=(\d+)[^>]*><b>([^<]+)</b>", page, re.I)
        if m:
            it["creator"] = [m.group(1), html.unescape(m.group(2)).strip()]
        m = re.search(r'title="Rating: ([\d.]+)"', page)
        if m:
            it["rating"] = float(m.group(1))
        m = re.search(r"Number of Downloads:</span>\s*([\d,]+)", page)
        if m:
            it["downloads"] = int(m.group(1).replace(",", ""))
        m = re.search(r"Date Uploaded:</span>\s*([^<]+)", page)
        if m:
            it["date"] = text_of(m.group(1))
        else:
            m = re.search(r"<b>Created:</b>\s*([^<]+)", page)
            if m:
                it["date"] = text_of(m.group(1))
        flags = []
        if 'title="Featured Asset"' in page:
            flags.append("Featured")
        if 'title="Maxis Created"' in page:
            flags.append("Maxis")
        if flags:
            it["flags"] = flags
        games = re.findall(r'<img title="([^"]+)" src="\.\./images/apps/', page)
        if games:
            it["games"] = [html.unescape(g) for g in games]
        imgs = []
        for src in re.findall(r'src="?(/sims2_exchange/[^"\s>]+)', page):
            if src in images and src not in imgs:
                imgs.append(src)
        if imgs:
            it["images"] = imgs
        it["fields"] = detail_fields(page)
        m = re.search(r"<b>\s*Description:\s*</b>\s*<div class=wrap(?:Story)?>(.*?)</div>", page, re.S | re.I)
        if m:
            it["desc"] = clean_html(m.group(1), url, ts, images)
        if typ == "story":
            frames = []
            for fm in re.finditer(r"<div id=frame_(\d+)\b", page):
                seg = page[fm.end():fm.end() + 20000]
                nxt = re.search(r"<div id=frame_\d+\b", seg)
                if nxt:
                    seg = seg[:nxt.start()]
                im = re.search(r"<img border=0 width=\d+ height=\d+ src=(/sims2_exchange/[^\s>]+)", seg)
                cap = re.search(r"<div class=wrapAlbum>(.*?)</div>", seg, re.S)
                frames.append([im.group(1) if im and im.group(1) in images else None,
                               clean_html(cap.group(1), url, ts, images) if cap else ""])
            if frames:
                it["frames"] = frames
        it["ts"] = ts
        it["src"] = WAYBACK % (ts, url)
        return it
    return None


def parse_user(uid, cands, images):
    """User data from BBS profile and MySimPage captures, newest first per kind."""
    u = {"id": uid}
    done = set()
    blog, guest = {}, {}
    for kind, path, url, ts in cands:
        try:
            page = read_page(path)
        except OSError:
            continue
        if kind == "profile" and "profile" not in done:
            t = WS_RE.sub(" ", TAG_RE.sub(" ", page))
            m = re.search(r"Profile details User:&nbsp;\s*(.*?)\s+-\s+View MySimPage", t)
            if not m:
                continue
            prof = {"name": html.unescape(m.group(1)).strip()}
            for key, pat in [("memberSince", r"Member since:&nbsp;\s*(.*?)\s+-\s+\d+ day"),
                             ("lastLogin", r"Last login:&nbsp;\s*(.*?)\s+Total posts"),
                             ("posts", r"Total posts:&nbsp;\s*([\d,]+)"),
                             ("rank", r"Rank:&nbsp;\s*(.*?)\s+(?:Quote:|The Sims 2 Forum)"),
                             ("quote", r"Quote:&nbsp;\s*(.*?)\s+The Sims 2 Forum \(BBS\)")]:
                mm = re.search(pat, t)
                if mm:
                    prof[key] = html.unescape(mm.group(1)).strip()
            prof["ts"] = ts
            prof["src"] = WAYBACK % (ts, url)
            u["bbs"] = prof
            done.add("profile")
        elif kind in ("mysimpage", "pod") and "mysimpage" not in done:
            if "No MySim Page was found" in page:
                continue
            pods = []
            for pm in re.finditer(r"<img hspace=6 src=[^ >]*title_(\w+)\.(?:jpg|gif)[^>]*>(.*?)(?=<img hspace=6 src=|Page Stats)", page, re.S):
                cm = re.search(r"<table class=podContent>(.*?)</table>", pm.group(2), re.S)
                if not cm:
                    continue
                body = clean_html(cm.group(1), url, ts, images)
                if text_of(body):
                    pods.append([pm.group(1).replace("_", " "), body])
            fields = []
            for fm in re.finditer(r"<span class='subHeading'>(.*?):</span>\s*(?:<br[^>]*>\s*)?<span class='bodyText'>(.*?)</span>", page, re.S):
                k, v = text_of(fm.group(1)), text_of(fm.group(2))
                if k and v:
                    fields.append([k, v])
            if not pods and not fields:
                continue
            mp = {"ts": ts, "src": WAYBACK % (ts, url)}
            if pods:
                mp["pods"] = pods
            if fields:
                mp["fields"] = fields
            m = re.search(r"<title>\s*TheSims2\.com - MySimPage\s*(.*?)\s*</title>", page, re.S | re.I)
            if m and text_of(m.group(1)) and text_of(m.group(1)) != "Sim User":
                mp["name"] = text_of(m.group(1))
            u["mysimpage"] = mp
            done.add("mysimpage")
        elif kind == "blog":
            for bm in re.finditer(r'<div class=wrap>\s*<span class="stats medtitle">(.*?)</span>\s*<br>(.*?)</div>', page, re.S):
                d = text_of(bm.group(1))
                body = clean_html(bm.group(2), url, ts, images)
                key = hashlib.md5((d + text_of(body)[:200]).encode()).hexdigest()
                if key not in blog:
                    blog[key] = [d, body]
        elif kind == "guestbook":
            for gm in re.finditer(r'<div class=wrap><span class="link">(.*?)</span><br><b><span class="medtitle stats">(.*?)</span></b><br><br>(.*?)</div>', page, re.S):
                d, title, rest = text_of(gm.group(1)), text_of(gm.group(2)), gm.group(3)
                who = None
                wm = re.search(r"<b>~</b>\s*<a href=mysimpage\.php\?user_id=(\d+)><b>(.*?)</b></a>\s*$", rest, re.S)
                if wm:
                    who = [wm.group(1), text_of(wm.group(2))]
                    rest = rest[:wm.start()]
                body = clean_html(rest, url, ts, images)
                key = hashlib.md5((d + title + text_of(body)[:200]).encode()).hexdigest()
                if key not in guest:
                    guest[key] = [d, title, body, who]
    if blog:
        u["blog"] = list(blog.values())
    if guest:
        u["guestbook"] = list(guest.values())
    return u


# ---------------------------------------------------------------- workers

_IMAGES = None


def _init(images):
    global _IMAGES
    _IMAGES = images


def w_thread(job):
    tid, did, path, url, ts = job
    try:
        r = parse_thread(path, url, ts, _IMAGES)
    except Exception as e:  # keep going; report at the end
        return tid, did, None, "%s: %s" % (path, e)
    return tid, did, r, None


def w_item(job):
    key, cands = job
    try:
        return key, parse_item(cands, _IMAGES), None
    except Exception as e:
        return key, None, str(e)


def w_user(job):
    uid, cands = job
    try:
        return uid, parse_user(uid, cands, _IMAGES), None
    except Exception as e:
        return uid, None, str(e)


def w_tree(path):
    try:
        return parse_forum_tree(path)
    except Exception:
        return []


# ---------------------------------------------------------------- main

def dump(obj, path):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "w", encoding="utf-8") as fh:
        json.dump(obj, fh, ensure_ascii=False, separators=(",", ":"))


DATE_FMTS = [("%b-%d-%y %I:%M %p", r"^([A-Z][a-z]{2}-\d\d-\d\d \d\d:\d\d [AP]M)")]


def sort_key_date(d):
    """Sortable key of a BBS date such as 'Aug-13-12 02:07 AM GMT'."""
    import datetime
    m = re.match(r"^([A-Z][a-z]{2})-(\d\d)-(\d\d) (\d\d):(\d\d) ([AP]M)", d or "")
    if not m:
        return ""
    try:
        dt = datetime.datetime.strptime(" ".join(m.groups()), "%b %d %y %I %M %p")
    except ValueError:
        return ""
    return dt.strftime("%Y-%m-%dT%H:%M")


def image_rank(p):
    name = p.rsplit("/", 1)[-1]
    for i, k in enumerate(["preview.jpg", "lot.jpg", "face.jpg", "full.jpg", "family.jpg"]):
        if name == k:
            return (i, name)
    if name.startswith("lot_"):
        return (5, name)
    if name.startswith(("skintone", "hairtone")):
        return (9, name)
    return (7, name)


def fname(f, did):
    crumb = (f.get("_crumb", (None, None))[1] or "").split(" > ")
    return f.get("name") or crumb[-1] or "Forum %s" % did


def fcat(f):
    crumb = (f.get("_crumb", (None, None))[1] or "").split(" > ")
    return f.get("category") or (" > ".join(crumb[:-1]) if len(crumb) > 1 else None)


POSTS_PER_PAGE = 50  # the same number as in static/js/viewer.js


def write_sitemap_extra(site_dir):
    """Write sitemap-extra.txt: the address of each forum, thread (and each
    later page of a long thread), Exchange item and player. The kit adds
    these addresses to the sitemap ([seo] sitemap_extra in site.toml)."""
    data = os.path.join(site_dir, "static", "data")
    lines = ["# Addresses of the viewer pages for the sitemap. Made by scripts/build_data.py."]
    with open(os.path.join(data, "bbs", "forums.json"), encoding="utf-8") as fh:
        forums = json.load(fh)["forums"]
    for f in sorted(forums, key=lambda x: int(x["id"])):
        lines.append("/bbs/forum/?id=%s" % f["id"])
    threads = {}
    tdir = os.path.join(data, "bbs", "t")
    for name in sorted(os.listdir(tdir)):
        with open(os.path.join(tdir, name), encoding="utf-8") as fh:
            for tid, t in json.load(fh).items():
                threads[tid] = len(t["posts"])
    for tid in sorted(threads):
        lines.append("/bbs/thread/?id=%s" % tid)
        pages = (threads[tid] + POSTS_PER_PAGE - 1) // POSTS_PER_PAGE
        for p in range(2, pages + 1):
            lines.append("/bbs/thread/?id=%s&p=%d" % (tid, p))
    for typ in TYPES:
        with open(os.path.join(data, "exchange", typ + ".json"), encoding="utf-8") as fh:
            items = json.load(fh)["items"]
        for row in sorted(items, key=lambda r: int(r[0].split("-")[1])):
            lines.append("/exchange/item/?id=%s" % row[0])
    with open(os.path.join(data, "users", "index.json"), encoding="utf-8") as fh:
        users = json.load(fh)["users"]
    for row in sorted(users, key=lambda r: int(r[0])):
        if row[1]:
            lines.append("/mysimpage/page/?id=%s" % row[0])
    with open(os.path.join(site_dir, "sitemap-extra.txt"), "w", encoding="utf-8") as fh:
        fh.write("\n".join(lines) + "\n")
    print("sitemap-extra.txt:", len(lines) - 1, "addresses", flush=True)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("store")
    ap.add_argument("site")
    ap.add_argument("--jobs", type=int, default=6)
    ap.add_argument("--limit", type=int, default=0, help="test: parse only N of each kind")
    ap.add_argument("--sitemap-only", action="store_true",
                    help="only write sitemap-extra.txt from the JSON files in static/data")
    args = ap.parse_args()
    if args.sitemap_only:
        write_sitemap_extra(os.path.abspath(args.site))
        return 0
    store = os.path.abspath(args.store)
    static = os.path.join(os.path.abspath(args.site), "static")
    cap_dir = os.path.join(store, "captures")

    # 1. Index of the stored captures.
    entries = []
    with open(os.path.join(store, "fetch-log.jsonl"), encoding="utf-8") as fh:
        for line in fh:
            d = json.loads(line)
            st = d.get("stored", "")
            if d.get("status") == 200 and st.startswith("captures/"):
                ts = st.split("/", 2)[1]
                entries.append((ts, os.path.join(store, st), original_url(d["url"])))
    entries.sort()
    print("captures in the store:", len(entries), flush=True)

    images, bbs_images = {}, {}
    item_images = collections.defaultdict(set)
    threads_jobs, tree_paths = [], []
    items = collections.defaultdict(list)
    users = collections.defaultdict(list)
    for ts, path, url in entries:
        s = urlsplit(url)
        host, p = (s.hostname or "").lower(), s.path
        q = {k: v[0] for k, v in parse_qs(s.query, keep_blank_values=True).items()}
        if host == "bbs.thesims2.ea.com" and p.startswith("/community/bbs/images/") and p.endswith(".gif"):
            bbs_images[p] = path
        elif p.startswith("/sims2_exchange/") and re.search(r"\.(jpe?g|gif|png)$", p, re.I):
            images[p] = path  # entries are sorted, so the newest capture wins
            mi = re.match(r"^/sims2_exchange/(sim|lot|story|object|pet)/[^/]+/(\d+)/", p)
            if mi:
                item_images["%s-%s" % mi.groups()].add(p)
        elif host == "bbs.thesims2.ea.com" and p.endswith("/bbs/messages.php"):
            tid = q.get("threadID", "")
            if HEX32.match(tid):
                threads_jobs.append((tid, q.get("directoryID", ""), path, url, ts))
        elif host == "bbs.thesims2.ea.com" and p.endswith("/bbs/start.php"):
            tree_paths.append((ts, path, q))
        elif host == "bbs.thesims2.ea.com" and p.endswith("/bbs/profile.php"):
            uid = q.get("bbs_user_id_profile", "")
            if uid.isdigit():
                users[uid].append(("profile", path, url, ts))
        elif EX_DETAIL.search(p) and q.get("asset_id", "").isdigit():
            typ = EX_DETAIL.search(p).group(1)
            items["%s-%s" % (typ, q["asset_id"])].append((path, url, ts))
        elif "/mysimpage/" in p and q.get("user_id", "").isdigit():
            kind = p.rsplit("/", 1)[-1].replace(".php", "")
            if kind in ("mysimpage", "pod", "blog", "guestbook"):
                users[q["user_id"]].append((kind, path, url, ts))
    image_set = set(images) | set(bbs_images)
    print("images:", len(images), "thread captures:", len(threads_jobs),
          "items:", len(items), "users with pages:", len(users), flush=True)

    # Newest first for items and users.
    item_jobs = [(k, sorted(v, key=lambda x: x[2], reverse=True)) for k, v in items.items()]
    user_jobs = [(k, sorted(v, key=lambda x: x[3], reverse=True)) for k, v in users.items()]
    # Forum tree: the newest 400 start.php pages, plus the pages with no thread list.
    tree_sel = [p for ts, p, q in tree_paths if not q.get("startRow")][-300:]
    tree_sel += [p for ts, p, q in tree_paths[-100:]]
    if args.limit:
        import random
        random.seed(1)
        threads_jobs = random.sample(threads_jobs, min(args.limit, len(threads_jobs)))
        item_jobs = random.sample(item_jobs, min(args.limit, len(item_jobs)))
        user_jobs = random.sample(user_jobs, min(args.limit, len(user_jobs)))
        tree_sel = tree_sel[-50:]

    errors = []
    with Pool(args.jobs, initializer=_init, initargs=(image_set,)) as pool:
        # 2. Forum tree.
        forums = {}
        for res in pool.imap(w_tree, tree_sel, chunksize=4):
            for did, name, cat, count in res:
                f = forums.setdefault(did, {"id": did})
                f["name"] = name
                if cat:
                    f["category"] = cat
                if count is not None:
                    f["originalThreads"] = count
        print("forums in the tree:", len(forums), flush=True)

        # 3. Threads.
        threads = {}
        n = 0
        for tid, did, r, err in pool.imap_unordered(w_thread, threads_jobs, chunksize=16):
            n += 1
            if n % 5000 == 0:
                print("  thread captures parsed:", n, flush=True)
            if err:
                errors.append(err)
                continue
            if not r["posts"]:
                continue
            t = threads.setdefault(tid, {"id": tid, "dir": did, "posts": {}, "title": "",
                                         "forum": None, "views": None, "ts": "", "views_ts": ""})
            if r["ts"] > t["ts"]:
                t["ts"] = r["ts"]
                if r["title"]:
                    t["title"] = r["title"]
                if r["forum"]:
                    t["forum"] = r["forum"]
                if did:
                    t["dir"] = did
            elif not t["title"]:
                t["title"] = r["title"]
            if r["views"] is not None and r["ts"] >= t["views_ts"]:
                t["views"], t["views_ts"] = r["views"], r["ts"]
            for pid, pos, author, aid, date, subject, body in r["posts"]:
                idx = r["start"] - 1 + pos
                old = t["posts"].get(pid)
                if old is None or r["ts"] > old[0]:
                    t["posts"][pid] = (r["ts"], min(idx, old[1]) if old else idx,
                                       author, aid, date, subject, body)
                elif idx < old[1]:
                    t["posts"][pid] = old[:1] + (idx,) + old[2:]
        print("threads with posts:", len(threads), flush=True)

        # 4. Exchange items.
        out_items = {}
        for key, it, err in pool.imap_unordered(w_item, item_jobs, chunksize=8):
            if err:
                errors.append("%s: %s" % (key, err))
            if it:
                out_items[key] = it
        print("exchange items:", len(out_items), "of", len(item_jobs), flush=True)

        # 5. Users.
        out_users = {}
        for uid, u, err in pool.imap_unordered(w_user, user_jobs, chunksize=8):
            if err:
                errors.append("user %s: %s" % (uid, err))
            if u and len(u) > 1:
                out_users[uid] = u
        print("users with data:", len(out_users), flush=True)

    # 6. Write the BBS.
    data = os.path.join(static, "data")
    if os.path.isdir(data):
        shutil.rmtree(data)
    names = {}  # user id -> name
    forum_lists = collections.defaultdict(list)
    started = collections.defaultdict(list)
    buckets = collections.defaultdict(dict)
    total_posts = 0
    for tid, t in threads.items():
        posts = sorted(t["posts"].values(), key=lambda p: (p[1], sort_key_date(p[4])))
        plist = []
        for ts, idx, author, aid, date, subject, body in posts:
            plist.append([author, aid, date, subject, body])
            if aid and author:
                names.setdefault(aid, author)
        total_posts += len(plist)
        first = plist[0]
        title = t["title"] or first[3] or "(no title)"
        did = t["dir"] or "0"
        dates = [sort_key_date(p[2]) for p in plist if sort_key_date(p[2])]
        forum_lists[did].append([tid, title, first[0], first[1], first[2],
                                 len(plist) - 1, t["views"], max(dates) if dates else ""])
        f = forums.setdefault(did, {"id": did})
        if t["forum"] and t["ts"] > f.get("_crumb", ("", None))[0]:
            f["_crumb"] = (t["ts"], t["forum"])
        if first[1]:
            started[first[1]].append([tid, title, first[2]])
        buckets[tid[:THREAD_BUCKET_HEX]][tid] = {
            "id": tid, "dir": did, "title": title, "views": t["views"], "ts": t["ts"],
            "src": WAYBACK % (t["ts"], "http://bbs.thesims2.ea.com/community/bbs/messages.php?threadID=%s&directoryID=%s" % (tid, did)),
            "posts": plist}
    for b, d in buckets.items():
        dump(d, os.path.join(data, "bbs", "t", b + ".json"))
    flist = []
    for did, f in forums.items():
        lst = forum_lists.get(did, [])
        if not lst:
            continue
        lst.sort(key=lambda x: x[7], reverse=True)
        dump({"id": did, "name": fname(f, did), "category": fcat(f),
              "fields": ["id", "title", "author", "authorId", "date", "replies", "views", "last"],
              "threads": lst}, os.path.join(data, "bbs", "forum", did + ".json"))
        flist.append({"id": did, "name": fname(f, did),
                      "category": fcat(f), "threads": len(lst),
                      "posts": sum(1 + x[5] for x in lst), "last": lst[0][7],
                      "originalThreads": f.get("originalThreads")})
    flist.sort(key=lambda x: (x["category"] or "~", x["name"]))
    dump({"forums": flist}, os.path.join(data, "bbs", "forums.json"))
    print("wrote BBS:", len(flist), "forums,", len(threads), "threads,", total_posts, "posts,",
          len(buckets), "thread files", flush=True)

    # 7. Write The Exchange.
    by_type = collections.defaultdict(list)
    ibuckets = collections.defaultdict(dict)
    uploads = collections.defaultdict(list)
    for key, it in out_items.items():
        typ, num = key.split("-", 1)
        imgs = list(it.get("images") or [])
        for p in sorted(item_images.get(key, ()), key=image_rank):
            if p not in imgs:
                imgs.append(p)
        if imgs:
            it["images"] = sorted(imgs, key=image_rank)
        thumb = (it.get("images") or [None])[0]
        cr = it.get("creator")
        if cr:
            names.setdefault(cr[0], cr[1])
            uploads[cr[0]].append([key, it["title"]])
        by_type[typ].append([key, it["title"], cr[1] if cr else None, cr[0] if cr else None,
                             it.get("date"), it.get("rating"), it.get("downloads"), thumb])
        ibuckets["%s-%d" % (typ, int(num) % ITEM_BUCKETS)][key] = it
    for typ in TYPES:
        lst = sorted(by_type.get(typ, []), key=lambda x: int(x[0].split("-")[1]), reverse=True)
        dump({"type": typ, "fields": ["id", "title", "creator", "creatorId", "date", "rating", "downloads", "thumb"],
              "items": lst}, os.path.join(data, "exchange", typ + ".json"))
    for b, d in ibuckets.items():
        dump(d, os.path.join(data, "exchange", "i", b + ".json"))
    print("wrote Exchange:", {t: len(v) for t, v in by_type.items()}, len(ibuckets), "item files", flush=True)

    # 8. Write the users.
    ubuckets = collections.defaultdict(dict)
    all_ids = set(out_users) | set(uploads) | set(started)
    for uid in all_ids:
        u = dict(out_users.get(uid, {"id": uid}))
        name = (u.get("bbs") or {}).get("name") or (u.get("mysimpage") or {}).get("name") or names.get(uid)
        u["name"] = name
        if name:
            names[uid] = name
        if uid in uploads:
            u["uploads"] = sorted(uploads[uid], key=lambda x: x[0])
        if uid in started:
            u["threads"] = sorted(started[uid], key=lambda x: sort_key_date(x[2]), reverse=True)
        ubuckets[str(int(uid) % USER_BUCKETS)][uid] = u
    for b, d in ubuckets.items():
        dump(d, os.path.join(data, "users", b + ".json"))
    idx = sorted(([uid, names.get(uid) or "", 1 if uid in out_users else 0] for uid in all_ids),
                 key=lambda x: x[1].lower())
    dump({"fields": ["id", "name", "hasPage"], "users": idx}, os.path.join(data, "users", "index.json"))
    print("wrote users:", len(all_ids), "(with profile or MySimPage:", len(out_users), ")", flush=True)

    # 9. Copy the stored Exchange images that the data uses.
    used = set()
    for it in out_items.values():
        used.update(it.get("images") or [])
        for fr in it.get("frames") or []:
            if fr[0]:
                used.add(fr[0])
    img_root = os.path.join(static, "sims2_exchange")
    if os.path.isdir(img_root):
        shutil.rmtree(img_root)
    big = 0
    for p in sorted(used):
        src = images[p]
        if os.path.getsize(src) > 24 * 1024 * 1024:
            big += 1
            continue
        dst = os.path.join(static, unquote(p).lstrip("/"))
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        shutil.copyfile(src, dst)
    for p, src in bbs_images.items():
        dst = os.path.join(static, p.lstrip("/"))
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        shutil.copyfile(src, dst)
    print("copied images:", len(used) - big, "(too large:", big, ")", flush=True)

    dump({"forums": len(flist), "threads": len(threads), "posts": total_posts,
          "items": {t: len(v) for t, v in by_type.items()}, "users": len(all_ids),
          "userPages": len(out_users), "images": len(used) - big},
         os.path.join(data, "stats.json"))
    write_sitemap_extra(os.path.abspath(args.site))
    if errors:
        print("errors:", len(errors))
        for e in errors[:20]:
            print("  ", e[:300])
    return 0


if __name__ == "__main__":
    sys.exit(main())
