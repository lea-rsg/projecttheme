<?php
/** Template: Default Page */
get_header(); ?>

<main id="main" class="site-main">
  <?php
  if (have_posts()) : while (have_posts()) : the_post();
    $page_title = get_the_title();
    $page_slug = get_post_field('post_name', get_the_ID());
    $is_legal_policy_page = in_array($page_slug, array('legal-notice', 'privacy-policy', 'privacy-notice'), true)
      || stripos($page_title, 'legal notice') !== false
      || stripos($page_title, 'privacy policy') !== false
      || stripos($page_title, 'privacy notice') !== false;

    if ($is_legal_policy_page) {
      echo '<div class="legal-policy-page">';
    }

    // ACF Flexible Content vorhanden?
    if (function_exists('have_rows') && have_rows('page_modules')) {
      // Rendert alle Module der Seite
      get_template_part('templates/render', 'page-modules');
    } else {
      // Fallback: klassischer Editor-Inhalt
      echo '<section class="section py-5"><div class="container-lg">';
        if ($is_legal_policy_page) {
          the_title('<h1 class="mb-4 legal-policy-page__title">', '</h1>');
          echo '<div class="legal-policy-page__content">';
          the_content();
          echo '</div>';
        } else {
          the_title('<h1 class="mb-4">','</h1>');
          the_content();
        }
      echo '</div></section>';
    }

    if ($is_legal_policy_page) {
      echo '</div><!-- .legal-policy-page -->';
    }

  endwhile; endif;
  ?>
</main>

<?php get_footer(); ?>
