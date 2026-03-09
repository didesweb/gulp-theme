<?php
	/**
	 * Template Name: About us
	*/ 

	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly.
	}
?>
<div id="bloque-1" class="pos-r ov-h">
	<?php 
		$imagen = get_field('fondo_about_us_b1');
		$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
		$size = "";
	?>
	<?php if( $imagen ): ?>
		<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "img-cover-absolute zi-1 attachment-$size size-$size", "alt" => $image_alt ) ); ?>
	<?php endif; ?>
	<div class="gradient pos-a t-0 r-0 l-0 b-0 zi-2"></div>
	<div class="box mx-a px-15 pos-r h-100 zi-3">
		<div class="d-f fxw-w m-ng-15">
			<div class="bloque-1 col-12 col-sm-11 col-md-10 col-lg-9 col-xl-8 col-xxl-7 px-15 d-f ai-fe jc-c ta-c mx-a"> 
				<div class="mb-30">
					<?php if( have_rows('titulo_about_us_b1') ): ?>
						<?php while ( have_rows('titulo_about_us_b1') ) : the_row(); ?>
							<?php $etiqueta = get_sub_field('etiqueta'); ?>
							<?php $destacados = explode(',', get_sub_field('texto_destacado') ); ?>
							<?php $texto = get_sub_field('texto'); ?>
							<?php foreach ($destacados as $destacado) { ?>
								<?php $destacado = trim($destacado); ?>
								<?php if (!empty($destacado)) { ?>
									<?php $texto = preg_replace('/' . preg_quote($destacado, '/') . '/i', '<span class="fs-i">' . $destacado . '</span>', $texto); ?>
									<?php }else{ ?>
										<?php $texto = $texto; ?>
										<?php } ?>
							<?php } ?>
							<<?php echo $etiqueta; ?> class="ff-ivypresto fz-42 lh-50 fz-sm-54 lh-sm-60 fz-md-64 lh-md-70 fz-lg-72 lh-lg-80 fz-xl-84 lh-xl-92 fz-xxl-98 fz-xxxl-120 fw-300 c-white mb-30">
							<?php echo $texto; ?>
							</<?php echo $etiqueta; ?>>
						<?php endwhile; ?>
					<?php endif; ?>
					<?php if( get_field('descripcion_about_us_b1') ): ?>
						<div class="c-white mb-20 fz-18 px-xxxl-45 mx-xxxl-10">
							<?php echo get_field('descripcion_about_us_b1'); ?>
						</div>
					<?php endif; ?>
					<div aria-hidden="true" class="py-40 bg-txt-light d-ib" style="width:1px;"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php if( get_field('fondo_about_us_b2') || get_field('descripcion_about_us_b2') ): ?>
	<div id="bloque-2" class="pt-60 pt-lg-90 pos-r"> 
		<div class="pos-r mt-15">
			<div class="box mx-a px-15">
				<div class="d-f fxw-w m-ng-15">
					<div class="col-12 px-15 col-xxxl-11 mx-a">
						<div class="d-f fxw-w m-ng-15 ai-c">
							<div class="col-12 col-lg-7 col-xl-6 px-15">
								<div class="ml-xxxl-90">
									<?php if( have_rows('titulo_about_us_b2') ): ?>
										<?php while ( have_rows('titulo_about_us_b2') ) : the_row(); ?>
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
												<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fz-lg-56 lh-lg-60 fz-xl-64 lh-xl-70 fw-300 c-txt-dark mb-10">
													<?php echo $text; ?>
												</<?php echo $tag; ?>>
											<?php endif; ?>
										<?php endwhile; ?>
									<?php endif; ?>
									<div aria-hidden="true" class="pt-1 px-45 bg-txt-dark d-ib"></div>
									<?php if( get_field('descripcion_about_us_b2') ): ?>
										<div class="mt-30 mr-xl-90 pr-xxxl-45 contenidos fz-18">
											<?php echo get_field('descripcion_about_us_b2'); ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
							<div class="col-12 col-lg-5 col-xl-6 px-15">
								<div class="ov-h bdrs-top-right-100 mr-lg-30 mr-xl-45 mr-xxl-60 mr-xxxl-90">
									<?php 
										$imagen = get_field('fondo_about_us_b2');
										$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
										$size = "";
									?>
									<?php if( $imagen ): ?>
										<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "d-b maw-100 img-cover h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?>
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

<?php if( get_field('fondo_about_us_b3') || get_field('descripcion_about_us_b3') ): ?>
	<div id="bloque-3" class="pt-60 pt-lg-90 pb-60 pb-xl-60 pb-xxxl-90 pos-r"> 
		<div class="pos-r mt-15">
			<div class="box mx-a px-15">
				<div class="d-f fxw-w m-ng-15">
					<div class="col-12 col-xxxl-11 px-15 mx-a">
						<div class="d-f fxw-w m-ng-15 ai-c">
							<div class="col-12 col-lg-5 col-xl-6 px-15 order-2 order-lg-1">
								<div class="ml-xxxl-90">
									<div class="ov-h bdrs-bottom-left-100 mr-lg-30 mr-xl-45 mr-xxl-60 mr-xxxl-90">
										<?php 
											$imagen = get_field('fondo_about_us_b3');
											$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
											$size = "";
										?>
										<?php if( $imagen ): ?>
											<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "d-b maw-100 img-cover h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?>
										<?php endif; ?>
									</div>
								</div>
							</div>
							<div class="col-12 col-lg-7 col-xl-6 px-15 order-1 order-lg-2">
								<?php if( have_rows('titulo_about_us_b3') ): ?>
									<?php while ( have_rows('titulo_about_us_b3') ) : the_row(); ?>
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
											<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fz-lg-56 lh-lg-60 fz-xl-64 lh-xl-70 fw-300 c-txt-dark mb-10">
												<?php echo $text; ?>
											</<?php echo $tag; ?>>
										<?php endif; ?>
									<?php endwhile; ?>
								<?php endif; ?>
								<div aria-hidden="true" class="pt-1 px-45 bg-txt-dark d-ib"></div>
								<?php if( get_field('descripcion_about_us_b3') ): ?>
									<div class="mt-30 mr-xl-90 pr-xxxl-45 contenidos fz-18">
										<?php echo get_field('descripcion_about_us_b3'); ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div> 
	</div>
<?php endif; ?>

<?php if( get_field('titulo_about_us_b4') || get_field('descripcion_about_us_b4') ): ?>
	<div id="bloque-4" class="pos-r pt-90 pb-60">
		<?php 
			$imagen = get_field('fondo_about_us_b4');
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
						<?php if( have_rows('titulo_about_us_b4') ): ?>
							<?php while ( have_rows('titulo_about_us_b4') ) : the_row(); ?>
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
						<?php if( get_field('descripcion_about_us_b4') ): ?>
							<div class="c-white lh-20 mt-30 mb-30 mr-45">
								<?php echo get_field('descripcion_about_us_b4'); ?>
							</div>
						<?php endif; ?>
						<?php if( have_rows('boton_about_us_b4') ): ?> 
							<?php $link = ''; ?>
							<?php $attr = ''; ?>
							<div class="">
								<?php while ( have_rows('boton_about_us_b4') ) : the_row(); ?>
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
<?php endif; ?>

<div class="bg-neutral-03">
	<?php if( get_field('titulo_about_us_b5') || get_field('descripcion_about_us_b5') ): ?>
		<div id="bloque-5" class="pos-r pt-45 pt-lg-60 pt-xl-90">
			<div class="box mx-a px-15 pos-r zi-2">
				<div class="d-f fxw-w m-ng-15">
					<div class="col-12 col-sm-11 col-md-10 col-lg-9 col-xl-8 col-xxl-7 px-15 mt-30 mb-10 ta-c mx-a">
						<?php if( have_rows('titulo_about_us_b5') ): ?>
							<?php while ( have_rows('titulo_about_us_b5') ) : the_row(); ?>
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
									<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fz-lg-56 lh-lg-60 fz-xl-64 lh-xl-70 fw-300 c-txt-dark">
										<?php echo $text; ?>
									</<?php echo $tag; ?>>
								<?php endif; ?>
							<?php endwhile; ?>
						<?php endif; ?>
						<div aria-hidden="true" class="pt-1 px-45 bg-dark-secondary d-ib"></div>
						<?php if( get_field('descripcion_about_us_b5') ): ?>
							<div class="c-dark-secondary lh-20 mt-30 mb-30 mx-xxxl-90">
								<?php echo get_field('descripcion_about_us_b5'); ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php if( get_field('fondo_about_us_b6') || get_field('descripcion_about_us_b6') ): ?>
		<div id="bloque-6" class="pt-30 pt-lg-60 pos-r"> 
			<div class="pos-r mt-15">
				<div class="box mx-a px-15">
					<div class="d-f fxw-w m-ng-15">
						<div class="col-12 col-xxxl-9 px-15 mx-a">
							<div class="d-f fxw-w m-ng-15 ai-c">
								<div class="col-12 col-lg-7 col-xl-6 px-15">
									<?php if( have_rows('titulo_about_us_b6') ): ?>
										<?php while ( have_rows('titulo_about_us_b6') ) : the_row(); ?>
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
												<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fw-300 c-txt-dark mb-10">
													<?php echo $text; ?>
												</<?php echo $tag; ?>>
											<?php endif; ?>
										<?php endwhile; ?>
									<?php endif; ?>
									<div aria-hidden="true" class="pt-1 px-45 bg-txt-dark d-ib"></div>
									<?php if( get_field('descripcion_about_us_b6') ): ?>
										<div class="mt-30 mr-xl-90 pr-xxxl-45">
											<?php echo get_field('descripcion_about_us_b6'); ?>
										</div>
									<?php endif; ?>
								</div>
								<div class="col-12 col-lg-5 col-xl-5 px-15">
									<div class="">
										<?php 
											$imagen = get_field('fondo_about_us_b6');
											$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
											$size = "";
										?>
										<?php if( $imagen ): ?>
											<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "d-b maw-100 img-cover h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?>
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

	<?php if( get_field('fondo_about_us_b7') || get_field('descripcion_about_us_b7') ): ?>
		<div id="bloque-7" class="pt-30 pt-lg-60 pb-xl-45 pb-xxxl-90 pos-r"> 
			<div class="pos-r mt-15">
				<div class="box mx-a px-15">
					<div class="d-f fxw-w m-ng-15">
						<div class="col-12 col-xxxl-9 px-15 mx-a">
							<div class="d-f fxw-w m-ng-15 ai-c">
								<div class="col-12 col-lg-5 col-xl-3 offset-3 px-15 order-2 order-lg-1">
									<div class="">
										<?php 
											$imagen = get_field('fondo_about_us_b7');
											$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
											$size = "";
										?>
										<?php if( $imagen ): ?>
											<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "d-b maw-100 img-cover h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?>
										<?php endif; ?>
									</div>
								</div>
								<div class="col-12 col-lg-7 col-xl-5 offset-1 px-15 order-1 order-lg-2">
									<?php if( have_rows('titulo_about_us_b7') ): ?>
										<?php while ( have_rows('titulo_about_us_b7') ) : the_row(); ?>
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
												<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fw-300 c-txt-dark mb-10">
													<?php echo $text; ?>
												</<?php echo $tag; ?>>
											<?php endif; ?>
										<?php endwhile; ?>
									<?php endif; ?>
									<div aria-hidden="true" class="pt-1 px-45 bg-txt-dark d-ib"></div>
									<?php if( get_field('descripcion_about_us_b7') ): ?>
										<div class="contenidos fz-18">
											<?php echo get_field('descripcion_about_us_b7'); ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div> 
		</div>
	<?php endif; ?>
</div>

<?php if( get_field('titulo_about_us_b8') || get_field('descripcion_about_us_b8') ): ?>
	<div id="bloque-8" class="pos-r pt-60">
		<div class="box mx-a px-15 pos-r zi-2">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 col-sm-11 col-md-10 col-lg-6 px-15 mt-30 mb-10 ta-c mx-a">
					<?php if( have_rows('titulo_about_us_b8') ): ?>
						<?php while ( have_rows('titulo_about_us_b8') ) : the_row(); ?>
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
								<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fz-lg-56 lh-lg-60 fz-xl-64 lh-xl-70 fw-300 c-txt-dark">
									<?php echo $text; ?>
								</<?php echo $tag; ?>>
							<?php endif; ?>
						<?php endwhile; ?>
					<?php endif; ?>
					<div aria-hidden="true" class="pt-1 px-45 bg-dark-secondary d-ib"></div>
					<?php if( get_field('descripcion_about_us_b8') ): ?>
						<div class="c-dark-secondary lh-20 mt-30 mb-60">
							<?php echo get_field('descripcion_about_us_b8'); ?>
						</div>
					<?php endif; ?>
				</div>
				<div class="actions actions-slider-about-us-b8 ta-r c-neutral-70 pos-lg-a t-0 r-0 mr-15 mt-15 d-n d-xl-b">
					<span class="prev arrow-actions d-ib icon icon-bold icon-arrow-left-long ml-10 cur-p about-us-b8-prev disable"></span>
					<span class="next arrow-actions d-ib icon icon-bold icon-arrow-right-long cur-p about-us-b8-next"></span> 
				</div>
				<div class="col-12 px-15">
					<?php if( have_rows('bloques_about_us_b8') ): ?>
						<div id="slider-about-us-b8" class="">
							<?php while ( have_rows('bloques_about_us_b8') ) : the_row(); ?>
								<div class="d-b pos-r h-100">
									<?php 
										$imagen = get_sub_field('imagen');
										$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
										$size = "";
									?>
									<?php if($imagen): ?>
										
											<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "d-b maw-100 h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?> 
																			
									<?php endif; ?>
									<div class="bg-neutral-03 ta-c py-30 px-30 h-100">
										<?php if( have_rows('titulo') ): ?>
											<?php while ( have_rows('titulo') ) : the_row(); ?>
												<?php $etiqueta = get_sub_field('etiqueta'); ?>
												<?php $texto = get_sub_field('texto'); ?>
												<<?php echo $etiqueta; ?> class="ff-ivypresto c-dark-secondary fz-32 fw-300">
													<?php echo $texto; ?>
												</<?php echo $etiqueta; ?>>
											<?php endwhile; ?>
										<?php endif; ?>
										<div aria-hidden="true" class="pt-1 px-45 bg-dark-secondary d-ib"></div>
										<?php if( get_sub_field('descripcion') ): ?>
											<div class="my-30">
												<?php echo get_sub_field('descripcion'); ?>
											</div>
										<?php endif; ?>
									</div>
								</div>
							<?php endwhile; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>

<?php if( get_field('titulo_about_us_b9') || get_field('descripcion_about_us_b9') ): ?>
	<div id="bloque-9" class="pos-r pt-30 pb-60">
		<div class="box mx-a px-15 pos-r zi-2">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 col-sm-11 col-md-10 col-lg-6 px-15 mt-30 mb-10">
					<?php if( have_rows('titulo_about_us_b9') ): ?>
						<?php while ( have_rows('titulo_about_us_b9') ) : the_row(); ?>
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
								<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fz-lg-56 lh-lg-60 fz-xl-64 lh-xl-70 fw-300 c-txt-dark">
									<?php echo $text; ?>
								</<?php echo $tag; ?>>
							<?php endif; ?>
						<?php endwhile; ?>
					<?php endif; ?>
				</div>
				<div class="col-12 col-sm-11 col-md-10 col-lg-6 px-15 mt-30 mb-10">
					<?php if( get_field('descripcion_about_us_b9') ): ?>
						<div class="c-dark-secondary lh-20 mt-30 mb-30 ml-60">
							<?php echo get_field('descripcion_about_us_b9'); ?>
						</div>
					<?php endif; ?>
				</div>
				<div class="col-12 px-15 mb-30">
					<div class="bdt-1 bdb-1 bd-dark py-20">
						<div class="col-6 ml-a">
							<div class="ml-60">
								<?php if( have_rows('bloques_about_us_b9') ): ?>
									<?php while ( have_rows('bloques_about_us_b9') ) : the_row(); ?>
										<span class="fz-18 cur-p open-bloques_about_us_b9 px-15 c-txt-dark">
											<?php echo get_sub_field('titulo'); ?>
										</span>
									<?php endwhile; ?>
								<?php endif; ?>
								<?php if( have_rows('bloques_about_us_b9_2') ): ?>
									<?php while ( have_rows('bloques_about_us_b9_2') ) : the_row(); ?>
										<span class="fz-18 cur-p open-bloques_about_us_b9_2 px-15 c-neutral-30">
											<?php echo get_sub_field('titulo'); ?>
										</span>
									<?php endwhile; ?>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 px-15">
					<div class="d-f fxw-w m-ng-15">
						<?php if( have_rows('bloques_about_us_b9') ): ?>
							<?php while ( have_rows('bloques_about_us_b9') ) : the_row(); ?>
								<?php if( have_rows('bloque') ): ?>
									<?php while ( have_rows('bloque') ) : the_row(); ?>
										<div class="col-3 px-15 col-bloques_about_us_b9">
											<?php 
												$imagen = get_sub_field('imagen');
												$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
												$size = "";
											?>
											<?php if( $imagen ): ?>
												<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "d-b maw-100 h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?>
											<?php endif; ?>
											<div class="c-txt-secondary mt-10">
												<?php echo get_sub_field('nombre'); ?>
											</div>
										</div>
									<?php endwhile; ?>
								<?php endif; ?>
							<?php endwhile; ?>
						<?php endif; ?>
						<?php if( have_rows('bloques_about_us_b9_2') ): ?>
							<?php while ( have_rows('bloques_about_us_b9_2') ) : the_row(); ?>
								<?php if( have_rows('bloque') ): ?>
									<?php while ( have_rows('bloque') ) : the_row(); ?>
										<div class="col-3 px-15 d-n col-bloques_about_us_b9_2">
											<?php 
												$imagen = get_sub_field('imagen');
												$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
												$size = "";
											?>
											<?php if( $imagen ): ?>
												<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "d-b maw-100 h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?>
											<?php endif; ?>
											<div class="c-txt-secondary mt-10">
												<?php echo get_sub_field('nombre'); ?>
											</div>
										</div>
									<?php endwhile; ?>
								<?php endif; ?>
							<?php endwhile; ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>

<?php if( get_field('titulo_about_us_b10') || get_field('descripcion_about_us_b10') ): ?>
	<div id="bloque-10" class="pos-r pt-60 pb-60">
		<div class="box mx-a px-15 pos-r zi-2">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 col-sm-11 col-md-10 col-lg-9 col-xxxl-7 px-15 mt-30 mb-10 ta-c mx-a">
					<?php if( have_rows('titulo_about_us_b10') ): ?>
						<?php while ( have_rows('titulo_about_us_b10') ) : the_row(); ?>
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
								<<?php echo $tag; ?> class="ff-ivypresto fz-36 lh-46 fz-sm-40 lh-sm-50 fz-md-48 lh-md-54 fz-lg-56 lh-lg-60 fz-xl-64 lh-xl-70 fw-300 c-txt-dark">
									<?php echo $text; ?>
								</<?php echo $tag; ?>>
							<?php endif; ?>
						<?php endwhile; ?>
					<?php endif; ?>
					<div aria-hidden="true" class="pt-1 px-45 bg-dark-secondary d-ib"></div>
					<?php if( get_field('descripcion_about_us_b10') ): ?>
						<div class="c-dark-secondary lh-20 mt-30 mb-30">
							<?php echo get_field('descripcion_about_us_b10'); ?>
						</div>
					<?php endif; ?>
				</div>
				<div class="col-12 px-15 mt-15">
					<div class="d-f fxw-w m-ng-15">
						<?php if( have_rows('bloques_about_us_b10') ): ?>
							<?php while ( have_rows('bloques_about_us_b10') ) : the_row(); ?>
							<div class="col-4 px-15 mb-30">
								<div class="bg-sand h-100 px-45 pt-45 pb-45">
									<?php 
										$imagen = get_sub_field('imagen');
										$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
										$size = "";
									?>
									<?php if( $imagen ): ?>
										<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "my-30 d-b mx-a maw-100 h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?>
									<?php endif; ?>
									<div class="mt-45 contenidos">
										<?php echo get_sub_field('descripcion'); ?>
									</div>
								</div>
							</div>
							<?php endwhile; ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>