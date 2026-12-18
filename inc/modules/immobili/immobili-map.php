<?php
/**
 * Mappa degli immobili: posizione nella scheda, blocco "Immobili — Mappa" e mappa della scheda quando la posizione è approssimativa.
 *
 * - Disegno: MapLibre GL (JS/vendor), caricato da JS/immobili-map.js solo quando la mappa sta per comparire.
 * - Mappe: OpenFreeMap (dati OpenStreetMap), gratis anche per uso commerciale, senza chiavi e senza cookie. Non c'è garanzia di servizio:
 *   in Opzioni → Immobili si può indicare un altro stile (stesso formato), e se la mappa non si carica compare l'elenco degli immobili.
 * - "Trova sulla mappa" nella scheda: Photon (komoot), interrogato dal server solo quando si preme il pulsante.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------ Posizione */

/* "45.4787,9.1949" → array( lat, lng ), null se vuota o non valida. */
function starter_imm_parse_position( $value ) {
	if ( ! is_string( $value ) || ! preg_match( '/^\s*(-?\d{1,2}(?:\.\d+)?)\s*,\s*(-?\d{1,3}(?:\.\d+)?)\s*$/', $value, $m ) ) {
		return null;
	}

	$lat = (float) $m[1];
	$lng = (float) $m[2];

	return abs( $lat ) <= 85 && abs( $lng ) <= 180 ? array( $lat, $lng ) : null;
}

/* Vero se di questo immobile si mostra solo la zona (niente indirizzo, niente punto esatto). */
function starter_imm_is_approximate( $post_id ) {
	return 'zona' === starter_imm_field( 'posizione_tipo', $post_id );
}

/* Indirizzo che si può pubblicare: vuoto se la posizione è approssimativa. */
function starter_imm_public_address( $post_id ) {
	return starter_imm_is_approximate( $post_id ) ? '' : trim( (string) starter_imm_field( 'indirizzo', $post_id ) );
}

/**
 * Punto da mostrare: array( lat, lng, approx ) o null.
 * Se è approssimativa il punto vero non esce mai dal server: si sposta di 120–300 m, sempre allo stesso modo, e resta dentro il cerchio di 400 m.
 */
function starter_imm_map_point( $post_id ) {
	$point = starter_imm_parse_position( starter_imm_field( 'posizione', $post_id ) );

	if ( ! $point ) {
		return null;
	}

	$approx = starter_imm_is_approximate( $post_id );

	if ( $approx ) {
		$hash     = hash_hmac( 'sha256', 'imm-' . (int) $post_id, wp_salt( 'auth' ) );
		$angle    = hexdec( substr( $hash, 0, 6 ) ) / 0xffffff * 2 * M_PI;
		$distance = 120 + hexdec( substr( $hash, 6, 6 ) ) / 0xffffff * 180;
		$point[0] += $distance * cos( $angle ) / 111320;
		$point[1] += $distance * sin( $angle ) / ( 111320 * max( 0.1, cos( deg2rad( $point[0] ) ) ) );
	}

	return array(
		'lat'    => round( $point[0], $approx ? 4 : 6 ),
		'lng'    => round( $point[1], $approx ? 4 : 6 ),
		'approx' => $approx,
	);
}

/* ------------------------------------------------------------------ Stile delle mappe */

/* Stili pronti: nome => array( etichetta, indirizzo ). */
function starter_imm_map_styles() {
	return array(
		'chiara'   => array( __( 'Chiara', 'slug-theme' ), 'https://tiles.openfreemap.org/styles/positron' ),
		'colorata' => array( __( 'Colorata', 'slug-theme' ), 'https://tiles.openfreemap.org/styles/liberty' ),
		'scura'    => array( __( 'Scura', 'slug-theme' ), 'https://tiles.openfreemap.org/styles/dark' ),
	);
}

/* Indirizzo dello stile: quello delle opzioni, se c'è, vale per tutte le mappe. */
function starter_imm_map_style_url( $name = 'chiara' ) {
	$custom = trim( (string) get_theme_mod( 'starter_imm_map_style', '' ) );
	$styles = starter_imm_map_styles();

	return '' !== $custom ? $custom : ( isset( $styles[ $name ] ) ? $styles[ $name ][1] : $styles['chiara'][1] );
}

/* Indirizzi della libreria (con la versione, per la cache). */
function starter_imm_map_library() {
	$base    = get_template_directory_uri() . '/JS/vendor/';
	$version = starter_vendor_version( 'maplibre' );

	return array(
		'js'  => add_query_arg( 'ver', $version, $base . 'maplibre-gl.min.js' ),
		'css' => add_query_arg( 'ver', $version, $base . 'maplibre-gl.css' ),
	);
}

/* Script della mappa: solo nelle pagine che ne hanno una. La libreria la scarica lui, quando serve. */
function starter_imm_map_assets() {
	$js = starter_imm_asset( 'JS/immobili-map.js', 'JS/dist/immobili-map.min.js' );

	wp_enqueue_script( 'starter-immobili-map', get_template_directory_uri() . '/' . $js, array(), starter_asset_version( $js ), true );
}

/* ------------------------------------------------------------------ Dati per il blocco */

/* Categorie che si possono usare come filtri: slug => etichetta. */
function starter_imm_map_taxonomies() {
	$all = starter_imm_immobile_taxonomies();
	$out = array();

	foreach ( array( 'contratto', 'tipologia', 'stato_lavori', 'zona' ) as $slug ) {
		$out[ $slug ] = $all[ $slug ]['singular'];
	}

	return $out;
}

/* Prima voce delle tendine: nessuna scelta. */
function starter_imm_map_all_label( $taxonomy ) {
	$labels = array(
		'contratto'    => __( 'Tutti i contratti', 'slug-theme' ),
		'tipologia'    => __( 'Tutte le tipologie', 'slug-theme' ),
		'stato_lavori' => __( 'Stato dei lavori: tutti', 'slug-theme' ),
		'zona'         => __( 'Tutte le zone', 'slug-theme' ),
	);

	return $labels[ $taxonomy ] ?? __( 'Tutti', 'slug-theme' );
}

/**
 * Immobili pubblicati con una posizione.
 *
 * @param string[] $taxonomies Categorie usate dai filtri.
 * @return array{items: array, missing: int}
 */
function starter_imm_map_items( array $taxonomies ) {
	$posts = get_posts(
		array(
			'post_type'        => 'immobile',
			'post_status'      => 'publish',
			'posts_per_page'   => 500,
			'suppress_filters' => false, // Solo immobili della lingua corrente.
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);

	// Le immagini si leggono in blocco, non una per volta.
	$thumbs = array_filter( array_map( 'get_post_thumbnail_id', $posts ) );

	if ( $thumbs ) {
		_prime_post_caches( $thumbs, false, true );
	}

	$items   = array();
	$missing = 0;

	foreach ( $posts as $post ) {
		$point = starter_imm_map_point( $post->ID );

		if ( ! $point ) {
			++$missing;
			continue;
		}

		$terms = array();

		foreach ( $taxonomies as $taxonomy ) {
			$terms[ $taxonomy ] = array();

			foreach ( (array) ( get_the_terms( $post->ID, $taxonomy ) ?: array() ) as $term ) {
				if ( ! $term instanceof WP_Term ) {
					continue;
				}

				$terms[ $taxonomy ][] = $term->slug;

				// Scegliendo il comune si vedono anche i suoi quartieri.
				foreach ( get_ancestors( $term->term_id, $taxonomy, 'taxonomy' ) as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, $taxonomy );

					if ( $ancestor instanceof WP_Term ) {
						$terms[ $taxonomy ][] = $ancestor->slug;
					}
				}
			}

			$terms[ $taxonomy ] = array_values( array_unique( $terms[ $taxonomy ] ) );
		}

		$thumb   = get_post_thumbnail_id( $post->ID );
		$items[] = $point + array(
			'id'      => $post->ID,
			'title'   => html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES, 'UTF-8' ),
			'url'     => get_permalink( $post ),
			'image'   => $thumb ? (string) wp_get_attachment_image_url( $thumb, 'medium_large' ) : '',
			'zone'    => starter_imm_get_zone_label( $post->ID ),
			'address' => starter_imm_public_address( $post->ID ),
			'price'   => starter_imm_get_price_label( $post->ID ),
			'facts'   => implode( ' · ', array_slice( wp_list_pluck( starter_imm_get_card_facts( $post->ID ), 1 ), 0, 3 ) ),
			'terms'   => $terms,
		);
	}

	return array(
		'items'   => $items,
		'missing' => $missing,
	);
}

/* Voci di un filtro che hanno almeno un immobile sulla mappa: slug => nome. */
function starter_imm_map_options( $taxonomy, array $items ) {
	$used = array();

	foreach ( $items as $item ) {
		$used += array_flip( $item['terms'][ $taxonomy ] ?? array() );
	}

	return array_intersect_key( starter_imm_filter_term_options( $taxonomy ), $used );
}

/* Testi usati da JS/immobili-map.js. */
function starter_imm_map_texts() {
	return array(
		'one'         => __( '1 immobile', 'slug-theme' ),
		/* translators: %d: numero di immobili. */
		'many'        => __( '%d immobili', 'slug-theme' ),
		'none'        => __( 'Nessun immobile con questi filtri', 'slug-theme' ),
		'view'        => __( 'Vedi l\'immobile', 'slug-theme' ),
		'approx'      => __( 'Posizione approssimativa', 'slug-theme' ),
		'close'       => __( 'Chiudi', 'slug-theme' ),
		'zoomIn'      => __( 'Ingrandisci', 'slug-theme' ),
		'zoomOut'     => __( 'Riduci', 'slug-theme' ),
		'fullscreen'  => __( 'Schermo intero', 'slug-theme' ),
		'exit'        => __( 'Esci dallo schermo intero', 'slug-theme' ),
		'attribution' => __( 'Mostra o nascondi i crediti della mappa', 'slug-theme' ),
		'ctrl'        => __( 'Usa Ctrl + rotellina per ingrandire la mappa', 'slug-theme' ),
		'cmd'         => __( 'Usa ⌘ + rotellina per ingrandire la mappa', 'slug-theme' ),
		'touch'       => __( 'Usa due dita per spostare la mappa', 'slug-theme' ),
	);
}

/**
 * Riquadro della mappa con i suoi dati e l'elenco di riserva (se la mappa non si può caricare o senza JavaScript).
 *
 * @param array $items Immobili (starter_imm_map_items) o punti.
 * @param array $args  style, colors (slug => colore), main (categoria dei colori), cluster, single, label.
 */
function starter_imm_map_canvas( array $items, array $args ) {
	starter_imm_map_assets();

	$config = array(
		'library' => starter_imm_map_library(),
		'style'   => starter_imm_map_style_url( $args['style'] ?? 'chiara' ),
		'main'    => $args['main'] ?? '',
		'colors'  => (object) ( $args['colors'] ?? array() ),
		'labels'  => (object) ( $args['labels'] ?? array() ),
		'cluster' => ! empty( $args['cluster'] ),
		'single'  => ! empty( $args['single'] ),
		'texts'   => starter_imm_map_texts(),
		'items'   => $items,
	);
	?>
	<div class="imm-map__frame">
		<script type="application/json" data-imm-map-data><?php echo wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></script>
		<div class="imm-map__canvas" data-imm-map-canvas role="region" aria-label="<?php echo esc_attr( $args['label'] ); ?>"></div>
		<?php if ( empty( $args['single'] ) ) : ?>
			<p class="imm-map__empty" data-imm-map-empty hidden><?php esc_html_e( 'Nessun immobile con questi filtri', 'slug-theme' ); ?></p>
			<?php ob_start(); ?>
				<ul class="imm-map__list">
					<?php foreach ( $items as $item ) : ?>
						<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a> <span><?php echo esc_html( implode( ' · ', array_filter( array( $item['zone'], $item['price'] ) ) ) ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php $list = ob_get_clean(); ?>
			<template data-imm-map-fallback><?php echo $list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- scappato sopra. ?></template>
			<noscript><?php echo $list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- scappato sopra. ?></noscript>
		<?php endif; ?>
	</div>
	<?php
}

/* ------------------------------------------------------------------ Scheda nel pannello: "Trova sulla mappa" */

add_filter(
	'starter_meta_script_data',
	static function ( $data, $post_type ) {
		if ( 'immobile' === $post_type ) {
			$data['map'] = starter_imm_map_library() + array( 'style' => starter_imm_map_style_url( 'colorata' ) );
		}

		return $data;
	},
	10,
	2
);

/* Cerca un indirizzo. Restituisce fino a 5 punti: array( label, lat, lng ). Le ricerche uguali restano in memoria un mese. */
function starter_imm_geocode( WP_REST_Request $request ) {
	$query = mb_substr( trim( sanitize_text_field( (string) $request['q'] ) ), 0, 200 );

	if ( mb_strlen( $query ) < 4 ) {
		return array();
	}

	$key    = 'starter_geo_' . md5( mb_strtolower( $query ) );
	$cached = get_transient( $key );

	if ( is_array( $cached ) ) {
		return $cached;
	}

	/**
	 * Servizio che trova gli indirizzi (stesso formato di Photon): si può sostituire senza toccare il tema.
	 *
	 * @param string $endpoint Indirizzo del servizio.
	 */
	$endpoint = apply_filters( 'starter_geocode_endpoint', 'https://photon.komoot.io/api/' );
	$response = wp_remote_get(
		add_query_arg(
			array(
				'q'     => rawurlencode( $query ),
				'limit' => 5,
			),
			$endpoint
		),
		array(
			'timeout'    => 10,
			'user-agent' => 'Orub Starter Theme/' . STARTER_THEME_VERSION . ' (WordPress)',
		)
	);
	$body     = is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ? null : json_decode( wp_remote_retrieve_body( $response ), true );

	if ( ! is_array( $body ) || ! isset( $body['features'] ) ) {
		return new WP_Error( 'starter_geocode', __( 'Il servizio di ricerca non risponde: clicca sulla mappa per mettere il segnaposto.', 'slug-theme' ), array( 'status' => 502 ) );
	}

	$found = array();

	foreach ( (array) $body['features'] as $feature ) {
		$p      = (array) ( $feature['properties'] ?? array() );
		$coords = (array) ( $feature['geometry']['coordinates'] ?? array() );

		if ( count( $coords ) < 2 || ! is_numeric( $coords[0] ) || ! is_numeric( $coords[1] ) ) {
			continue;
		}

		$street = trim( ( $p['street'] ?? ( $p['name'] ?? '' ) ) . ' ' . ( $p['housenumber'] ?? '' ) );
		$city   = trim( ( $p['postcode'] ?? '' ) . ' ' . ( $p['city'] ?? ( $p['county'] ?? '' ) ) );
		$label  = implode( ', ', array_unique( array_filter( array( $street, $city ) ) ) );

		if ( '' !== $label && ! isset( $found[ $label ] ) ) {
			$found[ $label ] = array(
				'label' => sanitize_text_field( $label ),
				'lat'   => round( (float) $coords[1], 6 ),
				'lng'   => round( (float) $coords[0], 6 ),
			);
		}
	}

	$found = array_values( $found );
	set_transient( $key, $found, $found ? MONTH_IN_SECONDS : HOUR_IN_SECONDS );

	return $found;
}

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'starter/v1',
			'/geocode',
			array(
				'methods'             => 'GET',
				'callback'            => 'starter_imm_geocode',
				'permission_callback' => static function () {
					return current_user_can( 'edit_posts' );
				},
				'args'                => array(
					'q' => array(
						'required' => true,
						'type'     => 'string',
					),
				),
			)
		);
	}
);

/* ------------------------------------------------------------------ Opzioni e sicurezza */

add_action(
	'customize_register',
	static function ( $wp_customize ) {
		$wp_customize->add_setting(
			'starter_imm_map_style',
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			'starter_imm_map_style',
			array(
				'type'        => 'url',
				'section'     => 'starter_options_immobili',
				'label'       => __( 'Mappa: stile di un altro fornitore', 'slug-theme' ),
				'description' => __( 'Vuoto = OpenFreeMap (gratis, senza chiavi). Altrimenti l\'indirizzo di uno stile MapLibre, per esempio di MapTiler: vale per tutte le mappe degli immobili.', 'slug-theme' ),
			)
		);
	},
	21
);

/* Orub Security, CSP in sola segnalazione: la mappa scarica i dati dal suo fornitore e lavora in un worker. */
add_filter(
	'starter_security_csp',
	static function ( $sources ) {
		$host = wp_parse_url( starter_imm_map_style_url(), PHP_URL_HOST );

		if ( $host ) {
			$sources['connect-src'][] = 'https://' . $host;
		}

		$sources['worker-src'] = array_values( array_unique( array_merge( $sources['worker-src'] ?? array( "'self'" ), array( 'blob:' ) ) ) );

		return $sources;
	}
);
