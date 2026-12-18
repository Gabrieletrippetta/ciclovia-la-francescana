</main>
<?php
/* Partner e piè di pagina: campi nella pagina Home, sezioni "Partner…" e "Piè di pagina". */
fr_usa_schema( 'home', (int) get_option( 'page_on_front' ) );
?>

<!-- ============ PARTNER (loghi) ============
     Loghi in assets/img/loghi/. Stemmi senza scritta: il nome del Comune è testo HTML.
     TODO: link ai siti dei Comuni e delle Strade. -->
<section aria-labelledby="partner-titolo" class="partner">
<div class="container">
<h2 class="visually-hidden" id="partner-titolo"><?php fr_t( 'piede_01_01' ); ?></h2>
<div class="row g-4 g-lg-5 align-items-start">
<div class="col-sm-6 col-lg-3">
<!-- <h3 class="partner__titolo">Da un’idea di</h3> -->
<a class="partner__link" href="<?php fr_link_e( 'ciclostorica.html' ); ?>"><img alt="<?php fr_alt_e( 'piede_01_03' ); ?>" class="partner__logo partner__logo--largo" loading="lazy" src="<?php fr_img_e( 'piede_01_02' ); ?>"/></a>
</div>
<div class="col-sm-6 col-lg-3">
<!-- <h3 class="partner__titolo">Realizzato e gestito da</h3> -->
<a class="partner__link" href="https://www.felcos.it/" rel="noopener" target="_blank"><img alt="<?php fr_alt_e( 'piede_01_05' ); ?>" class="partner__logo" loading="lazy" src="<?php fr_img_e( 'piede_01_04' ); ?>"/><span class="visually-hidden"><?php fr_t( 'piede_01_06' ); ?></span></a>
</div>
<div class="col-lg-6">
<!-- <h3 class="partner__titolo">In collaborazione con</h3> -->
<ul class="partner__fila">
<li><img alt="<?php fr_alt_e( 'piede_01_08' ); ?>" class="partner__logo partner__logo--alto" loading="lazy" src="<?php fr_img_e( 'piede_01_07' ); ?>"/></li>
<li><img alt="<?php fr_alt_e( 'piede_01_10' ); ?>" class="partner__logo partner__logo--alto" loading="lazy" src="<?php fr_img_e( 'piede_01_09' ); ?>"/></li>
</ul>
</div>
</div>
<h3 class="partner__titolo text-center mt-4 mt-lg-5"><?php fr_t( 'piede_01_11' ); ?></h3>
<ul class="partner__comuni">
<!-- Comuni in ordine alfabetico: per cambiare l’ordine sposta insieme commento e riga <li>. -->
<!-- Assisi -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_32' ); ?>"/><span><?php fr_t( 'piede_01_33' ); ?></span></li>
<!-- Bevagna -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_28' ); ?>"/><span><?php fr_t( 'piede_01_29' ); ?></span></li>
<!-- Campello sul Clitunno -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_16' ); ?>"/><span><?php fr_t( 'piede_01_17' ); ?></span></li>
<!-- Cannara -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_30' ); ?>"/><span><?php fr_t( 'piede_01_31' ); ?></span></li>
<!-- Castel Ritaldi -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_20' ); ?>"/><span><?php fr_t( 'piede_01_21' ); ?></span></li>
<!-- Foligno -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_12' ); ?>"/><span><?php fr_t( 'piede_01_13' ); ?></span></li>
<!-- Giano dell’Umbria -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_22' ); ?>"/><span><?php fr_t( 'piede_01_23' ); ?></span></li>
<!-- Gualdo Cattaneo -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_24' ); ?>"/><span><?php fr_t( 'piede_01_25' ); ?></span></li>
<!-- Montefalco -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_26' ); ?>"/><span><?php fr_t( 'piede_01_27' ); ?></span></li>
<!-- Spello -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_34' ); ?>"/><span><?php fr_t( 'piede_01_35' ); ?></span></li>
<!-- Spoleto -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_18' ); ?>"/><span><?php fr_t( 'piede_01_19' ); ?></span></li>
<!-- Trevi -->
<li><img alt="" class="partner__stemma" loading="lazy" src="<?php fr_img_e( 'piede_01_14' ); ?>"/><span><?php fr_t( 'piede_01_15' ); ?></span></li>
</ul>
</div>
</section>
<!-- ============ FOOTER ============ -->
<footer class="site-footer bg-terracotta text-white py-4" id="contatti">
<div class="container">
<h2 class="footer-title mb-3"><?php fr_t( 'piede_02_01' ); ?></h2>
<div class="row g-3 small-text">
<!-- TODO: sostituire con dati reali (nel mockup Canva sono segnaposto) -->
<div class="col-md-4">
<address class="mb-0"><?php fr_t( 'piede_02_02' ); ?></address>
</div>
<div class="col-md-4"><?php fr_t( 'piede_02_03' ); ?></div>
<div class="col-md-4 text-md-end"><?php fr_t( 'piede_02_04' ); ?></div>
</div>
</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
