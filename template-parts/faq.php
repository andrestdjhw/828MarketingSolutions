<?php
/**
 * FAQ section — shared by Home, Case Studies, How We Work and Industries.
 *
 * Usage (place it right before a page's final CTA):
 *   get_template_part('template-parts/faq', null, array(
 *     'faqs'    => eight28_get_faqs('cases'),           // inc/data.php
 *     'heading' => __('Questions about our results.', 'eight28'),
 *     'intro'   => __('…', 'eight28'),
 *   ));
 *
 * Native <details> accordion: answers are in the HTML (indexable, works
 * without JS). The same data is published as FAQPage structured data, so
 * answers must stay factual — only restate what the site already says.
 */

$faqs    = $args['faqs'] ?? array();
$heading = $args['heading'] ?? '';
$intro   = $args['intro'] ?? '';
if (empty($faqs)) return;
?>

<section id="faq" class="relative isolate overflow-clip bg-[var(--color-paper)] py-20 lg:py-24 border-t border-[rgba(26,28,41,0.06)]">
  <div class="section-glow section-glow--bl" aria-hidden="true"></div>
  <div class="max-w-site mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">

      <!-- LEFT: heading (sticky on desktop) -->
      <div class="lg:col-span-4 lg:sticky lg:top-32" data-reveal="left">
        <p class="eyebrow eyebrow-blue mb-3"><?php esc_html_e('FAQ', 'eight28'); ?></p>
        <h2 class="font-display font-bold text-3xl lg:text-4xl text-[var(--color-midnight-logic)] tracking-tight leading-tight mb-5">
          <?php echo esc_html($heading); ?>
        </h2>
        <?php if ($intro): ?>
          <p class="text-base text-[var(--color-metric-steel)] leading-relaxed mb-6">
            <?php echo esc_html($intro); ?>
          </p>
        <?php endif; ?>
        <a href="tel:+19497755940" class="group inline-flex items-center gap-2 text-[12px] font-body font-medium uppercase tracking-[0.08em] text-[var(--color-strategic-blue)] hover:text-[var(--color-growth-signal)] transition-colors">
          <?php esc_html_e('Still have questions? Call us', 'eight28'); ?> — (949) 775-5940
          <svg class="w-3.5 h-3.5 transform transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
        </a>
        <span class="brand-mark hidden lg:block w-52 mt-14 text-[var(--color-deep-insight)] opacity-[0.07]" aria-hidden="true"></span>
      </div>

      <!-- RIGHT: accordion -->
      <div class="lg:col-span-8 divide-y divide-[rgba(26,28,41,0.1)] border-y border-[rgba(26,28,41,0.1)]">
        <?php foreach ($faqs as $i => $faq): ?>
          <details class="faq-item group" data-reveal <?php echo $i === 0 ? 'open' : ''; ?>>
            <summary class="flex items-start justify-between gap-6 py-5 lg:py-6 cursor-pointer list-none [&::-webkit-details-marker]:hidden">
              <h3 class="font-display font-bold text-lg lg:text-xl text-[var(--color-midnight-logic)] leading-snug group-hover:text-[var(--color-deep-insight)] transition-colors">
                <?php echo esc_html($faq['q']); ?>
              </h3>
              <span class="faq-icon relative flex items-center justify-center w-8 h-8 mt-0.5 rounded-full border border-[rgba(26,28,41,0.15)] text-[var(--color-midnight-logic)] shrink-0 group-open:bg-[var(--color-growth-signal)] group-open:border-[var(--color-growth-signal)] transition-colors duration-200" aria-hidden="true">
                <span class="absolute w-3 h-0.5 rounded-full bg-current"></span>
                <span class="faq-icon-v absolute w-0.5 h-3 rounded-full bg-current"></span>
              </span>
            </summary>
            <div class="faq-answer pb-6 pr-14">
              <p class="text-[15px] text-[var(--color-metric-steel)] leading-relaxed"><?php echo esc_html($faq['a']); ?></p>
            </div>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php
// FAQPage structured data (schema.org) — same text as above, current language.
$faq_schema = array(
  '@context'   => 'https://schema.org',
  '@type'      => 'FAQPage',
  'inLanguage' => eight28_is_es() ? 'es-US' : 'en-US',
  'mainEntity' => array_map(function ($faq) {
    return array(
      '@type'          => 'Question',
      'name'           => $faq['q'],
      'acceptedAnswer' => array('@type' => 'Answer', 'text' => $faq['a']),
    );
  }, $faqs),
);
?>
<script type="application/ld+json"><?php echo wp_json_encode($faq_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
