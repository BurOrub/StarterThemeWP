<?php
/**
 * CookieYes in italiano.
 *
 * CookieYes (plugin "cookie-law-info") nasce in inglese: banner, categorie e pulsanti escono in inglese anche su un sito
 * italiano. Qui si usano i testi italiani che il plugin stesso porta con sé (con qualche ritocco alle traduzioni più
 * rigide, es. "Accettare tutto" → "Accetta tutto") e si imposta l'italiano come lingua del banner.
 *
 * - parte da sola una volta, la prima volta che si apre l'amministrazione dopo aver installato il plugin;
 * - si può rilanciare da Strumenti → Contenuti di prova → "Imposta CookieYes in italiano" (utile se qualcuno
 *   ha rimesso l'inglese o dopo aver ricreato il banner).
 * Non tocca colori, posizione, tipo di banner né i cookie che hai già descritto a mano.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Cartella con i testi per lingua del plugin ('' se il plugin non c'è o ha un'altra struttura). */
function starter_cookieyes_dir() {
	$dir = WP_PLUGIN_DIR . '/cookie-law-info/lite/admin/modules/';

	return file_exists( $dir . 'banners/includes/contents/it.json' ) ? $dir : '';
}

/* True se CookieYes è installato e caricato. */
function starter_cookieyes_active() {
	return function_exists( 'cky_default_language' ) && '' !== starter_cookieyes_dir();
}

/* Ritocchi alle traduzioni del plugin (più naturali per un sito italiano). */
function starter_cookieyes_polish( $json ) {
	return str_replace(
		array(
			'"Accettare tutto"',
			'"Vicino"',
			'"Abilitare"',
			'"Disattivare"',
			'"Politica sui cookie"',
			'"descrizione"',
			'categorizzatati',
			'Si prega di accettare il consenso ai cookie',
		),
		array(
			'"Accetta tutto"',
			'"Chiudi"',
			'"Abilita"',
			'"Disabilita"',
			'"Informativa privacy"',
			'"Descrizione"',
			'categorizzati',
			'Accetta i cookie per vedere questo contenuto',
		),
		$json
	);
}

/**
 * Imposta l'italiano come lingua di CookieYes: impostazioni, banner (testi) e categorie.
 *
 * @return bool true se è stato fatto qualcosa.
 */
function starter_cookieyes_set_italian() {
	if ( ! starter_cookieyes_active() ) {
		return false;
	}

	global $wpdb;

	$dir     = starter_cookieyes_dir();
	$banners = json_decode( starter_cookieyes_polish( (string) file_get_contents( $dir . 'banners/includes/contents/it.json' ) ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- file del plugin, in locale.
	$cats    = json_decode( starter_cookieyes_polish( (string) file_get_contents( $dir . 'cookies/includes/contents/categories/it.json' ) ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- idem.

	if ( ! is_array( $banners ) || ! is_array( $cats ) ) {
		return false;
	}

	// 1. Lingua del plugin.
	$settings                          = (array) get_option( 'cky_settings', array() );
	$settings['languages']['default']  = 'it';
	$settings['languages']['selected'] = array( 'it' );
	update_option( 'cky_settings', $settings );

	// 2. Banner: testi italiani; il pulsante "Informativa privacy" attivo (porta alla pagina scelta in Impostazioni → Privacy).
	$table = $wpdb->prefix . 'cky_banners';
	$rows  = $wpdb->get_results( "SELECT banner_id, settings FROM {$wpdb->prefix}cky_banners" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared

	foreach ( (array) $rows as $row ) {
		$config = json_decode( (string) $row->settings, true );

		if ( ! is_array( $config ) ) {
			continue;
		}

		$law = isset( $config['settings']['applicableLaw'] ) ? $config['settings']['applicableLaw'] : 'gdpr';

		if ( empty( $banners[ $law ] ) ) {
			continue;
		}

		$config['settings']['languages'] = array(
			'default'  => 'it',
			'selected' => array( 'it' ),
		);

		if ( isset( $config['config']['notice']['elements']['buttons']['elements']['readMore'] ) ) {
			$config['config']['notice']['elements']['buttons']['elements']['readMore']['status'] = true;
		}

		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$table,
			array(
				'settings' => wp_json_encode( $config ),
				'contents' => wp_json_encode( array( 'it' => $banners[ $law ] ) ),
			),
			array( 'banner_id' => (int) $row->banner_id )
		);
	}

	// 3. Categorie (Necessari, Funzionali…): nome e descrizione in italiano.
	$cat_table = $wpdb->prefix . 'cky_cookie_categories';
	$cat_rows  = $wpdb->get_results( "SELECT category_id, slug FROM {$wpdb->prefix}cky_cookie_categories" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared

	foreach ( (array) $cat_rows as $row ) {
		if ( empty( $cats[ $row->slug ] ) ) {
			continue;
		}

		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$cat_table,
			array(
				'name'        => wp_json_encode( array( 'it' => $cats[ $row->slug ]['name'] ) ),
				'description' => wp_json_encode( array( 'it' => $cats[ $row->slug ]['description'] ) ),
			),
			array( 'category_id' => (int) $row->category_id )
		);
	}

	// 4. Svuota le copie già pronte (il banner si rigenera nella lingua nuova).
	update_option( 'cky_banner_template', '' );

	$transients = $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_cky\\_%' OR option_name LIKE '\\_transient\\_timeout\\_cky\\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared

	foreach ( (array) $transients as $name ) {
		delete_option( $name );
	}

	wp_cache_flush();
	update_option( 'starter_cookieyes_it', 1 );
	do_action( 'starter_cookieyes_updated' ); // Starter Lingue rimette le traduzioni.

	return true;
}

/* La prima volta che si entra in amministrazione con CookieYes ancora in inglese, lo passa in italiano. */
add_action(
	'admin_init',
	function () {
		if ( get_option( 'starter_cookieyes_it' ) || ! starter_cookieyes_active() || ! str_starts_with( (string) get_locale(), 'it' ) ) {
			return;
		}

		if ( 'en' === cky_default_language() ) {
			starter_cookieyes_set_italian();
		}
	}
);

add_action(
	'admin_post_starter_cookieyes_it',
	function () {
		check_admin_referer( 'starter_demo' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Non hai i permessi per farlo.', 'slug-theme' ) );
		}

		$ok = starter_cookieyes_set_italian();

		wp_safe_redirect(
			add_query_arg(
				'starter_demo_done',
				rawurlencode( $ok ? __( 'CookieYes impostato in italiano.', 'slug-theme' ) : __( 'CookieYes non è installato o non è attivo.', 'slug-theme' ) ),
				admin_url( 'tools.php?page=starter-demo' )
			)
		);
		exit;
	}
);

/* ============================================================ Stile del sito, categorie e cookie degli strumenti di analisi */

/* "#abc" o "#aabbcc" → array( r, g, b ); false se non è un colore esadecimale. */
function starter_cookieyes_rgb( $hex ) {
	$hex = ltrim( trim( (string) $hex ), '#' );

	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( ! preg_match( '/^[0-9a-f]{6}$/i', $hex ) ) {
		return false;
	}

	return array( hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
}

/* Colore intermedio tra due esadecimali ($amount = quanto di $b, da 0 a 1). */
function starter_cookieyes_mix( $a, $b, $amount ) {
	$ra = starter_cookieyes_rgb( $a );
	$rb = starter_cookieyes_rgb( $b );

	if ( ! $ra || ! $rb ) {
		return $a;
	}

	$out = '#';

	for ( $i = 0; $i < 3; $i++ ) {
		$out .= str_pad( dechex( (int) round( $ra[ $i ] * ( 1 - $amount ) + $rb[ $i ] * $amount ) ), 2, '0', STR_PAD_LEFT );
	}

	return $out;
}

/* Bianco o nero, a seconda di quale si legge meglio sul colore dato. */
function starter_cookieyes_on( $hex ) {
	$rgb = starter_cookieyes_rgb( $hex );

	if ( ! $rgb ) {
		return '#ffffff';
	}

	return ( 0.299 * $rgb[0] + 0.587 * $rgb[1] + 0.114 * $rgb[2] ) > 160 ? '#111111' : '#ffffff';
}

/**
 * Adatta CookieYes al sito: colori presi dalla tavolozza, Accetta e Rifiuta identici (stessa evidenza, come chiede il Garante),
 * scadenza del consenso a 6 mesi, banner a riquadro in basso a sinistra, testi con i link alle pagine Privacy e Cookie,
 * categorie (solo Necessari e Analitici visibili) e cookie di Google Analytics 4 e Microsoft Clarity, ciascuno con l'indirizzo
 * dello script da bloccare finché manca il consenso. Il Google Consent Mode resta spento: in questa versione del plugin serve un
 * account CookieYes, e il blocco preventivo degli script basta.
 * Si lancia da Strumenti → Contenuti di prova. Non cancella i cookie che hai già aggiunto: aggiorna quelli con lo stesso nome.
 *
 * @return bool true se è stato fatto qualcosa.
 */
function starter_cookieyes_apply_brand() {
	if ( ! starter_cookieyes_active() ) {
		return false;
	}

	global $wpdb;

	$main  = starter_resolve_named_color( starter_color_ref( 'starter_color_btn_primary' ) );
	$bg    = starter_resolve_named_color( starter_color_ref( 'starter_color_background' ) );
	$text  = starter_resolve_named_color( starter_color_ref( 'starter_color_text' ) );
	$main  = starter_cookieyes_rgb( $main ) ? $main : '#1d2327';
	$bg    = starter_cookieyes_rgb( $bg ) ? $bg : '#ffffff';
	$text  = starter_cookieyes_rgb( $text ) ? $text : '#1d2327';
	$line  = starter_cookieyes_mix( $bg, $text, 0.22 );
	$panel = starter_cookieyes_mix( $bg, $text, 0.06 );
	$ink   = starter_cookieyes_on( $main );

	$privacy = starter_demo_page_by_slug( 'privacy-policy' );
	$cookie  = starter_demo_page_by_slug( 'cookie-policy' );
	$privacy = esc_url( $privacy ? get_permalink( $privacy ) : home_url( '/privacy-policy/' ) );
	$cookie  = esc_url( $cookie ? get_permalink( $cookie ) : home_url( '/cookie-policy/' ) );

	$set     = static function ( &$node, $styles ) {
		foreach ( $styles as $key => $value ) {
			$node['styles'][ $key ] = $value;
		}
	};
	$solid   = array( 'color' => $ink, 'background-color' => $main, 'border-color' => $main );
	$outline = array( 'color' => $main, 'background-color' => 'transparent', 'border-color' => $main );

	// 1. Banner: colori, scadenza, posizione, testi (nella lingua del banner: italiano, altrimenti quella che CookieYes usa).
	$lang = 'it';
	$rows = $wpdb->get_results( "SELECT banner_id, settings, contents FROM {$wpdb->prefix}cky_banners" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared

	foreach ( (array) $rows as $row ) {
		$s = json_decode( (string) $row->settings, true );
		$c = json_decode( (string) $row->contents, true );

		if ( ! is_array( $s ) || ! is_array( $c ) || empty( $s['config']['notice'] ) ) {
			continue;
		}

		$s['settings']['consentExpiry'] = array( 'status' => true, 'value' => '180' );
		$s['settings']['type']          = 'box';
		$s['settings']['position']      = 'bottom-left';
		$cfg                            =& $s['config'];

		$set( $cfg['notice'], array( 'background-color' => $bg, 'border-color' => $line ) );
		$set( $cfg['notice']['elements']['title'], array( 'color' => $text ) );
		$set( $cfg['notice']['elements']['description'], array( 'color' => $text ) );
		$buttons =& $cfg['notice']['elements']['buttons']['elements'];
		$set( $buttons['accept'], $solid );
		$set( $buttons['reject'], $solid );
		$set( $buttons['settings'], $outline );

		if ( isset( $buttons['readMore'] ) ) {
			$set( $buttons['readMore'], array( 'color' => $main ) );
			$buttons['readMore']['status'] = false; // I link alle informative stanno già nel testo.
		}

		if ( isset( $buttons['donotSell'] ) ) {
			$buttons['donotSell']['status'] = false;
		}

		unset( $buttons );

		$set( $cfg['categoryPreview']['elements']['title'], array( 'color' => $text ) );
		$set( $cfg['categoryPreview']['elements']['toggle']['states']['active'], array( 'background-color' => $main ) );
		$set( $cfg['categoryPreview']['elements']['toggle']['states']['inactive'], array( 'background-color' => $line ) );
		$set( $cfg['categoryPreview']['elements']['buttons']['elements']['save'], $solid );

		$set( $cfg['preferenceCenter'], array( 'color' => $text, 'background-color' => $bg, 'border-color' => $line ) );

		foreach ( array( 'title', 'description' ) as $key ) {
			$set( $cfg['preferenceCenter']['elements'][ $key ], array( 'color' => $text ) );
			$set( $cfg['preferenceCenter']['elements']['categories']['elements'][ $key ], array( 'color' => $text ) );
		}

		$set( $cfg['preferenceCenter']['elements']['categories']['elements']['toggle']['states']['active'], array( 'background-color' => $main ) );
		$set( $cfg['preferenceCenter']['elements']['categories']['elements']['toggle']['states']['inactive'], array( 'background-color' => $line ) );

		foreach ( array( 'accept', 'reject', 'save' ) as $key ) {
			$set( $cfg['preferenceCenter']['elements']['buttons']['elements'][ $key ], $solid );
		}

		$set( $cfg['auditTable'], array( 'color' => $text, 'background-color' => $panel, 'border-color' => $line ) );
		$set( $cfg['revisitConsent'], array( 'background-color' => $main ) );
		$set( $cfg['revisitConsent']['elements']['title'], array( 'color' => $text ) );
		unset( $cfg );

		$lang = isset( $c['it'] ) ? 'it' : (string) key( $c );

		$c[ $lang ]['notice']['elements']['title']                          = __( 'La tua privacy', 'slug-theme' );
		$c[ $lang ]['notice']['elements']['description'] = '<p>' . sprintf( /* translators: 1: indirizzo della cookie policy, 2: indirizzo della privacy policy. */ __( 'Usiamo cookie tecnici, necessari al funzionamento del sito. Con il tuo consenso usiamo anche strumenti di analisi (Google Analytics, Microsoft Clarity e Google Tag Manager) per capire come viene usato il sito e migliorarlo. Puoi accettare, rifiutare o scegliere cosa consentire. Maggiori informazioni nella <a href="%1$s">cookie policy</a> e nella <a href="%2$s">privacy policy</a>.', 'slug-theme' ), $cookie, $privacy ) . '</p>';
		$c[ $lang ]['notice']['elements']['buttons']['elements']['settings'] = __( 'Personalizza', 'slug-theme' );
		$c[ $lang ]['preferenceCenter']['elements']['title']                = __( 'Preferenze sui cookie', 'slug-theme' );
		$c[ $lang ]['preferenceCenter']['elements']['description'] = '<p>' . sprintf( /* translators: %s: indirizzo della cookie policy. */ __( 'Usiamo i cookie per far funzionare il sito e, solo se lo consenti, per misurarne l’utilizzo. Qui scegli quali categorie attivare: i cookie necessari sono sempre attivi perché il sito non funzionerebbe senza. Trovi il dettaglio di ogni cookie nella <a href="%s">cookie policy</a>. Puoi cambiare idea in qualsiasi momento con l’icona dei cookie in basso a sinistra.', 'slug-theme' ), $cookie ) . '</p>';

		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->prefix . 'cky_banners',
			array(
				'settings'      => wp_json_encode( $s ),
				'contents'      => wp_json_encode( $c ),
				'date_modified' => current_time( 'mysql' ),
			),
			array( 'banner_id' => (int) $row->banner_id )
		);
	}

	// 2. Categorie: nomi, descrizioni, e visibili solo quelle usate.
	$categories = array(
		'necessary'     => array( __( 'Necessari', 'slug-theme' ), __( 'I cookie necessari sono indispensabili per il funzionamento del sito e per ricordare le tue scelte sui cookie. Non possono essere disattivati.', 'slug-theme' ), 1 ),
		'analytics'     => array( __( 'Analitici', 'slug-theme' ), __( 'I cookie analitici ci aiutano a capire come viene usato il sito (pagine visitate, provenienza dei visitatori, mappe di calore e registrazioni anonime delle sessioni) per migliorarlo. Sono usati solo con il tuo consenso: Google Analytics, Microsoft Clarity e Google Tag Manager.', 'slug-theme' ), 1 ),
		'functional'    => array( __( 'Funzionali', 'slug-theme' ), __( 'I cookie funzionali ricordano le tue preferenze (per esempio la lingua). Questo sito non li utilizza.', 'slug-theme' ), 0 ),
		'performance'   => array( __( 'Prestazioni', 'slug-theme' ), __( 'I cookie di prestazione servono a misurare la velocità del sito. Questo sito non li utilizza.', 'slug-theme' ), 0 ),
		'advertisement' => array( __( 'Pubblicitari', 'slug-theme' ), __( 'I cookie pubblicitari servono a mostrare annunci mirati. Questo sito non li utilizza.', 'slug-theme' ), 0 ),
	);
	$cat_id     = array();

	foreach ( $categories as $slug => $data ) {
		$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT category_id FROM {$wpdb->prefix}cky_cookie_categories WHERE slug = %s", $slug ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		if ( ! $id ) {
			continue;
		}

		$cat_id[ $slug ] = $id;
		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->prefix . 'cky_cookie_categories',
			array(
				'name'        => wp_json_encode( array( $lang => $data[0] ) ),
				'description' => wp_json_encode( array( $lang => $data[1] ) ),
				'visibility'  => $data[2],
			),
			array( 'category_id' => $id )
		);
	}

	// 3. Cookie: ciascuno con l'indirizzo dello script che CookieYes blocca finché manca il consenso (colonna url_pattern).
	$host    = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$cookies = array(
		// slug, nome, categoria, descrizione, durata, dominio, 0 proprio / 1 terza parte, script da bloccare.
		array( 'cookieyes-consent', 'cookieyes-consent', 'necessary', __( 'Memorizza le tue preferenze sui cookie, così il banner non viene riproposto a ogni visita.', 'slug-theme' ), __( '6 mesi', 'slug-theme' ), $host, 0, '' ),
		array( 'ga', '_ga', 'analytics', __( 'Google Analytics: assegna un identificativo casuale al browser per raccogliere statistiche aggregate sull’uso del sito.', 'slug-theme' ), __( '2 anni', 'slug-theme' ), $host, 0, 'googletagmanager.com' ),
		array( 'ga-misurazione', '_ga_*', 'analytics', __( 'Google Analytics 4: mantiene lo stato della sessione di navigazione.', 'slug-theme' ), __( '2 anni', 'slug-theme' ), $host, 0, 'google-analytics.com' ),
		array( 'clck', '_clck', 'analytics', __( 'Microsoft Clarity: salva l’identificativo e le preferenze di Clarity per il browser.', 'slug-theme' ), __( '1 anno', 'slug-theme' ), $host, 0, 'clarity.ms' ),
		array( 'clsk', '_clsk', 'analytics', __( 'Microsoft Clarity: collega le pagine viste in una sessione in un’unica registrazione.', 'slug-theme' ), __( '1 giorno', 'slug-theme' ), $host, 0, 'clarity.ms' ),
		array( 'clid', 'CLID', 'analytics', __( 'Microsoft Clarity: identifica la prima volta che Clarity ha visto il browser su un sito che lo usa.', 'slug-theme' ), __( '1 anno', 'slug-theme' ), 'clarity.ms', 1, 'clarity.ms' ),
		array( 'anonchk', 'ANONCHK', 'analytics', __( 'Microsoft Clarity: indica se l’identificativo MUID è trasferito a ANID, usato per la pubblicità. Clarity non usa ANID, quindi il valore è sempre 0.', 'slug-theme' ), __( '10 minuti', 'slug-theme' ), 'c.clarity.ms', 1, 'clarity.ms' ),
		array( 'mr', 'MR', 'analytics', __( 'Microsoft Clarity: indica se il cookie MUID deve essere aggiornato.', 'slug-theme' ), __( '7 giorni', 'slug-theme' ), 'c.clarity.ms', 1, 'clarity.ms' ),
		array( 'muid', 'MUID', 'analytics', __( 'Microsoft: identifica in forma anonima i browser che visitano i siti Microsoft; usato per l’analisi e le registrazioni di Clarity.', 'slug-theme' ), __( '1 anno', 'slug-theme' ), 'clarity.ms', 1, 'clarity.ms' ),
		array( 'sm', 'SM', 'analytics', __( 'Microsoft Clarity: sincronizza il cookie MUID tra i domini Microsoft.', 'slug-theme' ), __( 'sessione', 'slug-theme' ), 'c.clarity.ms', 1, 'clarity.ms' ),
	);
	$table   = $wpdb->prefix . 'cky_cookies';
	$now     = current_time( 'mysql' );

	foreach ( $cookies as $cookie_row ) {
		if ( empty( $cat_id[ $cookie_row[2] ] ) ) {
			continue;
		}

		$values = array(
			'name'          => $cookie_row[1],
			'slug'          => $cookie_row[0],
			'description'   => wp_json_encode( array( $lang => $cookie_row[3] ) ),
			'duration'      => wp_json_encode( array( $lang => $cookie_row[4] ) ),
			'domain'        => $cookie_row[5],
			'category'      => $cat_id[ $cookie_row[2] ],
			'type'          => $cookie_row[6],
			'discovered'    => 0,
			'url_pattern'   => $cookie_row[7],
			'meta'          => '""',
			'date_modified' => $now,
		);
		$exists = (int) $wpdb->get_var( $wpdb->prepare( "SELECT cookie_id FROM {$wpdb->prefix}cky_cookies WHERE slug = %s", $cookie_row[0] ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		if ( $exists ) {
			$wpdb->update( $table, $values, array( 'cookie_id' => $exists ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		} else {
			$wpdb->insert( $table, $values + array( 'date_created' => $now ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
	}

	// 4. Google Consent Mode spento (serve un account CookieYes): il blocco preventivo degli script basta.
	$gcm           = (array) get_option( 'cky_gcm_settings', array() );
	$gcm['status'] = false;
	update_option( 'cky_gcm_settings', $gcm );

	// 5. Copie già pronte del banner.
	update_option( 'cky_banner_template', '' );

	$transients = $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_cky\\_%' OR option_name LIKE '\\_transient\\_timeout\\_cky\\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.NotPrepared

	foreach ( (array) $transients as $name ) {
		delete_option( $name );
	}

	wp_cache_flush();
	do_action( 'starter_cookieyes_updated' );

	return true;
}

add_action(
	'admin_post_starter_cookieyes_brand',
	function () {
		check_admin_referer( 'starter_demo' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Non hai i permessi per farlo.', 'slug-theme' ) );
		}

		$ok = starter_cookieyes_apply_brand();

		wp_safe_redirect(
			add_query_arg(
				'starter_demo_done',
				rawurlencode( $ok ? __( 'CookieYes adattato al sito: colori, categorie e cookie impostati.', 'slug-theme' ) : __( 'CookieYes non è installato o non è attivo.', 'slug-theme' ) ),
				admin_url( 'tools.php?page=starter-demo' )
			)
		);
		exit;
	}
);
