<?php
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly.
	}
?>
<?php if(function_exists('get_field')): ?>
	<?php $blog_page_id = get_option('page_for_posts'); ?>
	<?php $featured_posts = get_field('destacados_pagina_blog', $blog_page_id); ?>
	<?php $excluded_ids = get_field('destacados_pagina_blog', $blog_page_id); ?>
	<?php if (!is_array($excluded_ids)) { $excluded_ids = array();} ?>
	<?php $paged = get_query_var('paged') ? get_query_var('paged') : 1; ?>
<?php endif; ?>


<?php if (have_posts()) : ?>
	<div class="box mx-a px-15">
		<div class="d-f fxw-w m-ng-15">
			<div class="col-12 px-15 ta-c py-30 mt-5">
				<?php if( have_rows('titulo_pagina_blog', $blog_page_id) ): ?>
					<?php while ( have_rows('titulo_pagina_blog', $blog_page_id) ) : the_row(); ?>
						<?php $mostrar_titulo = get_sub_field('mostrar_titulo_paginas'); ?>
						<?php if($mostrar_titulo != 'No mostrar'): ?>
							<div class="box mx-a mt-30 px-15">
								<div class="d-f fxw-w ai-c m-ng-15">
									<div class="col-12 px-15">
										<?php if($mostrar_titulo == 'Por defecto'): ?>
											<h1 class="fz-32 fz-sm-38 fz-md-42 fz-lg-48 fz-xl-52 fz-xxl-60 c-black fw-600">
												<?php echo get_the_title(); ?>
											</h1>
										<?php else: ?>
											<?php 
												$etiqueta = get_sub_field('etiqueta');
												$destacados = explode(',', get_sub_field('texto_destacado'));
												$texto = get_sub_field('texto');
											?>
											<?php if ( !empty($texto) ): ?>
												<?php 
													$mostrar_acf = true;
													foreach ($destacados as $destacado) {
														$destacado = trim($destacado);
														if (!empty($destacado)) {
															$texto = preg_replace('/' . preg_quote($destacado, '/') . '/i', '<span class="c-red">' . $destacado . '</span>', $texto);
														}
													}
												?>
												<<?php echo $etiqueta; ?> class="fz-32 fz-sm-38 fz-md-42 fz-lg-48 fz-xl-52 fz-xxl-60 c-black fw-600">
													<?php echo $texto; ?>
												</<?php echo $etiqueta; ?>>
											<?php endif; ?>
										<?php endif; ?>
									</div>
								</div>
							</div>
						<?php else: ?>
							<div class="pb-30"></div>
						<?php endif; ?>
					<?php endwhile; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php if(!is_paged() && is_home()) : ?>
		<div class="box mx-a px-15">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 col-lg-10 mx-a col-xl-12 px-15 mb-30 mb-xl-60">
					<?php if( $featured_posts ): ?>
						<div id="slider-blog" class="pb-90">
							<?php foreach( $featured_posts as $post ): ?>
								<?php setup_postdata($post); ?>
								<div class="bg-gray-00 bdrs-32 mx-a col-12 col-sm-11 col-md-10 col-lg-7 col-xl-12 ov-h p-40 bd-1 bd-neutral-20">
									<div class="d-f fxw-w m-ng-15">
										<div class="col-12 col-xl-5 px-15 order-2 "> 
											<div class="pl-xl-35 pr-xl-10 pt-30"> 
												<?php
													$mostrar_todas = false;
													//$categories = get_the_category();
													//$wpseo_primary_term = 'category';
													$categories = get_the_terms( get_the_ID(), 'category' );
													$wpseo_primary_term = 'category';
													$output = '';
													if ( ! empty( $categories ) && is_array($categories) ) {
														if ( $mostrar_todas ) {
															foreach ( $categories as $category ) {
																$output .= '<span class="c-dark bg-white bdrs-50 tt-u fw-600 fz-14 fz-md-16 py-3 px-15 bd-1 bd-neutral-20">' . esc_html( $category->name ) . '</span> ';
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
																$output .= '<span class="c-dark bg-white bdrs-50 tt-u fw-600 fz-14 fz-md-16 py-3 px-15 bd-1 bd-neutral-20">' . esc_html( $category->name ) . '</span>';
															}
														}
													}
												?>
												<div class="d-md-f fxw-w ai-c">
													<p class="post-categories mr-md-30"><?php echo $output; ?></p>
													<time class="updated d-b mt-15 mt-md-0 fz-14 fz-md-16" datetime="<?= get_post_time('c', true); ?>">
														<?= get_the_date('d'); ?>/<?= get_the_date('m'); ?>/<?= get_the_date('Y'); ?>		
													</time>
												</div>
												<h2 class="fz-18 fz-sm-20 fz-md-20 fz-xl-22 fz-xxl-24 fz-xxl-28 lh-30 fw-700 mt-15 mt-md-40 mb-20 c-dark max-line-2">
													<?php echo get_the_title(); ?>
												</h2>
												<div class="mb-30 mb-md-60 lh-22 max-line-3 max-line-xl-2 max-line-xxl-3">
													<?php echo get_excerpt(152); ?>
												</div>
												<div class="">
													<a href="<?php echo get_the_permalink(); ?>" class="d-ib c-red c-hv-red-dark td-u fz-15 fz-md-16 fz-lg-18 fz-xl-20 fw-600 transition-all">
														<?php esc_html_e( 'Seguir leyendo', 'loxam' ); ?><i class="d-ib ml-10 icon-angle-right icon-bold fz-16"></i>
													</a>
												</div>
											</div>
										</div>
										<div class="col-12 col-xl-7 px-15 order-1 ">
											<?php if ( has_post_thumbnail() ) : ?>
												<?php the_post_thumbnail( 'blog_medium_large', array( 'class' => 'maw-100 h-a ta-c d-b mx-a bdrs-20' ) ); ?>
											<?php endif; ?>
										</div>
									</div>
								</div>
								
							<?php endforeach; ?>
						</div>
						<?php wp_reset_postdata(); ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
	<div class="bdt-1 bdb-1 bd-neutral-20 mt-10">
		<div class="box mx-a my-15 px-15">
			<div class="d-f fxw-w ai-c">
				<div class="col-12 col-md-6">
					<?php if( function_exists('have_rows') && have_rows('titulo_posts_pagina_blog', $blog_page_id) ): ?>
						<?php while ( have_rows('titulo_posts_pagina_blog', $blog_page_id) ) : the_row(); ?>
						<?php $etiqueta = get_sub_field('etiqueta'); ?>
						<?php $destacados = explode(',', get_sub_field('texto_destacado') ); ?>
						<?php $texto = get_sub_field('texto'); ?>
						<?php foreach ($destacados as $destacado) { ?>
							<?php $destacado = trim($destacado); ?>
							<?php if (!empty($destacado)) { ?>
								<?php $texto = preg_replace('/' . preg_quote($destacado, '/') . '/i', '<span class="c-red">' . $destacado . '</span>', $texto); ?>
								<?php }else{ ?>
									<?php $texto = $texto; ?>
									<?php } ?>
						<?php } ?>
						<<?php echo $etiqueta; ?> class="fz-32 fz-xxl-40 fw-600">
						<?php echo $texto; ?>
						</<?php echo $etiqueta; ?>>
						<?php endwhile; ?>
					<?php endif; ?>
				</div>
				<div class="col-12 col-md-6 ta-r">
					<form role="search" method="get" class="search-form d-n d-lg-ib pos-r" action="<?php echo esc_url(home_url('/')); ?>">
					<input type="search" class="search-field search-blog" placeholder="<?php esc_html_e( 'Buscar ...', 'loxam' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
					<button type="submit" class="search-submit btn btn-red ml-15" aria-label="Buscar">
						<?php esc_html_e( 'Buscar', 'loxam' ); ?>
					</button>
					</form>
				</div>
			</div>
		</div>
	</div>
	<div class="box mx-a px-15">
		<div class="d-f fxw-w m-ng-15">
			<div class="col-9 mx-a px-15 mt-lg-30 mb-45<?php if(is_paged()) : ?><?php endif; ?>">
				<div class="d-lg-f fxw-w ai-c jc-lg-sb">
					<div class="ta-c mt-30 mt-xl-45 mb-15">
						<a class="d-ib bdrs-16 py-8 py-sm-12 px-15 px-xl-20 px-xl-30 fz-14 fz-lg-15 fz-xl-16 fz-xxl-18 transition-all bd-1 mx-8 mb-10 <?php if(is_home()){ ?>bg-red-light cur-d bd-red-light c-red<?php }else{ ?>bg-white bd-neutral-20 c-dark bg-hv-neutral-05<?php } ?>" href="<?php echo get_permalink( get_option( 'page_for_posts' ) ); ?>">
							<?php esc_html_e( 'Ver todas', 'loxam' ); ?>
						</a>
					
						<?php $categories = get_categories(); ?>
						<?php $current_term = get_queried_object(); ?>
						<?php foreach($categories as $category) { ?>
							<?php if($category->slug !== 'sin-categoria'): ?>			
								<?php
									$tag_link = get_term_link($category);
									$is_current = ($current_term instanceof WP_Term && $category->term_id === $current_term->term_id);
									$active_class = $is_current ? ' c-red bg-red-light cur-d bd-red-light ' : ' c-dark bg-white bg-hv-neutral-05 bd-neutral-20';
								?>				
								<a class="d-ib bdrs-16 py-8 py-sm-12 px-15 px-xl-20 px-xl-30 fz-15 fz-lg-13 fz-xl-14 fz-xxl-18 c-dark bg-hv-neutral-05 transition-all bd-1 mx-8 mb-10 <?php echo $active_class; ?>" href="<?php echo get_category_link($category->term_id);?>">
									<?php //echo $category->name . ' (' . $category->count . ')';?>		
									<?php echo $category->name;?>		
								</a>
							<?php endif; ?>
						<?php } ?>
					</div>
				</div>
			</div>
			<div class="col-12 px-15 mb-15<?php if(is_paged()) : ?><?php endif; ?>">
				<div class="d-f fxw-w m-ng-15">
					<?php while( have_posts() ) : the_post(); ?>
						<?php get_template_part('templates/content', get_post_type()); ?>
					<?php endwhile; ?>
					<?php wp_reset_query(); ?>
				</div>
			</div>
			<div class="col-12 px-15 ta-c">
				<?php
					$pagination_links = paginate_links(array(
						'current' => max(1, get_query_var('paged')),
						'mid_size' => 2,
						'prev_text' => '<i class="icon-angle-left fz-20"></i>',
						'next_text' => '<i class="icon-angle-right fz-20"></i>',
						'type' => 'array',
						'screen_reader_text' => ' ',
					));

					if ($pagination_links) {
						echo '<nav class="navigation pagination" role="navigation">';
						echo '<h2 class="screen-reader-text"> </h2>';
						echo '<div class="nav-links d-ib mt-15 mx-a bdrs-50 bg-neutral-10 px-10 pb-6 pt-3">';
						foreach ($pagination_links as $link) {
							echo $link;
						}
						echo '</div>';
						echo '</nav>';
					}
				?>
			</div>

			<?php if( function_exists('get_field') && get_field('fondo_banner_blog', $blog_page_id) ): ?>
				<?php $fondo = get_field('fondo_banner_blog', $blog_page_id); ?>
			<?php endif; ?>

			<div class="box mx-a my-30 my-md-45 my-lg-60 my-xl-90 px-15">
				<div class="d-f fxw-w ai-c m-ng-15">
					<div class="col-12 px-15">
						<div class="bdrs-32 ov-h pos-r">
							<div class="pos-a w-100 h-100 bgsz-cv zi-1" style="background-image: url(<?php echo $fondo; ?>);filter: grayscale(100%);"></div>
							<div class="gradient w-100 h-100 pos-r zi-2">
								<div class="c-white col-md-10 col-lg-8 offset-1 py-45">
									<?php if( function_exists('have_rows') && have_rows('titulo_banner_blog', $blog_page_id) ): ?>
										<?php while ( have_rows('titulo_banner_blog', $blog_page_id) ) : the_row(); ?>
										<?php $etiqueta = get_sub_field('etiqueta'); ?>
										<?php $destacados = explode(',', get_sub_field('texto_destacado') ); ?>
										<?php $texto = get_sub_field('texto'); ?>
										<?php foreach ($destacados as $destacado) { ?>
											<?php $destacado = trim($destacado); ?>
											<?php if (!empty($destacado)) { ?>
												<?php $texto = preg_replace('/' . preg_quote($destacado, '/') . '/i', '<span class="c-dark">' . $destacado . '</span>', $texto); ?>
												<?php }else{ ?>
													<?php $texto = $texto; ?>
													<?php } ?>
										<?php } ?>
										<<?php echo $etiqueta; ?> class="fz-28 fz-md-32 fz-lg-40 fw-600 mb-20 pr-20">
										<?php echo $texto; ?>
										</<?php echo $etiqueta; ?>>
										<?php endwhile; ?>
									<?php endif; ?>
									<?php if( function_exists('get_field') && get_field('descripcion_banner_blog', $blog_page_id) ): ?>
										<div class="col-12 col-md-8 pr-20 mb-15">
											<?php echo get_field('descripcion_banner_blog', $blog_page_id); ?>
										</div>
									<?php endif; ?>
									<?php $boton = get_field('boton_banner_blog', $blog_page_id); ?>
									<?php if( $boton && !empty($boton['texto']) ): ?>
										<?php $link = '';?>
										<?php $attr = '';?>
										<?php $tipo = $boton['tipo_de_enlace'];?>
										<?php if( $tipo == 'Enlace interno' && $boton['enlace_interno'] ):?>
											<?php $link = $boton['enlace_interno'];?>
										<?php elseif( $tipo == 'Enlace externo' && $boton['enlace'] ):?>
											<?php $link = $boton['enlace'];?>
											<?php $attr = 'rel="nofollow"';?>
										<?php elseif( $tipo == 'Archivo' && $boton['archivo'] ):?>
											<?php $link = $boton['archivo'];?>
											<?php $attr = 'download';?>
										<?php elseif( $tipo == 'Ancla' && $boton['ancla'] ):?>
											<?php $link = $boton['ancla'];?>
										<?php endif;?>
										<a href="<?php echo esc_url($link); ?>" <?php echo $attr; ?> class="btn btn-white btn-icon d-ib ta-c">
											<span class="pos-r"><?php echo esc_html($boton['texto']); ?> <i class="icon-angle-right fz-19"></i></span>
										</a>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
<?php endif; ?>