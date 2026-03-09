<?php 
    if ( ! defined( 'ABSPATH' ) ) {
        exit;
    }
?>
<?php use Roots\Sage\Setup; use Roots\Sage\Wrapper; ?>
<?php do_action('get_header'); ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<?php get_template_part('templates/head'); ?>
<body <?php body_class('ov-h'); ?>>
    <?php if ( function_exists( 'gtm4wp_the_gtm_tag' ) ) { gtm4wp_the_gtm_tag(); } ?>
    <?php if(  function_exists('get_field') && get_field('body_scripts', 'option') ): ?>
        <?php echo get_field('body_scripts', 'option'); ?>
    <?php endif; ?>
    <?php get_template_part('templates/header'); ?>
    <div class="wrap pos-r" role="document">
        <main class="main">
            <?php include Wrapper\template_path(); ?>
        </main>
    </div>
    <?php get_template_part('templates/newsletter'); ?>
    <?php get_template_part('templates/footer'); ?>
    <?php get_template_part('templates/cookies'); ?>
    <?php do_action('get_footer'); ?>
    <?php wp_footer(); ?>
    <?php if( function_exists('get_field') && get_field('footer_scripts', 'option') ): ?>
        <?php echo get_field('footer_scripts', 'option'); ?>
    <?php endif; ?>
</body>
</html>