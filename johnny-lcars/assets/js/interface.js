(function () {
	var button = document.querySelector('.menu-toggle');
	var nav = document.querySelector('.main-navigation');

	if (!button || !nav) {
		return;
	}

	button.addEventListener('click', function () {
		var isOpen = button.getAttribute('aria-expanded') === 'true';
		button.setAttribute('aria-expanded', String(!isOpen));
		nav.classList.toggle('is-open', !isOpen);
	});
}());
