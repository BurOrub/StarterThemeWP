/**
 * Anteprima del Personalizza: quando si apre Opzioni → Footer il pannello manda "starter-footer-focus" e la pagina scorre
 * fino al footer, così si vedono subito le modifiche (vedi footer-builder-control.js).
 */
( function ( api ) {
	'use strict';

	api.bind( 'preview-ready', function () {
		api.preview.bind( 'starter-footer-focus', function () {
			var footer = document.getElementById( 'site-footer' );

			if ( footer ) {
				footer.scrollIntoView( { block: 'start' } );
			}
		} );
	} );
}( wp.customize ) );
