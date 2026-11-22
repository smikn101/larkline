/* Larkline Estates, Prototype v2: header, curtain footer, counters, archive filters, form helpers */
(function () {
  var root = document.documentElement;
  root.classList.add('js');
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

  /* ---------- Headroom header ---------- */
  var header = document.querySelector('.site-header');
  var menu = document.getElementById('menu');
  if (header) {
    var lastY = window.scrollY;
    var ticking = false;

    var show = function () { header.classList.remove('is-hidden'); };
    var updateHeader = function () {
      var y = window.scrollY;
      header.classList.toggle('is-tinted', y > 40);
      var locked = y < 100 || (menu && menu.checked) || header.matches(':focus-within');
      var delta = y - lastY;
      if (locked) { show(); lastY = y; }
      else if (delta > 10) { header.classList.add('is-hidden'); lastY = y; }
      else if (delta < 0) { show(); lastY = y; }
      ticking = false;
    };
    window.addEventListener('scroll', function () {
      if (!ticking) { ticking = true; window.requestAnimationFrame(updateHeader); }
    }, { passive: true });
    header.addEventListener('focusin', show);
    if (menu) menu.addEventListener('change', show);
    header.querySelectorAll('.nav a').forEach(function (a) {
      a.addEventListener('click', function () { if (menu) menu.checked = false; });
    });
    updateHeader();
  }

  /* ---------- Curtain footer reveal ---------- */
  var footer = document.querySelector('.site-footer');
  var curtain = document.querySelector('.curtain');
  if (footer && curtain) {
    var footerH = 0;
    var isStatic = false;

    var setReveal = function () {
      if (isStatic || reduced.matches) { footer.style.setProperty('--reveal', 1); return; }
      var uncovered = window.innerHeight - curtain.getBoundingClientRect().bottom;
      var p = Math.min(1, Math.max(0, uncovered / footerH));
      footer.style.setProperty('--reveal', p.toFixed(3));
    };
    var measure = function () {
      root.classList.remove('footer-static');
      footerH = footer.offsetHeight;
      isStatic = footerH > window.innerHeight;
      root.classList.toggle('footer-static', isStatic);
      root.style.setProperty('--footer-h', isStatic ? '0px' : footerH + 'px');
      setReveal();
    };
    var revealTick = false;
    window.addEventListener('scroll', function () {
      if (!revealTick) { revealTick = true; window.requestAnimationFrame(function () { setReveal(); revealTick = false; }); }
    }, { passive: true });
    window.addEventListener('resize', measure);
    window.addEventListener('load', measure);
    if (document.fonts) document.fonts.ready.then(measure);
    if ('ResizeObserver' in window) new ResizeObserver(measure).observe(footer);
    measure();

    /* Keyboard: a focused footer link is never left behind the content */
    footer.addEventListener('focusin', function () {
      if (isStatic) return;
      window.scrollTo({ top: document.documentElement.scrollHeight, behavior: reduced.matches ? 'auto' : 'smooth' });
    });
  }

  /* ---------- Count-up numbers ---------- */
  var counters = document.querySelectorAll('[data-count]');
  if (counters.length && 'IntersectionObserver' in window && !reduced.matches) {
    var run = function (el) {
      var end = parseInt(el.getAttribute('data-count'), 10);
      var start = performance.now();
      var dur = 1400;
      var step = function (now) {
        var t = Math.min(1, (now - start) / dur);
        var eased = 1 - Math.pow(1 - t, 3);
        el.textContent = Math.round(end * eased);
        if (t < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { run(e.target); io.unobserve(e.target); }
      });
    }, { threshold: 0.6 });
    counters.forEach(function (el) { el.textContent = '0'; io.observe(el); });
  }

  /* ---------- Labels used as step buttons work with the keyboard ---------- */
  document.querySelectorAll('label[for][tabindex]').forEach(function (l) {
    l.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); l.click(); }
    });
  });

  /* ---------- Valuation: show which agent gets the request ---------- */
  var agents = {
    'Gastown': 'Daniel Reyes', 'Yaletown': 'Daniel Reyes', 'Coal Harbour': 'Daniel Reyes',
    'West End': 'Priya Nair', 'Kerrisdale': 'Priya Nair', 'Fairview': 'Priya Nair',
    'Downtown': 'Marcus Bell', 'Olympic Village': 'Marcus Bell', 'Strathcona': 'Marcus Bell',
    'Kitsilano': 'Sofia Lindqvist', 'Mount Pleasant': 'Sofia Lindqvist', 'The Drive': 'Sofia Lindqvist'
  };
  var hoodSelect = document.querySelector('[data-hood-select]');
  var match = document.querySelector('[data-agent-match]');
  if (hoodSelect && match) {
    var updateMatch = function () {
      var a = agents[hoodSelect.value];
      match.textContent = a ? 'Your request goes straight to ' + a + '.' : 'Claire will pass your request to the right agent.';
    };
    hoodSelect.addEventListener('change', updateMatch);
    updateMatch();
  }

  /* ---------- Homes archive filters ---------- */
  var grid = document.querySelector('[data-archive]');
  if (grid) {
    var cards = Array.prototype.slice.call(grid.children);
    var state = { hood: 'all', type: 'all', agent: 'all', status: 'all' };
    var params = new URLSearchParams(window.location.search);
    if (params.get('n')) state.hood = params.get('n');
    if (params.get('agent')) state.agent = params.get('agent');
    var count = document.querySelector('[data-count-label]');
    var empty = document.querySelector('[data-empty]');

    var apply = function () {
      var shown = 0;
      cards.forEach(function (c) {
        var ok = ['hood', 'type', 'agent', 'status'].every(function (k) {
          return state[k] === 'all' || c.getAttribute('data-' + k) === state[k];
        });
        c.hidden = !ok;
        if (ok) shown++;
      });
      if (count) count.textContent = shown === 1 ? 'Showing 1 home' : 'Showing ' + shown + ' homes';
      if (empty) empty.hidden = shown !== 0;
    };
    document.querySelectorAll('[data-filter]').forEach(function (el) {
      var key = el.getAttribute('data-filter');
      if (el.tagName === 'SELECT') {
        el.value = state[key];
        el.addEventListener('change', function () { state[key] = el.value; apply(); });
      } else {
        el.querySelectorAll('.pill').forEach(function (b) {
          b.addEventListener('click', function () {
            el.querySelectorAll('.pill').forEach(function (x) { x.setAttribute('aria-pressed', 'false'); });
            b.setAttribute('aria-pressed', 'true');
            state[key] = b.getAttribute('data-value');
            apply();
          });
        });
      }
    });
    var sort = document.querySelector('[data-sort]');
    if (sort) {
      sort.addEventListener('change', function () {
        var v = sort.value;
        var sorted = cards.slice().sort(function (a, b) {
          var pa = +a.getAttribute('data-price'), pb = +b.getAttribute('data-price');
          if (v === 'high') return pb - pa;
          if (v === 'low') return pa - pb;
          return +a.getAttribute('data-order') - +b.getAttribute('data-order');
        });
        sorted.forEach(function (c) { grid.appendChild(c); });
      });
    }
    var reset = document.querySelector('[data-reset]');
    if (reset) reset.addEventListener('click', function () { window.location.href = window.location.pathname; });
    apply();
  }
  /* ---------- Rail: arrows and mouse drag ---------- */
  document.querySelectorAll('[data-rail]').forEach(function (rail) {
    var section = rail.closest('section');
    var prev = section && section.querySelector('[data-rail-prev]');
    var next = section && section.querySelector('[data-rail-next]');
    var stepSize = function () {
      var tile = rail.firstElementChild;
      return tile ? tile.getBoundingClientRect().width + parseFloat(getComputedStyle(rail).columnGap || 16) : 300;
    };
    var updateArrows = function () {
      var max = rail.scrollWidth - rail.clientWidth - 2;
      if (prev) prev.disabled = rail.scrollLeft <= 2;
      if (next) next.disabled = rail.scrollLeft >= max;
    };
    var pinned = function () { return section && section.classList.contains('is-pinned'); };
    var go = function (dir) {
      var opts = { behavior: reduced.matches ? 'auto' : 'smooth' };
      if (pinned()) { opts.top = dir * stepSize(); window.scrollBy(opts); }
      else { opts.left = dir * stepSize(); rail.scrollBy(opts); }
    };
    if (prev) prev.addEventListener('click', function () { go(-1); });
    if (next) next.addEventListener('click', function () { go(1); });
    rail.addEventListener('scroll', function () { window.requestAnimationFrame(updateArrows); }, { passive: true });
    window.addEventListener('resize', updateArrows);
    updateArrows();

    /* Drag with the mouse; touch keeps native scrolling */
    var down = false, startX = 0, startLeft = 0, moved = 0;
    rail.addEventListener('pointerdown', function (e) {
      if (e.pointerType !== 'mouse' || e.button !== 0) return;
      down = true; moved = 0; startX = e.clientX; startLeft = pinned() ? window.scrollY : rail.scrollLeft;
    });
    window.addEventListener('pointermove', function (e) {
      if (!down) return;
      var dx = e.clientX - startX;
      if (Math.abs(dx) > 4 && !rail.classList.contains('is-dragging')) rail.classList.add('is-dragging');
      moved = Math.abs(dx);
      if (pinned()) { window.scrollTo(0, startLeft - dx); } else { rail.scrollLeft = startLeft - dx; }
    });
    var end = function () {
      if (!down) return;
      down = false;
      if (rail.classList.contains('is-dragging')) {
        rail.classList.remove('is-dragging');
        if (!pinned()) {
          /* settle on the nearest tile */
          var s = stepSize();
          rail.scrollTo({ left: Math.round(rail.scrollLeft / s) * s, behavior: reduced.matches ? 'auto' : 'smooth' });
        }
      }
    };
    window.addEventListener('pointerup', end);
    window.addEventListener('pointercancel', end);
    /* a drag should not open the tile underneath */
    rail.addEventListener('click', function (e) { if (moved > 4) { e.preventDefault(); moved = 0; } }, true);
  });

  /* ---------- Journal hover preview ---------- */
  var preview = document.querySelector('.journal-preview');
  if (preview) {
    var imgs = preview.querySelectorAll('img');
    var rows = document.querySelectorAll('.journal-wrap .journal-row');
    var activate = function (i) {
      imgs.forEach(function (im, k) { im.classList.toggle('is-active', k === i); });
      rows.forEach(function (r, k) { r.classList.toggle('is-active', k === i); });
    };
    rows.forEach(function (r) {
      var i = +r.getAttribute('data-preview');
      r.addEventListener('mouseenter', function () { activate(i); });
      r.addEventListener('focus', function () { activate(i); });
    });
    activate(0);
  }

  /* ---------- Background video: pause control, respects reduced motion ---------- */
  document.querySelectorAll('[data-bg-video]').forEach(function (v) {
    var btn = v.parentElement.querySelector('[data-video-toggle]');
    var setLabel = function () {
      if (!btn) return;
      btn.textContent = v.paused ? 'Play video' : 'Pause video';
      btn.setAttribute('aria-pressed', v.paused ? 'true' : 'false');
    };
    if (reduced.matches) { v.removeAttribute('autoplay'); v.pause(); }
    if (btn) btn.addEventListener('click', function () { if (v.paused) { v.play(); } else { v.pause(); } });
    v.addEventListener('play', setLabel);
    v.addEventListener('pause', setLabel);
    setLabel();
  });
  /* ---------- Hero photo: gentle parallax ---------- */
  var heroImg = document.querySelector('[data-parallax]');
  if (heroImg && !reduced.matches) {
    var heroTick = false;
    window.addEventListener('scroll', function () {
      if (heroTick) return;
      heroTick = true;
      window.requestAnimationFrame(function () {
        var y = Math.min(window.scrollY, window.innerHeight);
        heroImg.style.translate = '0 ' + Math.min(y * 0.12, 48).toFixed(1) + 'px';
        heroTick = false;
      });
    }, { passive: true });
  }

  /* ---------- Scroll-scrubbed video ---------- */
  document.querySelectorAll('[data-scrub]').forEach(function (sec) {
    if (reduced.matches || !('IntersectionObserver' in window)) return; /* static poster and list */
    var video = sec.querySelector('.scrub-video');
    var caps = Array.prototype.slice.call(sec.querySelectorAll('.scrub-caption'));
    var bar = sec.querySelector('.scrub-bar');
    var current = 0, running = false, visible = false, loaded = false;
    sec.classList.add('is-scrub');

    var progress = function () {
      var r = sec.getBoundingClientRect();
      var total = r.height - window.innerHeight;
      return total > 0 ? Math.min(1, Math.max(0, -r.top / total)) : 0;
    };
    var fade = 0.06;
    var setCaptions = function (p) {
      caps.forEach(function (c) {
        var from = +c.getAttribute('data-from'), to = +c.getAttribute('data-to');
        var o = Math.min(1, Math.max(0, (p - from) / fade)) * Math.min(1, Math.max(0, (to - p) / fade));
        c.style.setProperty('--o', o.toFixed(3));
        c.setAttribute('aria-hidden', o < 0.05 ? 'true' : 'false');
      });
      if (bar) bar.style.setProperty('--p', p.toFixed(3));
    };
    var frame = function () {
      if (!visible) { running = false; return; }
      var p = progress();
      setCaptions(p);
      if (video.duration) {
        var target = p * (video.duration - 0.05);
        current += (target - current) * 0.12;          /* ease toward the target */
        if (!video.seeking && Math.abs(video.currentTime - current) > 0.01) {
          video.currentTime = current;                  /* skip while still seeking */
        }
      }
      window.requestAnimationFrame(frame);
    };
    var start = function () { if (!running) { running = true; window.requestAnimationFrame(frame); } };
    new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        visible = e.isIntersecting;
        if (visible && !loaded) {                       /* load only when near the viewport */
          loaded = true;
          video.src = video.getAttribute('data-src');
          video.load();
        }
        if (visible) start();
      });
    }, { rootMargin: '100% 0px' }).observe(sec);
    setCaptions(progress());
  });

  /* ---------- Scroll-triggered reveals ---------- */
  var revealEls = document.querySelectorAll('.on-scroll, .wipe, .rise-in');
  if (revealEls.length && 'IntersectionObserver' in window) {
    var ro = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('in-view'); ro.unobserve(e.target); }
      });
    }, { threshold: 0.3 });
    /* a fully clipped element never counts as visible, so .wipe is watched through its parent */
    revealEls.forEach(function (el) {
      if (el.classList.contains('wipe')) {
        var wo = new IntersectionObserver(function (entries) {
          if (entries[0].isIntersecting) { el.classList.add('in-view'); wo.disconnect(); }
        }, { threshold: 0.25 });
        wo.observe(el.parentElement);
      } else { ro.observe(el); }
    });
  } else {
    revealEls.forEach(function (el) { el.classList.add('in-view'); });
  }

  /* ---------- Pinned rail: vertical scroll moves the neighbourhood cards sideways ---------- */
  document.querySelectorAll('[data-pin]').forEach(function (sec) {
    var rail = sec.querySelector('[data-rail]');
    var sticky = sec.querySelector('.streets-sticky');
    if (!rail || !sticky) return;
    var wide = window.matchMedia('(min-width: 56rem) and (pointer: fine)');
    var distance = 0;
    var setup = function () {
      var on = wide.matches && !reduced.matches;
      sec.classList.toggle('is-pinned', on);
      if (!on) { sec.style.height = ''; return; }
      distance = Math.max(0, rail.scrollWidth - rail.clientWidth);
      sec.style.height = (sticky.offsetHeight + distance) + 'px';
      sync();
    };
    var sync = function () {
      if (!sec.classList.contains('is-pinned')) return;
      var p = distance ? Math.min(1, Math.max(0, -sec.getBoundingClientRect().top / distance)) : 0;
      rail.scrollLeft = p * distance;
    };
    var t = false;
    window.addEventListener('scroll', function () {
      if (t) return; t = true;
      window.requestAnimationFrame(function () { sync(); t = false; });
    }, { passive: true });
    window.addEventListener('resize', setup);
    window.addEventListener('load', setup);
    wide.addEventListener('change', setup);
    /* keyboard: tabbing to a card scrolls the page to the matching spot */
    rail.addEventListener('focusin', function (e) {
      if (!sec.classList.contains('is-pinned')) return;
      var tile = e.target.closest('.tile');
      if (!tile) return;
      var left = Math.min(distance, Math.max(0, tile.offsetLeft - rail.offsetLeft));
      window.scrollTo(0, window.scrollY + sec.getBoundingClientRect().top + left);
    });
    setup();
  });
})();
