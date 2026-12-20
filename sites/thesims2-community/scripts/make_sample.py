#!/usr/bin/env python3
"""Make sample JSON data for the community viewer from the raw store.

This is the start of the data layer. It reads a few captures and writes JSON
files into static/data/. The main work (all forums, threads, Exchange items
and MySimPage profiles) is not in this script.

Usage:
    python3 scripts/make_sample.py <raw-store-folder> <static/data-folder>
"""
import html
import json
import os
import re
import sys

TAG_RE = re.compile(r"<[^>]+>")
WS_RE = re.compile(r"\s+")


def text_of(s):
    return WS_RE.sub(" ", html.unescape(TAG_RE.sub(" ", s))).strip()


def remove_tags(s):
    return TAG_RE.sub("", s)


def read(store, capture, relpath):
    path = os.path.join(store, "captures", capture, relpath)
    with open(path, encoding="utf-8", errors="replace") as fh:
        return fh.read()


def inner_of_div(page, start):
    """Inside of the <div> whose opening tag starts at `start`."""
    i = page.find(">", start) + 1
    depth, tag = 1, re.compile(r"<(/?)div\b[^>]*>", re.I)
    while depth:
        m = tag.search(page, i)
        if not m:
            return page[i:]
        depth += -1 if m.group(1) else 1
        if depth == 0:
            return page[i:m.start()]
        i = m.end()
    return page[i:]


def parse_thread(page, thread_id, directory_id, capture, url):
    chunks = re.split(r'<A\s+NAME="([0-9a-f]{32})"\s*>', page, flags=re.I)
    posts = []
    for k in range(1, len(chunks), 2):
        pid, ch = chunks[k], chunks[k + 1]
        author, author_id = None, None
        m = re.search(r"bbs_user_id_profile=(\d+)", ch)
        if m:
            author_id = m.group(1)
        m = re.search(r'profile\.php[^"]*"[^>]*>\s*([^<]+?)\s*</a>', ch, re.I)
        if m:
            author = text_of(m.group(1))
        else:
            m = re.search(r"title=\"([^\"]*?)'s MySim Page\"", ch)
            if m:
                author = html.unescape(m.group(1))
        date = ""
        m = re.search(r'<B>Date:&nbsp;</B>.*?<FONT COLOR="#000000">(.*?)</FONT>', ch, re.S | re.I)
        if m:
            date = text_of(m.group(1))
        subject = ""
        m = re.search(r"<B>Subject:&nbsp;</B>.*?<FONT[^>]*>(.*?)</FONT>", ch, re.S | re.I)
        if m:
            subject = text_of(m.group(1))
        body = ""
        mb = re.search(r'<div class="wrap bbslink"[^>]*>', ch, re.I)
        if mb:
            inner = inner_of_div(ch, mb.start())
            inner = re.sub(r"^\s*<FONT[^>]*>", "", inner, flags=re.I)
            inner = re.sub(r"</FONT>\s*$", "", inner, flags=re.I)
            body = inner.strip()
        posts.append({"id": pid, "author": author, "authorId": author_id,
                      "date": date, "subject": subject, "html": body})
    title = ""
    for m in re.finditer(r'<A\s+class="Link"\s+HREF="#[0-9a-f]{32}"[^>]*>(.*?)</A>', page, re.S | re.I):
        cand = text_of(m.group(1))
        if cand:
            title = cand
            break
    m = re.search(r"Read ([\d,]+) times", page)
    views = int(m.group(1).replace(",", "")) if m else None
    return {"id": thread_id, "directoryId": directory_id, "title": title,
            "views": views, "capture": capture, "originalUrl": url, "posts": posts}


def parse_forums(page):
    out = []
    for row in re.findall(r'<TR VALIGN="top">(.*?)</TR>', page, flags=re.S):
        m = re.search(r"<B class='bbsdirectory'>(.*?)</B>", row, re.S | re.I)
        if not m:
            continue
        name = text_of(m.group(1))
        mc = re.search(r"<b>([\d,]+)</b>\s*total thread", row)
        count = int(mc.group(1).replace(",", "")) if mc else None
        ml = re.search(r'HREF="([^"]+)"', row)
        link = html.unescape(ml.group(1)) if ml else ""
        out.append({"name": name, "threads": count, "link": link})
    return out


def parse_thread_list(page):
    out = []
    for m in re.finditer(r'<A HREF="messages\.php\?threadID=([0-9a-f]{32})&(?:amp;)?directoryID=(\d+)[^"]*" NAME="[0-9a-f]{32}"><B>(.*?)</B></A>', page, re.I | re.S):
        out.append({"id": m.group(1), "directoryId": m.group(2),
                    "title": text_of(m.group(3))})
    return out


def parse_exchange(page, asset_id, capture, url):
    title = ""
    m = re.search(r'<span class="medtitle">(.*?)</span>', page, re.S)
    if m:
        title = text_of(m.group(1))
    fields = {}
    for m in re.finditer(r"<span class=MedBlue>\s*(.*?):</span>\s*(.*?)(?=<span class=MedBlue>|<br|<table|<div id=tab|$)", page, re.S):
        key = text_of(m.group(1))
        val = text_of(m.group(2))
        fields[key] = val
    creator = None
    m = re.search(r"uploads\.php\?user_id=(\d+)[^>]*><b>([^<]+)</b>", page, re.I)
    if m:
        creator = {"id": m.group(1), "name": html.unescape(m.group(2))}
    image = None
    m = re.search(r'<img src="(/sims2_exchange/[^"]+)"[^>]*class="?exchangeImg', page, re.I)
    if m:
        image = m.group(1)
    desc = ""
    m = re.search(r"<b>\s*Description:\s*</b>\s*<div class=wrap>(.*?)</div>", page, re.S | re.I)
    if m:
        desc = m.group(1).strip()
    return {"id": asset_id, "kind": "lot" if "lot_detail" in url else "sim",
            "title": title, "creator": creator, "image": image,
            "fields": fields, "descriptionHtml": desc,
            "capture": capture, "originalUrl": url}


def parse_simpage(page, user_id, capture, url):
    fields = {}
    for m in re.finditer(r"<span class='subHeading'>(.*?):</span>\s*(?:<br[^>]*>\s*)?<span class='bodyText'>(.*?)</span>", page, re.S):
        fields[text_of(m.group(1))] = text_of(m.group(2))
    return {"userId": user_id, "fields": fields, "capture": capture,
            "originalUrl": url}


def main():
    store, out = sys.argv[1], sys.argv[2]
    bbs = os.path.join(out, "bbs")
    os.makedirs(os.path.join(bbs, "threads"), exist_ok=True)

    # Forums (the forum list page of 2012).
    page = read(store, "20120910000917", "bbs.thesims2.ea.com/community/bbs/start.php")
    forums = parse_forums(page)
    json.dump({"capture": "20120910000917", "forums": forums},
              open(os.path.join(bbs, "forums.json"), "w", encoding="utf-8"),
              ensure_ascii=False, indent=1)
    print("forums:", len(forums))

    # One thread list (General Discussion).
    rel = "bbs.thesims2.ea.com/community/bbs/start.php%3F&openItemID=item.2%2Citem.43%2Citem.61%2Citem.104%2Citem.41%2Citem.127&startRow=1"
    page = read(store, "20120813141944", rel)
    threads = parse_thread_list(page)[:20]
    json.dump({"capture": "20120813141944", "forum": "General Discussion",
               "threads": threads},
              open(os.path.join(bbs, "thread-list.json"), "w", encoding="utf-8"),
              ensure_ascii=False, indent=1)
    print("thread list:", len(threads))

    # Three thread pages.
    samples = [
        ("20120810020201", "bbs.thesims2.ea.com/community/bbs/messages.php%3F&hideFramework=true&openItemID=item.231%2Citem.43%2Citem.61%2Citem.41%2Citem.127%2Citem.23&threadID=f7940b7bea0727fc2224bc9f4059e3f1&directoryID=131&startRow=1", "f7940b7bea0727fc2224bc9f4059e3f1", "131"),
        ("20120806051317", "bbs.thesims2.ea.com/community/bbs/messages.php%3F&openItemID=item.2%2Citem.43%2Citem.61%2Citem.104%2Citem.41%2Citem.127&threadID=4a63f9074250d2d18b554cc3ccb5eced&directoryID=2&startRow=1", "4a63f9074250d2d18b554cc3ccb5eced", "2"),
        ("20111118193611", "bbs.thesims2.ea.com/community/bbs/messages.php%3FthreadID=ede964f23f1f1cd2e3f9608aadd078d7&directoryID=148&startRow=1&hideFramework=true&openItemID=item.148%2Croot.1%2Citem.43%2Citem.104%2Citem.41%2Citem.127%2Citem.23", "ede964f23f1f1cd2e3f9608aadd078d7", "148"),
    ]
    for cap, rel, tid, did in samples:
        page = read(store, cap, rel)
        t = parse_thread(page, tid, did, cap,
                         "http://bbs.thesims2.ea.com/community/bbs/messages.php?threadID=%s&directoryID=%s&startRow=1" % (tid, did))
        t["originalUrl"] = "https://web.archive.org/web/%s/http://bbs.thesims2.ea.com/community/bbs/messages.php?threadID=%s&directoryID=%s" % (cap, tid, did)
        json.dump(t, open(os.path.join(bbs, "threads", tid + ".json"), "w", encoding="utf-8"),
                  ensure_ascii=False, indent=1)
        print("thread:", tid, t["title"], len(t["posts"]), "posts, authors:",
              len([p for p in t["posts"] if p["author"]]))

    # Exchange sample items.
    ex = os.path.join(out, "exchange")
    os.makedirs(ex, exist_ok=True)
    items = []
    for cap, rel, aid in [
        ("20121227065839", "thesims2.ea.com/exchange/lot_detail.php%3Fasset_id=782533&searchPage=exch&search=1&asset_type=lot&key=&order=RATING%2Bdesc&nrows=8&game_version=&custCont=&zoneType=8&lotSize=&~33b0e8368e90", "782533"),
        ("20101122154109", "thesims2.ea.com/exchange/lot_detail.php%3Fasset_id=836912&searchPage=exch&search=1&asset_type=lot&key=&order=CREATION_DATE%2Bdesc&nrows=8&game_version=2&custCont=&zoneType=-1&~53230e624cb4", "836912"),
        ("20110305091620", "thesims2.ea.com/exchange/lot_detail.php%3Fasset_id=100263&asset_type=lot&user_id=254598", "100263"),
        ("20100407015219", "thesims2.ea.com/exchange/sim_detail.php%3Fasset_id=1623136&%2FgetImage=&hideFramework=&languageCode=", "1623136"),
    ]:
        try:
            page = read(store, cap, rel)
        except FileNotFoundError:
            print("exchange: file not found", cap, rel[:60])
            continue
        it = parse_exchange(page, aid, cap, "http://thesims2.ea.com/exchange/lot_detail.php?asset_id=%s" % aid)
        it["originalUrl"] = "https://web.archive.org/web/%s/http://thesims2.ea.com/exchange/lot_detail.php?asset_id=%s" % (cap, aid)
        items.append(it)
        print("exchange:", aid, it["title"], it["image"], list(it["fields"])[:4])
    json.dump({"items": items}, open(os.path.join(ex, "items.json"), "w", encoding="utf-8"),
              ensure_ascii=False, indent=1)

    # MySimPage sample profile.
    mp = os.path.join(out, "mysimpage")
    os.makedirs(mp, exist_ok=True)
    cap = "20120524010320"
    rel = "thesims2.ea.com/mysimpage/pod.php%3Fuser_id=1144049"
    page = read(store, cap, rel)
    prof = parse_simpage(page, "1144049", cap, "http://thesims2.ea.com/mysimpage/pod.php?user_id=1144049")
    prof["originalUrl"] = "https://web.archive.org/web/%s/http://thesims2.ea.com/mysimpage/pod.php?user_id=1144049" % cap
    json.dump(prof, open(os.path.join(mp, "1144049.json"), "w", encoding="utf-8"),
              ensure_ascii=False, indent=1)
    json.dump({"profiles": ["1144049"]}, open(os.path.join(mp, "index.json"), "w", encoding="utf-8"))
    print("mysimpage:", list(prof["fields"])[:6])


if __name__ == "__main__":
    main()
