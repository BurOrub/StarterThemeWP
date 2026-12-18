/**
 * Mappa degli immobili (blocco "Immobili — Mappa" e scheda con posizione approssimativa).
 * La libreria (MapLibre, JS/vendor) e le mappe si scaricano solo quando il riquadro sta per comparire.
 * Senza libreria, senza WebGL o se il fornitore non risponde, al posto della mappa c'è l'elenco degli immobili.
 */
( function () {
	'use strict';

	var AREA = 400; // Raggio (m) della zona approssimativa: come in immobili-map.php.
	var NEAR = 46; // Distanza (px) sotto la quale i segnaposti si uniscono in un gruppo.
	var library;

	/* Libreria: una volta sola per pagina, anche con più mappe. */
	function loadLibrary( urls ) {
		if ( ! library ) {
			library = Promise.all( [
				new Promise( function ( done, fail ) {
					var link = document.createElement( 'link' );
					link.rel = 'stylesheet';
					link.href = urls.css;
					link.onload = done;
					link.onerror = fail;
					document.head.appendChild( link );
				} ),
				new Promise( function ( done, fail ) {
					var script = document.createElement( 'script' );
					script.src = urls.js;
					script.onload = done;
					script.onerror = fail;
					document.head.appendChild( script );
				} ),
			] );
		}

		return library;
	}

	function el( tag, className, text ) {
		var node = document.createElement( tag );

		if ( className ) {
			node.className = className;
		}

		if ( undefined !== text ) {
			node.textContent = text;
		}

		return node;
	}

	/* Posizione in pixel sul piano della mappa a un certo zoom. */
	function project( item, zoom ) {
		var size = 512 * Math.pow( 2, zoom );
		var sin = Math.sin( item.lat * Math.PI / 180 );

		return [ ( item.lng + 180 ) / 360 * size, ( 0.5 - Math.log( ( 1 + sin ) / ( 1 - sin ) ) / ( 4 * Math.PI ) ) * size ];
	}

	/* Cerchio di AREA metri attorno a un punto. */
	function circle( item, color ) {
		var ring = [];
		var i, angle;

		for ( i = 0; i <= 48; i++ ) {
			angle = i / 48 * 2 * Math.PI;
			ring.push( [
				item.lng + AREA * Math.sin( angle ) / ( 111320 * Math.cos( item.lat * Math.PI / 180 ) ),
				item.lat + AREA * Math.cos( angle ) / 111320,
			] );
		}

		return { type: 'Feature', properties: { color: color || '' }, geometry: { type: 'Polygon', coordinates: [ ring ] } };
	}

	function init( root ) {
		var config = JSON.parse( root.querySelector( '[data-imm-map-data]' ).textContent );
		var canvas = root.querySelector( '[data-imm-map-canvas]' );
		var empty = root.querySelector( '[data-imm-map-empty]' );
		var count = root.querySelector( '[data-imm-map-count]' );
		var buttons = Array.prototype.slice.call( root.querySelectorAll( '[data-imm-map-term]' ) );
		var selects = Array.prototype.slice.call( root.querySelectorAll( '[data-imm-map-select]' ) );
		var texts = config.texts;
		var still = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var term = '';
		var shown = config.items;
		var markers = {};
		var map, popup;

		function total( n ) {
			return 0 === n ? texts.none : 1 === n ? texts.one : texts.many.replace( '%d', n );
		}

		function has( item, taxonomy, slug ) {
			return ! slug || ( item.terms[ taxonomy ] || [] ).indexOf( slug ) > -1;
		}

		function inSelects( item ) {
			return selects.every( function ( select ) {
				return has( item, select.dataset.immMapSelect, select.value );
			} );
		}

		/* ---------------------------------------------------------- segnaposti */

		/* Colore di un immobile: quello della sua categoria nel filtro principale. */
		function colorOf( item ) {
			var slugs = item.terms[ config.main ] || [];
			var i;

			for ( i = 0; i < slugs.length; i++ ) {
				if ( config.colors[ slugs[ i ] ] ) {
					return config.colors[ slugs[ i ] ];
				}
			}

			return '';
		}

		function labelOf( item ) {
			var slugs = item.terms[ config.main ] || [];

			return slugs.map( function ( slug ) {
				return config.labels[ slug ] || '';
			} ).filter( Boolean )[ 0 ] || '';
		}

		function groups() {
			var zoom = map.getZoom();
			var list = [];

			shown.forEach( function ( item ) {
				var xy = project( item, zoom );
				var near = config.cluster && list.filter( function ( group ) {
					return Math.hypot( group.xy[ 0 ] - xy[ 0 ], group.xy[ 1 ] - xy[ 1 ] ) < NEAR;
				} )[ 0 ];

				if ( near ) {
					near.items.push( item );
				} else {
					list.push( { xy: xy, items: [ item ] } );
				}
			} );

			return list;
		}

		function boundsOf( items ) {
			var bounds = new window.maplibregl.LngLatBounds();

			items.forEach( function ( item ) {
				// Di una zona approssimativa si inquadra tutto il cerchio.
				( item.approx ? circle( item ).geometry.coordinates[ 0 ] : [ [ item.lng, item.lat ] ] ).forEach( function ( point ) {
					bounds.extend( point );
				} );
			} );

			return bounds;
		}

		function average( items, key ) {
			return items.reduce( function ( sum, item ) {
				return sum + item[ key ];
			}, 0 ) / items.length;
		}

		function makeMarker( items ) {
			var one = 1 === items.length ? items[ 0 ] : null;
			var button = el( 'button', one ? 'imm-map__pin' + ( one.approx ? ' is-area' : '' ) : 'imm-map__group', one ? undefined : String( items.length ) );
			var lngLat = [ average( items, 'lng' ), average( items, 'lat' ) ];
			var color = one && colorOf( one );

			button.type = 'button';
			button.setAttribute( 'aria-label', one ? [ one.title, labelOf( one ), one.price ].filter( Boolean ).join( ', ' ) : total( items.length ) );

			if ( color ) {
				button.style.setProperty( '--imm-map-color', color );
			}

			button.addEventListener( 'click', function ( event ) {
				var spots;

				event.stopPropagation();

				if ( one ) {
					open( items, lngLat, button );
					return;
				}

				// Stesso edificio: nemmeno lo zoom massimo li separa, quindi si apre l'elenco.
				spots = items.map( function ( item ) {
					return project( item, 17 );
				} );

				if ( spots.every( function ( xy ) {
					return Math.hypot( xy[ 0 ] - spots[ 0 ][ 0 ], xy[ 1 ] - spots[ 0 ][ 1 ] ) < NEAR;
				} ) ) {
					open( items, lngLat, button );
				} else {
					frame( items, 17 );
				}
			} );

			return new window.maplibregl.Marker( { element: button, anchor: one && ! one.approx ? 'bottom' : 'center' } ).setLngLat( lngLat ).addTo( map );
		}

		function draw() {
			var next = {};

			if ( ! config.single ) {
				groups().forEach( function ( group ) {
					var key = group.items.map( function ( item ) {
						return item.id;
					} ).join( '-' );

					next[ key ] = markers[ key ] || makeMarker( group.items );
				} );
			}

			Object.keys( markers ).forEach( function ( key ) {
				if ( ! next[ key ] ) {
					markers[ key ].remove();
				}
			} );

			markers = next;
		}

		function drawAreas() {
			var source = map.getSource( 'imm-areas' );

			if ( source ) {
				source.setData( { type: 'FeatureCollection', features: shown.filter( function ( item ) {
					return item.approx;
				} ).map( function ( item ) {
					return circle( item, colorOf( item ) );
				} ) } );
			}
		}

		/* ---------------------------------------------------------- scheda con le informazioni */

		function card( item ) {
			var link = el( 'a', 'imm-map__card' );
			var image, body, label;

			link.href = item.url;

			if ( item.image ) {
				image = el( 'img' );
				image.src = item.image;
				image.alt = '';
				link.appendChild( image );
			}

			body = el( 'span', 'imm-map__card-body' );
			label = labelOf( item );

			if ( label ) {
				label = el( 'span', 'imm-map__card-label', label );
				label.style.setProperty( '--imm-map-color', colorOf( item ) );
				body.appendChild( label );
			}

			body.appendChild( el( 'strong', 'imm-map__card-title', item.title ) );

			[ [ 'place', item.approx ? [ item.zone, texts.approx ].filter( Boolean ).join( ' · ' ) : item.address || item.zone ], [ 'facts', item.facts ], [ 'price', item.price ] ].forEach( function ( row ) {
				if ( row[ 1 ] ) {
					body.appendChild( el( 'span', 'imm-map__card-' + row[ 0 ], row[ 1 ] ) );
				}
			} );

			body.appendChild( el( 'span', 'imm-map__card-more', texts.view ) );
			link.appendChild( body );

			return link;
		}

		function open( items, lngLat, button ) {
			var box = el( 'div', 'imm-map__cards' + ( items.length > 1 ? ' is-list' : '' ) );

			closePopup();
			items.forEach( function ( item ) {
				box.appendChild( card( item ) );
			} );

			popup = new window.maplibregl.Popup( { className: 'imm-map__popup', maxWidth: 'none', anchor: 'bottom', offset: button.classList.contains( 'imm-map__pin' ) && ! button.classList.contains( 'is-area' ) ? 42 : 20 } )
				.setLngLat( lngLat )
				.setDOMContent( box )
				.addTo( map );
			popup.on( 'close', function () {
				button.classList.remove( 'is-active' );

				// Da tastiera il focus torna al segnaposto.
				if ( document.activeElement === document.body && button.isConnected ) {
					button.focus( { preventScroll: true } );
				}
			} );
			button.classList.add( 'is-active' );

			// Il riquadro sta tutto dentro la mappa.
			map.easeTo( { center: lngLat, offset: [ 0, popup.getElement().offsetHeight / 2 + 10 ], duration: still ? 0 : 500 } );
		}

		function closePopup() {
			if ( popup ) {
				popup.remove();
				popup = null;
			}
		}

		/* ---------------------------------------------------------- inquadratura e filtri */

		function padding() {
			return canvas.clientWidth < 600 ? { top: 70, right: 40, bottom: 50, left: 40 } : { top: 90, right: 80, bottom: 70, left: 80 };
		}

		function frame( items, maxZoom ) {
			if ( items.length ) {
				map.fitBounds( boundsOf( items ), { padding: padding(), maxZoom: maxZoom || 14, duration: still ? 0 : 700 } );
			}
		}

		function filter() {
			var base = config.items.filter( inSelects );

			shown = base.filter( function ( item ) {
				return has( item, config.main, term );
			} );

			buttons.forEach( function ( button ) {
				var slug = button.dataset.immMapTerm;
				var number = base.filter( function ( item ) {
					return has( item, config.main, slug );
				} ).length;

				button.setAttribute( 'aria-pressed', String( slug === term ) );
				button.querySelector( '[data-imm-map-number]' ).textContent = number;
			} );

			if ( count ) {
				count.textContent = total( shown.length );
			}

			if ( map ) {
				empty.hidden = shown.length > 0;
				closePopup();
				draw();
				drawAreas();
				frame( shown );
			} else {
				filterList();
			}
		}

		/* Elenco di riserva: segue i filtri come la mappa. */
		function filterList() {
			Array.prototype.forEach.call( root.querySelectorAll( '.imm-map__list li' ), function ( row, i ) {
				row.hidden = shown.indexOf( config.items[ i ] ) < 0;
			} );
		}

		buttons.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				term = button.dataset.immMapTerm === term ? '' : button.dataset.immMapTerm;
				filter();
			} );
		} );

		selects.forEach( function ( select ) {
			select.addEventListener( 'change', filter );
		} );

		/* ---------------------------------------------------------- avvio */

		function fallback() {
			var template = root.querySelector( '[data-imm-map-fallback]' );

			if ( map ) {
				map.remove();
				map = null;
			}

			root.classList.add( 'is-fallback' );
			canvas.hidden = true;

			if ( template ) {
				template.parentNode.appendChild( template.content.cloneNode( true ) );
				filterList();
			}
		}

		function start() {
			var gl = window.maplibregl;
			var loaded = false;
			var timer;

			map = new gl.Map( {
				container: canvas,
				style: config.style,
				bounds: boundsOf( shown.length ? shown : config.items ),
				fitBoundsOptions: { padding: padding(), maxZoom: 14 },
				maxZoom: 18,
				dragRotate: false,
				pitchWithRotate: false,
				touchPitch: false,
				cooperativeGestures: true,
				attributionControl: { compact: canvas.clientWidth < 600 },
				locale: {
					'AttributionControl.ToggleAttribution': texts.attribution,
					'CooperativeGesturesHandler.WindowsHelpText': texts.ctrl,
					'CooperativeGesturesHandler.MacHelpText': texts.cmd,
					'CooperativeGesturesHandler.MobileHelpText': texts.touch,
					'FullscreenControl.Enter': texts.fullscreen,
					'FullscreenControl.Exit': texts.exit,
					'NavigationControl.ZoomIn': texts.zoomIn,
					'NavigationControl.ZoomOut': texts.zoomOut,
					'Popup.Close': texts.close,
				},
			} );
			map.touchZoomRotate.disableRotation();
			map.keyboard.disableRotation();
			map.addControl( new gl.NavigationControl( { showCompass: false } ), 'top-right' );

			if ( ! config.single ) {
				map.addControl( new gl.FullscreenControl( { container: canvas.parentNode } ), 'top-right' );
			}

			// Solo se lo stile non arriva: un singolo riquadro mancante non spegne la mappa.
			timer = setTimeout( function () {
				if ( ! loaded ) {
					fallback();
				}
			}, 12000 );

			map.on( 'error', function () {
				if ( map && ! loaded && ! map.getStyle() ) {
					clearTimeout( timer );
					fallback();
				}
			} );

			map.on( 'style.load', function () {
				var color = [ 'case', [ '!=', [ 'get', 'color' ], '' ], [ 'get', 'color' ], getComputedStyle( root ).getPropertyValue( '--imm-map-area' ).trim() || '#333333' ];
				var lang = ( document.documentElement.lang || 'it' ).slice( 0, 2 );

				loaded = true;
				clearTimeout( timer );
				// Nomi dei luoghi nella lingua della pagina (gli stili pronti li danno in inglese).
				map.getStyle().layers.forEach( function ( layer ) {
					if ( layer.layout && JSON.stringify( layer.layout[ 'text-field' ] || '' ).indexOf( 'name_en' ) > -1 ) {
						map.setLayoutProperty( layer.id, 'text-field', [ 'coalesce', [ 'get', 'name:' + lang ], [ 'get', 'name:latin' ], [ 'get', 'name' ] ] );
					}
				} );
				map.addSource( 'imm-areas', { type: 'geojson', data: { type: 'FeatureCollection', features: [] } } );
				map.addLayer( { id: 'imm-areas-fill', type: 'fill', source: 'imm-areas', paint: { 'fill-color': color, 'fill-opacity': 0.16 } } );
				map.addLayer( { id: 'imm-areas-line', type: 'line', source: 'imm-areas', paint: { 'line-color': color, 'line-width': 1.5 } } );
				drawAreas();
			} );

			map.on( 'zoomend', draw );
			draw();
			root.classList.add( 'is-ready' );
		}

		function boot() {
			loadLibrary( config.library ).then( start ).catch( fallback );
		}

		if ( ! ( 'IntersectionObserver' in window ) ) {
			boot();
			return;
		}

		new IntersectionObserver( function ( entries, observer ) {
			if ( entries.some( function ( entry ) {
				return entry.isIntersecting;
			} ) ) {
				observer.disconnect();
				boot();
			}
		}, { rootMargin: '300px' } ).observe( canvas );
	}

	Array.prototype.forEach.call( document.querySelectorAll( '[data-imm-map]' ), init );
}() );
