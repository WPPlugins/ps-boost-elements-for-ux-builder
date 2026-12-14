/**
 * PS Boost Elements for UX Builder — Post Ticker (chế độ lật dọc / mờ dần).
 * Chế độ chạy ngang dùng thuần CSS nên không cần JS.
 */
( function ( window, document ) {
	'use strict';

	var PSUXB = window.PSUXB || {};

	function initTicker( root ) {
		if ( root.getAttribute( 'data-ps-newsticker-ready' ) === '1' ) {
			return;
		}

		var mode = root.getAttribute( 'data-ps-newsticker' );

		if ( mode === 'marquee' ) {
			return;
		}

		root.setAttribute( 'data-ps-newsticker-ready', '1' );

		var items = Array.prototype.slice.call( root.querySelectorAll( '.ps-uxb-newsticker__item' ) );
		var arrows = Array.prototype.slice.call( root.querySelectorAll( '.ps-uxb-newsticker__arrow' ) );

		if ( items.length < 1 ) {
			return;
		}

		arrows.forEach( function ( button ) {
			button.disabled = items.length < 2;
		} );

		var interval = parseInt( root.getAttribute( 'data-ps-interval' ), 10 ) || 4000;
		var pauseOnHover = root.getAttribute( 'data-ps-pause' ) === '1';
		var current = 0;
		var timer = null;

		items[ 0 ].classList.add( 'is-active' );

		function show( next ) {
			if ( next === current || items.length < 2 ) {
				return;
			}

			var previous = items[ current ];

			previous.classList.remove( 'is-active' );
			previous.classList.add( 'is-leaving' );

			window.setTimeout( function () {
				previous.classList.remove( 'is-leaving' );
			}, 480 );

			current = ( next + items.length ) % items.length;
			items[ current ].classList.add( 'is-active' );
		}

		function start() {
			if ( items.length < 2 || PSUXB.reduceMotion ) {
				return;
			}

			stop();
			timer = window.setInterval( function () {
				show( current + 1 );
			}, interval );
		}

		function stop() {
			if ( timer ) {
				window.clearInterval( timer );
				timer = null;
			}
		}

		arrows.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				show( current + ( button.getAttribute( 'data-ps-dir' ) === 'prev' ? -1 : 1 ) );
				start();
			} );
		} );

		if ( pauseOnHover ) {
			root.addEventListener( 'mouseenter', stop );
			root.addEventListener( 'mouseleave', start );
		}

		start();
	}

	function init() {
		Array.prototype.forEach.call( document.querySelectorAll( '[data-ps-newsticker]' ), initTicker );
	}

	if ( PSUXB.ready ) {
		PSUXB.ready( init );
	} else {
		document.addEventListener( 'DOMContentLoaded', init );
	}

	document.addEventListener( 'ps-uxb:refresh', init );
}( window, document ) );
