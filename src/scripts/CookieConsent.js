import React, { useEffect, useState } from "react"
import { t, tx, localizeUrl } from "../i18n"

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

const COOKIE = "eight28_consent"
const MAX_AGE = 60 * 60 * 24 * 365 // 1 year
export const OPEN_EVENT = "eight28:open-consent"

function saveChoice(choice) {
  const secure = window.location.protocol === "https:" ? ";Secure" : ""
  document.cookie = `${COOKIE}=${choice};path=/;max-age=${MAX_AGE};SameSite=Lax${secure}`
  if (window.EIGHT28_CONSENT) window.EIGHT28_CONSENT.choice = choice
}

// Apply a choice to the trackers already running on this page. Each call is
// guarded: any of these scripts can be missing (blocked, not installed).
function applyChoice(choice) {
  const granted = choice === "accepted"
  const state = granted ? "granted" : "denied"

  try {
    if (typeof window.gtag === "function") {
      window.gtag("consent", "update", {
        ad_storage: state, ad_user_data: state, ad_personalization: state, analytics_storage: state,
      })
    }
  } catch { /* ignore */ }

  try {
    const hsq = (window._hsq = window._hsq || [])
    hsq.push(granted ? ["doNotTrack", { track: true }] : ["doNotTrack"])
  } catch { /* ignore */ }

  // Meta: the plugin's own consent switch (sets its cookie, revokes/grants
  // fbq consent and holds/releases Conversions API events).
  try {
    if (window.fbwcsignal && typeof window.fbwcsignal.hold === "function") {
      granted ? window.fbwcsignal.release() : window.fbwcsignal.hold()
    } else {
      document.cookie = `wc_facebook_signals_state=${granted ? "active" : "held"};path=/;max-age=${MAX_AGE};SameSite=Lax`
      if (typeof window.fbq === "function") window.fbq("consent", granted ? "grant" : "revoke")
    }
  } catch { /* ignore */ }
}

function CookieConsent() {
  const initial = (typeof window !== "undefined" && window.EIGHT28_CONSENT) || {}
  const [open, setOpen] = useState(!initial.choice)
  const [visible, setVisible] = useState(false) // drives the enter/exit transition

  useEffect(() => {
    const reopen = () => setOpen(true)
    window.addEventListener(OPEN_EVENT, reopen)
    return () => window.removeEventListener(OPEN_EVENT, reopen)
  }, [])

  // Slight delay on first show so it doesn't compete with the hero entrance.
  useEffect(() => {
    if (!open) return
    const id = setTimeout(() => setVisible(true), initial.choice ? 0 : 900)
    return () => clearTimeout(id)
  }, [open])

  const decide = (choice) => {
    saveChoice(choice)
    applyChoice(choice)
    setVisible(false)
    setTimeout(() => setOpen(false), 300)
  }

  if (!open) return null

  const btn =
    "flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-sm font-body font-medium text-[12px] uppercase tracking-[0.05em] transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-growth-signal)]"

  return (
    <div
      role="dialog"
      aria-modal="false"
      aria-labelledby="cookie-consent-title"
      aria-describedby="cookie-consent-body"
      style={{ viewTransitionName: "cookie-consent" }}
      className={`fixed z-[10000] inset-x-3 bottom-3 sm:inset-x-auto sm:left-5 sm:bottom-20 sm:w-[25rem] bg-white rounded-md border border-[rgba(26,28,41,0.1)] shadow-[0_24px_60px_-12px_rgba(26,28,41,0.45)] p-5 transition-all duration-300 ease-out ${
        visible ? "opacity-100 translate-y-0" : "opacity-0 translate-y-4 pointer-events-none"
      }`}
    >
      <div className="flex items-start gap-3">
        <span className="flex items-center justify-center w-9 h-9 rounded-full bg-[var(--color-growth-signal)]/15 text-[var(--color-midnight-logic)] shrink-0" aria-hidden="true">
          {/* cookie icon */}
          <svg className="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
            <path d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5" />
            <path d="M8.5 8.5v.01M16 15.5v.01M12 12v.01M11 17v.01M7 14v.01" />
          </svg>
        </span>
        <div className="min-w-0">
          <h2 id="cookie-consent-title" className="font-display font-bold text-[15px] text-[var(--color-midnight-logic)] mb-1">
            {t("We use cookies")}
          </h2>
          <p id="cookie-consent-body" className="text-[12.5px] text-[var(--color-metric-steel)] leading-relaxed">
            {tx("We use cookies and similar technologies to run this site, measure our advertising (Meta, Google) and understand how visitors use it. You can reject non-essential cookies — the site and the contact form will keep working. {policy}", {
              policy: (
                <a href={`${localizeUrl("/privacy-policy")}#cookies`} className="text-[var(--color-midnight-logic)] font-medium underline hover:text-[var(--color-growth-signal)]">
                  {t("Privacy Policy")}
                </a>
              ),
            })}
          </p>
        </div>
      </div>

      <div className="mt-4 flex gap-2">
        <button
          type="button"
          onClick={() => decide("rejected")}
          className={`${btn} bg-[var(--color-midnight-logic)] text-white hover:bg-[var(--color-deep-insight)]`}
        >
          {t("Reject non-essential")}
        </button>
        <button
          type="button"
          onClick={() => decide("accepted")}
          className={`${btn} cta-primary text-[var(--color-midnight-logic)]`}
        >
          {t("Accept all")}
        </button>
      </div>
    </div>
  )
}

export default CookieConsent
