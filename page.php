<?php
/** Template: Default Page */
get_header(); ?>

<?php $is_legal_policy_page = is_page(array('legal-notice', 'privacy-policy', 'privacy-notice')); ?>
<main id="main" class="site-main<?php echo $is_legal_policy_page ? ' legal-policy-page' : ''; ?>">
  <?php
  if (have_posts()) : while (have_posts()) : the_post();

    // ACF Flexible Content vorhanden?
    if (function_exists('have_rows') && have_rows('page_modules')) {
      // Rendert alle Module der Seite
      get_template_part('templates/render', 'page-modules');
    } else {
      // Fallback: klassischer Editor-Inhalt
      $section_class = $is_legal_policy_page ? 'section py-5 legal-policy-page' : 'section py-5';
      echo '<section class="' . esc_attr($section_class) . '"><div class="container-lg">';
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

  endwhile; endif;
  ?>
</main>

<?php get_footer(); ?>
