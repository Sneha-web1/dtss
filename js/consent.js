/* ============================================================
 * DTSS - Consent-gated analytics / marketing tag loader
 * ------------------------------------------------------------
 * DPDP Act, 2023 s.6 requires consent to be free, specific,
 * informed and given BEFORE personal data processing starts.
 * Nothing in this file runs unless/until the visitor has
 * clicked "Accept" on the cookie banner (or had already done
 * so on an earlier visit, remembered in localStorage).
 *
 * This file must be loaded as early as possible in <head>,
 * before any analytics/marketing script tag, and it must be
 * the ONLY place those scripts are injected from.
 * ============================================================ */
(function (window, document) {
  "use strict";

  var STORAGE_KEY = "dtssConsent";   // 'accepted' | 'rejected'
  var LEGACY_KEY  = "cookieConsent"; // old key, kept in sync for continuity
  var PREFERENCES_KEY = "dtssCookiePreferences";

  function getConsent() {
    try {
      return localStorage.getItem(STORAGE_KEY) || localStorage.getItem(LEGACY_KEY);
    } catch (e) {
      return null;
    }
  }

  function setConsent(value) {
    try {
      localStorage.setItem(STORAGE_KEY, value);
      localStorage.setItem(LEGACY_KEY, value);
    } catch (e) { /* ignore (private browsing etc.) */ }
  }

  function getPreferences() {
    var consent = getConsent();
    if (consent === "accepted") {
      return { analytics: true, linkedin: true, zendesk: true };
    }

    if (consent !== "customized") {
      return { analytics: false, linkedin: false, zendesk: false };
    }

    try {
      var preferences = JSON.parse(localStorage.getItem(PREFERENCES_KEY) || "{}");
      return {
        analytics: preferences.analytics === true,
        linkedin: preferences.linkedin === true,
        zendesk: preferences.zendesk === true
      };
    } catch (e) {
      return { analytics: false, linkedin: false, zendesk: false };
    }
  }

  function savePreferences(preferences) {
    var saved = {
      analytics: preferences.analytics === true,
      linkedin: preferences.linkedin === true,
      zendesk: preferences.zendesk === true
    };

    try {
      localStorage.setItem(PREFERENCES_KEY, JSON.stringify(saved));
    } catch (e) { /* ignore (private browsing etc.) */ }

    setConsent("customized");
    loadSelectedTrackers(saved);
  }

  /* ---- Google Tag Manager ---------------------------------- */
  function loadGoogleTagManager() {
    if (window.__dtssGtmLoaded) { return; }
    window.__dtssGtmLoaded = true;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag("js", new Date());

    var s = document.createElement("script");
    s.async = true;
    s.src = "https://www.googletagmanager.com/gtm.js?id=GTM-WW76G3BB";
    document.head.appendChild(s);
  }

  /* ---- LinkedIn Insight Tag --------------------------------- */
  function loadLinkedInInsight() {
    if (window.__dtssLiLoaded) { return; }
    window.__dtssLiLoaded = true;

    window._linkedin_partner_id = "9264706";
    window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
    window._linkedin_data_partner_ids.push(window._linkedin_partner_id);

    (function (l) {
      if (!l) {
        window.lintrk = function (a, b) { window.lintrk.q.push([a, b]); };
        window.lintrk.q = [];
      }
      var first = document.getElementsByTagName("script")[0];
      var b = document.createElement("script");
      b.type = "text/javascript";
      b.async = true;
      b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
      first.parentNode.insertBefore(b, first);
    })(window.lintrk);

    var img = document.createElement("img");
    img.height = 1;
    img.width = 1;
    img.style.display = "none";
    img.alt = "";
    img.src = "https://px.ads.linkedin.com/collect/?pid=9264706&fmt=gif";
    document.body.appendChild(img);
  }

  /* ---- Zendesk chat widget ------------------------------------ */
  function loadZendesk() {
    if (window.__dtssZdLoaded) { return; }
    window.__dtssZdLoaded = true;

    var s = document.createElement("script");
    s.id = "ze-snippet";
    s.src = "https://static.zdassets.com/ekr/snippet.js?key=0a68b0af-07c1-46fd-bad0-3080b1e5cb4e";
    document.head.appendChild(s);
  }

  function loadAllTrackers() {
    loadSelectedTrackers({ analytics: true, linkedin: true, zendesk: true });
  }

  function loadSelectedTrackers(preferences) {
    if (preferences.analytics) { loadGoogleTagManager(); }
    if (preferences.linkedin) { loadLinkedInInsight(); }
    if (preferences.zendesk) { loadZendesk(); }
  }

  function applyStoredConsent() {
    var consent = getConsent();
    if (consent === "accepted" || consent === "customized") {
      var loadTrackers = consent === "accepted"
        ? loadAllTrackers
        : function () { loadSelectedTrackers(getPreferences()); };
      if (document.body) {
        loadTrackers();
      } else {
        document.addEventListener("DOMContentLoaded", loadTrackers);
      }
    }
  }

  function reopenBanner() {
    if (window.dtssOpenPreferences) { window.dtssOpenPreferences(); return; }
    var el = document.getElementById("cookieConsent");
    if (el) { el.style.display = "block"; }
  }

  window.dtssConsent = {
    get: getConsent,
    getPreferences: getPreferences,
    set: setConsent,
    savePreferences: savePreferences,
    loadAllTrackers: loadAllTrackers,
    reopen: reopenBanner
  };

  // Only re-loads trackers that the visitor has *already* consented to
  // on a previous visit. First-time visitors load nothing until they
  // click Accept on the banner (see footer.php).
  applyStoredConsent();

})(window, document);
