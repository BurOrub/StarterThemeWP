<?php
/**
 * Opzioni del Customizer aggiunte oltre a quelle di functions.php (si registrano dopo, priorità 20):
 * - Header: versione a tutta larghezza, sottomenu col click, icone shop (account, preferiti, carrello) solo con Woo;
 * - Generale: briciole di pane;
 * - Shop (solo con WooCommerce attivo): filtri, card prodotto, preferiti, dati per la fattura;
 * - Blog: aside, colonne, cosa mostrare di data/autore/categorie/tag, riquadro autore, articoli correlati.
 *
 * Tutti i valori sono theme_mod "starter_*": i default stanno accanto all'uso (inc/blog.php, inc/woocommerce.php).
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Registra un'opzione con casella di spunta. */
function starter_customizer_checkbox( $wp_customize, $id, $section, $label, $default = false, $description = '', $priority = 10 ) {
	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => 'starter_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		$id,
		array(
			'type'        => 'checkbox',
			'section'     => $section,
			'label'       => $label,
			'description' => $description,
			'priority'    => $priority,
		)
	);
}

/* Registra un menu a tendina; i valori ammessi sono le chiavi di $choices (il resto torna al predefinito). */
function starter_customizer_select( $wp_customize, $id, $section, $label, $choices, $default, $description = '', $priority = 10 ) {
	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => function ( $value ) use ( $choices, $default ) {
				return array_key_exists( $value, $choices ) ? $value : $default;
			},
		)
	);

	$wp_customize->add_control(
		$id,
		array(
			'type'        => 'select',
			'section'     => $section,
			'label'       => $label,
			'description' => $description,
			'choices'     => $choices,
			'priority'    => $priority,
		)
	);
}

/* Titoletto che divide i gruppi di opzioni di una sezione. */
function starter_customizer_heading( $wp_customize, $id, $section, $label, $priority ) {
	$wp_customize->add_setting( $id, array( 'sanitize_callback' => '__return_false' ) );

	$wp_customize->add_control(
		new Starter_Customize_Heading_Control(
			$wp_customize,
			$id,
			array(
				'section'  => $section,
				'label'    => $label,
				'priority' => $priority,
			)
		)
	);
}

/* Registra le opzioni del Customizer (Header, Footer, Prestazioni, Blog…) */
function starter_customize_register_extra( $wp_customize ) {

	/* ---------------------------------------------------------------- Header */
	starter_customizer_checkbox(
		$wp_customize,
		'starter_header_fullwidth',
		'starter_options_header',
		__( 'Header a tutta larghezza', 'slug-theme' ),
		false,
		__( 'Fino a 1920px.', 'slug-theme' ),
		20
	);

	/* Social e icone: stile, divisore, ordine */
	starter_customizer_heading( $wp_customize, 'starter_heading_header_tools', 'starter_options_header', __( 'Social e icone', 'slug-theme' ), 25 );

	starter_customizer_select(
		$wp_customize,
		'starter_header_icon_style',
		'starter_options_header',
		__( 'Stile delle icone', 'slug-theme' ),
		array(
			'boxed' => __( 'Con bordo', 'slug-theme' ),
			'plain' => __( 'Solo icona', 'slug-theme' ),
			'tight' => __( 'Semplice', 'slug-theme' ),
		),
		'boxed',
		__( 'Vale per social e icone dell\'header.', 'slug-theme' ),
		26
	);

	starter_customizer_select(
		$wp_customize,
		'starter_header_tools_order',
		'starter_options_header',
		__( 'Ordine: social e icone', 'slug-theme' ),
		array(
			'social-first' => __( 'Prima i social, poi le icone', 'slug-theme' ),
			'icons-first'  => __( 'Prima le icone, poi i social', 'slug-theme' ),
		),
		'social-first',
		__( 'Quale gruppo sta a sinistra.', 'slug-theme' ),
		27
	);

	starter_customizer_checkbox(
		$wp_customize,
		'starter_header_divider',
		'starter_options_header',
		__( 'Divisore tra social e icone', 'slug-theme' ),
		false,
		'',
		28
	);

	/* Icone */
	starter_customizer_heading( $wp_customize, 'starter_heading_header_icons', 'starter_options_header', __( 'Icone nell\'header', 'slug-theme' ), 30 );

	starter_customizer_checkbox(
		$wp_customize,
		'starter_header_show_search',
		'starter_options_header',
		__( 'Mostra la ricerca', 'slug-theme' ),
		true,
		starter_has_woocommerce() ? __( 'Pagine, articoli e prodotti.', 'slug-theme' ) : '',
		31
	);

	if ( starter_has_woocommerce() ) {
		starter_customizer_checkbox(
			$wp_customize,
			'starter_header_show_account',
			'starter_options_header',
			__( 'Mostra l\'icona Account', 'slug-theme' ),
			false,
			'',
			32
		);

		starter_customizer_checkbox(
			$wp_customize,
			'starter_header_show_wishlist',
			'starter_options_header',
			__( 'Mostra l\'icona Preferiti', 'slug-theme' ),
			false,
			__( 'Pagina in Opzioni → Shop.', 'slug-theme' ),
			33
		);

		starter_customizer_checkbox(
			$wp_customize,
			'starter_header_show_cart',
			'starter_options_header',
			__( 'Mostra l\'icona Carrello', 'slug-theme' ),
			false,
			'',
			34
		);
	}

	$starter_has_langs = defined( 'ICL_SITEPRESS_VERSION' ) || function_exists( 'starter_lingue_enabled' ); // Opzioni delle lingue solo con WPML o Orub Lingue.

	if ( $starter_has_langs ) {
		/* Menu traduzioni */
		starter_customizer_heading( $wp_customize, 'starter_heading_header_lang', 'starter_options_header', __( 'Menu traduzioni', 'slug-theme' ), 34 );

		starter_customizer_checkbox(
			$wp_customize,
			'starter_header_show_lang',
			'starter_options_header',
			__( 'Mostra il selettore lingua', 'slug-theme' ),
			true,
			'',
			35
		);

		starter_customizer_select(
			$wp_customize,
			'starter_header_lang_style',
			'starter_options_header',
			__( 'Aspetto del selettore lingua', 'slug-theme' ),
			array(
				'button'   => __( 'Pulsante con icona', 'slug-theme' ),
				'list'     => __( 'Elenco', 'slug-theme' ),
				'dropdown' => __( 'Menu a tendina', 'slug-theme' ),
			),
			'button',
			'',
			36
		);

		starter_customizer_select(
			$wp_customize,
			'starter_header_lang_place',
			'starter_options_header',
			__( 'Posizione del selettore lingua', 'slug-theme' ),
			array(
				'after-menu'   => __( 'Dopo il menu', 'slug-theme' ),
				'after-social' => __( 'Dopo i social', 'slug-theme' ),
				'last'         => __( 'Per ultimo', 'slug-theme' ),
			),
			'last',
			'',
			37
		);

		starter_customizer_checkbox( $wp_customize, 'starter_header_lang_flags', 'starter_options_header', __( 'Mostra le bandierine', 'slug-theme' ), false, '', 38 );
		starter_customizer_checkbox( $wp_customize, 'starter_header_lang_current', 'starter_options_header', __( 'Mostra anche la lingua corrente', 'slug-theme' ), true, '', 39 );

		starter_customizer_select(
			$wp_customize,
			'starter_header_lang_text',
			'starter_options_header',
			__( 'Testo della lingua', 'slug-theme' ),
			array(
				'name' => __( 'Nome (es. English)', 'slug-theme' ),
				'code' => __( 'Sigla (es. EN)', 'slug-theme' ),
			),
			'name',
			'',
			37
		);

		// Spento il selettore, le altre opzioni spariscono; posizione, testo, bandierine e lingua corrente valgono per elenco e tendina, non per il pulsante con icona.
		foreach ( array( 'starter_header_lang_style', 'starter_header_lang_place', 'starter_header_lang_text', 'starter_header_lang_flags', 'starter_header_lang_current' ) as $starter_id ) {
			$wp_customize->get_control( $starter_id )->active_callback = static function () use ( $wp_customize, $starter_id ) {
				return $wp_customize->get_setting( 'starter_header_show_lang' )->value()
					&& ( 'starter_header_lang_style' === $starter_id || 'button' !== (string) $wp_customize->get_setting( 'starter_header_lang_style' )->value() );
			};
		}
	}

	/* Logo che cambia scrollando */
	starter_customizer_heading( $wp_customize, 'starter_heading_header_logo', 'starter_options_header', __( 'Logo allo scorrimento', 'slug-theme' ), 40 );

	starter_customizer_select(
		$wp_customize,
		'starter_header_scroll_logo',
		'starter_options_header',
		__( 'Effetto', 'slug-theme' ),
		array(
			'none'  => __( 'Resta uguale', 'slug-theme' ),
			'small' => __( 'Diventa più piccolo', 'slug-theme' ),
			'icon'  => __( 'Diventa un\'icona che carico io', 'slug-theme' ),
		),
		'none',
		'',
		41
	);

	$wp_customize->add_setting(
		'starter_header_logo_icon',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'starter_header_logo_icon',
			array(
				'label'       => __( 'Icona del logo (scroll)', 'slug-theme' ),
				'description' => __( 'Immagine quadrata, massimo 256×256.', 'slug-theme' ),
				'section'     => 'starter_options_header',
				'priority'    => 42,
				'settings'    => 'starter_header_logo_icon',
			)
		)
	);

	starter_customizer_heading( $wp_customize, 'starter_heading_corners', 'starter_options_general', __( 'Bordi del sito', 'slug-theme' ), 4.05 );

	/* Angoli: un solo raggio per card, tab, immagini e riquadri (i pulsanti hanno il loro in Opzioni → Pulsanti). In cima a Generale, subito dopo la larghezza del contenuto: è una delle prime cose da impostare. */
	starter_customizer_select(
		$wp_customize,
		'starter_corner_radius',
		'starter_options_general',
		__( 'Angoli', 'slug-theme' ),
		array(
			'none'   => __( 'Nessuno (angoli vivi)', 'slug-theme' ),
			'sm'     => __( 'Piccoli (sm)', 'slug-theme' ),
			'md'     => __( 'Medi (md)', 'slug-theme' ),
			'lg'     => __( 'Grandi (lg)', 'slug-theme' ),
			'xl'     => __( 'Molto grandi (xl)', 'slug-theme' ),
			'custom' => __( 'Valore mio (px)', 'slug-theme' ),
		),
		'md',
		__( 'Card, tab, immagini, riquadri. Anche i pulsanti senza un loro valore.', 'slug-theme' ),
		4.1
	);

	$wp_customize->add_setting(
		'starter_corner_radius_custom',
		array(
			'default'           => 12,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'starter_corner_radius_custom',
		array(
			'type'            => 'number',
			'section'         => 'starter_options_general',
			'label'           => __( 'Il tuo valore (px)', 'slug-theme' ),
			'description'     => __( 'Da 0 a 80.', 'slug-theme' ),
			'input_attrs'     => array(
				'min' => 0,
				'max' => 80,
			),
			'priority'        => 4.2,
		)
	);

	/* --------------------------------------------------------------- Generale */
	starter_customizer_checkbox(
		$wp_customize,
		'starter_breadcrumbs',
		'starter_options_general',
		__( 'Mostra', 'slug-theme' ),
		false,
		__( 'Tranne in home.', 'slug-theme' ),
		206
	);

	starter_customizer_heading( $wp_customize, 'starter_heading_breadcrumbs', 'starter_options_general', __( 'Briciole di pane', 'slug-theme' ), 205 );

	starter_customizer_select(
		$wp_customize,
		'starter_breadcrumbs_style',
		'starter_options_general',
		__( 'Stile', 'slug-theme' ),
		array(
			'inline' => __( 'Nel titolo della pagina (come Chi siamo, Servizi)', 'slug-theme' ),
			'bar'    => __( 'Fascia con bordo sotto l\'header', 'slug-theme' ),
		),
		'inline',
		'',
		207
	);

	starter_customizer_heading( $wp_customize, 'starter_heading_whatsapp', 'starter_options_general', __( 'WhatsApp', 'slug-theme' ), 220 );

	$wp_customize->add_setting(
		'starter_whatsapp_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'starter_whatsapp_url',
		array(
			'type'        => 'url',
			'section'     => 'starter_options_general',
			'label'       => __( 'Link', 'slug-theme' ),
			'description' => __( 'Es. https://wa.me/393331234567. Vuoto = nessun pulsante.', 'slug-theme' ),
			'priority'    => 221,
		)
	);

	$wp_customize->add_setting(
		'starter_whatsapp_text',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'starter_whatsapp_text',
		array(
			'type'        => 'text',
			'section'     => 'starter_options_general',
			'label'       => __( 'Testo del pulsante', 'slug-theme' ),
			'description' => __( 'Vuoto = "Scrivici su WhatsApp".', 'slug-theme' ),
			'priority'    => 222,
		)
	);

	/* ------------------------------------------------------------------- Shop */
	if ( starter_has_woocommerce() ) {
		$wp_customize->add_section(
			'starter_options_shop',
			array(
				'title'       => __( 'Shop', 'slug-theme' ),
				'description' => '',
				'panel'       => 'starter_options',
				'priority'    => 12,
			)
		);

		starter_customizer_heading( $wp_customize, 'starter_heading_shop_filters', 'starter_options_shop', __( 'Filtri', 'slug-theme' ), 1 );

		starter_customizer_checkbox(
			$wp_customize,
			'starter_shop_filters',
			'starter_options_shop',
			__( 'Attiva i filtri nella pagina Shop', 'slug-theme' ),
			false,
			'',
			2
		);

		starter_customizer_select(
			$wp_customize,
			'starter_shop_columns',
			'starter_options_shop',
			__( 'Colonne dei prodotti', 'slug-theme' ),
			array(
				2 => __( '2 colonne', 'slug-theme' ),
				3 => __( '3 colonne', 'slug-theme' ),
				4 => __( '4 colonne', 'slug-theme' ),
			),
			4,
			__( 'Su desktop; su tablet e telefono si riducono da sole.', 'slug-theme' ),
			8
		);

		starter_customizer_checkbox( $wp_customize, 'starter_shop_test_mode', 'starter_options_shop', __( 'Negozio in test', 'slug-theme' ), false, __( 'Avviso giallo sotto il footer. Da spegnere online.', 'slug-theme' ), 30 );

		$wp_customize->add_setting(
			'starter_shop_test_text',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			'starter_shop_test_text',
			array(
				'type'        => 'text',
				'section'     => 'starter_options_shop',
				'label'       => __( 'Testo dell\'avviso', 'slug-theme' ),
				'description' => __( 'Vuoto = testo standard.', 'slug-theme' ),
				'priority'    => 31,
			)
		);

		starter_customizer_checkbox( $wp_customize, 'starter_shop_show_count', 'starter_options_shop', __( 'Mostra il numero di prodotti', 'slug-theme' ), false, __( 'Es. "12 prodotti" sopra la griglia.', 'slug-theme' ), 9 );
		starter_customizer_checkbox( $wp_customize, 'starter_shop_filters_in_categories', 'starter_options_shop', __( 'Filtri anche nelle pagine delle categorie', 'slug-theme' ), false, '', 3 );
		starter_customizer_checkbox( $wp_customize, 'starter_shop_filter_search', 'starter_options_shop', __( 'Filtro: ricerca con suggerimenti', 'slug-theme' ), true, '', 4 );
		starter_customizer_checkbox( $wp_customize, 'starter_shop_filter_category', 'starter_options_shop', __( 'Filtro: categoria', 'slug-theme' ), true, '', 5 );
		starter_customizer_checkbox( $wp_customize, 'starter_shop_filter_price', 'starter_options_shop', __( 'Filtro: prezzo (da / a)', 'slug-theme' ), true, '', 6 );
		starter_customizer_checkbox(
			$wp_customize,
			'starter_shop_filter_attributes',
			'starter_options_shop',
			__( 'Filtri: attributi (Colore, Materiale…)', 'slug-theme' ),
			true,
			'',
			7
		);

		starter_customizer_heading( $wp_customize, 'starter_heading_shop_card', 'starter_options_shop', __( 'Card prodotto', 'slug-theme' ), 10 );

		starter_customizer_checkbox( $wp_customize, 'starter_shop_card_wishlist', 'starter_options_shop', __( 'Cuore "preferiti" sulla card', 'slug-theme' ), true, '', 11 );
		starter_customizer_checkbox( $wp_customize, 'starter_shop_card_add_to_cart', 'starter_options_shop', __( 'Pulsante "Aggiungi al carrello" all\'hover', 'slug-theme' ), true, '', 12 );
		starter_customizer_checkbox( $wp_customize, 'starter_shop_card_hover_image', 'starter_options_shop', __( 'Seconda foto all\'hover', 'slug-theme' ), true, '', 13 );
		starter_customizer_checkbox( $wp_customize, 'starter_shop_card_categories', 'starter_options_shop', __( 'Mostra le categorie', 'slug-theme' ), true, '', 14 );
		starter_customizer_checkbox( $wp_customize, 'starter_shop_card_description', 'starter_options_shop', __( 'Mostra la descrizione breve', 'slug-theme' ), false, '', 15 );

		starter_customizer_heading( $wp_customize, 'starter_heading_shop_pages', 'starter_options_shop', __( 'Pagine e cassa', 'slug-theme' ), 20 );

		$wp_customize->add_setting(
			'starter_shop_wishlist_page',
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);

		$wp_customize->add_control(
			'starter_shop_wishlist_page',
			array(
				'type'        => 'dropdown-pages',
				'section'     => 'starter_options_shop',
				'label'       => __( 'Pagina dei preferiti', 'slug-theme' ),
				'description' => __( 'Pagina con [starter_preferiti]. Vuoto = /preferiti/.', 'slug-theme' ),
				'priority'    => 21,
			)
		);

		starter_customizer_checkbox(
			$wp_customize,
			'starter_shop_invoice_fields',
			'starter_options_shop',
			__( 'Cassa: campi per la fattura', 'slug-theme' ),
			true,
			__( 'P. IVA, Codice fiscale, SDI e PEC (facoltativi).', 'slug-theme' ),
			22
		);
	}

	/* ------------------------------------------------------------ Prestazioni */
	$wp_customize->add_section(
		'starter_options_perf',
		array(
			'title'       => __( 'Prestazioni', 'slug-theme' ),
			'description' => sprintf(
				/* translators: %s: link alla pagina Media → Ottimizza immagini. */
				__( 'WebP e script non bloccanti sono automatici. Immagini già caricate: %s.', 'slug-theme' ),
				'<a href="' . esc_url( admin_url( 'upload.php?page=starter-media-optimize' ) ) . '" target="_blank">' . esc_html__( 'Media → Ottimizza immagini', 'slug-theme' ) . '</a>'
			),
			'panel'       => 'starter_options',
			'priority'    => 14,
		)
	);

	starter_customizer_heading( $wp_customize, 'starter_heading_perf_server', 'starter_options_perf', __( 'Server', 'slug-theme' ), 0.9 );
	starter_customizer_heading( $wp_customize, 'starter_heading_perf_media', 'starter_options_perf', __( 'Immagini e video', 'slug-theme' ), 1.9 );
	starter_customizer_heading( $wp_customize, 'starter_heading_perf_icons', 'starter_options_perf', __( 'Icone del sito', 'slug-theme' ), 2.47 );
	starter_customizer_heading( $wp_customize, 'starter_heading_perf_code', 'starter_options_perf', __( 'Font, CSS e script', 'slug-theme' ), 2.9 );

	starter_customizer_checkbox( $wp_customize, 'starter_perf_htaccess', 'starter_options_perf', __( 'Compressione e cache (.htaccess)', 'slug-theme' ), true, __( 'Solo Apache o LiteSpeed.', 'slug-theme' ), 1 );
	starter_customizer_checkbox( $wp_customize, 'starter_perf_local_fonts', 'starter_options_perf', __( 'Google Fonts serviti dal tuo sito', 'slug-theme' ), true, __( 'Niente richieste a Google.', 'slug-theme' ), 2.95 );
	starter_customizer_checkbox( $wp_customize, 'starter_perf_preload_hero', 'starter_options_perf', __( 'Precarica la foto di apertura (hero)', 'slug-theme' ), true, '', 2.45 );
	starter_customizer_checkbox( $wp_customize, 'starter_perf_cf7_lazy', 'starter_options_perf', __( 'Carica Contact Form 7 solo dove c\'è un modulo', 'slug-theme' ), true, '', 3 );
	starter_customizer_checkbox( $wp_customize, 'starter_perf_avif', 'starter_options_perf', __( 'Immagini AVIF (con ripiego WebP)', 'slug-theme' ), true, __( 'Serve PHP con AVIF.', 'slug-theme' ), 2.2 );

	$wp_customize->add_setting(
		'starter_perf_avif_quality',
		array(
			'default'           => 60,
			'sanitize_callback' => function ( $value ) {
				return max( 40, min( 90, (int) $value ) );
			},
		)
	);

	$wp_customize->add_control(
		'starter_perf_avif_quality',
		array(
			'type'        => 'number',
			'section'     => 'starter_options_perf',
			'label'       => __( 'Qualità AVIF (40–90)', 'slug-theme' ),
			'description' => __( 'Consigliato 60. Vale per le nuove immagini.', 'slug-theme' ),
			'input_attrs' => array( 'min' => 40, 'max' => 90, 'step' => 1 ),
			'priority'    => 2.3,
			// Solo con "Immagini AVIF" acceso: vale solo per gli .avif (il WebP è sempre a qualità 80).
			'active_callback' => function () use ( $wp_customize ) {
				return (bool) $wp_customize->get_setting( 'starter_perf_avif' )->value();
			},
		)
	);

	$wp_customize->add_setting(
		'starter_perf_webp_quality',
		array(
			'default'           => 80,
			'sanitize_callback' => function ( $value ) {
				return max( 40, min( 95, (int) $value ) );
			},
		)
	);

	$wp_customize->add_control(
		'starter_perf_webp_quality',
		array(
			'type'        => 'number',
			'section'     => 'starter_options_perf',
			'label'       => __( 'Qualità WebP (40–95)', 'slug-theme' ),
			'description' => __( 'Consigliato 80. Vale per le nuove immagini.', 'slug-theme' ),
			'input_attrs' => array( 'min' => 40, 'max' => 95, 'step' => 1 ),
			'priority'    => 2.1,
		)
	);

	starter_customizer_checkbox( $wp_customize, 'starter_perf_webm', 'starter_options_perf', __( 'Video WebM (con ripiego mp4)', 'slug-theme' ), true, __( 'Stesso nome dell\'mp4 (film.webm).', 'slug-theme' ), 2.4 );
	starter_customizer_checkbox( $wp_customize, 'starter_perf_favicon', 'starter_options_perf', __( 'Favicon .ico e icone per Google, Android e Apple', 'slug-theme' ), true, __( 'Dall\'icona del sito (512×512).', 'slug-theme' ), 2.5 );
	starter_customizer_checkbox( $wp_customize, 'starter_perf_bundle', 'starter_options_perf', __( 'Unisci CSS e JS in un solo file', 'slug-theme' ), false, __( 'Se qualcosa si rompe, spegni.', 'slug-theme' ), 5 );
	starter_customizer_checkbox( $wp_customize, 'starter_perf_minify_html', 'starter_options_perf', __( 'Comprimi il codice HTML', 'slug-theme' ), false, '', 6 );
	starter_customizer_checkbox( $wp_customize, 'starter_perf_no_migrate', 'starter_options_perf', __( 'Togli jQuery Migrate', 'slug-theme' ), true, __( 'Spegni se un vecchio plugin smette di funzionare.', 'slug-theme' ), 4 );

	/* ------------------------------------------------------------------- Blog */
	$wp_customize->add_section(
		'starter_options_blog',
		array(
			'title'       => __( 'Blog', 'slug-theme' ),
			'description' => '',
			'panel'       => 'starter_options',
			'priority'    => 13,
		)
	);

	$blog = 'starter_options_blog';
	$def  = starter_blog_defaults();

	starter_customizer_heading( $wp_customize, 'starter_heading_blog_layout', $blog, __( 'Struttura', 'slug-theme' ), 1 );

	starter_customizer_checkbox( $wp_customize, 'starter_blog_aside_list', $blog, __( 'Aside nell\'elenco articoli', 'slug-theme' ), $def['aside_list'], __( 'Ricerca, categorie, ultimi articoli, tag.', 'slug-theme' ), 2 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_aside_single', $blog, __( 'Aside negli articoli', 'slug-theme' ), $def['aside_single'], '', 3 );

	starter_customizer_checkbox( $wp_customize, 'starter_blog_filters', $blog, __( 'Filtri per categoria sopra l\'elenco', 'slug-theme' ), $def['filters'], __( 'Con il numero di articoli.', 'slug-theme' ), 3.2 );

	$wp_customize->add_setting(
		'starter_blog_single_width',
		array(
			'default'           => 0,
			'sanitize_callback' => function ( $value ) {
				$value = (int) $value;

				return $value >= 320 ? min( 2400, $value ) : 0;
			},
		)
	);

	$wp_customize->add_control(
		'starter_blog_single_width',
		array(
			'type'            => 'number',
			'section'         => $blog,
			'label'           => __( 'Larghezza massima dell\'articolo (px)', 'slug-theme' ),
			'description'     => __( 'Vuoto o 0 = tutta la larghezza.', 'slug-theme' ),
			'input_attrs'     => array( 'min' => 0, 'max' => 2400, 'step' => 10, 'placeholder' => '0' ),
			'priority'        => 3.1,
			'active_callback' => function () use ( $wp_customize ) {
				$setting = $wp_customize->get_setting( 'starter_blog_aside_single' );

				return ! ( $setting ? $setting->value() : starter_blog_defaults()['aside_single'] );
			},
		)
	);

	starter_customizer_checkbox( $wp_customize, 'starter_blog_aside_sticky', $blog, __( 'Aside fissa', 'slug-theme' ), $def['aside_sticky'], '', 3.15 );

	// Aside fissa: visibile solo se almeno una delle due aside è attiva.
	$wp_customize->get_control( 'starter_blog_aside_sticky' )->active_callback = function () use ( $wp_customize ) {
		foreach ( array( 'aside_list', 'aside_single' ) as $key ) {
			$setting = $wp_customize->get_setting( "starter_blog_{$key}" );

			if ( $setting ? $setting->value() : starter_blog_defaults()[ $key ] ) {
				return true;
			}
		}

		return false;
	};

	$wp_customize->add_setting(
		'starter_blog_columns',
		array(
			'default'           => 3,
			'sanitize_callback' => function ( $value ) {
				return in_array( (int) $value, array( 1, 2, 3, 4 ), true ) ? (int) $value : 3;
			},
		)
	);

	$wp_customize->add_control(
		'starter_blog_columns',
		array(
			'type'        => 'select',
			'section'     => $blog,
			'label'       => __( 'Colonne dell\'elenco articoli', 'slug-theme' ),
			'choices'     => array(
				1 => __( '1 colonna', 'slug-theme' ),
				2 => __( '2 colonne', 'slug-theme' ),
				3 => __( '3 colonne', 'slug-theme' ),
				4 => __( '4 colonne', 'slug-theme' ),
			),
			'priority'    => 4,
		)
	);

	// Articoli per pagina: è l'opzione di WordPress (Impostazioni → Lettura), modificata da qui.
	$wp_customize->add_setting(
		'posts_per_page',
		array(
			'type'              => 'option',
			'default'           => 9,
			'capability'        => 'manage_options',
			'sanitize_callback' => function ( $value ) {
				return max( 1, min( 50, (int) $value ) );
			},
		)
	);

	$wp_customize->add_control(
		'posts_per_page',
		array(
			'type'        => 'number',
			'section'     => $blog,
			'label'       => __( 'Articoli per pagina', 'slug-theme' ),
			'description' => '',
			'input_attrs' => array( 'min' => 1, 'max' => 50 ),
			'priority'    => 4.5,
		)
	);

	starter_customizer_checkbox(
		$wp_customize,
		'starter_blog_featured',
		$blog,
		__( 'Ultimo articolo in evidenza', 'slug-theme' ),
		$def['featured'],
		'',
		5
	);

	// Articolo scelto a mano per l'evidenza della pagina Blog.
	$featured_choices = array( 0 => __( 'Automatico (tag/categoria "In evidenza", altrimenti l\'ultimo)', 'slug-theme' ) );

	foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 100, 'orderby' => 'date', 'order' => 'DESC', 'suppress_filters' => true ) ) as $featured_post ) {
		$featured_choices[ $featured_post->ID ] = wp_html_excerpt( get_the_title( $featured_post ), 70, '…' );
	}

	$wp_customize->add_setting(
		'starter_blog_featured_post',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'starter_blog_featured_post',
		array(
			'type'        => 'select',
			'section'     => $blog,
			'label'       => __( 'Articolo in evidenza scelto a mano', 'slug-theme' ),
			'description' => __( 'Tra gli ultimi 100.', 'slug-theme' ),
			'choices'     => $featured_choices,
			'priority'    => 5.5,
		)
	);

	starter_customizer_heading( $wp_customize, 'starter_heading_blog_list', $blog, __( 'Card dell\'elenco', 'slug-theme' ), 10 );

	starter_customizer_checkbox( $wp_customize, 'starter_blog_list_date', $blog, __( 'Mostra la data', 'slug-theme' ), $def['list_date'], '', 11 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_list_author', $blog, __( 'Mostra l\'autore', 'slug-theme' ), $def['list_author'], '', 12 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_author_link', $blog, __( 'Nome dell\'autore cliccabile', 'slug-theme' ), $def['author_link'], '', 12.5 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_list_cats', $blog, __( 'Mostra le categorie', 'slug-theme' ), $def['list_cats'], '', 13 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_list_tags', $blog, __( 'Mostra i tag', 'slug-theme' ), $def['list_tags'], '', 14 );

	starter_customizer_heading( $wp_customize, 'starter_heading_blog_single', $blog, __( 'Articolo', 'slug-theme' ), 20 );

	starter_customizer_checkbox( $wp_customize, 'starter_blog_single_date', $blog, __( 'Mostra la data', 'slug-theme' ), $def['single_date'], '', 21 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_single_author', $blog, __( 'Mostra l\'autore', 'slug-theme' ), $def['single_author'], '', 22 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_single_cats', $blog, __( 'Mostra le categorie', 'slug-theme' ), $def['single_cats'], '', 23 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_toc', $blog, __( 'Sommario', 'slug-theme' ), $def['toc'], '', 28 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_single_tags', $blog, __( 'Mostra i tag (a fine articolo)', 'slug-theme' ), $def['single_tags'], '', 24 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_author_box', $blog, __( 'Riquadro autore a fine articolo', 'slug-theme' ), $def['author_box'], __( 'Da Utenti → Profilo.', 'slug-theme' ), 25 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_related', $blog, __( 'Articoli correlati', 'slug-theme' ), $def['related'], '', 26 );
	starter_customizer_checkbox( $wp_customize, 'starter_blog_share', $blog, __( 'Pulsanti "Condividi"', 'slug-theme' ), $def['share'], '', 27 );
}
add_action( 'customize_register', 'starter_customize_register_extra', 20 );
