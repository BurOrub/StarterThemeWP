/**
 * Pannello "Contenuto del footer" di Personalizza → Opzioni → Footer (solo admin).
 *
 * Mostra le zone dello stile di footer scelto; in ogni zona si aggiungono, spostano e tolgono i componenti (testo, menu,
 * contatti, social, form, immagine…), ognuno con i suoi campi. Il valore del controllo è un JSON {stile: {zona: [componenti]}}
 * con le sole zone modificate: le altre restano quelle predefinite (vedi inc/footer-builder.php, che fornisce i dati in
 * window.starterFooterBuilder e ripulisce il JSON al salvataggio).
 */
( function ( $, api ) {
	'use strict';

	var cfg = window.starterFooterBuilder;

	if ( ! cfg || ! api ) {
		return;
	}

	var componentKeys = Object.keys( cfg.components );

	// Copia di un valore JSON, per non modificare i dati originali
	function clone( value ) {
		return JSON.parse( JSON.stringify( value ) );
	}

	// Legge il JSON salvato; qualunque cosa non sia un oggetto vale "nessuna modifica"
	function parse( json ) {
		try {
			var data = JSON.parse( json || '{}' );

			return data && typeof data === 'object' && ! Array.isArray( data ) ? data : {};
		} catch ( error ) {
			return {};
		}
	}

	// Componente nuovo con i valori predefiniti del suo tipo
	function makeComponent( type ) {
		var component = { type: type };

		$.each( cfg.components[ type ].fields, function ( key, field ) {
			component[ key ] = typeof field.default !== 'undefined' ? field.default : '';
		} );

		return component;
	}

	// Breve anteprima di un componente per l'intestazione della scheda
	function preview( component ) {
		var text = component.title || component.body || component.lines || component.content || component.links || component.places || '';

		if ( component.type === 'menu' ) {
			var menu = cfg.menus.filter( function ( item ) {
				return String( item.value ) === String( component.menu );
			} )[ 0 ];

			text = component.title || ( menu ? menu.label : '' );
		}

		text = String( text ).replace( /\s+/g, ' ' ).trim();

		return text.length > 28 ? text.slice( 0, 28 ) + '…' : text;
	}

	api.controlConstructor.starter_footer_builder = api.Control.extend( {
		ready: function () {
			var control = this;
			var setting = control.setting;
			var $root = control.container.find( '.starter-fb' );
			var stored = parse( setting.get() );
			var lastJson = setting.get();
			var openState = {};

			// Stile di footer scelto in questo momento
			var currentStyle = function () {
				return api( 'starter_footer_style' ).get();
			};

			// Componenti di una zona: quelli salvati, altrimenti i predefiniti
			var effective = function ( style, slot ) {
				if ( stored[ style ] && Array.isArray( stored[ style ][ slot ] ) ) {
					return stored[ style ][ slot ];
				}

				return ( cfg.defaults[ style ] && cfg.defaults[ style ][ slot ] ) || [];
			};

			// Salva nel controllo (e quindi nell'anteprima)
			var save = function () {
				lastJson = Object.keys( stored ).length ? JSON.stringify( stored ) : '';
				setting.set( lastJson );
			};

			// Modifica una zona: la prima volta la copia dai predefiniti, poi lavora sulla copia
			var mutate = function ( style, slot, change ) {
				stored[ style ] = stored[ style ] || {};

				if ( ! Array.isArray( stored[ style ][ slot ] ) ) {
					stored[ style ][ slot ] = clone( effective( style, slot ) );
				}

				change( stored[ style ][ slot ] );
				save();
			};

			// Mostra o nasconde i campi che dipendono da un altro (es. il titolo solo per certi aspetti)
			var refreshVisibility = function ( $body, component ) {
				$body.find( '.starter-fb-field' ).each( function () {
					var show = $( this ).data( 'show' );
					var visible = true;

					if ( show ) {
						$.each( show, function ( key, values ) {
							visible = visible && values.indexOf( component[ key ] ) !== -1;
						} );
					}

					$( this ).toggle( visible );
				} );
			};

			// Campo "Immagine": scelta dalla libreria media con miniatura
			var imageField = function ( component, key, onChange ) {
				var $wrap = $( '<div class="starter-fb-image">' );
				var $img = $( '<img alt="">' ).hide();
				var $pick = $( '<button type="button" class="button button-small">' );
				var $clear = $( '<button type="button" class="button-link button-link-delete">' ).text( cfg.i18n.remove );

				var showThumb = function ( id ) {
					$img.hide();
					$pick.text( id ? cfg.i18n.change : cfg.i18n.pick );
					$clear.toggle( !! id );

					if ( id && window.wp && wp.media ) {
						var attachment = wp.media.attachment( id );

						attachment.fetch().done( function () {
							var data = attachment.toJSON();

							$img.attr( 'src', data.sizes && data.sizes.thumbnail ? data.sizes.thumbnail.url : data.url ).show();
						} );
					}
				};

				$pick.on( 'click', function () {
					var frame = wp.media( { title: cfg.i18n.pick, library: { type: 'image' }, multiple: false } );

					frame.on( 'select', function () {
						var id = frame.state().get( 'selection' ).first().id;

						onChange( id );
						showThumb( id );
					} );
					frame.open();
				} );

				$clear.on( 'click', function () {
					onChange( 0 );
					showThumb( 0 );
				} );

				showThumb( parseInt( component[ key ], 10 ) || 0 );

				return $wrap.append( $img, $pick, $clear );
			};

			// Un campo del componente, con il suo controllo
			var buildField = function ( component, key, field, onChange ) {
				var $field = $( '<label class="starter-fb-field">' );
				var value = typeof component[ key ] !== 'undefined' ? component[ key ] : '';
				var $input;

				$field.append( $( '<span>' ).text( field.label ) );

				if ( field.show ) {
					$field.data( 'show', field.show );
				}

				if ( field.type === 'image' ) {
					// Un <label> con dentro dei pulsanti li farebbe scattare due volte: qui basta un contenitore
					$field = $( '<div class="starter-fb-field">' ).append( $( '<span>' ).text( field.label ), imageField( component, key, function ( id ) {
						onChange( key, id );
					} ) );

					if ( field.show ) {
						$field.data( 'show', field.show );
					}

					return $field;
				}

				if ( field.type === 'textarea' ) {
					$input = $( '<textarea rows="3">' ).val( value );
				} else if ( field.type === 'select' || field.type === 'menu' ) {
					$input = $( '<select>' );

					var options = field.type === 'menu' ? cfg.menus.map( function ( item ) {
						return [ String( item.value ), item.label ];
					} ) : Object.keys( field.choices ).map( function ( choice ) {
						return [ choice, field.choices[ choice ] ];
					} );

					options.forEach( function ( option ) {
						$input.append( $( '<option>' ).val( option[ 0 ] ).text( option[ 1 ] ) );
					} );

					// Un menu che non esiste più resta comunque selezionabile
					if ( ! options.some( function ( option ) { return option[ 0 ] === String( value ); } ) && value !== '' ) {
						$input.prepend( $( '<option>' ).val( value ).text( value ) );
					}

					$input.val( String( value ) );
				} else {
					$input = $( '<input>' ).attr( 'type', field.type === 'number' ? 'number' : field.type === 'url' ? 'url' : 'text' ).val( value );

					if ( field.type === 'number' ) {
						$input.attr( 'min', 0 );
					}
				}

				if ( field.placeholder ) {
					$input.attr( 'placeholder', field.placeholder );
				}

				$input.on( 'input change', function () {
					onChange( key, $( this ).val() );
				} );

				return $field.append( $input );
			};

			// Scheda di un componente dentro una zona
			var buildComponent = function ( style, slot, index, component, count ) {
				var openKey = style + '|' + slot + '|' + index;
				var $card = $( '<details class="starter-fb-comp">' ).prop( 'open', !! openState[ openKey ] );
				var typeLabel = cfg.components[ component.type ].label;
				var $name = $( '<span class="starter-fb-comp__name">' ).text( typeLabel + ' ' );
				var $preview = $( '<small>' ).text( preview( component ) );
				var $tools = $( '<span class="starter-fb-comp__tools">' );
				var $body = $( '<div class="starter-fb-comp__body">' );

				$card.on( 'toggle', function () {
					openState[ openKey ] = this.open;
				} );

				// Pulsanti su, giù, togli: non devono aprire o chiudere la scheda
				var tool = function ( label, glyph, className, disabled, action ) {
					return $( '<button type="button">' ).addClass( className ).attr( { title: label, 'aria-label': label } ).text( glyph ).prop( 'disabled', disabled ).on( 'click', function ( event ) {
						event.preventDefault();
						event.stopPropagation();
						action();
						render();
					} );
				};

				$tools.append(
					tool( cfg.i18n.up, '↑', '', index === 0, function () {
						mutate( style, slot, function ( list ) {
							list.splice( index - 1, 0, list.splice( index, 1 )[ 0 ] );
						} );
					} ),
					tool( cfg.i18n.down, '↓', '', index === count - 1, function () {
						mutate( style, slot, function ( list ) {
							list.splice( index + 1, 0, list.splice( index, 1 )[ 0 ] );
						} );
					} ),
					tool( cfg.i18n.remove, '✕', 'is-del', false, function () {
						mutate( style, slot, function ( list ) {
							list.splice( index, 1 );
						} );
					} )
				);

				$card.append( $( '<summary>' ).append( $name.append( $preview ), $tools ) );

				// Cambio di tipo: il componente riparte con i valori predefiniti del nuovo tipo (tenendo titolo e testo)
				var $type = $( '<select>' );

				componentKeys.forEach( function ( key ) {
					$type.append( $( '<option>' ).val( key ).text( cfg.components[ key ].label ) );
				} );

				$type.val( component.type ).on( 'change', function () {
					var next = makeComponent( this.value );

					[ 'title', 'body' ].forEach( function ( key ) {
						if ( component[ key ] && typeof next[ key ] !== 'undefined' ) {
							next[ key ] = component[ key ];
						}
					} );
					openState[ openKey ] = true;
					mutate( style, slot, function ( list ) {
						list[ index ] = next;
					} );
					render();
				} );

				$body.append( $( '<label class="starter-fb-field">' ).append( $( '<span>' ).text( cfg.i18n.type ), $type ) );

				var fields = cfg.components[ component.type ].fields;

				if ( ! Object.keys( fields ).length ) {
					$body.append( $( '<p class="starter-fb-hint">' ).text( cfg.i18n.none ) );
				}

				$.each( fields, function ( key, field ) {
					$body.append( buildField( component, key, field, function ( fieldKey, value ) {
						component[ fieldKey ] = value;
						mutate( style, slot, function ( list ) {
							list[ index ][ fieldKey ] = value;
						} );
						$preview.text( preview( component ) );
						refreshVisibility( $body, component );
					} ) );
				} );

				refreshVisibility( $body, component );

				return $card.append( $body );
			};

			// Una zona con i suoi componenti e il menu "Aggiungi"
			var buildSlot = function ( style, slot, label ) {
				var list = effective( style, slot );
				var openKey = style + '|' + slot;
				var $slot = $( '<details class="starter-fb-slot">' ).prop( 'open', !! openState[ openKey ] );
				var names = list.map( function ( component ) {
					return cfg.components[ component.type ] ? cfg.components[ component.type ].label : '';
				} ).join( ', ' );
				var $body = $( '<div class="starter-fb-slot__body">' );
				var $add = $( '<select>' ).append( $( '<option value="">' ).text( cfg.i18n.add ) );

				$slot.on( 'toggle', function () {
					openState[ openKey ] = this.open;
				} );

				$slot.append( $( '<summary>' ).append( $( '<span>' ).text( label ), $( '<small>' ).text( names || cfg.i18n.empty ) ) );

				list.forEach( function ( component, index ) {
					if ( cfg.components[ component.type ] ) {
						$body.append( buildComponent( style, slot, index, component, list.length ) );
					}
				} );

				componentKeys.forEach( function ( key ) {
					$add.append( $( '<option>' ).val( key ).text( cfg.components[ key ].label ) );
				} );

				$add.on( 'change', function () {
					var type = this.value;

					if ( ! type ) {
						return;
					}

					openState[ style + '|' + slot + '|' + list.length ] = true;
					mutate( style, slot, function ( items ) {
						items.push( makeComponent( type ) );
					} );
					render();
				} );

				return $slot.append( $body.append( $add ) );
			};

			// Disegna le zone dello stile in uso
			var render = function () {
				var style = currentStyle();
				var slots = cfg.styles[ style ];

				$root.empty();

				if ( ! slots || Array.isArray( slots ) ) {
					$root.append( $( '<p class="starter-fb-hint">' ).text( cfg.i18n.noStyle ) );

					return;
				}

				$.each( slots, function ( slot, label ) {
					$root.append( buildSlot( style, slot, label ) );
				} );

				$root.append(
					$( '<button type="button" class="button button-link starter-fb-reset">' ).text( cfg.i18n.reset ).on( 'click', function () {
						if ( ! window.confirm( cfg.i18n.confirm ) ) {
							return;
						}

						delete stored[ style ];
						save();
						render();
					} )
				);
			};

			render();

			// Cambio di stile: altre zone. Valore cambiato da fuori (annulla, ripristino): si rilegge.
			api( 'starter_footer_style', function ( styleSetting ) {
				styleSetting.bind( render );
			} );

			// Aprendo la sezione l'anteprima scorre fino al footer, e lo rifà dopo ogni ricaricamento dell'anteprima
			api.section( control.section(), function ( section ) {
				var focusFooter = function () {
					if ( section.expanded() ) {
						api.previewer.send( 'starter-footer-focus' );
					}
				};

				section.expanded.bind( focusFooter );
				api.previewer.bind( 'ready', focusFooter );
			} );

			setting.bind( function ( value ) {
				if ( value !== lastJson ) {
					stored = parse( value );
					lastJson = value;
					render();
				}
			} );
		}
	} );
}( jQuery, wp.customize ) );
