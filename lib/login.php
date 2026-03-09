<?php

  if ( ! defined( 'ABSPATH' ) ) { exit; }

  // Personalizar login
  add_filter( 'sanitize_user', function( $sanitized_user, $raw_user, $strict ) {
      if ( $raw_user != '' ) {
          return $sanitized_user;
      }
      if ( ! empty ( $_REQUEST['action'] ) && $_REQUEST['action'] === 'register' && is_email( $_POST['user_email'] ) ) {
          return $_POST['user_email'];
      }
      return $sanitized_user;
  }, 10, 3 );
  add_filter( 'validate_username', function( $valid, $username ) {
      if ( $valid ) {
          return $valid;
      }
      if ( ! empty ( $_REQUEST['action'] ) && $_REQUEST['action'] === 'register' && is_email( $_POST['user_email'] ) ) {
          return true;
      }
      return is_email( $username );
  }, 10, 2 );

  // Personalizar login
  function my_custom_login_page_css() {
    echo "<style>#login h1 {
        text-align:center;
      }</style>";
    echo '
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        <link rel="stylesheet" href="' . get_site_url() . '/wp-includes/css/dashicons.min.css?ver=6.7.2">
      <script>
        $(function(){
          $("#user_login").prop("type", "email");
          $("#user_login").prop("required", true);
          $("#user_login").prop("placeholder", "Correo electrónico");
          $("#user_login").attr("autocomplete","off");
          $("#user_pass").prop("placeholder", "Contraseña");
          $("#user_pass").prop("required", true);
          $("#user_pass").attr("autocomplete","off");
          $("#user_login").change(function() {
              $("#user_email").val($(this).val());
          });
          $("#registerform").removeAttr("novalidate");
          $("#first_name").prop("required", false);
        });
      </script>';
  }
  add_action('login_head', 'my_custom_login_page_css');

  function estilos_personalizados_login() {
      wp_enqueue_style('mi-estilo-login', get_stylesheet_directory_uri() . '/app/styles/login.css');
  }
  add_action('login_enqueue_scripts', 'estilos_personalizados_login');

  function my_custom_login_url() {
    return get_bloginfo( 'url' );
  }
  add_filter( 'login_headerurl', 'my_custom_login_url' );

  function my_custom_login_url_title() {
    if ( !empty ( $_REQUEST['action'] ) && $_REQUEST['action'] === 'register' ) {
      return 'Crea tu cuenta';
    }
    if ( !empty ( $_REQUEST['action'] ) && $_REQUEST['action'] === 'lostpassword' ) {
      return 'Recupera tu contraseña';
    }
    if ( empty ( $_REQUEST['action'] ) ) {
      return 'Iniciar sesión';
    }
  }
  add_filter( 'login_headertext', 'my_custom_login_url_title' );

  function custom_login_title($title) {
      return get_bloginfo('name') . ' - Iniciar Sesión';
  }
  add_filter('login_title', 'custom_login_title');

  function custom_admin_favicon() {
    echo '<link rel="Shortcut Icon" type="image/x-icon" href="' . get_site_url() . '/app/images/favicon.ico" />';
  }
  add_action( 'admin_head', 'custom_admin_favicon');
  //add_action( 'login_head', 'custom_login_favicon');


  function custom_login_favicon() {
      wp_enqueue_style('custom-login-favicon', false);
      echo '<link rel="icon" href="' . get_stylesheet_directory_uri() . '/app/images/favicon.ico" type="image/x-icon">';
  }
  add_action('login_enqueue_scripts', 'custom_login_favicon');




  function add_navbar_to_login() {
      get_template_part('templates/header');
      wp_enqueue_style( 'style', get_template_directory_uri() . '/app/styles/main.css', array(), null, false);
  }
  add_action('login_enqueue_scripts', 'add_navbar_to_login');

  function eliminar_estilos_login_wp() {
      wp_dequeue_style('login');
      wp_deregister_style('login');
  }
  add_action('login_enqueue_scripts', 'eliminar_estilos_login_wp', 100);

  function eliminar_estilos_en_linea_wp() {
      remove_action('login_head', 'wp_print_styles', 10);
  }
  add_action('init', 'eliminar_estilos_en_linea_wp');

  function add_footer_to_login() {
      get_template_part('templates/footer');
  }
  add_action('login_footer', 'add_footer_to_login');

  // if ( ! is_admin() ) {
  //     add_filter( 'gettext', 'login_text' );
  //     add_filter( 'ngettext', 'login_text' );
  // }

  // function login_text( $translated ) {
  //     $translated = str_ireplace(
  //         array(
  //             'Nombre de usuario o correo electrónico',
  //             'Nombre de usuario',
  //             'Acceder',
  //             'Recibirás confirmación del registro por correo electrónico.',
  //             'Registro',
  //             'Obtener una contraseña nueva',
  //         ),
  //         array(
  //             'Correo electrónico',
  //             'Correo electrónico',
  //             'Iniciar sesión',
  //             'Recibirás confirmación en tu email para crear tu contraseña.',
  //             'Crear una cuenta',
  //             'Recuperar contraseña',
  //         ),
  //         $translated
  //     );
  //     return $translated;
  // }
