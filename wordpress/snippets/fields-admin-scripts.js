/* Larkline: fields admin scripts. The listing photo gallery and the searchable neighbourhood picker.
   Runs only where a Larkline field group is on the screen. Needs jquery-ui-sortable and the media library,
   which the field snippets load on their own screens. */
jQuery(function ($) {
  if (!document.querySelector('.lkf')) return;

  /* Gallery: sortable thumbnails, remove per photo, Choose photos. Saves attachment IDs in order. */
  $('[data-lkf-gallery]').each(function () {
    var $box = $(this), $list = $box.find('.lkf-gallery'), $input = $box.find('input[type=hidden]'), $empty = $box.find('.lkf-empty'), frame;

    function sync() {
      var ids = $list.children('[data-id]').map(function () { return this.getAttribute('data-id'); }).get();
      $input.val(ids.join(',')).trigger('change');
      $empty.prop('hidden', ids.length > 0);
      $list.prop('hidden', ids.length === 0);
    }

    function item(id, url, alt) {
      var $li = $('<li class="lkf-gallery-item"></li>').attr('data-id', id);
      $('<img alt="">').attr({ src: url, alt: alt || '' }).appendTo($li);
      $('<button type="button" class="lkf-icon-button" data-lkf-remove></button>')
        .attr('aria-label', 'Remove photo')
        .append('<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>')
        .appendTo($li);
      return $li;
    }

    if ($.fn.sortable) {
      $list.sortable({ items: '> li', placeholder: 'lkf-gallery-placeholder', tolerance: 'pointer', cancel: 'button', update: sync });
    }

    $list.on('click', '[data-lkf-remove]', function (e) {
      e.preventDefault();
      var $li = $(this).closest('li'), $next = $li.next().find('[data-lkf-remove]');
      $li.remove();
      sync();
      ($next.length ? $next : $box.find('[data-lkf-choose]')).trigger('focus');
    });

    $box.on('click', '[data-lkf-choose]', function (e) {
      e.preventDefault();
      if (!window.wp || !wp.media) return;
      if (!frame) {
        frame = wp.media({ title: 'Choose photos', button: { text: 'Add photos' }, multiple: 'add', library: { type: 'image' } });
        frame.on('select', function () {
          var have = $input.val() ? $input.val().split(',') : [];
          frame.state().get('selection').each(function (a) {
            var id = String(a.id), sizes = a.get('sizes') || {}, src = (sizes.thumbnail || sizes.medium || { url: a.get('url') }).url;
            if (have.indexOf(id) === -1) { $list.append(item(id, src, a.get('alt'))); have.push(id); }
          });
          sync();
        });
      }
      frame.open();
    });
  });

  /* Picker: search at the top, checkboxes below, count when closed. Escape or a click outside closes it. */
  $('[data-lkf-picker]').each(function () {
    var $p = $(this), $toggle = $p.find('.lkf-picker-toggle'), $panel = $p.find('.lkf-picker-panel'),
      $search = $p.find('.lkf-picker-search input'), $rows = $p.find('.lkf-picker-list li'),
      $none = $p.find('.lkf-picker-none'), $count = $p.find('.lkf-picker-count'), $chosen = $p.find('.lkf-picker-chosen');

    function update() {
      var names = $rows.find('input:checked').map(function () { return $.trim($(this).parent().text()); }).get();
      $count.text(names.length ? names.length + ' chosen' : 'None chosen');
      $chosen.empty();
      $.each(names, function (i, n) { $('<li></li>').text(n).appendTo($chosen); });
      $chosen.prop('hidden', names.length === 0);
    }
    function open() {
      $panel.prop('hidden', false);
      $toggle.attr('aria-expanded', 'true');
      $search.trigger('focus');
    }
    function close(focus) {
      if ($panel.prop('hidden')) return;
      $panel.prop('hidden', true);
      $toggle.attr('aria-expanded', 'false');
      if (focus) $toggle.trigger('focus');
    }

    $toggle.on('click', function (e) { e.preventDefault(); $panel.prop('hidden') ? open() : close(true); });
    $search.on('input', function () {
      var q = $.trim(this.value).toLowerCase(), shown = 0;
      $rows.each(function () {
        var hit = !q || $(this).text().toLowerCase().indexOf(q) !== -1;
        this.hidden = !hit;
        if (hit) shown++;
      });
      $none.prop('hidden', shown > 0);
    });
    $search.on('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
    $p.on('change', 'input[type=checkbox]', update);
    $p.on('keydown', function (e) { if (e.key === 'Escape' && !$panel.prop('hidden')) { e.preventDefault(); e.stopPropagation(); close(true); } });
    $(document).on('mousedown focusin', function (e) { if (!$p[0].contains(e.target)) close(false); });
    update();
  });
});
