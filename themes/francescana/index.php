<?php
/**
 * Riserva generica (WordPress la usa solo se nessun altro template è adatto).
 */

get_header();
get_template_part( 'template-parts/testata', null, array( 'titolo' => is_search() ? 'Risultati per “' . get_search_query() . '”' : wp_get_document_title() ) );
get_template_part( 'template-parts/elenco-notizie' );
get_footer();
