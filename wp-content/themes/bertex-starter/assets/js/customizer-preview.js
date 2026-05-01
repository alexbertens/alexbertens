/**
 * customizer-preview.js — Live-preview bindings for the Customizer
 *
 * Listens to postMessage events from the Customizer panel and applies
 * CSS changes instantly without a full page refresh. Brand colors and
 * typography are previewed via the Design System admin (Appearance →
 * Design System), not here.
 *
 * @package BertexStarter
 * @since   1.0.0
 */

( function () {
	'use strict';

	// XL breakpoint
	wp.customize( 'btx_breakpoint_xl', function ( value ) {
		value.bind( function ( newval ) {
			document.documentElement.style.setProperty( '--container-xl', newval + 'px' );
		} );
	} );

	// Sticky header toggle
	wp.customize( 'btx_sticky_header', function ( value ) {
		value.bind( function ( newval ) {
			const header = document.getElementById( 'masthead' );
			if ( header ) {
				header.style.position = newval ? 'sticky' : 'static';
			}
		} );
	} );

	// Footer copyright (text node update)
	wp.customize( 'btx_footer_copyright', function ( value ) {
		value.bind( function ( newval ) {
			const copyright = document.querySelector( '.site-info .copyright' );
			if ( copyright ) {
				copyright.innerHTML = newval;
			}
		} );
	} );

} )();
