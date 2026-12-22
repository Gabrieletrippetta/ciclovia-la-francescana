<?php
/**
 * Tipi di contenuto e tassonomia.
 * Gli slug degli URL ricalcano le cartelle del sito statico:
 * /tappe/foligno-trevi/, /luoghi/foligno-palazzo-trinci/, /itinerari/…, /anelli/…
 */

defined( 'ABSPATH' ) || exit;

function fr_etichette( $singolare, $plurale, $femminile = false ) {
	$nuovo = $femminile ? 'Nuova' : 'Nuovo';
	$tutti = $femminile ? 'Tutte le' : 'Tutti i';
	return array(
		'name'               => $plurale,
		'singular_name'      => $singolare,
		'add_new'            => 'Aggiungi',
		'add_new_item'       => "$nuovo $singolare",
		'edit_item'          => "Modifica $singolare",
		'new_item'           => "$nuovo $singolare",
		'view_item'          => "Vedi $singolare",
		'view_items'         => "Vedi $plurale",
		'search_items'       => "Cerca $plurale",
		'not_found'          => 'Nessun risultato',
		'not_found_in_trash' => 'Nessun risultato nel cestino',
		'all_items'          => "$tutti $plurale",
		'menu_name'          => $plurale,
	);
}

function fr_registra_tipi() {
	$comuni = array(
		'public'       => true,
		'show_in_rest' => true, // editor a blocchi
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
	);

	register_post_type( 'tappa', $comuni + array(
		'labels'      => fr_etichette( 'Tappa', 'Tappe', true ),
		'menu_icon'   => 'dashicons-location-alt',
		'has_archive' => false, // l'elenco è la pagina "Le Tappe" (slug tappe), con testi modificabili
		'rewrite'     => array( 'slug' => 'tappe', 'with_front' => false ),
		'menu_position' => 5,
	) );

	register_post_type( 'luogo', $comuni + array(
		'labels'      => fr_etichette( 'Luogo', 'Luoghi' ),
		'menu_icon'   => 'dashicons-building',
		'has_archive' => false, // l'elenco è la pagina "I Territori"
		'rewrite'     => array( 'slug' => 'luoghi', 'with_front' => false ),
		'menu_position' => 6,
	) );

	register_post_type( 'itinerario', $comuni + array(
		'labels'      => fr_etichette( 'Itinerario', 'Itinerari' ),
		'menu_icon'   => 'dashicons-palmtree',
		'has_archive' => false,
		'rewrite'     => array( 'slug' => 'itinerari', 'with_front' => false ),
		'menu_position' => 7,
	) );

	register_post_type( 'anello', $comuni + array(
		'labels'      => fr_etichette( 'Anello', 'Anelli' ),
		'menu_icon'   => 'dashicons-update',
		'has_archive' => false,
		'rewrite'     => array( 'slug' => 'anelli', 'with_front' => false ),
		'menu_position' => 8,
	) );

	register_taxonomy( 'comune', array( 'luogo' ), array(
		'labels'            => array(
			'name'          => 'Comuni',
			'singular_name' => 'Comune',
			'all_items'     => 'Tutti i Comuni',
			'edit_item'     => 'Modifica Comune',
			'add_new_item'  => 'Aggiungi Comune',
			'search_items'  => 'Cerca Comuni',
			'not_found'     => 'Nessun Comune',
			'menu_name'     => 'Comuni',
		),
		'hierarchical'      => true, // caselle di spunta nell'editor, più semplici per chi non è tecnico
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'comune', 'with_front' => false ),
	) );
}
add_action( 'init', 'fr_registra_tipi' );

/* Nell'elenco delle Tappe in bacheca: ordine per numero e colonna "N." */
add_filter( 'manage_tappa_posts_columns', function ( $col ) {
	return array_slice( $col, 0, 1, true ) + array( 'fr_numero' => 'N.' ) + array_slice( $col, 1, null, true );
} );
add_action( 'manage_tappa_posts_custom_column', function ( $col, $id ) {
	if ( 'fr_numero' === $col ) {
		echo esc_html( get_post_meta( $id, '_fr_numero', true ) );
	}
}, 10, 2 );
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'tappa' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'meta_key', '_fr_numero' );
		$q->set( 'orderby', 'meta_value_num' );
		$q->set( 'order', 'ASC' );
	}
} );

/* GPX caricabili nella Libreria media (servono per il download della singola tappa). */
add_filter( 'upload_mimes', function ( $m ) {
	if ( current_user_can( 'edit_posts' ) ) {
		$m['gpx'] = 'application/gpx+xml';
	}
	return $m;
} );
add_filter( 'wp_check_filetype_and_ext', function ( $data, $file, $filename ) {
	if ( empty( $data['ext'] ) && preg_match( '/\.gpx$/i', $filename ) && current_user_can( 'edit_posts' ) ) {
		$data['ext']  = 'gpx';
		$data['type'] = 'application/gpx+xml';
	}
	return $data;
}, 10, 3 );

/*
 * Tappe, Luoghi, Itinerari e Anelli si modificano con l'editor classico:
 * titolo, testo e sotto TUTTI i campi della scheda in una sola pagina, senza pannelli nascosti.
 * (Nell'editor a blocchi i riquadri dei campi finiscono in un pannello in fondo, facile da non vedere.)
 * Le Notizie restano con l'editor a blocchi (servono il blocco "File" per gli allegati e le immagini).
 */
add_filter( 'use_block_editor_for_post_type', function ( $usa, $tipo ) {
	return in_array( $tipo, array( 'tappa', 'luogo', 'itinerario', 'anello' ), true ) ? false : $usa;
}, 10, 2 );
