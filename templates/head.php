<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<head>
    <?php if( function_exists('get_field') && get_field('header_scripts_top', 'option') ): ?>
        <?php echo get_field('header_scripts_top', 'option'); ?>
    <?php endif; ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="<?php echo get_site_url(); ?>/app/images/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="<?php echo get_site_url(); ?>/app/images/favicon.svg" />
    <link rel="shortcut icon" href="<?php echo get_site_url(); ?>/app/images/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_site_url(); ?>/app/images/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="gulp-theme" />
    <link rel="manifest" href="<?php echo get_site_url(); ?>/app/images/site.webmanifest" />
    <?php wp_head(); ?>
    <?php if( function_exists('have_rows') && have_rows('cookies', 'option') ): $count_script = 0; ?>
        <?php while ( have_rows('cookies', 'option') ) : the_row(); $count_script++; ?>
            <?php if(isset($_COOKIE[ 'cookie' . $count_script ])): ?>
                <?php echo get_sub_field('script_cookie', 'option'); ?>
            <?php endif; ?>
        <?php endwhile; ?>
    <?php endif; ?>
    <?php if( function_exists('get_field') && get_field('header_scripts', 'option') ): ?>
        <?php echo get_field('header_scripts', 'option'); ?>
    <?php endif; ?>
</head>