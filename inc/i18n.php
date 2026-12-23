<?php
/**
 * Traduzioni di Orub Starter Theme: in italiano restano i testi originali; ogni altra lingua senza un file proprio usa l'inglese,
 * e una lingua con un file incompleto prende dall'inglese i testi che le mancano.
 *
 * @package starter-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

load_theme_textdomain( 'slug-theme', get_template_directory() . '/languages' );

/* Lingua senza file proprio: WordPress cerca comunque nella cartella languages/, dove poi si carica l'inglese. */
add_filter(
	'lang_dir_for_domain',
	static function ( $path, $domain, $locale ) {
		return ! $path && 'slug-theme' === $domain && 0 !== strpos( (string) $locale, 'it' ) ? get_template_directory() . '/languages/' : $path;
	},
	10,
	3
);

/* Prima il file della lingua (se c'è), poi l'inglese: a parità di testo vince il primo caricato. */
add_filter(
	'override_load_textdomain',
	static function ( $override, $domain, $mofile, $locale = null ) {
		static $busy = false;

		$locale = $locale ? $locale : determine_locale();

		if ( $busy || 'slug-theme' !== $domain || 0 === strpos( (string) $locale, 'it' ) ) {
			return $override;
		}

		$english = get_template_directory() . '/languages/' . 'en_US.mo';
		$busy    = true;

		if ( $mofile !== $english && is_readable( $mofile ) ) {
			load_textdomain( $domain, $mofile, $locale );
		}

		load_textdomain( $domain, $english, $locale );
		$busy = false;

		return true;
	},
	10,
	4
);
