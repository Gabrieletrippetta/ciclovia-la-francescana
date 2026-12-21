<?php
/**
 * Home: generato da index.html del sito statico.
 * Testi, link e immagini sono campi modificabili dalla pagina in bacheca (inc/schemi/home.json
 * contiene i valori originali). Qui si cambia solo l'impaginazione.
 */
get_header();
fr_usa_schema( 'home', (int) get_option( 'page_on_front' ) );
?>
<?php if ( fr_mostra( 'mostra_01' ) ) : ?>
<!-- ============ HERO (video) ============ -->
<section class="hero">
<video autoplay="" class="bg-video" loop="" muted="" playsinline="" poster="<?php fr_img_e( '01_01' ); ?>" preload="metadata">
<?php if ( fr_valore( 'video_hero' ) ) : ?><source src="<?php fr_u( 'video_hero' ); ?>" type="video/mp4"/><?php endif; ?>
</video>
<div class="hero__overlay"></div>
<h1 class="hero__title animate__animated animate__fadeInUp"><?php fr_t( '01_02' ); ?></h1>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_02' ) ) : ?>
<!-- ============ STRISCIA FOTO ============ -->
<section class="photo-strip">
<div class="row g-2 g-md-3 m-0">
<div class="col-7 p-0 pe-1 pe-md-2"><div aria-label="<?php fr_alt_e( '02_02' ); ?>" class="media ratio-strip" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '02_01' ); ?>')"></div></div>
<div class="col-5 p-0 ps-1 ps-md-2"><div aria-label="<?php fr_alt_e( '02_04' ); ?>" class="media ratio-strip" data-animate="fadeIn" data-delay="150" role="img" style="background-image:url('<?php fr_img_e( '02_03' ); ?>')"></div></div>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_03' ) ) : ?>
<!-- ============ IL PERCORSO ============ -->
<section class="percorso media media--section" id="percorso" style="background-image:url('<?php fr_img_e( '03_01' ); ?>')">
<div class="container position-relative py-5">
<h2 class="display-title text-white mb-4" data-animate="fadeInLeft"><?php fr_t( '03_02' ); ?></h2>
<p class="lead-text text-white col-lg-10" data-animate="fadeInUp" data-delay="150"><?php fr_t( '03_03' ); ?></p>
<a class="btn btn-fr btn-fr--su-scuro mt-3" data-animate="fadeInUp" data-delay="300" href="<?php fr_u( '03_05' ); ?>"><?php fr_t( '03_04' ); ?></a>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_04' ) ) : ?>
<!-- ============ MAPPA + ALTIMETRIA (interattive, collegate) ============ -->
<section class="mappa bg-grigio py-5<?php fr_filigrana( 'filigrana_04' ); ?>" id="mappa">
<div class="container">
<img alt="" class="tau-logo tau-logo--dark mb-4" height="598" src="<?php fr_asset_e( 'assets/img/logo/logo-ciclovia-nero-600.png' ); ?>" width="600"/>
<div class="row g-4">
<div class="col-md-6" data-animate="fadeInUp">
<p class="visually-hidden" id="mappa-desc"><?php fr_t( '04_01' ); ?></p>
<div class="map-wrap mb-3" id="map-wrap">
<!-- data-gpx: percorso del tracciato. Finché il file non c'è, viene mostrato un tracciato dimostrativo -->
<div aria-describedby="mappa-desc" aria-label="Mappa interattiva del percorso" class="mappa-percorso" data-gpx="<?php fr_asset_e( 'assets/gpx/la-francescana.gpx' ); ?>" id="mappa-percorso" role="region"></div>
<button class="map-close btn btn-dark btn-square btn-sm" hidden="" id="map-close" type="button"><?php fr_t( '04_02' ); ?></button>
</div>
<div class="text-center">
<a class="btn btn-fr" href="<?php fr_u( '04_04' ); ?>"><?php fr_t( '04_03' ); ?></a>
</div>
</div>
<div class="col-md-6" data-animate="fadeInUp" data-delay="150">
<div class="altimetria-box mb-3">
<div class="alt-head"><?php fr_t( '04_05' ); ?></div>
<div aria-label="Profilo altimetrico interattivo" class="altimetria" id="altimetria" role="img"></div>
<p class="alt-info mb-0" id="alt-info"><?php fr_t( '04_06' ); ?></p>
</div>
<div class="text-center">
<a class="btn btn-fr" download="" href="<?php fr_u( '04_08' ); ?>"><?php fr_t( '04_07' ); ?></a>
</div>
<p class="alt-demo small text-center mb-0" hidden="" id="alt-demo"><?php fr_t( '04_09' ); ?></p>
</div>
</div>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_05' ) ) : ?>
<!-- ============ LE TAPPE (scorrimento orizzontale) ============ -->
<section class="tappe py-5<?php fr_filigrana( 'filigrana_05' ); ?>" id="tappe">
<div class="container">
<div class="d-flex align-items-end justify-content-between mb-4">
<h2 class="display-title mb-0" data-animate="fadeInLeft"><?php fr_t( '05_01' ); ?></h2>
<div class="tappe-nav" data-animate="fadeIn">
<button aria-controls="tappe-track" aria-label="Tappe precedenti" class="tappe-btn" data-dir="-1" type="button">←</button>
<button aria-controls="tappe-track" aria-label="Tappe successive" class="tappe-btn" data-dir="1" type="button">→</button>
</div>
</div>
<?php get_template_part( 'template-parts/tappe-home' ); ?>
<?php fr_crediti_copertine(); ?>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_06' ) ) : ?>
<!-- ============ ITINERARI D'ISPIRAZIONE (video) ============ -->
<section class="itinerari py-5" id="itinerari">
<div class="container-fluid px-0<?php fr_filigrana( 'filigrana_06' ); ?>">
<img alt="" class="tau-logo tau-logo--dark ms-3 ms-md-4 mb-3" height="598" src="<?php fr_asset_e( 'assets/img/logo/logo-ciclovia-nero-600.png' ); ?>" width="600"/>
<div class="row g-0 align-items-center">
<div class="col-lg-7" data-animate="fadeInLeft">
<div class="video-frame">
<video autoplay="" class="inline-video" loop="" muted="" playsinline="" poster="<?php fr_img_e( '06_01' ); ?>" preload="metadata">
<?php if ( fr_valore( 'video_itinerari' ) ) : ?><source src="<?php fr_u( 'video_itinerari' ); ?>" type="video/mp4"/><?php endif; ?>
</video>
<p class="video-caption"><?php fr_t( '06_02' ); ?></p>
</div>
</div>
<div class="col-lg-5 px-4 px-lg-5 pt-4 pt-lg-0" data-animate="fadeInRight" data-delay="150">
<h2 class="display-title display-title--sm mb-3"><?php fr_t( '06_03' ); ?></h2>
<p class="small-text"><?php fr_t( '06_04' ); ?></p>
<p class="small-text"><?php fr_t( '06_05' ); ?></p>
<a class="btn btn-fr" href="<?php fr_u( '06_07' ); ?>"><?php fr_t( '06_06' ); ?></a>
</div>
</div>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_07' ) ) : ?>
<!-- ============ I SEGNALI DELLA CICLOVIA ============
     Tre immagini con didascalia. Testi e foto: Pagine › Home › "I segnali della ciclovia". -->
<section class="segnali py-5<?php fr_filigrana( 'filigrana_07' ); ?>" id="segnali">
<div class="container">
<h2 class="display-title display-title--sm text-center mb-4" data-animate="fadeInDown"><?php fr_t( 'segnali_01' ); ?></h2>
<ul class="row g-3 g-md-4 list-unstyled mb-0">
<?php for ( $n = 1; $n <= 3; $n++ ) : ?>
<li class="col-md-4" data-animate="fadeInUp" data-delay="<?php echo (int) ( ( $n - 1 ) * 150 ); ?>">
<div class="media ratio-tappa mb-2" role="img" aria-label="<?php fr_alt_e( "segnali_{$n}_alt" ); ?>" style="background-image:url('<?php fr_img_e( "segnali_{$n}_img" ); ?>')"></div>
<h3 class="tappa-label text-uppercase mb-0"><?php fr_t( "segnali_{$n}_titolo" ); ?></h3>
</li>
<?php endfor; ?>
</ul>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_08' ) ) : ?>
<!-- ============ ABITA ============ -->
<section class="abita py-5<?php fr_filigrana( 'filigrana_08' ); ?>" id="abita">
<div class="container">
<h2 class="abita__title text-center" data-animate="fadeInDown"><?php fr_t( '07_01' ); ?></h2>
<p class="abita__sub text-center mt-3 mb-0"><?php fr_t( '07_02' ); ?></p>
<div class="row g-3 align-items-center mt-2">
<div class="col-6 col-md-3 order-2 order-md-1">
<ul class="list-unstyled comuni" data-animate="fadeInLeft">
<li><a href="<?php fr_u( '07_04' ); ?>"><?php fr_t( '07_03' ); ?></a></li>
<li><a href="<?php fr_u( '07_06' ); ?>"><?php fr_t( '07_05' ); ?></a></li>
<li><a href="<?php fr_u( '07_08' ); ?>"><?php fr_t( '07_07' ); ?></a></li>
<li><a href="<?php fr_u( '07_10' ); ?>"><?php fr_t( '07_09' ); ?></a></li>
<li><a href="<?php fr_u( '07_12' ); ?>"><?php fr_t( '07_11' ); ?></a></li>
<li><a href="<?php fr_u( '07_14' ); ?>"><?php fr_t( '07_13' ); ?></a></li>
</ul>
</div>
<div class="col-12 col-md-6 order-1 order-md-2 position-relative" data-animate="zoomIn">
<video aria-label="<?php fr_alt_e( 'video_abita_alt' ); ?>" autoplay="" class="abita__video" loop="" muted="" playsinline="" poster="<?php fr_img_e( '07_15' ); ?>" preload="metadata">
<?php if ( fr_valore( 'video_abita' ) ) : ?><source src="<?php fr_u( 'video_abita' ); ?>" type="video/mp4"/><?php endif; ?>
</video>
</div>
<div class="col-6 col-md-3 order-3">
<ul class="list-unstyled comuni" data-animate="fadeInRight">
<li><a href="<?php fr_u( '07_17' ); ?>"><?php fr_t( '07_16' ); ?></a></li>
<li><a href="<?php fr_u( '07_19' ); ?>"><?php fr_t( '07_18' ); ?></a></li>
<li><a href="<?php fr_u( '07_21' ); ?>"><?php fr_t( '07_20' ); ?></a></li>
<li><a href="<?php fr_u( '07_23' ); ?>"><?php fr_t( '07_22' ); ?></a></li>
<li><a href="<?php fr_u( '07_25' ); ?>"><?php fr_t( '07_24' ); ?></a></li>
<li><a href="<?php fr_u( '07_27' ); ?>"><?php fr_t( '07_26' ); ?></a></li>
</ul>
</div>
</div>
<p class="abita__cta text-center mt-4 mb-0" data-animate="fadeInUp"><a href="<?php fr_u( '07_29' ); ?>"><?php fr_t( '07_28' ); ?></a></p>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_09' ) ) : ?>
<!-- ============ LE COMUNITÀ ============ -->
<section class="comunita<?php fr_filigrana( 'filigrana_09' ); ?>" id="comunita">
<div class="media media--section comunita__hero" style="background-image:url('<?php fr_img_e( '08_01' ); ?>')">
<div class="container position-relative">
<h2 class="display-title text-white" data-animate="fadeInLeft"><?php fr_t( '08_02' ); ?></h2>
</div>
</div>
<div class="bg-terracotta py-4">
<div class="container">
<p class="text-white small-text mb-3" data-animate="fadeInUp"><?php fr_t( '08_03' ); ?></p>
<a class="btn btn-fr btn-fr--su-scuro" href="<?php fr_u( '08_05' ); ?>"><?php fr_t( '08_04' ); ?></a>
</div>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_10' ) ) : ?>
<!-- ============ NOTIZIE ============ -->
<section class="notizie py-5<?php fr_filigrana( 'filigrana_10' ); ?>" id="notizie">
<div class="container">
<div class="row g-3">
<div class="col-6 col-md-3" data-animate="fadeInUp">
<?php fr_riquadro_notizia( 0, 'ratio-sq', fr_img( '09_01' ), fr_testo_alt( '09_02' ) ); ?>
</div>
<div class="col-6 col-md-3 align-self-end" data-animate="fadeInUp" data-delay="100">
<h2 class="display-title display-title--sm mb-2"><?php fr_t( '09_03' ); ?></h2>
<p class="small-text mb-0"><?php fr_t( '09_04' ); ?></p>
</div>
<div class="col-6 col-md-3" data-animate="fadeInUp" data-delay="200">
<?php fr_riquadro_notizia( 1, 'ratio-tall', fr_img( '09_05' ), fr_testo_alt( '09_06' ) ); ?>
</div>
<div class="col-6 col-md-3" data-animate="fadeInUp" data-delay="300">
<p class="small-text"><?php fr_t( '09_07' ); ?></p>
<?php fr_riquadro_notizia( 2, 'ratio-sq', fr_img( '09_08' ), fr_testo_alt( '09_09' ) ); ?>
</div>
<div class="col-6 col-md-3" data-animate="fadeInUp">
<?php fr_riquadro_notizia( 3, 'ratio-tall', fr_img( '09_10' ), fr_testo_alt( '09_11' ) ); ?>
</div>
<div class="col-6 col-md-6" data-animate="fadeInUp" data-delay="100">
<?php fr_riquadro_notizia( 4, 'ratio-wide', fr_img( '09_12' ), fr_testo_alt( '09_13' ) ); ?>
</div>
<div class="col-12 col-md-3 d-flex align-items-end justify-content-md-end" data-animate="fadeInUp" data-delay="200">
<a class="btn btn-fr" href="<?php fr_u( '09_15' ); ?>"><?php fr_t( '09_14' ); ?></a>
</div>
</div>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_11' ) ) : ?>
<!-- ============ BACHECA DEI SORRISI (video con audio) ============ -->
<section class="sorrisi pb-5<?php fr_filigrana( 'filigrana_11' ); ?>" id="sorrisi">
<div class="container text-center">
<h2 class="display-title mb-4" data-animate="fadeInDown"><?php fr_t( '10_01' ); ?></h2>
<div class="sorrisi__video mx-auto" data-animate="zoomIn">
<video class="inline-video" controls="" playsinline="" poster="<?php fr_img_e( '10_02' ); ?>" preload="metadata">
<?php if ( fr_valore( 'video_sorrisi' ) ) : ?><source src="<?php fr_u( 'video_sorrisi' ); ?>" type="video/mp4"/><?php endif; ?>
<!-- Sottotitoli (obbligatori per l'accessibilità se il video contiene parlato) -->
<?php if ( fr_valore( 'sottotitoli_sorrisi' ) ) : ?><track default="" kind="captions" label="Italiano" src="<?php fr_u( 'sottotitoli_sorrisi' ); ?>" srclang="it"/><?php endif; ?>
        Il tuo browser non supporta il video.
      </video>
</div>
<p class="small-text mt-3" data-animate="fadeInUp"><?php fr_t( '10_03' ); ?></p>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_12' ) ) : ?>
<!-- ============ GLI STRUMENTI ============ -->
<section class="strumenti media media--section py-5" id="strumenti" style="background-image:url('<?php fr_img_e( '11_01' ); ?>')">
<div class="container position-relative">
<div class="row g-4 g-lg-5">
<div class="col-lg-5" data-animate="fadeInLeft">
<p class="motto text-white mb-1"><?php fr_t( '11_02' ); ?></p>
<h2 class="display-title text-white mb-4"><?php fr_t( '11_03' ); ?></h2>
<p class="strumenti__claim"><?php fr_t( '11_04' ); ?></p>
<a class="btn btn-fr btn-fr--su-scuro" download="" href="<?php fr_u( '11_06' ); ?>"><?php fr_t( '11_05' ); ?></a>
</div>
<div class="col-lg-6 offset-lg-1 text-white small-text" data-animate="fadeInRight" data-delay="150">
<p><?php fr_t( '11_07' ); ?></p>
<p><?php fr_t( '11_08' ); ?></p>
<p><?php fr_t( '11_09' ); ?></p>
<a class="btn btn-fr btn-fr--su-scuro" href="#contatti"><?php fr_t( '11_10' ); ?></a>
</div>
</div>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_13' ) ) : ?>
<!-- ============ UN TIMBRO PER OGNI TAPPA ============ -->
<section class="timbri py-5<?php fr_filigrana( 'filigrana_13' ); ?>" id="timbri">
<div class="container">
<img alt="" class="tau-logo tau-logo--dark mb-3" height="598" src="<?php fr_asset_e( 'assets/img/logo/logo-ciclovia-nero-600.png' ); ?>" width="600"/>
<div class="row g-4 align-items-center">
<div class="col-md-4" data-animate="fadeInLeft">
<h2 class="display-title text-nero mb-3"><?php fr_t( '12_01' ); ?></h2>
<svg aria-hidden="true" class="waves" viewbox="0 0 200 60">
<path d="M0 10 Q25 0 50 10 T100 10 T150 10 T200 10"></path>
<path d="M0 25 Q25 15 50 25 T100 25 T150 25 T200 25"></path>
<path d="M0 40 Q25 30 50 40 T100 40 T150 40 T200 40"></path>
<path d="M0 55 Q25 45 50 55 T100 55 T150 55 T200 55"></path>
</svg>
</div>
<div class="col-md-4" data-animate="fadeInUp" data-delay="150">
<p class="small-text"><?php fr_t( '12_02' ); ?></p>
<a class="btn btn-fr" download="" href="<?php fr_u( '12_04' ); ?>"><?php fr_t( '12_03' ); ?></a>
</div>
<div class="col-md-4 text-center" data-animate="rotateIn" data-delay="300">
<img alt="<?php fr_alt_e( '12_06' ); ?>" class="stamp" height="598" loading="lazy" src="<?php fr_img_e( '12_05' ); ?>" width="600"/>
</div>
</div>
</div>
</section>
<?php endif; ?>
<?php if ( fr_mostra( 'mostra_14' ) ) : ?>
<!-- ============ IMMAGINE FINALE ============ -->
<section aria-label="<?php fr_alt_e( '13_02' ); ?>" class="media ratio-finale" role="img" style="background-image:url('<?php fr_img_e( '13_01' ); ?>')"></section>
<?php endif; ?>
<?php
get_footer();
