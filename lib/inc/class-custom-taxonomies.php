<?php

    if ( ! defined( 'ABSPATH' ) ) { exit; }

    class CustomTaxonomy {
        public $name;
        public $plural_name;
        public $genre;
        public $post_type = array();
        public $labels = array();
        public $options = array();
        public $plural;
        public function __construct($singular_name, $plural_name, $genre, $post_type = array()) {
            $normalized_post_types = (array) $post_type;
            $normalized_post_types = array_unique(array_map('strtolower', $normalized_post_types));
            $args = array(
                'name'       => $this->sanitize_slug($singular_name),
                'plural'     => $plural_name,
                'genre'      => $genre,
                'post_type'  => $normalized_post_types,
                'labels'     => array(),
                'options'    => array(),
                'help'       => null
            );
            $this->name       = $args['name'];
            $this->plural     = $args['plural'];
            $this->genre      = $args['genre'];
            $this->post_type  = $args['post_type'];
            $this->labels     = $args['labels'];
            $this->options    = $args['options'];
            if (! isset($this->labels['singular'])) {
                $this->labels['singular'] = $this->prettify_words($this->name);
            }
            if (! isset($this->labels['plural'])) {
                $this->labels['plural'] = $this->plural;
            }
            if (! isset($this->labels['genre'])) {
                $this->labels['genre'] = $this->genre;
            }
            if (!taxonomy_exists($this->name)) {
                add_action('init', array($this, 'register_custom_taxonomy'), 0);
            }
        }
        public function register_custom_taxonomy() {
            $labels = array(
                'name'              => $this->labels['plural'],
                'singular_name'     => $this->labels['singular'],
                'menu_name'         => $this->labels['plural'],
                'search_items'      => 'Buscar ' . $this->labels['plural'],
                'all_items'         => 'Tod' . $this->labels['genre'] . 's l' . $this->labels['genre'] . 's ' . $this->labels['plural'],
                'edit_item'         => 'Editar ' . $this->labels['singular'],
                'add_new_item'      => 'Añadir nuev' . $this->labels['genre'] . ' ' . $this->labels['singular'],
            );
            $options = array_merge(
                array(
                    'hierarchical'      => true,
                    'labels'            => $labels,
                    'rewrite'           => array(
                        'slug' => $this->name,
                        'with_front' => false
                    ),
                    'show_admin_column' => true
                ),
                $this->options
            );
            register_taxonomy($this->name, $this->post_type, $options);
        }
        public function sanitize_slug($string) {
            return sanitize_title($string);
        }
        public function prettify_words($words) {
            return ucwords(str_replace('-', ' ', $words));
        }
    }



// Crear una taxonomía "Género" para el CPT "libro"
// $taxonomy = new CustomTaxonomy('Etiqueta', 'Etiquetas', 'a', 'pelicula'); // puede ser un post type
// $taxonomy = new CustomTaxonomy('Etiqueta', 'Etiquetas', 'a', array('delegacion', 'curso')); // o varios post types
// $taxonomy->options = array(
//     'hierarchical' => false,
//     'rewrite' => array('slug' => 'etiqueta')
// );
