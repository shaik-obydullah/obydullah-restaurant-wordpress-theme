/**
 * Obydullah Restaurant theme scripts.
 */
(function () {
	'use strict';

	// Mobile navigation toggle.
	var toggle = document.querySelector('.menu-toggle');
	var nav = document.getElementById('site-navigation');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var expanded = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', String(!expanded));
			nav.classList.toggle('toggled', !expanded);
		});
	}

	// Menu category tabs (front page / menu template).
	var tabs = document.querySelectorAll('.or-menu-tab[data-target]');
	var panels = document.querySelectorAll('.or-menu-panel[data-panel]');
	if (tabs.length && panels.length) {
		tabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				var target = tab.getAttribute('data-target');
				tabs.forEach(function (t) { t.classList.remove('is-active'); t.setAttribute('aria-selected', 'false'); });
				panels.forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-panel') === target); });
				tab.classList.add('is-active');
				tab.setAttribute('aria-selected', 'true');
			});
		});
	}

	// About page slider.
	var slider = document.querySelector('[data-or-slider]');
	if (slider) {
		var slides = slider.querySelectorAll('[data-or-slide]');
		var dots = slider.querySelectorAll('[data-or-slide-to]');
		var current = 0;

		function showSlide(index) {
			if (!slides.length) { return; }
			current = (index + slides.length) % slides.length;
			slides.forEach(function (slide, i) {
				slide.style.display = i === current ? 'flex' : 'none';
			});
			dots.forEach(function (dot, i) {
				dot.classList.toggle('is-active', i === current);
				dot.setAttribute('aria-selected', i === current ? 'true' : 'false');
			});
		}

		dots.forEach(function (dot) {
			dot.addEventListener('click', function () {
				showSlide(parseInt(dot.getAttribute('data-or-slide-to'), 10) || 0);
			});
		});

		if (slides.length > 1) {
			showSlide(0);
			setInterval(function () { showSlide(current + 1); }, 5000);
		} else if (slides.length === 1) {
			showSlide(0);
		}
	}

	// Reservation form (AJAX to plugin handler).
	var form = document.getElementById('or-booking-form');
	if (form) {
		form.addEventListener('submit', function (e) {
			e.preventDefault();

			var message = document.getElementById('or-booking-message');
			var submit = form.querySelector('[type="submit"]');
			var originalText = submit ? submit.textContent : '';

			function showMessage(text, type) {
				if (!message) { return; }
				message.className = 'or-form-message is-' + type;
				message.textContent = text;
			}

			if (typeof window.obydullahRestaurant === 'undefined') {
				showMessage('Booking is currently unavailable.', 'error');
				return;
			}

			var formData = new FormData(form);
			formData.append('action', 'obirc_booking');
			formData.append('nonce', window.obydullahRestaurant.nonce);

			if (submit) {
				submit.disabled = true;
				submit.textContent = window.obydullahRestaurant.i18n.sending;
			}
			showMessage('', '');

			fetch(window.obydullahRestaurant.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData
			})
				.then(function (response) { return response.json(); })
				.then(function (data) {
					if (data && data.success) {
						var msg = (data.data && data.data.message) ? data.data.message : 'Reservation submitted.';
						showMessage(msg, 'success');
						form.reset();
					} else {
						var err = 'Something went wrong. Please try again.';
						if (data && data.data) {
							if (data.data.errors && data.data.errors.length) {
								err = data.data.errors.join(' ');
							} else if (data.data.error) {
								err = data.data.error;
							}
						} else if (window.obydullahRestaurant.i18n && window.obydullahRestaurant.i18n.error) {
							err = window.obydullahRestaurant.i18n.error;
						}
						showMessage(err, 'error');
					}
				})
				.catch(function () {
					var fallback = (window.obydullahRestaurant.i18n && window.obydullahRestaurant.i18n.error) ? window.obydullahRestaurant.i18n.error : 'Something went wrong. Please try again.';
					showMessage(fallback, 'error');
				})
				.finally(function () {
					if (submit) {
						submit.disabled = false;
						submit.textContent = originalText;
					}
				});
		});
	}
})();
