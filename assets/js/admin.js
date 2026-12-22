/**
 * Codereyes Mobile Shop Manager — small admin behaviours: confirm links, print buttons.
 */
( function () {
	'use strict';

	document.addEventListener( 'click', function ( event ) {
		const confirmLink = event.target.closest( '.cmshop-confirm' );

		if ( confirmLink && ! window.confirm( confirmLink.dataset.confirm || '' ) ) {
			event.preventDefault();
			return;
		}

		if ( event.target.closest( '.cmshop-print' ) ) {
			event.preventDefault();
			window.print();
		}
	} );

	// A double click must not record a payment or purchase twice.
	document.addEventListener( 'submit', function ( event ) {
		const form = event.target;

		if ( event.defaultPrevented || 'post' !== form.method || ! form.closest( '.cmshop-wrap' ) ) {
			return;
		}

		if ( form.dataset.sent ) {
			event.preventDefault();
			return;
		}

		form.dataset.sent = '1';
	} );

	// Coming back with the browser's Back button: the form may be sent again.
	window.addEventListener( 'pageshow', function () {
		document.querySelectorAll( 'form[data-sent]' ).forEach( ( form ) => delete form.dataset.sent );
	} );

	// Sidebar drawer on small screens.
	const toggle = document.querySelector( '.cmshop-shell__toggle' );

	if ( toggle ) {
		const setMenu = ( open ) => {
			document.body.classList.toggle( 'cmshop-menu-open', open );
			toggle.setAttribute( 'aria-expanded', String( open ) );
		};

		toggle.addEventListener( 'click', () => {
			setMenu( true );
			document.querySelector( '.cmshop-side a' ).focus();
		} );
		document.addEventListener( 'click', ( event ) => {
			if ( ! event.target.closest( '.cmshop-side, .cmshop-shell__toggle' ) ) {
				setMenu( false );
			}
		} );
		document.addEventListener( 'keydown', ( event ) => {
			if ( 'Escape' === event.key && document.body.classList.contains( 'cmshop-menu-open' ) ) {
				setMenu( false );
				toggle.focus();
			}
		} );
	}

	// Settings: choose the shop logo from the Media Library.
	const logo = document.querySelector( '[data-cmshop-logo]' );

	if ( logo && window.wp && window.wp.media ) {
		const show = ( id, url ) => {
			const image = logo.querySelector( 'img' );

			logo.querySelector( 'input' ).value = id;
			image.src = url;
			image.hidden = ! url;
			logo.querySelector( '[data-remove]' ).hidden = ! url;
		};

		logo.querySelector( '[data-choose]' ).addEventListener( 'click', () => {
			const frame = window.wp.media( { library: { type: 'image' }, multiple: false } );

			frame.on( 'select', () => {
				const picked = frame.state().get( 'selection' ).first().toJSON();
				show( picked.id, picked.sizes && picked.sizes.medium ? picked.sizes.medium.url : picked.url );
			} );
			frame.open();
		} );
		logo.querySelector( '[data-remove]' ).addEventListener( 'click', () => show( 0, '' ) );
	}

	// Cash register: add up the note count as it is typed and compare with what should be there.
	const counter = document.querySelector( '.cmshop-count' );

	if ( counter ) {
		const symbol = ( document.querySelector( '[data-count-total]' ).textContent.match( /^[^\d-]+/ ) || [ '' ] )[ 0 ];
		const format = ( cents ) => symbol + ( Math.abs( cents ) / 100 ).toLocaleString( 'en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 } );

		counter.addEventListener( 'input', () => {
			const total = Array.from( counter.querySelectorAll( '[data-note]' ) ).reduce( ( sum, input ) => sum + ( Math.max( 0, parseInt( input.value || '0', 10 ) || 0 ) * Number( input.dataset.note ) * 100 ), 0 );
			const diff = total - Number( counter.dataset.expected );
			const out = counter.querySelector( '[data-count-diff]' );

			counter.querySelector( '[data-count-total]' ).textContent = format( total );
			out.className = 0 === diff ? 'is-even' : ( diff < 0 ? 'is-short' : 'is-over' );
			out.textContent = 0 === diff ? '✓' : ( diff < 0 ? '−' : '+' ) + format( diff );
		} );
	}

	// Receipts opened from the POS with &print=1 print straight away.
	if ( new URLSearchParams( window.location.search ).has( 'print' ) && document.querySelector( '.cmshop-receipt, .cmshop-invoice' ) ) {
		window.addEventListener( 'load', () => window.print() );
	}
}() );
