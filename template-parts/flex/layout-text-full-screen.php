<?php
$heading = get_sub_field('heading');
$text    = get_sub_field('text');
?>
<div class="text-full-screen">
  <div class="text-full-screen__content">
    <?php if ($heading): ?>
      <h2 class="text-full-screen__heading"><?php echo esc_html($heading); ?></h2>
    <?php endif; ?>

    <?php if ($text): ?>
      <div class="text-full-screen__body">
        <?php echo wp_kses_post($text); ?>
      </div>
    <?php endif; ?>
  </div>
</div>
