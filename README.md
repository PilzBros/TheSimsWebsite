# The Sims Website Archive

This repo has unofficial recreations of the Maxis websites for The Sims and The Sims 2 from the 2000s. We rebuilt each site from Internet Archive (Wayback Machine) captures.

| Site | Host | Original site | Official dates |
| --- | --- | --- | --- |
| `thesims` | [thesims.pilzbros.com](https://thesims.pilzbros.com) | `thesims.com/us/`, then `thesims.ea.com` (phase 1: the editorial pages) | February 2000 to 2005 |
| `thesims2` | [thesims2.pilzbros.com](https://thesims2.pilzbros.com) | `thesims2.ea.com` (phase 1: the editorial pages) | November 2003 to January 2013 |

Maxis developed The Sims and The Sims 2. Electronic Arts published them. Electronic Arts and Maxis do not host or endorse this archive.

## What each site shows

- Each page shows its latest real capture from the official dates. Maintenance, redirect, error and login captures are not real pages.
- The PAGE HISTORY bar below the archive notice gives each distinct older capture of a page.
- The pages keep their original addresses.
- Flash files play with Ruffle, an open-source Flash player.
- The `MISSING.md` file of each site lists the content that we could not recover.

## Repo layout

```
.commit-identity         the allowed commit author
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

## Commits

Install the commit hook one time in each clone:

```bash
bash kit/install_hooks.sh
```

The hook refuses a commit when the author is not the identity in `.commit-identity`.

## Tools

The `kit/` folder is a pinned copy of WaybackSiteKit. Do not change it here. Change the kit repo, then copy the new version with `bash kit/sync_kit.sh <version>`.
