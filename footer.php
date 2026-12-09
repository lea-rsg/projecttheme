
  </div><!-- #content -->

  <footer id="colophon" class="site-footer">
    <div class="footer-content container-lg">
      <div class="footer-logo" role="img" aria-label="<?php esc_attr_e( 'Craft Club Graz', 'textdomaintomodify' ); ?>">
        <span class="footer-logo__icon" aria-hidden="true"></span>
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
        <span class="footer-instagram__icon" aria-hidden="true"></span>
      </a>
    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
