<?php
/**
 * Antispam sugli ordini: Cloudflare Turnstile.
 *
 * Si accende da Personalizza → Opzioni → Generale → Antispam (spento di partenza) e usa le chiavi inserite lì (inc/turnstile.php, che le copia
 * anche in Contact Form 7): senza opzione o senza chiavi non fa nulla.
 * Provato con la cassa a blocchi e WooPayments: altri plugin di pagamento che creano l'ordine con la Store API senza
 * wp.apiFetch verrebbero rifiutati, quindi dopo l'attivazione va fatto un ordine di prova con ogni metodo. La cassa
 * classica (shortcode) non è protetta.
 * Alla cassa il riquadro sta subito prima del pulsante di conferma. Su prodotto e carrello il controllo parte solo
 * quando si paga con Apple Pay / Google Pay, e si vede solo se Cloudflare chiede un clic. Il gettone viaggia nell'intestazione
 * X-Starter-Turnstile e il server rifiuta gli ordini che non lo hanno.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Chiavi di Turnstile (opzioni del tema o, se mancano, Contact Form 7), oppure null se la protezione degli ordini è spenta o non ci sono chiavi. */
function starter_turnstile_keys() {
	if ( ! get_theme_mod( 'starter_turnstile_orders', false ) ) {
		return null;
	}

	return starter_turnstile_get_keys();
}

function starter_turnstile_messaggio() {
	return __( 'Controllo di sicurezza non superato. Ricarica la pagina e riprova; se il problema continua, contattaci.', 'slug-theme' );
}

/*
 * Verifica il gettone presso Cloudflare. Se Cloudflare non risponde, o il problema è nelle nostre chiavi, l'ordine passa:
 * meglio un controllo saltato che una vendita persa.
 */
function starter_turnstile_verifica( $token, $secret ) {
	if ( '' === $token ) {
		return false;
	}

	$response = wp_remote_post(
		'https://challenges.cloudflare.com/turnstile/v0/siteverify',
		array(
			'timeout' => 8,
			'body'    => array(
				'secret'   => $secret,
				'response' => $token,
			),
		)
	);

	$body = is_wp_error( $response ) || wp_remote_retrieve_response_code( $response ) >= 500
		? null
		: json_decode( wp_remote_retrieve_body( $response ), true );

	if ( ! is_array( $body ) || ! empty( $body['success'] ) ) {
		return true;
	}

	$nostri = array( 'missing-input-secret', 'invalid-input-secret', 'internal-error' );

	return (bool) array_intersect( (array) ( $body['error-codes'] ?? array() ), $nostri );
}

/* Cassa a blocchi e pagamenti rapidi: tutti creano l'ordine con la Store API. */
add_filter(
	'rest_request_before_callbacks',
	function ( $response, $handler, $request ) {
		if ( is_wp_error( $response ) || 'POST' !== $request->get_method() ) {
			return $response;
		}

		// Senza distinzione tra maiuscole e minuscole, come fa WordPress con le rotte.
		if ( ! preg_match( '#^/wc/store(/v1)?/checkout(/\d+)?/?$#i', $request->get_route() ) ) {
			return $response;
		}

		$keys = starter_turnstile_keys();

		if ( ! $keys || starter_turnstile_verifica( (string) $request->get_header( 'X-Starter-Turnstile' ), $keys['secret'] ) ) {
			return $response;
		}

		return new WP_Error( 'starter_turnstile', starter_turnstile_messaggio(), array( 'status' => 403 ) );
	},
	10,
	3
);

/* La pagina cassa del negozio usa il blocco? Solo in quel caso c'è il pulsante prima del quale mettere il riquadro. */
function starter_turnstile_block_checkout() {
	return function_exists( 'wc_get_page_id' ) && has_block( 'woocommerce/checkout', wc_get_page_id( 'checkout' ) );
}

/*
 * La vecchia cassa (?wc-ajax=checkout) resta raggiungibile anche se il sito usa quella a blocchi: la chiudiamo,
 * altrimenti sarebbe la porta di servizio per i bot.
 */
add_action(
	'woocommerce_after_checkout_validation',
	function ( $data, $errors ) {
		if ( starter_turnstile_keys() && starter_turnstile_block_checkout() ) {
			$errors->add( 'starter_turnstile', starter_turnstile_messaggio() );
		}
	},
	10,
	2
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$keys = starter_turnstile_keys();

		if ( ! $keys || ! function_exists( 'is_checkout' ) ) {
			return;
		}

		if ( ! is_product() && ! is_cart() && ( ! is_checkout() || is_order_received_page() ) ) {
			return;
		}

		wp_enqueue_script( 'cloudflare-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'strategy' => 'async' ) );

		wp_enqueue_script(
			'starter-turnstile-checkout',
			get_template_directory_uri() . '/JS/checkout-turnstile.js',
			array( 'wp-api-fetch' ),
			starter_asset_version( 'JS/checkout-turnstile.js' ),
			true
		);

		wp_add_inline_script(
			'starter-turnstile-checkout',
			'window.starterTurnstile=' . wp_json_encode(
				array(
					'sitekey' => $keys['sitekey'],
					'cassa'   => is_checkout() && ! is_wc_endpoint_url() && starter_turnstile_block_checkout(),
					'lingua'  => substr( determine_locale(), 0, 2 ),
				)
			) . ';',
			'before'
		);
	},
	20
);
