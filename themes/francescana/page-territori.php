<?php
/**
 * I Territori: generato da territori.html del sito statico.
 * Testi, link e immagini sono campi modificabili dalla pagina in bacheca (inc/schemi/territori.json
 * contiene i valori originali). Qui si cambia solo l'impaginazione.
 */
get_header();
fr_usa_schema( 'territori' );
?>
<!-- ============ HERO ============ -->
<section class="hero-pagina media<?php echo fr_valore( 'video_testata' ) ? ' hero-pagina--video' : ''; ?>" style="background-image:url('<?php fr_img_e( '01_01' ); ?>')">
<?php fr_video_sfondo( 'video_testata', '01_01' ); ?>
<div class="container">
<h1 class="hero-pagina__titolo" data-animate="fadeInUp"><?php fr_t( '01_02' ); ?></h1>
</div>
</section>
<section class="blocco filigrana filigrana--dx">
<div class="container">
<div class="row g-4 g-lg-5 align-items-center">
<div class="col-md-6" data-animate="fadeInLeft">
<p class="testo-lungo mb-0"><?php fr_t( '02_01' ); ?></p>
</div>
<div class="col-md-5 offset-md-1" data-animate="fadeInRight" data-delay="150"><div aria-label="<?php fr_alt_e( '02_03' ); ?>" class="media foto--verticale" role="img" style="background-image:url('<?php fr_img_e( '02_02' ); ?>')"></div></div>
</div>
<div class="row g-3 align-items-center justify-content-center mt-5">
<div class="col-4 col-md-3" data-animate="fadeInLeft"><div aria-label="<?php fr_alt_e( '02_05' ); ?>" class="media foto--orizzontale" role="img" style="background-image:url('<?php fr_img_e( '02_04' ); ?>')"></div></div>
<div class="col-auto"><p class="parola-chiave" data-animate="fadeInRight"><?php fr_t( '02_06' ); ?></p></div>
</div>
<div class="row g-3 align-items-center justify-content-center mt-2">
<div class="col-auto"><p class="parola-chiave" data-animate="fadeInLeft"><?php fr_t( '02_07' ); ?></p></div>
<div class="col-4 col-md-3" data-animate="fadeInRight"><div aria-label="<?php fr_alt_e( '02_09' ); ?>" class="media foto--orizzontale" role="img" style="background-image:url('<?php fr_img_e( '02_08' ); ?>')"></div></div>
</div>
</div>
</section>
<nav aria-label="I dodici comuni" class="blocco--stretto" id="elenco-comuni" style="scroll-margin-top:100px">
<div class="container">
<div class="indice-comuni"><?php fr_t( '03_01' ); ?></div>
</div>
</nav>
<section class="comune" id="foligno">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '04_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '04_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_foligno' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '04_02' ); ?>')"><?php fr_video_sfondo( 'video_foligno', '04_02' ); ?></div>
<?php if ( fr_valore( '04_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '04_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '04_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '04_06' ); ?></h3>
<?php fr_luoghi_comune( 'foligno' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '04_07' ); ?></a>
</div>
</div>
</section>
<section class="comune" id="trevi">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '05_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '05_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_trevi' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '05_02' ); ?>')"><?php fr_video_sfondo( 'video_trevi', '05_02' ); ?></div>
<?php if ( fr_valore( '05_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '05_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '05_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '05_06' ); ?></h3>
<?php fr_luoghi_comune( 'trevi' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '05_07' ); ?></a>
</div>
</div>
</section>
<section class="comune filigrana filigrana--sx" id="campello-sul-clitunno">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '06_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '06_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_campello-sul-clitunno' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '06_02' ); ?>')"><?php fr_video_sfondo( 'video_campello-sul-clitunno', '06_02' ); ?></div>
<?php if ( fr_valore( '06_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '06_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '06_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '06_06' ); ?></h3>
<?php fr_luoghi_comune( 'campello-sul-clitunno' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '06_07' ); ?></a>
</div>
</div>
</section>
<section class="comune" id="spoleto">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '07_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '07_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_spoleto' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '07_02' ); ?>')"><?php fr_video_sfondo( 'video_spoleto', '07_02' ); ?></div>
<?php if ( fr_valore( '07_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '07_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '07_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '07_06' ); ?></h3>
<?php fr_luoghi_comune( 'spoleto' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '07_07' ); ?></a>
</div>
</div>
</section>
<section class="comune" id="castel-ritaldi">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '08_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '08_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_castel-ritaldi' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '08_02' ); ?>')"><?php fr_video_sfondo( 'video_castel-ritaldi', '08_02' ); ?></div>
<?php if ( fr_valore( '08_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '08_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '08_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '08_06' ); ?></h3>
<?php fr_luoghi_comune( 'castel-ritaldi' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '08_07' ); ?></a>
</div>
</div>
</section>
<section class="comune filigrana filigrana--dx" id="giano-dell-umbria">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '09_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '09_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_giano-dell-umbria' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '09_02' ); ?>')"><?php fr_video_sfondo( 'video_giano-dell-umbria', '09_02' ); ?></div>
<?php if ( fr_valore( '09_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '09_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '09_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '09_06' ); ?></h3>
<?php fr_luoghi_comune( 'giano-dell-umbria' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '09_07' ); ?></a>
</div>
</div>
</section>
<section class="comune" id="gualdo-cattaneo">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '10_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '10_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_gualdo-cattaneo' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '10_02' ); ?>')"><?php fr_video_sfondo( 'video_gualdo-cattaneo', '10_02' ); ?></div>
<?php if ( fr_valore( '10_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '10_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '10_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '10_06' ); ?></h3>
<?php fr_luoghi_comune( 'gualdo-cattaneo' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '10_07' ); ?></a>
</div>
</div>
</section>
<section class="comune" id="montefalco">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '11_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '11_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_montefalco' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '11_02' ); ?>')"><?php fr_video_sfondo( 'video_montefalco', '11_02' ); ?></div>
<?php if ( fr_valore( '11_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '11_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '11_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '11_06' ); ?></h3>
<?php fr_luoghi_comune( 'montefalco' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '11_07' ); ?></a>
</div>
</div>
</section>
<section class="comune filigrana filigrana--sx" id="bevagna">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '12_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '12_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_bevagna' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '12_02' ); ?>')"><?php fr_video_sfondo( 'video_bevagna', '12_02' ); ?></div>
<?php if ( fr_valore( '12_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '12_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '12_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '12_06' ); ?></h3>
<?php fr_luoghi_comune( 'bevagna' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '12_07' ); ?></a>
</div>
</div>
</section>
<section class="comune" id="cannara">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '13_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '13_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_cannara' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '13_02' ); ?>')"><?php fr_video_sfondo( 'video_cannara', '13_02' ); ?></div>
<?php if ( fr_valore( '13_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '13_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '13_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '13_06' ); ?></h3>
<?php fr_luoghi_comune( 'cannara' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '13_07' ); ?></a>
</div>
</div>
</section>
<section class="comune" id="assisi">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '14_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '14_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_assisi' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '14_02' ); ?>')"><?php fr_video_sfondo( 'video_assisi', '14_02' ); ?></div>
<?php if ( fr_valore( '14_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '14_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '14_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '14_06' ); ?></h3>
<?php fr_luoghi_comune( 'assisi' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '14_07' ); ?></a>
</div>
</div>
</section>
<section class="comune" id="spello">
<h2 class="comune__nome" data-animate="fadeInDown"><?php fr_t( '15_01' ); ?></h2>
<div aria-label="<?php fr_alt_e( '15_03' ); ?>" class="media foto--panoramica<?php echo fr_valore( 'video_spello' ) ? ' media--video' : ''; ?>" data-animate="fadeIn" role="img" style="background-image:url('<?php fr_img_e( '15_02' ); ?>')"><?php fr_video_sfondo( 'video_spello', '15_02' ); ?></div>
<?php if ( fr_valore( '15_04' ) ) : ?><div class="container"><p class="crediti-foto"><?php fr_t( '15_04' ); ?></p></div><?php endif; ?>
<div class="container mt-4">
<div class="testo-centrato">
<p class="mb-3"><?php fr_t( '15_05' ); ?></p>
<div class="luoghi">
<h3 class="luoghi__titolo"><?php fr_t( '15_06' ); ?></h3>
<?php fr_luoghi_comune( 'spello' ); ?>
</div>
<a class="torna-su" href="#elenco-comuni"><?php fr_t( '15_07' ); ?></a>
</div>
</div>
</section>
<?php
get_footer();
