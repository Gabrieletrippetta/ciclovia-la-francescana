<?php
get_header();
get_template_part( 'template-parts/testata', null, array( 'titolo' => 'Pagina non trovata' ) );
?>
<section class="blocco pt-4">
  <div class="container">
    <p>La pagina che cerchi non c’è o è stata spostata.</p>
    <p class="mb-0"><a class="btn btn-fr" href="<?php echo esc_url( home_url( '/' ) ); ?>">Torna alla home</a> <a class="btn btn-fr" href="<?php fr_link_e( 'tappe.html' ); ?>">Le Tappe</a></p>
  </div>
</section>
<?php
get_footer();
