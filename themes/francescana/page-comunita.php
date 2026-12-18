<?php
/**
 * Le Comunità: generato da comunita.html del sito statico.
 * Testi, link e immagini sono campi modificabili dalla pagina in bacheca (inc/schemi/comunita.json
 * contiene i valori originali). Qui si cambia solo l'impaginazione.
 */
get_header();
fr_usa_schema( 'comunita' );
?>
<!-- ============ HERO ============ -->
<section class="hero-pagina media" style="background-image:url('<?php fr_img_e( '01_01' ); ?>')">
<div class="container">
<h1 class="hero-pagina__titolo" data-animate="fadeInUp"><?php fr_t( '01_02' ); ?></h1>
</div>
</section>
<section class="blocco filigrana filigrana--dx">
<div class="container">
<div class="row g-3 g-lg-4 align-items-center">
<div class="col-6 col-md-3 align-self-end" data-animate="fadeInUp"><div aria-label="<?php fr_alt_e( '02_02' ); ?>" class="media foto--verticale" role="img" style="background-image:url('<?php fr_img_e( '02_01' ); ?>')"></div></div>
<div class="col-6 col-md-3 align-self-start" data-animate="fadeInUp" data-delay="150"><div aria-label="<?php fr_alt_e( '02_04' ); ?>" class="media foto--verticale" role="img" style="background-image:url('<?php fr_img_e( '02_03' ); ?>')"></div></div>
<div class="col-md-5 offset-md-1" data-animate="fadeInRight" data-delay="250">
<p class="testo-lungo mb-0"><?php fr_t( '02_05' ); ?></p>
</div>
</div>
</div>
</section>
<section class="blocco pt-0">
<div class="row g-4 g-lg-5 align-items-center m-0">
<div class="col-md-4 px-4 px-lg-5 order-2 order-md-1" data-animate="fadeInLeft">
<p class="testo-lungo mb-0"><?php fr_t( '03_01' ); ?></p>
</div>
<div class="col-md-8 p-0 order-1 order-md-2" data-animate="fadeInRight"><div aria-label="<?php fr_alt_e( '03_03' ); ?>" class="media foto--orizzontale" role="img" style="background-image:url('<?php fr_img_e( '03_02' ); ?>')"></div></div>
</div>
</section>
<section class="blocco pt-0 filigrana filigrana--sx">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-8">
<p class="mb-4" data-animate="fadeInUp"><?php fr_t( '04_01' ); ?></p>
<div data-animate="fadeInUp"><div aria-label="<?php fr_alt_e( '04_03' ); ?>" class="media foto--orizzontale" role="img" style="background-image:url('<?php fr_img_e( '04_02' ); ?>')"></div></div>
</div>
</div>
<div class="text-center mt-5" data-animate="fadeInUp">
<a class="btn btn-fr" href="<?php fr_u( '04_05' ); ?>"><?php fr_t( '04_04' ); ?></a>
</div>
</div>
</section>
<?php
get_footer();
