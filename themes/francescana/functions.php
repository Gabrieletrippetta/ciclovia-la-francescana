<?php
/**
 * Tema Ciclovia La Francescana.
 * CSS e JS sono quelli del sito statico (css/, js/, assets/), con gli stessi percorsi relativi.
 * I tipi di contenuto (Tappe, Luoghi…) li definisce il plugin "La Francescana – Contenuti".
 */

defined( 'ABSPATH' ) || exit;

define( 'FR_TEMA_VERSIONE', '1.0.0' );

require_once __DIR__ . '/inc/aiuti.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/testi.php';
if ( is_admin() ) {
	require_once __DIR__ . '/inc/testi-admin.php';
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	register_nav_menus( array(
		'principale' => 'Menu principale',
		'secondario' => 'Menu secondario (sotto il principale)',
	) );
	add_image_size( 'fr-testata', 2000, 1400 );
	add_image_size( 'fr-scheda', 900, 900 );
} );

add_action( 'wp_enqueue_scripts', function () {
	$v   = FR_TEMA_VERSIONE;
	$css = get_theme_file_uri( 'css/' );
	$js  = get_theme_file_uri( 'js/' );

	wp_enqueue_style( 'fr-font', 'https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap', array(), null );
	wp_enqueue_style( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), null );
	wp_enqueue_style( 'animate', 'https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css', array(), null );

	$mappa = fr_pagina_con_mappa();
	if ( $mappa ) {
		wp_enqueue_style( 'leaflet', 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css', array(), null );
	}
	wp_enqueue_style( 'fr-style', $css . 'style.css', array( 'bootstrap', 'animate' ), $v );
	if ( ! is_front_page() ) {
		wp_enqueue_style( 'fr-pagine', $css . 'pagine.css', array( 'fr-style' ), $v );
	}
	wp_enqueue_style( 'fr-wordpress', $css . 'wordpress.css', array( 'fr-style' ), $v );

	wp_enqueue_script( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), null, true );
	if ( $mappa ) {
		wp_enqueue_script( 'leaflet', 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js', array(), null, true );
	}
	wp_enqueue_script( 'fr-preferenze', $js . 'preferenze.js', array( 'bootstrap' ), $v, true );
	wp_enqueue_script( 'fr-main', $js . 'main.js', array( 'fr-preferenze' ), $v, true );
	if ( $mappa ) {
		wp_enqueue_script( 'fr-percorso', $js . 'percorso.js', array( 'leaflet', 'fr-main' ), $v, true );
	}
} );

/* Preferenze di lettura salvate: applicate prima che la pagina compaia (come nel sito statico). */
add_action( 'wp_head', function () {
	echo "<script>try{var p=JSON.parse(localStorage.getItem('cf-preferenze')||'{}');for(var k in p)if(p[k])document.documentElement.dataset[k]=p[k]}catch(e){}</script>\n";
}, 1 );

/* Preconnect ai font e favicon di riserva (se in Personalizza non c'è un'icona del sito). */
add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( fr_asset( 'assets/img/logo/logo-ciclovia-nero-600.png' ) ) . '" type="image/png">' . "\n";
	}
}, 2 );

/* Classi del <body>: le pagine interne usano "pagina pagina--chiara" come nel sito statico. */
add_filter( 'body_class', function ( $c ) {
	if ( ! is_front_page() ) {
		$c[] = 'pagina';
		$c[] = 'pagina--chiara';
	}
	return $c;
} );

/* Separatore del titolo come nel sito statico: "Pagina — Ciclovia La Francescana". */
add_filter( 'document_title_separator', function () {
	return '—';
} );
add_filter( 'document_title_parts', function ( $p ) {
	if ( is_singular( 'tappa' ) ) {
		$p['title'] = 'Tappa ' . fr_numero_tappa( get_queried_object_id() ) . ': ' . $p['title'];
	} elseif ( is_singular( 'luogo' ) ) {
		$c = fr_comune_del_luogo( get_queried_object_id() );
		if ( $c ) {
			$p['title'] .= ' — ' . $c->name;
		}
	} elseif ( is_post_type_archive( 'tappa' ) ) {
		$p['title'] = 'Le Tappe';
	}
	return $p;
} );

/* Le tappe nell'archivio: tutte, in ordine di numero. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_post_type_archive( 'tappa' ) ) {
		$q->set( 'posts_per_page', -1 );
		$q->set( 'meta_key', '_fr_numero' );
		$q->set( 'orderby', 'meta_value_num' );
		$q->set( 'order', 'ASC' );
	}
} );

/* Avviso in bacheca se manca il plugin dei contenuti. */
add_action( 'admin_notices', function () {
	if ( ! function_exists( 'fr_campo' ) && current_user_can( 'activate_plugins' ) ) {
		echo '<div class="notice notice-error"><p><strong>Tema La Francescana:</strong> attiva il plugin “La Francescana – Contenuti”, altrimenti Tappe e Luoghi non funzionano.</p></div>';
	}
} );
