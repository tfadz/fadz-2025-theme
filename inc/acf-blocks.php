<?php
// ACF Blocks

function register_fadz_block_category($categories)
{
    return array_merge(
        array(
            array(
                'slug'  => 'fadz-blocks',
                'title' => __('Fadz Theme Blocks', 'textdomain'),
                'icon' => file_get_contents( get_template_directory() . '/assets/images/logo.svg' ),
            ),
        ),
        $categories
    );
}
add_filter('block_categories_all', 'register_fadz_block_category', 10, 2);

function acf_blocks_init()
{

    acf_register_block_type(array(
        'name'              => 'two_col_media',
        'title'             => __('Two Column Media'),
        'category'          => 'fadz',
        'render_template'   => '/template-parts/blocks/two-col-media.php',
        'mode'              => 'edit',
        'icon' => file_get_contents( get_template_directory() . '/assets/images/logo.svg' ),

    ));
    

    
}
// Check if function exists and hook into setup.
if (function_exists('acf_register_block_type')) {
    add_action('acf/init', 'acf_blocks_init');
}



