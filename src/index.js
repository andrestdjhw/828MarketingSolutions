import Navbar from "./scripts/Navbar"
import Footer from "./scripts/Footer"
import ContactForm from "./scripts/ContactForm"
import Chatbot828 from "./scripts/Chatbot828"
import LanguageSwitcher from "./scripts/LanguageSwitcher"
import { initMotion } from "./scripts/motion"
import CookieConsent from "./scripts/CookieConsent"
import React from "react"
import ReactDOM from "react-dom/client"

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
const navbarEl = document.querySelector("#render-navbar-here")
if (navbarEl) {
  const root = ReactDOM.createRoot(navbarEl)
  const logoUrl = navbarEl.dataset.logoUrl || ""
  const homeUrl = navbarEl.dataset.homeUrl || "/"
  root.render(<Navbar logoUrl={logoUrl} homeUrl={homeUrl} />)
}

// ─── Footer mount ───────────────────────────────────────────────────────────
const footerEl = document.querySelector("#render-footer-here")
if (footerEl) {
  const root = ReactDOM.createRoot(footerEl)
  const logoUrl = footerEl.dataset.logoUrl || ""
  const bgUrl   = footerEl.dataset.bgUrl   || ""
  root.render(<Footer logoUrl={logoUrl} bgUrl={bgUrl} />)
}

// ─── ContactForm mounts (any number per page) ───────────────────────────────
document.querySelectorAll(".render-contact-form").forEach((el) => {
  const root = ReactDOM.createRoot(el)
  root.render(<ContactForm />)
})

// ─── Chatbot828 mount ───────────────────────────────────────────────────────
const chatbotEl = document.querySelector("#render-chatbot-here")
if (chatbotEl) {
  const root = ReactDOM.createRoot(chatbotEl)
  root.render(<Chatbot828 />)
}

// ─── LanguageSwitcher mount ─────────────────────────────────────────────────
const langSwitcherEl = document.querySelector("#render-lang-switcher-here")
if (langSwitcherEl) {
  const root = ReactDOM.createRoot(langSwitcherEl)
  root.render(<LanguageSwitcher />)
}

// ─── CookieConsent mount ────────────────────────────────────────────────────
const cookieConsentEl = document.querySelector("#render-cookie-consent-here")
if (cookieConsentEl) {
  const root = ReactDOM.createRoot(cookieConsentEl)
  root.render(<CookieConsent />)
}

// ─── Scroll reveal + counters on the PHP templates ([data-reveal]) ──────────
initMotion()