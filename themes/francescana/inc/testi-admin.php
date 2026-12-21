<?php
/**
 * Bacheca: riquadro "Testi e immagini" per le pagine con impaginazione propria.
 * Al posto dell'editor a blocchi compare un modulo con un campo per ogni testo, link e immagine,
 * raggruppati per sezione come nella pagina.
 */

defined( 'ABSPATH' ) || exit;

/* Pagine con schema: niente editor (il contenuto è nei campi), editor classico per il modulo. */
add_filter( 'use_block_editor_for_post', function ( $usa, $post ) {
	return fr_schema_del_post( $post ) ? false : $usa;
}, 10, 2 );

add_action( 'load-post.php', function () {
	$id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $id && fr_schema_del_post( $id ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
} );

add_action( 'add_meta_boxes_page', function ( $post ) {
	$nome = fr_schema_del_post( $post );
	if ( $nome ) {
		add_meta_box( 'fr-testi', 'Testi e immagini della pagina', 'fr_testi_meta_box', 'page', 'normal', 'high', array( 'schema' => $nome ) );
	}
} );

function fr_testi_meta_box( $post, $box ) {
	$schema = fr_schema( $box['args']['schema'] );
	$valori = (array) get_post_meta( $post->ID, '_fr_testi', true );
	wp_nonce_field( 'fr_salva_testi', 'fr_testi_nonce' );
	echo '<p class="description fr-testi__intro">Ogni campo parte dal testo originale. Puoi usare &lt;strong&gt;, &lt;em&gt;, &lt;br&gt; e link &lt;a href="…"&gt;. Se svuoti un campo, nella pagina resta vuoto. Le immagini si cambiano dalla Libreria media; “Ripristina” torna a quella originale.</p>';
	foreach ( $schema['gruppi'] as $i => $g ) {
		$nascosta = false;
		foreach ( $g['campi'] as $kk => $cc ) {
			if ( 'interruttore' === $cc['tipo'] && isset( $valori[ $kk ] ) && '0' === (string) $valori[ $kk ] ) {
				$nascosta = true;
			}
		}
		printf( '<details class="fr-testi__gruppo"%s><summary>%s <span>(%d)</span>%s</summary><div class="fr-testi__campi">', 0 === $i ? ' open' : '', esc_html( $g['nome'] ), count( $g['campi'] ), $nascosta ? ' <em class="fr-testi__nascosta">nascosta</em>' : '' );
		foreach ( $g['campi'] as $k => $c ) {
			$id    = 'fr_testo_' . $k;
			$nome  = 'fr_testi[' . $k . ']';
			$salvato = array_key_exists( $k, $valori );
			$pred  = fr_risolvi( $c['predefinito'] );
			echo '<div class="fr-testi__campo">';
			printf( '<label for="%s">%s</label>', esc_attr( $id ), esc_html( $c['etichetta'] ) );
			switch ( $c['tipo'] ) {
				case 'immagine':
					$att = $salvato ? (int) $valori[ $k ] : 0;
					$src = $att ? wp_get_attachment_image_url( $att, 'medium' ) : $pred;
					printf(
						'<div class="fr-immagine" data-predefinita="%4$s"><img src="%1$s" alt=""><input type="hidden" id="%2$s" name="%3$s" value="%5$s"><button type="button" class="button fr-immagine__scegli">Cambia immagine</button> <button type="button" class="button-link fr-immagine__ripristina">Ripristina</button></div>',
						esc_url( $src ), esc_attr( $id ), esc_attr( $nome ), esc_url( $pred ), $att ? (int) $att : ''
					);
					break;
				case 'video':
				case 'file':
					$v = $salvato ? $valori[ $k ] : $pred;
					printf(
						'<span class="fr-file"><input type="text" class="widefat code" id="%1$s" name="%2$s" value="%3$s"> <button type="button" class="button fr-file__scegli" data-tipo="%4$s" data-target="%1$s">Scegli dalla Libreria media</button></span>',
						esc_attr( $id ), esc_attr( $nome ), esc_attr( $v ), 'video' === $c['tipo'] ? 'video' : ''
					);
					if ( ! empty( $c['aiuto'] ) ) {
						echo '<p class="description">' . esc_html( $c['aiuto'] ) . '</p>';
					}
					break;
				case 'scelta':
					$v = $salvato ? $valori[ $k ] : $pred;
					printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $nome ) );
					foreach ( $c['opzioni'] as $val => $testo ) {
						printf( '<option value="%s"%s>%s</option>', esc_attr( $val ), selected( (string) $v, (string) $val, false ), esc_html( $testo ) );
					}
					echo '</select>';
					break;
				case 'interruttore':
					$v = $salvato ? $valori[ $k ] : $pred;
					printf(
						'<input type="hidden" name="%2$s" value="0"><label class="fr-interruttore"><input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s> %4$s</label>',
						esc_attr( $id ), esc_attr( $nome ), checked( '0' !== (string) $v, true, false ), 'Visibile ai visitatori (togli la spunta per nasconderla senza perdere i testi)'
					);
					break;
				case 'link':
					printf( '<input type="text" class="widefat code" id="%s" name="%s" value="%s">', esc_attr( $id ), esc_attr( $nome ), esc_attr( $salvato ? $valori[ $k ] : $pred ) );
					break;
				case 'riga':
					printf( '<input type="text" class="widefat" id="%s" name="%s" value="%s">', esc_attr( $id ), esc_attr( $nome ), esc_attr( $salvato ? $valori[ $k ] : $pred ) );
					break;
				default:
					$v = $salvato ? $valori[ $k ] : $pred;
					printf( '<textarea class="widefat" rows="%d" id="%s" name="%s">%s</textarea>', strlen( $v ) > 280 ? 6 : 3, esc_attr( $id ), esc_attr( $nome ), esc_textarea( $v ) );
			}
			echo '</div>';
		}
		echo '</div></details>';
	}
}

/** Confronto "a meno di spazi": un campo non toccato non viene salvato. */
function fr_testi_uguali( $a, $b ) {
	$n = function ( $s ) {
		return trim( preg_replace( '/\s+/u', ' ', (string) $s ) );
	};
	return $n( $a ) === $n( $b );
}

add_action( 'save_post_page', function ( $post_id ) {
	if ( ! isset( $_POST['fr_testi_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['fr_testi_nonce'] ), 'fr_salva_testi' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$nome = fr_schema_del_post( $post_id );
	if ( ! $nome ) {
		return;
	}
	$inviati = isset( $_POST['fr_testi'] ) && is_array( $_POST['fr_testi'] ) ? wp_unslash( $_POST['fr_testi'] ) : array(); // phpcs:ignore -- sanificati sotto
	$valori  = array();
	foreach ( fr_campi_schema( $nome ) as $k => $c ) {
		if ( ! array_key_exists( $k, $inviati ) ) {
			continue;
		}
		$v = $inviati[ $k ];
		if ( 'immagine' === $c['tipo'] ) {
			if ( absint( $v ) ) {
				$valori[ $k ] = absint( $v );
			}
			continue;
		}
		if ( 'scelta' === $c['tipo'] ) {
			$v = array_key_exists( (string) $v, $c['opzioni'] ) ? (string) $v : (string) $c['predefinito'];
			if ( $v !== (string) $c['predefinito'] ) {
				$valori[ $k ] = $v;
			}
			continue;
		}
		if ( 'interruttore' === $c['tipo'] ) {
			if ( '0' === (string) $v ) {
				$valori[ $k ] = '0';
			}
			continue;
		}
		if ( fr_testi_uguali( $v, fr_risolvi( $c['predefinito'] ) ) ) {
			continue; // invariato: resta il predefinito
		}
		$valori[ $k ] = in_array( $c['tipo'], array( 'link', 'video', 'file' ), true ) ? esc_url_raw( trim( $v ) ) : wp_kses_post( $v );
	}
	if ( $valori ) {
		update_post_meta( $post_id, '_fr_testi', wp_slash( $valori ) );
	} else {
		delete_post_meta( $post_id, '_fr_testi' );
	}
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! $id || ! fr_schema_del_post( $id ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'fr-testi-admin', get_theme_file_uri( 'js/admin-testi.js' ), array( 'jquery' ), FR_TEMA_VERSIONE, true );
	wp_enqueue_style( 'fr-testi-admin', get_theme_file_uri( 'css/admin-testi.css' ), array(), FR_TEMA_VERSIONE );
} );
