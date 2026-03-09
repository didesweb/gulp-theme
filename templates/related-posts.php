<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php
    global $post;
    $cat = wp_get_post_categories( $post->ID );
    $args=array(
        'category__in' => $cat,
        'post__not_in' => array($post->ID),
        'posts_per_page'=>3,
    );
    $my_query = new wp_query( $args );
?>

<?php if ($my_query->have_posts()): ?>
    <div class="bg-light relatedposts">
        <div class="box mx-a pt-30 pb-90 mb-90 px-15">
            <div class="d-f fxw-w">
                <div class="col-12"> 
                        <div class="col-12 mb-15"> 
                            <div class="d-f fxw-w ai-c m-ng-15 py-md-30">
                                <div class="col-12 px-15"> 
                                    <p class="fz-28 fz-xxl-40 fw-700">
                                        <span class="c-dark"><?php esc_html_e( 'Artículos', 'loxam' ); ?></span> 
                                        <span class="c-red"><?php esc_html_e( 'relacionados', 'loxam' ); ?></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="d-f fxw-w m-ng-15">
                            <?php while( $my_query->have_posts() ) : $my_query->the_post(); ?>
                                <?php get_template_part('templates/content'); ?>
                            <?php endwhile; ?>
                            <?php wp_reset_query(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="pb-90 mb-90"></div>
<?php endif ?>