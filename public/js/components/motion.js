/**
 * Motion on the front end: numbers count up from 0, bars fill, and cards,
 * headings and photos rise into place as they scroll into view.
 *
 * Nothing moves for visitors who ask for reduced motion, and without
 * JavaScript everything simply shows as it is.
 */

const REVEAL = [
	'main .wp-block-heading:is(h2)',
	'main .is-style-card',
	'main .c-tile',
	'main .c-prog-card',
	'main .c-photo-card',
	'main .wp-block-post',
	'main .wp-block-image',
	'main .wp-block-gallery .wp-block-image',
	'main .wp-block-column > .wp-block-cover',
	'main .is-style-fact',
	'main .sc-acc-card',
	'main .sc-acc-main',
	'main .sc-acc-box',
	'main .sc-week__day',
	'main .sc-cl-row',
	'main .sc-eq-card',
	'main .swimclma-groups-schedule .sc-gs-card',
].join( ',' );

const COUNTERS = [
	'.is-style-fact',
	'.c-tile__value',
	'.c-bar-row__value',
	'.sc-acc-value',
	'.sc-as-value',
].join( ',' );

const BARS = '.c-bar > i, .sc-acc-bar > i, .sc-as-bar__fill';

const DURATION = 1400;

/** Parts of a text with numbers, or null when it is not a plain count (times, dates, words). */
function parse( text ) {
	if ( ! /\d/.test( text ) || /\d:\d/.test( text ) ) {
		return null;
	}
	const parts = text.split( /(\d+(?:[.,]\d+)*)/ );
	for ( let i = 0; i < parts.length; i += 2 ) {
		// Between the numbers only signs and units: "150+", "95 %", "15 €", "27 / 32", "3 km".
		if ( ! /^[\s+\-–/·%€$m(k|km)?]*$/u.test( parts[ i ] ) || parts[ i ].length > 6 ) {
			return null;
		}
	}
	return parts.map( ( part, i ) => {
		if ( i % 2 === 0 ) {
			return part;
		}
		const thousands = /^\d{1,3}([.,]\d{3})+$/.test( part );
		const sep = thousands ? part.replace( /\d/g, '' )[ 0 ] : '';
		const decimal = ! thousands && /[.,]/.test( part ) ? part.match( /[.,]/ )[ 0 ] : '';
		const places = decimal ? part.split( decimal )[ 1 ].length : 0;
		const value = parseFloat( thousands ? part.split( sep ).join( '' ) : part.replace( ',', '.' ) );
		return { value, sep, decimal, places };
	} );
}

function format( n, { sep, decimal, places } ) {
	let out = places ? n.toFixed( places ) : String( Math.round( n ) );
	if ( decimal ) {
		out = out.replace( '.', decimal );
	}
	if ( sep ) {
		out = out.replace( /\B(?=(\d{3})+(?!\d))/g, sep );
	}
	return out;
}

const ease = ( t ) => 1 - Math.pow( 1 - t, 3 );

function count( el ) {
	const parts = el._scParts;
	const start = performance.now();
	const step = ( now ) => {
		const t = Math.min( 1, ( now - start ) / DURATION );
		el.textContent = parts.map( ( p ) => ( typeof p === 'string' ? p : format( p.value * ease( t ), p ) ) ).join( '' );
		if ( t < 1 ) {
			requestAnimationFrame( step );
		} else {
			el.textContent = el._scText;
			el.removeAttribute( 'aria-hidden' );
		}
	};
	requestAnimationFrame( step );
}

export function initMotion() {
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	document.documentElement.classList.add( 'has-motion' );

	// Counters: only elements whose whole text is a number, so words and dates stay as they are.
	const counters = [ ...document.querySelectorAll( COUNTERS ) ].filter( ( el ) => {
		if ( el.children.length ) {
			return false;
		}
		const parts = parse( el.textContent );
		if ( ! parts ) {
			return false;
		}
		el._scText = el.textContent;
		el._scParts = parts;
		// Keep the width so the layout does not jump while counting.
		el.style.minWidth = el.getBoundingClientRect().width + 'px';
		el.textContent = parts.map( ( p ) => ( typeof p === 'string' ? p : format( 0, p ) ) ).join( '' );
		return true;
	} );

	// Bars start empty and fill to their width.
	const bars = [ ...document.querySelectorAll( BARS ) ];
	bars.forEach( ( bar ) => {
		bar._scWidth = bar.style.width || getComputedStyle( bar ).width;
		bar.style.width = '0';
	} );

	// Elements to reveal; an element inside another one rises with it.
	const all = [ ...document.querySelectorAll( REVEAL ) ];
	const reveal = all.filter( ( el ) => ! all.some( ( other ) => other !== el && other.contains( el ) ) );
	reveal.forEach( ( el ) => el.classList.add( 'sc-reveal' ) );

	const observer = new IntersectionObserver( ( entries ) => {
		const shown = entries.filter( ( e ) => e.isIntersecting ).map( ( e ) => e.target );
		shown.forEach( ( el, i ) => {
			observer.unobserve( el );
			if ( el.classList.contains( 'sc-reveal' ) ) {
				// Cards that arrive together follow one another.
				el.style.setProperty( '--sc-delay', Math.min( i, 6 ) * 80 + 'ms' );
				el.classList.add( 'is-visible' );
			}
			if ( el._scParts ) {
				count( el );
			}
			if ( el._scWidth !== undefined ) {
				requestAnimationFrame( () => ( el.style.width = el._scWidth ) );
			}
		} );
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 } );

	[ ...reveal, ...counters, ...bars ].forEach( ( el ) => observer.observe( el ) );

	// The page header settles in when the page opens.
	requestAnimationFrame( () => document.documentElement.classList.add( 'is-loaded' ) );
}
