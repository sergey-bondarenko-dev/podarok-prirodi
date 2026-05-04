<?php

add_action('wp_enqueue_scripts', 'theme_add_scripts');

function theme_add_scripts()
{
  wp_enqueue_style(
    'main',
    get_template_directory_uri() . '/assets/styles/main.css',
    [],
    VERSION
  );

  wp_enqueue_script_module(
    'main',
    get_template_directory_uri() . '/assets/scripts/main.js',
    [],
    VERSION,
  );
}
