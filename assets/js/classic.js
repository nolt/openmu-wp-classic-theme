/*
 * OpenMU Classic - small enhancements; the page works fully without this script.
 *
 * - Notice line (blocks/notice): shows the latest-news messages one at a time, every 6 s,
 *   paused while the pointer or keyboard focus is on it. Without the script all are listed.
 * - Server orbs (blocks/orbs): fill from empty to their level once they scroll into view,
 *   like the HUD spheres refilling.
 * Respects "reduce motion": no rotation timer, orbs show their level at once.
 */
( function () {
	'use strict';

	// Marks the page as scripted so the CSS can switch the notice to one-at-a-time.
	document.documentElement.classList.add( 'cls-js' );

	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function initNotices() {
		document.querySelectorAll( '.cls-notice' ).forEach( function ( box ) {
			var items = box.querySelectorAll( '.cls-notice__item' );
			if ( items.length < 2 || reduce ) {
				return;
			}
			var index = 0;
			var paused = false;
			box.addEventListener( 'mouseenter', function () { paused = true; } );
			box.addEventListener( 'mouseleave', function () { paused = false; } );
			box.addEventListener( 'focusin', function () { paused = true; } );
			box.addEventListener( 'focusout', function () { paused = false; } );
			window.setInterval( function () {
				if ( paused || document.hidden ) {
					return;
				}
				items[ index ].classList.remove( 'is-current' );
				index = ( index + 1 ) % items.length;
				items[ index ].classList.add( 'is-current' );
			}, 6000 );
		} );
	}

	function initOrbs() {
		var orbs = document.querySelectorAll( '.cls-orbs' );
		if ( ! orbs.length ) {
			return;
		}
		if ( reduce || ! ( 'IntersectionObserver' in window ) ) {
			orbs.forEach( function ( o ) { o.classList.add( 'is-filled' ); } );
			return;
		}
		var seen = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-filled' );
					seen.unobserve( entry.target );
				}
			} );
		}, { threshold: 0.4 } );
		orbs.forEach( function ( o ) { seen.observe( o ); } );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', function () { initNotices(); initOrbs(); } );
	} else {
		initNotices();
		initOrbs();
	}
}() );
