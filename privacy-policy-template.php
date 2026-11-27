<?php
/**
 * Template Name: Privacy Policy
 *
 * Standalone legal page for /privacy-policy.
 *
 * Content: 10-section baseline privacy policy for US-based marketing agency,
 * covering CCPA (California), GDPR (EU users), and general best practices.
 * Includes explicit disclosure of third-party processors:
 *   - HubSpot (CRM + form submissions)
 *   - Google reCAPTCHA v3 (anti-spam)
 *   - Google Analytics (planned)
 *
 * IMPORTANT: This is a BASELINE draft. Manuel should have it reviewed by
 * qualified legal counsel before relying on it. The form's consent checkbox
 * already links here, so the page must exist and be substantive.
 *
 * Spanish copy lives in inc/i18n/es.php — legal review applies to it too.
 *
 * ⚠ PENDING LEGAL REVIEW (Oct 2026): sections 3, 4.1, 5 and 7.1 were updated
 * to disclose the Meta Pixel / Conversions API, Google Tag Manager and
 * HubSpot tracking and the cookie banner's opt-out. Update $last_updated
 * when Manuel / counsel approve it.
 */

get_header();

// ───────────────────────────────────────────────────────────────────────────
// Last-updated date — change when the policy is amended.
// ───────────────────────────────────────────────────────────────────────────
$last_updated = __('May 2026', 'eight28');

// ───────────────────────────────────────────────────────────────────────────
// Hero background image (leave '' for solid Midnight Logic + circuit pattern).
// ───────────────────────────────────────────────────────────────────────────
$hero_bg_url = '/wp-content/uploads/2026/05/HomePageHero-scaled.png';

// Shared classes for inline links inside the policy text.
$link_class = 'text-[var(--color-midnight-logic)] font-medium underline hover:text-[var(--color-growth-signal)]';
$privacy_email_link = '<a href="mailto:privacy@828marketingsolutions.com" class="' . $link_class . '">privacy@828marketingsolutions.com</a>';

// ───────────────────────────────────────────────────────────────────────────
// TOC sections — kept here as a single source of truth so the sidebar nav
// stays in sync with the article anchors.
// ───────────────────────────────────────────────────────────────────────────
$sections = [
  ['id' => 'introduction',        'title' => __('1. Introduction', 'eight28')],
  ['id' => 'information-we-collect', 'title' => __('2. Information We Collect', 'eight28')],
  ['id' => 'how-we-use',          'title' => __('3. How We Use Your Information', 'eight28')],
  ['id' => 'sharing',             'title' => __('4. Information Sharing & Third Parties', 'eight28')],
  ['id' => 'cookies',             'title' => __('5. Cookies & Tracking Technologies', 'eight28')],
  ['id' => 'retention',           'title' => __('6. Data Retention', 'eight28')],
  ['id' => 'your-rights',         'title' => __('7. Your Rights', 'eight28')],
  ['id' => 'international',       'title' => __('8. International Users', 'eight28')],
  ['id' => 'children',            'title' => __('9. Children\'s Privacy', 'eight28')],
  ['id' => 'changes',             'title' => __('10. Changes to This Policy', 'eight28')],
  ['id' => 'contact',             'title' => __('11. Contact Us', 'eight28')],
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
        <?php esc_html_e('Privacy Policy', 'eight28'); ?>
      </h1>

      <div class="hx-rule w-16 h-px bg-[var(--color-growth-signal)] mb-6" data-reveal="scale"></div>

      <p class="text-sm lg:text-base text-white/70 leading-relaxed max-w-2xl" data-reveal>
        <?php esc_html_e('This Privacy Policy explains how 828 Marketing Solutions, LLC collects, uses, and protects your information when you interact with our website and services.', 'eight28'); ?>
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
          <span class="hx-legaldoc__seal"><span class="hx-legaldoc__ring"></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="square"><rect x="5" y="11" width="14" height="10"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><path d="M12 15v2"/></svg></span>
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

        <!-- ARTICLE — main content -->
        <article class="hx-legal lg:col-span-9 max-w-4xl">

          <!-- 1. Introduction -->
          <section id="introduction" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('1. Introduction', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php printf(
                /* translators: %s = link to 828marketingsolutions.com */
                esc_html__('828 Marketing Solutions, LLC ("828," "we," "us," or "our") respects your privacy and is committed to protecting the personal information you share with us. This Privacy Policy applies to all information collected through our website at %s and any related services, communications, or interactions with our team.', 'eight28'),
                '<a href="https://828marketingsolutions.com" class="' . $link_class . '">828marketingsolutions.com</a>'
              ); ?></p>
              <p><?php esc_html_e('By using our website or submitting information through any form on this site, you acknowledge that you have read and understood this policy.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 2. Information We Collect -->
          <section id="information-we-collect" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('2. Information We Collect', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('We collect information in the following ways:', 'eight28'); ?></p>

              <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] mt-6 mb-2"><?php esc_html_e('2.1 Information you provide directly', 'eight28'); ?></h3>
              <p><?php esc_html_e('When you fill out a contact form, request a strategy call, or otherwise communicate with us, you may provide:', 'eight28'); ?></p>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><?php esc_html_e('Identity information: first name, last name', 'eight28'); ?></li>
                <li><?php esc_html_e('Contact information: email address, phone number', 'eight28'); ?></li>
                <li><?php esc_html_e('Business information: company name, website URL, city, state/region, annual revenue range', 'eight28'); ?></li>
                <li><?php esc_html_e('Service interests and growth challenges you share with us', 'eight28'); ?></li>
                <li><?php esc_html_e('Any message or additional context you submit through our forms', 'eight28'); ?></li>
              </ul>

              <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] mt-6 mb-2"><?php esc_html_e('2.2 Information collected automatically', 'eight28'); ?></h3>
              <p><?php esc_html_e('When you visit our website, we may automatically collect:', 'eight28'); ?></p>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><?php esc_html_e('Device and browser information (browser type, operating system, screen resolution)', 'eight28'); ?></li>
                <li><?php esc_html_e('Usage data (pages visited, time spent, referring URLs)', 'eight28'); ?></li>
                <li><?php esc_html_e('IP address and approximate geolocation (city/region level)', 'eight28'); ?></li>
                <li><?php esc_html_e('Anti-spam fraud scores from Google reCAPTCHA when you submit forms', 'eight28'); ?></li>
              </ul>
            </div>
          </section>

          <!-- 3. How We Use -->
          <section id="how-we-use" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('3. How We Use Your Information', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('We use the information we collect to:', 'eight28'); ?></p>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><?php esc_html_e('Respond to your inquiries and provide the marketing services you request', 'eight28'); ?></li>
                <li><?php esc_html_e('Schedule and conduct strategy calls or consultations', 'eight28'); ?></li>
                <li><?php esc_html_e('Send relevant communications about our services (with your consent)', 'eight28'); ?></li>
                <li><?php esc_html_e('Improve our website and service offerings', 'eight28'); ?></li>
                <li><?php esc_html_e('Detect and prevent fraud, spam, and abuse', 'eight28'); ?></li>
                <li><?php esc_html_e('Comply with legal obligations and enforce our terms', 'eight28'); ?></li>
              </ul>
              <p><?php esc_html_e('We do not sell your personal information for money. We do use advertising and measurement technologies (such as the Meta Pixel, Google Tag Manager and HubSpot tracking) to measure our ads and show relevant ads on third-party platforms. Under California law this may be considered "sharing" personal information for cross-context behavioral advertising. You can opt out at any time — see Section 5.', 'eight28'); ?></p>
              <p><?php esc_html_e('When you submit our contact form, we may send your name, email, phone number and city to Meta in hashed (encrypted) form so we can measure the conversion, unless you have opted out.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 4. Sharing -->
          <section id="sharing" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('4. Information Sharing & Third Parties', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('We share your information only with the following categories of third parties, and only as needed to operate our business:', 'eight28'); ?></p>

              <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] mt-6 mb-2"><?php esc_html_e('4.1 Service providers', 'eight28'); ?></h3>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><strong>HubSpot, Inc.</strong> — <?php printf(
                  /* translators: %s = link to HubSpot's privacy policy */
                  esc_html__('We use HubSpot as our customer relationship management (CRM) platform. Form submissions are transmitted to HubSpot and stored there. See %s.', 'eight28'),
                  '<a href="https://legal.hubspot.com/privacy-policy" target="_blank" rel="noopener noreferrer" class="' . $link_class . '">' . esc_html__('HubSpot\'s Privacy Policy', 'eight28') . '</a>'
                ); ?></li>
                <li><strong>Google LLC (reCAPTCHA)</strong> — <?php printf(
                  /* translators: %s = link to Google's privacy policy */
                  esc_html__('We use Google reCAPTCHA v3 to protect our forms from spam and abuse. reCAPTCHA collects hardware and software information to provide fraud-prevention services. See %s.', 'eight28'),
                  '<a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer" class="' . $link_class . '">' . esc_html__('Google\'s Privacy Policy', 'eight28') . '</a>'
                ); ?></li>
                <li><strong>Meta Platforms, Inc. (Meta Pixel &amp; Conversions API)</strong> — <?php printf(
                  /* translators: %s = link to Meta's privacy policy */
                  esc_html__('We use the Meta Pixel and Conversions API to measure the results of our advertising on Facebook and Instagram, including page visits and contact form submissions. Contact details from the form are sent in hashed form. See %s.', 'eight28'),
                  '<a href="https://www.facebook.com/privacy/policy/" target="_blank" rel="noopener noreferrer" class="' . $link_class . '">' . esc_html__('Meta\'s Privacy Policy', 'eight28') . '</a>'
                ); ?></li>
                <li><strong>Google LLC (Google Tag Manager)</strong> — <?php esc_html_e('We use Google Tag Manager to load measurement and advertising tags on this site. Google tags follow the choice you make in our cookie banner.', 'eight28'); ?></li>
                <li><strong><?php esc_html_e('Web hosting and email providers', 'eight28'); ?></strong> — <?php esc_html_e('Our website is hosted by trusted infrastructure providers who process data on our behalf under data processing agreements.', 'eight28'); ?></li>
              </ul>

              <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] mt-6 mb-2"><?php esc_html_e('4.2 Legal compliance', 'eight28'); ?></h3>
              <p><?php esc_html_e('We may disclose your information if required by law, subpoena, court order, or other legal process, or to protect our rights, property, or safety, or that of others.', 'eight28'); ?></p>

              <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] mt-6 mb-2"><?php esc_html_e('4.3 Business transfers', 'eight28'); ?></h3>
              <p><?php esc_html_e('If 828 Marketing Solutions is involved in a merger, acquisition, or sale of assets, your information may be transferred as part of that transaction. We will notify you before any such transfer.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 5. Cookies -->
          <section id="cookies" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('5. Cookies & Tracking Technologies', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('Our website uses cookies and similar technologies for the following purposes:', 'eight28'); ?></p>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><strong><?php esc_html_e('Essential cookies', 'eight28'); ?></strong> — <?php esc_html_e('Required for the site to function (session, security).', 'eight28'); ?></li>
                <li><strong><?php esc_html_e('Analytics cookies', 'eight28'); ?></strong> — <?php esc_html_e('Help us understand how visitors use the site so we can improve it.', 'eight28'); ?></li>
                <li><strong><?php esc_html_e('Anti-spam cookies', 'eight28'); ?></strong> — <?php esc_html_e('Set by Google reCAPTCHA to detect bot traffic.', 'eight28'); ?></li>
                <li><strong><?php esc_html_e('Advertising and measurement cookies', 'eight28'); ?></strong> — <?php esc_html_e('Set by Meta, Google and HubSpot to measure our campaigns and show relevant ads. These are optional.', 'eight28'); ?></li>
              </ul>
              <p><?php esc_html_e('You can accept or reject optional cookies in the banner shown on your first visit, and change your choice at any time with the "Privacy choices" link at the bottom of every page. If your browser sends a Global Privacy Control (GPC) signal, we treat it as a request to opt out.', 'eight28'); ?></p>
              <p><?php esc_html_e('You can also control cookies through your browser settings. Blocking some cookies may affect your experience on the site, including the ability to submit forms.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 6. Retention -->
          <section id="retention" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('6. Data Retention', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('We retain personal information only for as long as needed to fulfill the purposes outlined in this policy or as required by law. Specifically:', 'eight28'); ?></p>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><?php esc_html_e('Form submissions and CRM records: retained for as long as there is an active or potential business relationship, then archived or deleted.', 'eight28'); ?></li>
                <li><?php esc_html_e('Server logs and analytics data: typically retained for 12–26 months.', 'eight28'); ?></li>
                <li><?php esc_html_e('Records required for tax, accounting, or legal compliance: retained for the period mandated by applicable law (typically 7 years).', 'eight28'); ?></li>
              </ul>
              <p><?php esc_html_e('You can request deletion of your information at any time (see Section 7).', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 7. Your Rights -->
          <section id="your-rights" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('7. Your Rights', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('Depending on your location, you may have the following rights regarding your personal information:', 'eight28'); ?></p>

              <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] mt-6 mb-2"><?php esc_html_e('7.1 California residents (CCPA / CPRA)', 'eight28'); ?></h3>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><?php esc_html_e('Right to know what personal information we collect and how we use it', 'eight28'); ?></li>
                <li><?php esc_html_e('Right to request deletion of your personal information', 'eight28'); ?></li>
                <li><?php esc_html_e('Right to correct inaccurate information', 'eight28'); ?></li>
                <li><?php esc_html_e('Right to opt out of the "sharing" of your personal information for cross-context behavioral advertising — use the "Privacy choices" link at the bottom of any page or a Global Privacy Control signal (we do not sell personal information for money)', 'eight28'); ?></li>
                <li><?php esc_html_e('Right to non-discrimination for exercising your privacy rights', 'eight28'); ?></li>
              </ul>

              <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] mt-6 mb-2"><?php esc_html_e('7.2 EU / UK residents (GDPR)', 'eight28'); ?></h3>
              <ul class="list-disc pl-6 space-y-1.5 marker:text-[var(--color-growth-signal)]">
                <li><?php esc_html_e('Right of access to your personal data', 'eight28'); ?></li>
                <li><?php esc_html_e('Right to rectification of inaccurate data', 'eight28'); ?></li>
                <li><?php esc_html_e('Right to erasure ("right to be forgotten")', 'eight28'); ?></li>
                <li><?php esc_html_e('Right to restrict processing', 'eight28'); ?></li>
                <li><?php esc_html_e('Right to data portability', 'eight28'); ?></li>
                <li><?php esc_html_e('Right to object to processing', 'eight28'); ?></li>
                <li><?php esc_html_e('Right to lodge a complaint with a supervisory authority', 'eight28'); ?></li>
              </ul>

              <h3 class="font-display font-bold text-lg text-[var(--color-midnight-logic)] mt-6 mb-2"><?php esc_html_e('7.3 How to exercise your rights', 'eight28'); ?></h3>
              <p><?php printf(
                /* translators: %s = privacy email link */
                esc_html__('To exercise any of these rights, email us at %s. We will respond within 30 days (or as required by applicable law).', 'eight28'),
                $privacy_email_link
              ); ?></p>
            </div>
          </section>

          <!-- 8. International -->
          <section id="international" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('8. International Users', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('828 Marketing Solutions is based in the United States. If you access our website from outside the U.S., your information will be transferred to and processed in the United States, where data protection laws may differ from those in your country.', 'eight28'); ?></p>
              <p><?php esc_html_e('By using our website, you consent to this transfer. We take reasonable steps to ensure your information is protected in accordance with this policy regardless of where it is processed.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 9. Children -->
          <section id="children" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('9. Children\'s Privacy', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php printf(
                /* translators: %s = privacy email link */
                esc_html__('Our services are directed exclusively to businesses and adult professionals. We do not knowingly collect personal information from children under 13 years of age. If you believe a child has provided us with personal information, please contact us at %s and we will delete it.', 'eight28'),
                $privacy_email_link
              ); ?></p>
            </div>
          </section>

          <!-- 10. Changes -->
          <section id="changes" class="scroll-mt-24 mb-12">
            <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('10. Changes to This Policy', 'eight28'); ?></h2>
            <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
              <p><?php esc_html_e('We may update this Privacy Policy from time to time to reflect changes in our practices, technology, legal requirements, or for other operational reasons. When we make material changes, we will update the "Last updated" date at the top of this page and, where appropriate, notify you by email or through a prominent notice on our website.', 'eight28'); ?></p>
              <p><?php esc_html_e('We encourage you to review this policy periodically.', 'eight28'); ?></p>
            </div>
          </section>

          <!-- 11. Contact -->
          <section id="contact" class="scroll-mt-24">
            <div class="bg-white rounded-md border-l-2 border-[var(--color-growth-signal)] p-6 lg:p-8">
              <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-4"><?php esc_html_e('11. Contact Us', 'eight28'); ?></h2>
              <div class="space-y-4 text-[15px] text-[var(--color-midnight-logic)]/80 leading-relaxed">
                <p><?php esc_html_e('Questions, requests, or concerns about this Privacy Policy or our handling of your information?', 'eight28'); ?></p>
                <div class="space-y-2 mt-4">
                  <p>
                    <span class="eyebrow eyebrow-blue inline-block w-16"><?php esc_html_e('Email', 'eight28'); ?></span>
                    <a href="mailto:privacy@828marketingsolutions.com" class="text-[var(--color-midnight-logic)] font-medium underline hover:text-[var(--color-growth-signal)]">info@828marketingsolutions.com</a>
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
       FINAL CTA — Back to home / View Terms
       ════════════════════════════════════════════════════════════════════ -->
  <section class="hx-legal-rel relative isolate overflow-clip bg-white py-16 lg:py-20 border-t border-[rgba(26,28,41,0.08)]">
    <span class="brand-mark hx-legal-rel__mark" aria-hidden="true"></span>
    <div class="w-full max-w-3xl mx-auto px-4 sm:px-6 text-center">
      <p class="eyebrow eyebrow-blue mb-3"><?php esc_html_e('Related', 'eight28'); ?></p>
      <h2 class="font-display font-bold text-2xl lg:text-3xl text-[var(--color-midnight-logic)] mb-6">
        <?php esc_html_e('Need to read more?', 'eight28'); ?>
      </h2>
      <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <a href="<?php echo esc_url(eight28_url('/terms-conditions')); ?>" class="cta-primary group inline-flex items-center justify-center gap-2 bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] px-6 py-3 rounded-sm font-body font-medium text-[13px] uppercase tracking-[0.05em] hover:brightness-95 transition-all duration-200 min-w-[200px]">
          <?php esc_html_e('Terms & Conditions', 'eight28'); ?>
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
