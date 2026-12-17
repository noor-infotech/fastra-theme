// Fastra mobile navigation toggle.
(function () {
	'use strict';
	var nav = document.getElementById('site-navigation');
	if (!nav) {
		return;
	}
	var button = nav.querySelector('.menu-toggle');
	var menu = nav.querySelector('#primary-menu');
	if (!button || !menu) {
		button.style.display = 'none';
		return;
	}
	button.addEventListener('click', function () {
		var expanded = button.getAttribute('aria-expanded') === 'true';
		button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
		nav.classList.toggle('toggled', !expanded);
	});
	document.addEventListener('click', function (event) {
		if (!nav.contains(event.target) && nav.classList.contains('toggled')) {
			nav.classList.remove('toggled');
			button.setAttribute('aria-expanded', 'false');
		}
	});
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && nav.classList.contains('toggled')) {
			nav.classList.remove('toggled');
			button.setAttribute('aria-expanded', 'false');
			button.focus();
		}
	});
})();
