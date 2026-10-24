import React from "react"
import ES from "./es"

/* ═══════════════════════════════════════════════════════════════════════════
   828 i18n — React side of the EN/ES switch
   ─────────────────────────────────────────────────────────────────────────
   The language is decided in PHP (inc/i18n.php) from the URL (/es/…) and
   handed over as window.EIGHT28_I18N = { lang, base, urls: { en, es } }.
   Same model as the PHP dictionary: English text is the key, Spanish
   lives in ./es.js, and anything missing falls back to English.
   ═══════════════════════════════════════════════════════════════════════════ */

const config = (typeof window !== "undefined" && window.EIGHT28_I18N) || {}

export const LANG = config.lang === "es" ? "es" : "en"

export function t(text) {
  return LANG === "es" && ES[text] ? ES[text] : text
}

// t() for sentences that embed elements (links). Placeholders look like
// {terms}; word order can differ per language, so the elements are slotted
// in wherever the translated sentence puts them.
//   tx("I agree to the {terms}.", { terms: <a>…</a> })
export function tx(text, slots) {
  return t(text)
    .split(/(\{\w+\})/)
    .map((part, i) => {
      const m = part.match(/^\{(\w+)\}$/)
      return m && slots[m[1]] ? <React.Fragment key={i}>{slots[m[1]]}</React.Fragment> : part
    })
}

// Root-relative internal path → same path in the current language.
//   localizeUrl("/contact") → "/contact" (EN) or "/es/contact" (ES)
export function localizeUrl(href) {
  if (LANG !== "es" || typeof href !== "string" || !href.startsWith("/") || href.startsWith("//")) return href
  return `${config.base || ""}/es${href}`
}

// The current page in the other language (keeps the query string).
export function switchUrl(lang) {
  return (config.urls && config.urls[lang]) || "/"
}
