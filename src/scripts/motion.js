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

const STAGGER_MS = 90
const MAX_STAGGER_STEPS = 6
const COUNT_DURATION_MS = 1400

const prefersReducedMotion = () =>
  typeof window.matchMedia === "function" &&
  window.matchMedia("(prefers-reduced-motion: reduce)").matches

function initReveal() {
  const root = document.documentElement
  if (!root.classList.contains("js-reveal")) return
  root.classList.add("reveal-ready")

  const blocks = Array.from(document.querySelectorAll("[data-reveal]"))
  if (!blocks.length) return

  if (prefersReducedMotion() || !("IntersectionObserver" in window)) {
    blocks.forEach((el) => el.classList.add("is-revealed"))
    return
  }

  blocks.forEach((el) => {
    const siblings = Array.from(el.parentElement.children).filter((c) => c.hasAttribute("data-reveal"))
    const step = Math.min(siblings.indexOf(el), MAX_STAGGER_STEPS)
    if (step > 0) el.style.setProperty("--reveal-delay", `${step * STAGGER_MS}ms`)
  })

  // Replays every time a block comes back into view. Two observers with
  // different thresholds (hysteresis) so a block sitting on the edge of the
  // viewport doesn't flicker:
  //   - reveal once ~10% of it is on screen (slightly inside the bottom edge),
  //   - reset only once it is completely off screen.
  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) entry.target.classList.add("is-revealed")
      })
    },
    { rootMargin: "0px 0px -8% 0px", threshold: 0.1 }
  )
  const resetObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) entry.target.classList.remove("is-revealed")
      })
    },
    { threshold: 0 }
  )
  blocks.forEach((el) => {
    revealObserver.observe(el)
    resetObserver.observe(el)
  })
}

function formatCount(value, el) {
  const decimals = parseInt(el.dataset.countDecimals || "0", 10)
  return `${el.dataset.countPrefix || ""}${value.toFixed(decimals)}${el.dataset.countSuffix || ""}`
}

// Running animation per counter, so leaving mid-count can cancel it.
const counterFrames = new WeakMap()

function stopCounter(el) {
  cancelAnimationFrame(counterFrames.get(el))
  counterFrames.delete(el)
}

function runCounter(el) {
  const target = parseFloat(el.dataset.countTo)
  if (Number.isNaN(target)) return
  stopCounter(el)
  const start = performance.now()
  const tick = (now) => {
    const p = Math.min((now - start) / COUNT_DURATION_MS, 1)
    const eased = 1 - Math.pow(1 - p, 3) // easeOutCubic
    el.textContent = formatCount(target * eased, el)
    if (p < 1) counterFrames.set(el, requestAnimationFrame(tick))
    else counterFrames.delete(el)
  }
  counterFrames.set(el, requestAnimationFrame(tick))
}

function initCounters() {
  const counters = Array.from(document.querySelectorAll("[data-count-to]"))
  if (!counters.length || prefersReducedMotion() || !("IntersectionObserver" in window)) return

  // Same replay behaviour as the reveal: count up on entry, back to 0 once
  // fully off screen.
  const countObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting && !counterFrames.has(entry.target) && entry.target.dataset.counted !== "1") {
          entry.target.dataset.counted = "1"
          runCounter(entry.target)
        }
      })
    },
    { threshold: 0.6 }
  )
  const resetObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) return
        stopCounter(entry.target)
        entry.target.dataset.counted = "0"
        entry.target.textContent = formatCount(0, entry.target)
      })
    },
    { threshold: 0 }
  )
  counters.forEach((el) => {
    el.textContent = formatCount(0, el)
    countObserver.observe(el)
    resetObserver.observe(el)
  })
}

export function initMotion() {
  initReveal()
  initCounters()
}
