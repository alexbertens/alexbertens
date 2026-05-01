/**
 * main.js — Theme main script
 *
 * Lightweight vanilla JS utilities:
 *  - Smooth scroll to anchor links
 *  - Back-to-top button
 *  - Sticky header shadow on scroll
 *  - Lazy-load images fallback for older browsers
 *
 * btxData is localised by wp_localize_script in inc/enqueue.php.
 *
 * @package BertexStarter
 * @since   1.0.0
 */

( function () {
	'use strict';

	// -----------------------------------------------------------------------
	// DOM ready helper
	// -----------------------------------------------------------------------

	/**
	 * @param {function} fn
	 */
	function ready( fn ) {
		if ( document.readyState !== 'loading' ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	// -----------------------------------------------------------------------
	// Sticky header — add shadow class on scroll
	// -----------------------------------------------------------------------

	function initStickyHeader() {
		const header = document.getElementById( 'masthead' );
		if ( ! header ) return;

		const threshold = 10;

		function onScroll() {
			if ( window.scrollY > threshold ) {
				header.classList.add( 'is-scrolled' );
			} else {
				header.classList.remove( 'is-scrolled' );
			}
		}

		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll(); // Run once on load.
	}

	// -----------------------------------------------------------------------
	// Back-to-top button
	// -----------------------------------------------------------------------

	function initBackToTop() {
		const btn = document.querySelector( '.back-to-top' );
		if ( ! btn ) return;

		window.addEventListener( 'scroll', function () {
			if ( window.scrollY > 400 ) {
				btn.classList.add( 'is-visible' );
				btn.removeAttribute( 'hidden' );
			} else {
				btn.classList.remove( 'is-visible' );
				btn.setAttribute( 'hidden', '' );
			}
		}, { passive: true } );

		btn.addEventListener( 'click', function () {
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		} );
	}

	// -----------------------------------------------------------------------
	// Smooth scroll for in-page anchor links
	// -----------------------------------------------------------------------

	function initSmoothScroll() {
		// Only needed when prefers-reduced-motion is not set; CSS handles
		// scroll-behavior otherwise. Add JS fallback for Safari < 15.4.
		if ( 'scrollBehavior' in document.documentElement.style ) return;

		document.querySelectorAll( 'a[href^="#"]' ).forEach( function ( anchor ) {
			anchor.addEventListener( 'click', function ( event ) {
				const id     = this.getAttribute( 'href' ).slice( 1 );
				const target = id ? document.getElementById( id ) : null;

				if ( target ) {
					event.preventDefault();
					target.scrollIntoView( { behavior: 'smooth', block: 'start' } );
					// Keep focus accessible.
					if ( ! target.hasAttribute( 'tabindex' ) ) {
						target.setAttribute( 'tabindex', '-1' );
					}
					target.focus( { preventScroll: true } );
				}
			} );
		} );
	}

	// -----------------------------------------------------------------------
	// Native lazy-loading polyfill for browsers without support
	// -----------------------------------------------------------------------

	function initLazyImages() {
		if ( 'loading' in HTMLImageElement.prototype ) return; // Native support.

		const lazyImages = document.querySelectorAll( 'img[loading="lazy"]' );
		if ( ! lazyImages.length ) return;

		const observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					const img = /** @type {HTMLImageElement} */ ( entry.target );
					if ( img.dataset.src ) {
						img.src = img.dataset.src;
					}
					if ( img.dataset.srcset ) {
						img.srcset = img.dataset.srcset;
					}
					img.removeAttribute( 'loading' );
					observer.unobserve( img );
				}
			} );
		} );

		lazyImages.forEach( function ( img ) {
			observer.observe( img );
		} );
	}

	// -----------------------------------------------------------------------
	// External link detection — opens in new tab with security attributes
	// -----------------------------------------------------------------------

	function initExternalLinks() {
		const siteHost = window.location.hostname;

		document.querySelectorAll( 'a[href]' ).forEach( function ( link ) {
			try {
				const url = new URL( link.href );
				if ( url.hostname && url.hostname !== siteHost ) {
					link.setAttribute( 'target', '_blank' );
					link.setAttribute( 'rel', 'noopener noreferrer' );
				}
			} catch ( e ) {
				// Relative URLs — do nothing.
			}
		} );
	}

	// -----------------------------------------------------------------------
	// Init
	// -----------------------------------------------------------------------

	ready( function () {
		initStickyHeader();
		initBackToTop();
		initSmoothScroll();
		initLazyImages();
		initExternalLinks();
	} );

} )();
