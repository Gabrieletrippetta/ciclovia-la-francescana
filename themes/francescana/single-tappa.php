<?php
/**
 * Singola tappa: ricalca tappe/<tappa>.html del sito statico.
 * Campi: plugin "La Francescana – Contenuti" (riquadro "Dati della tappa" sotto l'editor).
 * I campi vuoti mostrano il segnaposto tratteggiato solo a chi è collegato.
 */

get_header();
the_post();

/* Testi comuni a tutte le tappe: Pagine › Le Tappe › "Testi comuni a tutte le pagine delle singole tappe". */
$pagina_tappe = get_page_by_path( 'tappe' );
fr_usa_schema( 'tappe', $pagina_tappe ? $pagina_tappe->ID : 0 );

$id        = get_the_ID();
$titolo    = get_the_title();
$num       = fr_numero_tappa( $id );
$slug      = get_post_field( 'post_name', $id );
$parti     = preg_split( '/\s+[–-]\s+/u', $titolo );
$partenza  = trim( $parti[0] );
$arrivo    = isset( $parti[1] ) ? trim( $parti[1] ) : '';
$copertina = fr_copertina( null, 'fr-testata' );
$foto      = fr_galleria();
$totale    = max( 1, count( fr_tappe() ) );
$km        = fr_campo( 'km' );
$salita    = fr_campo( 'salita' );
$discesa   = fr_campo( 'discesa' );
$gpx       = fr_campo( 'gpx' );

/** Markup del riquadro foto N (da 1). Stringa vuota se manca e chi guarda non è collegato. */
$riquadro = function ( $n, $classe ) use ( $foto, $titolo ) {
	$img = isset( $foto[ $n - 1 ] ) ? $foto[ $n - 1 ] : 0;
	if ( ! $img && ! is_user_logged_in() ) {
		return '';
	}
	$url = $img ? wp_get_attachment_image_url( $img, 'fr-scheda' ) : '';
	$alt = $img ? fr_alt( $img, "Foto $n della tappa $titolo" ) : "Foto $n della tappa (da caricare)";
	return sprintf( '<div class="media %1$s"%2$s role="img" aria-label="%3$s"></div>', esc_attr( $classe ), fr_sfondo( $url ), esc_attr( $alt ) );
};

/* Video della testata: campo "Video della testata" della tappa;
   in mancanza, assets/video/tappe/<slug>.mp4 (e .webm) nel tema, se esistono. */
$video = array();
if ( fr_campo( 'video' ) ) {
	$video['mp4'] = fr_campo( 'video' );
} else {
	foreach ( array( 'webm', 'mp4' ) as $est ) {
		$f = 'assets/video/tappe/' . $slug . '.' . $est;
		if ( file_exists( get_theme_file_path( $f ) ) ) {
			$video[ $est ] = fr_asset( $f );
		}
	}
}
?>
<!-- ============ HERO ============ -->
<section class="hero-pagina media hero-pagina--basso<?php echo $video ? ' hero-pagina--video' : ''; ?>"<?php echo fr_sfondo( $copertina ); // phpcs:ignore ?>>
  <?php if ( $video ) : ?>
  <video class="bg-video" autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( $copertina ); ?>" aria-hidden="true">
    <?php foreach ( $video as $est => $src ) : ?>
    <source src="<?php echo esc_url( $src ); ?>" type="video/<?php echo esc_attr( $est ); ?>">
    <?php endforeach; ?>
  </video>
  <?php endif; ?>
  <div class="container">
    <p class="hero-pagina__intro mt-0 mb-2" data-animate="fadeInUp">Tappa <?php echo esc_html( $num ); ?> di <?php echo esc_html( sprintf( '%02d', $totale ) ); ?></p>
    <h1 class="hero-pagina__titolo" data-animate="fadeInUp"><?php echo esc_html( $titolo ); ?></h1>
  </div>
</section>

<nav class="briciole container" aria-label="Sei qui">
  <ol>
    <li><a href="<?php fr_link_e( 'tappe.html' ); ?>"><?php fr_t( 'tappa_briciole' ); ?></a></li>
    <li aria-current="page">Tappa <?php echo esc_html( $num ); ?> · <?php echo esc_html( $titolo ); ?></li>
  </ol>
</nav>

<!-- ============ PRESENTAZIONE ============ -->
<section class="blocco bg-chiaro pt-4 filigrana filigrana--dx">
  <div class="container">
    <div class="row g-4 align-items-end">
      <div class="col-lg-5" data-animate="fadeInLeft">
        <h2 class="titolo-sezione text-nero mb-1"><?php echo esc_html( fr_campo( 'titolo_presentazione' ) ? fr_campo( 'titolo_presentazione' ) : 'Da ' . $partenza . ' a ' . $arrivo ); ?></h2>
        <?php
        $sottotitolo = fr_campo( 'sottotitolo' );
        if ( $sottotitolo ) {
            echo '<p class="mb-3">' . esc_html( $sottotitolo ) . '</p>';
        } elseif ( is_user_logged_in() ) {
            echo '<p class="mb-3 da-completare">Sottotitolo della tappa</p>';
        }
        $testo = trim( get_the_content() ) ? apply_filters( 'the_content', get_the_content() ) : '';
        fr_testo_o_segnaposto( $testo ? '<div class="tappa-testo">' . $testo . '</div>' : '', 'Testo di presentazione della tappa da inserire.' );
        ?>
      </div>
      <?php $f = $riquadro( 1, 'foto--verticale' ); if ( $f ) : ?>
      <div class="col-6 col-lg-3" data-animate="fadeInUp" data-delay="100"><?php echo $f; // phpcs:ignore ?></div>
      <?php endif; ?>
      <?php $f = $riquadro( 2, 'foto--orizzontale' ); if ( $f ) : ?>
      <div class="col-6 col-lg-4 align-self-start" data-animate="fadeInUp" data-delay="200"><?php echo $f; // phpcs:ignore ?></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php if ( $km || $salita || $discesa ) : ?>
<div class="dati dati--riga">
  <?php if ( $km ) : ?><div class="dato"><span class="dato__etichetta">Lunghezza</span><span class="dato__valore"><?php echo esc_html( $km ); ?></span></div><?php endif; ?>
  <?php if ( $salita ) : ?><div class="dato"><span class="dato__etichetta">Salita</span><span class="dato__valore"><?php echo esc_html( $salita ); ?></span></div><?php endif; ?>
  <?php if ( $discesa ) : ?><div class="dato"><span class="dato__etichetta">Discesa</span><span class="dato__valore"><?php echo esc_html( $discesa ); ?></span></div><?php endif; ?>
</div>
<?php endif; ?>

<!-- ============ MAPPA + ALTIMETRIA DELLA TAPPA ============ -->
<section class="blocco bg-chiaro percorsi-mappa" id="mappa">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-8" data-animate="fadeInUp">
        <p id="mappa-desc" class="visually-hidden">Tappa <?php echo esc_html( $num ); ?> di <?php echo esc_html( sprintf( '%02d', $totale ) ); ?>, da <?php echo esc_html( $partenza ); ?> a <?php echo esc_html( $arrivo ); ?><?php echo $km ? ': ' . esc_html( $km ) : ''; ?>. La mappa mostra la tappa evidenziata sull’intero anello della Ciclovia.</p>
        <div class="map-wrap mb-3" id="map-wrap">
          <div id="mappa-percorso" aria-describedby="mappa-desc" class="mappa-percorso" data-gpx="<?php fr_asset_e( 'assets/gpx/la-francescana.gpx' ); ?>" data-tappa="<?php echo (int) fr_campo( 'numero' ); ?>" role="region" aria-label="Mappa interattiva della tappa <?php echo esc_attr( $titolo ); ?>"></div>
          <button class="map-close btn btn-dark btn-square btn-sm" type="button" id="map-close" hidden>Chiudi &times;</button>
        </div>
        <div class="altimetria-box mb-3">
          <div class="alt-head">
            <span class="alt-title"><?php fr_t( 'tappa_altimetria' ); ?></span>
            <span class="alt-stats" id="alt-stats"></span>
          </div>
          <div id="altimetria" class="altimetria" role="img" aria-label="Profilo altimetrico dell'anello con la tappa <?php echo (int) fr_campo( 'numero' ); ?> evidenziata"></div>
          <p class="alt-info mb-0" id="alt-info"><?php fr_t( 'tappa_alt_info' ); ?></p>
        </div>
        <p class="alt-demo small text-center mb-0" id="alt-demo" hidden>Tracciato dimostrativo: verrà sostituito dal GPX ufficiale.</p>
        <div class="d-flex flex-wrap gap-3 mt-3">
          <button type="button" class="btn btn-fr" id="btn-esplora"><?php fr_t( 'tappa_btn_mappa' ); ?></button>
          <?php if ( $gpx ) : ?>
          <a href="<?php echo esc_url( $gpx ); ?>" class="btn btn-fr" download><?php fr_t( 'tappa_btn_gpx' ); ?></a>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="row g-3">
          <?php $f = $riquadro( 3, 'foto--orizzontale' ); if ( $f ) : ?>
          <div class="col-6 col-lg-12" data-animate="fadeInRight"><?php echo $f; // phpcs:ignore ?></div>
          <?php endif; ?>
          <?php $f = $riquadro( 4, 'foto--orizzontale' ); if ( $f ) : ?>
          <div class="col-6 col-lg-12" data-animate="fadeInRight" data-delay="150"><?php echo $f; // phpcs:ignore ?></div>
          <?php endif; ?>
        </div>
        <?php
        $citazione = fr_campo( 'citazione' );
        if ( $citazione || is_user_logged_in() ) :
        ?>
        <hr class="my-4" style="max-width:320px;opacity:1">
        <?php if ( $citazione ) : ?>
        <p class="citazione mb-0"><?php echo nl2br( esc_html( $citazione ) ); ?></p>
        <?php else : ?>
        <p class="citazione da-completare mb-0">Frase o citazione sulla tappa da inserire.</p>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- ============ LA TAPPA IN DETTAGLIO ============ -->
<?php
$voci = array(
	'partenza'      => array( 'Partenza e arrivo', 'Da completare: punti esatti di partenza e arrivo.' ),
	'cosa_incontri' => array( 'Cosa incontri', 'Da completare: luoghi e punti di interesse lungo la tappa.' ),
	'dettagli'      => array( 'Dettagli aggiuntivi', 'Da completare: fondo stradale, difficoltà, accessibilità, servizi.' ),
);
?>
<section class="blocco bg-crema" id="dettagli">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-6" data-animate="fadeInLeft">
        <h2 class="titolo-pagina text-nero mb-4"><?php fr_t( 'tappa_titolo_dettagli' ); ?></h2>
        <div class="accordion fisarmonica" id="fisarmonica-tappa">
          <?php
          $i = 0;
          foreach ( $voci as $campo => $v ) :
              $html = (string) fr_campo( $campo );
              if ( '' === trim( wp_strip_all_tags( $html ) ) && ! is_user_logged_in() ) {
                  continue;
              }
              $i++;
              $titolo_voce = fr_campo( $campo . '_titolo' ) ? fr_campo( $campo . '_titolo' ) : $v[0];
          ?>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#tappa-<?php echo (int) $i; ?>" aria-expanded="false" aria-controls="tappa-<?php echo (int) $i; ?>"><?php echo esc_html( $titolo_voce ); ?></button>
            </h3>
            <div id="tappa-<?php echo (int) $i; ?>" class="accordion-collapse collapse" data-bs-parent="#fisarmonica-tappa">
              <div class="accordion-body"><?php fr_testo_o_segnaposto( wpautop( $html ), $v[1] ); ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-5 offset-lg-1" data-animate="fadeInRight" data-delay="150">
        <?php $f = $riquadro( 5, 'foto--orizzontale mb-4' ); echo $f; // phpcs:ignore ?>
        <?php fr_testo_o_segnaposto( wpautop( (string) fr_campo( 'racconto' ) ), 'Racconto della tappa da inserire.' ); ?>
      </div>
    </div>
  </div>
</section>

<!-- ============ TAPPA PRECEDENTE / SUCCESSIVA ============ -->
<?php
$prec = fr_tappa_vicina( $id, -1 );
$succ = fr_tappa_vicina( $id, 1 );
$crediti = array();
$c = trim( (string) fr_campo( 'crediti_copertina' ) );
if ( $c ) {
	$crediti[] = 'Testata: ' . $c;
}
?>
<section class="blocco bg-crema pt-0">
  <div class="container">
    <?php if ( $prec || $succ ) : ?>
    <h2 class="titolo-sezione text-nero mb-4"><?php fr_t( 'tappa_continua' ); ?></h2>
    <div class="row g-4 altri-itinerari">
      <?php
      foreach ( array( 'Tappa precedente' => $prec, 'Tappa successiva' => $succ ) as $etichetta => $t ) :
          if ( ! $t ) {
              continue;
          }
          $tt = get_the_title( $t );
          $c  = trim( (string) fr_campo( 'crediti_copertina', $t->ID ) );
          if ( $c ) {
              $crediti[] = $etichetta . ': ' . $c;
          }
      ?>
      <div class="col-md-6"><a href="<?php echo esc_url( get_permalink( $t ) ); ?>"><div class="media "<?php echo fr_sfondo( fr_copertina( $t, 'fr-scheda' ) ); // phpcs:ignore ?> role="img" aria-label="Veduta di <?php echo esc_attr( fr_partenza( $tt ) ); ?>"></div>
        <span class="etichetta-prossimo"><?php fr_t( 'Tappa precedente' === $etichetta ? 'tappa_prec' : 'tappa_succ' ); ?></span><br><span>Tappa <?php echo esc_html( fr_numero_tappa( $t->ID ) ); ?> · <?php echo esc_html( $tt ); ?></span></a></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <p class="mt-4 mb-0"><a class="torna-su" href="<?php fr_link_e( 'tappe.html', '#tappe' ); ?>"><?php fr_t( 'tappa_tutte' ); ?></a></p>
    <?php if ( $crediti ) : ?>
    <p class="crediti-foto">Foto: <?php echo wp_kses_post( implode( ' · ', $crediti ) ); ?></p>
    <?php endif; ?>
  </div>
</section>
<?php
get_footer();
