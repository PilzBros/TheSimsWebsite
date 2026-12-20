# The Sims Website Archive

This repo has unofficial recreations of the Maxis websites for The Sims and The Sims 2 from the 2000s. We rebuilt each site from Internet Archive (Wayback Machine) captures.

| Site | Host | Original site | Official dates |
| --- | --- | --- | --- |
| `thesims` | [thesims.pilzbros.com](https://thesims.pilzbros.com) | `thesims.com/us/`, then `thesims.ea.com` (phase 1: the editorial pages) | February 2000 to 2008 |
| `thesims2` | [thesims2.pilzbros.com](https://thesims2.pilzbros.com) | `thesims2.ea.com` (phase 1: the editorial pages) | November 2003 to January 2013 |

Maxis developed The Sims and The Sims 2. Electronic Arts published them. Electronic Arts and Maxis do not host or endorse this archive.

## What each site shows

- Each page shows its latest real capture from the official dates. Maintenance, redirect, error and login captures are not real pages.
- The PAGE HISTORY bar below the archive notice gives each distinct older capture of a page.
- The pages keep their original addresses.
- Flash files play with Ruffle, an open-source Flash player.
- The `MISSING.md` file of each site lists the content that we could not recover.

## The Sims site (`thesims`)

- The site has the pages of two hosts: `thesims.com/us/` (2000 to 2002) and `thesims.ea.com` (from 2001). The two hosts used the same paths, thus the site keeps one path for each page.
- The home page `/us/` is a frame set, as on the old site. The address `/` sends the visitor to `/us/`.
- From 2007, the address `/` showed a general EA portal. The pages in `/us/` stayed the site of The Sims until 2008. Thus, the official dates end in 2008, and the portal is not a version of `/`.
- This site has phase 1: the news, the About The Sims pages, the comic strips, Get Cool Stuff, events, support and downloads. The Exchange (families, lots, Teleport) and the user albums are not in this site. [MISSING.md](sites/thesims/MISSING.md) tells what is not in the site, and why.
- Three files are too large for Cloudflare Pages (25 MiB for each file): `us/will/GDC2001.zip` and two Bustin' Out CD files. They are in `media/`, and the links go to their Wayback copies.

## The Sims 2 site (`thesims2`)

- The site has the pages of `thesims2.ea.com` from November 2003 to January 2013. From February 2013, the address sent the visitor to other EA sites.
- This site has phase 1: the about pages, the news, Get Cool Stuff, the updates, help and the screenshots. The BBS, The Exchange and MySimPage are not in this site. [MISSING.md](sites/thesims2/MISSING.md) tells what is not in the site, and why.
- Each page shows only its latest real capture. This site has no PAGE HISTORY bar, because the older versions are too many files for Cloudflare Pages. The older versions are in `sites/thesims2/archive/thesims2-older-versions.7z.001`. This folder is not deployed. Its README tells how to unpack it.
- From October 2011, the news list of `/news/` is empty in all captures. Thus, `/news/` shows the capture of March 2011 (`[versions] show` in `site.toml`).
- The Internet Archive also has addresses with `//` (for example `thesims2.ea.com//`). The site uses them as the same page as the address with `/`.
- 17 files are too large for Cloudflare Pages (25 MiB for each file), for example videos and game patches. They are in `media/`, and the links go to their Wayback copies.

## The Sims 2 community viewer (`thesims2-community`)

- This site shows the community parts of the old site: the message boards (BBS), The Exchange and MySimPage. It has the EA look (logo, menu and colours of the old site). It is for the host `thesims2-community.pilzbros.com`.
- The text is in JSON files in `static/data/`. The pages load only the files that they need. Thus the site stays under the Cloudflare file limit.
- `scripts/build_data.py` makes the JSON files and copies the Exchange images from the raw store:
  `python3 sites/thesims2-community/scripts/build_data.py <raw store>/thesims2-community sites/thesims2-community`
- The script joins all captures of a thread (all pages and all capture dates) into one thread. It removes scripts and unsafe HTML from the recovered posts. It does not change the words.
- Data files:
  - `data/bbs/forums.json`: the forums. `data/bbs/forum/<id>.json`: the thread list of a forum.
  - `data/bbs/t/<abc>.json`: the threads whose ID starts with `abc`, with all posts.
  - `data/exchange/<type>.json`: the item list of a type. `data/exchange/i/<type>-<n>.json`: the item details (asset ID modulo 64).
  - `data/users/index.json`: the player names. `data/users/<n>.json`: profile, MySimPage, blog, guestbook, uploads and threads (player ID modulo 256).
- Search engines: the viewer pages are `[seo] dynamic` in `site.toml`, so the build gives them no fixed canonical address. The page script sets the canonical address, title and description for each `?id=`. The script also writes `sitemap-extra.txt` with the address of each forum, thread, item and player. The kit puts these addresses in the sitemap (`sitemap.xml` is an index of `sitemap-1.xml` and `sitemap-2.xml`). To make only this file again: `python3 sites/thesims2-community/scripts/build_data.py - sites/thesims2-community --sitemap-only`.
- The Exchange download files (`.sims2pack`) are not in the Internet Archive. The videos of MySimPage are only in the raw data release.

## Repo layout

```
kit/                     pinned copy of WaybackSiteKit (do not edit)
sites/
  <site>/
    site.toml            settings of the site
    layouts/             Hugo pages (home page, 404 page)
    static/              recovered files and query pages, at their original paths
    captures/            each distinct capture of each text page, unchanged
    versions.json        the version list of each page
    manifest.json        original address, capture time and SHA-256 of each file in static/
    cdx/                 saved capture index (CDX) of the site
    MISSING.md           content that we could not recover, and why
    known_missing.txt    links that the link check accepts as known gaps
    media/               files larger than 25 MiB (not deployed; the links go to the Wayback copy)
```

## Build

You need Python 3.11 or later and Hugo 0.131.0 or later.

1. Go to the root of the repo.
2. Do this command. Use the site name from the table:

   ```bash
   bash kit/build.sh thesims2
   ```

3. The output is in `sites/<site>/public`.

> **WARNING:** Do not deploy the output of Hugo alone. That output does not have the archive notice, the PAGE HISTORY bar or the latest captures.

## Cloudflare Pages

Each site has its own Cloudflare Pages project.

| Setting | Value |
| --- | --- |
| Build command | `bash kit/build.sh <site>` |
| Build output directory | `sites/<site>/public` |
| Environment variables | `HUGO_VERSION=0.131.0`, `PYTHON_VERSION=3.11` |
| Build watch paths | `sites/<site>/*`, `kit/*` |

## Tools

The `kit/` folder is a pinned copy of WaybackSiteKit. Do not change it here. Change the kit repo, then copy the new version with `bash kit/sync_kit.sh <version>`.
