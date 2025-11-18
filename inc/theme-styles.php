<?php

/**
 * Enqueue scripts and styles.
 */
function fadz_scripts()
{
    wp_enqueue_style('bootstrap', 'https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap-grid.min.css');
    wp_enqueue_style('fadz-style', get_stylesheet_uri(), array(), _S_VERSION);
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css' );
    wp_style_add_data('fadz-style', 'rtl', 'replace');

    //wp_enqueue_script('fadz-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);
    wp_enqueue_script( 'fontawesome-js', 'https://kit.fontawesome.com/317f08a783.js', false ); 
    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), null, true);
    wp_enqueue_script('nav-animation', get_template_directory_uri() . '/js/nav-animation.js', array(), _S_VERSION, true);
    wp_enqueue_script('rellax', get_template_directory_uri() . '/js/rellax.min.js', array(), _S_VERSION, true);
    wp_enqueue_script('fadz-scripts', get_template_directory_uri() . '/js/theme.js', array('jquery'), '2', true);
}

add_action('wp_enqueue_scripts', 'fadz_scripts');

// Custom theme setup


function website_colors_setup()
{

    // Editor Color Palette
    add_theme_support('editor-color-palette', array(

        array(
            'name'  => __('Blue', 'website'),
            'slug'  => 'blue',
            'color' => '#406ddb',
        ),

        array(
            'name'  => __('Coral', 'website'),
            'slug'  => 'coral',
            'color' => '#e5f7f1',
        ),
        array(
            'name'  => __('Black', 'website'),
            'slug'  => 'black',
            'color' => '#000000',
        ),
        array(
            'name'  => __('White', 'website'),
            'slug'  => 'white',
            'color' => '#FFFFFF',
        ),

        array(
            'name'  => __('Gray', 'website'),
            'slug'  => 'gray',
            'color' => '#676767',
        ),
    ));
}
add_action('after_setup_theme', 'website_colors_setup');


function add_custom_link_to_admin_menu()
{
    // Add a new link under the Appearance menu
    add_menu_page(
        'Patterns',
        'Patterns',
        'edit_posts',
        'edit.php?post_type=wp_block',
        '',
        'dashicons-layout',
        20
    );
}

add_action('admin_menu', 'add_custom_link_to_admin_menu');

function my_reusable_block_shortcode($atts)
{
    $atts = shortcode_atts(array('id' => ''), $atts);
    if (!$atts['id']) {
        return ''; // Return empty if no ID is provided
    }

    $post = get_post($atts['id']); // Get the post by ID
    return $post ? do_blocks($post->post_content) : ''; // Return the post content
}
add_shortcode('reusable_block', 'my_reusable_block_shortcode');

add_theme_support('align-wide');

// Move Yoast to bottom
function yoasttobottom()
{
    return 'low';
}
add_filter('wpseo_metabox_prio', 'yoasttobottom');

/**
 * ACF Blocks
 */
require get_template_directory() . '/inc/acf-blocks.php';

// Add custom colors for ACF color picker
function my_acf_collor_pallete_script() {
    ?>
    <script type="text/javascript">
    (function($){
        
        acf.add_filter('color_picker_args', function( args, $field ){
            
            // do something to args
            args.palettes = ['#111111', '#e5f7f1', '#406ddb', '#676767', '#FFFFFF'];
            
            console.log(args);
            // return
            return args;
        });
        
    })(jQuery);
</script>
<?php
}

add_action('acf/input/admin_footer', 'my_acf_collor_pallete_script');

// Add logo to Login Screen

function my_login_logo() { 
?>
<?php 
  $logo = get_theme_mod( 'custom_logo' );
  $image = wp_get_attachment_image_src( $logo , 'full' );
  $image_url = $image[0];
 ?>
    <style type="text/css">
        #login h1 a, .login h1 a {
          background-image: url(<?php echo $image_url ?>);
          background-color: #406ddb;
          background-position: center;
          background-repeat: no-repeat;
          background-size: 100px;
          height: 150px;
          max-width: 100%;
          padding-bottom: 1rem;
          width: auto;
        }
    </style>
<?php }
add_action( 'login_enqueue_scripts', 'my_login_logo' );
 ?>
