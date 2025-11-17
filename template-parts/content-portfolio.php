<?php

/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Fadz
 */

?>

<figure class="portfolio-hero"
    style="background: url('<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>') center/cover no-repeat;">
    <div class="container">
        <div class="row">
            <div class="col">
                <div style="color: white;font-weight: bold;text-align: center;">PROJECT:</div>
                <h1 class="sr-only text-center"> <?php the_title(); ?></h1>
            </div>
        </div>
    </div>
</figure>


<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="container narrow">
        <div class="row">
            <div class="col-12">
                <?php the_content(); ?>

                <ul class="portfolio-meta">
                    <li><span>Employer: </span> <?php echo get_field('client_employer');  ?></li>
                    <li>
                        <span>Tools: </span>
                        <?php if ( get_field('tools') ) { ?>
                            <?php echo get_field('tools'); ?>
                        <?php } else { ?>
                            PHP, jQuery, CSS, HTML
                        <?php } ?>
                    </li>
                    <li><span>Url:</span> <?php echo get_field('url');  ?></li>
                </ul>

                <?php wp_link_pages(
                            array(
                                'before' => '<div class="page-links">' . esc_html__('Pages:', 'fadz'),
                                'after'  => '</div>',
                            )
                        );
                        ?>
            </div>
        </div>
    </div>
</article>