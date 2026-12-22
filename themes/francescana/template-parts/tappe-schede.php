<?php
/**
 * Schede delle tappe nella pagina "Le Tappe" (archivio delle tappe).
 */
?>
<!-- km, salita (D+) e discesa (D−): campi di ogni tappa -->
<ul class="tappe-track list-unstyled" id="tappe-track" tabindex="0" aria-label="Elenco delle <?php echo (int) count( fr_tappe() ); ?> tappe">
  <?php foreach ( fr_tappe() as $t ) : $tt = get_the_title( $t ); $num = fr_numero_tappa( $t->ID ); ?>
    <li class="tappa scheda-tappa" id="tappa-<?php echo esc_attr( $num ); ?>">
      <?php $video = fr_campo( 'video', $t->ID ); $cop = fr_copertina( $t, 'fr-scheda' ); ?>
      <div class="media<?php echo $video ? ' media--video' : ''; ?>"<?php echo fr_sfondo( $cop ); // phpcs:ignore ?> role="img" aria-label="Tappa <?php echo esc_attr( $tt ); ?>"><?php if ( $video ) : ?><video class="bg-video" autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( $cop ); ?>" aria-hidden="true"><source src="<?php echo esc_url( $video ); ?>" type="video/mp4"></video><?php endif; ?></div>
      <div class="scheda-tappa__box">
        <div class="scheda-tappa__num">TAPPA <?php echo esc_html( $num ); ?></div>
        <h3 class="scheda-tappa__nome h6"><?php echo esc_html( fr_trattino( $tt ) ); ?></h3>
        <?php if ( fr_campo( 'km', $t->ID ) ) : ?><div class="scheda-tappa__dato"><?php echo esc_html( fr_campo( 'km', $t->ID ) ); ?></div><?php endif; ?>
        <?php if ( fr_campo( 'salita', $t->ID ) ) : ?><div class="scheda-tappa__dato"><span aria-hidden="true">↑</span> <?php echo esc_html( fr_campo( 'salita', $t->ID ) ); ?></div><?php endif; ?>
        <?php if ( fr_campo( 'discesa', $t->ID ) ) : ?><div class="scheda-tappa__dato"><span aria-hidden="true">↓</span> <?php echo esc_html( fr_campo( 'discesa', $t->ID ) ); ?></div><?php endif; ?>
        <a class="scheda-tappa__link" href="<?php echo esc_url( get_permalink( $t ) ); ?>">Scopri la tappa<span class="visually-hidden"> <?php echo esc_html( $tt ); ?></span> →</a>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
