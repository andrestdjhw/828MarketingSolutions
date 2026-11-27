/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./src/i18n/es.js"
/*!************************!*\
  !*** ./src/i18n/es.js ***!
  \************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* ═══════════════════════════════════════════════════════════════════════════
   828 — Spanish dictionary for the React components (English → Spanish)
   ─────────────────────────────────────────────────────────────────────────
   STATUS: first draft (Oct 2026) — pending review by the 828 team.
   Same rules as inc/i18n/es.php: the key must match the English text in
   the component exactly; {placeholders} must be kept; missing keys fall
   back to English. Template copy (PHP pages) lives in inc/i18n/es.php.
   ═══════════════════════════════════════════════════════════════════════════ */

const ES = {
  // ─── Navigation (Navbar + Footer) ────────────────────────────────────────
  "Home": "Inicio",
  "Case Studies": "Casos de éxito",
  "How We Work": "Cómo trabajamos",
  // Approved short nav label (Daniel's note): keeps the Spanish nav on one line.
  "Fractional CMO": "Director fraccional",
  "Industries": "Industrias",
  "About": "Nosotros",
  "Contact": "Contacto",
  "Serving Orange County & Beyond": "Atendemos Orange County y más allá",
  "BUILD MY GROWTH PLAN": "MI PLAN DE CRECIMIENTO",
  "Toggle menu": "Abrir o cerrar menú",
  "828 Marketing Solutions is a Better Business Bureau Accredited Business": "828 Marketing Solutions es un negocio acreditado por el Better Business Bureau",
  "BBB Accredited Business": "Negocio acreditado BBB",
  "Connecting Intelligence with Intention.": "Conectamos inteligencia con intención.",
  "Serving all 50 states": "Atendemos los 50 estados",
  "Pages": "Páginas",
  "Follow": "Síguenos",
  "Built on Data. Designed to Win.": "Construido con datos. Diseñado para ganar.",
  "Privacy Policy": "Política de privacidad",
  "Terms & Conditions": "Términos y condiciones",
  // ─── Contact form ────────────────────────────────────────────────────────
  "Thanks for reaching out. We'll review your message and get back to you within 1 business day.": "Gracias por escribirnos. Revisaremos tu mensaje y te responderemos en 1 día hábil.",
  "- The 828 Marketing Solutions Team": "- El equipo de 828 Marketing Solutions",
  "First Name": "Nombre",
  "Last Name": "Apellido",
  "Company Name": "Nombre de la empresa",
  "Phone": "Teléfono",
  "Email": "Correo electrónico",
  "Website URL": "Sitio web",
  "Service Interest": "Servicio de interés",
  "City": "Ciudad",
  "Message": "Mensaje",
  "you@business.com": "tu@negocio.com",
  "yourbusiness.com": "tunegocio.com",
  "Select…": "Selecciona…",
  "What's your biggest growth challenge right now?": "¿Cuál es tu mayor reto de crecimiento en este momento?",
  "Select all that apply.": "Selecciona todas las que apliquen.",
  "Describe your biggest growth challenge in your own words…": "Describe tu mayor reto de crecimiento con tus propias palabras…",
  "Tell us what you're working on. We'll get back within one business day.": "Cuéntanos en qué estás trabajando. Te respondemos en un día hábil.",
  "I agree to 828 Marketing Solutions' {terms} and {privacy}.": "Acepto los {terms} y la {privacy} de 828 Marketing Solutions.",
  "Protected by reCAPTCHA. Google's {privacy} and {terms} apply.": "Protegido por reCAPTCHA. Aplican la {privacy} y los {terms} de Google.",
  "Terms of Service": "Términos del servicio",
  "Sending…": "Enviando…",
  "Submit": "Enviar",
  "We received your message.": "Recibimos tu mensaje.",
  "One of us will reach out within one business day to walk you through what the market is actually seeing about your business - and what to do about it.": "Alguien de nuestro equipo te contactará en un día hábil para explicarte lo que el mercado realmente está viendo de tu negocio - y qué hacer al respecto.",
  "Something went wrong. Please try again or email us directly.": "Algo salió mal. Inténtalo de nuevo o escríbenos directamente por correo.",
  // Validation
  "First name is required": "El nombre es obligatorio",
  "Last name is required": "El apellido es obligatorio",
  "Company name is required": "El nombre de la empresa es obligatorio",
  "Phone is required": "El teléfono es obligatorio",
  "Enter a valid phone number": "Ingresa un número de teléfono válido",
  "Email is required": "El correo electrónico es obligatorio",
  "Enter a valid email address": "Ingresa un correo electrónico válido",
  "Enter a valid URL": "Ingresa una URL válida",
  "Select a service interest": "Selecciona un servicio de interés",
  "City is required": "La ciudad es obligatoria",
  "Select at least one": "Selecciona al menos una opción",
  "Tell us what your challenge is": "Cuéntanos cuál es tu reto",
  "Message is required": "El mensaje es obligatorio",
  "Please acknowledge our Terms and Privacy Policy": "Debes aceptar nuestros Términos y la Política de privacidad",
  // Option LABELS only — the English value is what HubSpot receives.
  "Industry Report": "Reporte de industria",
  "Website Development & SEO": "Desarrollo web y SEO",
  "Social Media Management": "Gestión de redes sociales",
  "Paid Advertisement": "Publicidad pagada",
  "Brand Identity & Positioning": "Identidad y posicionamiento de marca",
  "Pitch Deck & Capabilities Development": "Pitch deck y presentación de capacidades",
  "Not enough leads coming in": "No me llegan suficientes clientes potenciales",
  "Customers don't know who we are": "Los clientes no saben quiénes somos",
  "Can't compete with bigger companies in our market": "No puedo competir con empresas más grandes en mi mercado",
  "Marketing feels expensive but unclear": "El marketing se siente caro y poco claro",
  "Other": "Otro",
  // ─── Cookie banner ───────────────────────────────────────────────────────
  "We use cookies": "Usamos cookies",
  "We use cookies and similar technologies to run this site, measure our advertising (Meta, Google) and understand how visitors use it. You can reject non-essential cookies — the site and the contact form will keep working. {policy}": "Usamos cookies y tecnologías similares para que este sitio funcione, medir nuestra publicidad (Meta, Google) y entender cómo lo usan los visitantes. Puedes rechazar las cookies no esenciales — el sitio y el formulario de contacto seguirán funcionando. {policy}",
  "Reject non-essential": "Rechazar no esenciales",
  "Accept all": "Aceptar todas",
  "Privacy choices": "Opciones de privacidad",
  // ─── Chatbot ─────────────────────────────────────────────────────────────
  "Hi — I'm the 828 Strategy Assistant. I can help with our 5-Phase Ecosystem, case studies, industries, or booking a strategy call. Ask in English or Spanish.": "Hola — soy el asistente de estrategia de 828. Puedo ayudarte con nuestro Ecosistema de 5 Fases, casos de éxito, industrias o a agendar una llamada estratégica. Pregunta en español o en inglés.",
  "Book a Strategy Call": "Agendar consulta",
  "5-Phase Ecosystem": "Ecosistema de 5 Fases",
  "Pricing": "Precios",
  "Bilingual Services": "Servicios bilingües",
  "Book a Call": "Agendar llamada",
  "Connecting Intelligence with Intention": "Conectamos inteligencia con intención",
  "Online now": "En línea",
  "Quick topics": "Temas rápidos",
  "Ask in English or Spanish…": "Pregunta en español o en inglés…",
  "Send message": "Enviar mensaje",
  "Close chat": "Cerrar chat",
  "Open chat": "Abrir chat"
};
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (ES);

/***/ },

/***/ "./src/i18n/index.js"
/*!***************************!*\
  !*** ./src/i18n/index.js ***!
  \***************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   LANG: () => (/* binding */ LANG),
/* harmony export */   englishPath: () => (/* binding */ englishPath),
/* harmony export */   localizeUrl: () => (/* binding */ localizeUrl),
/* harmony export */   switchUrl: () => (/* binding */ switchUrl),
/* harmony export */   t: () => (/* binding */ t),
/* harmony export */   tx: () => (/* binding */ tx)
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _es__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./es */ "./src/i18n/es.js");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__);



/* ═══════════════════════════════════════════════════════════════════════════
   828 i18n — React side of the EN/ES switch
   ─────────────────────────────────────────────────────────────────────────
   The language is decided in PHP (inc/i18n.php) from the URL (/es/…) and
   handed over as window.EIGHT28_I18N = { lang, base, urls: { en, es } }.
   Same model as the PHP dictionary: English text is the key, Spanish
   lives in ./es.js, and anything missing falls back to English.
   ═══════════════════════════════════════════════════════════════════════════ */

const config = typeof window !== "undefined" && window.EIGHT28_I18N || {};
const LANG = config.lang === "es" ? "es" : "en";
function t(text) {
  return LANG === "es" && _es__WEBPACK_IMPORTED_MODULE_1__["default"][text] ? _es__WEBPACK_IMPORTED_MODULE_1__["default"][text] : text;
}

// t() for sentences that embed elements (links). Placeholders look like
// {terms}; word order can differ per language, so the elements are slotted
// in wherever the translated sentence puts them.
//   tx("I agree to the {terms}.", { terms: <a>…</a> })
function tx(text, slots) {
  return t(text).split(/(\{\w+\})/).map((part, i) => {
    const m = part.match(/^\{(\w+)\}$/);
    return m && slots[m[1]] ? /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)((react__WEBPACK_IMPORTED_MODULE_0___default().Fragment), {
      children: slots[m[1]]
    }, i) : part;
  });
}

// Root-relative internal path → same path in the current language.
//   localizeUrl("/contact") → "/contact" (EN) or "/es/contact" (ES)
// Pages whose Spanish URL uses a Spanish slug (mirrors eight28_es_slugs() in inc/i18n.php).
const ES_SLUGS = {
  "fractional-cmo": "director-de-marketing-fraccional"
};
function swapSlug(path, toEs) {
  for (const [en, es] of Object.entries(ES_SLUGS)) {
    const from = toEs ? en : es;
    const to = toEs ? es : en;
    if (path === `/${from}` || path.startsWith(`/${from}/`) || path.startsWith(`/${from}?`)) return `/${to}${path.slice(from.length + 1)}`;
  }
  return path;
}

// Spanish path → the English path it stands for (marks the active nav link).
function englishPath(path) {
  return swapSlug(path, false);
}
function localizeUrl(href) {
  if (LANG !== "es" || typeof href !== "string" || !href.startsWith("/") || href.startsWith("//")) return href;
  return `${config.base || ""}/es${swapSlug(href, true)}`;
}

// The current page in the other language (keeps the query string).
function switchUrl(lang) {
  return config.urls && config.urls[lang] || "/";
}

/***/ },

/***/ "./src/scripts/Chatbot828.js"
/*!***********************************!*\
  !*** ./src/scripts/Chatbot828.js ***!
  \***********************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _i18n__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ../i18n */ "./src/i18n/index.js");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__);



/* ═══════════════════════════════════════════════════════════════════════════
   828 CHATBOT — Hardcoded responses, no API
   ─────────────────────────────────────────────────────────────────────────
   - Adapted from Imvera Group reference component
   - Brand: Midnight Logic + Growth Signal lime, Helvetica + Nebulica
   - Bilingual EN/ES via simple language detection on user input.
     On /es/ pages it greets and answers in Spanish by default.
   - Responses cover: 5-Phase Ecosystem, case studies, industries, contact
   ═══════════════════════════════════════════════════════════════════════════ */

// ── Config ────────────────────────────────────────────────────

const PHONE_DISPLAY = "+1 (949) 775-5940";
const PHONE_LINK = "tel:+19497755940";
const EMAIL_DISPLAY = "info@828marketingsolutions.com";
const EMAIL_LINK = "mailto:info@828marketingsolutions.com";
const CONTACT_LINK = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/contact");
const CASES_LINK = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/case-studies");
const HOW_LINK = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/how-we-work");
const ABOUT_LINK = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/about");
const INDUSTRIES_LINK = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/industries");

// ── Icons ─────────────────────────────────────────────────────
function BotIcon({
  className = ""
}) {
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("svg", {
    className: className,
    viewBox: "0 0 24 24",
    fill: "none",
    "aria-hidden": "true",
    children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
      d: "M12 3C8.134 3 5 6.134 5 10v2.2c0 .53-.21 1.04-.586 1.414L3 15h18l-1.414-1.386A2 2 0 0 1 19 12.2V10c0-3.866-3.134-7-7-7Z",
      stroke: "currentColor",
      strokeWidth: "1.7",
      strokeLinecap: "round",
      strokeLinejoin: "round"
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
      d: "M9 18c.4 1.2 1.5 2 3 2s2.6-.8 3-2",
      stroke: "currentColor",
      strokeWidth: "1.7",
      strokeLinecap: "round",
      strokeLinejoin: "round"
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("circle", {
      cx: "9.25",
      cy: "10.25",
      r: "1",
      fill: "currentColor"
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("circle", {
      cx: "14.75",
      cy: "10.25",
      r: "1",
      fill: "currentColor"
    })]
  });
}
function CloseIcon({
  className = ""
}) {
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("svg", {
    className: className,
    viewBox: "0 0 24 24",
    fill: "none",
    "aria-hidden": "true",
    children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
      d: "M6 6L18 18",
      stroke: "currentColor",
      strokeWidth: "1.9",
      strokeLinecap: "round"
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
      d: "M18 6L6 18",
      stroke: "currentColor",
      strokeWidth: "1.9",
      strokeLinecap: "round"
    })]
  });
}
function SendIcon({
  className = ""
}) {
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("svg", {
    className: className,
    viewBox: "0 0 24 24",
    fill: "none",
    "aria-hidden": "true",
    children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
      d: "M21 3L10 14",
      stroke: "currentColor",
      strokeWidth: "1.8",
      strokeLinecap: "round",
      strokeLinejoin: "round"
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
      d: "M21 3L14 21L10 14L3 10L21 3Z",
      stroke: "currentColor",
      strokeWidth: "1.8",
      strokeLinecap: "round",
      strokeLinejoin: "round"
    })]
  });
}
function PhoneIcon({
  className = ""
}) {
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
    className: className,
    viewBox: "0 0 24 24",
    fill: "none",
    "aria-hidden": "true",
    children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
      d: "M21 16.2V19a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3 5.18 2 2 0 0 1 5 3h2.8a2 2 0 0 1 2 1.72l.38 2.66a2 2 0 0 1-.58 1.72l-1.2 1.2a16 16 0 0 0 5.4 5.4l1.2-1.2a2 2 0 0 1 1.72-.58l2.66.38A2 2 0 0 1 21 16.2Z",
      stroke: "currentColor",
      strokeWidth: "1.7",
      strokeLinecap: "round",
      strokeLinejoin: "round"
    })
  });
}
function LinkIcon({
  className = ""
}) {
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("svg", {
    className: className,
    viewBox: "0 0 24 24",
    fill: "none",
    "aria-hidden": "true",
    children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
      d: "M14 5H19V10",
      stroke: "currentColor",
      strokeWidth: "1.7",
      strokeLinecap: "round",
      strokeLinejoin: "round"
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
      d: "M10 14L19 5",
      stroke: "currentColor",
      strokeWidth: "1.7",
      strokeLinecap: "round",
      strokeLinejoin: "round"
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
      d: "M19 14V18a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1H10",
      stroke: "currentColor",
      strokeWidth: "1.7",
      strokeLinecap: "round",
      strokeLinejoin: "round"
    })]
  });
}

// ── Language detection ───────────────────────────────────────
// Simple Spanish detector: looks for common Spanish words/chars
function isSpanish(text) {
  const t = text.toLowerCase();
  const spanishWords = ["hola", "buenos", "buenas", "qué", "que", "cómo", "como", "cuál", "cual", "donde", "dónde", "cuándo", "cuando", "por qué", "porque", "necesito", "quiero", "tienen", "tiene", "ofrecen", "ayuda", "ayúdame", "ayudame", "información", "informacion", "precio", "costo", "cuanto", "cuánto", "español", "espanol", "negocio", "empresa", "marketing", "estrategia", "servicio", "servicios", "agencia", "puedo", "podría", "podria", "gracias", "favor", "sí", "ñ"];
  return spanishWords.some(w => t.includes(w)) || /[ñáéíóúü¿¡]/.test(t);
}

// ── Bot logic ─────────────────────────────────────────────────
function msg(text, links = []) {
  return {
    id: Date.now() + Math.random(),
    text,
    sender: "bot",
    timestamp: new Date(),
    links
  };
}
function getBotResponse(rawInput) {
  const i = rawInput.toLowerCase();
  // Spanish if the visitor writes in Spanish, or if they're browsing /es/.
  const es = isSpanish(rawInput) || _i18n__WEBPACK_IMPORTED_MODULE_1__.LANG === "es";

  // ─── 5-Phase Ecosystem (general) ───────────────────────────
  if (i.includes("5-phase") || i.includes("5 phase") || i.includes("ecosystem") || i.includes("ecosistema") || i.includes("5 fase") || i.includes("cinco fase") || i.includes("how do you work") || i.includes("how does it work") || i.includes("como trabajan") || i.includes("cómo trabajan") || i.includes("proceso")) {
    return msg(es ? "El 828 5-Phase Ecosystem es nuestra respuesta a la pregunta '¿cómo hacemos que el mercado te vea?'. Cinco fases secuenciales: 01 Intelligence (diagnóstico), 02 Brand (identidad), 03 Website (sitio web), 04 Presence (presencia digital diaria), 05 Acceleration (paid ads). La mayoría de clientes empiezan con la Phase 1 — el Industry Intelligence Report — porque es el diagnóstico antes del tratamiento." : "The 828 5-Phase Ecosystem is our answer to one question: 'How do we make the market see you?' Five sequential phases: 01 Intelligence (diagnostic), 02 Brand (identity), 03 Website, 04 Presence (daily visibility), 05 Acceleration (paid ads). Most clients start with Phase 1 — the Industry Intelligence Report — because it's the diagnosis before the treatment.", [{
      label: es ? "Cómo trabajamos" : "How We Work",
      href: HOW_LINK
    }, {
      label: es ? "Agendar consulta" : "Book a Strategy Call",
      href: CONTACT_LINK
    }]);
  }

  // ─── Phase 1 / Intelligence Report ─────────────────────────
  if (i.includes("phase 1") || i.includes("fase 1") || i.includes("intelligence") || i.includes("inteligencia") || i.includes("report") || i.includes("reporte") || i.includes("diagnostic") || i.includes("diagnostico") || i.includes("diagnóstico")) {
    return msg(es ? "El Industry Intelligence Report (Phase 1) es nuestro punto de entrada. Es un análisis estratégico de tu industria, tu competencia, y por qué el mercado no te está viendo aún. La mayoría de los clientes empieza aquí — algunos solo necesitan esto para corregir el rumbo internamente. Otros descubren que necesitan 2, 3, o las cinco fases. El reporte nos dice qué está roto — y en qué orden arreglarlo." : "The Industry Intelligence Report (Phase 1) is our diagnostic gate. It's a strategic analysis of your industry, competition, and exactly why the market isn't seeing you yet. Most clients start here — some only need Phase 1 to course-correct internally. Others discover they need 2, 3, or all five phases. The report tells us what's broken — and the order to fix it.", [{
      label: es ? "Cómo trabajamos" : "How We Work",
      href: HOW_LINK
    }, {
      label: es ? "Agendar consulta" : "Book a Strategy Call",
      href: CONTACT_LINK
    }]);
  }

  // ─── Case Studies / Results ────────────────────────────────
  if (i.includes("case stud") || i.includes("caso") || i.includes("results") || i.includes("resultado") || i.includes("clients") || i.includes("clientes") || i.includes("portfolio") || i.includes("examples") || i.includes("ejemplos") || i.includes("transformation") || i.includes("transformacion") || i.includes("transformación")) {
    return msg(es ? "Tenemos 8 transformaciones reales documentadas: restaurantes, contratistas de paisajismo, limpieza comercial, tortillerías B2B, wellness, drywall, y techos. Todas las métricas en USD. Por ejemplo: un restaurante de Orange County logró 225 conversiones en 90 días a $19.59 por lead. Un landscape contractor del Inland Empire: 45 conversiones a $97.48 CPL en mercado hipercompetitivo. Mira los 8 casos completos en la página de Casos de éxito." : "We have 8 documented real transformations: restaurants, landscape contractors, commercial cleaning, B2B tortilleria, wellness, drywall, and roofing. All metrics in USD. For example: an OC restaurant achieved 225 conversions in 90 days at $19.59 CPL. An Inland Empire landscape contractor: 45 conversions at $97.48 CPL in a hyper-competitive market. See all 8 cases on the Case Studies page.", [{
      label: es ? "Ver casos de estudio" : "View Case Studies",
      href: CASES_LINK
    }, {
      label: es ? "Agendar consulta" : "Book a Strategy Call",
      href: CONTACT_LINK
    }]);
  }

  // ─── Industries ────────────────────────────────────────────
  if (i.includes("industr") || i.includes("rubro") || i.includes("sector") || i.includes("vertical") || i.includes("nicho") || i.includes("niche") || i.includes("restaurant") || i.includes("restaurante") || i.includes("trades") || i.includes("contratista") || i.includes("contractor") || i.includes("healthcare") || i.includes("salud") || i.includes("tax") || i.includes("impuesto") || i.includes("cleaning") || i.includes("limpieza") || i.includes("retail") || i.includes("wholesale") || i.includes("manufactur") || i.includes("beauty") || i.includes("wellness") || i.includes("belleza") || i.includes("bienestar")) {
    return msg(es ? "Trabajamos con 8 categorías de industria: Home Services & Trades, Restaurants & Food, Beauty & Wellness, Janitorial & Commercial, Retail/Wholesale/Manufacturing, Financial/Tax/Accounting, Healthcare & Specialty, y Professional Services & B2B. Pero 828 no segmenta por industria — segmentamos por emoción. La misma frase nos une: 'construí algo real, y el mercado no lo está viendo'." : "We work across 8 industry categories: Home Services & Trades, Restaurants & Food, Beauty & Wellness, Janitorial & Commercial, Retail/Wholesale/Manufacturing, Financial/Tax/Accounting, Healthcare & Specialty, and Professional Services & B2B. But 828 doesn't segment by industry — we segment by emotion. The same sentence connects them all: 'I built something real, and the market isn't seeing it.'", [{
      label: es ? "Ver industrias" : "View Industries",
      href: INDUSTRIES_LINK
    }, {
      label: es ? "Agendar consulta" : "Book a Strategy Call",
      href: CONTACT_LINK
    }]);
  }

  // ─── Pricing ───────────────────────────────────────────────
  if (i.includes("price") || i.includes("pricing") || i.includes("cost") || i.includes("precio") || i.includes("costo") || i.includes("cuanto") || i.includes("cuánto") || i.includes("how much") || i.includes("fee") || i.includes("tarifa")) {
    return msg(es ? "No publicamos precios en el sitio. Cada operación es distinta — un restaurante de 30 cubiertos, uno multi-local, y un contratista de 50 personas necesitan scopes diferentes. Empezamos siempre con Phase 1 (el diagnóstico), y de ahí cotizamos con base en lo que realmente necesitas. Sin paquetes genéricos." : "We don't post pricing on the site. Every operation is different — a 30-seat restaurant, a multi-location group, and a 50-person contractor each need different scopes. We always start with Phase 1 (the diagnosis), then quote based on what you actually need. No generic packages.", [{
      label: es ? "Agendar consulta" : "Book a Strategy Call",
      href: CONTACT_LINK
    }, {
      label: es ? "Cómo trabajamos" : "How We Work",
      href: HOW_LINK
    }]);
  }

  // ─── Bilingual / Hispanic market ───────────────────────────
  if (i.includes("spanish") || i.includes("español") || i.includes("espanol") || i.includes("hispanic") || i.includes("hispano") || i.includes("latino") || i.includes("latina") || i.includes("bilingual") || i.includes("bilingüe") || i.includes("bilingue")) {
    return msg(es ? "Sí — 828 es una agencia bilingüe especializada en el mercado hispano. Cada estrategia, campaña, y reporte funciona en ambos idiomas. La mayoría de nuestros clientes tienen staff y clientes bilingües — nosotros igualamos esa realidad. 'Conectamos inteligencia con intención' en ambos idiomas." : "Yes — 828 is a bilingual agency specialized in the Hispanic market. Every strategy, campaign, and report works in both languages. Most of our clients have bilingual staff and bilingual customers — we match that reality. 'Connecting Intelligence with Intention' in both languages.", [{
      label: es ? "Sobre 828" : "About 828",
      href: ABOUT_LINK
    }, {
      label: es ? "Agendar consulta" : "Book a Strategy Call",
      href: CONTACT_LINK
    }]);
  }

  // ─── Contact / How to reach ────────────────────────────────
  if (i.includes("contact") || i.includes("contacto") || i.includes("phone") || i.includes("teléfono") || i.includes("telefono") || i.includes("email") || i.includes("correo") || i.includes("call") || i.includes("llamar") || i.includes("reach") || i.includes("alcanzar") || i.includes("book") || i.includes("agendar") || i.includes("schedule") || i.includes("programa") || i.includes("meeting") || i.includes("reunión") || i.includes("reunion")) {
    return msg(es ? "Puedes agendar una consulta de 30 minutos sin compromiso vía TidyCal en nuestra página de contacto, o llamarnos directamente. Sin pitch, sin relleno — solo el diagnóstico." : "You can book a free 30-minute strategy call via TidyCal on our contact page, or call us directly. No pitch, no fluff — just the diagnosis.", [{
      label: es ? "Agendar consulta" : "Book a Strategy Call",
      href: CONTACT_LINK
    }, {
      label: PHONE_DISPLAY,
      href: PHONE_LINK
    }]);
  }

  // ─── About / Who is 828 ────────────────────────────────────
  if (i.includes("about") || i.includes("who") || i.includes("quien") || i.includes("quién") || i.includes("team") || i.includes("equipo") || i.includes("manuel") || i.includes("history") || i.includes("historia") || i.includes("company") || i.includes("empresa") || i.includes("agency") || i.includes("agencia")) {
    return msg(es ? "828 Marketing Solutions es una agencia liderada por Manuel Luna, basada en Irvine, CA. Existimos porque el mercado es más grande de lo que tu competencia se da cuenta. Trabajamos con operadores que ya construyeron algo real, pero el mercado no los está viendo todavía. Más detalle del equipo, la misión, y nuestras alianzas con líderes como Antonio Nava y Laura Elena Martinez en la página About." : "828 Marketing Solutions is an agency led by Manuel Luna, based in Irvine, CA. We exist because the market is bigger than your competition realizes. We work with operators who have built something real — but the market isn't seeing them yet. Full team, mission, and our authority anchors (Antonio Nava, Laura Elena Martinez) on the About page.", [{
      label: es ? "Sobre 828" : "About 828",
      href: ABOUT_LINK
    }, {
      label: es ? "Agendar consulta" : "Book a Strategy Call",
      href: CONTACT_LINK
    }]);
  }

  // ─── Greeting ──────────────────────────────────────────────
  if (i.includes("hello") || i.includes("hi ") || i === "hi" || i.includes("hey") || i.includes("hola") || i.includes("buenas") || i.includes("buen dia") || i.includes("buen día")) {
    return msg(es ? "¡Hola! Soy el asistente de 828. Puedo ayudarte con info sobre nuestro 5-Phase Ecosystem, casos de estudio, industrias, o agendar una consulta. ¿Qué te trae por aquí?" : "Hi! I'm the 828 assistant. I can help with info on our 5-Phase Ecosystem, case studies, industries, or booking a strategy call. What brings you here?", [{
      label: es ? "Cómo trabajamos" : "How We Work",
      href: HOW_LINK
    }, {
      label: es ? "Ver casos" : "View Cases",
      href: CASES_LINK
    }, {
      label: es ? "Agendar consulta" : "Book a Call",
      href: CONTACT_LINK
    }]);
  }

  // ─── Default ───────────────────────────────────────────────
  return msg(es ? "Puedo ayudarte con info sobre el 5-Phase Ecosystem, casos de estudio, industrias, precios, o agendar una consulta estratégica. ¿Qué te interesa más?" : "I can help with info on the 5-Phase Ecosystem, case studies, industries, pricing, or booking a strategy call. What are you most interested in?", [{
    label: es ? "Agendar consulta" : "Book a Strategy Call",
    href: CONTACT_LINK
  }, {
    label: es ? "Llamar" : "Call Us",
    href: PHONE_LINK
  }]);
}

// ── Component ─────────────────────────────────────────────────
function Chatbot828() {
  const [isOpen, setIsOpen] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false);
  const [inputMessage, setInputMessage] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)("");
  const [isTyping, setIsTyping] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false);
  const [messages, setMessages] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)([{
    id: 1,
    text: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Hi — I'm the 828 Strategy Assistant. I can help with our 5-Phase Ecosystem, case studies, industries, or booking a strategy call. Ask in English or Spanish."),
    sender: "bot",
    timestamp: new Date(),
    links: [{
      label: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("How We Work"),
      href: HOW_LINK
    }, {
      label: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Book a Strategy Call"),
      href: CONTACT_LINK
    }]
  }]);
  const endRef = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(null);
  const quickActions = (0,react__WEBPACK_IMPORTED_MODULE_0__.useMemo)(() => [{
    text: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("5-Phase Ecosystem"),
    num: "01"
  }, {
    text: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Case Studies"),
    num: "02"
  }, {
    text: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Industries"),
    num: "03"
  }, {
    text: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Pricing"),
    num: "04"
  }, {
    text: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Bilingual Services"),
    num: "05"
  }, {
    text: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Book a Call"),
    num: "06"
  }], []);
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    endRef.current?.scrollIntoView({
      behavior: "smooth"
    });
  }, [messages, isTyping]);
  function handleSend(e) {
    e?.preventDefault?.();
    if (!inputMessage.trim()) return;
    const text = inputMessage.trim();
    setMessages(prev => [...prev, {
      id: Date.now(),
      text,
      sender: "user",
      timestamp: new Date()
    }]);
    setInputMessage("");
    setIsTyping(true);
    setTimeout(() => {
      setMessages(prev => [...prev, getBotResponse(text)]);
      setIsTyping(false);
    }, 650);
  }

  // Brand tokens (matched to index.css :root)
  const MIDNIGHT = "#1A1C29";
  const LIME = "#A3CB37";
  const PAPER = "#F7F8FA";
  const STEEL = "#6D7A8A";
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
    className: "fixed bottom-4 right-4 z-[9999] sm:bottom-5 sm:right-5",
    style: {
      viewTransitionName: "chatbot"
    },
    children: [isOpen && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
      className: "mb-3 flex h-[31rem] w-[calc(100vw-1.25rem)] max-w-[22rem] flex-col overflow-hidden rounded-[24px] sm:h-[33rem]",
      style: {
        boxShadow: "0 22px 50px rgba(26,28,41,0.28)",
        border: `1px solid rgba(26,28,41,0.12)`,
        background: PAPER,
        fontFamily: "var(--font-body)"
      },
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
        className: "relative overflow-hidden px-4 py-3 text-white",
        style: {
          background: `linear-gradient(135deg, ${MIDNIGHT} 0%, #1A1C29 50%, #093D62 130%)`,
          borderBottom: `1px solid rgba(255,255,255,0.08)`
        },
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
          className: "absolute inset-0 opacity-[0.08]",
          style: {
            backgroundImage: `linear-gradient(transparent 95%, ${LIME} 95%), linear-gradient(90deg, transparent 95%, ${LIME} 95%)`,
            backgroundSize: "30px 30px"
          }
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
          className: "relative flex items-start justify-between gap-3",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
            className: "flex items-center gap-3",
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
              className: "flex h-10 w-10 items-center justify-center rounded-full",
              style: {
                background: `rgba(163,203,55,0.15)`,
                border: `1px solid rgba(163,203,55,0.45)`,
                color: LIME
              },
              children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(BotIcon, {
                className: "h-5 w-5"
              })
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
              children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
                className: "text-[10px] font-medium uppercase tracking-[0.18em]",
                style: {
                  color: LIME,
                  fontFamily: "var(--font-body)"
                },
                children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Connecting Intelligence with Intention")
              }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("h3", {
                className: "mt-1 text-[0.95rem] font-bold tracking-[-0.01em]",
                style: {
                  fontFamily: "var(--font-display)"
                },
                children: "828 Strategy Assistant"
              }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
                className: "mt-0.5 flex items-center gap-1.5",
                children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
                  className: "h-1.5 w-1.5 rounded-full",
                  style: {
                    background: LIME
                  }
                }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
                  className: "text-[10px] font-medium uppercase tracking-[0.14em]",
                  style: {
                    color: "rgba(255,255,255,0.7)"
                  },
                  children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Online now")
                })]
              })]
            })]
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("button", {
            type: "button",
            onClick: () => setIsOpen(false),
            className: "inline-flex h-8 w-8 items-center justify-center rounded-full transition",
            style: {
              background: "rgba(255,255,255,0.1)",
              border: "1px solid rgba(255,255,255,0.15)"
            },
            onMouseEnter: e => {
              e.currentTarget.style.background = "#fff";
              e.currentTarget.style.color = MIDNIGHT;
            },
            onMouseLeave: e => {
              e.currentTarget.style.background = "rgba(255,255,255,0.1)";
              e.currentTarget.style.color = "#fff";
            },
            "aria-label": (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Close chat"),
            children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(CloseIcon, {
              className: "h-4 w-4"
            })
          })]
        })]
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
        className: "flex-1 overflow-y-auto px-3 py-3",
        style: {
          background: PAPER
        },
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
          className: "space-y-3",
          children: [messages.map(message => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
            className: `flex ${message.sender === "user" ? "justify-end" : "justify-start"}`,
            children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
              className: "max-w-[88%] rounded-[18px] px-3.5 py-3 text-[0.875rem] leading-6",
              style: message.sender === "user" ? {
                background: MIDNIGHT,
                color: "#fff",
                borderRadius: "18px 18px 4px 18px",
                boxShadow: `0 2px 8px rgba(26,28,41,0.18)`,
                fontFamily: "var(--font-body)"
              } : {
                background: "#fff",
                color: MIDNIGHT,
                borderRadius: "18px 18px 18px 4px",
                border: `1px solid rgba(26,28,41,0.08)`,
                boxShadow: `0 2px 6px rgba(26,28,41,0.06)`,
                fontFamily: "var(--font-body)"
              },
              children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
                className: "m-0",
                children: message.text
              }), message.links?.length > 0 && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
                className: "mt-3 flex flex-wrap gap-2",
                children: message.links.map(link => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("a", {
                  href: link.href,
                  className: "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1.5 text-[11px] font-medium transition",
                  style: {
                    background: PAPER,
                    border: `1px solid rgba(26,28,41,0.1)`,
                    color: MIDNIGHT
                  },
                  onMouseEnter: e => {
                    e.currentTarget.style.borderColor = LIME;
                    e.currentTarget.style.color = LIME;
                  },
                  onMouseLeave: e => {
                    e.currentTarget.style.borderColor = "rgba(26,28,41,0.1)";
                    e.currentTarget.style.color = MIDNIGHT;
                  },
                  children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(LinkIcon, {
                    className: "h-3.5 w-3.5"
                  }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
                    children: link.label
                  })]
                }, `${message.id}-${link.href}`))
              })]
            })
          }, message.id)), isTyping && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
            className: "flex justify-start",
            children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
              className: "rounded-[18px] px-4 py-3",
              style: {
                background: "#fff",
                border: `1px solid rgba(26,28,41,0.08)`,
                borderRadius: "18px 18px 18px 4px",
                boxShadow: `0 2px 6px rgba(26,28,41,0.06)`
              },
              children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
                className: "flex gap-1.5",
                children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
                  className: "h-2 w-2 animate-pulse rounded-full",
                  style: {
                    background: MIDNIGHT
                  }
                }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
                  className: "h-2 w-2 animate-pulse rounded-full",
                  style: {
                    background: LIME,
                    animationDelay: "0.2s"
                  }
                }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
                  className: "h-2 w-2 animate-pulse rounded-full",
                  style: {
                    background: STEEL,
                    animationDelay: "0.4s"
                  }
                })]
              })
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
            ref: endRef
          })]
        })
      }), messages.length === 1 && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
        className: "border-t px-3 py-3",
        style: {
          borderColor: `rgba(26,28,41,0.08)`,
          background: "#fff"
        },
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
          className: "mb-2 text-[10px] font-medium uppercase tracking-[0.14em]",
          style: {
            color: LIME,
            fontFamily: "var(--font-body)"
          },
          children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Quick topics")
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
          className: "flex flex-wrap gap-2",
          children: quickActions.map(action => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("button", {
            type: "button",
            onClick: () => setInputMessage(action.text),
            className: "rounded-full px-2.5 py-1.5 text-[11px] font-medium transition",
            style: {
              background: PAPER,
              border: `1px solid rgba(26,28,41,0.1)`,
              color: MIDNIGHT,
              fontFamily: "var(--font-body)"
            },
            onMouseEnter: e => {
              e.currentTarget.style.borderColor = LIME;
              e.currentTarget.style.background = "rgba(163,203,55,0.08)";
              e.currentTarget.style.color = MIDNIGHT;
            },
            onMouseLeave: e => {
              e.currentTarget.style.borderColor = "rgba(26,28,41,0.1)";
              e.currentTarget.style.background = PAPER;
              e.currentTarget.style.color = MIDNIGHT;
            },
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
              className: "mr-1",
              style: {
                color: LIME,
                fontWeight: 700
              },
              children: action.num
            }), action.text]
          }, action.text))
        })]
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
        className: "border-t p-3",
        style: {
          borderColor: `rgba(26,28,41,0.08)`,
          background: "#fff"
        },
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("form", {
          onSubmit: handleSend,
          className: "flex items-center gap-2",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("input", {
            type: "text",
            value: inputMessage,
            onChange: e => setInputMessage(e.target.value),
            placeholder: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Ask in English or Spanish…"),
            className: "min-w-0 flex-1 rounded-full px-4 py-2.5 text-sm outline-none transition",
            style: {
              background: PAPER,
              border: `1px solid rgba(26,28,41,0.1)`,
              color: MIDNIGHT,
              fontFamily: "var(--font-body)"
            },
            onFocus: e => {
              e.currentTarget.style.borderColor = LIME;
              e.currentTarget.style.background = "#fff";
            },
            onBlur: e => {
              e.currentTarget.style.borderColor = "rgba(26,28,41,0.1)";
              e.currentTarget.style.background = PAPER;
            }
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("button", {
            type: "submit",
            disabled: !inputMessage.trim(),
            className: "inline-flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full transition",
            style: {
              background: LIME,
              color: MIDNIGHT,
              boxShadow: `0 8px 20px rgba(163,203,55,0.4)`
            },
            onMouseEnter: e => {
              e.currentTarget.style.opacity = "0.85";
            },
            onMouseLeave: e => {
              e.currentTarget.style.opacity = "1";
            },
            "aria-label": (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Send message"),
            children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(SendIcon, {
              className: "h-4 w-4"
            })
          })]
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
          className: "mt-3 flex flex-wrap items-center gap-3 text-[11px] font-medium",
          style: {
            color: "rgba(26,28,41,0.5)"
          },
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("a", {
            href: PHONE_LINK,
            className: "inline-flex items-center gap-1.5 transition",
            onMouseEnter: e => e.currentTarget.style.color = LIME,
            onMouseLeave: e => e.currentTarget.style.color = "rgba(26,28,41,0.5)",
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(PhoneIcon, {
              className: "h-3.5 w-3.5"
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
              children: PHONE_DISPLAY
            })]
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("a", {
            href: EMAIL_LINK,
            className: "truncate transition",
            onMouseEnter: e => e.currentTarget.style.color = LIME,
            onMouseLeave: e => e.currentTarget.style.color = "rgba(26,28,41,0.5)",
            children: EMAIL_DISPLAY
          })]
        })]
      })]
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("button", {
      type: "button",
      onClick: () => setIsOpen(prev => !prev),
      className: "group relative flex h-14 w-14 items-center justify-center rounded-full transition-all duration-300",
      style: {
        background: isOpen ? MIDNIGHT : `linear-gradient(135deg, ${MIDNIGHT} 0%, ${MIDNIGHT} 60%, ${LIME} 140%)`,
        color: isOpen ? "#fff" : LIME,
        boxShadow: `0 18px 40px rgba(26,28,41,0.35)`
      },
      onMouseEnter: e => {
        e.currentTarget.style.transform = "scale(1.05)";
      },
      onMouseLeave: e => {
        e.currentTarget.style.transform = "scale(1)";
      },
      "aria-label": isOpen ? (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Close chat") : (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Open chat"),
      children: [!isOpen && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("span", {
        className: "absolute -right-0.5 -top-0.5 flex h-3.5 w-3.5",
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
          className: "absolute inline-flex h-full w-full animate-ping rounded-full opacity-75",
          style: {
            background: LIME
          }
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
          className: "relative inline-flex h-3.5 w-3.5 rounded-full",
          style: {
            background: LIME
          }
        })]
      }), isOpen ? /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(CloseIcon, {
        className: "h-5 w-5"
      }) : /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(BotIcon, {
        className: "h-6 w-6"
      })]
    })]
  });
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Chatbot828);

/***/ },

/***/ "./src/scripts/ContactForm.js"
/*!************************************!*\
  !*** ./src/scripts/ContactForm.js ***!
  \************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _i18n__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ../i18n */ "./src/i18n/index.js");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__);



/* ═══════════════════════════════════════════════════════════════════════════
   828 CONTACT FORM v4.2 - Custom React form → HubSpot Forms API
   ─────────────────────────────────────────────────────────────────────────
   Posts directly to:
     https://api.hsforms.com/submissions/v3/integration/submit/{portal}/{form}

   No iframe, no embed widget - our own DOM, fully brand-styled.
   The HubSpot endpoint accepts the submission anonymously (no auth needed)
   and the lead lands in the CRM exactly as if it came through the embed.

   ANTI-SPAM (two layers):
   1. Honeypot field (invisible). Bots auto-fill all fields including the
      hidden one; we silently reject if it has any value.
   2. Google reCAPTCHA v3 invisible. Generates a fraud score (0.0-1.0) on
      submit and attaches it to the lead as a custom field. Score < 0.5
      typically means bot; Mannie can filter those in HubSpot views.
      (We do NOT block submits client-side - Google explicitly recommends
       NOT to, since attackers can read the threshold. Filtering happens
       in HubSpot or via WP server-side validation in a future iteration.)

   Field mapping confirmed with Manuel Luna (May 2026):
     - Standard properties:  firstname, lastname, company, phone, email,
                             website, city, message
     - Custom properties:    service_interest, biggest_growth_challenge,
                             growth_challenge__other

   CHANGE (June 2026): `annual_revenue_range` and `state` removed. Manuel
   pruned both from the HubSpot form after a lead analysis showed prospects
   were dropping off the form on those two fields. The React form below now
   matches the live HubSpot form exactly.

   CHANGE (Aug 2026) — AD ATTRIBUTION: the form was creating leads with no
   trace of the campaign that produced them. Two additions:
     a) UTM params are read from the URL on mount and cached in
        sessionStorage, so they survive the landing → /contact navigation.
        On submit they are sent as explicit contact properties.
     b) The HubSpot tracking cookie (`hubspotutk`) is sent as `context.hutk`,
        which is what lets HubSpot stitch the submission to the visitor's
        session and original source.

   ⚠ TWO PREREQUISITES OUTSIDE THIS FILE — without them the code runs but
     the data does not land:
     1. The HubSpot tracking code must be installed site-wide (wp_head).
        Until then `hubspotutk` never exists and `hutk` is simply omitted.
     2. The properties utm_source / utm_medium / utm_campaign / utm_content /
        utm_id must exist in the HubSpot portal AND be added to this form.
        HubSpot returns HTTP 400 for unknown field names — the exact failure
        mode we hit before with disallowed `context` keys.
   ═══════════════════════════════════════════════════════════════════════════ */

// ─── HubSpot config ──────────────────────────────────────────────────────

const HS_PORTAL_ID = "245142821";
const HS_FORM_ID = "f5c11a5a-02e9-4c74-a026-186c2ca036ee";
const HS_SUBMIT_URL = `https://api.hsforms.com/submissions/v3/integration/submit/${HS_PORTAL_ID}/${HS_FORM_ID}`;

// ─── Google reCAPTCHA v3 config ──────────────────────────────────────────
// Site key generated by Manuel at https://www.google.com/recaptcha/admin
// (Type: reCAPTCHA v3 INVISIBLE - NOT v2)
// This key is PUBLIC - safe to commit. The matching SECRET key never appears
// here; it would only be needed for server-side verification (future step).
const RECAPTCHA_SITE_KEY = "6LcLuPksAAAAAIkNHnaGokVVZ3JUVpjG935eF4Q5";

// ─── UTM capture config ──────────────────────────────────────────────────
// Each key here must match a HubSpot contact property name EXACTLY.
// `utm_term` is intentionally left out: it is only useful for Search
// campaigns and the property does not exist in the portal yet. Add it to
// this array ONLY after creating it in HubSpot and adding it to the form.
const UTM_KEYS = ["utm_source", "utm_medium", "utm_campaign", "utm_content", "utm_id"];
const UTM_STORAGE_KEY = "828_utm_params";

// Reads UTMs off the current URL and caches them for the rest of the session.
// Why sessionStorage: the ad lands the visitor on the home page or a service
// page, but they submit from /contact. Without caching, the params are gone
// by the time the form is posted and every lead looks like direct traffic.
function captureUtmParams() {
  if (typeof window === "undefined") return;
  const params = new URLSearchParams(window.location.search);
  const found = {};
  UTM_KEYS.forEach(key => {
    const value = params.get(key);
    if (value) found[key] = value;
  });

  // Only overwrite when this pageview actually carries UTMs, so an internal
  // navigation without params doesn't wipe the original attribution.
  if (Object.keys(found).length > 0) {
    try {
      sessionStorage.setItem(UTM_STORAGE_KEY, JSON.stringify(found));
    } catch {
      // Private mode / storage disabled — attribution is lost but the form
      // must keep working. Never let this throw into the render path.
    }
  }
}
function getStoredUtmParams() {
  if (typeof window === "undefined") return {};
  try {
    const raw = sessionStorage.getItem(UTM_STORAGE_KEY);
    return raw ? JSON.parse(raw) : {};
  } catch {
    return {};
  }
}

// Reads the HubSpot tracking cookie. Anchored to a cookie boundary so a
// different cookie whose name merely ends in "hubspotutk" can't match.
// Returns "" when the tracking code isn't installed yet.
function getHubspotCookie() {
  if (typeof document === "undefined") return "";
  const match = document.cookie.match(/(?:^|;\s*)hubspotutk=([^;]+)/);
  return match ? match[1] : "";
}

// ─── Meta (Facebook) Pixel — Lead conversion event ───────────────────────
// The pixel base code comes ONLY from the "Meta for WordPress" plugin
// (Oct 2026: the old WP Code snippet was removed — two base codes were part
// of the double-Lead problem). The plugin only fires PageView; this call is
// what tells Meta which visits turned into a lead.
//
// Browser + server (Conversions API): the plugin's OpenBridge mirrors every
// fbq event to the server with the SAME event_id, so Meta deduplicates the
// pair into one Lead. We set the eventID ourselves so it is unique per
// submission and visible when debugging in "Test events".
//
// Advanced matching: functions.php exposes the plugin's pixel ID as
// window.META_PIXEL_ID. Re-running `init` with the lead's data attaches it
// to this event (browser hashes it; OpenBridge forwards it to the server).
//
// `fbq` is defined by the base code. We check for it every time instead of
// assuming: the script is third-party and can be blocked by an ad blocker,
// a consent tool, or a network failure. A missing pixel must never break a
// real form submission — the lead is worth more than the analytics event.
function createMetaEventId() {
  if (typeof crypto !== "undefined" && typeof crypto.randomUUID === "function") {
    return `lead_${crypto.randomUUID()}`;
  }
  return `lead_${Date.now()}_${Math.random().toString(36).slice(2, 10)}`;
}

// Meta's normalization rules: lowercase, no surrounding spaces; phone as
// digits with country code (US default for 10-digit numbers); city without
// spaces or punctuation.
function buildMetaUserData(form) {
  const digits = form.phone.replace(/\D/g, "");
  const userData = {
    em: form.email.trim().toLowerCase(),
    ph: digits.length === 10 ? `1${digits}` : digits,
    fn: form.firstname.trim().toLowerCase(),
    ln: form.lastname.trim().toLowerCase(),
    ct: form.city.trim().toLowerCase().replace(/[^a-z]/g, "")
  };
  // Drop empties so we never overwrite good matching data with "".
  return Object.fromEntries(Object.entries(userData).filter(([, v]) => v));
}
function trackMetaLead(form) {
  if (typeof window === "undefined") return;
  if (typeof window.fbq !== "function") return;
  try {
    if (window.META_PIXEL_ID) {
      window.fbq("init", window.META_PIXEL_ID, buildMetaUserData(form));
    }
    window.fbq("track", "Lead", {
      content_name: "Contact Form"
    }, {
      eventID: createMetaEventId()
    });
  } catch {
    // Swallow: analytics must never surface as an error to the visitor.
  }
}

// ─── reCAPTCHA loader ────────────────────────────────────────────────────
// Module-level promise so multiple ContactForm instances on the same page
// share a single script load instead of racing each other.
let recaptchaLoader = null;
function loadRecaptcha() {
  if (recaptchaLoader) return recaptchaLoader;
  recaptchaLoader = new Promise((resolve, reject) => {
    // Skip if no real key configured (dev / staging)
    if (!RECAPTCHA_SITE_KEY || RECAPTCHA_SITE_KEY.startsWith("PASTE_")) {
      console.warn("[ContactForm] reCAPTCHA site key not configured. Submitting without token.");
      resolve(null);
      return;
    }

    // Already loaded?
    if (typeof window !== "undefined" && window.grecaptcha && window.grecaptcha.ready) {
      window.grecaptcha.ready(() => resolve(window.grecaptcha));
      return;
    }
    const scriptSrc = `https://www.google.com/recaptcha/api.js?render=${encodeURIComponent(RECAPTCHA_SITE_KEY)}`;
    const existing = document.querySelector(`script[src="${scriptSrc}"]`);
    if (existing) {
      existing.addEventListener("load", () => window.grecaptcha.ready(() => resolve(window.grecaptcha)));
      existing.addEventListener("error", () => reject(new Error("reCAPTCHA script failed to load")));
      return;
    }
    const script = document.createElement("script");
    script.src = scriptSrc;
    script.defer = true;
    script.async = true;
    script.onload = () => window.grecaptcha.ready(() => resolve(window.grecaptcha));
    script.onerror = () => reject(new Error("reCAPTCHA script failed to load"));
    document.body.appendChild(script);
  });
  return recaptchaLoader;
}
async function getRecaptchaToken(action = "contact_form_submit") {
  try {
    const grecaptcha = await loadRecaptcha();
    if (!grecaptcha) return "";
    return await grecaptcha.execute(RECAPTCHA_SITE_KEY, {
      action
    });
  } catch (err) {
    console.warn("[ContactForm] reCAPTCHA token generation failed:", err);
    return ""; // fail-open: don't block submit if Google's API is down
  }
}

// ─── Field option lists (values must match HubSpot exactly - Manuel-confirmed) ──
// These English strings are what gets SENT to HubSpot. On /es/ pages only the
// visible label is translated (t(opt) at render time) — never the value.
const SERVICE_INTERESTS = ["Industry Report", "Website Development & SEO", "Social Media Management", "Paid Advertisement", "Brand Identity & Positioning", "Pitch Deck & Capabilities Development"];
const GROWTH_CHALLENGES = ["Not enough leads coming in", "Customers don't know who we are", "Can't compete with bigger companies in our market", "Marketing feels expensive but unclear", "Other"];

// ─── Validation helpers ──────────────────────────────────────────────────
const validateEmail = v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim());
const validatePhone = v => {
  const digits = v.replace(/\D/g, "");
  return digits.length >= 7 && digits.length <= 15;
};
const validateUrl = v => {
  if (!v.trim()) return true; // optional
  try {
    new URL(v.startsWith("http") ? v : `https://${v}`);
    return true;
  } catch {
    return false;
  }
};

// ─── Reusable bits ───────────────────────────────────────────────────────
const inputClass = "w-full bg-white text-[var(--color-midnight-logic)] border border-[rgba(26,28,41,0.15)] rounded-sm px-3 py-2 text-[13px] font-body placeholder:text-[rgba(26,28,41,0.35)] focus:outline-none focus:border-[var(--color-midnight-logic)] focus:ring-[3px] focus:ring-[rgba(163,203,55,0.18)] transition-colors";
function Field({
  label,
  required,
  error,
  children
}) {
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
    children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("label", {
      className: "block text-[10px] font-body font-medium uppercase tracking-[0.12em] text-[var(--color-midnight-logic)]/75 mb-1",
      children: [label, required && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
        className: "text-[var(--color-growth-signal)] ml-1",
        children: "*"
      })]
    }), children, error && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
      className: "mt-1 text-[11px] text-red-600 font-medium",
      children: error
    })]
  });
}

// ─── Main component ──────────────────────────────────────────────────────
function ContactForm() {
  const [form, setForm] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)({
    firstname: "",
    lastname: "",
    company: "",
    phone: "",
    email: "",
    website: "",
    service_interest: "",
    city: "",
    biggest_growth_challenge: [],
    growth_challenge__other: "",
    message: "",
    consent: false,
    // Honeypot - must stay empty. Bots auto-fill it; we reject if filled.
    website_url_backup: ""
  });
  const [errors, setErrors] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)({});
  const [status, setStatus] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)("idle"); // idle | submitting | success | error
  const [errorMsg, setErrorMsg] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)("");
  // True when the honeypot caught a bot: we still show the success screen
  // (so the bot thinks it worked) but without the GTM success hook.
  const [botTrapped, setBotTrapped] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false);
  const update = (key, value) => {
    setForm(f => ({
      ...f,
      [key]: value
    }));
    if (errors[key]) setErrors(e => ({
      ...e,
      [key]: undefined
    }));
  };

  // Preload reCAPTCHA script on mount so the first submit is instant.
  // Without this preload there's a ~500ms delay the first time the user clicks Submit.
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    loadRecaptcha().catch(() => {/* silently fail; submit will retry */});
  }, []);

  // Capture ad attribution as early as possible in the session.
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    captureUtmParams();
  }, []);
  const isSubmitting = status === "submitting";

  // ─── Validation ───────────────────────────────────────────────────
  const validate = () => {
    const e = {};
    if (!form.firstname.trim()) e.firstname = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("First name is required");
    if (!form.lastname.trim()) e.lastname = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Last name is required");
    if (!form.company.trim()) e.company = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Company name is required");
    if (!form.phone.trim()) e.phone = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Phone is required");else if (!validatePhone(form.phone)) e.phone = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Enter a valid phone number");
    if (!form.email.trim()) e.email = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Email is required");else if (!validateEmail(form.email)) e.email = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Enter a valid email address");
    if (!validateUrl(form.website)) e.website = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Enter a valid URL");
    if (!form.service_interest) e.service_interest = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Select a service interest");
    if (!form.city.trim()) e.city = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("City is required");
    if (!form.biggest_growth_challenge.length) {
      e.biggest_growth_challenge = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Select at least one");
    } else if (form.biggest_growth_challenge.includes("Other") && !form.growth_challenge__other.trim()) {
      e.growth_challenge__other = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Tell us what your challenge is");
    }
    if (!form.message.trim()) e.message = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Message is required");
    if (!form.consent) e.consent = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Please acknowledge our Terms and Privacy Policy");
    return e;
  };

  // ─── Submit ───────────────────────────────────────────────────────
  const handleSubmit = async e => {
    e.preventDefault();
    if (isSubmitting) return;

    // Honeypot trap - silently "succeed" so the bot thinks it worked
    if (form.website_url_backup) {
      setBotTrapped(true);
      setStatus("success");
      return;
    }
    const validation = validate();
    if (Object.keys(validation).length > 0) {
      setErrors(validation);
      return;
    }
    setStatus("submitting");
    setErrorMsg("");

    // ─── Generate reCAPTCHA v3 token (invisible, ~300ms) ────────────
    // Returns "" if no key configured or if Google's API is down.
    // Either way we proceed - fail-open ensures the form still works.
    const recaptchaToken = await getRecaptchaToken("contact_form_submit");

    // ─── Build HubSpot v3 submission payload ─────────────────────
    // HubSpot expects: { fields: [{ objectTypeId?, name, value }, ...] }
    // objectTypeId is REQUIRED for the `company` field because the form is
    // configured to auto-create/associate a Company record. We send two
    // entries for it: one on the Contact (0-1) and one on the Company (0-2)
    // so HubSpot sets the Company's `name` property correctly.
    // Other fields default to Contact (0-1).
    const fields = [{
      objectTypeId: "0-1",
      name: "firstname",
      value: form.firstname.trim()
    }, {
      objectTypeId: "0-1",
      name: "lastname",
      value: form.lastname.trim()
    }, {
      objectTypeId: "0-1",
      name: "company",
      value: form.company.trim()
    },
    // Mirror the company name onto the Company object (0-2) under its
    // internal `name` property. HubSpot needs this to create the Company.
    {
      objectTypeId: "0-2",
      name: "name",
      value: form.company.trim()
    }, {
      objectTypeId: "0-1",
      name: "phone",
      value: form.phone.trim()
    }, {
      objectTypeId: "0-1",
      name: "email",
      value: form.email.trim()
    }, {
      objectTypeId: "0-1",
      name: "service_interest",
      value: form.service_interest
    }, {
      objectTypeId: "0-1",
      name: "city",
      value: form.city.trim()
    },
    // Multi-checkbox: HubSpot expects semicolon-joined string for enumeration
    // properties of type "checkbox" (multi-select)
    {
      objectTypeId: "0-1",
      name: "biggest_growth_challenge",
      value: form.biggest_growth_challenge.join(";")
    },
    // Message field - HubSpot internal name is `lead_message` (not the standard `message`)
    {
      objectTypeId: "0-1",
      name: "lead_message",
      value: form.message.trim()
    }];
    if (form.website.trim()) {
      fields.push({
        objectTypeId: "0-1",
        name: "website",
        value: form.website.trim()
      });
    }
    if (form.biggest_growth_challenge.includes("Other") && form.growth_challenge__other.trim()) {
      fields.push({
        objectTypeId: "0-1",
        name: "growth_challenge__other",
        value: form.growth_challenge__other.trim()
      });
    }

    // Consent: HubSpot expects this as a regular boolean checkbox field
    // (not via legalConsentOptions). Internal name: agreed_to_privacy_policy_and_terms
    // Boolean values must be sent as the strings "true" / "false".
    fields.push({
      objectTypeId: "0-1",
      name: "agreed_to_privacy_policy_and_terms",
      value: form.consent ? "true" : "false"
    });

    // ─── Ad attribution: UTMs cached earlier in the session ──────────
    // Only keys that actually have a value get pushed, so an organic visit
    // never sends empty utm_* properties and overwrite good data.
    const utmParams = getStoredUtmParams();
    Object.entries(utmParams).forEach(([key, value]) => {
      if (UTM_KEYS.includes(key) && value) {
        fields.push({
          objectTypeId: "0-1",
          name: key,
          value
        });
      }
    });

    // ─── Context ────────────────────────────────────────────────────
    // HubSpot only accepts a closed list of keys here and 400s on anything
    // else — including, in practice, an empty `hutk`. So the cookie is added
    // conditionally: present once the tracking code is installed, absent
    // (and harmless) until then.
    const context = {
      pageUri: typeof window !== "undefined" ? window.location.href : "",
      pageName: typeof document !== "undefined" ? document.title : ""
    };
    const hutk = getHubspotCookie();
    if (hutk) context.hutk = hutk;
    const payload = {
      fields,
      context
    };

    // Note on reCAPTCHA: we still generate `recaptchaToken` above (kept for
    // server-side validation if/when we add the WP handler), but we don't
    // attach it to the HubSpot payload. HubSpot v3 only accepts a closed
    // list of fields under `context` and rejects unknown ones with HTTP 400.
    // Google still tracks the score for our own monitoring at:
    //   https://www.google.com/recaptcha/admin
    // The score is visible per-day there even without server-side check.
    void recaptchaToken;

    // NOTE: the debug payload dump that lived here was removed once UTM
    // attribution was verified in production (Aug 2026). It printed every
    // lead's email and phone into the browser console on the live site.
    // If you need it again, re-add it temporarily and strip it before deploy.

    try {
      // Nov 2026: HubSpot removed. Leads go to GoHighLevel via its external-tracking
      // script (WPCode footer), which captures this form on submit. Do NOT re-add HubSpot.
      ;
      (window.dataLayer = window.dataLayer || []).push({
        event: "lead_form_success",
        form_name: "828_contact_form"
      });
      const res = {
        ok: true,
        status: 200,
        json: async () => ({})
      };
      if (!res.ok) {
        const errBody = await res.json().catch(() => null);
        console.error("[ContactForm] HubSpot rejected submission:", res.status, errBody);
        // HubSpot returns { status, errors: [{ errorType, message }, ...] }
        // Log every error individually so debugging is fast (multiple field
        // issues can come back in a single 400 response).
        if (errBody?.errors && Array.isArray(errBody.errors)) {
          errBody.errors.forEach((e, i) => {
            console.error(`[ContactForm] HubSpot error ${i + 1}/${errBody.errors.length}:`, e.message || e);
          });
        }
        const allMessages = errBody?.errors?.map(e => e.message).filter(Boolean).join(" · ");
        throw new Error(allMessages || errBody?.message || `HubSpot returned ${res.status}`);
      }

      // Fire the Meta conversion only after HubSpot confirms the lead was
      // accepted. Firing it before the response (or on validation failure)
      // would inflate the conversion count and skew campaign optimization.
      // Runs once per submission: handleSubmit bails while submitting, and
      // the success state below unmounts the form.
      trackMetaLead(form);
      setStatus("success");
    } catch (err) {
      console.error("[ContactForm] Submit error:", err);
      setStatus("error");
      setErrorMsg(err.message || (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Something went wrong. Please try again or email us directly."));
    }
  };

  // ─── Success state ────────────────────────────────────────────────
  // `gtm-form-success` / `gtm-form-error`: stable hooks for Google Tag Manager
  // "Element Visibility" triggers (same IDs as the other 828-built sites).
  // Don't rename them without updating the GTM container. Only one form is
  // rendered per page (Home, Contact), so the IDs stay unique.
  // No success ID for honeypot submissions, so bots never count as leads in
  // GTM (the Meta Lead event already skips them).
  if (status === "success") {
    return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
      id: botTrapped ? undefined : "gtm-form-success",
      className: "bg-white border border-[var(--color-growth-signal)] rounded-md p-8 lg:p-10 shadow-[0_12px_32px_-8px_rgba(26,28,41,0.15)]",
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
        className: "flex items-center justify-center w-12 h-12 rounded-full bg-[var(--color-growth-signal)]/15 mb-5",
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
          className: "w-6 h-6 text-[var(--color-growth-signal)]",
          viewBox: "0 0 24 24",
          fill: "none",
          stroke: "currentColor",
          strokeWidth: "2.5",
          strokeLinecap: "round",
          strokeLinejoin: "round",
          "aria-hidden": "true",
          children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("polyline", {
            points: "20 6 9 17 4 12"
          })
        })
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("h3", {
        className: "font-display font-bold text-xl lg:text-2xl text-[var(--color-midnight-logic)] mb-2",
        children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("We received your message.")
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
        className: "text-sm text-[var(--color-metric-steel)] leading-relaxed max-w-md",
        children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("One of us will reach out within one business day to walk you through what the market is actually seeing about your business - and what to do about it.")
      })]
    });
  }

  // ─── Form ─────────────────────────────────────────────────────────
  const challengeIncludesOther = form.biggest_growth_challenge.includes("Other");
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("form", {
    onSubmit: handleSubmit,
    noValidate: true,
    className: "bg-white rounded-md p-5 lg:p-6 shadow-[0_12px_32px_-8px_rgba(26,28,41,0.15),0_4px_8px_-4px_rgba(26,28,41,0.06)]",
    children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("p", {
      className: "text-[13px] text-[var(--color-metric-steel)] leading-snug mb-5",
      children: [(0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Thanks for reaching out. We'll review your message and get back to you within 1 business day."), " ", /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
        className: "text-[var(--color-midnight-logic)] font-medium",
        children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("- The 828 Marketing Solutions Team")
      })]
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
      "aria-hidden": "true",
      style: {
        position: "absolute",
        left: "-9999px",
        opacity: 0,
        height: 0,
        overflow: "hidden"
      },
      children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("label", {
        children: ["Website URL (do not fill)", /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("input", {
          type: "text",
          tabIndex: "-1",
          autoComplete: "off",
          value: form.website_url_backup,
          onChange: e => update("website_url_backup", e.target.value)
        })]
      })
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
      className: "grid grid-cols-1 sm:grid-cols-2 gap-x-3 gap-y-3",
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(Field, {
        label: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("First Name"),
        required: true,
        error: errors.firstname,
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("input", {
          type: "text",
          value: form.firstname,
          onChange: e => update("firstname", e.target.value),
          className: inputClass,
          disabled: isSubmitting,
          autoComplete: "given-name"
        })
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(Field, {
        label: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Last Name"),
        required: true,
        error: errors.lastname,
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("input", {
          type: "text",
          value: form.lastname,
          onChange: e => update("lastname", e.target.value),
          className: inputClass,
          disabled: isSubmitting,
          autoComplete: "family-name"
        })
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(Field, {
        label: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Company Name"),
        required: true,
        error: errors.company,
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("input", {
          type: "text",
          value: form.company,
          onChange: e => update("company", e.target.value),
          className: inputClass,
          disabled: isSubmitting,
          autoComplete: "organization"
        })
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(Field, {
        label: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Phone"),
        required: true,
        error: errors.phone,
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("input", {
          type: "tel",
          value: form.phone,
          onChange: e => update("phone", e.target.value),
          className: inputClass,
          placeholder: "(555) 123-4567",
          disabled: isSubmitting,
          autoComplete: "tel"
        })
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(Field, {
        label: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Email"),
        required: true,
        error: errors.email,
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("input", {
          type: "email",
          value: form.email,
          onChange: e => update("email", e.target.value),
          className: inputClass,
          placeholder: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("you@business.com"),
          disabled: isSubmitting,
          autoComplete: "email"
        })
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(Field, {
        label: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Website URL"),
        error: errors.website,
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("input", {
          type: "text",
          value: form.website,
          onChange: e => update("website", e.target.value),
          className: inputClass,
          placeholder: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("yourbusiness.com"),
          disabled: isSubmitting,
          autoComplete: "url"
        })
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(Field, {
        label: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Service Interest"),
        required: true,
        error: errors.service_interest,
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(SelectInput, {
          value: form.service_interest,
          onChange: v => update("service_interest", v),
          options: SERVICE_INTERESTS,
          disabled: isSubmitting,
          placeholder: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Select…")
        })
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(Field, {
        label: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("City"),
        required: true,
        error: errors.city,
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("input", {
          type: "text",
          value: form.city,
          onChange: e => update("city", e.target.value),
          className: inputClass,
          disabled: isSubmitting,
          autoComplete: "address-level2"
        })
      })]
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
      className: "mt-4",
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("label", {
        className: "block text-[10px] font-body font-medium uppercase tracking-[0.12em] text-[var(--color-midnight-logic)]/75 mb-0.5",
        children: [(0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("What's your biggest growth challenge right now?"), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
          className: "text-[var(--color-growth-signal)] ml-1",
          children: "*"
        })]
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
        className: "text-[10px] text-[var(--color-metric-steel)] italic mb-2",
        children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Select all that apply.")
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
        className: "grid grid-cols-1 gap-1.5",
        children: GROWTH_CHALLENGES.map(opt => {
          const selected = form.biggest_growth_challenge.includes(opt);
          const toggle = () => {
            const next = selected ? form.biggest_growth_challenge.filter(v => v !== opt) : [...form.biggest_growth_challenge, opt];
            update("biggest_growth_challenge", next);
            if (opt === "Other" && selected) update("growth_challenge__other", "");
          };
          return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("label", {
            className: `flex items-start gap-2.5 px-3 py-2 rounded-sm border cursor-pointer transition-colors duration-150 ${selected ? "border-[var(--color-midnight-logic)] bg-[var(--color-midnight-logic)]/[0.03]" : "border-[rgba(26,28,41,0.15)] hover:border-[rgba(26,28,41,0.4)]"}`,
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("input", {
              type: "checkbox",
              checked: selected,
              onChange: toggle,
              disabled: isSubmitting,
              className: "sr-only"
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
              className: `flex items-center justify-center w-4 h-4 rounded-sm border-2 shrink-0 mt-0.5 transition-colors duration-150 ${selected ? "border-[var(--color-growth-signal)] bg-[var(--color-growth-signal)]" : "border-[rgba(26,28,41,0.3)]"}`,
              "aria-hidden": "true",
              children: selected && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
                className: "w-2.5 h-2.5 text-[var(--color-midnight-logic)]",
                viewBox: "0 0 24 24",
                fill: "none",
                stroke: "currentColor",
                strokeWidth: "3.5",
                strokeLinecap: "round",
                strokeLinejoin: "round",
                children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("polyline", {
                  points: "20 6 9 17 4 12"
                })
              })
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
              className: "text-[13px] font-medium text-[var(--color-midnight-logic)] leading-snug",
              children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)(opt)
            })]
          }, opt);
        })
      }), errors.biggest_growth_challenge && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
        className: "mt-1 text-[11px] text-red-600 font-medium",
        children: errors.biggest_growth_challenge
      }), challengeIncludesOther && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
        className: "mt-3",
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("textarea", {
          value: form.growth_challenge__other,
          onChange: e => update("growth_challenge__other", e.target.value),
          disabled: isSubmitting,
          rows: 2,
          placeholder: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Describe your biggest growth challenge in your own words…"),
          className: `${inputClass} resize-none`,
          maxLength: 500
        }), errors.growth_challenge__other && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
          className: "mt-1 text-[11px] text-red-600 font-medium",
          children: errors.growth_challenge__other
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("p", {
          className: "mt-0.5 text-[10px] text-[var(--color-metric-steel)]/70 text-right",
          children: [form.growth_challenge__other.length, "/500"]
        })]
      })]
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
      className: "mt-4",
      children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(Field, {
        label: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Message"),
        required: true,
        error: errors.message,
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("textarea", {
          value: form.message,
          onChange: e => update("message", e.target.value),
          disabled: isSubmitting,
          rows: 3,
          placeholder: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Tell us what you're working on. We'll get back within one business day."),
          className: `${inputClass} resize-none`,
          maxLength: 2000
        })
      })
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
      className: "mt-4 pt-4 border-t border-[rgba(26,28,41,0.08)]",
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("label", {
        className: "flex items-start gap-2.5 cursor-pointer",
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("input", {
          type: "checkbox",
          checked: form.consent,
          onChange: e => update("consent", e.target.checked),
          disabled: isSubmitting,
          className: "mt-0.5 w-4 h-4 rounded-sm cursor-pointer",
          style: {
            accentColor: "var(--color-growth-signal)"
          }
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
          className: "text-[11px] text-[var(--color-metric-steel)] leading-snug",
          children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.tx)("I agree to 828 Marketing Solutions' {terms} and {privacy}.", {
            terms: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("a", {
              href: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/terms-conditions"),
              target: "_blank",
              rel: "noopener noreferrer",
              className: "text-[var(--color-midnight-logic)] font-medium underline hover:text-[var(--color-growth-signal)] transition-colors",
              children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Terms & Conditions")
            }),
            privacy: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("a", {
              href: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/privacy-policy"),
              target: "_blank",
              rel: "noopener noreferrer",
              className: "text-[var(--color-midnight-logic)] font-medium underline hover:text-[var(--color-growth-signal)] transition-colors",
              children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Privacy Policy")
            })
          })
        })]
      }), errors.consent && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
        className: "mt-1 text-[11px] text-red-600 font-medium",
        children: errors.consent
      })]
    }), status === "error" && errorMsg && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
      id: "gtm-form-error",
      className: "mt-4 px-4 py-3 bg-red-50 border border-red-200 rounded-sm",
      children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
        className: "text-[12px] text-red-700 font-medium leading-snug",
        children: errorMsg
      })
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
      className: "mt-5 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4",
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
        className: "text-[10px] text-[var(--color-metric-steel)]/65 leading-snug max-w-xs",
        children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.tx)("Protected by reCAPTCHA. Google's {privacy} and {terms} apply.", {
          privacy: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("a", {
            href: "https://policies.google.com/privacy",
            target: "_blank",
            rel: "noopener noreferrer",
            className: "underline hover:text-[var(--color-growth-signal)] transition-colors",
            children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Privacy Policy")
          }),
          terms: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("a", {
            href: "https://policies.google.com/terms",
            target: "_blank",
            rel: "noopener noreferrer",
            className: "underline hover:text-[var(--color-growth-signal)] transition-colors",
            children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Terms of Service")
          })
        })
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("button", {
        type: "submit",
        disabled: isSubmitting,
        className: "cta-primary group inline-flex items-center gap-2 bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] px-6 py-3 rounded-sm font-body font-medium text-[13px] uppercase tracking-[0.05em] hover:brightness-95 disabled:opacity-55 disabled:cursor-not-allowed transition-all duration-200 min-w-[180px] justify-center",
        children: isSubmitting ? /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.Fragment, {
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
            className: "w-4 h-4 animate-spin",
            viewBox: "0 0 24 24",
            fill: "none",
            stroke: "currentColor",
            strokeWidth: "2",
            "aria-hidden": "true",
            children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
              d: "M21 12a9 9 0 1 1-6.219-8.56",
              strokeLinecap: "round"
            })
          }), (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Sending…")]
        }) : /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.Fragment, {
          children: [(0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Submit"), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("svg", {
            className: "w-4 h-4 transform transition-transform duration-200 group-hover:translate-x-0.5",
            viewBox: "0 0 24 24",
            fill: "none",
            stroke: "currentColor",
            strokeWidth: "2",
            strokeLinecap: "round",
            strokeLinejoin: "round",
            "aria-hidden": "true",
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("line", {
              x1: "5",
              y1: "12",
              x2: "19",
              y2: "12"
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("polyline", {
              points: "12 5 19 12 12 19"
            })]
          })]
        })
      })]
    })]
  });
}

// ─── Custom select with brand dropdown arrow ─────────────────────────────
function SelectInput({
  value,
  onChange,
  options,
  disabled,
  placeholder
}) {
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
    className: "relative",
    children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("select", {
      value: value,
      onChange: e => onChange(e.target.value),
      disabled: disabled,
      className: `${inputClass} pr-9 cursor-pointer appearance-none bg-no-repeat`,
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("option", {
        value: "",
        disabled: true,
        children: placeholder || (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Select…")
      }), options.map(opt => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("option", {
        value: opt,
        children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)(opt)
      }, opt))]
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
      className: "absolute right-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-[var(--color-midnight-logic)] pointer-events-none",
      viewBox: "0 0 24 24",
      fill: "none",
      stroke: "currentColor",
      strokeWidth: "2",
      strokeLinecap: "round",
      strokeLinejoin: "round",
      "aria-hidden": "true",
      children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("polyline", {
        points: "6 9 12 15 18 9"
      })
    })]
  });
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (ContactForm);

/***/ },

/***/ "./src/scripts/CookieConsent.js"
/*!**************************************!*\
  !*** ./src/scripts/CookieConsent.js ***!
  \**************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   OPEN_EVENT: () => (/* binding */ OPEN_EVENT),
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _i18n__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ../i18n */ "./src/i18n/index.js");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__);



/* ═══════════════════════════════════════════════════════════════════════════
   828 COOKIE CONSENT — banner with a real "Reject" (US opt-out model)
   ─────────────────────────────────────────────────────────────────────────
   The stored choice is applied on every page load by eight28_consent_head()
   in functions.php (runs before GTM / HubSpot / Meta). This component only:
     - shows the banner when there is no choice yet (and no GPC signal),
     - saves the choice and applies it right away on the current page,
     - reopens from the footer "Privacy choices" link
       (window event "eight28:open-consent").

   Accept and Reject get equal visual weight on purpose: CPRA regulations
   require symmetry in choice (no buried "reject").
   ═══════════════════════════════════════════════════════════════════════════ */

const COOKIE = "eight28_consent";
const MAX_AGE = 60 * 60 * 24 * 365; // 1 year
const OPEN_EVENT = "eight28:open-consent";
function saveChoice(choice) {
  const secure = window.location.protocol === "https:" ? ";Secure" : "";
  document.cookie = `${COOKIE}=${choice};path=/;max-age=${MAX_AGE};SameSite=Lax${secure}`;
  if (window.EIGHT28_CONSENT) window.EIGHT28_CONSENT.choice = choice;
}

// Apply a choice to the trackers already running on this page. Each call is
// guarded: any of these scripts can be missing (blocked, not installed).
function applyChoice(choice) {
  const granted = choice === "accepted";
  const state = granted ? "granted" : "denied";
  try {
    if (typeof window.gtag === "function") {
      window.gtag("consent", "update", {
        ad_storage: state,
        ad_user_data: state,
        ad_personalization: state,
        analytics_storage: state
      });
    }
  } catch {/* ignore */}
  try {
    const hsq = window._hsq = window._hsq || [];
    hsq.push(granted ? ["doNotTrack", {
      track: true
    }] : ["doNotTrack"]);
  } catch {/* ignore */}

  // Meta: the plugin's own consent switch (sets its cookie, revokes/grants
  // fbq consent and holds/releases Conversions API events).
  try {
    if (window.fbwcsignal && typeof window.fbwcsignal.hold === "function") {
      granted ? window.fbwcsignal.release() : window.fbwcsignal.hold();
    } else {
      document.cookie = `wc_facebook_signals_state=${granted ? "active" : "held"};path=/;max-age=${MAX_AGE};SameSite=Lax`;
      if (typeof window.fbq === "function") window.fbq("consent", granted ? "grant" : "revoke");
    }
  } catch {/* ignore */}
}
function CookieConsent() {
  const initial = typeof window !== "undefined" && window.EIGHT28_CONSENT || {};
  const [open, setOpen] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(!initial.choice);
  const [visible, setVisible] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false); // drives the enter/exit transition

  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    const reopen = () => setOpen(true);
    window.addEventListener(OPEN_EVENT, reopen);
    return () => window.removeEventListener(OPEN_EVENT, reopen);
  }, []);

  // Slight delay on first show so it doesn't compete with the hero entrance.
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    if (!open) return;
    const id = setTimeout(() => setVisible(true), initial.choice ? 0 : 900);
    return () => clearTimeout(id);
  }, [open]);
  const decide = choice => {
    saveChoice(choice);
    applyChoice(choice);
    setVisible(false);
    setTimeout(() => setOpen(false), 300);
  };
  if (!open) return null;
  const btn = "flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-sm font-body font-medium text-[12px] uppercase tracking-[0.05em] transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-growth-signal)]";
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
    role: "dialog",
    "aria-modal": "false",
    "aria-labelledby": "cookie-consent-title",
    "aria-describedby": "cookie-consent-body",
    style: {
      viewTransitionName: "cookie-consent"
    },
    className: `fixed z-[10000] inset-x-3 bottom-3 sm:inset-x-auto sm:left-5 sm:bottom-20 sm:w-[25rem] bg-white rounded-md border border-[rgba(26,28,41,0.1)] shadow-[0_24px_60px_-12px_rgba(26,28,41,0.45)] p-5 transition-all duration-300 ease-out ${visible ? "opacity-100 translate-y-0" : "opacity-0 translate-y-4 pointer-events-none"}`,
    children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
      className: "flex items-start gap-3",
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
        className: "flex items-center justify-center w-9 h-9 rounded-full bg-[var(--color-growth-signal)]/15 text-[var(--color-midnight-logic)] shrink-0",
        "aria-hidden": "true",
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("svg", {
          className: "w-5 h-5",
          viewBox: "0 0 24 24",
          fill: "none",
          stroke: "currentColor",
          strokeWidth: "1.8",
          strokeLinecap: "round",
          strokeLinejoin: "round",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
            d: "M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5"
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
            d: "M8.5 8.5v.01M16 15.5v.01M12 12v.01M11 17v.01M7 14v.01"
          })]
        })
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
        className: "min-w-0",
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("h2", {
          id: "cookie-consent-title",
          className: "font-display font-bold text-[15px] text-[var(--color-midnight-logic)] mb-1",
          children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("We use cookies")
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("p", {
          id: "cookie-consent-body",
          className: "text-[12.5px] text-[var(--color-metric-steel)] leading-relaxed",
          children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.tx)("We use cookies and similar technologies to run this site, measure our advertising (Meta, Google) and understand how visitors use it. You can reject non-essential cookies — the site and the contact form will keep working. {policy}", {
            policy: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("a", {
              href: `${(0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/privacy-policy")}#cookies`,
              className: "text-[var(--color-midnight-logic)] font-medium underline hover:text-[var(--color-growth-signal)]",
              children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Privacy Policy")
            })
          })
        })]
      })]
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
      className: "mt-4 flex gap-2",
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("button", {
        type: "button",
        onClick: () => decide("rejected"),
        className: `${btn} bg-[var(--color-midnight-logic)] text-white hover:bg-[var(--color-deep-insight)]`,
        children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Reject non-essential")
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("button", {
        type: "button",
        onClick: () => decide("accepted"),
        className: `${btn} cta-primary text-[var(--color-midnight-logic)]`,
        children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Accept all")
      })]
    })]
  });
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (CookieConsent);

/***/ },

/***/ "./src/scripts/Footer.js"
/*!*******************************!*\
  !*** ./src/scripts/Footer.js ***!
  \*******************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _i18n__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ../i18n */ "./src/i18n/index.js");
/* harmony import */ var _CookieConsent__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./CookieConsent */ "./src/scripts/CookieConsent.js");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__);




/* ═══════════════════════════════════════════════════════════════════════════
   828 FOOTER v2-Final — per brief Section 5.3
   ─────────────────────────────────────────────────────────────────────────
   4 columns: brand+tagline · pages · contact · social
   Bottom rule: Growth Signal accent + copyright line
   ═══════════════════════════════════════════════════════════════════════════ */

const FacebookIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("svg", {
  className: "w-4 h-4",
  viewBox: "0 0 24 24",
  fill: "currentColor",
  "aria-hidden": "true",
  children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("path", {
    d: "M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"
  })
});
const InstagramIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("svg", {
  className: "w-4 h-4",
  viewBox: "0 0 24 24",
  fill: "currentColor",
  "aria-hidden": "true",
  children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("path", {
    d: "M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41a3.72 3.72 0 01-1.38-.9 3.72 3.72 0 01-.9-1.38c-.16-.42-.36-1.06-.41-2.23C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.16 1.06-.36 2.23-.41C8.42 2.17 8.8 2.16 12 2.16M12 0C8.74 0 8.33.01 7.05.07 5.78.13 4.9.33 4.14.63a5.88 5.88 0 00-2.13 1.38A5.88 5.88 0 00.63 4.14C.33 4.9.13 5.78.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.06 1.27.26 2.15.56 2.91.31.79.73 1.46 1.38 2.13a5.88 5.88 0 002.13 1.38c.76.3 1.64.5 2.91.56C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c1.27-.06 2.15-.26 2.91-.56a5.88 5.88 0 002.13-1.38 5.88 5.88 0 001.38-2.13c.3-.76.5-1.64.56-2.91.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.06-1.27-.26-2.15-.56-2.91a5.88 5.88 0 00-1.38-2.13A5.88 5.88 0 0019.86.63C19.1.33 18.22.13 16.95.07 15.67.01 15.26 0 12 0zm0 5.84a6.16 6.16 0 100 12.32 6.16 6.16 0 000-12.32zm0 10.16a4 4 0 110-8 4 4 0 010 8zm6.4-11.85a1.44 1.44 0 100 2.88 1.44 1.44 0 000-2.88z"
  })
});

// TikTok — official simplified mark
const TikTokIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("svg", {
  className: "w-4 h-4",
  viewBox: "0 0 24 24",
  fill: "currentColor",
  "aria-hidden": "true",
  children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("path", {
    d: "M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5.8 20.1a6.34 6.34 0 0 0 10.86-4.43V8.36a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.84-.4z"
  })
});

// Better Business Bureau — Daniel's SVG, currentColor
const BBBIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("svg", {
  className: "w-4 h-4",
  viewBox: "0 0 50 50",
  fill: "currentColor",
  "aria-hidden": "true",
  children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("path", {
    d: "M 9.2832031 4 C 7.488935 4 5.9052102 5.2051958 5.4277344 6.9355469 L 2 19.365234 L 2 19.5 C 2 23.078268 4.9217323 26 8.5 26 C 10.813035 26 12.845511 24.77516 13.998047 22.945312 C 15.146939 24.778014 17.180833 26 19.5 26 C 21.819167 26 23.853061 24.778014 25.001953 22.945312 C 26.154489 24.77516 28.186965 26 30.5 26 C 32.813993 26 34.847721 24.77447 36 22.943359 C 37.152279 24.77447 39.186007 26 41.5 26 C 45.078268 26 48 23.078268 48 19.5 L 48 19.365234 L 44.570312 6.9355469 C 44.092963 5.2056548 42.509782 4 40.714844 4 L 9.2832031 4 z M 9.2832031 6 L 14.851562 6 L 13.197266 18 L 4.4511719 18 L 7.3554688 7.46875 C 7.5959929 6.597101 8.3794712 6 9.2832031 6 z M 26 6 L 33.128906 6 L 34.783203 18 L 26 18 L 26 6 z M 15 18 L 24 18 L 24 19.5 C 24 19.668891 24.012611 19.834272 24.025391 20 L 15 20 L 15 19.5 L 15 18 z M 36.802734 18 L 45.548828 18 L 45.984375 19.580078 C 45.981749 19.724009 45.951091 19.859765 45.935547 20 L 37.050781 20 C 37.032383 19.833631 37 19.67153 37 19.5 L 37 19.431641 L 36.802734 18 z M 4.0644531 20 L 12.949219 20 C 12.699714 22.256206 10.826202 24 8.5 24 C 6.175282 24 4.3143567 22.254621 4.0644531 20 z M 26.099609 20 L 34.900391 20 C 34.642986 22.247621 32.820142 24 30.5 24 C 28.179858 24 26.357014 22.247621 26.099609 20 z M 14 25.974609 C 12.517 27.235609 10.599 28 8.5 28 C 6.845 28 5.306 27.519172 4 26.701172 L 4 43 C 4 44.654 5.346 46 7 46 L 43 46 C 44.654 46 46 44.654 46 43 L 46 26.701172 C 44.694 27.519172 43.155 28 41.5 28 C 39.401 28 37.483 27.235609 36 25.974609 C 34.517 27.235609 32.599 28 30.5 28 C 28.401 28 26.483 27.235609 25 25.974609 C 23.517 27.235609 21.599 28 19.5 28 C 17.401 28 15.483 27.235609 14 25.974609 z M 35.5 29 C 37.546 29 39.372453 29.952547 40.564453 31.435547 L 39.132812 32.867188 C 38.314813 31.740187 36.996 31 35.5 31 C 33.019 31 31 33.019 31 35.5 C 31 37.981 33.019 40 35.5 40 C 37.453 40 39.102609 38.742 39.724609 37 L 36 37 L 36 35 L 41.974609 35 C 41.986609 35.166 42 35.331 42 35.5 C 42 39.084 39.084 42 35.5 42 C 31.916 42 29 39.084 29 35.5 C 29 31.916 31.916 29 35.5 29 z"
  })
});

// Google My Business — Daniel's SVG, currentColor
const GMBIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("svg", {
  className: "w-4 h-4",
  viewBox: "0 0 30 30",
  fill: "currentColor",
  "aria-hidden": "true",
  children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("path", {
    d: "M11.166 20.194c.806.577 2.809 1.923 3.222 2.358.412.435.023 1.099.023 1.099l.618.252c.137-.298.962-1.397 1.511-2.084.496-.62.926-1.706.941-2.503.047-2.572-3.367-3.794-4.949-5.237-.778-.71-.16-1.122-.16-1.122l-.527-.343C9.808 14.926 7.662 17.686 11.166 20.194zM12.922 11.605c1.969 1.74 5.435 3.548 5.679 4.717.318 1.523-.412 2.382-.412 2.382l.394.321c.213-.304.451-.591.67-.891.892-1.222 1.752-2.463 2.629-3.695 2.004-2.818 1.254-5.49-1.765-7.648-1.537-1.098-3.032-2.26-4.584-3.339-.871-.733-.275-2.107-.275-2.107l-.367-.32c0 0-3.286 3.984-3.573 5.588C11.045 8.148 10.953 9.865 12.922 11.605zM23 27L22.341 25 7.659 25 7 27 11.19 27 11.822 29 18.217 29 18.816 27z"
  })
});

// BBB Accredited Business badge — animated pill (uses .bbb-pulse / .bbb-shine
// keyframes defined in src/index.css). Reuses the BBB mark in a lime ring.
const BBBAccreditedBadge = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("a", {
  href: "https://www.bbb.org/us/ca/irvine/profile/marketing-consultant/828-marketing-solutions-llc-1126-1000164367",
  target: "_blank",
  rel: "noopener noreferrer",
  "aria-label": (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("828 Marketing Solutions is a Better Business Bureau Accredited Business"),
  className: "bbb-shine group relative inline-flex items-center gap-3 mt-6 pl-2.5 pr-4 py-2 rounded-full bg-white/[0.06] border border-white/15 overflow-hidden hover:border-[var(--color-growth-signal)]/60 transition-colors duration-200",
  children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("span", {
    className: "bbb-pulse flex items-center justify-center w-8 h-8 rounded-full bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] shrink-0",
    children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("svg", {
      className: "w-5 h-5",
      viewBox: "0 0 50 50",
      fill: "currentColor",
      "aria-hidden": "true",
      children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("path", {
        d: "M 9.2832031 4 C 7.488935 4 5.9052102 5.2051958 5.4277344 6.9355469 L 2 19.365234 L 2 19.5 C 2 23.078268 4.9217323 26 8.5 26 C 10.813035 26 12.845511 24.77516 13.998047 22.945312 C 15.146939 24.778014 17.180833 26 19.5 26 C 21.819167 26 23.853061 24.778014 25.001953 22.945312 C 26.154489 24.77516 28.186965 26 30.5 26 C 32.813993 26 34.847721 24.77447 36 22.943359 C 37.152279 24.77447 39.186007 26 41.5 26 C 45.078268 26 48 23.078268 48 19.5 L 48 19.365234 L 44.570312 6.9355469 C 44.092963 5.2056548 42.509782 4 40.714844 4 L 9.2832031 4 z M 9.2832031 6 L 14.851562 6 L 13.197266 18 L 4.4511719 18 L 7.3554688 7.46875 C 7.5959929 6.597101 8.3794712 6 9.2832031 6 z M 26 6 L 33.128906 6 L 34.783203 18 L 26 18 L 26 6 z M 15 18 L 24 18 L 24 19.5 C 24 19.668891 24.012611 19.834272 24.025391 20 L 15 20 L 15 19.5 L 15 18 z M 36.802734 18 L 45.548828 18 L 45.984375 19.580078 C 45.981749 19.724009 45.951091 19.859765 45.935547 20 L 37.050781 20 C 37.032383 19.833631 37 19.67153 37 19.5 L 37 19.431641 L 36.802734 18 z M 4.0644531 20 L 12.949219 20 C 12.699714 22.256206 10.826202 24 8.5 24 C 6.175282 24 4.3143567 22.254621 4.0644531 20 z M 26.099609 20 L 34.900391 20 C 34.642986 22.247621 32.820142 24 30.5 24 C 28.179858 24 26.357014 22.247621 26.099609 20 z M 14 25.974609 C 12.517 27.235609 10.599 28 8.5 28 C 6.845 28 5.306 27.519172 4 26.701172 L 4 43 C 4 44.654 5.346 46 7 46 L 43 46 C 44.654 46 46 44.654 46 43 L 46 26.701172 C 44.694 27.519172 43.155 28 41.5 28 C 39.401 28 37.483 27.235609 36 25.974609 C 34.517 27.235609 32.599 28 30.5 28 C 28.401 28 26.483 27.235609 25 25.974609 C 23.517 27.235609 21.599 28 19.5 28 C 17.401 28 15.483 27.235609 14 25.974609 z M 35.5 29 C 37.546 29 39.372453 29.952547 40.564453 31.435547 L 39.132812 32.867188 C 38.314813 31.740187 36.996 31 35.5 31 C 33.019 31 31 33.019 31 35.5 C 31 37.981 33.019 40 35.5 40 C 37.453 40 39.102609 38.742 39.724609 37 L 36 37 L 36 35 L 41.974609 35 C 41.986609 35.166 42 35.331 42 35.5 C 42 39.084 39.084 42 35.5 42 C 31.916 42 29 39.084 29 35.5 C 29 31.916 31.916 29 35.5 29 z"
      })
    })
  }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("span", {
    className: "flex flex-col leading-tight",
    children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("span", {
      className: "font-display font-bold text-[13px] text-white tracking-tight",
      children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("BBB Accredited Business")
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("span", {
      className: "text-[10px] font-body uppercase tracking-[0.12em] text-white/55",
      children: "Better Business Bureau"
    })]
  })]
});
const NAV_ITEMS = [{
  label: "Case Studies",
  href: "/case-studies"
}, {
  label: "How We Work",
  href: "/how-we-work"
}, {
  label: "Fractional CMO",
  href: "/fractional-cmo"
}, {
  label: "Industries",
  href: "/industries"
}, {
  label: "About",
  href: "/about"
}, {
  label: "Contact",
  href: "/contact"
}];
const SOCIALS = [{
  label: "Facebook",
  href: "https://www.facebook.com/828MarketingSolutions",
  Icon: FacebookIcon
}, {
  label: "Instagram",
  href: "https://www.instagram.com/828marketingsolutions/",
  Icon: InstagramIcon
}, {
  label: "TikTok",
  href: "https://www.tiktok.com/@828marketingsolutions",
  Icon: TikTokIcon
},
// TODO: real TikTok URL
{
  label: "BBB",
  href: "https://www.google.com/search?sca_esv=eb783835d62ec6f7&kgmid=/g/11whx4fjg4&q=828+MARKETING+SOLUTIONS&shem=bdsle,ptotplc,shrtsdl&shndl=30&source=sh/x/loc/uni/m1/1&kgs=c3675c43ba2b071a&utm_source=bdsle,ptotplc,shrtsdl,sh/x/loc/uni/m1/1",
  Icon: BBBIcon
},
// TODO: real Better Business Bureau URL
{
  label: "GMB",
  href: "https://www.bbb.org/us/ca/irvine/profile/marketing-consultant/828-marketing-solutions-llc-1126-1000164367",
  Icon: GMBIcon
} // TODO: real Google My Business URL
];
function Footer({
  logoUrl,
  bgUrl
}) {
  const year = new Date().getFullYear();
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("footer", {
    className: "bg-[var(--color-midnight-logic)] text-white relative overflow-hidden",
    children: [bgUrl ? /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.Fragment, {
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("img", {
        src: bgUrl,
        alt: "",
        "aria-hidden": "true",
        className: "absolute inset-0 w-full h-full object-cover object-center"
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("div", {
        className: "absolute inset-0 bg-[var(--color-midnight-logic)]/75"
      })]
    }) :
    /*#__PURE__*/
    /* Fallback: CSS circuit pattern when no image is set */
    (0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("div", {
      className: "circuit-overlay",
      "aria-hidden": "true"
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("div", {
      className: "relative max-w-site mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20",
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("div", {
        className: "grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12",
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("div", {
          className: "md:col-span-4",
          children: [logoUrl ? /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("img", {
            src: logoUrl,
            alt: "828 Marketing Solutions",
            className: "h-12 w-auto mb-5"
          }) : /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("span", {
            className: "block font-display text-3xl text-white font-bold tracking-tight mb-5",
            children: "828"
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("p", {
            className: "font-display text-lg lg:text-xl text-white leading-snug max-w-xs",
            children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Connecting Intelligence with Intention.")
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)(BBBAccreditedBadge, {}), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("p", {
            className: "flex items-center gap-1.5 mt-3 text-[11px] font-body uppercase tracking-[0.1em] text-white/55",
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("svg", {
              className: "w-3.5 h-3.5 text-[var(--color-growth-signal)] shrink-0",
              viewBox: "0 0 24 24",
              fill: "none",
              stroke: "currentColor",
              strokeWidth: "2",
              strokeLinecap: "round",
              strokeLinejoin: "round",
              "aria-hidden": "true",
              children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("path", {
                d: "M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"
              }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("circle", {
                cx: "12",
                cy: "10",
                r: "3"
              })]
            }), (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Serving all 50 states")]
          })]
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("div", {
          className: "md:col-span-3",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("h3", {
            className: "eyebrow eyebrow-lime mb-5",
            children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Pages")
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("ul", {
            className: "space-y-3",
            children: NAV_ITEMS.map(({
              label,
              href
            }) => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("li", {
              children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("a", {
                href: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)(href),
                className: "text-sm text-white/85 hover:text-[var(--color-growth-signal)] transition-colors duration-150",
                children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)(label)
              })
            }, label))
          })]
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("div", {
          className: "md:col-span-3",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("h3", {
            className: "eyebrow eyebrow-lime mb-5",
            children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Contact")
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("address", {
            className: "not-italic space-y-3",
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("p", {
              className: "text-sm text-white/85 leading-relaxed",
              children: ["4 Venture, Suite 125", /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("br", {}), "Irvine, CA 92618"]
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("a", {
              href: "tel:+19497755940",
              className: "block text-sm text-white/85 hover:text-[var(--color-growth-signal)] transition-colors duration-150",
              children: "+1 (949) 775-5940"
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("a", {
              href: "mailto:manuel@828marketingsolutions.com",
              className: "block text-sm text-white/85 hover:text-[var(--color-growth-signal)] transition-colors duration-150 break-all",
              children: "info@828marketingsolutions.com"
            })]
          })]
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("div", {
          className: "md:col-span-2",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("h3", {
            className: "eyebrow eyebrow-lime mb-5",
            children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Follow")
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("div", {
            className: "flex flex-wrap items-center gap-2",
            children: SOCIALS.map(({
              label,
              href,
              Icon
            }) => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("a", {
              href: href,
              target: "_blank",
              rel: "noopener noreferrer",
              "aria-label": label,
              className: "flex items-center justify-center w-9 h-9 rounded-full border border-white/20 text-white hover:border-[var(--color-growth-signal)] hover:text-[var(--color-growth-signal)] transition-colors duration-200",
              children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)(Icon, {})
            }, label))
          })]
        })]
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("div", {
        className: "mt-12 lg:mt-16",
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("div", {
          className: "gs-divider mb-6"
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("div", {
          className: "flex flex-col sm:flex-row items-center justify-between gap-3",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("p", {
            className: "text-xs text-white/55",
            children: ["\xA9 ", year, " 828 Marketing Solutions, LLC. ", (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Built on Data. Designed to Win.")]
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsxs)("div", {
            className: "flex items-center gap-5 text-xs",
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("a", {
              href: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/privacy-policy"),
              className: "text-white/55 hover:text-white transition-colors duration-150",
              children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Privacy Policy")
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("a", {
              href: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/terms-conditions"),
              className: "text-white/55 hover:text-white transition-colors duration-150",
              children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Terms & Conditions")
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_3__.jsx)("button", {
              type: "button",
              onClick: () => window.dispatchEvent(new Event(_CookieConsent__WEBPACK_IMPORTED_MODULE_2__.OPEN_EVENT)),
              className: "text-white/55 hover:text-white transition-colors duration-150",
              children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Privacy choices")
            })]
          })]
        })]
      })]
    })]
  });
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Footer);

/***/ },

/***/ "./src/scripts/LanguageSwitcher.js"
/*!*****************************************!*\
  !*** ./src/scripts/LanguageSwitcher.js ***!
  \*****************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _i18n__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ../i18n */ "./src/i18n/index.js");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__);



/* ═══════════════════════════════════════════════════════════════════════════
   828 LANGUAGE SWITCHER — floating EN/ES pill, bottom-left on every page
   ─────────────────────────────────────────────────────────────────────────
   Lives outside the navbar so the (longer) Spanish nav labels have room.
   Bottom-left because the chatbot FAB owns bottom-right.
   Each option is a plain link to the same page in the other language
   (/about ↔ /es/about); the language itself is decided server-side —
   see inc/i18n.php and src/i18n.

   Flags are inline SVG, not emoji: Windows renders flag emoji as plain
   letters ("US", "MX").
   ═══════════════════════════════════════════════════════════════════════════ */

const FlagUS = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("svg", {
  className: "w-5 h-[14px] rounded-[2px] shrink-0",
  viewBox: "0 0 19 10",
  preserveAspectRatio: "none",
  "aria-hidden": "true",
  children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("rect", {
    width: "19",
    height: "10",
    fill: "#B22234"
  }), [1, 3, 5, 7, 9, 11].map(i => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("rect", {
    y: i * 10 / 13,
    width: "19",
    height: 10 / 13,
    fill: "#fff"
  }, i)), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("rect", {
    width: "7.6",
    height: 10 / 13 * 7,
    fill: "#3C3B6E"
  }), [0, 1, 2].map(r => [0, 1, 2, 3].map(c => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("circle", {
    cx: 1 + c * 1.85,
    cy: 1 + r * 1.75,
    r: "0.38",
    fill: "#fff"
  }, `${r}-${c}`)))]
});

// Simplified Mexican flag: tricolor + a stylized emblem (the full coat of
// arms is unreadable at 20px).
const FlagMX = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("svg", {
  className: "w-5 h-[14px] rounded-[2px] shrink-0",
  viewBox: "0 0 21 12",
  preserveAspectRatio: "none",
  "aria-hidden": "true",
  children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("rect", {
    width: "7",
    height: "12",
    fill: "#006847"
  }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("rect", {
    x: "7",
    width: "7",
    height: "12",
    fill: "#fff"
  }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("rect", {
    x: "14",
    width: "7",
    height: "12",
    fill: "#CE1126"
  }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("circle", {
    cx: "10.5",
    cy: "6",
    r: "1.9",
    fill: "none",
    stroke: "#7A4B1E",
    strokeWidth: "0.7"
  }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("circle", {
    cx: "10.5",
    cy: "6",
    r: "0.8",
    fill: "#7A4B1E"
  })]
});
const OPTIONS = [{
  code: "en",
  label: "EN",
  Flag: FlagUS,
  aria: "Switch to English",
  nativeLang: "en"
}, {
  code: "es",
  label: "ES",
  Flag: FlagMX,
  aria: "Cambiar a español",
  nativeLang: "es"
}];
function LanguageSwitcher() {
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("nav", {
    "aria-label": _i18n__WEBPACK_IMPORTED_MODULE_1__.LANG === "es" ? "Idioma" : "Language"
    // Stays put during page transitions instead of fading with the page.
    ,
    style: {
      viewTransitionName: "lang-switcher"
    },
    className: "fixed bottom-4 left-4 sm:bottom-5 sm:left-5 z-[9998] flex items-center gap-1 p-1 rounded-full bg-white/95 backdrop-blur-sm border border-[rgba(26,28,41,0.12)] shadow-[0_12px_32px_-8px_rgba(26,28,41,0.35)]",
    children: OPTIONS.map(({
      code,
      label,
      Flag,
      aria,
      nativeLang
    }) => {
      const active = _i18n__WEBPACK_IMPORTED_MODULE_1__.LANG === code;
      return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("a", {
        href: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.switchUrl)(code),
        hrefLang: nativeLang,
        lang: nativeLang,
        "aria-label": aria,
        "aria-current": active ? "true" : undefined,
        className: `flex items-center gap-1.5 pl-2 pr-2.5 py-1.5 rounded-full text-[12px] font-body font-medium uppercase tracking-[0.05em] transition-colors duration-150 ${active ? "bg-[var(--color-midnight-logic)] text-white" : "text-[var(--color-midnight-logic)]/70 hover:text-[var(--color-midnight-logic)] hover:bg-[rgba(26,28,41,0.06)]"}`,
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(Flag, {}), label]
      }, code);
    })
  });
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (LanguageSwitcher);

/***/ },

/***/ "./src/scripts/Navbar.js"
/*!*******************************!*\
  !*** ./src/scripts/Navbar.js ***!
  \*******************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _i18n__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ../i18n */ "./src/i18n/index.js");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__);



/* ═══════════════════════════════════════════════════════════════════════════
   828 NAVBAR v2-Final — per brief Section 5.2 + Daniel's topbar override
   ─────────────────────────────────────────────────────────────────────────
   Structure:
     - Topbar (above navbar): Midnight Logic bg, white text.
       Left: geotag + email + phone (clickable). Right: social icons.
       Hidden on mobile. Disappears on scroll down (only the navbar stays sticky).
     - Navbar (below topbar): white bg, sticky.
       5 nav items + Growth Signal CTA.
     - The EN/ES switch is NOT here: it floats bottom-left on every page
       (src/scripts/LanguageSwitcher.js) so the longer Spanish labels fit.
   ═══════════════════════════════════════════════════════════════════════════ */

const NAV_ITEMS = [{
  label: "Home",
  href: "/"
}, {
  label: "Case Studies",
  href: "/case-studies"
}, {
  label: "How We Work",
  href: "/how-we-work"
}, {
  label: "Fractional CMO",
  href: "/fractional-cmo"
}, {
  label: "Industries",
  href: "/industries"
}, {
  label: "About",
  href: "/about"
}, {
  label: "Contact",
  href: "/contact"
}];

// Google Maps link to the Irvine office (reused across footer + contact)
const MAPS_URL = "https://maps.app.goo.gl/F2Ym733cgFKYhkka6";
const GEOTAG_LABEL = (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Serving Orange County & Beyond");
const SOCIALS = [{
  label: "Facebook",
  href: "https://www.facebook.com/828MarketingSolutions"
}, {
  label: "Instagram",
  href: "https://www.instagram.com/828marketingsolutions/"
}, {
  label: "TikTok",
  href: "https://www.tiktok.com/@828marketingsolutions"
},
// TODO: replace with real TikTok URL
{
  label: "BBB",
  href: "https://www.google.com/search?sca_esv=eb783835d62ec6f7&kgmid=/g/11whx4fjg4&q=828+MARKETING+SOLUTIONS&shem=bdsle,ptotplc,shrtsdl&shndl=30&source=sh/x/loc/uni/m1/1&kgs=c3675c43ba2b071a&utm_source=bdsle,ptotplc,shrtsdl,sh/x/loc/uni/m1/1"
},
// TODO: replace with real Better Business Bureau URL
{
  label: "GMB",
  href: "https://www.bbb.org/us/ca/irvine/profile/marketing-consultant/828-marketing-solutions-llc-1126-1000164367"
} // TODO: replace with real Google My Business URL
];

// ─── Icon components ───────────────────────────────────────────────────────
const ArrowRight = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("svg", {
  className: "w-4 h-4",
  viewBox: "0 0 24 24",
  fill: "none",
  stroke: "currentColor",
  strokeWidth: "2",
  strokeLinecap: "round",
  strokeLinejoin: "round",
  "aria-hidden": "true",
  children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("line", {
    x1: "5",
    y1: "12",
    x2: "19",
    y2: "12"
  }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("polyline", {
    points: "12 5 19 12 12 19"
  })]
});
const MailIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("svg", {
  className: "w-3.5 h-3.5",
  viewBox: "0 0 24 24",
  fill: "none",
  stroke: "currentColor",
  strokeWidth: "2",
  strokeLinecap: "round",
  strokeLinejoin: "round",
  "aria-hidden": "true",
  children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
    d: "M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"
  }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("polyline", {
    points: "22,6 12,13 2,6"
  })]
});
const PhoneIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
  className: "w-3.5 h-3.5",
  viewBox: "0 0 24 24",
  fill: "none",
  stroke: "currentColor",
  strokeWidth: "2",
  strokeLinecap: "round",
  strokeLinejoin: "round",
  "aria-hidden": "true",
  children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
    d: "M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"
  })
});

// Map pin marker for the geotag
const MapPinIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("svg", {
  className: "w-3.5 h-3.5",
  viewBox: "0 0 24 24",
  fill: "none",
  stroke: "currentColor",
  strokeWidth: "2",
  strokeLinecap: "round",
  strokeLinejoin: "round",
  "aria-hidden": "true",
  children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
    d: "M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
  }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("circle", {
    cx: "12",
    cy: "10",
    r: "3"
  })]
});
const InstagramIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
  className: "w-4 h-4",
  viewBox: "0 0 24 24",
  fill: "currentColor",
  "aria-hidden": "true",
  children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
    d: "M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41a3.72 3.72 0 01-1.38-.9 3.72 3.72 0 01-.9-1.38c-.16-.42-.36-1.06-.41-2.23C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.16 1.06-.36 2.23-.41C8.42 2.17 8.8 2.16 12 2.16M12 0C8.74 0 8.33.01 7.05.07 5.78.13 4.9.33 4.14.63a5.88 5.88 0 00-2.13 1.38A5.88 5.88 0 00.63 4.14C.33 4.9.13 5.78.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.06 1.27.26 2.15.56 2.91.31.79.73 1.46 1.38 2.13a5.88 5.88 0 002.13 1.38c.76.3 1.64.5 2.91.56C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c1.27-.06 2.15-.26 2.91-.56a5.88 5.88 0 002.13-1.38 5.88 5.88 0 001.38-2.13c.3-.76.5-1.64.56-2.91.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.06-1.27-.26-2.15-.56-2.91a5.88 5.88 0 00-1.38-2.13A5.88 5.88 0 0019.86.63C19.1.33 18.22.13 16.95.07 15.67.01 15.26 0 12 0zm0 5.84a6.16 6.16 0 100 12.32 6.16 6.16 0 000-12.32zm0 10.16a4 4 0 110-8 4 4 0 010 8zm6.4-11.85a1.44 1.44 0 100 2.88 1.44 1.44 0 000-2.88z"
  })
});

// TikTok — official simplified mark (musical note silhouette)
const TikTokIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
  className: "w-4 h-4",
  viewBox: "0 0 24 24",
  fill: "currentColor",
  "aria-hidden": "true",
  children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
    d: "M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5.8 20.1a6.34 6.34 0 0 0 10.86-4.43V8.36a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.84-.4z"
  })
});

// Better Business Bureau — simplified torch/flame shield mark (Daniel's SVG, currentColor)
const BBBIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
  className: "w-4 h-4",
  viewBox: "0 0 50 50",
  fill: "currentColor",
  "aria-hidden": "true",
  children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
    d: "M 9.2832031 4 C 7.488935 4 5.9052102 5.2051958 5.4277344 6.9355469 L 2 19.365234 L 2 19.5 C 2 23.078268 4.9217323 26 8.5 26 C 10.813035 26 12.845511 24.77516 13.998047 22.945312 C 15.146939 24.778014 17.180833 26 19.5 26 C 21.819167 26 23.853061 24.778014 25.001953 22.945312 C 26.154489 24.77516 28.186965 26 30.5 26 C 32.813993 26 34.847721 24.77447 36 22.943359 C 37.152279 24.77447 39.186007 26 41.5 26 C 45.078268 26 48 23.078268 48 19.5 L 48 19.365234 L 44.570312 6.9355469 C 44.092963 5.2056548 42.509782 4 40.714844 4 L 9.2832031 4 z M 9.2832031 6 L 14.851562 6 L 13.197266 18 L 4.4511719 18 L 7.3554688 7.46875 C 7.5959929 6.597101 8.3794712 6 9.2832031 6 z M 26 6 L 33.128906 6 L 34.783203 18 L 26 18 L 26 6 z M 15 18 L 24 18 L 24 19.5 C 24 19.668891 24.012611 19.834272 24.025391 20 L 15 20 L 15 19.5 L 15 18 z M 36.802734 18 L 45.548828 18 L 45.984375 19.580078 C 45.981749 19.724009 45.951091 19.859765 45.935547 20 L 37.050781 20 C 37.032383 19.833631 37 19.67153 37 19.5 L 37 19.431641 L 36.802734 18 z M 4.0644531 20 L 12.949219 20 C 12.699714 22.256206 10.826202 24 8.5 24 C 6.175282 24 4.3143567 22.254621 4.0644531 20 z M 26.099609 20 L 34.900391 20 C 34.642986 22.247621 32.820142 24 30.5 24 C 28.179858 24 26.357014 22.247621 26.099609 20 z M 14 25.974609 C 12.517 27.235609 10.599 28 8.5 28 C 6.845 28 5.306 27.519172 4 26.701172 L 4 43 C 4 44.654 5.346 46 7 46 L 43 46 C 44.654 46 46 44.654 46 43 L 46 26.701172 C 44.694 27.519172 43.155 28 41.5 28 C 39.401 28 37.483 27.235609 36 25.974609 C 34.517 27.235609 32.599 28 30.5 28 C 28.401 28 26.483 27.235609 25 25.974609 C 23.517 27.235609 21.599 28 19.5 28 C 17.401 28 15.483 27.235609 14 25.974609 z M 35.5 29 C 37.546 29 39.372453 29.952547 40.564453 31.435547 L 39.132812 32.867188 C 38.314813 31.740187 36.996 31 35.5 31 C 33.019 31 31 33.019 31 35.5 C 31 37.981 33.019 40 35.5 40 C 37.453 40 39.102609 38.742 39.724609 37 L 36 37 L 36 35 L 41.974609 35 C 41.986609 35.166 42 35.331 42 35.5 C 42 39.084 39.084 42 35.5 42 C 31.916 42 29 39.084 29 35.5 C 29 31.916 31.916 29 35.5 29 z"
  })
});

// Google My Business — map pin marker (Daniel's SVG, currentColor)
const GMBIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
  className: "w-4 h-4",
  viewBox: "0 0 30 30",
  fill: "currentColor",
  "aria-hidden": "true",
  children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
    d: "M11.166 20.194c.806.577 2.809 1.923 3.222 2.358.412.435.023 1.099.023 1.099l.618.252c.137-.298.962-1.397 1.511-2.084.496-.62.926-1.706.941-2.503.047-2.572-3.367-3.794-4.949-5.237-.778-.71-.16-1.122-.16-1.122l-.527-.343C9.808 14.926 7.662 17.686 11.166 20.194zM12.922 11.605c1.969 1.74 5.435 3.548 5.679 4.717.318 1.523-.412 2.382-.412 2.382l.394.321c.213-.304.451-.591.67-.891.892-1.222 1.752-2.463 2.629-3.695 2.004-2.818 1.254-5.49-1.765-7.648-1.537-1.098-3.032-2.26-4.584-3.339-.871-.733-.275-2.107-.275-2.107l-.367-.32c0 0-3.286 3.984-3.573 5.588C11.045 8.148 10.953 9.865 12.922 11.605zM23 27L22.341 25 7.659 25 7 27 11.19 27 11.822 29 18.217 29 18.816 27z"
  })
});
const FacebookIcon = () => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
  className: "w-4 h-4",
  viewBox: "0 0 24 24",
  fill: "currentColor",
  "aria-hidden": "true",
  children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("path", {
    d: "M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"
  })
});
const SOCIAL_ICONS = {
  Facebook: FacebookIcon,
  Instagram: InstagramIcon,
  TikTok: TikTokIcon,
  BBB: BBBIcon,
  GMB: GMBIcon
};

// Current page, without the /es prefix or a trailing slash ("/how-we-work").
// Used to mark the active nav link.
function currentPath() {
  if (typeof window === "undefined") return "/";
  const path = window.location.pathname.replace(/^\/es(?=\/|$)/, "").replace(/\/+$/, "");
  return (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.englishPath)(path || "/");
}

// ─── Component ─────────────────────────────────────────────────────────────
function Navbar({
  logoUrl,
  homeUrl = "/"
}) {
  const [mobileOpen, setMobileOpen] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false);
  const [scrolled, setScrolled] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false);
  const activePath = currentPath();
  // `scrolled` only drives the navbar shadow: true once the topbar (40px)
  // has scrolled out of view and the navbar is stuck to the top.
  // It must NOT change layout — collapsing the topbar on scroll changed the
  // page height above the content, which moved scrollY back under the
  // threshold and made the navbar bounce on slow scrolls.
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    const onScroll = () => setScrolled(window.scrollY > 40);
    onScroll();
    window.addEventListener("scroll", onScroll, {
      passive: true
    });
    return () => window.removeEventListener("scroll", onScroll);
  }, []);
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    const onKey = e => {
      if (e.key === "Escape") setMobileOpen(false);
    };
    document.addEventListener("keydown", onKey);
    return () => document.removeEventListener("keydown", onKey);
  }, []);
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.Fragment, {
    children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
      className: "block bg-[var(--color-midnight-logic)] text-white",
      children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
        className: "max-w-site mx-auto px-4 sm:px-6 lg:px-8",
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
          className: "flex items-center justify-center lg:grid lg:grid-cols-3 lg:items-center h-10 text-[12px]",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
            className: "hidden lg:flex items-center gap-6 lg:justify-self-start",
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("a", {
              href: "mailto:info@828marketingsolutions.com",
              className: "flex items-center gap-2 text-white/85 hover:text-[var(--color-growth-signal)] transition-colors duration-150",
              children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(MailIcon, {}), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
                children: "info@828marketingsolutions.com"
              })]
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("a", {
              href: "tel:+19497755940",
              className: "flex items-center gap-2 text-white/85 hover:text-[var(--color-growth-signal)] transition-colors duration-150",
              children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(PhoneIcon, {}), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
                children: "+1 (949) 775-5940"
              })]
            })]
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
            className: "hidden lg:flex items-center lg:justify-self-center",
            children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("a", {
              href: MAPS_URL,
              target: "_blank",
              rel: "noopener noreferrer",
              className: "flex items-center gap-2 text-white/85 hover:text-[var(--color-growth-signal)] transition-colors duration-150",
              children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(MapPinIcon, {}), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
                children: GEOTAG_LABEL
              })]
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
            className: "flex items-center gap-5 lg:gap-4 lg:justify-self-end",
            children: SOCIALS.map(({
              label,
              href
            }) => {
              const Icon = SOCIAL_ICONS[label];
              return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("a", {
                href: href,
                target: "_blank",
                rel: "noopener noreferrer",
                "aria-label": label,
                className: "text-white/70 hover:text-[var(--color-growth-signal)] transition-colors duration-150",
                children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(Icon, {})
              }, label);
            })
          })]
        })
      })
    }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
      className: `sticky top-0 z-50 bg-white/95 backdrop-blur-md transition-shadow duration-300 ${scrolled ? "shadow-[0_1px_0_0_rgba(26,28,41,0.06),0_8px_24px_-12px_rgba(26,28,41,0.18)]" : ""}`,
      style: {
        viewTransitionName: "site-navbar"
      },
      children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
        className: "max-w-site mx-auto px-4 sm:px-6 lg:px-8",
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
          className: "flex items-center justify-between h-20 lg:h-24",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("a", {
            href: _i18n__WEBPACK_IMPORTED_MODULE_1__.LANG === "es" ? (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/") : homeUrl,
            className: "shrink-0",
            children: logoUrl ? /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("img", {
              src: logoUrl,
              alt: "828 Marketing Solutions",
              className: "h-10 lg:h-12 w-auto"
            }) : /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
              className: "font-display text-2xl lg:text-3xl text-[var(--color-midnight-logic)] font-bold tracking-tight",
              children: "828"
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("nav", {
            className: "hidden xl:flex items-center gap-6 2xl:gap-9",
            children: NAV_ITEMS.map(({
              label,
              href
            }) => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("a", {
              href: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)(href),
              "aria-current": activePath === href ? "page" : undefined,
              className: "nav-link whitespace-nowrap text-[13px] font-body font-medium uppercase tracking-[0.05em] text-[var(--color-midnight-logic)] hover:text-[var(--color-growth-signal)] transition-colors duration-200",
              children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)(label)
            }, label))
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
            className: "hidden xl:flex items-center gap-5 2xl:gap-6",
            children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("a", {
              href: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/contact"),
              className: "cta-primary group inline-flex items-center gap-2 whitespace-nowrap bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] px-5 py-2.5 rounded-sm font-body font-medium text-[13px] uppercase tracking-[0.05em] hover:brightness-95 transition-all duration-200",
              children: [(0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("BUILD MY GROWTH PLAN"), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("span", {
                className: "transform transition-transform duration-200 group-hover:translate-x-0.5",
                children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(ArrowRight, {})
              })]
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("button", {
            className: "xl:hidden p-2 text-[var(--color-midnight-logic)]",
            onClick: () => setMobileOpen(o => !o),
            "aria-label": (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("Toggle menu"),
            "aria-expanded": mobileOpen,
            children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("svg", {
              className: "w-6 h-6",
              viewBox: "0 0 24 24",
              fill: "none",
              stroke: "currentColor",
              strokeWidth: "2",
              strokeLinecap: "round",
              strokeLinejoin: "round",
              children: mobileOpen ? /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.Fragment, {
                children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("line", {
                  x1: "18",
                  y1: "6",
                  x2: "6",
                  y2: "18"
                }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("line", {
                  x1: "6",
                  y1: "6",
                  x2: "18",
                  y2: "18"
                })]
              }) : /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.Fragment, {
                children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("line", {
                  x1: "3",
                  y1: "6",
                  x2: "21",
                  y2: "6"
                }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("line", {
                  x1: "3",
                  y1: "12",
                  x2: "21",
                  y2: "12"
                }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("line", {
                  x1: "3",
                  y1: "18",
                  x2: "21",
                  y2: "18"
                })]
              })
            })
          })]
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("div", {
          "data-open": mobileOpen,
          className: `xl:hidden overflow-hidden transition-all duration-300 ${mobileOpen ? "max-h-[600px] pb-6" : "max-h-0"}`,
          children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("nav", {
            className: "flex flex-col pt-3 border-t border-[rgba(26,28,41,0.1)]",
            children: [NAV_ITEMS.map(({
              label,
              href
            }, i) => /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)("a", {
              href: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)(href),
              "aria-current": activePath === href ? "page" : undefined,
              style: {
                "--i": i
              },
              className: "mobile-item px-2 py-3 aria-[current=page]:text-[var(--color-growth-signal)] text-[13px] uppercase tracking-[0.05em] text-[var(--color-midnight-logic)] font-body font-medium hover:text-[var(--color-growth-signal)] transition-colors duration-150",
              children: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)(label)
            }, label)), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("div", {
              className: "mobile-item mt-4 pt-4 px-2 border-t border-[rgba(26,28,41,0.1)] space-y-3",
              style: {
                "--i": NAV_ITEMS.length
              },
              children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("a", {
                href: MAPS_URL,
                target: "_blank",
                rel: "noopener noreferrer",
                className: "flex items-center gap-2 text-sm text-[var(--color-midnight-logic)] hover:text-[var(--color-growth-signal)]",
                children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(MapPinIcon, {}), " ", GEOTAG_LABEL]
              }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("a", {
                href: "mailto:manuel@828marketingsolutions.com",
                className: "flex items-center gap-2 text-sm text-[var(--color-midnight-logic)] hover:text-[var(--color-growth-signal)]",
                children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(MailIcon, {}), " info@828marketingsolutions.com"]
              }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("a", {
                href: "tel:+19497755940",
                className: "flex items-center gap-2 text-sm text-[var(--color-midnight-logic)] hover:text-[var(--color-growth-signal)]",
                children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(PhoneIcon, {}), " +1 (949) 775-5940"]
              })]
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsxs)("a", {
              href: (0,_i18n__WEBPACK_IMPORTED_MODULE_1__.localizeUrl)("/contact"),
              style: {
                "--i": NAV_ITEMS.length + 1
              },
              className: "mobile-item cta-primary mt-4 mx-2 inline-flex items-center justify-center gap-2 bg-[var(--color-growth-signal)] text-[var(--color-midnight-logic)] px-5 py-3 rounded-sm font-body font-medium text-[13px] uppercase tracking-[0.05em]",
              children: [(0,_i18n__WEBPACK_IMPORTED_MODULE_1__.t)("BUILD MY GROWTH PLAN"), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_2__.jsx)(ArrowRight, {})]
            })]
          })
        })]
      })
    })]
  });
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Navbar);

/***/ },

/***/ "./src/scripts/motion.js"
/*!*******************************!*\
  !*** ./src/scripts/motion.js ***!
  \*******************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   initMotion: () => (/* binding */ initMotion)
/* harmony export */ });
/* ═══════════════════════════════════════════════════════════════════════════
   828 MOTION — scroll reveal + animated counters (no library)
   ─────────────────────────────────────────────────────────────────────────
   Scroll reveal
     Templates mark blocks with `data-reveal`. They start hidden (CSS, only
     while <html> has .js-reveal — set by a tiny script in wp_head) and get
     .is-revealed when they enter the viewport; once a block is completely
     off screen it is reset, so the animation replays on every revisit.
     Siblings that are both marked are staggered automatically, so a grid of
     cards cascades in without per-card delays in the markup.

   Counters
     <span data-count-to="7.7" data-count-decimals="1" data-count-suffix="%">7.7%</span>
     The final value is in the HTML (SEO, no-JS); it counts up from 0 each
     time it scrolls into view.

   Safety: if this bundle loads late, the head script removes .js-reveal
   after 3s so content is never stuck invisible. In that case we skip the
   reveal entirely instead of hiding things that are already visible.
   ═══════════════════════════════════════════════════════════════════════════ */

const STAGGER_MS = 90;
const MAX_STAGGER_STEPS = 6;
const COUNT_DURATION_MS = 1400;
const prefersReducedMotion = () => typeof window.matchMedia === "function" && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
function initReveal() {
  const root = document.documentElement;
  if (!root.classList.contains("js-reveal")) return;
  root.classList.add("reveal-ready");
  const blocks = Array.from(document.querySelectorAll("[data-reveal]"));
  if (!blocks.length) return;
  if (prefersReducedMotion() || !("IntersectionObserver" in window)) {
    blocks.forEach(el => el.classList.add("is-revealed"));
    return;
  }
  blocks.forEach(el => {
    const siblings = Array.from(el.parentElement.children).filter(c => c.hasAttribute("data-reveal"));
    const step = Math.min(siblings.indexOf(el), MAX_STAGGER_STEPS);
    if (step > 0) el.style.setProperty("--reveal-delay", `${step * STAGGER_MS}ms`);
  });

  // Replays every time a block comes back into view. Two observers with
  // different thresholds (hysteresis) so a block sitting on the edge of the
  // viewport doesn't flicker:
  //   - reveal once ~10% of it is on screen (slightly inside the bottom edge),
  //   - reset only once it is completely off screen.
  const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add("is-revealed");
    });
  }, {
    rootMargin: "0px 0px -8% 0px",
    threshold: 0.1
  });
  const resetObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) entry.target.classList.remove("is-revealed");
    });
  }, {
    threshold: 0
  });
  blocks.forEach(el => {
    revealObserver.observe(el);
    resetObserver.observe(el);
  });
}
function formatCount(value, el) {
  const decimals = parseInt(el.dataset.countDecimals || "0", 10);
  return `${el.dataset.countPrefix || ""}${value.toFixed(decimals)}${el.dataset.countSuffix || ""}`;
}

// Running animation per counter, so leaving mid-count can cancel it.
const counterFrames = new WeakMap();
function stopCounter(el) {
  cancelAnimationFrame(counterFrames.get(el));
  counterFrames.delete(el);
}
function runCounter(el) {
  const target = parseFloat(el.dataset.countTo);
  if (Number.isNaN(target)) return;
  stopCounter(el);
  const start = performance.now();
  const tick = now => {
    const p = Math.min((now - start) / COUNT_DURATION_MS, 1);
    const eased = 1 - Math.pow(1 - p, 3); // easeOutCubic
    el.textContent = formatCount(target * eased, el);
    if (p < 1) counterFrames.set(el, requestAnimationFrame(tick));else counterFrames.delete(el);
  };
  counterFrames.set(el, requestAnimationFrame(tick));
}
function initCounters() {
  const counters = Array.from(document.querySelectorAll("[data-count-to]"));
  if (!counters.length || prefersReducedMotion() || !("IntersectionObserver" in window)) return;

  // Same replay behaviour as the reveal: count up on entry, back to 0 once
  // fully off screen.
  const countObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting && !counterFrames.has(entry.target) && entry.target.dataset.counted !== "1") {
        entry.target.dataset.counted = "1";
        runCounter(entry.target);
      }
    });
  }, {
    threshold: 0.6
  });
  const resetObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) return;
      stopCounter(entry.target);
      entry.target.dataset.counted = "0";
      entry.target.textContent = formatCount(0, entry.target);
    });
  }, {
    threshold: 0
  });
  counters.forEach(el => {
    el.textContent = formatCount(0, el);
    countObserver.observe(el);
    resetObserver.observe(el);
  });
}
function initMotion() {
  initReveal();
  initCounters();
}

/***/ },

/***/ "react"
/*!************************!*\
  !*** external "React" ***!
  \************************/
(module) {

module.exports = window["React"];

/***/ },

/***/ "react-dom/client"
/*!***************************!*\
  !*** external "ReactDOM" ***!
  \***************************/
(module) {

module.exports = window["ReactDOM"];

/***/ },

/***/ "react/jsx-runtime"
/*!**********************************!*\
  !*** external "ReactJSXRuntime" ***!
  \**********************************/
(module) {

module.exports = window["ReactJSXRuntime"];

/***/ }

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		if (!(moduleId in __webpack_modules__)) {
/******/ 			delete __webpack_module_cache__[moduleId];
/******/ 			var e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/compat get default export */
/******/ 	(() => {
/******/ 		// getDefaultExport function for compatibility with non-harmony modules
/******/ 		__webpack_require__.n = (module) => {
/******/ 			var getter = module && module.__esModule ?
/******/ 				() => (module['default']) :
/******/ 				() => (module);
/******/ 			__webpack_require__.d(getter, { a: getter });
/******/ 			return getter;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/************************************************************************/
var __webpack_exports__ = {};
// This entry needs to be wrapped in an IIFE because it needs to be isolated against other modules in the chunk.
(() => {
/*!**********************!*\
  !*** ./src/index.js ***!
  \**********************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _scripts_Navbar__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./scripts/Navbar */ "./src/scripts/Navbar.js");
/* harmony import */ var _scripts_Footer__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./scripts/Footer */ "./src/scripts/Footer.js");
/* harmony import */ var _scripts_ContactForm__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./scripts/ContactForm */ "./src/scripts/ContactForm.js");
/* harmony import */ var _scripts_Chatbot828__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./scripts/Chatbot828 */ "./src/scripts/Chatbot828.js");
/* harmony import */ var _scripts_LanguageSwitcher__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! ./scripts/LanguageSwitcher */ "./src/scripts/LanguageSwitcher.js");
/* harmony import */ var _scripts_motion__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! ./scripts/motion */ "./src/scripts/motion.js");
/* harmony import */ var _scripts_CookieConsent__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! ./scripts/CookieConsent */ "./src/scripts/CookieConsent.js");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_7___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_7__);
/* harmony import */ var react_dom_client__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! react-dom/client */ "react-dom/client");
/* harmony import */ var react_dom_client__WEBPACK_IMPORTED_MODULE_8___default = /*#__PURE__*/__webpack_require__.n(react_dom_client__WEBPACK_IMPORTED_MODULE_8__);
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_9___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_9__);










/* ═══════════════════════════════════════════════════════════════════════════
   828 entrypoint v2-Final
   ─────────────────────────────────────────────────────────────────────────
   React mounts:
     - Navbar (every page, via #render-navbar-here)
     - Footer (every page, via #render-footer-here)
     - ContactForm (instance per .render-contact-form element)
     - Chatbot828 (every page, auto-mounts as FAB into #render-chatbot-here)
     - LanguageSwitcher (every page, floating EN/ES pill, #render-lang-switcher-here)
     - CookieConsent (every page, until a choice is made, #render-cookie-consent-here)
   ═══════════════════════════════════════════════════════════════════════════ */

// ─── Navbar mount ───────────────────────────────────────────────────────────

const navbarEl = document.querySelector("#render-navbar-here");
if (navbarEl) {
  const root = react_dom_client__WEBPACK_IMPORTED_MODULE_8___default().createRoot(navbarEl);
  const logoUrl = navbarEl.dataset.logoUrl || "";
  const homeUrl = navbarEl.dataset.homeUrl || "/";
  root.render(/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_9__.jsx)(_scripts_Navbar__WEBPACK_IMPORTED_MODULE_0__["default"], {
    logoUrl: logoUrl,
    homeUrl: homeUrl
  }));
}

// ─── Footer mount ───────────────────────────────────────────────────────────
const footerEl = document.querySelector("#render-footer-here");
if (footerEl) {
  const root = react_dom_client__WEBPACK_IMPORTED_MODULE_8___default().createRoot(footerEl);
  const logoUrl = footerEl.dataset.logoUrl || "";
  const bgUrl = footerEl.dataset.bgUrl || "";
  root.render(/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_9__.jsx)(_scripts_Footer__WEBPACK_IMPORTED_MODULE_1__["default"], {
    logoUrl: logoUrl,
    bgUrl: bgUrl
  }));
}

// ─── ContactForm mounts (any number per page) ───────────────────────────────
document.querySelectorAll(".render-contact-form").forEach(el => {
  const root = react_dom_client__WEBPACK_IMPORTED_MODULE_8___default().createRoot(el);
  root.render(/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_9__.jsx)(_scripts_ContactForm__WEBPACK_IMPORTED_MODULE_2__["default"], {}));
});

// ─── Chatbot828 mount ───────────────────────────────────────────────────────
const chatbotEl = document.querySelector("#render-chatbot-here");
if (chatbotEl) {
  const root = react_dom_client__WEBPACK_IMPORTED_MODULE_8___default().createRoot(chatbotEl);
  root.render(/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_9__.jsx)(_scripts_Chatbot828__WEBPACK_IMPORTED_MODULE_3__["default"], {}));
}

// ─── LanguageSwitcher mount ─────────────────────────────────────────────────
const langSwitcherEl = document.querySelector("#render-lang-switcher-here");
if (langSwitcherEl) {
  const root = react_dom_client__WEBPACK_IMPORTED_MODULE_8___default().createRoot(langSwitcherEl);
  root.render(/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_9__.jsx)(_scripts_LanguageSwitcher__WEBPACK_IMPORTED_MODULE_4__["default"], {}));
}

// ─── CookieConsent mount ────────────────────────────────────────────────────
const cookieConsentEl = document.querySelector("#render-cookie-consent-here");
if (cookieConsentEl) {
  const root = react_dom_client__WEBPACK_IMPORTED_MODULE_8___default().createRoot(cookieConsentEl);
  root.render(/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_9__.jsx)(_scripts_CookieConsent__WEBPACK_IMPORTED_MODULE_6__["default"], {}));
}

// ─── Scroll reveal + counters on the PHP templates ([data-reveal]) ──────────
(0,_scripts_motion__WEBPACK_IMPORTED_MODULE_5__.initMotion)();
})();

/******/ })()
;
//# sourceMappingURL=index.js.map