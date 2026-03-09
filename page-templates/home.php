<?php
	/**
	 * Template Name: Home
	 */
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly.
	}
?>
<div id="bloque-1" class="pos-r ov-h">
	<?php 
		$imagen = get_field('fondo_home_b1');
		$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
		$size = "";
	?>
	<?php if( $imagen ): ?>
		<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "img-cover-absolute zi-1 attachment-$size size-$size", "alt" => $image_alt ) ); ?>
	<?php endif; ?>
	<div class="gradient pos-a t-0 r-0 l-0 b-0 zi-2"></div>
	<div class="box mx-a px-15 pos-r h-100 zi-3">
		<div class="d-f fxw-w m-ng-15">
			<div class="bloque-1 col-12 col-xxl-10 col-xxxl-8 px-15 d-f ai-fe"> 
				<div class="mb-90 pb-60 pb-sm-0 mr-lg-13">
					<?php if( have_rows('titulo_home_b1') ): ?>
						<?php while ( have_rows('titulo_home_b1') ) : the_row(); ?>
							<?php $etiqueta = get_sub_field('etiqueta'); ?>
							<?php $destacados = explode(',', get_sub_field('texto_destacado') ); ?>
							<?php $texto = get_sub_field('texto'); ?>
							<?php foreach ($destacados as $destacado) { ?>
								<?php $destacado = trim($destacado); ?>
								<?php if (!empty($destacado)) { ?>
									<?php $texto = preg_replace('/' . preg_quote($destacado, '/') . '/i', '<span class="d-md-b">' . $destacado . '</span>', $texto); ?>
									<?php }else{ ?>
										<?php $texto = $texto; ?>
										<?php } ?>
							<?php } ?>
							<<?php echo $etiqueta; ?> class="ff-ivypresto fz-42 lh-50 fz-sm-54 lh-sm-60 fz-md-64 lh-md-70 fz-lg-72 lh-lg-80 fz-xl-84 lh-xl-92 fw-300 c-white">
							<?php echo $texto; ?>
							</<?php echo $etiqueta; ?>>
						<?php endwhile; ?>
					<?php endif; ?>
					<?php if( have_rows('boton_home_b1') ): ?>
						<?php $link = ''; ?>
						<?php $attr = ''; ?>
						<?php while ( have_rows('boton_home_b1') ) : the_row(); ?>
							<?php if( get_sub_field('tipo_de_enlace') == 'Enlace interno' && get_sub_field('enlace_interno') && get_sub_field('texto') ): ?>
								<?php $link = get_sub_field('enlace_interno'); ?>
							<?php elseif( get_sub_field('tipo_de_enlace') == 'Enlace externo' && get_sub_field('enlace_externo') && get_sub_field('texto') ): ?>
								<?php $link = get_sub_field('enlace_externo'); ?>
								<?php $attr = 'rel="nofollow"'; ?>
							<?php elseif( get_sub_field('tipo_de_enlace') == 'Archivo' && get_sub_field('archivo') && get_sub_field('texto') ): ?>
								<?php $link = get_sub_field('archivo'); ?>
								<?php $attr = 'download'; ?>
							<?php elseif( get_sub_field('tipo_de_enlace') == 'Ancla' && get_sub_field('ancla') && get_sub_field('texto') ): ?>
								<?php $link = get_sub_field('ancla'); ?>
							<?php endif; ?>
							<a href="<?php echo $link; ?>" <?php echo $attr; ?> class="btn btn-white btn-icon d-ib mr-md-25 mt-30">
								<?php echo get_sub_field('texto'); ?>
							</a>
						<?php endwhile; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="bloque-2" class="py-md-60 pos-r"> 
	<div class="pos-r mb-xl-30">
		<div class="box mx-a px-15 pt-10 pt-xl-30">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 col-xxxl-6 mx-a ta-c px-15 ta-c mb-30 mb-md-60">
					<?php if( have_rows('titulo_home_b2') ): ?>
						<?php while ( have_rows('titulo_home_b2') ) : the_row(); ?>
							<?php $tag = get_sub_field('etiqueta'); ?>
							<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
							<?php $text = get_sub_field('texto'); ?>
							<?php if($text): ?>
								<?php foreach ($feats as $feat) { ?>
									<?php $feat = trim($feat); ?>
									<?php if (!empty($feat)) { ?>
										<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="fw-600">' . $feat . '</span>', $text); ?>
									<?php }else{ ?>
										<?php $text = $text; ?>
									<?php } ?>
								<?php } ?>
								<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fz-lg-56 lh-lg-60 fz-xl-64 lh-xl-70 fw-300 c-txt-dark mb-30">
									<?php echo $text; ?>
								</<?php echo $tag; ?>>
							<?php endif; ?>
						<?php endwhile; ?>
					<?php endif; ?>
					<?php if( get_field('descripcion_home_b2') ): ?>
						<div class="mx-15 mx-xxxl-15">
							<?php echo get_field('descripcion_home_b2'); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php if( have_rows('bloques_group_home_b2') ): $count = 0; ?>
				<div class="d-f fxw-w m-ng-15">
					<?php while ( have_rows('bloques_group_home_b2') ) : the_row(); ?>
						<div class="col-12 col-md-6 col-lg-7 col-xl-8 px-15 mb-30">
							<div class="imagen_1 ov-h pos-r">
								<?php 
									$imagen1 = get_sub_field('imagen_1');
									$image_alt1 = get_post_meta($imagen1, '_wp_attachment_image_alt', true);
									$size1 = "";
								?>
								<?php if( $imagen1 ): ?>
									<?php echo wp_get_attachment_image( $imagen1, $size1, "", array( "class" => "pos-r zi-1 img-cover transition-all-low attachment-$size1 size-$size1", "alt" => $image_alt1 ) ); ?>
								<?php endif; ?>
								<div class="cover shadow zi-3 pb-45">
									<?php if( have_rows('titulo_1') ): ?>
										<?php while ( have_rows('titulo_1') ) : the_row(); ?>
											<?php $tag = get_sub_field('etiqueta'); ?>
											<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
											<?php $text = get_sub_field('texto'); ?>
											<?php if($text): ?>
												<?php foreach ($feats as $feat) { ?>
													<?php $feat = trim($feat); ?>
													<?php if (!empty($feat)) { ?>
														<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="">' . $feat . '</span>', $text); ?>
													<?php }else{ ?>
														<?php $text = $text; ?>
													<?php } ?>
												<?php } ?>
												<<?php echo $tag; ?> class="ff-ivypresto fz-24 fz-md-28 fz-lg-30 fz-xl-32 mr-30 pos-a b-0 l-0 c-white mb-30 pb-10 ml-45 fw-300">
													<?php echo $text; ?>
												</<?php echo $tag; ?>>
											<?php endif; ?>
										<?php endwhile; ?>
									<?php endif; ?>
								</div>
							</div>
						</div>
						<div class="col-12 col-md-6 col-lg-5 col-xl-4 px-15 mb-30">
							<div class="imagen_2 ov-h pos-r">
								<?php 
									$imagen2 = get_sub_field('imagen_2');
									$image_alt2 = get_post_meta($imagen2, '_wp_attachment_image_alt', true);
									$size2 = "";
								?>
								<?php if( $imagen2 ): ?>
									<?php echo wp_get_attachment_image( $imagen2, $size2, "", array( "class" => "pos-r zi-1 img-cover transition-all-low attachment-$size2 size-$size2", "alt" => $image_alt2 ) ); ?>
								<?php endif; ?>
								<div class="cover shadow zi-3 pb-45">
									<?php if( have_rows('titulo_2') ): ?>
										<?php while ( have_rows('titulo_2') ) : the_row(); ?>
											<?php $tag = get_sub_field('etiqueta'); ?>
											<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
											<?php $text = get_sub_field('texto'); ?>
											<?php if($text): ?>
												<?php foreach ($feats as $feat) { ?>
													<?php $feat = trim($feat); ?>
													<?php if (!empty($feat)) { ?>
														<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="">' . $feat . '</span>', $text); ?>
													<?php }else{ ?>
														<?php $text = $text; ?>
													<?php } ?>
												<?php } ?>
												<<?php echo $tag; ?> class="ff-ivypresto fz-24 fz-md-28 fz-lg-30 fz-xl-32 mr-30 pos-a b-0 l-0 c-white mb-30 pb-10 ml-45 fw-300">
													<?php echo $text; ?>
												</<?php echo $tag; ?>>
											<?php endif; ?>
										<?php endwhile; ?>
									<?php endif; ?>
								</div>
							</div>
						</div>
						<div class="col-12 col-md-6 col-lg-5 col-xl-4 px-15 mb-30">
							<div class="imagen_3 ov-h pos-r">
								<?php 
									$imagen2 = get_sub_field('imagen_3');
									$image_alt2 = get_post_meta($imagen2, '_wp_attachment_image_alt', true);
									$size2 = "";
								?>
								<?php if( $imagen2 ): ?>
									<?php echo wp_get_attachment_image( $imagen2, $size2, "", array( "class" => "pos-r zi-1 img-cover transition-all-low attachment-$size2 size-$size2", "alt" => $image_alt2 ) ); ?>
								<?php endif; ?>
								<div class="cover shadow zi-3 pb-45">
									<?php if( have_rows('titulo_3') ): ?>
										<?php while ( have_rows('titulo_3') ) : the_row(); ?>
											<?php $tag = get_sub_field('etiqueta'); ?>
											<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
											<?php $text = get_sub_field('texto'); ?>
											<?php if($text): ?>
												<?php foreach ($feats as $feat) { ?>
													<?php $feat = trim($feat); ?>
													<?php if (!empty($feat)) { ?>
														<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="">' . $feat . '</span>', $text); ?>
													<?php }else{ ?>
														<?php $text = $text; ?>
													<?php } ?>
												<?php } ?>
												<<?php echo $tag; ?> class="ff-ivypresto fz-24 fz-md-28 fz-lg-30 fz-xl-32 mr-30 pos-a b-0 l-0 c-white mb-30 pb-10 ml-45 fw-300">
													<?php echo $text; ?>
												</<?php echo $tag; ?>>
											<?php endif; ?>
										<?php endwhile; ?>
									<?php endif; ?>
								</div>
							</div>
						</div>
						<div class="col-12 col-md-6 col-lg-7 col-xl-8 px-15 mb-30">
							<div class="imagen_4 ov-h pos-r">
								<?php 
									$imagen1 = get_sub_field('imagen_4');
									$image_alt1 = get_post_meta($imagen1, '_wp_attachment_image_alt', true);
									$size1 = "";
								?>
								<?php if( $imagen1 ): ?>
									<?php echo wp_get_attachment_image( $imagen1, $size1, "", array( "class" => "pos-r zi-1 img-cover transition-all-low attachment-$size1 size-$size1", "alt" => $image_alt1 ) ); ?>
								<?php endif; ?>
								<div class="cover shadow zi-3 pb-45">
									<?php if( have_rows('titulo_4') ): ?>
										<?php while ( have_rows('titulo_4') ) : the_row(); ?>
											<?php $tag = get_sub_field('etiqueta'); ?>
											<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
											<?php $text = get_sub_field('texto'); ?>
											<?php if($text): ?>
												<?php foreach ($feats as $feat) { ?>
													<?php $feat = trim($feat); ?>
													<?php if (!empty($feat)) { ?>
														<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="">' . $feat . '</span>', $text); ?>
													<?php }else{ ?>
														<?php $text = $text; ?>
													<?php } ?>
												<?php } ?>
												<<?php echo $tag; ?> class="ff-ivypresto fz-24 fz-md-28 fz-lg-30 fz-xl-32 mr-30 pos-a b-0 l-0 c-white mb-30 pb-10 ml-45 fw-300">
													<?php echo $text; ?>
												</<?php echo $tag; ?>>
											<?php endif; ?>
										<?php endwhile; ?>
									<?php endif; ?>
								</div>
							</div>
						</div>
					<?php endwhile; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>

<div id="bloque-3" class="pos-r py-90 mt-45 my-md-20">
	<?php 
		$imagen = get_field('fondo_home_b3');
		$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
		$size = "";
	?>
	<?php if( $imagen ): ?>
		<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "img-cover-absolute zi-1 attachment-$size size-$size", "alt" => $image_alt ) ); ?>
	<?php endif; ?>
	<div class="shadow zi-2 cover"></div>
	<div class="box mx-a px-15 pos-r zi-2">
		<div class="d-f fxw-w m-ng-15 py-90 py-md-0">
			<div class="col-12 col-sm-22 col-md-10 col-lg-9 col-xl-8 col-xxl-7 col-xxxl-6 px-15 my-90 mt-md-20 mb-md-60">
				<div class="blur py-40 px-25 px-md-60 mr-5 mr-xl-20">
					<?php if( have_rows('titulo_home_b3') ): ?>
						<?php while ( have_rows('titulo_home_b3') ) : the_row(); ?>
							<?php $tag = get_sub_field('etiqueta'); ?>
							<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
							<?php $text = get_sub_field('texto'); ?>
							<?php if($text): ?>
								<?php foreach ($feats as $feat) { ?>
									<?php $feat = trim($feat); ?>
									<?php if (!empty($feat)) { ?>
										<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="fs-i d-b fw-400">' . $feat . '</span>', $text); ?>
									<?php }else{ ?>
										<?php $text = $text; ?>
									<?php } ?>
								<?php } ?>
								<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fz-lg-56 lh-lg-60 fz-xl-64 lh-xl-70 fw-300 c-white ">
									<?php echo $text; ?>
								</<?php echo $tag; ?>>
							<?php endif; ?>
						<?php endwhile; ?>
						<div aria-hidden="true" class="pt-1 px-45 bg-txt-light d-ib my-25"></div>
					<?php endif; ?>
					<?php if( get_field('descripcion_home_b3') ): ?>
						<div class="c-white lh-20 mb-30 mr-md-60">
							<?php echo get_field('descripcion_home_b3'); ?>
						</div>
					<?php endif; ?>
					<?php if( have_rows('boton_home_b3') ): ?>
						<?php $link = ''; ?>
						<?php $attr = ''; ?>
						<div class="">
							<?php while ( have_rows('boton_home_b3') ) : the_row(); ?>
								<?php if( get_sub_field('texto') ): ?>
								<?php if( get_sub_field('tipo_de_enlace') == 'Enlace interno' && get_sub_field('enlace_interno') ): ?>
									<?php $link = get_sub_field('enlace_interno'); ?>
								<?php elseif( get_sub_field('tipo_de_enlace') == 'Enlace externo' && get_sub_field('enlace_externo') ): ?>
									<?php $link = get_sub_field('enlace_externo'); ?>
									<?php $attr = 'rel="nofollow"'; ?>
								<?php elseif( get_sub_field('tipo_de_enlace') == 'Archivo' && get_sub_field('archivo') ): ?>
									<?php $link = get_sub_field('archivo'); ?>
									<?php $attr = 'download'; ?>
								<?php elseif( get_sub_field('tipo_de_enlace') == 'Ancla' && get_sub_field('ancla') ): ?>
									<?php $link = get_sub_field('ancla'); ?>
								<?php endif; ?>
								<a href="<?php echo $link; ?>" <?php echo $attr; ?> class="d-ib btn btn-white btn-icon fz-14">
									<?php echo get_sub_field('texto'); ?>
								</a>
								<?php endif; ?>
							<?php endwhile; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="bloque-4" class="pt-10 pt-md-60 pb-45 pos-r"> 
	<div class="pos-r">
		<div class="box mx-a px-15 py-20">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 col-xxxl-5 mx-a ta-c px-15 ta-c mb-30 mb-md-60">
					<?php if( have_rows('titulo_home_b4') ): ?>
						<?php while ( have_rows('titulo_home_b4') ) : the_row(); ?>
							<?php $tag = get_sub_field('etiqueta'); ?>
							<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
							<?php $text = get_sub_field('texto'); ?>
							<?php if($text): ?>
								<?php foreach ($feats as $feat) { ?>
									<?php $feat = trim($feat); ?>
									<?php if (!empty($feat)) { ?>
										<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="fw-600">' . $feat . '</span>', $text); ?>
									<?php }else{ ?>
										<?php $text = $text; ?>
									<?php } ?>
								<?php } ?>
								<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fz-lg-56 lh-lg-60 fz-xl-64 lh-xl-70 fw-300 c-txt-dark">
									<?php echo $text; ?>
								</<?php echo $tag; ?>>
							<?php endif; ?>
						<?php endwhile; ?>
					<?php endif; ?>
					<div aria-hidden="true" class="pt-1 px-45 bg-txt-dark d-ib"></div>
					<?php if( get_field('descripcion_home_b4') ): ?>
						<div class="mx-45 px-5 px-md-0 mt-10 mt-md-30 fz-14 fz-md-16">
							<?php echo get_field('descripcion_home_b4'); ?>
						</div>
					<?php endif; ?> 
				</div>
			</div>
			<div class="actions actions-slider-home-b4 ta-r c-neutral-70 pos-lg-a t-0 r-0 mr-15 mt-15 d-n d-xl-b">
				<span class="prev arrow-actions d-ib icon icon-bold icon-arrow-left-long ml-30 cur-p home-b4-prev disable"></span>
				<span class="next arrow-actions d-ib icon icon-bold icon-arrow-right-long ml-30 cur-p home-b4-next"></span> 
			</div>
			<div class="col-12 col-sm-10 col-md-12 col-lg-11 col-xl-12 px-md-15 mx-a"> 
				<?php if( have_rows('bloques_home_b4') ): ?>
					<div id="slider-home-b4" class="">
						<?php while ( have_rows('bloques_home_b4') ) : the_row(); ?>
							<a class="d-b pos-r cur-p link" href="<?= get_sub_field('enlace') ?? '' ?>">
								<?php 
									$imagen = get_sub_field('imagen');
									$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
									$size = "";
								?>
								<?php if($imagen): ?>
									
										<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "d-b maw-100 h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?> 
																		
								<?php endif; ?>
								<div class="pos-a center-all zi-2">
									<?php if( have_rows('titulo') ): ?>
										<?php while ( have_rows('titulo') ) : the_row(); ?>
											<?php $etiqueta = get_sub_field('etiqueta'); ?>
											<?php $texto = get_sub_field('texto'); ?>
											<<?php echo $etiqueta; ?> class="tt-u c-white fz-24 fz-sm-28 fz-md-32 fz-lg-40 fw-500">
												<?php echo $texto; ?>
											</<?php echo $etiqueta; ?>>
										<?php endwhile; ?>
									<?php endif; ?>
								</div>
								<div class="cover zi-1"></div>
							</a>
						<?php endwhile; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<div id="bloque-5" class="pos-r py-60 py-lg-90">
	<?php 
		$imagen = get_field('fondo_home_b5');
		$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
		$size = "";
	?>
	<?php if( $imagen ): ?>
		<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "img-cover-absolute zi-1 attachment-$size size-$size", "alt" => $image_alt ) ); ?>
	<?php endif; ?>
	<div class="shadow zi-2 cover"></div>
	<div class="box mx-a px-15 pos-r zi-2">
		<div class="d-f fxw-w m-ng-15">
			<div class="col-12 col-sm-22 col-md-10 col-lg-9 col-xl-8 col-xxl-7 col-xxxl-6 ml-a px-15 mt-45 mb-10">
				<div class="blur py-40 px-60 ml-20">
					<?php if( have_rows('titulo_home_b5') ): ?>
						<?php while ( have_rows('titulo_home_b5') ) : the_row(); ?>
							<?php $tag = get_sub_field('etiqueta'); ?>
							<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
							<?php $text = get_sub_field('texto'); ?>
							<?php if($text): ?>
								<?php foreach ($feats as $feat) { ?>
									<?php $feat = trim($feat); ?>
									<?php if (!empty($feat)) { ?>
										<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="fs-i d-b fw-400">' . $feat . '</span>', $text); ?>
									<?php }else{ ?>
										<?php $text = $text; ?>
									<?php } ?>
								<?php } ?>
								<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fz-lg-56 lh-lg-60 fz-xl-64 lh-xl-70 fw-300 c-white mb-30">
									<?php echo $text; ?>
								</<?php echo $tag; ?>>
							<?php endif; ?>
						<?php endwhile; ?>
					<?php endif; ?>
					<?php if( get_field('descripcion_home_b5') ): ?>
						<div class="c-white lh-20 mb-30 mr-15">
							<?php echo get_field('descripcion_home_b5'); ?>
						</div>
					<?php endif; ?>
					<?php if( have_rows('boton_home_b5') ): ?>
						<?php $link = ''; ?>
						<?php $attr = ''; ?>
						<div class="">
							<?php while ( have_rows('boton_home_b5') ) : the_row(); ?>
								<?php if( get_sub_field('texto') ): ?>
								<?php if( get_sub_field('tipo_de_enlace') == 'Enlace interno' && get_sub_field('enlace_interno') ): ?>
									<?php $link = get_sub_field('enlace_interno'); ?>
								<?php elseif( get_sub_field('tipo_de_enlace') == 'Enlace externo' && get_sub_field('enlace_externo') ): ?>
									<?php $link = get_sub_field('enlace_externo'); ?>
									<?php $attr = 'rel="nofollow"'; ?>
								<?php elseif( get_sub_field('tipo_de_enlace') == 'Archivo' && get_sub_field('archivo') ): ?>
									<?php $link = get_sub_field('archivo'); ?>
									<?php $attr = 'download'; ?>
								<?php elseif( get_sub_field('tipo_de_enlace') == 'Ancla' && get_sub_field('ancla') ): ?>
									<?php $link = get_sub_field('ancla'); ?>
								<?php endif; ?>
								<a href="<?php echo $link; ?>" <?php echo $attr; ?> class="d-ib btn btn-white btn-icon fz-14">
									<?php echo get_sub_field('texto'); ?>
								</a>
								<?php endif; ?>
							<?php endwhile; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="bloque-6" class="py-90 pos-r"> 
	<div class="pos-r mt-30">
		<div class="box mx-a px-15">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 col-xl-11 col-xxl-10 col-xxxl-9 px-15 mx-a">
					<div class="d-f fxw-w m-ng-15 ai-c">
						<div class="col-12 col-md-6 px-15 mb-30 mb-md-0">
							<?php if( have_rows('titulo_home_b6') ): ?>
								<?php while ( have_rows('titulo_home_b6') ) : the_row(); ?>
									<?php $tag = get_sub_field('etiqueta'); ?>
									<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
									<?php $text = get_sub_field('texto'); ?>
									<?php if($text): ?>
										<?php foreach ($feats as $feat) { ?>
											<?php $feat = trim($feat); ?>
											<?php if (!empty($feat)) { ?>
												<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="fw-600">' . $feat . '</span>', $text); ?>
											<?php }else{ ?>
												<?php $text = $text; ?>
											<?php } ?>
										<?php } ?>
										<<?php echo $tag; ?> class="ff-ivypresto fz-42 lh-50 fz-sm-54 lh-sm-60 fz-lg-72 lh-lg-80 fz-xl-84 lh-xl-92 fw-300 c-txt-dark mb-20">
											<?php echo $text; ?>
										</<?php echo $tag; ?>>
									<?php endif; ?>
								<?php endwhile; ?>
							<?php endif; ?>
							<div aria-hidden="true" class="pt-1 px-45 bg-txt-dark d-ib"></div>
							<?php if( get_field('descripcion_home_b6') ): ?>
								<div class="mt-30 pt-5 fz-18 mr-xxxl-90 pr-xxxl-45">
									<?php echo get_field('descripcion_home_b6'); ?>
								</div>
							<?php endif; ?>
							<?php if( have_rows('boton_home_b6') ): ?>
								<?php $link = ''; ?>
								<?php $attr = ''; ?>
								<?php while ( have_rows('boton_home_b6') ) : the_row(); ?>
									<?php if( get_sub_field('texto') ): ?>
									<?php if( get_sub_field('tipo_de_enlace') == 'Enlace interno' && get_sub_field('enlace_interno') ): ?>
										<?php $link = get_sub_field('enlace_interno'); ?>
									<?php elseif( get_sub_field('tipo_de_enlace') == 'Enlace externo' && get_sub_field('enlace_externo') ): ?>
										<?php $link = get_sub_field('enlace_externo'); ?>
										<?php $attr = 'rel="nofollow"'; ?>
									<?php elseif( get_sub_field('tipo_de_enlace') == 'Archivo' && get_sub_field('archivo') ): ?>
										<?php $link = get_sub_field('archivo'); ?>
										<?php $attr = 'download'; ?>
									<?php elseif( get_sub_field('tipo_de_enlace') == 'Ancla' && get_sub_field('ancla') ): ?>
										<?php $link = get_sub_field('ancla'); ?>
									<?php endif; ?>
									<div class="d-b my-30">
										<a href="<?php echo $link; ?>" <?php echo $attr; ?> class="btn btn-black btn-icon">
											<?php echo get_sub_field('texto'); ?>
										</a>
									</div>
									<?php endif; ?>
								<?php endwhile; ?>
							<?php endif; ?>
						</div>
						<div class="col-12 col-md-6 px-15 ta-xxxl-r">
							<div class="ov-h bdrs-bottom-right-100">
								<?php 
									$imagen = get_field('fondo_home_b6');
									$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
									$size = "";
								?>
								<?php if( $imagen ): ?>
									<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "d-b ml-xl-a img-cover maw-100 h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="bloque-7" class="pos-r pt-90 pb-60">
	<?php 
		$imagen = get_field('fondo_home_b7');
		$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
		$size = "";
	?>
	<?php if( $imagen ): ?>
		<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "img-cover-absolute zi-1 attachment-$size size-$size", "alt" => $image_alt ) ); ?>
	<?php endif; ?>
	<div class="shadow zi-2 cover"></div>
	<div class="box mx-a px-15 pos-r zi-2">
		<div class="d-f fxw-w m-ng-15">
			<div class="col-12 col-sm-22 col-md-10 col-lg-9 col-xl-8 col-xxl-7 col-xxxl-6 px-15 mt-30 mb-10">
				<div class="blur pt-40 pb-60 px-60 mr-30">
					<?php if( have_rows('titulo_home_b7') ): ?>
						<?php while ( have_rows('titulo_home_b7') ) : the_row(); ?>
							<?php $tag = get_sub_field('etiqueta'); ?>
							<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
							<?php $text = get_sub_field('texto'); ?>
							<?php if($text): ?>
								<?php foreach ($feats as $feat) { ?>
									<?php $feat = trim($feat); ?>
									<?php if (!empty($feat)) { ?>
										<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="fs-i d-b fw-400">' . $feat . '</span>', $text); ?>
									<?php }else{ ?>
										<?php $text = $text; ?>
									<?php } ?>
								<?php } ?>
								<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fz-lg-56 lh-lg-60 fz-xl-64 lh-xl-70 fw-300 c-white">
									<?php echo $text; ?>
								</<?php echo $tag; ?>>
							<?php endif; ?>
						<?php endwhile; ?>
					<?php endif; ?>
					<div aria-hidden="true" class="pt-1 px-45 bg-white d-ib"></div>
					<?php if( get_field('descripcion_home_b7') ): ?>
						<div class="c-white lh-20 mt-30 mb-30 mr-45">
							<?php echo get_field('descripcion_home_b7'); ?>
						</div>
					<?php endif; ?>
					<?php if( have_rows('boton_home_b7') ): ?> 
						<?php $link = ''; ?>
						<?php $attr = ''; ?>
						<div class="">
							<?php while ( have_rows('boton_home_b7') ) : the_row(); ?>
								<?php if( get_sub_field('texto') ): ?>
								<?php if( get_sub_field('tipo_de_enlace') == 'Enlace interno' && get_sub_field('enlace_interno') ): ?>
									<?php $link = get_sub_field('enlace_interno'); ?>
								<?php elseif( get_sub_field('tipo_de_enlace') == 'Enlace externo' && get_sub_field('enlace_externo') ): ?>
									<?php $link = get_sub_field('enlace_externo'); ?>
									<?php $attr = 'rel="nofollow"'; ?>
								<?php elseif( get_sub_field('tipo_de_enlace') == 'Archivo' && get_sub_field('archivo') ): ?>
									<?php $link = get_sub_field('archivo'); ?>
									<?php $attr = 'download'; ?>
								<?php elseif( get_sub_field('tipo_de_enlace') == 'Ancla' && get_sub_field('ancla') ): ?>
									<?php $link = get_sub_field('ancla'); ?>
								<?php endif; ?>
								<a href="<?php echo $link; ?>" <?php echo $attr; ?> class="d-ib btn btn-white btn-icon fz-14">
									<?php echo get_sub_field('texto'); ?>
								</a>
								<?php endif; ?>
							<?php endwhile; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="bloque-8" class="pt-60 pt-lg-90 pb-xl-45 pos-r"> 
	<div class="pos-r mt-15">
		<div class="box mx-a px-15">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 col-xxxl-12 px-15 mx-a">
					<div class="d-f fxw-w m-ng-15 ai-c">
						<div class="col-12 col-lg-5 col-xl-6 px-15 order-2 order-lg-1">
							<div class="ov-h bdrs-bottom-left-100 mr-lg-30 mr-xl-45 mr-xxl-60 mr-xxxl-90">
								<?php 
									$imagen = get_field('fondo_home_b8');
									$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
									$size = "";
								?>
								<?php if( $imagen ): ?>
									<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "d-b maw-100 img-cover h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?>
								<?php endif; ?>
							</div>
						</div>
						<div class="col-12 col-lg-7 col-xl-6 px-15 order-1 order-lg-2">
							<?php if( have_rows('titulo_home_b8') ): ?>
								<?php while ( have_rows('titulo_home_b8') ) : the_row(); ?>
									<?php $tag = get_sub_field('etiqueta'); ?>
									<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
									<?php $text = get_sub_field('texto'); ?>
									<?php if($text): ?>
										<?php foreach ($feats as $feat) { ?>
											<?php $feat = trim($feat); ?>
											<?php if (!empty($feat)) { ?>
												<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="fw-600">' . $feat . '</span>', $text); ?>
											<?php }else{ ?>
												<?php $text = $text; ?>
											<?php } ?>
										<?php } ?>
										<<?php echo $tag; ?> class="ff-ivypresto fz-42 lh-50 fz-sm-54 lh-sm-60 fz-md-64 lh-md-70 fz-lg-72 lh-lg-80 fz-xl-84 lh-xl-92 fw-300 c-txt-dark mb-10">
											<?php echo $text; ?>
										</<?php echo $tag; ?>>
									<?php endif; ?>
								<?php endwhile; ?>
							<?php endif; ?>
							<div aria-hidden="true" class="pt-1 px-45 bg-txt-dark d-ib"></div>
							<?php if( get_field('descripcion_home_b8') ): ?>
								<div class="mt-30 mr-xl-90 pr-xxxl-45">
									<?php echo get_field('descripcion_home_b8'); ?>
								</div>
							<?php endif; ?>
							<?php if( have_rows('boton_home_b8') ): ?>
								<?php $link = ''; ?>
								<?php $attr = ''; ?>
								<?php while ( have_rows('boton_home_b8') ) : the_row(); ?>
									<?php if( get_sub_field('texto') ): ?>
									<?php if( get_sub_field('tipo_de_enlace') == 'Enlace interno' && get_sub_field('enlace_interno') ): ?>
										<?php $link = get_sub_field('enlace_interno'); ?>
									<?php elseif( get_sub_field('tipo_de_enlace') == 'Enlace externo' && get_sub_field('enlace_externo') ): ?>
										<?php $link = get_sub_field('enlace_externo'); ?>
										<?php $attr = 'rel="nofollow"'; ?>
									<?php elseif( get_sub_field('tipo_de_enlace') == 'Archivo' && get_sub_field('archivo') ): ?>
										<?php $link = get_sub_field('archivo'); ?>
										<?php $attr = 'download'; ?>
									<?php elseif( get_sub_field('tipo_de_enlace') == 'Ancla' && get_sub_field('ancla') ): ?>
										<?php $link = get_sub_field('ancla'); ?>
									<?php endif; ?>
									<div class="d-b my-30">
										<a href="<?php echo $link; ?>" <?php echo $attr; ?> class="btn btn-black btn-icon">
											<?php echo get_sub_field('texto'); ?>
										</a>
									</div>
									<?php endif; ?>
								<?php endwhile; ?>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>