/**
 * Editorial Timeline - Scroll Animations
 * IntersectionObserver-based animations for the timeline on la-editorial page
 */
( function() {
	'use strict';

	// Configuración
	const CONFIG = {
		rootMargin: '0px 0px -15% 0px',
		threshold: 0.1,
		staggerDelay: 120, // ms entre items
		progressUpdateThrottle: 50 // ms
	};

	// Estado
	let observer = null;
	let progressObserver = null;
	let highlightsObserver = null;
	let items = [];
	let line = null;
	let progressBar = null;
	let markers = [];
	let highlights = null;
	let lastScrollY = 0;
	let ticking = false;

	// Utilidad: throttle
	function throttle( fn, limit ) {
		let inThrottle = false;
		return function() {
			const args = arguments;
			const context = this;
			if ( ! inThrottle ) {
				fn.apply( context, args );
				inThrottle = true;
				setTimeout( () => inThrottle = false, limit );
			}
		};
	}

	// Calcular progreso de la línea basado en scroll
	function updateLineProgress() {
		if ( ! line || ! progressBar ) return;

		const rect = line.getBoundingClientRect();
		const viewportHeight = window.innerHeight || document.documentElement.clientHeight;

		// Línea entra en viewport
		const start = rect.top - viewportHeight * 0.3;
		const end = rect.bottom - viewportHeight * 0.3;
		const total = end - start;

		let progress = 0;
		if ( window.scrollY > start ) {
			progress = Math.min( 1, ( window.scrollY - start ) / total );
		}

		// Suavizar con requestAnimationFrame
		progressBar.style.transform = `scaleY(${ progress })`;

		// Actualizar marcadores activos
		updateActiveMarker( progress );
	}

	function updateActiveMarker( progress ) {
		if ( ! markers.length ) return;

		const activeIndex = Math.floor( progress * ( markers.length - 0.001 ) );
		markers.forEach( ( marker, index ) => {
			if ( index <= activeIndex ) {
				marker.classList.add( 'is-active' );
			} else {
				marker.classList.remove( 'is-active' );
			}
		} );
	}

	// Observer para items del timeline
	function createItemObserver() {
		observer = new IntersectionObserver( ( entries ) => {
			entries.forEach( ( entry, index ) => {
				if ( entry.isIntersecting ) {
					const item = entry.target;
					const itemIndex = parseInt( item.dataset.index, 10 );

					// Stagger animation
					setTimeout( () => {
						item.classList.add( 'is-visible' );
					}, itemIndex * CONFIG.staggerDelay );

					observer.unobserve( item );
				}
			} );
		}, {
			rootMargin: CONFIG.rootMargin,
			threshold: CONFIG.threshold
		} );

		items.forEach( item => observer.observe( item ) );
	}

	// Observer para la línea de progreso
	function createProgressObserver() {
		progressObserver = new IntersectionObserver( ( entries ) => {
			entries.forEach( entry => {
				if ( entry.isIntersecting ) {
					line.classList.add( 'is-visible' );
					// Empezar a escuchar scroll para progreso
					window.addEventListener( 'scroll', onScrollThrottled, { passive: true } );
					// Trigger inicial
					updateLineProgress();
					progressObserver.unobserve( line );
				}
			} );
		}, {
			rootMargin: '0px 0px -50% 0px',
			threshold: 0
		} );

		progressObserver.observe( line );
	}

	// Observer para highlights grid
	function createHighlightsObserver() {
		highlightsObserver = new IntersectionObserver( ( entries ) => {
			entries.forEach( entry => {
				if ( entry.isIntersecting ) {
					highlights.classList.add( 'is-visible' );
					highlightsObserver.unobserve( highlights );
				}
			} );
		}, {
			rootMargin: '0px 0px -10% 0px',
			threshold: 0.1
		} );

		if ( highlights ) {
			highlightsObserver.observe( highlights );
		}
	}

	// Scroll handler throttled
	const onScrollThrottled = throttle( () => {
		if ( ! ticking ) {
			requestAnimationFrame( () => {
				updateLineProgress();
				ticking = false;
			} );
			ticking = true;
		}
	}, CONFIG.progressUpdateThrottle );

	// Inicialización
	function init() {
		// Elementos
		items = document.querySelectorAll( '.editorial-timeline-item:not(.is-grouped)' );
		line = document.querySelector( '.editorial-timeline-line' );
		progressBar = document.querySelector( '.editorial-timeline-progress' );
		markers = Array.from( document.querySelectorAll( '.editorial-timeline-marker' ) );
		highlights = document.querySelector( '.editorial-highlights' );

		if ( ! items.length && ! line ) {
			return; // No está en la página
		}

		// Ordenar marcadores por posición vertical (data-year)
		markers.sort( ( a, b ) => {
			const yearA = parseInt( a.dataset.year, 10 ) || 0;
			const yearB = parseInt( b.dataset.year, 10 ) || 0;
			return yearA - yearB;
		} );

		// Iniciar observers
		if ( items.length ) {
			createItemObserver();
		}
		if ( line && progressBar ) {
			createProgressObserver();
		}
		if ( highlights ) {
			createHighlightsObserver();
		}

		// Cleanup en unload
		window.addEventListener( 'beforeunload', destroy );
	}

	function destroy() {
		if ( observer ) observer.disconnect();
		if ( progressObserver ) progressObserver.disconnect();
		if ( highlightsObserver ) highlightsObserver.disconnect();
		window.removeEventListener( 'scroll', onScrollThrottled );
	}

	// Auto-inicializar cuando el DOM esté listo
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}

	// Exponer para testing
	window.EditorialTimeline = {
		init,
		destroy,
		updateLineProgress
	};
} )();
