(function($) {

	$(".open-list").click(function(){
		console.log('1');
		$('#table-list-contenidos').slideToggle();
		$('.open-list').toggleClass('rotate-angle');
	});

    var anchoPagina = $("body").outerWidth(true);
    var anchoVisible = window.innerWidth;
    var anchoBody = $("body")[0].scrollWidth;
    var anchoReal = Math.abs(anchoBody - anchoVisible) + anchoPagina;
	const sidebar = document.getElementById('stickyBlock');
	const content = document.getElementById('scrollContent');
	
	let offset = 0;
	if (anchoReal >= 992) {
		offset = 125;
		if (anchoReal >= 1200) {
			offset = 150;
		}
		window.addEventListener('scroll', () => {
			const contentRect = content.getBoundingClientRect();
			const sidebarHeight = sidebar.offsetHeight;

			if (contentRect.top <= offset && contentRect.bottom > sidebarHeight + offset) {
				if (!originalWidth) {
				originalWidth = sidebar.offsetWidth + 'px';
				sidebar.style.width = originalWidth;
				}
				sidebar.style.position = 'fixed';
				sidebar.style.top = offset + 'px';
			} else if (contentRect.bottom <= sidebarHeight + offset) {
				sidebar.style.position = 'absolute';
				sidebar.style.top = (content.offsetHeight - sidebarHeight) + 'px';
			} else {
				sidebar.style.position = 'static';
				sidebar.style.width = '';
				originalWidth = null;
			}
		});
	}
	let originalWidth = null;

})(jQuery);