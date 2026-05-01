/**
 * navigation.js — Accessible keyboard and touch navigation
 *
 * Handles:
 *  - Mobile menu toggle (hamburger)
 *  - Dropdown sub-menus via hover, focus, and touch
 *  - Keyboard navigation (Esc to close, Tab cycling)
 *
 * No dependencies. Deferred via wp_enqueue_script strategy.
 *
 * @package BertexStarter
 * @since   1.0.0
 */

( function () {
	'use strict';

	// -----------------------------------------------------------------------
	// Helper
	// -----------------------------------------------------------------------

	/**
	 * Remove the 'focus' class from all menu items that are siblings of `el`.
	 *
	 * @param {Element} el
	 */
	function closeSiblingDropdowns( el ) {
		const parent = el.parentElement;
		if ( ! parent ) return;

		Array.from( parent.children ).forEach( function ( sibling ) {
			if ( sibling !== el ) {
				sibling.classList.remove( 'focus' );
			}
		} );
	}

	// -----------------------------------------------------------------------
	// Primary navigation
	// -----------------------------------------------------------------------

	const siteNavigation = document.getElementById( 'site-navigation' );
	if ( ! siteNavigation ) return;

	const button = siteNavigation.querySelector( '.menu-toggle' );
	const menu   = siteNavigation.querySelector( '.nav-menu' );

	if ( ! menu ) {
		if ( button ) button.style.display = 'none';
		return;
	}

	// -----------------------------------------------------------------------
	// Remove 'no-js' body class — JS is available
	// -----------------------------------------------------------------------
	document.body.classList.remove( 'no-js' );

	// -----------------------------------------------------------------------
	// Mobile menu toggle
	// -----------------------------------------------------------------------

	if ( button ) {
		button.addEventListener( 'click', function () {
			const expanded = siteNavigation.classList.toggle( 'toggled' );
			button.setAttribute( 'aria-expanded', String( expanded ) );
		} );

		// Close menu on outside click / tap.
		document.addEventListener( 'click', function ( event ) {
			if ( ! siteNavigation.contains( /** @type {Node} */ ( event.target ) ) ) {
				siteNavigation.classList.remove( 'toggled' );
				button.setAttribute( 'aria-expanded', 'false' );
			}
		} );

		// Close on Escape key.
		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && siteNavigation.classList.contains( 'toggled' ) ) {
				siteNavigation.classList.remove( 'toggled' );
				button.setAttribute( 'aria-expanded', 'false' );
				button.focus();
			}
		} );
	}

	// -----------------------------------------------------------------------
	// Mark parent links with aria-haspopup
	// -----------------------------------------------------------------------

	const parentItems = menu.querySelectorAll( '.menu-item-has-children, .page_item_has_children' );

	parentItems.forEach( function ( item ) {
		const link = item.querySelector( 'a' );
		if ( link ) link.setAttribute( 'aria-haspopup', 'true' );
	} );

	// -----------------------------------------------------------------------
	// Focus-based dropdowns (keyboard users)
	// -----------------------------------------------------------------------

	const allLinks = menu.querySelectorAll( 'a' );

	allLinks.forEach( function ( link ) {
		link.addEventListener( 'focus', handleFocus );
		link.addEventListener( 'blur',  handleBlur );
	} );

	function handleFocus() {
		let el = /** @type {Element} */ ( this );
		while ( el && ! el.classList.contains( 'nav-menu' ) ) {
			if ( el.tagName === 'LI' ) {
				closeSiblingDropdowns( el );
				el.classList.add( 'focus' );
			}
			el = el.parentElement;
		}
	}

	function handleBlur() {
		let el = /** @type {Element} */ ( this );
		while ( el && ! el.classList.contains( 'nav-menu' ) ) {
			if ( el.tagName === 'LI' ) {
				el.classList.remove( 'focus' );
			}
			el = el.parentElement;
		}
	}

	// -----------------------------------------------------------------------
	// Touch: tap parent link once to open submenu, twice to follow link
	// -----------------------------------------------------------------------

	if ( 'ontouchstart' in window ) {
		parentItems.forEach( function ( item ) {
			const link = item.querySelector( ':scope > a' );
			if ( ! link ) return;

			link.addEventListener( 'touchstart', function ( event ) {
				if ( ! item.classList.contains( 'focus' ) ) {
					event.preventDefault();
					closeSiblingDropdowns( item );
					item.classList.add( 'focus' );
				}
				// Second tap follows the link naturally.
			}, { passive: false } );
		} );
	}

	// -----------------------------------------------------------------------
	// Escape key closes open dropdown
	// -----------------------------------------------------------------------

	menu.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' ) {
			const openItem = menu.querySelector( 'li.focus' );
			if ( openItem ) {
				openItem.classList.remove( 'focus' );
				const link = openItem.querySelector( 'a' );
				if ( link ) link.focus();
			}
		}
	} );

} )();
