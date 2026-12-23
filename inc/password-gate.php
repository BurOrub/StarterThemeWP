<?php
/**
 * Protezione del sito con password (sostituisce plugin come "Password Protected").
 *
 * Opzioni → Generale, in fondo, sotto "Protezione con password":
 *  - casella "Attiva la protezione con password": chi visita il sito deve prima inserire la password;
 *  - campo "Password": si legge e si cambia da lì (cambiandola, chi era già entrato deve reinserirla).
 *
 * Come funziona
 * - Chi è già collegato a WordPress entra senza password. Anche chi ha già inserito quella giusta (cookie valido 7 giorni).
 * - Gli altri vedono una pagina con il solo modulo della password (nessun contenuto del sito, nessun reindirizzamento: niente cicli).
 * - Con la casella spuntata ma il campo vuoto la protezione NON si attiva (così non ci si chiude fuori per errore).
 * - La pagina della password e il sito protetto dicono ai motori di ricerca di non indicizzare (intestazione e meta "noindex", robots.txt con
 *   "Disallow: /"); le pagine non vengono salvate nella cache di pagina finché la protezione è attiva.
 * - L'anteprima di Personalizza non è mai bloccata. Non sono bloccati: l'amministrazione, wp-login.php, cron, le API dei plugin
 *   (per esempio il modulo di contatto). Le API di contenuto di WordPress (/wp/v2), la sitemap e le richieste AJAX del negozio sì.
 * - Dopo 8 password sbagliate dallo stesso indirizzo si aspettano 15 minuti.
 * - Non protegge i file diretti (immagini, PDF caricati): chi conosce l'indirizzo esatto li apre.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const STARTER_PW_COOKIE   = 'starter_pw_auth';
const STARTER_PW_MAX_FAIL = 8;

/* La password scelta in Personalizza ('' se non c'è). */
function starter_pw_password() {
	return trim( (string) get_theme_mod( 'starter_pw_password', '' ) );
}

/* Protezione attiva: casella spuntata E password scritta. */
function starter_pw_active() {
	return (bool) get_theme_mod( 'starter_pw_enabled', false ) && '' !== starter_pw_password();
}

/* Valore del cookie di chi ha inserito la password giusta: cambia da solo quando cambia la password. */
function starter_pw_token() {
	return hash_hmac( 'sha256', 'starter-pw|' . starter_pw_password(), wp_salt( 'auth' ) );
}

function starter_pw_cookie_ok() {
	return isset( $_COOKIE[ STARTER_PW_COOKIE ] ) && hash_equals( starter_pw_token(), (string) wp_unslash( $_COOKIE[ STARTER_PW_COOKIE ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- confronto con hash_equals.
}

/* Chi non deve vedere la pagina della password: utenti collegati, chi l'ha già inserita, anteprima di Personalizza e cron.
   Non wp_doing_ajax(): WooCommerce la rende vera per qualunque indirizzo con ?wc-ajax=…, e basterebbe aggiungerlo per entrare. */
function starter_pw_bypass() {
	return is_user_logged_in() || starter_pw_cookie_ok() || is_customize_preview() || wp_doing_cron();
}

/* ============================================================ Opzioni (Personalizza → Opzioni → Generale, in fondo) */

add_action(
	'customize_register',
	function ( $wp_customize ) {
		starter_customizer_heading( $wp_customize, 'starter_heading_pwgate', 'starter_options_general', __( 'Protezione con password', 'slug-theme' ), 900 );

		starter_customizer_checkbox(
			$wp_customize,
			'starter_pw_enabled',
			'starter_options_general',
			__( 'Attiva la protezione con password', 'slug-theme' ),
			false,
			__( 'Chi è collegato a WordPress entra senza.', 'slug-theme' ),
			901
		);

		$wp_customize->add_setting(
			'starter_pw_password',
			array(
				'default'           => '',
				'sanitize_callback' => function ( $value ) {
					return mb_substr( trim( sanitize_text_field( (string) $value ) ), 0, 100 );
				},
			)
		);

		$wp_customize->add_control(
			'starter_pw_password',
			array(
				'type'        => 'text',
				'section'     => 'starter_options_general',
				'label'       => __( 'Password del sito', 'slug-theme' ),
				'description' => __( 'Cambiandola, va reinserita. Attiva = niente cache né indicizzazione.', 'slug-theme' ),
				'priority'    => 902,
			)
		);
	},
	30 // Dopo le opzioni di Generale (functions.php e inc/customizer-extra.php).
);

/* ============================================================ Il blocco */

/* Sitemap di WordPress e di Yoast: rispondono prima della pagina della password, quindi si chiudono qui. */
add_action(
	'parse_request',
	function ( $wp ) {
		if ( ( ! empty( $wp->query_vars['sitemap'] ) || ! empty( $wp->query_vars['sitemap-stylesheet'] ) ) && starter_pw_active() && ! starter_pw_bypass() ) {
			nocache_headers();
			status_header( 404 );
			exit;
		}
	},
	1
);

/* Richieste AJAX pubbliche che mostrano prodotti: quelle del negozio (admin-ajax e ?wc-ajax=…) e i preferiti. */
function starter_pw_block_ajax() {
	$action = isset( $_REQUEST['action'] ) && is_string( $_REQUEST['action'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['action'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	$shop   = is_admin() ? wp_doing_ajax() && preg_match( '/^(starter_wishlist|woocommerce_)/', $action ) : ! empty( $_GET['wc-ajax'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! $shop || ! starter_pw_active() || starter_pw_bypass() ) {
		return;
	}

	nocache_headers();
	wp_send_json_error( array( 'message' => __( 'Sito protetto da password.', 'slug-theme' ) ), 401 );
}
add_action( 'admin_init', 'starter_pw_block_ajax', 1 );
add_action( 'template_redirect', 'starter_pw_block_ajax', -1 ); // WooCommerce risponde a ?wc-ajax= a priorità 0.

/*
 * Un tentativo alla volta per indirizzo: INSERT IGNORE riesce solo se il blocco non c'è (operazione atomica del database), così il
 * conteggio degli errori non si aggira con tanti invii nello stesso istante. Un blocco rimasto da una richiesta interrotta scade dopo 30 s.
 * Restituisce il nome del blocco, o '' se un altro tentativo dallo stesso indirizzo è in corso.
 */
function starter_pw_lock( $ip ) {
	global $wpdb;

	$name = 'starter_pw_lock_' . md5( $ip );

	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name = %s AND option_value < %d", $name, time() - 30 ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$got = $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'off')", $name, (string) time() ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

	return $got ? $name : '';
}

function starter_pw_unlock( $name ) {
	global $wpdb;

	$wpdb->delete( $wpdb->options, array( 'option_name' => $name ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
}

/* Dopo il reindirizzamento canonico (www / non www, priorità 10): così la password si inserisce sempre sullo stesso indirizzo. */
add_action( 'template_redirect', 'starter_pw_gate', 11 );

function starter_pw_gate() {
	if ( ! starter_pw_active() ) {
		return;
	}

	// Mentre la protezione è attiva niente cache di pagina (né del sito né della pagina della password).
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}

	nocache_headers();
	header( 'X-LiteSpeed-Cache-Control: no-cache' );

	if ( starter_pw_bypass() ) {
		return;
	}

	header( 'X-Robots-Tag: noindex, nofollow' );

	if ( is_robots() ) {
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo "User-agent: *\nDisallow: /\n";
		exit;
	}

	$error = '';

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- modulo di accesso pubblico, protetto dal limite di tentativi.
	if ( isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['starter_pw'] ) ) {
		$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$ip    = method_exists( 'Starter_Security', 'client' ) ? Starter_Security::client() : $ip; // Orub Security sa se il sito è dietro un proxy.
		$key   = 'starter_pw_fail_' . md5( $ip );
		$fails = (int) get_transient( $key );
		$lock  = starter_pw_lock( $ip );

		if ( $fails >= STARTER_PW_MAX_FAIL || ! $lock ) {
			$error = 'locked';
		} else {
			// Il tentativo si conta prima di controllare la password.
			set_transient( $key, $fails + 1, 15 * MINUTE_IN_SECONDS );

			$given = trim( sanitize_text_field( wp_unslash( $_POST['starter_pw'] ) ) );

			if ( '' !== $given && hash_equals( starter_pw_password(), $given ) ) {
				delete_transient( $key );
				starter_pw_unlock( $lock );

				setcookie(
					STARTER_PW_COOKIE,
					starter_pw_token(),
					array(
						'expires'  => time() + 7 * DAY_IN_SECONDS,
						'path'     => COOKIEPATH ? COOKIEPATH : '/',
						'domain'   => COOKIE_DOMAIN ? COOKIE_DOMAIN : '',
						'secure'   => is_ssl(),
						'httponly' => true,
						'samesite' => 'Lax',
					)
				);

				// Torna alla stessa pagina con un normale GET (indirizzo relativo: il cookie resta valido sullo stesso dominio).
				$back = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
				wp_redirect( $back ? $back : '/' ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- indirizzo relativo della stessa richiesta.
				exit;
			}

			usleep( 600000 ); // Rallenta chi prova a indovinare.
			starter_pw_unlock( $lock );
			$error = 'wrong';
		}
	}
	// phpcs:enable

	starter_pw_render( $error );
	exit;
}

/* Le API che mostrano contenuti (WordPress, ricerca del tema, prodotti, Yoast) restano chiuse a chi non ha la password; quelle dei plugin (modulo di contatto…) no. */
add_filter(
	'rest_authentication_errors',
	function ( $result ) {
		if ( ! starter_pw_active() || starter_pw_bypass() ) {
			return $result;
		}

		$route = isset( $GLOBALS['wp']->query_vars['rest_route'] ) ? (string) $GLOBALS['wp']->query_vars['rest_route'] : '';

		// WordPress non distingue maiuscole e minuscole nelle rotte (/WP/v2 vale /wp/v2).
		if ( preg_match( '~^/(wp/v2|starter/v1|wc/store|yoast|oembed)(/|$)~i', $route ) ) {
			return new WP_Error( 'starter_pw_protected', __( 'Sito protetto da password.', 'slug-theme' ), array( 'status' => 401 ) );
		}

		return $result;
	}
);

/* La pagina con il solo modulo della password. */
function starter_pw_render( $error = '' ) {
	status_header( 200 );
	header( 'Content-Type: text/html; charset=utf-8' );

	// Il titolo lo scrive questa pagina; meta robots "noindex" anche nel codice. Yoast qui non stampa niente (titolo, descrizione, immagine
	// di condivisione e dati strutturati del sito non devono comparire a chi non ha la password).
	remove_action( 'wp_head', '_wp_render_title_tag', 1 );
	add_filter( 'wpseo_frontend_presenters', '__return_empty_array' );
	add_filter(
		'wp_robots',
		function ( $robots ) {
			return array_merge( $robots, array( 'noindex' => true, 'nofollow' => true ) );
		}
	);

	$logo_id  = (int) get_theme_mod( 'custom_logo' );
	$logo_url = $logo_id ? (string) wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	$name     = get_bloginfo( 'name' );
	?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo esc_html( __( 'Accesso riservato', 'slug-theme' ) . ' | ' . $name ); ?></title>
	<?php wp_head(); ?>
	<style>
		body.starter-gate{box-sizing:border-box;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px!important;background:var(--color-background,#fff);color:var(--color-text,#1a1a1a)}
		.starter-gate__box{width:min(100%,440px);text-align:center}
		.starter-gate__logo{display:block;width:min(260px,72%);height:auto;margin:0 auto 40px}
		.starter-gate__title{margin:0 0 12px;font-size:clamp(26px,4vw,38px);line-height:1.1}
		.starter-gate__text{margin:0 0 28px}
		.starter-gate__form{display:flex;gap:12px;align-items:flex-end}
		.starter-gate__form input[type="password"]{flex:1;min-width:0;height:52px;margin:0;padding:0 2px;border:0;border-bottom:1.5px solid color-mix(in srgb,currentColor 45%,transparent);border-radius:0;background:transparent;box-shadow:none;color:inherit;font:inherit;outline:0}
		.starter-gate__form input[type="password"]:focus{border-bottom-color:var(--color-primary,currentColor)}
		.starter-gate__form .button{flex:none;margin:0;font-family:inherit}
		.starter-gate__error{margin:16px 0 0;font-weight:600}
		/* Qui c'è solo il cookie tecnico di accesso: il banner dei cookie coprirebbe il modulo, specie su telefono. */
		.starter-gate .cky-consent-container,.starter-gate .cky-overlay,.starter-gate .cky-btn-revisit-wrapper,.starter-gate .cky-modal{display:none!important}
		@media (max-width:480px){.starter-gate__form{flex-direction:column;align-items:stretch}}
	</style>
</head>
<body class="starter-gate">
<?php wp_body_open(); ?>
<main class="starter-gate__box">
	<?php if ( $logo_url ) : ?>
		<img class="starter-gate__logo" src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $name ); ?>">
	<?php endif; ?>
	<h1 class="starter-gate__title"><?php esc_html_e( 'Accesso riservato', 'slug-theme' ); ?></h1>
	<p class="starter-gate__text"><?php esc_html_e( 'Questo sito è protetto da password. Inserisci la password per entrare.', 'slug-theme' ); ?></p>
	<form class="starter-gate__form" method="post" action="">
		<label class="screen-reader-text" for="starter-pw"><?php esc_html_e( 'Password', 'slug-theme' ); ?></label>
		<input type="password" id="starter-pw" name="starter_pw" placeholder="<?php esc_attr_e( 'Password', 'slug-theme' ); ?>" autocomplete="current-password" required autofocus>
		<button type="submit" class="button"><?php esc_html_e( 'Entra', 'slug-theme' ); ?></button>
	</form>
	<?php if ( 'wrong' === $error ) : ?>
		<p class="starter-gate__error" role="alert"><?php esc_html_e( 'Password errata. Riprova.', 'slug-theme' ); ?></p>
	<?php elseif ( 'locked' === $error ) : ?>
		<p class="starter-gate__error" role="alert"><?php esc_html_e( 'Troppi tentativi. Riprova tra qualche minuto.', 'slug-theme' ); ?></p>
	<?php endif; ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
	<?php
}
