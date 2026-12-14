/**
 * PS Boost Elements for UX Builder — Animation Engine.
 *
 * Một file JS duy nhất, dùng IntersectionObserver, phục vụ:
 * entrance animation, hover, text animation, parallax và scroll trigger
 * cho counter / progress bar / stat counter.
 */
( function ( window, document ) {
	'use strict';

	var EASINGS = {
		'ease-out': 'cubic-bezier(.25,.46,.45,.94)',
		'ease-in': 'cubic-bezier(.55,.06,.68,.19)',
		'ease-in-out': 'cubic-bezier(.65,.05,.36,1)',
		linear: 'linear',
		'back-out': 'cubic-bezier(.34,1.56,.64,1)',
		'expo-out': 'cubic-bezier(.16,1,.3,1)',
		spring: 'cubic-bezier(.5,1.75,.4,.9)'
	};

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var supported = 'IntersectionObserver' in window;
	var parallaxItems = [];
	var parallaxTicking = false;

	function toInt( value, fallback ) {
		var parsed = parseInt( value, 10 );
		return isNaN( parsed ) ? fallback : parsed;
	}

	function easing( token ) {
		return EASINGS[ token ] || EASINGS[ 'ease-out' ];
	}





















	/**
	 * Theo dõi một phần tử và gọi callback khi nó vào viewport.
	 *
	 * @param {Element}  el       Phần tử.
	 * @param {Function} callback Hàm gọi khi vào viewport.
	 * @param {Object}   options  { offset: 0-100, repeat: bool, onExit: fn }
	 */
	function observe( el, callback, options ) {
		options = options || {};

		var offset = Math.min( 100, Math.max( 0, toInt( options.offset, 20 ) ) );
		var threshold = Math.min( 0.99, offset / 100 );

		if ( ! supported ) {
			callback( el );
			return;
		}

		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				var visible = entry.isIntersecting && ( threshold === 0 || entry.intersectionRatio >= threshold );

				if ( visible ) {
					callback( el );

					if ( ! options.repeat ) {
						observer.unobserve( el );
					}
				} else if ( options.repeat && typeof options.onExit === 'function' ) {
					options.onExit( el );
				}
			} );
		}, { threshold: threshold, rootMargin: '0px' } );

		observer.observe( el );
	}

	/**
	 * Đếm số từ start tới end.
	 */
	function countUp( el, options ) {
		options = options || {};

		var start = parseFloat( options.start );
		var end = parseFloat( options.end );
		var duration = toInt( options.duration, 1600 );
		var decimals = toInt( options.decimals, 0 );
		var separator = typeof options.separator === 'string' ? options.separator : '';
		var prefix = options.prefix || '';
		var suffix = options.suffix || '';

		if ( isNaN( start ) ) { start = 0; }
		if ( isNaN( end ) ) { end = 0; }

		function format( value ) {
			var text = value.toFixed( decimals );

			if ( separator ) {
				var parts = text.split( '.' );
				parts[ 0 ] = parts[ 0 ].replace( /\B(?=(\d{3})+(?!\d))/g, separator );
				text = parts.join( '.' );
			}

			return prefix + text + suffix;
		}

		if ( reduceMotion || duration < 50 ) {
			el.textContent = format( end );
			return;
		}

		var startedAt = null;

		function step( timestamp ) {
			if ( startedAt === null ) { startedAt = timestamp; }

			var progress = Math.min( 1, ( timestamp - startedAt ) / duration );
			var eased = 1 - Math.pow( 1 - progress, 3 );

			el.textContent = format( start + ( end - start ) * eased );

			if ( progress < 1 ) {
				window.requestAnimationFrame( step );
			}
		}

		window.requestAnimationFrame( step );
	}

	function getTextEffectState( el ) {
		if ( ! el._psUxbTextEffectState ) {
			el._psUxbTextEffectState = {
				original: el.cloneNode( true ),
				caret: null,
				typingTimer: null,
				splitDone: false
			};
		}

		return el._psUxbTextEffectState;
	}

	function collectTextNodes( root ) {
		var nodes = [];

		function walk( node ) {
			var child = node.firstChild;

			while ( child ) {
				var next = child.nextSibling;

				if ( child.nodeType === 3 && child.nodeValue ) {
					nodes.push( child );
				} else if ( child.nodeType === 1 && ( ! child.classList || ! child.classList.contains( 'ps-uxb-typing__caret' ) ) ) {
					walk( child );
				}

				child = next;
			}
		}

		walk( root );

		return nodes;
	}

	function restoreOriginalChildren( el, state ) {
		if ( state.caret && state.caret.parentNode ) {
			state.caret.parentNode.removeChild( state.caret );
		}

		state.caret = null;

		while ( el.firstChild ) {
			el.removeChild( el.firstChild );
		}

		Array.prototype.forEach.call( state.original.childNodes, function ( child ) {
			el.appendChild( child.cloneNode( true ) );
		} );
	}

	function copyTextPresentation( sourceParent, unit ) {
		var className = sourceParent && sourceParent.className;
		var computed;
		var clip;

		if ( typeof className === 'string' ) {
			className.split( /\s+/ ).forEach( function ( token ) {
				if ( /^ps-uxb-heading__fancy(?:--|$)/.test( token ) ) {
					unit.classList.add( token );
				}
			} );
		}

		if ( ! window.getComputedStyle ) {
			return;
		}

		computed = window.getComputedStyle( sourceParent );
		clip = computed.webkitBackgroundClip || computed.backgroundClip || '';

		if ( computed.backgroundImage && computed.backgroundImage !== 'none' && clip.indexOf( 'text' ) !== -1 ) {
			unit.style.backgroundImage = computed.backgroundImage;
			unit.style.backgroundClip = clip;
			unit.style.webkitBackgroundClip = clip;
			unit.style.color = computed.color;
		}
	}

	function makeSplitUnit( sourceParent, unit, index, speed ) {
		var span = document.createElement( 'span' );

		span.className = 'ps-uxb-split__unit';
		span.style.setProperty( '--ps-unit-delay', ( index * speed ) + 'ms' );
		span.textContent = unit;
		copyTextPresentation( sourceParent, span );

		return span;
	}

	/**
	 * Split each text node while leaving all existing element markup intact.
	 */
	function splitText( el, mode, speed ) {
		var state = getTextEffectState( el );
		var nodes;
		var index = 0;

		if ( state.splitDone ) {
			return;
		}

		nodes = collectTextNodes( el );

		nodes.forEach( function ( node ) {
			var text = node.nodeValue;
			var units = mode === 'split-chars'
				? ( Array.from ? Array.from( text ) : text.split( '' ) )
				: text.split( /(\s+)/ );
			var fragment = document.createDocumentFragment();
			var sourceParent = node.parentNode;

			if ( ! text || ! text.trim() ) {
				return;
			}

			units.forEach( function ( unit ) {
				if ( unit === '' ) {
					return;
				}

				if ( /^\s+$/.test( unit ) ) {
					fragment.appendChild( document.createTextNode( unit ) );
					return;
				}

				fragment.appendChild( makeSplitUnit( sourceParent, unit, index, speed ) );
				index++;
			} );

			node.parentNode.replaceChild( fragment, node );
		} );

		state.splitDone = index > 0;
		if ( state.splitDone ) {
			el.classList.add( 'ps-uxb-split--' + mode );
			el.setAttribute( 'data-ps-split-done', '1' );
		}
	}

	function resetSplitText( el ) {
		var state = el._psUxbTextEffectState;

		if ( ! state || ! state.splitDone ) {
			return;
		}

		restoreOriginalChildren( el, state );
		state.splitDone = false;
		el.removeAttribute( 'data-ps-split-done' );
	}

	/**
	 * Type each text node in place so nested fancy/gradient spans survive.
	 */
	function typeText( el, speed ) {
		var state = getTextEffectState( el );
		var nodes;
		var total = 0;
		var revealed = 0;

		if ( state.typingTimer ) {
			window.clearTimeout( state.typingTimer );
			state.typingTimer = null;
		}

		if ( state.caret && state.caret.parentNode ) {
			state.caret.parentNode.removeChild( state.caret );
			state.caret = null;
		}

		// Repeating typing, or re-entering the viewport mid-animation, must start
		// from the original markup rather than the partially typed text nodes.
		restoreOriginalChildren( el, state );

		nodes = collectTextNodes( el ).map( function ( node ) {
			var item = { node: node, source: node.nodeValue };
			total += item.source.length;
			return item;
		} );

		if ( ! nodes.length || ! total ) {
			el.setAttribute( 'data-ps-typing-done', '1' );
			return;
		}

		if ( reduceMotion ) {
			nodes.forEach( function ( item ) {
				item.node.nodeValue = item.source;
			} );
			el.setAttribute( 'data-ps-typing-done', '1' );
			return;
		}

		nodes.forEach( function ( item ) {
			item.node.nodeValue = '';
		} );

		state.caret = document.createElement( 'span' );
		state.caret.className = 'ps-uxb-typing__caret';
		nodes[ nodes.length - 1 ].node.parentNode.insertBefore( state.caret, nodes[ nodes.length - 1 ].node.nextSibling );
		el.removeAttribute( 'data-ps-typing-done' );

		function tick() {
			var remaining;
			revealed = Math.min( total, revealed + 1 );
			remaining = revealed;

			nodes.forEach( function ( item ) {
				var visible = Math.min( item.source.length, remaining );

				item.node.nodeValue = item.source.slice( 0, visible );
				remaining -= visible;
			} );

			if ( revealed < total ) {
				state.typingTimer = window.setTimeout( tick, speed );
			} else {
				state.typingTimer = null;
				el.setAttribute( 'data-ps-typing-done', '1' );
			}
		}

		state.typingTimer = window.setTimeout( tick, speed );
	}

	/**
	 * Apply a text effect to the visible title instead of a full-width element
	 * wrapper. Advanced Heading keeps its data attributes on the wrapper for
	 * the shared animation engine, but the visual effect must follow the text
	 * box (or the fancy inline span) itself.
	 */
	function getTextEffectTarget( el ) {
		if ( el.classList && ( el.classList.contains( 'ps-uxb-heading__line' ) || el.classList.contains( 'ps-uxb-heading__fancy' ) ) ) {
			return el;
		}

		if ( el.querySelector ) {
			return el.querySelector( '.ps-uxb-heading__line' ) || el.querySelector( '.ps-uxb-heading__title' ) || el;
		}

		return el;
	}

	/**
	 * Áp hiệu ứng chữ.
	 */
	function runTextEffect( el ) {
		var mode = el.getAttribute( 'data-ps-text' );
		var speed = toInt( el.getAttribute( 'data-ps-text-speed' ), 60 );
		var target = getTextEffectTarget( el );

		if ( ! mode ) { return; }

		if ( mode === 'typing' ) {
			typeText( target, speed );
		} else if ( mode === 'split-chars' || mode === 'split-words' || mode === 'split-lines-up' ) {
			splitText( target, mode === 'split-lines-up' ? 'split-words' : mode, speed );
			target.classList.add( 'ps-uxb-split--' + mode );
		} else if ( mode === 'highlight' || mode === 'underline-draw' ) {
			target.classList.add( 'ps-uxb-text-fx', 'ps-uxb-text-fx--' + mode );
		}

		target.classList.add( 'ps-uxb-text--run' );
		return target;
	}

	/**
	 * Chuẩn bị một phần tử có animation.
	 */
	function setupElement( el ) {
		if ( el.getAttribute( 'data-ps-anim-ready' ) === '1' ) {
			return;
		}

		el.setAttribute( 'data-ps-anim-ready', '1' );

		var entrance = el.getAttribute( 'data-ps-anim' );
		var text = el.getAttribute( 'data-ps-text' );
		var parallax = toInt( el.getAttribute( 'data-ps-parallax' ), 0 );
		var hover = el.getAttribute( 'data-ps-hover' );
		var duration = toInt( el.getAttribute( 'data-ps-duration' ), 700 );
		var delay = toInt( el.getAttribute( 'data-ps-delay' ), 0 );
		var offset = toInt( el.getAttribute( 'data-ps-offset' ), 20 );
		var repeat = el.getAttribute( 'data-ps-repeat' ) === '1';

		el.style.setProperty( '--ps-anim-duration', duration + 'ms' );
		el.style.setProperty( '--ps-anim-delay', delay + 'ms' );
		el.style.setProperty( '--ps-anim-easing', easing( el.getAttribute( 'data-ps-easing' ) ) );

		if ( hover ) {
			var hoverIntensity = toInt( el.getAttribute( 'data-ps-hover-intensity' ), 100 ) / 100;

			el.style.setProperty( '--ps-hover-duration', toInt( el.getAttribute( 'data-ps-hover-duration' ), 350 ) + 'ms' );
			el.style.setProperty( '--ps-hover-intensity', hoverIntensity.toFixed( 2 ) );
			el.style.setProperty( '--ps-hover-scale', ( 1 + ( .06 * hoverIntensity ) ).toFixed( 3 ) );
			el.style.setProperty( '--ps-hover-zoom', ( 1 + ( .03 * hoverIntensity ) ).toFixed( 3 ) );
			el.style.setProperty( '--ps-hover-shrink', ( 1 - ( .06 * hoverIntensity ) ).toFixed( 3 ) );
			el.style.setProperty( '--ps-hover-up', ( -8 * hoverIntensity ).toFixed( 2 ) + 'px' );
			el.style.setProperty( '--ps-hover-down', ( 8 * hoverIntensity ).toFixed( 2 ) + 'px' );
			el.style.setProperty( '--ps-hover-rotate', ( 3 * hoverIntensity ).toFixed( 2 ) + 'deg' );
			el.style.setProperty( '--ps-hover-tilt-x', ( 6 * hoverIntensity ).toFixed( 2 ) + 'deg' );
			el.style.setProperty( '--ps-hover-tilt-y', ( -6 * hoverIntensity ).toFixed( 2 ) + 'deg' );
			el.style.setProperty( '--ps-hover-blur', ( 1.5 * hoverIntensity ).toFixed( 2 ) + 'px' );
			el.style.setProperty( '--ps-hover-easing', easing( el.getAttribute( 'data-ps-hover-easing' ) ) );
		}

		if ( parallax !== 0 && ! reduceMotion ) {
			el.classList.add( 'ps-uxb-parallax' );
			parallaxItems.push( {
				el: el,
				amount: parallax,
				dir: el.getAttribute( 'data-ps-parallax-dir' ) || 'vertical'
			} );
		}



		if ( ! entrance && ! text ) {
			return;
		}

		if ( reduceMotion ) {
			el.classList.remove( 'ps-uxb-anim--pending' );

			if ( text ) {
				runTextEffect( el );
			}

			return;
		}

		observe( el, function () {
			el.classList.remove( 'ps-uxb-anim--pending' );

			if ( entrance ) {
				el.classList.add( 'ps-uxb-anim--run' );
			}

			if ( text ) {
				runTextEffect( el );
			}
		}, {
			offset: offset,
			repeat: repeat,
			onExit: function () {
				if ( entrance ) {
					el.classList.remove( 'ps-uxb-anim--run' );
					el.classList.add( 'ps-uxb-anim--pending' );
				}

				var target = getTextEffectTarget( el );

				target.classList.remove( 'ps-uxb-text--run' );

				if ( text && text !== 'typing' ) {
					resetSplitText( target );
				}
			}
		} );
	}

	function updateParallax() {
		var viewportHeight = window.innerHeight || document.documentElement.clientHeight;

		parallaxItems.forEach( function ( item ) {
			var rect = item.el.getBoundingClientRect();

			if ( rect.bottom < -200 || rect.top > viewportHeight + 200 ) {
				return;
			}

			var center = rect.top + rect.height / 2;
			var progress = ( center - viewportHeight / 2 ) / viewportHeight;
			var value = progress * item.amount;

			if ( 'translate' in item.el.style ) {
				if ( item.dir === 'horizontal' ) {
					item.el.style.translate = value.toFixed( 2 ) + 'px 0';
				} else if ( item.dir === 'zoom' ) {
					item.el.style.scale = ( 1 + Math.abs( value ) / 400 ).toFixed( 4 );
				} else if ( item.dir === 'rotate' ) {
					item.el.style.rotate = ( value / 6 ).toFixed( 2 ) + 'deg';
				} else {
					item.el.style.translate = '0 ' + value.toFixed( 2 ) + 'px';
				}
			} else if ( item.dir === 'horizontal' ) {
				item.el.style.transform = 'translate3d(' + value.toFixed( 2 ) + 'px,0,0)';
			} else if ( item.dir === 'zoom' ) {
				item.el.style.transform = 'scale(' + ( 1 + Math.abs( value ) / 400 ).toFixed( 4 ) + ')';
			} else if ( item.dir === 'rotate' ) {
				item.el.style.transform = 'rotate(' + ( value / 6 ).toFixed( 2 ) + 'deg)';
			} else {
				item.el.style.transform = 'translate3d(0,' + value.toFixed( 2 ) + 'px,0)';
			}
		} );

		parallaxTicking = false;
	}

	function onScroll() {
		if ( ! parallaxTicking && parallaxItems.length ) {
			parallaxTicking = true;
			window.requestAnimationFrame( updateParallax );
		}

	}

	/**
	 * Quét lại DOM và khởi tạo các phần tử mới.
	 */
	function refresh( root ) {
		var scope = root || document;
		var nodes = scope.querySelectorAll( '[data-ps-anim],[data-ps-text],[data-ps-parallax],[data-ps-hover]' );

		Array.prototype.forEach.call( nodes, setupElement );

		if ( parallaxItems.length ) {
			onScroll();
		}
	}

	function ready( callback ) {
		if ( document.readyState === 'loading' ) {
			document.addEventListener( 'DOMContentLoaded', callback );
		} else {
			callback();
		}
	}

	window.PSUXB = window.PSUXB || {};
	window.PSUXB.observe = observe;
	window.PSUXB.countUp = countUp;
	window.PSUXB.refresh = refresh;
	window.PSUXB.ready = ready;
	window.PSUXB.easing = easing;
	window.PSUXB.reduceMotion = reduceMotion;

	document.documentElement.classList.add( 'ps-uxb-js' );

	ready( function () {
		refresh();

		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', onScroll, { passive: true } );

		// UX Builder render lại nội dung trong iframe — quét lại khi DOM thay đổi.
		if ( 'MutationObserver' in window ) {
			var timer = null;

			new MutationObserver( function () {
				window.clearTimeout( timer );
				timer = window.setTimeout( function () {
					refresh();
					document.dispatchEvent( new CustomEvent( 'ps-uxb:refresh' ) );
				}, 200 );
			} ).observe( document.body, { childList: true, subtree: true } );
		}
	} );
}( window, document ) );
