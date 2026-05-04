<?php

const VERSION = '1.0';

add_theme_support('post-thumbnails');

require __DIR__ . '/core/add_scripts.php';
require __DIR__ . '/core/add_post_types.php';

function assets($path)
{
  return get_template_directory_uri() . '/assets/' . $path;
}

function getOption($key)
{
  return get_field($key, 'option');
}

function getImage(
  int $imageId,
  array $size,
  string $className = '',
  ?string $alt = null,
  string $loading = 'lazy',
): string {
  $args = [
    'class' => $className,
    'loading' => $loading,
  ];

  if ($alt !== null) {
    $args['alt'] = $alt;
  }

  return wp_get_attachment_image(
    $imageId,
    $size,
    false,
    $args
  );
}

/**
 * Оборачивает все <p> из WYSIWYG ACF в <div class="custom-paragraph">
 *
 * @param string $content HTML-контент из get_field()
 * @param string $className Класс для обёртки
 * @return string Обработанный HTML
 */
function wrapParagraphsInDiv(string $content, string $className = 'custom-paragraph'): string
{
  if (empty($content)) {
    return '';
  }

  $dom = new DOMDocument();
  libxml_use_internal_errors(true); // игнорируем варнинги про HTML
  $dom->loadHTML('<?xml encoding="utf-8" ?>' . $content, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

  $xpath = new DOMXPath($dom);
  $paragraphs = $xpath->query('//p');

  foreach ($paragraphs as $p) {
    $wrapper = $dom->createElement('div');
    $wrapper->setAttribute('class', $className);

    $clonedP = $p->cloneNode(true);
    $wrapper->appendChild($clonedP);

    $p->parentNode->replaceChild($wrapper, $p);
  }

  return $dom->saveHTML();
}
