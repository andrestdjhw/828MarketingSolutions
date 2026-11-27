<?php
/**
 * Template Name: How We Work
 *
 * Per brief Section 7.2:
 *   Hero: "The 828 5-Phase Ecosystem"
 *   Subhead: "How we take a business from invisible to chosen."
 *   Full-page vertical flow of all 5 phases.
 *   Callout between Phase 3 and Phase 4.
 *   Final CTA: "Start with Phase 1."
 *
 * v2 visual layer (2026-11): same copy, same order, same links. Styles in
 * src/pages-v2.css + src/pages-v2-more.css + src/home-v2*.css (scope
 * main.v2); motion in template-parts/v2-motion.php.
 */

require_once get_theme_file_path('/inc/data.php');
get_header();

// ───────────────────────────────────────────────────────────────────────────
// HERO BACKGROUND IMAGE — paste a WP Media Library URL here.
// Leave as '' to use solid Midnight Logic + circuit-pattern fallback.
// ───────────────────────────────────────────────────────────────────────────
$hero_bg_url = '/wp-content/uploads/2026/05/HomePageHero-scaled.png';

$phases = eight28_get_phases();

// Decorative icon per phase (by number).
$hx_phase_icons = array(
  1 => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 5 5M8 13v-2M11 13V9M14 13v-3"/>',
  2 => '<path d="M12 3 21 9l-9 12L3 9z"/><path d="M3 9h18M9 9l3 12 3-12"/>',
  3 => '<rect x="3" y="4" width="18" height="16"/><path d="M3 8h18M6 6h1M9 6h1M7 12h10M7 16h6"/>',
  4 => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
  5 => '<path d="M3 17 9 11l4 4 8-8"/><path d="M15 7h6v6"/>',
);
$hx_icon = function ($n) use ($hx_phase_icons) {
  return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square" aria-hidden="true">' . ($hx_phase_icons[$n] ?? '') . '</svg>';
};
// Orbit diagram: the five phases on a pentagon around the 828 core (% of the box).
$hx_orbit = array(1 => array(50, 12), 2 => array(86.1, 38.3), 3 => array(72.3, 80.7), 4 => array(27.7, 80.7), 5 => array(13.9, 38.3));
?>

<main class="v2 v2-how">

  <!-- ═══════════════════════════════════════════════════════════════════════ HERO ═══ -->
  <section class="hx-phero js-hx-hero relative bg-[var(--color-midnight-logic)] text-white overflow-hidden">

    <?php if (!empty($hero_bg_url)): ?>
      <div class="hx-pattern" style="background-image:url('<?php echo esc_url($hero_bg_url); ?>')" aria-hidden="true"></div>
      <div class="absolute inset-0 bg-[var(--color-midnight-logic)]/15"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-[var(--color-midnight-logic)]/40 via-[var(--color-midnight-logic)]/55 to-[var(--color-midnight-logic)]/75"></div>
    <?php else: ?>
      <div class="circuit-overlay" aria-hidden="true"></div>
    <?php endif; ?>
    <div class="hx-phero__shade" aria-hidden="true"></div>
    <div class="hx-spot" aria-hidden="true"></div>
    <canvas class="hx-net" aria-hidden="true"></canvas>
    <span class="hx-corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>

    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
      <div class="lg:col-span-6">
        <p class="hx-eyebrow hx-eyebrow--box eyebrow eyebrow-lime mb-6" data-reveal><i class="hx-pulse" aria-hidden="true"></i><?php esc_html_e('How We Work', 'eight28'); ?></p>
        <h1 class="font-display font-bold text-[2.5rem] sm:text-6xl lg:text-[4.5rem] leading-[.98] tracking-tight text-white mb-7" data-reveal>
          <?php esc_html_e('The 828', 'eight28'); ?> <span class="hx-shine text-[var(--color-growth-signal)]"><?php esc_html_e('5-Phase Ecosystem.', 'eight28'); ?></span>
        </h1>
        <div class="hx-rule mb-7 w-24 h-0.5 bg-[var(--color-growth-signal)]" aria-hidden="true"></div>
        <p class="text-lg lg:text-2xl text-white/85 leading-relaxed max-w-xl" data-reveal>
          <?php esc_html_e('How we take a business from invisible to chosen.', 'eight28'); ?>
        </p>
        <!-- Compact rail (mobile / tablet): the same five links -->
        <nav class="hx-rail hx-rail--compact lg:hidden" data-inview aria-label="<?php esc_attr_e('How We Work', 'eight28'); ?>">
          <span class="hx-rail__line" aria-hidden="true"><i></i></span>
          <ol>
            <?php foreach ($phases as $phase): ?>
              <li style="--i:<?php echo (int) $phase['num']; ?>"><a href="#phase-<?php echo (int) $phase['num']; ?>"><span class="hx-rail__node"><?php echo $hx_icon($phase['num']); ?></span><span class="hx-rail__n"><?php echo sprintf('%02d', $phase['num']); ?></span><span class="hx-rail__name"><?php echo esc_html($phase['name']); ?></span></a></li>
            <?php endforeach; ?>
          </ol>
        </nav>
      </div>

      <!-- Orbit: the five phases around the 828 core; each node jumps to its section -->
      <div class="lg:col-span-6 hidden lg:flex justify-center">
        <nav class="hx-orbit" data-inview aria-label="<?php esc_attr_e('How We Work', 'eight28'); ?>">
          <span class="hx-orbit__ring" aria-hidden="true"></span>
          <span class="hx-orbit__ring hx-orbit__ring--b" aria-hidden="true"></span>
          <svg class="hx-orbit__lines" viewBox="0 0 100 100" aria-hidden="true">
            <path class="hx-orbit__poly" pathLength="1" d="M50 12 L86.1 38.3 L72.3 80.7 L27.7 80.7 L13.9 38.3 Z"/>
            <path class="hx-orbit__spokes" d="M50 50 L50 12 M50 50 L86.1 38.3 M50 50 L72.3 80.7 M50 50 L27.7 80.7 M50 50 L13.9 38.3"/>
            <path class="hx-orbit__run" pathLength="1" d="M50 12 L86.1 38.3 L72.3 80.7 L27.7 80.7 L13.9 38.3 Z"/>
          </svg>
          <span class="hx-orbit__core" aria-hidden="true"><span class="hx-orbit__pulse"></span><span class="brand-mark"></span></span>
          <ol>
            <?php foreach ($phases as $phase): $pos = $hx_orbit[$phase['num']] ?? array(50, 50); ?>
              <li class="hx-orbit__node hx-orbit__node--<?php echo (int) $phase['num']; ?>" style="left:<?php echo $pos[0]; ?>%;top:<?php echo $pos[1]; ?>%;--i:<?php echo (int) $phase['num']; ?>">
                <a href="#phase-<?php echo (int) $phase['num']; ?>">
                  <span class="hx-orbit__box"><?php echo $hx_icon($phase['num']); ?><b><?php echo sprintf('%02d', $phase['num']); ?></b></span>
                  <span class="hx-orbit__name"><?php echo esc_html($phase['name']); ?></span>
                </a>
              </li>
            <?php endforeach; ?>
          </ol>
        </nav>
      </div>
    </div>
  </section>

  <!-- Process ribbon: the five phases in order, one row that rotates on its own -->
  <div class="hx-strip hx-run" aria-hidden="true">
    <div class="hx-strip__track">
      <?php for ($loop = 0; $loop < 2; $loop++): foreach ($phases as $k => $phase): ?>
        <span class="hx-strip__item"><b><?php echo sprintf('%02d', $phase['num']); ?></b><?php echo esc_html($phase['name']); ?></span><i class="hx-strip__arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"><path d="M4 12h15M14 7l5 5-5 5"/></svg></i>
      <?php endforeach; endfor; ?>
    </div>
  </div>


  <!-- ═══════════════════════════════════════════════════════════════════════ PHASES ═══ -->
  <div class="hx-phases-wrap relative">
  <!-- Side index (desktop): marks the phase in view; links to each section -->
  <nav class="hx-spy" data-spy aria-label="<?php esc_attr_e('How We Work', 'eight28'); ?>">
    <?php foreach ($phases as $phase): ?>
      <a href="#phase-<?php echo (int) $phase['num']; ?>"><b><?php echo sprintf('%02d', $phase['num']); ?></b><span><?php echo esc_html($phase['name']); ?></span></a>
    <?php endforeach; ?>
  </nav>

  <?php foreach ($phases as $i => $phase):
    $bg_alt = ($i % 2 === 0); // alternating backgrounds
    $section_bg = $bg_alt ? 'bg-[var(--color-paper)]' : 'bg-[var(--color-paper-soft)]';
  ?>
    <section id="phase-<?php echo (int) $phase['num']; ?>" class="hx-phase<?php echo $i % 2 ? ' hx-phase--flip' : ''; ?> relative isolate overflow-clip <?php echo $section_bg; ?> py-20 lg:py-28 border-b border-[rgba(26,28,41,0.05)] scroll-mt-28">
      <div class="section-glow section-glow--<?php echo $i % 2 === 0 ? 'tl' : 'br'; ?>" aria-hidden="true"></div>
      <span class="hx-phase__ghost" aria-hidden="true"><?php echo sprintf('%02d', $phase['num']); ?></span>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">

          <!-- Side: number + name (sticky on desktop) -->
          <div class="hx-phase__side lg:col-span-4 lg:sticky lg:top-28" data-reveal="left">
            <div class="hx-phase__tile">
              <span class="hx-phase__ic"><?php echo $hx_icon($phase['num']); ?></span>
              <span class="hx-phase__num"><?php echo sprintf('%02d', $phase['num']); ?></span>
            </div>
            <p class="hx-eyebrow eyebrow eyebrow-blue mb-3"><i class="hx-tick" aria-hidden="true"></i><?php echo esc_html(sprintf(__('Phase %d', 'eight28'), $phase['num'])); ?></p>
            <h2 class="hx-h2 font-display font-bold text-[var(--color-midnight-logic)] tracking-tight leading-tight mb-3" data-split>
              <?php echo esc_html($phase['name']); ?>
            </h2>
            <p class="text-sm text-[var(--color-metric-steel)] font-medium">
              <?php echo esc_html($phase['label']); ?>
            </p>
            <!-- Where this phase sits in the five -->
            <span class="hx-pmini" aria-hidden="true">
              <?php for ($p = 1; $p <= count($phases); $p++): ?><i class="<?php echo $p < $phase['num'] ? 'is-past' : ($p === $phase['num'] ? 'is-on' : ''); ?>"></i><?php endfor; ?>
            </span>
            <!-- Phase signature (decorative): one small brand illustration per phase -->
            <div class="hx-sig hx-sig--<?php echo (int) $phase['num']; ?>" data-inview aria-hidden="true">
              <span class="hx-sig__top"><i></i><i></i><i></i><b><?php echo sprintf('%02d', $phase['num']); ?> / <?php echo sprintf('%02d', count($phases)); ?></b></span>
              <div class="hx-sig__stage">
                <?php if ($phase['num'] === 1): ?>
                  <span class="hx-sig-radar"><span class="hx-sig-radar__sweep"></span><i style="--x:28%;--y:34%"></i><i style="--x:66%;--y:24%"></i><i style="--x:72%;--y:66%"></i><i style="--x:36%;--y:72%"></i><em></em></span>
                <?php elseif ($phase['num'] === 2): ?>
                  <span class="hx-sig-brand">
                    <span class="hx-sig-brand__sw"><i style="--c:#1A1C29"></i><i style="--c:#A3CB37"></i><i style="--c:#093D62"></i><i style="--c:#456D87"></i><i style="--c:#6D7A8A"></i></span>
                    <span class="hx-sig-brand__type"><b>Aa</b><span>Aa</span></span>
                    <span class="brand-mark hx-sig-brand__mark"></span>
                  </span>
                <?php elseif ($phase['num'] === 3): ?>
                  <span class="hx-sig-web"><span class="hx-sig-web__bar"><i></i><i></i><i></i><u></u></span><span class="hx-sig-web__page"><i class="w-hero"></i><i class="w-l1"></i><i class="w-l2"></i><i class="w-btn"></i><i class="w-c1"></i><i class="w-c2"></i><i class="w-c3"></i></span><em class="hx-sig-web__cursor"></em></span>
                <?php elseif ($phase['num'] === 4): ?>
                  <span class="hx-sig-rank"><span class="hx-sig-rank__search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg><i></i></span><span class="hx-sig-rank__list"><i></i><i></i><i></i><i class="is-you"></i></span></span>
                <?php else: ?>
                  <span class="hx-sig-grow"><svg viewBox="0 0 200 110" preserveAspectRatio="none"><path class="hx-sig-grow__area" d="M0 100 C30 96 50 90 80 78 S130 46 160 30 S190 10 200 6 V110 H0Z"/><path class="hx-sig-grow__line" pathLength="1" d="M0 100 C30 96 50 90 80 78 S130 46 160 30 S190 10 200 6"/></svg><span class="hx-sig-grow__bars"><i style="--h:22%"></i><i style="--h:34%"></i><i style="--h:46%"></i><i style="--h:62%"></i><i style="--h:84%"></i></span></span>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Main: content -->
          <div class="hx-phase__main lg:col-span-8 space-y-8">

            <!-- Phase photo (stock, see images/stock/CREDITS.md) -->
            <div class="hx-phase__media hx-wipe" data-reveal>
              <img src="<?php echo esc_url(eight28_stock_photo($phase['photo'])); ?>" alt="" loading="lazy" decoding="async" class="w-full h-full object-cover" />
              <div class="absolute inset-0 bg-gradient-to-r from-[var(--color-midnight-logic)]/45 via-transparent to-transparent"></div>
              <span class="hx-phase__scan" aria-hidden="true"></span>
              <span class="hx-frame" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
              <span class="hx-phase__chip" aria-hidden="true"><i></i><?php echo esc_html($phase['label']); ?></span>
              <span class="hx-phase__badge" aria-hidden="true"><?php echo $hx_icon($phase['num']); ?><b><?php echo sprintf('%02d', $phase['num']); ?></b></span>
            </div>

            <!-- Customer-voice description -->
            <div class="hx-voice" data-reveal>
              <p class="font-display text-xl lg:text-[1.75rem] text-[var(--color-midnight-logic)] leading-snug italic">
                "<?php echo esc_html($phase['voice']); ?>"
              </p>
            </div>

            <!-- What's included (bullets) -->
            <div data-reveal>
              <p class="hx-eyebrow eyebrow eyebrow-blue mb-4"><i class="hx-tick" aria-hidden="true"></i><?php esc_html_e('What\'s included', 'eight28'); ?></p>
              <ul class="hx-checks hx-checks--tiles" data-inview>
                <?php foreach ($phase['bullets'] as $bi => $b): ?>
                  <li class="hx-card-spot" style="--i:<?php echo (int) $bi; ?>">
                    <span class="hx-checks__box" aria-hidden="true"><svg viewBox="0 0 24 24"><path pathLength="1" d="M5 12.5 10 17 19 7"/></svg></span>
                    <span><?php echo esc_html($b); ?></span>
                    <em class="hx-checks__n" aria-hidden="true"><?php echo sprintf('%02d', $bi + 1); ?></em>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>

            <!-- Deliverable -->
            <div class="hx-deliv hx-card-spot" data-reveal data-inview>
              <span class="hx-deliv__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square"><path d="M6 3h9l4 4v14H6z"/><path d="M15 3v4h4"/><path d="M9 17v-3M12 17v-6M15 17v-4"/></svg></span>
              <div>
                <p class="eyebrow eyebrow-lime mb-2"><?php esc_html_e('The Deliverable', 'eight28'); ?></p>
                <p class="text-base lg:text-lg text-white leading-relaxed">
                  <?php echo esc_html($phase['deliverable']); ?>
                </p>
              </div>
              <!-- A small document that writes itself (decorative) -->
              <span class="hx-deliv__doc" aria-hidden="true"><i></i><i></i><i></i><i></i><b></b></span>
            </div>

            <!-- Timeline + Next -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="hx-meta" data-reveal>
                <span class="hx-meta__ic hx-meta__ic--clock" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"><circle cx="12" cy="12" r="9"/><path class="hx-hand" d="M12 12V7"/><path d="M12 12l3 2"/></svg></span>
                <p class="eyebrow eyebrow-blue mb-2"><?php esc_html_e('Timeline', 'eight28'); ?></p>
                <p class="text-2xl font-display font-bold text-[var(--color-midnight-logic)]">
                  <?php echo esc_html($phase['timeline']); ?>
                </p>
              </div>
              <div class="hx-meta" data-reveal>
                <span class="hx-meta__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                <p class="eyebrow eyebrow-blue mb-2"><?php esc_html_e('What comes next', 'eight28'); ?></p>
                <p class="text-sm text-[var(--color-metric-steel)] leading-relaxed">
                  <?php echo esc_html($phase['next']); ?>
                </p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>

    <?php if ($phase['num'] === 3): ?>
      <!-- ═══ Callout between Phase 3 and Phase 4 (brief 7.2) ═══ -->
      <section class="hx-callout hx-callout--split bg-[var(--color-midnight-logic)] text-white relative overflow-hidden">
        <div class="hx-pattern" style="background-image:url('/wp-content/uploads/2026/05/828Estampado2-scaled.png')" aria-hidden="true"></div>
        <div class="hx-callout__shade" aria-hidden="true"></div>
        <span class="hx-corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
          <div class="lg:col-span-7" data-reveal>
            <span class="hx-callout__stamp" aria-hidden="true"><span class="hx-callout__stamp-n">01</span><span class="hx-callout__stamp-ic"><?php echo $hx_icon(1); ?></span></span>
            <p class="font-display text-2xl lg:text-[2.35rem] text-white leading-[1.2] tracking-tight">
              <?php printf(
                /* translators: %s = the highlighted "Phase 1" */
                esc_html__('Most clients start with %s — the Industry Intelligence Report. It\'s the diagnosis before the treatment.', 'eight28'),
                '<span class="text-[var(--color-growth-signal)]">' . esc_html__('Phase 1', 'eight28') . '</span>'
              ); ?>
            </p>
            <!-- The five phases, the first one lit (decorative) -->
            <span class="hx-callout__path" aria-hidden="true">
              <?php foreach ($phases as $pp): ?><i class="<?php echo $pp['num'] === 1 ? 'is-on' : ''; ?>"><b><?php echo sprintf('%02d', $pp['num']); ?></b><?php echo esc_html($pp['name']); ?></i><?php endforeach; ?>
            </span>
          </div>
          <!-- The Report itself (decorative; labels reuse the Phase 1 copy) -->
          <div class="lg:col-span-5">
            <div class="hx-report hx-report--sm" data-inview aria-hidden="true">
              <span class="hx-report__sheet hx-report__sheet--b"></span>
              <span class="hx-report__sheet hx-report__sheet--a"></span>
              <div class="hx-report__doc">
                <div class="hx-report__top"><span class="hx-report__brand">828</span><span class="hx-tag"><?php esc_html_e('Phase 1', 'eight28'); ?></span></div>
                <p class="hx-report__title">Industry Intelligence Report</p>
                <span class="hx-report__lines"><i></i><i></i><i></i></span>
                <div class="hx-report__chart">
                  <span class="hx-report__bars"><i style="--h:34%;--n:0"></i><i style="--h:48%;--n:1"></i><i style="--h:41%;--n:2"></i><i style="--h:62%;--n:3"></i><i style="--h:74%;--n:4"></i><i style="--h:90%;--n:5"></i></span>
                  <svg viewBox="0 0 300 120" preserveAspectRatio="none"><path class="hx-report__area" d="M0 104 C40 98 60 92 100 82 S170 64 210 46 S270 20 300 10 V120 H0Z"/><path class="hx-report__line" pathLength="1" d="M0 104 C40 98 60 92 100 82 S170 64 210 46 S270 20 300 10"/></svg>
                </div>
                <ol class="hx-report__items">
                  <?php foreach ($phases[0]['bullets'] as $ri => $item): ?>
                    <li style="--i:<?php echo (int) $ri; ?>"><b><?php echo sprintf('%02d', $ri + 1); ?></b><span><?php echo esc_html($item); ?></span><em><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="square"><path d="M5 12.5 10 17 19 7"/></svg></em></li>
                  <?php endforeach; ?>
                </ol>
                <span class="hx-report__scan"></span>
              </div>
            </div>
          </div>
        </div>
      </section>
    <?php endif; ?>
  <?php endforeach; ?>
  </div>



  <!-- ═══════════════════════════════════════════════════════════════════════ FAQ ═══ -->
  <?php get_template_part('template-parts/faq', null, array(
    'faqs'    => eight28_get_faqs('how'),
    'heading' => __('Questions about the process.', 'eight28'),
    'intro'   => __('What each phase involves, how long it takes and where to start.', 'eight28'),
  )); ?>


  <!-- ═══════════════════════════════════════════════════════════════════════ FINAL CTA ═══ -->
  <section class="hx-endcta bg-[var(--color-midnight-logic)] text-white relative overflow-hidden">
    <div class="hx-mesh" aria-hidden="true"><i></i><i></i><i></i></div>
    <span class="hx-endcta__ghost" aria-hidden="true">01</span>
    <span class="brand-mark brand-mark-float absolute -right-24 -bottom-28 w-[30rem] text-[var(--color-growth-signal)] opacity-[0.06]" aria-hidden="true"></span>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32 text-center">
      <span class="hx-callout__radar" aria-hidden="true"><i></i><i></i><i></i><b>01</b></span>
      <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-6xl text-white tracking-tight leading-[1.1] mb-6" data-split>
        <?php esc_html_e('Start with', 'eight28'); ?> <span class="text-[var(--color-growth-signal)]"><?php esc_html_e('Phase 1.', 'eight28'); ?></span>
      </h2>
      <p class="text-base lg:text-lg text-white/80 leading-relaxed max-w-2xl mx-auto mb-10" data-reveal>
        <?php esc_html_e('The Industry Intelligence Report is the diagnostic gate. We figure out exactly why the market isn\'t seeing you — and the order to fix it.', 'eight28'); ?>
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
