<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<header id="header" class="pos-f l-0 r-0 t-0 zi-101 pos-r">
	<div class="py-28 pt-xl-50 pb-xl-20 bdb-1 bd-neutral-20 header-blur">
		<div class="box mx-a px-15">
			<div class="d-f fxw-w m-ng-15 ai-c">
				<div class="col-4 px-15 d-n d-lg-b">
					<form role="search" method="get" class="search-form pos-r" action="<?php echo esc_url(home_url('/')); ?>">
						<input type="search" class="search-field fz-14" placeholder="<?php esc_html_e( '¿Que estás buscando?', 'gulp-theme' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
						<span class="icon icon-magnifying-glass pos-a l-0 t-0 mt-4"></span>
					</form>
				</div>
				<div class="col-6 col-lg-4 px-15 ta-lg-c">
					<a class="d-b" href="<?php echo get_site_url(); ?>">
						<img src="<?php echo get_site_url(); ?>/app/images/logo.png" alt="<?php echo esc_html(get_bloginfo('name')); ?>" class="brand d-b h-a mx-lg-a" width="112px" height="27px" alt="Logo gulp-theme">
					</a>
				</div>
				<div class="col-6 px-15 d-lg-n ta-r">
					<div class="open-menu-box d-ib d-lg-n mt-6">
						<span class="cur-p d-ib open-menu">                    
							<div class="bar1" id="bar1"></div>
							<div class="bar3" id="bar3"></div>
						</span>
					</div>
				</div>
				<div class="col-4 px-15 ta-r d-n d-lg-b">
					<?php if (has_nav_menu('topbar')) : ?>
						<?php 
							wp_nav_menu([
								'theme_location' => 'topbar',
								'container'=> false,
								'menu_class' => 'topbar',
								'add_li_class' => 'd-ib pl-10',
								'link_class' => 'pos-r tt-u c-txt-dark'
							]);
						?> 
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
	
	<div class="d-n d-lg-b header-blur navbar-box">
		<div class="box mx-a px-15">
			<div class="d-f fxw-w ai-c m-ng-15 pos-r">
				<div class="col-12 col-xl-10 mx-a ta-xl-c mt-5 mt-lg-0"> 
					<?php if (has_nav_menu('navbar')) : ?>
						<?php 
							wp_nav_menu([
								'theme_location' => 'navbar',
								'container'=> false,
								'menu_class' => 'navbar menu-line-hover custom-menu',
								'add_li_class' => 'd-b d-lg-if px-12 my-10 my-lg-0',
								'link_class' => 'pos-r tt-lg-u c-txt-dark py-5 py-lg-20 d-b d-lg-ib'
							]);
						?> 
					<?php endif; ?>
				</div>
				<div class="col-12 px-15 d-lg-n">
					<?php if (has_nav_menu('topbar')) : ?>
						<?php 
							wp_nav_menu([
								'theme_location' => 'topbar',
								'container'=> false,
								'menu_class' => 'topbar',
								'add_li_class' => 'd-b mb-15',
								'link_class' => 'pos-r c-txt-dark'
							]);
						?>
					<?php endif; ?>
				</div>
				<div class="col-12 px-15 d-lg-n">
					<form role="search" method="get" class="search-form pos-r" action="<?php echo esc_url(home_url('/')); ?>">
						<input type="search" class="search-field fz-14" placeholder="<?php esc_html_e( '¿Que estás buscando?', 'gulp-theme' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
						<span class="icon icon-magnifying-glass pos-a l-0 t-0 mt-4"></span>
					</form>
				</div>
				<div class="pos-lg-a r-0 mr-15">
					<?php if (has_nav_menu('tiendas')) : ?>
						<?php 
							wp_nav_menu([
								'theme_location' => 'tiendas',
								'container' => false,
								'menu_class' => 'tiendas my-30 my-lg-0 ml-15 ml-lg-0',
								'add_li_class' => 'd-ib',
								'link_class' => 'fz-14 fz-sm-15 fz-lg-16 tt-u c-txt-dark btn btn-transparent'
							]);
						?> 
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
	<?php if (has_nav_menu('productos')) : ?>
		<?php 
			wp_nav_menu([
				'theme_location' => 'productos',
				'container'=> 'div',
				'container_class' => 'productos-wrapper d-n',
				'menu_class' => 'productos menu-line-hover',
				'add_li_class' => 'd-if px-12 py-5',
				'link_class' => 'pos-r c-txt-dark py-15'
			]);
		?> 
	<?php endif; ?>
	<?php if (has_nav_menu('espacios')) : ?>
		<?php 
			wp_nav_menu([
				'theme_location' => 'espacios',
				'container'=> 'div',
				'container_class' => 'espacios-wrapper d-n',
				'menu_class' => 'espacios menu-line-hover',
				'add_li_class' => 'd-if px-12 py-5',
				'link_class' => 'pos-r c-txt-dark py-15'
			]);
		?> 
	<?php endif; ?>
	<?php if (has_nav_menu('profesionales')) : ?>
		<?php 
			wp_nav_menu([
				'theme_location' => 'profesionales',
				'container'=> 'div',
				'container_class' => 'profesionales-wrapper d-n',
				'menu_class' => 'profesionales menu-line-hover mt-15 mt-lg-0',
				'add_li_class' => 'd-if px-12 my-10 my-lg-0 py-5',
				'link_class' => 'pos-r c-txt-dark py-15'
			]);
		?> 
	<?php endif; ?>
</header>

