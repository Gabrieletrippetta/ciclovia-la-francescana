<?php
/**
 * Meta description di base, presa dal campo "Descrizione per Google" o dal riassunto.
 * Se è attivo Yoast SEO o Rank Math, questo file non fa niente: decidono loro.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) ) {
		return;
	}
	$d = '';
	if ( is_front_page() ) {
		$d = get_bloginfo( 'description' );
	} elseif ( is_singular() ) {
		$id = get_queried_object_id();
		$d  = (string) fr_campo( 'descrizione', $id );
		if ( '' === $d && has_excerpt( $id ) ) {
			$d = get_the_excerpt( $id );
		}
		if ( '' === $d ) {
			$d = wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $id ) ) ), 28, '…' );
		}
	} elseif ( is_post_type_archive( 'tappa' ) ) {
		$d = 'Le 12 tappe della Ciclovia La Francescana: mappa, altimetria, lunghezza e dislivello di ogni tappa.';
	}
	$d = trim( preg_replace( '/\s+/', ' ', $d ) );
	if ( '' !== $d ) {
		echo '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
	}
}, 3 );
