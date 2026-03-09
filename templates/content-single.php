<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php while (have_posts()) : the_post(); ?>
    <div id="bloque-1" class="pt-60 pt-xxl-75 pos-r header-blog bdb-1 bd-neutral-20 pb-45">
        <div class="box mx-a px-15">
            <div class="">
                <div class="d-f fxw-w m-ng-15 pb-30">
                    <div class="col-12 col-xxl-7 mx-a ta-c px-15"> 
                        <div class="term mb-20">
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
                                            $output .= '<span class="d-ib bdrs-32 tt-u fw-500 py-4 px-15 fz-14 fz-xl-15 fz-xxl-18 c-dark bg-hv-neutral-05 transition-all bd-1 bd-neutral-20">' . esc_html( $category->name ) . '</span> ';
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
                                            $output .= '<span class="d-ib bdrs-32 tt-u fw-500 py-4 px-15 fz-14 fz-xl-15 fz-xxl-18 c-dark bg-hv-neutral-05 transition-all bd-1 bd-neutral-20">' . esc_html( $category->name ) . '</span>';
                                        }
                                    }
                                    echo '<p class="post-categories">' . $output . '</p>';
                                }
                            ?>
                        </div>
                        <h1 class="fz-28 fz-sm-36 fz-md-44 fz-lg-48 fz-xl-48 lh-xl-52 mt-30 c-dark fw-700 title-post mb-25">
                            <?php echo get_the_title(); ?>
                        </h1>
                        <div class="contenidos excerpt mb-25 fz-18 mx-15">
                            <?php echo get_excerpt(151); ?>
                        </div>
                     </div>
                    <div class="col-12 px-15 mx-a ta-c">
                        <div class="my-30">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'blog_large', array( 'class' => 'maw-100 h-a d-ib bdrs-24' ) ); ?>
                            <?php endif; ?>
                        </div>
                        <div class="data">
                            <time class="fecha updated d-i fz-14" datetime="<?= get_post_time('c', true); ?>">
                                <?= get_the_date('d'); ?> de   		
                                <?= ucfirst(get_the_date('F')); ?> de 	
                                <?= get_the_date('Y'); ?> - 
                                <?php echo wp_lecture_time_bloques() . ' de lectura'; ?>		
                            </time>
                        </div>
                        <div class="author pb-15 pb-md-30 fw-700">
                                <?php esc_html_e( 'Escrito por ', 'loxam' ); ?> 
                                <?php
                                    $author_id = get_the_author_meta('ID');
                                    $display_name = get_the_author_meta('display_name', $author_id);
                                    $first_name = get_the_author_meta('first_name', $author_id);
                                    $last_name = get_the_author_meta('last_name', $author_id);
                                    $email = get_the_author_meta('user_email', $author_id);
                                    if (!empty($display_name)) {
                                        echo esc_html($display_name);
                                    } elseif (!empty($first_name) || !empty($last_name)) {
                                        echo esc_html(trim("$first_name $last_name"));
                                    } else {
                                        echo esc_html($email);
                                    }
                                ?>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>

    <div id="bloque-2" class="pos-r pt-md-30 pt-xxl-60">
        <div class="box mx-a my-30 px-15">
            <div class="d-f fxw-w m-ng-15">
                <div class="col-12 col-lg-9 px-15 scroll-content" id="scrollContent">
                    <div class="tabla-contenidos bg-neutral-05 bdrs-16 bdrs-sm-24 px-15 p-sm-25 mb-30">
                        <div class="fz-18 fz-sm-20 fz-xl-22 fw-700 pos-r">
                            <div><?php esc_html_e( 'Tabla de contenidos:', 'loxam' ); ?></div>
                            <div class="pos-a r-0 t-0">
                                <span class="icon icon-angle-down cur-p open-list"></span>
                            </div>
                        </div>
                        <ul class="pl-25 pt-15 d-n" id="table-list-contenidos">
                            <?php if( function_exists('have_rows') && have_rows('bloques') ): $count = 0; ?>
                                <?php while ( have_rows('bloques') ) : the_row(); ?>
                                    <?php if( function_exists('get_sub_field') && get_sub_field('titulo_del_bloque') ): $count++; ?>
                                        <li class="my-2">
                                            <a class="c-neutral-70 d-b py-2 enlace-contenidos" href="#bloque-contenidos-<?php echo $count; ?>">
                                                <?php echo get_sub_field('titulo_del_bloque'); ?>
                                            </a>    
                                        </li>
                                    <?php endif; ?>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div class="contenidos contenidos-posts">
                        <div class="mt-30">
                            <?php the_content(); ?>
                        </div>
                        <?php if( function_exists('have_rows') && have_rows('bloques') ): $count = 0; ?>
                            <?php while ( have_rows('bloques') ) : the_row(); ?>
                                <?php if( function_exists('get_sub_field') && get_sub_field('editor') ): ; ?>
                                    <?php if( function_exists('get_sub_field') && get_sub_field('titulo_del_bloque') ): $count++; ?><?php endif; ?>
                                    <div id="bloque-contenidos-<?php echo $count; ?>" class="mt-30">
                                        <?php echo get_sub_field('editor'); ?>
                                    </div>
                                <?php endif; ?>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-12 col-lg-3 px-15 pos-r">
                    <div class="pl-xxl-90 mt-30 mt-lg-0" id="stickyBlock">
                        <?php get_template_part('templates/share-rrss'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="bloque-10" class="pos-r bdt-1 bd-neutral-20 mt-60">
        <?php get_template_part('templates/related', 'posts'); ?>
    </div>
<?php endwhile; ?>  