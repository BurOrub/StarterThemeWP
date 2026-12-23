<?php
/**
 * Raccoglie i testi da tradurre dai file PHP (uso: php extract-php.php <cartella> <dominio>): una riga JSON per testo,
 * con contesto e plurale. Solo le chiamate con testi scritti per intero e con il dominio indicato.
 */
$dir    = rtrim( $argv[1], '/' );
$domain = $argv[2];
// Posizione degli argomenti: s = testo, p = plurale, c = contesto, d = dominio, - = altro.
$fns = array(
	'__' => 'sd', '_e' => 'sd', 'esc_html__' => 'sd', 'esc_html_e' => 'sd', 'esc_attr__' => 'sd', 'esc_attr_e' => 'sd',
	'_x' => 'scd', '_ex' => 'scd', 'esc_html_x' => 'scd', 'esc_attr_x' => 'scd',
	'_n' => 'sp-d', '_nx' => 'sp-cd', '_n_noop' => 'spd', '_nx_noop' => 'spcd',
);
$skip  = '#/(node_modules|vendor|tgmpa|\.git|languages|tools|docs)/#';
$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS ) );
$out   = array();

function lit( $tok ) {
	$s = $tok[1];
	if ( "'" === $s[0] ) {
		return strtr( substr( $s, 1, -1 ), array( "\\'" => "'", '\\\\' => '\\' ) );
	}
	return stripcslashes( substr( $s, 1, -1 ) );
}

foreach ( $files as $file ) {
	$path = $file->getPathname();
	if ( '.php' !== substr( $path, -4 ) || preg_match( $skip, substr( $path, strlen( $dir ) ) ) ) {
		continue;
	}
	$t = array_values( array_filter( token_get_all( file_get_contents( $path ) ), function ( $x ) {
		return ! is_array( $x ) || ! in_array( $x[0], array( T_WHITESPACE, T_COMMENT, T_DOC_COMMENT ), true );
	} ) );
	$n = count( $t );
	for ( $i = 0; $i < $n - 2; $i++ ) {
		if ( ! is_array( $t[ $i ] ) || T_STRING !== $t[ $i ][0] || ! isset( $fns[ $t[ $i ][1] ] ) || '(' !== $t[ $i + 1 ] ) {
			continue;
		}
		if ( $i > 0 && ( ( is_array( $t[ $i - 1 ] ) && in_array( $t[ $i - 1 ][0], array( T_FUNCTION, T_OBJECT_OPERATOR, T_DOUBLE_COLON ), true ) ) ) ) {
			continue;
		}
		// Argomenti: ognuno è un solo testo scritto per intero, oppure null.
		$args = array(); $cur = array(); $depth = 0;
		for ( $j = $i + 2; $j < $n; $j++ ) {
			$x = $t[ $j ];
			if ( in_array( $x, array( '(', '[' ), true ) ) { $depth++; }
			if ( in_array( $x, array( ')', ']' ), true ) ) { if ( 0 === $depth ) { $args[] = $cur; break; } $depth--; }
			if ( ',' === $x && 0 === $depth ) { $args[] = $cur; $cur = array(); continue; }
			$cur[] = $x;
		}
		$vals = array();
		foreach ( $args as $a ) {
			$vals[] = ( 1 === count( $a ) && is_array( $a[0] ) && T_CONSTANT_ENCAPSED_STRING === $a[0][0] ) ? lit( $a[0] ) : null;
		}
		$spec = $fns[ $t[ $i ][1] ];
		$e    = array();
		foreach ( str_split( $spec ) as $k => $role ) {
			if ( '-' !== $role ) { $e[ $role ] = $vals[ $k ] ?? null; }
		}
		if ( ( $e['d'] ?? null ) !== $domain || null === ( $e['s'] ?? null ) || '' === $e['s'] ) {
			continue;
		}
		$out[] = json_encode( array( 'id' => $e['s'], 'plural' => $e['p'] ?? null, 'ctx' => $e['c'] ?? null, 'ref' => substr( $path, strlen( $dir ) + 1 ) . ':' . $t[ $i ][2] ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	}
}
echo implode( "\n", $out ), "\n";
