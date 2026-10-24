import React from "react"
import { LANG, switchUrl } from "../i18n"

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

const FlagUS = () => (
  <svg className="w-5 h-[14px] rounded-[2px] shrink-0" viewBox="0 0 19 10" preserveAspectRatio="none" aria-hidden="true">
    <rect width="19" height="10" fill="#B22234" />
    {/* 13 stripes: red background + 6 white stripes */}
    {[1, 3, 5, 7, 9, 11].map((i) => (
      <rect key={i} y={(i * 10) / 13} width="19" height={10 / 13} fill="#fff" />
    ))}
    <rect width="7.6" height={(10 / 13) * 7} fill="#3C3B6E" />
    {[0, 1, 2].map((r) =>
      [0, 1, 2, 3].map((c) => (
        <circle key={`${r}-${c}`} cx={1 + c * 1.85} cy={1 + r * 1.75} r="0.38" fill="#fff" />
      ))
    )}
  </svg>
)

// Simplified Mexican flag: tricolor + a stylized emblem (the full coat of
// arms is unreadable at 20px).
const FlagMX = () => (
  <svg className="w-5 h-[14px] rounded-[2px] shrink-0" viewBox="0 0 21 12" preserveAspectRatio="none" aria-hidden="true">
    <rect width="7" height="12" fill="#006847" />
    <rect x="7" width="7" height="12" fill="#fff" />
    <rect x="14" width="7" height="12" fill="#CE1126" />
    <circle cx="10.5" cy="6" r="1.9" fill="none" stroke="#7A4B1E" strokeWidth="0.7" />
    <circle cx="10.5" cy="6" r="0.8" fill="#7A4B1E" />
  </svg>
)

const OPTIONS = [
  { code: "en", label: "EN", Flag: FlagUS, aria: "Switch to English", nativeLang: "en" },
  { code: "es", label: "ES", Flag: FlagMX, aria: "Cambiar a español", nativeLang: "es" },
]

function LanguageSwitcher() {
  return (
    <nav
      aria-label={LANG === "es" ? "Idioma" : "Language"}
      // Stays put during page transitions instead of fading with the page.
      style={{ viewTransitionName: "lang-switcher" }}
      className="fixed bottom-4 left-4 sm:bottom-5 sm:left-5 z-[9998] flex items-center gap-1 p-1 rounded-full bg-white/95 backdrop-blur-sm border border-[rgba(26,28,41,0.12)] shadow-[0_12px_32px_-8px_rgba(26,28,41,0.35)]"
    >
      {OPTIONS.map(({ code, label, Flag, aria, nativeLang }) => {
        const active = LANG === code
        return (
          <a
            key={code}
            href={switchUrl(code)}
            hrefLang={nativeLang}
            lang={nativeLang}
            aria-label={aria}
            aria-current={active ? "true" : undefined}
            className={`flex items-center gap-1.5 pl-2 pr-2.5 py-1.5 rounded-full text-[12px] font-body font-medium uppercase tracking-[0.05em] transition-colors duration-150 ${
              active
                ? "bg-[var(--color-midnight-logic)] text-white"
                : "text-[var(--color-midnight-logic)]/70 hover:text-[var(--color-midnight-logic)] hover:bg-[rgba(26,28,41,0.06)]"
            }`}
          >
            <Flag />
            {label}
          </a>
        )
      })}
    </nav>
  )
}

export default LanguageSwitcher
