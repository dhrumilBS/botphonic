/* Ecommerce landing page: example-call buttons and the order lookup. */
( function () {
	'use strict';

	var page = document.getElementById( 'bpe-page' );
	if ( ! page ) {
		return;
	}

	function press( buttons, chosen ) {
		buttons.forEach( function ( button ) {
			button.setAttribute( 'aria-pressed', button === chosen ? 'true' : 'false' );
		} );
	}

	// Hero: show the example call for the chosen job.
	var jobs = Array.prototype.slice.call( page.querySelectorAll( '.bpe-jobs button' ) );
	jobs.forEach( function ( button ) {
		button.addEventListener( 'click', function () {
			press( jobs, button );
			jobs.forEach( function ( other ) {
				document.getElementById( other.getAttribute( 'aria-controls' ) ).hidden = other !== button;
			} );
		} );
	} );

	// Order status: switch between "Order found" and "No match".
	var check = page.querySelector( '.bpe-ck' );
	if ( ! check ) {
		return;
	}
	var tabs = Array.prototype.slice.call( check.querySelectorAll( '[data-pick]' ) );
	var results = Array.prototype.slice.call( check.querySelectorAll( '.bpe-ck-p' ) );
	tabs.forEach( function ( button ) {
		button.addEventListener( 'click', function () {
			press( tabs, button );
			results.forEach( function ( result ) {
				result.setAttribute( 'data-on', result.getAttribute( 'data-k' ) === button.getAttribute( 'data-pick' ) ? 'true' : 'false' );
			} );
			check.setAttribute( 'data-go', 'true' );
		} );
	} );

	// Play the lookup once, when it comes into view.
	if ( 'IntersectionObserver' in window ) {
		var watcher = new IntersectionObserver( function ( entries ) {
			if ( entries.some( function ( entry ) { return entry.isIntersecting; } ) ) {
				check.setAttribute( 'data-go', 'true' );
				watcher.disconnect();
			}
		}, { threshold: 0.4, rootMargin: '0px 0px -15% 0px' } );
		watcher.observe( check );
	}
}() );
