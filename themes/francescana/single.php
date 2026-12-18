<?php
/**
 * Singola notizia. Gli allegati si inseriscono nel testo con il blocco "File".
 */

get_header();
the_post();
get_template_part( 'template-parts/testata', null, array( 'titolo' => get_the_title() ) );
$cats = get_the_category();
?>
<nav class="briciole container" aria-label="Sei qui">
  <ol>
    <li><a href="<?php echo esc_url( fr_notizie_url() ); ?>">Notizie</a></li>
    <?php if ( $cats ) : ?>
    <li><a href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a></li>
    <?php endif; ?>
    <li aria-current="page"><?php the_title(); ?></li>
  </ol>
</nav>

<article class="blocco pt-4">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-8 luogo-testo contenuto-editor">
        <p class="notizia-meta small-text">
          <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
          <?php if ( $cats ) : ?>
            · <?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?>
          <?php endif; ?>
        </p>
        <?php the_content(); ?>
        <?php the_tags( '<p class="notizia-tag small-text">Argomenti: ', ', ', '</p>' ); ?>
      </div>
    </div>
    <p class="mt-4 mb-0"><a class="torna-su" href="<?php echo esc_url( fr_notizie_url() ); ?>">&larr; Tutte le notizie</a></p>
  </div>
</article>
<?php
get_footer();
