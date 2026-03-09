<?php 

	// class Menu_Wrapper_Walker extends Walker_Nav_Menu {
	// 	function start_lvl( &$output, $depth = 0, $args = null ) {
	// 		$indent = str_repeat("\t", $depth);
	// 		$output .= "\n$indent<div class=\"sub-menu-wrapper\"><ul class=\"sub-menu\">\n";
	// 	}

	// 	function end_lvl( &$output, $depth = 0, $args = null ) {
	// 		$indent = str_repeat("\t", $depth);
	// 		$output .= "$indent</ul></div>\n";
	// 	}
	// }

add_filter('wp_nav_menu_objects', function($items, $args) {

    if ($args->theme_location !== 'productos') {
        return $items;
    }

    $i = 0;

    foreach ($items as $item) {
        $i++;
        $item->image_index = $i;
    }

    return $items;

}, 10, 2);
add_filter('nav_menu_link_attributes', function($atts, $item, $args) {

    if ($args->theme_location === 'productos' && !empty($item->image_index)) {
        $atts['data-open'] = 'image-menu-' . $item->image_index;
    }

    return $atts;

}, 10, 3);

add_filter('wp_nav_menu_items', 'bloque_imagenes_desde_items_menu', 10, 2);
function bloque_imagenes_desde_items_menu($items, $args) {
    if ($args->theme_location !== 'productos') {
        return $items;
    }
    $menu_items = wp_get_nav_menu_items($args->menu->term_id);
    if (!$menu_items) {
        return $items;
    }
    $default_img_id = 779;
    $imagenes = [];
    foreach ($menu_items as $item) {
        $img = get_field('imagen_menu', $item);
		$image_alt = get_post_meta($img, '_wp_attachment_image_alt', true);
		$size = "";
		$active = 'd-n';
        if (!$img) { $img = $default_img_id; }
        $imagenes[] = $img;

    }
    if (!empty($imagenes)) {
        ob_start();
		$count = 0;
        echo '<div class="menu-extra-images d-n d-xl-b">';
        foreach ($imagenes as $img) {$count++;
			$active = ($count === 1) ? '' : 'd-n';
			echo '<div class="menu-img-item '. 'image-menu-' . $count . ' ' . $active .'">';
			    echo wp_get_attachment_image( $img, $size, "", array( "class" => "img-cover maw-100 h-a attachment-$size size-$size", "alt" => $image_alt ) );
			echo '</div>';
        }
        echo '</div>';
        $bloque = ob_get_clean();
        return $items . $bloque;
    }
    return $items;
}



add_action('wp_update_nav_menu', function ($menu_id) {
    $location_slug = 'tiendas';
    $locations = get_nav_menu_locations();
    if (!isset($locations[$location_slug])) {
        return;
    }
    if ((int) $locations[$location_slug] !== (int) $menu_id) {
        return;
    }
    $items = wp_get_nav_menu_items($menu_id);
    if (count($items) > 1) {
        $items_sorted = array_slice($items, 1);
        foreach ($items_sorted as $item) {
            wp_delete_post($item->ID, true);
        }
        add_action('admin_notices', function () {
            echo '<div class="notice notice-error"><p>Este menú solo puede tener un elemento. Los elementos adicionales han sido eliminados.</p></div>';
        });
    }
});
add_action('wp_update_nav_menu', function ($menu_id) {
    $location_slug = 'navbar';
    $locations = get_nav_menu_locations();
    if (!isset($locations[$location_slug])) {
        return;
    }
    if ((int) $locations[$location_slug] !== (int) $menu_id) {
        return;
    }
    $items = wp_get_nav_menu_items($menu_id);
    if (count($items) > 5) {
        $items_sorted = array_slice($items, 5);
        foreach ($items_sorted as $item) {
            wp_delete_post($item->ID, true);
        }
        add_action('admin_notices', function () {
            echo '<div class="notice notice-error"><p>Este menú solo puede tener 5 elementos. Los elementos adicionales han sido eliminados.</p></div>';
        });
    }
});



