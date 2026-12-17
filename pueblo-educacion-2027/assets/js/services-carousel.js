/* global window, document */
/**
 * Services Carousel
 * Touch/swipe enabled, keyboard accessible, RTL aware.
 * Settings loaded from data attributes on the carousel element (populated via Customizer).
 */
(function () {
	'use strict';

	var carousel = document.querySelector('[data-services-carousel]');
	if (!carousel) {
		return;
	}

	var track = carousel.querySelector('[data-services-track]');
	var slides = Array.prototype.slice.call(carousel.querySelectorAll('[data-services-slide]'));
	var prevBtn = carousel.querySelector('[data-services-prev]');
	var nextBtn = carousel.querySelector('[data-services-next]');
	var dotsContainer = carousel.querySelector('[data-services-dots]');

	if (!track || !slides.length) {
		return;
	}

	// Read settings from data attributes (set by PHP from Customizer)
	var autoplay = carousel.dataset.servicesAutoplay === 'true';
	var autoplayInterval = parseInt(carousel.dataset.servicesAutoplayInterval, 10) || 5000;
	var showArrows = carousel.dataset.servicesShowArrows !== 'false';
	var showDots = carousel.dataset.servicesShowDots !== 'false';

	var slideWidth = 0;
	var slideGap = 0;
	var slidesPerView = 1;
	var currentIndex = 0;
	var maxIndex = 0;
	var isDragging = false;
	var startX = 0;
	var startTranslate = 0;
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var autoAdvanceTimer = null;

	// Create dots
	if (dotsContainer) {
		dotsContainer.innerHTML = '';
	}

	function calculateDimensions() {
		var containerWidth = carousel.offsetWidth;
		var firstSlide = slides[0];
		var style = window.getComputedStyle(firstSlide);
		var marginRight = parseFloat(style.marginRight) || 0;
		slideGap = marginRight;

		// Determine slides per view based on container width
		if (containerWidth >= 1024) {
			slidesPerView = 3;
		} else if (containerWidth >= 640) {
			slidesPerView = 2;
		} else {
			slidesPerView = 1;
		}

		slideWidth = firstSlide.offsetWidth + slideGap;
		maxIndex = Math.max(0, slides.length - slidesPerView);
	}

	function updateDots() {
		if (!dotsContainer) {
			return;
		}
		var dots = dotsContainer.querySelectorAll('[data-services-dot]');
		dots.forEach(function (dot, i) {
			dot.classList.toggle('is-active', i === currentIndex);
			dot.setAttribute('aria-selected', i === currentIndex);
		});
	}

	function createDots() {
		if (!dotsContainer || !showDots) {
			if (dotsContainer) {
				dotsContainer.innerHTML = '';
			}
			return;
		}
		var totalDots = maxIndex + 1;
		dotsContainer.innerHTML = '';
		for (var i = 0; i < totalDots; i++) {
			var dot = document.createElement('button');
			dot.type = 'button';
			dot.setAttribute('data-services-dot', '');
			dot.setAttribute('role', 'tab');
			dot.setAttribute('aria-label', 'Ir a servicio ' + (i + 1));
			dot.setAttribute('aria-selected', i === 0);
			dot.addEventListener('click', function () {
				goToSlide(i);
			});
			dotsContainer.appendChild(dot);
		}
	}

	function goToSlide(index) {
		if (index < 0) {
			index = 0;
		}
		if (index > maxIndex) {
			index = maxIndex;
		}
		currentIndex = index;
		var translateX = -currentIndex * slideWidth;

		if (reduceMotion) {
			track.style.transform = 'translateX(' + translateX + 'px)';
		} else {
			track.style.transition = 'transform 0.4s cubic-bezier(0.2, 0.75, 0.25, 1)';
			track.style.transform = 'translateX(' + translateX + 'px)';
		}

		updateButtons();
		updateDots();
		updateAria();
	}

	function updateButtons() {
		if (prevBtn && showArrows) {
			prevBtn.disabled = currentIndex === 0;
			prevBtn.setAttribute('aria-disabled', currentIndex === 0);
		}
		if (nextBtn && showArrows) {
			nextBtn.disabled = currentIndex === maxIndex;
			nextBtn.setAttribute('aria-disabled', currentIndex === maxIndex);
		}
	}

	function updateAria() {
		slides.forEach(function (slide, i) {
			var isVisible = i >= currentIndex && i < currentIndex + slidesPerView;
			slide.setAttribute('aria-hidden', !isVisible);
			slide.setAttribute('tabindex', isVisible ? '0' : '-1');
		});
	}

	function nextSlide() {
		if (currentIndex < maxIndex) {
			goToSlide(currentIndex + 1);
		} else if (autoplay) {
			// Loop to first slide if autoplay is enabled
			goToSlide(0);
		}
	}

	function prevSlide() {
		if (currentIndex > 0) {
			goToSlide(currentIndex - 1);
		}
	}

	function startAutoAdvance() {
		if (!autoplay || slides.length <= slidesPerView) {
			return;
		}
		stopAutoAdvance();
		autoAdvanceTimer = setInterval(function () {
			nextSlide();
		}, autoplayInterval);
	}

	function stopAutoAdvance() {
		if (autoAdvanceTimer) {
			clearInterval(autoAdvanceTimer);
			autoAdvanceTimer = null;
		}
	}

	// Touch/swipe handling
	function onDragStart(e) {
		if (reduceMotion) {
			return;
		}
		isDragging = true;
		startX = e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
		startTranslate = -currentIndex * slideWidth;
		track.style.transition = 'none';
		stopAutoAdvance();
		document.addEventListener('mousemove', onDragMove);
		document.addEventListener('mouseup', onDragEnd);
		document.addEventListener('touchmove', onDragMove, { passive: true });
		document.addEventListener('touchend', onDragEnd);
	}

	function onDragMove(e) {
		if (!isDragging) {
			return;
		}
		var clientX = e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
		var diff = clientX - startX;
		var translateX = startTranslate + diff;

		// Resistance at boundaries
		if (currentIndex === 0 && diff > 0) {
			translateX = startTranslate + diff * 0.3;
		}
		if (currentIndex === maxIndex && diff < 0) {
			translateX = startTranslate + diff * 0.3;
		}

		track.style.transform = 'translateX(' + translateX + 'px)';
	}

	function onDragEnd(e) {
		if (!isDragging) {
			return;
		}
		isDragging = false;
		document.removeEventListener('mousemove', onDragMove);
		document.removeEventListener('mouseup', onDragEnd);
		document.removeEventListener('touchmove', onDragMove);
		document.removeEventListener('touchend', onDragEnd);

		var clientX = e.type.includes('mouse') ? e.clientX : (e.changedTouches ? e.changedTouches[0].clientX : startX);
		var diff = clientX - startX;
		var threshold = slideWidth * 0.25;

		if (Math.abs(diff) > threshold) {
			if (diff < 0) {
				nextSlide();
			} else {
				prevSlide();
			}
		} else {
			goToSlide(currentIndex);
		}
		startAutoAdvance();
	}

	// Keyboard navigation
	function onKeyDown(e) {
		if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
			e.preventDefault();
			if (e.key === 'ArrowLeft') {
				prevSlide();
			} else {
				nextSlide();
			}
		}
		if (e.key === 'Home') {
			e.preventDefault();
			goToSlide(0);
		}
		if (e.key === 'End') {
			e.preventDefault();
			goToSlide(maxIndex);
		}
	}

	// Resize handler
	var resizeTimeout;
	function onResize() {
		clearTimeout(resizeTimeout);
		resizeTimeout = setTimeout(function () {
			var oldSlidesPerView = slidesPerView;
			calculateDimensions();
			createDots();
			if (currentIndex > maxIndex) {
				currentIndex = maxIndex;
			}
			goToSlide(currentIndex);
		}, 150);
	}

	// Event listeners
	if (prevBtn) {
		prevBtn.addEventListener('click', prevSlide);
	}
	if (nextBtn) {
		nextBtn.addEventListener('click', nextSlide);
	}

	track.addEventListener('mousedown', onDragStart);
	track.addEventListener('touchstart', onDragStart, { passive: true });
	track.addEventListener('keydown', onKeyDown);
	window.addEventListener('resize', onResize);

	// Pause auto-advance on hover/focus
	carousel.addEventListener('mouseenter', stopAutoAdvance);
	carousel.addEventListener('focusin', stopAutoAdvance);
	carousel.addEventListener('mouseleave', startAutoAdvance);
	carousel.addEventListener('focusout', startAutoAdvance);

	// Initialize
	calculateDimensions();
	createDots();
	updateButtons();
	updateAria();
	startAutoAdvance();
})();