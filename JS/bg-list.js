/**
 * Blocco "Elenco con sfondo": attiva le voci e cambia lo sfondo. Senza librerie; si carica solo nelle pagine con il blocco.
 *
 * - Mouse: al passaggio sul testo; uscendo si torna allo stato iniziale (nessuna voce accesa, sfondo iniziale). Tastiera: al focus. Telefono e tablet: la voce che arriva a metà schermo (si calcola solo con la sezione in vista, una volta per fotogramma).
 * - Immagini e video stanno in <template>: si scaricano solo le voci vicine a quella attiva, e le altre dopo il primo movimento del mouse.
 * - Il video (muto) gira solo per la voce attiva e solo con la sezione in vista; mai con "riduci animazioni" o "risparmio dati": resta la copertina.
 */
( function () {
	'use strict';

	var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var mouse = window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	var saveData = !! ( navigator.connection && navigator.connection.saveData );
	var motion = ! reduced && ! saveData;

	function init( root ) {
		var items = Array.prototype.slice.call( root.querySelectorAll( '.bg-list__item' ) );
		var layers = Array.prototype.slice.call( root.querySelectorAll( '.bg-list__layer' ) );
		var current = -1; // voce attiva (-1 = nessuna)
		var shown = 0; // sfondo visibile: 0 = quello iniziale, poi uno per voce (voce i = sfondo i + 1) (arriva un attimo dopo, quando l'immagine è pronta)
		var depth = 1;
		var inView = false;
		var leaving = false;
		var hoverTimer, cleanTimer;

		// Tira fuori dal <template> immagine e video di uno sfondo
		function hydrate( i ) {
			var template = layers[ i ] && layers[ i ].querySelector( 'template' );

			if ( ! template ) {
				return;
			}

			var content = template.content.cloneNode( true );
			var video = content.querySelector( 'video' );

			if ( video && ! motion ) {
				video.remove();
			} else if ( video ) {
				video.muted = true; // Clonato da un template: senza questo alcuni browser bloccano l'avvio
				video.addEventListener( 'playing', function () {
					layers[ i ].classList.add( 'is-playing' );
				} );
			}

			template.replaceWith( content );
		}

		function play() {
			layers.forEach( function ( layer, i ) {
				var video = layer.querySelector( 'video' );

				if ( ! video ) {
					return;
				}

				if ( i === shown && inView && ! leaving ) {
					var promise = video.play();

					if ( promise && promise.catch ) {
						promise.catch( function () {} ); // Avvio bloccato (es. risparmio energetico): resta la copertina
					}
				} else if ( ! video.paused ) {
					video.pause();
				}
			} );
		}

		// Immagine pronta da disegnare; dopo 1,2 secondi si procede comunque
		function ready( layer ) {
			var img = layer.querySelector( 'img' );

			if ( ! img || ! img.decode ) {
				return Promise.resolve();
			}

			return Promise.race( [
				img.decode().catch( function () {} ),
				new Promise( function ( resolve ) {
					setTimeout( resolve, 1200 );
				} ),
			] );
		}

		function show( i ) {
			var layer = layers[ i ];

			if ( i === shown ) {
				return;
			}

			root.setAttribute( 'data-dir', i > shown ? 'down' : 'up' );
			layer.classList.remove( 'is-on' );
			void layer.offsetWidth; // Riparte dallo stato iniziale, anche se era ancora sotto le altre
			layer.style.zIndex = ++depth;
			layer.classList.add( 'is-on' );
			shown = i;
			play();

			// Coperte del tutto: le immagini sotto si spengono
			clearTimeout( cleanTimer );
			cleanTimer = setTimeout( function () {
				layers.forEach( function ( other, n ) {
					if ( n !== shown ) {
						other.classList.remove( 'is-on' );
					}
				} );
			}, 1000 );
		}

		// i = -1: nessuna voce accesa, si torna allo sfondo iniziale
		function activate( i ) {
			if ( i === current ) {
				return;
			}

			if ( items[ current ] ) {
				items[ current ].classList.remove( 'is-active' );
			}

			if ( items[ i ] ) {
				items[ i ].classList.add( 'is-active' );
			}

			root.classList.toggle( 'has-active', i > -1 );
			current = i;

			var background = i + 1;

			hydrate( background );
			ready( layers[ background ] ).then( function () {
				if ( i !== current ) {
					return; // Nel frattempo si è passati a un'altra voce
				}

				show( background );
				hydrate( background + 1 );
				hydrate( background - 1 );
			} );
		}

		function indexOf( target ) {
			var link = target && target.closest ? target.closest( '.bg-list__link' ) : null;

			return link ? items.indexOf( link.parentNode ) : -1;
		}

		root.addEventListener( 'focusin', function ( event ) {
			clearTimeout( hoverTimer );
			activate( indexOf( event.target ) );
		} );

		root.addEventListener( 'focusout', function ( event ) {
			if ( mouse && ! root.contains( event.relatedTarget ) ) {
				activate( -1 );
			}
		} );

		if ( mouse ) {
			root.addEventListener( 'pointerover', function ( event ) {
				var i = indexOf( event.target );

				clearTimeout( hoverTimer );

				// Attraversando l'elenco di corsa non si accende ogni voce; passando da una all'altra non si spegne tutto
				hoverTimer = setTimeout( activate, i > -1 ? 60 : 180, i );
			} );

			root.addEventListener( 'pointerleave', function () {
				clearTimeout( hoverTimer );
				hoverTimer = setTimeout( activate, 180, -1 );
			} );

			// Primo ingresso del mouse: il resto delle immagini, una alla volta
			root.addEventListener( 'pointerenter', function () {
				var i = 0;

				( function next() {
					if ( saveData || ++i >= layers.length ) {
						return;
					}

					hydrate( i );
					ready( layers[ i ] ).then( next );
				} )();
			}, { once: true } );

			if ( root.classList.contains( 'bg-list--fx-segui' ) && ! reduced ) {
				var frame = 0;

				root.addEventListener( 'pointermove', function ( event ) {
					if ( frame ) {
						return;
					}

					frame = requestAnimationFrame( function () {
						frame = 0;
						root.style.setProperty( '--bg-list-x', ( event.clientX / window.innerWidth * 2 - 1 ).toFixed( 3 ) );
						root.style.setProperty( '--bg-list-y', ( event.clientY / window.innerHeight * 2 - 1 ).toFixed( 3 ) );
					} );
				}, { passive: true } );
			}
		} else {
			// Linea di lettura: scende dal 30% al 70% dello schermo mentre la sezione scorre, così si accendono tutte le voci, anche la prima e l'ultima
			var waiting = 0;

			var follow = function () {
				waiting = 0;

				var box = root.getBoundingClientRect();
				var screen = window.innerHeight;
				var range = box.height - screen;
				var progress = range > 100 ? Math.min( 1, Math.max( 0, -box.top / range ) ) : 0.5;
				var line = screen * ( 0.3 + 0.4 * progress );
				var best = 0;
				var distance = Infinity;

				items.forEach( function ( item, i ) {
					var rect = item.getBoundingClientRect();
					var gap = Math.max( rect.top - line, line - rect.bottom, 0 );

					if ( gap < distance ) {
						distance = gap;
						best = i;
					}
				} );

				activate( best );
			};

			window.addEventListener( 'scroll', function () {
				if ( inView && ! waiting ) {
					waiting = requestAnimationFrame( follow );
				}
			}, { passive: true } );

			follow(); // La prima voce è accesa da subito
		}

		// Sezione vicina: si prepara la prima copertina. Sezione in vista: il video gira, altrimenti si ferma
		new IntersectionObserver( function ( entries, observer ) {
			if ( entries[ 0 ].isIntersecting ) {
				observer.disconnect();
				hydrate( 1 );
			}
		}, { rootMargin: '50% 0px' } ).observe( root );

		new IntersectionObserver( function ( entries ) {
			inView = entries[ entries.length - 1 ].isIntersecting;
			play();
		} ).observe( root );

		// Aprendo un contenuto i video lasciano libera la connessione, altrimenti la pagina nuova aspetta (succede solo online)
		root.addEventListener( 'click', function ( event ) {
			var link = event.target.closest ? event.target.closest( 'a' ) : null;

			if ( ! link || event.button || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target ) {
				return;
			}

			leaving = true;
			root.querySelectorAll( 'video' ).forEach( function ( video ) {
				video.pause();
				video.querySelectorAll( 'source[src]' ).forEach( function ( source ) {
					source.setAttribute( 'data-src', source.getAttribute( 'src' ) );
					source.removeAttribute( 'src' );
				} );
				video.load();
			} );
			layers.forEach( function ( layer ) {
				layer.classList.remove( 'is-playing' );
			} );
		} );

		// Tornando indietro con la pagina ancora in memoria, i video ripartono
		window.addEventListener( 'pageshow', function ( event ) {
			if ( ! event.persisted || ! leaving ) {
				return;
			}

			leaving = false;
			root.querySelectorAll( 'video' ).forEach( function ( video ) {
				video.querySelectorAll( 'source[data-src]' ).forEach( function ( source ) {
					source.setAttribute( 'src', source.getAttribute( 'data-src' ) );
					source.removeAttribute( 'data-src' );
				} );
				video.load();
			} );
			play();
		} );
	}

	document.querySelectorAll( '[data-bg-list]' ).forEach( init );
} )();
