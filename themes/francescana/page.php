<?php
/**
 * Pagine.
 * - Pagine importate dal sito statico (La Ciclovia, Territori…): il contenuto è l'HTML originale
 *   in un blocco "HTML personalizzato" e viene stampato così com'è (layout libero).
 * - Pagine nuove scritte nell'editor: testata con il titolo e testo in colonna.
 */

get_header();
the_post();

if ( get_post_meta( get_the_ID(), '_fr_layout_libero', true ) ) :
	the_content();
else :
	get_template_part( 'template-parts/testata', null, array( 'titolo' => get_the_title() ) );
?>
<section class="blocco pt-4">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 luogo-testo contenuto-editor">
        <?php the_content(); ?>
      </div>
    </div>
  </div>
</section>
<?php
endif;

get_footer();
