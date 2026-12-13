<?php
/**
 * Weekly Craft teaser
 * Felder: title, text, cta, button_icon, background_image (optional)
 */

$title = get_sub_field('title') ?: __('Our weekly craft', 'projecttheme');
$text  = get_sub_field('text') ?: __('Join our weekly crafting sessions or get recommendations and craft at home!', 'projecttheme');
$cta   = get_sub_field('cta');
$button_icon = get_sub_field('button_icon') ?: 'none';
$bg_id = (int) get_sub_field('background_image');

$default_bg = get_template_directory_uri() . '/assets/images/weekly-craft-cloud.png';
$icon_url = $button_icon === 'instagram'
  ? get_template_directory_uri() . '/assets/images/weekly-craft-featured/instagram.svg'
  : '';

if ($bg_id) {
  $bg_url = wp_get_attachment_image_url($bg_id, 'full') ?: $default_bg;
} else {
  $bg_url = $default_bg;
}
?>

<div class="weekly-craft" style="--weekly-craft-bg: url('<?php echo esc_url($bg_url); ?>');">
  <?php if ($title): ?>
    <h2 class="weekly-craft__title">
      <span class="weekly-craft__title-desktop"><?php echo esc_html($title); ?></span>
      <span class="weekly-craft__title-mobile"><?php echo implode('<br>', array_map('esc_html', preg_split('/\s+/', trim($title)))); ?></span>
    </h2>
  <?php endif; ?>

  <?php if ($text): ?>
    <p class="weekly-craft__text"><?php echo esc_html($text); ?></p>
  <?php endif; ?>

  <?php if (is_array($cta) && !empty($cta['url'])):
    $url    = $cta['url'];
    $label  = !empty($cta['title']) ? $cta['title'] : __('get infos', 'projecttheme');
    $target = !empty($cta['target']) ? $cta['target'] : '_self';
    ?>
    <a class="weekly-craft__button" href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>">
      <?php if ($icon_url): ?>
        <img class="weekly-craft__button-icon" src="<?php echo esc_url($icon_url); ?>" alt="" width="16" height="16" loading="lazy" decoding="async">
      <?php endif; ?>
      <?php echo esc_html($label); ?>
    </a>
  <?php endif; ?>
</div>
