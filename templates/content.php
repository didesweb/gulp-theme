<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="col-12 col-md-6 col-lg-4 mb-30 px-15">
    <div class="bd-neutral-20 bd-1 transition-all bd-hv-red cur-p bdrs-32 mb-10 h-100 content-post ov-h linked-content-within">
        <div class="pos-r">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'custom_medium', array( 'class' => 'maw-100 h-a w-100 content-img' ) ); ?>
            <?php endif; ?>
        </div>
        <div class="px-25 py-25">
            <div class="">
                <div class="d-f fxw-w ai-fs">
                    <div class="col-12">
                        <?php
                            $mostrar_todas = false;
                            $categories = get_the_category();
                            $wpseo_primary_term = 'category';
                            //$categories = get_the_terms( get_the_ID(), 'clase' );
                            //$wpseo_primary_term = 'clase';
                            if ( ! empty( $categories ) && is_array($categories) ) {
                                $output = '';
                                if ( $mostrar_todas ) {
                                    foreach ( $categories as $category ) {
                                        $output .= '<span class="d-ib bdrs-32 tt-u fw-500 py-4 px-15 fz-14 fz-xl-15 fz-xxl-16 c-dark bg-hv-neutral-05 transition-all bd-1 bd-neutral-20">' . esc_html( $category->name ) . '</span> ';
                                    }
                                } else {
                                    $category = null;
                                    if ( class_exists('WPSEO_Primary_Term') ) {
                                        $primary_cat = new WPSEO_Primary_Term( $wpseo_primary_term, get_the_ID() );
                                        $primary_cat_id = $primary_cat->get_primary_term();
                                        $category = get_term( $primary_cat_id );

                                        if ( empty($primary_cat_id) || is_wp_error($category) ) {
                                            $category = $categories[0];
                                        }
                                    } else {
                                        $category = $categories[0];
                                    }
                                    if ( ! is_wp_error( $category ) ) {
                                        $output .= '<span class="d-ib bdrs-32 tt-u fw-500 py-4 px-15 fz-14 fz-xl-15 fz-xxl-16 c-dark bg-hv-neutral-05 transition-all bd-1 bd-neutral-20">' . esc_html( $category->name ) . '</span>';
                                    }
                                }
                                echo '<p class="post-categories">' . $output . '</p>';
                            }
                        ?>
                        <h2 class="entry-title fz-20 fz-xxl-24 lh-xxl-31 fw-600 mb-15 mt-15 max-line-3" title="<?php echo get_the_title(); ?>">
                            <a href="<?php echo get_the_permalink(); ?>" class="c-dark permalink">
                                <?php echo get_the_title(); ?>
                            </a>
                        </h2>
                    </div>
                    <div class="col-12">
                        <div class="entry-summary c-gray-60 fz-15 fz-sm-16 fz-lg-15 fz-xl-16 mb-15 max-line-2">
                            <?php echo get_excerpt(95); ?>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="entry-meta c-gray-50 mb-20">
                            <time class="updated d-i d-md-b d-xl-i" datetime="<?= get_post_time('c', true); ?>">
                                <?= get_the_date('d') . '/' . get_the_date('m') . '/' . get_the_date('Y'); ?>	
                            </time>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>