/**
 * Photo slider: a Group block with the "Slider" style (see app/Slider.php).
 *
 * Without this script the slides scroll sideways. The script adds previous and next buttons,
 * one dot per slide, and autoplay with a pause button. Autoplay never starts when the visitor
 * prefers reduced motion, and it pauses while the pointer or the focus is inside the slider.
 */
const INTERVAL = 7000;

/**
 * @param {string} tag     Element name.
 * @param {Object} props   Properties to set.
 * @param {string} [text]  Text content.
 * @return {HTMLElement} The element.
 */
const el = ( tag, props, text ) => {
	const node = Object.assign( document.createElement( tag ), props );
	if ( text ) {
		node.textContent = text;
	}
	return node;
};

/**
 * @param {HTMLElement} slider The slider group.
 */
function setup( slider ) {
	const slides = [ ...slider.children ];
	if ( slides.length < 2 ) {
		return;
	}
	const labels = JSON.parse( slider.dataset.slider || '{}' );
	const format = ( n ) => ( labels.slide || '%1$d / %2$d' ).replace( '%1$d', n ).replace( '%2$d', slides.length );
	const reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	let current = 0;
	let playing = ! reduced;
	let timer = null;
	let hovered = false;

	slides.forEach( ( slide, i ) => {
		slide.setAttribute( 'role', 'group' );
		slide.setAttribute( 'aria-roledescription', 'slide' );
		slide.setAttribute( 'aria-label', format( i + 1 ) );
	} );

	const wrap = el( 'div', { className: 'c-slider-wrap alignfull' } );
	slider.parentNode.insertBefore( wrap, slider );
	wrap.appendChild( slider );

	const controls = el( 'div', { className: 'c-slider__controls' } );
	const dots = el( 'div', { className: 'c-slider__dots', role: 'group' } );
	dots.setAttribute( 'aria-label', labels.dots || '' );
	const dotButtons = slides.map( ( _, i ) => {
		const dot = el( 'button', { type: 'button', className: 'c-slider__dot' } );
		dot.setAttribute( 'aria-label', format( i + 1 ) );
		dot.addEventListener( 'click', () => {
			go( i );
			stop();
		} );
		dots.appendChild( dot );
		return dot;
	} );
	const prev = el( 'button', { type: 'button', className: 'c-slider__btn c-slider__btn--prev' }, '←' );
	prev.setAttribute( 'aria-label', labels.previous || '' );
	const next = el( 'button', { type: 'button', className: 'c-slider__btn c-slider__btn--next' }, '→' );
	next.setAttribute( 'aria-label', labels.next || '' );
	const pause = el( 'button', { type: 'button', className: 'c-slider__btn c-slider__btn--pause' } );
	controls.append( dots, prev, next, pause );
	wrap.appendChild( controls );

	const render = () => {
		dotButtons.forEach( ( dot, i ) => dot.setAttribute( 'aria-current', i === current ? 'true' : 'false' ) );
		pause.textContent = playing ? '❚❚' : '▶';
		pause.setAttribute( 'aria-label', playing ? labels.pause || '' : labels.play || '' );
		slider.setAttribute( 'aria-live', playing ? 'off' : 'polite' );
	};

	const go = ( i ) => {
		current = ( i + slides.length ) % slides.length;
		slider.scrollTo( { left: slides[ current ].offsetLeft - slider.offsetLeft, behavior: reduced ? 'auto' : 'smooth' } );
		render();
	};

	const tick = () => {
		if ( playing && ! hovered && ! document.hidden ) {
			go( current + 1 );
		}
	};
	const start = () => {
		playing = true;
		clearInterval( timer );
		timer = setInterval( tick, INTERVAL );
		render();
	};
	const stop = () => {
		playing = false;
		clearInterval( timer );
		render();
	};

	prev.addEventListener( 'click', () => {
		go( current - 1 );
		stop();
	} );
	next.addEventListener( 'click', () => {
		go( current + 1 );
		stop();
	} );
	pause.addEventListener( 'click', () => ( playing ? stop() : start() ) );
	wrap.addEventListener( 'pointerenter', () => ( hovered = true ) );
	wrap.addEventListener( 'pointerleave', () => ( hovered = false ) );
	wrap.addEventListener( 'focusin', () => ( hovered = true ) );
	wrap.addEventListener( 'focusout', () => ( hovered = false ) );

	// Swipes and keyboard scrolling move the slider too: keep the dots in step.
	let scrollEnd;
	slider.addEventListener( 'scroll', () => {
		clearTimeout( scrollEnd );
		scrollEnd = setTimeout( () => {
			const i = Math.round( slider.scrollLeft / slider.clientWidth );
			if ( i !== current ) {
				current = i;
				render();
			}
		}, 120 );
	} );

	if ( playing ) {
		start();
	} else {
		render();
	}
}

export function initSliders() {
	document.querySelectorAll( '.is-style-slider[data-slider]' ).forEach( setup );
}
