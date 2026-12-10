<?php

/**
 * Handle signup requests from the About Us form.
 * Signups are sent to the WordPress admin email and are not stored in the database.
 */
function projecttheme_handle_about_signup() {
  $referer = wp_get_referer();
  $redirect_url = $referer ? $referer : home_url('/');

  $nonce = isset($_POST['projecttheme_about_signup_nonce'])
    ? sanitize_text_field(wp_unslash($_POST['projecttheme_about_signup_nonce']))
    : '';

  if (!$nonce || !wp_verify_nonce($nonce, 'projecttheme_about_signup')) {
    wp_die(esc_html__('Invalid signup request.', 'projecttheme'), '', ['response' => 403]);
  }

  $first_name = isset($_POST['first_name']) ? sanitize_text_field(wp_unslash($_POST['first_name'])) : '';
  $surname = isset($_POST['surname']) ? sanitize_text_field(wp_unslash($_POST['surname'])) : '';
  $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';

  if ($first_name === '' || $surname === '' || !is_email($email)) {
    wp_safe_redirect(add_query_arg('signup_status', 'invalid', $redirect_url));
    exit;
  }

  $admin_email = sanitize_email(get_option('admin_email'));
  $subject = __('New About Us signup', 'projecttheme');
  $message = sprintf(
    "First name: %s\nSurname: %s\nEmail address: %s\n",
    $first_name,
    $surname,
    $email
  );

  $sent = $admin_email && wp_mail($admin_email, $subject, $message);
  wp_safe_redirect(add_query_arg('signup_status', $sent ? 'success' : 'error', $redirect_url));
  exit;
}

add_action('admin_post_nopriv_projecttheme_about_signup', 'projecttheme_handle_about_signup');
add_action('admin_post_projecttheme_about_signup', 'projecttheme_handle_about_signup');
