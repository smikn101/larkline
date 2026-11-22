/* Larkline Estates, Prototype v2: header, curtain footer, counters, archive filters, form helpers */
(function () {
  var root = document.documentElement;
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
})();
