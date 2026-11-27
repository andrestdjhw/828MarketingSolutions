<?php
/**
 * Template Name: Case Studies
 *
 * Per brief Section 7.1:
 *   Hero: "Real businesses. Real transformations. No marketing speak."
 *   Filter bar by industry.
 *   Same card layout as homepage 6.4 — all 8 launch cards.
 *   Final CTA same as homepage 6.7.
 *
 * v2 visual layer (2026-11): same copy, same order, same links and the same
 * filter behaviour. Styles in src/pages-v2.css + src/home-v2*.css (scope
 * main.v2); motion in template-parts/v2-motion.php.
 */

require_once get_theme_file_path('/inc/data.php');
get_header();

// ───────────────────────────────────────────────────────────────────────────
// HERO BACKGROUND IMAGE — paste a WP Media Library URL here.
// Leave as '' to use solid Midnight Logic + circuit-pattern fallback.
// ───────────────────────────────────────────────────────────────────────────
$hero_bg_url = '/wp-content/uploads/2026/05/HomePageHero-scaled.png';

$case_studies = eight28_get_case_studies();

// Unique industries for the filter bar (in order they appear in case studies)
$filter_industries = [];
foreach ($case_studies as $cs) {
  if (!isset($filter_industries[$cs['industry_slug']])) {
    $filter_industries[$cs['industry_slug']] = $cs['industry'];
  }
}
?>

<main class="v2 v2-cases">

  <!-- ═══════════════════════════════════════════════════════════════════════ HERO ═══ -->
  <?php
    // v2 case wall: the eight case cards in three columns that drift up and
    // down (decorative, aria-hidden; the real cards are in the grid below).
    $hx_cols = array(array(), array(), array());
    foreach ($case_studies as $i => $cs) $hx_cols[$i % 3][] = array($i, $cs);
    $hx_trend = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square" aria-hidden="true"><path d="M3 17 9 11l4 4 8-8"/><path d="M15 7h6v6"/></svg>';
  ?>
  <section class="hx-chero js-hx-hero relative bg-[var(--color-midnight-logic)] text-white overflow-hidden">
    <?php if (!empty($hero_bg_url)): ?>
      <div class="hx-pattern hx-pattern--faint" style="background-image:url('<?php echo esc_url($hero_bg_url); ?>')" aria-hidden="true"></div>
    <?php endif; ?>
    <div class="hx-mesh" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="hx-spot" aria-hidden="true"></div>
    <canvas class="hx-net" aria-hidden="true"></canvas>
    <span class="hx-corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>

    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 pt-20 pb-6 lg:py-24">
        <p class="hx-eyebrow hx-eyebrow--box eyebrow eyebrow-lime mb-6" data-reveal><i class="hx-pulse" aria-hidden="true"></i><?php esc_html_e('Case Studies', 'eight28'); ?></p>
        <h1 class="font-display font-bold text-[2.5rem] sm:text-6xl lg:text-[4.25rem] leading-[.98] tracking-tight text-white mb-7" data-reveal>
          <?php esc_html_e('Real businesses. Real transformations. No marketing speak.', 'eight28'); ?>
        </h1>
        <div class="hx-rule mb-7 w-24 h-0.5 bg-[var(--color-growth-signal)]" aria-hidden="true"></div>
        <p class="text-lg lg:text-xl text-white/85 leading-relaxed max-w-xl mb-8" data-reveal>
          <?php esc_html_e('Eight operators. Eight visibility transformations. All metrics in USD.', 'eight28'); ?>
        </p>
        <!-- Industry chips: jump to the grid already filtered (same filter as the bar) -->
        <ul class="hx-chips" data-reveal>
          <?php foreach ($filter_industries as $slug => $name): ?>
            <li><button type="button" data-hx-filter="<?php echo esc_attr($slug); ?>"><i aria-hidden="true"></i><?php echo esc_html($name); ?></button></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="lg:col-span-6 relative" aria-hidden="true">
        <div class="hx-wall">
          <div class="hx-wall__plane">
            <?php foreach ($hx_cols as $ci => $col): ?>
              <div class="hx-wall__col hx-wall__col--<?php echo $ci; ?>">
                <div class="hx-wall__track">
                  <?php for ($r = 0; $r < 2; $r++): foreach ($col as $entry): list($n, $cs) = $entry; ?>
                    <div class="hx-wcard">
                      <span class="hx-wcard__media"><img src="<?php echo esc_url(eight28_stock_photo($cs['photo'])); ?>" alt="" loading="lazy" decoding="async" /><b><?php echo sprintf('%02d', $n + 1); ?></b></span>
                      <span class="hx-wcard__phases"><?php for ($p = 1; $p <= 5; $p++): ?><i class="<?php echo in_array($p, $cs['phases']) ? 'is-on' : ''; ?>"></i><?php endfor; ?></span>
                      <span class="hx-wcard__ind"><?php echo esc_html($cs['industry']); ?></span>
                      <span class="hx-wcard__proof"><?php echo $hx_trend; ?><?php echo esc_html($cs['proof']); ?></span>
                    </div>
                  <?php endforeach; endfor; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Results ribbon (one row, rotates on its own; the same lines are on each card below) -->
    <div class="hx-tape hx-run relative" aria-hidden="true">
      <div class="hx-tape__track">
        <?php for ($loop = 0; $loop < 2; $loop++): foreach ($case_studies as $i => $cs): ?>
          <span><b><?php echo sprintf('%02d', $i + 1); ?></b><?php echo $hx_trend; ?><?php echo esc_html($cs['proof']); ?></span><i class="hx-run__sep"></i>
        <?php endforeach; endfor; ?>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ FILTER BAR ═══ -->
  <section class="hx-filter bg-[var(--color-paper-soft)] border-b border-[rgba(26,28,41,0.06)] sticky top-20 lg:top-24 z-30 backdrop-blur-sm">
    <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-4">
      <div class="flex items-center gap-2 overflow-x-auto" id="cs-filter-bar">
        <button
          type="button"
          data-filter="all"
          class="cs-filter-btn px-4 py-2 rounded-sm text-[11px] font-body font-medium uppercase tracking-[0.08em] border border-[var(--color-midnight-logic)] bg-[var(--color-midnight-logic)] text-white whitespace-nowrap transition-all duration-150"
        >
          <?php esc_html_e('All', 'eight28'); ?>
        </button>
        <?php foreach ($filter_industries as $slug => $name): ?>
          <button
            type="button"
            data-filter="<?php echo esc_attr($slug); ?>"
            class="cs-filter-btn px-4 py-2 rounded-sm text-[11px] font-body font-medium uppercase tracking-[0.08em] border border-[rgba(26,28,41,0.15)] bg-white text-[var(--color-midnight-logic)] whitespace-nowrap hover:border-[var(--color-midnight-logic)] transition-all duration-150"
          >
            <?php echo esc_html($name); ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ GRID ═══ -->
  <section class="hx-cases relative isolate overflow-clip bg-[var(--color-paper-soft)] py-12 lg:py-20">
    <div class="section-glow section-glow--tl" aria-hidden="true"></div>
    <span class="hx-dots" aria-hidden="true"></span>
    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8">
      <div id="cs-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($case_studies as $i => $cs): ?>
          <div class="cs-card" data-reveal data-industry="<?php echo esc_attr($cs['industry_slug']); ?>">
            <a href="<?php echo esc_url(eight28_url('/contact?client=' . sprintf('case-%02d', $i + 1))); ?>" class="hx-case hx-card-spot group">
              <i class="hx-case__bar" aria-hidden="true"></i>
              <!-- Industry photo (generic stock — case studies are anonymized) -->
              <div class="hx-case__media">
                <img src="<?php echo esc_url(eight28_stock_photo($cs['photo'])); ?>" alt="" loading="lazy" decoding="async" />
                <div class="absolute inset-0 bg-gradient-to-t from-[var(--color-midnight-logic)]/85 via-[var(--color-midnight-logic)]/10 to-transparent"></div>
                <span class="hx-case__n" aria-hidden="true"><?php echo sprintf('%02d', $i + 1); ?></span>
                <div class="hx-case__over">
                  <span class="hx-case__ind"><?php echo esc_html($cs['industry']); ?></span>
                  <span class="hx-case__loc"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg><?php echo esc_html($cs['location']); ?></span>
                </div>
                <!-- Phases delivered (1–5) -->
                <div class="hx-case__phases" aria-hidden="true">
                  <?php for ($p = 1; $p <= 5; $p++): ?><span class="<?php echo in_array($p, $cs['phases']) ? 'is-on' : ''; ?>"><?php echo $p; ?></span><?php endfor; ?>
                </div>
              </div>
              <div class="hx-case__body">
                <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] leading-[1.25] mb-5"><?php echo esc_html($cs['headline']); ?></h3>
                <div class="hx-case__ba">
                  <p class="text-xs text-[var(--color-metric-steel)] leading-relaxed"><span class="hx-case__lbl"><?php esc_html_e('Challenge:', 'eight28'); ?></span> <?php echo esc_html($cs['challenge']); ?></p>
                  <span class="hx-case__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                  <p class="text-xs text-[var(--color-metric-steel)] leading-relaxed"><span class="hx-case__lbl hx-case__lbl--after"><?php esc_html_e('Transformation:', 'eight28'); ?></span> <?php echo esc_html($cs['transformation']); ?></p>
                </div>
                <div class="hx-case__proof">
                  <span class="hx-case__proof-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"><path d="M3 17 9 11l4 4 8-8"/><path d="M15 7h6v6"/></svg></span>
                  <p class="text-xs font-body font-medium text-[var(--color-midnight-logic)] leading-snug"><?php echo esc_html($cs['proof']); ?></p>
                </div>
                <span class="hx-case__more">
                  <?php esc_html_e('Read the full story', 'eight28'); ?>
                  <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                </span>
              </div>
            </a>
          </div>
        <?php endforeach; ?>

        <!-- Brand filler tile: completes the last row of the 3-col grid
             (8 cards). Desktop only; hidden by the filter script below. -->
        <div class="cs-filler hidden lg:block" data-reveal>
          <a href="<?php echo esc_url(eight28_url('/contact')); ?>" class="hx-filler group relative flex flex-col justify-end h-full min-h-[320px] overflow-hidden bg-[var(--color-midnight-logic)] p-8 text-white">
            <div class="hx-pattern" style="background-image:url('/wp-content/uploads/2026/05/828Estampado2-scaled.png')" aria-hidden="true"></div>
            <span class="hx-callout__radar" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="brand-mark brand-mark-float absolute -right-12 -top-10 w-80 text-[var(--color-growth-signal)] opacity-[0.14] transition-opacity duration-500 group-hover:opacity-[0.22]" aria-hidden="true"></span>
            <h3 class="relative font-display font-bold text-2xl leading-tight mb-5 max-w-[16rem]"><?php esc_html_e('Want to be the next transformation?', 'eight28'); ?></h3>
            <span class="relative inline-flex items-center gap-2 text-[12px] font-body font-medium uppercase tracking-[0.08em] text-[var(--color-growth-signal)]">
              <?php esc_html_e('Book a Strategy Call', 'eight28'); ?>
              <svg class="w-3.5 h-3.5 transform transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
            </span>
          </a>
        </div>
      </div>

      <!-- Empty state -->
      <p id="cs-empty" class="hidden text-center py-12 text-base text-[var(--color-metric-steel)]">
        <?php esc_html_e('No case studies match this filter yet. Try another industry or view all.', 'eight28'); ?>
      </p>
    </div>
  </section>



  <!-- ═══════════════════════════════════════════════════════════════════════ FAQ ═══ -->
  <?php get_template_part('template-parts/faq', null, array(
    'faqs'    => eight28_get_faqs('cases'),
    'heading' => __('Questions about our results.', 'eight28'),
    'intro'   => __('How we measure, what the numbers mean and what to expect for your business.', 'eight28'),
  )); ?>


  <!-- ═══════════════════════════════════════════════════════════════════════ FINAL CTA ═══ -->
  <section class="hx-endcta bg-[var(--color-midnight-logic)] text-white relative overflow-hidden">
    <div class="hx-mesh" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="hx-pov__lines" aria-hidden="true"></div>
    <span class="brand-mark brand-mark-float absolute -right-24 -bottom-28 w-[30rem] text-[var(--color-growth-signal)] opacity-[0.06]" aria-hidden="true"></span>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32 text-center">
      <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-6xl text-white tracking-tight leading-[1.1] mb-6" data-split><?php esc_html_e('Want to be the next transformation?', 'eight28'); ?></h2>
      <p class="text-base lg:text-lg text-white/80 leading-relaxed max-w-2xl mx-auto mb-10" data-reveal><?php esc_html_e('We\'ll show you what the market is actually seeing about your business right now — and what to do about it. No pitch. No fluff. Just the diagnosis.', 'eight28'); ?></p>
      <a href="<?php echo esc_url(eight28_url('/contact')); ?>" data-reveal class="cta-primary hx-pulse-cta group inline-flex items-center gap-2 bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] px-7 py-4 rounded-sm font-body font-medium text-[13px] uppercase tracking-[0.05em] hover:brightness-95 transition-all duration-200">
        <?php esc_html_e('Book a Strategy Call', 'eight28'); ?>
        <svg class="w-4 h-4 transform transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
      </a>
    </div>
  </section>

  <?php get_template_part('template-parts/v2-motion'); ?>
</main>

<!-- ─── Filter bar interactivity (vanilla JS, no React mount needed) ─── -->
<script>
(function() {
  var bar = document.getElementById('cs-filter-bar');
  var cards = document.querySelectorAll('.cs-card');
  var emptyEl = document.getElementById('cs-empty');
  if (!bar) return;

  // v2: hero chips click the matching filter, then scroll to the grid
  document.querySelectorAll("[data-hx-filter]").forEach(function(chip) {
    chip.addEventListener("click", function() {
      var target = bar.querySelector('[data-filter="' + chip.getAttribute("data-hx-filter") + '"]');
      if (target) target.click();
      var grid = document.getElementById("cs-grid");
      if (grid) grid.scrollIntoView({ behavior: "smooth", block: "start" });
    });
  });

  bar.addEventListener('click', function(e) {
    var btn = e.target.closest('button.cs-filter-btn');
    if (!btn) return;
    var filter = btn.getAttribute('data-filter');

    // Toggle active styles
    bar.querySelectorAll('.cs-filter-btn').forEach(function(b) {
      b.classList.remove('bg-[var(--color-midnight-logic)]', 'text-white');
      b.classList.add('bg-white', 'text-[var(--color-midnight-logic)]', 'border-[rgba(26,28,41,0.15)]');
      b.classList.remove('border-[var(--color-midnight-logic)]');
    });
    btn.classList.remove('bg-white', 'text-[var(--color-midnight-logic)]', 'border-[rgba(26,28,41,0.15)]');
    btn.classList.add('bg-[var(--color-midnight-logic)]', 'text-white', 'border-[var(--color-midnight-logic)]');

    // Filter cards
    var visible = 0;
    cards.forEach(function(card) {
      var match = (filter === 'all' || card.getAttribute('data-industry') === filter);
      card.style.display = match ? '' : 'none';
      if (match) {
        // v2: matching cards pop back in, one after another (visual only)
        card.classList.remove('is-pop'); void card.offsetWidth;
        card.style.setProperty('--pop', visible);
        card.classList.add('is-pop');
        visible++;
      }
    });
    if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);

    // The brand filler only makes sense with the full grid.
    var filler = document.querySelector('.cs-filler');
    if (filler) filler.style.display = (filter === 'all') ? '' : 'none';
  });
})();
</script>

<?php get_footer(); ?>
