<?php

if ( ! defined( 'ABSPATH' ) ) { exit; }

	// Limpiar caracters especiales
	class CleanImageFilenames {
		function __construct() {
			add_action( 'wp_handle_upload_prefilter', array( $this, 'upload_filter' ) );
			add_action( 'add_attachment', array( $this, 'update_attachment_title' ) );
		}
		function upload_filter( $file ) {
			$original_filename = pathinfo( $file[ 'name' ] );
			set_transient( '_clean_image_filenames_original_filename', $original_filename[ 'filename' ], 60 );
			$file = $this->clean_filename( $file );
			return $file;
		}
		function clean_filename( $file ) {
			$input = array(
				'ß', 
				'·', 
			);
			$output = array(
				'ss', 
				'.' 
			);
			$path = pathinfo( $file[ 'name' ] );
			$new_filename = preg_replace( '/.' . $path[ 'extension' ] . '$/', '', $file[ 'name' ] );
			$new_filename = str_replace( $input, $output, $new_filename );
			$file[ 'name' ] = sanitize_title( $new_filename ) . '.' . $path[ 'extension' ];
			return $file;
		}
		function update_attachment_title( $attachment_id ) {
			$original_filename = get_transient( '_clean_image_filenames_original_filename' );
			if ( $original_filename ) {
				wp_update_post( array( 'ID' => $attachment_id, 'post_title' => $original_filename ) );
				delete_transient( '_clean_image_filenames_original_filename' );
			}
		}
	}
	$clean_image_filenames = new CleanImageFilenames();

// Remove default image sizes
function remove_image_sizes() {
    remove_image_size( 'thumbnail');
    remove_image_size( 'medium');
    remove_image_size( 'medium_large');
    remove_image_size( 'large');
    remove_image_size( '1536x1536' );
    remove_image_size( '2048x2048' );
    remove_image_size( 'woocommerce_thumbnail' );
    remove_image_size( 'woocommerce_single' );
    remove_image_size( 'woocommerce_gallery_thumbnail' );
    remove_image_size( 'shop_catalog' );
    remove_image_size( 'shop_single' );
    remove_image_size( 'shop_thumbnail' );
}
add_action('init', 'remove_image_sizes');


// Remove 2560 default image size
add_filter('big_image_size_threshold', '__return_false');


// ⭐ TAMAÑOS PERSONALIZADOS POR CPT
function custom_image_sizes() {

    // Tamaños para el BLOG
    add_image_size('blog_large', 718, 387, true);
    add_image_size('blog_content', 442, 312, true);
    add_image_size('blog_related', 326, 230, true);

    // Tamaños para el CPT "productos"
    add_image_size('producto_large', 682, 660, true);
    add_image_size('producto_content', 207, 320, true);

}
add_action('after_setup_theme', 'custom_image_sizes');


// ⭐ GENERAR TAMAÑOS SEGÚN EL CONTEXTO DE SUBIDA
add_filter('intermediate_image_sizes_advanced', function($sizes, $metadata, $attachment_id) {

    $context = get_post_meta($attachment_id, '_wp_attachment_context', true);

    // Tamaños por CPT
    $map = [

        // BLOG
        'post' => [
            'blog_medium_large' => true,
            'blog_large'        => true,
        ],

        // CPT PROYECTO
        'proyecto' => [
            'proyecto_thumb' => true,
            'proyecto_full'  => true,
        ],
    ];

    // Si el contexto coincide con uno de los definidos → generar solo esos tamaños
    if ( isset($map[$context]) ) {
        return $map[$context];
    }

    // Si viene de páginas o librería → no generar nada
    if ( in_array($context, ['page', 'upload']) ) {
        return [];
    }

    // Por defecto, no generar nada
    return [];
}, 10, 3);


// Filtrar tamaños válidos
function filtrar_tamanos_validos($sizes) {
    $tamanos_validos = [];
    foreach ($sizes as $size) {
        $dimensiones = wp_get_additional_image_sizes();
        $ancho = isset($dimensiones[$size]['width']) ? $dimensiones[$size]['width'] : get_option("{$size}_size_w");
        $alto  = isset($dimensiones[$size]['height']) ? $dimensiones[$size]['height'] : get_option("{$size}_size_h");
        if ($ancho > 0 && $alto > 0) {
            $tamanos_validos[] = $size;
        }
    }
    return $tamanos_validos;
}
add_filter('intermediate_image_sizes', 'filtrar_tamanos_validos');


// No guardar imágenes por fecha
add_filter( 'pre_option_uploads_use_yearmonth_folders', '__return_zero');
