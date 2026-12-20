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

- This site is the first part of phase 2. It has the EA look (logo, menu and colours of the old site) and reads JSON files for its text. JSON keeps the site under the Cloudflare file limit.
- `scripts/make_sample.py` makes sample data from the raw store: a forum list, a thread list, three BBS threads, four Exchange items and one MySimPage profile. The full data layer is the next step.
- The pages load the files in `static/data/`. The BBS thread page loads one JSON file for each thread.
- The 7z of the older versions and the raw data are the same files as for the other sites.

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
