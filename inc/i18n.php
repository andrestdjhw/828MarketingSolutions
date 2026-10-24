<?php
/* ═══════════════════════════════════════════════════════════════════════════
   828 — Bilingual EN/ES (theme dictionary, no plugin)
   ─────────────────────────────────────────────────────────────────────────
   URLs:   /about/     → English (default)
           /es/about/  → Spanish

   How it works:
     1. At theme load (before WordPress parses the request) we detect a
        leading /es in the URL, remember the language, and strip the prefix
        from REQUEST_URI. WordPress then resolves exactly the same page it
        would for the English URL — no rewrite rules to flush, no duplicate
        pages in the admin.
     2. Template copy is wrapped in WordPress' own i18n functions with the
        'eight28' text domain, e.g. esc_html_e('That's what we fix.', 'eight28').
        The gettext filter below swaps in the Spanish string from
        inc/i18n/es.php. Anything missing from the dictionary falls back to
        English, so a forgotten string never breaks a page.
     3. Internal links go through eight28_url() so Spanish visitors stay on
        /es/ URLs. React components get the same info via window.EIGHT28_I18N
        (see src/i18n/index.js).

   TO EDIT A TRANSLATION: change the value in inc/i18n/es.php. The key must
   stay identical to the English text in the template.
   ═══════════════════════════════════════════════════════════════════════════ */

// ─── Language detection (runs immediately — must beat WP::parse_request) ────
function eight28_detect_lang() {
  $GLOBALS['eight28_lang'] = 'en';

  // Path of the current page relative to the site root, without /es.
  // Used to build the "same page in the other language" URLs.
  $GLOBALS['eight28_path'] = '/';

  if (is_admin() || empty($_SERVER['REQUEST_URI'])) return;

  $home_path = rtrim((string) wp_parse_url(home_url('/'), PHP_URL_PATH), '/');
  $uri       = $_SERVER['REQUEST_URI'];
  $prefix    = $home_path . '/es';

  if ($uri === $prefix || strpos($uri, $prefix . '/') === 0 || strpos($uri, $prefix . '?') === 0) {
    $GLOBALS['eight28_lang'] = 'es';
    $rest = substr($uri, strlen($prefix));
    if ($rest === '' || $rest[0] === '?') $rest = '/' . $rest;
    $_SERVER['REQUEST_URI'] = $home_path . $rest;
  }

  $GLOBALS['eight28_path'] = substr($_SERVER['REQUEST_URI'], strlen($home_path)) ?: '/';
}
eight28_detect_lang();

function eight28_lang() {
  return $GLOBALS['eight28_lang'] ?? 'en';
}

function eight28_is_es() {
  return eight28_lang() === 'es';
}

// ─── Links ──────────────────────────────────────────────────────────────────
// Root-relative internal path → same path in the current language.
//   eight28_url('/contact') → '/contact' (EN) or '/es/contact' (ES)
// Anchors, tel:, mailto: and external URLs pass through untouched.
function eight28_url($path) {
  if (!eight28_is_es()) return $path;
  if (!is_string($path) || $path === '' || $path[0] !== '/' || strpos($path, '//') === 0) return $path;

  $home_path = rtrim((string) wp_parse_url(home_url('/'), PHP_URL_PATH), '/');
  return $home_path . '/es' . $path;
}

// Absolute URL on this site → Spanish version (used for canonical/redirects).
function eight28_localize_absolute($url) {
  $home = untrailingslashit(home_url());
  if (strpos($url, $home) !== 0) return $url;
  $rest = substr($url, strlen($home));
  if ($rest === '' || $rest[0] === '?') $rest = '/' . $rest;
  return $home . '/es' . $rest;
}

// The current page in a given language. Keeps the query string so UTMs and
// ?client= survive a language switch.
function eight28_switch_url($lang, $keep_query = true) {
  $path = $GLOBALS['eight28_path'] ?? '/';
  if (!$keep_query) $path = strtok($path, '?') ?: '/';
  return home_url($lang === 'es' ? '/es' . $path : $path);
}

// ─── Translation ────────────────────────────────────────────────────────────
function eight28_dictionary() {
  static $dict = null;
  if ($dict === null) $dict = require __DIR__ . '/i18n/es.php';
  return $dict;
}

add_filter('gettext_eight28', function ($translation, $text) {
  if (!eight28_is_es()) return $translation;
  $dict = eight28_dictionary();
  return $dict[$text] ?? $translation;
}, 10, 2);

// Page titles come from the database ("About", "Contact"…), so they go
// through the dictionary here instead of in a template.
add_filter('document_title_parts', function ($parts) {
  if (!eight28_is_es() || empty($parts['title'])) return $parts;
  $dict  = eight28_dictionary();
  $title = html_entity_decode($parts['title'], ENT_QUOTES, 'UTF-8');
  if (isset($dict[$title])) $parts['title'] = $dict[$title];
  return $parts;
});

// ─── <html lang>, canonical, hreflang ───────────────────────────────────────
add_filter('language_attributes', function ($output) {
  if (!eight28_is_es()) return $output;
  return preg_replace('/lang="[^"]*"/', 'lang="es-US"', $output);
});

// Without this the /es/ pages would declare the English page as canonical
// and Google would drop them as duplicates.
add_filter('get_canonical_url', function ($url) {
  return eight28_is_es() ? eight28_localize_absolute($url) : $url;
});

// WordPress' trailing-slash redirect is computed from the stripped URL, so
// /es/about would bounce to /about/. Put the prefix back.
add_filter('redirect_canonical', function ($redirect_url) {
  return ($redirect_url && eight28_is_es()) ? eight28_localize_absolute($redirect_url) : $redirect_url;
});

add_action('wp_head', function () {
  if (is_404()) return;
  $en = eight28_switch_url('en', false);
  $es = eight28_switch_url('es', false);
  ?>
  <link rel="alternate" hreflang="en" href="<?php echo esc_url($en); ?>" />
  <link rel="alternate" hreflang="es" href="<?php echo esc_url($es); ?>" />
  <link rel="alternate" hreflang="x-default" href="<?php echo esc_url($en); ?>" />
  <?php
}, 5);

// ─── React config ───────────────────────────────────────────────────────────
// Navbar/Footer/ContactForm/Chatbot read this to pick their language and to
// build the EN/ES switcher links.
add_action('wp_enqueue_scripts', function () {
  $config = array(
    'lang' => eight28_lang(),
    'base' => rtrim((string) wp_parse_url(home_url('/'), PHP_URL_PATH), '/'),
    'urls' => array(
      'en' => eight28_switch_url('en'),
      'es' => eight28_switch_url('es'),
    ),
  );
  wp_add_inline_script('ourmainjs', 'window.EIGHT28_I18N = ' . wp_json_encode($config) . ';', 'before');
}, 20);
