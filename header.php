<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="http://gmpg.org/xfn/11">
  <link rel="stylesheet" href="https://use.typekit.net/ysz4jhb.css"> 
    <?php wp_head(); ?>
    <!-- Google Analytics 4 -->

<script type="text/plain"

 data-cookieconsent="statistics"

 src="https://www.googletagmanager.com/gtag/js?id=G-GRMY5NKQ9D">

</script>


<script type="text/plain"

 data-cookieconsent="statistics">
 window.dataLayer = window.dataLayer || [];


 function gtag() {

 dataLayer.push(arguments);

 }


 gtag('js', new Date());

 gtag('config', 'G-GRMY5NKQ9D');

</script>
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
          <img
            class="menu-toggle-icon-graphic"
            src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/header/menu-icon-mobile.svg' ); ?>"
            alt=""
            width="37"
            height="28"
          >
          <img
            class="menu-toggle-close-graphic"
            src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/header/menu-close-mobile.svg' ); ?>"
            alt=""
            width="30"
            height="30"
          >
        </span>
      </button>
      <div class="main-navigation-inner">
        <?php
        $main_menu_args = array(
          'theme_location'  => 'menu-main',
          'menu_id'         => 'menu-main',
          'menu_class'      => 'main-menu',
          'container_class' => 'main-menu-container',
          'fallback_cb'     => false,
          'echo'            => false,
        );
        $main_menu_html = wp_nav_menu( $main_menu_args );

        $home_url = untrailingslashit( home_url( '/' ) );
        $locations = get_nav_menu_locations();
        $menu_items = isset( $locations['menu-main'] )
          ? wp_get_nav_menu_items( $locations['menu-main'] )
          : array();
        $has_home_link = false;

        foreach ( (array) $menu_items as $menu_item ) {
          if ( untrailingslashit( $menu_item->url ) === $home_url ) {
            $has_home_link = true;
            break;
          }
        }

        if ( !$has_home_link ) {
          $home_item = '<li class="menu-item menu-item-home"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'textdomaintomodify' ) . '</a></li>';

          if ( $main_menu_html ) {
            $main_menu_html = preg_replace_callback(
              '/<ul\\b[^>]*>/i',
              static function ( $matches ) use ( $home_item ) {
                return $matches[0] . $home_item;
              },
              $main_menu_html,
              1
            );
          } else {
            $main_menu_html = '<div class="main-menu-container"><ul id="menu-main" class="main-menu">' . $home_item . '</ul></div>';
          }
        }

        echo $main_menu_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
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
          <img
            class="social-icon-mobile"
            src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/header/instagram-mobile.svg' ); ?>"
            alt=""
            width="48"
            height="48"
          >
        </a>
      </div>
    </nav><!-- #site-navigation -->
  </header><!-- #masthead -->

  <div id="content" class="site-content">
