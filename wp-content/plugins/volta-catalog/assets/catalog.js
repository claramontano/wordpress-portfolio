/* global VoltaCatalog */
( function () {
	'use strict';

	document.querySelectorAll( '.volta-catalog' ).forEach( function ( root ) {
		var form = root.querySelector( '.volta-catalog__toolbar' );
		var grid = root.querySelector( '.volta-catalog__grid' );
		var status = root.querySelector( '.volta-catalog__status' );
		var select = root.querySelector( 'select[name="orden"]' );
		var controller = null;
		var state = { tipo: root.dataset.type || '', orden: root.dataset.sort || 'destacados' };

		if ( ! form ) {
			return;
		}

		function setPressed() {
			form.querySelectorAll( '.volta-catalog__filter' ).forEach( function ( b ) {
				b.setAttribute( 'aria-pressed', b.value === state.tipo ? 'true' : 'false' );
			} );
			select.value = state.orden;
		}

		function load( push ) {
			// Si el usuario hace clic rápido, cancelamos la petición anterior.
			if ( controller ) {
				controller.abort();
			}
			controller = new AbortController();

			var url = new URL( VoltaCatalog.endpoint );
			url.searchParams.set( 'tipo', state.tipo );
			url.searchParams.set( 'orden', state.orden );

			root.classList.add( 'is-loading' );
			setPressed();

			fetch( url, { signal: controller.signal } )
				.then( function ( res ) {
					if ( ! res.ok ) {
						throw new Error( res.status );
					}
					return res.json();
				} )
				.then( function ( data ) {
					var swap = function () {
						grid.innerHTML = data.html;
						status.textContent = data.count + ( data.count === 1 ? ' modelo' : ' modelos' );
					};
					// Transición suave entre listados en navegadores que la soportan.
					if ( document.startViewTransition && ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
						document.startViewTransition( swap );
					} else {
						swap();
					}
					if ( push ) {
						var page = new URL( window.location.href );
						state.tipo ? page.searchParams.set( 'tipo', state.tipo ) : page.searchParams.delete( 'tipo' );
						state.orden !== 'destacados' ? page.searchParams.set( 'orden', state.orden ) : page.searchParams.delete( 'orden' );
						history.pushState( state, '', page );
					}
				} )
				.catch( function ( err ) {
					if ( err.name !== 'AbortError' ) {
						status.textContent = VoltaCatalog.error;
					}
				} )
				.finally( function () {
					root.classList.remove( 'is-loading' );
				} );
		}

		form.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( '.volta-catalog__filter' );
			if ( ! btn ) {
				return;
			}
			e.preventDefault();
			state.tipo = btn.value;
			load( true );
		} );

		select.addEventListener( 'change', function () {
			state.orden = select.value;
			load( true );
		} );

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
		} );

		// Botones atrás / adelante del navegador.
		window.addEventListener( 'popstate', function () {
			var params = new URL( window.location.href ).searchParams;
			state.tipo = params.get( 'tipo' ) || '';
			state.orden = params.get( 'orden' ) || 'destacados';
			load( false );
		} );
	} );
} )();
