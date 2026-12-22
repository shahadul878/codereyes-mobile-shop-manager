/**
 * Codereyes Mobile Shop Manager — keeps the login page clock on shop time.
 */
( function () {
	'use strict';

	const clock = document.querySelector( '[data-cmshop-clock]' );

	if ( ! clock ) {
		return;
	}

	const offset = Number( clock.dataset.cmshopClock ) * 1000;

	window.setInterval( () => {
		const now = new Date( Date.now() + offset );
		clock.textContent = ( now.getUTCHours() % 12 || 12 ) + ':' + String( now.getUTCMinutes() ).padStart( 2, '0' );
	}, 5000 );
}() );
