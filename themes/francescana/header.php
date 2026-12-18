<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body id="top" <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="visually-hidden-focusable salta-link" href="#contenuto">Vai al contenuto</a>

<!-- ============ HEADER ============ -->
<header class="site-header">
  <div class="container-fluid px-3 px-md-4 d-flex align-items-start justify-content-between">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand text-decoration-none"><span class="brand__riga">Ciclovia</span> <span class="brand__riga">La Francescana</span></a>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tau-logo tau-logo--header" aria-label="La Francescana — home"><img src="<?php fr_asset_e( 'assets/img/logo/logo-ciclovia-bianco-600.png' ); ?>" alt="Logo Ciclovia La Francescana" width="600" height="598"></a>
    <button class="btn-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu" aria-controls="menu">MENU</button>
  </div>
</header>

<div class="offcanvas offcanvas-end menu-panel" tabindex="-1" id="menu" aria-labelledby="menuLabel">
  <div class="offcanvas-header">
    <h2 class="offcanvas-title h5" id="menuLabel">La Francescana</h2>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Chiudi"></button>
  </div>
  <div class="offcanvas-body">
    <nav aria-label="Menu principale">
      <?php
      wp_nav_menu( array(
          'theme_location' => 'principale',
          'container'      => false,
          'menu_class'     => 'list-unstyled menu-list',
          'depth'          => 1,
          'fallback_cb'    => 'fr_menu_riserva_principale',
      ) );
      wp_nav_menu( array(
          'theme_location' => 'secondario',
          'container'      => false,
          'menu_class'     => 'list-unstyled menu-list menu-list--sec',
          'depth'          => 1,
          'fallback_cb'    => 'fr_menu_riserva_secondario',
      ) );
      ?>
    </nav>
  </div>
</div>

<main id="contenuto" tabindex="-1">
