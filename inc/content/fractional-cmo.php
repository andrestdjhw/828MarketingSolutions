<?php
/* Fractional CMO (EN /fractional-cmo/ · ES /es/director-de-marketing-fraccional/).
   Vault docs/redesign/copy/fractional-cmo.md, APPROVED v2 (Manuel, 2026-11-06).
   Copy is final word for word; Daniel may change layout, spacing, visuals and
   photos only. The ES slug is mapped in inc/i18n.php (eight28_es_slugs()). */
return array(
  'seo' => array(
    'en' => array(
      'title' => 'Fractional CMO for Established Businesses | 828',
      'description' => 'A fractional CMO for established Hispanic-owned businesses with $1M+ in revenue: one plan, one person accountable for it. Start with a diagnosis.',
    ),
    'es' => array(
      'title' => 'Director de Marketing Fraccional | 828',
      'description' => 'Director de marketing fraccional para negocios de dueños hispanos con ingresos de $1 millón o más: un plan y una persona responsable.',
    ),
  ),
  'crumb' => array(
    'en' => 'Fractional CMO',
    'es' => 'Director de Marketing Fraccional',
  ),
  'schema' => 'WebPage',
  'service' => array(
    'en' => array(
      'name' => 'Fractional CMO',
      'description' => 'A fractional CMO for established Hispanic-owned businesses with $1M+ in revenue: one plan, one person accountable for it. Start with a diagnosis.',
    ),
    'es' => array(
      'name' => 'Director de marketing fraccional',
      'description' => 'Director de marketing fraccional para negocios de dueños hispanos con ingresos de $1 millón o más: un plan y una persona responsable.',
    ),
  ),
  'blocks' => array(
    // 1. Hero
    array(
      'type' => 'hero',
      'trust' => true,
      'en' => array(
        'eyebrow' => 'Fractional CMO',
        'h1' => 'Your marketing needs direction, and someone who answers for it.',
        'h1_sub' => 'A fractional CMO for established Hispanic-owned businesses with $1M+ in annual revenue.',
        'sub' => 'You\'re already paying for marketing: an agency, a freelancer, someone in-house. But nobody owns the plan, and nobody answers to you for what it\'s doing. A fractional CMO takes that seat part-time, without the cost of a full-time executive.',
        'link' => array('/industry-intelligence-report/', 'What\'s in the Report'),
        'photo' => array('Manuel Luna, 828\'s founder, reviewing a marketing plan with a business owner', 'photos'),
      ),
      'es' => array(
        'eyebrow' => 'Director de Marketing Fraccional',
        'h1' => 'Su marketing necesita dirección, y alguien que responda por ella.',
        'h1_sub' => 'Un director de marketing fraccional para negocios establecidos de dueños hispanos, con ingresos anuales de $1 millón o más.',
        'sub' => 'Usted ya paga por marketing: una agencia, un freelancer, alguien de su equipo. Pero nadie es dueño del plan y nadie le responde por lo que está logrando. Un director de marketing fraccional ocupa ese puesto a tiempo parcial, sin el costo de un ejecutivo de tiempo completo.',
        'link' => array('/industry-intelligence-report/', 'Qué incluye el Informe'),
        'photo' => array('Manuel Luna, fundador de 828, revisa un plan de marketing con un dueño de negocio', 'photos'),
      ),
    ),
    // 2. Sound familiar? (second person on purpose: not quotes or testimonials)
    array(
      'type' => 'section',
      'bg' => 'soft',
      'narrow' => true,
      'list_style' => 'statement',
      'en' => array(
        'h2' => 'Sound familiar?',
        'list' => array(
          'You spend on marketing every month and can\'t say what it\'s buying.',
          'Every vendor reports on its own piece, and nobody puts the pieces together.',
          'Decisions get made by whoever pitched last.',
          'You\'re the marketing director by default, and you don\'t have the hours.',
          'You\'ve outgrown "someone posts for us," but a full-time marketing executive doesn\'t make sense yet.',
        ),
        'after' => 'That isn\'t a vendor problem. It\'s an empty seat.',
      ),
      'es' => array(
        'h2' => '¿Le suena familiar?',
        'list' => array(
          'Cada mes paga por marketing y no puede decir qué está comprando.',
          'Cada proveedor le reporta su parte, y nadie junta las piezas.',
          'Las decisiones las toma quien le presentó la última propuesta.',
          'Usted terminó siendo el director de marketing, y no le alcanzan las horas.',
          'Ya creció más allá de "alguien nos hace las publicaciones", pero un ejecutivo de marketing de tiempo completo todavía no tiene sentido.',
        ),
        'after' => 'No es un problema de proveedores. Es un puesto vacío.',
      ),
    ),
    // 3. Direction + Accountability
    array(
      'type' => 'section',
      'cols' => 2,
      'en' => array(
        'h2' => 'Direction and accountability, from one person.',
        'intro' => 'A fractional CMO is a senior marketing leader who works with your business part-time. At 828 the seat has two jobs.',
        'cards' => array(
          array('h3' => 'Direction', 'accent' => true, 'list' => array(
            'One marketing plan, built on the diagnosis of your industry, your competitors and your buyers.',
            'The order to do things in: what to fix first, what to stop paying for, what can wait.',
            'Budget recommendations tied to the plan, decided with you.',
          )),
          array('h3' => 'Accountability', 'accent' => true, 'list' => array(
            'One person who answers to you for the whole plan, not just one channel.',
            'Your people and vendors work against the same plan, and their work is checked against it.',
            'A monthly report, in English or Spanish: what was done, what it was for, what changed, and what isn\'t measured yet.',
          )),
        ),
        'after' => 'If something isn\'t measured yet, the report says so. It never shows up as a zero, or as a win.',
      ),
      'es' => array(
        'h2' => 'Dirección y rendición de cuentas, de una sola persona.',
        'intro' => 'Un director de marketing fraccional es un líder de marketing con experiencia que trabaja con su negocio a tiempo parcial. En 828, ese puesto tiene dos tareas.',
        'cards' => array(
          array('h3' => 'Dirección', 'accent' => true, 'list' => array(
            'Un solo plan de marketing, basado en el diagnóstico de su industria, su competencia y sus clientes.',
            'El orden correcto: qué arreglar primero, qué dejar de pagar y qué puede esperar.',
            'Recomendaciones de presupuesto ligadas al plan, decididas con usted.',
          )),
          array('h3' => 'Rendición de cuentas', 'accent' => true, 'list' => array(
            'Una persona que le responde por todo el plan, no solo por un canal.',
            'Su equipo y sus proveedores trabajan con el mismo plan, y su trabajo se revisa contra ese plan.',
            'Un resumen mensual, en inglés o en español: qué se hizo, para qué, qué cambió y qué todavía no se mide.',
          )),
        ),
        'after' => 'Si algo todavía no se mide, el resumen lo dice. Nunca aparece como cero, ni como un logro.',
      ),
    ),
    // 4. How it starts
    array(
      'type' => 'section',
      'bg' => 'soft',
      'cols' => 4,
      'en' => array(
        'eyebrow' => 'Phase 1',
        'h2' => 'Diagnosis before treatment.',
        'body' => 'A CMO who starts with opinions is guessing. Ours starts with the <strong>Industry Intelligence Report</strong>: your industry\'s economics, your local competitors, how your buyers compare and decide, and the order to fix what\'s in the way. The Report becomes the plan the CMO works from.',
        'cards' => array(
          array('Tell us about your business.', 'One short form, in English or Spanish.'),
          array('Talk with us.', 'Before the call we run a Market Scan, a free analysis of your market and your website, so the conversation starts with facts. No sales pitch.'),
          array('Get your Report.', 'Fixed scope, delivered in 2–3 weeks, walked through with you on a call.'),
          array('If it\'s a fit, Manuel takes the seat.', 'The scope of the CMO work is set from what the Report found.'),
        ),
        'links' => array(array('/industry-intelligence-report/', 'What\'s in the Report')),
      ),
      'es' => array(
        'eyebrow' => 'Fase 1',
        'h2' => 'Primero el diagnóstico, después el tratamiento.',
        'body' => 'Un director de marketing que empieza con opiniones está adivinando. El nuestro empieza con el <strong>Informe de Inteligencia de Industria</strong>: la economía de su industria, su competencia local, cómo comparan y deciden sus clientes, y el orden para resolver lo que le estorba. El Informe se convierte en el plan con el que trabaja el director de marketing.',
        'cards' => array(
          array('Cuéntenos de su negocio.', 'Un formulario breve, en inglés o en español.'),
          array('Hablemos.', 'Antes de la llamada hacemos un Market Scan (análisis gratuito de su mercado y su sitio web), para empezar la conversación con datos. Sin discurso de ventas.'),
          array('Reciba su Informe.', 'Alcance definido, entregado en 2 a 3 semanas y explicado con usted en una llamada.'),
          array('Si hay buena afinidad, Manuel ocupa el puesto.', 'El alcance del trabajo como director de marketing se define con lo que encontró el Informe.'),
        ),
        'links' => array(array('/industry-intelligence-report/', 'Qué incluye el Informe')),
      ),
    ),
    // 5. What you get
    array(
      'type' => 'section',
      'narrow' => true,
      'en' => array(
        'h2' => 'What the seat looks like, every month.',
        'list' => array(
          '<strong>A monthly review session with Manuel</strong> to go over priorities, decisions and what comes next.',
          '<strong>The monthly report</strong>, in English or Spanish, in a format you can share with your partners or family.',
          '<strong>A quarterly plan review</strong>: what worked, what didn\'t, what changes next quarter.',
          '<strong>Your vendors and team, on one plan</strong>: briefs, priorities and a straight answer on whether each piece is doing its job.',
          '<strong>Your choice of who executes</strong>: your current people and vendors, or 828\'s team running the work under the same plan.',
          '<strong>What we build is yours:</strong> website, domain, logins, ad accounts.',
        ),
      ),
      'es' => array(
        'h2' => 'Así se ve el puesto, cada mes.',
        'list' => array(
          '<strong>Una sesión de revisión mensual con Manuel</strong> para repasar prioridades, decisiones y los siguientes pasos.',
          '<strong>El resumen mensual</strong>, en inglés o en español, en un formato que puede compartir con sus socios o su familia.',
          '<strong>Una revisión trimestral del plan</strong>: qué funcionó, qué no y qué cambia el próximo trimestre.',
          '<strong>Sus proveedores y su equipo, con un solo plan</strong>: instrucciones claras, prioridades y una respuesta directa sobre si cada parte está cumpliendo.',
          '<strong>Usted decide quién ejecuta</strong>: su equipo y proveedores actuales, o el equipo de 828 con el mismo plan.',
          '<strong>Lo que construimos es suyo:</strong> sitio web, dominio, accesos y cuentas de anuncios.',
        ),
      ),
    ),
    // 6. Who sits in the seat (bio = Manuel's draft; he may still edit it)
    array(
      'type' => 'section',
      'bg' => 'soft',
      'en' => array(
        'h2' => 'You work with Manuel Luna.',
        'body' => array(
          'Manuel Luna is the founder and CEO of 828 Marketing Solutions. As your fractional CMO, he works with you directly, in English or Spanish, and he\'s the one who answers to you. Behind him is 828\'s team, the same people who build the diagnosis, the brand, the website and the campaigns.',
          'Manuel Luna founded 828 Marketing Solutions to translate industries for the owners who run them. He studied Applied Economics at Cal State LA and builds every plan from data: the market, the buyer, and what the numbers say. A pilot and Ironman athlete, he runs marketing the same way: a plan, a checklist, and no guessing.',
        ),
        'photo' => array('Manuel Luna, founder and CEO of 828 Marketing Solutions', 'photos'),
      ),
      'es' => array(
        'h2' => 'Usted trabaja con Manuel Luna.',
        'body' => array(
          'Manuel Luna es el fundador y director general (CEO) de 828 Marketing Solutions. Como su director de marketing fraccional, trabaja directamente con usted, en inglés o en español, y es quien le responde. Detrás de él está el equipo de 828, las mismas personas que construyen el diagnóstico, la marca, el sitio web y las campañas.',
          'Manuel Luna fundó 828 Marketing Solutions para traducir las industrias a los dueños que las dirigen. Estudió Economía Aplicada en Cal State LA y construye cada plan a partir de datos: el mercado, el cliente y lo que dicen los números. Es piloto y atleta de Ironman, y dirige el marketing de la misma forma: un plan, una lista de verificación y nada de adivinar.',
        ),
        'photo' => array('Manuel Luna, fundador y director general (CEO) de 828 Marketing Solutions', 'photos'),
      ),
    ),
    // 7. Who it's for
    array(
      'type' => 'section',
      'cols' => 2,
      'en' => array(
        'h2' => 'Built for established operators.',
        'cards' => array(
          array('h3' => 'A good fit', 'list' => array(
            'Your business has <strong>$1M or more in annual revenue</strong>.',
            'You already spend on marketing, or have an agency, freelancer or in-house person.',
            'You\'re making the marketing decisions yourself today, and you want someone senior to own them with you.',
            'You run a contracting, construction, home services, restaurant or professional services business, or something close to it.',
          )),
          array('h3' => 'Not a fit', 'list' => array(
            'You want guaranteed leads or a number of calls per month. We don\'t sell that.',
            'You\'re looking for the cheapest way to get posts and ads out.',
          )),
        ),
        'after' => 'Under $1M? The Report, or a free Market Scan, is usually the better first step, and the form tells you which.',
      ),
      'es' => array(
        'h2' => 'Para negocios establecidos.',
        'cards' => array(
          array('h3' => 'Encaja bien si', 'list' => array(
            'Su negocio tiene <strong>ingresos anuales de $1 millón o más</strong>.',
            'Ya invierte en marketing, o tiene una agencia, un freelancer o una persona de su equipo que lo maneja.',
            'Hoy usted toma las decisiones de marketing y quiere a alguien con experiencia que las asuma con usted.',
            'Su negocio es de construcción, contratista, servicios para el hogar, restaurante o servicios profesionales, o algo parecido.',
          )),
          array('h3' => 'No encaja si', 'list' => array(
            'Busca leads garantizados o un número fijo de llamadas al mes. Eso no lo vendemos.',
            'Busca la forma más barata de sacar publicaciones y anuncios.',
          )),
        ),
        'after' => '¿Sus ingresos son menores a $1 millón? El Informe, o un Market Scan gratuito, suele ser el mejor primer paso, y el formulario le dice cuál.',
      ),
    ),
    // 8. Comparison (no prices or salaries, R-13)
    array(
      'type' => 'section',
      'bg' => 'soft',
      'en' => array(
        'h2' => 'Where a fractional CMO fits.',
        'table' => array(
          'head' => array('<span class="sr-only">Question</span>', 'An agency', 'A full-time marketing executive', '828\'s fractional CMO'),
          'rows' => array(
            array('Owns the whole plan', 'Usually just its own service', 'Yes', 'Yes'),
            array('Answers to you for all of it', 'Reports on its own piece', 'Yes', 'Yes'),
            array('Time', 'As contracted', 'Full-time', 'Part-time'),
            array('Starts with', 'What it sells', 'Getting up to speed', 'A diagnosis of your market'),
            array('Team behind it', 'Its own team', 'Whoever you hire next', '828\'s team, if you want it'),
          ),
        ),
      ),
      'es' => array(
        'h2' => 'Dónde encaja un director de marketing fraccional.',
        'table' => array(
          'head' => array('<span class="sr-only">Pregunta</span>', 'Una agencia', 'Un ejecutivo de marketing de tiempo completo', 'El director de marketing fraccional de 828'),
          'rows' => array(
            array('Es dueño de todo el plan', 'Por lo general, solo de su servicio', 'Sí', 'Sí'),
            array('Le responde por todo', 'Reporta su propia parte', 'Sí', 'Sí'),
            array('Tiempo', 'Lo contratado', 'Tiempo completo', 'Tiempo parcial'),
            array('Empieza con', 'Lo que vende', 'Ponerse al día', 'Un diagnóstico de su mercado'),
            array('Equipo detrás', 'Su propio equipo', 'A quien usted contrate', 'El equipo de 828, si usted lo quiere'),
          ),
        ),
      ),
    ),
    // 9. Why owners trust 828 (home §8 bullets reused verbatim, no new claims)
    array(
      'type' => 'section',
      'trust' => true,
      'en' => array(
        'h2' => 'Plain answers, in your language',
        'list' => array(
          '<strong>Bilingual, for real.</strong> Every page, form, call and Report in English or Spanish, with the same quality. Your site leads in English where your buyers search; you get the plan in the language you think in.',
          '<strong>Hispanic-owned.</strong> We know the pride behind a business built from nothing, and how hard it is to put it into words a bigger buyer trusts.',
          '<strong>We\'ll tell you if it\'s not time.</strong> If Phase 1 doesn\'t fit your stage yet, the form says so and we send you a free Market Scan instead.',
          '<strong>A person answers.</strong> Call +1 (949) 775-5940. Our office is in Irvine, California.',
        ),
      ),
      'es' => array(
        'h2' => 'Respuestas claras, en su idioma',
        'list' => array(
          '<strong>Bilingües de verdad.</strong> Cada página, formulario, llamada e Informe en inglés o en español, con la misma calidad. Su sitio va en inglés donde buscan sus clientes; usted recibe el plan en el idioma en que piensa.',
          '<strong>Agencia de dueños hispanos.</strong> Conocemos el orgullo de un negocio construido desde cero, y lo difícil que es explicarlo como lo espera un cliente de alto nivel.',
          '<strong>Le decimos si todavía no es el momento.</strong> Si la Fase 1 aún no corresponde a la etapa de su negocio, el formulario se lo dice y le enviamos un Market Scan gratuito.',
          '<strong>Le contesta una persona.</strong> Llame al +1 (949) 775-5940. Nuestra oficina está en Irvine, California.',
        ),
      ),
    ),
    // 10. FAQ
    array(
      'type' => 'faq',
      'en' => array(
        'h2' => 'Questions owners ask about a fractional CMO',
        'items' => array(
          array('What is a fractional CMO?', 'A senior marketing leader who works with your business part-time instead of full-time. You get someone who owns the plan and answers for it, without hiring an executive.'),
          array('How is that different from hiring an agency?', 'An agency usually runs its own service: ads, a website, social. A fractional CMO decides what the whole plan should be, in what order, and holds every piece to it, including the agency.'),
          array('How much does it cost?', 'We don\'t publish prices. Every engagement starts with the Industry Intelligence Report, and the scope of the CMO work is set from what it finds.'),
          array('Do I have to replace my agency or my marketing person?', 'No. Usually the opposite: the CMO gives them a clear plan and checks the work against it. If a piece isn\'t doing its job, you\'ll hear it plainly and decide together.'),
          array('Do you guarantee results?', 'No. We don\'t promise leads, calls or revenue numbers. What you get is a plan, clear priorities and a monthly report that shows what was done, why, and what changed, including what isn\'t measured yet.'),
          array('Is $1M in revenue a hard rule?', 'It\'s a guide. Below it, the Report or a free Market Scan is usually the better first step. The form asks your revenue range and tells you which step fits.'),
          array('Can we work in Spanish?', 'Yes. Meetings, the plan and the monthly report in English or Spanish. Your marketing speaks the language of your buyers, usually English.'),
          array('How long is the engagement?', 'The fractional CMO engagement has a six-month minimum, so the plan has time to work. The Industry Intelligence Report comes first, as its own fixed-scope step.'),
        ),
      ),
      'es' => array(
        'h2' => 'Lo que preguntan los dueños sobre un director de marketing fraccional',
        'items' => array(
          array('¿Qué es un director de marketing fraccional?', 'Un líder de marketing con experiencia que trabaja con su negocio a tiempo parcial en lugar de tiempo completo. Tiene a alguien que es dueño del plan y responde por él, sin contratar a un ejecutivo.'),
          array('¿En qué se diferencia de contratar una agencia?', 'Una agencia por lo general maneja su propio servicio: anuncios, un sitio web, redes sociales. Un director de marketing fraccional decide cuál debe ser todo el plan, en qué orden, y revisa cada parte contra ese plan, incluida la agencia.'),
          array('¿Cuánto cuesta?', 'No publicamos precios. Todo proyecto empieza con el Informe de Inteligencia de Industria, y el alcance del trabajo como director de marketing se define con lo que encuentra.'),
          array('¿Tengo que cambiar a mi agencia o a mi persona de marketing?', 'No. Por lo general es al revés: el director de marketing les da un plan claro y revisa el trabajo contra ese plan. Si una parte no está cumpliendo, se lo diremos con claridad y decidirán juntos.'),
          array('¿Garantizan resultados?', 'No. No prometemos leads, llamadas ni cifras de ingresos. Lo que recibe es un plan, prioridades claras y un resumen mensual que muestra qué se hizo, por qué y qué cambió, incluido lo que todavía no se mide.'),
          array('¿Lo de $1 millón en ingresos es una regla fija?', 'Es una guía. Por debajo de esa cifra, el Informe o un Market Scan gratuito suele ser el mejor primer paso. El formulario le pregunta el rango de sus ingresos y le dice qué paso le conviene.'),
          array('¿Podemos trabajar en español?', 'Sí. Reuniones, el plan y el resumen mensual en inglés o en español. Su marketing habla el idioma de sus clientes, que por lo general es el inglés.'),
          array('¿Cuánto dura el compromiso?', 'El trabajo como director de marketing fraccional tiene un plazo mínimo de seis meses, para que el plan tenga tiempo de funcionar. Primero va el Informe de Inteligencia de Industria, como un paso aparte con alcance definido.'),
        ),
      ),
    ),
    // 11. Final CTA band (replaces the global band)
    array(
      'type' => 's6',
      'en' => array(
        'h2' => 'Start with the diagnosis.',
        'body' => 'Before anyone takes the seat, find out what your market actually sees. Fixed scope, 2–3 weeks, in English or Spanish.',
      ),
      'es' => array(
        'h2' => 'Empiece por el diagnóstico.',
        'body' => 'Antes de que alguien ocupe el puesto, descubra qué ve realmente su mercado. Alcance definido, de 2 a 3 semanas, en inglés o en español.',
      ),
    ),
  ),
);
