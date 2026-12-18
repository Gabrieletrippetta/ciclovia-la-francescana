<?php
/**
 * Itinerari d'ispirazione (single-anello.php usa lo stesso file).
 * Impaginazione in template-parts/percorso.php.
 */

get_header();
the_post();
get_template_part( 'template-parts/percorso' );
get_footer();
