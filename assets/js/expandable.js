/**
 * PS Boost Elements for UX Builder — Expandable Section.
 */
( function ( window, document ) {
	'use strict';

	var PSUXB = window.PSUXB || {};

	function initExpandable( root ) {
		if ( root.getAttribute( 'data-ps-expandable-ready' ) === '1' ) {
			return;
		}

		root.setAttribute( 'data-ps-expandable-ready', '1' );

		var button = root.querySelector( '.ps-uxb-expandable__button' );
		var body = root.querySelector( '.ps-uxb-expandable__body' );
		var label = root.querySelector( '.ps-uxb-expandable__label' );

		if ( ! button || ! body ) {
			return;
		}

		var inner = body.querySelector( '.ps-uxb-expandable__inner' );
		var collapsed = window.getComputedStyle( root ).getPropertyValue( '--ps-ex-height' ).trim();

		// An initially open section makes the body computed max-height `none`.
		// Read the configured CSS variable from the wrapper instead, so Hide can
		// still return to the intended collapsed height.
		if ( ! collapsed || 'none' === collapsed ) {
			collapsed = window.getComputedStyle( body ).maxHeight;
		}

		// When the fade is disabled, stop on a complete text line instead of
		// cutting through the last line at an arbitrary pixel height.
		if ( ! root.classList.contains( 'ps-uxb-expandable--fade' ) && inner && /px$/.test( collapsed ) ) {
			var collapsedPx = parseFloat( collapsed );
			var lineHeight = parseFloat( window.getComputedStyle( inner ).lineHeight );

			if ( isFinite( collapsedPx ) && isFinite( lineHeight ) && lineHeight > 0 ) {
				collapsed = Math.max( lineHeight, Math.floor( collapsedPx / lineHeight ) * lineHeight ) + 'px';
			}
		}

		function setOpen( open ) {
			root.classList.toggle( 'is-open', open );
			button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );

			if ( label ) {
				label.textContent = open
					? button.getAttribute( 'data-ps-less' )
					: button.getAttribute( 'data-ps-more' );
			}

			if ( open ) {
				body.style.maxHeight = ( inner ? inner.scrollHeight : body.scrollHeight ) + 'px';
				window.setTimeout( function () {
					if ( root.classList.contains( 'is-open' ) ) {
						body.style.maxHeight = 'none';
					}
				}, 400 );
			} else {
				body.style.maxHeight = ( inner ? inner.scrollHeight : body.scrollHeight ) + 'px';
				window.requestAnimationFrame( function () {
					body.style.maxHeight = collapsed;
				} );
			}
		}

		// Ẩn nút nếu nội dung vốn đã ngắn hơn chiều cao thu gọn.
		if ( ! root.classList.contains( 'is-open' ) && inner && inner.scrollHeight <= body.clientHeight + 4 ) {
			root.classList.add( 'is-open' );
			body.style.maxHeight = 'none';
			button.parentNode.style.display = 'none';
			return;
		}

		if ( root.classList.contains( 'is-open' ) ) {
			body.style.maxHeight = 'none';
		}

		button.addEventListener( 'click', function () {
			setOpen( ! root.classList.contains( 'is-open' ) );
		} );
	}

	function init() {
		Array.prototype.forEach.call( document.querySelectorAll( '.ps-uxb-expandable' ), initExpandable );
	}

	if ( PSUXB.ready ) {
		PSUXB.ready( init );
	} else {
		document.addEventListener( 'DOMContentLoaded', init );
	}

	document.addEventListener( 'ps-uxb:refresh', init );
}( window, document ) );
