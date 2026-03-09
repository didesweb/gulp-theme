<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="fz-12 c-gray-1">
	<span class="">
		<time class="updated tt-c" datetime="<?= get_post_time('c', true); ?>">
			<?= substr(get_the_date('F'), 0, 3); ?> 	
			<?= get_the_date('d'); ?>,  		
			<?= get_the_date('Y'); ?>		
		</time>
	</span>
	<span class="pl-15">  
		<?php echo wp_lecture_time(); ?>
	</span>
</div>