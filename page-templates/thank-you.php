<?php
	/**
	 * Template Name: Thank You
	 */
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly.
	}
?>
<div id="thank-you" class="mb-60 pb-xxl-60 pt-90 mt-lg-60 mt-xl-90">
	<?php 
		$imagen = get_field('imagen_thankyou');
		$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
		$size = "full";
	?>
	<div class="box mx-a px-15">
		<div class="d-f fxw-w m-ng-15">
			<div class="col-12 col-xl-11 col-xxl-10 mx-a px-15"> 
				<div class="d-f fxw-w ai-c m-ng-15"> 
					<div class="col-12 col-sm-11 col-md-9 col-xxxl-8 px-15"> 
						<div class="pt-xxl-15 mr-30 pt-30 pt-lg-0"> 
							<?php if( have_rows('titulo_thankyou') ): ?>
								<?php while ( have_rows('titulo_thankyou') ) : the_row(); ?>
									<?php $etiqueta = get_sub_field('etiqueta'); ?>
									<?php $texto = get_sub_field('texto'); ?>
									<<?php echo $etiqueta; ?> class="ff-ivypresto fw-300 fz-42 lh-50 fz-lg-72 lh-lg-80 fz-xl-84 lh-xl-92 mb-15 c-txt-dark">
										<?php echo $texto; ?>
									</<?php echo $etiqueta; ?>>
								<?php endwhile; ?>
							<?php endif; ?>
							<?php if( get_field('descripcion_thankyou') ): ?>
								<div class="fz-18 mt-5 contenidos"> 
									<?php echo wpautop(get_field('descripcion_thankyou')); ?>
								</div>
							<?php endif; ?>
							<?php if( have_rows('boton_thankyou') ): ?>
								<div class="">
									<?php while ( have_rows('boton_thankyou') ) : the_row(); ?>
										<a href="<?php echo get_sub_field('enlace'); ?>" class="btn btn-black btn-icon d-ib mr-md-25 mt-30">
											<?php echo get_sub_field('texto'); ?>
										</a> 
									<?php endwhile; ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
					<div class="col-12 col-md-3 col-xxxl-4">
						<?php if( $imagen ): ?>
							<div class="box-thank-you-img pt-xl-75">
								<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "thank-you-img h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>