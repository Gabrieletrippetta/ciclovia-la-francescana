/* Galleria e scelta file nelle schede di Tappe e Luoghi. */
(function ($) {
  'use strict';

  function aggiorna($g) {
    var ids = $g.find('.fr-galleria__lista li').map(function () { return $(this).data('id'); }).get();
    $('#' + $g.data('input')).val(ids.join(','));
  }

  $('.fr-galleria').each(function () {
    var $g = $(this);
    $g.find('.fr-galleria__lista').sortable({ update: function () { aggiorna($g); } });
  });

  $(document).on('click', '.fr-galleria__togli', function () {
    var $g = $(this).closest('.fr-galleria');
    $(this).closest('li').remove();
    aggiorna($g);
  });

  $(document).on('click', '.fr-galleria__aggiungi', function (e) {
    e.preventDefault();
    var $g = $(this).closest('.fr-galleria');
    var frame = wp.media({ title: 'Scegli le foto', button: { text: 'Aggiungi' }, library: { type: 'image' }, multiple: 'add' });
    frame.on('select', function () {
      frame.state().get('selection').each(function (a) {
        a = a.toJSON();
        if ($g.find('li[data-id="' + a.id + '"]').length) { return; }
        var src = (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url;
        $g.find('.fr-galleria__lista').append(
          $('<li>').attr('data-id', a.id).data('id', a.id)
            .append($('<img alt="">').attr('src', src))
            .append('<button type="button" class="fr-galleria__togli" aria-label="Togli">&times;</button>')
        );
      });
      aggiorna($g);
    });
    frame.open();
  });

  $(document).on('click', '.fr-scegli-file', function (e) {
    e.preventDefault();
    var target = $(this).data('target');
    var frame = wp.media({ title: 'Scegli il file', button: { text: 'Usa questo file' }, multiple: false });
    frame.on('select', function () {
      $('#' + target).val(frame.state().get('selection').first().toJSON().url);
    });
    frame.open();
  });
  $(document).on('click', '.fr-immagine-singola__scegli', function (e) {
    e.preventDefault();
    var $b = $(this).closest('.fr-immagine-singola');
    var frame = wp.media({ title: 'Scegli l’immagine', button: { text: 'Usa questa immagine' }, library: { type: 'image' }, multiple: false });
    frame.on('select', function () {
      var a = frame.state().get('selection').first().toJSON();
      $b.find('input').val(a.id);
      $b.find('img').attr('src', (a.sizes && a.sizes.medium) ? a.sizes.medium.url : a.url).prop('hidden', false);
    });
    frame.open();
  });
  $(document).on('click', '.fr-immagine-singola__togli', function (e) {
    e.preventDefault();
    var $b = $(this).closest('.fr-immagine-singola');
    $b.find('input').val('');
    $b.find('img').attr('src', '').prop('hidden', true);
  });
})(jQuery);
