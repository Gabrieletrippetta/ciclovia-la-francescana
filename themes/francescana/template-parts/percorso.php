<?php
/**
 * Itinerari d'ispirazione e Itinerari ad anello: stessa impaginazione (anelli/*.html, itinerari/*.html).
 * Campi: riquadro "Dati dell'itinerario" (plugin La Francescana – Contenuti).
 * Titolo = nome dell'itinerario, editor = presentazione, immagine in evidenza = testata e scheda.
 */

$id     = get_the_ID();
$tipo   = get_post_type();
$titolo = get_the_title();
$slug   = get_post_field( 'post_name', $id );
$sezione = 'anello' === $tipo ? 'Gli Itinerari ad anello' : 'Gli Itinerari d’Ispirazione';
$foto   = fr_galleria();
$loggato = is_user_logged_in();

$riquadro = function ( $n, $classe ) use ( $foto, $titolo, $loggato ) {
	$img = isset( $foto[ $n - 1 ] ) ? $foto[ $n - 1 ] : 0;
	if ( ! $img && ! $loggato ) {
		return '';
	}
	$url = $img ? wp_get_attachment_image_url( $img, 'fr-scheda' ) : '';
	$alt = $img ? fr_alt( $img, "Foto $n di $titolo" ) : "Foto $n (da caricare)";
	return sprintf( '<div class="media %1$s"%2$s role="img" aria-label="%3$s"></div>', esc_attr( $classe ), fr_sfondo( $url ), esc_attr( $alt ) );
};
$immagine = function ( $campo, $misura = 'fr-testata' ) {
	$v = (int) fr_campo( $campo );
	return $v ? wp_get_attachment_image_url( $v, $misura ) : '';
};
$copertina = fr_copertina( null, 'fr-testata' );
$video     = fr_campo( 'video' );
$intro     = fr_campo( 'testata_intro' );
?>
<!-- ============ HERO ============ -->
<section class="hero-pagina media hero-pagina--basso<?php echo $video ? ' hero-pagina--video' : ''; ?>"<?php echo fr_sfondo( $copertina ); // phpcs:ignore ?>>
  <?php if ( $video ) : ?>
  <video class="bg-video" autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( $copertina ); ?>" aria-hidden="true">
    <source src="<?php echo esc_url( $video ); ?>" type="video/mp4">
  </video>
  <?php endif; ?>
  <div class="container">
    <h1 class="hero-pagina__titolo" data-animate="fadeInUp"><?php echo esc_html( fr_campo( 'testata_titolo' ) ? fr_campo( 'testata_titolo' ) : $sezione ); ?></h1>
    <?php if ( $intro ) : ?>
    <p class="hero-pagina__intro" data-animate="fadeInUp" data-delay="200"><?php echo nl2br( esc_html( $intro ) ); ?></p>
    <?php endif; ?>
  </div>
</section>

<section class="blocco bg-chiaro filigrana filigrana--dx" id="<?php echo esc_attr( $slug ); ?>">
  <div class="container">
    <div class="row g-4 align-items-end">
      <div class="col-lg-5" data-animate="fadeInLeft">
        <h2 class="titolo-sezione text-nero mb-1"><?php echo esc_html( $titolo ); ?></h2>
        <?php
        $sottotitolo = fr_campo( 'sottotitolo' );
        if ( $sottotitolo ) {
            echo '<p class="mb-3">' . esc_html( $sottotitolo ) . '</p>';
        } elseif ( $loggato ) {
            echo '<p class="mb-3 da-completare">Sottotitolo da inserire</p>';
        }
        $testo = trim( get_the_content() ) ? apply_filters( 'the_content', get_the_content() ) : '';
        fr_testo_o_segnaposto( $testo ? '<div class="testo-lungo">' . $testo . '</div>' : '', 'Presentazione da inserire.' );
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

<?php
$dati = array(
	array( fr_campo( 'dato1_etichetta' ) ? fr_campo( 'dato1_etichetta' ) : 'Dislivello totale', fr_campo( 'dato1_valore' ) ),
	array( fr_campo( 'dato2_etichetta' ) ? fr_campo( 'dato2_etichetta' ) : 'Lunghezza totale', fr_campo( 'dato2_valore' ) ),
	array( fr_campo( 'dato3_etichetta' ) ? fr_campo( 'dato3_etichetta' ) : 'Durata', fr_campo( 'dato3_valore' ) ),
);
$ha_dati = array_filter( array_column( $dati, 1 ) );
if ( $ha_dati || $loggato ) :
?>
<div class="dati dati--riga">
  <?php foreach ( $dati as $d ) : if ( ! $d[1] && ! $loggato ) { continue; } ?>
  <div class="dato"><span class="dato__etichetta"><?php echo esc_html( $d[0] ); ?></span><span class="dato__valore"><?php echo esc_html( $d[1] ? $d[1] : '—' ); ?></span></div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<section class="blocco bg-chiaro">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-8" data-animate="fadeInUp">
        <?php
        $mappa = $immagine( 'mappa' );
        if ( $mappa || $loggato ) :
        ?>
        <div class="media foto--orizzontale mb-4"<?php echo fr_sfondo( $mappa ); // phpcs:ignore ?> role="img" aria-label="<?php echo esc_attr( fr_campo( 'mappa_alt' ) ? fr_campo( 'mappa_alt' ) : 'Mappa di ' . $titolo ); ?>"></div>
        <?php endif; ?>
        <?php
        $descr = (string) fr_campo( 'descrizione_lunga' );
        fr_testo_o_segnaposto( trim( wp_strip_all_tags( $descr ) ) ? '<div class="testo-lungo">' . wpautop( $descr ) . '</div>' : '', 'Descrizione dell’itinerario da inserire.', 'p', '' );
        $citazione = fr_campo( 'citazione' );
        if ( $citazione ) :
        ?>
        <hr class="my-4" style="max-width:320px;opacity:1">
        <p class="citazione testo-lungo mb-0"><?php echo nl2br( esc_html( $citazione ) ); ?></p>
        <?php endif; ?>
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
      </div>
    </div>
  </div>
</section>

<?php $fascia = $immagine( 'fascia_immagine' ); if ( $fascia || fr_campo( 'fascia_testo' ) ) : ?>
<section class="hero-pagina hero-pagina--basso media" style="<?php echo $fascia ? "background-image:url('" . esc_url( $fascia ) . "');" : ''; ?>min-height:60vh">
  <div class="container">
    <?php if ( fr_campo( 'fascia_testo' ) ) : ?>
    <p class="hero-pagina__intro mb-0" data-animate="fadeInUp"><?php echo nl2br( esc_html( fr_campo( 'fascia_testo' ) ) ); ?></p>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php $extra = $immagine( 'foto_extra', 'fr-scheda' ); if ( $extra ) : ?>
<section class="blocco bg-chiaro filigrana filigrana--sx">
  <div class="container">
    <div class="row">
      <div class="col-md-6 col-lg-5" data-animate="fadeInLeft"><div class="media foto--verticale"<?php echo fr_sfondo( $extra ); // phpcs:ignore ?> role="img" aria-label="<?php echo esc_attr( fr_campo( 'foto_extra_alt' ) ); ?>"></div></div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ DETTAGLI ============ -->
<section class="blocco bg-crema" id="itinerario">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-6" data-animate="fadeInLeft">
        <h2 class="titolo-pagina text-nero mb-4">Itinerario</h2>
        <div class="accordion fisarmonica" id="fisarmonica-<?php echo esc_attr( $slug ); ?>">
          <?php
          $titoli = array( 1 => 'Destinazioni incluse', 2 => 'Partenza e arrivo', 3 => 'Dettagli aggiuntivi' );
          foreach ( $titoli as $n => $predefinito ) :
              $html = (string) fr_campo( "voce{$n}_testo" );
              if ( '' === trim( wp_strip_all_tags( $html ) ) && ! $loggato ) {
                  continue;
              }
              $t   = fr_campo( "voce{$n}_titolo" ) ? fr_campo( "voce{$n}_titolo" ) : $predefinito;
              $hid = esc_attr( $slug . '-' . $n );
          ?>
          <div class="accordion-item">
            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $hid; // phpcs:ignore ?>" aria-expanded="false" aria-controls="<?php echo $hid; // phpcs:ignore ?>"><?php echo esc_html( $t ); ?></button></h3>
            <div id="<?php echo $hid; // phpcs:ignore ?>" class="accordion-collapse collapse" data-bs-parent="#fisarmonica-<?php echo esc_attr( $slug ); ?>"><div class="accordion-body"><?php fr_testo_o_segnaposto( wpautop( $html ), 'Da completare.' ); ?></div></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-5 offset-lg-1" data-animate="fadeInRight" data-delay="150">
        <?php fr_testo_o_segnaposto( wpautop( (string) fr_campo( 'racconto' ) ), 'Racconto dell’itinerario da inserire.' ); ?>
      </div>
    </div>
  </div>
</section>

<!-- ============ GLI ALTRI ============ -->
<?php
$tutti = get_posts( array(
	'post_type'      => $tipo,
	'posts_per_page' => -1,
	'orderby'        => 'menu_order title',
	'order'          => 'ASC',
) );
?>
<section class="blocco bg-crema pt-0">
  <div class="container">
    <h2 class="titolo-sezione text-nero mb-4"><?php echo esc_html( $sezione ); ?></h2>
    <div class="row g-4 altri-itinerari">
      <?php foreach ( $tutti as $p ) : $corrente = (int) $p->ID === (int) $id; ?>
      <div class="col-md-4"><a <?php echo $corrente ? 'class="is-corrente" aria-current="page"' : 'href="' . esc_url( get_permalink( $p ) ) . '"'; ?>><div class="media"<?php echo fr_sfondo( fr_copertina( $p, 'fr-scheda' ) ); // phpcs:ignore ?> aria-hidden="true"></div><span><?php echo esc_html( get_the_title( $p ) ); ?></span></a></div>
      <?php endforeach; ?>
    </div>
    <?php $crediti = trim( (string) fr_campo( 'crediti_foto' ) ); if ( $crediti ) : ?>
    <p class="crediti-foto">Foto: <?php echo wp_kses_post( $crediti ); ?></p>
    <?php endif; ?>
  </div>
</section>
