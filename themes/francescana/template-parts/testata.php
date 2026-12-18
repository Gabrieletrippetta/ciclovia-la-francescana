<?php
/**
 * Testata semplice per pagine e notizie.
 * Argomenti: titolo, intro (facoltativo), immagine (URL, facoltativo).
 * Senza immagine usa l'immagine in evidenza, poi una foto del tema.
 */

$titolo   = isset( $args['titolo'] ) ? $args['titolo'] : get_the_title();
$intro    = isset( $args['intro'] ) ? $args['intro'] : '';
$immagine = ! empty( $args['immagine'] ) ? $args['immagine'] : '';
if ( ! $immagine && is_singular() ) {
	$immagine = get_the_post_thumbnail_url( null, 'fr-testata' );
}
if ( ! $immagine ) {
	$immagine = fr_asset( 'assets/img/paesaggio-verde.jpg' );
}
?>
<section class="hero-pagina media hero-pagina--basso"<?php echo fr_sfondo( $immagine ); // phpcs:ignore ?>>
  <div class="container">
    <h1 class="hero-pagina__titolo" data-animate="fadeInUp"><?php echo esc_html( $titolo ); ?></h1>
    <?php if ( $intro ) : ?>
    <p class="hero-pagina__intro mb-0" data-animate="fadeInUp" data-delay="150"><?php echo esc_html( $intro ); ?></p>
    <?php endif; ?>
  </div>
</section>
