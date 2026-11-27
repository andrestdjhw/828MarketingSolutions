<?php
/**
 * Language curtain — the EN ⇄ ES switch gets a full-screen branded page
 * instead of a plain reload.
 *
 * Visual only: it listens for clicks on the floating EN/ES links (the React
 * LanguageSwitcher, untouched) and the language itself is still decided
 * server-side by the URL. Printed at the very top of <head> so the incoming
 * page is covered before it paints.
 *
 *  1. Click EN/ES  → the curtain rises over the page with the target
 *     language's name, then the browser goes to the link.
 *  2. Next page    → a sessionStorage flag says "we came from a switch", so
 *     the curtain starts closed and lifts away on its own (pure CSS: if the
 *     script never runs, there is simply no curtain).
 *
 * The scripts are inline and marked data-no-optimize/data-no-defer so
 * LiteSpeed doesn't delay them.
 */
?>
<style id="eight28-lang-curtain">
html.lang-out *, html.lang-in * { view-transition-name: none !important; }
html.lang-out::before, html.lang-in::before,
html.lang-out::after, html.lang-in::after { position: fixed; z-index: 2147483646; pointer-events: none; }
/* The panel: brand midnight, the 828 estampado, small caption at the bottom. */
html.lang-out::before, html.lang-in::before {
  content: attr(data-lc-sub);
  inset: 0;
  display: flex; align-items: flex-end;
  padding: 0 0 2.5rem 2.5rem;
  font: 500 12px/1.2 "Helvetica", "Helvetica Neue", Arial, sans-serif;
  letter-spacing: .18em; text-transform: uppercase; color: #A3CB37;
  background:
    linear-gradient(160deg, rgba(26,28,41,.94) 0%, rgba(26,28,41,.86) 55%, rgba(13,59,102,.82) 100%),
    url("/wp-content/uploads/2026/05/828Estampado2-scaled.png") center / cover no-repeat,
    #1A1C29;
}
/* The big word, with a lime line that draws underneath. */
html.lang-out::after, html.lang-in::after {
  content: attr(data-lc-big);
  z-index: 2147483647;
  left: 50%; top: 50%;
  padding-bottom: .9rem;
  font: 700 clamp(3.5rem, 11vw, 9.5rem)/1 "Helvetica", "Helvetica Neue", Arial, sans-serif;
  letter-spacing: -.045em; color: #fff; white-space: nowrap;
  background: linear-gradient(#A3CB37, #A3CB37) left bottom / 100% 6px no-repeat;
  transform: translate(-50%, -50%);
}
/* Leaving: panel rises from the bottom, then the word comes up and is underlined. */
html.lang-out::before { animation: lc-rise .55s cubic-bezier(.77,0,.18,1) both; }
html.lang-out::after  { animation: lc-word-in .5s .28s cubic-bezier(.22,1,.36,1) both, lc-line .6s .4s cubic-bezier(.22,1,.36,1) both; }
/* Arriving: the same frame holds for a beat, the word goes, the panel lifts away. */
html.lang-in::after  { animation: lc-word-out .4s .45s ease-in both; }
html.lang-in::before { animation: lc-lift .8s .6s cubic-bezier(.77,0,.18,1) both; }
@keyframes lc-rise     { from { transform: translateY(100%); } to { transform: none; } }
@keyframes lc-lift     { from { transform: none; } to { transform: translateY(-100%); } }
@keyframes lc-word-in  { from { opacity: 0; transform: translate(-50%, -25%); } to { opacity: 1; transform: translate(-50%, -50%); } }
@keyframes lc-word-out { from { opacity: 1; transform: translate(-50%, -50%); } to { opacity: 0; transform: translate(-50%, -85%); } }
@keyframes lc-line     { from { background-size: 0 6px; } to { background-size: 100% 6px; } }
@media (max-width: 639px) { html.lang-out::before, html.lang-in::before { padding: 0 0 1.75rem 1.5rem; font-size: 10px; } }
@media (prefers-reduced-motion: reduce) {
  html.lang-out::before, html.lang-out::after { animation: lc-fade .2s both; }
  html.lang-in::before, html.lang-in::after { animation: lc-fade .35s .35s reverse both; }
  @keyframes lc-fade { from { opacity: 0; } to { opacity: 1; } }
}
</style>
<script data-no-optimize="1" data-no-defer="1" data-no-minify="1">
(function () {
  var d = document.documentElement, KEY = 'eight28-lang-curtain';
  var TEXT = {
    es: { big: 'Español', sub: '828 Marketing Solutions — Cambiando a español' },
    en: { big: 'English', sub: '828 Marketing Solutions — Switching to English' }
  };
  function label(lang) {
    var t = TEXT[lang] || TEXT.en;
    d.setAttribute('data-lc-big', t.big);
    d.setAttribute('data-lc-sub', t.sub);
  }

  // Arriving from a switch: start covered, CSS lifts the curtain by itself.
  try {
    var came = JSON.parse(sessionStorage.getItem(KEY) || 'null');
    sessionStorage.removeItem(KEY);
    if (came && Date.now() - came.t < 8000) {
      label(came.lang);
      d.classList.add('lang-in');
      var done = function () { d.classList.remove('lang-in'); };
      d.addEventListener('animationend', function (e) { if (e.animationName === 'lc-lift') done(); });
      setTimeout(done, 5000); // safety net if animations never run

    }
  } catch (e) {}

  // Leaving: catch clicks on the floating EN/ES links only.
  document.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest ? e.target.closest('a[hreflang]') : null;
    if (!a || !a.closest('nav[aria-label="Language"], nav[aria-label="Idioma"]')) return;
    var lang = a.getAttribute('hreflang');
    if ((lang !== 'es' && lang !== 'en') || a.getAttribute('aria-current') === 'true') return;
    e.preventDefault();
    label(lang);
    d.classList.remove('lang-in');
    d.classList.add('lang-out');
    try { sessionStorage.setItem(KEY, JSON.stringify({ lang: lang, t: Date.now() })); } catch (err) {}
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    setTimeout(function () { window.location.href = a.href; }, reduce ? 220 : 900);
  }, true);

  // Back button (page restored from cache): don't leave the curtain down.
  window.addEventListener('pageshow', function (e) { if (e.persisted) d.classList.remove('lang-out', 'lang-in'); });
})();
</script>
