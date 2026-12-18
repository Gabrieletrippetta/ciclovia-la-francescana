<?php
/**
 * Le 12 tappe in home (scorrimento orizzontale).
 */
?>
<ul class="tappe-track list-unstyled" id="tappe-track" tabindex="0" aria-label="Elenco delle <?php echo (int) count( fr_tappe() ); ?> tappe" data-animate="fadeInUp">
  <?php foreach ( fr_tappe() as $t ) : $tt = get_the_title( $t ); ?>
    <li class="tappa">
      <div class="media ratio-tappa mb-2"<?php echo fr_sfondo( fr_copertina( $t, 'fr-scheda' ) ); // phpcs:ignore ?> role="img" aria-label="Tappa <?php echo esc_attr( $tt ); ?>"></div>
      <p class="tappa-label"><span class="tappa-num"><?php echo esc_html( fr_numero_tappa( $t->ID ) ); ?></span> <?php echo esc_html( mb_strtoupper( fr_trattino( $tt ) ) ); ?></p>
      <a href="<?php echo esc_url( get_permalink( $t ) ); ?>" class="btn btn-fr">Visita</a>
    </li>
  <?php endforeach; ?>
</ul>
