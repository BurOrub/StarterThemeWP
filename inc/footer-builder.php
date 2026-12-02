<?php
/**
 * Costruttore del footer: ogni stile ha delle "zone" (colonne, righe) e in ogni zona si mettono, dal Personalizza, uno o più
 * componenti scelti da un menu a tendina (testo, menu, contatti, social, form, immagine…), come con i widget.
 *
 * - starter_footer_components(): i tipi di componente e i loro campi (usati anche dal pannello JS).
 * - starter_footer_style_slots(): le zone di ogni stile (un tema figlio può aggiungerne con il filtro omonimo).
 * - starter_footer_default_layout(): cosa c'è in ogni zona finché non si tocca nulla, ricavato dai vecchi campi del tema
 *   (così i siti esistenti restano identici).
 * - Il salvataggio è il theme_mod JSON "starter_footer_builder": solo le zone modificate, per stile.
 * - I template template-parts/footer/footer-style-N.php stampano le zone con starter_footer_slots_html().
 *
 * I dati globali restano dove sono: Contatti, Copyright e link legali in Opzioni → Footer, i social in Opzioni → Generale.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Tipi di componente: etichetta e campi. Tipi di campo: text, textarea, select, number, image, url, menu. */
function starter_footer_components() {
	return apply_filters(
		'starter_footer_components',
		array(
			'text'      => array(
				'label'  => __( 'Testo', 'slug-theme' ),
				'fields' => array(
					'variant' => array(
						'type'    => 'select',
						'label'   => __( 'Aspetto', 'slug-theme' ),
						'default' => 'column',
						'choices' => array(
							'column'   => __( 'Colonna: titolo piccolo e testo', 'slug-theme' ),
							'intro'    => __( 'Presentazione: titolo e testo tenue', 'slug-theme' ),
							'lead'     => __( 'Testo grande', 'slug-theme' ),
							'headline' => __( 'Frase enorme in maiuscolo', 'slug-theme' ),
							'tagline'  => __( 'Riga piccola in maiuscolo', 'slug-theme' ),
						),
					),
					'title'   => array(
						'type'  => 'text',
						'label' => __( 'Titolo', 'slug-theme' ),
						'show'  => array( 'variant' => array( 'column', 'intro' ) ),
					),
					'body'    => array(
						'type'  => 'textarea',
						'label' => __( 'Testo', 'slug-theme' ),
					),
				),
			),
			'logo'      => array(
				'label'  => __( 'Logo', 'slug-theme' ),
				'fields' => array(
					'height' => array(
						'type'  => 'number',
						'label' => __( 'Altezza (px)', 'slug-theme' ),
					),
				),
			),
			'wordmark'  => array(
				'label'  => __( 'Logo o nome gigante', 'slug-theme' ),
				'fields' => array(
					'variant' => array(
						'type'    => 'select',
						'label'   => __( 'Aspetto', 'slug-theme' ),
						'default' => 'logo',
						'choices' => array(
							'logo' => __( 'Logo chiaro a tutta larghezza (o nome)', 'slug-theme' ),
							'name' => __( 'Nome con linea sotto', 'slug-theme' ),
						),
					),
				),
			),
			'menu'      => array(
				'label'  => __( 'Menu', 'slug-theme' ),
				'fields' => array(
					'menu'    => array(
						'type'    => 'menu',
						'label'   => __( 'Menu', 'slug-theme' ),
						'default' => 'loc:header',
					),
					'variant' => array(
						'type'    => 'select',
						'label'   => __( 'Aspetto', 'slug-theme' ),
						'default' => 'list',
						'choices' => array(
							'list'   => __( 'Elenco', 'slug-theme' ),
							'big'    => __( 'Voci grandi in grassetto', 'slug-theme' ),
							'inline' => __( 'Su una riga', 'slug-theme' ),
						),
					),
					'title'   => array(
						'type'  => 'text',
						'label' => __( 'Titolo', 'slug-theme' ),
						'show'  => array( 'variant' => array( 'list', 'big' ) ),
					),
				),
			),
			'links'     => array(
				'label'  => __( 'Elenco di link', 'slug-theme' ),
				'fields' => array(
					'title' => array(
						'type'  => 'text',
						'label' => __( 'Titolo', 'slug-theme' ),
					),
					'links' => array(
						'type'        => 'textarea',
						'label'       => __( 'Link, uno per riga: Testo | indirizzo', 'slug-theme' ),
						'placeholder' => "Chi siamo | /chi-siamo/\nBlog | /blog/",
					),
				),
			),
			'contacts'  => array(
				'label'  => __( 'Contatti', 'slug-theme' ),
				'fields' => array(
					'variant' => array(
						'type'    => 'select',
						'label'   => __( 'Aspetto', 'slug-theme' ),
						'default' => 'list',
						'choices' => array(
							'list'  => __( 'Elenco', 'slug-theme' ),
							'large' => __( 'Testo grande', 'slug-theme' ),
						),
					),
					'title'   => array(
						'type'  => 'text',
						'label' => __( 'Titolo', 'slug-theme' ),
					),
					'lines'   => array(
						'type'        => 'textarea',
						'label'       => __( 'Voci (vuoto = quelle di Opzioni → Footer → Contatti)', 'slug-theme' ),
						'placeholder' => __( 'Una voce per riga', 'slug-theme' ),
					),
				),
			),
			'social'    => array(
				'label'  => __( 'Social', 'slug-theme' ),
				'fields' => array(
					'variant' => array(
						'type'    => 'select',
						'label'   => __( 'Aspetto', 'slug-theme' ),
						'default' => 'icons',
						'choices' => array(
							'icons'   => __( 'Icone nel cerchio', 'slug-theme' ),
							'buttons' => __( 'Icone come nell\'header', 'slug-theme' ),
							'labels'  => __( 'Icone con "Seguici su…"', 'slug-theme' ),
							'text'    => __( 'Solo nomi', 'slug-theme' ),
						),
					),
					'title'   => array(
						'type'  => 'text',
						'label' => __( 'Titolo', 'slug-theme' ),
					),
				),
			),
			'form'      => array(
				'label'  => __( 'Form o shortcode', 'slug-theme' ),
				'fields' => array(
					'title'    => array(
						'type'  => 'text',
						'label' => __( 'Titolo', 'slug-theme' ),
					),
					'subtitle' => array(
						'type'  => 'text',
						'label' => __( 'Sottotitolo', 'slug-theme' ),
					),
					'content'  => array(
						'type'        => 'textarea',
						'label'       => __( 'Contenuto', 'slug-theme' ),
						'placeholder' => '[contact-form-7 id="123"]',
					),
				),
			),
			'image'     => array(
				'label'  => __( 'Immagine', 'slug-theme' ),
				'fields' => array(
					'image'     => array(
						'type'  => 'image',
						'label' => __( 'Immagine', 'slug-theme' ),
					),
					'link'      => array(
						'type'  => 'url',
						'label' => __( 'Link (facoltativo)', 'slug-theme' ),
					),
					'max_width' => array(
						'type'  => 'number',
						'label' => __( 'Larghezza massima (px)', 'slug-theme' ),
					),
				),
			),
			'places'    => array(
				'label'  => __( 'Sedi', 'slug-theme' ),
				'fields' => array(
					'places' => array(
						'type'        => 'textarea',
						'label'       => __( 'Una sede per blocco, separate da una riga vuota (la prima riga è il titolo)', 'slug-theme' ),
						'placeholder' => "Milano\nVia Roma 1\n20100 Milano\n\nRoma\nVia Appia 2\n00100 Roma",
					),
				),
			),
			'copyright' => array(
				'label'  => __( 'Copyright', 'slug-theme' ),
				'fields' => array(),
			),
			'legal'     => array(
				'label'  => __( 'Link legali', 'slug-theme' ),
				'fields' => array(),
			),
		)
	);
}

/* Zone di ogni stile (id => etichetta). Gli stili senza zone (per esempio quelli di un tema figlio) non hanno il costruttore. */
function starter_footer_style_slots() {
	return apply_filters(
		'starter_footer_style_slots',
		array(
			'style-1' => array(
				'a'         => __( 'Colonna 1 (alto)', 'slug-theme' ),
				'b'         => __( 'Colonna 2 (alto)', 'slug-theme' ),
				'c'         => __( 'Colonna 3 (alto)', 'slug-theme' ),
				'd'         => __( 'Sotto a sinistra', 'slug-theme' ),
				'e'         => __( 'Sotto a destra (larga)', 'slug-theme' ),
				'wordmark'  => __( 'Logo a tutta larghezza', 'slug-theme' ),
				'bottom-l'  => __( 'Riga finale: sinistra', 'slug-theme' ),
				'bottom-r'  => __( 'Riga finale: destra', 'slug-theme' ),
			),
			'style-2' => array(
				'brand-a'  => __( 'In alto: sinistra', 'slug-theme' ),
				'brand-b'  => __( 'In alto: destra', 'slug-theme' ),
				'col-1'    => __( 'Colonna 1', 'slug-theme' ),
				'col-2'    => __( 'Colonna 2', 'slug-theme' ),
				'col-3'    => __( 'Colonna 3 (larga)', 'slug-theme' ),
				'bottom-l' => __( 'Riga finale: sinistra', 'slug-theme' ),
				'bottom-r' => __( 'Riga finale: destra', 'slug-theme' ),
			),
			'style-3' => array(
				'brand'    => __( 'Sinistra', 'slug-theme' ),
				'nav'      => __( 'Centro', 'slug-theme' ),
				'social'   => __( 'Destra', 'slug-theme' ),
				'bottom-l' => __( 'Riga finale: sinistra', 'slug-theme' ),
				'bottom-r' => __( 'Riga finale: destra', 'slug-theme' ),
			),
			'style-4' => array(
				'brand-a'  => __( 'In alto: sinistra', 'slug-theme' ),
				'brand-b'  => __( 'In alto: destra', 'slug-theme' ),
				'col-1'    => __( 'Colonna 1', 'slug-theme' ),
				'col-2'    => __( 'Colonna 2', 'slug-theme' ),
				'col-3'    => __( 'Colonna 3', 'slug-theme' ),
				'col-4'    => __( 'Colonna 4 (larga)', 'slug-theme' ),
				'bottom-l' => __( 'Riga finale: sinistra', 'slug-theme' ),
				'bottom-r' => __( 'Riga finale: destra', 'slug-theme' ),
			),
			'style-6' => array(
				'brand'  => __( 'In alto: sinistra', 'slug-theme' ),
				'nav'    => __( 'In alto: destra', 'slug-theme' ),
				'social' => __( 'Sotto la linea: sinistra', 'slug-theme' ),
				'bottom' => __( 'Sotto la linea: destra', 'slug-theme' ),
			),
			'style-5' => array(
				'head'     => __( 'In alto: riga e nome grande', 'slug-theme' ),
				'headline' => __( 'Frase grande', 'slug-theme' ),
				'cols-l'   => __( 'Sotto a sinistra', 'slug-theme' ),
				'cols-r'   => __( 'Sotto a destra', 'slug-theme' ),
				'bottom-l' => __( 'Riga finale: sinistra', 'slug-theme' ),
				'bottom-r' => __( 'Riga finale: destra', 'slug-theme' ),
			),
		)
	);
}

/* Valori di un campo se non specificati: quelli "default" del registro. */
function starter_footer_component_defaults( $type ) {
	$components = starter_footer_components();
	$values     = array( 'type' => $type );

	foreach ( isset( $components[ $type ]['fields'] ) ? $components[ $type ]['fields'] : array() as $key => $field ) {
		$values[ $key ] = isset( $field['default'] ) ? $field['default'] : '';
	}

	return $values;
}

/* Componente con i valori dati sopra ai predefiniti del suo tipo. */
function starter_footer_make( $type, $values = array() ) {
	return array_merge( starter_footer_component_defaults( $type ), $values, array( 'type' => $type ) );
}

/**
 * Cosa c'è in ogni zona finché non si salva nulla: riproduce il footer che i vecchi campi di Opzioni → Footer producevano.
 * Una zona senza voci qui resta vuota.
 *
 * @param string $style Slug dello stile.
 * @return array<string, array> zona => componenti.
 */
function starter_footer_default_layout( $style ) {
	$site_name   = get_bloginfo( 'name' );
	$description = get_theme_mod( 'starter_footer_description', __( 'Un tema WordPress classico e leggero, pensato come base pronta da personalizzare: header e footer configurabili dal Customizer, Gutenberg-first fin dall\'inizio.', 'slug-theme' ) );
	$contacts    = array() !== starter_get_footer_contacts();
	$contacts_ti = get_theme_mod( 'starter_footer_contacts_title', __( 'Contatti', 'slug-theme' ) );
	$menu_title  = get_theme_mod( 'starter_footer_menu_title', $site_name );
	$socials     = (bool) get_theme_mod( 'starter_social_show_footer', true ) && array() !== starter_get_social_links();
	$free        = array(
		'title'    => (string) get_theme_mod( 'starter_footer_newsletter_title', '' ),
		'subtitle' => (string) get_theme_mod( 'starter_footer_newsletter_subtitle', '' ),
		'content'  => (string) get_theme_mod( 'starter_footer_newsletter_shortcode', '' ),
	);
	$form        = '' !== trim( $free['content'] ) ? array( starter_footer_make( 'form', $free ) ) : array();
	$bottom      = array(
		'bottom-l' => array( starter_footer_make( 'copyright' ) ),
		'bottom-r' => array( starter_footer_make( 'legal' ) ),
	);

	switch ( $style ) {
		case 'style-1':
			$layout = array(
				'a'        => array(
					starter_footer_make(
						'text',
						array(
							'variant' => 'intro',
							'title'   => get_theme_mod( 'starter_footer_intro_title', get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : __( 'Tema base di lavoro', 'slug-theme' ) ),
							'body'    => $description,
						)
					),
				),
				'b'        => $contacts ? array( starter_footer_make( 'contacts', array( 'title' => $contacts_ti ) ) ) : array(),
				'c'        => array( starter_footer_make( 'menu', array( 'title' => $menu_title ) ) ),
				'd'        => $socials ? array( starter_footer_make( 'social', array( 'variant' => 'labels' ) ) ) : array(),
				'e'        => $form,
				'wordmark' => array( starter_footer_make( 'wordmark' ) ),
			);
			break;

		case 'style-2':
			$layout = array(
				'brand-a' => array( starter_footer_make( 'logo' ) ),
				'brand-b' => '' !== trim( (string) $description ) ? array( starter_footer_make( 'text', array( 'variant' => 'intro', 'body' => $description ) ) ) : array(),
				'col-1'   => array_merge(
					array( starter_footer_make( 'menu', array( 'variant' => 'big', 'title' => $menu_title ) ) ),
					$socials ? array( starter_footer_make( 'social', array( 'variant' => 'buttons' ) ) ) : array()
				),
				'col-2'   => $contacts ? array( starter_footer_make( 'contacts', array( 'title' => $contacts_ti ) ) ) : array(),
				'col-3'   => $form,
			);
			break;

		case 'style-3':
			$layout = array(
				'brand'  => array( starter_footer_make( 'logo' ) ),
				'nav'    => array( starter_footer_make( 'menu', array( 'variant' => 'inline' ) ) ),
				'social' => $socials ? array( starter_footer_make( 'social', array( 'variant' => 'buttons' ) ) ) : array(),
			);
			break;

		case 'style-6':
			$layout = array(
				'brand'  => array( starter_footer_make( 'logo' ) ),
				'nav'    => array( starter_footer_make( 'menu', array( 'variant' => 'inline' ) ) ),
				'social' => $socials ? array( starter_footer_make( 'social', array( 'variant' => 'icons' ) ) ) : array(),
				'bottom' => array( starter_footer_make( 'copyright' ), starter_footer_make( 'legal' ) ),
			);
			break;

		case 'style-4':
			$payments = (int) get_theme_mod( 'starter_footer_payments_image', 0 );
			$col_2    = array();
			$col_3    = array();

			if ( has_nav_menu( 'footer-link' ) ) {
				$col_2[] = starter_footer_make( 'menu', array( 'menu' => 'loc:footer-link', 'title' => starter_footer_menu_title( 'footer-link', __( 'Link', 'slug-theme' ) ) ) );
			}

			if ( has_nav_menu( 'footer-riferimenti' ) ) {
				$col_3[] = starter_footer_make( 'menu', array( 'menu' => 'loc:footer-riferimenti', 'title' => starter_footer_menu_title( 'footer-riferimenti', __( 'Riferimenti', 'slug-theme' ) ) ) );
			} elseif ( starter_has_woocommerce() ) {
				$col_3[] = starter_footer_make( 'menu', array( 'menu' => 'shop', 'title' => __( 'Shop', 'slug-theme' ) ) );
			}

			$layout = array(
				'brand-a' => array( starter_footer_make( 'logo' ) ),
				'brand-b' => '' !== trim( (string) $description ) ? array( starter_footer_make( 'text', array( 'variant' => 'lead', 'body' => $description ) ) ) : array(),
				'col-1'   => array_merge(
					array( starter_footer_make( 'contacts', array( 'title' => $contacts_ti ) ) ),
					$socials ? array( starter_footer_make( 'social', array( 'variant' => 'icons' ) ) ) : array(),
					$payments ? array( starter_footer_make( 'image', array( 'image' => $payments, 'max_width' => 282 ) ) ) : array()
				),
				'col-2'   => $col_2,
				'col-3'   => $col_3,
				'col-4'   => $form,
			);
			break;

		case 'style-5':
			$headline = (string) get_theme_mod( 'starter_footer_headline', '' );
			$places   = (string) get_theme_mod( 'starter_footer_locations', '' );
			$tagline  = (string) get_theme_mod( 'starter_footer_description', '' );
			$layout   = array(
				'head'     => array_merge(
					'' !== trim( $tagline ) ? array( starter_footer_make( 'text', array( 'variant' => 'tagline', 'body' => $tagline ) ) ) : array(),
					array( starter_footer_make( 'wordmark', array( 'variant' => 'name' ) ) )
				),
				'headline' => '' !== trim( $headline ) ? array( starter_footer_make( 'text', array( 'variant' => 'headline', 'body' => $headline ) ) ) : array(),
				'cols-l'   => array_merge(
					$contacts ? array( starter_footer_make( 'contacts', array( 'variant' => 'large' ) ) ) : array(),
					$socials ? array( starter_footer_make( 'social', array( 'variant' => 'text' ) ) ) : array()
				),
				'cols-r'   => '' !== trim( $places ) ? array( starter_footer_make( 'places', array( 'places' => $places ) ) ) : array(),
			);
			break;

		default:
			$layout = array();
	}

	return apply_filters( 'starter_footer_default_layout', array_merge( $layout, array_intersect_key( $bottom, starter_footer_style_slots()[ $style ] ?? array() ) ), $style );
}

/* Zone salvate: [stile => [zona => componenti]]. Vuoto o JSON non valido = nessuna modifica. */
function starter_footer_stored_layout() {
	$raw = get_theme_mod( 'starter_footer_builder', '' );

	if ( ! is_string( $raw ) || '' === $raw ) {
		return array();
	}

	$data = json_decode( $raw, true );

	return is_array( $data ) ? $data : array();
}

/**
 * Componenti di ogni zona di uno stile: quelle salvate, altrimenti quelle predefinite.
 *
 * @param string $style Slug dello stile.
 * @return array<string, array> zona => componenti.
 */
function starter_footer_layout( $style ) {
	$slots   = isset( starter_footer_style_slots()[ $style ] ) ? array_keys( starter_footer_style_slots()[ $style ] ) : array();
	$stored  = starter_footer_stored_layout();
	$stored  = isset( $stored[ $style ] ) && is_array( $stored[ $style ] ) ? $stored[ $style ] : array();
	$default = starter_footer_default_layout( $style );
	$layout  = array();

	foreach ( $slots as $slot ) {
		$layout[ $slot ] = isset( $stored[ $slot ] ) && is_array( $stored[ $slot ] ) ? $stored[ $slot ] : ( isset( $default[ $slot ] ) ? $default[ $slot ] : array() );
	}

	return $layout;
}

/* Vero se in una zona del footer in uso compare il testo cercato (es. "[contact-form-7"): serve a caricare gli script del form. */
function starter_footer_contains( $needle ) {
	foreach ( starter_footer_layout( starter_footer_style() ) as $components ) {
		foreach ( $components as $component ) {
			foreach ( (array) $component as $value ) {
				if ( is_string( $value ) && false !== strpos( $value, $needle ) ) {
					return true;
				}
			}
		}
	}

	return false;
}

/* ------------------------------------------------------------------ Rendering */

/* Testo con a capo e HTML semplice (link, grassetto), per i testi scritti nel costruttore. */
function starter_footer_rich( $text ) {
	return nl2br( wp_kses_post( $text ), false );
}

/* Titolo di un componente, tradotto da WPML se c'è. */
function starter_footer_text_value( $component, $field, $key ) {
	return trim( (string) starter_wpml_translate_string( $key . '_' . $field, isset( $component[ $field ] ) ? (string) $component[ $field ] : '' ) );
}

/* Riga "Testo | indirizzo" → [testo, indirizzo]. */
function starter_footer_split_link( $line ) {
	$parts = array_map( 'trim', explode( '|', $line, 2 ) );

	return array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
}

/* Titolo h3 di una colonna (stesso aspetto in tutti gli stili). */
function starter_footer_title_html( $title ) {
	return '' === $title ? '' : '<h3 class="footer-nav-col__title">' . esc_html( $title ) . '</h3>';
}

/**
 * HTML di un componente. $key identifica la voce per WPML (stile, zona, posizione).
 *
 * @param array  $c   Componente (tipo e campi).
 * @param string $key Chiave stringa per la traduzione.
 * @return string HTML già scappato; vuoto se non c'è niente da mostrare.
 */
function starter_footer_render_component( $c, $key ) {
	$type = isset( $c['type'] ) ? $c['type'] : '';
	$html = '';

	switch ( $type ) {
		case 'text':
			$title   = starter_footer_text_value( $c, 'title', $key );
			$body    = starter_footer_text_value( $c, 'body', $key );
			$variant = isset( $c['variant'] ) ? $c['variant'] : 'column';

			if ( '' === $title && '' === $body ) {
				break;
			}

			if ( 'intro' === $variant ) {
				$html = '<div class="footer-intro">' . starter_footer_title_html( $title ) . ( '' !== $body ? '<p class="footer-intro__description">' . starter_footer_rich( $body ) . '</p>' : '' ) . '</div>';
			} elseif ( 'lead' === $variant ) {
				$html = '<p class="footer-brand-row__description title-h5">' . starter_footer_rich( '' !== $body ? $body : $title ) . '</p>';
			} elseif ( 'headline' === $variant ) {
				$html = '<p class="footer-mega__headline">' . starter_footer_rich( '' !== $body ? $body : $title ) . '</p>';
			} elseif ( 'tagline' === $variant ) {
				$html = '<p class="footer-mega__tagline">' . starter_footer_rich( '' !== $body ? $body : $title ) . '</p>';
			} else {
				$html = '<div class="footer-text">' . starter_footer_title_html( $title ) . ( '' !== $body ? '<div class="footer-text__body">' . wpautop( wp_kses_post( $body ) ) . '</div>' : '' ) . '</div>';
			}
			break;

		case 'logo':
			/* "eager" e non "lazy": con loading="lazy" WordPress aggiunge sizes="auto" e il browser ignora la misura vera del logo finché non è in vista (SVG a larghezza 0 o altezza 1500px) */
			$logo   = get_theme_mod( 'starter_dark_logo', '' );
			$height = isset( $c['height'] ) ? absint( $c['height'] ) : 0;
			$style  = $height ? ' style="height:' . $height . 'px;max-height:none"' : '';
			$inner  = $logo
				? starter_picturefy( str_replace( '<img ', '<img' . $style . ' ', starter_option_logo_html( $logo, array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager', 'decoding' => 'async', 'sizes' => '(max-width: 782px) 220px, 300px' ) ) ) )
				: '<span class="footer-brand-row__name">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
			$html   = '<a class="footer-brand-row__logo" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . $inner . '</a>';
			break;

		case 'wordmark':
			if ( isset( $c['variant'] ) && 'name' === $c['variant'] ) {
				$html = '<p class="footer-mega__name"><span>' . esc_html( get_bloginfo( 'name' ) ) . '</span></p>';
				break;
			}

			$logo = get_theme_mod( 'starter_dark_logo', '' );
			$html = '<div class="footer-wordmark" aria-hidden="true">'
				. ( $logo
					? starter_picturefy( starter_option_logo_html( $logo, array( 'class' => 'footer-wordmark__logo', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '100vw' ) ) )
					: '<span>' . esc_html( get_bloginfo( 'name' ) ) . '</span>' )
				. '</div>';
			break;

		case 'menu':
			$html = starter_footer_render_menu( $c, starter_footer_text_value( $c, 'title', $key ) );
			break;

		case 'links':
			$title = starter_footer_text_value( $c, 'title', $key );
			$items = '';

			foreach ( preg_split( '/\r\n|\r|\n/', (string) ( isset( $c['links'] ) ? $c['links'] : '' ) ) as $line ) {
				list( $label, $url ) = starter_footer_split_link( $line );

				if ( '' === $label ) {
					continue;
				}

				$href   = '' !== $url ? esc_url( $url ) : '';
				$items .= '<li>' . ( '' !== $href ? '<a href="' . $href . '">' . esc_html( $label ) . '</a>' : esc_html( $label ) ) . '</li>';
			}

			if ( '' !== $items ) {
				$html = '<nav class="footer-nav-col"' . ( '' !== $title ? ' aria-label="' . esc_attr( $title ) . '"' : '' ) . '>' . starter_footer_title_html( $title ) . '<ul>' . $items . '</ul></nav>';
			}
			break;

		case 'contacts':
			$lines   = isset( $c['lines'] ) ? trim( (string) $c['lines'] ) : '';
			$entries = '' !== $lines ? starter_footer_contacts_from_text( starter_footer_text_value( $c, 'lines', $key ) ) : starter_get_footer_contacts();

			if ( ! $entries ) {
				break;
			}

			$items = '';

			foreach ( $entries as $entry ) {
				$items .= '<li>' . ( $entry['href'] ? '<a href="' . esc_attr( $entry['href'] ) . '">' . esc_html( $entry['text'] ) . '</a>' : wp_kses( $entry['text'], starter_footer_consent_allowed_html() ) ) . '</li>';
			}

			$title = starter_footer_text_value( $c, 'title', $key );

			if ( isset( $c['variant'] ) && 'large' === $c['variant'] ) {
				$html = starter_footer_title_html( $title ) . '<ul class="footer-mega__list">' . $items . '</ul>';
			} else {
				$html = '<div class="footer-info">' . starter_footer_title_html( $title ) . '<ul class="footer-info__list">' . $items . '</ul></div>';
			}
			break;

		case 'social':
			$links = starter_get_social_links();

			if ( ! $links ) {
				break;
			}

			$title   = starter_footer_title_html( starter_footer_text_value( $c, 'title', $key ) );
			$variant = isset( $c['variant'] ) ? $c['variant'] : 'icons';

			if ( 'labels' === $variant ) {
				$html = '<div class="footer-social">';

				foreach ( $links as $link ) {
					/* translators: %s: nome del social, es. "Instagram". */
					$label = sprintf( __( 'Seguici su %s', 'slug-theme' ), $link['label'] );
					$html .= '<div class="footer-social__item"><a href="' . esc_url( $link['url'] ) . '" class="footer-social__icon" target="_blank" rel="noopener noreferrer">' . $link['svg'] . '</a>'
						. '<a href="' . esc_url( $link['url'] ) . '" class="footer-social__label" target="_blank" rel="noopener noreferrer">' . esc_html( $label ) . '</a></div>';
				}

				$html = $title . $html . '</div>';
			} elseif ( 'buttons' === $variant ) {
				ob_start();
				starter_render_social_links_items( $links );
				$html = $title . '<ul class="social-links footer-menu-col__social">' . ob_get_clean() . '</ul>';
			} elseif ( 'text' === $variant ) {
				$items = '';

				foreach ( $links as $link ) {
					$items .= '<li><a href="' . esc_url( $link['url'] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $link['label'] ) . '</a></li>';
				}

				$html = $title . '<ul class="footer-mega__social">' . $items . '</ul>';
			} else {
				$items = '';

				foreach ( $links as $link ) {
					$items .= '<li><a href="' . esc_url( $link['url'] ) . '" aria-label="' . esc_attr( $link['label'] ) . '" target="_blank" rel="noopener noreferrer">' . $link['svg'] . '</a></li>';
				}

				$html = $title . '<ul class="footer-social-icons">' . $items . '</ul>';
			}
			break;

		case 'form':
			$html = starter_footer_form_html(
				starter_footer_text_value( $c, 'title', $key ),
				starter_footer_text_value( $c, 'subtitle', $key ),
				starter_footer_text_value( $c, 'content', $key )
			);

			if ( $html ) {
				$html = '<div class="footer-cta-wrap footer-free-wrap">' . $html . '</div>';
			}
			break;

		case 'image':
			$id = isset( $c['image'] ) ? absint( $c['image'] ) : 0;

			if ( ! $id ) {
				break;
			}

			$image = wp_get_attachment_image( $id, 'medium_large', false, array( 'class' => 'footer-image__img', 'loading' => 'lazy' ) );

			if ( ! $image ) {
				break;
			}

			$link  = isset( $c['link'] ) ? trim( (string) $c['link'] ) : '';
			$width = isset( $c['max_width'] ) ? absint( $c['max_width'] ) : 0;
			$html  = '<figure class="footer-image"' . ( $width ? ' style="max-width:' . $width . 'px"' : '' ) . '>' . ( '' !== $link ? '<a href="' . esc_url( $link ) . '">' . $image . '</a>' : $image ) . '</figure>';
			break;

		case 'places':
			$places = '';

			foreach ( preg_split( '/(?:\r\n|\r|\n){2,}/', trim( starter_footer_text_value( $c, 'places', $key ) ) ) as $block ) {
				$lines = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $block ) ), 'strlen' ) );

				if ( $lines ) {
					$title   = array_shift( $lines );
					$places .= '<div class="footer-mega__place"><h3 class="footer-mega__place-title">' . esc_html( $title ) . '</h3>' . ( $lines ? '<p>' . implode( '<br>', array_map( 'esc_html', $lines ) ) . '</p>' : '' ) . '</div>';
				}
			}

			if ( '' !== $places ) {
				$html = '<div class="footer-mega__places">' . $places . '</div>';
			}
			break;

		case 'copyright':
			$text = str_replace(
				array( '{anno}', '{sito}' ),
				array( gmdate( 'Y' ), get_bloginfo( 'name' ) ),
				starter_wpml_translate_string( 'footer_copyright', get_theme_mod( 'starter_footer_copyright', __( '© {anno} {sito}. Tutti i diritti riservati.', 'slug-theme' ) ) )
			);
			$html = '<p class="footer-copyright">' . esc_html( $text ) . '</p>';
			break;

		case 'legal':
			$items = '';

			foreach ( array( 'privacy', 'cookie', 'terms' ) as $name ) {
				$label = starter_wpml_translate_string( "footer_{$name}_label", get_theme_mod( "starter_footer_{$name}_label", '' ) );

				if ( $label ) {
					$url    = get_theme_mod( "starter_footer_{$name}_url", '' );
					$class  = get_theme_mod( "starter_footer_{$name}_class", '' );
					$items .= '<a href="' . esc_url( $url ? $url : '#' ) . '"' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . esc_html( $label ) . '</a> ';
				}
			}

			$credits = starter_wpml_translate_string( 'footer_credits_label', get_theme_mod( 'starter_footer_credits_label', '' ) );

			if ( $credits ) {
				$url    = get_theme_mod( 'starter_footer_credits_url', '' );
				$items .= '<a href="' . esc_url( $url ? $url : '#' ) . '">' . esc_html( $credits ) . '</a>';
			}

			if ( '' !== trim( $items ) ) {
				$html = '<nav class="footer-legal" aria-label="' . esc_attr__( 'Link legali', 'slug-theme' ) . '">' . trim( $items ) . '</nav>';
			}
			break;
	}

	return apply_filters( 'starter_footer_render_component', $html, $c, $key );
}

/* Menu del footer: della posizione scelta (Aspetto → Menu), uno qualunque di quelli creati, oppure le pagine dello shop. */
function starter_footer_render_menu( $c, $title ) {
	$source  = isset( $c['menu'] ) ? (string) $c['menu'] : 'loc:header';
	$variant = isset( $c['variant'] ) ? $c['variant'] : 'list';
	$args    = array(
		'container'   => false,
		'fallback_cb' => false,
		'echo'        => false,
		'depth'       => 1,
	);

	if ( 'shop' === $source ) {
		$items = '';

		foreach ( starter_footer_shop_links() as $link ) {
			$items .= '<li><a href="' . esc_url( $link[1] ) . '">' . esc_html( $link[0] ) . '</a></li>';
		}

		return '' === $items ? '' : '<nav class="footer-nav-col" aria-label="' . esc_attr( $title ? $title : __( 'Shop', 'slug-theme' ) ) . '">' . starter_footer_title_html( $title ) . '<ul>' . $items . '</ul></nav>';
	}

	if ( 0 === strpos( $source, 'loc:' ) ) {
		$location = substr( $source, 4 );

		if ( ! has_nav_menu( $location ) ) {
			return '';
		}

		$args['theme_location'] = $location;
	} elseif ( (int) $source > 0 && wp_get_nav_menu_object( (int) $source ) ) {
		// Se il menu è stato cancellato, wp_nav_menu() ne mostrerebbe un altro: meglio niente.
		$args['menu'] = (int) $source;
	} else {
		return '';
	}

	if ( 'inline' === $variant ) {
		$args['items_wrap'] = '<ul class="footer-minimal__nav-list">%3$s</ul>';
		$menu               = wp_nav_menu( $args );

		return $menu ? '<nav class="footer-minimal__nav" aria-label="' . esc_attr( $title ? $title : __( 'Menu del footer', 'slug-theme' ) ) . '">' . $menu . '</nav>' : '';
	}

	if ( 'big' === $variant ) {
		$args['menu_class'] = 'footer-menu-big';
		$menu               = wp_nav_menu( $args );

		return $menu ? '<nav aria-label="' . esc_attr( $title ? $title : __( 'Menu del footer', 'slug-theme' ) ) . '">' . starter_footer_title_html( $title ) . $menu . '</nav>' : '';
	}

	$menu = wp_nav_menu( $args );

	return $menu ? '<nav class="footer-nav-col" aria-label="' . esc_attr( $title ? $title : __( 'Menu del footer', 'slug-theme' ) ) . '">' . starter_footer_title_html( $title ) . $menu . '</nav>' : '';
}

/* HTML dei componenti di una zona; vuoto se la zona non ha niente da mostrare. */
function starter_footer_slot_html( $style, $slot ) {
	$layout = starter_footer_layout( $style );
	$html   = '';

	foreach ( isset( $layout[ $slot ] ) ? $layout[ $slot ] : array() as $index => $component ) {
		$html .= starter_footer_render_component( (array) $component, "footer_{$style}_{$slot}_{$index}" );
	}

	return $html;
}

/**
 * Le zone di uno stile pronte da mettere nella pagina: ogni zona con del contenuto diventa un div ".footer-slot--{id}".
 *
 * @param string $style Slug dello stile.
 * @param array  $slots Zone da stampare: id, oppure id => classi aggiuntive.
 * @return string HTML (vuoto se nessuna zona ha contenuto).
 */
function starter_footer_slots_html( $style, $slots ) {
	$out = '';

	foreach ( $slots as $slot => $class ) {
		if ( is_int( $slot ) ) {
			$slot  = $class;
			$class = '';
		}

		$html = starter_footer_slot_html( $style, $slot );

		if ( '' !== $html ) {
			$out .= '<div class="footer-slot footer-slot--' . esc_attr( $slot ) . ( $class ? ' ' . esc_attr( $class ) : '' ) . '">' . $html . '</div>';
		}
	}

	return $out;
}

/* ------------------------------------------------------------------ Salvataggio */

/* Valore di un campo ripulito secondo il suo tipo; null = campo da scartare. */
function starter_footer_sanitize_field( $field, $value ) {
	$value = is_scalar( $value ) ? (string) $value : '';

	switch ( $field['type'] ) {
		case 'text':
			return sanitize_text_field( $value );
		case 'textarea':
			return trim( wp_kses_post( $value ) );
		case 'url':
			return esc_url_raw( $value );
		case 'number':
		case 'image':
			return '' === trim( $value ) ? 0 : absint( $value );
		case 'select':
			return isset( $field['choices'][ $value ] ) ? $value : ( isset( $field['default'] ) ? $field['default'] : '' );
		case 'menu':
			return preg_match( '/^(loc:[a-z0-9_-]+|shop|\d+)$/', $value ) ? $value : ( isset( $field['default'] ) ? $field['default'] : '' );
	}

	return null;
}

/* Sanitizza il JSON del costruttore: solo stili e zone che esistono, componenti noti, campi ripuliti. */
function starter_footer_sanitize_builder( $value ) {
	$data = is_string( $value ) ? json_decode( $value, true ) : null;

	if ( ! is_array( $data ) ) {
		return '';
	}

	$components = starter_footer_components();
	$styles     = starter_footer_style_slots();
	$clean      = array();

	foreach ( $data as $style => $slots ) {
		if ( ! isset( $styles[ $style ] ) || ! is_array( $slots ) ) {
			continue;
		}

		foreach ( $slots as $slot => $list ) {
			if ( ! isset( $styles[ $style ][ $slot ] ) || ! is_array( $list ) ) {
				continue;
			}

			$clean[ $style ][ $slot ] = array();

			foreach ( array_slice( array_values( $list ), 0, 12 ) as $component ) {
				$type = is_array( $component ) && isset( $component['type'] ) ? $component['type'] : '';

				if ( ! isset( $components[ $type ] ) ) {
					continue;
				}

				$item = array( 'type' => $type );

				foreach ( $components[ $type ]['fields'] as $key => $field ) {
					$clean_value = starter_footer_sanitize_field( $field, isset( $component[ $key ] ) ? $component[ $key ] : '' );

					if ( null !== $clean_value ) {
						$item[ $key ] = $clean_value;
					}
				}

				$clean[ $style ][ $slot ][] = $item;
			}
		}
	}

	return $clean ? wp_json_encode( $clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : '';
}

/* ------------------------------------------------------------------ Personalizza */

/* Elenco dei menu scelgibili nel componente Menu: posizioni del tema, menu creati, pagine dello shop. */
function starter_footer_menu_choices() {
	$choices = array(
		array( 'value' => 'loc:header', 'label' => __( 'Menu principale (header)', 'slug-theme' ) ),
		array( 'value' => 'loc:footer-link', 'label' => __( 'Posizione "Footer: colonna Link"', 'slug-theme' ) ),
		array( 'value' => 'loc:footer-riferimenti', 'label' => __( 'Posizione "Footer: colonna Riferimenti"', 'slug-theme' ) ),
	);

	foreach ( wp_get_nav_menus() as $menu ) {
		$choices[] = array( 'value' => (string) $menu->term_id, 'label' => $menu->name );
	}

	if ( starter_has_woocommerce() ) {
		$choices[] = array( 'value' => 'shop', 'label' => __( 'Pagine dello shop', 'slug-theme' ) );
	}

	return $choices;
}

/* Registra il controllo del costruttore in Opzioni → Footer, subito sotto la scelta dello stile. */
function starter_footer_builder_customize_register( $wp_customize ) {
	if ( ! class_exists( 'Starter_Footer_Builder_Control' ) ) {
		class Starter_Footer_Builder_Control extends WP_Customize_Control {
			public $type = 'starter_footer_builder';

			/* Contenitore vuoto: il pannello lo disegna JS/footer-builder-control.js. */
			public function render_content() {
				?>
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<div class="starter-fb"></div>
				<?php
			}
		}
	}

	$wp_customize->add_setting(
		'starter_footer_builder',
		array(
			'default'           => '',
			'sanitize_callback' => 'starter_footer_sanitize_builder',
		)
	);

	$wp_customize->add_control(
		new Starter_Footer_Builder_Control(
			$wp_customize,
			'starter_footer_builder',
			array(
				'section'  => 'starter_options_footer',
				'label'    => __( 'Contenuto del footer', 'slug-theme' ),
				'priority' => 3,
			)
		)
	);
}
add_action( 'customize_register', 'starter_footer_builder_customize_register', 25 );

/* Script e dati del pannello (solo nel Personalizza). */
function starter_footer_builder_enqueue() {
	wp_enqueue_media();
	wp_enqueue_script(
		'starter-footer-builder',
		get_template_directory_uri() . '/JS/footer-builder-control.js',
		array( 'jquery', 'customize-controls' ),
		starter_asset_version( 'JS/footer-builder-control.js' ),
		true
	);

	$defaults = array();

	foreach ( array_keys( starter_footer_style_slots() ) as $style ) {
		$defaults[ $style ] = starter_footer_default_layout( $style );
	}

	wp_localize_script(
		'starter-footer-builder',
		'starterFooterBuilder',
		array(
			'components' => starter_footer_components(),
			'styles'     => starter_footer_style_slots(),
			'defaults'   => $defaults,
			'menus'      => starter_footer_menu_choices(),
			'i18n'       => array(
				'add'      => __( '+ Aggiungi un componente…', 'slug-theme' ),
				'empty'    => __( 'Zona vuota', 'slug-theme' ),
				'remove'   => __( 'Togli', 'slug-theme' ),
				'up'       => __( 'Su', 'slug-theme' ),
				'down'     => __( 'Giù', 'slug-theme' ),
				'type'     => __( 'Componente', 'slug-theme' ),
				'reset'    => __( 'Ripristina il footer predefinito di questo stile', 'slug-theme' ),
				'pick'     => __( 'Scegli immagine', 'slug-theme' ),
				'change'   => __( 'Cambia', 'slug-theme' ),
				'none'     => __( 'Nessun contenuto da impostare', 'slug-theme' ),
				'noStyle'  => __( 'Questo stile ha un footer proprio, senza zone da comporre.', 'slug-theme' ),
				'confirm'  => __( 'Tornare al contenuto predefinito di questo stile? Le zone che hai modificato vengono azzerate.', 'slug-theme' ),
			),
		)
	);

	wp_add_inline_style(
		'customize-controls',
		'.starter-fb{display:grid;gap:6px;margin-top:6px}
		.starter-fb-slot{border:1px solid #dcdcde;border-radius:4px;background:#fff}
		.starter-fb-slot>summary{padding:8px 10px;font-weight:600;cursor:pointer;display:flex;justify-content:space-between;gap:8px}
		.starter-fb-slot>summary small{font-weight:400;color:#787c82}
		.starter-fb-slot__body{padding:0 8px 8px;display:grid;gap:6px}
		.starter-fb-comp{border:1px solid #dcdcde;border-radius:3px;background:#f6f7f7}
		.starter-fb-comp>summary{padding:6px 8px;cursor:pointer;display:flex;align-items:center;gap:6px}
		.starter-fb-comp__name{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
		.starter-fb-comp__name small{color:#787c82;font-weight:400}
		.starter-fb-comp__tools{display:flex;gap:2px}
		.starter-fb-comp__tools button{border:0;background:none;cursor:pointer;padding:0 4px;font-size:14px;line-height:1.6;color:#50575e}
		.starter-fb-comp__tools button:hover{color:#2271b1}
		.starter-fb-comp__tools .is-del:hover{color:#b32d2e}
		.starter-fb-comp__body{padding:2px 8px 8px;display:grid;gap:6px}
		.starter-fb-field{display:grid;gap:2px;font-size:12px}
		.starter-fb-field input[type=text],.starter-fb-field input[type=url],.starter-fb-field input[type=number],.starter-fb-field select,.starter-fb-field textarea{width:100%}
		.starter-fb-field textarea{min-height:64px}
		.starter-fb-image{display:flex;align-items:center;gap:8px}
		.starter-fb-image img{width:48px;height:48px;object-fit:contain;background:#fff;border:1px solid #dcdcde}
		.starter-fb-hint{margin:0;font-size:12px;color:#787c82}
		.starter-fb-reset{margin-top:4px}'
	);
}
add_action( 'customize_controls_enqueue_scripts', 'starter_footer_builder_enqueue' );

/* Nell'anteprima del Personalizza: scorre fino al footer quando si apre la sezione Footer (il messaggio parte da footer-builder-control.js). */
function starter_footer_builder_preview_enqueue() {
	wp_enqueue_script(
		'starter-footer-builder-preview',
		get_template_directory_uri() . '/JS/footer-builder-preview.js',
		array( 'customize-preview' ),
		starter_asset_version( 'JS/footer-builder-preview.js' ),
		true
	);
}
add_action( 'customize_preview_init', 'starter_footer_builder_preview_enqueue' );
