<?php
namespace Roots\Sage\Setup;
use Roots\Sage\Assets;
if ( ! defined( 'ABSPATH' ) ) { exit; }

function setup() {
    $supports = [ 
        'title-tag', 
        'post-thumbnails', 
        'custom-fields',
        'menus',
        //'editor-styles',
        //'automatic-feed-links',
        //'custom-logo',
        //'custom-header',
        //'custom-background',
        //'responsive-embeds',
        //'align-wide',
        //'starter-content',
        //'wp-block-styles',
        //'widgets',
        // 'woocommerce',
        // 'wc-product-gallery-zoom',
        // 'wc-product-gallery-lightbox',
        // 'wc-product-gallery-slider',
    ];
    foreach ($supports as $feature) {
        add_theme_support($feature);
    }
    add_theme_support(
        'html5', [ 
            'search-form', 
            'comment-form', 
            'comment-list', 
            'gallery', 
            'caption' 
        ]
    );
    // add_theme_support(
    //     'post-formats', [ 
    //         'aside', 
    //         'gallery', 
    //         'quote', 
    //         'image', 
    //         'video'
    //     ]
    // );

    register_nav_menus([
        'topbar'                    => __('TopBar',   'gulp-theme'),
        'navbar'                    => __('Navbar',  'gulp-theme'),
        'footer'                    => __('Footer',  'gulp-theme'),
        'legal'                     => __('Legal',     'gulp-theme'),
    ]);
}
add_action('after_setup_theme', __NAMESPACE__ . '\\setup');

function assets() {
    $base_uri = '/app/';
    wp_enqueue_style(  'style',       $base_uri . 'styles/main.css', [], null );
    wp_enqueue_style(  'lightslider', $base_uri . 'styles/lightslider.css', [], null );
    wp_enqueue_script( 'jquery',      $base_uri . 'scripts/jquery.js', [], null, true );
    wp_enqueue_script( 'lightslider', $base_uri . 'scripts/lightslider.js', [], null, true );
    wp_enqueue_script( 'main',        $base_uri . 'scripts/main.js', [], null, true );
    wp_enqueue_script( 'cookies',     $base_uri . 'scripts/cookies.js', [], null, true );
    //wp_enqueue_script( 'data-cookies',$base_uri . 'scripts/data-cookies.js', [], null, true );
    //wp_enqueue_script( 'ajax',        $base_uri . 'scripts/ajax.js', ['jquery'], null, true );
    //wp_localize_script('ajax', 'didesweb_vars', [ 'ajax_url' => admin_url('admin-ajax.php'), ] );
    $assets_map = [
        'home' => [
            'condition' => is_page_template('page-templates/home.php'),
            'style'     => 'styles/home.css',
            'script'    => 'scripts/home.js',
        ],
        'blog' => [
            'condition' => (is_home() || is_post_type_archive('post')),
            'style'     => 'styles/blog.css',
            'script'    => 'scripts/blog.js',
        ],
        'posts' => [
            'condition' => is_singular('post'),
            'style'     => 'styles/posts.css',
            'script'    => 'scripts/posts.js',
        ],
        'about-us' => [
            'condition' => is_page_template('page-templates/about-us.php'),
            'style'     => 'styles/about-us.css',
            'script'    => 'scripts/about-us.js',
        ],
        'contact' => [
            'condition' => is_page_template('page-templates/contact.php'),
            'style'     => 'styles/contact.css',
        ],
        'thank-you' => [
            'condition' => is_page_template('page-templates/thank-you.php'),
            'style'     => 'styles/thank-you.css',
        ],
    ];
    foreach ($assets_map as $handle => $data) {
        if ($data['condition']) {
            if (!empty($data['style'])) {
                wp_enqueue_style($handle, $base_uri . $data['style'], [], null);
            }
            if (!empty($data['script'])) {
                wp_enqueue_script($handle, $base_uri . $data['script'], [], null, true);
            }
        }
    }
}
add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\assets', 100);