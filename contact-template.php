<?php
/**
 * Template Name: Contact
 *
 * Per brief v2-Final Section 7.5:
 *   Hero headline: "Let's find out what the market is seeing."
 *   Subhead: "Book a free strategy call. No pitch. Just the diagnosis."
 *   ContactForm with growth-challenge.
 *   Below: address, phone, email, Google Maps embed.
 *
 * v2 visual layer (2026-11): same copy, same links, same React form
 * (.render-contact-form). Styles in src/pages-v3.css + shared v2 files
 * (scope main.v2); motion in template-parts/v2-motion.php.
 */

get_header();

// ───────────────────────────────────────────────────────────────────────────
// HERO BACKGROUND IMAGE — paste a WP Media Library URL here.
// Leave as '' to use solid Midnight Logic + circuit-pattern fallback.
// ───────────────────────────────────────────────────────────────────────────
$hero_bg_url = '/wp-content/uploads/2026/05/HomePageHero-scaled.png';

$hx_ic = array(
  'pin'   => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
  'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
  'mail'  => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><path d="m22 6-10 7L2 6"/>',
);
$hx_svg = function ($k, $cls = '') use ($hx_ic) {
  return '<svg class="' . esc_attr($cls) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $hx_ic[$k] . '</svg>';
};
?>

<main class="v2 v2-contact">

  <!-- ═══════════════════════════════════════════════════════════════════════
       HERO
       ═══════════════════════════════════════════════════════════════════════ -->
  <section class="hx-cohero js-hx-hero relative bg-[var(--color-midnight-logic)] text-white overflow-hidden">

    <?php if (!empty($hero_bg_url)): ?>
      <div class="hx-pattern hx-pattern--faint" style="background-image:url('<?php echo esc_url($hero_bg_url); ?>')" aria-hidden="true"></div>
    <?php else: ?>
      <div class="circuit-overlay" aria-hidden="true"></div>
    <?php endif; ?>
    <div class="hx-pattern hx-cohero__art" style="background-image:url('/wp-content/uploads/2026/05/828Estampado2-scaled.png')" aria-hidden="true"></div>
    <div class="hx-cohero__shade" aria-hidden="true"></div>
    <div class="hx-spot" aria-hidden="true"></div>
    <canvas class="hx-net" aria-hidden="true"></canvas>
    <span class="hx-corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>

    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      <div class="lg:col-span-7">
        <p class="hx-eyebrow hx-eyebrow--box eyebrow eyebrow-lime mb-6" data-reveal><i class="hx-pulse" aria-hidden="true"></i><?php esc_html_e('Contact', 'eight28'); ?></p>

        <h1 class="font-display font-bold text-[2.5rem] sm:text-6xl lg:text-[4.25rem] leading-[.98] tracking-tight text-white mb-7 max-w-3xl" data-reveal>
          <?php esc_html_e('Let\'s find out what the market is seeing.', 'eight28'); ?>
        </h1>
        <div class="hx-rule mb-7 w-24 h-0.5 bg-[var(--color-growth-signal)]" aria-hidden="true"></div>

        <p class="text-lg lg:text-xl text-white/85 leading-relaxed max-w-2xl mb-8" data-reveal>
          <?php esc_html_e('Book a free strategy call. No pitch. Just the diagnosis.', 'eight28'); ?>
        </p>

        <!-- Quick actions: the same phone, email and directions as below -->
        <div class="hx-quick" data-reveal>
          <a href="tel:+19497755940"><?php echo $hx_svg('phone'); ?><span><small><?php esc_html_e('Phone', 'eight28'); ?></small>+1 (949) 775-5940</span></a>
          <a href="mailto:manuel@828marketingsolutions.com"><?php echo $hx_svg('mail'); ?><span><small><?php esc_html_e('Email', 'eight28'); ?></small>info@828marketingsolutions.com</span></a>
          <a href="https://maps.app.goo.gl/F2Ym733cgFKYhkka6" target="_blank" rel="noopener noreferrer"><?php echo $hx_svg('pin'); ?><span><small><?php esc_html_e('Office', 'eight28'); ?></small><?php esc_html_e('Get directions', 'eight28'); ?></span></a>
        </div>
      </div>

      <!-- Signal over Irvine: three channels orbit the office (decorative) -->
      <div class="lg:col-span-5 hidden lg:flex justify-center" aria-hidden="true">
        <div class="hx-signal" data-inview>
          <span class="hx-signal__ring"></span><span class="hx-signal__ring"></span><span class="hx-signal__ring"></span>
          <span class="hx-signal__orbit">
            <i class="hx-signal__sat hx-signal__sat--a"><?php echo $hx_svg('phone'); ?></i>
            <i class="hx-signal__sat hx-signal__sat--b"><?php echo $hx_svg('mail'); ?></i>
            <i class="hx-signal__sat hx-signal__sat--c"><?php echo $hx_svg('pin'); ?></i>
          </span>
          <span class="hx-signal__core"><span class="brand-mark"></span></span>
          <span class="hx-signal__label"><?php echo $hx_svg('pin'); ?>Irvine, CA 92618</span>
        </div>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════
       CONTACT — two columns
       LEFT: office · phone · email + map. RIGHT: the form.
       On mobile the form comes first (order-*) so visitors don't have to
       scroll past the map to reach it.
       ═══════════════════════════════════════════════════════════════════════ -->
  <section class="hx-cosec relative isolate overflow-clip bg-[var(--color-paper-soft)] py-16 lg:py-24">
    <div class="section-glow section-glow--tr" aria-hidden="true"></div>
    <span class="hx-dots" aria-hidden="true"></span>
    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Columns stretch to the same height on desktop; the map fills the
           leftover space so its bottom edge lines up with the form's. -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-start lg:items-stretch">

        <!-- LEFT: contact info + map -->
        <div class="lg:col-span-5 order-2 lg:order-1 lg:flex lg:flex-col">

          <div class="mb-8">
            <p class="hx-eyebrow eyebrow eyebrow-blue mb-4" data-reveal><i class="hx-tick" aria-hidden="true"></i><?php esc_html_e('Visit Us', 'eight28'); ?></p>
            <h2 class="hx-h2 hx-h2--md font-display font-bold text-[var(--color-midnight-logic)] tracking-tight leading-tight" data-split>
              <?php esc_html_e('Our office, our team, your call away.', 'eight28'); ?>
            </h2>
          </div>

          <div class="hx-cinfo mb-6">

            <!-- Office -->
            <div class="hx-cinfo__card hx-card-spot" data-reveal>
              <span class="hx-cinfo__ic"><?php echo $hx_svg('pin'); ?></span>
              <div>
                <p class="eyebrow eyebrow-lime mb-2"><?php esc_html_e('Office', 'eight28'); ?></p>
                <address class="not-italic text-base text-[var(--color-midnight-logic)] leading-relaxed">
                  4 Venture, Suite 125<br />
                  Irvine, CA 92618
                </address>
                <a
                  href="https://maps.app.goo.gl/F2Ym733cgFKYhkka6"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="hx-cinfo__link"
                >
                  <?php esc_html_e('Get directions', 'eight28'); ?>
                  <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12" />
                    <polyline points="12 5 19 12 12 19" />
                  </svg>
                </a>
              </div>
            </div>

            <!-- Phone -->
            <div class="hx-cinfo__card hx-card-spot" data-reveal>
              <span class="hx-cinfo__ic hx-cinfo__ic--ring"><?php echo $hx_svg('phone'); ?></span>
              <div>
                <p class="eyebrow eyebrow-lime mb-2"><?php esc_html_e('Phone', 'eight28'); ?></p>
                <a
                  href="tel:+19497755940"
                  class="text-lg font-display font-bold text-[var(--color-midnight-logic)] hover:text-[var(--color-deep-insight)] transition-colors"
                >
                  +1 (949) 775-5940
                </a>
                <p class="hx-cinfo__hours text-sm text-[var(--color-metric-steel)] mt-1">
                  <i aria-hidden="true"></i><?php esc_html_e('Monday – Friday · 9:00 AM – 6:00 PM PT', 'eight28'); ?>
                </p>
              </div>
            </div>

            <!-- Email -->
            <div class="hx-cinfo__card hx-card-spot" data-reveal>
              <span class="hx-cinfo__ic"><?php echo $hx_svg('mail'); ?></span>
              <div class="min-w-0">
                <p class="eyebrow eyebrow-lime mb-2"><?php esc_html_e('Email', 'eight28'); ?></p>
                <a
                  href="mailto:manuel@828marketingsolutions.com"
                  class="text-base text-[var(--color-midnight-logic)] font-medium hover:text-[var(--color-deep-insight)] transition-colors break-all"
                >
                  info@828marketingsolutions.com
                </a>
                <p class="text-sm text-[var(--color-metric-steel)] mt-1">
                  <?php esc_html_e('We reply within one business day.', 'eight28'); ?>
                </p>
              </div>
            </div>
          </div>

          <!-- Google Map embed -->
          <div class="hx-map-frame relative w-full aspect-[4/3] lg:aspect-auto lg:flex-1 lg:min-h-[320px] overflow-hidden bg-white" data-reveal="scale">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3318.5!2d-117.7297!3d33.6539!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNCBWZW50dXJlLCBJcnZpbmUsIENBIDkyNjU2!5e0!3m2!1sen!2sus!4v1700000000000"
              width="100%"
              height="100%"
              style="border:0; position: absolute; inset: 0;"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              title="<?php esc_attr_e('828 Marketing Solutions office location', 'eight28'); ?>"
            ></iframe>
            <span class="hx-frame" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <span class="hx-map-frame__chip" aria-hidden="true"><i></i>Irvine, CA 92618</span>
          </div>
        </div>

        <!-- RIGHT: form -->
        <div class="lg:col-span-7 order-1 lg:order-2">
          <div class="mb-8">
            <p class="hx-eyebrow eyebrow eyebrow-blue mb-4" data-reveal><i class="hx-tick" aria-hidden="true"></i><?php esc_html_e('Send us a message', 'eight28'); ?></p>
            <h2 class="hx-h2 hx-h2--md font-display font-bold text-[var(--color-midnight-logic)] tracking-tight leading-tight mb-3" data-split>
              <?php esc_html_e('Tell us what you\'re working on.', 'eight28'); ?>
            </h2>
            <p class="text-base text-[var(--color-metric-steel)] leading-relaxed" data-reveal>
              <?php esc_html_e('We\'ll get back to you within one business day.', 'eight28'); ?>
            </p>
          </div>

          <div class="hx-formframe hx-formframe--light" data-reveal="scale">
            <span class="hx-radar" aria-hidden="true"><i></i><i></i><i></i><b></b></span>
            <span class="hx-formframe__corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <div class="render-contact-form"></div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/v2-motion'); ?>
</main>

<?php get_footer(); ?>
