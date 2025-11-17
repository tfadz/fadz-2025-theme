  <?php
    $img = get_field('tcm_image');
    $title  = get_field('tcm_title');
    $heading_size = get_field('tcm_heading_size');
    $flip = get_field('tcm_flip');
    $color = get_field('tcm_color');
    ?>

  <section class="two-col-media  <?php if ($flip): ?>flip<?php endif; ?>" style="background-color: <?php echo esc_attr($color); ?>;">
      <div class="two-col-media__img-wrapper">
          <div class="two-col-media__img rellax" style="background: url(<?php echo $img['url'] ?>) center/cover no-repeat;"></div>
      </div>
      <div class="two-col-media__content-wrap">

          <div class="two-col-media__content">

              <?php if ($title) : ?>
                  <?php if ($heading_size === 'h1') : ?>
                      <h1><?php echo esc_html($title); ?></h1>
                  <?php else : ?>
                      <h2><?php echo esc_html($title); ?></h2>
                  <?php endif; ?>
              <?php endif; ?>

              <?php if (get_field('tcm_subtitle')): ?><h3><?php echo get_field('tcm_subtitle'); ?></h3><?php endif; ?>
              <div><?php echo get_field('tcm_content'); ?></div>
          </div>
      </div>
  </section>