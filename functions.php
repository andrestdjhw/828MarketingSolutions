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
    '2.1.3',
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
    // Version follows the compiled file, so browsers/caches pick up each rebuild.
    (string) filemtime(get_theme_file_path('/build/index.css'))
  );
}
add_action('wp_enqueue_scripts', 'boilerplate_load_assets');

// EN ⇄ ES switch: full-screen branded curtain instead of a plain reload (visual only).
add_action('wp_head', function () { get_template_part('template-parts/lang-curtain'); }, 1);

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

// ─── UpdraftPlus: never back up this theme's node_modules ───────────────────
// Dev-only dependencies (~600 MB) — the site runs from /build and never needs
// them. Lives in the theme so it applies on every install, whatever each
// site's UpdraftPlus settings say. Scoped to this theme's folder only.
// UpdraftPlus logs each skip as "Skip filtered directory: …".
add_filter('updraftplus_exclude_directory', function ($exclude, $fullpath) {
  if ($exclude) return $exclude;
  $theme_dir = wp_normalize_path(get_template_directory());
  $path      = wp_normalize_path($fullpath);
  return basename($path) === 'node_modules' && strpos($path, $theme_dir . '/') === 0;
}, 10, 2);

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

// ─── SEO / AEO layer (titles, descriptions, LocalBusiness schema, llms.txt) ───
function eight28_seo_key() {
	if ( is_front_page() ) return 'home';
	$id = get_queried_object_id();
	return $id ? get_post_field( 'post_name', $id ) : '';
}
function eight28_seo_meta() {
	$m = array(
		'home' => array(
			'en' => array( 'Bilingual Marketing Agency for Latino Business Owners | 828', 'Spanish-first marketing for contractors, landscapers and restaurants: strategy, video, websites and ads that turn your work into new clients. Irvine, CA.' ),
			'es' => array( 'Agencia de Marketing en Español para Negocios Latinos | 828', 'Marketing en español para contratistas, landscaping y restaurantes: estrategia, videos, páginas web y anuncios que traen clientes nuevos. Irvine, CA.' ),
		),
		'industries' => array(
			'en' => array( 'Industries We Serve: Trades, Landscaping, Restaurants | 828', 'Marketing built for home services and trades, landscaping and hardscape, restaurants, cleaning, beauty, tax and professional services owned by Latinos.' ),
			'es' => array( 'Industrias: Construcción, Landscaping y Restaurantes | 828', 'Marketing para construcción y oficios, landscaping y hardscape, restaurantes, limpieza, belleza, taxes y servicios profesionales de dueños latinos.' ),
		),
		'how-we-work' => array(
			'en' => array( 'How We Work: Our 5-Phase Marketing System | 828', 'From industry research to brand, website, video and paid ads: the 5-phase system 828 uses to grow Latino-owned businesses with measurable results.' ),
			'es' => array( 'Cómo Trabajamos: Sistema de Marketing en 5 Fases | 828', 'De la investigación de tu industria a marca, página web, videos y anuncios: el sistema de 5 fases que usa 828 para hacer crecer negocios latinos.' ),
		),
		'about' => array(
			'en' => array( 'About 828 Marketing Solutions | Bilingual Agency, Irvine CA', 'Founded by Manuel Luna, 828 is a bilingual marketing agency in Irvine, CA that translates industries for Spanish-speaking business owners.' ),
			'es' => array( 'Sobre 828 Marketing Solutions | Agencia Bilingüe en Irvine', 'Fundada por Manuel Luna, 828 es una agencia de marketing bilingüe en Irvine, CA que traduce industrias para dueños de negocio hispanohablantes.' ),
		),
		'case-studies' => array(
			'en' => array( 'Case Studies: Results for Latino-Owned Businesses | 828', 'Real projects for contractors, landscapers, roofers and restaurants: the strategy, videos, websites and ads 828 built and what they produced.' ),
			'es' => array( 'Casos de Éxito: Resultados para Negocios Latinos | 828', 'Proyectos reales para contratistas, landscaping, roofing y restaurantes: la estrategia, videos, páginas web y anuncios que hizo 828 y sus resultados.' ),
		),
		'contact' => array(
			'en' => array( 'Contact 828 Marketing Solutions | Free Marketing Diagnosis', 'Talk to a bilingual strategist. Request your free marketing diagnosis; we call you back within 24-48 hours. 4 Venture, Suite 125, Irvine, CA 92618.' ),
			'es' => array( 'Contacto 828 Marketing Solutions | Diagnóstico Gratuito', 'Habla con un estratega en español. Pide tu diagnóstico de marketing gratuito; te llamamos en 24-48 horas. 4 Venture, Suite 125, Irvine, CA 92618.' ),
		),
		'marketing-para-contratistas' => array(
			'en' => array( 'Marketing para Contratistas en Español | 828 Marketing Solutions', 'Marketing en español para contratistas, roofing, pintores, plomeros, HVAC y electricistas: anuncios en Google, videos y página web que traen clientes.' ),
			'es' => array( 'Marketing para Contratistas en Español | 828 Marketing Solutions', 'Marketing en español para contratistas, roofing, pintores, plomeros, HVAC y electricistas: anuncios en Google, videos y página web que traen clientes.' ),
		),
		'marketing-para-landscaping' => array(
			'en' => array( 'Marketing para Landscaping y Hardscape en Español | 828', 'Marketing en español para landscaping, hardscape, pavers y jardinería: anuncios, videos y página web que convierten tus proyectos en clientes nuevos.' ),
			'es' => array( 'Marketing para Landscaping y Hardscape en Español | 828', 'Marketing en español para landscaping, hardscape, pavers y jardinería: anuncios, videos y página web que convierten tus proyectos en clientes nuevos.' ),
		),
		'marketing-para-restaurantes' => array(
			'en' => array( 'Marketing para Restaurantes y Food Trucks en Español | 828', 'Marketing en español para restaurantes, taquerías y food trucks: anuncios, videos y redes sociales que llenan mesas y traen más pedidos.' ),
			'es' => array( 'Marketing para Restaurantes y Food Trucks en Español | 828', 'Marketing en español para restaurantes, taquerías y food trucks: anuncios, videos y redes sociales que llenan mesas y traen más pedidos.' ),
		),
		'agencia-de-marketing-en-espanol' => array(
			'en' => array( 'Agencia de Marketing en Español para Negocios Latinos | 828', 'Agencia de marketing bilingüe para dueños de negocio latinos: estrategia, videos, páginas web y anuncios en Google y Meta. Diagnóstico gratuito.' ),
			'es' => array( 'Agencia de Marketing en Español para Negocios Latinos | 828', 'Agencia de marketing bilingüe para dueños de negocio latinos: estrategia, videos, páginas web y anuncios en Google y Meta. Diagnóstico gratuito.' ),
		),
		// Fractional CMO — approved copy (Manuel, 2026-11-06), from inc/content/fractional-cmo.php.
		'fractional-cmo' => array(
			'en' => array( 'Fractional CMO for Established Businesses | 828', 'A fractional CMO for established Hispanic-owned businesses with $1M+ in revenue: one plan, one person accountable for it. Start with a diagnosis.' ),
			'es' => array( 'Director de Marketing Fraccional | 828', 'Director de marketing fraccional para negocios de dueños hispanos con ingresos de $1 millón o más: un plan y una persona responsable.' ),
		),
		'privacy' => array(
			'en' => array( 'Privacy Policy | 828 Marketing Solutions', 'How 828 Marketing Solutions collects, uses and protects your information.' ),
			'es' => array( 'Política de Privacidad | 828 Marketing Solutions', 'Cómo 828 Marketing Solutions recopila, usa y protege tu información.' ),
		),
		'terms' => array(
			'en' => array( 'Terms and Conditions | 828 Marketing Solutions', 'Terms and conditions for using the 828 Marketing Solutions website and services.' ),
			'es' => array( 'Términos y Condiciones | 828 Marketing Solutions', 'Términos y condiciones de uso del sitio web y servicios de 828 Marketing Solutions.' ),
		),
	);
	$k = eight28_seo_key();
	if ( ! isset( $m[ $k ] ) ) return null;
	$lang = ( function_exists( 'eight28_is_es' ) && eight28_is_es() ) ? 'es' : 'en';
	return $m[ $k ][ $lang ];
}
add_filter( 'rank_math/frontend/title', function ( $t ) { $s = eight28_seo_meta(); return $s ? $s[0] : $t; }, 99 );
add_filter( 'rank_math/frontend/description', function ( $d ) { $s = eight28_seo_meta(); return $s ? $s[1] : $d; }, 99 );
add_filter( 'rank_math/opengraph/facebook/og_title', function ( $t ) { $s = eight28_seo_meta(); return $s ? $s[0] : $t; }, 99 );
add_filter( 'rank_math/opengraph/facebook/og_description', function ( $d ) { $s = eight28_seo_meta(); return $s ? $s[1] : $d; }, 99 );
add_filter( 'rank_math/opengraph/twitter/twitter_title', function ( $t ) { $s = eight28_seo_meta(); return $s ? $s[0] : $t; }, 99 );
add_filter( 'rank_math/opengraph/twitter/twitter_description', function ( $d ) { $s = eight28_seo_meta(); return $s ? $s[1] : $d; }, 99 );
add_filter( 'pre_get_document_title', function ( $t ) { $s = eight28_seo_meta(); return $s ? $s[0] : $t; }, 99 );

add_action( 'wp_head', function () {
	$es = function_exists( 'eight28_is_es' ) && eight28_is_es();
	$ld = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'ProfessionalService',
		'@id'         => 'https://828marketingsolutions.com/#business',
		'name'        => '828 Marketing Solutions',
		'url'         => 'https://828marketingsolutions.com/',
		'telephone'   => '+1-949-775-5940',
		'description' => $es
			? 'Agencia de marketing bilingüe (español/inglés) para dueños de negocio latinos: estrategia, videos, páginas web y anuncios para construcción, landscaping y restaurantes.'
			: 'Bilingual (Spanish/English) marketing agency for Latino business owners: strategy, video, websites and paid ads for construction and trades, landscaping and restaurants.',
		'founder'     => array( '@type' => 'Person', 'name' => 'Manuel Luna' ),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '4 Venture, Suite 125',
			'addressLocality' => 'Irvine',
			'addressRegion'   => 'CA',
			'postalCode'      => '92618',
			'addressCountry'  => 'US',
		),
		'knowsLanguage' => array( 'es', 'en' ),
		'areaServed'    => array( 'Los Angeles, CA', 'Inland Empire, CA', 'San Diego, CA', 'Houston, TX', 'Dallas-Fort Worth, TX', 'Phoenix, AZ', 'United States' ),
		'knowsAbout'    => array( 'Spanish-language marketing', 'Hispanic business marketing', 'contractor marketing', 'landscaping marketing', 'restaurant marketing', 'Google Ads', 'Meta Ads', 'video production', 'web design' ),
	);
	echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 20 );

add_action( 'init', function () {
	$path = strtok( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', '?' );
	if ( '/llms.txt' !== $path ) return;
	header( 'Content-Type: text/plain; charset=utf-8' );
	echo "# 828 Marketing Solutions\n\n";
	echo "> Bilingual (Spanish/English) marketing agency in Irvine, California for Latino and Spanish-speaking business owners. 828 builds strategy, video, websites and paid ads (Google, Meta, TikTok, LinkedIn) for construction and trades, landscaping and hardscape, and restaurants.\n\n";
	echo "- Founder & CEO: Manuel Luna\n- Address: 4 Venture, Suite 125, Irvine, CA 92618\n- Phone: (949) 775-5940\n- Languages: Spanish, English\n- Main markets: Los Angeles, Inland Empire, San Diego, Houston, Dallas-Fort Worth, Phoenix\n\n";
	echo "## Pages\n\n";
	echo "- [Home](https://828marketingsolutions.com/): What 828 does and who it serves\n";
	echo "- [Inicio en español](https://828marketingsolutions.com/es/): Versión en español del sitio\n";
	echo "- [Industries](https://828marketingsolutions.com/industries/): Trades, landscaping, restaurants, cleaning, beauty, tax and professional services\n";
	echo "- [How We Work](https://828marketingsolutions.com/how-we-work/): The 5-phase marketing system\n";
	echo "- [Case Studies](https://828marketingsolutions.com/case-studies/): Client projects and results\n";
	echo "- [About](https://828marketingsolutions.com/about/): The team and the founder\n";
	echo "- [Contact](https://828marketingsolutions.com/contact/): Free marketing diagnosis, callback in 24-48 hours\n";
	exit;
}, 0 );
