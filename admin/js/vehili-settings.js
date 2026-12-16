(function ($) {
  'use strict';

  var frame;

  $('.vehili-media-select').on('click', function (e) {
    e.preventDefault();

    var $button = $(this);
    var target = $('#' + $button.data('target'));
    var mode = $button.data('mode');

    if (!frame) {
      frame = wp.media({
        title: 'Choisir une image',
        button: { text: 'Utiliser cette image' },
        library: { type: 'image' },
        multiple: false
      });

      frame.on('select', function () {
        var model = frame.state().get('selection').first().toJSON();
        target.val(mode === 'id' ? model.id : model.url);
      });
    }

    frame.open();
  });

  $('.vehili-tab').on('click', function () {
    var target = String($(this).data('vehili-tab'));

    $('.vehili-tab').removeClass('is-active').attr('aria-selected', 'false');
    $(this).addClass('is-active').attr('aria-selected', 'true');

    $('.vehili-tabpanel').each(function () {
      var panel = $(this);
      var active = String(panel.data('vehili-panel')) === target;
      panel.toggleClass('is-active', active).prop('hidden', !active);
    });
  });

  $('.vehili-color-picker').on('input', function () {
    $('#' + $(this).data('target')).val($(this).val());
  });

})(jQuery);
