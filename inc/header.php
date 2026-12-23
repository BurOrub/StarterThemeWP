<?php
/**
 * Header: opzioni e pezzi di markup condivisi (icone, ordine di social e icone, logo che cambia allo scroll).
 *
 * Struttura dell'header (header.php), da sinistra a destra:
 *   .site-branding                      logo (con eventuale icona che compare dopo lo scroll)
 *   .site-header__nav-wrap              menu + CTA (su desktop sono figli diretti della riga; su mobile/Ridotto è il pannello a tendina)
 *   .site-header__tools                 social, divisore, icone (ricerca, account, preferiti, carrello): l'ordine si sceglie in Opzioni → Header
 *   .mobile-menu-toggle                 pulsante "Menu" con hamburger (solo mobile/Ridotto)
 *
 * Opzioni (Opzioni → Header): stile delle icone (con bordo e animazione come i social, oppure semplici), divisore tra social
 * e icone, quale gruppo viene prima, ricerca, logo piccolo o icona allo scroll. Le classi sul body si scrivono qui sotto.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Stile delle icone dell'header: 'boxed' (bordo + animazione, come i social), 'plain' (solo l'icona) o 'tight' (solo l'icona, senza spazio intorno). */
function starter_header_icon_style() {
	$style = get_theme_mod( 'starter_header_icon_style', 'boxed' );

	return in_array( $style, array( 'plain', 'tight' ), true ) ? $style : 'boxed';
}

/* Gruppo che sta per primo (a sinistra) tra social e icone: 'social-first' o 'icons-first'. */
function starter_header_tools_order() {
	return 'icons-first' === get_theme_mod( 'starter_header_tools_order', 'social-first' ) ? 'icons-first' : 'social-first';
}

/* Cosa fa il logo scrollando: 'none', 'small' (stesso logo, più piccolo) o 'icon' (icona caricata da te; ripiego su 'small' se manca). */
function starter_header_scroll_logo() {
	$mode = get_theme_mod( 'starter_header_scroll_logo', 'none' );

	if ( 'icon' === $mode && ! get_theme_mod( 'starter_header_logo_icon', '' ) ) {
		return 'small';
	}

	return in_array( $mode, array( 'small', 'icon' ), true ) ? $mode : 'none';
}

/* Ricerca nell'header: funziona sempre (articoli e pagine; i prodotti solo con WooCommerce). */
function starter_header_search_enabled() {
	return (bool) get_theme_mod( 'starter_header_show_search', true );
}

/* Classi sul body che comandano l'aspetto dell'header (vedi CSS/starter.css, sezione "Header"). */
add_filter(
	'body_class',
	function ( $classes ) {
		$style     = starter_header_icon_style();
		$classes[] = 'icons-' . $style;

		if ( 'tight' === $style ) {
			$classes[] = 'icons-plain'; // Stesse regole delle icone semplici, più strette.
		}

		if ( 'icons-first' === starter_header_tools_order() ) {
			$classes[] = 'tools-icons-first';
		}

		if ( get_theme_mod( 'starter_header_divider', false ) ) {
			$classes[] = 'has-header-divider';
		}

		$logo_mode = starter_header_scroll_logo();

		if ( 'none' !== $logo_mode ) {
			$classes[] = 'logo-scroll-' . $logo_mode;
		}

		if ( starter_header_search_enabled() ) {
			$classes[] = 'has-header-search';
		}

		// Pulsante WhatsApp attivo (c'è un link in Opzioni → Generale → WhatsApp): serve a ciò che sta fisso in basso per non sovrapporsi.
		if ( function_exists( 'starter_whatsapp_opt' ) && '' !== starter_whatsapp_opt( 'url' ) ) {
			$classes[] = 'has-whatsapp';
		}

		return $classes;
	}
);

/**
 * Pulsante-icona dell'header (ricerca, account, preferiti, carrello). Stessa icona sdoppiata dei social: con lo stile
 * "con bordo" al passaggio del mouse l'icona ruota e lascia il posto al duplicato (vedi CSS ".icon-btn").
 *
 * @param array $args icon (nome in inc/icons.php), text (testo al posto dell'icona), href (vuoto = <button>), label (aria-label; vuoto se il testo sta in 'after'),
 *                    class (classi in più), attrs (attributi HTML già escapati), after (HTML dopo l'icona, es. il badge).
 * @return string HTML.
 */
function starter_header_icon_btn( $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'text'  => '', // Testo al posto dell'icona (es. il codice lingua).
			'icon'  => 'search',
			'href'  => '',
			'label' => '',
			'class' => '',
			'attrs' => '',
			'after' => '',
		)
	);

	$svg   = '' !== $args['text'] ? esc_html( $args['text'] ) : starter_icon( $args['icon'], 21, 1.5 );
	$inner = sprintf(
		'<span class="icon-btn__wrap"><span class="icon-btn__icon">%1$s</span><span class="icon-btn__icon icon-btn__icon--clone" aria-hidden="true">%1$s</span></span>%2$s',
		$svg,
		$args['after']
	);

	if ( $args['href'] ) {
		return sprintf(
			'<a class="icon-btn %1$s" href="%2$s"%3$s %4$s>%5$s</a>',
			esc_attr( $args['class'] ),
			esc_url( $args['href'] ),
			$args['label'] ? ' aria-label="' . esc_attr( $args['label'] ) . '"' : '',
			$args['attrs'],
			$inner
		);
	}

	return sprintf(
		'<button type="button" class="icon-btn %1$s"%2$s %3$s>%4$s</button>',
		esc_attr( $args['class'] ),
		$args['label'] ? ' aria-label="' . esc_attr( $args['label'] ) . '"' : '',
		$args['attrs'],
		$inner
	);
}

/**
 * Lingue di WPML per il selettore dell'header (vuoto se WPML non c'è o c'è una sola lingua).
 * Ogni voce porta alla traduzione della pagina corrente; se manca, alla home di quella lingua.
 *
 * @return array[] code, name, active, url (con WPML anche flag).
 */
function starter_wpml_languages() {
	global $sitepress;

	// Plugin Starter Lingue: fornisce lui l'elenco (stesso formato).
	$provided = apply_filters( 'starter_languages', null );

	if ( is_array( $provided ) ) {
		return count( $provided ) > 1 ? $provided : array();
	}

	if ( ! is_object( $sitepress ) || ! method_exists( $sitepress, 'get_active_languages' ) ) {
		return array();
	}

	// Elenco delle lingue attive (non "wpml_active_languages": quello nasconde le lingue senza traduzione della pagina corrente).
	$langs = $sitepress->get_active_languages();

	if ( ! is_array( $langs ) || count( $langs ) < 2 ) {
		return array();
	}

	$current = (string) apply_filters( 'wpml_current_language', null );
	$links   = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) ); // Con skip_missing 0 una traduzione mancante porta alla home della lingua.
	$out     = array();

	foreach ( $langs as $code => $lang ) {
		$out[] = array(
			'code'   => (string) $code,
			'name'   => ! empty( $lang['native_name'] ) ? $lang['native_name'] : strtoupper( $code ),
			'active' => (string) $code === $current,
			'flag'   => ! empty( $links[ $code ]['country_flag_url'] ) ? (string) $links[ $code ]['country_flag_url'] : '',
			'url'    => ! empty( $links[ $code ]['url'] ) ? (string) $links[ $code ]['url'] : (string) apply_filters( 'wpml_permalink', home_url( '/' ), $code ), // Ripiego: la home nella lingua $code.
		);
	}

	return $out;
}

/* Aspetto del selettore lingua (Opzioni → Header): 'button' = pulsante con icona (le sole altre lingue, per ultimo), 'list' = elenco, 'dropdown' = menu a tendina. */
function starter_header_lang_style() {
	$style = (string) get_theme_mod( 'starter_header_lang_style', 'button' );

	return in_array( $style, array( 'list', 'dropdown' ), true ) ? $style : 'button';
}

/* Dove va il selettore lingua: 'after-menu', 'after-social' o 'last'. Il pulsante con icona sta sempre per ultimo. */
function starter_header_lang_place() {
	$place = (string) get_theme_mod( 'starter_header_lang_place', 'last' );

	return 'button' !== starter_header_lang_style() && in_array( $place, array( 'after-menu', 'after-social' ), true ) ? $place : 'last';
}

/**
 * Selettore lingua a elenco o a tendina, con lo stile del menu: lingue da Orub Lingue o da WPML (starter_wpml_languages),
 * bandierine e lingua corrente a scelta, nomi solo nella loro lingua ("English", non "English (Inglese)").
 */
function starter_header_lang_nav_html( $langs ) {
	$dropdown = 'dropdown' === starter_header_lang_style();
	$flags    = (bool) get_theme_mod( 'starter_header_lang_flags', false );
	$current  = (bool) get_theme_mod( 'starter_header_lang_current', true );
	$label    = static function ( $lang ) use ( $flags ) {
		$flag = '';

		if ( $flags && ! empty( $lang['flag'] ) ) {
			$flag = '<img class="lang-nav__flag" src="' . esc_url( $lang['flag'] ) . '" alt="" width="18" height="12">'; // WPML.
		} elseif ( $flags && function_exists( 'starter_lingue_flag' ) ) {
			$flag = starter_lingue_flag( $lang['code'] ); // Orub Lingue: bandiera disegnata (SVG).
		}

		return $flag . '<span class="lang-nav__name">' . esc_html( $lang['name'] ) . '</span><span class="lang-nav__code">' . esc_html( strtoupper( $lang['code'] ) ) . '</span>';
	};
	$items    = '';
	$active   = null;

	foreach ( $langs as $lang ) {
		if ( $lang['active'] ) {
			$active = $lang;

			if ( ! $current ) {
				continue;
			}
		}

		$items .= sprintf(
			'<li class="lang-nav__item%1$s"><a href="%2$s" hreflang="%3$s" lang="%3$s"%4$s>%5$s</a></li>',
			$lang['active'] ? ' current-menu-item' : '',
			esc_url( $lang['url'] ),
			esc_attr( $lang['code'] ),
			$lang['active'] ? ' aria-current="page"' : '',
			$label( $lang )
		);
	}

	if ( $dropdown && $active ) {
		// Tendina: icona delle lingue; al passaggio mostra le altre lingue (anche la corrente se "Mostra anche la lingua corrente").
		$items = '<li class="lang-nav__item lang-nav__item--parent"><button type="button" class="lang-nav__toggle submenu-toggle" aria-expanded="false" aria-label="' . esc_attr__( 'Cambia lingua', 'slug-theme' ) . '">' . starter_icon( 'languages', 20, 1.5 ) . '</button><ul class="lang-nav__menu">' . $items . '</ul></li>';
	}

	return '<nav class="site-header__lang site-header__lang--' . esc_attr( starter_header_lang_place() ) . ' lang-nav lang-nav--' . ( $dropdown ? 'dropdown' : 'list' ) . ( 'code' === get_theme_mod( 'starter_header_lang_text', 'name' ) ? ' lang-nav--code' : '' ) . '" aria-label="' . esc_attr__( 'Lingua', 'slug-theme' ) . '"><ul>' . $items . '</ul></nav>';
}

/**
 * Selettore di lingua (Orub Lingue o WPML). Elenco e tendina: starter_header_lang_nav_html(). Pulsante con icona: mostra solo le ALTRE lingue (mai quella in cui si è).
 * - una sola altra lingua: link diretto col suo codice (es. "EN");
 * - più lingue: icona che apre la tendina con i codici (es. "EN", "FR").
 * Senza WPML o con una sola lingua non stampa nulla.
 */
function starter_header_lang_html( $force_button = false ) {
	if ( ! get_theme_mod( 'starter_header_show_lang', true ) ) {
		return '';
	}

	// $force_button: header Minimale, dove c'è posto solo per il pulsante con icona.
	if ( ! $force_button && 'button' !== starter_header_lang_style() ) {
		$langs = starter_wpml_languages();

		return $langs ? starter_header_lang_nav_html( $langs ) : '';
	}

	$others = array_values(
		array_filter(
			starter_wpml_languages(),
			static function ( $lang ) {
				return empty( $lang['active'] );
			}
		)
	);

	if ( ! $others ) {
		return '';
	}

	if ( 1 === count( $others ) ) {
		return '<div class="header-tip header-tip--lang header-tip--single">' .
			starter_header_icon_btn( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				array(
					'text'  => strtoupper( $others[0]['code'] ),
					'href'  => $others[0]['url'],
					'label' => $others[0]['name'],
					'class' => 'icon-btn--lang',
					'attrs' => 'hreflang="' . esc_attr( $others[0]['code'] ) . '" lang="' . esc_attr( $others[0]['code'] ) . '"',
				)
			) .
			'</div>';
	}

	$items = '';

	foreach ( $others as $lang ) {
		$items .= sprintf(
			'<li><a href="%1$s" hreflang="%2$s" lang="%2$s" title="%3$s"><span class="lang-list__code">%2$s</span></a></li>',
			esc_url( $lang['url'] ),
			esc_attr( $lang['code'] ),
			esc_attr( $lang['name'] )
		);
	}

	return '<div class="header-tip header-tip--lang">' .
		starter_header_icon_btn( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			array(
				'icon'  => 'languages',
				'label' => __( 'Cambia lingua', 'slug-theme' ),
				'class' => 'icon-btn--lang',
				'attrs' => 'aria-haspopup="true" aria-expanded="false"',
			)
		) .
		'<div class="header-tip__panel header-tip__panel--lang"><ul class="lang-list">' . $items . '</ul></div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Misura con cui il logo è disegnato (attributo "sizes"): senza, il browser prende l'immagine intera (anche 2000px) per un logo alto 40px.
 * La larghezza è l'altezza del logo (40px, 28px su telefono: vedi --logo-h in CSS/starter.css) per le proporzioni dell'immagine.
 */
function starter_logo_sizes( $attachment_id ) {
	$meta = wp_get_attachment_metadata( (int) $attachment_id );

	if ( empty( $meta['width'] ) || empty( $meta['height'] ) ) {
		return '';
	}

	$ratio = $meta['width'] / $meta['height'];

	return sprintf( '(max-width: 782px) %dpx, %dpx', (int) ceil( 28 * $ratio ), (int) ceil( 40 * $ratio ) );
}

add_filter(
	'get_custom_logo_image_attributes',
	function ( $attr, $custom_logo_id ) {
		$sizes = starter_logo_sizes( $custom_logo_id );

		if ( $sizes ) {
			$attr['sizes'] = $sizes;
		}

		return $attr;
	},
	10,
	2
);

/* ID della Libreria media di un file di cui si conosce solo l'indirizzo (loghi scelti nelle opzioni); 0 se non è in libreria. Ricordato per un giorno. */
function starter_attachment_id_from_url( $url ) {
	$key = 'starter_att_' . md5( (string) $url );
	$id  = get_transient( $key );

	if ( false === $id ) {
		$id = (int) attachment_url_to_postid( $url );

		// Le immagini convertite in WebP restano indicate con l'estensione di prima (.png): si cerca lo stesso nome con un'altra estensione.
		if ( ! $id && preg_match( '~/uploads/(.+)\.[a-z0-9]+$~i', (string) $url, $m ) ) {
			global $wpdb;

			$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s LIMIT 1", $wpdb->esc_like( $m[1] ) . '.%' ) );
		}

		set_transient( $key, $id, DAY_IN_SECONDS );
	}

	return (int) $id;
}

/**
 * Immagine di un logo scelto nelle opzioni (indirizzo): se è in Libreria media esce con larghezza, altezza e versioni ridotte (srcset),
 * altrimenti come prima, solo con l'indirizzo.
 */
function starter_option_logo_html( $url, $attrs ) {
	$id = starter_attachment_id_from_url( $url );

	if ( $id ) {
		$sizes = starter_logo_sizes( $id );

		if ( $sizes && empty( $attrs['sizes'] ) ) {
			$attrs['sizes'] = $sizes;
		}

		$html = wp_get_attachment_image( $id, 'full', false, $attrs );

		if ( $html ) {
			return $html;
		}
	}

	$html = '<img src="' . esc_url( $url ) . '"';

	foreach ( $attrs as $name => $value ) {
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}

	return $html . '>';
}


/* Immagine del logo dell'header "Trasparente" scelto per indirizzo (logo chiaro). Usa l'aiuto del tema per le misure se c'è. */
function starter_htr_logo_img( $url, $class, $alt ) {
	if ( function_exists( 'starter_option_logo_html' ) ) {
		return starter_picturefy( starter_option_logo_html( $url, array( 'class' => $class, 'alt' => $alt, 'decoding' => 'async' ) ) );
	}

	return '<img class="' . esc_attr( $class ) . '" src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" decoding="async">';
}
