<?php
/**
 * Aggiornamenti del tema da GitHub: WordPress mostra la notifica classica (Bacheca → Aggiornamenti, pagina Temi) e aggiorna con un clic.
 * Il sito guarda l'ultima "Release" del repository: il tag (es. v1.2.0) è la versione, il file .zip allegato alla release è il pacchetto.
 * Funziona anche con un tema figlio attivo: si aggiorna sempre il padre (cartella starter-theme), il figlio non viene toccato.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Repository GitHub nel formato "utente/repo". Vuoto = nessun controllo (il tema funziona normalmente, senza notifiche).
 * Si può definire anche in wp-config.php (prima di wp-settings.php) per un sito che usa un altro repository. */
if ( ! defined( 'STARTER_UPDATE_REPO' ) ) {
	define( 'STARTER_UPDATE_REPO', 'BurOrub/StarterThemeWP' );
}

/* Facoltativo, solo per repository privati: token GitHub di sola lettura, da definire in wp-config.php come STARTER_GITHUB_TOKEN. */

/* Repository da controllare, già ripulito: solo "utente/repo" valido, altrimenti stringa vuota. */
function starter_update_repo() {
	$repo = trim( (string) apply_filters( 'starter_update_repo', STARTER_UPDATE_REPO ) );

	return preg_match( '#^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$#', $repo ) ? $repo : '';
}

/* Ultima release pubblicata: array( version, package, url ) oppure false. Il risultato resta in cache 6 ore (30 minuti se GitHub non risponde). */
function starter_update_latest_release( $force = false ) {
	$repo = starter_update_repo();

	if ( '' === $repo ) {
		return false;
	}

	$key = 'starter_update_release';

	if ( $force ) {
		delete_transient( $key );
	}

	$cached = get_transient( $key );

	if ( false !== $cached ) {
		return is_array( $cached ) ? $cached : false;
	}

	$args = array(
		'timeout' => 10,
		'headers' => array(
			'Accept'     => 'application/vnd.github+json',
			'User-Agent' => 'starter-theme-updater',
		),
	);

	if ( defined( 'STARTER_GITHUB_TOKEN' ) && STARTER_GITHUB_TOKEN ) {
		$args['headers']['Authorization'] = 'Bearer ' . STARTER_GITHUB_TOKEN;
	}

	$response = wp_remote_get( 'https://api.github.com/repos/' . $repo . '/releases/latest', $args );
	$data     = is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response )
		? null
		: json_decode( wp_remote_retrieve_body( $response ), true );

	if ( ! is_array( $data ) || empty( $data['tag_name'] ) ) {
		set_transient( $key, 'errore', 30 * MINUTE_IN_SECONDS );

		// Serve a Strumenti → Salute del sito per dire perché GitHub non ha risposto (es. troppe richieste dallo stesso indirizzo: codice 403).
		update_option(
			'starter_update_status',
			array(
				'time'  => time(),
				'ok'    => false,
				'code'  => is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response ),
				'error' => is_wp_error( $response ) ? $response->get_error_message() : '',
			),
			false
		);

		return false;
	}

	// Pacchetto: il .zip allegato alla release (struttura pulita, creato dalla build); se manca, lo zip automatico di GitHub.
	$package = '';

	foreach ( (array) ( $data['assets'] ?? array() ) as $asset ) {
		if ( isset( $asset['name'], $asset['browser_download_url'] ) && preg_match( '/^starter-theme.*\.zip$/i', $asset['name'] ) ) {
			$package = defined( 'STARTER_GITHUB_TOKEN' ) && STARTER_GITHUB_TOKEN && ! empty( $asset['url'] ) ? $asset['url'] : $asset['browser_download_url'];
			break;
		}
	}

	if ( '' === $package && ! empty( $data['zipball_url'] ) ) {
		$package = $data['zipball_url'];
	}

	// Il pacchetto deve stare su GitHub: niente indirizzi di altri siti, qualunque cosa risponda l'API.
	$host = wp_parse_url( $package, PHP_URL_HOST );

	if ( ! in_array( $host, array( 'github.com', 'api.github.com', 'codeload.github.com' ), true ) ) {
		$package = '';
	}

	$release = array(
		'version' => ltrim( (string) $data['tag_name'], 'vV' ),
		'package' => $package,
		'url'     => ! empty( $data['html_url'] ) ? esc_url_raw( $data['html_url'] ) : 'https://github.com/' . $repo . '/releases',
	);

	set_transient( $key, $release, 6 * HOUR_IN_SECONDS );
	update_option(
		'starter_update_status',
		array(
			'time'    => time(),
			'ok'      => true,
			'code'    => 200,
			'version' => $release['version'],
		),
		false
	);

	return $release;
}

/**
 * Vero se questa è una copia di lavoro da proteggere: la cartella del tema contiene un repository git E il sito è in locale
 * (indirizzo .local, .test, .localhost, localhost, 127.0.0.1, oppure ambiente "local" o "development").
 * Un sito online installato con "git clone" ha anch'esso la cartella .git, ma lì l'aggiornamento di WordPress va fatto: sostituisce la
 * cartella e il repository sparisce, senza danni. Si può forzare la scelta con il filtro starter_update_is_dev_copy.
 */
function starter_update_is_dev_copy() {
	$has_git = is_dir( get_template_directory() . '/.git' );
	$host    = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$local   = (bool) preg_match( '/(^localhost$|^127\.|\.local$|\.test$|\.localhost$|\.ddev\.site$)/', $host )
		|| in_array( wp_get_environment_type(), array( 'local', 'development' ), true );

	return (bool) apply_filters( 'starter_update_is_dev_copy', $has_git && $local, $has_git, $local );
}

/* Dice a WordPress qual è l'ultima versione del padre: se è più nuova compare la notifica di aggiornamento, altrimenti il tema risulta aggiornato. */
add_filter(
	'pre_set_site_transient_update_themes',
	function ( $transient ) {
		if ( ! is_object( $transient ) ) {
			return $transient;
		}

		// Copia di sviluppo: l'aggiornamento sostituirebbe la cartella e cancellerebbe il repository.
		if ( starter_update_is_dev_copy() ) {
			return $transient;
		}

		$release = starter_update_latest_release();

		if ( ! $release || '' === $release['version'] ) {
			return $transient;
		}

		$slug    = get_template();
		$current = wp_get_theme( $slug )->get( 'Version' );
		$item    = array(
			'theme'        => $slug,
			'new_version'  => $release['version'],
			'url'          => $release['url'],
			'package'      => $release['package'],
			'requires'     => '',
			'requires_php' => '',
		);

		if ( $current && version_compare( $release['version'], $current, '>' ) ) {
			$transient->response[ $slug ] = $item;
			unset( $transient->no_update[ $slug ] );
		} else {
			$transient->no_update[ $slug ] = $item;
			unset( $transient->response[ $slug ] );
		}

		return $transient;
	}
);

/* Lo zip automatico di GitHub si estrae in una cartella "utente-repo-hash": la rinomina in starter-theme, altrimenti WordPress installerebbe un tema nuovo. */
add_filter(
	'upgrader_source_selection',
	function ( $source, $remote_source, $upgrader, $hook_extra ) {
		$slug = get_template();

		if ( empty( $hook_extra['theme'] ) || $slug !== $hook_extra['theme'] || basename( untrailingslashit( $source ) ) === $slug ) {
			return $source;
		}

		global $wp_filesystem;

		$target = trailingslashit( $remote_source ) . $slug . '/';

		if ( $wp_filesystem && $wp_filesystem->move( untrailingslashit( $source ), untrailingslashit( $target ), true ) ) {
			return $target;
		}

		return new WP_Error( 'starter_update_rename', __( 'Impossibile preparare la cartella del tema aggiornato.', 'slug-theme' ) );
	},
	10,
	4
);

/* Repository privato: il download del pacchetto da GitHub porta il token (e chiede il file, non la pagina della release). */
add_filter(
	'http_request_args',
	function ( $args, $url ) {
		$repo = starter_update_repo();

		if ( '' === $repo || ! defined( 'STARTER_GITHUB_TOKEN' ) || ! STARTER_GITHUB_TOKEN || 0 !== strpos( $url, 'https://api.github.com/repos/' . $repo . '/' ) ) {
			return $args;
		}

		$args['headers']['Authorization'] = 'Bearer ' . STARTER_GITHUB_TOKEN;

		if ( false !== strpos( $url, '/releases/assets/' ) || false !== strpos( $url, '/zipball/' ) ) {
			$args['headers']['Accept'] = 'application/octet-stream';
		}

		return $args;
	},
	10,
	2
);

/* "Controlla di nuovo" in Bacheca → Aggiornamenti ignora la cache e interroga subito GitHub. */
add_action(
	'load-update-core.php',
	function () {
		if ( isset( $_GET['force-check'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			delete_transient( 'starter_update_release' );
			delete_site_transient( 'update_themes' );
		}
	},
	1 // Prima di wp_update_themes() (priorità 10), altrimenti il primo clic rilegge la risposta vecchia.
);

/* Dopo un aggiornamento del tema si scarta la cache, così la notifica sparisce subito. */
add_action(
	'upgrader_process_complete',
	function ( $upgrader, $hook_extra ) {
		if ( isset( $hook_extra['type'] ) && 'theme' === $hook_extra['type'] ) {
			delete_transient( 'starter_update_release' );
		}
	},
	10,
	2
);

/**
 * Strumenti → Salute del sito → "Aggiornamenti del tema da GitHub": dice se il collegamento funziona, quale versione ha trovato
 * e, se non vedi l'aggiornamento, perché (copia di lavoro protetta, GitHub che non risponde, controllo non ancora rifatto).
 */
add_filter(
	'site_status_tests',
	function ( $tests ) {
		$tests['direct']['starter_updates'] = array(
			'label' => __( 'Aggiornamenti del tema da GitHub', 'slug-theme' ),
			'test'  => 'starter_update_health_test',
		);

		return $tests;
	}
);

function starter_update_health_test() {
	$result = array(
		'label'       => __( 'Gli aggiornamenti del tema da GitHub funzionano', 'slug-theme' ),
		'status'      => 'good',
		'badge'       => array(
			'label' => __( 'Tema', 'slug-theme' ),
			'color' => 'blue',
		),
		'description' => '',
		'actions'     => '<p><a href="' . esc_url( admin_url( 'update-core.php?force-check=1' ) ) . '">' . esc_html__( 'Controlla di nuovo gli aggiornamenti', 'slug-theme' ) . '</a></p>',
		'test'        => 'starter_updates',
	);

	$repo      = starter_update_repo();
	$installed = (string) wp_get_theme( get_template() )->get( 'Version' );
	$lines     = array();

	if ( '' === $repo ) {
		$result['label']       = __( 'Gli aggiornamenti del tema da GitHub sono spenti', 'slug-theme' );
		$result['description'] = '<p>' . esc_html__( 'Nessun repository GitHub è impostato: il tema funziona normalmente, senza notifiche di aggiornamento.', 'slug-theme' ) . '</p>';

		return $result;
	}

	/* translators: 1: repository GitHub (utente/repo), 2: versione installata. */
	$lines[] = sprintf( __( 'Repository: %1$s. Versione installata: %2$s.', 'slug-theme' ), $repo, $installed );

	if ( starter_update_is_dev_copy() ) {
		$result['label']       = __( 'Copia di lavoro: le notifiche di aggiornamento sono nascoste di proposito', 'slug-theme' );
		$result['description'] = '<p>' . esc_html( implode( ' ', $lines ) ) . '</p><p>' . esc_html__( 'La cartella del tema contiene un repository git e il sito è in locale: un aggiornamento di WordPress sostituirebbe la cartella e cancellerebbe il repository. Su un sito online la notifica compare normalmente.', 'slug-theme' ) . '</p>';

		return $result;
	}

	$release = starter_update_latest_release();
	$status  = (array) get_option( 'starter_update_status', array() );
	$when    = ! empty( $status['time'] ) ? wp_date( 'j F Y, H:i', (int) $status['time'] ) : '';

	if ( ! $release ) {
		$code = isset( $status['code'] ) ? (int) $status['code'] : 0;

		$result['status'] = 'recommended';
		$result['label']  = __( 'Il sito non riesce a leggere le release su GitHub', 'slug-theme' );

		if ( 403 === $code || 429 === $code ) {
			$why = __( 'GitHub ha risposto con troppe richieste dallo stesso indirizzo (succede su alcuni hosting condivisi). Riprova tra un po\': il controllo si ripete da solo.', 'slug-theme' );
		} elseif ( 404 === $code ) {
			$why = __( 'Il repository non esiste o non ha ancora nessuna release.', 'slug-theme' );
		} elseif ( ! empty( $status['error'] ) ) {
			/* translators: %s: messaggio di errore della connessione. */
			$why = sprintf( __( 'Connessione a GitHub non riuscita: %s', 'slug-theme' ), $status['error'] );
		} else {
			$why = __( 'Nessuna risposta valida da GitHub.', 'slug-theme' );
		}

		$lines[] = $why;

		if ( $when ) {
			/* translators: %s: data e ora. */
			$lines[] = sprintf( __( 'Ultimo tentativo: %s.', 'slug-theme' ), $when );
		}

		$result['description'] = '<p>' . esc_html( implode( ' ', $lines ) ) . '</p>';

		return $result;
	}

	/* translators: %s: versione trovata su GitHub. */
	$lines[] = sprintf( __( 'Ultima versione su GitHub: %s.', 'slug-theme' ), $release['version'] );

	if ( $when ) {
		/* translators: %s: data e ora. */
		$lines[] = sprintf( __( 'Controllo fatto il %s (si ripete da solo ogni poche ore).', 'slug-theme' ), $when );
	}

	if ( version_compare( $release['version'], $installed, '>' ) ) {
		$result['status']      = 'recommended';
		$result['label']       = __( 'C\'è una versione nuova del tema', 'slug-theme' );
		$result['description'] = '<p>' . esc_html( implode( ' ', $lines ) ) . '</p><p>' . esc_html__( 'Aggiornala da Bacheca → Aggiornamenti. Se non vedi il pulsante, premi "Controlla di nuovo".', 'slug-theme' ) . '</p>';
	} else {
		$result['description'] = '<p>' . esc_html( implode( ' ', $lines ) ) . '</p><p>' . esc_html__( 'Il tema è aggiornato.', 'slug-theme' ) . '</p>';
	}

	return $result;
}
