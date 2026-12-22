<?php
/**
 * Campi delle schede (meta box sotto l'editor).
 * Tutti i valori sono salvati come metadati con prefisso "_fr_" e letti dal tema
 * con fr_campo( 'nome' ). Il testo principale di tappe e luoghi resta nell'editor di WordPress.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Definizione dei campi per tipo.
 * tipo: text | number | textarea | editor | url | galleria
 */
function fr_definizione_campi() {
	return array(
		'tappa' => array(
			'titolo' => 'Dati della tappa',
			'campi'  => array(
				'numero'            => array( 'tipo' => 'number', 'etichetta' => 'Numero della tappa', 'aiuto' => 'Da 1 a 12: decide l’ordine e la tappa precedente/successiva.' ),
				'sottotitolo'       => array( 'tipo' => 'text', 'etichetta' => 'Sottotitolo' ),
				'km'                => array( 'tipo' => 'text', 'etichetta' => 'Lunghezza', 'aiuto' => 'Es. 15,6 km' ),
				'salita'            => array( 'tipo' => 'text', 'etichetta' => 'Salita', 'aiuto' => 'Es. 160 m D+' ),
				'discesa'           => array( 'tipo' => 'text', 'etichetta' => 'Discesa', 'aiuto' => 'Es. 30 m D−' ),
				'video'             => array( 'tipo' => 'url', 'etichetta' => 'Video di copertina (MP4)', 'aiuto' => 'Facoltativo, muto e in loop: “Scegli file” per caricarlo nella Libreria media. Parte solo nella testata della pagina della tappa. In home e nella pagina “Le Tappe” resta sempre l’immagine in evidenza, che fa anche da anteprima del video.' ),
				'gpx'               => array( 'tipo' => 'url', 'etichetta' => 'File GPX della tappa', 'aiuto' => 'Il file scaricabile dalla pagina. La mappa usa il tracciato completo della ciclovia.' ),
				'galleria'          => array( 'tipo' => 'galleria', 'etichetta' => 'Foto della tappa', 'aiuto' => 'Fino a 5 foto, nell’ordine in cui compaiono. La copertina è l’“Immagine in evidenza”. Il testo alternativo si scrive nella Libreria media.' ),
				'titolo_presentazione' => array( 'tipo' => 'text', 'etichetta' => 'Titolo della presentazione', 'aiuto' => 'Vuoto = “Da <partenza> a <arrivo>”, preso dal titolo della tappa.' ),
				'citazione'         => array( 'tipo' => 'textarea', 'etichetta' => 'Frase o citazione' ),
				'partenza_titolo'   => array( 'tipo' => 'text', 'etichetta' => 'Fisarmonica, voce 1: titolo', 'aiuto' => 'Vuoto = “Partenza e arrivo”.' ),
				'partenza'          => array( 'tipo' => 'editor', 'etichetta' => 'Fisarmonica, voce 1: testo' ),
				'cosa_incontri_titolo' => array( 'tipo' => 'text', 'etichetta' => 'Fisarmonica, voce 2: titolo', 'aiuto' => 'Vuoto = “Cosa incontri”.' ),
				'cosa_incontri'     => array( 'tipo' => 'editor', 'etichetta' => 'Fisarmonica, voce 2: testo' ),
				'dettagli_titolo'   => array( 'tipo' => 'text', 'etichetta' => 'Fisarmonica, voce 3: titolo', 'aiuto' => 'Vuoto = “Dettagli aggiuntivi”.' ),
				'dettagli'          => array( 'tipo' => 'editor', 'etichetta' => 'Fisarmonica, voce 3: testo', 'aiuto' => 'Fondo stradale, difficoltà, accessibilità, servizi.' ),
				'racconto'          => array( 'tipo' => 'editor', 'etichetta' => 'Racconto della tappa' ),
				'crediti_copertina' => array( 'tipo' => 'textarea', 'etichetta' => 'Crediti della foto di copertina', 'aiuto' => 'Obbligatori per le foto con licenza CC: autore, licenza, link alla fonte. Si può usare HTML per i link.', 'html' => true ),
				'descrizione'       => array( 'tipo' => 'textarea', 'etichetta' => 'Descrizione per Google', 'aiuto' => 'Circa 150 caratteri. Ignorata se usi un plugin SEO (Yoast o Rank Math).' ),
			),
		),
		'luogo' => array(
			'titolo' => 'Informazioni sul luogo',
			'campi'  => array(
				'dove'             => array( 'tipo' => 'editor', 'etichetta' => 'Dove si trova' ),
				'orari_etichetta'  => array( 'tipo' => 'text', 'etichetta' => 'Titolo della voce orari', 'aiuto' => 'Es. “Orari di apertura 2026”. Vuoto = “Orari di apertura”.' ),
				'orari'            => array( 'tipo' => 'editor', 'etichetta' => 'Orari di apertura' ),
				'contatti'         => array( 'tipo' => 'editor', 'etichetta' => 'Contatti' ),
				'biglietti'        => array( 'tipo' => 'editor', 'etichetta' => 'Biglietti', 'aiuto' => 'Vuoto = la voce non compare.' ),
				'bici'             => array( 'tipo' => 'editor', 'etichetta' => 'Come arrivare in bici' ),
				'accessibilita'    => array( 'tipo' => 'editor', 'etichetta' => 'Accessibilità' ),
				'galleria'         => array( 'tipo' => 'galleria', 'etichetta' => 'Foto del luogo', 'aiuto' => '3 foto, ritagliate quadrate. La testata è l’“Immagine in evidenza”.' ),
				'crediti_foto'     => array( 'tipo' => 'textarea', 'etichetta' => 'Crediti delle foto', 'aiuto' => 'Obbligatori per le foto con licenza CC. Si può usare HTML per i link.', 'html' => true ),
				'descrizione'      => array( 'tipo' => 'textarea', 'etichetta' => 'Descrizione per Google', 'aiuto' => 'Circa 150 caratteri. Ignorata se usi un plugin SEO.' ),
			),
		),
		'page' => array(
			'titolo' => 'SEO',
			'campi'  => array(
				'descrizione' => array( 'tipo' => 'textarea', 'etichetta' => 'Descrizione per Google', 'aiuto' => 'Ignorata se usi un plugin SEO.' ),
			),
		),
		'itinerario' => fr_campi_percorso( 'Gli Itinerari d’Ispirazione' ),
		'anello'     => fr_campi_percorso( 'Gli Itinerari ad anello' ),
	);
}

/**
 * Campi comuni a Itinerari d'ispirazione e Anelli.
 * Titolo del post = nome dell'itinerario; testo dell'editor = presentazione;
 * immagine in evidenza = testata e scheda negli elenchi.
 */
function fr_campi_percorso( $titolo_sezione ) {
	return array(
		'titolo' => 'Dati dell’itinerario',
		'campi'  => array(
			'testata_titolo'  => array( 'tipo' => 'text', 'etichetta' => 'Titolo grande nella testata', 'aiuto' => 'Vuoto = “' . $titolo_sezione . '”.' ),
			'testata_intro'   => array( 'tipo' => 'textarea', 'etichetta' => 'Testo nella testata' ),
			'video'           => array( 'tipo' => 'url', 'etichetta' => 'Video della testata (MP4)', 'aiuto' => 'Facoltativo, muto e in loop. Senza video si vede l’immagine in evidenza.' ),
			'sottotitolo'     => array( 'tipo' => 'text', 'etichetta' => 'Sottotitolo' ),
			'galleria'        => array( 'tipo' => 'galleria', 'etichetta' => 'Foto', 'aiuto' => '4 foto: le prime due accanto alla presentazione, le altre due accanto alla mappa.' ),
			'dato1_etichetta' => array( 'tipo' => 'text', 'etichetta' => 'Dato 1: etichetta', 'aiuto' => 'Vuoto = “Dislivello totale”.' ),
			'dato1_valore'    => array( 'tipo' => 'text', 'etichetta' => 'Dato 1: valore', 'aiuto' => 'Es. 500 m D+' ),
			'dato2_etichetta' => array( 'tipo' => 'text', 'etichetta' => 'Dato 2: etichetta', 'aiuto' => 'Vuoto = “Lunghezza totale”.' ),
			'dato2_valore'    => array( 'tipo' => 'text', 'etichetta' => 'Dato 2: valore', 'aiuto' => 'Es. 15 km' ),
			'dato3_etichetta' => array( 'tipo' => 'text', 'etichetta' => 'Dato 3: etichetta', 'aiuto' => 'Vuoto = “Durata”.' ),
			'dato3_valore'    => array( 'tipo' => 'text', 'etichetta' => 'Dato 3: valore', 'aiuto' => 'Es. 2 ore' ),
			'mappa'           => array( 'tipo' => 'immagine', 'etichetta' => 'Mappa' ),
			'mappa_alt'       => array( 'tipo' => 'text', 'etichetta' => 'Descrizione della mappa (per chi non vede)' ),
			'descrizione_lunga' => array( 'tipo' => 'editor', 'etichetta' => 'Descrizione dell’itinerario (sotto la mappa)' ),
			'citazione'       => array( 'tipo' => 'textarea', 'etichetta' => 'Frase o citazione' ),
			'voce1_titolo'    => array( 'tipo' => 'text', 'etichetta' => 'Fisarmonica, voce 1: titolo', 'aiuto' => 'Vuoto = “Destinazioni incluse”.' ),
			'voce1_testo'     => array( 'tipo' => 'editor', 'etichetta' => 'Fisarmonica, voce 1: testo' ),
			'voce2_titolo'    => array( 'tipo' => 'text', 'etichetta' => 'Fisarmonica, voce 2: titolo', 'aiuto' => 'Vuoto = “Partenza e arrivo”.' ),
			'voce2_testo'     => array( 'tipo' => 'editor', 'etichetta' => 'Fisarmonica, voce 2: testo' ),
			'voce3_titolo'    => array( 'tipo' => 'text', 'etichetta' => 'Fisarmonica, voce 3: titolo', 'aiuto' => 'Vuoto = “Dettagli aggiuntivi”.' ),
			'voce3_testo'     => array( 'tipo' => 'editor', 'etichetta' => 'Fisarmonica, voce 3: testo' ),
			'racconto'        => array( 'tipo' => 'editor', 'etichetta' => 'Racconto (accanto alla fisarmonica)' ),
			'fascia_immagine' => array( 'tipo' => 'immagine', 'etichetta' => 'Fascia fotografica: immagine', 'aiuto' => 'Facoltativa: foto a tutta larghezza con un testo sopra, dopo la mappa.' ),
			'fascia_testo'    => array( 'tipo' => 'textarea', 'etichetta' => 'Fascia fotografica: testo' ),
			'foto_extra'      => array( 'tipo' => 'immagine', 'etichetta' => 'Foto verticale dopo la fascia', 'aiuto' => 'Facoltativa.' ),
			'foto_extra_alt'  => array( 'tipo' => 'text', 'etichetta' => 'Descrizione della foto verticale' ),
			'crediti_foto'    => array( 'tipo' => 'textarea', 'etichetta' => 'Crediti delle foto', 'html' => true ),
			'descrizione'     => array( 'tipo' => 'textarea', 'etichetta' => 'Descrizione per Google', 'aiuto' => 'Ignorata se usi un plugin SEO.' ),
		),
	);
}

/** Valore di un campo. Usato dal tema. */
function fr_campo( $nome, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return get_post_meta( $post_id, '_fr_' . $nome, true );
}

/** ID delle immagini della galleria, nell'ordine scelto. */
function fr_galleria( $post_id = null ) {
	$v = fr_campo( 'galleria', $post_id );
	return array_values( array_filter( array_map( 'absint', explode( ',', (string) $v ) ) ) );
}

/* Registrazione dei metadati (visibili anche via REST, per usi futuri). */
add_action( 'init', function () {
	foreach ( fr_definizione_campi() as $tipo => $gruppo ) {
		foreach ( $gruppo['campi'] as $nome => $c ) {
			register_post_meta( $tipo, '_fr_' . $nome, array(
				'type'          => in_array( $c['tipo'], array( 'number', 'immagine' ), true ) ? 'integer' : 'string',
				'single'        => true,
				'show_in_rest'  => true,
				'auth_callback' => function () {
					return current_user_can( 'edit_posts' );
				},
			) );
		}
	}
} );

add_action( 'add_meta_boxes', function () {
	foreach ( fr_definizione_campi() as $tipo => $gruppo ) {
		add_meta_box( 'fr-campi', $gruppo['titolo'], 'fr_meta_box', $tipo, 'normal', 'page' === $tipo ? 'low' : 'high', array( 'tipo' => $tipo ) );
	}
} );

function fr_meta_box( $post, $box ) {
	$def = fr_definizione_campi()[ $box['args']['tipo'] ];
	wp_nonce_field( 'fr_salva_campi', 'fr_campi_nonce' );
	echo '<div class="fr-campi">';
	foreach ( $def['campi'] as $nome => $c ) {
		$id     = 'fr_' . $nome;
		$valore = get_post_meta( $post->ID, '_fr_' . $nome, true );
		echo '<div class="fr-campo fr-campo--' . esc_attr( $c['tipo'] ) . '">';
		echo '<label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $c['etichetta'] ) . '</strong></label>';
		switch ( $c['tipo'] ) {
			case 'number':
				printf( '<input type="number" min="1" max="99" id="%1$s" name="fr[%2$s]" value="%3$s" class="small-text">', esc_attr( $id ), esc_attr( $nome ), esc_attr( $valore ) );
				break;
			case 'text':
				printf( '<input type="text" id="%1$s" name="fr[%2$s]" value="%3$s" class="widefat">', esc_attr( $id ), esc_attr( $nome ), esc_attr( $valore ) );
				break;
			case 'textarea':
				printf( '<textarea id="%1$s" name="fr[%2$s]" rows="3" class="widefat">%3$s</textarea>', esc_attr( $id ), esc_attr( $nome ), esc_textarea( $valore ) );
				break;
			case 'url':
				printf(
					'<span class="fr-url"><input type="url" id="%1$s" name="fr[%2$s]" value="%3$s" class="widefat"> <button type="button" class="button fr-scegli-file" data-target="%1$s">Scegli file</button></span>',
					esc_attr( $id ), esc_attr( $nome ), esc_attr( $valore )
				);
				break;
			case 'editor':
				wp_editor( $valore, $id, array(
					'textarea_name' => 'fr[' . $nome . ']',
					'textarea_rows' => 5,
					'media_buttons' => false,
					'teeny'         => true,
				) );
				break;
			case 'immagine':
				$src = $valore ? wp_get_attachment_image_url( (int) $valore, 'medium' ) : '';
				printf(
					'<div class="fr-immagine-singola"><img src="%1$s" alt=""%4$s><input type="hidden" id="%2$s" name="fr[%3$s]" value="%5$s"> <button type="button" class="button fr-immagine-singola__scegli">Scegli immagine</button> <button type="button" class="button-link fr-immagine-singola__togli">Togli</button></div>',
					esc_url( $src ), esc_attr( $id ), esc_attr( $nome ), $src ? '' : ' hidden', $valore ? (int) $valore : ''
				);
				break;
			case 'galleria':
				$ids = array_filter( array_map( 'absint', explode( ',', (string) $valore ) ) );
				echo '<div class="fr-galleria" data-input="' . esc_attr( $id ) . '">';
				printf( '<input type="hidden" id="%1$s" name="fr[%2$s]" value="%3$s">', esc_attr( $id ), esc_attr( $nome ), esc_attr( implode( ',', $ids ) ) );
				echo '<ul class="fr-galleria__lista">';
				foreach ( $ids as $img ) {
					$src = wp_get_attachment_image_url( $img, 'thumbnail' );
					if ( $src ) {
						printf( '<li data-id="%1$d"><img src="%2$s" alt=""><button type="button" class="fr-galleria__togli" aria-label="Togli">&times;</button></li>', (int) $img, esc_url( $src ) );
					}
				}
				echo '</ul><button type="button" class="button fr-galleria__aggiungi">Aggiungi foto</button></div>';
				break;
		}
		if ( ! empty( $c['aiuto'] ) ) {
			echo '<p class="description">' . esc_html( $c['aiuto'] ) . '</p>';
		}
		echo '</div>';
	}
	echo '</div>';
}

add_action( 'save_post', function ( $post_id, $post ) {
	if ( ! isset( $_POST['fr_campi_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['fr_campi_nonce'] ), 'fr_salva_campi' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$defs = fr_definizione_campi();
	if ( empty( $defs[ $post->post_type ] ) ) {
		return;
	}
	$dati = isset( $_POST['fr'] ) && is_array( $_POST['fr'] ) ? wp_unslash( $_POST['fr'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanificati sotto, campo per campo
	foreach ( $defs[ $post->post_type ]['campi'] as $nome => $c ) {
		$v = isset( $dati[ $nome ] ) ? $dati[ $nome ] : '';
		switch ( $c['tipo'] ) {
			case 'number':
				$v = '' === $v ? '' : absint( $v );
				break;
			case 'immagine':
				$v = absint( $v ) ? absint( $v ) : '';
				break;
			case 'url':
				$v = esc_url_raw( trim( $v ) );
				break;
			case 'editor':
				$v = wp_kses_post( $v );
				break;
			case 'textarea':
				$v = ! empty( $c['html'] ) ? wp_kses_post( $v ) : sanitize_textarea_field( $v );
				break;
			case 'galleria':
				$v = implode( ',', array_filter( array_map( 'absint', explode( ',', $v ) ) ) );
				break;
			default:
				$v = sanitize_text_field( $v );
		}
		if ( '' === $v ) {
			delete_post_meta( $post_id, '_fr_' . $nome );
		} else {
			update_post_meta( $post_id, '_fr_' . $nome, $v );
		}
	}
}, 10, 2 );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! array_key_exists( $screen->post_type, fr_definizione_campi() ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'fr-campi', FR_CORE_URL . 'assets/campi.js', array( 'jquery', 'jquery-ui-sortable' ), FR_CORE_VERSION, true );
	wp_enqueue_style( 'fr-campi', FR_CORE_URL . 'assets/campi.css', array(), FR_CORE_VERSION );
} );
