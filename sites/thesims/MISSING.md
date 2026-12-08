# Missing content

This file lists the content of the original site that we could not recover, and the reason.

| Content | Reason |
| --- | --- |
| The Exchange: families, houses, lots, Teleport (`/us/exchange*`, `/family_exchange/`, `/teleport/`, `/*_exchange/`) | These pages are not in phase 1 of this site. The Exchange and the user albums have more than 100,000 addresses. That is more than the 20,000 files that Cloudflare Pages permits for each site on the free plan. The raw store keeps its capture index. |
| The user albums and user pages (`/us/userdata/`, `/mysimpage/`, album and family pages of `/us/index.html`) | These pages are not in phase 1 of this site. The reason is the same as for the Exchange. |
| The message boards (`/bbs/`, `/webmasterbbs/`) and the account pages (registration, login, avatar) | These pages were server programs. Most captures show only a login form. |
| The sites in other languages (`/de/`, `/fr/`, `/es/`, `/it/`, `/nl/`, `/se/`, `/kr/`, `/tw/`, `/cn/`, `/th/` and the like) | These sites are not in phase 1 of this site. This site is the US English site. |
| The pages of `thesims.com` outside `/us/` (the first page and the pre-release pages of 1999) | These pages are not in this site. The official site in English was in `/us/`. Later, `thesims.com` held the sites of other Sims games. |
| The Life Stories demo (`/hplifestories/`, `/lifestoriesdemo/`) | It is a page for a different game, The Sims Life Stories, from 2007. |
| The EA portal at `/` from 2007 | It is a general EA page, not the site of The Sims. It is not a version of `/`. |
| The movie on the page `/us/getcool/supersarah.html` | The page gives the movie two times: `fallen.swf` on this site, and `radio.swf` on `www.ea.com`. The Flash player (Ruffle) uses the second one, and `www.ea.com` does not have it now. The file `fallen.swf` is on this site. |
| The files `/us/will/GDC2001.zip` (47 MiB), `/us/about/bustinout/downloadables/assets/BO_Jazzplus_and_art.zip` (58 MiB) and `/us/about/bustinout/downloadables/assets/BO_cd2_all_assets.zip` (52 MiB) | They are too large for Cloudflare Pages (25 MiB for each file). They are in `media/`, and the links go to their Wayback copies. |
| Addresses that crawlers made (for example `getcool/getcool/getcool/` and addresses with `&[AQE]`) | These addresses were not pages of the site. The raw store keeps their capture index. |

<!-- gaps:start -->
## Addresses that the pages link to, but that we do not have

The `gaps` tool of the kit makes this section from the link check and the capture index. Do not edit this section. To make it again after a build, do this command: `bash kit/wsk.sh gaps thesims --write`.

| Reason | Pages | Images | Flash | Other files | Links |
| --- | ---: | ---: | ---: | ---: | ---: |
| The Internet Archive did not capture this address. | 2 | 7 | 0 | 12 | 40 |
| The Internet Archive has only redirect captures of this address. | 1 | 4 | 1 | 15 | 49 |
| The Internet Archive has only error captures (for example "not found") of this address. | 5 | 0 | 0 | 0 | 22 |
| The Internet Archive has only redirect captures and error captures of this address. | 6 | 0 | 0 | 9 | 158 |
| The captures are not real pages (maintenance, error or empty pages). | 1 | 0 | 0 | 2 | 15 |
| The capture of the page does not have this anchor. | | | | | 163 |

### The Internet Archive did not capture this address.

- `/us/about/hotdate/microsite/` (1): `(Empty Reference!)` (4 links)
- `/us/about/hotdate/microsite/images/` (1): `HousePartyDJ.exe`
- `/us/about/microsite1100/images/movies/` (9): `alien.mov`, `bed.mov`, `birth.mov`, `closetcam.mov`, `fusion.mov`, `hottub.mov`, `llama.mov`, `pizza.mov`, `poker.mov`
- `/us/downloads/` (1): `ps2chat_log7-12-02.zip` (5 links)
- `/us/news/` (2): `december2000.html`, `simsps2_fire.zip` (3 links)
- `/us/news/images/local/` (7): `april_fools.jpg`, `doubledeluxe_1.jpg` (3 links), `makinmagic_10.jpg` (3 links), `makinmagic_11.jpg` (2 links), `makinmagic_12.jpg` (2 links), `makinmagic_8.jpg` (3 links), `makinmagic_9.jpg` (3 links)

### The Internet Archive has only redirect captures of this address.

- `/us/about/bustinout/downloadables/assets/` (3): `BO_cd-cvr_cd2.jpg` (4 links), `BO_cd-tray_cd1.jpg` (4 links), `BO_cd-tray_cd2.jpg` (4 links)
- `/us/about/microsite1100/images/flash/` (1): `poolparty12a.swf`
- `/us/about/microsite1100/images/movies/` (3): `crystal.mov`, `death.mov`, `shower.mov`
- `/us/about/videos/` (7): `alan.mov` (2 links), `david.mov` (2 links), `dolores.mov`, `elwood.mov` (2 links), `maurice.mov` (2 links), `sims_teaser.mpeg` (2 links), `soon.mov`
- `/us/chat/links/` (1): `www.simstadt.de` (3 links)
- `/us/downloads/` (3): `graphics_pack_1.zip`, `housepartynews.zip` (9 links), `sims_desktop_theme.zip`
- `/us/event/` (1): `index.html`
- `/us/news/` (1): `simsps2_fire.mov` (3 links)
- `/us/news/images/local/` (1): `makinmagic_6.jpg` (3 links)

### The Internet Archive has only error captures (for example "not found") of this address.

- `/us/about/bustinout/` (1): `contest_rules.html` (8 links)
- `/us/about/bustinout/news/` (1): `console_screens02.html` (5 links)
- `/us/about/hotdate/microsite/` (1): `homeone.html`
- `/us/chat/` (1): `chat_rules.html` (3 links)
- `/us/getcool/skin/` (1): `index.html` (5 links)

### The Internet Archive has only redirect captures and error captures of this address.

- `/code/` (2): `copyright.js` (12 links), `sharednav.js` (12 links)
- `/us/about/bustinout/code/` (2): `copyright.js` (14 links), `sharednav.js` (14 links)
- `/us/about/code/` (2): `copyright.js` (18 links), `sharednav.js` (18 links)
- `/us/about/houseparty/microsite/` (1): `(Empty Reference!)` (21 links)
- `/us/chat/bbs/` (1): `messages.html` (12 links)
- `/us/chat/bbs_plain/` (1): `messages.html` (2 links)
- `/us/getcool/code/` (2): `copyright.js` (3 links), `sharednav.js` (3 links)
- `/us/getcool/comicsarchives/` (1): `poolpage1.html` (9 links)
- `/us/news/` (1): `src=` (15 links)
- `/us/news/images/local/` (1): `gba_1.gifg` (2 links)
- `/us/support/www.microsoft.com/` (1): `directx` (3 links)

### The captures are not real pages (maintenance, error or empty pages).

- `/us/about/bustinout/bbs/` (1): `index.html` (7 links)
- `/us/code/` (1): `jsmenu.js`
- `/us/downloads/` (1): `simshow.zip` (7 links)

### The capture of the page does not have this anchor.

- `/history/us-news/20040909095519.html#fansite`
- `/history/us-support/20020606232411.html#vacationfaq`
- `/history/us-support/20020628030554.html#vacationfaq`
- `/history/us-support/20020802224921.html#vacationfaq`
- `/us/getcool/gamedownload/index.html#house`
- `/us/getcool/gamedownload/index.html#skins`
- `/us/getcool/index.html#artstudio`
- `/us/getcool/index.html#desktop`
- `/us/getcool/index.html#gamedown`
- `/us/getcool/index.html#makecool`
- `/us/home/mainreg.phtml#fansite`

<!-- gaps:end -->
