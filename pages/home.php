<?php

/**
 * Template Name: Главная
 */

get_template_part('partials/header');

?>

<main class="contents">

  <section class="hero">
    <?php

    $heroImage = getImage(get_field('hero_image'), [400, 400], loading: 'eager');
    $heroSubtitle = get_field('hero_subtitle');

    ?>
    <div class="hero__inner container">
      <div class="hero__image animation animation-to-top">
        <?= $heroImage ?>
      </div>
      <h1 class="hero__title animation animation-to-top" data-animation-delay="200">
        <span class="hero__title-letter">П</span>олезные
        <span class="hero__title-letter">П</span>родукты
        для <br>
        <span class="hero__title-letter hero__title-letter--green">П</span>равильного
        <span class="hero__title-letter hero__title-letter--green">П</span>итания
      </h1>
      <div class="hero__description animation animation-to-top" data-animation-delay="400">
        <?= $heroSubtitle ?>
      </div>
    </div>
  </section>

  <section class="about" id="about">
    <?php

    $aboutTitle = get_field('about_title');
    $aboutDescription = get_field('about_description');

    /** @var array{label: string, link: string} $aboutLink */
    $aboutLink = get_field('about_link');

    /** @var int[] $aboutImages */
    $aboutImages = get_field('about_images');

    ?>

    <div class="about__inner container">
      <div class="about__images">
        <ul class="about__images-list">

          <?php foreach ($aboutImages as $index => $imageId): ?>

            <li class="about__images-item animation animation-to-right" data-animation-delay="<?= $index * 200 ?>">
              <?= getImage($imageId, [270, 270]) ?>
            </li>

          <?php endforeach ?>

        </ul>
      </div>
      <div class="about__content">
        <h2 class="about__title h3 animation animation-to-bottom" data-animation-delay="400"><?= $aboutTitle ?></h2>
        <div class="about__description animation animation-to-left" data-animation-delay="400">
          <?= $aboutDescription ?>
        </div>

        <?php if ($aboutLink): ?>

          <a href="<?= $aboutLink['link'] ?>" class="about__link arrow-right animation animation-to-top">
            <?= $aboutLink['label'] ?>
          </a>

        <?php endif ?>

      </div>
    </div>
  </section>

  <section class="benefits">
    <?php

    $benefitsTitle = get_field('benefits_title');
    $benefitsSubtitle = get_field('benefits_subtitle');

    ?>

    <div class="benefits__inner container">
      <h2 class="benefits__title animation animation-to-bottom"><?= $benefitsTitle ?></h2>
      <div class="benefits__subtitle h3 animation animation-to-bottom"><?= $benefitsSubtitle ?></div>
      <ul class="benefits__list">

        <?php
        $index = -1;
        while (have_rows('benefits_list')):
          the_row();
          $index += 1; ?>

          <li class="benefits__list-item animation animation-to-top" data-animation-delay="<?= $index * 200 ?>">
            <div class="benefits__list-item-icon">
              <?= getImage(get_sub_field('image'), [100, 100]) ?>
            </div>
            <h3 class="benefits__list-item-title h4"><?= get_sub_field('label') ?></h3>
            <div class="benefits__list-item-description">
              <?= get_sub_field('description') ?>
            </div>
          </li>

        <?php endwhile ?>
      </ul>
    </div>
  </section>

  <section class="products" id="products">
    <?php

    $productsTitle = get_field('accordion_title');
    $productsDescription = get_field('accordion_description');
    /** @var array<int, array{label: string, content: string}> $productsList */
    $productsList = get_field('accordion_items');

    $half = ceil(count($productsList) / 2);
    $firstColumnItems = array_slice($productsList, 0, $half);
    $secondColumnItems = array_slice($productsList, $half);

    ?>

    <div class="products__inner container">
      <h2 class="products__title animation animation-to-bottom"><?= $productsTitle ?></h2>
      <div class="products__description animation animation-to-bottom">
        <?= $productsDescription ?>
      </div>
      <div class="products__list accordion">

        <div class="products__list-column">

          <?php foreach ($firstColumnItems as $index => $item): ?>

            <div class="products__list-item accordion animation animation-to-right"
                 data-animation-delay="<?= $index * 150 ?>">
              <details class="accordion__details" name="products">
                <summary class="accordion__summary">
                  <h3 class="accordion__title h4" role="term" aria-details="products-1">
                    <?= $item['label'] ?>
                  </h3>
                  <button type="button" class="accordion__trigger-button" aria-label="Узнать подробнее"
                          title="Узнать подробнее">
                    <svg role="presentation" focusable="false" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                      <circle cx="20" cy="20" r="20" stroke-width="0"></circle>
                      <g class="t1118__lines" stroke-width="2px" fill="none">
                        <path d="M9 20H31"></path>
                        <path d="M20 9V31"></path>
                      </g>
                    </svg>
                  </button>
                </summary>
              </details>
              <div class="accordion__content" role="definition" id="products-1">
                <div class="accordion__content-body">
                  <?= $item['content'] ?>
                </div>
              </div>
            </div>

          <?php endforeach ?>

        </div>

        <div class="products__list-column">

          <?php foreach ($secondColumnItems as $index => $item): ?>

            <div class="products__list-item accordion animation animation-to-left"
                 data-animation-delay="<?= $index * 150 ?>">
              <details class="accordion__details" name="products">
                <summary class="accordion__summary">
                  <h3 class="accordion__title h4" role="term" aria-details="products-1">
                    <?= $item['label'] ?>
                  </h3>
                  <button type="button" class="accordion__trigger-button" aria-label="Узнать подробнее"
                          title="Узнать подробнее">
                    <svg role="presentation" focusable="false" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                      <circle cx="20" cy="20" r="20" stroke-width="0"></circle>
                      <g class="t1118__lines" stroke-width="2px" fill="none">
                        <path d="M9 20H31"></path>
                        <path d="M20 9V31"></path>
                      </g>
                    </svg>
                  </button>
                </summary>
              </details>
              <div class="accordion__content" role="definition" id="products-1">
                <div class="accordion__content-body">
                  <?= $item['content'] ?>
                </div>
              </div>
            </div>

          <?php endforeach ?>

        </div>

      </div>
    </div>
  </section>

  <section class="call"
           style="background-image: linear-gradient(to bottom, rgba(81, 143, 77, 0.7), rgba(23, 41, 19, 0.6)), url(<?= get_field('call_bg') ?>);">
    <?php

    $callTitle = get_field('call_title');
    $callDescription = get_field('call_description');

    ?>

    <div class="call__inner container animation-container">
      <h2 class="call__title h1 animation animation-to-top">
        <?= $callTitle ?>
      </h2>
      <div class="call__description animation animation-to-top">
        <?= $callDescription ?>
      </div>
    </div>
  </section>

  <section class="sales" id="how-to-buy">
    <?php

    $salesTitle = get_field('shops_title');
    $salesDescription = get_field('shops_description');
    /** @var array<int, array{image: string, link: string, label: string}> */
    $salesItems = get_field('shops_links');

    ?>

    <div class="sales__inner container">
      <h2 class="sales__title animation animation-to-top"><?= $salesTitle ?></h2>
      <div class="sales__description animation animation-to-top">
        <?= $salesDescription ?>
      </div>
      <ul class="sales__shop-list">

        <?php foreach ($salesItems as $item): ?>

          <li class="sales__shop-item animation animation-to-top">
            <a href="<?= $item['link'] ?: '#' ?>" class="sales__shop-link" aria-label="<?= $item['label'] ?>"
               title="<?= $item['label'] ?>">
              <?= getImage($item['image'], [260, 152]) ?>
            </a>
          </li>

        <?php endforeach ?>
      </ul>
    </div>
  </section>

  <section class="philosophy" id="philosophy">
    <?php

    $philosophyTitle = get_field('about2_title');
    $philosophyContent = wrapParagraphsInDiv(get_field('about2_content'), 'philosophy__content-block');
    $philosophyCall = get_field('about2_call');

    ?>

    <div class="philosophy__inner container">
      <h2 class="philosophy__title animation animation-to-top"><?= $philosophyTitle ?></h2>
      <div class="philosophy__content">
        <?= $philosophyContent ?>
      </div>
      <div class="philosophy__info animation animation-to-top">
        <?= $philosophyCall ?>
      </div>
    </div>
  </section>

  <section class="knowledge" id="knowledge">

    <?php

    $catalogTitle = get_field('catalog_title');
    $catalogSubtitle = get_field('catalog_subtitle');

    $catalogQuery = new WP_Query([
      'post_type' => 'product',
      'posts_per_page' => -1,
      'order' => 'asc'
    ]);

    ?>

    <div class="knowledge__inner container">
      <h2 class="knowledge__title"><?= $catalogTitle ?></h2>
      <div class="knowledge__subtitle"><?= $catalogSubtitle ?></div>
    </div>
    <ul class="knowledge__list container">

      <?php while ($catalogQuery->have_posts()):
        $catalogQuery->the_post();
        ?>

        <div class="knowledge__item" data-product-id="<?= get_the_ID() ?>">
          <div class="knowledge__item-image animation animation-scale">
            <?= getImage(get_post_thumbnail_id(), [260, 150]) ?>
          </div>
          <h3 class="knowledge__item-title h4"><?= get_the_title() ?></h3>
          <div class="knowledge__item-subtitle"><?= get_field('description') ?></div>
        </div>

      <?php endwhile;
      wp_reset_postdata() ?>

    </ul>
  </section>

  <section class="call call--bg-fixed"
           style="background-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('<?= get_field('call2_bg') ?>');">

    <?php

    $callTitle = get_field('call2_title');
    $callSubtitle = get_field('call2_subtitle');
    $callDescription = get_field('call2_description');

    ?>

    <div class="call__inner container">
      <div class="call__subtitle animation animation-to-top">
        <?= $callSubtitle ?>
      </div>
      <h2 class="call__title h1 animation animation-to-top">
        <?= $callTitle ?>
      </h2>
      <div class="call__description animation animation-to-top">
        <?= $callDescription ?>
      </div>
      <a href="#contacts" class="call__arrow" aria-label="К контактам" title="К контактам">
        <svg role="presentation" style="fill:#ffffff;" x="0px" y="0px" width="38.417px" height="18.592px"
             viewBox="0 0 38.417 18.592">
          <g>
            <path
                  d="M19.208,18.592c-0.241,0-0.483-0.087-0.673-0.261L0.327,1.74c-0.408-0.372-0.438-1.004-0.066-1.413c0.372-0.409,1.004-0.439,1.413-0.066L19.208,16.24L36.743,0.261c0.411-0.372,1.042-0.342,1.413,0.066c0.372,0.408,0.343,1.041-0.065,1.413L19.881,18.332C19.691,18.505,19.449,18.592,19.208,18.592z">
            </path>
          </g>
        </svg>
      </a>
    </div>
  </section>

</main>

<?php

get_template_part('partials/footer');

?>

