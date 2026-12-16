(function ($) {
  'use strict';

  var $input = $('#vehili-photos-ids');
  var $preview = $('#vehili-photos-preview');
  var frame;

  function ids() {
    var raw = $input.val();
    return raw ? raw.split(',').filter(Boolean) : [];
  }

  function sync(list) {
    $input.val(list.join(','));
    $preview.empty();
    list.forEach(function (id) {
      var attachment = wp.media.attachment(id);
      attachment.fetch().done(function () {
        var url = attachment.get('sizes') && attachment.get('sizes').thumbnail
          ? attachment.get('sizes').thumbnail.url
          : attachment.get('url');
        if (!url) {
          return;
        }
        $preview.append(
          $('<span class="vehili-photo"></span>')
            .attr('data-id', id)
            .append($('<img alt="">').attr('src', url))
            .append('<button type="button" class="button-link vehili-photo-remove" aria-label="Retirer">&times;</button>')
        );
      });
    });
  }

  $('#vehili-photos-add').on('click', function (e) {
    e.preventDefault();

    if (!frame) {
      frame = wp.media({
        title: 'Photos du véhicule',
        button: { text: 'Utiliser ces photos' },
        library: { type: 'image' },
        multiple: true
      });

      frame.on('select', function () {
        var list = ids();
        frame.state().get('selection').each(function (model) {
          var id = String(model.get('id'));
          if (list.indexOf(id) === -1) {
            list.push(id);
          }
        });
        sync(list);
      });
    }

    frame.open();
  });

  $preview.on('click', '.vehili-photo-remove', function (e) {
    e.preventDefault();
    var id = String($(this).closest('.vehili-photo').data('id'));
    sync(ids().filter(function (value) {
      return value !== id;
    }));
  });
})(jQuery);
