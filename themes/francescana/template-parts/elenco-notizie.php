<?php
/**
 * Elenco di notizie (loop principale): schede con foto, data, titolo e riassunto, poi la paginazione.
 */
?>
<section class="blocco pt-4">
  <div class="container">
    <?php
    $categorie = get_categories( array( 'hide_empty' => true ) );
    if ( count( $categorie ) > 1 ) :
    ?>
    <nav class="notizie-filtri mb-4" aria-label="Categorie">
      <ul class="list-unstyled d-flex flex-wrap gap-2 mb-0">
        <li><a class="btn btn-sm btn-fr<?php echo is_home() ? ' attivo' : ''; ?>" href="<?php echo esc_url( fr_notizie_url() ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>>Tutte</a></li>
        <?php foreach ( $categorie as $cat ) : $attiva = is_category( $cat->term_id ); ?>
        <li><a class="btn btn-sm btn-fr<?php echo $attiva ? ' attivo' : ''; ?>" href="<?php echo esc_url( get_category_link( $cat ) ); ?>"<?php echo $attiva ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $cat->name ); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <?php endif; ?>

    <?php if ( have_posts() ) : ?>
    <ul class="row g-4 list-unstyled notizie-elenco">
      <?php while ( have_posts() ) : the_post(); ?>
      <li class="col-12 col-sm-6 col-lg-4">
        <article class="notizia-scheda">
          <a class="luogo-card" href="<?php the_permalink(); ?>">
            <span class="media foto--orizzontale"<?php echo fr_sfondo( fr_copertina( null, 'fr-scheda', 'assets/img/paesaggio-verde.jpg' ) ); // phpcs:ignore ?> aria-hidden="true"></span>
            <span class="luogo-card__nome"><?php the_title(); ?></span>
          </a>
          <p class="notizia-scheda__data small-text mt-2 mb-1"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
          <p class="small-text mb-0"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '…' ) ); ?></p>
        </article>
      </li>
      <?php endwhile; ?>
    </ul>
    <?php
    the_posts_pagination( array(
        'mid_size'           => 1,
        'prev_text'          => '&larr; Più recenti',
        'next_text'          => 'Meno recenti &rarr;',
        'screen_reader_text' => 'Altre notizie',
        'class'              => 'paginazione',
    ) );
    else :
    ?>
    <p>Non ci sono ancora notizie.</p>
    <?php endif; ?>
  </div>
</section>
