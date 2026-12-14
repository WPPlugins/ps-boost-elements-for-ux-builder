/**
 * PS Boost Elements for UX Builder — Progress Bar / Circle Counter / Stat Counter.
 * Dùng chung IntersectionObserver của Animation Engine (window.PSUXB.observe).
 */
( function ( window, document ) {
	'use strict';

	var PSUXB = window.PSUXB || {};

	function toNumber( value, fallback ) {
		var parsed = parseFloat( value );
		return isNaN( parsed ) ? fallback : parsed;
	}

	function runNumbers( root ) {
		var nodes = root.querySelectorAll( '[data-ps-count-to]' );

		Array.prototype.forEach.call( nodes, function ( node ) {
			if ( node.getAttribute( 'data-ps-counted' ) === '1' ) {
				return;
			}

			node.setAttribute( 'data-ps-counted', '1' );

			PSUXB.countUp( node, {
				start: toNumber( node.getAttribute( 'data-ps-count-from' ), 0 ),
				end: toNumber( node.getAttribute( 'data-ps-count-to' ), 0 ),
				decimals: parseInt( node.getAttribute( 'data-ps-count-dec' ), 10 ) || 0,
				separator: node.getAttribute( 'data-ps-count-sep' ) || '',
				prefix: node.getAttribute( 'data-ps-count-prefix' ) || '',
				suffix: node.getAttribute( 'data-ps-count-suffix' ) || '',
				duration: parseInt( node.getAttribute( 'data-ps-duration' ), 10 ) || 1600
			} );
		} );
	}

	function initProgress( el ) {
		var bar = el.querySelector( '.ps-uxb-progress__bar' );

		if ( ! bar ) { return; }

		var value = toNumber( bar.getAttribute( 'data-ps-progress' ), 0 );
		var duration = parseInt( bar.getAttribute( 'data-ps-duration' ), 10 ) || 1600;

		el.style.setProperty( '--ps-progress-duration', duration + 'ms' );

		PSUXB.observe( el, function () {
			bar.style.width = Math.max( 0, Math.min( 100, value ) ) + '%';
			runNumbers( el );
		}, { offset: 15 } );
	}

	function initCircle( el ) {
		var bar = el.querySelector( '.ps-uxb-circle__bar' );

		if ( ! bar ) { return; }

		var value = toNumber( bar.getAttribute( 'data-ps-circle' ), 0 );
		var circumference = toNumber( bar.getAttribute( 'data-ps-circumference' ), 0 );
		var duration = parseInt( bar.getAttribute( 'data-ps-duration' ), 10 ) || 1600;

		el.style.setProperty( '--ps-circle-duration', duration + 'ms' );

		PSUXB.observe( el, function () {
			bar.style.strokeDashoffset = ( circumference - ( circumference * Math.max( 0, Math.min( 100, value ) ) / 100 ) ).toFixed( 3 );
			runNumbers( el );
		}, { offset: 15 } );
	}

	function initStat( el ) {
		PSUXB.observe( el, function () {
			runNumbers( el );
		}, { offset: 15 } );
	}

	function init() {
		if ( ! PSUXB.observe || ! PSUXB.countUp ) {
			return;
		}

		var map = [
			[ '.ps-uxb-progress', initProgress ],
			[ '.ps-uxb-circle', initCircle ],
			[ '.ps-uxb-stat', initStat ],
			[ '.ps-uxb-countup', initStat ]
		];

		map.forEach( function ( pair ) {
			Array.prototype.forEach.call( document.querySelectorAll( pair[ 0 ] ), function ( el ) {
				if ( el.getAttribute( 'data-ps-counter-ready' ) === '1' ) { return; }
				el.setAttribute( 'data-ps-counter-ready', '1' );
				pair[ 1 ]( el );
			} );
		} );
	}

	if ( PSUXB.ready ) {
		PSUXB.ready( init );
	} else {
		document.addEventListener( 'DOMContentLoaded', init );
	}

	document.addEventListener( 'ps-uxb:refresh', init );
}( window, document ) );
