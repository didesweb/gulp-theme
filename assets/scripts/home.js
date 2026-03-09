(function($) {
  $(document).ready(function() {
      var sliderItems = 3;
      var sliderHome = $('#slider-home-b4').lightSlider({
          gallery: false,
          item: sliderItems,
		  slideMove:1,
          loop: false,
          slideMargin: 30,
		  speed: 600,
          enableDrag: true,
          adaptiveHeight: false,
          controls: false,
          pager: true,
	      responsive : [
	          {
	              breakpoint:992,
	              settings: {
	                  item:2,
	                  slideMove:2,
	                  slideMargin: 50
	                }
	          },
	          {
	              breakpoint:576,
	              settings: {
	                  item:1,
	                  slideMove:1,
	                  slideMargin: 50
	                }
	          }
	      ],
			onSliderLoad: function () {
				$('.home-b4-prev').prependTo('#bloque-4 .lSPager');
				$('.home-b4-next').appendTo('#bloque-4 .lSPager');
			},

          onBeforeSlide: function(el) {
            var currentSlide = el.getCurrentSlideCount();
            var totalSlides = el.getTotalSlideCount();

            console.log('<br>currentSlide: ' + currentSlide);
            console.log('<br>totalSlides: ' + totalSlides);

			if (currentSlide === 1) {
				$(".home-b4-prev").addClass('disable');
                $(".home-b4-next").removeClass('disable');
			} else if ((currentSlide + sliderItems) > totalSlides) {
				$(".home-b4-next").addClass('disable');
                $(".home-b4-prev").removeClass('disable');
			}else{
				$(".home-b4-prev").removeClass('disable');
				$(".home-b4-next").removeClass('disable');
			}
        }
      });
      $(".home-b4-next").on("click", function() {
          sliderHome.goToNextSlide();
      });
      $(".home-b4-prev").on("click", function() {
          sliderHome.goToPrevSlide();
      });
  });
})(jQuery);