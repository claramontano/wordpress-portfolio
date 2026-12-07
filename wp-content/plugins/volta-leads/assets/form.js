/* global VoltaLeads */
( function () {
	'use strict';

	document.querySelectorAll( '.volta-form' ).forEach( function ( form ) {
		var live = form.querySelector( '.volta-form__live' );
		var button = form.querySelector( '.volta-form__submit' );

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			if ( ! form.checkValidity() ) {
				form.reportValidity();
				return;
			}

			var data = Object.fromEntries( new FormData( form ) );
			button.disabled = true;
			button.classList.add( 'is-loading' );
			live.className = 'volta-form__live';
			live.textContent = '';

			fetch( VoltaLeads.endpoint, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': VoltaLeads.nonce },
				body: JSON.stringify( {
					name: data.name,
					email: data.email,
					phone: data.phone,
					model: data.model,
					website: data.website
				} )
			} )
				.then( function ( res ) {
					return res.json().then( function ( body ) {
						return { ok: res.ok, body: body };
					} );
				} )
				.then( function ( r ) {
					if ( r.ok ) {
						form.classList.add( 'is-sent' );
						live.classList.add( 'is-success' );
						live.textContent = VoltaLeads.success;
						form.reset();
					} else {
						live.classList.add( 'is-error' );
						live.textContent = ( r.body && r.body.message ) || VoltaLeads.error;
					}
				} )
				.catch( function () {
					live.classList.add( 'is-error' );
					live.textContent = VoltaLeads.error;
				} )
				.finally( function () {
					button.disabled = false;
					button.classList.remove( 'is-loading' );
				} );
		} );
	} );
} )();
