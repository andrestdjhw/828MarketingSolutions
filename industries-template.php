<?php
/**
 * Template Name: Industries (Index)
 *
 * Per brief Section 7.4:
 *   Hero: "We've solved this in:"
 *   8 tiles, each linking to /industries/{slug}.
 *   Only restaurants ships fully at launch; others stub.
 *
 * v2 visual layer (2026-11): same copy, same anchors (#slug), same order.
 * Styles in src/pages-v3.css + shared v2 files (scope main.v2); motion in
 * template-parts/v2-motion.php.
 */

require_once get_theme_file_path('/inc/data.php');
get_header();

// ───────────────────────────────────────────────────────────────────────────
// HERO BACKGROUND IMAGE — paste a WP Media Library URL here.
// Leave as '' to use solid Midnight Logic + circuit-pattern fallback.
// ───────────────────────────────────────────────────────────────────────────
$hero_bg_url = '/wp-content/uploads/2026/05/HomePageHero-scaled.png';

$industries = eight28_get_industries();

// v2: one icon per industry (decorative), keyed by slug.
$hx_ind_icons = array(
  'home-services-and-trades'       => '<path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-5h4v5"/>',
  'restaurants'                    => '<path d="M4 16a8 8 0 0 1 16 0z"/><path d="M12 8V6M10 6h4M2 19h20"/>',
  'beauty-wellness'                => '<path d="M12 3l1.8 4.7L18.5 9.5l-4.7 1.8L12 16l-1.8-4.7L5.5 9.5l4.7-1.8z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/>',
  'janitorial-commercial'          => '<path d="M9 8h6v13H9z"/><path d="M10 8V5h4l3-2M14 5h3M9 13h6"/>',
  'retail-wholesale-manufacturing' => '<path d="M3 21V10l5 3V10l5 3V7l8 4v10z"/><path d="M7 17h2M12 17h2M17 17h2"/>',
  'financial-tax-accounting'       => '<rect x="5" y="3" width="14" height="18"/><path d="M8 7h8M8 11h2M12 11h2M16 11h0M8 15h2M12 15h2M8 18h2M12 18h4"/>',
  'healthcare-specialty'           => '<path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/><path d="M7 11h3l1.5-2.5L13 13l1.5-2H17"/>',
  'professional-services-b2b'      => '<rect x="3" y="7" width="18" height="13"/><path d="M9 7V4h6v3M3 12h18M11 12v2h2v-2"/>',
);
$hx_ind_icon = function ($slug) use ($hx_ind_icons) {
  return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square" aria-hidden="true">' . ($hx_ind_icons[$slug] ?? '') . '</svg>';
};
?>

<main class="v2 v2-ind">

  <!-- ═══════════════════════════════════════════════════════════════════════ HERO ═══ -->
  <section class="hx-ihero js-hx-hero relative bg-[var(--color-midnight-logic)] text-white overflow-hidden">

    <?php if (!empty($hero_bg_url)): ?>
      <div class="hx-pattern" style="background-image:url('<?php echo esc_url($hero_bg_url); ?>')" aria-hidden="true"></div>
      <div class="absolute inset-0 bg-[var(--color-midnight-logic)]/15"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-[var(--color-midnight-logic)]/40 via-[var(--color-midnight-logic)]/55 to-[var(--color-midnight-logic)]/75"></div>
    <?php else: ?>
      <div class="circuit-overlay" aria-hidden="true"></div>
    <?php endif; ?>
    <div class="hx-phero__shade" aria-hidden="true"></div>
    <div class="hx-spot" aria-hidden="true"></div>
    <span class="hx-corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>

    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      <div class="lg:col-span-5">
        <p class="hx-eyebrow hx-eyebrow--box eyebrow eyebrow-lime mb-6" data-reveal><i class="hx-pulse" aria-hidden="true"></i><?php esc_html_e('Industries', 'eight28'); ?></p>
        <h1 class="font-display font-bold text-[2.5rem] sm:text-6xl lg:text-[4.5rem] leading-[.98] tracking-tight text-white mb-7" data-reveal>
          <?php esc_html_e('We\'ve solved this in:', 'eight28'); ?>
        </h1>
        <div class="hx-rule mb-7 w-24 h-0.5 bg-[var(--color-growth-signal)]" aria-hidden="true"></div>
        <p class="text-lg lg:text-xl text-white/85 leading-relaxed max-w-xl" data-reveal>
          <?php esc_html_e('Eight categories. Same emotion. Same diagnosis. Different operations.', 'eight28'); ?>
        </p>
      </div>

      <!-- Mosaic: the eight industries, each a shortcut to its card below -->
      <div class="lg:col-span-7">
        <ul class="hx-mosaic" data-inview>
          <?php foreach ($industries as $i => $ind): ?>
            <li style="--i:<?php echo (int) $i; ?>">
              <a href="#<?php echo esc_attr($ind['slug']); ?>">
                <img src="<?php echo esc_url(eight28_stock_photo($ind['photo'])); ?>" alt="" loading="lazy" decoding="async" />
                <span class="hx-mosaic__n" aria-hidden="true"><?php echo sprintf('%02d', $i + 1); ?></span>
                <span class="hx-mosaic__ic" aria-hidden="true"><?php echo $hx_ind_icon($ind['slug']); ?></span>
                <span class="hx-mosaic__name"><?php echo esc_html($ind['name']); ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ GRID ═══ -->
  <section class="hx-ishow relative isolate overflow-clip bg-[var(--color-paper-soft)] py-20 lg:py-28">
    <div class="section-glow section-glow--tr" aria-hidden="true"></div>
    <span class="hx-dots" aria-hidden="true"></span>
    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

      <!-- Index (desktop): follows the industry in view -->
      <nav class="hx-iindex lg:col-span-4 lg:sticky lg:top-32 hidden lg:block" aria-label="<?php esc_attr_e('Industries', 'eight28'); ?>">
        <div class="hx-iindex__pic" aria-hidden="true">
          <?php foreach ($industries as $i => $ind): ?><span class="js-follow-pic<?php echo $i === 0 ? ' is-now' : ''; ?>" style="background-image:url('<?php echo esc_url(eight28_stock_photo($ind['photo'])); ?>')"><b><?php echo $hx_ind_icon($ind['slug']); ?></b></span><?php endforeach; ?>
          <span class="hx-frame"><i></i><i></i><i></i><i></i></span>
        </div>
        <p class="hx-iindex__head" aria-hidden="true"><span class="js-follow-n">01</span> / <?php echo sprintf('%02d', count($industries)); ?></p>
        <ol>
          <?php foreach ($industries as $i => $ind): ?>
            <li><a class="js-follow-item<?php echo $i === 0 ? ' is-now' : ''; ?>" href="#<?php echo esc_attr($ind['slug']); ?>"><b><?php echo sprintf('%02d', $i + 1); ?></b><span><?php echo esc_html($ind['name']); ?></span><i aria-hidden="true"></i></a></li>
          <?php endforeach; ?>
        </ol>
        <span class="hx-iindex__bars" aria-hidden="true"><?php foreach ($industries as $i => $ind): ?><i class="js-follow-bar<?php echo $i === 0 ? ' is-on' : ''; ?>"></i><?php endforeach; ?></span>
      </nav>

      <!-- The eight industries -->
      <div class="hx-ilist lg:col-span-8" data-follow>
        <?php foreach ($industries as $i => $ind): ?>
          <a
            data-reveal
            id="<?php echo esc_attr($ind['slug']); ?>" href="#<?php echo esc_attr($ind['slug']); ?>"
            class="hx-icard hx-card-spot scroll-mt-32<?php echo $i === 0 ? ' is-now' : ''; ?>"
          >
            <!-- Industry photo with the card number on top -->
            <div class="hx-icard__media">
              <img src="<?php echo esc_url(eight28_stock_photo($ind['photo'])); ?>" alt="" loading="lazy" decoding="async" />
              <div class="absolute inset-0 bg-gradient-to-t from-[var(--color-midnight-logic)]/75 via-[var(--color-midnight-logic)]/10 to-transparent"></div>
              <span class="hx-frame" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
              <span class="hx-icard__n" aria-hidden="true"><?php echo sprintf('%02d', $i + 1); ?></span>
              <span class="hx-icard__ic" aria-hidden="true"><?php echo $hx_ind_icon($ind['slug']); ?></span>
            </div>

            <div class="hx-icard__body">
              <h3 class="font-display font-bold text-2xl lg:text-[1.75rem] text-[var(--color-midnight-logic)] leading-tight mb-4">
                <?php echo esc_html($ind['name']); ?>
              </h3>

              <p class="text-[15px] text-[var(--color-metric-steel)] leading-relaxed">
                <?php echo esc_html($ind['copy']); ?>
              </p>

              <div class="hx-icard__foot">
                <span><?php esc_html_e('Explore the industry', 'eight28'); ?></span>
                <span class="hx-icard__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ POV BLOCK ═══ -->
  <section class="hx-ipov relative isolate overflow-clip bg-[var(--color-paper)] py-20 lg:py-28">
    <div class="section-glow section-glow--bl" aria-hidden="true"></div>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      <!-- Eight operations, one diagnosis (decorative) -->
      <div class="lg:col-span-5" aria-hidden="true">
        <div class="hx-eight" data-inview>
          <svg viewBox="0 0 300 260" preserveAspectRatio="none">
            <?php for ($k = 0; $k < 8; $k++): $x = 20 + $k * 37.1; ?>
              <path class="hx-eight__wire" pathLength="1" style="--k:<?php echo $k; ?>" d="M<?php echo $x; ?> 24 C<?php echo $x; ?> 120 150 120 150 214"/>
            <?php endfor; ?>
          </svg>
          <span class="hx-eight__nodes"><?php for ($k = 0; $k < 8; $k++): ?><i style="--k:<?php echo $k; ?>"><?php echo sprintf('%02d', $k + 1); ?></i><?php endfor; ?></span>
          <span class="hx-eight__core"><span class="hx-eight__ring"></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 5 5M8 13v-2M11 13V9M14 13v-3"/></svg></span>
        </div>
      </div>
      <div class="lg:col-span-7">
        <p class="hx-eyebrow eyebrow eyebrow-blue mb-5" data-reveal><i class="hx-tick" aria-hidden="true"></i><?php esc_html_e('Why eight, not one', 'eight28'); ?></p>
        <p class="hx-ipov__text font-display text-2xl lg:text-[2.1rem] text-[var(--color-midnight-logic)] leading-snug" data-reveal>
          <?php esc_html_e('828 doesn\'t segment by industry. We segment by emotion. These eight categories are proof the same diagnosis applies broadly — not gates the visitor must pass.', 'eight28'); ?>
        </p>
      </div>
    </div>
  </section>



  <!-- ═══════════════════════════════════════════════════════════════════════ FAQ ═══ -->
  <?php get_template_part('template-parts/faq', null, array(
    'faqs'    => eight28_get_faqs('industries'),
    'heading' => __('Questions about who we work with.', 'eight28'),
    'intro'   => __('Industries, business size and whether 828 is the right fit.', 'eight28'),
  )); ?>


  <!-- ═══════════════════════════════════════════════════════════════════════ FINAL CTA ═══ -->
  <section class="hx-endcta hx-endcta--pattern bg-[var(--color-midnight-logic)] text-white relative overflow-hidden">
    <div class="hx-pattern" style="background-image:url('/wp-content/uploads/2026/05/828Estampado2-scaled.png')" aria-hidden="true"></div>
    <div class="hx-endcta__shade" aria-hidden="true"></div>
    <span class="brand-mark brand-mark-float absolute -right-24 -bottom-28 w-[30rem] text-[var(--color-growth-signal)] opacity-[0.06]" aria-hidden="true"></span>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32 text-center">
      <span class="hx-callout__radar" aria-hidden="true"><i></i><i></i><i></i><b>01</b></span>
      <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-6xl text-white tracking-tight leading-[1.1] mb-6" data-split>
        <?php esc_html_e('Your industry isn\'t the gate. The diagnosis is.', 'eight28'); ?>
      </h2>
      <p class="text-base lg:text-lg text-white/80 leading-relaxed max-w-2xl mx-auto mb-10" data-reveal>
        <?php esc_html_e('We start every engagement with the Industry Intelligence Report — the diagnostic that tells us exactly why the market isn\'t seeing you yet.', 'eight28'); ?>
      </p>
      <a href="<?php echo esc_url(eight28_url('/contact')); ?>" data-reveal class="cta-primary hx-pulse-cta group inline-flex items-center gap-2 bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] px-7 py-4 rounded-sm font-body font-medium text-[13px] uppercase tracking-[0.05em] hover:brightness-95 transition-all duration-200">
        <?php esc_html_e('Book a Strategy Call', 'eight28'); ?>
        <svg class="w-4 h-4 transform transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
      </a>
    </div>
  </section>

  <?php get_template_part('template-parts/v2-motion'); ?>
</main>

<?php get_footer(); ?>
