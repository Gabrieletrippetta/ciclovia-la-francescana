<?php
/**
 * Testi e immagini delle pagine con impaginazione propria (Home, La Ciclovia, Territori…).
 *
 * Ogni pagina ha uno "schema" in inc/schemi/<nome>.json, generato dal sito statico:
 * l'elenco dei campi (testi, link, immagini) con il contenuto originale come valore predefinito.
 * Le modifiche fatte in bacheca si salvano nel metadato _fr_testi della pagina
 * (solo i campi cambiati: gli altri restano quelli predefiniti).
 *
 * Nei template: fr_usa_schema( 'home' ) all'inizio, poi fr_t(), fr_u(), fr_img_e(), fr_alt_e().
 */

defined( 'ABSPATH' ) || exit;

/** Schema di una pagina (array) o null. */
function fr_schema( $nome ) {
	static $cache = array();
	if ( ! array_key_exists( $nome, $cache ) ) {
		$f               = get_theme_file_path( 'inc/schemi/' . sanitize_file_name( $nome ) . '.json' );
		$cache[ $nome ] = is_readable( $f ) ? json_decode( file_get_contents( $f ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $cache[ $nome ];
}

/** Nome dello schema di un post: la home, oppure lo slug della pagina se esiste il suo schema. */
function fr_schema_del_post( $post ) {
	$post = get_post( $post );
	if ( ! $post || 'page' !== $post->post_type ) {
		return null;
	}
	if ( (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
		return 'home';
	}
	return fr_schema( $post->post_name ) ? $post->post_name : null;
}

/** Elenco piatto dei campi di uno schema: chiave => definizione. */
function fr_campi_schema( $nome ) {
	$s = fr_schema( $nome );
	$c = array();
	if ( $s ) {
		foreach ( $s['gruppi'] as $g ) {
			foreach ( $g['campi'] as $k => $def ) {
				$c[ $k ] = $def;
			}
		}
	}
	return $c;
}

/** Pagina e schema in uso nel template corrente. */
function fr_usa_schema( $nome, $post_id = 0 ) {
	$GLOBALS['fr_schema_corrente'] = array(
		'nome'  => $nome,
		'post'  => $post_id ? (int) $post_id : (int) get_queried_object_id(),
		'campi' => fr_campi_schema( $nome ),
	);
	$GLOBALS['fr_schema_corrente']['valori'] = (array) get_post_meta( $GLOBALS['fr_schema_corrente']['post'], '_fr_testi', true );
}

/**
 * Sostituisce i segnaposto dei valori predefiniti:
 * {{asset:assets/…}} → file del tema, {{link:pagina.html}} → permalink, {{notizie}} → pagina delle notizie.
 */
function fr_risolvi( $s ) {
	$s = (string) $s;
	if ( false === strpos( $s, '{{' ) ) {
		return $s;
	}
	$s = preg_replace_callback( '/\{\{asset:([^}]+)\}\}/', function ( $m ) {
		return fr_asset( $m[1] );
	}, $s );
	$s = preg_replace_callback( '/\{\{link:([^}]+)\}\}/', function ( $m ) {
		return fr_link( $m[1] );
	}, $s );
	return str_replace( '{{notizie}}', fr_notizie_url(), $s );
}

/** Valore grezzo di un campo (salvato o predefinito, già risolto). */
function fr_valore( $k ) {
	$c = isset( $GLOBALS['fr_schema_corrente'] ) ? $GLOBALS['fr_schema_corrente'] : null;
	if ( ! $c || ! isset( $c['campi'][ $k ] ) ) {
		return '';
	}
	if ( array_key_exists( $k, $c['valori'] ) ) {
		$v = $c['valori'][ $k ];
		if ( 'immagine' === $c['campi'][ $k ]['tipo'] ) {
			$url = $v ? wp_get_attachment_image_url( (int) $v, 'fr-testata' ) : '';
			return $url ? $url : fr_risolvi( $c['campi'][ $k ]['predefinito'] );
		}
		return $v;
	}
	return fr_risolvi( $c['campi'][ $k ]['predefinito'] );
}

/** Testo (con HTML semplice: grassetto, corsivo, link, a capo). */
function fr_t( $k ) {
	echo wp_kses_post( fr_valore( $k ) );
}
/** Sezione accesa o spenta (campo "Mostra questa sezione"). */
function fr_mostra( $k ) {
	return '0' !== (string) fr_valore( $k );
}
/** Classi del logo in filigrana (campo "Logo in filigrana": nessuno, a destra, a sinistra). */
function fr_filigrana( $k ) {
	$v = fr_valore( $k );
	if ( in_array( $v, array( 'dx', 'sx' ), true ) ) {
		echo ' filigrana filigrana--' . esc_attr( $v );
	}
}
function fr_u( $k ) {
	echo esc_url( fr_valore( $k ) );
}
function fr_img( $k ) {
	return fr_valore( $k );
}
function fr_img_e( $k ) {
	echo esc_url( fr_valore( $k ) );
}
function fr_testo_alt( $k ) {
	return wp_strip_all_tags( fr_valore( $k ) );
}
function fr_alt_e( $k ) {
	echo esc_attr( fr_testo_alt( $k ) );
}

/**
 * Video di sfondo muto e in loop (come in home), se il campo video è compilato.
 * La foto del campo $k_foto resta come anteprima e come riserva.
 */
function fr_video_sfondo( $k_video, $k_foto ) {
	$v = fr_valore( $k_video );
	if ( ! $v ) {
		return;
	}
	printf(
		'<video class="bg-video" autoplay muted loop playsinline preload="metadata" poster="%1$s" aria-hidden="true"><source src="%2$s" type="video/mp4"></video>',
		esc_url( fr_valore( $k_foto ) ),
		esc_url( $v )
	);
}

/** Elenco dei luoghi di un Comune (pagina I Territori): automatico, in ordine. */
function fr_luoghi_comune( $slug, $colonne = '' ) {
	$term = get_term_by( 'slug', $slug, 'comune' );
	if ( ! $term ) {
		return;
	}
	$luoghi = get_posts( array(
		'post_type'      => 'luogo',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
		'tax_query'      => array( array( 'taxonomy' => 'comune', 'terms' => $term->term_id ) ), // phpcs:ignore
	) );
	if ( ! $luoghi ) {
		return;
	}
	if ( ! $colonne ) { // come nel sito statico: 4 luoghi su una riga, altrimenti 3
		$colonne = 0 === count( $luoghi ) % 4 ? 'col-12 col-sm-6 col-lg-3' : 'col-12 col-sm-4';
	}
	echo '<ul class="row g-3 list-unstyled luoghi__lista">';
	foreach ( $luoghi as $l ) {
		printf(
			'<li class="%1$s"><a class="luogo-card" href="%2$s"><span class="media foto--orizzontale"%3$s aria-hidden="true"></span><span class="luogo-card__nome">%4$s<span class="visually-hidden"> – %5$s</span></span></a></li>',
			esc_attr( $colonne ),
			esc_url( get_permalink( $l ) ),
			fr_sfondo( fr_copertina( $l, 'fr-scheda' ) ), // phpcs:ignore
			esc_html( get_the_title( $l ) ),
			esc_html( $term->name )
		);
	}
	echo '</ul>';
}
