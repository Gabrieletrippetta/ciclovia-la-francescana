<?php
/**
 * Pagina delle notizie (Impostazioni › Lettura › "Pagina articoli").
 */

get_header();
$pagina_notizie = (int) get_option( 'page_for_posts' );
get_template_part( 'template-parts/testata', null, array(
	'titolo'   => $pagina_notizie ? get_the_title( $pagina_notizie ) : 'Notizie',
	'intro'    => 'Ogni città e paese ha qualcosa da raccontare e persone da incontrare.',
	'immagine' => $pagina_notizie ? get_the_post_thumbnail_url( $pagina_notizie, 'fr-testata' ) : '',
) );
get_template_part( 'template-parts/elenco-notizie' );
get_footer();
