<?php

    if ( ! defined( 'ABSPATH' ) ) { exit; }

    // Usar has children en acf
    add_filter('acf/location/rule_types', function($choices){
        $choices['Post']['has_children'] = 'Has Children';
        return $choices;
    });
    add_filter('acf/location/rule_values/has_children', function($choices){
        $choices['1'] = 'Si';
        $choices['0'] = 'No';
        return $choices;
    });
    add_filter('acf/location/rule_match/has_children', function($match, $rule, $options){
        $post_id = $options['post_id'] ?? null;
        if(!$post_id){
            return false;
        }
        $post_type = get_post_type($post_id);
        $allowed_cpts = ['espacio'];
        if(!in_array($post_type, $allowed_cpts)){
            return false;
        }
        $children = get_children([
            'post_parent' => $post_id,
            'post_type'   => $post_type,
            'numberposts' => 1,
        ]);
        $has_children = !empty($children);
        if($rule['operator'] == '=='){
            $match = ($has_children == (bool)$rule['value']);
        } elseif($rule['operator'] == '!='){
            $match = ($has_children != (bool)$rule['value']);
        }
        return $match;
    }, 10, 3);

    // Usar has_parent en ACF
    add_filter('acf/location/rule_types', function($choices){
        $choices['Post']['has_parent'] = 'Has Parent';
        return $choices;
    });

    add_filter('acf/location/rule_values/has_parent', function($choices){
        $choices['1'] = 'Sí';
        $choices['0'] = 'No';
        return $choices;
    });

    add_filter('acf/location/rule_match/has_parent', function($match, $rule, $options){
        $post_id = $options['post_id'] ?? null;
        if(!$post_id){
            return false;
        }

        $post_type = get_post_type($post_id);
        $allowed_cpts = ['espacio']; // ajusta según tus necesidades

        if(!in_array($post_type, $allowed_cpts)){
            return false;
        }

        $parent_id = wp_get_post_parent_id($post_id);
        $has_parent = !empty($parent_id);

        if($rule['operator'] == '=='){
            $match = ($has_parent == (bool)$rule['value']);
        } elseif($rule['operator'] == '!='){
            $match = ($has_parent != (bool)$rule['value']);
        }

        return $match;
    }, 10, 3);


    // acf_title_block
    function acf_title_block($field_name, $options = []) {
        $defaults = [
            'wrapper_class'    => '',
            'highlight_class'  => '',
            'enable_highlight' => true,
            'allowed_tags'     => ['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
        ];
        $opts = array_merge($defaults, $options);
        $field_value = function_exists('get_sub_field') && get_sub_field($field_name) ? get_sub_field($field_name) : get_field($field_name); 
        if ( !$field_value || empty(array_filter($field_value)) || !(function_exists('have_rows') && have_rows($field_name)) ) { 
            return; 
        }
        while (have_rows($field_name)) {
            the_row();
            $tag = get_sub_field('etiqueta') ?: 'p';
            if (!in_array($tag, $opts['allowed_tags'])) {
                $tag = 'p';
            }
            $feats = array_filter(array_map('trim', explode(',', get_sub_field('texto_destacado'))));
            $text  = get_sub_field('texto');
            if (!$text) {
                continue;
            }
            if ($opts['enable_highlight'] && !empty($feats)) {
                foreach ($feats as $feat) {
                    $text = preg_replace(
                        '/' . preg_quote($feat, '/') . '/i',
                        '<span class="' . esc_attr($opts['highlight_class']) . '">' . $feat . '</span>',
                        $text
                    );
                }
            }
            echo sprintf(
                '<%1$s class="%2$s">%3$s</%1$s>',
                esc_html($tag),
                esc_attr($opts['wrapper_class']),
                $text
            );
        }
    }

    // acf_btn_block
    function acf_btn_block($field_name, $options = []) {
        $defaults = [
            'button_class' => '',
        ];
        $opts = array_merge($defaults, $options);
        $has_rows = function_exists('have_rows') && have_rows($field_name);
        if (!$has_rows) {
            return;
        }
        while (have_rows($field_name)) {
            the_row();
            $text = get_sub_field('texto');
            $type = get_sub_field('tipo_de_enlace');
            if (!$text) {
                continue;
            }
            $link = '';
            $attr = '';
            switch ($type) {
                case 'Enlace interno':
                    $link = get_sub_field('enlace_interno');
                    break;
                case 'Enlace externo':
                    $link = get_sub_field('enlace_externo');
                    $attr = 'rel="nofollow"';
                    break;
                case 'Archivo':
                    $link = get_sub_field('archivo');
                    $attr = 'download';
                    break;
                case 'Ancla':
                    $link = get_sub_field('ancla');
                    break;
            }
            if (!$link) {
                continue;
            }
            echo sprintf(
                '<a href="%1$s" %2$s class="%3$s">%4$s</a>',
                esc_url($link),
                $attr,
                esc_attr($opts['button_class']),
                esc_html($text)
            );
        }
    }

    // acf_image
    function acf_img_block($field_name, $options = []) {
        $defaults = [
            'size'         => 'full',
            'class'        => '',
            'fallback_alt' => '',
            'lazy'         => true,
        ];
        $opts = array_merge($defaults, $options);
        if (function_exists('get_sub_field') && get_sub_field($field_name)) { 
            $image_id = get_sub_field($field_name); 
        } else { 
            $image_id = get_field($field_name); 
        }
        if (!$image_id) {
            return;
        }
        $alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
        if (!$alt) {
            $alt = $opts['fallback_alt'];
        }
        $classes = trim($opts['class'] . " attachment-{$opts['size']} size-{$opts['size']}");
        $extra_attrs = [];
        if ($opts['lazy']) {
            $extra_attrs['loading'] = 'lazy';
        }
        echo wp_get_attachment_image(
            $image_id,
            $opts['size'],
            false,
            array_merge([
                'class' => $classes,
                'alt'   => $alt
            ], $extra_attrs)
        );
    }

    // acf_desc
    function acf_desc_block($field_name, $options = []) {
        $defaults = [
            'wrapper'       => true,
            'wrapper_class' => 'c-white mt-15 mt-md-30 mt-xl-45',
            'fallback'      => '',
        ];
        $opts = array_merge($defaults, $options);
        $value = function_exists('get_sub_field') && get_sub_field($field_name)
            ? get_sub_field($field_name)
            : get_field($field_name);
        if (!$value) {
            if (!empty($opts['fallback'])) {
                if ($opts['wrapper']) {
                    echo '<div class="' . esc_attr($opts['wrapper_class']) . '">' . $opts['fallback'] . '</div>';
                } else {
                    echo $opts['fallback'];
                }
            }
            return;
        }
        if ($opts['wrapper']) {
            echo sprintf(
                '<div class="%1$s">%2$s</div>',
                esc_attr($opts['wrapper_class']),
                $value
            );
        } else {
            echo $value;
        }
    }
