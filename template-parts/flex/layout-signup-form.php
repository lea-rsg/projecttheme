<?php
/** Signup form Flexible Content module. */

$signup_status = isset($_GET['signup_status'])
  ? sanitize_key(wp_unslash($_GET['signup_status']))
  : '';
$title = get_sub_field('title') ?: __('Sign up', 'projecttheme');
?>

<div class="about-signup__inner">
  <?php if ($title): ?>
    <h2 class="about-signup__title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>

  <?php if ($signup_status === 'success'): ?>
    <p class="about-signup__notice" role="status"><?php esc_html_e('Thanks for signing up. We’ll be in touch soon.', 'projecttheme'); ?></p>
  <?php elseif ($signup_status === 'invalid' || $signup_status === 'error'): ?>
    <p class="about-signup__notice about-signup__notice--error" role="alert"><?php esc_html_e('We couldn’t submit your signup. Please check your details and try again.', 'projecttheme'); ?></p>
  <?php endif; ?>

  <form class="about-signup__form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
    <input type="hidden" name="action" value="projecttheme_about_signup">
    <?php wp_nonce_field('projecttheme_about_signup', 'projecttheme_about_signup_nonce'); ?>

    <div class="about-signup__fields">
      <label class="about-signup__field">
        <span><?php esc_html_e('First name', 'projecttheme'); ?></span>
        <input type="text" name="first_name" autocomplete="given-name" maxlength="100" required>
      </label>

      <label class="about-signup__field">
        <span><?php esc_html_e('Surname', 'projecttheme'); ?></span>
        <input type="text" name="surname" autocomplete="family-name" maxlength="100" required>
      </label>

      <label class="about-signup__field about-signup__field--email">
        <span><?php esc_html_e('Email address', 'projecttheme'); ?></span>
        <input type="email" name="email" autocomplete="email" maxlength="254" required>
      </label>
    </div>

    <button class="about-signup__button" type="submit"><?php esc_html_e('Sign up', 'projecttheme'); ?></button>
  </form>
</div>
