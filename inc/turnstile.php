<?php
/**
 * Cloudflare Turnstile: chiavi uniche e protezione della pagina di accesso.
 *
 * Le due chiavi (del sito e segreta, da dash.cloudflare.com → Turnstile) si inseriscono una volta sola in Personalizza → Opzioni → Generale → Antispam.
 * Se erano già in Contact Form 7 si importano una volta sola qui. Salvando, il tema le copia in Contact Form 7 (Contatto → Integrazione → Turnstile), così i moduli le usano senza altri passaggi. Le stesse chiavi
 * servono alla protezione degli ordini (inc/checkout-turnstile.php) e a quella della pagina di accesso di WordPress (wp-login.php: accesso,
 * registrazione e "password dimenticata"), che si accendono con un'opzione ciascuna.
 *
 * Se Cloudflare non risponde, o la chiave segreta è sbagliata, la pagina di accesso lascia passare: meglio un controllo saltato che un sito
 * dal quale non si entra più. In emergenza si spegne con `define( 'STARTER_TURNSTILE_LOGIN_OFF', true );` in wp-config.php.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Chiavi inserite nelle opzioni del tema; se mancano, quelle già presenti in Contact Form 7. Null se non ce ne sono. */
function starter_turnstile_get_keys() {
	$site   = trim( (string) get_theme_mod( 'starter_turnstile_sitekey', '' ) );
	$secret = trim( (string) get_theme_mod( 'starter_turnstile_secret', '' ) );

	if ( '' !== $site && '' !== $secret ) {
		return array(
			'sitekey' => $site,
			'secret'  => $secret,
		);
	}

	if ( class_exists( 'WPCF7_Turnstile' ) ) {
		$service = WPCF7_Turnstile::get_instance();

		if ( $service->is_active() ) {
			$sitekey = $service->get_sitekey();

			return array(
				'sitekey' => $sitekey,
				'secret'  => $service->get_secret( $sitekey ),
			);
		}
	}

	return null;
}

/* Copia le chiavi del tema in Contact Form 7. Restituisce true se CF7 ora le ha, false se non c'è CF7 o mancano le chiavi. */
function starter_turnstile_sync_cf7() {
	$site   = trim( (string) get_theme_mod( 'starter_turnstile_sitekey', '' ) );
	$secret = trim( (string) get_theme_mod( 'starter_turnstile_secret', '' ) );

	if ( '' === $site || '' === $secret || ! class_exists( 'WPCF7' ) || ! method_exists( 'WPCF7', 'update_option' ) ) {
		return false;
	}

	$wanted = array( $site => $secret );

	if ( WPCF7::get_option( 'turnstile' ) !== $wanted ) {
		WPCF7::update_option( 'turnstile', $wanted );
	}

	return true;
}

/*
 * Chiavi già inserite solo in Contact Form 7: una volta sola, quando le opzioni del tema sono vuote, si copiano nei due campi di Antispam
 * (così l'utente le trova lì e può usarle anche per ordini e pagina di accesso). Non si ripete: se poi le cancella restano cancellate.
 */
add_action(
	'admin_init',
	function () {
		if ( get_option( 'starter_turnstile_imported' ) || ! current_user_can( 'manage_options' ) || ! class_exists( 'WPCF7' ) || ! method_exists( 'WPCF7', 'get_option' ) ) {
			return;
		}

		if ( '' !== trim( (string) get_theme_mod( 'starter_turnstile_sitekey', '' ) ) || '' !== trim( (string) get_theme_mod( 'starter_turnstile_secret', '' ) ) ) {
			update_option( 'starter_turnstile_imported', 1, false );

			return;
		}

		$keys = (array) WPCF7::get_option( 'turnstile' );
		$site = (string) array_key_first( $keys );

		if ( '' !== $site && ! empty( $keys[ $site ] ) ) {
			set_theme_mod( 'starter_turnstile_sitekey', $site );
			set_theme_mod( 'starter_turnstile_secret', (string) $keys[ $site ] );
		}

		update_option( 'starter_turnstile_imported', 1, false );
	}
);

/* Al salvataggio di Personalizza le chiavi arrivano da sole su Contact Form 7. */
add_action(
	'customize_save_after',
	function () {
		starter_turnstile_sync_cf7();
	}
);

/* ------------------------------------------------------------------ opzioni */

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$section = 'starter_options_general';

		if ( ! $wp_customize->get_section( $section ) ) {
			return;
		}

		$cf7 = class_exists( 'WPCF7' )
			? __( 'Quando salvi, le chiavi vengono copiate anche in Contact Form 7 (Contatto → Integrazione → Turnstile).', 'slug-theme' )
			: __( 'Contact Form 7 non è attivo: quando lo attivi, salva di nuovo e le chiavi vengono copiate anche lì.', 'slug-theme' );

		$wp_customize->add_setting( 'starter_turnstile_sitekey', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control(
			'starter_turnstile_sitekey',
			array(
				'type'        => 'text',
				'section'     => $section,
				'label'       => __( 'Cloudflare Turnstile: chiave del sito', 'slug-theme' ),
				'description' => __( 'Si crea su dash.cloudflare.com → Turnstile (la chiave pubblica, "Site Key"). Una sola volta per tutto il sito.', 'slug-theme' ),
				'priority'    => 210.2,
			)
		);

		$wp_customize->add_setting( 'starter_turnstile_secret', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control(
			'starter_turnstile_secret',
			array(
				'type'        => 'password',
				'section'     => $section,
				'label'       => __( 'Cloudflare Turnstile: chiave segreta', 'slug-theme' ),
				'description' => $cf7,
				'priority'    => 210.4,
			)
		);

		$wp_customize->add_setting( 'starter_turnstile_login', array( 'default' => false, 'sanitize_callback' => 'starter_sanitize_checkbox' ) );
		$wp_customize->add_control(
			'starter_turnstile_login',
			array(
				'type'        => 'checkbox',
				'section'     => $section,
				'label'       => __( 'Cloudflare Turnstile sulla pagina di accesso', 'slug-theme' ),
				'description' => __( 'Protegge accesso, registrazione e "password dimenticata" di WordPress (wp-login.php). Senza le due chiavi qui sopra non compare e non controlla niente. Prima di uscire prova ad accedere da una finestra privata. Se Cloudflare non risponde o la chiave segreta è sbagliata la pagina lascia passare.', 'slug-theme' ),
				'priority'    => 210.6,
			)
		);
	},
	20
);

/* ------------------------------------------------------------------ pagina di accesso */

/* Per la pagina di accesso contano solo le chiavi inserite nelle opzioni del tema (entrambe): senza, non compare niente e non si controlla niente. */
function starter_turnstile_login_keys() {
	$site   = trim( (string) get_theme_mod( 'starter_turnstile_sitekey', '' ) );
	$secret = trim( (string) get_theme_mod( 'starter_turnstile_secret', '' ) );

	return '' !== $site && '' !== $secret ? array( 'sitekey' => $site, 'secret' => $secret ) : null;
}

function starter_turnstile_login_on() {
	return get_theme_mod( 'starter_turnstile_login', false )
		&& ! ( defined( 'STARTER_TURNSTILE_LOGIN_OFF' ) && STARTER_TURNSTILE_LOGIN_OFF )
		&& null !== starter_turnstile_login_keys();
}

/* Vero solo per i moduli veri di wp-login.php (non per XML-RPC, REST o altri accessi). */
function starter_turnstile_login_request() {
	return isset( $GLOBALS['pagenow'] ) && 'wp-login.php' === $GLOBALS['pagenow'] && 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
}

/* Esito del controllo sul modulo appena inviato: true se va bene (o se il controllo è spento). */
function starter_turnstile_login_check() {
	if ( ! starter_turnstile_login_on() || ! starter_turnstile_login_request() ) {
		return true;
	}

	$keys  = starter_turnstile_login_keys();
	$token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- il modulo è quello di accesso di WordPress.

	return starter_turnstile_verifica( $token, $keys['secret'] );
}

function starter_turnstile_login_error() {
	return new WP_Error( 'starter_turnstile', '<strong>' . esc_html__( 'Errore', 'slug-theme' ) . '</strong>: ' . esc_html( starter_turnstile_messaggio() ) );
}

add_action(
	'login_enqueue_scripts',
	function () {
		if ( ! starter_turnstile_login_on() ) {
			return;
		}

		wp_enqueue_script( 'cloudflare-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'strategy' => 'async' ) );
		wp_add_inline_style( 'login', '.starter-turnstile{margin:0 0 16px;min-height:65px}' );
	}
);

function starter_turnstile_login_widget() {
	if ( ! starter_turnstile_login_on() ) {
		return;
	}

	$keys = starter_turnstile_login_keys();

	echo '<div class="starter-turnstile cf-turnstile" data-sitekey="' . esc_attr( $keys['sitekey'] ) . '"></div>';
}

add_action( 'login_form', 'starter_turnstile_login_widget' );
add_action( 'register_form', 'starter_turnstile_login_widget' );
add_action( 'lostpassword_form', 'starter_turnstile_login_widget' );

/* Accesso: il controllo viene prima della verifica della password. */
add_filter(
	'wp_authenticate_user',
	function ( $user ) {
		if ( is_wp_error( $user ) || starter_turnstile_login_check() ) {
			return $user;
		}

		return starter_turnstile_login_error();
	}
);

add_filter(
	'registration_errors',
	function ( $errors ) {
		if ( ! starter_turnstile_login_check() ) {
			$errors->add( 'starter_turnstile', '<strong>' . esc_html__( 'Errore', 'slug-theme' ) . '</strong>: ' . esc_html( starter_turnstile_messaggio() ) );
		}

		return $errors;
	}
);

add_action(
	'lostpassword_post',
	function ( $errors ) {
		if ( ! starter_turnstile_login_check() ) {
			$errors->add( 'starter_turnstile', '<strong>' . esc_html__( 'Errore', 'slug-theme' ) . '</strong>: ' . esc_html( starter_turnstile_messaggio() ) );
		}
	}
);
