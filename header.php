<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="http://gmpg.org/xfn/11">
  <link rel="stylesheet" href="https://use.typekit.net/ysz4jhb.css"> 
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">

  <header id="masthead" class="site-header">
    <div class="site-branding">
      <?php get_template_part( 'template-parts/components/logo' ); ?>
    </div><!-- .site-branding -->

    <nav id="site-navigation" class="main-navigation">
      <button
        class="menu-toggle"
        type="button"
        aria-controls="menu-main"
        aria-expanded="false"
      >
        <span class="menu-toggle-label"><?php esc_html_e( 'Menu', 'textdomaintomodify' ); ?></span>
        <span class="menu-toggle-icon" aria-hidden="true">
          <span></span>
          <span></span>
          <span></span>
        </span>
      </button>
      <div class="main-navigation-inner">
        <?php
        wp_nav_menu(
          array(
            'theme_location'  => 'menu-main',
            'menu_id'         => 'menu-main',
            'menu_class'      => 'main-menu',
            'container_class' => 'main-menu-container',
          )
        );
        ?>

        <a
          class="social-link social-link-instagram"
          href="https://www.instagram.com/"
          target="_blank"
          rel="noopener noreferrer"
          aria-label="Instagram"
        >
          <img
            class="social-icon"
            src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/header/instagram.svg' ); ?>"
            alt=""
            width="32"
            height="32"
            loading="lazy"
            decoding="async"
          >
        </a>
      </div>
    </nav><!-- #site-navigation -->
  </header><!-- #masthead -->

  <div id="content" class="site-content">
