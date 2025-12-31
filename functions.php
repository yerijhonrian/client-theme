<?php
function client_assets() {
  wp_enqueue_style(
    'main-css',
    get_template_directory_uri() . '/assets/css/style.css'
  );

  wp_enqueue_script(
    'main-js',
    get_template_directory_uri() . '/assets/js/main.min.js',
    array('jquery'),
    null,
    true
  );
}
add_action('wp_enqueue_scripts', 'client_assets');

function tema_restaurante_setup() {
  load_theme_textdomain(
    'tema-restaurante',
    get_template_directory() . '/languages'
  );
}
add_action('after_setup_theme', 'tema_restaurante_setup');
