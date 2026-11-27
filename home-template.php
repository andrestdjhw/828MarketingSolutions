<?php
/**
 * Template Name: Home
 *
 * Source of truth: Manuel Luna's brief v2-Final (May 17, 2026)
 *
 * SECTIONS:
 *   ✓ 6.1 Hero  ✓ 6.2 Promise Bar  ✓ 6.3 POV Statement
 *   ✓ 6.4 Case Study Wall  ✓ 6.5 Industries Grid
 *   ✓ 6.6 Authority Anchors  ✓ 6.7 Final CTA
 */

require_once get_theme_file_path('/inc/data.php');
get_header();

// ───────────────────────────────────────────────────────────────────────────
// HERO BACKGROUND IMAGE — full-width background "estampado"
// ───────────────────────────────────────────────────────────────────────────
$hero_bg_url = '/wp-content/uploads/2026/05/828Estampado2-scaled.png';

// ───────────────────────────────────────────────────────────────────────────
// AUTHORITY ANCHORS BACKGROUND IMAGE — paste a WP Media Library URL here.
// Leave as '' to use the default CSS circuit-pattern fallback.
// ───────────────────────────────────────────────────────────────────────────
$authority_bg_url = '/wp-content/uploads/2026/05/828Estampado2-scaled.png';

// ───────────────────────────────────────────────────────────────────────────
// INDUSTRIES CAROUSEL BACKGROUND IMAGE — paste a WP Media Library URL here.
// Leave as '' to use the default CSS circuit-pattern fallback.
// ───────────────────────────────────────────────────────────────────────────
$industries_bg_url = '/wp-content/uploads/2026/05/HomePageHero-scaled.png';

$case_studies = eight28_get_case_studies();
$industries   = eight28_get_industries();
?>

<main class="v2 v2-home">

  <!-- ═══════════════════════════════════════════════════════════════════════ 6.1  HERO ═══ -->
  <section class="hx-hero js-hx-hero relative bg-[var(--color-midnight-logic)] text-white overflow-hidden flex flex-col min-h-[calc(100vh-96px)]">

    <?php if (!empty($hero_bg_url)): ?>
      <img src="<?php echo esc_url($hero_bg_url); ?>" alt="" class="hero-bg absolute inset-0 w-full h-full object-cover object-center" aria-hidden="true" />
      <div class="absolute inset-0 bg-[var(--color-midnight-logic)]/40"></div>
      <div class="absolute inset-0 bg-gradient-to-r from-[var(--color-midnight-logic)]/75 via-[var(--color-midnight-logic)]/30 to-transparent"></div>
      <div class="hero-glow" aria-hidden="true"></div>
    <?php else: ?>
      <div class="circuit-overlay" aria-hidden="true"></div>
    <?php endif; ?>
    <!-- Home v2: pointer spotlight, light sweep and corner brackets (decorative) -->
    <div class="hx-spot" aria-hidden="true"></div>
    <div class="hx-beam" aria-hidden="true"></div><canvas class="hx-net" aria-hidden="true"></canvas>
    <span class="hx-corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>

    <div class="relative w-full max-w-site mx-auto my-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 lg:items-stretch">

        <!-- LEFT -->
        <div class="lg:col-span-7 flex flex-col justify-between gap-8 lg:gap-6 lg:pr-6">

          <!-- TOP: eyebrow + headline + accent line + copy -->
          <div>
            <p class="hx-eyebrow eyebrow eyebrow-lime mb-5" data-reveal><i class="hx-pulse" aria-hidden="true"></i>828 Marketing Solutions</p>

            <h1 class="font-display font-bold text-[2rem] sm:text-4xl lg:text-[3.25rem] xl:text-[3.75rem] leading-[1.02] tracking-tight mb-6" data-reveal>
              <span class="hx-shine text-[var(--color-growth-signal)]"><?php esc_html_e('You built something real.', 'eight28'); ?></span><br />
              <span class="text-white/85"><?php esc_html_e('Why doesn\'t the market see it yet?', 'eight28'); ?></span>
            </h1>

            <!-- Lime accent rule -->
            <div class="accent-rule w-16 h-px bg-[var(--color-growth-signal)] mb-6"></div>

            <div class="space-y-3 max-w-xl" data-reveal>
              <p class="text-sm lg:text-base text-white/85 leading-relaxed">
                <?php esc_html_e('You\'ve worked harder than your competition. Your product is better. The calls aren\'t coming in like they should.', 'eight28'); ?>
              </p>
              <p class="text-sm lg:text-base font-medium text-white leading-relaxed">
                <?php esc_html_e('That\'s what we fix.', 'eight28'); ?>
              </p>
              <p class="text-sm lg:text-base text-white/85 leading-relaxed">
                <?php esc_html_e('828 builds the growth system that makes the market finally see and choose what you\'ve already built.', 'eight28'); ?>
              </p>
            </div>

            <!-- CTAs -->
            <div class="flex flex-col sm:flex-row gap-3 mt-6" data-reveal>
              <a
                href="<?php echo esc_url(eight28_url('/contact')); ?>"
                class="cta-primary group inline-flex items-center justify-center gap-2 bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] px-6 py-3 rounded-sm font-body font-medium text-[12px] uppercase tracking-[0.05em] hover:brightness-95 transition-all duration-200"
              >
                <?php esc_html_e('BUILD MY GROWTH PLAN', 'eight28'); ?>
                <svg class="w-4 h-4 transform transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <line x1="5" y1="12" x2="19" y2="12" />
                  <polyline points="12 5 19 12 12 19" />
                </svg>
              </a>

              <a
                href="tel:+19497755940"
                class="cta-ghost group inline-flex items-center justify-center gap-2 bg-transparent text-white px-6 py-3 rounded-sm font-body font-medium text-[12px] uppercase tracking-[0.05em] border border-white/30 hover:border-[var(--color-growth-signal)] hover:text-[var(--color-growth-signal)] transition-all duration-200"
              >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                </svg>
                <?php esc_html_e('Call us directly', 'eight28'); ?> (949) 775-5940
              </a>
            </div>

            <!-- TidyCal: request a 30-min call -->
            <a
              data-reveal
              href="https://tidycal.com/828marketingsolutions"
              target="_blank"
              rel="noopener noreferrer"
              class="group inline-flex items-center gap-2 mt-4 font-body font-medium text-[12px] uppercase tracking-[0.05em] text-white/85 hover:text-[var(--color-growth-signal)] transition-colors duration-200"
            >
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
              </svg>
              <?php esc_html_e('Request a 30-min call', 'eight28'); ?>
              <svg class="w-3.5 h-3.5 transform transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" />
              </svg>
            </a>
          </div>

          <!-- BBB Accredited badge -->
          <a
            data-reveal
            href="https://www.bbb.org/us/ca/irvine/profile/marketing-consultant/828-marketing-solutions-llc-1126-1000164367"
            target="_blank"
            rel="noopener noreferrer"
            class="bbb-shine group relative inline-flex items-center gap-3 mt-6 pl-2.5 pr-4 py-2 rounded-full bg-white/[0.06] border border-white/15 overflow-hidden hover:border-[var(--color-growth-signal)]/60 transition-colors duration-200"
            aria-label="<?php esc_attr_e('828 Marketing Solutions is a Better Business Bureau Accredited Business', 'eight28'); ?>"
          >
            <span class="bbb-pulse flex items-center justify-center w-8 h-8 rounded-full bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] shrink-0">
              <svg class="w-5 h-5" viewBox="0 0 50 50" fill="currentColor" aria-hidden="true">
                <path d="M 9.2832031 4 C 7.488935 4 5.9052102 5.2051958 5.4277344 6.9355469 L 2 19.365234 L 2 19.5 C 2 23.078268 4.9217323 26 8.5 26 C 10.813035 26 12.845511 24.77516 13.998047 22.945312 C 15.146939 24.778014 17.180833 26 19.5 26 C 21.819167 26 23.853061 24.778014 25.001953 22.945312 C 26.154489 24.77516 28.186965 26 30.5 26 C 32.813993 26 34.847721 24.77447 36 22.943359 C 37.152279 24.77447 39.186007 26 41.5 26 C 45.078268 26 48 23.078268 48 19.5 L 48 19.365234 L 44.570312 6.9355469 C 44.092963 5.2056548 42.509782 4 40.714844 4 L 9.2832031 4 z M 9.2832031 6 L 14.851562 6 L 13.197266 18 L 4.4511719 18 L 7.3554688 7.46875 C 7.5959929 6.597101 8.3794712 6 9.2832031 6 z M 26 6 L 33.128906 6 L 34.783203 18 L 26 18 L 26 6 z M 15 18 L 24 18 L 24 19.5 C 24 19.668891 24.012611 19.834272 24.025391 20 L 15 20 L 15 19.5 L 15 18 z M 36.802734 18 L 45.548828 18 L 45.984375 19.580078 C 45.981749 19.724009 45.951091 19.859765 45.935547 20 L 37.050781 20 C 37.032383 19.833631 37 19.67153 37 19.5 L 37 19.431641 L 36.802734 18 z M 4.0644531 20 L 12.949219 20 C 12.699714 22.256206 10.826202 24 8.5 24 C 6.175282 24 4.3143567 22.254621 4.0644531 20 z M 26.099609 20 L 34.900391 20 C 34.642986 22.247621 32.820142 24 30.5 24 C 28.179858 24 26.357014 22.247621 26.099609 20 z M 14 25.974609 C 12.517 27.235609 10.599 28 8.5 28 C 6.845 28 5.306 27.519172 4 26.701172 L 4 43 C 4 44.654 5.346 46 7 46 L 43 46 C 44.654 46 46 44.654 46 43 L 46 26.701172 C 44.694 27.519172 43.155 28 41.5 28 C 39.401 28 37.483 27.235609 36 25.974609 C 34.517 27.235609 32.599 28 30.5 28 C 28.401 28 26.483 27.235609 25 25.974609 C 23.517 27.235609 21.599 28 19.5 28 C 17.401 28 15.483 27.235609 14 25.974609 z M 35.5 29 C 37.546 29 39.372453 29.952547 40.564453 31.435547 L 39.132812 32.867188 C 38.314813 31.740187 36.996 31 35.5 31 C 33.019 31 31 33.019 31 35.5 C 31 37.981 33.019 40 35.5 40 C 37.453 40 39.102609 38.742 39.724609 37 L 36 37 L 36 35 L 41.974609 35 C 41.986609 35.166 42 35.331 42 35.5 C 42 39.084 39.084 42 35.5 42 C 31.916 42 29 39.084 29 35.5 C 29 31.916 31.916 29 35.5 29 z" />
              </svg>
            </span>
            <span class="flex flex-col leading-tight">
              <span class="font-display font-bold text-[13px] text-white tracking-tight"><?php esc_html_e('BBB Accredited Business', 'eight28'); ?></span>
              <span class="text-[10px] font-body uppercase tracking-[0.12em] text-white/55">Better Business Bureau</span>
            </span>
          </a>

          <!-- BOTTOM: 3 market opportunity stats — visual ballast to balance the dense form on the right -->
          <div class="hx-stats grid grid-cols-3 gap-3 lg:gap-4 pt-6 border-t border-white/10" data-reveal>
            <div>
              <p class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-growth-signal)] tracking-tight leading-none mb-1.5">
                <span data-count-to="800" data-count-prefix="$" data-count-suffix="B">$800B</span>
              </p>
              <p class="text-[10px] lg:text-[11px] text-white/65 leading-snug font-body uppercase tracking-[0.06em]">
                <?php esc_html_e('Hispanic-owned business contribution', 'eight28'); ?>
              </p>
            </div>
            <div>
              <p class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-growth-signal)] tracking-tight leading-none mb-1.5">
                <span data-count-to="7.7" data-count-decimals="1" data-count-suffix="%">7.7%</span>
              </p>
              <p class="text-[10px] lg:text-[11px] text-white/65 leading-snug font-body uppercase tracking-[0.06em]">
                <?php esc_html_e('Growth rate vs 0.46% US avg', 'eight28'); ?>
              </p>
            </div>
            <div>
              <p class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-growth-signal)] tracking-tight leading-none mb-1.5">
                <span data-count-to="102" data-count-prefix="$" data-count-suffix="B">$102B</span>
              </p>
              <p class="text-[10px] lg:text-[11px] text-white/65 leading-snug font-body uppercase tracking-[0.06em]">
                <?php esc_html_e('Visibility gap to capture', 'eight28'); ?>
              </p>
            </div>
          </div>
        </div>

        <!-- RIGHT: ContactForm -->
        <div class="hx-formframe lg:col-span-5" data-reveal="scale"><span class="hx-radar" aria-hidden="true"><i></i><i></i><i></i><b></b></span>
          <span class="hx-formframe__corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
          <div class="render-contact-form"></div>
        </div>

      </div>
    </div>

    <!-- Home v2: industries ribbon (one row, rotates on its own; the names are linked in the carousel below) -->
    <div class="hx-ticker hx-run relative w-full" aria-hidden="true">
      <div class="hx-ticker__track">
        <?php for ($loop = 0; $loop < 2; $loop++): foreach ($industries as $ind): ?>
          <span><?php echo esc_html($ind['name']); ?></span><i class="hx-diamond"></i>
        <?php endforeach; endfor; ?>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 6.2  PROMISE BAR ═══
       Three symptoms — same emotion, three different ways the operator
       experiences it. Operator should recognize themselves in at least one.
       Cards with subtle elevation + bouncy hover lift. -->
  <?php
    // Home v2: one animated icon per symptom (decorative). Text is unchanged.
    $hx_symptoms = array(
      array('quiet',     __('The phone is quieter than it should be.', 'eight28'), __('Your work is good. Your reviews prove it. But the calls don\'t reflect it.', 'eight28')),
      array('commodity', __('You\'re priced like a commodity.', 'eight28'), __('You\'re competing with operators who do half the job. The market can\'t tell you apart.', 'eight28')),
      array('ceiling',   __('Referrals built you. They won\'t scale you.', 'eight28'), __('Word-of-mouth has a ceiling. You\'ve hit it.', 'eight28')),
    );
    $hx_sym_icons = array(
      'quiet'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
      'commodity' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square" aria-hidden="true"><path d="M3 12V3h9l9 9-9 9z"/><circle cx="7.5" cy="7.5" r="1.5"/></svg>',
      'ceiling'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square" aria-hidden="true"><path d="M2 4h20"/><circle cx="8" cy="11" r="2.5"/><circle cx="16" cy="11" r="2.5"/><path d="M3.5 20c.6-2.6 2.3-4 4.5-4s3.9 1.4 4.5 4M11.5 20c.6-2.6 2.3-4 4.5-4s3.9 1.4 4.5 4"/></svg>',
    );
    $hx_sym_charts = array(
      'quiet'     => '<svg viewBox="0 0 300 110" preserveAspectRatio="none"><g class="hx-ch-bars"><rect x="14" y="20" width="22" height="80"/><rect x="50" y="30" width="22" height="70"/><rect x="86" y="28" width="22" height="72"/><rect x="122" y="44" width="22" height="56"/><rect x="158" y="52" width="22" height="48"/><rect x="194" y="66" width="22" height="34"/><rect x="230" y="78" width="22" height="22"/><rect class="is-last" x="266" y="90" width="22" height="10"/></g><path class="hx-ch-line" pathLength="1" d="M25 22 L61 32 L97 30 L133 46 L169 54 L205 68 L241 80 L277 92"/></svg>',
      'commodity' => '<svg viewBox="0 0 300 110" preserveAspectRatio="none"><g class="hx-ch-pack"><path pathLength="1" d="M0 30 C60 90 120 20 180 80 S260 30 300 70"/><path pathLength="1" d="M0 85 C50 25 110 90 170 35 S250 85 300 40"/><path pathLength="1" d="M0 55 C70 95 130 15 190 60 S270 95 300 25"/><path pathLength="1" d="M0 95 C40 50 100 70 160 20 S240 60 300 90"/></g><path class="hx-ch-you" pathLength="1" d="M0 62 C60 40 120 85 180 50 S260 70 300 55"/><circle class="hx-ch-dot" cx="300" cy="55" r="5"/></svg>',
      'ceiling'   => '<svg viewBox="0 0 300 110" preserveAspectRatio="none"><path class="hx-ch-ceil" d="M0 26 H300"/><path class="hx-ch-area" d="M0 104 C40 100 70 92 100 76 S150 34 175 28 L300 28 V110 H0Z"/><path class="hx-ch-line" pathLength="1" d="M0 104 C40 100 70 92 100 76 S150 34 175 28 L300 28"/><circle class="hx-ch-hit" cx="175" cy="27" r="6"/></svg>',
    );
  ?>
  <section class="hx-symptoms relative isolate overflow-clip bg-[var(--color-paper-soft)] border-b border-[rgba(26,28,41,0.06)]">
    <div class="section-glow section-glow--tr" aria-hidden="true"></div>
    <span class="hx-dots" aria-hidden="true"></span>
    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">

      <div class="text-center mb-14 max-w-2xl mx-auto">
        <p class="hx-eyebrow eyebrow eyebrow-blue mb-4" data-reveal><i class="hx-tick" aria-hidden="true"></i><?php esc_html_e('If any of this sounds familiar', 'eight28'); ?></p>
        <h2 class="hx-h2 font-display font-bold text-[var(--color-midnight-logic)] tracking-tight leading-tight" data-split>
          <?php esc_html_e('Three symptoms. Same root cause.', 'eight28'); ?>
        </h2>
      </div>

      <div class="hx-sym" data-inview>
        <div class="hx-sym__cards">
          <?php foreach ($hx_symptoms as $si => $sym): ?>
            <article data-reveal class="hx-sym__card hx-card-spot hx-sym__card--<?php echo esc_attr($sym[0]); ?>">
              <i class="hx-sym__bar" aria-hidden="true"></i>
              <div class="hx-sym__screen" aria-hidden="true"><span class="hx-sym__scr-top"><i></i><i></i><i></i></span><?php echo $hx_sym_charts[$sym[0]]; ?></div>
              <div class="hx-sym__top">
                <span class="hx-sym__ic" aria-hidden="true"><?php echo $hx_sym_icons[$sym[0]]; ?><b></b><b></b><b></b></span>
                <span class="hx-sym__n" aria-hidden="true"><?php echo sprintf('%02d', $si + 1); ?></span>
              </div>
              <h3 class="font-display font-bold text-xl lg:text-2xl text-[var(--color-midnight-logic)] mb-4 leading-tight">
                <?php echo esc_html($sym[1]); ?>
              </h3>
              <p class="text-[15px] text-[var(--color-metric-steel)] leading-relaxed">
                <?php echo esc_html($sym[2]); ?>
              </p>
            </article>
          <?php endforeach; ?>
        </div>

        <!-- Three wires converge into one root cause (decorative) -->
        <div class="hx-sym__converge" aria-hidden="true">
          <svg class="hx-sym__wires" viewBox="0 0 1200 140" preserveAspectRatio="none">
            <path class="hx-wire" pathLength="1" d="M200 0 V40 Q200 70 260 70 H540 Q600 70 600 100 V140" />
            <path class="hx-wire" pathLength="1" d="M600 0 V140" />
            <path class="hx-wire" pathLength="1" d="M1000 0 V40 Q1000 70 940 70 H660 Q600 70 600 100 V140" />
            <path class="hx-wire hx-wire--run" pathLength="1" d="M200 0 V40 Q200 70 260 70 H540 Q600 70 600 100 V140" />
            <path class="hx-wire hx-wire--run" pathLength="1" d="M600 0 V140" />
            <path class="hx-wire hx-wire--run" pathLength="1" d="M1000 0 V40 Q1000 70 940 70 H660 Q600 70 600 100 V140" />
          </svg>
          <span class="hx-sym__root">
            <span class="hx-sym__ring"></span><span class="hx-sym__ring hx-sym__ring--b"></span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 5 5M8.5 11h5M11 8.5v5"/></svg>
          </span>
        </div>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 6.2.5  TESTIMONIALS WALL ═══
       King Kong-style video testimonials.
       - One large video on top with quote + caption overlay
       - Carousel of thumbnails below; click switches active video
       - Each video auto-pauses when switching
       - Poster image shows until user clicks play (performance + privacy)
       ─────────────────────────────────────────────────────────────────────── -->
  <?php
  // ───────────────────────────────────────────────────────────────────────────
  // TESTIMONIALS — edit this array directly.
  //   - video_url:  MP4 from WP Media Library
  //   - poster_url: a JPG/PNG thumbnail shown before play.
  //   - thumb_url:  smaller thumbnail for the carousel below.
  //   - quote:      headline quote in the big card overlay (keep under ~25 words)
  //   - name / title / company: caption line under the quote (lime).
  //
  // Leave video_url empty to show only the poster (useful while you upload videos).
  // ───────────────────────────────────────────────────────────────────────────
  $testimonials = [
    [
      'name'       => 'Client Name',
      'title'      => 'Role',
      'company'    => 'Company',
      'quote'      => 'Replace this with the real client quote. Keep it under 25 words. Lead with the emotion: what was broken before, what changed after.',
      'video_url'  => '',
      'poster_url' => '',
      'thumb_url'  => '',
    ],
    [
      'name'       => 'Client Name',
      'title'      => 'Role',
      'company'    => 'Company',
      'quote'      => 'Second testimonial quote here. Different angle, same emotion.',
      'video_url'  => '',
      'poster_url' => '',
      'thumb_url'  => '',
    ],
    [
      'name'       => 'Client Name',
      'title'      => 'Role',
      'company'    => 'Company',
      'quote'      => 'Third testimonial quote here.',
      'video_url'  => '',
      'poster_url' => '',
      'thumb_url'  => '',
    ],
    [
      'name'       => 'Client Name',
      'title'      => 'Role',
      'company'    => 'Company',
      'quote'      => 'Fourth testimonial quote here.',
      'video_url'  => '',
      'poster_url' => '',
      'thumb_url'  => '',
    ],
    [
      'name'       => 'Client Name',
      'title'      => 'Role',
      'company'    => 'Company',
      'quote'      => 'Fifth testimonial quote here.',
      'video_url'  => '',
      'poster_url' => '',
      'thumb_url'  => '',
    ],
  ];
  ?>
<!--   <section class="bg-[var(--color-paper)] py-20 lg:py-24 border-b border-[rgba(26,28,41,0.05)]">
    <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8">

      
      <div class="text-center mb-12 max-w-2xl mx-auto">
        <p class="eyebrow eyebrow-blue mb-3">Testimonials</p>
        <h2 class="font-display font-bold text-3xl lg:text-4xl text-[var(--color-midnight-logic)] tracking-tight leading-tight">
          What our operators say.
        </h2>
      </div>

      
      <div id="testimonial-main" class="relative aspect-[16/9] rounded-xl overflow-hidden bg-[var(--color-midnight-logic)] mb-6 shadow-[0_24px_48px_-12px_rgba(26,28,41,0.18),0_8px_16px_-6px_rgba(26,28,41,0.08)]">

        <?php foreach ($testimonials as $i => $t): ?>
          
          <div
            class="testimonial-slide absolute inset-0 transition-opacity duration-500 <?php echo $i === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'; ?>"
            data-index="<?php echo $i; ?>"
          >
            
            <video
              class="testimonial-video absolute inset-0 w-full h-full object-cover hidden"
              preload="none"
              playsinline
              <?php if (!empty($t['poster_url'])): ?>poster="<?php echo esc_url($t['poster_url']); ?>"<?php endif; ?>
            >
              <?php if (!empty($t['video_url'])): ?>
                <source src="<?php echo esc_url($t['video_url']); ?>" type="video/mp4" />
              <?php endif; ?>
              Your browser does not support the video tag.
            </video>

            
            <div class="testimonial-poster absolute inset-0">
              <?php if (!empty($t['poster_url'])): ?>
                <img
                  src="<?php echo esc_url($t['poster_url']); ?>"
                  alt=""
                  class="absolute inset-0 w-full h-full object-cover"
                  aria-hidden="true"
                  loading="lazy"
                />
              <?php else: ?>
                
                <div class="absolute inset-0 bg-gradient-to-br from-[var(--color-deep-insight)] via-[var(--color-midnight-logic)] to-[var(--color-midnight-logic)]"></div>
                <div class="circuit-overlay" aria-hidden="true"></div>
              <?php endif; ?>

              
              <div class="absolute inset-0 bg-[var(--color-midnight-logic)]/55"></div>

              
              <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6 sm:px-10 lg:px-16">

                <blockquote class="font-display text-white text-lg sm:text-2xl lg:text-3xl xl:text-4xl leading-[1.25] tracking-tight max-w-3xl mb-6">
                  &ldquo;<?php echo esc_html($t['quote']); ?>&rdquo;
                </blockquote>

                <p class="font-body text-sm sm:text-base font-medium text-[var(--color-growth-signal)] tracking-wide mb-8">
                  <?php echo esc_html($t['name']); ?>, <?php echo esc_html($t['title']); ?>, <?php echo esc_html($t['company']); ?>
                </p>

                <?php if (!empty($t['video_url'])): ?>
                  
                  <button
                    type="button"
                    class="testimonial-play-btn group flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] hover:scale-110 transition-transform duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)] shadow-[0_8px_24px_rgba(163,203,55,0.4)]"
                    aria-label="Play testimonial video"
                  >
                    <svg class="w-7 h-7 sm:w-8 sm:h-8 ml-1" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path d="M8 5v14l11-7z" />
                    </svg>
                  </button>
                <?php else: ?>
                  
                  <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-sm bg-white/10 text-white/70 text-[11px] font-body uppercase tracking-[0.1em]">
                    Video URL not set
                  </span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      
      <div
        id="testimonial-thumbs"
        class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 lg:gap-4"
      >
        <?php foreach ($testimonials as $i => $t): ?>
          <button
            type="button"
            data-index="<?php echo $i; ?>"
            class="testimonial-thumb group relative aspect-video rounded-lg overflow-hidden transition-all duration-300 <?php echo $i === 0 ? 'ring-2 ring-[var(--color-growth-signal)] ring-offset-2 ring-offset-[var(--color-paper)]' : 'ring-1 ring-[rgba(26,28,41,0.1)] hover:ring-[var(--color-growth-signal)]/60'; ?>"
            aria-label="Watch testimonial <?php echo $i + 1; ?>"
          >
            <?php if (!empty($t['thumb_url']) || !empty($t['poster_url'])): ?>
              <img
                src="<?php echo esc_url(!empty($t['thumb_url']) ? $t['thumb_url'] : $t['poster_url']); ?>"
                alt=""
                class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                aria-hidden="true"
                loading="lazy"
              />
            <?php else: ?>
              <div class="absolute inset-0 bg-gradient-to-br from-[var(--color-deep-insight)] to-[var(--color-midnight-logic)]"></div>
            <?php endif; ?>

            
            <div class="absolute inset-0 bg-[var(--color-midnight-logic)]/30 group-hover:bg-[var(--color-midnight-logic)]/20 transition-colors duration-300"></div>

            
            <div class="absolute top-2 right-2 flex items-center justify-center w-7 h-7 rounded-full bg-white/90 text-[var(--color-midnight-logic)] shadow-md">
              <svg class="w-3 h-3 ml-0.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M8 5v14l11-7z" />
              </svg>
            </div>

            
            <div class="absolute bottom-0 left-0 right-0 px-3 py-2 bg-gradient-to-t from-[var(--color-midnight-logic)]/95 to-transparent">
              <p class="text-[10px] sm:text-xs font-body font-medium text-white uppercase tracking-[0.08em] truncate">
                <?php echo esc_html($t['name']); ?>
              </p>
            </div>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section> -->

  
  <script>
  (function() {
    const mainEl   = document.getElementById('testimonial-main');
    const thumbBar = document.getElementById('testimonial-thumbs');
    if (!mainEl || !thumbBar) return;

    const slides = mainEl.querySelectorAll('.testimonial-slide');
    const thumbs = thumbBar.querySelectorAll('.testimonial-thumb');
    if (!slides.length) return;

    let currentIdx = 0;

    // ─── Switch active slide ─────────────────────────────────────────
    function switchTo(idx) {
      if (idx === currentIdx) return;

      // Pause+reset the currently playing video (if any) and restore poster
      slides.forEach(function(slide, i) {
        const isActive = (i === idx);
        slide.classList.toggle('opacity-100', isActive);
        slide.classList.toggle('z-10',        isActive);
        slide.classList.toggle('opacity-0',   !isActive);
        slide.classList.toggle('z-0',         !isActive);
        slide.classList.toggle('pointer-events-none', !isActive);

        // Reset video state on every slide change
        const video  = slide.querySelector('.testimonial-video');
        const poster = slide.querySelector('.testimonial-poster');
        if (video && !video.classList.contains('hidden')) {
          video.pause();
          video.currentTime = 0;
          video.classList.add('hidden');
          if (poster) poster.classList.remove('hidden');
        }
      });

      // Update thumbnail ring styles
      thumbs.forEach(function(t, i) {
        const isActive = (i === idx);
        t.classList.toggle('ring-2',                                 isActive);
        t.classList.toggle('ring-[var(--color-growth-signal)]',      isActive);
        t.classList.toggle('ring-offset-2',                          isActive);
        t.classList.toggle('ring-offset-[var(--color-paper)]',       isActive);
        t.classList.toggle('ring-1',                                 !isActive);
        t.classList.toggle('ring-[rgba(26,28,41,0.1)]',              !isActive);
      });

      currentIdx = idx;
    }

    // ─── Thumb clicks ────────────────────────────────────────────────
    thumbBar.addEventListener('click', function(e) {
      const btn = e.target.closest('.testimonial-thumb');
      if (!btn) return;
      const idx = parseInt(btn.getAttribute('data-index'), 10);
      if (!isNaN(idx)) switchTo(idx);
    });

    // ─── Play button clicks (within active slide) ────────────────────
    mainEl.addEventListener('click', function(e) {
      const btn = e.target.closest('.testimonial-play-btn');
      if (!btn) return;
      const slide = btn.closest('.testimonial-slide');
      if (!slide) return;

      const video  = slide.querySelector('.testimonial-video');
      const poster = slide.querySelector('.testimonial-poster');
      if (!video) return;

      // Reveal video, hide poster, start playback
      video.classList.remove('hidden');
      if (poster) poster.classList.add('hidden');

      // play() returns a promise — silently handle autoplay rejections
      const playPromise = video.play();
      if (playPromise !== undefined) {
        playPromise.catch(function() { /* user gesture required; will retry on next click */ });
      }
    });

    // When a video ends, restore poster so the play button comes back
    slides.forEach(function(slide) {
      const video  = slide.querySelector('.testimonial-video');
      const poster = slide.querySelector('.testimonial-poster');
      if (!video) return;
      video.addEventListener('ended', function() {
        video.classList.add('hidden');
        if (poster) poster.classList.remove('hidden');
      });
    });
  })();
  </script>

<!-- ═══════════════════════════════════════════════════════════════════════ 6.5  INDUSTRIES CAROUSEL ═══
       King Kong "Success Story"-style horizontal carousel.
       - Dark background (with optional WP Media image) so cards pop
       - Each card: 3:4 portrait aspect, large title overlay, optional bg image
       - Auto-play 5s with pause on hover
       - Arrow navigation + dot indicators + native horizontal scroll on mobile
       ─────────────────────────────────────────────────────────────────────── -->
  <section class="hx-ind relative bg-[var(--color-midnight-logic)] text-white overflow-hidden py-20 lg:py-28">

    <?php if (!empty($industries_bg_url)): ?>
      <img src="<?php echo esc_url($industries_bg_url); ?>" alt="" class="absolute inset-0 w-full h-full object-cover object-center" aria-hidden="true" />
      <div class="absolute inset-0 bg-[var(--color-midnight-logic)]/80"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-[var(--color-midnight-logic)]/60 via-[var(--color-midnight-logic)]/70 to-[var(--color-midnight-logic)]/85"></div>
    <?php else: ?>
      <div class="circuit-overlay" aria-hidden="true"></div>
    <?php endif; ?>

    <div class="relative">

      <!-- Section header -->
      <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8 mb-12" data-reveal>
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6">
          <div class="max-w-2xl">
            <p class="eyebrow eyebrow-lime mb-3"><?php esc_html_e('Industries', 'eight28'); ?></p>
            <h2 class="hx-h2 font-display font-bold text-white tracking-tight leading-tight" data-split>
              <?php esc_html_e('We\'ve solved this in:', 'eight28'); ?>
            </h2>
          </div>

          <!-- Arrow controls (desktop) -->
          <div class="hidden md:flex items-center gap-3" id="ind-carousel-controls">
            <button
              type="button"
              data-action="prev"
              class="flex items-center justify-center w-12 h-12 rounded-full border border-white/25 text-white hover:border-[var(--color-growth-signal)] hover:text-[var(--color-growth-signal)] transition-colors duration-200"
              aria-label="<?php esc_attr_e('Previous', 'eight28'); ?>"
            >
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12" /><polyline points="12 19 5 12 12 5" /></svg>
            </button>
            <button
              type="button"
              data-action="next"
              class="flex items-center justify-center w-12 h-12 rounded-full border border-white/25 text-white hover:border-[var(--color-growth-signal)] hover:text-[var(--color-growth-signal)] transition-colors duration-200"
              aria-label="<?php esc_attr_e('Next', 'eight28'); ?>"
            >
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Carousel track — native horizontal scroll with snap -->
      <div
        id="ind-carousel-track"
        data-reveal
        class="flex gap-4 lg:gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-6 px-4 sm:px-6 lg:px-8 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden"
      >
        <?php foreach ($industries as $i => $ind): ?>
          <a
            href="<?php echo esc_url(eight28_url('/industries/') . '#' . $ind['slug']); ?>"
            class="ind-card group relative shrink-0 snap-start w-[78vw] sm:w-[55vw] md:w-[42vw] lg:w-[28vw] xl:w-[24vw] aspect-[3/4] rounded-xl overflow-hidden bg-[var(--color-deep-insight)] hover:scale-[1.02] transition-transform duration-500 ease-[cubic-bezier(0.34,1.4,0.64,1)]"
          >
            <?php if (!empty($ind['image'])): ?>
              <!-- Background image when URL is set -->
              <img
                src="<?php echo esc_url($ind['image']); ?>"
                alt=""
                class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110"
                aria-hidden="true"
                loading="lazy"
              />
              <!-- Dark gradient overlay for legibility -->
              <div class="absolute inset-0 bg-gradient-to-b from-[var(--color-midnight-logic)]/40 via-transparent to-[var(--color-midnight-logic)]/85"></div>
            <?php else: ?>
              <!-- Fallback: subtle gradient + brand pattern when no image -->
              <div class="absolute inset-0 bg-gradient-to-br from-[var(--color-deep-insight)] via-[var(--color-midnight-logic)] to-[var(--color-midnight-logic)]"></div>
              <div class="circuit-overlay" aria-hidden="true"></div>
            <?php endif; ?>

            <!-- Content overlay -->
            <div class="absolute inset-0 flex flex-col justify-between p-6 lg:p-7">

              <!-- TOP: number + accent line -->
              <div>
                <span class="inline-block font-display font-bold text-[10px] tracking-[0.2em] text-[var(--color-growth-signal)] mb-2">
                  <?php echo sprintf('%02d', $i + 1); ?>
                </span>
                <div class="w-10 h-px bg-[var(--color-growth-signal)] group-hover:w-16 transition-all duration-300"></div>
              </div>

              <!-- BOTTOM: title + cta arrow -->
              <div>
                <h3 class="font-display font-bold text-2xl sm:text-3xl lg:text-[2rem] text-white tracking-tight leading-[1.05] mb-4 uppercase">
                  <?php echo esc_html($ind['name']); ?>
                </h3>

                <div class="inline-flex items-center gap-2 text-[11px] font-body font-medium uppercase tracking-[0.12em] text-white/85 group-hover:text-[var(--color-growth-signal)] transition-colors">
                  <?php esc_html_e('Explore', 'eight28'); ?>
                  <svg class="w-3.5 h-3.5 transform transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                </div>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Dot indicators -->
      <div class="flex items-center justify-center gap-2 mt-6" id="ind-carousel-dots">
        <?php foreach ($industries as $i => $ind): ?>
          <button
            type="button"
            data-dot="<?php echo $i; ?>"
            class="ind-dot h-1.5 rounded-full transition-all duration-300 <?php echo $i === 0 ? 'w-8 bg-[var(--color-growth-signal)]' : 'w-1.5 bg-white/30 hover:bg-white/50'; ?>"
            aria-label="<?php echo esc_attr(sprintf(__('Go to slide %d', 'eight28'), $i + 1)); ?>"
          ></button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════════════════════════════ 6.3  POV STATEMENT ═══ -->
  <section class="hx-pov relative bg-[var(--color-deep-insight)] text-white overflow-hidden">
    <div class="hx-mesh" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="hx-pov__lines" aria-hidden="true"></div>
    <div class="hx-bigword" aria-hidden="true"><div class="hx-bigword__track"><?php for ($w = 0; $w < 8; $w++): ?><span><?php echo esc_html__('visibility', 'eight28'); ?></span><i></i><?php endfor; ?></div></div>
    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32 grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-16 items-center">
      <div class="lg:col-span-7">
        <p class="font-display font-bold text-[1.75rem] sm:text-[2.25rem] lg:text-[2.75rem] leading-[1.18] tracking-tight text-white max-w-3xl" data-reveal>
          <?php esc_html_e('Most agencies sell marketing tactics.', 'eight28'); ?><br />
          <?php printf(
            /* translators: %s = the highlighted word "visibility" */
            esc_html__('We sell %s for businesses that already deserve it.', 'eight28'),
            '<span class="hx-mark text-[var(--color-growth-signal)]">' . esc_html__('visibility', 'eight28') . '<svg viewBox="0 0 300 24" preserveAspectRatio="none" aria-hidden="true"><path d="M2 16 C80 8 200 6 298 14" pathLength="1"/></svg></span>'
          ); ?>
        </p>
        <div class="hx-rule my-10 w-16 h-px bg-[var(--color-growth-signal)]" data-reveal="scale"></div>
        <p class="font-display text-lg lg:text-xl text-white/85 leading-relaxed max-w-2xl" data-reveal>
          <?php esc_html_e('We don\'t make your business worth choosing — we make sure the market sees it\'s already worth choosing.', 'eight28'); ?>
        </p>
      </div>

      <!-- Home v2: animated Industry Intelligence Report (decorative; labels reuse existing site copy) -->
      <div class="lg:col-span-5">
        <div class="hx-report" data-inview aria-hidden="true">
          <span class="hx-report__sheet hx-report__sheet--b"></span>
          <span class="hx-report__sheet hx-report__sheet--a"></span>
          <div class="hx-report__doc">
            <div class="hx-report__top">
              <span class="hx-report__brand">828</span>
              <span class="hx-tag"><?php esc_html_e('Phase 1', 'eight28'); ?></span>
            </div>
            <p class="hx-report__title">Industry Intelligence Report</p>
            <span class="hx-report__lines"><i></i><i></i><i></i></span>
            <div class="hx-report__chart">
              <span class="hx-report__bars"><i style="--h:34%;--n:0"></i><i style="--h:48%;--n:1"></i><i style="--h:41%;--n:2"></i><i style="--h:62%;--n:3"></i><i style="--h:74%;--n:4"></i><i style="--h:90%;--n:5"></i></span>
              <svg viewBox="0 0 300 120" preserveAspectRatio="none"><path class="hx-report__area" d="M0 104 C40 98 60 92 100 82 S170 64 210 46 S270 20 300 10 V120 H0Z"/><path class="hx-report__line" pathLength="1" d="M0 104 C40 98 60 92 100 82 S170 64 210 46 S270 20 300 10"/></svg>
            </div>
            <ol class="hx-report__items">
              <?php foreach (array(__('Competitive landscape analysis', 'eight28'), __('Market positioning audit', 'eight28'), __('Ideal client framework', 'eight28'), __('Visibility gap diagnosis', 'eight28')) as $ri => $item): ?>
                <li style="--i:<?php echo (int) $ri; ?>"><b><?php echo sprintf('%02d', $ri + 1); ?></b><span><?php echo esc_html($item); ?></span><em><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="square"><path d="M5 12.5 10 17 19 7"/></svg></em></li>
              <?php endforeach; ?>
            </ol>
            <span class="hx-report__scan"></span>
          </div>
          <span class="hx-float hx-float--a"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/></svg>EN · ES</span>
          <span class="hx-float hx-float--b"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>Irvine, CA</span>
        </div>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 6.3b  ACCOUNTABILITY ═══
       Home v2 (Daniel's note): approved copy, word for word. Spanish in inc/i18n/es.php. -->
  <?php
    $hx_kses = array('strong' => array());
    $hx_plan_items = array(
      array('report', __('<strong>One plan.</strong> Everything we do traces back to what the Report found. If it doesn\'t, we don\'t do it.', 'eight28')),
      array('scale',  __('<strong>Honest measurement.</strong> If something isn\'t measured yet, we tell you. It never shows up as a zero, or as a win.', 'eight28')),
      array('key',    __('<strong>What we build is yours:</strong> website, domain, logins, ad accounts.', 'eight28')),
    );
    $hx_plan_icons = array(
      'report' => '<path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h5"/>',
      'scale'  => '<path d="M12 3v18M5 21h14M4 8h16"/><path d="m4 8-2.5 6a3 3 0 0 0 5 0zM20 8l-2.5 6a3 3 0 0 0 5 0z"/>',
      'key'    => '<circle cx="8" cy="15" r="4"/><path d="m11 12 9-9M17 6l3 3M14 9l2 2"/>',
    );
  ?>
  <section class="hx-plan relative isolate overflow-clip bg-[var(--color-paper)] py-20 lg:py-28 border-b border-[rgba(26,28,41,0.06)]">
    <div class="section-glow section-glow--tr" aria-hidden="true"></div>
    <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
      <div class="lg:col-span-5">
        <p class="hx-eyebrow eyebrow eyebrow-blue mb-4" data-reveal><i class="hx-tick" aria-hidden="true"></i><?php esc_html_e('Accountability', 'eight28'); ?></p>
        <h2 class="font-display font-bold text-3xl lg:text-5xl text-[var(--color-midnight-logic)] tracking-tight leading-[1.08]" data-split><?php esc_html_e('Every piece of work answers to the plan.', 'eight28'); ?></h2>
        <!-- The plan everything traces back to (decorative) -->
        <div class="hx-plan__doc" data-inview aria-hidden="true">
          <span class="hx-plan__sheet"></span>
          <div class="hx-plan__page">
            <span class="hx-plan__head"><b>828</b><span class="hx-tag"><?php esc_html_e('Phase 1', 'eight28'); ?></span></span>
            <p class="hx-plan__title">Industry Intelligence Report</p>
            <span class="hx-plan__lines"><i></i><i></i><i></i><i></i><i></i></span>
            <span class="hx-plan__stamp"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="square"><path d="M5 12.5 10 17 19 7"/></svg></span>
          </div>
        </div>
      </div>
      <ol class="lg:col-span-7 hx-plan__list" data-inview>
        <?php foreach ($hx_plan_items as $pi => $item): ?>
          <li class="hx-card-spot" data-reveal style="--i:<?php echo (int) $pi; ?>">
            <span class="hx-plan__wire" aria-hidden="true"><em></em></span>
            <span class="hx-plan__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square"><?php echo $hx_plan_icons[$item[0]]; ?></svg></span>
            <b class="hx-plan__n" aria-hidden="true"><?php echo sprintf('%02d', $pi + 1); ?></b>
            <p><?php echo wp_kses($item[1], $hx_kses); ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 6.3c  FRACTIONAL CMO PATH ═══
       Home v2 (Daniel's note): text link only, no button, no $1M line on Home. -->
  <section class="hx-seatpath relative isolate overflow-clip bg-[var(--color-paper-soft)] py-20 lg:py-24 border-b border-[rgba(26,28,41,0.06)]">
    <div class="section-glow section-glow--bl" aria-hidden="true"></div>
    <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
      <div class="lg:col-span-7">
        <h2 class="font-display font-bold text-3xl lg:text-5xl text-[var(--color-midnight-logic)] tracking-tight leading-[1.08] mb-7" data-split><?php esc_html_e('Need someone in the marketing seat?', 'eight28'); ?></h2>
        <p class="text-base lg:text-lg text-[var(--color-metric-steel)] leading-relaxed max-w-2xl" data-reveal><?php esc_html_e('If your business has outgrown "someone handles our marketing," but a full-time marketing executive doesn\'t make sense yet, Manuel Luna can serve as your fractional CMO. He owns the plan, keeps your team and vendors on it, and answers to you. It starts the same way: with the Report.', 'eight28'); ?></p>
        <a href="<?php echo esc_url(eight28_url('/fractional-cmo/')); ?>" class="hx-cmo-link mt-9" data-reveal><?php esc_html_e('How our fractional CMO works', 'eight28'); ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
      </div>
      <div class="lg:col-span-5 hidden sm:block">
        <div class="hx-seat hx-seat--light" data-inview aria-hidden="true">
          <svg class="hx-seat__wires" viewBox="0 0 400 400" preserveAspectRatio="none"><path pathLength="1" d="M200 200 L60 70"/><path pathLength="1" d="M200 200 L345 85"/><path pathLength="1" d="M200 200 L60 330"/><path pathLength="1" d="M200 200 L345 320"/></svg>
          <span class="hx-seat__node hx-seat__node--a"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.4"/><path d="M16 14.2c2.8.3 5 2.6 5 5.8"/></svg></span>
          <span class="hx-seat__node hx-seat__node--b"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h5"/></svg></span>
          <span class="hx-seat__node hx-seat__node--c"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square"><path d="M4 12h6l2-3 2 6 2-3h4"/><rect x="2" y="4" width="20" height="16"/></svg></span>
          <span class="hx-seat__node hx-seat__node--d"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square"><rect x="3" y="5" width="18" height="16"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span>
          <div class="hx-seat__card">
            <span class="hx-seat__mono"><span class="brand-mark"></span></span>
            <span class="hx-seat__ring"></span>
            <span class="hx-frame"><i></i><i></i><i></i><i></i></span>
            <span class="hx-seat__name">Manuel Luna<small><?php esc_html_e('Fractional CMO', 'eight28'); ?></small></span>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 6.4  CASE STUDY WALL ═══ -->
  <!-- <section id="case-studies" class="bg-[var(--color-paper-soft)] py-20 lg:py-24">
    <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12 max-w-2xl mx-auto">
        <p class="eyebrow eyebrow-blue mb-3">Case Studies</p>
        <h2 class="font-display font-bold text-3xl lg:text-4xl text-[var(--color-midnight-logic)] tracking-tight leading-tight mb-4">They built it. We made the market see it.</h2>
        <p class="text-base text-[var(--color-metric-steel)] leading-relaxed">Eight operators. Eight transformations. Real numbers in USD.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php foreach ($case_studies as $i => $cs):
          $bg_class = ($i % 2 === 0) ? 'bg-white' : 'bg-[var(--color-paper-soft)] ring-1 ring-[rgba(26,28,41,0.08)]';
        ?>
          <a href="/case-studies" class="group <?php echo $bg_class; ?> rounded-sm p-6 flex flex-col border border-[rgba(26,28,41,0.08)] hover:border-[var(--color-growth-signal)] hover:-translate-y-0.5 hover:shadow-lg transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
              <span class="text-[10px] font-body font-medium uppercase tracking-[0.15em] text-[var(--color-strategic-blue)]"><?php echo esc_html($cs['industry']); ?></span>
              <span class="text-[10px] font-body text-[var(--color-metric-steel)]"><?php echo esc_html($cs['location']); ?></span>
            </div>
            <div class="flex items-center gap-1.5 mb-4" aria-label="Phases delivered">
              <?php for ($p = 1; $p <= 5; $p++):
                $delivered = in_array($p, $cs['phases']);
                $cls = $delivered ? 'bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] border-[var(--color-growth-signal)]' : 'bg-transparent text-[rgba(26,28,41,0.35)] border-[rgba(26,28,41,0.25)]';
              ?>
                <span class="flex items-center justify-center w-6 h-6 rounded-full border text-[10px] font-body font-bold <?php echo $cls; ?>"><?php echo $p; ?></span>
              <?php endfor; ?>
            </div>
            <h3 class="font-display font-bold text-base lg:text-[17px] text-[var(--color-midnight-logic)] leading-[1.25] mb-3"><?php echo esc_html($cs['headline']); ?></h3>
            <p class="text-xs text-[var(--color-metric-steel)] leading-relaxed mb-2"><span class="font-medium text-[var(--color-midnight-logic)]">Challenge:</span> <?php echo esc_html($cs['challenge']); ?></p>
            <p class="text-xs text-[var(--color-metric-steel)] leading-relaxed mb-3"><span class="font-medium text-[var(--color-midnight-logic)]">Transformation:</span> <?php echo esc_html($cs['transformation']); ?></p>
            <div class="mt-auto pt-4 border-t border-[rgba(26,28,41,0.08)]">
              <p class="text-xs font-body font-medium text-[var(--color-midnight-logic)] leading-snug"><?php echo esc_html($cs['proof']); ?></p>
              <span class="mt-3 inline-flex items-center gap-1 text-[11px] font-body font-medium uppercase tracking-[0.08em] text-[var(--color-strategic-blue)] group-hover:text-[var(--color-growth-signal)] transition-colors">
                Read the full story
                <svg class="w-3 h-3 transform transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
              </span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="text-center mt-12">
        <a href="/case-studies" class="inline-flex items-center gap-2 bg-[var(--color-midnight-logic)] text-white px-6 py-3 rounded-sm font-body font-medium text-[12px] uppercase tracking-[0.05em] hover:bg-[var(--color-deep-insight)] transition-colors duration-200">
          See all case studies
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
        </a>
      </div>
    </div>
  </section> -->


  

  <!-- Industries carousel — continuous auto-rotation (home v2). Loops seamlessly with a
       cloned set (hidden from screen readers and tab order); pauses on hover, touch and
       keyboard focus; arrows and dots still jump between cards. Reduced motion: no auto-scroll. -->
  <script>
  (function() {
    const track    = document.getElementById('ind-carousel-track');
    const controls = document.getElementById('ind-carousel-controls');
    const dotsBar  = document.getElementById('ind-carousel-dots');
    if (!track) return;

    const originals = Array.prototype.slice.call(track.querySelectorAll('.ind-card'));
    const dots  = dotsBar ? dotsBar.querySelectorAll('.ind-dot') : [];
    const total = originals.length;
    if (total < 2) return;
    const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    originals.forEach(function(card) {
      const clone = card.cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      clone.setAttribute('tabindex', '-1');
      clone.classList.add('is-clone');
      track.appendChild(clone);
    });
    track.style.scrollSnapType = 'none';
    track.style.scrollBehavior = 'auto';

    const SPEED = 45; // px per second
    let paused = false, hold = 0, last = performance.now(), pos = track.scrollLeft, lastIdx = -1;
    function step()  { const a = originals[0].getBoundingClientRect(), b = originals[1].getBoundingClientRect(); return (b.left - a.left) || a.width; }
    function loopW() { return step() * total; }
    function wrap()  { const L = loopW(); if (track.scrollLeft >= L) track.scrollLeft -= L; }

    function updateDots() {
      const idx = Math.round((track.scrollLeft % loopW()) / step()) % total;
      if (idx === lastIdx) return;
      lastIdx = idx;
      dots.forEach(function(d, i) {
        const on = (i === idx);
        d.classList.toggle('w-8', on);
        d.classList.toggle('bg-[var(--color-growth-signal)]', on);
        d.classList.toggle('w-1.5', !on);
        d.classList.toggle('bg-white/30', !on);
      });
    }

    function frame(now) {
      const dt = Math.min(64, now - last); last = now;
      if (!reduce && !paused && now > hold && !document.hidden) {
        pos += SPEED * dt / 1000;
        const L = loopW();
        if (pos >= L) pos -= L;
        track.scrollLeft = pos;
      } else {
        wrap();
        pos = track.scrollLeft;
      }
      updateDots();
      requestAnimationFrame(frame);
    }

    function glide(to) {
      hold = performance.now() + 3000;
      const from = track.scrollLeft, t0 = performance.now(), dur = 650;
      (function anim(n) {
        const p = Math.min(1, (n - t0) / dur), e = 1 - Math.pow(1 - p, 3);
        track.scrollLeft = from + (to - from) * e;
        if (p < 1) requestAnimationFrame(anim); else { wrap(); pos = track.scrollLeft; }
      })(t0);
    }

    if (controls) controls.addEventListener('click', function(e) {
      const btn = e.target.closest('button'); if (!btn) return;
      const s = step();
      let target = Math.round(track.scrollLeft / s) * s + (btn.getAttribute('data-action') === 'next' ? s : -s);
      if (target < 0) { track.scrollLeft += loopW(); target += loopW(); }
      glide(target);
    });
    if (dotsBar) dotsBar.addEventListener('click', function(e) {
      const btn = e.target.closest('button'); if (!btn) return;
      const i = parseInt(btn.getAttribute('data-dot'), 10); if (isNaN(i)) return;
      glide(Math.floor(track.scrollLeft / loopW()) * loopW() + i * step());
    });

    track.addEventListener('mouseenter', function() { paused = true; });
    track.addEventListener('mouseleave', function() { paused = false; });
    track.addEventListener('focusin',    function() { paused = true; });
    track.addEventListener('focusout',   function() { paused = false; });
    track.addEventListener('touchstart', function() { paused = true; }, { passive: true });
    track.addEventListener('touchend',   function() { paused = false; hold = performance.now() + 3000; }, { passive: true });
    track.addEventListener('wheel',      function() { hold = performance.now() + 3000; }, { passive: true });

    requestAnimationFrame(frame);
  })();
  </script>


  <!-- ═══════════════════════════════════════════════════════════════════════ 6.6  AUTHORITY ANCHORS ═══ -->
  <section class="hx-authsec relative bg-[var(--color-midnight-logic)] text-white overflow-hidden">

    <?php if (!empty($authority_bg_url)): ?>
      <canvas class="hx-stars" aria-hidden="true"></canvas>
      <div class="absolute inset-0 bg-[var(--color-midnight-logic)]/75"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-[var(--color-midnight-logic)]/50 via-[var(--color-midnight-logic)]/60 to-[var(--color-midnight-logic)]/80"></div>
    <?php else: ?>
      <div class="circuit-overlay" aria-hidden="true"></div>
    <?php endif; ?>

    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24">
      <div class="text-center mb-14 max-w-3xl mx-auto">
        <p class="hx-eyebrow eyebrow eyebrow-lime mb-4" data-reveal><i class="hx-tick" aria-hidden="true"></i><?php esc_html_e('Authority', 'eight28'); ?></p>
        <h2 class="hx-h2 font-display font-bold text-white tracking-tight leading-tight" data-split><?php esc_html_e('Trusted by the people who train the markets we serve.', 'eight28'); ?></h2>
      </div>

      <?php
        // Same three blocks as before (names, badges, colors and text unchanged).
        $hx_authority = array(
          array('AN', 'NAVA', 'var(--color-strategic-blue)', __('Tax · Education', 'eight28'), 'Antonio Nava',
                __('Founder, NAVA Group · IRS EA · Stanford SLEO-Ed Fellow · #1 Best-Seller', 'eight28'),
                __('Mannie speaks annually at the Tax Colloquium — NAVA School of Business\'s flagship national training summit — to the Latino tax professional community gathered from across the United States.', 'eight28')),
          array('LM', 'BCA', '#7E2D3F', __('Business · Education', 'eight28'), 'Laura Elena Martinez',
                __('Founder, Business Coaching Academy (BPPE) · 24,000+ community', 'eight28'),
                __('Mannie is the marketing instructor inside Laura Elena\'s BPPE-recognized 7-week Business Coaching Academy for Latino entrepreneurs — and the annual marketing speaker at her Simposio de Negocios.', 'eight28')),
          array('HC', 'AHA', 'var(--color-deep-insight)', __('Healthcare · National', 'eight28'), __('National Healthcare Leader', 'eight28'),
                __('Arizona · MD board-certified · Women\'s health · National platforms', 'eight28'),
                __('828 builds strategic content and brand foundations for a recognized leader in women\'s cardiovascular health.', 'eight28')),
        );
      ?>
      <div class="hx-network" data-inview aria-hidden="true">
        <svg viewBox="0 0 1200 160" preserveAspectRatio="none">
          <path class="hx-nl hx-nl--1" pathLength="1" d="M600 0 V50 Q600 80 570 80 H230 Q200 80 200 110 V160"/>
          <path class="hx-nl hx-nl--2" pathLength="1" d="M600 0 V160"/>
          <path class="hx-nl hx-nl--3" pathLength="1" d="M600 0 V50 Q600 80 630 80 H970 Q1000 80 1000 110 V160"/>
          <path class="hx-nl hx-nl--run" pathLength="1" d="M600 0 V50 Q600 80 570 80 H230 Q200 80 200 110 V160"/>
          <path class="hx-nl hx-nl--run" pathLength="1" d="M600 0 V160"/>
          <path class="hx-nl hx-nl--run" pathLength="1" d="M600 0 V50 Q600 80 630 80 H970 Q1000 80 1000 110 V160"/>
        </svg>
        <span class="hx-network__hub"><span class="hx-network__ring"></span><span class="brand-mark"></span></span>
      </div>
      <div class="hx-auth grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
        <?php foreach ($hx_authority as $ai => $au): ?>
          <article class="hx-auth__card hx-card-spot" data-reveal>
            <div class="hx-auth__head">
              <span class="hx-auth__mono" style="background:<?php echo esc_attr($au[2]); ?>"><?php echo esc_html($au[0]); ?></span>
              <span class="hx-auth__badge"><?php echo esc_html($au[1]); ?></span>
              <span class="hx-auth__n" aria-hidden="true"><?php echo sprintf('%02d', $ai + 1); ?></span>
            </div>
            <div class="hx-auth__body">
              <p class="eyebrow eyebrow-lime mb-3"><?php echo esc_html($au[3]); ?></p>
              <h3 class="font-display font-bold text-xl lg:text-2xl text-white mb-3 leading-snug"><?php echo esc_html($au[4]); ?></h3>
              <p class="text-sm text-white/70 leading-relaxed mb-4"><?php echo esc_html($au[5]); ?></p>
              <p class="text-sm text-white/85 leading-relaxed"><?php echo esc_html($au[6]); ?></p>
            </div>
            <i class="hx-auth__bar" aria-hidden="true"></i>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 6.6.5  FAQ ═══ -->
  <?php get_template_part('template-parts/faq', null, array(
    'faqs'    => eight28_get_faqs('home'),
    'heading' => __('Questions operators ask before they call.', 'eight28'),
    'intro'   => __('Straight answers about how we work, what it costs and where to start.', 'eight28'),
  )); ?>


  <!-- ═══════════════════════════════════════════════════════════════════════ 6.7  FINAL CTA — "NO MORE QUIET PHONES" ═══ -->
  <section class="relative isolate overflow-clip bg-[var(--color-paper-soft)] py-20 lg:py-24">
    <div class="section-glow section-glow--bl" aria-hidden="true"></div>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

      <!-- CTA Card on dark bg with grid texture -->
      <div class="hx-final relative overflow-hidden rounded-lg bg-[var(--color-midnight-logic)] text-white px-6 sm:px-10 lg:px-16 py-14 lg:py-20 text-center shadow-[0_32px_64px_-24px_rgba(26,28,41,0.45)]" data-reveal="scale">
        <div class="hx-pattern hx-pattern--look" style="background-image:url('/wp-content/uploads/2026/05/LookAndFeel2.jpg')" aria-hidden="true"></div>
        <div class="hx-final__shade" aria-hidden="true"></div>
        <span class="hx-corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
        <span class="brand-mark brand-mark-float absolute -left-24 -bottom-28 w-[26rem] text-[var(--color-growth-signal)] opacity-[0.08]" aria-hidden="true"></span>

        <div class="relative">
          <span class="hx-phone" aria-hidden="true"><i></i><i></i><i></i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
          <p class="eyebrow eyebrow-lime mb-5"><?php esc_html_e('Tired of guessing?', 'eight28'); ?></p>

          <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight leading-[1.1] mb-6" data-split>
            <?php esc_html_e('No more quiet phones.', 'eight28'); ?>
          </h2>

          <p class="text-base lg:text-lg text-white/80 leading-relaxed max-w-2xl mx-auto mb-10">
            <?php esc_html_e('You\'ve called three agencies. Heard three pitches. Got zero answers about why the market isn\'t seeing you. We don\'t pitch. We diagnose.', 'eight28'); ?>
          </p>

          <a
            href="tel:+19497755940"
            class="cta-primary group inline-flex items-center gap-2 bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] px-7 py-4 rounded-sm font-body font-medium text-[13px] uppercase tracking-[0.05em] hover:brightness-95 transition-all duration-200"
          >
            <?php esc_html_e('Call us now', 'eight28'); ?> — (949) 775-5940
            <svg class="w-4 h-4 transform transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="5" y1="12" x2="19" y2="12" />
              <polyline points="12 5 19 12 12 19" />
            </svg>
          </a>

          <p class="mt-6 text-xs text-white/55 italic font-body">
            <?php esc_html_e('Free 30-min diagnostic · No pitch · No fluff', 'eight28'); ?>
          </p>
        </div>
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/v2-motion'); ?>

</main>

<?php get_footer(); ?>