(function($) {
	

    var anchoPagina = $("body").outerWidth(true);
    var anchoVisible = window.innerWidth; // ancho del viewport sin scrollbar
    var anchoBody = $("body")[0].scrollWidth; // ancho real del contenido
    var anchoReal = Math.abs(anchoBody - anchoVisible) + anchoPagina;
    /*console.log("anchoReal: " + anchoReal);*/

/*
	document.addEventListener("DOMContentLoaded", function () { 
		document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
			anchor.addEventListener('click', function(e) {
				e.preventDefault();
				var target = document.querySelector(this.hash);
				if (target) {
					var targetPosition = target.offsetTop - 200;
					window.scrollTo({
						top: targetPosition,
						behavior: 'smooth'
					});
					setTimeout(function() {
						window.location.hash = anchor.hash;
					}, 100);
				}else{
					setTimeout(function() {
						window.location = window.location.protocol + "//" + window.location.host + "/" + anchor.hash;
					}, 100);
				}
			});
		});
	});
*/	

/*
document.addEventListener("DOMContentLoaded", function () {
  var OFFSET = 200; // ajusta a la altura de tu header

  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      var hash = anchor.getAttribute('href');
      // si es solo "#" o vacío, no hacemos nada especial
      if (!hash || hash === '#') return;

      var target = document.querySelector(hash);
      if (!target) return; // o maneja navegación a otra página si aplica

      e.preventDefault();

      var targetY = Math.max(
        0,
        window.pageYOffset + target.getBoundingClientRect().top - OFFSET
      );

      window.scrollTo({
        top: targetY,
        behavior: 'smooth'
      });

      // Actualiza la URL sin provocar otro scroll
      history.replaceState(null, '', hash);
    });
  });
});
*/



	document.addEventListener("DOMContentLoaded", function () { 
		document.querySelector('.open-menu-box').addEventListener('click', function () {
			document.querySelector('.open-menu-box').classList.toggle('change');
			$('.navbar-box').slideToggle(300, "swing");
		});
	});

	// if(anchoReal < 992) {
	// 	$('.open-productos-wrapper>a').on('click', function (event) {
	// 		event.preventDefault();
	// 		$(this).toggleClass("rotate-angle");
	// 		$(this).parent().find(">.sub-menu").slideToggle(300, "swing").toggleClass('open');
	// 	});
	// 	$('.navbar>.menu-item-has-children>.sub-menu>.menu-item-has-children>a').on('click', function (event) {
	// 		event.preventDefault();
	// 		$(this).toggleClass("rotate-angle");
	// 		$(this).parent().find(">.sub-menu").slideToggle(300, "swing").toggleClass('open');
	// 	});
	// }

	// if(anchoReal > 1199) {
	// 	$('.type-mega-menu').on('mouseenter', function (event) {
	// 		$(".type-mega-menu>.sub-menu>li>.sub-menu").hide();
	// 		$(".type-mega-menu>.sub-menu>li>a").removeClass('active');
	// 		$(".type-mega-menu>.sub-menu>li:first-child>a").addClass('active');
	// 		$(".type-mega-menu>.sub-menu>li:first-child>.sub-menu").show();
	// 	});
	// 	$('.type-mega-menu>.sub-menu>li>a').on('mouseenter', function (event) {
	// 		$(".type-mega-menu>.sub-menu>li>.sub-menu").hide();
	// 		$(".type-mega-menu>.sub-menu>li>a").removeClass('active');
	// 		$(this).parent().find(".sub-menu").show();
	// 		$(this).addClass('active');
	// 	});
	// }


	// $('.menu-item-has-children>a').on('click', function (event) {
	// 	var submenu = $(this).parent().find('>.sub-menu');
	// 	if (submenu.length) {
	// 		if ($(window).width() > 1200 && $(this).closest('.sub-menu').length) {
	// 			return;
	// 		}
	// 		event.preventDefault();
	// 		submenu.toggle();
	// 	}
	// });
	
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll("select").forEach(function (select) {
    const container = select.closest("div, span"); // busca el contenedor más cercano
    if (container) {
      let isOpen = false;
      select.addEventListener("click", function (event) {
        isOpen = !isOpen;
        container.classList.toggle("select-open", isOpen);
        container.classList.add("used");
        event.stopPropagation();
      });
      document.addEventListener("click", function () {
        isOpen = false;
        container.classList.remove("select-open");
      });
    }
  });
});

$(".linked-content-within").on("click", function(e) {
	if (!$(e.target).is('a')) {
		const href = $(this).find('a.permalink').attr('href');
		if (href) {
			window.location = href;
		}
	}
});

document.addEventListener("DOMContentLoaded", function () {
	$('[data-target]').click(function() {
		var target = $(this).data('target');
		$(target).slideToggle();
	});
});

document.addEventListener("DOMContentLoaded", function () {
	$('.rotate-click').click(function() {
		$(this).toggleClass('rotate-180');
	});
});

// document.addEventListener("DOMContentLoaded", function () {
// 	$('.dropdown-toggle').click(function() {
// 		$(this).parent().find('.dropdown-menu').slideToggle();
// 		$(this).find('i').toggleClass('rotate-angle');
// 	});
// });




    // $('.dropdown-trigger').on('click', function () {
    //     const $dropdown = $(this).closest('.dropdown');
    //     $('.dropdown').not($dropdown).removeClass('open');
    //     $dropdown.toggleClass('open');
    // });

	$(".dropdown-trigger").click(function(){
	    if($(this).parent().find('.dropdown-content').is(":visible")){
	      $(this).parent().find('.dropdown-content').slideUp();
          $(this).find('i').removeClass('rotate-angle');
	    }else{
	      $(this).parent().find('.dropdown-content').slideDown();
          $(this).find('i').addClass('rotate-angle');
	    }
	});




// Detectar si el dispositivo es táctil
const isTouch = ('ontouchstart' in window) || navigator.maxTouchPoints > 0;

// Mostrar imagen al pasar el ratón (desktop) o tocar (mobile)
$('.productos a[data-open]').on(isTouch ? 'click' : 'mouseenter', function(e){
    if (isTouch) e.preventDefault(); // Evita que navegue si es un enlace

    const key = $(this).data('open');
    if(key) {
        $('.menu-img-item').hide();
        $('.menu-img-item.' + key ).show();
    }
});

// Mega menus
var megaMenus = {
    ".open-productos-wrapper a": ".productos-wrapper",
    ".open-espacios-wrapper a": ".espacios-wrapper",
    ".open-profesionales-wrapper a": ".profesionales-wrapper"
};

var hideTimeout;

$.each(megaMenus, function(triggerSelector, wrapperSelector){
    var $trigger = $(triggerSelector);
    var $wrapper = $(wrapperSelector);

    // Evento según dispositivo
    var openEvent = isTouch ? 'click' : 'mouseenter';
    var closeEvent = isTouch ? 'click' : 'mouseleave';

    // Abrir menú
    $trigger.on(openEvent, function(e) {
        if (isTouch) e.preventDefault();

        clearTimeout(hideTimeout);

        $.each(megaMenus, function(_, w){
            $(w).stop(true, true).fadeOut('fast');
        });

        $wrapper.stop(true, true).fadeIn('fast');
    });

    // Mantener abierto en desktop
    if (!isTouch) {
        $wrapper.on('mouseenter', function() {
            clearTimeout(hideTimeout);
        });
    }

    // Cerrar menú
    $trigger.on(closeEvent, function() {
        if (isTouch) return; // En mobile no cerramos al hacer click fuera

        hideTimeout = setTimeout(function(){
            if (!$trigger.is(':hover') && !$wrapper.is(':hover')) {
                $wrapper.stop(true, true).fadeOut('fast');
            }
        }, 100);
    });

    $wrapper.on(closeEvent, function() {
        if (isTouch) return;

        hideTimeout = setTimeout(function(){
            if (!$trigger.is(':hover') && !$wrapper.is(':hover')) {
                $wrapper.stop(true, true).fadeOut('fast');
            }
        }, 100);
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const wrappers = document.querySelectorAll(
        ".productos-wrapper, .espacios-wrapper, .profesionales-wrapper"
    );

    wrappers.forEach(wrapper => {
        // Crear botón <i>
        const btn = document.createElement("span");
        btn.classList.add("icon", "icon-angle-left", "cerrar-menu");

        // Insertarlo al inicio del contenedor
        wrapper.prepend(btn);

        // Acción de cerrar
        btn.addEventListener("click", () => {
            wrapper.style.display = "none"; // ocultar sin clases
        });
    });
});


	// $('.productos a[data-open]').on('mouseenter', function(){
	// 	const key = $(this).data('open'); // "image-menu-1"
	// 	if(key) {
	// 		$('.menu-img-item').hide();
	// 		$('.menu-img-item.' + key ).show();
	// 	}
	// });
	// var megaMenus = {
	// 	".open-productos-wrapper a": ".productos-wrapper",
	// 	".open-espacios-wrapper a": ".espacios-wrapper",
	// 	".open-profesionales-wrapper a": ".profesionales-wrapper"
	// };
    // var hideTimeout;
    // $.each(megaMenus, function(triggerSelector, wrapperSelector){
    //     var $trigger = $(triggerSelector);
    //     var $wrapper = $(wrapperSelector);
    //     $trigger.on('mouseenter', function() {
    //         clearTimeout(hideTimeout);
    //         $.each(megaMenus, function(_, w){
    //             $(w).stop(true, true).fadeOut('fast');
    //         });
    //         $wrapper.stop(true, true).fadeIn('fast');
    //     });
    //     $wrapper.on('mouseenter', function() {
    //         clearTimeout(hideTimeout);
    //     });
    //     $trigger.on('mouseleave', function() {
    //         hideTimeout = setTimeout(function(){
    //             if (!$trigger.is(':hover') && !$wrapper.is(':hover')) {
    //                 $wrapper.stop(true, true).fadeOut('fast');
    //             }
    //         }, 100);
    //     });
    //     $wrapper.on('mouseleave', function() {
    //         hideTimeout = setTimeout(function(){
    //             if (!$trigger.is(':hover') && !$wrapper.is(':hover')) {
    //                 $wrapper.stop(true, true).fadeOut('fast');
    //             }
    //         }, 100);
    //     });
    // });


//   document.addEventListener('change', (e) => {
//     if (e.target.matches('div > select')) {
//       e.target.blur();
//     }
//   });

//   function reveal() {
//     var reveals = document.querySelectorAll(".reveal");
//     for (var i = 0; i < reveals.length; i++) {
//       var windowHeight = window.innerHeight;
//       var elementTop = reveals[i].getBoundingClientRect().top; 
//       var elementVisible = -50;
//       if (elementTop < windowHeight - elementVisible) {
//         reveals[i].classList.add("active");
//       }
//     }
//   }
//   window.addEventListener("scroll", reveal);
//   reveal();

})(jQuery);