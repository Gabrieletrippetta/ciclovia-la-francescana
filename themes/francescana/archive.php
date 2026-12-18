<?php
/**
 * Archivi delle notizie (categoria, tag, data, autore).
 */

get_header();
get_template_part( 'template-parts/testata', null, array(
	'titolo' => wp_strip_all_tags( get_the_archive_title() ),
	'intro'  => wp_strip_all_tags( get_the_archive_description() ),
) );
?>
<nav class="briciole container" aria-label="Sei qui">
  <ol>
    <li><a href="<?php echo esc_url( fr_notizie_url() ); ?>">Notizie</a></li>
    <li aria-current="page"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></li>
  </ol>
</nav>
<?php
get_template_part( 'template-parts/elenco-notizie' );
get_footer();
