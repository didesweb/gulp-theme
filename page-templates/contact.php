<?php
	/**
	 * Template Name: Contact
	 */
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly.
	}
?>
<div id="bloque-1" class="pos-r ov-h">
	<?php 
		$imagen = get_field('fondo_contacto_b1');
		$image_alt = get_post_meta($imagen, '_wp_attachment_image_alt', true);
		$size = "";
	?>
	<?php if( $imagen ): ?>
		<?php echo wp_get_attachment_image( $imagen, $size, "", array( "class" => "img-cover-absolute zi-1 attachment-$size size-$size", "alt" => $image_alt ) ); ?>
	<?php endif; ?>
</div>

<div id="bloque-2" class="pt-10 pt-md-25 pos-r"> 
	<div class="pos-r mb-xl-25">
		<div class="box mx-a px-15 pt-10">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 px-15 mb-30 mb-md-60">
					<div class="bdb-1 bd-neutral-30">
						<?php if( have_rows('titulo_home_b2') ): ?>
							<?php while ( have_rows('titulo_home_b2') ) : the_row(); ?>
								<?php $tag = get_sub_field('etiqueta'); ?>
								<?php $feats = explode(',', get_sub_field('texto_destacado') ); ?>
								<?php $text = get_sub_field('texto'); ?>
								<?php if($text): ?>
									<?php foreach ($feats as $feat) { ?>
										<?php $feat = trim($feat); ?>
										<?php if (!empty($feat)) { ?>
											<?php $text = preg_replace('/' . preg_quote($feat, '/') . '/i', '<span class="fs-i">' . $feat . '</span>', $text); ?>
										<?php }else{ ?>
											<?php $text = $text; ?>
										<?php } ?>
									<?php } ?>
									<<?php echo $tag; ?> class="ff-ivypresto fz-42 lh-50 fz-sm-54 lh-sm-60 fz-md-64 lh-md-70 fz-lg-72 lh-lg-80 fz-xl-84 lh-xl-92 fw-300 c-dark pb-30">
										<?php echo $text; ?>
									</<?php echo $tag; ?>>
								<?php endif; ?>
							<?php endwhile; ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="bloque-3" class=""> 
	<div class="pos-r mb-xl-30">
		<div class="box mx-a px-15">
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 col-xxl-11 col-xxxl-10 mx-a px-15"> 
					<div class="d-f fxw-w m-ng-15"> 
						<div class="col-12 col-lg-7 px-15"> 
							<form action="" class="mr-lg-45 mr-xl-60 mr-xxl-75 mr-xxxl-90">
								<div class="d-f fxw-w m-ng-15">
									<div class="col-12 px-15">
										<div class="ff-ivypresto fz-28 fz-md-32 pb-25">
											Datos personales
										</div>
									</div>
									<div class="col-12 col-md-6 px-15">
										<div class="_field-wrapper">
											<select name="" id="">
												<option value="1" class="" selected >Selecciona un saludo*</option>
												<option value="2" class="">Hola</option>
												<option value="3" class="">Adiós</option>
											</select>
										</div>
									</div>
									<div class="col-12 col-md-6 px-15">
										<input type="text" placeholder="Nombre y Apellido*">
									</div>
									<div class="col-12 col-md-6 px-15">
										<input type="text" placeholder="Teléfono*">
									</div>
									<div class="col-12 col-md-6 px-15">
										<input type="text" placeholder="Email*">
									</div>
									<div class="col-12 col-md-6 px-15">
										<div class="_field-wrapper">
											<select name="" id="">
												<option value="1" class="" selected >Provincia / Ciudad*</option>
												<option value="2" class="">Castellón</option>
												<option value="3" class="">Valencia</option>
											</select>
										</div>
									</div>
									<div class="col-12 col-md-6 px-15">
										<input type="text" placeholder="País*">
									</div>
									<div class="col-12 px-15 mt-10">
										<div class="ff-ivypresto fz-28 fz-md-32 pb-25">
											Escribe tu mensaje
										</div>
									</div>
									<div class="col-12 px-15 mt-10">
										<textarea placeholder="Your Message..." name="" id=""></textarea>
									</div>
									<div class="col-12 px-15 mt-5">
										<div class="d-f fxw-w">
											<div class="col-a">
												<input type="checkbox">
											</div>
											<div class="col-f fz-12 pl-15">
												<span class="pb-10">He Leído, entiendo y acepto la Política de Privacidad y las Condiciones de Uso *</span>
												<span class="d-b mt-10">De conformidad con lo establecido en el REGLAMENTO (UE) 2016/679 de protección de datos de carácter personal (RGPD), le informamos que los datos que usted nos facilite serán incorporados al sistema de tratamiento titularidad de didesweb. Con la finalidad de PUBLICIDAD Y PROSPECCIÓN COMERCIAL. He Leído, entiendo y acepto la Política de privacidad y las Condiciones de Uso *</span>
											</div>
										</div>
									</div>
									<div class="col-12 px-15 mb-45 mb-lg-0 mt-45">
										<button>Contáctanos</button>
									</div>
								</div>


							</form>
						</div>
						<div class="col-12 col-lg-5 px-15">
							<div class="bdrs-bottom-right-100 ov-h pos-r ta-r h-100">
								<?php 
									$imagen1 = get_field('imagen_contacto_b3');
									$image_alt1 = get_post_meta($imagen1, '_wp_attachment_image_alt', true);
									$size1 = "";
								?>
								<?php if( $imagen1 ): ?>
									<?php echo wp_get_attachment_image( $imagen1, $size1, "", array( "class" => "pos-r d-b ml-a zi-1 img-cover transition-all-low attachment-$size1 size-$size1", "alt" => $image_alt1 ) ); ?>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="bloque-4"> 
	<div class="pos-r">
		<div class="box mx-a px-15">
			<div class="bdt-1 bd-neutral-30 mt-45 mb-30"></div>
			<div class="d-f fxw-w m-ng-15">
				<div class="col-12 col-md-10 col-lg-8 col-xl-12 col-xxxl-10 mx-a px-15"> 
					<div class="d-f fxw-w m-ng-15">
						<div class="col-12 col-xl-4_5 px-15 mb-15 mb-xl-0">
							<div class="bg-neutral-03 h-100 px-30 py-25">
								<div class="d-f fxw-w m-ng-15">
									<div class="col-a px-15">
										<i class="fz-28 c-brown icon icon-location-dot"></i>
									</div>
									<div class="col-f px-15">
										<?php if( have_rows('direccion_contacto_b4') ): ?>
											<?php while ( have_rows('direccion_contacto_b4') ) : the_row(); ?>
												<p class="fw-500 fz-28 c-txt-dark mb-10">
													<?php echo get_sub_field('titulo'); ?>
												</p>
												<div class="d-b">
													<a rel="nofollow" target="_blank" href="<?= get_sub_field('link_del_mapa') ?? '' ?>" class="c-dark-secondary c-hv-txt-dark transition-all">
														<?php echo get_sub_field('descripcion'); ?>
													</a>
												</div>
											<?php endwhile; ?>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
						<div class="col-12 col-xl-7_5 px-15">
							<div class="d-f fxw-w m-ng-15 h-100">
								<div class="col-12 col-xl-6 px-15 mb-15 mb-xl-0">
									<div class="bg-neutral-03 h-100 px-30 py-25">
										<div class="d-f fxw-w m-ng-15">
											<div class="col-a px-15">
												<i class="fz-28 c-brown icon icon-envelope"></i>
											</div>
											<div class="col-f px-15">
												<?php if( have_rows('mail_contacto_b4') ): ?>
													<?php while ( have_rows('mail_contacto_b4') ) : the_row(); ?>
														<p class="fw-500 fz-28 c-txt-dark mb-10">
															<?php echo get_sub_field('titulo'); ?>
														</p>
														<div class="d-b">
															<a href="mailto:<?= get_sub_field('correo_electronico') ?? '' ?>" class="c-dark-secondary c-hv-txt-dark transition-all">
																<?php echo get_sub_field('correo_electronico'); ?>
															</a>
														</div>
													<?php endwhile; ?>
												<?php endif; ?>
											</div>
										</div>
									</div>
								</div>
								<div class="col-12 col-xl-6 px-15">
									<div class="bg-neutral-03 h-100 px-30 py-25">
										<div class="d-f fxw-w m-ng-15">
											<div class="col-a px-15">
												<i class="fz-28 c-brown icon icon-phone"></i>
											</div>
											<div class="col-f px-15">
												<?php if( have_rows('telefono_contacto_b4') ): ?>
													<?php while ( have_rows('telefono_contacto_b4') ) : the_row(); ?>
														<p class="fw-500 fz-28 c-txt-dark mb-10">
															<?php echo get_sub_field('titulo'); ?>
														</p>
														<div class="d-b">
															<a href="tel:+34<?= str_replace(' ', '', get_sub_field('numero_de_telefono') ?? '') ?>" class="c-dark-secondary c-hv-txt-dark transition-all">
																<?php echo get_sub_field('numero_de_telefono'); ?>
															</a>
														</div>
													<?php endwhile; ?>
												<?php endif; ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
