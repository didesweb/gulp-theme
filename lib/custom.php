<?php

    if ( ! defined( 'ABSPATH' ) ) { exit; }





    add_action('admin_menu', function() {
        add_submenu_page(
            'edit.php',
            'Editar Página del Blog',
            'Página del Blog',
            'edit_posts',
            'edit-blog-page',
            function() {
                echo '<div class="wrap"><h1>Redirigiendo...</h1></div>';
            }
        );
        add_submenu_page(
            'edit.php?post_type=espacio',
            'Editar Página de Espacios',
            'Página de Espacios',
            'edit_posts',
            'edit-espacios-page',
            function() {
                echo '<div class="wrap"><h1>Redirigiendo...</h1></div>';
            }
        );
    });

    add_action('admin_init', function() {
        if ( isset($_GET['page']) ) {
            if ( $_GET['page'] === 'edit-blog-page' ) {
                wp_redirect(admin_url('post.php?post=963&action=edit'));
                exit;
            }
            if ( $_GET['page'] === 'edit-espacios-page' ) {
                wp_redirect(admin_url('post.php?post=811&action=edit'));
                exit;
            }
        }
    });



add_filter( 'wpseo_breadcrumb_links', 'custom_breadcrumb_add_blog' );
function custom_breadcrumb_add_blog( $links ) {
    // Solo aplicar en páginas de archivo de categoría
    if ( is_category() ) {
        $breadcrumb[] = array(
            'url' => home_url('/blog'),
            'text' => 'Blog',
        );
        array_splice( $links, 1, 0, [$breadcrumb[0]] );
    }
    return $links;
}


     /* Tiempo estimado de lectura para el content */
    function wp_lecture_time_bloques() {
        $ppm = 150; // Palabras por minuto
        $contenido_total = '';

        if (have_rows('bloques')) {
            while (have_rows('bloques')) {
                the_row();

                // Título del bloque (texto plano)
                $titulo = get_sub_field('titulo_del_bloque');
                if (!empty($titulo)) {
                    $contenido_total .= ' ' . $titulo;
                }

                // Editor (contenido WYSIWYG ya limpio con strip_tags)
                $editor = get_sub_field('editor');
                if (!empty($editor)) {
                    $contenido_total .= ' ' . $editor;
                }
            }
        }

        $palabras = str_word_count($contenido_total);
        $minutos  = floor($palabras / $ppm);
        $segundos = floor(($palabras % $ppm) / ($ppm / 60));

        if ($minutos >= 1) {
            $tiempo_estimado = $minutos . ' minutos ';
            //if ($segundos > 0) {
                //$tiempo_estimado .= $segundos . 's';
            //}
        } else {
            $tiempo_estimado = $segundos . ' segundos ';
        }

        return $tiempo_estimado;
    }

    require('inc/class-custom-post-types.php'); 
    require('inc/class-custom-taxonomies.php'); 

    $espacios = new CustomPostType('Espacio', 'Espacios', 'o', array(
        'capability_type' => 'post',
        'supports'  => array( 'title', 'editor', 'thumbnail', 'revisions', 'custom-fields', 'page-attributes' ),
        'taxonomies' => array( '' ),
        'menu_position' => 8,
        'menu_icon' => 'dashicons-editor-table',
        'has_archive'  => false,
        'rewrite' => array('slug' => 'espacios'),
        //'rewrite' => array('slug' => '%tipo%', 'with_front' => false),
    ));

    // $cursos = new CustomPostType('Curso', 'Cursos', 'o', array(
    //     'capability_type' => 'post',
    //     'supports'  => array( 'title', 'editor', 'thumbnail', 'revisions', 'custom-fields', 'page-attributes' ),
    //     'taxonomies' => array( 'areas' ),
    //     'menu_position' => 9,
    //     'menu_icon' => 'dashicons-awards',
    //     'has_archive'  => false,
    //     'hierarchical' => true,
    //     'rewrite' => array('slug' => 'cursos-maquinaria','with_front' => false),
    // ));

    

    // $provincias = new CustomTaxonomy('Provincia', 'Provincias', 'a', array('delegacion'));
    // $provincias->options = array( 
    //     'hierarchical' => true,
    //     'rewrite' => array('slug' => 'provincia'),
    //     'show_ui'      => true,
    //     'show_admin_column' => true,
    // );

    // $areas = new CustomTaxonomy('Área', 'Áreas', 'a', array('curso'));
    // $areas->options = array( 
    //     'hierarchical' => true,
    //     'rewrite' => array('slug' => 'area'),
    //     'show_ui'      => true,
    //     'show_admin_column' => true,
    // );
