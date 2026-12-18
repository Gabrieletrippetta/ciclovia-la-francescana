<?php
/**
 * Singolo luogo: ricalca luoghi/<luogo>.html del sito statico.
 * Testo principale = editor di WordPress; scheda informazioni e foto = riquadro "Informazioni sul luogo".
 */

get_header();
the_post();

$id      = get_the_ID();
$titolo  = get_the_title();
$comune  = fr_comune_del_luogo( $id );
$foto    = fr_galleria();
$territori_url = fr_link( 'territori.html' );
$ancora  = $comune ? '#' . $comune->slug : '';

$etichetta_orari = trim( (string) fr_campo( 'orari_etichetta' ) );
$scheda = array(
	'dove'          => 'Dove si trova',
	'orari'         => $etichetta_orari ? $etichetta_orari : 'Orari di apertura',
	'contatti'      => 'Contatti',
	'biglietti'     => 'Biglietti',
	'bici'          => 'Come arrivare in bici',
	'accessibilita' => 'Accessibilità',
);
$facoltativi = array( 'biglietti' ); // se vuoti non compaiono nemmeno a chi è collegato
?>
<!-- ============ HERO ============ -->
<section class="hero-pagina media hero-pagina--basso"<?php echo fr_sfondo( fr_copertina( null, 'fr-testata' ) ); // phpcs:ignore ?>>
  <div class="container">
    <h1 class="hero-pagina__titolo" data-animate="fadeInUp"><?php echo esc_html( $titolo ); ?></h1>
    <?php if ( $comune ) : ?>
    <p class="hero-pagina__intro mb-0" data-animate="fadeInUp" data-delay="150"><?php echo esc_html( $comune->name ); ?></p>
    <?php endif; ?>
  </div>
</section>

<nav class="briciole container" aria-label="Sei qui">
  <ol>
    <li><a href="<?php echo esc_url( $territori_url ); ?>">I Territori</a></li>
    <?php if ( $comune ) : ?>
    <li><a href="<?php echo esc_url( $territori_url . $ancora ); ?>"><?php echo esc_html( $comune->name ); ?></a></li>
    <?php endif; ?>
    <li aria-current="page"><?php echo esc_html( $titolo ); ?></li>
  </ol>
</nav>

<section class="blocco pt-4 filigrana filigrana--dx">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-7 luogo-testo" data-animate="fadeInUp">
        <h2 class="titolo-sezione text-nero mb-3">Il luogo</h2>
        <?php the_content(); ?>
      </div>
      <div class="col-lg-4 offset-lg-1" data-animate="fadeInUp" data-delay="150">
        <h2 class="titolo-sezione titolo-sezione--piccolo mb-3">Informazioni</h2>
        <dl class="scheda-info">
          <?php
          foreach ( $scheda as $campo => $etichetta ) :
              $html = (string) fr_campo( $campo );
              $vuoto = '' === trim( wp_strip_all_tags( $html ) );
              if ( $vuoto && ( in_array( $campo, $facoltativi, true ) || ! is_user_logged_in() ) ) {
                  continue;
              }
          ?>
          <dt><?php echo esc_html( $etichetta ); ?></dt>
          <?php if ( $vuoto ) : ?>
          <dd class="da-completare">Da completare</dd>
          <?php else : ?>
          <dd><?php echo wp_kses_post( wpautop( $html ) ); ?></dd>
          <?php endif; ?>
          <?php endforeach; ?>
        </dl>
      </div>
    </div>

    <?php if ( $foto || is_user_logged_in() ) : ?>
    <div class="row g-3 mt-4">
      <?php
      for ( $n = 0; $n < 3; $n++ ) :
          $img = isset( $foto[ $n ] ) ? $foto[ $n ] : 0;
          if ( ! $img && ! is_user_logged_in() ) {
              continue;
          }
      ?>
      <div class="col-4" data-animate="fadeInUp" data-delay="<?php echo (int) ( $n * 100 ); ?>"><div class="media foto--quadrata"<?php echo fr_sfondo( $img ? wp_get_attachment_image_url( $img, 'fr-scheda' ) : '' ); // phpcs:ignore ?> role="img" aria-label="<?php echo esc_attr( $img ? fr_alt( $img, $titolo ) : 'Foto da caricare' ); ?>"></div></div>
      <?php endfor; ?>
    </div>
    <?php endif; ?>
    <?php $crediti = trim( (string) fr_campo( 'crediti_foto' ) ); if ( $crediti ) : ?>
    <p class="crediti-foto">Foto: <?php echo wp_kses_post( $crediti ); ?></p>
    <?php endif; ?>
  </div>
</section>

<?php
if ( $comune ) :
	$altri = get_posts( array(
		'post_type'      => 'luogo',
		'posts_per_page' => -1,
		'post__not_in'   => array( $id ),
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
		'tax_query'      => array( array( 'taxonomy' => 'comune', 'terms' => $comune->term_id ) ), // phpcs:ignore
	) );
?>
<section class="blocco pt-0">
  <div class="container">
    <?php if ( $altri ) : ?>
    <h2 class="titolo-sezione titolo-sezione--piccolo mb-3">Altri luoghi a <?php echo esc_html( $comune->name ); ?></h2>
    <ul class="row g-3 list-unstyled luoghi__lista">
      <?php foreach ( $altri as $a ) : ?>
        <li class="col-12 col-sm-6 col-lg-4"><a class="luogo-card" href="<?php echo esc_url( get_permalink( $a ) ); ?>">
          <span class="media foto--orizzontale"<?php echo fr_sfondo( fr_copertina( $a, 'fr-scheda' ) ); // phpcs:ignore ?> aria-hidden="true"></span>
          <span class="luogo-card__nome"><?php echo esc_html( get_the_title( $a ) ); ?><span class="visually-hidden"> – <?php echo esc_html( $comune->name ); ?></span></span></a></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <p class="mt-4 mb-0"><a class="torna-su" href="<?php echo esc_url( $territori_url . $ancora ); ?>">&larr; Torna a <?php echo esc_html( $comune->name ); ?></a></p>
  </div>
</section>
<?php
endif;
get_footer();
