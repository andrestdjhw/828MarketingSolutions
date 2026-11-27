<?php
/**
 * Template Name: About
 *
 * Per brief Section 7.3:
 *   Hero: "We exist because the market is bigger than your competition realizes."
 *   Manuel's POV letter (~500 words placeholder)
 *   Team grid
 *   "What we believe" 3-5 principles (placeholder)
 *   Market opportunity block ($800B / 7.7% / $102B)
 *   Authority Anchors section (full version)
 *   Final CTA
 *
 * v2 visual layer (2026-11): same copy, same order, same links. Styles in
 * src/pages-v2.css + src/home-v2*.css (scope main.v2); motion in
 * template-parts/v2-motion.php.
 */

get_header();

// ───────────────────────────────────────────────────────────────────────────
// HERO BACKGROUND IMAGE — paste a WP Media Library URL here.
// v2: the brand look-and-feel photo (stationery) instead of the numbers art.
// ───────────────────────────────────────────────────────────────────────────
$hero_bg_url = '/wp-content/uploads/2026/05/LookAndFeel2.jpg';

// ───────────────────────────────────────────────────────────────────────────
// TEAM — edit names/roles here. Photos: when Manuel provides, change `photo_url`
// from empty string to '/wp-content/uploads/2026/05/team-paulina.jpg' etc.
// Fallback: initials in circle avatar (rendered automatically when photo_url is empty)
// ───────────────────────────────────────────────────────────────────────────
$team = [
  ['name' => 'Manuel Luna',           'role' => __('Founder & CEO', 'eight28'),        'initials' => 'ML', 'photo_url' => ''],
  ['name' => 'Paulina',               'role' => __('COO', 'eight28'),                  'initials' => 'P',  'photo_url' => ''],
  ['name' => 'Eunice',                'role' => __('Director of Strategy', 'eight28'), 'initials' => 'E',  'photo_url' => ''],
  ['name' => 'Oscar',                 'role' => __('Marketing & Sales', 'eight28'),    'initials' => 'O',  'photo_url' => ''],
  ['name' => 'Valeria',               'role' => __('Content', 'eight28'),              'initials' => 'V',  'photo_url' => ''],
  ['name' => 'Angel',                 'role' => __('Editor', 'eight28'),               'initials' => 'A',  'photo_url' => ''],
  ['name' => 'Daniel',                'role' => __('Website Developer', 'eight28'),    'initials' => 'DG', 'photo_url' => ''],
  ['name' => __('Advertising', 'eight28'), 'role' => __('Paid Media', 'eight28'),     'initials' => 'AD', 'photo_url' => ''],
  ['name' => 'GMB',                   'role' => __('Local Presence', 'eight28'),       'initials' => 'GM', 'photo_url' => ''],
];

// ───────────────────────────────────────────────────────────────────────────
// PRINCIPLES — replace placeholder copy with Manuel's actual principles.
// 3-5 short principles. Keep each headline under 10 words.
// ───────────────────────────────────────────────────────────────────────────
$principles = [
  [
    'title' => __('The work comes first.', 'eight28'),
    'body'  => __('We only take on operators who have already built something real. We don\'t fix bad operations — we make great ones visible.', 'eight28'),
  ],
  [
    'title' => __('Data is the diagnosis.', 'eight28'),
    'body'  => __('Every engagement starts with Phase 1: the Industry Intelligence Report. Strategy without diagnosis is guessing.', 'eight28'),
  ],
  [
    'title' => __('Visibility, not virality.', 'eight28'),
    'body'  => __('We don\'t chase trends or viral moments. We build the system that makes the right people see you, consistently.', 'eight28'),
  ],
  [
    'title' => __('USD or nothing.', 'eight28'),
    'body'  => __('Every metric we report is normalized to US dollars. No vanity numbers. No currency tricks. Real money, real results.', 'eight28'),
  ],
  [
    'title' => __('Bilingual is not optional.', 'eight28'),
    'body'  => __('The Hispanic market thinks in two languages. So do we. Every strategy, every campaign, every report — fluent in both.', 'eight28'),
  ],
];

// Decorative icon per principle (v2, by position).
$hx_principle_icons = array(
  '<path d="M14 6l4 4-9 9H5v-4z"/><path d="m12 8 4 4"/>',
  '<path d="M4 20h16"/><path d="M7 16v-4M12 16V8M17 16v-7"/>',
  '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
  '<path d="M12 3v18M16.5 7.5c0-1.7-2-3-4.5-3s-4.5 1.3-4.5 3S9.5 10.5 12 11s4.5 1.3 4.5 3.5-2 3.5-4.5 3.5-4.5-1.3-4.5-3"/>',
  '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/>',
);
?>

<main class="v2 v2-about">

  <!-- ═══════════════════════════════════════════════════════════════════════ HERO ═══ -->
  <section class="hx-ahero js-hx-hero relative bg-[var(--color-midnight-logic)] text-white overflow-hidden">

    <div class="hx-pattern hx-ahero__art" style="background-image:url('/wp-content/uploads/2026/05/828Estampado2-scaled.png')" aria-hidden="true"></div>
    <div class="hx-mesh" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="hx-ahero__shade" aria-hidden="true"></div>
    <div class="hx-spot" aria-hidden="true"></div>
    <canvas class="hx-net" aria-hidden="true"></canvas>
    <span class="hx-corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>

    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-10 items-center">
      <div class="lg:col-span-6">
        <p class="hx-eyebrow hx-eyebrow--box eyebrow eyebrow-lime mb-6" data-reveal><i class="hx-pulse" aria-hidden="true"></i><?php esc_html_e('About', 'eight28'); ?></p>
        <h1 class="font-display font-bold text-[2.25rem] sm:text-5xl lg:text-[3.6rem] leading-[1.02] tracking-tight text-white max-w-3xl" data-reveal>
          <?php esc_html_e('We exist because the market is bigger than your competition realizes.', 'eight28'); ?>
        </h1>
        <div class="hx-rule mt-8 w-24 h-0.5 bg-[var(--color-growth-signal)]" aria-hidden="true"></div>
        <!-- Brand signature line (the same line closes the principles display) -->
        <p class="hx-ahero__sign" data-reveal><span class="brand-mark" aria-hidden="true"></span><?php esc_html_e('Connecting Intelligence with Intention.', 'eight28'); ?></p>
      </div>

      <!-- Brand composition: the look & feel photo, the 828 emblem, two tags (decorative) -->
      <div class="lg:col-span-6 hidden sm:block" aria-hidden="true">
        <div class="hx-acomp">
          <div class="hx-acomp__photo" style="background-image:url('<?php echo esc_url($hero_bg_url); ?>')">
            <span class="hx-frame"><i></i><i></i><i></i><i></i></span>
            <span class="hx-acomp__scan"></span>
          </div>
          <span class="hx-acomp__sheet"></span>
          <span class="hx-acomp__emblem"><span class="hx-acomp__ring"></span><span class="brand-mark"></span></span>
          <span class="hx-acomp__chip hx-acomp__chip--a"><i></i>Irvine, CA</span>
          <span class="hx-acomp__chip hx-acomp__chip--b"><i></i>EN · ES</span>
          <span class="hx-acomp__swatch"><i style="--c:#1A1C29"></i><i style="--c:#A3CB37"></i><i style="--c:#093D62"></i><i style="--c:#456D87"></i></span>
        </div>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ MANUEL'S POV LETTER ═══ -->
  <!-- <section class="bg-[var(--color-paper)] py-20 lg:py-24">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="mb-10">
        <p class="eyebrow eyebrow-blue mb-3">From the founder</p>
        <h2 class="font-display font-bold text-3xl lg:text-4xl text-[var(--color-midnight-logic)] tracking-tight leading-tight">
          A letter from Manuel.
        </h2>
      </div>


      <div class="space-y-5 text-base lg:text-[17px] text-[var(--color-midnight-logic)] leading-relaxed font-body">
        <p class="font-display text-xl lg:text-2xl text-[var(--color-midnight-logic)] leading-snug italic mb-2">
          [POV LETTER — Manuel writes this]
        </p>

        <p>
          [Paragraph 1 — The moment Manuel realized the agency had to exist. The pattern he kept seeing in Hispanic-market operators: they built something real, the market wasn't seeing it, and they were tired of guessing why. ~80 words.]
        </p>

        <p>
          [Paragraph 2 — Why most marketing agencies don't solve this. They sell tactics. They sell deliverables. They don't sell visibility for businesses that already deserve it. ~80 words.]
        </p>

        <p>
          [Paragraph 3 — The 5-Phase Ecosystem as the answer. Intelligence → Brand → Website → Presence → Acceleration. The diagnostic comes first. The treatment comes second. ~80 words.]
        </p>

        <p>
          [Paragraph 4 — Who 828 is for. Not segmented by industry or company size. Segmented by emotion. The operator who has outworked their competition but isn't winning the market they deserve. ~80 words.]
        </p>

        <p>
          [Paragraph 5 — The Romans 8:28 foundation. "All things work together for good when aligned with a purpose." Why this matters to the work. ~60 words.]
        </p>

        <p class="font-display font-bold text-lg text-[var(--color-midnight-logic)]">
          — Manuel Luna<br />
          <span class="font-body font-normal text-sm text-[var(--color-metric-steel)]">Founder & CEO, 828 Marketing Solutions</span>
        </p>
      </div>
    </div>
  </section> -->


  <!-- Principles ribbon: the five titles in one quiet line that rotates on its own -->
  <div class="hx-strip hx-strip--light hx-run" aria-hidden="true">
    <div class="hx-strip__track">
      <?php for ($loop = 0; $loop < 2; $loop++): foreach ($principles as $k => $p): ?>
        <span class="hx-strip__item"><b><?php echo sprintf('%02d', $k + 1); ?></b><?php echo esc_html($p['title']); ?></span><i class="hx-strip__dot"></i>
      <?php endforeach; endfor; ?>
    </div>
  </div>

  <!-- ═══════════════════════════════════════════════════════════════════════ WHAT WE BELIEVE ═══ -->
  <section class="hx-believe relative isolate overflow-clip bg-[var(--color-paper-soft)] py-20 lg:py-28">
    <div class="section-glow section-glow--tl" aria-hidden="true"></div>
    <span class="hx-dots" aria-hidden="true"></span>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center mb-14 max-w-2xl mx-auto">
        <p class="hx-eyebrow eyebrow eyebrow-blue mb-4" data-reveal><i class="hx-tick" aria-hidden="true"></i><?php esc_html_e('What we believe', 'eight28'); ?></p>
        <h2 class="hx-h2 font-display font-bold text-[var(--color-midnight-logic)] tracking-tight leading-tight" data-split>
          <?php esc_html_e('Five principles that hold the work together.', 'eight28'); ?>
        </h2>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
        <!-- Display: follows the principle in view (decorative) + the brand line -->
        <div class="lg:col-span-5 lg:sticky lg:top-32">
          <div class="hx-pdisplay" data-reveal>
            <span class="brand-mark brand-mark-float hx-pdisplay__mark" aria-hidden="true"></span>
            <div class="hx-pdisplay__top" aria-hidden="true"><span class="hx-pdisplay__lights"><i></i><i></i><i></i></span><b><span class="js-follow-n">01</span> / <?php echo sprintf('%02d', count($principles)); ?></b></div>
            <div class="hx-pdisplay__stage" aria-hidden="true">
              <span class="hx-pdisplay__ring"></span><span class="hx-pdisplay__ring hx-pdisplay__ring--b"></span>
              <?php foreach ($principles as $i => $p): ?>
                <span class="hx-pdisplay__ic js-follow-item<?php echo $i === 0 ? ' is-now' : ''; ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="square"><?php echo $hx_principle_icons[$i % 5]; ?></svg></span>
              <?php endforeach; ?>
            </div>
            <div class="hx-pdisplay__bars" aria-hidden="true"><?php foreach ($principles as $i => $p): ?><i class="js-follow-bar<?php echo $i === 0 ? ' is-on' : ''; ?>"></i><?php endforeach; ?></div>
            <!-- Brand tile line (was the 6th grid cell) -->
            <p class="hx-pdisplay__line font-display text-xl text-white leading-snug"><?php esc_html_e('Connecting Intelligence with Intention.', 'eight28'); ?></p>
          </div>
        </div>

        <!-- The five principles -->
        <ol class="hx-plist lg:col-span-7" data-follow>
          <?php foreach ($principles as $i => $p): ?>
            <li class="hx-plist__item hx-card-spot<?php echo $i === 0 ? ' is-now' : ''; ?>" data-reveal>
              <span class="hx-plist__n" aria-hidden="true"><?php echo sprintf('%02d', $i + 1); ?></span>
              <div>
                <p class="eyebrow eyebrow-lime mb-2"><?php echo esc_html(sprintf(__('Principle %02d', 'eight28'), $i + 1)); ?></p>
                <h3 class="font-display font-bold text-2xl lg:text-[1.75rem] text-[var(--color-midnight-logic)] leading-tight mb-3">
                  <?php echo esc_html($p['title']); ?>
                </h3>
                <p class="text-[15px] text-[var(--color-metric-steel)] leading-relaxed">
                  <?php echo esc_html($p['body']); ?>
                </p>
              </div>
              <span class="hx-plist__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square"><?php echo $hx_principle_icons[$i % 5]; ?></svg></span>
              <i class="hx-plist__bar" aria-hidden="true"></i>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>

      <p class="text-center text-xs text-[var(--color-metric-steel)] italic mt-10">
        <?php esc_html_e('Principles above are placeholder. Manuel writes the final version.', 'eight28'); ?>
      </p>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ TEAM GRID ═══ -->
  <section class="hx-team relative isolate overflow-clip bg-[var(--color-paper)] py-20 lg:py-28">
    <div class="section-glow section-glow--br" aria-hidden="true"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center mb-14 max-w-2xl mx-auto">
        <p class="hx-eyebrow eyebrow eyebrow-blue mb-4" data-reveal><i class="hx-tick" aria-hidden="true"></i><?php esc_html_e('The team', 'eight28'); ?></p>
        <h2 class="hx-h2 font-display font-bold text-[var(--color-midnight-logic)] tracking-tight leading-tight" data-split>
          <?php esc_html_e('The operators behind the operators.', 'eight28'); ?>
        </h2>
      </div>

      <div class="hx-crew">
        <?php foreach ($team as $mi => $member): ?>
          <div class="hx-member hx-card-spot<?php echo $mi === 0 ? ' hx-member--lead' : ''; ?>" data-reveal data-tilt>
            <div class="hx-member__strip" aria-hidden="true">
              <span class="brand-mark"></span>
              <span><?php echo sprintf('%02d / %02d', $mi + 1, count($team)); ?></span>
            </div>
            <?php if (!empty($member['photo_url'])): ?>
              <div class="hx-member__face">
                <img src="<?php echo esc_url($member['photo_url']); ?>" alt="<?php echo esc_attr($member['name']); ?>" class="w-full h-full object-cover" />
              </div>
            <?php else: ?>
              <!-- Initials avatar fallback -->
              <div class="hx-member__face hx-member__face--initials">
                <span class="hx-member__scan" aria-hidden="true"></span>
                <span class="font-display font-bold text-4xl lg:text-5xl text-[var(--color-growth-signal)]">
                  <?php echo esc_html($member['initials']); ?>
                </span>
              </div>
            <?php endif; ?>
            <div class="hx-member__text">
              <h3 class="font-display font-bold text-base lg:text-lg text-[var(--color-midnight-logic)] leading-tight mb-1">
                <?php echo esc_html($member['name']); ?>
              </h3>
              <p class="text-xs text-[var(--color-metric-steel)] uppercase tracking-[0.08em]">
                <?php echo esc_html($member['role']); ?>
              </p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ MARKET OPPORTUNITY ═══ -->
  <section class="hx-market relative bg-[var(--color-deep-insight)] text-white overflow-hidden">
    <div class="hx-mesh" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="hx-pov__lines" aria-hidden="true"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">

      <div class="text-center mb-14 max-w-3xl mx-auto">
        <p class="hx-eyebrow eyebrow eyebrow-lime mb-4" data-reveal><i class="hx-tick" aria-hidden="true"></i><?php esc_html_e('Market Opportunity', 'eight28'); ?></p>
        <h2 class="hx-h2 font-display font-bold text-white tracking-tight leading-tight" data-split>
          <?php esc_html_e('Why 828 exists, and why now.', 'eight28'); ?>
        </h2>
      </div>

      <div class="hx-stats3" data-inview>

        <div class="hx-stat" data-reveal>
          <div class="hx-stat__viz hx-stat__viz--bars" aria-hidden="true"><i style="--h:30%"></i><i style="--h:42%"></i><i style="--h:55%"></i><i style="--h:68%"></i><i style="--h:84%"></i><i style="--h:100%"></i></div>
          <p class="font-display font-bold text-5xl lg:text-6xl text-[var(--color-growth-signal)] mb-3 tracking-tight">
            <span data-count-to="800" data-count-prefix="$" data-count-suffix="B">$800B</span>
          </p>
          <h3 class="font-display font-bold text-base text-white mb-2">
            <?php esc_html_e('Hispanic-owned business contribution', 'eight28'); ?>
          </h3>
          <p class="text-sm text-white/70 leading-relaxed">
            <?php esc_html_e('Annual contribution of Hispanic-owned businesses to the US economy.', 'eight28'); ?>
          </p>
        </div>

        <div class="hx-stat" data-reveal>
          <div class="hx-stat__viz hx-stat__viz--vs" aria-hidden="true">
            <span><i style="--w:100%"></i><b>7.7%</b></span>
            <span><i style="--w:6%"></i><b>0.46%</b></span>
          </div>
          <p class="font-display font-bold text-5xl lg:text-6xl text-[var(--color-growth-signal)] mb-3 tracking-tight">
            <span data-count-to="7.7" data-count-decimals="1" data-count-suffix="%">7.7%</span>
          </p>
          <h3 class="font-display font-bold text-base text-white mb-2">
            <?php esc_html_e('Growth rate vs 0.46%', 'eight28'); ?>
          </h3>
          <p class="text-sm text-white/70 leading-relaxed">
            <?php esc_html_e('Hispanic-owned business growth rate, versus 0.46% for all US businesses.', 'eight28'); ?>
          </p>
        </div>

        <div class="hx-stat" data-reveal>
          <div class="hx-stat__viz hx-stat__viz--gapbar" aria-hidden="true">
            <span class="hx-gapbar"><i class="hx-gapbar__have"></i><i class="hx-gapbar__gap"></i></span>
            <span class="hx-gapbar__brace"><b>$102B</b></span>
          </div>
          <p class="font-display font-bold text-5xl lg:text-6xl text-[var(--color-growth-signal)] mb-3 tracking-tight">
            <span data-count-to="102" data-count-prefix="$" data-count-suffix="B">$102B</span>
          </p>
          <h3 class="font-display font-bold text-base text-white mb-2">
            <?php esc_html_e('Visibility gap', 'eight28'); ?>
          </h3>
          <p class="text-sm text-white/70 leading-relaxed">
            <?php esc_html_e('Estimated annual revenue Hispanic-market operators lose to better-marketed competitors.', 'eight28'); ?>
          </p>
        </div>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ AUTHORITY ANCHORS (FULL) ═══ -->
  <?php
    // Same three blocks as before; v2 adds the monogram/badge header used on Home.
    $hx_authority = array(
      array('AN', 'NAVA', 'var(--color-strategic-blue)', __('Tax · Education', 'eight28'), 'Antonio Nava',
            __('Founder, The NAVA Group Co · IRS Enrolled Agent · Stanford SLEO-Ed Fellow · Fellow of the National Tax Practice Institute · #1 International Best-Selling Author', 'eight28'),
            array(__('Antonio Nava is the national instructor who trains Latino tax professionals across the United States and internationally (most recently Madrid; September 2026 next).', 'eight28'),
                  __('Mannie speaks annually at the Tax Colloquium — NAVA School of Business\'s flagship national training summit — to the Latino tax professional community gathered from across the country.', 'eight28'))),
      array('LM', 'BCA', '#7E2D3F', __('Business · Education', 'eight28'), 'Laura Elena Martinez',
            __('California\'s most influential Latino business educator · Business Coaching Academy (BPPE-recognized) · Host, Simposio de Negocios · 24,000+ community', 'eight28'),
            array(__('Mannie has two ongoing roles in Laura Elena\'s ecosystem: annual speaker at the Simposio de Negocios, and marketing class instructor inside the BPPE-recognized 7-week Business Coaching Academy.', 'eight28'),
                  __('Together, the relationship reaches Latino entrepreneurs from across the state of California.', 'eight28'))),
      array('HC', 'AHA', 'var(--color-deep-insight)', __('Healthcare · National', 'eight28'), __('National Healthcare Thought Leader', 'eight28'),
            __('Arizona · MD board-certified executive · Featured in national women\'s health summits and consumer health technology platforms', 'eight28'),
            array(__('828 builds strategic content and brand foundations for a recognized national leader in women\'s cardiovascular health — supporting board governance, AI healthcare applications, and consumer-facing wellness platforms.', 'eight28'))),
    );
  ?>
  <section class="hx-authsec bg-[var(--color-midnight-logic)] text-white relative overflow-hidden">
    <canvas class="hx-stars" aria-hidden="true"></canvas>
    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">

      <div class="text-center mb-14 max-w-3xl mx-auto">
        <p class="hx-eyebrow eyebrow eyebrow-lime mb-4" data-reveal><i class="hx-tick" aria-hidden="true"></i><?php esc_html_e('Authority', 'eight28'); ?></p>
        <h2 class="hx-h2 font-display font-bold text-white tracking-tight leading-tight" data-split>
          <?php esc_html_e('Trusted by the people who train the markets we serve.', 'eight28'); ?>
        </h2>
      </div>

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
              <?php foreach ($au[6] as $pi => $para): ?>
                <p class="text-sm text-white/85 leading-relaxed<?php echo $pi < count($au[6]) - 1 ? ' mb-3' : ''; ?>"><?php echo esc_html($para); ?></p>
              <?php endforeach; ?>
            </div>
            <i class="hx-auth__bar" aria-hidden="true"></i>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ FINAL CTA ═══ -->
  <section class="hx-endcta hx-endcta--pattern bg-[var(--color-midnight-logic)] text-white relative overflow-hidden border-t border-white/10">
    <div class="hx-pattern" style="background-image:url('/wp-content/uploads/2026/05/828Estampado2-scaled.png')" aria-hidden="true"></div>
    <div class="hx-endcta__shade" aria-hidden="true"></div>
    <span class="hx-callout__radar hx-callout__radar--big" aria-hidden="true"><i></i><i></i><i></i></span>
    <span class="brand-mark brand-mark-float absolute -right-24 -bottom-28 w-[30rem] text-[var(--color-growth-signal)] opacity-[0.06]" aria-hidden="true"></span>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32 text-center">
      <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-6xl text-white tracking-tight leading-[1.1] mb-6" data-split>
        <?php esc_html_e('Ready to find out what the market is actually seeing?', 'eight28'); ?>
      </h2>
      <p class="text-base lg:text-lg text-white/80 leading-relaxed max-w-2xl mx-auto mb-10" data-reveal>
        <?php esc_html_e('No pitch. No fluff. Just the diagnosis.', 'eight28'); ?>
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
