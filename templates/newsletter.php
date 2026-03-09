<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php if( !get_field('ocultar_newsletter_footer') && !is_404()): ?>
	<div class="newsletter bdt-1 bd-neutral-20 py-30 py-xl-45 mt-30">
		<div class="box mx-a my-30 px-15">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 col-md-11 col-lg-9 col-xl-8 col-xxl-7 col-xxxl-6 px-15 mx-a">
					<?php if( have_rows('titulo_newsletter_form_footer', 'option') ): ?>
						<?php while ( have_rows('titulo_newsletter_form_footer', 'option') ) : the_row(); ?>
							<?php $etiqueta = get_sub_field('etiqueta'); ?>
							<?php $texto = get_sub_field('texto'); ?>
							<<?php echo $etiqueta; ?> class="fz-32 ff-ivypresto fw-300 ta-c mb-30">
								<?php echo $texto; ?>
							</<?php echo $etiqueta; ?>>
						<?php endwhile; ?>
					<?php endif; ?>
					<div class="form pos-r">
						<form action="">
							<input type="text" placeholder="Correo electrónico">
							<input type="submit" value="suscríbete">
							<div class="d-f fxw-w">
								<div class="col-a">
									<input type="checkbox">
								</div>
								<div class="col-f fz-12 pl-15">
									<span class="pb-10">
									He Leído, entiendo y acepto la Política de Privacidad y las Condiciones de Uso *</span>
									<span class="d-b mt-10">
									De conformidad con lo establecido en el REGLAMENTO (UE) 2016/679 de protección de datos de carácter personal (RGPD), le informamos que los datos que usted nos facilite serán incorporados al sistema de tratamiento titularidad de didesweb. Con la finalidad de PUBLICIDAD Y PROSPECCIÓN COMERCIAL. He Leído, entiendo y acepto la Política de privacidad y las Condiciones de Uso *</span>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>
<?php if( !get_field('ocultar_banner_footer') && !is_404()): ?>
	<div class="banner-footer mt-30">
		<div class="box mx-a px-15 py-30">
			<div class="d-f fxw-w m-ng-15 ai-c">
				<div class="col-12 col-sm-6 px-15 ta-c ta-sm-l">
					<?php if( have_rows('titulo_banner_form_footer', 'option') ): ?>
						<?php while ( have_rows('titulo_banner_form_footer', 'option') ) : the_row(); ?>
							<?php $etiqueta = get_sub_field('etiqueta'); ?>
							<?php $texto = get_sub_field('texto'); ?>
							<<?php echo $etiqueta; ?> class="fz-26 fz-md-28 fz-lg-32 ff-ivypresto fw-300 c-brown mb-15 mb-sm-0">
								<?php echo $texto; ?>
							</<?php echo $etiqueta; ?>>
						<?php endwhile; ?>
					<?php endif; ?>
				</div>
				<div class="col-12 col-sm-6 px-15 ta-c ta-sm-r">
					<?php if( have_rows('boton_banner_form_footer', 'option') ): ?>
						<?php while ( have_rows('boton_banner_form_footer', 'option') ) : the_row(); ?>
							<?php if( get_sub_field('enlace') && get_sub_field('texto') ): ?>
								<a href="<?php echo get_sub_field('enlace'); ?>" class="btn btn-white btn-icon d-ib fz-14 fz-md-15 fz-lg-16">
									<?php echo get_sub_field('texto'); ?>
								</a>
							<?php endif; ?>
						<?php endwhile; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>