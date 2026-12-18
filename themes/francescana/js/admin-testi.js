/* Bacheca: scelta e ripristino delle immagini nel riquadro "Testi e immagini della pagina". */
(function ($) {
  'use strict';
  $(document).on('click', '.fr-immagine__scegli', function (e) {
    e.preventDefault();
    var $box = $(this).closest('.fr-immagine');
    var frame = wp.media({ title: 'Scegli l’immagine', button: { text: 'Usa questa immagine' }, library: { type: 'image' }, multiple: false });
    frame.on('select', function () {
      var a = frame.state().get('selection').first().toJSON();
      $box.find('input').val(a.id);
      $box.find('img').attr('src', (a.sizes && a.sizes.medium) ? a.sizes.medium.url : a.url);
    });
    frame.open();
  });
  $(document).on('click', '.fr-immagine__ripristina', function (e) {
    e.preventDefault();
    var $box = $(this).closest('.fr-immagine');
    $box.find('input').val('');
    $box.find('img').attr('src', $box.data('predefinita'));
  });
  $(document).on('click', '.fr-file__scegli', function (e) {
    e.preventDefault();
    var target = $(this).data('target'), tipo = $(this).data('tipo');
    var opz = { title: 'Scegli il file', button: { text: 'Usa questo file' }, multiple: false };
    if (tipo) { opz.library = { type: tipo }; }
    var frame = wp.media(opz);
    frame.on('select', function () {
      $('#' + target).val(frame.state().get('selection').first().toJSON().url);
    });
    frame.open();
  });
})(jQuery);
