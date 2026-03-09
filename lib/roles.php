<?php

	if ( ! defined( 'ABSPATH' ) ) { exit; }

	/* Redirigir usuarios según su rol, si el rol está en el array, redirigimos allí, si no redirigiremos a la home */
	function roque_redirect_by_role_dynamic( $redirect_to, $request, $user ) {
		if ( isset( $user->roles ) && is_array( $user->roles ) ) {
			$role = $user->roles[0];
			$role_redirects = array(
				'administrator' => admin_url(),
				'editor'        => home_url(),
				'author'        => home_url(),
				'contributor'   => home_url(),
				'subscriber'    => home_url(),
			);
			if ( array_key_exists( $role, $role_redirects ) ) {
				return $role_redirects[$role];
			}
		}
		return home_url();
	}
	add_filter( 'login_redirect', 'roque_redirect_by_role_dynamic', 10, 3 );
