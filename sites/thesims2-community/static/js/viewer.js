// The Sims 2 Community Archive: make the pages from the JSON files in /data/.
// Each page loads only the files that it needs.
(function () {
  "use strict";
  var SITE = "The Sims 2 Community Archive";
  var TYPES = [["sim", "Sims"], ["lot", "Lots"], ["story", "Stories"], ["object", "Objects"], ["pet", "Pets"]];
  var TYPE_NAME = { sim: "Sim", lot: "Lot", story: "Story", object: "Object", pet: "Pet" };
  var cache = {};

  function get(path) {
    if (!cache[path]) {
      cache[path] = fetch(path).then(function (r) {
        if (!r.ok) throw new Error(r.status === 404 ? "The archive does not have this data." : path + ": HTTP " + r.status);
        return r.json();
      });
    }
    return cache[path];
  }
  function esc(s) {
    return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", "\"": "&quot;", "'": "&#39;" }[c];
    });
  }
  function num(n) { return n == null ? "" : Number(n).toLocaleString("en-US"); }
  function el(id) { return document.getElementById(id); }
  function app(html) { el("app").innerHTML = html; }
  function fail(e) { noindex(); app("<p class=\"err\">" + esc(e.message || e) + "</p>"); }
  function title(t) {
    document.title = t + " | " + SITE;
    var h = el("pod-title"); if (h) h.textContent = t;
    setMeta("property", "og:title", document.title);
    setMeta("name", "twitter:title", document.title);
  }
  // SEO tags of the pages that show different data for each "?id=". The build
  // gives these pages no canonical address (see [seo] dynamic in site.toml).
  function setMeta(attr, key, value) {
    var m = document.head.querySelector("meta[" + attr + "=\"" + key + "\"]");
    if (!m) { m = document.createElement("meta"); m.setAttribute(attr, key); document.head.appendChild(m); }
    m.setAttribute("content", value);
  }
  function plain(html, max) {
    var t = new DOMParser().parseFromString("<body>" + (html || "") + "</body>", "text/html").body.textContent || "";
    t = t.replace(/\s+/g, " ").trim();
    return t.length > max ? t.slice(0, max - 3).replace(/\s+\S*$/, "") + "..." : t;
  }
  function seo(query, description) {
    var url = location.origin + location.pathname + (query ? "?" + query : "");
    var c = document.head.querySelector("link[rel=canonical]");
    if (!c) { c = document.createElement("link"); c.setAttribute("rel", "canonical"); document.head.appendChild(c); }
    c.setAttribute("href", url);
    setMeta("property", "og:url", url);
    if (description) {
      setMeta("name", "description", description);
      setMeta("property", "og:description", description);
      setMeta("name", "twitter:description", description);
    }
  }
  function noindex() { setMeta("name", "robots", "noindex, follow"); }
  function crumb(parts) {
    var c = el("crumb");
    if (c) c.innerHTML = parts.map(function (p) { return p[1] ? "<a href=\"" + esc(p[1]) + "\">" + esc(p[0]) + "</a>" : esc(p[0]); }).join(" &gt; ");
  }
  var params = new URLSearchParams(location.search);
  function param(k, d) { var v = params.get(k); return v == null || v === "" ? d : v; }
  function link(changes) {
    var p = new URLSearchParams(location.search);
    Object.keys(changes).forEach(function (k) {
      if (changes[k] == null || changes[k] === "") p.delete(k); else p.set(k, changes[k]);
    });
    var s = p.toString();
    return location.pathname + (s ? "?" + s : "");
  }
  function pager(total, page, per) {
    var pages = Math.max(1, Math.ceil(total / per));
    if (pages === 1) return "";
    var out = [], from = Math.max(1, page - 4), to = Math.min(pages, page + 4);
    if (page > 1) out.push("<a href=\"" + esc(link({ p: page - 1 })) + "\">&lt;&lt; Previous</a>");
    if (from > 1) out.push("<a href=\"" + esc(link({ p: 1 })) + "\">1</a>" + (from > 2 ? " ..." : ""));
    for (var i = from; i <= to; i++) {
      out.push(i === page ? "<b>" + i + "</b>" : "<a href=\"" + esc(link({ p: i })) + "\">" + i + "</a>");
    }
    if (to < pages) out.push((to < pages - 1 ? "... " : "") + "<a href=\"" + esc(link({ p: pages })) + "\">" + pages + "</a>");
    if (page < pages) out.push("<a href=\"" + esc(link({ p: page + 1 })) + "\">Next &gt;&gt;</a>");
    return "<div class=\"pager\">Page " + page + " of " + pages + ": " + out.join(" | ") + "</div>";
  }
  function pageNo() { var p = parseInt(param("p", "1"), 10); return p > 0 ? p : 1; }
  function searchBox(placeholder, extra) {
    return "<form class=\"search\" method=\"get\" action=\"" + esc(location.pathname) + "\">" + (extra || "") +
      "<input type=\"search\" name=\"q\" value=\"" + esc(param("q", "")) + "\" placeholder=\"" + esc(placeholder) + "\"> " +
      "<input type=\"submit\" value=\"Search\"></form>";
  }
  function day(iso) { return iso ? iso.replace("T", " ") : ""; }
  function userLink(id, name) {
    if (!name) return "<i>unknown</i>";
    return id ? "<a href=\"/mysimpage/page/?id=" + esc(id) + "\">" + esc(name) + "</a>" : esc(name);
  }
  function source(url, ts) {
    return "<p class=\"source\">Recovered from the Internet Archive capture of " + esc(fmtTs(ts)) +
      ". <a href=\"" + esc(url) + "\" rel=\"nofollow noopener\" target=\"_blank\">See the capture</a></p>";
  }
  function fmtTs(ts) {
    ts = String(ts || "");
    return ts.length >= 8 ? ts.slice(0, 4) + "-" + ts.slice(4, 6) + "-" + ts.slice(6, 8) : ts;
  }
  function rows(fields, list) {
    return list.map(function (r) { var o = {}; fields.forEach(function (f, i) { o[f] = r[i]; }); return o; });
  }
  function match(q) {
    var words = q.toLowerCase().split(/\s+/).filter(Boolean);
    return function () {
      var hay = Array.prototype.join.call(arguments, " ").toLowerCase();
      return words.every(function (w) { return hay.indexOf(w) >= 0; });
    };
  }
  function threadBucket(id) { return "/data/bbs/t/" + id.slice(0, 3) + ".json"; }
  function itemBucket(id) { var p = id.split("-"); return "/data/exchange/i/" + p[0] + "-" + (parseInt(p[1], 10) % 64) + ".json"; }
  function userBucket(id) { return "/data/users/" + (parseInt(id, 10) % 256) + ".json"; }
  function thumb(src, cls) {
    return src ? "<img class=\"" + (cls || "thumb") + "\" src=\"" + esc(src) + "\" alt=\"\" loading=\"lazy\">"
      : "<span class=\"" + (cls || "thumb") + " nothumb\">No image</span>";
  }

  // ---------------------------------------------------------------- home
  function home() {
    Promise.all([get("/data/stats.json"), get("/data/bbs/forums.json")]).then(function (d) {
      var s = d[0];
      var h = "<p>This archive has the community parts of TheSims2.com: the message boards (BBS), The Exchange and MySimPage. " +
        "All text and images come from captures of the Internet Archive.</p>";
      h += "<h2><a href=\"/bbs/\">The Sims 2 Forum (BBS)</a></h2><p>" + num(s.threads) + " threads with " + num(s.posts) +
        " posts in " + num(s.forums) + " forums.</p>" + forumTable(d[1].forums.slice().sort(function (a, b) { return b.threads - a.threads; }).slice(0, 8));
      h += "<p><a href=\"/bbs/\">See all forums</a></p>";
      h += "<h2><a href=\"/exchange/\">The Exchange</a></h2><ul class=\"types\">" + TYPES.map(function (t) {
        return "<li><a href=\"/exchange/?type=" + t[0] + "\">" + t[1] + "</a> (" + num(s.items[t[0]] || 0) + ")</li>";
      }).join("") + "</ul>";
      h += "<h2><a href=\"/mysimpage/\">MySimPage</a></h2><p>" + num(s.users) + " players. " + num(s.userPages) +
        " of them have a recovered profile or MySimPage.</p>" + "<form class=\"search\" method=\"get\" action=\"/mysimpage/\"><input type=\"search\" name=\"q\" placeholder=\"Player name\"> <input type=\"submit\" value=\"Find\"></form>";
      app(h);
    }).catch(fail);
  }

  // ---------------------------------------------------------------- BBS
  function forumTable(list) {
    return "<table class=\"list\"><tr><th>Forum</th><th>Threads</th><th>Posts</th><th>Last post</th></tr>" +
      list.map(function (f) {
        return "<tr><td><a href=\"/bbs/forum/?id=" + esc(f.id) + "\">" + esc(f.name) + "</a></td><td class=\"n\">" +
          num(f.threads) + "</td><td class=\"n\">" + num(f.posts) + "</td><td>" + esc(day(f.last)) + "</td></tr>";
      }).join("") + "</table>";
  }
  function threadTable(list, forumNames) {
    return "<table class=\"list\"><tr><th>Thread</th>" + (forumNames ? "<th>Forum</th>" : "") +
      "<th>Started by</th><th>Replies</th><th>Views</th><th>Last post</th></tr>" +
      list.map(function (t) {
        return "<tr><td><a href=\"/bbs/thread/?id=" + esc(t.id) + "\">" + esc(t.title) + "</a></td>" +
          (forumNames ? "<td>" + esc(forumNames[t.forum] || "") + "</td>" : "") +
          "<td>" + userLink(t.authorId, t.author) + "</td><td class=\"n\">" + num(t.replies) + "</td><td class=\"n\">" +
          num(t.views) + "</td><td>" + esc(day(t.last)) + "</td></tr>";
      }).join("") + "</table>";
  }
  function forums() {
    title("The Sims 2 Forum (BBS)");
    crumb([["Community Archive", "/"], ["BBS", null]]);
    get("/data/bbs/forums.json").then(function (d) {
      var q = param("q", "");
      var h = searchBox("Search thread titles in all forums");
      if (q) return searchThreads(d.forums, q, h);
      var groups = {}, order = [];
      d.forums.forEach(function (f) {
        var c = f.category || "Other forums";
        if (!groups[c]) { groups[c] = []; order.push(c); }
        groups[c].push(f);
      });
      order.sort(function (a, b) { return a === "Other forums" ? 1 : b === "Other forums" ? -1 : 0; });
      order.forEach(function (c) { h += "<h2>" + esc(c) + "</h2>" + forumTable(groups[c]); });
      app(h);
    }).catch(fail);
  }
  function searchThreads(flist, q, h) {
    app(h + "<p class=\"note\">Searching " + flist.length + " forums...</p>");
    var names = {};
    flist.forEach(function (f) { names[f.id] = f.name; });
    return Promise.all(flist.map(function (f) { return get("/data/bbs/forum/" + f.id + ".json"); })).then(function (all) {
      var m = match(q), hits = [];
      all.forEach(function (fd) {
        rows(fd.fields, fd.threads).forEach(function (t) {
          if (m(t.title, t.author)) { t.forum = fd.id; hits.push(t); }
        });
      });
      hits.sort(function (a, b) { return (b.last || "").localeCompare(a.last || ""); });
      var per = 50, page = pageNo();
      app(h + "<p>" + num(hits.length) + " threads match \"" + esc(q) + "\".</p>" + pager(hits.length, page, per) +
        threadTable(hits.slice((page - 1) * per, page * per), names) + pager(hits.length, page, per));
    });
  }
  function forum() {
    var id = param("id", "");
    get("/data/bbs/forum/" + encodeURIComponent(id) + ".json").then(function (d) {
      title(d.name);
      seo("id=" + encodeURIComponent(id) + (pageNo() > 1 ? "&p=" + pageNo() : ""),
        d.name + ": " + num(d.threads.length) + " threads of The Sims 2 forum (BBS) of TheSims2.com, recovered from the Internet Archive.");
      crumb([["Community Archive", "/"], ["BBS", "/bbs/"], [d.name, null]]);
      var list = rows(d.fields, d.threads), q = param("q", "");
      if (q) { var m = match(q); list = list.filter(function (t) { return m(t.title, t.author); }); }
      var per = 50, page = pageNo();
      app(searchBox("Search thread titles in this forum", "<input type=\"hidden\" name=\"id\" value=\"" + esc(id) + "\">") +
        "<p>" + num(list.length) + " threads" + (q ? " match \"" + esc(q) + "\"" : " are in the archive") + ".</p>" +
        pager(list.length, page, per) + threadTable(list.slice((page - 1) * per, page * per)) + pager(list.length, page, per));
    }).catch(fail);
  }
  function thread() {
    var id = param("id", "");
    if (!/^[0-9a-f]{32}$/.test(id)) { fail("This thread address is not correct."); return; }
    Promise.all([get(threadBucket(id)), get("/data/bbs/forums.json")]).then(function (d) {
      var t = d[0][id];
      if (!t) throw new Error("The archive does not have this thread.");
      var f = d[1].forums.filter(function (x) { return x.id === t.dir; })[0];
      title(t.title);
      var pg = pageNo(), first = t.posts[(pg - 1) * 50] || t.posts[0];
      seo("id=" + id + (pg > 1 ? "&p=" + pg : ""),
        plain((first[0] ? first[0] + ": " : "") + first[4], 155) || (t.title + ": a thread of The Sims 2 forum (BBS)."));
      crumb([["Community Archive", "/"], ["BBS", "/bbs/"], [f ? f.name : "Forum", f ? "/bbs/forum/?id=" + f.id : null], [t.title, null]]);
      var per = 50, page = pageNo(), posts = t.posts;
      var h = "<p class=\"ea-meta\">" + num(posts.length) + " posts" + (t.views != null ? " &middot; Read " + num(t.views) + " times" : "") + "</p>";
      h += pager(posts.length, page, per);
      h += posts.slice((page - 1) * per, page * per).map(function (p, i) {
        return "<div class=\"post\" id=\"p" + ((page - 1) * per + i + 1) + "\"><div class=\"post-head\">" +
          "<span class=\"post-author\">" + userLink(p[1], p[0]) + "</span> <span class=\"post-date\">" + esc(p[2]) + "</span>" +
          (p[3] ? "<div class=\"post-subject\">" + esc(p[3]) + "</div>" : "") + "</div>" +
          "<div class=\"post-body\">" + (p[4] || "<i>(no text)</i>") + "</div></div>";
      }).join("");
      h += pager(posts.length, page, per) + source(t.src, t.ts);
      app(h);
    }).catch(fail);
  }

  // ---------------------------------------------------------------- Exchange
  function exchange() {
    var type = param("type", "sim");
    if (!TYPE_NAME[type]) type = "sim";
    var tname = TYPES.filter(function (t) { return t[0] === type; })[0][1];
    title("The Exchange: " + tname);
    crumb([["Community Archive", "/"], ["The Exchange", "/exchange/"], [tname, null]]);
    Promise.all([get("/data/exchange/" + type + ".json"), get("/data/stats.json")]).then(function (d) {
      var list = rows(d[0].fields, d[0].items), q = param("q", ""), sort = param("sort", "image");
      if (q) { var m = match(q); list = list.filter(function (x) { return m(x.title, x.creator); }); }
      var sorters = {
        "new": null,
        rating: function (a, b) { return (b.rating || 0) - (a.rating || 0); },
        downloads: function (a, b) { return (b.downloads || 0) - (a.downloads || 0); },
        title: function (a, b) { return a.title.localeCompare(b.title); },
        image: function (a, b) { return (b.thumb ? 1 : 0) - (a.thumb ? 1 : 0); }
      };
      if (sorters[sort]) list = list.slice().sort(sorters[sort]);
      var tabs = "<div class=\"tabs\">" + TYPES.map(function (t) {
        return t[0] === type ? "<b>" + t[1] + " (" + num(d[1].items[t[0]] || 0) + ")</b>"
          : "<a href=\"/exchange/?type=" + t[0] + "\">" + t[1] + " (" + num(d[1].items[t[0]] || 0) + ")</a>";
      }).join(" | ") + "</div>";
      var sortSel = "<select name=\"sort\">" + [["new", "Newest first"], ["rating", "Best rating"], ["downloads", "Most downloads"], ["title", "Title"], ["image", "With an image first"]].map(function (s) {
        return "<option value=\"" + s[0] + "\"" + (s[0] === sort ? " selected" : "") + ">" + s[1] + "</option>";
      }).join("") + "</select> ";
      var per = 24, page = pageNo();
      var grid = "<div class=\"grid\">" + list.slice((page - 1) * per, page * per).map(function (x) {
        return "<div class=\"cell\"><a href=\"/exchange/item/?id=" + esc(x.id) + "\">" + thumb(x.thumb) + "<br>" + esc(x.title) + "</a>" +
          "<div class=\"note\">by " + userLink(x.creatorId, x.creator) + (x.rating ? "<br>Rating " + esc(x.rating) : "") +
          (x.downloads != null ? " &middot; " + num(x.downloads) + " downloads" : "") + "</div></div>";
      }).join("") + "</div>";
      app(tabs + searchBox("Title or creator", "<input type=\"hidden\" name=\"type\" value=\"" + esc(type) + "\">" + sortSel) +
        "<p>" + num(list.length) + " " + tname.toLowerCase() + (q ? " match \"" + esc(q) + "\"" : " are in the archive") + ".</p>" +
        pager(list.length, page, per) + grid + pager(list.length, page, per));
    }).catch(fail);
  }
  function item() {
    var id = param("id", "");
    if (!/^(sim|lot|story|object|pet)-\d+$/.test(id)) { fail("This item address is not correct."); return; }
    get(itemBucket(id)).then(function (d) {
      var x = d[id];
      if (!x) throw new Error("The archive does not have this item.");
      var tname = TYPES.filter(function (t) { return t[0] === x.type; })[0][1];
      title(x.title);
      seo("id=" + id, plain(x.desc, 155) || (TYPE_NAME[x.type] + (x.creator ? " by " + x.creator[1] : "") +
        " from The Exchange of TheSims2.com, recovered from the Internet Archive."));
      crumb([["Community Archive", "/"], ["The Exchange", "/exchange/"], [tname, "/exchange/?type=" + x.type], [x.title, null]]);
      var imgs = x.images || [];
      var h = "<div class=\"item\">" + (imgs.length ? "<a href=\"" + esc(imgs[0]) + "\">" + thumb(imgs[0], "item-shot") + "</a>" : thumb(null, "item-shot"));
      h += "<div class=\"profile-field\"><b>Type:</b> " + esc(TYPE_NAME[x.type]) + "</div>";
      if (x.creator) h += "<div class=\"profile-field\"><b>Created by:</b> " + userLink(x.creator[0], x.creator[1]) + "</div>";
      if (x.date) h += "<div class=\"profile-field\"><b>Date:</b> " + esc(x.date) + "</div>";
      if (x.rating) h += "<div class=\"profile-field\"><b>Rating:</b> " + esc(x.rating) + " of 5</div>";
      if (x.downloads != null) h += "<div class=\"profile-field\"><b>Number of downloads:</b> " + num(x.downloads) + "</div>";
      if (x.flags) h += "<div class=\"profile-field\"><b>Notes:</b> " + esc(x.flags.join(", ")) + "</div>";
      (x.fields || []).forEach(function (f) {
        if (!/^(Date Uploaded|Number of Downloads|Created By)$/i.test(f[0])) h += "<div class=\"profile-field\"><b>" + esc(f[0]) + ":</b> " + esc(f[1]) + "</div>";
      });
      if (x.games) h += "<div class=\"profile-field\"><b>Required games:</b> " + esc(x.games.join(", ")) + "</div>";
      h += "<div style=\"clear:both\"></div></div>";
      if (x.desc) h += "<h2>Description</h2><div class=\"post-body\">" + x.desc + "</div>";
      if (x.frames && x.frames.length) {
        h += "<h2>Story (" + x.frames.length + " pages)</h2>" + x.frames.map(function (f, i) {
          return "<div class=\"frame\"><div class=\"note\">Page " + (i + 1) + "</div>" + (f[0] ? "<img src=\"" + esc(f[0]) + "\" alt=\"\" loading=\"lazy\">" : "<p class=\"note\">The archive does not have this picture.</p>") +
            "<div class=\"post-body\">" + f[1] + "</div></div>";
        }).join("");
      }
      if (imgs.length > 1) h += "<h2>Pictures</h2><div class=\"grid\">" + imgs.map(function (s) {
        return "<div class=\"cell\"><a href=\"" + esc(s) + "\">" + thumb(s) + "</a></div>";
      }).join("") + "</div>";
      h += "<p class=\"note\">The download files of The Exchange are not in the Internet Archive, so this archive cannot supply them.</p>";
      h += source(x.src, x.ts);
      app(h);
    }).catch(fail);
  }

  // ---------------------------------------------------------------- MySimPage
  function users() {
    title("MySimPage");
    crumb([["Community Archive", "/"], ["MySimPage", null]]);
    get("/data/users/index.json").then(function (d) {
      var list = rows(d.fields, d.users).filter(function (u) { return u.name; }), q = param("q", "");
      var only = param("pages", "") === "1";
      if (q) { var m = match(q); list = list.filter(function (u) { return m(u.name); }); }
      if (only) list = list.filter(function (u) { return u.hasPage; });
      var per = 100, page = pageNo();
      app(searchBox("Player name", "<label><input type=\"checkbox\" name=\"pages\" value=\"1\"" + (only ? " checked" : "") + "> Only players with a profile or MySimPage</label> ") +
        "<p>" + num(list.length) + " players" + (q ? " match \"" + esc(q) + "\"" : "") + ".</p>" + pager(list.length, page, per) +
        "<ul class=\"users\">" + list.slice((page - 1) * per, page * per).map(function (u) {
          return "<li>" + userLink(u.id, u.name) + (u.hasPage ? " <span class=\"note\">(profile)</span>" : "") + "</li>";
        }).join("") + "</ul>" + pager(list.length, page, per));
    }).catch(fail);
  }
  function user() {
    var id = param("id", "");
    if (!/^\d+$/.test(id)) { fail("This player address is not correct."); return; }
    get(userBucket(id)).then(function (d) {
      var u = d[id];
      if (!u) throw new Error("The archive does not have data for this player.");
      var name = u.name || "Player " + id;
      title(name + "'s MySimPage");
      seo("id=" + id, name + ": forum profile, MySimPage, Exchange uploads and forum threads from TheSims2.com, recovered from the Internet Archive.");
      crumb([["Community Archive", "/"], ["MySimPage", "/mysimpage/"], [name, null]]);
      var h = "";
      if (u.bbs) {
        var b = u.bbs;
        h += "<h2>Forum profile</h2>";
        [["Member since", b.memberSince], ["Last login", b.lastLogin], ["Total posts", b.posts], ["Rank", b.rank], ["Quote", b.quote]].forEach(function (f) {
          if (f[1]) h += "<div class=\"profile-field\"><b>" + esc(f[0]) + ":</b> " + esc(f[1]) + "</div>";
        });
        h += source(b.src, b.ts);
      }
      if (u.mysimpage) {
        var mp = u.mysimpage;
        h += "<h2>MySimPage</h2>";
        (mp.fields || []).forEach(function (f) { h += "<div class=\"profile-field\"><b>" + esc(f[0]) + ":</b> " + esc(f[1]) + "</div>"; });
        (mp.pods || []).forEach(function (p) {
          h += "<div class=\"post\"><div class=\"post-head\"><span class=\"post-author\">" + esc(p[0].replace(/^./, function (c) { return c.toUpperCase(); })) + "</span></div><div class=\"post-body\">" + p[1] + "</div></div>";
        });
        h += source(mp.src, mp.ts);
      }
      if (u.uploads && u.uploads.length) {
        h += "<h2>Exchange uploads (" + num(u.uploads.length) + ")</h2><ul>" + u.uploads.map(function (x) {
          return "<li>" + esc(TYPE_NAME[x[0].split("-")[0]]) + ": <a href=\"/exchange/item/?id=" + esc(x[0]) + "\">" + esc(x[1]) + "</a></li>";
        }).join("") + "</ul>";
      }
      if (u.threads && u.threads.length) {
        h += "<h2>Forum threads started (" + num(u.threads.length) + ")</h2><ul>" + u.threads.map(function (t) {
          return "<li><a href=\"/bbs/thread/?id=" + esc(t[0]) + "\">" + esc(t[1]) + "</a> <span class=\"note\">" + esc(t[2]) + "</span></li>";
        }).join("") + "</ul>";
      }
      if (u.blog && u.blog.length) {
        h += "<h2>Blog</h2>" + u.blog.map(function (e) {
          return "<div class=\"post\"><div class=\"post-head\"><span class=\"post-date\">" + esc(e[0]) + "</span></div><div class=\"post-body\">" + e[1] + "</div></div>";
        }).join("");
      }
      if (u.guestbook && u.guestbook.length) {
        h += "<h2>Guestbook</h2>" + u.guestbook.map(function (e) {
          return "<div class=\"post\"><div class=\"post-head\"><span class=\"post-author\">" + esc(e[1]) + "</span> <span class=\"post-date\">" + esc(e[0]) +
            (e[3] ? " by " + userLink(e[3][0], e[3][1]) : "") + "</span></div><div class=\"post-body\">" + e[2] + "</div></div>";
        }).join("");
      }
      app(h || "<p>The archive has only the name of this player.</p>");
    }).catch(fail);
  }

  var pages = { home: home, forums: forums, forum: forum, thread: thread, exchange: exchange, item: item, users: users, user: user };
  var page = document.body.getAttribute("data-page");
  if (pages[page] && el("app")) pages[page]();
})();
