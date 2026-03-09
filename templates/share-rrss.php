<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="social-share"> 

	<?php 
		$url = get_permalink();
		$url = esc_url($url);
	?>

	<a class="c-dark d-f fxw-w ai-c mb-20 share-facebook" rel="nofollow" target="_blank" href="http://www.facebook.com/sharer/sharer.php?u=<?php echo $url; ?>">
		<i class="social-icons-share d-b fz-20 bd-1 bdrs-50 bd-neutral-20 p-12 social-icon-facebook"></i> 
		<span class="pl-20">Facebook</span>
	</a>

	<a class="c-dark d-f fxw-w ai-c mb-20 share-twitter" rel="nofollow" target="_blank" href="http://twitter.com/share?url=<?php the_permalink(); ?>&text=<?php the_title(); ?>&via=<?php bloginfo('name'); ?>">
		<i class="social-icons-share d-b fz-20 bd-1 bdrs-50 bd-neutral-20 p-12 social-icon-x"></i> 
		<span class="pl-20">Twitter (X)</span>
	</a>

	<a class="c-dark d-f fxw-w ai-c mb-20 share-linkedin" href="http://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink(); ?>&title=<?php the_title(); ?>&summary=&source=<?php bloginfo('name'); ?>" target="_blank" rel="nofollow">
		<i class="social-icons-share d-b fz-20 bd-1 bdrs-50 bd-neutral-20 p-12 social-icon-linkedin"></i> 
		<span class="pl-20">Linkedin</span>
	</a>

	<!-- <a class="c-dark d-f fxw-w ai-c mb-20 share-twitter" rel="nofollow" target="_blank" href="https://www.instagram.com/sharer.php?u=<?php //echo $url; ?>">
		<i class="fz-20 bd-1 bdrs-50 bd-neutral-10 p-15 social-icon-instagram"></i> 
		<span class="pl-20">Instagram</span>
	</a>
	 
	<a class='c-dark d-f fxw-w ai-c mb-20 share-twitter' rel='nofollow' target='_blank' href='https://api.whatsapp.com/send?text="<?php //echo $url; ?>"'>
		<i class="fz-20 bd-1 bdrs-50 bd-neutral-10 p-15 social-icon-whatsapp"></i> 
		<span class="pl-20">Whatsapp</span>
	</a>

	<a class="c-dark d-f fxw-w ai-c mb-20 share-linkedin" href="mailto:?subject='Seguro que te interesa esto'&body='<?php //echo $url; ?>'" target="_blank" rel="nofollow">
		<i class="fz-20 bd-1 bdrs-50 bd-neutral-10 p-15 icon-envelope"></i> 
		<span class="pl-20">Email</span>
	</a> -->

</div>