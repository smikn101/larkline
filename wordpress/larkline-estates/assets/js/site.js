/* Larkline Estates theme: header, footer reveal, reveals, counters, rail, journal preview,
   scroll video, homes filters, valuation helper and the brand guide copy button. */
(function () {
  var root = document.documentElement;
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  /* Pencilino puts the class pencil-selection-active on <html> while someone is editing the page.
     Visitors and logged-in editors who are only looking get every movement; while editing, the
     texts are left plain and the scroll effects stand still so every field can be clicked. */
  var isEditing = function () { return root.classList.contains('pencil-selection-active'); };
  var editWatchers = [];
  var onEditChange = function (fn) { editWatchers.push(fn); };
  if ('MutationObserver' in window) {
    var wasEditing = isEditing();
    new MutationObserver(function () {
      var now = isEditing();
      if (now === wasEditing) { return; }
      wasEditing = now;
      editWatchers.forEach(function (fn) { fn(now); });
    }).observe(root, { attributes: true, attributeFilter: ['class'] });
  }

  /* ---------- Display headings: one word in italics ----------
     The word comes from its own field next to the heading (data-accent), so editors choose it. */
  var wrapAccent = function (group) {
    var src = group.querySelector('[data-accent]');
    var heading = group.querySelector('.display-title');
    var word = src ? src.textContent.trim() : '';
    if (!heading || !word || heading.querySelector('.accent-word')) { return; }
    var walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
    var lower = word.toLowerCase();
    while (walker.nextNode()) {
      var node = walker.currentNode;
      var text = node.nodeValue.toLowerCase();
      var at = text.indexOf(lower);
      while (at > -1) {
        var before = at === 0 ? '' : text.charAt(at - 1);
        var after = text.charAt(at + lower.length);
        if (!/[a-z0-9À-ɏ]/.test(before) && !/[a-z0-9À-ɏ]/.test(after)) {
          var middle = node.splitText(at);
          middle.splitText(word.length);
          var em = document.createElement('em');
          em.className = 'accent-word';
          middle.parentNode.replaceChild(em, middle);
          em.appendChild(middle);
          return;
        }
        at = text.indexOf(lower, at + 1);
      }
    }
  };
  var unwrapAccents = function () {
    document.querySelectorAll('em.accent-word').forEach(function (em) {
      var parent = em.parentNode;
      parent.replaceChild(document.createTextNode(em.textContent), em);
      parent.normalize();
    });
  };
  if (!isEditing()) { document.querySelectorAll('[data-accent-group]').forEach(wrapAccent); }

  /* ---------- Words that rise in ---------- */
  /* Only the text is wrapped, word by word, inside the elements that are already there,
     so the editable Pencilino fields stay the same elements. */
  var splitWords = function (el) {
    var walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
    var nodes = [];
    var i = 0;
    while (walker.nextNode()) { nodes.push(walker.currentNode); }
    nodes.forEach(function (node) {
      if (!node.nodeValue.trim()) { return; }
      var frag = document.createDocumentFragment();
      node.nodeValue.split(/(\s+)/).forEach(function (part) {
        if (!part) { return; }
        if (!part.trim()) { frag.appendChild(document.createTextNode(part)); return; }
        var outer = document.createElement('span');
        var inner = document.createElement('span');
        outer.className = 'w';
        inner.style.setProperty('--i', i++);
        inner.textContent = part;
        outer.appendChild(inner);
        frag.appendChild(outer);
      });
      node.parentNode.replaceChild(frag, node);
    });
  };
  var unsplitWords = function (el) {
    el.querySelectorAll('.w').forEach(function (w) { w.parentNode.replaceChild(document.createTextNode(w.textContent), w); });
    el.normalize();
  };
  var wordEls = document.querySelectorAll('.reveal-words');
  wordEls.forEach(function (el) {
    if (!reduced.matches && !isEditing()) { splitWords(el); }
    el.classList.add('is-split');
  });
  onEditChange(function (editing) { if (editing) { wordEls.forEach(unsplitWords); unwrapAccents(); } });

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
  /* Only the digits' own text node changes, so an editable field around the number stays in place. */
  var digitNode = function (el) {
    var walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
    while (walker.nextNode()) { if (/^\s*\d+\s*$/.test(walker.currentNode.nodeValue)) { return walker.currentNode; } }
    return null;
  };
  var counters = [];
  document.querySelectorAll('[data-count]').forEach(function (el) {
    var node = digitNode(el);
    if (node) { counters.push({ el: el, node: node, end: parseInt(node.nodeValue, 10), done: false }); }
  });
  if (counters.length && 'IntersectionObserver' in window && !reduced.matches && !isEditing()) {
    var finish = function (c) { c.done = true; c.node.nodeValue = String(c.end); };
    var run = function (c) {
      var start = performance.now();
      var step = function (now) {
        if (c.done) { return; }
        var t = Math.min(1, (now - start) / 1400);
        c.node.nodeValue = String(Math.round(c.end * (1 - Math.pow(1 - t, 3))));
        if (t < 1) { requestAnimationFrame(step); } else { c.done = true; }
      };
      requestAnimationFrame(step);
    };
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) { return; }
        counters.forEach(function (c) { if (c.el === e.target) { run(c); } });
        io.unobserve(e.target);
      });
    }, { threshold: 0.6 });
    counters.forEach(function (c) { c.node.nodeValue = '0'; io.observe(c.el); });
    onEditChange(function (editing) { if (editing) { io.disconnect(); counters.forEach(finish); } });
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
      if (e.pointerType !== 'mouse' || e.button !== 0 || isEditing()) { return; }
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

  /* ---------- Rows that swipe on phones: a mouse can drag them too ---------- */
  document.querySelectorAll('.team, .gallery').forEach(function (row) {
    var down = false, startX = 0, startLeft = 0, moved = 0;
    row.addEventListener('pointerdown', function (e) {
      if (e.pointerType !== 'mouse' || e.button !== 0 || isEditing() || row.scrollWidth <= row.clientWidth + 2) { return; }
      down = true; moved = 0; startX = e.clientX; startLeft = row.scrollLeft;
    });
    window.addEventListener('pointermove', function (e) {
      if (!down) { return; }
      var dx = e.clientX - startX;
      moved = Math.abs(dx);
      if (moved > 4) { row.classList.add('is-dragging'); e.preventDefault(); }
      row.scrollLeft = startLeft - dx;
    });
    var end = function () {
      if (!down) { return; }
      down = false;
      if (row.classList.contains('is-dragging')) {
        row.classList.remove('is-dragging');
        var item = row.firstElementChild;
        var step = item ? item.getBoundingClientRect().width + parseFloat(getComputedStyle(row).columnGap || 16) : 300;
        row.scrollTo({ left: Math.round(row.scrollLeft / step) * step, behavior: reduced.matches ? 'auto' : 'smooth' });
      }
    };
    window.addEventListener('pointerup', end);
    window.addEventListener('pointercancel', end);
    row.addEventListener('click', function (e) { if (moved > 4) { e.preventDefault(); e.stopPropagation(); moved = 0; } }, true);
    row.addEventListener('dragstart', function (e) { e.preventDefault(); });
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
      var on = wide.matches && !reduced.matches && !isEditing();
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
    onEditChange(function () { setup(); if (!sec.classList.contains('is-pinned')) { rail.scrollLeft = 0; } });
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
    if (!video || reduced.matches || !('IntersectionObserver' in window)) { return; }
    var caps = Array.prototype.slice.call(sec.querySelectorAll('.scrub-caption'));
    var bar = sec.querySelector('.scrub-bar');
    var current = 0, running = false, visible = false, loaded = false;
    /* While editing, the section shows the poster and all captions, so each caption can be clicked. */
    var toggleScrub = function () {
      var on = !isEditing();
      sec.classList.toggle('is-scrub', on);
      if (!on) { caps.forEach(function (c) { c.style.removeProperty('--o'); c.removeAttribute('aria-hidden'); c.classList.remove('is-shown'); }); }
      else { setCaptions(progress()); }
    };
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
        /* Each caption's words rise in when it appears, like the other large headings, and again next time. */
        if (o > 0.35) { c.classList.add('is-shown'); } else if (o < 0.02) { c.classList.remove('is-shown'); }
      });
      if (bar) { bar.style.setProperty('--p', p.toFixed(3)); }
    };
    var frame = function () {
      if (!visible || !sec.classList.contains('is-scrub')) { running = false; return; }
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
    onEditChange(function () {
      toggleScrub();
      if (sec.classList.contains('is-scrub') && visible && !running) { running = true; window.requestAnimationFrame(frame); }
    });
    toggleScrub();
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

  /* ---------- Valuation form in steps ----------
     Fluent Forms (free) prints the form in one piece. Each section break of the form starts a
     step here: a progress bar, "Step 1 of 3", and Next and Back buttons. The words come from the
     page (data-step-words), so they can be edited and translated. Nothing changes in what is sent. */
  document.querySelectorAll('.valuation-card form.frm-fluent-form').forEach(function (form) {
    var breaks = Array.prototype.slice.call(form.querySelectorAll('.ff-el-section-break'));
    var card = form.closest('.valuation-card');
    var words = card && card.querySelector('[data-step-words]');
    if (breaks.length < 2 || !words) { return; }
    var word = function (key) { var el = words.querySelector('[data-step-' + key + ']'); return el ? el.textContent.trim() : ''; };
    var submitWrap = form.querySelector('.ff_submit_btn_wrapper');
    var match = card.querySelector('.agent-match');
    var total = breaks.length;
    var steps = [];

    breaks.forEach(function (br, n) {
      var step = document.createElement('div');
      step.className = 'form-step';
      step.hidden = n > 0;
      var progress = document.createElement('div');
      progress.className = 'form-progress';
      progress.setAttribute('aria-hidden', 'true');
      for (var k = 0; k < total; k++) {
        var bit = document.createElement('span');
        if (k <= n) { bit.className = 'done'; }
        progress.appendChild(bit);
      }
      var title = document.createElement('p');
      title.className = 'form-step-title pcl-sub-title pcl-subtitle-on-light';
      title.tabIndex = -1;
      var sectionTitle = br.querySelector('.ff-el-section-title');
      title.textContent = word('word') + ' ' + (n + 1) + ' ' + word('of') + ' ' + total + (sectionTitle ? ' · ' + sectionTitle.textContent.trim() : '');
      var fields = document.createElement('div');
      fields.className = 'form-step-fields';
      br.parentNode.insertBefore(step, br);
      step.appendChild(progress);
      step.appendChild(title);
      step.appendChild(fields);
      br.hidden = true;
      fields.appendChild(br);
      var next = step.nextSibling;
      while (next && next !== submitWrap && !(next.classList && next.classList.contains('ff-el-section-break'))) {
        var move = next;
        next = next.nextSibling;
        fields.appendChild(move);
      }
      if (n === 0 && match) { step.appendChild(match); }
      var nav = document.createElement('div');
      nav.className = 'btn-row form-step-nav';
      step.appendChild(nav);
      steps.push({ el: step, fields: fields, nav: nav, title: title });
    });

    var show = function (i, focus) {
      steps.forEach(function (s, k) { s.el.hidden = k !== i; });
      if (focus) {
        steps[i].title.focus({ preventScroll: true });
        var top = card.getBoundingClientRect().top;
        if (top < 0) { window.scrollBy({ top: top - 96, behavior: reduced.matches ? 'auto' : 'smooth' }); }
      }
    };
    var clearError = function (group) {
      group.classList.remove('ff-el-is-error');
      var old = group.querySelector('.larkline-step-error');
      if (old) { old.remove(); }
      var input = group.querySelector('.ff-el-form-control');
      if (input) { input.setAttribute('aria-invalid', 'false'); }
    };
    var valid = function (s) {
      var firstBad = null;
      s.fields.querySelectorAll('.ff-el-group').forEach(function (group) {
        var input = group.querySelector('input.ff-el-form-control, select.ff-el-form-control, textarea.ff-el-form-control');
        if (!input) { return; }
        clearError(group);
        var value = (input.value || '').trim();
        var message = '';
        if (input.getAttribute('aria-required') === 'true' && !value) { message = word('required'); }
        else if (value && input.type === 'email' && !input.checkValidity()) { message = word('email'); }
        if (!message) { return; }
        group.classList.add('ff-el-is-error');
        input.setAttribute('aria-invalid', 'true');
        var note = document.createElement('div');
        note.className = 'error text-danger larkline-step-error';
        note.textContent = message;
        input.parentNode.appendChild(note);
        if (!firstBad) { firstBad = input; }
      });
      if (firstBad) { firstBad.focus(); }
      return !firstBad;
    };
    var button = function (cls, text, onClick) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = cls;
      b.textContent = text;
      b.addEventListener('click', onClick);
      return b;
    };
    steps.forEach(function (s, i) {
      if (i < total - 1) {
        s.nav.appendChild(button('pcl-btn-solid arrow form-step-next', word('next'), function () { if (valid(s)) { show(i + 1, true); } }));
      } else if (submitWrap) {
        s.nav.appendChild(submitWrap);
      }
      if (i > 0) { s.nav.appendChild(button('pcl-btn-outline form-step-back', word('back'), function () { show(i - 1, true); })); }
    });
    form.addEventListener('input', function (e) { var g = e.target.closest && e.target.closest('.ff-el-group'); if (g && g.querySelector('.larkline-step-error')) { clearError(g); } });
    form.addEventListener('change', function (e) { var g = e.target.closest && e.target.closest('.ff-el-group'); if (g && g.querySelector('.larkline-step-error')) { clearError(g); } });
    /* Enter in a field of an earlier step moves on instead of sending the form. */
    form.addEventListener('keydown', function (e) {
      if (e.key !== 'Enter' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'BUTTON') { return; }
      var i = steps.findIndex(function (s) { return !s.el.hidden; });
      if (i > -1 && i < total - 1) { e.preventDefault(); if (valid(steps[i])) { show(i + 1, true); } }
    });
    /* When Fluent Forms itself finds a problem after sending, open the step with the first one. */
    if ('MutationObserver' in window) {
      new MutationObserver(function () {
        var bad = form.querySelector('.ff-el-is-error');
        if (!bad) { return; }
        var i = steps.findIndex(function (s) { return s.el.contains(bad); });
        if (i > -1 && steps[i].el.hidden) { show(i, true); }
      }).observe(form, { subtree: true, attributes: true, attributeFilter: ['class'] });
    }
    card.classList.add('has-steps');
  });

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
