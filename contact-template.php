<?php
/**
 * Template Name: Contact
 *
 * Per brief v2-Final Section 7.5:
 *   Hero headline: "Let's find out what the market is seeing."
 *   Subhead: "Book a free strategy call. No pitch. Just the diagnosis."
 *   ContactForm with growth-challenge.
 *   Below: address, phone, email, Google Maps embed.
 */

get_header();

// ───────────────────────────────────────────────────────────────────────────
// HERO BACKGROUND IMAGE — paste a WP Media Library URL here.
// Leave as '' to use solid Midnight Logic + circuit-pattern fallback.
// ───────────────────────────────────────────────────────────────────────────
$hero_bg_url = '/wp-content/uploads/2026/05/HomePageHero-scaled.png';
?>

<main>

  <!-- ═══════════════════════════════════════════════════════════════════════
       HERO
       ═══════════════════════════════════════════════════════════════════════ -->
  <section class="relative bg-[var(--color-midnight-logic)] text-white overflow-hidden">

    <?php if (!empty($hero_bg_url)): ?>
      <img src="<?php echo esc_url($hero_bg_url); ?>" alt="" class="hero-bg absolute inset-0 w-full h-full object-cover object-center" aria-hidden="true" />
      <div class="absolute inset-0 bg-[var(--color-midnight-logic)]/15"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-[var(--color-midnight-logic)]/40 via-[var(--color-midnight-logic)]/55 to-[var(--color-midnight-logic)]/75"></div>
    <?php else: ?>
      <div class="circuit-overlay" aria-hidden="true"></div>
    <?php endif; ?>

    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24 text-center">
      <p class="eyebrow eyebrow-lime mb-5" data-reveal><?php esc_html_e('Contact', 'eight28'); ?></p>

      <h1 class="font-display font-bold text-[2.25rem] sm:text-5xl lg:text-[3.5rem] leading-[1.05] tracking-tight text-white mb-6 max-w-3xl mx-auto" data-reveal>
        <?php esc_html_e('Let\'s find out what the market is seeing.', 'eight28'); ?>
      </h1>

      <p class="text-lg lg:text-xl text-white/85 leading-relaxed max-w-2xl mx-auto" data-reveal>
        <?php esc_html_e('Book a free strategy call. No pitch. Just the diagnosis.', 'eight28'); ?>
      </p>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════
       CONTACT — two columns
       LEFT: office · phone · email + map. RIGHT: the form.
       On mobile the form comes first (order-*) so visitors don't have to
       scroll past the map to reach it.
       ═══════════════════════════════════════════════════════════════════════ -->
  <section class="relative isolate overflow-clip bg-[var(--color-paper-soft)] py-16 lg:py-24">
    <div class="section-glow section-glow--tr" aria-hidden="true"></div>
    <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Columns stretch to the same height on desktop; the map fills the
           leftover space so its bottom edge lines up with the form's. -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-start lg:items-stretch">

        <!-- LEFT: contact info + map -->
        <div class="lg:col-span-5 order-2 lg:order-1 lg:flex lg:flex-col">

          <div class="mb-8" data-reveal>
            <p class="eyebrow eyebrow-blue mb-3"><?php esc_html_e('Visit Us', 'eight28'); ?></p>
            <h2 class="font-display font-bold text-3xl lg:text-4xl text-[var(--color-midnight-logic)] tracking-tight leading-tight">
              <?php esc_html_e('Our office, our team, your call away.', 'eight28'); ?>
            </h2>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-6 mb-8">

            <!-- Office -->
            <div class="border-l-2 border-[var(--color-growth-signal)] pl-5" data-reveal>
              <p class="eyebrow eyebrow-lime mb-2"><?php esc_html_e('Office', 'eight28'); ?></p>
              <address class="not-italic text-base text-[var(--color-midnight-logic)] leading-relaxed">
                4 Venture, Suite 240<br />
                Irvine, CA 92656
              </address>
              <a
                href="https://maps.app.goo.gl/F2Ym733cgFKYhkka6"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 mt-2 text-sm font-medium text-[var(--color-strategic-blue)] hover:text-[var(--color-growth-signal)] transition-colors"
              >
                <?php esc_html_e('Get directions', 'eight28'); ?>
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <line x1="5" y1="12" x2="19" y2="12" />
                  <polyline points="12 5 19 12 12 19" />
                </svg>
              </a>
            </div>

            <!-- Phone -->
            <div class="border-l-2 border-[var(--color-growth-signal)] pl-5" data-reveal>
              <p class="eyebrow eyebrow-lime mb-2"><?php esc_html_e('Phone', 'eight28'); ?></p>
              <a
                href="tel:+19497755940"
                class="text-base text-[var(--color-midnight-logic)] font-medium hover:text-[var(--color-growth-signal)] transition-colors"
              >
                +1 (949) 775-5940
              </a>
              <p class="text-sm text-[var(--color-metric-steel)] mt-1">
                <?php esc_html_e('Monday – Friday · 9:00 AM – 6:00 PM PT', 'eight28'); ?>
              </p>
            </div>

            <!-- Email -->
            <div class="border-l-2 border-[var(--color-growth-signal)] pl-5" data-reveal>
              <p class="eyebrow eyebrow-lime mb-2"><?php esc_html_e('Email', 'eight28'); ?></p>
              <a
                href="mailto:manuel@828marketingsolutions.com"
                class="text-base text-[var(--color-midnight-logic)] font-medium hover:text-[var(--color-growth-signal)] transition-colors break-all"
              >
                info@828marketingsolutions.com
              </a>
              <p class="text-sm text-[var(--color-metric-steel)] mt-1">
                <?php esc_html_e('We reply within one business day.', 'eight28'); ?>
              </p>
            </div>
          </div>

          <!-- Google Map embed -->
          <div class="relative w-full aspect-[4/3] lg:aspect-auto lg:flex-1 lg:min-h-[320px] rounded-md overflow-hidden border border-[rgba(26,28,41,0.1)] shadow-[0_20px_40px_-24px_rgba(26,28,41,0.35)] bg-white" data-reveal="scale">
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
          </div>
        </div>

        <!-- RIGHT: form -->
        <div class="lg:col-span-7 order-1 lg:order-2">
          <div class="mb-6" data-reveal>
            <p class="eyebrow eyebrow-blue mb-3"><?php esc_html_e('Send us a message', 'eight28'); ?></p>
            <h2 class="font-display font-bold text-3xl lg:text-4xl text-[var(--color-midnight-logic)] tracking-tight leading-tight mb-3">
              <?php esc_html_e('Tell us what you\'re working on.', 'eight28'); ?>
            </h2>
            <p class="text-base text-[var(--color-metric-steel)] leading-relaxed">
              <?php esc_html_e('We\'ll get back to you within one business day.', 'eight28'); ?>
            </p>
          </div>

          <div class="render-contact-form" data-reveal="scale"></div>
        </div>

      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>