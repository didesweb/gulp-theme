<?php

if ( ! defined( 'ABSPATH' ) ) { exit; }

    // Usamos HTML en los emails
    function set_html_content_type() {
        return 'text/html';
    }
    add_filter('wp_mail_content_type', 'set_html_content_type');

    // Indica el nombre que aparecerá como remitente del mensaje
    function wpb_sender_name( $original_email_from ) {
        return get_bloginfo('name');
    }
    add_filter( 'wp_mail_from_name', 'wpb_sender_name' );

    // Cambiar el asunto del email de recuperar contraseña
    // function custom_password_reset_subject($subject, $user_login, $user_data) {
    //     $site_name = get_bloginfo('name');
    //     $subject = 'Recuperación de contraseña en ' . $site_name;
    //     return $subject;
    // }
    // add_filter('retrieve_password_title', 'custom_password_reset_subject', 10, 3);

    // Cambiar la plantilla del email de recuperar contraseña
    function custom_password_reset_email_html($message, $key, $user_login, $user_data) {
        $reset_link = network_site_url("wp-login.php?action=rp&key=$key&login=" . rawurlencode($user_login), 'login');
        $site_name = get_bloginfo('name');
        $site_url = get_site_url();
        $font_stack = "'Open Sans', Roboto, Helvetica, Arial, sans-serif";
        $message = '
        <html>
        <head>
            <title>Recuperación de contraseña</title>
            <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Roboto&display=swap" rel="stylesheet">
        </head>
        <body style="font-family: ' . $font_stack . '; margin:0; padding:0;">
            <table width="100%" style="max-width:840px; text-align:center; background: #f5f5f5; font-family: ' . $font_stack . '; margin:0 auto;">
                <tr>
                    <td>
                        <br><br><br>
                        <img src="' . $site_url . '/app/images/logo.png" width="287px" style="width:287px;height:auto;">
                        <br>
                    </td>
                </tr>
            </table>

            <table width="100%" style="max-width:840px; text-align:center; background: #f5f5f5; font-family: ' . $font_stack . '; margin:0 auto;">
                <tr>
                    <td>
                        <br>
                        <p style="font-size:20px; margin:15px;">Hemos recibido una solicitud para restablecer tu contraseña en ' . $site_name . '.</p>
                        <p style="margin:15px;">Para continuar con el proceso, haz clic en el siguiente enlace: <a style="color:#000000;" href="' . $reset_link . '">Restablecer contraseña</a>.</p>
                        <br>
                        <p style="margin:15px 45px;">Si no realizaste esta solicitud, te recomendamos ignorar este mensaje. No se efectuará ningún cambio en tu cuenta sin tu autorización.</p>
                        <br><br>
                    </td>
                </tr>
            </table>

            <table width="100%" style="max-width:840px; text-align:center; background-color:#e6e6e5; color:#fff; font-family: ' . $font_stack . '; margin:0 auto;">
                <tr>
                    <td>
                        <br>
                        <img src="' . $site_url . '/app/images/logo-footer-mail.png" width="115px" style="width:115px;height:auto;">
                        <br><br>
                    </td>
                </tr>
            </table>
        </body>
        </html>
        ';

        return $message;
    }
    add_filter('retrieve_password_message', 'custom_password_reset_email_html', 10, 4);



    add_action('user_register', 'mi_email_bienvenida', 10, 1);
    function mi_email_bienvenida($user_id) {
        $user = get_userdata($user_id);
        $blogname = wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);
        $site_url  = get_site_url();
        $font_stack = "'Open Sans', Roboto, Helvetica, Arial, sans-serif";

        $message = '
        <html>
        <head>
            <title>Bienvenido/a</title>
            <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Roboto&display=swap" rel="stylesheet">
        </head>
        <body style="font-family:' . $font_stack . '; margin:0; padding:0;">
            <table width="100%" style="max-width:840px; text-align:center; background:#f5f5f5; margin:0 auto;">
                <tr>
                    <td>
                        <br><br><br>
                        <img src="' . $site_url . '/app/images/logo.png" width="287" style="width:287px;height:auto;">
                        <br>
                    </td>
                </tr>
            </table>

            <table width="100%" style="max-width:840px; text-align:center; background:#f5f5f5; margin:0 auto;">
                <tr>
                    <td>
                        <br>
                        <p style="font-size:20px; margin:15px;">Bienvenido/a</p>
                        <p style="margin:15px;">Hemos recibido tu solicitud de registro.</p>
                        <p style="margin:15px;">Crea tu contraseña para confirmar el registro en 
                            <a style="color:#000000;" href="' . wp_login_url() . '?action=rp&key=' . get_password_reset_key($user) . '&login=' . rawurlencode($user->user_login) . '">este enlace</a>.
                        </p>
                        <br>
                        <p style="font-size:20px; margin:15px;">Gracias por confiar en ' . $blogname . '</p>
                        <br><br>
                    </td>
                </tr>
            </table>

            <table width="100%" style="max-width:840px; text-align:center; background-color:#e6e6e5; margin:0 auto;">
                <tr>
                    <td>
                        <br>
                        <img src="' . $site_url . '/app/images/logo-footer-mail.png" width="115" style="width:115px;height:auto;">
                        <br><br>
                    </td>
                </tr>
            </table>
        </body>
        </html>';

        wp_mail(
            $user->user_email,
            'Bienvenido a ' . $blogname,
            $message,
            array('Content-Type: text/html; charset=UTF-8')
        );
    }
    // Evitar que se envíe el aviso al admin
    if (!function_exists('wp_password_change_notification')) {
        function wp_password_change_notification($user) {
            // No hacemos nada aquí → anulamos el envío al admin
        }
    }

    // Enviar correo al usuario con tu diseño cuando cambia la contraseña
    add_action('after_password_reset', 'mi_email_password_changed', 10, 2);
    function mi_email_password_changed($user, $new_pass) {
        $blogname   = wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);
        $site_url   = get_site_url();
        $font_stack = "'Open Sans', Roboto, Helvetica, Arial, sans-serif";

        $message = '
        <html>
        <head>
            <title>Contraseña actualizada</title>
            <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Roboto&display=swap" rel="stylesheet">
        </head>
        <body style="font-family:' . $font_stack . '; margin:0; padding:0;">
            <table width="100%" style="max-width:840px; text-align:center; background:#f5f5f5; margin:0 auto;">
                <tr>
                    <td>
                        <br><br><br>
                        <img src="' . $site_url . '/app/images/logo.png" width="287" style="width:287px;height:auto;">
                        <br>
                    </td>
                </tr>
            </table>

            <table width="100%" style="max-width:840px; text-align:center; background:#f5f5f5; margin:0 auto;">
                <tr>
                    <td>
                        <br>
                        <p style="font-size:20px; margin:15px;">Hola ' . $user->display_name . '</p>
                        <p style="margin:15px;">Tu contraseña en <strong>' . $blogname . '</strong> ha sido actualizada correctamente.</p>
                        <p style="margin:15px;">Si no has realizado este cambio, ponte en contacto con soporte inmediatamente.</p>
                        <br>
                        <p style="font-size:20px; margin:15px;">Gracias por confiar en ' . $blogname . '</p>
                        <br><br>
                    </td>
                </tr>
            </table>

            <table width="100%" style="max-width:840px; text-align:center; background-color:#e6e6e5; margin:0 auto;">
                <tr>
                    <td>
                        <br>
                        <img src="' . $site_url . '/app/images/logo-footer-mail.png" width="115" style="width:115px;height:auto;">
                        <br><br>
                    </td>
                </tr>
            </table>
        </body>
        </html>';

        wp_mail(
            $user->user_email,
            'Tu contraseña ha sido actualizada en ' . $blogname,
            $message,
            array('Content-Type: text/html; charset=UTF-8')
        );
    }




    // Evitar que se envíe el aviso al admin
    add_filter('send_password_change_email', '__return_false');




    function custom_admin_user_notification_email_html($wp_new_user_notification_email, $user, $blogname) {
        $site_name = get_bloginfo('name');
        $site_url = get_site_url();
        $font_stack = "'Open Sans', Roboto, Helvetica, Arial, sans-serif";

        $wp_new_user_notification_email['subject'] = 'Nuevo usuario registrado en ' . $blogname;
        $wp_new_user_notification_email['message'] = '
        <html>
        <head>
            <title>Nuevo usuario registrado</title>
            <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Roboto&display=swap" rel="stylesheet">
        </head>
        <body style="font-family:' . $font_stack . '; margin:0; padding:0;">
            <table width="100%" style="max-width:840px; text-align:center; background:#f5f5f5; font-family:' . $font_stack . '; margin:0 auto;">
                <tr>
                    <td>
                        <br><br><br>
                        <img src="' . $site_url . '/app/images/logo.png" width="287px" style="width:287px;height:auto;">
                        <br>
                    </td>
                </tr>
            </table>

            <table width="100%" style="max-width:840px; text-align:left; background:#f5f5f5; font-family:' . $font_stack . '; margin:0 auto; padding:20px;">
                <tr>
                    <td>
                        <br>
                        <p style="font-size:20px; margin:15px;">Hola administrador/a,</p>
                        <p style="margin:15px;">Se ha registrado un nuevo usuario en <strong>' . $site_name . '</strong>.</p>
                        <p style="margin:15px;"><strong>Email:</strong> ' . $user->user_email . '</p>
                        <p style="margin:15px;">Puedes acceder a la administración para revisar los detalles del perfil o asignar roles si lo deseas.</p>
                        <br><br>
                    </td>
                </tr>
            </table>

            <table width="100%" style="max-width:840px; text-align:center; background-color:#e6e6e5; color:#fff; font-family:' . $font_stack . '; margin:0 auto;">
                <tr>
                    <td>
                        <br>
                        <img src="' . $site_url . '/app/images/logo-footer-mail.png" width="115px" style="width:115px;height:auto;">
                        <br><br>
                    </td>
                </tr>
            </table>
        </body>
        </html>
        ';
        return $wp_new_user_notification_email;
    }
    add_filter('wp_new_user_notification_email_admin', 'custom_admin_user_notification_email_html', 10, 3);

