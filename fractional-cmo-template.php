<?php
/**
 * Template Name: Fractional CMO
 *
 * EN /fractional-cmo/ · ES /es/director-de-marketing-fraccional/ (slug map in inc/i18n.php).
 *
 * Copy: inc/content/fractional-cmo.php — APPROVED (Manuel, 2026-11-06), EN + ES,
 * word for word, section order fixed. Only layout/visuals are ours (Daniel's note).
 * One lime button per page: "Get your Industry Intelligence Report".
 * Visuals carry no new claims and no numbers as proof; their few labels reuse
 * words already in the approved copy or elsewhere on the site.
 *
 * PHOTOS: real photos only, never stock faces. When 828 sends them, put the
 * URLs in $cmo_photos below; until then the frames show Manuel's monogram.
 */

$cmo = require get_theme_file_path('/inc/content/fractional-cmo.php');
require_once get_theme_file_path('/inc/data.php');
get_header();

$L  = function_exists('eight28_lang') ? eight28_lang() : 'en';
$es = $L === 'es';
$b  = function ($i) use ($cmo, $L) { return $cmo['blocks'][$i][$L]; };

// Approved copy may carry <strong>, <a> and the sr-only span; nothing else.
$tx = function ($s) {
  return wp_kses($s, array('strong' => array(), 'span' => array('class' => array()), 'a' => array('href' => array())));
};

// Real photos go here (Manuel with an owner / Manuel's portrait).
$cmo_photos = array('hero' => '', 'portrait' => '');

// The Report has no page of its own on this site: Phase 1 lives on How We Work.
$link_url = function ($path) {
  if ($path === '/industry-intelligence-report/') return eight28_url('/how-we-work/') . '#phase-1';
  return eight28_url($path);
};
$cta_url   = eight28_url('/contact/');
$cta_label = $es ? 'Solicite su Informe de Inteligencia de Industria' : 'Get your Industry Intelligence Report';

$arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
$check = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="square" aria-hidden="true"><path d="M5 12.5 10 17 19 7"/></svg>';
$cross = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="square" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>';
$icon  = function ($name) {
  $p = array(
    'compass'  => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/>',
    'shield'   => '<path d="M12 3 4 6v6c0 4.5 3.4 8.2 8 9 4.6-.8 8-4.5 8-9V6z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
    'calendar' => '<rect x="3" y="5" width="18" height="16"/><path d="M3 10h18M8 3v4M16 3v4"/>',
    'report'   => '<path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h5"/>',
    'cycle'    => '<path d="M20 11a8 8 0 0 0-14.6-4.4L4 8"/><path d="M4 3v5h5M4 13a8 8 0 0 0 14.6 4.4L20 16"/><path d="M20 21v-5h-5"/>',
    'team'     => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.4"/><path d="M16 14.2c2.8.3 5 2.6 5 5.8"/>',
    'pick'     => '<path d="M4 12h6l2-3 2 6 2-3h4"/><rect x="2" y="4" width="20" height="16"/>',
    'key'      => '<circle cx="8" cy="15" r="4"/><path d="m11 12 9-9M17 6l3 3M14 9l2 2"/>',
    'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/>',
    'heart'    => '<path d="M12 20s-7-4.4-9-9a4.8 4.8 0 0 1 9-3 4.8 4.8 0 0 1 9 3c-2 4.6-9 9-9 9z"/>',
    'pause'    => '<circle cx="12" cy="12" r="9"/><path d="M10 9v6M14 9v6"/>',
    'phone'    => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
    'seat'     => '<path d="M7 3h10v9H7z"/><path d="M5 12h14v3H5zM7 15v6M17 15v6"/>',
    'plane'    => '<path d="M10.5 13.5 3 11l1.5-1.5 7 .5L16 5.5a2.1 2.1 0 0 1 3 3L14.5 13l.5 7L13.5 21.5 11 14z"/>',
    'medal'    => '<circle cx="12" cy="15" r="6"/><path d="M8.5 3 12 9l3.5-6M12 12.5v5"/>',
    'cap'      => '<path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c3 2.5 9 2.5 12 0v-5"/>',
    'form'     => '<rect x="4" y="3" width="16" height="18"/><path d="M8 8h8M8 12h8M8 16h5"/>',
    'chat'     => '<path d="M4 4h16v12H9l-5 4z"/><path d="M8 9h8M8 12h5"/>',
    'mega'     => '<path d="M3 10v4h4l7 5V5L7 10z"/><path d="M17 9a4 4 0 0 1 0 6"/>',
    'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
    'camera'   => '<rect x="3" y="7" width="18" height="13"/><path d="M8 7l2-3h4l2 3"/><circle cx="12" cy="13.5" r="3.5"/>',
    'pen'      => '<path d="M14 6l4 4-9 9H5v-4z"/><path d="m12 8 4 4"/>',
    'building' => '<path d="M4 21V5l8-2v18M12 8h8v13"/><path d="M7 8h2M7 12h2M7 16h2M15 12h2M15 16h2M2 21h20"/>',
    'person'   => '<circle cx="12" cy="7" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/><path d="m12 13-1.5 3L12 21l1.5-5z"/>',
  );
  return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
};

$hero  = $b(0);  $fam   = $b(1);  $da    = $b(2);  $start = $b(3);  $month = $b(4);
$man   = $b(5);  $fit   = $b(6);  $cmp   = $b(7);  $plain = $b(8);  $faq   = $b(9);  $end = $b(10);

$month_icons = array('calendar', 'report', 'cycle', 'team', 'pick', 'key');
$plain_icons = array('globe', 'heart', 'pause', 'phone');
$step_icons  = array('form', 'chat', 'report', 'seat');

// Industries named in "A good fit" (photos already used across the site).
$fit_inds = array();
foreach (eight28_get_industries() as $ind) {
  if (in_array($ind['slug'] ?? '', array('home-services-and-trades', 'restaurants', 'professional-services-b2b'), true)) $fit_inds[] = $ind;
}
$fit_icons = array('home-services-and-trades' => 'building', 'restaurants' => 'heart', 'professional-services-b2b' => 'team');

// Ribbon words: all taken from the approved copy.
$ribbon = array($hero['eyebrow'], $da['cards'][0]['h3'], $da['cards'][1]['h3'], $start['eyebrow'], 'EN · ES', 'Manuel Luna', 'Irvine, CA');

$is_yes = function ($cell) { return in_array(trim(wp_strip_all_tags($cell)), array('Yes', 'Sí'), true); };
?>

<main class="v2 v2-cmo">

  <!-- ═══════════════════════════════════════════════════════════════════════ 1 · HERO ═══ -->
  <section class="hx-cmohero js-hx-hero relative bg-[var(--color-midnight-logic)] text-white overflow-hidden" aria-labelledby="cmo-h1">
    <div class="hx-pattern" style="background-image:url('/wp-content/uploads/2026/05/828Estampado2-scaled.png')" aria-hidden="true"></div>
    <div class="hx-mesh" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="hx-cmohero__shade" aria-hidden="true"></div>
    <div class="hx-spot" aria-hidden="true"></div>
    <canvas class="hx-net" aria-hidden="true"></canvas>
    <span class="hx-cmohero__word" aria-hidden="true">CMO</span>
    <span class="hx-corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>

    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-14 lg:pt-14 lg:pb-16 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-10 items-center">
      <div class="lg:col-span-7">
        <p class="hx-eyebrow hx-eyebrow--box eyebrow eyebrow-lime mb-5" data-reveal><i class="hx-pulse" aria-hidden="true"></i><?php echo $tx($hero['eyebrow']); ?></p>
        <h1 id="cmo-h1" class="font-display font-bold tracking-tight text-white">
          <span class="hx-cmohero__h1 block" data-split><?php echo $tx($hero['h1']); ?></span>
          <span class="hx-cmohero__sub1 block mt-4" data-reveal><?php echo $tx($hero['h1_sub']); ?></span>
        </h1>
        <div class="hx-rule my-6 w-16 h-px bg-[var(--color-growth-signal)]" data-reveal="scale"></div>
        <p class="text-[15px] lg:text-base text-white/80 leading-relaxed max-w-2xl" data-reveal><?php echo $tx($hero['sub']); ?></p>

        <div class="flex flex-wrap items-center gap-x-8 gap-y-5 mt-8" data-reveal>
          <a href="<?php echo esc_url($cta_url); ?>" class="cta-primary hx-cmo-btn group"><?php echo esc_html($cta_label); ?><?php echo $arrow; ?></a>
          <a href="<?php echo esc_url($link_url($hero['link'][0])); ?>" class="hx-cmo-link hx-cmo-link--light"><?php echo esc_html($hero['link'][1]); ?><?php echo $arrow; ?></a>
        </div>

        <div class="hx-cmotrust mt-6" data-reveal>
          <a href="https://www.bbb.org/us/ca/irvine/profile/marketing-consultant/828-marketing-solutions-llc-1126-1000164367" target="_blank" rel="noopener noreferrer" class="hx-cmotrust__bbb">
            <span class="hx-cmotrust__ic"><?php echo $icon('shield'); ?></span>
            <span><b><?php esc_html_e('BBB Accredited Business', 'eight28'); ?></b></span>
          </a>
          <span class="hx-cmotrust__chip"><i></i>EN · ES</span>
          <span class="hx-cmotrust__chip"><i></i>Irvine, CA</span>
        </div>
      </div>

      <!-- The seat: one person in the middle, the plan and the report beside it, the team wired in (decorative) -->
      <div class="lg:col-span-5 hidden sm:block">
        <div class="hx-seat hx-seat--hero" data-inview aria-hidden="true">
          <span class="hx-seat__orbit"></span>
          <span class="hx-seat__orbit hx-seat__orbit--b"></span>
          <svg class="hx-seat__wires" viewBox="0 0 400 400" preserveAspectRatio="none">
            <path pathLength="1" d="M200 200 L60 70"/><path pathLength="1" d="M200 200 L345 85"/><path pathLength="1" d="M200 200 L60 330"/><path pathLength="1" d="M200 200 L345 320"/>
          </svg>
          <span class="hx-seat__pulse hx-seat__pulse--a"></span><span class="hx-seat__pulse hx-seat__pulse--b"></span><span class="hx-seat__pulse hx-seat__pulse--c"></span><span class="hx-seat__pulse hx-seat__pulse--d"></span>
          <span class="hx-seat__node hx-seat__node--a"><?php echo $icon('team'); ?></span>
          <span class="hx-seat__node hx-seat__node--b"><?php echo $icon('report'); ?></span>
          <span class="hx-seat__node hx-seat__node--c"><?php echo $icon('pick'); ?></span>
          <span class="hx-seat__node hx-seat__node--d"><?php echo $icon('calendar'); ?></span>
          <div class="hx-seat__card">
            <?php if ($cmo_photos['hero']): ?>
              <span class="hx-seat__photo" style="background-image:url('<?php echo esc_url($cmo_photos['hero']); ?>')"></span>
            <?php else: ?>
              <span class="hx-seat__mono"><span class="brand-mark"></span></span>
            <?php endif; ?>
            <span class="hx-seat__ring"></span>
            <span class="hx-frame"><i></i><i></i><i></i><i></i></span>
            <span class="hx-seat__name">Manuel Luna<small><?php echo $tx($hero['eyebrow']); ?></small></span>
          </div>
          <!-- the plan (top-left) and the monthly report (bottom-right) -->
          <span class="hx-seat__doc hx-seat__doc--plan"><b>828</b><em class="hx-tag"><?php echo $tx($start['eyebrow']); ?></em><i></i><i></i><i></i></span>
          <span class="hx-seat__doc hx-seat__doc--report"><b>EN · ES</b><span class="hx-seat__bars"><i style="--h:40%"></i><i style="--h:62%"></i><i style="--h:48%"></i><i style="--h:80%"></i><i style="--h:92%"></i></span></span>
        </div>
      </div>
    </div>

    <!-- One-row ribbon, rotates on its own (words from the approved copy) -->
    <div class="hx-strip hx-run relative" aria-hidden="true">
      <div class="hx-strip__track">
        <?php for ($loop = 0; $loop < 4; $loop++): foreach ($ribbon as $k => $word): ?>
          <span class="hx-strip__item"><b><?php echo sprintf('%02d', $k + 1); ?></b><?php echo esc_html(wp_strip_all_tags($word)); ?></span><i class="hx-strip__dot"></i>
        <?php endforeach; endfor; ?>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 2 · SOUND FAMILIAR? ═══ -->
  <section class="hx-cmofam relative isolate overflow-clip bg-[var(--color-paper-soft)] py-20 lg:py-28 border-b border-[rgba(26,28,41,0.06)]">
    <div class="section-glow section-glow--tr" aria-hidden="true"></div>
    <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
      <div class="lg:col-span-5 lg:sticky lg:top-32 self-start">
        <h2 class="font-display font-bold text-4xl lg:text-6xl text-[var(--color-midnight-logic)] tracking-tight leading-[1.02]" data-split><?php echo $tx($fam['h2']); ?></h2>

        <div class="hx-cmofam__seat mt-10" data-reveal>
          <span class="hx-cmofam__chair"><?php echo $icon('seat'); ?><i></i></span>
          <p class="font-display font-bold text-xl lg:text-2xl leading-snug text-white"><?php echo $tx($fam['after']); ?></p>
        </div>
      </div>
      <ol class="lg:col-span-7 hx-cmofam__list">
        <?php foreach ($fam['list'] as $i => $line): ?>
          <li data-reveal style="--i:<?php echo (int) $i; ?>">
            <b><?php echo sprintf('%02d', $i + 1); ?></b>
            <span><?php echo $tx($line); ?></span>
            <i class="hx-cmofam__sig" aria-hidden="true"><em></em><em></em><em></em></i>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 3 · DIRECTION + ACCOUNTABILITY ═══ -->
  <section class="hx-cmoda relative isolate overflow-clip bg-[var(--color-paper)] py-20 lg:py-28">
    <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-end mb-14">
        <h2 class="lg:col-span-7 font-display font-bold text-3xl lg:text-5xl text-[var(--color-midnight-logic)] tracking-tight leading-[1.08]" data-split><?php echo $tx($da['h2']); ?></h2>
        <p class="lg:col-span-5 text-base lg:text-lg text-[var(--color-metric-steel)] leading-relaxed" data-reveal><?php echo $tx($da['intro']); ?></p>
      </div>
      <div class="hx-cmoda__pair">
        <?php foreach ($da['cards'] as $ci => $card): ?>
          <article class="hx-cmoda__card<?php echo $ci ? ' hx-cmoda__card--dark' : ''; ?> hx-card-spot" data-reveal data-tilt>
            <span class="hx-cmoda__wm" aria-hidden="true"><?php echo $icon($ci ? 'shield' : 'compass'); ?></span>
            <div class="hx-cmoda__top">
              <span class="hx-cmoda__ic" aria-hidden="true"><?php echo $icon($ci ? 'shield' : 'compass'); ?></span>
              <?php if (!$ci): ?>
                <!-- the order to do things in: first, then, later -->
                <span class="hx-cmoda__viz hx-cmoda__viz--order" data-inview aria-hidden="true"><i></i><i></i><i></i></span>
              <?php else: ?>
                <!-- one report, every piece checked against the plan -->
                <span class="hx-cmoda__viz hx-cmoda__viz--report" data-inview aria-hidden="true"><em><?php echo $check; ?></em><em><?php echo $check; ?></em><em><?php echo $check; ?></em><u></u></span>
              <?php endif; ?>
            </div>
            <h3 class="font-display font-bold text-2xl lg:text-3xl tracking-tight mb-6"><?php echo $tx($card['h3']); ?></h3>
            <ul>
              <?php foreach ($card['list'] as $li): ?><li><i aria-hidden="true"></i><span><?php echo $tx($li); ?></span></li><?php endforeach; ?>
            </ul>
          </article>
        <?php endforeach; ?>
        <span class="hx-cmoda__one" aria-hidden="true"><span class="brand-mark"></span><i></i></span>
      </div>
      <p class="hx-cmonote mt-10" data-reveal><span aria-hidden="true"><?php echo $icon('report'); ?></span><?php echo $tx($da['after']); ?></p>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 4 · HOW IT STARTS ═══ -->
  <section class="hx-cmostart relative isolate overflow-clip bg-[var(--color-paper-soft)] py-20 lg:py-28 border-y border-[rgba(26,28,41,0.06)]">
    <div class="section-glow section-glow--bl" aria-hidden="true"></div>
    <span class="hx-cmostart__num" aria-hidden="true">01</span>
    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-end mb-16">
        <div class="lg:col-span-6">
          <p class="hx-eyebrow eyebrow eyebrow-blue mb-6" data-reveal><i class="hx-tick" aria-hidden="true"></i><?php echo $tx($start['eyebrow']); ?></p>
          <h2 class="font-display font-bold text-3xl lg:text-5xl text-[var(--color-midnight-logic)] tracking-tight leading-[1.08]" data-split><?php echo $tx($start['h2']); ?></h2>
        </div>
        <p class="lg:col-span-6 text-base lg:text-lg text-[var(--color-metric-steel)] leading-relaxed" data-reveal><?php echo $tx($start['body']); ?></p>
      </div>
      <ol class="hx-cmosteps" data-inview>
        <?php foreach ($start['cards'] as $si => $step): ?>
          <li class="<?php echo $si === count($start['cards']) - 1 ? 'is-seat' : ''; ?>" style="--i:<?php echo (int) $si; ?>">
            <span class="hx-cmosteps__node"><?php echo sprintf('%02d', $si + 1); ?></span>
            <div class="hx-cmosteps__card hx-card-spot" data-reveal>
              <span class="hx-cmosteps__ic" aria-hidden="true"><?php echo $icon($step_icons[$si] ?? 'report'); ?></span>
              <h3 class="font-display font-bold text-lg lg:text-xl tracking-tight mb-3"><?php echo $tx($step[0]); ?></h3>
              <p class="text-[15px] leading-relaxed"><?php echo $tx($step[1]); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
      <?php foreach ($start['links'] as $lk): ?>
        <a href="<?php echo esc_url($link_url($lk[0])); ?>" class="hx-cmo-link mt-12" data-reveal><?php echo esc_html($lk[1]); ?><?php echo $arrow; ?></a>
      <?php endforeach; ?>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 5 · EVERY MONTH ═══ -->
  <section class="hx-cmomonth relative bg-[var(--color-midnight-logic)] text-white overflow-hidden py-20 lg:py-28">
    <div class="hx-pattern" style="background-image:url('/wp-content/uploads/2026/05/EstampadoFooter828-scaled.png')" aria-hidden="true"></div>
    <div class="hx-cmomonth__shade" aria-hidden="true"></div>
    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
      <div class="lg:col-span-4 lg:sticky lg:top-32">
        <h2 class="font-display font-bold text-3xl lg:text-5xl tracking-tight leading-[1.08] mb-10" data-split><?php echo $tx($month['h2']); ?></h2>
        <!-- The monthly report: what was done, what changed, what isn't measured yet (decorative) -->
        <div class="hx-mreport" data-inview aria-hidden="true">
          <span class="hx-mreport__sheet"></span>
          <div class="hx-mreport__page">
            <span class="hx-mreport__head"><b>828</b><span class="hx-mreport__lang"><i class="is-on">EN</i><i>ES</i></span></span>
            <span class="hx-mreport__weeks"><?php for ($w = 1; $w <= 4; $w++): ?><i class="<?php echo $w === 4 ? 'is-on' : ''; ?>"></i><?php endfor; ?></span>
            <span class="hx-mreport__chart"><?php foreach (array(34, 52, 45, 66, 78, 88) as $n => $h): ?><i style="--h:<?php echo $h; ?>%;--n:<?php echo $n; ?>"></i><?php endforeach; ?></span>
            <span class="hx-mreport__rows">
              <i><em><?php echo $check; ?></em><u></u></i>
              <i><em><?php echo $check; ?></em><u></u></i>
              <i class="is-open"><em></em><u></u></i>
            </span>
          </div>
          <span class="hx-mreport__badge"><?php echo $icon('calendar'); ?></span>
        </div>
      </div>
      <ul class="lg:col-span-8 hx-cmomonth__grid">
        <?php foreach ($month['list'] as $mi => $item): ?>
          <li class="hx-card-spot" data-reveal style="--i:<?php echo (int) $mi; ?>">
            <span class="hx-cmomonth__ic"><?php echo $icon($month_icons[$mi] ?? 'report'); ?></span>
            <b class="hx-cmomonth__n"><?php echo sprintf('%02d', $mi + 1); ?></b>
            <p><?php echo $tx($item); ?></p>
            <i class="hx-cmomonth__bar" aria-hidden="true"></i>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 6 · MANUEL LUNA ═══ -->
  <section class="hx-cmoman relative isolate overflow-clip bg-[var(--color-paper)] py-20 lg:py-28">
    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
      <div class="lg:col-span-5 hx-cmoman__side">
        <div class="hx-cmoman__frame" data-reveal data-tilt>
          <?php if ($cmo_photos['portrait']): ?>
            <span class="hx-cmoman__photo" role="img" aria-label="<?php echo esc_attr($man['photo'][0]); ?>" style="background-image:url('<?php echo esc_url($cmo_photos['portrait']); ?>')"></span>
          <?php else: ?>
            <span class="hx-cmoman__mono" aria-hidden="true"><b>ML</b><span class="brand-mark"></span></span>
          <?php endif; ?>
          <span class="hx-cmoman__scan" aria-hidden="true"></span>
          <span class="hx-frame" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
          <span class="hx-cmoman__tag" aria-hidden="true"><i></i>Manuel Luna · CEO</span>
        </div>
        <ul class="hx-cmoman__creds" aria-hidden="true" data-reveal>
          <li><?php echo $icon('cap'); ?>Cal State LA</li>
          <li><?php echo $icon('plane'); ?><?php echo $es ? 'Piloto' : 'Pilot'; ?></li>
          <li><?php echo $icon('medal'); ?>Ironman</li>
          <li><?php echo $icon('globe'); ?>EN · ES</li>
        </ul>
      </div>
      <div class="lg:col-span-7">
        <h2 class="font-display font-bold text-3xl lg:text-5xl text-[var(--color-midnight-logic)] tracking-tight leading-[1.08] mb-8" data-split><?php echo $tx($man['h2']); ?></h2>
        <?php foreach ($man['body'] as $pi => $para): ?>
          <p class="<?php echo $pi ? 'text-base text-[var(--color-metric-steel)]' : 'hx-cmoman__lead font-display text-lg lg:text-xl text-[var(--color-midnight-logic)]'; ?> leading-relaxed mb-6" data-reveal><?php echo $tx($para); ?></p>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 7 · WHO IT'S FOR ═══ -->
  <section class="hx-cmofit relative isolate overflow-clip bg-[var(--color-paper-soft)] py-20 lg:py-28 border-y border-[rgba(26,28,41,0.06)]">
    <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-end mb-14">
        <h2 class="lg:col-span-6 font-display font-bold text-3xl lg:text-5xl text-[var(--color-midnight-logic)] tracking-tight leading-[1.08]" data-split><?php echo $tx($fit['h2']); ?></h2>
        <!-- Where the seat starts to make sense: $1M+ (the figure is in the approved copy) -->
        <div class="lg:col-span-6 hx-meter" data-inview aria-hidden="true">
          <span class="hx-meter__track"><i class="hx-meter__fill"></i><i class="hx-meter__mark"><b>$1M+</b></i></span>
          <span class="hx-meter__ticks"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
        </div>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <?php foreach ($fit['cards'] as $fi => $card): ?>
          <article class="hx-cmofit__card <?php echo $fi ? 'hx-cmofit__card--no lg:col-span-5' : 'lg:col-span-7'; ?>" data-reveal>
            <header><span><?php echo $fi ? $cross : $check; ?></span><h3 class="font-display font-bold text-xl lg:text-2xl tracking-tight"><?php echo $tx($card['h3']); ?></h3></header>
            <ul>
              <?php foreach ($card['list'] as $li): ?><li><i aria-hidden="true"><?php echo $fi ? $cross : $check; ?></i><span><?php echo $tx($li); ?></span></li><?php endforeach; ?>
            </ul>
          </article>
        <?php endforeach; ?>
      </div>
      <?php if ($fit_inds): ?>
        <!-- The kind of operators named in "A good fit" (links to the Industries page) -->
        <ul class="hx-cmofit__inds mt-6">
          <?php foreach ($fit_inds as $ii => $ind): ?>
            <li data-reveal style="--i:<?php echo (int) $ii; ?>">
              <a href="<?php echo esc_url(eight28_url('/industries/') . '#' . $ind['slug']); ?>">
                <span class="hx-cmofit__pic" style="background-image:url('<?php echo esc_url($ind['image']); ?>')" aria-hidden="true"></span>
                <span class="hx-cmofit__ic" aria-hidden="true"><?php echo $icon($fit_icons[$ind['slug']] ?? 'building'); ?></span>
                <span class="hx-cmofit__name"><?php echo esc_html($ind['name']); ?><?php echo $arrow; ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <p class="hx-cmonote mt-8" data-reveal><span aria-hidden="true"><?php echo $icon('compass'); ?></span><?php echo $tx($fit['after']); ?></p>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 8 · COMPARISON ═══ -->
  <section class="hx-cmocmp relative isolate overflow-clip bg-[var(--color-paper)] py-20 lg:py-28">
    <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="font-display font-bold text-3xl lg:text-5xl text-[var(--color-midnight-logic)] tracking-tight leading-[1.08] mb-12 max-w-3xl" data-split><?php echo $tx($cmp['h2']); ?></h2>
      <div class="hx-cmocmp__scroll" data-reveal tabindex="0" role="region" aria-label="<?php echo esc_attr(wp_strip_all_tags($cmp['h2'])); ?>">
        <table class="hx-cmocmp__table">
          <thead><tr>
            <?php foreach ($cmp['table']['head'] as $hi => $th): ?>
              <th scope="col"<?php echo $hi === 3 ? ' class="is-828"' : ''; ?>>
                <?php if ($hi === 1): ?><span class="hx-cmocmp__hic" aria-hidden="true"><?php echo $icon('building'); ?></span><?php endif; ?>
                <?php if ($hi === 2): ?><span class="hx-cmocmp__hic" aria-hidden="true"><?php echo $icon('person'); ?></span><?php endif; ?>
                <?php if ($hi === 3): ?><span class="hx-cmocmp__badge" aria-hidden="true"><span class="brand-mark"></span></span><?php endif; ?>
                <?php echo $tx($th); ?>
              </th>
            <?php endforeach; ?>
          </tr></thead>
          <tbody>
            <?php foreach ($cmp['table']['rows'] as $row): ?>
              <tr>
                <?php foreach ($row as $ri => $cell): ?>
                  <?php if ($ri === 0): ?><th scope="row"><?php echo $tx($cell); ?></th>
                  <?php else: ?><td data-label="<?php echo esc_attr(wp_strip_all_tags($cmp['table']['head'][$ri])); ?>"<?php echo $ri === 3 ? ' class="is-828"' : ''; ?>><?php if ($ri === 3 || $is_yes($cell)): ?><i class="hx-cmocmp__ok" aria-hidden="true"><?php echo $check; ?></i><?php endif; ?><?php echo $tx($cell); ?></td><?php endif; ?>
                <?php endforeach; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 9 · PLAIN ANSWERS ═══ -->
  <section class="hx-cmoplain relative bg-[var(--color-deep-insight)] text-white overflow-hidden py-20 lg:py-28">
    <div class="hx-pattern hx-pattern--look" style="background-image:url('/wp-content/uploads/2026/05/LookAndFeel2.jpg')" aria-hidden="true"></div>
    <div class="hx-cmoplain__shade" aria-hidden="true"></div>
    <div class="hx-mesh" aria-hidden="true"><i></i><i></i><i></i></div>
    <canvas class="hx-stars" aria-hidden="true"></canvas>
    <span class="hx-cmoplain__wm" aria-hidden="true">EN · ES</span>
    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="font-display font-bold text-3xl lg:text-5xl tracking-tight leading-[1.08] mb-14 max-w-3xl" data-split><?php echo $tx($plain['h2']); ?></h2>
      <ul class="hx-cmoplain__grid">
        <?php foreach ($plain['list'] as $pi => $item): ?>
          <li class="hx-card-spot" data-reveal style="--i:<?php echo (int) $pi; ?>">
            <span class="hx-cmoplain__ic"><?php echo $icon($plain_icons[$pi] ?? 'globe'); ?></span>
            <p><?php echo $tx($item); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════ 10 · FAQ ═══ -->
  <?php get_template_part('template-parts/faq', null, array(
    'faqs'    => array_map(function ($it) { return array('q' => $it[0], 'a' => $it[1]); }, $faq['items']),
    'heading' => $faq['h2'],
  )); ?>


  <!-- ═══════════════════════════════════════════════════════════════════════ 11 · START WITH THE DIAGNOSIS ═══ -->
  <section class="relative isolate overflow-clip bg-[var(--color-paper-soft)] py-20 lg:py-24">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="hx-final relative overflow-hidden bg-[var(--color-midnight-logic)] text-white px-6 sm:px-10 lg:px-16 py-14 lg:py-20 text-center shadow-[0_32px_64px_-24px_rgba(26,28,41,0.45)]" data-reveal="scale">
        <div class="hx-pattern hx-pattern--look" style="background-image:url('/wp-content/uploads/2026/05/LookAndFeel2.jpg')" aria-hidden="true"></div>
        <div class="hx-final__shade" aria-hidden="true"></div>
        <span class="hx-corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
        <div class="hx-callout__radar" aria-hidden="true"><i></i><i></i><i></i></div>
        <div class="relative">
          <span class="hx-cmoend__seal" aria-hidden="true"><span class="brand-mark"></span></span>
          <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight leading-[1.1] mb-6" data-split><?php echo $tx($end['h2']); ?></h2>
          <p class="text-base lg:text-lg text-white/80 leading-relaxed max-w-2xl mx-auto mb-10"><?php echo $tx($end['body']); ?></p>
          <a href="<?php echo esc_url($cta_url); ?>" class="cta-primary hx-cmo-btn group"><?php echo esc_html($cta_label); ?><?php echo $arrow; ?></a>
        </div>
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/v2-motion'); ?>

</main>

<?php get_footer(); ?>
