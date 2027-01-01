/*
 * The page works fully without this file. It adds three things:
 * a line under the header once you scroll, gentle reveals, and focus on form notices.
 */
( () => {
	const header = document.querySelector( '.site-header' );
	if ( header ) {
		const mark = () => header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		window.addEventListener( 'scroll', mark, { passive: true } );
		mark();
	}

	const notice = document.querySelector( '.notice' );
	if ( notice ) {
		// Wait until the browser has finished jumping to #contact, or it takes the focus back.
		window.addEventListener( 'load', () => window.setTimeout( () => notice.focus( { preventScroll: true } ), 50 ) );
	}

	const calm = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	if ( calm.matches || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	const show = ( element, delay = 0 ) => {
		element.style.transitionDelay = delay ? `${ delay }ms` : '';
		element.classList.remove( 'is-waiting' );
		observer.unobserve( element );
		if ( delay ) {
			window.setTimeout( () => ( element.style.transitionDelay = '' ), delay + 1000 );
		}
	};

	const observer = new IntersectionObserver(
		( entries ) => {
			// Parts that arrive together follow each other by a fraction of a second.
			entries.filter( ( entry ) => entry.isIntersecting ).forEach( ( entry, i ) => show( entry.target, Math.min( i * 70, 280 ) ) );
		},
		{ rootMargin: '0px 0px -10% 0px' }
	);

	// Only hide what is still below the screen, so nothing visible ever flickers.
	// The first report gives every position at once, without forcing extra layout work.
	const first = new IntersectionObserver( ( entries ) => {
		first.disconnect();
		entries.forEach( ( { target, boundingClientRect, rootBounds } ) => {
			const bottom = rootBounds ? rootBounds.bottom : window.innerHeight;
			if ( boundingClientRect.top > bottom ) {
				target.classList.add( 'is-waiting' );
				observer.observe( target );
			}
		} );
	} );
	document.querySelectorAll( '[data-reveal]' ).forEach( ( element ) => first.observe( element ) );

	// Keyboard users can reach a link before it scrolls in, so show it straight away.
	document.addEventListener( 'focusin', ( event ) => {
		const waiting = event.target.closest( '.is-waiting' );
		if ( waiting ) {
			show( waiting );
		}
	} );
	calm.addEventListener( 'change', () => document.querySelectorAll( '.is-waiting' ).forEach( ( element ) => show( element ) ) );
} )();
