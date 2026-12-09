<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

$craft_content_group_open = false;

while (have_rows('page_modules')) : the_row();

  if (get_row_layout() === 'crafts' && !$craft_content_group_open) {
    echo '<div class="craft-content-group">';
    $craft_content_group_open = true;
  }

  // Section-Optionen 
  $opts = [
    'name'       => get_row_layout(),
    'container'  => get_sub_field('container') ?: 'container-lg',
    'padding_y'  => get_sub_field('padding_y') ?: 'py-5',
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (function_exists('section_open')) {
    section_open($opts);
  } else {
    $name = $opts['name'];
    $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
    $cont = $opts['container'];
    $py   = $opts['padding_y'];
    echo '<section'.$id.' class="'.$name.' '.$py.'">';
    if ($cont !== 'none') echo '<div class="'.$cont.'">';
  }

  switch (get_row_layout()) {
    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'panel_image_content_desktop':
      get_template_part('template-parts/flex/layout', 'panel-image-content-desktop'); break;

    case 'frame29':
      get_template_part('template-parts/flex/layout', 'frame29'); break;

    case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

    case 'crafts':
      get_template_part('template-parts/flex/layout', 'crafts'); break;

    case 'weekly_craft':
      get_template_part('template-parts/flex/layout', 'weekly-craft'); break;

    case 'weekly_craft_featured':
      get_template_part('template-parts/flex/layout', 'weekly-craft-featured'); break;

    case 'werte_desktop':
      get_template_part('template-parts/flex/layout', 'werte-desktop'); break;

    case 'community_overview':
      get_template_part('template-parts/flex/layout', 'community-overview'); break;

    case 'hero_image':
      get_template_part('template-parts/flex/layout', 'hero-image'); break;

    case 'craft_detail':
      get_template_part('template-parts/flex/layout', 'craft-detail'); break;

    case 'upcoming_tab':
      get_template_part('template-parts/flex/layout', 'upcoming-tab'); break;

    case 'picture_tab':
      get_template_part('template-parts/flex/layout', 'picture-tab'); break;
  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

  if (get_row_layout() === 'werte_desktop' && $craft_content_group_open) {
    echo '</div><!-- .craft-content-group -->';
    $craft_content_group_open = false;
  }

endwhile;

if ($craft_content_group_open) {
  echo '</div><!-- .craft-content-group -->';
}
