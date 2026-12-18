/**
 * Theme toggle, language preference and mobile menu behavior.
 * The initial theme and language redirect run inline in <head> (see functions.php)
 * so there is no flash of the wrong theme or language.
 */
( function () {
	const root = document.documentElement;

	const store = {
		get: ( key ) => { try { return localStorage.getItem( key ); } catch ( e ) { return null; } },
		set: ( key, value ) => { try { localStorage.setItem( key, value ); } catch ( e ) {} },
	};

	function syncToggle() {
		document.querySelectorAll( '[data-theme-toggle]' ).forEach( ( button ) => {
			const isLight = root.dataset.theme === 'light';
			button.setAttribute( 'aria-label', isLight ? button.dataset.labelDark : button.dataset.labelLight );
		} );
	}

	document.addEventListener( 'click', ( event ) => {
		const toggle = event.target.closest( '[data-theme-toggle]' );
		if ( toggle ) {
			root.dataset.theme = root.dataset.theme === 'light' ? 'dark' : 'light';
			store.set( 'theme', root.dataset.theme );
			syncToggle();
			return;
		}

		// An explicit language choice wins over the browser language from now on.
		const langLink = event.target.closest( '[data-lang-link]' );
		if ( langLink ) {
			store.set( 'lang', langLink.dataset.langLink );
			if ( location.hash ) {
				event.preventDefault();
				location.href = langLink.getAttribute( 'href' ) + location.hash;
			}
			return;
		}

		// Anchor links inside the mobile overlay. Closing the overlay unlocks page scroll and
		// returns focus to the menu button, which cancels the native jump. So: close first,
		// then scroll to the section and move focus there (keyboard and screen reader users).
		const overlayLink = event.target.closest( '.wp-block-navigation__responsive-container.is-menu-open a[href^="#"]' );
		if ( overlayLink ) {
			const hash = overlayLink.getAttribute( 'href' );
			const target = document.getElementById( hash.slice( 1 ) );
			const close = overlayLink
				.closest( '.wp-block-navigation__responsive-container' )
				.querySelector( '.wp-block-navigation__responsive-container-close' );
			if ( ! target || ! close ) {
				return;
			}
			event.preventDefault();
			close.click(); // core's closeMenu is synchronous: scroll is unlocked and focus restored here
			const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			target.setAttribute( 'tabindex', '-1' );
			target.focus( { preventScroll: true } );
			target.scrollIntoView( { behavior: reduceMotion ? 'auto' : 'smooth' } );
			history.pushState( null, '', hash );
		}
	} );

	syncToggle();

	// Reveal on scroll: blocks fade and slide in once as they enter the viewport. Skipped for
	// prefers-reduced-motion and for browsers without IntersectionObserver (content stays visible).
	// Blocks already on screen when the script runs are left as they are, so nothing flickers.
	const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	if ( ! reduceMotion && 'IntersectionObserver' in window ) {
		const targets = document.querySelectorAll( 'main h2.section-title, main .card, main .job, main .terminal' );
		const observer = new IntersectionObserver(
			( entries ) => {
				// Blocks that enter together (e.g. cards in one row) are staggered by 90ms each.
				entries.filter( ( entry ) => entry.isIntersecting ).forEach( ( entry, i ) => {
					entry.target.style.setProperty( '--reveal-i', String( Math.min( i, 4 ) ) );
					entry.target.classList.add( 'is-visible' );
					observer.unobserve( entry.target );
				} );
			},
			{ rootMargin: '0px 0px -10% 0px' }
		);

		targets.forEach( ( el ) => {
			el.classList.add( 'reveal' );
			if ( el.getBoundingClientRect().top < window.innerHeight ) {
				el.classList.add( 'is-visible' );
				el.style.animation = 'none'; // already visible: no entrance animation
				return;
			}
			observer.observe( el );
		} );
		root.classList.add( 'reveal-ready' );
	}
} )();
