<?php
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly.
	}
?>
<div id="page-404" class="pt-90 mt-lg-45 mt-xl-90 pb-lg-15 pb-xl-30 pb-xxl-45">
	<div class="box mx-a px-15 mb-90">
		<div class="pt-90 px-30 px-sm-90">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 ta-c px-15">
					<?php 
						$imagen = get_field('imagen_404', 'option');
						$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
						$size = "full";
					?>
					<?php if( function_exists('get_field') && $imagen ): ?>
						<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "maw-100 h-a attachment-$size size-$size", "alt" => $image_alt ) ); ?>
					<?php endif; ?>
				</div>
				<div class="col-12 col-xxl-8 mx-a ta-c mt-20 px-15"> 
					<?php if( get_field('descripcion_404', 'option') ): ?>
						<div class="fz-32 fw-300 c-dark ff-ivypresto mb-10"> 
							<?php echo get_field('descripcion_404', 'option'); ?>
						</div>
					<?php endif; ?>
					<?php if( have_rows('boton_404', 'option') ): ?>
						<?php while ( have_rows('boton_404', 'option') ) : the_row(); ?>
							<div class="fz-md-18 fw-600 mt-45 pt-10"> 
								<a href="<?php echo get_sub_field('enlace'); ?>" class="btn btn-black btn-icon">
									<?php echo get_sub_field('texto'); ?>
								</a>
							</div>
						<?php endwhile; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>