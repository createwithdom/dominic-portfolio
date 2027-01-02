/*
 * The page is complete without this file. It adds the interactions:
 * theme button, menu, role switch, market map, timeline, skills, and gentle reveals.
 */
( () => {
	const root = document.documentElement;
	const all = ( selector, from = document ) => [ ...from.querySelectorAll( selector ) ];
	const one = ( selector ) => document.querySelector( selector );
	const calm = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	/* Theme: follow the device until the visitor chooses, then remember the choice. */
	const themeButton = one( '.theme-toggle' );
	const deviceDark = window.matchMedia( '(prefers-color-scheme: dark)' );
	const isDark = () => ( root.dataset.theme ? root.dataset.theme === 'dark' : deviceDark.matches );
	const markTheme = () => themeButton?.setAttribute( 'aria-pressed', isDark() );
	themeButton?.addEventListener( 'click', () => {
		root.dataset.theme = isDark() ? 'light' : 'dark';
		try {
			localStorage.setItem( 'theme', root.dataset.theme );
		} catch {}
		markTheme();
	} );
	deviceDark.addEventListener( 'change', markTheme );
	markTheme();

	/* Phone menu. */
	const menu = one( '.side__menu' );
	const setMenu = ( open ) => menu?.setAttribute( 'aria-expanded', open );
	menu?.addEventListener( 'click', () => setMenu( menu.getAttribute( 'aria-expanded' ) !== 'true' ) );
	one( '.side__nav' )?.addEventListener( 'click', ( event ) => event.target.closest( 'a' ) && setMenu( false ) );
	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' && menu?.getAttribute( 'aria-expanded' ) === 'true' ) {
			setMenu( false );
			menu.focus();
		}
	} );

	/* Pattern light and the back-to-top button. */
	const pattern = one( '.pattern' );
	if ( pattern && window.matchMedia( '(hover: hover)' ).matches && ! calm.matches ) {
		let frame = 0;
		window.addEventListener( 'pointermove', ( { clientX, clientY } ) => {
			frame ||= requestAnimationFrame( () => {
				pattern.style.setProperty( '--x', `${ clientX }px` );
				pattern.style.setProperty( '--y', `${ clientY }px` );
				frame = 0;
			} );
		}, { passive: true } );
	}
	const toTop = one( '.to-top' );
	const markScroll = () => toTop?.classList.toggle( 'is-on', window.scrollY > window.innerHeight * 0.8 );
	window.addEventListener( 'scroll', markScroll, { passive: true } );
	markScroll();

	/* Form notices: wait until the browser has jumped to #contact, or it takes the focus back. */
	const notice = one( '.notice' );
	if ( notice ) {
		window.addEventListener( 'load', () => window.setTimeout( () => notice.focus( { preventScroll: true } ), 50 ) );
	}

	/* A different quick question, without reloading the form. */
	const another = one( '.quiz__new' );
	if ( another ) {
		another.hidden = false;
		another.addEventListener( 'click', async () => {
			try {
				let text, token;
				for ( let tries = 0; tries < 5 && ( ! text || text === one( '#question-text' ).textContent ); tries++ ) {
					const reply = await fetch( another.dataset.question, { cache: 'no-store' } );
					( { text, token } = await reply.json() );
				}
				one( '#question-text' ).textContent = text;
				one( '#question-token' ).value = token;
				one( '#answer' ).value = '';
				one( '#answer' ).focus();
			} catch {
				another.hidden = true;
			}
		} );
	}

	/* Groups of buttons where one is chosen. */
	const choose = ( buttons, chosen ) => buttons.forEach( ( button ) => button.setAttribute( 'aria-pressed', button === chosen ) );

	const roleButtons = all( '[data-role]' );
	const showRole = ( button ) => {
		choose( roleButtons, button );
		all( '[data-role-detail]' ).forEach( ( role ) => role.classList.toggle( 'is-on', role.dataset.roleDetail === button.dataset.role ) );
	};
	roleButtons.forEach( ( button ) => button.addEventListener( 'click', () => showRole( button ) ) );

	const marketButtons = all( '[data-market]' );
	const lightPlace = ( code ) => all( '[data-place]' ).forEach( ( place ) => place.classList.toggle( 'is-on', place.dataset.place === code ) );
	marketButtons.forEach( ( button ) => {
		const { market } = button.dataset;
		button.addEventListener( 'click', () => {
			choose( marketButtons, button );
			lightPlace( market );
		} );
		button.addEventListener( 'pointerenter', () => lightPlace( market ) );
		button.addEventListener( 'pointerleave', () => lightPlace( marketButtons.find( ( b ) => b.getAttribute( 'aria-pressed' ) === 'true' )?.dataset.market ) );
	} );

	const skillButtons = all( '[data-skill]' );
	const proof = one( '#proof' );
	const skills = JSON.parse( one( '#skill-data' )?.textContent || '{}' );
	const showSkill = ( button ) => {
		const skill = skills[ button.dataset.skill ];
		if ( ! skill || ! proof ) {
			return;
		}
		choose( skillButtons, button );
		const title = document.createElement( 'h3' );
		title.textContent = skill.name;
		const list = document.createElement( 'ul' );
		skill.used.forEach( ( { name, note, url } ) => {
			const item = document.createElement( 'li' );
			const label = document.createElement( url ? 'a' : 'strong' );
			label.textContent = name;
			if ( url ) {
				label.href = url;
			}
			const detail = document.createElement( 'span' );
			detail.textContent = note;
			item.append( label, detail );
			list.append( item );
		} );
		proof.classList.add( 'is-new' );
		proof.replaceChildren( title, list );
	};
	skillButtons.forEach( ( button ) => button.addEventListener( 'click', () => {
		showSkill( button );
		// On a phone the answer sits below the lists, so bring it into view.
		if ( window.innerWidth < 700 ) {
			proof.scrollIntoView( { block: 'center', behavior: calm.matches ? 'auto' : 'smooth' } );
		}
	} ) );

	/* Long project lists start with nine, and a button shows the rest. */
	const more = one( '.work__more' );
	const phone = window.matchMedia( '(max-width: 699px)' );
	let showAll = false;
	const trimWork = () => {
		if ( ! more ) {
			return;
		}
		const cards = all( '.home .project' ).filter( ( card ) => ! card.hidden );
		const limit = showAll || phone.matches ? cards.length : 9;
		cards.forEach( ( card, i ) => ( card.style.display = i < limit ? '' : 'none' ) );
		more.hidden = cards.length <= limit;
		more.firstElementChild.textContent = `Show all ${ cards.length } pieces of work`;
		return cards[ 9 ];
	};
	more?.addEventListener( 'click', () => {
		showAll = true;
		trimWork()?.querySelector( 'a' ).focus( { preventScroll: true } );
	} );
	phone.addEventListener( 'change', trimWork );
	trimWork();

	/* Role switch: show what matters for one kind of job, and keep it in the address so it can be shared. */
	const lenses = all( '[data-lens]' );
	const status = one( '#lens-status' );
	const applyLens = ( lens ) => {
		lenses.forEach( ( link ) => ( link.dataset.lens === lens ? link.setAttribute( 'aria-current', 'true' ) : link.removeAttribute( 'aria-current' ) ) );
		all( '[data-view]' ).forEach( ( part ) => ( part.hidden = part.dataset.view !== lens ) );
		all( '[data-groups]' ).forEach( ( part ) => ( part.hidden = lens !== 'all' && ! part.dataset.groups.split( ' ' ).includes( lens ) ) );
		showAll = false;
		trimWork();
		all( '.offer' ).forEach( ( offer ) => ( offer.open = offer.dataset.groups === ( lens === 'all' ? 'marketing' : lens ) ) );
		const firstRole = roleButtons.find( ( button ) => ! button.closest( '[hidden]' ) );
		const firstSkill = skillButtons.find( ( button ) => ! button.closest( '[hidden]' ) );
		firstRole && showRole( firstRole );
		firstSkill && showSkill( firstSkill );
		all( '.is-waiting' ).forEach( ( part ) => part.closest( '#overview' ) || show( part ) );
	};
	lenses.forEach( ( link ) => link.addEventListener( 'click', ( event ) => {
		if ( event.metaKey || event.ctrlKey || event.shiftKey ) {
			return;
		}
		event.preventDefault();
		const change = () => applyLens( link.dataset.lens );
		if ( document.startViewTransition && ! calm.matches ) {
			document.startViewTransition( change );
		} else {
			change();
		}
		history.pushState( {}, '', link.href );
		if ( status ) {
			status.textContent = `Showing: ${ link.textContent }`;
		}
	} ) );
	if ( lenses.length ) {
		window.addEventListener( 'popstate', () => {
			const asked = new URLSearchParams( location.search ).get( 'for' ) || 'all';
			applyLens( lenses.some( ( link ) => link.dataset.lens === asked ) ? asked : 'all' );
		} );
	}

	/* Mark the section being read in the menu. */
	const links = new Map( all( '.side__nav a[href*="#"]' ).map( ( link ) => [ link.hash.slice( 1 ), link ] ) );
	const sections = [ ...links.keys() ].map( ( id ) => document.getElementById( id ) ).filter( Boolean );
	if ( sections.length ) {
		const reading = new IntersectionObserver( ( entries ) => entries.forEach( ( entry ) => {
			if ( entry.isIntersecting ) {
				links.forEach( ( link, id ) => link.classList.toggle( 'is-here', id === entry.target.id ) );
			}
		} ), { rootMargin: '-30% 0px -65% 0px' } );
		sections.forEach( ( section ) => reading.observe( section ) );
	}

	/* Reveals: only parts still below the screen wait, so nothing visible ever flickers. */
	const show = ( part ) => {
		part.classList.remove( 'is-waiting' );
		reveal.unobserve( part );
	};
	const reveal = new IntersectionObserver( ( entries ) => entries.forEach( ( entry ) => entry.isIntersecting && show( entry.target ) ), { rootMargin: '0px 0px -12% 0px' } );
	if ( ! calm.matches ) {
		const first = new IntersectionObserver( ( entries ) => {
			first.disconnect();
			entries.forEach( ( { target, boundingClientRect, rootBounds } ) => {
				if ( boundingClientRect.top > ( rootBounds ? rootBounds.bottom : window.innerHeight ) ) {
					target.classList.add( 'is-waiting' );
					reveal.observe( target );
				}
			} );
		} );
		all( '[data-reveal]:not([hidden])' ).forEach( ( part ) => first.observe( part ) );
		document.addEventListener( 'focusin', ( event ) => {
			const waiting = event.target.closest( '.is-waiting' );
			waiting && show( waiting );
		} );
		calm.addEventListener( 'change', () => all( '.is-waiting' ).forEach( show ) );
	}
} )();
