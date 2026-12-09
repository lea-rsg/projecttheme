
  </div><!-- #content -->

  <footer id="colophon" class="site-footer">
    <div class="footer-content container-lg">
      <div class="footer-logo">
        <img
          src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/header/logo-ccg-1.svg' ); ?>"
          alt="<?php esc_attr_e( 'Craft Club Graz', 'textdomaintomodify' ); ?>"
        >
      </div>
      <nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer', 'textdomaintomodify' ); ?>">
        <?php
        wp_nav_menu( array(
          'theme_location' => 'menu-footer',
          'menu_id'        => 'footer-menu',
          'menu_class'     => 'footer-menu',
          'container'      => false,
          'fallback_cb'    => false,
        ) );
        ?>
      </nav>
      <a
        class="footer-instagram"
        href="https://www.instagram.com/"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Instagram"
      >
        <img
          src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/header/instagram.svg' ); ?>"
          alt=""
          width="32"
          height="32"
        >
      </a>
    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
