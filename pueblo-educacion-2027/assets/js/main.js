/**
 * Interacciones del tema: menú, búsqueda y cabecera.
 */
(function () {
	'use strict';

	var header = document.querySelector('.site-header');
	if (!header) {
		return;
	}

	var menuButton = header.querySelector('.menu-button');
	var nav = header.querySelector('.main-nav');
	var searchToggle = header.querySelector('.search-toggle');
	var searchPanel = header.querySelector('#site-search-panel');
	var searchClose = header.querySelector('.search-close');
	var mobile = window.matchMedia('(max-width: 1000px)');
	var lastFocus = null;
	var menuScroll = 0;

	function isMobile() {
		return mobile.matches;
	}

	function scrollToInstant(top) {
		var root = document.documentElement;
		var previous = root.style.scrollBehavior;
		root.style.scrollBehavior = 'auto';
		window.scrollTo({ top: top, left: 0, behavior: 'instant' });
		root.style.scrollBehavior = previous;
	}

	function menuIsOpen() {
		return header.classList.contains('menu-open');
	}

	function focusable() {
		if (!nav) {
			return [];
		}
		return Array.prototype.slice.call(
			nav.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')
		);
	}

	function setMenu(open) {
		if (!menuButton || !nav) {
			return;
		}

		if (open && isMobile()) {
			menuScroll = window.scrollY;
			scrollToInstant(0);
		}

		header.classList.toggle('menu-open', open);
		document.documentElement.classList.toggle('menu-open', open);
		menuButton.setAttribute('aria-expanded', open ? 'true' : 'false');
		menuButton.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');

		if (open) {
			lastFocus = document.activeElement;
			document.addEventListener('keydown', onKeydown);
			window.setTimeout(function () {
				var items = focusable();
				if (items.length) {
					items[0].focus();
				}
			}, 40);
		} else {
			document.removeEventListener('keydown', onKeydown);
			if (lastFocus && typeof lastFocus.focus === 'function') {
				lastFocus.focus({ preventScroll: true });
			}
			if (isMobile() && menuScroll) {
				scrollToInstant(menuScroll);
				menuScroll = 0;
			}
		}
	}

	function onKeydown(event) {
		if (event.key === 'Escape') {
			event.preventDefault();
			setMenu(false);
			return;
		}

		if (event.key !== 'Tab' || !isMobile()) {
			return;
		}

		var items = focusable();
		if (!items.length) {
			return;
		}

		var first = items[0];
		var last = items[items.length - 1];

		if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	}

	if (menuButton) {
		menuButton.addEventListener('click', function () {
			setMenu(!menuIsOpen());
		});
	}

	if (nav) {
		nav.addEventListener('click', function (event) {
			if (event.target.closest('a') && isMobile()) {
				setMenu(false);
			}
		});
	}

	function openSearch() {
		if (!searchPanel || !searchToggle) {
			return;
		}
		searchPanel.hidden = false;
		header.classList.add('search-open');
		searchToggle.setAttribute('aria-expanded', 'true');
		var input = searchPanel.querySelector('input[type="search"]');
		if (input) {
			window.setTimeout(function () {
				input.focus();
			}, 30);
		}
	}

	function closeSearch() {
		if (!searchPanel || !searchToggle) {
			return;
		}
		searchPanel.hidden = true;
		header.classList.remove('search-open');
		searchToggle.setAttribute('aria-expanded', 'false');
	}

	if (searchToggle) {
		searchToggle.addEventListener('click', function () {
			if (searchPanel && !searchPanel.hidden) {
				closeSearch();
			} else {
				openSearch();
			}
		});
	}

	if (searchClose) {
		searchClose.addEventListener('click', closeSearch);
	}

	document.addEventListener('click', function (event) {
		if (!header.contains(event.target)) {
			if (searchPanel && !searchPanel.hidden) {
				closeSearch();
			}
			if (menuIsOpen()) {
				setMenu(false);
			}
		}
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && searchPanel && !searchPanel.hidden) {
			closeSearch();
			if (searchToggle) {
				searchToggle.focus();
			}
		}
	});

	function onResize() {
		if (!isMobile() && menuIsOpen()) {
			setMenu(false);
		}
	}

	if (mobile.addEventListener) {
		mobile.addEventListener('change', onResize);
	} else if (mobile.addListener) {
		mobile.addListener(onResize);
	}

	function onScroll() {
		header.classList.toggle('is-scrolled', window.scrollY > 12);
	}

	onScroll();
	window.addEventListener('scroll', onScroll, { passive: true });
})();
