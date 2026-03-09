<?php

    if ( ! defined( 'ABSPATH' ) ) { exit; }

    add_action("wp_ajax_load_all_products", "loadAllProducts");
    add_action("wp_ajax_nopriv_load_all_products", "loadAllProducts");

    function loadAllProducts() {
        $data = array();

        if ($_GET['taxonomy'] && $_GET['terms']) {
            $params = array(
                'post_type'      => $_GET['post_type'],
                'posts_per_page' => $_GET['post_per_page'],
                'paged'          => $_GET['paged'],
                'offset'         => $_GET['offset'],
                'order'          => $_GET['order'],
                'orderby'        => $_GET['orderby'],
                'tax_query'      => array(
                    array(
                        'taxonomy' => $_GET['taxonomy'],
                        'field'    => 'slug',
                        'terms'    => $_GET['terms'],
                    )
                ),
                'post_status'    => 'publish',
            );
        } else {
            $params = array(
                'post_type'      => $_GET['post_type'],
                'posts_per_page' => $_GET['post_per_page'],
                'paged'          => $_GET['paged'],
                'offset'         => $_GET['offset'],
                'order'          => $_GET['order'],
                'orderby'        => $_GET['orderby'],
                'post_status'    => 'publish',
            );
        }

        if ($_GET['orderby'] == 'price') {
            $params['orderby'] = 'meta_value_num';
            $params['meta_key'] = '_price';
        }

        $offset = absint($params['offset']);
        $params['offset'] = absint(($params['paged'] - 1) * $params['posts_per_page']) + $offset;

        $the_query = new WP_Query($params);
        $content = '';

        if ($the_query->have_posts()) {
            while ($the_query->have_posts()) {
                $the_query->the_post();
                ob_start();
                get_template_part('woocommerce/content', get_post_type() != 'post' ? get_post_type() : get_post_format());
                $content .= ob_get_contents();
                ob_end_clean();
            }
            wp_reset_postdata();
            wp_reset_query();
        }

        $data['pages'] = $the_query->max_num_pages;
        $data['content'] = $content;

        die(json_encode($data));
    }
    ?>
