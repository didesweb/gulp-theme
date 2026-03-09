<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php if( get_field('activar_cookies', 'option') ): ?>
	<?php if(!isset($_COOKIE['necessary_cookies'])): ?>
		<div id="cookies" class="pos-f t-0 l-0 b-0 r-0">      
			<div class="pos-r h-100">      
				<div id="box-cookies" class="pos-a py-30 py-md-60 ta-c ta-sm-l">      
					<div id="container-cookies" class="">      
						<div class="fz-32 lh-40 fz-md-48 lh-md-55 c-txt-dark ff-ivypresto fw-300 mb-10"> 
							<?php if( get_field('titulo_cookies', 'option') ): ?>
								<?php echo get_field('titulo_cookies', 'option'); ?>
							<?php endif; ?>
						</div>
						<div class="c-dark-secondary"> 
							<?php if( get_field('mensaje_cookies', 'option') ): ?>
								<?php echo get_field('mensaje_cookies', 'option'); ?>
							<?php endif; ?>
						</div>

						<p class="ta-c ta-sm-l mt-30">
							<?php if( get_field('texto_aceptacion_cookies', 'option') ): ?>
								<a id="aceptar-cookies" class="d-b d-sm-ib btn btn-black btn-icon mr-sm-20 mb-10 mb-sm-0">
									<?php echo get_field('texto_aceptacion_cookies', 'option'); ?>
								</a>
							<?php endif; ?>
							<?php if( get_field('texto_rechazar_cookies', 'option') ): ?>
								<a id="rechazar-cookies" class="d-b d-sm-ib btn btn-transparent btn-icon mr-sm-20 mb-10 mb-sm-0" onclick="history.back(); return false;">
									<?php echo get_field('texto_rechazar_cookies', 'option'); ?>
								</a>
							<?php endif; ?>
							<?php if( get_field('texto_configuracion_cookies', 'option') ): ?>
								<a id="configurar-cookies" class="d-b d-sm-ib btn btn-transparent btn-icon">
									<?php echo get_field('texto_configuracion_cookies', 'option'); ?>
								</a>
							<?php endif; ?>
						</p>
						<div class="d-f fxw-w ai-c m-ng-15 mt-30">
							<div class="col-a pl-15 pr-10">
								<i class="icon icon-circle-info"></i>
							</div>
							<div class="col-10 col-sm-11">
								<div class="fz-12 c-dark-secondary texto-legal-cookies ta-l"> 
									<?php if( get_field('texto_legal_cookies', 'option') ): ?>
										<?php echo get_field('texto_legal_cookies', 'option'); ?> 
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	<?php endif; ?>
	<div id="modal-cookies" class="d-n pos-f">
	    <div id="modal-cookies-dialog" class="pos-r c-dark-secondary px-20 px-sm-30 px-md-35">
	        <div id="modal-cookies-content">
	            <div id="modal-cookies-header" class="ta-c">
	                <div class="fz-32 lh-40 fz-sm-54 lh-sm-60 c-dark fw-300 mb-15 ff-ivypresto fw-300 mt-30 pt-xxxl-15">
						<?php if( get_field('titulo_config_cookies', 'option') ): ?>
							<?php echo get_field('titulo_config_cookies', 'option'); ?>
						<?php endif; ?>
					</div>
	                <div class="c-txt-secondary fz-14 fz-lg-16 mb-30 mx-xxxl-60">
						<?php if( get_field('descripcion_config_cookies', 'option') ): ?>
							<?php echo get_field('descripcion_config_cookies', 'option'); ?>
						<?php endif; ?>
					</div>
	            </div>
	            <div class="modal-cookies-body">

					<?php if (have_rows('cookies', 'option')): ?>
					<?php $cookie_count = 0; ?>
					<?php while (have_rows('cookies', 'option')): the_row(); ?>
						<?php
							$cookie_count++;
							$nombre_cookie = get_sub_field('nombre_cookie', 'option');
							$descripcion_cookie = get_sub_field('descripcion_cookie', 'option');
							$utilizadas_rows = get_sub_field('cookies_utilizadas');
							$cookies_count = is_array($utilizadas_rows) ? count($utilizadas_rows) : 0;
						?>
						<div class="row-cookies bdb-1 bd-dark-secondary">
							<div class="col-cookies col-cookies-title">
								<div class="col-cookies-title">
									<p class="fw-400 fz-18 fz-md-20 fz-xl-24 c-txt-dark pb-1">
										<?php if ($nombre_cookie) echo esc_html($nombre_cookie); ?>
										<?php if ($cookies_count > 0): ?>
											<span class="fz-12 c-red pl-2">
												<sup><?php echo (int)$cookies_count; ?></sup>
											</span>
											<span class="open-data-cookies-<?php echo (int)$cookie_count; ?>">
											<i class="d-ib transition-all fz-18 pl-10 icon-angle-down cur-p rotate-click" data-target="#data-cookies-<?php echo (int)$cookie_count; ?>"></i>
											</span>
										<?php endif; ?>
									</p>
								</div>
							</div>
							<div class="col-cookies-switch">
								<label class="switch-cookies">
								<input class="cookies icon-bold" type="checkbox" id="catapultCookie<?php echo (int)$cookie_count; ?>">
								<span class="slider-cookies round"></span>
								</label>
							</div>
							<div class="col-cookies-description fw-400 mb-20">
								<div class="fz-14 mb-15 mb-sm-0">
									<?php if ($descripcion_cookie) echo wp_kses_post($descripcion_cookie); ?>
									<?php if ($cookies_count > 0): ?>
										<div class="mt-10 d-n" id="data-cookies-<?php echo (int)$cookie_count; ?>">
											<?php if (have_rows('cookies_utilizadas')): ?>
												<?php while (have_rows('cookies_utilizadas')): the_row(); ?>
													<?php $cookie_name = trim((string) get_sub_field('nombre_de_la_cookie')); ?>
													<?php if ($cookie_name): ?>
														<div class="bdt-1 bd-neutral-10 py-5 cookie-item" data-cookie="<?php echo esc_attr($cookie_name); ?>">
															<div class="d-f fxw-w fz-12 m-ng-15">
																<div class="col-12 col-md-3 px-15">
																	<span class="wow-b"><?php echo esc_html($cookie_name); ?></span>
																</div>
																<div class="col-12 col-md-6 px-15">
																	<div class="cookie-description" aria-live="polite"></div>
																</div>
																<div class="col-12 col-md-3 px-15">
																	<div class="cookie-source"></div>
																</div>
															</div>
														</div>
													<?php endif; ?>
												<?php endwhile; ?>
											<?php endif; ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
						</div>
					<?php endwhile; ?>
					<?php endif; ?>
	            </div>
	            <div id="modal-cookies-footer" class="mt-45 ta-xl-r">
					<a id="aceptar-todas-cookies" class="d-ib btn btn-transparent btn-icon mr-xl-20 mb-20 mb-xl-0">
						<?php if( get_field('texto_aceptacion_cookies', 'option') ): ?>
							<?php echo get_field('texto_aceptacion_cookies', 'option'); ?>
						<?php endif; ?>
					</a>
	            	<a id="guardar-cookies" class="d-ib btn btn-black btn-icon">
						<?php if( get_field('texto_del_boton_de_guardar_preferencias_cookies', 'option') ): ?>
							<?php echo get_field('texto_del_boton_de_guardar_preferencias_cookies', 'option'); ?>
						<?php endif; ?>
	            	</a>
	            </div>
	        </div>
	    </div>
	</div>
	<div id="hidden-cookies" class="pos-f d-n cur-p fz-10 pr-8 pb-10 bdrs-32" title="Cookies">
		<i class="icon icon-cookie-bite fz-20 c-white bg-dark bdrs-50 py-8 px-8 bg-hv-green transition-all"></i>
	</div>
<?php endif; ?>