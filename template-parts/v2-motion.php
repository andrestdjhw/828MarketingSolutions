<?php
/**
 * v2 motion — shared by every page with <main class="v2"> (home, how we work,
 * about, case studies). Visual only: split headings, one-shot drawings
 * ([data-inview]), hero spotlight (.js-hx-hero), card spotlights and the
 * canvas node networks (.hx-net, .hx-stars). Reduced motion: .hx-static.
 */
?>
<!-- v2 motion (shared by every v2 page) — visual only (no forms, tracking or links are touched).
     Without JS or with reduced motion every block is shown in its final state. -->
<script>
(function () {
  var root = document.querySelector('main.v2');
  if (!root) return;
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { root.classList.add('hx-static'); return; }
  root.classList.add('hx-motion');

  function once(els, cb, threshold) {
    if (!els.length) return;
    if (!('IntersectionObserver' in window)) { els.forEach(cb); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { cb(en.target); io.unobserve(en.target); } });
    }, { threshold: threshold || 0.3, rootMargin: '0px 0px -6% 0px' });
    els.forEach(function (el) { io.observe(el); });
  }

  // Headings: words rise one by one (only headings below the fold, so nothing flashes)
  var vh = window.innerHeight;
  var heads = Array.prototype.filter.call(root.querySelectorAll('[data-split]'), function (el) { return el.getBoundingClientRect().top > vh * 0.92; });
  heads.forEach(function (el) {
    var n = 0;
    (function walk(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (c) {
        if (c.nodeType === 3) {
          var frag = document.createDocumentFragment();
          c.textContent.split(/(\s+)/).forEach(function (p) {
            if (!p) return;
            if (/^\s+$/.test(p)) { frag.appendChild(document.createTextNode(p)); return; }
            var o = document.createElement('span'); o.className = 'sw';
            var i = document.createElement('span'); i.className = 'sw-i'; i.style.setProperty('--wi', n++); i.textContent = p;
            o.appendChild(i); frag.appendChild(o);
          });
          c.parentNode.replaceChild(frag, c);
        } else if (c.nodeType === 1 && c.tagName !== 'svg') { walk(c); }
      });
    })(el);
    el.classList.add('is-split');
  });
  once(heads, function (el) { el.classList.add('in'); }, 0.4);

  // One-shot drawings (wires, report, underline)
  once(Array.prototype.slice.call(root.querySelectorAll('[data-inview], .hx-mark')), function (el) { el.classList.add('in'); }, 0.3);

  // Hero: spotlight + light parallax following the pointer
  var hero = root.querySelector('.js-hx-hero');
  if (hero && window.matchMedia('(hover: hover)').matches) {
    var tx = 50, ty = 40, x = 50, y = 40, raf = 0;
    var loop = function () {
      x += (tx - x) * 0.08; y += (ty - y) * 0.08;
      hero.style.setProperty('--mx', x.toFixed(2) + '%'); hero.style.setProperty('--my', y.toFixed(2) + '%');
      hero.style.setProperty('--dx', ((x - 50) / 50).toFixed(3)); hero.style.setProperty('--dy', ((y - 50) / 50).toFixed(3));
      raf = Math.abs(tx - x) + Math.abs(ty - y) > 0.05 ? requestAnimationFrame(loop) : 0;
    };
    hero.addEventListener('pointermove', function (e) {
      var r = hero.getBoundingClientRect();
      tx = (e.clientX - r.left) / r.width * 100; ty = (e.clientY - r.top) / r.height * 100;
      if (!raf) raf = requestAnimationFrame(loop);
    });
    hero.addEventListener('pointerleave', function () { tx = 50; ty = 40; if (!raf) raf = requestAnimationFrame(loop); });
  }

  // Cards: highlight follows the pointer
  if (window.matchMedia('(hover: hover)').matches) {
    root.addEventListener('pointermove', function (e) {
      var el = e.target.closest && e.target.closest('.hx-card-spot, .ind-card');
      if (!el) return;
      var r = el.getBoundingClientRect();
      el.style.setProperty('--sx', (e.clientX - r.left) + 'px'); el.style.setProperty('--sy', (e.clientY - r.top) + 'px');
    });
  }
  // Canvas "network" (hero) and "constellation" (authority): drifting nodes joined by
  // thin lines; in the hero the pointer pulls lime links. Paused while off screen.
  function net(canvas, o) {
    var ctx = canvas.getContext && canvas.getContext('2d');
    if (!ctx) return;
    var host = canvas.parentElement, W = 0, H = 0, pts = [], on = false, mx = -9999, my = -9999;
    var dpr = Math.min(2, window.devicePixelRatio || 1);
    function size() {
      W = host.clientWidth; H = host.clientHeight;
      canvas.width = W * dpr; canvas.height = H * dpr;
      canvas.style.width = W + 'px'; canvas.style.height = H + 'px';
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      var n = Math.max(24, Math.min(140, Math.round(W * H / o.density)));
      pts = [];
      for (var i = 0; i < n; i++) pts.push({ x: Math.random() * W, y: Math.random() * H, vx: (Math.random() - .5) * o.speed, vy: (Math.random() - .5) * o.speed, r: Math.random() * 1.4 + .6 });
    }
    function draw() {
      if (!on) return;
      ctx.clearRect(0, 0, W, H);
      for (var i = 0; i < pts.length; i++) {
        var p = pts[i];
        p.x += p.vx; p.y += p.vy;
        if (p.x < 0 || p.x > W) p.vx *= -1;
        if (p.y < 0 || p.y > H) p.vy *= -1;
        for (var j = i + 1; j < pts.length; j++) {
          var q = pts[j], dx = p.x - q.x, dy = p.y - q.y, d = dx * dx + dy * dy;
          if (d < o.link * o.link) {
            ctx.strokeStyle = 'rgba(' + o.rgb + ',' + (o.alpha * (1 - Math.sqrt(d) / o.link)).toFixed(3) + ')';
            ctx.lineWidth = 1; ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(q.x, q.y); ctx.stroke();
          }
        }
        if (o.pointer) {
          var ex = p.x - mx, ey = p.y - my, e = ex * ex + ey * ey;
          if (e < 180 * 180) {
            ctx.strokeStyle = 'rgba(163,203,55,' + (.55 * (1 - Math.sqrt(e) / 180)).toFixed(3) + ')';
            ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(mx, my); ctx.stroke();
          }
        }
        ctx.fillStyle = 'rgba(' + o.dot + ')';
        ctx.fillRect(p.x - p.r, p.y - p.r, p.r * 2, p.r * 2);
      }
      requestAnimationFrame(draw);
    }
    size();
    window.addEventListener('resize', size);
    if (o.pointer) {
      host.addEventListener('pointermove', function (ev) { var r = host.getBoundingClientRect(); mx = ev.clientX - r.left; my = ev.clientY - r.top; });
      host.addEventListener('pointerleave', function () { mx = my = -9999; });
    }
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (en) { var was = on; on = en[0].isIntersecting; if (on && !was) requestAnimationFrame(draw); }).observe(host);
    } else { on = true; requestAnimationFrame(draw); }
  }
  var heroNet = root.querySelector('.hx-net');
  if (heroNet) net(heroNet, { density: 16000, speed: .35, link: 130, rgb: '163,203,55', alpha: .22, dot: '163,203,55,.55', pointer: true });
  var stars = root.querySelector('.hx-stars');
  if (stars) net(stars, { density: 9000, speed: .18, link: 110, rgb: '255,255,255', alpha: .1, dot: '255,255,255,.45', pointer: false });

  // [data-follow] list: the item crossing the middle of the screen (or hovered)
  // becomes the active one; its section's .js-follow-item / -bar / -n follow it.
  root.querySelectorAll('[data-follow]').forEach(function (list) {
    var items = Array.prototype.slice.call(list.children);
    var sec = list.closest('section');
    var icons = sec ? sec.querySelectorAll('.js-follow-item') : [];
    var bars = sec ? sec.querySelectorAll('.js-follow-bar') : [];
    var pics = sec ? sec.querySelectorAll('.js-follow-pic') : [];
    var num = sec ? sec.querySelector('.js-follow-n') : null;
    var set = function (k) {
      if (k < 0) return;
      items.forEach(function (li, i) { li.classList.toggle('is-now', i === k); });
      Array.prototype.forEach.call(icons, function (el, i) { el.classList.toggle('is-now', i === k); });
      Array.prototype.forEach.call(bars, function (el, i) { el.classList.toggle('is-on', i <= k); });
      Array.prototype.forEach.call(pics, function (el, i) { el.classList.toggle('is-now', i === k); });
      if (num) num.textContent = String(k + 1).padStart(2, '0');
    };
    items.forEach(function (li, i) { li.addEventListener('pointerenter', function () { set(i); }); });
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (en) { en.forEach(function (e) { if (e.isIntersecting) set(items.indexOf(e.target)); }); }, { rootMargin: '-45% 0px -45% 0px' });
      items.forEach(function (li) { io.observe(li); });
    }
    list.classList.add('is-following');
  });

  // [data-spy] side index: shows while its sections are on screen, marks the one in view.
  root.querySelectorAll('[data-spy]').forEach(function (nav) {
    var links = Array.prototype.slice.call(nav.querySelectorAll('a[href^="#"]'));
    var secs = links.map(function (a) { return document.getElementById(a.getAttribute('href').slice(1)); }).filter(Boolean);
    if (!secs.length || !('IntersectionObserver' in window)) return;
    // The index shows only while the phases block is on screen.
    new IntersectionObserver(function (en) { nav.classList.toggle('is-visible', en[0].isIntersecting); }).observe(secs[0].parentElement);
    var spyIo = new IntersectionObserver(function (en) {
      en.forEach(function (e) {
        if (!e.isIntersecting) return;
        var k = secs.indexOf(e.target);
        links.forEach(function (a, i) { a.classList.toggle('is-on', i === k); a.classList.toggle('is-past', i < k); });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    secs.forEach(function (s) { spyIo.observe(s); });
    // Step aside while a full-bleed dark break (the Phase 1 callout) crosses the middle of the screen.
    var breaks = secs[0].parentElement.querySelectorAll('.hx-callout');
    if (breaks.length) {
      new IntersectionObserver(function (en) {
        en.forEach(function (e) { nav.classList.toggle('is-aside', e.isIntersecting); });
      }, { rootMargin: '-35% 0px -35% 0px' }).observe(breaks[0]);
    }
  });

  // [data-tilt] cards lean toward the pointer.
  if (window.matchMedia('(hover: hover)').matches) {
    root.querySelectorAll('[data-tilt]').forEach(function (el) {
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        el.style.transform = 'perspective(900px) translateY(-6px) rotateY(' + (x * 10).toFixed(2) + 'deg) rotateX(' + (-y * 10).toFixed(2) + 'deg)';
      });
      el.addEventListener('pointerleave', function () { el.style.transform = ''; });
    });
  }
})();
</script>
