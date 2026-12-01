/* Larkline Estates theme: header, footer reveal, reveals, counters, rail, journal preview,
   scroll video, homes filters, valuation helper and the brand guide copy button. */
(function () {
  var root = document.documentElement;
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  /* While a Pencilino editor is editing, texts are wrapped in .pencil-field: never rewrite them then. */
  var isEditing = function (el) { return !!(el && el.querySelector('.pencil-field, [data-pencil-field]')); };

  /* ---------- Words that rise in ---------- */
  document.querySelectorAll('.reveal-words').forEach(function (el) {
    if (reduced.matches || isEditing(el)) { el.classList.add('is-split'); return; }
    var words = el.textContent.trim().split(/\s+/);
    el.textContent = '';
    words.forEach(function (word, i) {
      var outer = document.createElement('span');
      var inner = document.createElement('span');
      outer.className = 'w';
      inner.style.setProperty('--i', i);
      inner.textContent = word;
      outer.appendChild(inner);
      el.appendChild(outer);
      if (i < words.length - 1) { el.appendChild(document.createTextNode(' ')); }
    });
    el.classList.add('is-split');
  });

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
    if (menu) {
      menu.addEventListener('change', show);
      header.querySelectorAll('.nav a').forEach(function (a) {
        a.addEventListener('click', function () { menu.checked = false; });
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && menu.checked) { menu.checked = false; menu.focus(); }
      });
    }
    updateHeader();
  }

  /* ---------- Footer reveal ---------- */
  var footer = document.querySelector('.site-footer');
  var curtain = document.querySelector('.curtain');
  if (footer && curtain) {
    var footerH = 0;
    var isStatic = false;
    var setReveal = function () {
      if (isStatic || reduced.matches) { footer.style.setProperty('--reveal', 1); return; }
      var uncovered = window.innerHeight - curtain.getBoundingClientRect().bottom;
      footer.style.setProperty('--reveal', Math.min(1, Math.max(0, uncovered / footerH)).toFixed(3));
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
    if (document.fonts) { document.fonts.ready.then(measure); }
    if ('ResizeObserver' in window) { new ResizeObserver(measure).observe(footer); }
    measure();
    /* A focused footer link is never left behind the content. */
    footer.addEventListener('focusin', function () {
      if (isStatic) { return; }
      window.scrollTo({ top: document.documentElement.scrollHeight, behavior: reduced.matches ? 'auto' : 'smooth' });
    });
  }

  /* ---------- Count-up numbers ---------- */
  var counters = Array.prototype.filter.call(document.querySelectorAll('[data-count]'), function (el) {
    return !isEditing(el) && /^\d+$/.test(el.textContent.trim());
  });
  if (counters.length && 'IntersectionObserver' in window && !reduced.matches) {
    var run = function (el) {
      var end = parseInt(el.getAttribute('data-end'), 10);
      var start = performance.now();
      var step = function (now) {
        var t = Math.min(1, (now - start) / 1400);
        el.textContent = Math.round(end * (1 - Math.pow(1 - t, 3)));
        if (t < 1) { requestAnimationFrame(step); }
      };
      requestAnimationFrame(step);
    };
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { run(e.target); io.unobserve(e.target); }
      });
    }, { threshold: 0.6 });
    counters.forEach(function (el) {
      el.setAttribute('data-end', el.textContent.trim());
      el.textContent = '0';
      io.observe(el);
    });
  }

  /* ---------- Scroll-triggered reveals ---------- */
  var revealEls = document.querySelectorAll('.on-scroll, .wipe, .rise-in');
  if (revealEls.length && 'IntersectionObserver' in window) {
    var ro = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('in-view'); ro.unobserve(e.target); }
      });
    }, { threshold: 0.3 });
    revealEls.forEach(function (el) {
      if (el.classList.contains('wipe')) {
        /* A fully clipped element never counts as visible, so it is watched through its parent. */
        var wo = new IntersectionObserver(function (entries) {
          if (entries[0].isIntersecting) { el.classList.add('in-view'); wo.disconnect(); }
        }, { threshold: 0.25 });
        wo.observe(el.parentElement);
      } else { ro.observe(el); }
    });
  } else {
    revealEls.forEach(function (el) { el.classList.add('in-view'); });
  }

  /* ---------- Hero photo: gentle parallax ---------- */
  var heroImg = document.querySelector('.hero-photo img');
  if (heroImg && !reduced.matches) {
    var heroTick = false;
    window.addEventListener('scroll', function () {
      if (heroTick) { return; }
      heroTick = true;
      window.requestAnimationFrame(function () {
        var y = Math.min(window.scrollY, window.innerHeight);
        heroImg.style.translate = '0 ' + Math.min(y * 0.12, 48).toFixed(1) + 'px';
        heroTick = false;
      });
    }, { passive: true });
  }

  /* ---------- Neighbourhood rail: arrows and mouse drag ---------- */
  document.querySelectorAll('[data-rail]').forEach(function (rail) {
    var section = rail.closest('section');
    var prev = section && section.querySelector('[data-rail-prev]');
    var next = section && section.querySelector('[data-rail-next]');
    var pinned = function () { return section && section.classList.contains('is-pinned'); };
    var stepSize = function () {
      var tile = rail.firstElementChild;
      return tile ? tile.getBoundingClientRect().width + parseFloat(getComputedStyle(rail).columnGap || 16) : 300;
    };
    var updateArrows = function () {
      var max = rail.scrollWidth - rail.clientWidth - 2;
      if (prev) { prev.disabled = rail.scrollLeft <= 2; }
      if (next) { next.disabled = rail.scrollLeft >= max; }
    };
    var go = function (dir) {
      var opts = { behavior: reduced.matches ? 'auto' : 'smooth' };
      if (pinned()) { opts.top = dir * stepSize(); window.scrollBy(opts); }
      else { opts.left = dir * stepSize(); rail.scrollBy(opts); }
    };
    if (prev) { prev.addEventListener('click', function () { go(-1); }); }
    if (next) { next.addEventListener('click', function () { go(1); }); }
    rail.addEventListener('scroll', function () { window.requestAnimationFrame(updateArrows); }, { passive: true });
    window.addEventListener('resize', updateArrows);
    updateArrows();

    var down = false, startX = 0, startPos = 0, moved = 0;
    rail.addEventListener('pointerdown', function (e) {
      if (e.pointerType !== 'mouse' || e.button !== 0 || isEditing(document.body)) { return; }
      down = true; moved = 0; startX = e.clientX; startPos = pinned() ? window.scrollY : rail.scrollLeft;
    });
    window.addEventListener('pointermove', function (e) {
      if (!down) { return; }
      var dx = e.clientX - startX;
      if (Math.abs(dx) > 4) { rail.classList.add('is-dragging'); }
      moved = Math.abs(dx);
      if (pinned()) { window.scrollTo(0, startPos - dx); } else { rail.scrollLeft = startPos - dx; }
    });
    var end = function () {
      if (!down) { return; }
      down = false;
      if (rail.classList.contains('is-dragging')) {
        rail.classList.remove('is-dragging');
        if (!pinned()) {
          var s = stepSize();
          rail.scrollTo({ left: Math.round(rail.scrollLeft / s) * s, behavior: reduced.matches ? 'auto' : 'smooth' });
        }
      }
    };
    window.addEventListener('pointerup', end);
    window.addEventListener('pointercancel', end);
    rail.addEventListener('click', function (e) { if (moved > 4) { e.preventDefault(); moved = 0; } }, true);
  });

  /* ---------- Pinned rail: the wheel moves the cards sideways, then the page carries on ---------- */
  document.querySelectorAll('[data-pin]').forEach(function (sec) {
    var rail = sec.querySelector('[data-rail]');
    var sticky = sec.querySelector('.streets-sticky');
    if (!rail || !sticky) { return; }
    var wide = window.matchMedia('(min-width: 56rem) and (pointer: fine)');
    var distance = 0;
    var sync = function () {
      if (!sec.classList.contains('is-pinned')) { return; }
      var p = distance ? Math.min(1, Math.max(0, -sec.getBoundingClientRect().top / distance)) : 0;
      rail.scrollLeft = p * distance;
    };
    var setup = function () {
      var on = wide.matches && !reduced.matches && !isEditing(sec);
      sec.classList.toggle('is-pinned', on);
      if (!on) { sec.style.height = ''; return; }
      distance = Math.max(0, rail.scrollWidth - rail.clientWidth);
      sec.style.height = (sticky.offsetHeight + distance) + 'px';
      sync();
    };
    var t = false;
    window.addEventListener('scroll', function () {
      if (t) { return; }
      t = true;
      window.requestAnimationFrame(function () { sync(); t = false; });
    }, { passive: true });
    window.addEventListener('resize', setup);
    window.addEventListener('load', setup);
    wide.addEventListener('change', setup);
    rail.addEventListener('focusin', function (e) {
      if (!sec.classList.contains('is-pinned')) { return; }
      var tile = e.target.closest('.tile');
      if (!tile) { return; }
      var left = Math.min(distance, Math.max(0, tile.offsetLeft - rail.offsetLeft));
      window.scrollTo(0, window.scrollY + sec.getBoundingClientRect().top + left);
    });
    setup();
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

  /* ---------- Scroll-scrubbed video ---------- */
  document.querySelectorAll('[data-scrub]').forEach(function (sec) {
    var video = sec.querySelector('.scrub-video');
    if (!video || reduced.matches || !('IntersectionObserver' in window) || isEditing(sec)) { return; }
    var caps = Array.prototype.slice.call(sec.querySelectorAll('.scrub-caption'));
    var bar = sec.querySelector('.scrub-bar');
    var current = 0, running = false, visible = false, loaded = false;
    sec.classList.add('is-scrub');
    var progress = function () {
      var r = sec.getBoundingClientRect();
      var total = r.height - window.innerHeight;
      return total > 0 ? Math.min(1, Math.max(0, -r.top / total)) : 0;
    };
    var setCaptions = function (p) {
      caps.forEach(function (c) {
        var from = +c.getAttribute('data-from'), to = +c.getAttribute('data-to');
        var o = Math.min(1, Math.max(0, (p - from) / 0.06)) * Math.min(1, Math.max(0, (to - p) / 0.06));
        c.style.setProperty('--o', o.toFixed(3));
        c.setAttribute('aria-hidden', o < 0.05 ? 'true' : 'false');
      });
      if (bar) { bar.style.setProperty('--p', p.toFixed(3)); }
    };
    var frame = function () {
      if (!visible) { running = false; return; }
      var p = progress();
      setCaptions(p);
      if (video.duration) {
        current += (p * (video.duration - 0.05) - current) * 0.12;
        if (!video.seeking && Math.abs(video.currentTime - current) > 0.01) { video.currentTime = current; }
      }
      window.requestAnimationFrame(frame);
    };
    new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        visible = e.isIntersecting;
        if (visible && !loaded) {
          loaded = true;
          video.src = video.getAttribute('data-src');
          video.load();
        }
        if (visible && !running) { running = true; window.requestAnimationFrame(frame); }
      });
    }, { rootMargin: '100% 0px' }).observe(sec);
    setCaptions(progress());
  });

  /* ---------- Valuation: show which agent gets the request ---------- */
  var valuation = document.getElementById('valuation');
  if (valuation) {
    var matches = valuation.querySelectorAll('.agent-match [data-hoods]');
    var slug = function (s) { return s.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); };
    var showMatch = function (value) {
      var s = slug(value || '');
      var found = false;
      matches.forEach(function (m) {
        var hoods = m.getAttribute('data-hoods');
        var on = hoods ? hoods.split(',').indexOf(s) > -1 : false;
        if (on) { found = true; }
        m.hidden = !on;
      });
      if (!found && s) {
        matches.forEach(function (m) { if (!m.getAttribute('data-hoods')) { m.hidden = false; } });
      }
    };
    valuation.addEventListener('change', function (e) {
      if (e.target && e.target.name === 'neighbourhood') { showMatch(e.target.value); }
    });
    var select = valuation.querySelector('select[name="neighbourhood"]');
    if (select && select.value) { showMatch(select.value); }
  }

  /* ---------- Homes filters ---------- */
  var grid = document.querySelector('[data-archive]');
  if (grid) {
    var cards = Array.prototype.slice.call(grid.children);
    var state = { hood: 'all', type: 'all', agent: 'all', status: 'all' };
    var params = new URLSearchParams(window.location.search);
    if (params.get('n')) { state.hood = params.get('n'); }
    if (params.get('agent')) { state.agent = params.get('agent'); }
    var countNum = document.querySelector('[data-count-num]');
    var plural = document.querySelector('[data-plural]');
    var singular = document.querySelector('[data-singular]');
    var empty = document.querySelector('[data-empty]');
    var apply = function () {
      var shown = 0;
      cards.forEach(function (c) {
        var ok = ['hood', 'type', 'agent', 'status'].every(function (k) {
          return state[k] === 'all' || c.getAttribute('data-' + k) === state[k];
        });
        c.hidden = !ok;
        if (ok) { shown++; }
      });
      if (countNum) { countNum.textContent = shown; }
      if (plural && singular) { plural.hidden = shown === 1; singular.hidden = shown !== 1; }
      if (empty) { empty.hidden = shown !== 0; }
    };
    document.querySelectorAll('[data-filter]').forEach(function (el) {
      var key = el.getAttribute('data-filter');
      if (el.tagName === 'SELECT') {
        el.value = state[key];
        if (el.value !== state[key]) { state[key] = 'all'; el.value = 'all'; }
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
        cards.slice().sort(function (a, b) {
          var pa = +a.getAttribute('data-price'), pb = +b.getAttribute('data-price');
          if (v === 'high') { return pb - pa; }
          if (v === 'low') { return pa - pb; }
          return +a.getAttribute('data-order') - +b.getAttribute('data-order');
        }).forEach(function (c) { grid.appendChild(c); });
      });
    }
    var reset = document.querySelector('[data-reset]');
    if (reset) { reset.addEventListener('click', function () { window.location.href = window.location.pathname; }); }
    apply();
  }

  /* ---------- Brand guide: copy the clean-up prompt ---------- */
  var copyBtn = document.querySelector('[data-copy-prompt]');
  var prompt = document.querySelector('[data-prompt]');
  if (copyBtn && prompt) {
    copyBtn.addEventListener('click', function () {
      var done = function () { var c = document.querySelector('[data-copied]'); if (c) { c.hidden = false; } };
      if (navigator.clipboard) { navigator.clipboard.writeText(prompt.value).then(done); }
      else { prompt.select(); document.execCommand('copy'); done(); }
    });
  }
})();
