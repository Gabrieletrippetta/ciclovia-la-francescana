<?php
/**
 * La Ciclovia: generato da la-ciclovia.html del sito statico.
 * Testi, link e immagini sono campi modificabili dalla pagina in bacheca (inc/schemi/la-ciclovia.json
 * contiene i valori originali). Qui si cambia solo l'impaginazione.
 */
get_header();
fr_usa_schema( 'la-ciclovia' );
?>
<!-- ============ HERO ============ -->
<section class="hero-pagina media" style="background-image:url('<?php fr_img_e( '01_01' ); ?>')">
<div class="container">
<h1 class="hero-pagina__titolo" data-animate="fadeInUp"><?php fr_t( '01_02' ); ?></h1>
</div>
</section>
<!-- Parco dell'Uomo -->
<section class="blocco filigrana filigrana--dx">
<div class="container">
<div class="row g-4 g-lg-5 align-items-center">
<div class="col-5 col-md-3 offset-md-1" data-animate="fadeInLeft">
<div aria-label="<?php fr_alt_e( '02_02' ); ?>" class="media foto--verticale" role="img" style="background-image:url('<?php fr_img_e( '02_01' ); ?>')"></div>
</div>
<div class="col-md-7" data-animate="fadeInUp" data-delay="150">
<p class="testo-lungo mb-0"><?php fr_t( '02_03' ); ?></p>
</div>
</div>
</div>
</section>
<div aria-label="<?php fr_alt_e( '03_02' ); ?>" class="media foto--panoramica" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '03_01' ); ?>')"></div>
<section class="blocco--stretto">
<div class="container">
<p class="testo-centrato mb-0" data-animate="fadeInUp"><?php fr_t( '04_01' ); ?></p>
</div>
</section>
<!-- Accessibilità -->
<section class="blocco filigrana filigrana--sx">
<div class="row g-4 g-lg-5 align-items-center m-0">
<div class="col-md-6 px-4 px-lg-5" data-animate="fadeInLeft" data-delay="150">
<p class="testo-lungo mb-0"><?php fr_t( '05_01' ); ?></p>
</div>
<div class="col-md-6 p-0" data-animate="fadeInRight">
<div aria-label="<?php fr_alt_e( '05_03' ); ?>" class="media foto--orizzontale" role="img" style="background-image:url('<?php fr_img_e( '05_02' ); ?>')"></div>
</div>
</div>
</section>
<div aria-label="<?php fr_alt_e( '06_02' ); ?>" class="media foto--panoramica" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '06_01' ); ?>')"></div>
<section class="blocco--stretto">
<div class="container">
<p class="testo-centrato mb-0" data-animate="fadeInUp"><?php fr_t( '07_01' ); ?></p>
</div>
</section>
<!-- Geografia del cuore -->
<section class="blocco filigrana filigrana--dx">
<div class="row g-4 g-lg-5 align-items-center m-0">
<div class="col-md-7 p-0" data-animate="fadeInLeft">
<div aria-label="<?php fr_alt_e( '08_02' ); ?>" class="media foto--orizzontale" role="img" style="background-image:url('<?php fr_img_e( '08_01' ); ?>')"></div>
</div>
<div class="col-md-5 px-4 px-lg-5" data-animate="fadeInRight" data-delay="150">
<p class="testo-lungo mb-0"><?php fr_t( '08_03' ); ?></p>
</div>
</div>
<div class="container">
<p class="testo-centrato citazione text-center mt-5 mb-0" data-animate="fadeInUp"><?php fr_t( '08_04' ); ?></p>
</div>
</section>
<!-- Da dove nasce -->
<section class="blocco--stretto ciclostorica-rimando">
<div class="container text-center" data-animate="fadeInUp">
<p class="testo-centrato mb-3"><?php fr_t( '09_01' ); ?></p>
<a class="btn btn-fr" href="<?php fr_u( '09_03' ); ?>"><?php fr_t( '09_02' ); ?></a>
</div>
</section>
<!-- ============ MANIFESTO ============ -->
<section class="blocco" id="manifesto">
<div class="container">
<h2 class="manifesto__titolo" data-animate="fadeInLeft"><?php fr_t( '10_01' ); ?></h2>
<p class="sottotitolo mb-4" data-animate="fadeInLeft" data-delay="100"><?php fr_t( '10_02' ); ?></p>
<div class="row g-4 g-lg-5 align-items-center">
<div class="col-6 col-md-4" data-animate="fadeInUp">
<div aria-label="<?php fr_alt_e( '10_04' ); ?>" class="media foto--verticale" role="img" style="background-image:url('<?php fr_img_e( '10_03' ); ?>')"></div>
</div>
<div class="col-md-8" data-animate="fadeInUp" data-delay="150">
<p class="manifesto__motto"><?php fr_t( '10_05' ); ?></p>
<p class="testo-lungo mb-0"><?php fr_t( '10_06' ); ?></p>
</div>
</div>
<dl class="valori mt-5" data-animate="fadeInUp">
<dt><?php fr_t( '10_07' ); ?></dt>
<dd><?php fr_t( '10_08' ); ?></dd>
<dt><?php fr_t( '10_09' ); ?></dt>
<dd><?php fr_t( '10_10' ); ?></dd>
<dt><?php fr_t( '10_11' ); ?></dt>
<dd><?php fr_t( '10_12' ); ?></dd>
<dt><?php fr_t( '10_13' ); ?></dt>
<dd><?php fr_t( '10_14' ); ?></dd>
<dt><?php fr_t( '10_15' ); ?></dt>
<dd><?php fr_t( '10_16' ); ?></dd>
<dt><?php fr_t( '10_17' ); ?></dt>
<dd><?php fr_t( '10_18' ); ?></dd>
</dl>
<div class="d-flex flex-wrap justify-content-center gap-3 mt-5" data-animate="fadeInUp"><?php fr_t( '10_19' ); ?></div>
</div>
</section>
<?php
get_footer();
