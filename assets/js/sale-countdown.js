/* PS Boost Elements for UX Builder — WooCommerce Sale Countdown. */
( function ( window, document ) {
	'use strict';

	function pad( value ) {
		return String( Math.max( 0, value ) ).padStart( 2, '0' );
	}

	function initCountdown( timer ) {
		if ( timer.getAttribute( 'data-ps-countdown-ready' ) === '1' ) {
			return;
		}

		var root = timer.closest( '[data-ps-countdown-root]' ) || timer.closest( '[data-ps-countdown-card]' ) || timer.closest( '.ps-uxb-sale-countdown' ) || timer.parentNode;

		var target = Date.parse( timer.getAttribute( 'data-ps-countdown' ) || '' );
		if ( isNaN( target ) ) {
			root.classList.add( 'is-expired' );
			return;
		}

		// UX Builder can call PSUXB.ready before the timer's inner markup is
		// attached. Wait until every value node exists before marking it ready.
		var units = [ 'days', 'hours', 'minutes', 'seconds' ];
		var valueNodes = {};
		units.forEach( function ( unit ) {
			var unitNode = timer.querySelector( '[data-ps-unit="' + unit + '"]' );
			valueNodes[ unit ] = unitNode && ( unitNode.matches( '[data-ps-countdown-value]' ) ? unitNode : unitNode.querySelector( '[data-ps-countdown-value]' ) || unitNode.querySelector( '.ps-uxb-sale-countdown__value' ) );
		} );
		if ( ! valueNodes.days || ! valueNodes.hours || ! valueNodes.minutes || ! valueNodes.seconds ) {
			return;
		}

		timer.setAttribute( 'data-ps-countdown-ready', '1' );
		var interval = null;

		function update() {
			var remaining = Math.max( 0, target - Date.now() );
			var seconds = Math.floor( remaining / 1000 );
			var days = Math.floor( seconds / 86400 );
			seconds -= days * 86400;
			var hours = Math.floor( seconds / 3600 );
			seconds -= hours * 3600;
			var minutes = Math.floor( seconds / 60 );
			seconds -= minutes * 60;

			units.forEach( function ( unit ) {
				var values = {
					days: days,
					hours: hours,
					minutes: minutes,
					seconds: seconds
				};
				valueNodes[ unit ].textContent = pad( values[ unit ] );
			} );

			if ( remaining <= 0 ) {
				root.classList.add( 'is-expired' );
				window.clearInterval( interval );
			}
		}

		update();
		if ( ! root.classList.contains( 'is-expired' ) ) {
			interval = window.setInterval( update, 1000 );
		}
	}

	function initSliders() {
		Array.prototype.forEach.call( document.querySelectorAll( '[data-ps-product-slider]' ), function ( track ) {
			if ( track.getAttribute( 'data-ps-product-slider-ready' ) === '1' ) {
				return;
			}

			var root = track.closest( '.ps-uxb-sale-countdown--slider, .ps-uxb-flash-sale--slider' );
			if ( ! root ) {
				return;
			}

			var previous = root.querySelector( '[data-ps-product-slider-prev]' );
			var next     = root.querySelector( '[data-ps-product-slider-next]' );
			var updateControls = function () {
				var maxScroll = Math.max( 0, track.scrollWidth - track.clientWidth );
				if ( previous ) {
					previous.disabled = maxScroll <= 1 || track.scrollLeft <= 1;
				}
				if ( next ) {
					next.disabled = maxScroll <= 1 || track.scrollLeft >= maxScroll - 1;
				}
			};
			var move     = function (direction) {
				var amount = Math.max( 220, Math.round( track.clientWidth * .78 ) ) * direction;

				if ( typeof track.scrollBy === 'function' ) {
					track.scrollBy( { left: amount, behavior: 'smooth' } );
				} else {
					track.scrollLeft += amount;
				}
			};

			if ( previous ) {
				previous.addEventListener( 'click', function () { move( -1 ); } );
			}

			if ( next ) {
				next.addEventListener( 'click', function () { move( 1 ); } );
			}

			track.addEventListener( 'scroll', updateControls, { passive: true } );
			window.addEventListener( 'resize', updateControls, { passive: true } );
			updateControls();

			track.setAttribute( 'data-ps-product-slider-ready', '1' );
		} );
	}

	function init() {
		Array.prototype.forEach.call( document.querySelectorAll( '[data-ps-countdown]' ), initCountdown );
		initSliders();
	}

	function bindReady() {
		// Keep both hooks: PSUXB handles builder refreshes, while the native
		// DOM hook covers cached/deferred scripts and an early PSUXB callback.
		if ( window.PSUXB && typeof window.PSUXB.ready === 'function' ) {
			try {
				window.PSUXB.ready( init );
			} catch ( error ) {
				init();
			}
		}

		if ( 'loading' === document.readyState ) {
			document.addEventListener( 'DOMContentLoaded', init );
		} else {
			window.setTimeout( init, 0 );
		}
	}

	bindReady();

	document.addEventListener( 'ps-uxb:refresh', init );
}( window, document ) );
