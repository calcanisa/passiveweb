(function ($) {
  'use strict';
  var max = (window.pwProjects && parseInt(window.pwProjects.max, 10)) || 30;

  function galleryIds($box) {
    return $box.find('[data-pw-gallery-list] > li').map(function () {
      return parseInt($(this).attr('data-id'), 10);
    }).get().filter(function (id) {
      return id > 0;
    });
  }

  function syncGallery($box) {
    var ids = galleryIds($box);
    $box.find('[data-pw-gallery-input]').val(ids.join(','));
    $box.find('[data-pw-gallery-clear]').prop('hidden', ids.length === 0);
  }

  function galleryItem(id, url) {
    var $li = $('<li class="pw-pick__item"></li>').attr('data-id', id);
    $('<img alt="">').attr('src', url).appendTo($li);
    $('<button type="button" class="pw-pick__remove" data-pw-gallery-remove aria-label="Remove picture">&times;</button>').appendTo($li);
    return $li;
  }

  $(function () {
    $('[data-pw-gallery]').each(function () {
      var $box = $(this);
      var $list = $box.find('[data-pw-gallery-list]');
      var frame = null;

      $list.sortable({ items: '> li', tolerance: 'pointer', update: function () { syncGallery($box); } });

      $box.on('click', '[data-pw-gallery-add]', function (e) {
        e.preventDefault();
        if (!frame) {
          frame = wp.media({ title: 'Add project pictures', button: { text: 'Add to project' }, library: { type: 'image' }, multiple: 'add' });
          frame.on('select', function () {
            var have = galleryIds($box);
            frame.state().get('selection').each(function (att) {
              var data = att.toJSON();
              var id = parseInt(data.id, 10);
              if (!id || have.indexOf(id) !== -1 || have.length >= max || data.type !== 'image') {
                return;
              }
              var url = data.sizes && data.sizes.thumbnail ? data.sizes.thumbnail.url : data.url;
              $list.append(galleryItem(id, url));
              have.push(id);
            });
            syncGallery($box);
          });
        }
        frame.open();
      });

      $box.on('click', '[data-pw-gallery-remove]', function (e) {
        e.preventDefault();
        $(this).closest('li').remove();
        syncGallery($box);
      });

      $box.on('click', '[data-pw-gallery-clear]', function (e) {
        e.preventDefault();
        $list.empty();
        syncGallery($box);
      });
    });

    $('[data-pw-logo]').each(function () {
      var $box = $(this);
      var frame = null;
      var $input = $box.find('[data-pw-logo-input]');
      var $preview = $box.find('[data-pw-logo-preview]');
      var $remove = $box.find('[data-pw-logo-remove]');

      $box.on('click', '[data-pw-logo-add]', function (e) {
        e.preventDefault();
        if (!frame) {
          frame = wp.media({ title: 'Choose client logo', button: { text: 'Use this logo' }, library: { type: 'image' }, multiple: false });
          frame.on('select', function () {
            var data = frame.state().get('selection').first().toJSON();
            if (!data.id || data.type !== 'image') {
              return;
            }
            var url = data.sizes && data.sizes.medium ? data.sizes.medium.url : data.url;
            $input.val(parseInt(data.id, 10));
            $preview.empty().append($('<img alt="">').attr('src', url));
            $remove.prop('hidden', false);
          });
        }
        frame.open();
      });

      $box.on('click', '[data-pw-logo-remove]', function (e) {
        e.preventDefault();
        $input.val('');
        $preview.empty();
        $remove.prop('hidden', true);
      });
    });
  });
})(jQuery);
