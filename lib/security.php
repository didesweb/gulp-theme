<?php

  if ( ! defined( 'ABSPATH' ) ) { exit; }

  if (!is_admin()) {
    // Author restricted
    add_filter('init', function($a){
      global $wp_rewrite; $wp_rewrite->author_base = ""; $wp_rewrite->flush_rules();
    });
    function del_auth_prmlnk() {
      global $wp_rewrite;
      $wp_rewrite->author_base = '';
      $wp_rewrite->author_structure = "/404/" . $wp_rewrite->author_base;
      add_rewrite_rule('usuario/([^/]+)/?$', 'index.php?author_name=$matches[1]', 'top');
    }
    add_action('init','del_auth_prmlnk');  
  }

  // Delete html in comments
  add_filter('pre_comment_content', 'wp_specialchars');

  // Delete login errors
  function ddw_log_err_msg() {
  return '';
  }
  add_filter('login_errors', 'ddw_log_err_msg');

  // Filter_xmlrpc_method
  function filter_xmlrpc_method($methods) {
    unset($methods['pingback.ping']);
    return $methods;
  }
  add_filter('xmlrpc_methods', 'filter_xmlrpc_method', 10, 1);

  // Filter_headers
  function filter_headers($headers) {
    if (isset($headers['X-Pingback'])) {
      unset($headers['X-Pingback']);
    }
    return $headers;
  }
  add_filter('wp_headers', 'filter_headers', 10, 1);

  // Filter_rewrites
  function filter_rewrites($rules) {
    foreach ($rules as $rule => $rewrite) {
      if (preg_match('/trackback\/\?\$$/i', $rule)) {
        unset($rules[$rule]);
      }
    }
    return $rules;
  }
  add_filter('rewrite_rules_array', 'filter_rewrites');

  // Kill_pingback_url
  function kill_pingback_url($output, $show) {
    if ($show === 'pingback_url') {
      $output = '';
    }
    return $output;
  }
  add_filter('bloginfo_url', 'kill_pingback_url', 10, 2);

  // Kill_xmlrpc
  function kill_xmlrpc($action) {
    if ($action === 'pingback.ping') {
      wp_die('Pingbacks are not supported', 'Not Allowed!', ['response' => 403]);
    }
  }
  add_action('xmlrpc_call', 'kill_xmlrpc');

  // bloquear eliminado de papelera
  add_action( 'init', function() {
      remove_action( 'wp_scheduled_delete', 'wp_scheduled_delete' );
  });

  // Bloquear la publicación por email
add_filter('enable_post_by_email_configuration', '__return_false');
add_action('admin_menu', function() {
    remove_submenu_page('options-general.php', 'post-by-email');
});

// redirigir a 404 si no estas logueado en wp-admin, en wp-login.php solo si está AIOS activa la opción de fuierza bruta 
add_action('init', function () {
    $aios_active = defined('AIO_WP_SECURITY_VERSION');
    $custom_slug = $aios_active ? get_option('aio_wp_security_brute_force_login_page_slug') : '';
    $custom_login_url = $custom_slug ? '/' . trim($custom_slug, '/') . '/' : '/wp-login.php';
    if (is_user_logged_in()) {
        return;
    }
    $uri = $_SERVER['REQUEST_URI'];
    if ( strpos($uri, '/wp-admin/load-styles.php') !== false || strpos($uri, '/wp-admin/load-scripts.php') !== false || strpos($uri, '/wp-admin/admin-ajax.php') !== false || strpos($uri, '/wp-admin/admin-post.php') !== false ) {
        return;
    }
    if (strpos($uri, '/wp-admin') === 0) {
        wp_redirect(home_url('/404'));
        exit;
    }
    if ($aios_active && $custom_slug && strpos($uri, '/wp-login.php') !== false) {
        wp_redirect(home_url('/404'));
        exit;
    }
});