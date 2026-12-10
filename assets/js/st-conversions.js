/**
 * Serendipity Technology - Site Manager conversion tracking helper
 * CANONICAL SOURCE: /srv/sites/_shared/components/st-conversions.js
 * Copy into each site as assets/js/st-conversions.js (sites are static, no shared serving).
 * Sync script: /docker/site-manager/scripts/sync-st-conversions.sh
 *
 * Auto-tracks real conversion clicks as GA4 events. Requires the site's GA4 gtag
 * snippet; if gtag is missing, events queue on dataLayer (harmless).
 *
 * Event taxonomy (the ONLY names; register these as key events in GA4):
 *   click_phone   tel: links
 *   click_email   mailto: links
 *   donate_click  links to donation platforms (Anedot, ActBlue, WinRed, Givebutter, Donorbox)
 *                 or any element with class "js-donate"
 *   book_click    links to booking/scheduling platforms (Calendly, Cal.com, Acuity, ...)
 *   generate_lead form success (call window.stTrack.lead from the form success handler)
 *
 * Per-element overrides (HTML attributes):
 *   data-track="donate_click|book_click|click_phone|click_email"  force an event name
 *   data-track="ignore"            never track this link
 *   data-track-ignore (on parent)  never track links inside
 *
 * Never put PII in params. Only link URL/text, page path and placement are sent.
 */
(function () {
  "use strict";
  if (window.stTrack) return;

  var DONATE_HOSTS = ["anedot.com", "actblue.com", "winred.com", "givebutter.com", "donorbox.org"];
  var BOOK_HOSTS = [
    "calendly.com", "cal.com", "acuityscheduling.com", "squareup.com/appointments",
    "square.site/book", "setmore.com", "youcanbook.me", "booksy.com", "simplybook.me",
    "book.serendipitytechnology.com"
  ];
  var VALID = { click_phone: 1, click_email: 1, donate_click: 1, book_click: 1 };
  var recent = {};

  function send(name, params) {
    params = params || {};
    params.transport_type = "beacon";
    if (typeof window.gtag === "function") {
      window.gtag("event", name, params);
    } else {
      window.dataLayer = window.dataLayer || [];
      (function () { window.dataLayer.push(arguments); })("event", name, params);
    }
    if (/[?&]st_debug=1/.test(location.search) && window.console) {
      console.log("[st-conversions]", name, params);
    }
  }

  // Drop identical events fired within 1.5s (double listeners, click + auxclick)
  function dedupe(key, ms) {
    var now = Date.now();
    if (recent[key] && now - recent[key] < ms) return true;
    recent[key] = now;
    return false;
  }

  function hostMatch(url, list) {
    var s = (url.hostname + url.pathname).toLowerCase();
    for (var i = 0; i < list.length; i++) {
      var h = list[i];
      if (h.indexOf("/") > -1) { if (s.indexOf(h) === 0 || s.indexOf("www." + h) === 0) return h; }
      else if (url.hostname.toLowerCase() === h || url.hostname.toLowerCase().slice(-(h.length + 1)) === "." + h) return h;
    }
    return "";
  }

  function placement(el) {
    if (el.closest("footer")) return "footer";
    if (el.closest("nav, header")) return "header";
    var sec = el.closest("section[id], [id]");
    return sec && sec.id ? sec.id : "body";
  }

  function classify(a) {
    var override = (a.getAttribute("data-track") || "").toLowerCase();
    if (override === "ignore" || a.closest("[data-track-ignore]")) return null;
    var href = a.getAttribute("href") || "";
    var info = { name: "", platform: "" };
    if (VALID[override]) info.name = override;
    else if (/^tel:/i.test(href)) info.name = "click_phone";
    else if (/^mailto:/i.test(href)) info.name = "click_email";
    else if (a.classList.contains("js-donate")) info.name = "donate_click";
    else if (/^https?:/i.test(href) || href.indexOf("//") === 0) {
      var u;
      try { u = new URL(a.href); } catch (e) { return null; }
      var d = hostMatch(u, DONATE_HOSTS);
      if (d) { info.name = "donate_click"; info.platform = d; }
      else { var b = hostMatch(u, BOOK_HOSTS); if (b) { info.name = "book_click"; info.platform = b; } }
    }
    if (!info.name) return null;
    if (!info.platform && /^https?:/i.test(href)) {
      try {
        var pu = new URL(a.href);
        info.platform = hostMatch(pu, DONATE_HOSTS) || hostMatch(pu, BOOK_HOSTS) || pu.hostname.replace(/^www\./, "");
      } catch (e2) {}
    }
    return info;
  }

  function onClick(e) {
    if (e.type === "auxclick" && e.button !== 1) return;
    var t = e.target;
    if (!t || !t.closest) return;
    var a = t.closest("a[href], [data-track]");
    if (!a) return;
    var info = classify(a);
    if (!info) return;
    var href = a.getAttribute("href") || "";
    var url = href.replace(/[?#].*$/, "");
    if (dedupe(info.name + "|" + url, 1500)) return;
    var params = {
      link_url: url.slice(0, 200),
      link_text: (a.textContent || a.getAttribute("aria-label") || "").replace(/\s+/g, " ").trim().slice(0, 80),
      link_location: placement(a),
      page_path: location.pathname
    };
    if (info.platform) params.link_platform = info.platform;
    send(info.name, params);
  }

  document.addEventListener("click", onClick, true);
  document.addEventListener("auxclick", onClick, true);

  window.stTrack = {
    event: send,
    /** Call from a form's SUCCESS handler. stTrack.lead('contactForm', 'Contact form', {...}) */
    lead: function (formId, formName, extra) {
      if (dedupe("lead|" + formId, 3000)) return;
      var p = { form_id: formId, form_name: formName, page_path: location.pathname };
      if (extra) for (var k in extra) if (Object.prototype.hasOwnProperty.call(extra, k)) p[k] = extra[k];
      send("generate_lead", p);
    }
  };
})();
