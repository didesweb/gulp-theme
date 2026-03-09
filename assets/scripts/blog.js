(function($) {
	
	$(document).ready(function() {
		var sliderBlog = $('#slider-blog').lightSlider({
			loop:false,
			item:1,
			slideMove:1,
			easing: 'cubic-bezier(0.25, 0, 0.25, 1)',
			speed: 800,
			slideEndAnimation: false,
			enableDrag: false,
			controls: false,
			slideMargin: 50,
			onSliderLoad: function () {
				$('.blog-prev').prependTo('#box-slider-blog .lSPager');
				$('.blog-next').appendTo('#box-slider-blog .lSPager');
			},
			onBeforeSlide: function(el) {
				var currentSlide = el.getCurrentSlideCount();
				var totalSlides = el.getTotalSlideCount();
				if (currentSlide === 1) {
					$(".blog-prev").addClass('disable');
					$(".blog-next").removeClass('disable');
				} else if ((currentSlide + 0) >= totalSlides) {
					$(".blog-next").addClass('disable');
					$(".blog-prev").removeClass('disable');
				}else{
					$(".blog-prev").removeClass('disable');
					$(".blog-next").removeClass('disable');
				}
			}
		});
		$(".blog-next").on("click", function() {
			sliderBlog.goToNextSlide();
		});
		$(".blog-prev").on("click", function() {
			sliderBlog.goToPrevSlide();
		});
	});  

})(jQuery);