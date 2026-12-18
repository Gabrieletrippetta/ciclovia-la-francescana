<?php
/**
 * La Ciclostorica: generato da ciclostorica.html del sito statico.
 * Testi, link e immagini sono campi modificabili dalla pagina in bacheca (inc/schemi/ciclostorica.json
 * contiene i valori originali). Qui si cambia solo l'impaginazione.
 */
get_header();
fr_usa_schema( 'ciclostorica' );
?>
<!-- ============ HERO ============ -->
<section class="hero-pagina media hero-pagina--basso" style="background-image:url('<?php fr_img_e( '01_01' ); ?>')">
<div class="container">
<h1 class="hero-pagina__titolo" data-animate="fadeInUp"><?php fr_t( '01_02' ); ?></h1>
<p class="hero-pagina__intro mb-0" data-animate="fadeInUp" data-delay="150"><?php fr_t( '01_03' ); ?></p>
</div>
</section>
<section class="blocco filigrana filigrana--dx">
<div class="container">
<div class="row g-4 g-lg-5 align-items-center">
<div class="col-lg-4" data-animate="fadeInLeft">
<img alt="<?php fr_alt_e( '02_02' ); ?>" class="img-fluid" src="<?php fr_img_e( '02_01' ); ?>"/>
</div>
<div class="col-lg-7 offset-lg-1" data-animate="fadeInUp" data-delay="150">
<h2 class="titolo-sezione text-nero mb-3"><?php fr_t( '02_03' ); ?></h2>
<!-- TODO: testo da far rivedere alla Ciclostorica -->
<p class="testo-lungo"><?php fr_t( '02_04' ); ?></p>
<p class="testo-lungo"><?php fr_t( '02_05' ); ?></p>
<p class="da-completare"><?php fr_t( '02_06' ); ?></p>
<p class="mt-4 mb-0"><a class="btn btn-fr" href="<?php fr_u( '02_08' ); ?>" rel="noopener" target="_blank"><?php fr_t( '02_07' ); ?></a></p>
</div>
</div>
</div>
</section>
<section class="blocco pt-0">
<div class="container">
<div class="row g-3">
<div class="col-6 col-lg-4" data-animate="fadeInUp"><div aria-label="<?php fr_alt_e( '03_02' ); ?>" class="media foto--orizzontale" role="img" style="background-image:url('<?php fr_img_e( '03_01' ); ?>')"></div></div>
<div class="col-6 col-lg-4" data-animate="fadeInUp" data-delay="100"><div aria-label="<?php fr_alt_e( '03_04' ); ?>" class="media foto--orizzontale" role="img" style="background-image:url('<?php fr_img_e( '03_03' ); ?>')"></div></div>
<div class="col-12 col-lg-4" data-animate="fadeInUp" data-delay="200"><div aria-label="<?php fr_alt_e( '03_06' ); ?>" class="media foto--orizzontale" role="img" style="background-image:url('<?php fr_img_e( '03_05' ); ?>')"></div></div>
</div>
</div>
</section>
<?php
get_footer();
