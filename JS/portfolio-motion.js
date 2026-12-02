/**
 * Slider del portfolio (blocco "Elenco progetti", visualizzazione "Slider"): movimento con GSAP + ScrollTrigger.
 * Caricato solo nelle pagine che hanno il blocco (starter_portfolio_motion_assets() in inc/portfolio.php).
 *
 * Le sezioni sono "appiccicate" in CSS (position: sticky): scorrono con la pagina e si fermano in cima, e la successiva sale e le copre. Qui si anima solo
 * l'aspetto di quella coperta, legato allo scroll (scrub): niente scatti, niente scroll-snap, la navigazione resta quella normale. Se lo scroll fluido del tema
 * (Lenis) è attivo, ScrollTrigger lo segue.
 *   - ".project-stack"      (card sovrapposte): la card coperta si rimpicciolisce, si sfoca e sfuma.
 *   - ".project-carousel--fx" (carosello animato): parallasse, card che si rimpiccioliscono ai bordi e inclinazione elastica in base alla velocità.
 *   - ".project-hscreen" (schermo intero orizzontale): la pagina scrolla in verticale e le sezioni vanno di lato (pin).
 *   - ".project-pslider" (slider con pannello): una slide alla volta con frecce, numero e transizioni.
 *   - ".project-hcar" (carosello che scorre con la pagina): pin e card di lato.
 *   - ".project-fullscreen" (schermo intero):   la sezione coperta si scurisce, l'immagine scorre più piano (parallasse) e i testi salgono e sfumano;
 *                                               nella sezione che arriva i testi entrano dal basso.
 * Il video del progetto parte quando la sezione/card è quella in vista.
 */
( function () {
	'use strict';

	if ( 'undefined' === typeof window.gsap || 'undefined' === typeof window.ScrollTrigger ) {
		return;
	}

	var gsap = window.gsap;
	var ScrollTrigger = window.ScrollTrigger;
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	gsap.registerPlugin( ScrollTrigger );

	/** Lenis (scroll fluido del tema) e ScrollTrigger devono parlare tra loro: a ogni passo di Lenis ScrollTrigger si aggiorna. */
	function followLenis() {
		if ( window.starterLenis && ! followLenis.done ) {
			followLenis.done = true;
			window.starterLenis.on( 'scroll', ScrollTrigger.update );
			ScrollTrigger.refresh();
		}
	}

	/** Video: parte quello della sezione "corrente" (indice dato) e si fermano gli altri. */
	function playOnly( videos, current ) {
		videos.forEach( function ( video, i ) {
			if ( ! video ) {
				return;
			}

			if ( i === current && ! reduce ) {
				var promise = video.play();

				if ( promise && promise.catch ) {
					promise.catch( function () {} );
				}
			} else if ( ! video.paused ) {
				video.pause();
			}
		} );
	}

	/** Card sovrapposte: la card coperta dalla successiva si rimpicciolisce, si sfoca e sfuma. */
	function initStack( stack ) {
		var slides = gsap.utils.toArray( stack.querySelectorAll( '.project-slide' ) );

		if ( slides.length < 2 ) {
			return;
		}

		var inners = slides.map( function ( slide ) {
			return slide.firstElementChild;
		} );
		var videos = slides.map( function ( slide ) {
			return slide.querySelector( '.project-slide__video' );
		} );
		var stick = function () {
			return parseFloat( window.getComputedStyle( slides[ 0 ] ).top ) || 0;
		};
		var step = function () {
			return slides[ 0 ].offsetHeight + ( parseFloat( window.getComputedStyle( slides[ 0 ] ).marginBottom ) || 0 );
		};

		var lastIndex = -1;
		var tl = gsap.timeline( { defaults: { ease: 'none' } } );

		if ( ! reduce ) {
			inners.forEach( function ( inner, i ) {
				if ( i === inners.length - 1 ) {
					return;
				}

				tl.fromTo( inner,
					{ scale: 1, filter: 'blur(0px)', opacity: 1 },
					{ scale: 0.9, filter: 'blur(8px)', opacity: 0.55, duration: 1, immediateRender: false, force3D: true },
					i
				);
			} );
		} else {
			tl.to( {}, { duration: inners.length - 1 } );
		}

		ScrollTrigger.create( {
			trigger: stack,
			start: function () {
				return 'top ' + stick() + 'px';
			},
			end: function () {
				return '+=' + ( slides.length - 1 ) * step();
			},
			animation: tl,
			scrub: window.starterLenis ? true : 0.5,
			invalidateOnRefresh: true,
			onUpdate: function ( self ) {
				var current = Math.round( self.progress * ( slides.length - 1 ) );

				if ( lastIndex !== current ) {
					lastIndex = current;
					playOnly( videos, current );
				}

				// La card completamente coperta non si disegna
				inners.forEach( function ( inner, i ) {
					var covered = i < current && i < slides.length - 1 && self.progress * ( slides.length - 1 ) >= i + 0.995;

					if ( inner.dataset.covered !== ( covered ? '1' : '' ) ) {
						inner.dataset.covered = covered ? '1' : '';
						inner.style.visibility = covered ? 'hidden' : '';
					}
				} );
			}
		} );

		playOnly( videos, 0 );
	}

	/** Sezioni a schermo intero: parallasse, velo e testi legati allo scroll. */
	function initFullscreen( box ) {
		var slides = gsap.utils.toArray( box.querySelectorAll( '.project-fslide' ) );

		if ( slides.length < 2 ) {
			return;
		}

		var medias = slides.map( function ( slide ) {
			return slide.querySelector( '.project-slide__media' );
		} );
		var shades = slides.map( function ( slide ) {
			return slide.querySelector( '.project-fslide__shade' );
		} );
		var texts = slides.map( function ( slide ) {
			return slide.querySelectorAll( '.project-slide__cats, .project-card__titles > *' );
		} );
		var videos = slides.map( function ( slide ) {
			return slide.querySelector( '.project-slide__video' );
		} );

		var lastIndex = -1;
		var tl = gsap.timeline( { defaults: { ease: 'none' } } );

		if ( ! reduce ) {
			slides.forEach( function ( slide, i ) {
				// La sezione coperta dalla successiva: velo scuro, immagine che sale piano, testi che salgono e sfumano
				if ( i < slides.length - 1 ) {
					tl.fromTo( shades[ i ], { opacity: 0 }, { opacity: 0.65, duration: 1, immediateRender: false }, i );
					tl.fromTo( medias[ i ], { yPercent: 0 }, { yPercent: -9, duration: 1, immediateRender: false, force3D: true }, i );
					tl.fromTo( texts[ i ], { y: 0, opacity: 1 }, { y: -70, opacity: 0, duration: 0.7, immediateRender: false }, i );
				}

				// La sezione che arriva: l'immagine "rincorre" lo scroll e i testi entrano dal basso
				if ( i > 0 ) {
					tl.fromTo( medias[ i ], { yPercent: 9 }, { yPercent: 0, duration: 1, immediateRender: false, force3D: true }, i - 1 );
					tl.fromTo( texts[ i ], { y: 60, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6, immediateRender: false }, i - 1 + 0.4 );
				}
			} );
		} else {
			tl.to( {}, { duration: slides.length - 1 } );
		}

		ScrollTrigger.create( {
			trigger: box,
			start: 'top top',
			end: 'bottom bottom',
			animation: tl,
			scrub: window.starterLenis ? true : 0.5,
			invalidateOnRefresh: true,
			onUpdate: function ( self ) {
				var current = Math.round( self.progress * ( slides.length - 1 ) );

				if ( lastIndex !== current ) {
					lastIndex = current;
					playOnly( videos, current );
				}
			}
		} );

		playOnly( videos, 0 );
	}

	/**
	 * Carosello animato (".project-carousel--fx"): mentre si scorre di lato l'immagine di ogni card scorre in senso opposto (parallasse), le card verso i bordi si
	 * rimpiccioliscono e sfumano un poco, e tutte si inclinano leggermente in base alla velocità (effetto "elastico" che si ricompone quando ci si ferma).
	 * All'arrivo nella pagina le card entrano da destra una dopo l'altra. Lo scorrimento è quello normale della barra (dito, trackpad, trascinamento, pallini).
	 */
	function initCarouselFx( car ) {
		if ( reduce ) {
			return;
		}

		var track = car.querySelector( '.project-carousel__track' );
		var items = gsap.utils.toArray( car.querySelectorAll( '.project-carousel__item' ) );

		if ( ! track || ! items.length ) {
			return;
		}

		var imgs;
		var shiftSet;
		var itemSet;
		var rev = null;

		// Le card si raccolgono di nuovo quando lo script del tema aggiunge o toglie le copie del giro continuo (data-rev sul carosello)
		function collect() {
			rev = car.dataset.rev;
			items = gsap.utils.toArray( car.querySelectorAll( '.project-carousel__item' ) );
			imgs = items.map( function ( item ) {
				return item.querySelector( '.project-card__media img' );
			} );
			shiftSet = imgs.map( function ( img ) {
				return img ? gsap.quickSetter( img, 'x', 'px' ) : null;
			} );
			itemSet = items.map( function ( item ) {
				return {
					scale: gsap.quickSetter( item, 'scale' ),
					skew: gsap.quickSetter( item, 'skewX', 'deg' ),
					alpha: gsap.quickSetter( item, 'opacity' )
				};
			} );

			// L'immagine è un po' più grande della card, per poter scorrere senza lasciare spazi
			gsap.set( imgs.filter( Boolean ), { scale: 1.22 } );
		}

		collect();

		var last = track.scrollLeft;
		var velocity = 0;
		var visible = true;

		function tick() {
			if ( rev !== car.dataset.rev ) {
				collect();
				tick.settled = false;
			}

			var x = track.scrollLeft;
			var delta = x - last;

			// Un salto grande è il rientro invisibile del giro continuo (non uno scorrimento): non deve inclinare le card
			if ( Math.abs( delta ) > ( track.clientWidth || 1 ) * 0.9 ) {
				delta = 0;
				velocity = 0;
			}

			last = x;
			velocity += ( delta - velocity ) * 0.18;

			if ( ! visible || ( Math.abs( delta ) < 0.01 && Math.abs( velocity ) < 0.02 && tick.settled ) ) {
				return;
			}

			tick.settled = Math.abs( delta ) < 0.01 && Math.abs( velocity ) < 0.02;

			var skew = gsap.utils.clamp( -6, 6, -velocity * 0.28 );
			var width = track.clientWidth || 1;
			var center = x + width / 2;

			items.forEach( function ( item, i ) {
				var t = ( item.offsetLeft + item.offsetWidth / 2 - center ) / width; // 0 al centro, ±0,5 ai bordi
				var edge = Math.min( 1, Math.abs( t ) * 2 );

				if ( shiftSet[ i ] ) {
					shiftSet[ i ]( -t * item.offsetWidth * 0.32 );
				}

				itemSet[ i ].scale( 1 - edge * 0.07 );
				itemSet[ i ].alpha( 1 - edge * 0.3 );
				itemSet[ i ].skew( skew );
			} );
		}

		gsap.ticker.add( tick );

		ScrollTrigger.create( {
			trigger: car,
			start: 'top bottom',
			end: 'bottom top',
			onToggle: function ( self ) {
				visible = self.isActive;
				tick.settled = false;
			}
		} );

		// Ingresso: le card arrivano da destra una dopo l'altra
		gsap.from( items.map( function ( item ) {
			return item.querySelector( '.project-card' );
		} ).filter( Boolean ), {
			x: 90,
			opacity: 0,
			duration: 1,
			ease: 'power3.out',
			stagger: 0.09,
			scrollTrigger: { trigger: car, start: 'top 85%', once: true }
		} );
	}

	/** Scritta "scorri in giù" (tablet e telefono): compare quando la pagina si ferma sul blocco che scorre di lato e sparisce a fine scorrimento. */
	function makeHint( root ) {
		var el = root.querySelector( '.project-scrollhint' );
		var shown = false;

		return function ( show ) {
			if ( ! el || show === shown ) {
				return;
			}

			shown = show;
			gsap.to( el, { opacity: show ? 1 : 0, y: show ? 0 : 10, duration: 0.5, ease: 'power2.out', overwrite: true } );
		};
	}

	/**
	 * Slider a schermo intero orizzontale (".project-hscreen"): la sezione si ferma in cima e, mentre si scrolla in verticale, la fila di sezioni va di lato fino all'ultima;
	 * poi la pagina riprende il verticale. Dentro ogni sezione l'immagine scorre più piano (parallasse) e i testi entrano e sfumano. Con "riduci animazioni" resta la fila scorrevole a mano.
	 */
	function initHorizontalScreen( box ) {
		var track = box.querySelector( '.project-hscreen__track' );
		var slides = gsap.utils.toArray( box.querySelectorAll( '.project-hslide' ) );

		if ( reduce || ! track || slides.length < 2 ) {
			return;
		}

		var n = slides.length;
		var medias = slides.map( function ( slide ) {
			return slide.querySelector( '.project-slide__media' );
		} );
		var texts = slides.map( function ( slide ) {
			return slide.querySelectorAll( '.project-slide__cats, .project-card__titles > *' );
		} );
		var videos = slides.map( function ( slide ) {
			return slide.querySelector( '.project-slide__video' );
		} );
		var lastIndex = -1;
		var rest = 0; // sezione su cui la pagina si è fermata l'ultima volta
		var hint = makeHint( box );
		var userScrolled = false; // il posizionamento automatico parte solo dopo che l'utente ha scrollato (non al caricamento della pagina, nemmeno se il browser ripristina lo scroll)

		[ 'wheel', 'touchstart', 'keydown', 'mousedown' ].forEach( function ( type ) {
			window.addEventListener( type, function () {
				userScrolled = true;
			}, { once: true, passive: true } );
		} );

		box.classList.add( 'is-pinned' );

		// Tempo della timeline = numero di schermate percorse: la sezione i è ferma al tempo i
		var tl = gsap.timeline( { defaults: { ease: 'none' } } );

		tl.to( track, { x: function () {
			return -( n - 1 ) * box.clientWidth;
		}, duration: n - 1 }, 0 );

		slides.forEach( function ( slide, i ) {
			// Parallasse dell'immagine (i testi non seguono lo scroll: compaiono da soli all'arrivo della sezione, vedi showTexts)
			if ( i > 0 ) {
				tl.fromTo( medias[ i ], { xPercent: 7 }, { xPercent: 0, duration: 1, immediateRender: false, force3D: true }, i - 1 );
			}

			if ( i < n - 1 ) {
				tl.fromTo( medias[ i ], { xPercent: 0 }, { xPercent: -7, duration: 1, immediateRender: false, force3D: true }, i );
			}
		} );

		var main = ScrollTrigger.create( {
			trigger: box,
			start: 'top top',
			end: function () {
				return '+=' + ( n - 1 ) * box.clientWidth;
			},
			pin: true,
			pinSpacing: true,
			anticipatePin: 1,
			animation: tl,
			scrub: window.starterLenis ? true : 0.6,
			invalidateOnRefresh: true,
			// Quando ci si ferma, anche un po' oltre, la sezione più vicina si posiziona da sola a inizio schermo
			snap: {
				snapTo: function ( value ) {
					if ( ! userScrolled ) {
						return value;
					}

					// Verso la sezione più vicina, ma già dopo il 20% oltre la sezione di partenza (rest) si va alla successiva: anche uno scorrimento breve la sposta, tornando indietro vale lo stesso.
					// Il verso si ricava dallo spostamento rispetto alla sezione di partenza, non dall'ultimo movimento (con lo scroll fluido c'è un piccolo rimbalzo all'indietro).
					var f = value * ( n - 1 );

					if ( Math.abs( f - rest ) > 2.5 ) {
						rest = Math.round( f );
					}

					var target = f >= rest ? Math.ceil( f - 0.2 ) : Math.floor( f + 0.2 );

					return Math.max( 0, Math.min( n - 1, target ) ) / ( n - 1 );
				},
				duration: { min: 0.25, max: 0.7 },
				delay: 0.12,
				ease: 'power2.inOut',
				onComplete: function ( self ) {
					rest = Math.round( self.progress * ( n - 1 ) );
				}
			},
			onUpdate: function ( self ) {
				var current = Math.round( self.progress * ( n - 1 ) );

				if ( lastIndex !== current ) {
					lastIndex = current;
					playOnly( videos, current );
				}

				syncHint();
				showTexts();
			},
			onToggle: function () {
				syncHint();
				showTexts();
			}
		} );

		// Testi: di base trasparenti. Compaiono (dissolvenza + leggero movimento verso l'interno) quando la sezione che sta arrivando è visibile per metà, senza aspettare che sia ferma;
		// sfumano in fretta appena la sezione in posizione riparte. Non seguono lo scroll, quindi non "scattano" mentre la fila si muove.
		var shown = -1; // sezione di cui si vedono i testi
		var shownSettled = false; // la sezione mostrata è già arrivata in posizione (da lì, se riparte, i testi sfumano)
		var nearest = 0;

		// Tutti i testi trasparenti tranne quelli della prima sezione, già visibili (anche prima che la pagina si fermi sul blocco)
		gsap.set( gsap.utils.toArray( box.querySelectorAll( '.project-hslide:not(:first-child) :is(.project-slide__cats, .project-card__titles > *)' ) ), { opacity: 0 } );
		gsap.set( texts[ 0 ], { opacity: 1, x: 0 } );
		shown = 0;
		shownSettled = true;

		function showTexts() {
			var y = main.scroll();
			var t = Math.max( 0, Math.min( n - 1, ( y - main.start ) / ( main.end - main.start ) * ( n - 1 ) ) );
			var index = Math.round( t );
			var settled = Math.abs( t - index ) < 0.05;
			var want = shown;

			if ( y < main.start - 2 ) {
				want = 0; // prima di arrivare al blocco si vede la prima sezione con i suoi testi
			} else if ( index !== nearest ) {
				// La sezione che arriva ha superato il 50%: i suoi testi appaiono
				nearest = index;
				want = index;
				shownSettled = settled;
			} else if ( settled ) {
				want = index;
				shownSettled = true;
			} else if ( shown >= 0 && shownSettled ) {
				// La sezione era ferma in posizione e riparte: i testi sfumano subito
				want = -1;
			}

			if ( want === shown ) {
				return;
			}

			if ( shown >= 0 ) {
				gsap.to( texts[ shown ], { opacity: 0, x: -40, duration: 0.3, ease: 'power2.in', overwrite: true } );
			}

			if ( want >= 0 ) {
				gsap.fromTo( texts[ want ], { opacity: 0, x: 70 }, { opacity: 1, x: 0, duration: 0.9, ease: 'power3.out', stagger: 0.09, delay: 0.05, overwrite: true } );
			}

			shown = want;
		}

		// La scritta si vede dalla fermata della pagina sul blocco (anche esattamente a inizio) fino alla fine dello scorrimento
		function syncHint() {
			var y = main.scroll();

			hint( y >= main.start - 2 && y <= main.start + ( main.end - main.start ) * 0.96 );
		}

		// Arrivando dall'alto: quando l'immagine è visibile per almeno l'80% e ci si ferma, la sezione si posiziona da sola a inizio schermo. Solo scendendo e solo dopo uno scroll dell'utente:
		// risalendo (o all'apertura della pagina) non c'è nessun riposizionamento.
		var approachProgress = 0;
		var approachDown = false;
		var settleTimer = 0;

		// Il riposizionamento si fa con lo scroll fluido del tema (Lenis) se c'è: lo snap di ScrollTrigger e Lenis si contrastano e la pagina rimbalzerebbe indietro
		function settleToStart() {
			if ( ! ( userScrolled && approachDown && approachProgress > 0 && approachProgress < 1 ) ) {
				return;
			}

			if ( window.starterLenis ) {
				window.starterLenis.scrollTo( main.start, { duration: 0.8, easing: function ( t ) {
					return 1 - Math.pow( 1 - t, 3 );
				} } );
			} else {
				window.scrollTo( { top: main.start, behavior: 'smooth' } );
			}
		}

		ScrollTrigger.create( {
			trigger: box,
			start: 'top 20%',
			end: 'top top',
			onUpdate: function ( self ) {
				if ( self.progress > approachProgress + 0.002 ) {
					approachDown = true;
				} else if ( self.progress < approachProgress - 0.02 ) {
					approachDown = false;
				}

				approachProgress = self.progress;
				syncHint();
				showTexts();

				window.clearTimeout( settleTimer );
				settleTimer = window.setTimeout( settleToStart, 240 ); // a scorrimento fermo
			}
		} );

		playOnly( videos, 0 );
	}

	/**
	 * Slider con pannello (".project-pslider"): una slide alla volta. La nuova entra di lato sopra la precedente, che arretra e si scurisce; l'immagine di sfondo scorre
	 * in senso opposto e il pannello sale dal basso; il numero in basso a destra "rotola". Frecce, tastiera e swipe (touch). Il video della slide attiva è in riproduzione.
	 */
	function initPanelSlider( box ) {
		var slides = gsap.utils.toArray( box.querySelectorAll( '.project-pslide' ) );

		if ( slides.length < 2 ) {
			playOnly( slides.map( function ( slide ) {
				return slide.querySelector( '.project-pslide__video' );
			} ), 0 );

			return;
		}

		var videos = slides.map( function ( slide ) {
			return slide.querySelector( '.project-pslide__video' );
		} );
		var roll = box.querySelector( '.project-pslider__roll' );
		var current = 0;
		var busy = false;
		var duration = reduce ? 0.01 : 1.15;

		function pad( n ) {
			return ( n < 10 ? '0' : '' ) + n;
		}

		function go( target, dir ) {
			if ( busy || target === current ) {
				return;
			}

			busy = true;

			var from = slides[ current ];
			var to = slides[ target ];
			var toBg = to.querySelector( '.project-panel__bg' );
			var fromBg = from.querySelector( '.project-panel__bg' );
			var toBox = to.querySelector( '.project-panel__box' );
			var fromBox = from.querySelector( '.project-panel__box' );
			var fromShade = from.querySelector( '.project-panel__shade' );
			var oldNum = roll.querySelector( '.project-pslider__num' );
			var newNum = oldNum.cloneNode( false );

			newNum.textContent = pad( target + 1 );
			roll.appendChild( newNum );
			gsap.set( newNum, { position: 'absolute', top: 0, left: 0, yPercent: 100 * dir } );

			gsap.set( to, { visibility: 'visible', zIndex: 3, xPercent: 100 * dir } );
			gsap.set( toBg, { xPercent: -22 * dir } );
			gsap.set( toBox, { y: 40, opacity: 0 } );
			from.style.zIndex = 2;

			var tl = gsap.timeline( {
				defaults: { ease: 'power3.inOut', duration: duration },
				onComplete: function () {
					from.classList.remove( 'is-active' );
					gsap.set( from, { clearProps: 'all' } );
					gsap.set( [ fromBg, fromBox, fromShade ], { clearProps: 'all' } );
					from.style.visibility = '';
					to.classList.add( 'is-active' );
					gsap.set( to, { clearProps: 'xPercent,zIndex' } );
					gsap.set( toBg, { clearProps: 'all' } );
					gsap.set( toBox, { clearProps: 'all' } );
					oldNum.remove();
					gsap.set( newNum, { clearProps: 'all' } );
					current = target;
					busy = false;
				}
			} );

			tl.to( to, { xPercent: 0 }, 0 )
				.to( toBg, { xPercent: 0 }, 0 )
				.to( from, { xPercent: -28 * dir }, 0 )
				.to( fromShade, { opacity: 0.55, ease: 'power1.inOut' }, 0 )
				.to( fromBox, { opacity: 0, duration: duration * 0.5, ease: 'power2.out' }, 0 )
				.to( toBox, { y: 0, opacity: 1, duration: duration * 0.8, ease: 'power3.out' }, duration * 0.35 )
				.to( oldNum, { yPercent: -100 * dir, duration: duration * 0.7 }, duration * 0.1 )
				.to( newNum, { yPercent: 0, duration: duration * 0.7 }, duration * 0.1 );

			playOnly( videos, target );
		}

		function step( dir ) {
			go( ( current + dir + slides.length ) % slides.length, dir );
		}

		box.querySelectorAll( '.project-pslider__arrow' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				step( parseInt( button.getAttribute( 'data-dir' ), 10 ) || 1 );
			} );
		} );

		// Tastiera: frecce destra e sinistra quando lo slider occupa lo schermo
		document.addEventListener( 'keydown', function ( event ) {
			if ( 'ArrowLeft' !== event.key && 'ArrowRight' !== event.key ) {
				return;
			}

			if ( event.target.closest && event.target.closest( 'input, textarea, select, [contenteditable]' ) ) {
				return;
			}

			var rect = box.getBoundingClientRect();

			if ( rect.top < window.innerHeight * 0.5 && rect.bottom > window.innerHeight * 0.5 ) {
				step( 'ArrowRight' === event.key ? 1 : -1 );
			}
		} );

		// Swipe con il dito
		var startX = 0;
		var startY = 0;

		box.addEventListener( 'touchstart', function ( event ) {
			startX = event.touches[ 0 ].clientX;
			startY = event.touches[ 0 ].clientY;
		}, { passive: true } );

		box.addEventListener( 'touchend', function ( event ) {
			var dx = event.changedTouches[ 0 ].clientX - startX;
			var dy = event.changedTouches[ 0 ].clientY - startY;

			if ( Math.abs( dx ) > 50 && Math.abs( dx ) > Math.abs( dy ) * 1.5 ) {
				step( dx < 0 ? 1 : -1 );
			}
		}, { passive: true } );

		// Il video gira solo se lo slider è in vista
		ScrollTrigger.create( {
			trigger: box,
			start: 'top bottom',
			end: 'bottom top',
			onToggle: function ( self ) {
				playOnly( videos, self.isActive ? current : -1 );
			}
		} );

		playOnly( videos, 0 );
	}

	/**
	 * Carosello che scorre con la pagina (".project-hcar"): quando il carosello è tutto in vista la pagina si ferma (pin) e le card vanno di lato mentre si scrolla in verticale,
	 * fino all'ultima; poi riprende il verticale. Una barra sottile mostra l'avanzamento. Con "riduci animazioni" resta la barra scorrevole a mano.
	 */
	function initPageCarousel( box ) {
		var pin = box.querySelector( '.project-hcar__pin' );
		var track = box.querySelector( '.project-hcar__track' );
		var bar = box.querySelector( '.project-hcar__progress span' );
		var hint = makeHint( box );

		if ( reduce || ! pin || ! track ) {
			return;
		}

		box.classList.add( 'is-pinned' );

		var distance = function () {
			return Math.max( 0, track.scrollWidth - pin.clientWidth + ( parseFloat( window.getComputedStyle( track ).paddingLeft ) || 0 ) );
		};

		var main = ScrollTrigger.create( {
			trigger: pin,
			start: function () {
				// Il carosello si ferma centrato nell'area sotto l'header (o con il bordo alto sotto l'header se è più alto)
				var header = document.querySelector( '.site-header' );
				var adminBar = parseFloat( window.getComputedStyle( document.documentElement ).getPropertyValue( '--wp-admin--admin-bar--height' ) ) || 0;
				var offset = ( header ? header.offsetHeight : 0 ) + adminBar;

				// Altezza schermo: la sezione occupa tutto lo schermo e si ferma con il bordo alto in cima
				if ( box.classList.contains( 'project-hcar--full' ) ) {
					return 'top top';
				}

				return pin.offsetHeight >= window.innerHeight - offset ? 'top top+=' + offset : 'center center+=' + Math.round( offset / 2 );
			},
			end: function () {
				return '+=' + distance();
			},
			pin: true,
			pinSpacing: true,
			anticipatePin: 1,
			animation: gsap.to( track, { x: function () {
				return -distance();
			}, ease: 'none' } ),
			scrub: window.starterLenis ? true : 0.6,
			invalidateOnRefresh: true,
			onUpdate: function ( self ) {
				if ( bar ) {
					bar.style.transform = 'scaleX(' + self.progress.toFixed( 4 ) + ')';
				}

				syncHint();
			},
			onToggle: syncHint
		} );

		function syncHint() {
			var y = main.scroll();

			hint( y >= main.start - 2 && y <= main.start + ( main.end - main.start ) * 0.96 );
		}
	}

	function init() {
		document.querySelectorAll( '.project-stack' ).forEach( initStack );
		document.querySelectorAll( '.project-fullscreen' ).forEach( initFullscreen );
		document.querySelectorAll( '.project-carousel--fx' ).forEach( initCarouselFx );
		document.querySelectorAll( '.project-hscreen' ).forEach( initHorizontalScreen );
		document.querySelectorAll( '.project-pslider' ).forEach( initPanelSlider );
		document.querySelectorAll( '.project-hcar' ).forEach( initPageCarousel );
		followLenis();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}

	// Lenis nasce a DOMContentLoaded (JS/animations.js): si controlla di nuovo a pagina caricata, quando le immagini hanno le misure definitive.
	// Lo script può arrivare anche dopo l'evento load (caricatore in inc/portfolio.php): in quel caso lo si fa subito.
	function afterLoad() {
		followLenis();
		ScrollTrigger.refresh();
	}

	if ( 'complete' === document.readyState ) {
		afterLoad();
	} else {
		window.addEventListener( 'load', afterLoad );
	}
} )();
