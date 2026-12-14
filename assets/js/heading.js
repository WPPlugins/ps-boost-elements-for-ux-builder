/**
 * PS Boost Elements for UX Builder — Advanced Heading (text rotator).
 */
( function ( window, document ) {
	'use strict';

	var PSUXB = window.PSUXB || {};

	function initRotator( el ) {
		var words;

		try {
			words = JSON.parse( el.getAttribute( 'data-ps-rotate' ) );
		} catch ( error ) {
			return;
		}

		if ( ! Array.isArray( words ) || words.length < 2 ) {
			return;
		}

		var speed = parseInt( el.getAttribute( 'data-ps-rotate-speed' ), 10 ) || 2200;
		var signature = words.join( '\u0001' ) + '|' + speed;

		// Builder refreshes the same DOM node when a field changes. Reuse the
		// existing rotator only when both its words and speed are unchanged.
		if ( el.getAttribute( 'data-ps-rotator-ready' ) === '1' && el.getAttribute( 'data-ps-rotator-signature' ) === signature ) {
			return;
		}

		if ( el._psRotatorTimer ) {
			window.clearInterval( el._psRotatorTimer );
			el._psRotatorTimer = null;
		}

		el.setAttribute( 'data-ps-rotator-ready', '1' );
		el.setAttribute( 'data-ps-rotator-signature', signature );

		el.innerHTML = '';

		var nodes = words.map( function ( word, index ) {
			var span = document.createElement( 'span' );
			span.className = 'ps-uxb-rotator__item' + ( index === 0 ? ' is-active' : '' );
			span.textContent = word;
			el.appendChild( span );
			return span;
		} );

		if ( PSUXB.reduceMotion ) {
			return;
		}

		var current = 0;

		el._psRotatorTimer = window.setInterval( function () {
			var previous = nodes[ current ];
			current = ( current + 1 ) % nodes.length;

			previous.classList.remove( 'is-active' );
			previous.classList.add( 'is-leaving' );
			nodes[ current ].classList.add( 'is-active' );

			window.setTimeout( function () {
				previous.classList.remove( 'is-leaving' );
			}, 420 );
		}, speed );
	}

	function init() {
		Array.prototype.forEach.call( document.querySelectorAll( '[data-ps-rotate]' ), initRotator );
	}

	if ( PSUXB.ready ) {
		PSUXB.ready( init );
	} else {
		document.addEventListener( 'DOMContentLoaded', init );
	}

	document.addEventListener( 'ps-uxb:refresh', init );
}( window, document ) );
