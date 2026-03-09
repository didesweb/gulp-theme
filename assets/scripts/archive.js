(function($) {
	
	const scrollContainer = document.getElementById('scrollable');
	const scrollAmount = 200; // píxeles por clic

	document.querySelector('.scroll-btn.left').addEventListener('click', () => {
	scrollContainer.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
	});

	document.querySelector('.scroll-btn.right').addEventListener('click', () => {
	scrollContainer.scrollBy({ left: scrollAmount, behavior: 'smooth' });
	});

	document.addEventListener('DOMContentLoaded', () => {
		const scrollContainer = document.getElementById('scrollable');
		const btnLeft = document.querySelector('.scroll-btn.left');
		const btnRight = document.querySelector('.scroll-btn.right');

		if (scrollContainer.scrollWidth > scrollContainer.clientWidth) {
			// Hay scroll horizontal, mostrar botones
			btnLeft.style.display = 'block';
			btnRight.style.display = 'block';
			scrollContainer.classList.add('px-45');
		} else {
			// No hay scroll, ocultar botones
			btnLeft.style.display = 'none';
			btnRight.style.display = 'none';
			scrollContainer.classList.remove('px-45');
		}
	});


})(jQuery);