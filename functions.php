<?php
/* ═══════════════════════════════════════════════════════════════════════════
   828 Marketing Solutions — Theme functions
   v2-Final rebuild (May 17, 2026)
   ═══════════════════════════════════════════════════════════════════════════ */

// ─── Enqueue compiled assets ────────────────────────────────────────────────
function boilerplate_load_assets() {
  wp_enqueue_script(
    'ourmainjs',
    get_theme_file_uri('/build/index.js'),
    array('wp-element', 'react-jsx-runtime'),
    '2.1.0',
    true
  );

  // Meta Pixel ID for the ContactForm Lead event (advanced matching).
  // Read from the "Meta for WordPress" plugin so switching datasets in the
  // plugin is the only change ever needed — no ID hardcoded in the theme.
  if (class_exists('\FacebookPixelPlugin\Core\FacebookWordpressOptions')) {
    $options  = '\FacebookPixelPlugin\Core\FacebookWordpressOptions';
    $pixel_id = method_exists($options, 'get_active_pixel_id')
      ? $options::get_active_pixel_id()
      : $options::get_pixel_id();
    if ($pixel_id) {
      wp_add_inline_script(
        'ourmainjs',
        'window.META_PIXEL_ID = ' . wp_json_encode((string) $pixel_id) . ';',
        'before'
      );
    }
  }
  wp_enqueue_style(
    'ourmaincss',
    get_theme_file_uri('/build/index.css'),
    array(),
    '2.0.0'
  );
}
add_action('wp_enqueue_scripts', 'boilerplate_load_assets');

// ─── Motion: hide [data-reveal] blocks until src/scripts/motion.js shows them ─
// Runs in <head> so blocks are hidden before first paint (no flash). If the
// bundle hasn't taken over after 3s (slow network, blocked script), the class
// is removed and everything is shown as normal.
function eight28_motion_head() {
  ?>
  <script>
    (function (d) {
      d.classList.add('js-reveal');
      setTimeout(function () {
        if (!d.classList.contains('reveal-ready')) d.classList.remove('js-reveal');
      }, 3000);
    })(document.documentElement);
  </script>
  <?php
}
add_action('wp_head', 'eight28_motion_head', 1);

// ─── Cookie consent (opt-out model: US / CCPA-CPRA) ─────────────────────────
// Runs first in <head>, before GTM / HubSpot / Meta load, and applies the
// visitor's stored choice:
//   cookie eight28_consent = "accepted" | "rejected" (set by CookieConsent.js)
//   no cookie + Global Privacy Control on → treated as "rejected" (CPRA
//   requires honoring GPC as an opt-out).
// "Rejected" turns off:
//   - Meta Pixel + Conversions API → the Meta plugin's own consent cookie
//     (wc_facebook_signals_state=held); the plugin reads it on init and calls
//     fbq('consent','revoke'). The banner uses window.fbwcsignal to switch it.
//   - HubSpot tracking → _hsq.push(['doNotTrack']).
//   - Google tags in GTM → Consent Mode v2 defaults set to "denied".
//     ⚠ Non-Google tags inside the GTM container only respect this if they
//     are configured with consent checks in GTM.
// The contact form and reCAPTCHA (needed for the form to work) are not
// affected. The banner itself is src/scripts/CookieConsent.js.
function eight28_consent_head() {
  ?>
  <script>
    (function (w, d) {
      var m = d.cookie.match(/(?:^|;\s*)eight28_consent=(accepted|rejected)/);
      var choice = m ? m[1] : (w.navigator.globalPrivacyControl ? 'rejected' : null);
      var denied = choice === 'rejected';
      w.EIGHT28_CONSENT = { choice: choice, gpc: !!w.navigator.globalPrivacyControl };

      w.dataLayer = w.dataLayer || [];
      w.gtag = w.gtag || function () { w.dataLayer.push(arguments); };
      var state = denied ? 'denied' : 'granted';
      w.gtag('consent', 'default', {
        ad_storage: state, ad_user_data: state, ad_personalization: state, analytics_storage: state
      });

      if (denied) {
        (w._hsq = w._hsq || []).push(['doNotTrack']);
        if (!/(?:^|;\s*)wc_facebook_signals_state=held/.test(d.cookie)) {
          d.cookie = 'wc_facebook_signals_state=held;path=/;max-age=31536000;SameSite=Lax';
        }
      }
    })(window, document);
  </script>
  <?php
}
add_action('wp_head', 'eight28_consent_head', 0);

// ─── Theme support ──────────────────────────────────────────────────────────
function boilerplate_add_support() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
}
add_action('after_setup_theme', 'boilerplate_add_support');

// ─── Bilingual EN/ES (/es/ URLs + theme dictionary) ─────────────────────────
// Replaces the old Polylang hook: the copy lives in the templates, not in
// the WP editor, so translations live in the theme too. See inc/i18n.php.
require_once get_theme_file_path('/inc/i18n.php');