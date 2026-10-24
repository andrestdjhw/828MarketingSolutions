<?php
/**
 * 828 Marketing Solutions — Shared template data
 * Single source of truth for case studies, industries, and authority anchors.
 * Loaded by templates via require_once.
 *
 * 'image' (industries) = 828's own client-work mockups, Media Library — used
 *                        by the Home carousel only.
 * 'photo'              = subpage photo in /images/stock — from 828 client
 *                        sites where possible, Unsplash otherwise (source of
 *                        each file in images/stock/CREDITS.md). Case-study
 *                        photos must not identify the client (anonymized).
 */

// ?ver= is the file's modification time, so replacing a photo under the same
// file name busts browser / LiteSpeed caches instead of serving the old one.
function eight28_stock_photo($file) {
  $path = get_theme_file_path('/images/stock/' . $file);
  $ver  = file_exists($path) ? filemtime($path) : false;
  $url  = get_theme_file_uri('/images/stock/' . $file);
  return $ver ? add_query_arg('ver', $ver, $url) : $url;
}

/* ─── 8 Launch Case Studies (anonymized per brief Section 9.2) ──────────── */
function eight28_get_case_studies() {
  return [
    [
      'industry' => __('Restaurants & Food', 'eight28'), 'industry_slug' => 'restaurants', 'location' => __('Orange County', 'eight28'),
      'phases'   => [1,2,3,4,5],
      'photo'    => 'case-restaurant.webp',
      'headline' => __('They built the restaurant. The market didn\'t see it. Here\'s what changed.', 'eight28'),
      'challenge' => __('Quiet weeknights despite better food than competitors.', 'eight28'),
      'transformation' => __('Full 5-Phase ecosystem — from positioning to paid acceleration.', 'eight28'),
      'proof' => __('225 conversions in 90 days at $19.59 CPL · $4,407 ad spend', 'eight28'),
    ],
    [
      'industry' => __('Home Services & Trades', 'eight28'), 'industry_slug' => 'home-services-and-trades', 'location' => __('Inland Empire', 'eight28'),
      'phases'   => [1,2,3,4,5],
      'photo'    => 'case-landscaping.webp',
      'headline' => __('They had the crew. The market didn\'t see it. Here\'s what changed.', 'eight28'),
      'challenge' => __('Referrals-only in a hyper-competitive landscape market.', 'eight28'),
      'transformation' => __('Built the visibility engine. Predictable pipeline replaced word-of-mouth.', 'eight28'),
      'proof' => __('45 conversions in 90 days at $97.48 CPL · $4,387 ad spend', 'eight28'),
    ],
    [
      'industry' => __('Janitorial & Commercial', 'eight28'), 'industry_slug' => 'janitorial-commercial', 'location' => __('Southern California', 'eight28'),
      'phases'   => [1,2,3,4,5],
      'photo'    => 'case-janitorial.webp',
      'headline' => __('They had the operation. The market didn\'t see it. Here\'s what changed.', 'eight28'),
      'challenge' => __('Fragmented bidding model in a $112B undermarketed industry.', 'eight28'),
      'transformation' => __('Positioned out of the bid race into a real B2B brand.', 'eight28'),
      'proof' => __('15 commercial-grade leads in 90 days at $97.36 CPL', 'eight28'),
    ],
    [
      'industry' => __('Retail & Wholesale', 'eight28'), 'industry_slug' => 'retail-wholesale-manufacturing', 'location' => __('North County', 'eight28'),
      'phases'   => [1,2,3,4,5],
      'photo'    => 'case-wholesale.webp',
      'headline' => __('They had the product. The market saw "one of dozens." Here\'s what changed.', 'eight28'),
      'challenge' => __('Commoditized in a category where everyone looked the same.', 'eight28'),
      'transformation' => __('Phase 1 B2B repositioning. Named the wholesale buyer. Rebuilt the narrative.', 'eight28'),
      'proof' => __('Full B2B market repositioning. Wholesale buyer narrative built.', 'eight28'),
    ],
    [
      'industry' => __('Beauty, Wellness & Personal Care', 'eight28'), 'industry_slug' => 'beauty-wellness', 'location' => __('Orange County', 'eight28'),
      'phases'   => [1,2,3,4,5],
      'photo'    => 'case-beauty.webp',
      'headline' => __('They built the practice. The market didn\'t see it. Here\'s what changed.', 'eight28'),
      'challenge' => __('Independent practitioner with no professional brand or web presence.', 'eight28'),
      'transformation' => __('Phases 1–4 complete. Strategic ideal-client framework + brand + web + daily presence.', 'eight28'),
      'proof' => __('Phases 1–4 complete. Phase 5 launching June 2026.', 'eight28'),
    ],
    [
      'industry' => __('Home Services & Trades', 'eight28'), 'industry_slug' => 'home-services-and-trades', 'location' => __('North County', 'eight28'),
      'phases'   => [1,2,3,4,5],
      'photo'    => 'case-home-premium.webp',
      'headline' => __('They had the reputation. The market didn\'t see it. Here\'s what changed.', 'eight28'),
      'challenge' => __('Word-of-mouth only in a premium service area worth winning.', 'eight28'),
      'transformation' => __('Built the qualified lead engine. Premium-area positioning made visible.', 'eight28'),
      'proof' => __('14 conversions in 90 days at $174.66 CPL · $2,445 ad spend', 'eight28'),
    ],
    [
      'industry' => __('Home Services & Trades', 'eight28'), 'industry_slug' => 'home-services-and-trades', 'location' => __('Orange County', 'eight28'),
      'phases'   => [1,2,3,4,5],
      'photo'    => 'case-contractors.webp',
      'headline' => __('They had the contractors. The market didn\'t see it. Here\'s what changed.', 'eight28'),
      'challenge' => __('Subcontractor stuck on referrals, no proactive B2B pipeline.', 'eight28'),
      'transformation' => __('Phase 4+5 unlocked active contractor relationships.', 'eight28'),
      'proof' => __('472 clicks in 90 days · 6 qualified contractor relationships · $3,725 spend', 'eight28'),
    ],
    [
      'industry' => __('Home Services & Trades', 'eight28'), 'industry_slug' => 'home-services-and-trades', 'location' => __('Albuquerque, NM', 'eight28'),
      'phases'   => [1,2,3,4,5],
      'photo'    => 'case-roofing.webp',
      'headline' => __('They had the roofing operation. The market didn\'t see it. Here\'s what changed.', 'eight28'),
      'challenge' => __('Established operator without a brand to match the service quality.', 'eight28'),
      'transformation' => __('Brand identity transformation in progress. Entering Phase 4 + 5.', 'eight28'),
      'proof' => __('Brand identity in progress. P4 + P5 launching.', 'eight28'),
    ],
  ];
}

/* ─── 8 Industries (order locked per brief Section 6.5) ─────────────────── */
function eight28_get_industries() {
  return [
    [
      'name'  => __('Home Services & Trades', 'eight28'),
      'slug'  => 'home-services-and-trades',
      'photo' => 'industry-home-services.webp',
      'image' => '/wp-content/uploads/2026/05/HomeServicesTrades828.png', // e.g. '/wp-content/uploads/2026/05/industry-home-services.jpg'
      'copy'  => __('When the operator is better than the market sees — that\'s the gap we close. Roofing. Drywall. Landscape. Painting. Tree service. We\'ve built the visibility engine for the operators who actually do the work.', 'eight28'),
    ],
    [
      'name'  => __('Restaurants & Food Service', 'eight28'),
      'slug'  => 'restaurants',
      'photo' => 'industry-restaurants.webp',
      'image' => '/wp-content/uploads/2026/05/RestaurantesComidas828.png',
      'copy'  => __('A full house is not the same as a full restaurant. We build the strategy that brings the right diners, on the right nights, paying the right ticket — for operators who already know how to feed them.', 'eight28'),
    ],
    [
      'name'  => __('Beauty, Wellness & Personal Care', 'eight28'),
      'slug'  => 'beauty-wellness',
      'photo' => 'case-beauty.webp',
      'image' => '/wp-content/uploads/2026/05/RetailWholesaleManufacturer.png',
      'copy'  => __('When the practitioner is real, the brand needs to be real too. We build the positioning that makes wellness operators choosable — beyond word-of-mouth and into market authority.', 'eight28'),
    ],
    [
      'name'  => __('Janitorial & Commercial Services', 'eight28'),
      'slug'  => 'janitorial-commercial',
      'photo' => 'industry-janitorial.webp',
      'image' => '/wp-content/uploads/2026/05/JanitorialIndustries.png',
      'copy'  => __('The $112B commercial cleaning industry is fragmented, undermarketed, and ready for the operator who treats it like a real business. We build the system that gets you out of the bid race.', 'eight28'),
    ],
    [
      'name'  => __('Retail, Wholesale & Manufacturing', 'eight28'),
      'slug'  => 'retail-wholesale-manufacturing',
      'photo' => 'industry-retail-wholesale.webp',
      'image' => '/wp-content/uploads/2026/05/image.png',
      'copy'  => __('When "one of dozens" is the market\'s default frame, the only path out is a B2B narrative that names the buyer specifically. We built it for a tortilleria. We can build it for you.', 'eight28'),
    ],
    [
      'name'  => __('Financial / Tax / Accounting', 'eight28'),
      'slug'  => 'financial-tax-accounting',
      'photo' => 'industry-financial.webp',
      'image' => '/wp-content/uploads/2026/05/FinancialAccounting828.png',
      'copy'  => __('We work with the people who train the Latino tax industry. CPAs, EAs, wealth advisors, bookkeepers, tax resolution specialists — operators who serve a community that English-first agencies don\'t understand.', 'eight28'),
    ],
    [
      'name'  => __('Healthcare & Specialty Services', 'eight28'),
      'slug'  => 'healthcare-specialty',
      'photo' => 'industry-healthcare.webp',
      'image' => '/wp-content/uploads/2026/05/HealthIndustries828.png',
      'copy'  => __('Cardiovascular health. Women\'s health. Specialty providers. We build the brand and content infrastructure for healthcare operators who serve patient communities the system has overlooked.', 'eight28'),
    ],
    [
      'name'  => __('Professional Services & B2B', 'eight28'),
      'slug'  => 'professional-services-b2b',
      'photo' => 'industry-b2b.webp',
      'image' => '/wp-content/uploads/2026/05/ProfesionalServicesB2bB828.png',
      'copy'  => __('B2B services are not consumer marketing. The buyer is sharper, the cycle is longer, the trust signals are different. We build for operators who sell to other operators — and need their visibility to match.', 'eight28'),
    ],
  ];
}

/* ─── 5-Phase Ecosystem (per brief Section 2.3) ─────────────────────────── */
function eight28_get_phases() {
  return [
    [
      'num'   => 1,
      'photo' => 'phase-intelligence.webp',
      'name'  => __('Intelligence', 'eight28'),
      'label' => __('Industry Intelligence Report', 'eight28'),
      'voice' => __('First, we figure out exactly why the market isn\'t seeing you.', 'eight28'),
      'bullets' => [
        __('Competitive landscape analysis', 'eight28'),
        __('Market positioning audit', 'eight28'),
        __('Ideal client framework', 'eight28'),
        __('Visibility gap diagnosis', 'eight28'),
      ],
      'deliverable' => __('A 30-page diagnostic report with the exact gaps that are costing you visibility — and the order to fix them.', 'eight28'),
      'timeline' => __('2–3 weeks', 'eight28'),
      'next' => __('You decide which phase to attack first based on the diagnosis.', 'eight28'),
    ],
    [
      'num'   => 2,
      'photo' => 'phase-brand.webp',
      'name'  => __('Brand', 'eight28'),
      'label' => __('Brand Identity', 'eight28'),
      'voice' => __('Then we make sure what they see reflects what you actually are.', 'eight28'),
      'bullets' => [
        __('Visual identity system', 'eight28'),
        __('Brand voice and messaging', 'eight28'),
        __('Logo, color, typography', 'eight28'),
        __('Brand book delivered', 'eight28'),
      ],
      'deliverable' => __('A complete brand identity system that matches the quality of the operation you actually run.', 'eight28'),
      'timeline' => __('4–6 weeks', 'eight28'),
      'next' => __('Brand applied across web, ads, and content from this point on.', 'eight28'),
    ],
    [
      'num'   => 3,
      'photo' => 'phase-website.webp',
      'name'  => __('Website', 'eight28'),
      'label' => __('Website', 'eight28'),
      'voice' => __('Then we build the home that captures every visitor.', 'eight28'),
      'bullets' => [
        __('Strategic website design', 'eight28'),
        __('Bilingual EN/ES support', 'eight28'),
        __('Conversion-optimized funnels', 'eight28'),
        __('Mobile-first build', 'eight28'),
      ],
      'deliverable' => __('A website built to convert — not to look pretty.', 'eight28'),
      'timeline' => __('4–8 weeks', 'eight28'),
      'next' => __('Live website becomes the destination for every Phase 4 + 5 effort.', 'eight28'),
    ],
    [
      'num'   => 4,
      'photo' => 'phase-presence.webp',
      'name'  => __('Presence', 'eight28'),
      'label' => __('Internet Presence', 'eight28'),
      'voice' => __('Then we put you in front of the right people, every day.', 'eight28'),
      'bullets' => [
        __('Daily social content', 'eight28'),
        __('Google Business optimization', 'eight28'),
        __('SEO foundation', 'eight28'),
        __('Reputation management', 'eight28'),
      ],
      'deliverable' => __('Daily visibility infrastructure: social, search, reviews, GMB.', 'eight28'),
      'timeline' => __('Ongoing monthly retainer', 'eight28'),
      'next' => __('Compounds with Phase 5 paid acceleration.', 'eight28'),
    ],
    [
      'num'   => 5,
      'photo' => 'phase-acceleration.webp',
      'name'  => __('Acceleration', 'eight28'),
      'label' => __('Paid Ads Management', 'eight28'),
      'voice' => __('Then we accelerate.', 'eight28'),
      'bullets' => [
        __('Google Ads + LSA management', 'eight28'),
        __('Meta + LinkedIn campaigns', 'eight28'),
        __('Conversion tracking', 'eight28'),
        __('Weekly optimization', 'eight28'),
      ],
      'deliverable' => __('Predictable, measurable pipeline of qualified leads — reported in USD.', 'eight28'),
      'timeline' => __('Ongoing monthly retainer', 'eight28'),
      'next' => __('Quarterly strategic reviews. Continuous optimization.', 'eight28'),
    ],
  ];
}
/* ─── FAQs per page (SEO + content) ─────────────────────────────────────── */
// Rendered by template-parts/faq.php before each page's final CTA.
// Answers only restate what the site already says (services, phase
// timelines, deliverables, location, pricing policy, the Terms' results
// disclaimer). Keep them factual: they are also published as FAQPage
// structured data for search engines.
function eight28_get_faqs($page = 'home') {
  switch ($page) {
    case 'cases':      return eight28_get_faqs_cases();
    case 'how':        return eight28_get_faqs_how();
    case 'industries': return eight28_get_faqs_industries();
  }
  return [
    [
      'q' => __('What does 828 Marketing Solutions do?', 'eight28'),
      'a' => __('828 is a bilingual marketing agency based in Irvine, California. We build the growth system that makes the market see and choose businesses that have already built something real — from market intelligence and brand identity to websites, daily online presence and paid ads.', 'eight28'),
    ],
    [
      'q' => __('Who do you work with?', 'eight28'),
      'a' => __('Operators who have outworked their competition but aren\'t getting the visibility they deserve — especially Hispanic-owned businesses and businesses that serve the Hispanic market. We work across home services and trades, restaurants, beauty and wellness, janitorial, retail and wholesale, financial and tax, healthcare and B2B services.', 'eight28'),
    ],
    [
      'q' => __('Do you offer marketing in Spanish?', 'eight28'),
      'a' => __('Yes. 828 is a bilingual agency: every strategy, campaign and report works in English and Spanish, because the Hispanic market thinks in two languages.', 'eight28'),
    ],
    [
      'q' => __('What is the 828 5-Phase Ecosystem?', 'eight28'),
      'a' => __('It\'s how we take a business from invisible to chosen: 1) Intelligence, 2) Brand, 3) Website, 4) Internet Presence and 5) Paid Ads Acceleration. Most clients start with Phase 1 — the diagnosis before the treatment.', 'eight28'),
    ],
    [
      'q' => __('What is the Industry Intelligence Report?', 'eight28'),
      'a' => __('It\'s Phase 1: a 30-page diagnostic report on your industry, your competition and exactly why the market isn\'t seeing you yet — competitive landscape, market positioning audit, ideal client framework and visibility gap diagnosis — plus the order to fix it. It takes 2–3 weeks.', 'eight28'),
    ],
    [
      'q' => __('How much does it cost?', 'eight28'),
      'a' => __('We don\'t publish pricing. Every operation is different, so we start with the diagnosis and then quote based on what you actually need. No generic packages.', 'eight28'),
    ],
    [
      'q' => __('How long does each phase take?', 'eight28'),
      'a' => __('The Industry Intelligence Report takes 2–3 weeks, brand identity 4–6 weeks and a website 4–8 weeks. Internet presence and paid ads run as ongoing monthly programs, optimized weekly and reviewed quarterly.', 'eight28'),
    ],
    [
      'q' => __('Do you only work with businesses in Orange County?', 'eight28'),
      'a' => __('No. Our office is in Irvine, California, and we serve Orange County, Southern California and businesses in all 50 states.', 'eight28'),
    ],
    [
      'q' => __('How do I get started?', 'eight28'),
      'a' => __('Book a free 30-minute strategy call — no pitch, no fluff, just the diagnosis. Fill out the form at the top of this page or call us at (949) 775-5940.', 'eight28'),
    ],
  ];
}

function eight28_get_faqs_cases() {
  return [
    [
      'q' => __('Are these real clients?', 'eight28'),
      'a' => __('Yes. Every case study is a real 828 client. We keep business names anonymous to protect their privacy, but the industries, locations and numbers are real.', 'eight28'),
    ],
    [
      'q' => __('Why are all results reported in USD?', 'eight28'),
      'a' => __('Every metric we report is normalized to US dollars — no vanity numbers, no currency tricks. You see conversions, cost per lead and ad spend in real money.', 'eight28'),
    ],
    [
      'q' => __('What does CPL mean?', 'eight28'),
      'a' => __('Cost per lead: the ad spend divided by the number of leads a campaign produced. For example, 225 conversions at a $19.59 CPL means each lead cost about $19.59 in advertising.', 'eight28'),
    ],
    [
      'q' => __('What do the numbers 1 to 5 on each case mean?', 'eight28'),
      'a' => __('They are the five phases of the 828 Ecosystem — Intelligence, Brand, Website, Presence and Acceleration — included in that engagement.', 'eight28'),
    ],
    [
      'q' => __('Can you get the same results for my business?', 'eight28'),
      'a' => __('Past results don\'t guarantee future ones: every operation and market is different. What doesn\'t change is the process — we start with the diagnosis, find exactly why the market isn\'t seeing you, and fix it in the right order.', 'eight28'),
    ],
    [
      'q' => __('Do you have results in other industries?', 'eight28'),
      'a' => __('These are our documented launch case studies. We also work with financial and tax, healthcare and professional services operators — see the Industries page.', 'eight28'),
    ],
  ];
}

function eight28_get_faqs_how() {
  return [
    [
      'q' => __('Do I have to do all five phases?', 'eight28'),
      'a' => __('No. Some clients only need Phase 1 to course-correct internally; others need two, three or all five. The Industry Intelligence Report tells us what\'s broken and the order to fix it.', 'eight28'),
    ],
    [
      'q' => __('Why does everything start with Phase 1?', 'eight28'),
      'a' => __('Because strategy without diagnosis is guessing. The Industry Intelligence Report shows exactly why the market isn\'t seeing you before investing in brand, web or ads.', 'eight28'),
    ],
    [
      'q' => __('Can I go straight to a website or ads?', 'eight28'),
      'a' => __('Most clients start with Phase 1, the diagnosis before the treatment. With the report in hand, you decide which phase to attack first.', 'eight28'),
    ],
    [
      'q' => __('How long does the whole process take?', 'eight28'),
      'a' => __('Phase 1 takes 2–3 weeks, brand identity 4–6 weeks and the website 4–8 weeks. Internet presence and paid ads are ongoing monthly programs, optimized weekly and reviewed quarterly.', 'eight28'),
    ],
    [
      'q' => __('What do I receive in each phase?', 'eight28'),
      'a' => __('Phase 1: a 30-page diagnostic report. Phase 2: a complete brand identity system and brand book. Phase 3: a website built to convert. Phase 4: daily visibility across social, search, reviews and Google Business. Phase 5: a predictable pipeline of qualified leads, reported in USD.', 'eight28'),
    ],
    [
      'q' => __('Is everything bilingual?', 'eight28'),
      'a' => __('Yes. Websites include bilingual EN/ES support, and every strategy, campaign and report works in English and Spanish.', 'eight28'),
    ],
  ];
}

function eight28_get_faqs_industries() {
  return [
    [
      'q' => __('My industry isn\'t listed. Can you still help?', 'eight28'),
      'a' => __('Very likely. 828 doesn\'t segment by industry — we segment by emotion. If you\'ve built something real and the market isn\'t seeing it, the same diagnosis applies. These eight categories are proof, not gates.', 'eight28'),
    ],
    [
      'q' => __('Do you specialize in the Hispanic market?', 'eight28'),
      'a' => __('Yes. 828 is a bilingual agency specialized in the Hispanic market: we work with Hispanic-owned businesses and with businesses that serve Hispanic customers, in English and Spanish.', 'eight28'),
    ],
    [
      'q' => __('What size of business do you work with?', 'eight28'),
      'a' => __('Operations of very different sizes — from a 30-seat restaurant to a multi-location group or a 50-person contractor. Each one gets a scope built for what it actually needs, never a generic package.', 'eight28'),
    ],
    [
      'q' => __('Do you work with B2B companies?', 'eight28'),
      'a' => __('Yes. B2B buyers are sharper, the cycle is longer and the trust signals are different, so we build B2B positioning that names the buyer specifically — for example, we repositioned a tortilleria to sell to wholesale buyers.', 'eight28'),
    ],
    [
      'q' => __('Do you only work with businesses in California?', 'eight28'),
      'a' => __('No. We\'re based in Irvine, California, and work with operators in Orange County, across Southern California and in all 50 states.', 'eight28'),
    ],
  ];
}
