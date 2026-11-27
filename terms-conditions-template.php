<?php
/**
 * Template Name: Terms & Conditions
 *
 * Standalone legal page for /terms-conditions.
 *
 * Content: 9-section baseline T&C for US-based marketing agency
 * (governing law = California). Covers acceptance, services description,
 * user responsibilities, IP, disclaimers, liability limits, indemnification,
 * dispute resolution, and amendments.
 *
 * IMPORTANT: This is a BASELINE draft. Manuel should have it reviewed by
 * qualified legal counsel before relying on it. The form's consent checkbox
 * already links here, so the page must exist and be substantive.
 *
 * Spanish copy lives in inc/i18n/es.php — legal review applies to it too.
 */

get_header();

// ───────────────────────────────────────────────────────────────────────────
// Last-updated date — change when amended.
// ───────────────────────────────────────────────────────────────────────────
$last_updated = __('May 2026', 'eight28');

// ───────────────────────────────────────────────────────────────────────────
// Hero background image (leave '' for solid Midnight Logic + circuit pattern).
// ───────────────────────────────────────────────────────────────────────────
$hero_bg_url = '/wp-content/uploads/2026/05/HomePageHero-scaled.png';

// Shared classes for inline links inside the terms text.
$link_class = 'text-[var(--color-midnight-logic)] font-medium underline hover:text-[var(--color-growth-signal)]';

// ───────────────────────────────────────────────────────────────────────────
// TOC sections — sidebar nav stays in sync with article anchors.
// ───────────────────────────────────────────────────────────────────────────
$sections = [
  ['id' => 'acceptance',          'title' => __('1. Acceptance of Terms', 'eight28')],
  ['id' => 'services',            'title' => __('2. Description of Services', 'eight28')],
  ['id' => 'responsibilities',    'title' => __('3. User Responsibilities', 'eight28')],
  ['id' => 'intellectual-property', 'title' => __('4. Intellectual Property', 'eight28')],
  ['id' => 'disclaimers',         'title' => __('5. Disclaimers', 'eight28')],
  ['id' => 'liability',           'title' => __('6. Limitation of Liability', 'eight28')],
  ['id' => 'indemnification',     'title' => __('7. Indemnification', 'eight28')],
  ['id' => 'governing-law',       'title' => __('8. Governing Law & Disputes', 'eight28')],
  ['id' => 'changes',             'title' => __('9. Changes to These Terms', 'eight28')],
  ['id' => 'contact',             'title' => __('10. Contact Us', 'eight28')],
];
?>

<main id="primary" class="v2 v2-legal">

  <!-- ═══════════════════════════════════════════════════════════════════════
       HERO — Midnight Logic, eyebrow + headline + last updated
       ════════════════════════════════════════════════════════════════════ -->
  <section class="hx-legalhero js-hx-hero relative bg-[var(--color-midnight-logic)] text-white overflow-hidden">
    <div class="hx-pattern" style="background-image:url('/wp-content/uploads/2026/05/828Estampado2-scaled.png')" aria-hidden="true"></div>
    <div class="hx-mesh" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="hx-legalhero__shade" aria-hidden="true"></div>
    <div class="hx-spot" aria-hidden="true"></div>
    <canvas class="hx-net" aria-hidden="true"></canvas>
    <span class="hx-corners" aria-hidden="true"><i></i><i></i><i></i><i></i></span>

    <div class="relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
      <div class="lg:col-span-7">
      <p class="hx-eyebrow hx-eyebrow--box eyebrow eyebrow-lime mb-6" data-reveal><i class="hx-pulse" aria-hidden="true"></i><?php esc_html_e('Legal', 'eight28'); ?></p>

      <h1 class="font-display font-bold text-[2.25rem] sm:text-[2.75rem] lg:text-[3.25rem] leading-[1.05] tracking-tight text-white mb-6" data-reveal>
        <?php esc_html_e('Terms & Conditions', 'eight28'); ?>
      </h1>

      <div class="hx-rule w-16 h-px bg-[var(--color-growth-signal)] mb-6" data-reveal="scale"></div>

      <p class="text-sm lg:text-base text-white/70 leading-relaxed max-w-2xl" data-reveal>
        <?php esc_html_e('These Terms & Conditions govern your use of the 828 Marketing Solutions website and services. Please read them carefully.', 'eight28'); ?>
      </p>

      <?php if (eight28_is_es()): ?>
        <p class="mt-4 text-[13px] text-white/60 italic leading-relaxed max-w-2xl">
          <?php esc_html_e('This translation is provided for convenience. If there is any discrepancy, the English version prevails.', 'eight28'); ?>
        </p>
      <?php endif; ?>

      <p class="hx-legalhero__updated mt-8" data-reveal><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square" aria-hidden="true"><rect x="3" y="5" width="18" height="16"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
        <?php echo esc_html(sprintf(__('Last updated: %s', 'eight28'), $last_updated)); ?>
      </p>
      </div>

      <!-- The document itself, sealed by 828 (decorative) -->
      <div class="lg:col-span-5 hidden md:block">
        <div class="hx-legaldoc" data-inview aria-hidden="true">
          <span class="hx-legaldoc__sheet hx-legaldoc__sheet--b"></span>
          <span class="hx-legaldoc__sheet"></span>
          <div class="hx-legaldoc__page">
            <span class="hx-legaldoc__head"><b>828</b><em></em></span>
            <span class="hx-legaldoc__title"><i></i><i></i></span>
            <span class="hx-legaldoc__lines"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
            <span class="hx-legaldoc__sign"><svg viewBox="0 0 160 40" fill="none"><path pathLength="1" d="M4 30c12-18 22-24 26-16s-10 18-2 16 16-24 24-20-6 20 4 18 18-16 26-12 6 12 18 8 30-10 56-12"/></svg></span>
            <span class="hx-legaldoc__scan"></span>
          </div>
          <span class="hx-legaldoc__seal"><span class="hx-legaldoc__ring"></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square"><path d="M12 3v18M5 21h14M4 8h16"/><path d="m4 8-2.5 6a3 3 0 0 0 5 0zM20 8l-2.5 6a3 3 0 0 0 5 0z"/></svg></span>
          <span class="hx-legaldoc__chip hx-legaldoc__chip--a"><i></i>EN · ES</span>
          <span class="hx-legaldoc__chip hx-legaldoc__chip--b"><i></i>828 Marketing Solutions, LLC</span>
        </div>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════
       CONTENT — sticky TOC sidebar on desktop, prose on the right
       ════════════════════════════════════════════════════════════════════ -->
  <section class="bg-[var(--color-paper-soft)] py-16 lg:py-20">
    <div class="w-full max-w-site mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">

        <!-- TOC SIDEBAR — sticky on desktop -->
        <aside class="lg:col-span-3">
          <div class="hx-legal-index lg:sticky lg:top-32">
            <p class="eyebrow eyebrow-blue mb-4"><?php esc_html_e('On this page', 'eight28'); ?></p>
            <nav class="hx-legal-toc flex flex-col" data-spy>
              <?php foreach ($sections as $s): ?>
                <a href="#<?php echo esc_attr($s['id']); ?>" class="text-[13px] text-[var(--color-metric-steel)] hover:text-[var(--color-midnight-logic)] transition-colors duration-150 leading-snug">
                  <?php echo esc_html($s['title']); ?>
                </a>
              <?php endforeach; ?>
            </nav>
          </div>
        </aside>

        <!-- ARTICLE -->
        <article class="hx-legal lg:col-span-9 max-w-4xl">

          <!-- 1. Acceptance -->
          <section id="acceptance" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('1. Acceptance of Terms', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php printf(
                /* translators: 1: link to 828marketingsolutions.com, 2: link to the Privacy Policy */
                esc_html__('Welcome to 828 Marketing Solutions, LLC ("828," "we," "us," or "our"). By accessing or using our website at %1$s, submitting any form, or engaging our services, you agree to be bound by these Terms & Conditions and our %2$s.', 'eight28'),
                '<a href="https://828marketingsolutions.com" class="' . $link_class . '">828marketingsolutions.com</a>',
                '<a href="' . esc_url(eight28_url('/privacy-policy')) . '" class="' . $link_class . '">' . esc_html__('Privacy Policy', 'eight28') . '</a>'
              ); ?></p>
              <p><?php esc_html_e('If you do not agree with any part of these terms, please do not use our website or services.', 'eight28'); ?></p>
              <p><?php esc_html_e('These terms constitute a legal agreement between you (whether acting personally or on behalf of an entity) and 828 Marketing Solutions, LLC.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 2. Services -->
          <section id="services" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('2. Description of Services', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('828 Marketing Solutions provides strategic marketing services to businesses, including but not limited to:', 'eight28'); ?></p>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><?php esc_html_e('Market intelligence and industry research', 'eight28'); ?></li>
                <li><?php esc_html_e('Brand identity and positioning', 'eight28'); ?></li>
                <li><?php esc_html_e('Website development and search engine optimization', 'eight28'); ?></li>
                <li><?php esc_html_e('Social media management', 'eight28'); ?></li>
                <li><?php esc_html_e('Paid advertising strategy and execution', 'eight28'); ?></li>
                <li><?php esc_html_e('Pitch deck and capabilities development', 'eight28'); ?></li>
              </ul>
              <p><?php esc_html_e('This website provides information about our services, allows you to request consultations, and may be used to share educational content. The specific terms of any engagement between 828 and a client are governed by a separate written agreement (Statement of Work or service contract).', 'eight28'); ?></p>
              <p><?php esc_html_e('Nothing on this website constitutes a binding offer to provide services. All engagements are subject to mutual agreement on scope, fees, and timeline.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 3. User Responsibilities -->
          <section id="responsibilities" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('3. User Responsibilities', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('When using our website, you agree to:', 'eight28'); ?></p>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><?php esc_html_e('Provide accurate, current, and complete information when submitting forms or communicating with us', 'eight28'); ?></li>
                <li><?php esc_html_e('Use the website only for lawful purposes', 'eight28'); ?></li>
                <li><?php esc_html_e('Not attempt to gain unauthorized access to any part of the website, our systems, or other users\' data', 'eight28'); ?></li>
                <li><?php esc_html_e('Not use automated tools (bots, scrapers, etc.) to extract data from this website without our written permission', 'eight28'); ?></li>
                <li><?php esc_html_e('Not introduce malware, viruses, or any other malicious code', 'eight28'); ?></li>
                <li><?php esc_html_e('Not impersonate any person or entity', 'eight28'); ?></li>
                <li><?php esc_html_e('Not use the website in any way that could damage, disable, overburden, or impair our infrastructure', 'eight28'); ?></li>
              </ul>
              <p><?php esc_html_e('We reserve the right to refuse service, terminate access, or remove content at our sole discretion if these responsibilities are violated.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 4. Intellectual Property -->
          <section id="intellectual-property" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('4. Intellectual Property', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">

              <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] mt-4 mb-2"><?php esc_html_e('4.1 Our content', 'eight28'); ?></h3>
              <p><?php esc_html_e('All content on this website — including text, graphics, logos, photographs, illustrations, design, code, and the 828 Marketing Solutions name and brand — is the property of 828 Marketing Solutions, LLC or its licensors, and is protected by U.S. and international copyright, trademark, and other intellectual property laws.', 'eight28'); ?></p>
              <p><?php esc_html_e('You may not reproduce, distribute, modify, transmit, publish, or create derivative works from any content on this website without our prior written consent, except for personal, non-commercial use.', 'eight28'); ?></p>

              <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] mt-6 mb-2"><?php esc_html_e('4.2 Your submissions', 'eight28'); ?></h3>
              <p><?php esc_html_e('By submitting information, ideas, or feedback to us through this website, you grant 828 Marketing Solutions a non-exclusive, royalty-free, worldwide license to use that information for the purpose of providing and improving our services. You represent that you have the right to submit such information.', 'eight28'); ?></p>

              <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] mt-6 mb-2"><?php esc_html_e('4.3 Trademarks', 'eight28'); ?></h3>
              <p><?php esc_html_e('"828 Marketing Solutions" and our logos are trademarks of 828 Marketing Solutions, LLC. Other trademarks displayed on this website (e.g., client logos shown with permission) are the property of their respective owners.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 5. Disclaimers -->
          <section id="disclaimers" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('5. Disclaimers', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p class="font-medium text-[var(--color-midnight-logic)]"><?php esc_html_e('THE WEBSITE AND ITS CONTENT ARE PROVIDED "AS IS" AND "AS AVAILABLE," WITHOUT WARRANTIES OF ANY KIND, EITHER EXPRESS OR IMPLIED.', 'eight28'); ?></p>
              <p><?php esc_html_e('To the fullest extent permitted by applicable law, 828 Marketing Solutions disclaims all warranties, including but not limited to:', 'eight28'); ?></p>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><?php esc_html_e('Implied warranties of merchantability, fitness for a particular purpose, and non-infringement', 'eight28'); ?></li>
                <li><?php esc_html_e('Warranties that the website will be uninterrupted, secure, error-free, or free of viruses or other harmful components', 'eight28'); ?></li>
                <li><?php esc_html_e('Warranties regarding the accuracy, reliability, completeness, or timeliness of any content', 'eight28'); ?></li>
              </ul>
              <p><?php esc_html_e('Case studies, statistics, and performance metrics displayed on this website reflect past results for specific clients in specific circumstances. They do not constitute a guarantee or prediction of future results for any other client or engagement.', 'eight28'); ?></p>
              <p><?php esc_html_e('Any reliance you place on information from this website is strictly at your own risk.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 6. Liability -->
          <section id="liability" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('6. Limitation of Liability', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p class="font-medium text-[var(--color-midnight-logic)]"><?php esc_html_e('TO THE FULLEST EXTENT PERMITTED BY APPLICABLE LAW, 828 MARKETING SOLUTIONS AND ITS OFFICERS, EMPLOYEES, AGENTS, AND AFFILIATES SHALL NOT BE LIABLE FOR ANY INDIRECT, INCIDENTAL, SPECIAL, CONSEQUENTIAL, OR PUNITIVE DAMAGES.', 'eight28'); ?></p>
              <p><?php esc_html_e('This includes, without limitation, damages for:', 'eight28'); ?></p>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><?php esc_html_e('Loss of profits, revenue, business, or anticipated savings', 'eight28'); ?></li>
                <li><?php esc_html_e('Loss of data, goodwill, or reputation', 'eight28'); ?></li>
                <li><?php esc_html_e('Business interruption', 'eight28'); ?></li>
                <li><?php esc_html_e('Any damages arising from your use of, or inability to use, this website', 'eight28'); ?></li>
              </ul>
              <p><?php esc_html_e('Our aggregate liability for any claims related to this website, regardless of the cause of action, shall not exceed one hundred U.S. dollars (USD $100), or the amount you have paid us in fees during the six (6) months preceding the claim, whichever is greater.', 'eight28'); ?></p>
              <p><?php esc_html_e('Some jurisdictions do not allow the exclusion or limitation of certain damages, so the above limitations may not apply to you in full.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 7. Indemnification -->
          <section id="indemnification" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('7. Indemnification', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('You agree to indemnify, defend, and hold harmless 828 Marketing Solutions, LLC and its officers, employees, agents, and affiliates from and against any claims, liabilities, damages, losses, costs, or expenses (including reasonable attorneys\' fees) arising out of or related to:', 'eight28'); ?></p>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><?php esc_html_e('Your use of this website', 'eight28'); ?></li>
                <li><?php esc_html_e('Your violation of these Terms & Conditions', 'eight28'); ?></li>
                <li><?php esc_html_e('Your violation of any rights of any third party', 'eight28'); ?></li>
                <li><?php esc_html_e('Any content you submit or share through this website', 'eight28'); ?></li>
              </ul>
            </div>
          </section>

          <!-- 8. Governing Law -->
          <section id="governing-law" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('8. Governing Law & Disputes', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('These Terms & Conditions are governed by the laws of the State of California, United States, without regard to its conflict-of-laws principles.', 'eight28'); ?></p>
              <p><?php esc_html_e('Any dispute, claim, or controversy arising out of or relating to these terms or your use of our website shall be resolved exclusively in the state or federal courts located in Orange County, California. You and 828 Marketing Solutions consent to the personal jurisdiction of those courts.', 'eight28'); ?></p>
              <p><?php esc_html_e('If any provision of these terms is found to be unenforceable, the remaining provisions will continue in full force and effect.', 'eight28'); ?></p>
              <p><?php esc_html_e('Our failure to enforce any right or provision of these terms does not constitute a waiver of that right or provision.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 9. Changes -->
          <section id="changes" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('9. Changes to These Terms', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('We reserve the right to modify these Terms & Conditions at any time. When we make changes, we will update the "Last updated" date at the top of this page.', 'eight28'); ?></p>
              <p><?php esc_html_e('For material changes, we will provide reasonable notice (such as a notice on our website or, where appropriate, an email to clients with active engagements).', 'eight28'); ?></p>
              <p><?php esc_html_e('Your continued use of the website after changes take effect constitutes your acceptance of the revised terms. If you do not agree with the changes, please stop using the website.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 10. Contact -->
          <section id="contact" class="scroll-mt-24">
            <div class="bg-white rounded-md border-l-2 border-[var(--color-growth-signal)] p-6 lg:p-8">
              <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('10. Contact Us', 'eight28'); ?></h2>
              <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
                <p><?php esc_html_e('Questions about these Terms & Conditions?', 'eight28'); ?></p>
                <div class="space-y-2 mt-4">
                  <p>
                    <span class="eyebrow eyebrow-blue inline-block w-16"><?php esc_html_e('Email', 'eight28'); ?></span>
                    <a href="mailto:legal@828marketingsolutions.com" class="text-[var(--color-midnight-logic)] font-medium underline hover:text-[var(--color-growth-signal)]">legal@828marketingsolutions.com</a>
                  </p>
                  <p>
                    <span class="eyebrow eyebrow-blue inline-block w-16"><?php esc_html_e('Mail', 'eight28'); ?></span>
                    828 Marketing Solutions, LLC<br />
                    <span class="ml-16 block"><?php esc_html_e('Irvine, California, United States', 'eight28'); ?></span>
                  </p>
                </div>
              </div>
            </div>
          </section>

        </article>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════════════════════════════════════
       FINAL CTA — Back to home / View Privacy
       ════════════════════════════════════════════════════════════════════ -->
  <section class="hx-legal-rel relative isolate overflow-clip bg-white py-16 lg:py-20 border-t border-[rgba(26,28,41,0.08)]">
    <span class="brand-mark hx-legal-rel__mark" aria-hidden="true"></span>
    <div class="w-full max-w-3xl mx-auto px-4 sm:px-6 text-center">
      <p class="eyebrow eyebrow-blue mb-3"><?php esc_html_e('Related', 'eight28'); ?></p>
      <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-6">
        <?php esc_html_e('Need to read more?', 'eight28'); ?>
      </h2>
      <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <a href="<?php echo esc_url(eight28_url('/privacy-policy')); ?>" class="cta-primary group inline-flex items-center justify-center gap-2 bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] px-6 py-3 rounded-sm font-body font-medium text-[13px] uppercase tracking-[0.05em] hover:brightness-95 transition-all duration-200 min-w-[200px]">
          <?php esc_html_e('Privacy Policy', 'eight28'); ?>
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
        </a>
        <a href="<?php echo esc_url(eight28_url('/')); ?>" class="group inline-flex items-center justify-center gap-2 bg-transparent text-[var(--color-midnight-logic)] px-6 py-3 rounded-sm font-body font-medium text-[13px] uppercase tracking-[0.05em] border border-[var(--color-midnight-logic)]/20 hover:border-[var(--color-midnight-logic)] transition-all duration-200 min-w-[200px]">
          <?php esc_html_e('Back to Home', 'eight28'); ?>
        </a>
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/v2-motion'); ?>

</main>

<?php
get_footer();
