<?php
/**
 * Le Tappe: generato da tappe.html del sito statico.
 * Testi, link e immagini sono campi modificabili dalla pagina in bacheca (inc/schemi/tappe.json
 * contiene i valori originali). Qui si cambia solo l'impaginazione.
 */
get_header();
fr_usa_schema( 'tappe' );
?>
<!-- ============ HERO ============ -->
<section class="hero-pagina media<?php echo fr_valore( 'video_testata' ) ? ' hero-pagina--video' : ''; ?>" style="background-image:url('<?php fr_img_e( '01_01' ); ?>')">
<?php fr_video_sfondo( 'video_testata', '01_01' ); ?>
<div class="container">
<h1 class="hero-pagina__titolo" data-animate="fadeInUp"><?php fr_t( '01_02' ); ?></h1>
</div>
</section>
<section class="blocco--stretto filigrana filigrana--dx">
<div class="container">
<p class="testo-centrato mb-0" data-animate="fadeInUp"><?php fr_t( '02_01' ); ?></p>
</div>
</section>
<div aria-label="<?php fr_alt_e( '03_02' ); ?>" class="media foto--striscia" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '03_01' ); ?>')"></div>
<section class="blocco--stretto">
<div class="container">
<p class="testo-centrato mb-0" data-animate="fadeInUp"><?php fr_t( '04_01' ); ?></p>
</div>
</section>
<section class="blocco pt-0 filigrana filigrana--sx">
<div class="container">
<div class="row g-3 justify-content-center">
<div class="col-5 col-md-3" data-animate="fadeInUp"><div aria-label="<?php fr_alt_e( '05_02' ); ?>" class="media foto--verticale" role="img" style="background-image:url('<?php fr_img_e( '05_01' ); ?>')"></div></div>
<div class="col-5 col-md-3" data-animate="fadeInUp" data-delay="150"><div aria-label="<?php fr_alt_e( '05_04' ); ?>" class="media foto--verticale" role="img" style="background-image:url('<?php fr_img_e( '05_03' ); ?>')"></div></div>
</div>
</div>
</section>
<!-- ============ MAPPA + ALTIMETRIA ============ -->
<!-- Lo sfondo chiaro va a tutta larghezza; il contenuto sta nel container e,
     da lg in su, in una colonna da 10 centrata con justify-content-center -->
<section class="percorsi-mappa bg-chiaro py-md-4 py-lg-5" id="mappa">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-12">
<div class="row g-0">
<div class="col-md-3">
<div class="dati dati--colonna">
<div class="dato"><?php fr_t( '06_01' ); ?></div>
<div class="dato"><?php fr_t( '06_02' ); ?></div>
<div class="dato"><?php fr_t( '06_03' ); ?></div>
</div>
</div>
<div class="col-md-9">
<p class="visually-hidden" id="mappa-desc"><?php fr_t( '06_04' ); ?></p>
<div class="map-wrap" id="map-wrap">
<div aria-describedby="mappa-desc" aria-label="Mappa interattiva del percorso" class="mappa-percorso" data-gpx="<?php fr_asset_e( 'assets/gpx/la-francescana.gpx' ); ?>" id="mappa-percorso" role="region"></div>
<button class="map-close btn btn-dark btn-square btn-sm" hidden="" id="map-close" type="button"><?php fr_t( '06_05' ); ?></button>
</div>
</div>
</div>
<div class="altimetria-box mt-3">
<div class="alt-head"><?php fr_t( '06_06' ); ?></div>
<div aria-label="Profilo altimetrico interattivo" class="altimetria" id="altimetria" role="img"></div>
<p class="alt-info mb-0" id="alt-info"><?php fr_t( '06_07' ); ?></p>
</div>
<p class="alt-demo small text-center mt-2 mb-0" hidden="" id="alt-demo"><?php fr_t( '06_08' ); ?></p>
<div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
<button class="btn btn-fr" id="btn-esplora" type="button"><?php fr_t( '06_09' ); ?></button>
<a class="btn btn-fr" download="" href="<?php fr_u( '06_11' ); ?>"><?php fr_t( '06_10' ); ?></a>
</div>
</div>
</div>
</div>
</section>
<!-- ============ LE TAPPE ============ -->
<section class="tappe-schede" id="tappe">
<div class="container">
<div class="d-flex align-items-end justify-content-between mb-4">
<h2 class="titolo-sezione text-nero mb-0" data-animate="fadeInLeft"><?php fr_t( '07_01' ); ?></h2>
<div class="tappe-nav">
<button aria-controls="tappe-track" aria-label="Tappe precedenti" class="tappe-btn" data-dir="-1" type="button">←</button>
<button aria-controls="tappe-track" aria-label="Tappe successive" class="tappe-btn" data-dir="1" type="button">→</button>
</div>
</div>
<!-- km, salita (D+) e discesa (D−) calcolati dal GPX (assets/gpx/la-francescana.gpx) -->
<?php get_template_part( 'template-parts/tappe-schede' ); ?>

</div>
</section>
<?php
get_footer();
