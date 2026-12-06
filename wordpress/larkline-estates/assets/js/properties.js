/**
 * Properties page: filters that update the results in place, the active filter
 * chips, the filter drawer on phones, the grid and map tabs, and the map.
 *
 * The form works without this script (it submits to the Properties page).
 * Settings come from inc/properties.php as window.larklineProperties.
 */
(function () {
  'use strict';
  var form = document.querySelector('[data-filters]');
  var cfg = window.larklineProperties;
  if (!form || !cfg) { return; }

  var root = document.documentElement;
  var results = document.querySelector('[data-results]');
  var section = document.querySelector('.props-results');
  var empty = document.querySelector('[data-empty]');
  var active = document.querySelector('[data-active]');
  var activeN = document.querySelector('[data-active-n]');
  var minIn = form.elements.min, maxIn = form.elements.max;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  form.classList.add('is-live');

  var esc = function (v) {
    return String(v).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; });
  };
  var short = function (n) {
    if (n >= 1e6) { return '$' + (Math.round(n / 1e5) / 10).toString().replace(/\.0$/, '') + 'M'; }
    return '$' + Math.round(n / 1e3) + 'K';
  };
  var priceLabel = function (n, top) { return n >= cfg.max && top ? short(n) + '+' : short(n); };
  var editing = function () { return root.classList.contains('pencil-selection-active'); };

  /* ---------- Reading the form ---------- */
  function values(name) {
    return Array.prototype.slice.call(form.querySelectorAll('[name="' + name + '[]"]:checked')).map(function (i) { return i.value; });
  }
  function radio(name) {
    var r = form.querySelector('[name="' + name + '"]:checked');
    return r ? +r.value : 0;
  }
  function params() {
    var p = new URLSearchParams();
    ['area', 'type', 'status'].forEach(function (k) { var v = values(k); if (v.length) { p.set(k, v.join(',')); } });
    if (+minIn.value > cfg.min) { p.set('min', minIn.value); }
    if (+maxIn.value < cfg.max) { p.set('max', maxIn.value); }
    if (radio('beds')) { p.set('beds', radio('beds')); }
    if (radio('baths')) { p.set('baths', radio('baths')); }
    if (form.elements.agent && form.elements.agent.value) { p.set('agent', form.elements.agent.value); }
    var sort = document.querySelector('[name="sort"]');
    if (sort && sort.value !== 'featured') { p.set('sort', sort.value); }
    if (form.elements.view.value === 'map') { p.set('view', 'map'); }
    return p;
  }

  /* ---------- Price slider ---------- */
  function priceUI() {
    var lo = +minIn.value, hi = +maxIn.value, span = cfg.max - cfg.min || 1;
    form.querySelector('[data-min-out]').textContent = priceLabel(lo);
    form.querySelector('[data-max-out]').textContent = priceLabel(hi, true);
    var fill = form.querySelector('[data-range-fill]');
    fill.style.left = ((lo - cfg.min) / span * 100) + '%';
    fill.style.right = (100 - (hi - cfg.min) / span * 100) + '%';
  }
  [minIn, maxIn].forEach(function (input) {
    input.addEventListener('input', function () {
      var lo = +minIn.value, hi = +maxIn.value;
      if (lo > hi - 50000) {
        if (input === minIn) { minIn.value = hi - 50000; } else { maxIn.value = lo + 50000; }
      }
      priceUI();
    });
  });

  /* ---------- Active filter chips, with Clear all beside them ---------- */
  function chips() {
    var list = [];
    if (+minIn.value > cfg.min || +maxIn.value < cfg.max) {
      list.push({ k: 'price', t: priceLabel(+minIn.value) + ' to ' + priceLabel(+maxIn.value, true) });
    }
    form.querySelectorAll('[name="area[]"]:checked,[name="type[]"]:checked,[name="status[]"]:checked').forEach(function (i) {
      list.push({ k: i.name + '|' + i.value, t: i.getAttribute('data-label') });
    });
    if (radio('beds')) { list.push({ k: 'beds', t: radio('beds') + '+ bedrooms' }); }
    if (radio('baths')) { list.push({ k: 'baths', t: radio('baths') + '+ bathrooms' }); }
    var agent = form.elements.agent;
    if (agent && agent.value) { list.push({ k: 'agent', t: agent.options[agent.selectedIndex].text }); }

    active.hidden = !list.length;
    active.innerHTML = list.map(function (c) {
      return '<button type="button" class="props-chip" data-chip="' + esc(c.k) + '" aria-label="Remove ' + esc(c.t) + '">' + esc(c.t) + '<span aria-hidden="true">&times;</span></button>';
    }).join('') + (list.length ? '<button type="button" class="props-clear" data-clear>Clear all</button>' : '');
    if (activeN) { activeN.hidden = !list.length; activeN.textContent = list.length; }
  }
  function removeChip(k) {
    if (k === 'price') { minIn.value = cfg.min; maxIn.value = cfg.max; priceUI(); }
    else if (k === 'beds' || k === 'baths') { form.querySelector('[name="' + k + '"][value="0"]').checked = true; }
    else if (k === 'agent') { form.elements.agent.value = ''; }
    else {
      var parts = k.split('|');
      var box = form.querySelector('[name="' + parts[0] + '"][value="' + parts[1] + '"]');
      if (box) { box.checked = false; }
    }
  }
  function clearAll() {
    form.querySelectorAll('input[type=checkbox]').forEach(function (i) { i.checked = false; });
    form.querySelectorAll('input[type=radio][value="0"]').forEach(function (i) { i.checked = true; });
    minIn.value = cfg.min; maxIn.value = cfg.max; priceUI();
    if (form.elements.agent) { form.elements.agent.value = ''; }
  }

  /* ---------- Fetching new results ---------- */
  var timer, controller;
  function setCount(n) {
    document.querySelectorAll('[data-props-count]').forEach(function (el) { el.textContent = n; });
    document.querySelectorAll('[data-plural]').forEach(function (el) { el.hidden = n === 1; });
    document.querySelectorAll('[data-singular]').forEach(function (el) { el.hidden = n !== 1; });
  }
  function update(push) {
    chips();
    var p = params();
    if (push !== false) {
      var url = cfg.base + (p.toString() ? '?' + p.toString() : '');
      window.history.replaceState(null, '', url);
    }
    clearTimeout(timer);
    timer = setTimeout(function () {
      if (controller) { controller.abort(); }
      controller = 'AbortController' in window ? new AbortController() : null;
      section.classList.add('is-loading');
      var q = new URLSearchParams(p);
      q.delete('view');
      fetch(cfg.endpoint + (cfg.endpoint.indexOf('?') > -1 ? '&' : '?') + q.toString(), {
        headers: cfg.nonce ? { 'X-WP-Nonce': cfg.nonce } : {},
        credentials: 'same-origin',
        signal: controller ? controller.signal : undefined
      })
        .then(function (r) { if (!r.ok) { throw new Error(r.status); } return r.json(); })
        .then(function (data) {
          results.innerHTML = data.html;
          empty.hidden = data.count > 0;
          setCount(data.count);
          pins = data.pins || [];
          drawPins();
          section.classList.remove('is-loading');
        })
        .catch(function (e) {
          if (e.name === 'AbortError') { return; }
          section.classList.remove('is-loading');
          form.submit();
        });
    }, 200);
  }

  form.addEventListener('change', function (e) {
    if (e.target.name === 'view') { return; }
    update();
  });
  var sortSel = document.querySelector('[name="sort"]');
  if (sortSel && sortSel.form !== form) { sortSel.addEventListener('change', function () { update(); }); }
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    drawer(false);
  });
  document.addEventListener('click', function (e) {
    var clear = e.target.closest('[data-clear]');
    if (clear) { e.preventDefault(); clearAll(); update(); return; }
    var chip = e.target.closest('[data-chip]');
    if (chip) { removeChip(chip.getAttribute('data-chip')); update(); }
  });

  /* Show all neighbourhoods */
  var more = form.querySelector('[data-more]');
  if (more) {
    more.addEventListener('click', function () {
      var open = more.getAttribute('aria-expanded') !== 'true';
      form.querySelectorAll('[data-extra]').forEach(function (li) { li.hidden = !open; });
      more.setAttribute('aria-expanded', open);
      more.querySelector('[data-more-show]').hidden = open;
      more.querySelector('[data-more-hide]').hidden = !open;
    });
  }

  /* ---------- Filter drawer on phones and tablets ---------- */
  var openBtn = document.querySelector('[data-open-filters]');
  var scrim = document.querySelector('[data-scrim]');
  function drawer(open) {
    if (!form.classList.contains('is-open') && !open) { return; }
    form.classList.toggle('is-open', open);
    scrim.hidden = !open;
    root.classList.toggle('props-locked', open);
    if (openBtn) { openBtn.setAttribute('aria-expanded', open); }
    if (open) { form.querySelector('[data-close-filters]').focus(); } else if (openBtn) { openBtn.focus(); }
  }
  if (openBtn) { openBtn.addEventListener('click', function () { drawer(true); }); }
  scrim.addEventListener('click', function () { drawer(false); });
  form.querySelector('[data-close-filters]').addEventListener('click', function () { drawer(false); });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') { return; }
    if (form.classList.contains('is-open')) { drawer(false); }
    closePop();
  });
  window.matchMedia('(min-width: 60.0625rem)').addEventListener('change', function (m) { if (m.matches) { drawer(false); } });

  /* ---------- Grid and map tabs ---------- */
  var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-view]'));
  function setView(v, focus) {
    form.elements.view.value = v;
    tabs.forEach(function (t) {
      var on = t.getAttribute('data-view') === v;
      t.setAttribute('aria-selected', on);
      t.tabIndex = on ? 0 : -1;
      document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
      if (on && focus) { t.focus(); }
    });
    if (v === 'map') { home(); }
    var p = params();
    window.history.replaceState(null, '', cfg.base + (p.toString() ? '?' + p.toString() : ''));
  }
  tabs.forEach(function (t) {
    t.tabIndex = t.getAttribute('aria-selected') === 'true' ? 0 : -1;
    t.addEventListener('click', function () { setView(t.getAttribute('data-view')); });
    t.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
        e.preventDefault();
        setView(form.elements.view.value === 'grid' ? 'map' : 'grid', true);
      }
    });
  });

  /* ---------- The map: an illustrated Vancouver in the brand colours ----------
     The box runs from longitude -123.185 to -123.055 and latitude 49.225 to 49.300. */
  var stage = document.querySelector('[data-stage]');
  var world = document.querySelector('[data-world]');
  var svg = document.querySelector('[data-map]');
  var pinLayer = document.querySelector('[data-pins]');
  var pop = document.querySelector('[data-pop]');
  var pinsJson = document.querySelector('[data-pins-json]');
  var pins = pinsJson ? JSON.parse(pinsJson.textContent || '[]') : [];
  var W = 1000, H = 884;
  var X = function (g) { return (g + 123.185) / 0.13 * W; };
  var Y = function (t) { return (49.300 - t) / 0.075 * H; };
  var path = function (pts, close) {
    return pts.map(function (p, i) { return (i ? 'L' : 'M') + X(p[0]).toFixed(1) + ' ' + Y(p[1]).toFixed(1); }).join('') + (close ? 'Z' : '');
  };
  var bay = [[-123.185, 49.300], [-123.157, 49.300], [-123.152, 49.296], [-123.146, 49.291], [-123.141, 49.2855], [-123.136, 49.2805], [-123.131, 49.2765], [-123.120, 49.2738], [-123.108, 49.2733], [-123.100, 49.2728], [-123.100, 49.2708], [-123.112, 49.2700], [-123.127, 49.2707], [-123.137, 49.2718], [-123.147, 49.2738], [-123.156, 49.2748], [-123.170, 49.2732], [-123.185, 49.2722]];
  var inlet = [[-123.129, 49.300], [-123.129, 49.2965], [-123.125, 49.2925], [-123.116, 49.2903], [-123.105, 49.2880], [-123.090, 49.2873], [-123.075, 49.2878], [-123.055, 49.2882], [-123.055, 49.300]];
  var park = [[-123.157, 49.300], [-123.129, 49.300], [-123.129, 49.2965], [-123.134, 49.2938], [-123.144, 49.2934], [-123.152, 49.296]];
  var parks = [
    [[-123.1155, 49.2455], [-123.1050, 49.2455], [-123.1050, 49.2380], [-123.1155, 49.2380]],
    [[-123.150, 49.2385], [-123.140, 49.2385], [-123.140, 49.2330], [-123.150, 49.2330]],
    [[-123.0785, 49.2750], [-123.0735, 49.2750], [-123.0735, 49.2715], [-123.0785, 49.2715]]
  ];
  var roads = [
    { n: 'Granville St', p: [[-123.1395, 49.225], [-123.1395, 49.2718]], l: [-123.1388, 49.250], r: -90 },
    { n: 'Main St', p: [[-123.1005, 49.225], [-123.1005, 49.2708]], l: [-123.0998, 49.236], r: -90 },
    { n: 'Commercial Dr', p: [[-123.0695, 49.225], [-123.0695, 49.2875]], l: [-123.0688, 49.247], r: -90 },
    { n: 'Broadway', p: [[-123.185, 49.2632], [-123.055, 49.2622]], l: [-123.178, 49.2640], r: 0 },
    { n: 'W 41st Ave', p: [[-123.185, 49.2338], [-123.100, 49.2338]], l: [-123.178, 49.2346], r: 0 },
    { n: 'Kingsway', p: [[-123.1005, 49.2625], [-123.055, 49.2395]], l: [-123.080, 49.2532], r: 27 },
    { n: 'Hastings St', p: [[-123.112, 49.2848], [-123.055, 49.2810]], l: [-123.068, 49.2822], r: -3 },
    { n: 'Georgia St', p: [[-123.141, 49.2935], [-123.104, 49.2790]], l: [-123.131, 49.2902], r: 28 }
  ];
  var areas = [['West End', -123.1370, 49.2844], ['Coal Harbour', -123.1195, 49.2862], ['Downtown', -123.1185, 49.2794], ['Gastown', -123.1070, 49.2822], ['Strathcona', -123.0880, 49.2764], ['Yaletown', -123.1228, 49.2747], ['Kitsilano', -123.1620, 49.2684], ['Fairview', -123.1270, 49.2622], ['Mount Pleasant', -123.1005, 49.2637], ['Olympic Village', -123.1105, 49.2670], ['The Drive', -123.0695, 49.2622], ['Kerrisdale', -123.1555, 49.2322]];
  if (svg) {
    svg.innerHTML =
      '<defs><pattern id="props-grid" width="34" height="34" patternUnits="userSpaceOnUse"><path d="M34 0H0V34" fill="none" stroke="#e2d8cb" stroke-width="1"/></pattern></defs>' +
      '<rect width="' + W + '" height="' + H + '" class="m-land"/><rect width="' + W + '" height="' + H + '" fill="url(#props-grid)"/>' +
      '<path class="m-water" d="' + path(bay, true) + '"/><path class="m-water" d="' + path(inlet, true) + '"/>' +
      '<path class="m-park" d="' + path(park, true) + '"/>' + parks.map(function (p) { return '<path class="m-park" d="' + path(p, true) + '"/>'; }).join('') +
      '<ellipse class="m-water" cx="' + X(-123.1405) + '" cy="' + Y(49.2945) + '" rx="16" ry="8"/>' +
      roads.map(function (r) { return '<path class="m-road" d="' + path(r.p) + '"/>'; }).join('') +
      roads.map(function (r) { return '<text class="m-road-name" transform="translate(' + X(r.l[0]).toFixed(1) + ' ' + Y(r.l[1]).toFixed(1) + ') rotate(' + r.r + ')">' + r.n + '</text>'; }).join('') +
      areas.map(function (a) { return '<text class="m-area" x="' + X(a[1]).toFixed(1) + '" y="' + Y(a[2]).toFixed(1) + '" text-anchor="middle">' + a[0] + '</text>'; }).join('') +
      '<text class="m-park-name" x="' + X(-123.1415) + '" y="' + Y(49.2968) + '" text-anchor="middle">Stanley Park</text>' +
      '<text class="m-water-name" x="' + X(-123.172) + '" y="' + Y(49.2845) + '" text-anchor="middle">English Bay</text>' +
      '<text class="m-water-name" x="' + X(-123.090) + '" y="' + Y(49.2950) + '" text-anchor="middle">Burrard Inlet</text>' +
      '<text class="m-water-name m-small" x="' + X(-123.1195) + '" y="' + Y(49.2712) + '" text-anchor="middle">False Creek</text>';
  }

  var view = { k: 1, x: 0, y: 0 }, openPin = null;
  function size() {
    var w = stage.clientWidth, h = stage.clientHeight, ww = Math.max(w, h * W / H);
    return { w: w, h: h, ww: ww, wh: ww * H / W };
  }
  function place() {
    var z = size();
    world.style.width = z.ww + 'px';
    world.style.height = z.wh + 'px';
    world.style.transform = 'translate(' + view.x + 'px,' + view.y + 'px) scale(' + view.k + ')';
    world.style.setProperty('--inv', 1 / view.k);
    if (openPin) { posPop(); }
  }
  function clamp() {
    var z = size();
    view.x = Math.min(0, Math.max(z.w - z.ww * view.k, view.x));
    view.y = Math.min(0, Math.max(z.h - z.wh * view.k, view.y));
  }
  function home() {
    if (!stage) { return; }
    var z = size();
    view.k = 1; view.x = (z.w - z.ww) * 0.55; view.y = 0;
    clamp(); place();
  }
  function zoomAt(k, cx, cy) {
    var z = size();
    cx = cx === undefined ? z.w / 2 : cx;
    cy = cy === undefined ? z.h / 2 : cy;
    k = Math.max(1, Math.min(4, k));
    view.x = cx - (cx - view.x) * k / view.k;
    view.y = cy - (cy - view.y) * k / view.k;
    view.k = k;
    clamp(); place();
  }
  function drawPins() {
    if (!pinLayer) { return; }
    closePop();
    pinLayer.innerHTML = pins.map(function (p, i) {
      return '<button type="button" class="props-pin' + (p.status !== 'For sale' ? ' is-muted' : '') + '" data-pin="' + i + '" aria-expanded="false" aria-label="' + esc(p.title + ', ' + p.label) + '" style="left:' + (X(p.lng) / W * 100).toFixed(2) + '%;top:' + (Y(p.lat) / H * 100).toFixed(2) + '%">' +
        '<span class="props-dot ' + esc(p.hood) + '" aria-hidden="true"></span>' + (p.status === 'Sold' ? 'Sold' : short(p.price)) + '</button>';
    }).join('');
  }
  function popCard(p) {
    return '<button type="button" class="props-pop-x" aria-label="Close">&times;</button>' +
      '<a class="props-pop-card" href="' + esc(p.url) + '">' +
      '<span class="props-pop-photo">' + (p.img ? '<img src="' + esc(p.img) + '" alt="">' : '') + '<span class="status-badge"><span class="' + esc(p.badge) + '">' + esc(p.status) + '</span></span></span>' +
      '<span class="props-pop-body"><span class="pcl-title-6 pcl-heading-on-light props-pop-name">' + esc(p.title) + '</span>' +
      '<span class="pcl-body-s pcl-detail-on-light props-pop-street"><span class="props-dot ' + esc(p.hood) + '" aria-hidden="true"></span>' + esc(p.cross) + '</span>' +
      '<span class="pcl-body-l pcl-heading-on-light pcl-use-heading-font tabular">' + esc(p.label) + '</span></span></a>';
  }
  function posPop() {
    var s = stage.getBoundingClientRect(), r = openPin.getBoundingClientRect();
    if (window.matchMedia('(max-width: 36rem)').matches) { pop.style.left = ''; pop.style.top = ''; return; }
    var pw = pop.offsetWidth, ph = pop.offsetHeight;
    var left = r.left - s.left + r.width / 2 - pw / 2, top = r.top - s.top - ph - 12;
    if (top < 8) { top = r.bottom - s.top + 12; }
    pop.style.left = Math.max(8, Math.min(s.width - pw - 8, left)) + 'px';
    pop.style.top = Math.max(8, Math.min(s.height - ph - 8, top)) + 'px';
  }
  function closePop() {
    if (openPin) { openPin.setAttribute('aria-expanded', 'false'); }
    openPin = null;
    if (pop) { pop.hidden = true; }
  }

  if (stage) {
    stage.querySelectorAll('[data-zoom]').forEach(function (b) {
      b.addEventListener('click', function () {
        var z = b.getAttribute('data-zoom');
        if (z === 'all') { home(); } else { zoomAt(z === 'in' ? view.k * 1.5 : view.k / 1.5); }
      });
    });
    stage.addEventListener('wheel', function (e) {
      if (!e.ctrlKey && !e.metaKey) { return; }
      e.preventDefault();
      var s = stage.getBoundingClientRect();
      zoomAt(view.k * (e.deltaY < 0 ? 1.2 : 1 / 1.2), e.clientX - s.left, e.clientY - s.top);
    }, { passive: false });
    var drag = null;
    stage.addEventListener('pointerdown', function (e) {
      if (e.target.closest('.props-pin,.props-pop,.props-zoom') || editing()) { return; }
      drag = { x: e.clientX, y: e.clientY, vx: view.x, vy: view.y, moved: false };
      stage.setPointerCapture(e.pointerId);
      stage.classList.add('is-dragging');
    });
    stage.addEventListener('pointermove', function (e) {
      if (!drag) { return; }
      var dx = e.clientX - drag.x, dy = e.clientY - drag.y;
      if (Math.abs(dx) + Math.abs(dy) > 4) { drag.moved = true; }
      view.x = drag.vx + dx; view.y = drag.vy + dy;
      clamp(); place();
    });
    var endDrag = function (e) {
      if (drag && !drag.moved && !e.target.closest('.props-pin,.props-pop,.props-zoom')) { closePop(); }
      drag = null;
      stage.classList.remove('is-dragging');
    };
    stage.addEventListener('pointerup', endDrag);
    stage.addEventListener('pointercancel', endDrag);
    pinLayer.addEventListener('click', function (e) {
      var b = e.target.closest('.props-pin');
      if (!b) { return; }
      if (openPin === b) { closePop(); return; }
      closePop();
      openPin = b;
      b.setAttribute('aria-expanded', 'true');
      pop.innerHTML = popCard(pins[+b.getAttribute('data-pin')]);
      pop.hidden = false;
      posPop();
      pop.querySelector('.props-pop-x').addEventListener('click', function () { var was = openPin; closePop(); if (was) { was.focus(); } });
    });
    if ('ResizeObserver' in window) {
      new ResizeObserver(function () { if (stage.clientWidth) { clamp(); place(); } }).observe(stage);
    }
  }

  /* ---------- Start ---------- */
  priceUI();
  chips();
  drawPins();
  if (form.elements.view.value === 'map') { home(); }
  if (reduce) { section.classList.add('no-motion'); }
})();
