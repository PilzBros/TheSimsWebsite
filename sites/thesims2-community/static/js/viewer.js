// Load the JSON data of the community viewer and make the page.
// The data files are in /data/. The pages only load the files that they need.
(function () {
  function get(path) {
    return fetch(path).then(function (r) {
      if (!r.ok) throw new Error(path + ": " + r.status);
      return r.json();
    });
  }
  function esc(s) {
    return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", "\"": "&quot;", "'": "&#39;" }[c];
    });
  }
  function el(id) { return document.getElementById(id); }
  function show(id, html) { if (el(id)) el(id).innerHTML = html; }

  var page = document.body.getAttribute("data-page");
  if (page === "home") {
    Promise.all([get("/data/bbs/forums.json"), get("/data/exchange/items.json"), get("/data/mysimpage/index.json")])
      .then(function (d) {
        var f = d[0].forums.map(function (x) {
          return "<li>" + esc(x.name) + (x.threads != null ? " <span class=note>(" + x.threads.toLocaleString() + " threads)</span>" : "") + "</li>";
        }).join("");
        show("forums", "<ul>" + f + "</ul>");
        var it = d[1].items.map(function (x) {
          return "<li><a href=\"/exchange/item/?id=" + esc(x.id) + "\">" + esc(x.title) + "</a></li>";
        }).join("");
        show("items", "<ul>" + it + "</ul>");
        show("profiles", "<ul>" + d[2].profiles.map(function (p) {
          return "<li><a href=\"/mysimpage/profile/?id=" + esc(p) + "\">User " + esc(p) + "</a></li>";
        }).join("") + "</ul>");
      }).catch(function (e) { show("err", esc(e.message)); });
  } else if (page === "threads") {
    get("/data/bbs/thread-list.json").then(function (d) {
      show("threads", "<ul>" + d.threads.map(function (t) {
        return "<li><a href=\"/bbs/thread/?id=" + esc(t.id) + "\">" + esc(t.title) + "</a></li>";
      }).join("") + "</ul>");
    }).catch(function (e) { show("err", esc(e.message)); });
  } else if (page === "thread") {
    var id = new URLSearchParams(location.search).get("id");
    if (!id) { show("err", "No thread id."); return; }
    get("/data/bbs/threads/" + encodeURIComponent(id) + ".json").then(function (t) {
      document.title = t.title + " | The Sims 2 Community Archive";
      show("title", esc(t.title));
      show("meta", t.views != null ? esc(t.views.toLocaleString()) + " views &middot; " + t.posts.length + " posts" : "");
      show("posts", t.posts.map(function (p) {
        return "<div class=post id=\"p-" + esc(p.id) + "\"><div class=post-head>" +
          "<span class=post-author>" + esc(p.author || "Unknown") + "</span> " +
          "<span class=post-date>" + esc(p.date) + "</span></div>" +
          "<div class=post-body>" + p.html + "</div></div>";
      }).join(""));
      show("source", "<a href=\"" + esc(t.originalUrl) + "\">Internet Archive copy</a>");
    }).catch(function (e) { show("err", esc(e.message)); });
  } else if (page === "exchange") {
    get("/data/exchange/items.json").then(function (d) {
      show("items", d.items.map(function (x) {
        return "<div class=post><b><a href=\"/exchange/item/?id=" + esc(x.id) + "\">" + esc(x.title) + "</a></b>" +
          (x.creator ? " <span class=note>by " + esc(x.creator.name) + "</span>" : "") + "</div>";
      }).join(""));
    }).catch(function (e) { show("err", esc(e.message)); });
  } else if (page === "item") {
    var id = new URLSearchParams(location.search).get("id");
    get("/data/exchange/items.json").then(function (d) {
      var x = d.items.filter(function (i) { return i.id === id; })[0];
      if (!x) { show("err", "The item was not found."); return; }
      document.title = x.title + " | The Sims 2 Community Archive";
      show("title", esc(x.title));
      show("meta", x.creator ? "Created by " + esc(x.creator.name) : "");
      show("fields", Object.keys(x.fields).map(function (k) {
        return "<div class=profile-field><b>" + esc(k) + ":</b> " + esc(x.fields[k]) + "</div>";
      }).join(""));
      show("desc", x.descriptionHtml || "");
      show("source", "<a href=\"" + esc(x.originalUrl) + "\">Internet Archive copy</a>");
    }).catch(function (e) { show("err", esc(e.message)); });
  } else if (page === "profile") {
    var id = new URLSearchParams(location.search).get("id");
    get("/data/mysimpage/" + encodeURIComponent(id) + ".json").then(function (p) {
      show("fields", Object.keys(p.fields).map(function (k) {
        return "<div class=profile-field><b>" + esc(k) + ":</b> " + esc(p.fields[k]) + "</div>";
      }).join(""));
      show("source", "<a href=\"" + esc(p.originalUrl) + "\">Internet Archive copy</a>");
    }).catch(function (e) { show("err", esc(e.message)); });
  }
})();
