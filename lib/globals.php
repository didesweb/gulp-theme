<?php

    if ( ! defined( 'ABSPATH' ) ) { exit; }

    // Páginas de opciones de ACF (optimizado)
    add_action('acf/init', function() {
        if ( ! function_exists('acf_add_options_page') ) { return; }
        $subpages = [
            [ 'title' => 'Datos personales',        'parent' => 'themes.php' ],
            [ 'title' => 'Cookies',                 'parent' => 'themes.php' ],
            [ 'title' => 'RRSS',                    'parent' => 'themes.php' ],
            [ 'title' => 'Formulario Footer',       'parent' => 'themes.php' ],
            [ 'title' => 'Footer',                  'parent' => 'themes.php' ],
            [ 'title' => '404',                     'parent' => 'themes.php' ],
            [ 'title' => 'Header & Footer scripts', 'parent' => 'tools.php' ],
        ];
        foreach ( $subpages as $page ) {
            acf_add_options_sub_page( array_merge( $page, [
                'capability' => 'manage_options',
            ] ) );
        }
    });

    // Editor clásico (optimizado)
    add_filter('gutenberg_can_edit_post', '__return_false', 5);
    add_filter('use_block_editor_for_post', '__return_false', 5);
    add_filter( 'block_editor_settings_all', function ( $settings ) {
        $settings['codeEditingEnabled'] = current_user_can( 'manage_options' );
        return $settings;
    });

    // Remove Appearance > Patterns  
    function remove_menus_appearance_patterns(){  
        remove_submenu_page('themes.php', 'site-editor.php?path=/patterns');  
    }  
    add_action('admin_menu', 'remove_menus_appearance_patterns');

    // menu li active
    add_filter('nav_menu_css_class' , 'add_nav_active_class' , 10 , 2);
    function add_nav_active_class ($classes, $item) {
        if (in_array('current-menu-item', $classes) ){
            $classes[] = 'active ';
        }
        return $classes;
    }

    // menu a atributes
    function add_specific_menu_location_atts( $atts, $item, $args ) {
        if( $args->theme_location == 'footer' ) {
          $atts['rel'] = 'nofollow';
        }
        return $atts;
    }
    add_filter( 'nav_menu_link_attributes', 'add_specific_menu_location_atts', 10, 3 );

    // menu a clases
    function add_menu_link_class( $atts, $item, $args ) {
    if (property_exists($args, 'link_class')) {
        $atts['class'] = $args->link_class;
    }
    return $atts;
    }
    add_filter( 'nav_menu_link_attributes', 'add_menu_link_class', 1, 3 );

    // menu li clases
    function add_additional_class_on_li($classes, $item, $args) {
        if(isset($args->add_li_class)) {
        $classes[] = $args->add_li_class;
        }
        return $classes;
    }
    add_filter('nav_menu_css_class', 'add_additional_class_on_li', 1, 3);

    //Restringir panel admin solo a administradores
    function restrict_admin_area_by_rol(){
        if (!current_user_can('manage_options') && (!defined('DOING_AJAX') || ! DOING_AJAX )){
            wp_redirect(site_url());
            exit;
        }
    }
    add_action('admin_init', 'restrict_admin_area_by_rol', 1);

    // Remove tags support from posts
    function myprefix_unregister_tags() {
        unregister_taxonomy_for_object_type('post_tag', 'post');
    }
    add_action('init', 'myprefix_unregister_tags');
    

    function get_excerpt($limit, $source = null) {
        $excerpt = $source == "content" ? get_the_content() : get_the_excerpt();
        $excerpt = preg_replace(" (\[.*?\])", '', $excerpt);
        $excerpt = strip_shortcodes($excerpt);
        $excerpt = strip_tags($excerpt);
        $original = trim(preg_replace('/\s+/', ' ', $excerpt)); // limpiamos antes de medir
        $trimmed = substr($original, 0, $limit);
        if (strlen($original) > $limit) {
            return $trimmed . ' ...';
        } else {
            return $original;
        }
    }

    /* Tiempo estimado de lectura para el content */
    function wp_lecture_time() {
    $entrada = get_post();
    $ppm      = 150; // podemos escoger el PPM que queramos (200-300, por ejemplo)
    $palabras = str_word_count( strip_tags( $entrada->post_content ) );
    $minutos  = floor( $palabras / $ppm );
    $segundos = floor( ( $palabras % $ppm ) / ( $ppm / 60 ) );
    if ( 1 <= $minutos ) {
        if ($minutos != 1) {
        }
        $tiempo_estimado = $minutos . 'm' . ' ';
        if ( $segundos > 0 ) {
        $tiempo_estimado .= $segundos . 's' . ( 1 === $segundos ? '' : '' );
        }
    } else {
        $tiempo_estimado = $segundos . 's' . ( 1 === $segundos ? '' : '' );
    }
    return $tiempo_estimado;
    }


    // Mostrar template de página (optimizado)
    add_filter( 'manage_pages_columns', function( $columns ) {
        $columns['page-layout'] = __('Template');
        return $columns;
    } );
    add_action( 'manage_pages_custom_column', function( $column_name, $post_id ) {
        if ( $column_name !== 'page-layout' ) {
            return;
        }
        $set_template = get_post_meta( $post_id, '_wp_page_template', true );
        if ( $set_template === 'default' ) {
            echo 'Plantilla por defecto';
            return;
        }
        static $templates = null;
        if ( $templates === null ) {
            $templates = get_page_templates();
            ksort( $templates );
            $templates = array_flip( $templates );
        }
        if ( isset( $templates[$set_template] ) ) {
            echo esc_html( $templates[$set_template] );
        } else {
            echo esc_html( $set_template );
        }
    }, 10, 2 );


    // Forzar título
    function force_post_title() {
    echo "<script type='text/javascript'>\n";
    echo "
    jQuery('#publish').click(function(){
        var testervar = jQuery('[id^=\"titlediv\"]').find('#title');
        if (testervar.val().length < 1) {
            jQuery('[id^=\"titlediv\"]').css('background', '#F96');
            setTimeout(\"jQuery('#ajax-loading').css('visibility', 'hidden');\", 100);
            alert('Escribe un título');
            setTimeout(\"jQuery('#publish').removeClass('button-primary-disabled');\", 100);
            return false;
            }
        });
    ";
    echo "</script>\n";
    }
    add_action('edit_form_advanced', 'force_post_title');
    add_action('edit_page_form', 'force_post_title');

    function wps_deregister_styles() {
        wp_dequeue_style( 'global-styles' );
    }
    add_action( 'wp_enqueue_scripts', 'wps_deregister_styles', 100 );

    // Contact Form 7
    add_filter( 'wpcf7_load_js', '__return_false' );
    add_filter( 'wpcf7_load_css', '__return_false' );
    add_filter( 'wpcf7_form_autocomplete', function ( $autocomplete ) {
        $autocomplete = 'off';
        return $autocomplete;
    }, 10, 1 );


    // if( current_user_can( 'activate_plugins' ) && (strstr($_SERVER['REQUEST_URI'], 'wp-admin/post-new.php') || 
    //  strstr($_SERVER['REQUEST_URI'], 'wp-admin/post.php'))) {
    //   ob_start('one_category_only');
    // }
    // function one_category_only($content) {
    //     $content = str_replace('type="checkbox" name="tax_input[letra][]"', 'type="radio" name="tax_input[letra][]"', $content);
    //     $content = str_replace('type="checkbox" name="tax_input[nivel][]"', 'type="radio" name="tax_input[nivel][]"', $content);
    //     $content = str_replace('type="checkbox" name="tax_input[edad][]"', 'type="radio" name="tax_input[edad][]"', $content);
    //     // $content = str_replace('type="checkbox" name="tax_input[duracion-receta][]"', 'type="radio" name="tax_input[duracion-receta][]"', $content);
    //     return $content;
    // }

    // remove yoasy commente in code
    add_filter( 'wpseo_debug_markers', '__return_false' );




    // Mostrar descripcion menu
    add_filter('walker_nav_menu_start_el','dcms_agregar_descripcion',10,4);
    function dcms_agregar_descripcion( $item_output, $item, $depth, $args ){
    if ( ! empty($item->description)){
        return str_replace( 
            '</a>', '</a><span class="description c-gray-70 fz-13 fz-xl-14 my-5 my-xl-0 pl-20 pl-xl-10">'.$item->description.'</span>', $item_output
        );
    }
    return $item_output;
    }

    // Mostrar tipo de página (optimizado)
    add_filter( 'display_post_states', function( $post_states, $post ) {
        static $custom_states = [
            181  => 'Página de aviso legal',
            179  => 'Página de política de cookies',
            432  => 'Página de política de privacidad',
            330  => 'Página de contacto',
            487  => 'Página de agradecimiento',
            605  => 'Página de empresa',
            811  => 'Página de espacios',
        ];
        if ( isset( $custom_states[ $post->ID ] ) ) {
            $slug = sanitize_title( $custom_states[ $post->ID ] );
            $post_states[ $slug ] = $custom_states[ $post->ID ];
        }
        return $post_states;
    }, 10, 2 );



    add_filter('acf/load_field/type=radio', function ($field) {
        if (!isset($field['layout'])) {
            $field['layout'] = 'horizontal'; // Cambia a 'vertical' si deseas el otro formato
        }
        return $field;
    });

// Permitir guardar campos personalizados sin url
add_action('admin_enqueue_scripts', function($hook) {
    if ($hook !== 'nav-menus.php') return;
    wp_add_inline_script(
        'nav-menu',
        'jQuery(function($){
            function ensureHash(){
                var $url = $("#custom-menu-item-url");
                if ($url.length && $url.val().trim() === "") {
                    $url.val("#");
                }
            }
            // Click en el botón del metabox "Enlaces personalizados"
            $("#submit-customlinkdiv").on("click", ensureHash);
            // Enter dentro del input también
            $("#custom-menu-item-url").on("keydown", function(e){
                if (e.key === "Enter") ensureHash();
            });
        });'
    );
});
add_action('wp_update_nav_menu_item', function($menu_id, $menu_item_db_id, $args) {
    if (isset($_POST['menu-item-url'][$menu_item_db_id])) {
        $url = trim($_POST['menu-item-url'][$menu_item_db_id]);
        if ($url === '') {
            update_post_meta($menu_item_db_id, '_menu_item_url', '#');
        }
    }
}, 10, 3);


// Añadir columna "Orden" al listado de páginas
function add_page_order_column($columns) {
    $columns['menu_order'] = __('Orden');
    return $columns;
}
add_filter('manage_pages_columns', 'add_page_order_column');

// Rellenar la columna con el valor de orden
function show_page_order_column($column_name, $post_id) {
    if ($column_name === 'menu_order') {
        echo get_post_field('menu_order', $post_id);
    }
}
add_action('manage_pages_custom_column', 'show_page_order_column', 10, 2);

// Hacer la columna ordenable
function set_page_order_sortable($columns) {
    $columns['menu_order'] = 'menu_order';
    return $columns;
}
add_filter('manage_edit-page_sortable_columns', 'set_page_order_sortable');
