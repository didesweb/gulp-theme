<?php

    if ( ! defined( 'ABSPATH' ) ) { exit; }

    // Clases personalizadas para editor wp
    function ddw_mce_buttons_2( $buttons ) {
        array_unshift( $buttons, 'styleselect' );
        return $buttons;
    }
    add_filter('mce_buttons_2', 'ddw_mce_buttons_2');

    function ddw_mce_before_init_insert_formats( $init_array ) {
        $style_formats = array(
            array(
                'title' => 'Colors',
                'items' => array(
                    array( 'title' => 'Dark', 'inline' => 'span', 'classes' => 'c-txt-dark' ),
                    array( 'title' => 'Gray', 'inline' => 'span', 'classes' => 'c-txt-dark-secondary' ),
                    array( 'title' => 'Green', 'inline' => 'span', 'classes' => 'c-green' ),
                ),
            ),
            array(
                'title' => 'Font style',
                'items' => array(
                    array( 'title' => 'h2', 'inline' => 'span', 'classes' => 'h2' ),
                    array( 'title' => 'h3', 'inline' => 'span', 'classes' => 'h3' ),
                    array( 'title' => 'h4', 'inline' => 'span', 'classes' => 'h4' ),
                    array( 'title' => 'h5', 'inline' => 'span', 'classes' => 'h5' ),
                    array( 'title' => 'h6', 'inline' => 'span', 'classes' => 'h6' ),
                ),
            ),
            array(
                'title' => 'Font sizes',
                'items' => array(
                    array( 'title' => '14', 'inline' => 'span', 'classes' => 'fz-14' ),
                    array( 'title' => '16', 'inline' => 'span', 'classes' => 'fz-16' ),
                    array( 'title' => '18', 'inline' => 'span', 'classes' => 'fz-16 fz-md-18' ),
                    array( 'title' => '20', 'inline' => 'span', 'classes' => 'fz-18 fz-md-20' ),
                    array( 'title' => '22', 'inline' => 'span', 'classes' => 'fz-20 fz-md-22' ),
                    array( 'title' => '24', 'inline' => 'span', 'classes' => 'fz-22 fz-md-24' ),
                ),
            ),
            array(
                'title' => 'Font weights',
                'items' => array(
                    array( 'title' => '300', 'inline' => 'span', 'classes' => 'fw-300' ),
                    array( 'title' => '400', 'inline' => 'span', 'classes' => 'fw-400' ),
                    array( 'title' => '500', 'inline' => 'span', 'classes' => 'fw-500' ),
                    array( 'title' => '600', 'inline' => 'span', 'classes' => 'fw-600' ),
                    array( 'title' => '700', 'inline' => 'span', 'classes' => 'fw-700' ),
                    array( 'title' => '800', 'inline' => 'span', 'classes' => 'fw-800' ),
                ),
            ),
            array(
                'title' => 'Buttons',
                'items' => array(
                    array( 'title' => 'Button default', 'inline' => 'span', 'classes' => 'btn btn-black btn-icon' ),
                ),
            ),
        );
        $init_array['style_formats'] = json_encode( $style_formats );
        return $init_array;
    }
    add_filter( 'tiny_mce_before_init', 'ddw_mce_before_init_insert_formats' );

    // Custom editor styles
    function custom_editor_styles() {
    add_editor_style('app/styles/editor-styles.css');
    }
    add_action('init', 'custom_editor_styles');

    function youtube_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id' => '',
            'width' => '',
            'height' => ''
        ), $atts);
        return '<div class="embed-responsive bdrs-24 embed-responsive-16by9 mb-30 mt-30"><iframe src="https://www.youtube.com/embed/' . esc_attr($atts['id']) . '?autoplay=0&rel=0&mute=1&modestbranding=1&autohide=2&controls=0&showinfo=0" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe></div>';
    }
    add_shortcode('youtube', 'youtube_shortcode');

    function agregar_boton_shortcode() {
        if ( current_user_can('edit_posts') && current_user_can('edit_pages') ) {
            add_filter('mce_external_plugins', 'agregar_plugin_shortcode');
            add_filter('mce_buttons', 'registrar_boton_shortcode');
        }
    }
    add_action('admin_init', 'agregar_boton_shortcode');

    function registrar_boton_shortcode($botones) {
        array_push($botones, 'boton_shortcode');
        return $botones;
    }

    function agregar_plugin_shortcode($plugin_array) {
        $plugin_array['boton_shortcode'] = get_template_directory_uri() . '/app/scripts/admin.js';
        return $plugin_array;
    }

