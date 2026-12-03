<?php
/**
 * Aiuti per i siti multilingua con WPML (e WooCommerce Multilingual).
 *
 * Funzionano anche senza WPML: in quel caso non fanno nulla e tutto resta come prima.
 *
 * - starter_default_lang_call(), starter_page_by_path(), starter_has_term(), starter_default_page_slug():
 *   pagine e termini si riconoscono con l'indirizzo (slug) della lingua predefinita e poi si cerca la loro traduzione.
 * - Immagini: nelle altre lingue testo alternativo, titolo e didascalia sono quelli della copia WPML nella lingua corrente.
 * - Voci di menu "Link personalizzato": il titolo è scritto nella lingua predefinita, nelle altre lingue si usa la traduzione del tema.
 * - Con WPML spento si nascondono i termini segnati in un'altra lingua (altrimenti compaiono come doppioni nei filtri).
 * - Reindirizzamento in base alla lingua del browser: spento di default, si attiva con il filtro
 *   `add_filter( 'starter_wpml_redirect_foreign_browsers', '__return_true' );` (chi ha il browser in una lingua non presente
 *   va alla versione in inglese; chi ha il browser nella lingua predefinita resta dov'è).
 *
 * Promemoria per i prodotti variabili tradotti: copiare `_default_attributes` e lo stock dall'originale (vedi README, "Multilingual shops").
 * Nelle query con get_posts() ricordarsi di `'suppress_filters' => false`, altrimenti WPML non limita i risultati alla lingua corrente.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Esegue una funzione con la lingua predefinita attiva e poi rimette quella corrente. */
function starter_default_lang_call( $callback ) {
	$default = apply_filters( 'wpml_default_language', null );
	$current = apply_filters( 'wpml_current_language', null );

	if ( ! $default || ! $current || $default === $current ) {
		return $callback();
	}

	do_action( 'wpml_switch_language', $default );
	$result = $callback();
	do_action( 'wpml_switch_language', $current );

	return $result;
}

/* Come get_page_by_path(), ma ritorna la pagina nella lingua corrente (o quella predefinita se non è ancora tradotta). */
function starter_page_by_path( $path ) {
	$page = starter_default_lang_call(
		function () use ( $path ) {
			return get_page_by_path( $path );
		}
	);

	if ( ! $page ) {
		return null;
	}

	$translated = apply_filters( 'wpml_object_id', $page->ID, 'page', true );

	return $translated && (int) $translated !== (int) $page->ID ? get_post( $translated ) : $page;
}

/* Come has_term() con gli slug della lingua predefinita: vale anche per il prodotto tradotto, che ha i termini nella sua lingua. */
function starter_has_term( $slugs, $taxonomy, $post_id ) {
	$ids = array();

	foreach ( (array) $slugs as $slug ) {
		$term = starter_default_lang_call(
			function () use ( $slug, $taxonomy ) {
				return get_term_by( 'slug', $slug, $taxonomy );
			}
		);

		if ( ! $term || is_wp_error( $term ) ) {
			continue;
		}

		$ids[]      = (int) $term->term_id;
		$translated = apply_filters( 'wpml_object_id', $term->term_id, $taxonomy, true );

		if ( $translated ) {
			$ids[] = (int) $translated;
		}
	}

	return $ids && has_term( array_unique( $ids ), $taxonomy, $post_id );
}

/* Slug della pagina nella lingua predefinita (per riconoscere pagine come "shop" o "contatti" anche tradotte). */
function starter_default_page_slug( $post_id ) {
	$default_id = apply_filters( 'wpml_object_id', $post_id, 'page', true, apply_filters( 'wpml_default_language', null ) );

	return get_post_field( 'post_name', $default_id ? $default_id : $post_id );
}

/* Voci di menu "Link personalizzato": il titolo è scritto nella lingua predefinita, nelle altre lingue si usa la traduzione del tema (.po). */
add_filter(
	'nav_menu_item_title',
	function ( $title, $item ) {
		if ( empty( $item->type ) || 'custom' !== $item->type ) {
			return $title;
		}

		$default = apply_filters( 'wpml_default_language', null );
		$current = apply_filters( 'wpml_current_language', null );

		if ( ! $default || ! $current || $default === $current ) {
			return $title;
		}

		return __( $title, 'slug-theme' ); // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText
	},
	10,
	2
);

/*
 * Con WPML spento il sito è solo nella lingua predefinita, ma nel database possono restare termini (categorie, attributi) di altre lingue:
 * senza WPML comparirebbero come doppioni nei filtri e negli elenchi dello shop. Finché WPML non è attivo, sul sito pubblico si nascondono
 * i termini che WPML ha segnato in una lingua diversa da quella principale. Quando WPML è attivo questo filtro non fa nulla.
 */
add_filter(
	'terms_clauses',
	function ( $clauses ) {
		global $wpdb;

		if ( is_admin() || defined( 'ICL_SITEPRESS_VERSION' ) ) {
			return $clauses;
		}

		static $table_ok = null;
		if ( null === $table_ok ) {
			$table_ok = (bool) $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->prefix . 'icl_translations' ) );
		}
		if ( ! $table_ok ) {
			return $clauses;
		}

		$settings = get_option( 'icl_sitepress_settings' );
		$default  = ( is_array( $settings ) && ! empty( $settings['default_language'] ) ) ? $settings['default_language'] : 'it';

		$clauses['where'] .= $wpdb->prepare(
			" AND tt.term_taxonomy_id NOT IN ( SELECT element_id FROM {$wpdb->prefix}icl_translations WHERE element_type LIKE %s AND language_code <> %s )",
			'tax\_%',
			$default
		);

		return $clauses;
	}
);

/* Codici lingua (ISO 639-1) dei browser, per il reindirizzamento opzionale verso l'inglese. */
function starter_foreign_language_codes() {
	return preg_split(
		'/\s+/',
		'ab aa af ak sq am ar an hy as av ae ay az bm ba eu be bn bi bs br bg my ca ch ce ny zh cv kw co cr hr cs da dv nl dz eo et ee fo fj fi fr ff gl ka de el gn gu ht ha he hz hi ho hu ia id ie ga ig ik io is it iu ja jv kl kn kr ks kk km ki rw ky kv kg ko ku kj la lb lg li ln lo lt lu lv gv mk mg ms ml mt mi mr mh mn na nv nd ne ng nb nn no ii nr oc oj cu om or os pa pi fa pl ps pt qu rm rn ro ru sa sc sd se sm sg sr gd sn si sk sl so st es su sw ss sv ta te tg th ti bo tk tl tn to tr ts tt tw ty ug uk ur uz ve vi vo wa cy wo fy xh yi yo za zu',
		-1,
		PREG_SPLIT_NO_EMPTY
	);
}

/* Reindirizzamento in base alla lingua del browser (spento di default: si attiva con il filtro `starter_wpml_redirect_foreign_browsers`). */
add_filter(
	'wpml_browser_redirect_language_params',
	function ( $params ) {
		if ( ! apply_filters( 'starter_wpml_redirect_foreign_browsers', false ) ) {
			return $params;
		}

		$default = apply_filters( 'wpml_default_language', null );

		if ( ! is_array( $params ) || empty( $params['languageUrls']['en'] ) ) {
			return $params;
		}

		foreach ( starter_foreign_language_codes() as $code ) {
			if ( $code !== $default && ! isset( $params['languageUrls'][ $code ] ) ) {
				$params['languageUrls'][ $code ] = $params['languageUrls']['en'];
			}
		}

		return $params;
	}
);

/*
 * Immagini nelle altre lingue. Con WPML ogni immagine ha una copia per lingua (stesso file) con il suo testo alternativo,
 * titolo e didascalia, ma molte parti del sito richiamano l'immagine italiana: qui si usano i testi della copia nella
 * lingua corrente. Un testo alternativo scritto apposta in una pagina (diverso da quello della Libreria media) resta com'è.
 */
function starter_translated_attachment( $id ) {
	static $cache = array();

	$default = apply_filters( 'wpml_default_language', null );
	$current = apply_filters( 'wpml_current_language', null );

	if ( ! $id || ! $default || ! $current || $default === $current || ( is_admin() && ! wp_doing_ajax() ) ) {
		return null;
	}

	$key = $current . ':' . (int) $id;

	if ( ! array_key_exists( $key, $cache ) ) {
		$translated    = (int) apply_filters( 'wpml_object_id', (int) $id, 'attachment', false, $current );
		$cache[ $key ] = $translated ? get_post( $translated ) : null;
	}

	return $cache[ $key ];
}

/* Testo alternativo come lo stampa WordPress. */
function starter_attachment_alt( $id ) {
	return trim( wp_strip_all_tags( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) );
}

/* true se $alt è il testo della Libreria media dell'immagine in una qualsiasi delle sue lingue. */
function starter_is_library_alt( $alt, $id ) {
	$alt     = trim( html_entity_decode( (string) $alt, ENT_QUOTES, 'UTF-8' ) );
	$default = (int) apply_filters( 'wpml_object_id', (int) $id, 'attachment', true, apply_filters( 'wpml_default_language', null ) );

	return '' !== $alt && ( starter_attachment_alt( $id ) === $alt || starter_attachment_alt( $default ) === $alt );
}

/* wp_get_attachment_image() (schede prodotto, collezioni, simboli, gallerie…). */
add_filter(
	'wp_get_attachment_image_attributes',
	function ( $attr, $attachment ) {
		$translated = starter_translated_attachment( $attachment->ID );

		if ( $translated && isset( $attr['alt'] ) && starter_is_library_alt( $attr['alt'], $attachment->ID ) ) {
			$attr['alt'] = starter_attachment_alt( $translated->ID );
		}

		return $attr;
	},
	20,
	2
);

/* Immagini scritte dentro i contenuti a blocchi. */
add_filter(
	'wp_content_img_tag',
	function ( $tag, $context, $attachment_id ) {
		$translated = starter_translated_attachment( $attachment_id );

		if ( ! $translated || ! preg_match( '/\salt="([^"]*)"/', $tag, $m ) || ! starter_is_library_alt( $m[1], $attachment_id ) ) {
			return $tag;
		}

		return str_replace( $m[0], ' alt="' . esc_attr( starter_attachment_alt( $translated->ID ) ) . '"', $tag );
	},
	20,
	3
);

/* Campi immagine di ACF (blocchi del tema). */
add_filter(
	'acf/load_attachment',
	function ( $response ) {
		$translated = empty( $response['ID'] ) ? null : starter_translated_attachment( $response['ID'] );

		if ( $translated ) {
			$response['alt']         = starter_attachment_alt( $translated->ID );
			$response['title']       = $translated->post_title;
			$response['caption']     = $translated->post_excerpt;
			$response['description'] = $translated->post_content;
		}

		return $response;
	}
);

/* Didascalie (gallerie delle collezioni). */
add_filter(
	'wp_get_attachment_caption',
	function ( $caption, $post_id ) {
		$translated = starter_translated_attachment( $post_id );

		return $translated ? $translated->post_excerpt : $caption;
	},
	10,
	2
);

/* Galleria del prodotto: testo alternativo delle miniature (WooCommerce lo mette sul contenitore, in data-thumb-alt). */
add_filter(
	'woocommerce_single_product_image_thumbnail_html',
	function ( $html, $attachment_id ) {
		$translated = starter_translated_attachment( $attachment_id );

		if ( ! $translated || ! preg_match( '/\sdata-thumb-alt="([^"]*)"/', $html, $m ) || ! starter_is_library_alt( $m[1], $attachment_id ) ) {
			return $html;
		}

		return str_replace( $m[0], ' data-thumb-alt="' . esc_attr( starter_attachment_alt( $translated->ID ) ) . '"', $html );
	},
	20,
	2
);

/* Galleria del prodotto: titolo e didascalia mostrati dallo zoom a tutto schermo. */
add_filter(
	'woocommerce_gallery_image_html_attachment_image_params',
	function ( $params, $attachment_id ) {
		$translated = starter_translated_attachment( $attachment_id );

		if ( $translated ) {
			$params['title']        = esc_attr( $translated->post_title );
			$params['data-caption'] = esc_attr( $translated->post_excerpt );
		}

		return $params;
	},
	10,
	2
);
