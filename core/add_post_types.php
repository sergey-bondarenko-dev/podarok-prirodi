<?php

register_post_type('product', [
  'labels' => [
    'name' => 'Продукты',
    'add_new' => 'Добавить продукт',
    'add_new_item' => 'Добавление продукта',
    'edit_item' => 'Редактирование продукта',
    'new_item' => 'Новый продукт',
    'view_item' => 'Смотреть продукта',
    'search_items' => 'Искать продукты',
    'menu_name' => 'Продукты',
  ],
  'public' => true,
  'show_in_menu' => true,
  'show_in_rest' => true,
  'supports' => ['title', 'editor', 'thumbnail'],
  'has_archive' => true,
]);

add_filter('use_block_editor_for_post_type', function ($use_block_editor, $post_type) {
  if ($post_type === 'product') {
    return false; // отключает Gutenberg для CPT product
  }

  return $use_block_editor;
}, 10, 2);
