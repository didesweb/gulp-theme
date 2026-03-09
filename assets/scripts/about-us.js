(function($) {
  $(document).ready(function() {
      var sliderItems = 3;
      var sliderAboutUs = $('#slider-about-us-b8').lightSlider({
          gallery: false,
          item: sliderItems,
		  slideMove:1,
          loop: false,
          slideMargin: 30,
		  speed: 600,
          enableDrag: false,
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
				$('.about-us-b8-prev').prependTo('#bloque-8 .lSPager');
				$('.about-us-b8-next').appendTo('#bloque-8 .lSPager');
			},

          onBeforeSlide: function(el) {
            var currentSlide = el.getCurrentSlideCount();
            var totalSlides = el.getTotalSlideCount();

            console.log('<br>currentSlide: ' + currentSlide);
            console.log('<br>totalSlides: ' + totalSlides);

			if (currentSlide === 1) {
				$(".about-us-b8-prev").addClass('disable');
                $(".about-us-b8-next").removeClass('disable');
			} else if ((currentSlide + sliderItems) > totalSlides) {
				$(".about-us-b8-next").addClass('disable');
                $(".about-us-b8-prev").removeClass('disable');
			}else{
				$(".about-us-b8-prev").removeClass('disable');
				$(".about-us-b8-next").removeClass('disable');
			}
        }
      });
      $(".about-us-b8-next").on("click", function() {
          sliderAboutUs.goToNextSlide();
      });
      $(".about-us-b8-prev").on("click", function() {
          sliderAboutUs.goToPrevSlide();
      });
  });

  $( ".open-bloques_about_us_b9" ).on( "click", function() {
	$( ".col-bloques_about_us_b9" ).show();
	$( ".col-bloques_about_us_b9_2" ).hide();
	$( ".open-bloques_about_us_b9" ).removeClass("c-neutral-30").addClass("c-txt-dark");
	$( ".open-bloques_about_us_b9_2" ).addClass("c-neutral-30").removeClass("c-txt-dark");
  });

  $( ".open-bloques_about_us_b9_2" ).on( "click", function() {
	$( ".col-bloques_about_us_b9_2" ).show();
	$( ".col-bloques_about_us_b9" ).hide();
	$( ".open-bloques_about_us_b9_2" ).removeClass("c-neutral-30").addClass("c-txt-dark");
	$( ".open-bloques_about_us_b9" ).addClass("c-neutral-30").removeClass("c-txt-dark");
  });

})(jQuery);