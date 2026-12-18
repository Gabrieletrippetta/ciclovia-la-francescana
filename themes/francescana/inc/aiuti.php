<?php
/**
 * Funzioni di aiuto usate dai template.
 */

defined( 'ABSPATH' ) || exit;

/* Se il plugin dei contenuti non è attivo, il tema non deve rompersi. */
if ( ! function_exists( 'fr_campo' ) ) {
	function fr_campo( $nome, $post_id = null ) {
		return get_post_meta( $post_id ? $post_id : get_the_ID(), '_fr_' . $nome, true );
	}
}
if ( ! function_exists( 'fr_galleria' ) ) {
	function fr_galleria( $post_id = null ) {
		return array_values( array_filter( array_map( 'absint', explode( ',', (string) fr_campo( 'galleria', $post_id ) ) ) ) );
	}
}

/** URL di un file del tema (es. 'assets/img/finale.jpg'). */
function fr_asset( $percorso ) {
	return get_theme_file_uri( ltrim( $percorso, '/' ) );
}
function fr_asset_e( $percorso ) {
	echo esc_url( fr_asset( $percorso ) );
}

/**
 * Traduce un indirizzo del sito statico nel suo permalink WordPress.
 * 'tappe/foligno-trevi.html' → /tappe/foligno-trevi/ ; 'territori.html' → pagina "territori".
 */
function fr_link( $statico, $ancora = '' ) {
	static $cache = array();
	$chiave = $statico;
	if ( ! isset( $cache[ $chiave ] ) ) {
		$url  = home_url( '/' );
		$nome = basename( $statico, '.html' );
		$dir  = trim( dirname( $statico ), './' );
		$tipi = array( 'tappe' => 'tappa', 'luoghi' => 'luogo', 'itinerari' => 'itinerario', 'anelli' => 'anello' );
		if ( 'index' === $nome && '' === $dir ) {
			$url = home_url( '/' );
		} elseif ( 'tappe' === $nome && '' === $dir ) {
			$p   = get_page_by_path( 'tappe' ); // pagina "Le Tappe" (con i suoi testi modificabili)
			$url = $p ? get_permalink( $p ) : get_post_type_archive_link( 'tappa' );
			$url = $url ? $url : home_url( '/tappe/' );
		} elseif ( isset( $tipi[ $dir ] ) ) {
			$p   = get_page_by_path( $nome, OBJECT, $tipi[ $dir ] );
			$url = $p ? get_permalink( $p ) : home_url( '/' . $dir . '/' . $nome . '/' );
		} else {
			$p   = get_page_by_path( $nome );
			$url = $p ? get_permalink( $p ) : home_url( '/' . $nome . '/' );
		}
		$cache[ $chiave ] = $url;
	}
	return $cache[ $chiave ] . $ancora;
}
function fr_link_e( $statico, $ancora = '' ) {
	echo esc_url( fr_link( $statico, $ancora ) );
}

/** URL della pagina delle notizie (Impostazioni › Lettura › Pagina articoli). */
function fr_notizie_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/' );
}

/** Le pagine che caricano Leaflet e percorso.js. */
function fr_pagina_con_mappa() {
	return is_front_page() || is_page( 'tappe' ) || is_post_type_archive( 'tappa' ) || is_singular( 'tappa' );
}

/** Attributo style con l'immagine di sfondo, come nel sito statico. */
function fr_sfondo( $url ) {
	return $url ? " style=\"background-image:url('" . esc_url( $url ) . "')\"" : '';
}

/** URL dell'immagine in evidenza, con un file del tema come riserva. */
function fr_copertina( $post = null, $misura = 'fr-testata', $riserva = '' ) {
	$url = get_the_post_thumbnail_url( $post, $misura );
	if ( ! $url && $riserva ) {
		$url = fr_asset( $riserva );
	}
	return $url ? $url : '';
}

/** Testo alternativo di un'immagine della Libreria media, con una riserva. */
function fr_alt( $id, $riserva = '' ) {
	$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	return '' !== $alt ? $alt : $riserva;
}

/**
 * Campo vuoto: chi è collegato vede il segnaposto tratteggiato ("da completare"),
 * il pubblico non vede niente. Restituisce true se ha stampato qualcosa.
 */
function fr_testo_o_segnaposto( $html, $segnaposto, $tag = 'p', $classi = 'mb-0' ) {
	if ( '' !== trim( wp_strip_all_tags( (string) $html ) ) ) {
		echo wp_kses_post( $html );
		return true;
	}
	if ( is_user_logged_in() ) {
		printf( '<%1$s class="da-completare %2$s">%3$s</%1$s>', tag_escape( $tag ), esc_attr( $classi ), esc_html( $segnaposto ) );
		return true;
	}
	return false;
}

/* ---------- Tappe ---------- */

function fr_numero_tappa( $id ) {
	return sprintf( '%02d', (int) fr_campo( 'numero', $id ) );
}

/** Tutte le tappe pubblicate, in ordine di numero. */
function fr_tappe() {
	static $tappe = null;
	if ( null === $tappe ) {
		$tappe = get_posts( array(
			'post_type'      => 'tappa',
			'posts_per_page' => -1,
			'meta_key'       => '_fr_numero',
			'orderby'        => 'meta_value_num',
			'order'          => 'ASC',
		) );
	}
	return $tappe;
}

/** Tappa precedente (-1) o successiva (+1), sull'anello: dopo la 12 viene la 1. */
function fr_tappa_vicina( $id, $passo ) {
	$tappe = fr_tappe();
	$n     = count( $tappe );
	foreach ( $tappe as $i => $t ) {
		if ( (int) $t->ID === (int) $id ) {
			return $n > 1 ? $tappe[ ( $i + $passo + $n ) % $n ] : null;
		}
	}
	return null;
}

/** Città di partenza dal titolo "Foligno – Trevi". */
function fr_partenza( $titolo ) {
	$parti = preg_split( '/\s+[–-]\s+/u', $titolo );
	return trim( $parti[0] );
}

/** "Foligno – Trevi" → "Foligno - Trevi" (come nelle schede del sito statico). */
function fr_trattino( $titolo ) {
	return str_replace( ' – ', ' - ', $titolo );
}

/** Crediti delle copertine delle tappe ("Foto: Tappa 10: …"), solo per quelle che li hanno. */
function fr_crediti_copertine() {
	$voci = array();
	foreach ( fr_tappe() as $t ) {
		$c = trim( (string) fr_campo( 'crediti_copertina', $t->ID ) );
		if ( '' !== $c ) {
			$voci[] = 'Tappa ' . fr_numero_tappa( $t->ID ) . ': ' . $c;
		}
	}
	if ( $voci ) {
		echo '<p class="crediti-foto">Foto: ' . wp_kses_post( implode( ' · ', $voci ) ) . '</p>';
	}
}

/* ---------- Luoghi ---------- */

function fr_comune_del_luogo( $id ) {
	$t = get_the_terms( $id, 'comune' );
	return ( $t && ! is_wp_error( $t ) ) ? $t[0] : null;
}

/* ---------- Notizie in home ---------- */

/**
 * Riquadro del mosaico "Notizie" in home: la N-esima notizia più recente con immagine
 * (con link), altrimenti la foto scelta nei "Testi e immagini" della Home.
 */
function fr_riquadro_notizia( $indice, $classe, $riserva_url, $etichetta ) {
	static $notizie = null;
	if ( null === $notizie ) {
		$notizie = get_posts( array(
			'post_type'      => 'post',
			'posts_per_page' => 5,
			'meta_key'       => '_thumbnail_id', // solo notizie con immagine
		) );
	}
	if ( isset( $notizie[ $indice ] ) ) {
		$n = $notizie[ $indice ];
		printf(
			'<a class="notizia-riquadro" href="%1$s"><div class="media %2$s"%3$s role="img" aria-label="%4$s"></div><span class="notizia-riquadro__titolo">%5$s</span></a>',
			esc_url( get_permalink( $n ) ),
			esc_attr( $classe ),
			fr_sfondo( get_the_post_thumbnail_url( $n, 'fr-scheda' ) ), // phpcs:ignore -- già sanificato
			esc_attr( fr_alt( get_post_thumbnail_id( $n ), get_the_title( $n ) ) ),
			esc_html( get_the_title( $n ) )
		);
		return;
	}
	printf( '<div class="media %1$s"%2$s role="img" aria-label="%3$s"></div>', esc_attr( $classe ), fr_sfondo( $riserva_url ), esc_attr( $etichetta ) ); // phpcs:ignore
}

/* ---------- Menu di riserva (finché in Aspetto › Menu non ne assegni uno) ---------- */

function fr_menu_riserva_principale() {
	$voci = array(
		'index.html'                          => 'Home',
		'la-ciclovia.html'                    => 'La Ciclovia',
		'ciclostorica.html'                   => 'La Ciclostorica',
		'tappe.html'                          => 'Le Tappe',
		'itinerari/spello-splendidissima.html' => 'Gli Itinerari d’Ispirazione',
		'anelli/anello-1.html'                => 'Gli Itinerari ad anello',
		'comunita.html'                       => 'Le Comunità',
		'territori.html'                      => 'I Territori',
	);
	echo '<ul class="list-unstyled menu-list">';
	foreach ( $voci as $s => $t ) {
		echo '<li><a href="' . esc_url( fr_link( $s ) ) . '">' . esc_html( $t ) . '</a></li>';
	}
	echo '</ul>';
}

function fr_menu_riserva_secondario() {
	$home = home_url( '/' );
	$voci = array(
		fr_notizie_url()      => 'Notizie',
		$home . '#sorrisi'    => 'Bacheca dei Sorrisi',
		$home . '#strumenti'  => 'Gli Strumenti',
		$home . '#timbri'     => 'Un timbro per ogni tappa',
	);
	echo '<ul class="list-unstyled menu-list menu-list--sec">';
	foreach ( $voci as $u => $t ) {
		echo '<li><a href="' . esc_url( $u ) . '">' . esc_html( $t ) . '</a></li>';
	}
	echo '</ul>';
}
