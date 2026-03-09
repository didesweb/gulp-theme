<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php $locations = get_nav_menu_locations(); ?>
<footer id="footer" class="bg-sand c-dark-secondary pt-45 pb-20 pos-r mt-45">
	<img src="<?php echo get_site_url(); ?>/app/images/bg-gulp-theme-footer.svg" class="img-cover pos-a" alt="" title="" width="" height="" loading="lazy">
	<div class="box mx-a px-15 pos-r mt-20">
		<div class="d-f fxw-w m-ng-15">
			<div class="col-12 col-xl-3 col-xxxl-3_5 px-15 mb-30 mb-xl-0">
				<div class="">
					<a class="d-ib transition-all" href="<?php echo get_site_url(); ?>"> 
						<img class="maw-100 h-a" src="<?php echo get_site_url(); ?>/app/images/logo-porcelanosa.svg" alt="<?php echo esc_html(get_bloginfo('name')); ?>">
					</a>
				</div>
				<?php if( get_field('descripcion_footer', 'option') ): ?>
					<div class="descripcion-footer wpautop mt-30 c-txt-dark-secondary">
						<?php echo wpautop(get_field('descripcion_footer', 'option')); ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="col-12 col-xl-9 col-xxxl-8_5 px-15">
				<div class="d-f fxw-w m-ng-15">
					<div class="col-12 mb-30 mb-lg-0 col-lg-3_5 px-15">
						<?php if (has_nav_menu('atencion-al-cliente')) : ?>
							<?php if (isset($locations['atencion-al-cliente'])) { ?>
								<div class="c-txt-dark ff-ivypresto fw-400 fz-20 fz-xl-22 fs-i mb-5 mb-lg-10 ml-xxl-15">
									<?php echo esc_html(wp_get_nav_menu_object($locations['atencion-al-cliente'])->name); ?>
								</div>
							<?php } ?>
							<?php 
								wp_nav_menu([
									'theme_location' => 'atencion-al-cliente',
									'container'=> false,
									'menu_class' => 'atencion-al-cliente',
									'add_li_class' => 'd-b my-5',
									'link_class' => 'fz-16 fw-400 c-txt-dark-secondary c-hv-dark transition-all py-lg-3 d-ib ml-xxl-15'
								]);
							?> 
						<?php endif; ?>
					</div>
					<div class="col-12 mb-30 mb-lg-0 col-lg-3 px-15">
						<?php if (has_nav_menu('recursos')) : ?>
							<?php if (isset($locations['recursos'])) { ?>
								<div class="c-txt-dark ff-ivypresto fw-400 fz-20 fz-xl-22 fs-i mb-5 mb-lg-10">
									<?php echo esc_html(wp_get_nav_menu_object($locations['recursos'])->name); ?>
								</div>
							<?php } ?>
							<?php 
								wp_nav_menu([
									'theme_location' => 'recursos',
									'container'=> false,
									'menu_class' => 'recursos',
									'add_li_class' => 'd-b my-5',
									'link_class' => 'fz-16 fw-400 c-txt-dark-secondary c-hv-dark transition-all py-lg-3 d-ib'
								]);
							?> 
						<?php endif; ?>
					</div>
					<div class="col-12 mb-30 mb-lg-0 col-lg-3 px-15">
						<?php if (has_nav_menu('empleo')) : ?>
							<?php if (isset($locations['empleo'])) { ?>
								<div class="c-txt-dark ff-ivypresto fw-400 fz-20 fz-xl-22 fs-i mb-5 mb-lg-10">
									<?php echo esc_html(wp_get_nav_menu_object($locations['empleo'])->name); ?>
								</div>
							<?php } ?>
							<?php 
								wp_nav_menu([
									'theme_location' => 'empleo',
									'container'=> false,
									'menu_class' => 'empleo',
									'add_li_class' => 'd-b my-5',
									'link_class' => 'fz-16 fw-400 c-txt-dark-secondary c-hv-dark transition-all py-lg-3 d-ib mb-30 mb-lg-0'
								]);
							?> 
						<?php endif; ?>
						<?php if (has_nav_menu('prensa')) : ?>
							<?php if (isset($locations['prensa'])) { ?>
								<div class="c-txt-dark ff-ivypresto fw-400 fz-20 fz-xl-22 fs-i mb-5 mb-lg-10">
									<?php echo esc_html(wp_get_nav_menu_object($locations['prensa'])->name); ?>
								</div>
							<?php } ?>
							<?php 
								wp_nav_menu([
									'theme_location' => 'prensa',
									'container'=> false,
									'menu_class' => 'prensa',
									'add_li_class' => 'd-b my-5',
									'link_class' => 'fz-16 fw-400 c-txt-dark-secondary c-hv-dark transition-all py-lg-3 d-ib'
								]);
							?> 
						<?php endif; ?>
					</div>
					<div class="col-12 mb-30 mb-lg-0 col-lg-2_5 px-15">
						<div class="">
							<?php if( function_exists('get_field') && get_field('titulo_de_las_rrss', 'option') ): ?>
								<div class="c-txt-dark ff-ivypresto fw-400 fz-20 fz-xl-22 fs-i mb-5 mb-lg-10">
									<?php echo get_field('titulo_de_las_rrss', 'option'); ?>
								</div>
							<?php endif; ?>
							<div class="social-icons d-f fxw-w ai-c jc-lg-sb">
								<?php if( function_exists('get_field') && get_field('linkedin', 'option') ): ?>
									<a href="<?php echo get_field('linkedin', 'option'); ?>" class="d-ib mr-10 mr-lg-0 c-white bg-neutral-50 bdrs-50 ta-c d-f jc-c ai-c transition-all" rel="nofollow" target="_blank">
										<span class="icon d-ib fz-14 icon-linkedin"></span>
									</a>
								<?php endif; ?>
								<?php if( function_exists('get_field') && get_field('youtube', 'option') ): ?>					    
									<a href="<?php echo get_field('youtube', 'option'); ?>" class="d-ib mr-10 mr-lg-0 c-white bg-neutral-50 bdrs-50 ta-c d-f jc-c ai-c transition-all" rel="nofollow" target="_blank">
										<span class="icon d-ib fz-14 icon-youtube"></span>
									</a>
								<?php endif; ?>
								<?php if( function_exists('get_field') && get_field('instagram', 'option') ): ?>
									<a href="<?php echo get_field('instagram', 'option'); ?>" class="d-ib mr-10 mr-lg-0 c-white bg-neutral-50 bdrs-50 ta-c d-f jc-c ai-c transition-all" rel="nofollow" target="_blank">
										<span class="icon d-ib fz-14 icon-instagram"></span>
									</a>
								<?php endif; ?>
								<?php if( function_exists('get_field') && get_field('facebook', 'option') ): ?>
									<a href="<?php echo get_field('facebook', 'option'); ?>" class="d-ib mr-10 mr-lg-0 c-white bg-neutral-50 bdrs-50 ta-c d-f jc-c ai-c transition-all" rel="nofollow" target="_blank">
										<span class="icon d-ib fz-14 icon-facebook"></span>
									</a>
								<?php endif; ?>
								<?php if( function_exists('get_field') && get_field('twitter', 'option') ): ?>
									<a href="<?php echo get_field('twitter', 'option'); ?>" class="d-ib mr-10 mr-lg-0 c-white bg-neutral-50 bdrs-50 ta-c d-f jc-c ai-c transition-all" rel="nofollow" target="_blank">
										<span class="icon d-ib fz-14 icon-x"></span>
									</a>
								<?php endif; ?>
								<?php if( function_exists('get_field') && get_field('pinterest', 'option') ): ?>					    
									<a href="<?php echo get_field('pinterest', 'option'); ?>" class="d-ib mr-10 mr-lg-0 c-white bg-neutral-50 bdrs-50 ta-c d-f jc-c ai-c transition-all" rel="nofollow" target="_blank">
										<span class="icon d-ib fz-14 icon-pinterest"></span>
									</a>
								<?php endif; ?>
								<?php if( function_exists('get_field') && get_field('tiktok', 'option') ): ?>					    
									<a href="<?php echo get_field('tiktok', 'option'); ?>" class="d-ib mr-10 mr-lg-0 c-white bg-neutral-50 bdrs-50 ta-c d-f jc-c ai-c transition-all" rel="nofollow" target="_blank">
										<span class="icon d-ib fz-14 icon-tiktok"></span>
									</a>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-12 px-15 mb-30 mt-15">
				<div class="">
					<?php if (has_nav_menu('legal')) : ?>
						<?php 
							wp_nav_menu([
								'theme_location' => 'legal',
								'container'=> false,
								'menu_class' => 'legal',
								'add_li_class' => 'd-ib',
								'link_class' => 'fz-14 fw-400 c-neutral-70 c-hv-dark transition-all d-ib'
							]);
						?> 
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</footer>