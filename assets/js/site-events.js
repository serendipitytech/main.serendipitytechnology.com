/**
 * Serendipity Technology company site: shared event layer (cta_click, article_read, lead helper).
 *
 * EXTENDS the live tracker, adds no new one. Loaded (deferred) by partials/site-analytics.php, which
 * has already loaded st-consent.js, GA4 and (consent-gated) the Meta Pixel. This file only CALLS
 * gtag()/fbq(); it never loads a tag. When the visitor opted out / sends GPC, fbq is a no-op stub
 * and GA4 is in Consent Mode "denied", so nothing here can bypass consent.
 *
 * Event vocabulary follows st-conversions.js (click_phone, click_email, book_click, generate_lead);
 * those come from st-conversions.js. This file adds only: cta_click, article_read.
 * NOT loaded on the Upfront funnel pages (/services/upfront, /book/upfront-demo).
 * No PII in any parameter (link text, paths and slugs only).
 */
(function () {
  "use strict";
  var cfg = window.__stCfg || {};
  var recent = {};

  function ga(name, params) { try { window.gtag("event", name, params || {}); } catch (e) {} }
  function fb(kind, name, params, opts) {
    try {
      if (typeof window.fbq !== "function") { return; }
      if (opts) { window.fbq(kind, name, params || {}, opts); } else { window.fbq(kind, name, params || {}); }
    } catch (e) {}
  }
  function uuid() {
    if (window.crypto && window.crypto.randomUUID) { return window.crypto.randomUUID(); }
    return "xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx".replace(/[xy]/g, function (c) {
      var r = Math.random() * 16 | 0; return (c === "x" ? r : (r & 3 | 8)).toString(16);
    });
  }
  function dedupe(key, ms) {
    var now = Date.now();
    if (recent[key] && now - recent[key] < ms) { return true; }
    recent[key] = now;
    return false;
  }
  function ss(method, key, val) {
    try { return method === "set" ? window.sessionStorage.setItem(key, val) : window.sessionStorage.getItem(key); } catch (e) { return null; }
  }

  // ---- source_page: last pillar / article / product / case-study path, session-only, path only ----
  var SOURCE_GROUPS = { pillar: 1, article: 1, product: 1, case_study: 1 };
  var path = location.pathname + (cfg.group === "case_study" ? location.search.replace(/[^?&=a-z0-9\-]/gi, "") : "");
  if (SOURCE_GROUPS[cfg.group]) { ss("set", "st_source_page", path); }

  // ---- generate_lead helper (used by every form success handler on the site) ----------------------
  // Routes through st-conversions' stTrack.lead (so the event name and dedupe match the portfolio),
  // mirrors to Meta Lead with a shared eventID. Meta call is a no-op stub when consent is denied.
  window.siteTrackLead = function (p) {
    p = p || {};
    var id = uuid();
    var extra = {
      event_id: id,
      form_location: p.form_location || "unknown",
      lead_type: p.lead_type || "general_inquiry",
      source_page: ss("get", "st_source_page") || location.pathname
    };
    for (var k in p) { if (Object.prototype.hasOwnProperty.call(p, k) && !(k in extra)) { extra[k] = p[k]; } }
    if (window.stTrack && window.stTrack.lead) {
      window.stTrack.lead(extra.form_location, extra.form_location, extra);
    } else {
      if (dedupe("lead|" + extra.form_location, 3000)) { return; }
      ga("generate_lead", extra);
    }
    fb("track", "Lead", {}, { eventID: id });
  };

  // ---- cta_click ---------------------------------------------------------------------------------
  // Mark CTAs with data-cta="<location>" (hero, mid, footer, header, sidebar, faq, ...). Internal links
  // to /book and /get-started that carry no data-cta still count, located by region (fallback).
  var CTA_FALLBACK = /^\/(book|get-started)(\/|$)/;
  function region(el) {
    if (el.closest("footer")) { return "footer"; }
    if (el.closest("nav, #scrollNav, .scroll-mobile-menu")) { return "header"; }
    if (el.closest("[data-faq], .faq")) { return "faq"; }
    return "body";
  }
  document.addEventListener("click", function (e) {
    var t = e.target;
    if (!t || !t.closest) { return; }
    var el = t.closest("[data-cta]");
    var a = t.closest("a[href]");
    var loc;
    if (el) { loc = el.getAttribute("data-cta"); a = el.matches("a[href]") ? el : (el.querySelector("a[href]") || a); }
    else if (a) {
      var h = a.getAttribute("href") || "";
      var p0 = h.replace(/^https?:\/\/(www\.)?serendipitytechnology\.com/i, "").replace(/[?#].*$/, "");
      if (!CTA_FALLBACK.test(p0)) { return; }
      loc = region(a);
    } else { return; }
    var dest = "";
    if (a) {
      try { dest = new URL(a.getAttribute("href"), location.href).pathname; } catch (err) { dest = ""; }
    } else if (el) { dest = el.getAttribute("data-cta-dest") || ""; }
    if (dedupe("cta|" + loc + "|" + dest, 1000)) { return; }
    var base = el || a;
    var text = (base.getAttribute("aria-label") || base.textContent || "").replace(/\s+/g, " ").trim().slice(0, 60);
    var params = {
      cta_location: loc,
      cta_destination: dest,
      cta_text: text,
      pillar: cfg.pillar || "none",
      content_group: cfg.group || "company"
    };
    ga("cta_click", params);
    fb("trackCustom", "CTAClick", params);
  }, true);

  // ---- article_read: scroll >= 75% AND >= 45s visible time, once per page view ---------------------
  if (cfg.group === "article" || cfg.group === "pillar") {
    var visibleMs = 0, last = null, scrolled = false, fired = false;
    function tick() {
      var now = Date.now();
      if (last !== null && !document.hidden) { visibleMs += now - last; }
      last = document.hidden ? null : now;
    }
    function check() {
      if (fired) { return; }
      tick();
      var doc = document.documentElement;
      var max = (doc.scrollHeight || 0) - window.innerHeight;
      var pct = max > 0 ? (window.scrollY || window.pageYOffset || 0) / max : 1;
      if (pct >= 0.75) { scrolled = true; }
      if (scrolled && visibleMs >= 45000) {
        fired = true;
        ga("article_read", {
          article_slug: cfg.article || location.pathname.replace(/^\/|\/$/g, "") || "home",
          pillar: cfg.pillar || "none"
        });
      }
    }
    last = document.hidden ? null : Date.now();
    document.addEventListener("visibilitychange", function () { tick(); last = document.hidden ? null : Date.now(); });
    window.addEventListener("scroll", check, { passive: true });
    window.setInterval(check, 5000);
  }
})();
