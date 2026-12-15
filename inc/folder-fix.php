<?php
/**
 * Cartella del tema con il nome sbagliato.
 *
 * Il tema figlio cerca il padre in una cartella che si chiama esattamente "starter-theme". Lo zip del pulsante "Code → Download ZIP" di GitHub
 * la chiama invece "StarterThemeWP-main", quindi il figlio dice "Non si trova il tema genitore". Se il padre è attivo da solo con un nome
 * sbagliato, in amministrazione compare un avviso con il pulsante "Correggi il nome": rinomina la cartella in "starter-theme", tiene il
 * tema attivo e copia sotto il nome nuovo le opzioni di Personalizza già salvate. Non fa niente se "starter-theme" esiste già.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Nome giusto della cartella del tema padre. */
function starter_theme_folder_slug() {
	return 'starter-theme';
}

/* Vero se il padre è attivo da solo (senza figlio) e la sua cartella non si chiama "starter-theme". */
function starter_theme_folder_is_wrong() {
	return get_template() === get_stylesheet() && starter_theme_folder_slug() !== get_template();
}

/**
 * Rinomina la cartella del tema attivo in "starter-theme". Restituisce true oppure un WP_Error con il motivo.
 */
function starter_theme_fix_folder() {
	if ( ! starter_theme_folder_is_wrong() ) {
		return new WP_Error( 'starter_folder_ok', __( 'La cartella del tema ha già il nome giusto.', 'slug-theme' ) );
	}

	$old    = get_template();
	$root   = get_theme_root( $old );
	$from   = trailingslashit( $root ) . $old;
	$target = starter_theme_folder_slug();
	$to     = trailingslashit( $root ) . $target;

	if ( file_exists( $to ) ) {
		return new WP_Error( 'starter_folder_exists', sprintf( /* translators: %s: nome della cartella */ __( 'Esiste già una cartella "%s": toglila (o rinominala) e riprova.', 'slug-theme' ), $target ) );
	}

	if ( ! is_dir( $from ) || ! is_writable( $root ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_is_writable
		return new WP_Error( 'starter_folder_perm', __( 'WordPress non può rinominare la cartella dei temi: rinominala a mano in "starter-theme" (File Manager o FTP).', 'slug-theme' ) );
	}

	// Le opzioni di Personalizza stanno sotto il nome del tema: si copiano prima di rinominare.
	$mods = get_option( 'theme_mods_' . $old );

	if ( false !== $mods ) {
		update_option( 'theme_mods_' . $target, $mods );
	}

	if ( ! rename( $from, $to ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename
		return new WP_Error( 'starter_folder_rename', __( 'Non sono riuscito a rinominare la cartella: rinominala a mano in "starter-theme" (File Manager o FTP).', 'slug-theme' ) );
	}

	update_option( 'template', $target );
	update_option( 'stylesheet', $target );
	wp_clean_themes_cache();

	return true;
}

/* Avviso in amministrazione con il pulsante. */
add_action(
	'admin_notices',
	static function () {
		if ( ! current_user_can( 'switch_themes' ) || ! starter_theme_folder_is_wrong() ) {
			return;
		}

		$url = wp_nonce_url( admin_url( 'admin-post.php?action=starter_fix_folder' ), 'starter_fix_folder' );

		echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'Orub Starter Theme: la cartella del tema ha un nome sbagliato.', 'slug-theme' ) . '</strong> ';
		/* translators: 1: nome attuale della cartella, 2: nome giusto */
		echo esc_html( sprintf( __( 'Si chiama "%1$s" ma deve chiamarsi "%2$s": senza, il tema figlio non trova il padre. Il tema resta attivo e le opzioni salvate si mantengono.', 'slug-theme' ), get_template(), starter_theme_folder_slug() ) );
		echo '</p><p><a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Correggi il nome', 'slug-theme' ) . '</a></p></div>';
	}
);

/* Il pulsante: controlla permessi e conferma, rinomina e torna alla pagina dei temi. */
add_action(
	'admin_post_starter_fix_folder',
	static function () {
		if ( ! current_user_can( 'switch_themes' ) ) {
			wp_die( esc_html__( 'Non hai i permessi per farlo.', 'slug-theme' ), '', array( 'response' => 403 ) );
		}

		check_admin_referer( 'starter_fix_folder' );

		$result = starter_theme_fix_folder();

		if ( is_wp_error( $result ) ) {
			wp_die( esc_html( $result->get_error_message() ), '', array( 'back_link' => true ) );
		}

		wp_safe_redirect( admin_url( 'themes.php?starter_folder_fixed=1' ) );
		exit;
	}
);

/* Conferma dopo la correzione. */
add_action(
	'admin_notices',
	static function () {
		if ( isset( $_GET['starter_folder_fixed'] ) && current_user_can( 'switch_themes' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- solo un messaggio.
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Cartella corretta: ora puoi installare il tema figlio.', 'slug-theme' ) . '</p></div>';
		}
	}
);
