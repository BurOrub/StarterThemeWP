<?php
/**
 * Contenuti di prova per collaudare il tema (Strumenti → Contenuti di prova).
 *
 * Crea, senza duplicare niente se lo rilanci:
 * - pagine di base: Privacy Policy e Cookie Policy (bozza da completare, con tabella di CookieYes), Preferiti, Blog;
 * - menu "Header" di prova con un sottomenu (per provare l'apertura col click nel pannello mobile);
 * - articoli di prova con categorie, tag e immagini (per Blog, archivi, ricerca, articolo);
 * - con WooCommerce attivo: pagine Woo (shop, carrello, cassa, account) se mancano, categorie, attributi e 12 prodotti
 *   finti con immagini segnaposto (uno in offerta, uno esaurito, due con galleria per la seconda foto all'hover).
 *
 * Tutto ciò che crea è marcato con il meta "_starter_demo": "Elimina i contenuti di prova" toglie solo quello
 * (le pagine Privacy e Cookie, utili davvero, restano). Nessun testo è definitivo: sono segnaposto da sostituire.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------------------------------------------------------------- Pagina admin */
add_action(
	'admin_menu',
	function () {
		add_management_page(
			__( 'Contenuti di prova', 'slug-theme' ),
			__( 'Contenuti di prova', 'slug-theme' ),
			'manage_options',
			'starter-demo',
			'starter_demo_admin_page'
		);
	}
);

/* Pagina Strumenti → Contenuti di prova: pulsanti Crea/Elimina ed esito */
function starter_demo_admin_page() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- messaggio di esito.
	$done = isset( $_GET['starter_demo_done'] ) ? sanitize_text_field( wp_unslash( $_GET['starter_demo_done'] ) ) : '';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Contenuti di prova', 'slug-theme' ); ?></h1>
		<?php if ( $done ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( $done ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Crea le pagine standard (Home, Chi siamo, Servizi, Contatti), Privacy e Cookie, un menu, il modulo newsletter del footer, 7 articoli e — con WooCommerce — 12 prodotti finti. Si può rilanciare senza duplicare.', 'slug-theme' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin-right:12px">
			<input type="hidden" name="action" value="starter_demo_create">
			<?php wp_nonce_field( 'starter_demo' ); ?>
			<?php submit_button( __( 'Crea i contenuti di prova', 'slug-theme' ), 'primary', 'submit', false ); ?>
		</form>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin-right:12px">
			<input type="hidden" name="action" value="starter_cookieyes_it">
			<?php wp_nonce_field( 'starter_demo' ); ?>
			<?php submit_button( __( 'Imposta CookieYes in italiano', 'slug-theme' ), 'secondary', 'submit', false ); ?>
		</form>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin-right:12px">
			<input type="hidden" name="action" value="starter_cookieyes_brand">
			<?php wp_nonce_field( 'starter_demo' ); ?>
			<?php submit_button( __( 'Adatta CookieYes al sito', 'slug-theme' ), 'secondary', 'submit', false ); ?>
		</form>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block" onsubmit="return confirm('<?php echo esc_js( __( 'Eliminare prodotti, articoli, menu e immagini di prova?', 'slug-theme' ) ); ?>');">
			<input type="hidden" name="action" value="starter_demo_delete">
			<?php wp_nonce_field( 'starter_demo' ); ?>
			<?php submit_button( __( 'Elimina i contenuti di prova', 'slug-theme' ), 'delete', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

add_action(
	'admin_post_starter_demo_create',
	function () {
		check_admin_referer( 'starter_demo' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Non hai i permessi per farlo.', 'slug-theme' ) );
		}

		$report = starter_demo_create();
		wp_safe_redirect( add_query_arg( 'starter_demo_done', rawurlencode( $report ), admin_url( 'tools.php?page=starter-demo' ) ) );
		exit;
	}
);

add_action(
	'admin_post_starter_demo_delete',
	function () {
		check_admin_referer( 'starter_demo' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Non hai i permessi per farlo.', 'slug-theme' ) );
		}

		$count = starter_demo_delete();
		/* translators: %d: numero di elementi eliminati. */
		wp_safe_redirect( add_query_arg( 'starter_demo_done', rawurlencode( sprintf( __( 'Eliminati %d elementi di prova.', 'slug-theme' ), $count ) ), admin_url( 'tools.php?page=starter-demo' ) ) );
		exit;
	}
);

/* ------------------------------------------------------------------ Utilità */

/* Pagina con questo slug, se esiste (qualunque stato tranne cestino). */
function starter_demo_page_by_slug( $slug ) {
	$found = get_posts(
		array(
			'name'           => $slug,
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'draft', 'private', 'pending' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	return $found ? (int) $found[0] : 0;
}

/* Crea una pagina se manca; $demo = true la marca come contenuto di prova (si elimina con il pulsante). */
function starter_demo_page( $slug, $title, $content, $demo = true ) {
	$id = starter_demo_page_by_slug( $slug );

	if ( $id ) {
		return $id;
	}

	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => $content,
		)
	);

	if ( $id && ! is_wp_error( $id ) && $demo ) {
		update_post_meta( $id, '_starter_demo', 1 );
	}

	return (int) $id;
}

/* Immagine segnaposto (PNG con sfondo a tinta unita e il testo) nella libreria media; 0 se GD non c'è. */
function starter_demo_image( $label, $color_index = 0, $width = 1200, $height = 1200, $meta = '_starter_demo' ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';

	$palette = array( array( 120, 160, 190 ), array( 196, 150, 110 ), array( 118, 170, 140 ), array( 192, 118, 118 ), array( 130, 130, 190 ), array( 190, 172, 96 ) );
	$rgb     = $palette[ $color_index % count( $palette ) ];
	$img     = imagecreatetruecolor( $width, $height );
	$bg      = imagecolorallocate( $img, $rgb[0], $rgb[1], $rgb[2] );
	$fg      = imagecolorallocate( $img, 255, 255, 255 );

	imagefilledrectangle( $img, 0, 0, $width, $height, $bg );
	imagefilledellipse( $img, (int) ( $width * 0.5 ), (int) ( $height * 0.46 ), (int) ( $width * 0.42 ), (int) ( $width * 0.42 ), imagecolorallocate( $img, min( 255, $rgb[0] + 55 ), min( 255, $rgb[1] + 55 ), min( 255, $rgb[2] + 55 ) ) );
	imagestring( $img, 5, (int) ( $width / 2 - strlen( $label ) * 4.5 ), (int) ( $height * 0.82 ), $label, $fg );

	ob_start();
	imagepng( $img );
	$png = ob_get_clean();
	if ( PHP_VERSION_ID < 80000 ) {
		imagedestroy( $img ); // Dal PHP 8.0 non fa nulla (e dal 8.5 è deprecata).
	}

	$upload = wp_upload_bits( 'demo-' . sanitize_title( $label ) . '-' . wp_generate_password( 4, false ) . '.png', null, $png );

	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/png',
			'post_title'     => $label,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);

	if ( ! $attachment_id || is_wp_error( $attachment_id ) ) {
		return 0;
	}

	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
	update_post_meta( $attachment_id, $meta, 1 );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $label );

	return (int) $attachment_id;
}

/* ------------------------------------------------------------------- Crea */
function starter_demo_create() {
	$lines = array();

	// 1) Pagine di base.
	$privacy_id = starter_demo_page( 'privacy-policy', __( 'Privacy Policy', 'slug-theme' ), starter_demo_privacy_content(), false );
	$cookie_id  = starter_demo_page( 'cookie-policy', __( 'Cookie Policy', 'slug-theme' ), starter_demo_cookie_content(), false );

	if ( $privacy_id && ! (int) get_option( 'wp_page_for_privacy_policy' ) ) {
		update_option( 'wp_page_for_privacy_policy', $privacy_id );
	}

	$blog_id = starter_demo_page_by_slug( 'blog' ) ?: starter_demo_page( 'blog', __( 'Blog', 'slug-theme' ), '', false );
	update_option( 'page_for_posts', $blog_id );

	if ( starter_has_woocommerce() ) {
		starter_wishlist_page_create();
	}

	$lines[] = __( 'pagine di base', 'slug-theme' );

	// Pagine standard (Home, Chi siamo, Servizi, Contatti) e modulo newsletter del footer.
	starter_pages_create();
	starter_newsletter_form_create();
	$lines[] = __( 'pagine standard e modulo newsletter', 'slug-theme' );

	// 2) Articoli.
	$posts = starter_demo_posts();
	/* translators: %d: numero di articoli. */
	$lines[] = sprintf( __( '%d articoli', 'slug-theme' ), $posts );

	// Moduli accesi (Opzioni → Moduli): ognuno porta i suoi contenuti di prova.
	foreach ( starter_modules_active() as $starter_module ) {
		if ( ! empty( $starter_module['demo'] ) && is_callable( $starter_module['demo'] ) ) {
			/* translators: 1: nome del modulo, 2: numero di elementi creati. */
			$lines[] = sprintf( __( '%1$s: %2$d elementi', 'slug-theme' ), $starter_module['label'], (int) call_user_func( $starter_module['demo'] ) );
		}
	}

	// 3) Woo.
	$products = 0;

	if ( starter_has_woocommerce() ) {
		$products = starter_demo_products();
		starter_shop_setup_shipping();
		starter_shop_page_intro();
		starter_shop_setup_test();
		/* translators: %d: numero di prodotti. */
		$lines[] = sprintf( __( '%d prodotti', 'slug-theme' ), $products );
	}

	// 4) Menu.
	starter_demo_menu( $blog_id );
	$lines[] = __( 'menu Header con sottomenu', 'slug-theme' );

	/* translators: %s: elenco di ciò che è stato creato. */
	return sprintf( __( 'Creati: %s.', 'slug-theme' ), implode( ', ', $lines ) );
}

/**
 * Dati che riempiono i modelli delle pagine legali (inc/legal/*.html). Quello che il sito già conosce si compila da solo
 * (nome, indirizzo del sito, email, telefono e indirizzo del footer, indirizzi delle due pagine); il resto resta evidenziato
 * come "da completare" nella pagina, e va scritto a mano.
 *
 * @return string[] Segnaposto => HTML.
 */
function starter_legal_vars() {
	$todo = static function ( $what ) {
		/* translators: %s: dato mancante (es. partita IVA). */
		return '<mark>[' . esc_html( sprintf( __( 'da completare: %s', 'slug-theme' ), $what ) ) . ']</mark>';
	};

	$name    = trim( (string) get_bloginfo( 'name' ) );
	$email   = trim( (string) get_theme_mod( 'starter_footer_email', '' ) );
	$phone   = trim( (string) get_theme_mod( 'starter_footer_phone', '' ) );
	$address = trim( wp_strip_all_tags( (string) get_theme_mod( 'starter_footer_address', '' ) ) );
	$privacy = starter_demo_page_by_slug( 'privacy-policy' );
	$cookie  = starter_demo_page_by_slug( 'cookie-policy' );

	return array(
		'{{TITOLARE}}'        => '' !== $name ? esc_html( $name ) : $todo( __( 'ragione sociale', 'slug-theme' ) ),
		'{{SITO}}'            => esc_html( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ),
		'{{SEDE}}'            => '' !== $address ? esc_html( preg_replace( '/\s*[\r\n]+\s*/', ', ', $address ) ) : $todo( __( 'sede legale', 'slug-theme' ) ),
		'{{PIVA}}'            => $todo( __( 'partita IVA', 'slug-theme' ) ),
		'{{EMAIL}}'           => esc_html( '' !== $email ? $email : (string) get_option( 'admin_email' ) ),
		'{{TELEFONO_FRASE}}'  => '' !== $phone ? ' ' . sprintf( /* translators: %s: numero di telefono con link. */ __( 'o telefonare al %s', 'slug-theme' ), '<a href="tel:' . esc_attr( preg_replace( '/[^+\d]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>' ) : '',
		'{{DATA}}'            => esc_html( wp_date( 'j F Y' ) ),
		'{{PRIVACY_URL}}'     => esc_url( $privacy ? get_permalink( $privacy ) : home_url( '/privacy-policy/' ) ),
		'{{COOKIE_URL}}'      => esc_url( $cookie ? get_permalink( $cookie ) : home_url( '/cookie-policy/' ) ),
		// Solo con il modulo Immobili acceso: la mappa scarica le immagini da un servizio esterno.
		'{{MAPPA}}'           => function_exists( 'starter_imm_map_canvas' ) ? "<!-- wp:list-item -->\n<li>" . sprintf( /* translators: %s: link all'informativa di OpenFreeMap. */ __( 'Hyperknot Software Kft. (Ungheria), che fornisce le mappe degli immobili con il servizio OpenFreeMap: quando una mappa compare sullo schermo, il browser scarica le immagini dai suoi server e trasmette l’indirizzo IP. Il servizio non usa cookie (%s);', 'slug-theme' ), '<a href=\"https://openfreemap.org/privacy/\" target=\"_blank\" rel=\"noopener\">' . __( 'informativa', 'slug-theme' ) . '</a>' ) . "</li>\n<!-- /wp:list-item -->\n" : '',
	);
}

/* Legge un modello (inc/legal/{nome}.html) e sostituisce i segnaposto; '' se il file manca. */
function starter_legal_content( $name ) {
	$file = get_template_directory() . '/inc/legal/' . sanitize_file_name( $name ) . '.html';
	$en   = substr( $file, 0, -5 ) . '-en.html';

	// Italiano: il modello originale; ogni altra lingua: la versione inglese.
	if ( 0 !== strpos( determine_locale(), 'it' ) && is_readable( $en ) ) {
		$file = $en;
	}

	if ( ! is_readable( $file ) ) {
		return '';
	}

	$vars = starter_legal_vars();

	return strtr( (string) file_get_contents( $file ), $vars ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- file del tema, in locale.
}

/* Privacy Policy di partenza: informativa completa (GDPR) con i dati del sito già inseriti; da far leggere al titolare. */
function starter_demo_privacy_content() {
	return starter_legal_content( 'privacy-policy' );
}

/* Cookie Policy di partenza: cookie tecnici e di analisi, elenco generato da CookieYes ([cky_outside_audit_table]). */
function starter_demo_cookie_content() {
	return starter_legal_content( 'cookie-policy' );
}

/*
 * Scrive un blocco nel contenuto di una pagina, con testi e immagini segnaposto.
 * $data: nome campo => valore; $keys: nome campo => chiave del campo (serve al plugin Starter Blocks per leggere i valori dal blocco).
 */
function starter_demo_block( $name, $data, $keys ) {
	$payload = array(
		'name' => 'starter-theme/' . $name,
		'data' => array(),
		'mode' => 'preview',
	);

	foreach ( $data as $field => $value ) {
		// Repeater: $keys[campo] = array( chiave del repeater, array( sottocampo => chiave ) ); i valori vanno "appiattiti" (campo_0_sottocampo).
		if ( is_array( $keys[ $field ] ) ) {
			$payload['data'][ $field ]        = count( $value );
			$payload['data'][ '_' . $field ] = $keys[ $field ][0];

			foreach ( array_values( $value ) as $i => $row ) {
				foreach ( $row as $sub => $sub_value ) {
					$payload['data'][ "{$field}_{$i}_{$sub}" ]        = $sub_value;
					$payload['data'][ "_{$field}_{$i}_{$sub}" ] = $keys[ $field ][1][ $sub ];
				}
			}

			continue;
		}

		$payload['data'][ $field ]        = $value;
		$payload['data'][ '_' . $field ] = $keys[ $field ];
	}

	return '<!-- wp:starter-theme/' . $name . ' ' . wp_json_encode( $payload ) . " /-->\n\n";
}

/* Articoli di prova: ritorna il numero creato. */
function starter_demo_posts() {
	$existing = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'any',
			'meta_key'       => '_starter_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( $existing ) {
		return 0;
	}

	$items = array(
		array( __( 'Come scegliere il prodotto giusto: una guida in 5 passi', 'slug-theme' ), 'Guide', array( __( 'guida', 'slug-theme' ), __( 'consigli', 'slug-theme' ) ) ),
		array( __( 'Le novità della stagione: cosa è arrivato in negozio', 'slug-theme' ), 'Novità', array( __( 'novità', 'slug-theme' ), __( 'stagione', 'slug-theme' ) ) ),
		array( __( 'Dietro le quinte: come lavoriamo ogni giorno', 'slug-theme' ), 'Novità', array( __( 'azienda', 'slug-theme' ) ) ),
		array( __( 'Cura e manutenzione: i consigli per far durare di più i tuoi acquisti', 'slug-theme' ), 'Guide', array( __( 'consigli', 'slug-theme' ), __( 'cura', 'slug-theme' ) ) ),
		array( __( 'Evento in negozio: ti aspettiamo sabato', 'slug-theme' ), 'Eventi', array( __( 'evento', 'slug-theme' ) ) ),
		array( __( 'Domande frequenti su spedizioni e resi', 'slug-theme' ), 'Guide', array( __( 'spedizioni', 'slug-theme' ), __( 'guida', 'slug-theme' ) ) ),
		array( __( 'Idee regalo per ogni occasione', 'slug-theme' ), 'Novità', array( __( 'regali', 'slug-theme' ), __( 'stagione', 'slug-theme' ) ) ),
	);
	// Nomi delle categorie nella lingua del sito (lo slug resta italiano).
	$cat_names = array(
		'Guide'  => __( 'Guide', 'slug-theme' ),
		'Novità' => __( 'Novità', 'slug-theme' ),
		'Eventi' => __( 'Eventi', 'slug-theme' ),
	);

	$body  = '<!-- wp:paragraph --><p>' . __( 'Questo è un articolo di prova: serve a verificare la griglia del blog, le categorie, i tag, la ricerca e l\'impaginazione dell\'articolo. Sostituiscilo con contenuti veri.', 'slug-theme' ) . '</p><!-- /wp:paragraph -->';
	$body .= '<!-- wp:heading --><h2>' . __( 'Un sottotitolo di esempio', 'slug-theme' ) . '</h2><!-- /wp:heading -->';
	$body .= '<!-- wp:paragraph --><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio praesent libero, sed cursus ante dapibus diam. Sed nisi nulla quis sem at nibh elementum imperdiet. Duis sagittis ipsum, praesent mauris fusce nec tellus sed augue semper porta.</p><!-- /wp:paragraph -->';
	$body .= '<!-- wp:list --><ul><li>' . __( 'Primo punto dell\'elenco', 'slug-theme' ) . '</li><li>' . __( 'Secondo punto dell\'elenco', 'slug-theme' ) . '</li><li>' . __( 'Terzo punto dell\'elenco', 'slug-theme' ) . '</li></ul><!-- /wp:list -->';
	$body .= '<!-- wp:heading {"level":3} --><h3>' . __( 'Un altro paragrafo', 'slug-theme' ) . '</h3><!-- /wp:heading -->';
	$body .= '<!-- wp:paragraph --><p>Mauris massa. Vestibulum lacinia arcu eget nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur sodales ligula in libero.</p><!-- /wp:paragraph -->';

	$author = get_current_user_id() ?: 1;

	if ( ! trim( (string) get_the_author_meta( 'description', $author ) ) ) {
		wp_update_user(
			array(
				'ID'          => $author,
				'description' => __( 'Biografia di prova dell\'autore: due righe che raccontano chi scrive e di cosa si occupa. Si modifica da Utenti → Profilo.', 'slug-theme' ),
			)
		);
	}

	$count = 0;

	foreach ( $items as $i => $item ) {
		$cat = term_exists( sanitize_title( $item[1] ), 'category' );
		if ( $cat ) {
			$cat = (int) $cat['term_id'];
		} else {
			$cat = (int) wp_insert_term( $cat_names[ $item[1] ], 'category', array( 'slug' => sanitize_title( $item[1] ) ) )['term_id'];
			add_term_meta( $cat, '_starter_demo', 1, true );
		}
		$id  = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $item[0],
				'post_content'  => $body,
				'post_excerpt'  => __( 'Un breve riassunto di prova dell\'articolo, utile per vedere come si comporta la card nell\'elenco.', 'slug-theme' ),
				'post_author'   => $author,
				'post_category' => array( $cat ),
				'tags_input'    => $item[2],
				'post_date'     => gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( $i * 9 + 2 ) . ' days' ) ),
			)
		);

		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_starter_demo', 1 );
			/* translators: %d: numero dell'articolo. */
			$image = starter_demo_image( sprintf( __( 'Articolo %d', 'slug-theme' ), $i + 1 ), $i, 1600, 1000 );

			if ( $image ) {
				set_post_thumbnail( $id, $image );
			}

			++$count;
		}
	}

	return $count;
}

/* Prodotti di prova con categorie e attributi: ritorna il numero creato. */
function starter_demo_products() {
	// Pagine di WooCommerce (shop, carrello, cassa, account) se mancano.
	if ( ! wc_get_page_id( 'shop' ) || wc_get_page_id( 'shop' ) < 1 ) {
		WC_Install::create_pages();
	}

	$existing = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'any',
			'meta_key'       => '_starter_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( $existing ) {
		return 0;
	}

	// Categorie (con una sottocategoria) e attributi globali.
	// Il nome si scrive nella lingua del sito, lo slug resta italiano (lo usa anche il menu di prova).
	$term = function ( $slug, $name, $parent = 0 ) {
		$found = term_exists( $slug, 'product_cat', $parent );

		if ( $found ) {
			return (int) $found['term_id'];
		}

		$new = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug, 'parent' => $parent ) );

		if ( ! is_wp_error( $new ) ) {
			add_term_meta( $new['term_id'], '_starter_demo', 1, true );

			return (int) $new['term_id'];
		}

		return 0;
	};

	$casa      = $term( 'casa', __( 'Casa', 'slug-theme' ) );
	$luci      = $term( 'illuminazione', __( 'Illuminazione', 'slug-theme' ), $casa );
	$tessili   = $term( 'tessili', __( 'Tessili', 'slug-theme' ), $casa );
	$accessori = $term( 'accessori', __( 'Accessori', 'slug-theme' ) );
	$ufficio   = $term( 'ufficio', __( 'Ufficio', 'slug-theme' ) );

	// Valori: slug italiano => nome nella lingua del sito.
	$attributes = array(
		'colore'    => array( __( 'Colore', 'slug-theme' ), array( 'bianco' => __( 'Bianco', 'slug-theme' ), 'nero' => __( 'Nero', 'slug-theme' ), 'verde' => __( 'Verde', 'slug-theme' ), 'blu' => __( 'Blu', 'slug-theme' ), 'terracotta' => __( 'Terracotta', 'slug-theme' ) ) ),
		'materiale' => array( __( 'Materiale', 'slug-theme' ), array( 'cotone' => __( 'Cotone', 'slug-theme' ), 'ceramica' => __( 'Ceramica', 'slug-theme' ), 'vetro' => __( 'Vetro', 'slug-theme' ), 'lana' => __( 'Lana', 'slug-theme' ), 'cuoio' => __( 'Cuoio', 'slug-theme' ) ) ),
	);

	foreach ( $attributes as $slug => $attr ) {
		if ( ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
			wc_create_attribute(
				array(
					'name'         => $attr[0],
					'slug'         => $slug,
					'type'         => 'select',
					'order_by'     => 'menu_order',
					'has_archives' => false,
				)
			);
		}

		$taxonomy = wc_attribute_taxonomy_name( $slug );

		if ( ! taxonomy_exists( $taxonomy ) ) {
			register_taxonomy( $taxonomy, 'product', array( 'hierarchical' => false ) );
		}

		foreach ( $attr[1] as $value_slug => $value ) {
			if ( ! term_exists( $value_slug, $taxonomy ) ) {
				wp_insert_term( $value, $taxonomy, array( 'slug' => $value_slug ) );
			}
		}
	}

	// Nome, prezzo, offerta, categorie, colore, materiale, foto nella galleria, esaurito.
	$items = array(
		array( __( 'Lampada da tavolo', 'slug-theme' ), 89, 69, array( $luci ), 'Nero', 'Vetro', 2, false ),
		array( __( 'Tazza in ceramica', 'slug-theme' ), 14, 0, array( $casa ), 'Bianco', 'Ceramica', 0, false ),
		array( __( 'Borsa in tela', 'slug-theme' ), 39, 0, array( $accessori ), 'Verde', 'Cotone', 2, false ),
		array( __( 'Cuscino in lino', 'slug-theme' ), 29, 0, array( $tessili ), 'Terracotta', 'Cotone', 0, false ),
		array( __( 'Candela profumata', 'slug-theme' ), 18, 0, array( $casa ), 'Bianco', 'Vetro', 0, false ),
		array( __( 'Quaderno rilegato', 'slug-theme' ), 12, 0, array( $ufficio ), 'Blu', 'Cuoio', 0, false ),
		array( __( 'Plaid in lana', 'slug-theme' ), 79, 0, array( $tessili ), 'Verde', 'Lana', 0, true ),
		array( __( 'Vaso in vetro', 'slug-theme' ), 34, 0, array( $casa ), 'Blu', 'Vetro', 0, false ),
		array( __( 'Portachiavi in cuoio', 'slug-theme' ), 9, 0, array( $accessori ), 'Nero', 'Cuoio', 0, false ),
		array( __( 'Orologio da parete', 'slug-theme' ), 54, 0, array( $casa ), 'Nero', 'Vetro', 0, false ),
		array( __( 'Set di piatti', 'slug-theme' ), 59, 0, array( $casa ), 'Bianco', 'Ceramica', 0, false ),
		array( __( 'Tappeto in cotone', 'slug-theme' ), 119, 0, array( $tessili ), 'Terracotta', 'Cotone', 0, false ),
	);

	$count = 0;

	foreach ( $items as $i => $item ) {
		$product = new WC_Product_Simple();
		$product->set_name( $item[0] );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_regular_price( (string) $item[1] );

		if ( $item[2] ) {
			$product->set_sale_price( (string) $item[2] );
		}

		$product->set_short_description( __( 'Breve descrizione di prova del prodotto: due righe per vedere come si comporta la card.', 'slug-theme' ) );
		$product->set_description( __( 'Descrizione estesa di prova.', 'slug-theme' ) . ' Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio praesent libero, sed cursus ante dapibus diam. Sed nisi nulla quis sem at nibh elementum imperdiet.' );
		$product->set_category_ids( array_filter( $item[3] ) );
		$product->set_manage_stock( false );
		$product->set_stock_status( $item[7] ? 'outofstock' : 'instock' );

		$attrs = array();

		foreach ( array( 'colore' => $item[4], 'materiale' => $item[5] ) as $slug => $value ) {
			$taxonomy = wc_attribute_taxonomy_name( $slug );
			$term_obj = get_term_by( 'slug', sanitize_title( $value ), $taxonomy );
			$attr     = new WC_Product_Attribute();
			$attr->set_id( wc_attribute_taxonomy_id_by_name( $slug ) );
			$attr->set_name( $taxonomy );
			$attr->set_options( $term_obj ? array( (int) $term_obj->term_id ) : array() );
			$attr->set_visible( true );
			$attr->set_variation( false );
			$attrs[] = $attr;
		}

		$product->set_attributes( $attrs );

		$main = starter_demo_image( $item[0], $i );

		if ( $main ) {
			$product->set_image_id( $main );
		}

		// Ogni prodotto ha almeno una seconda foto: all'hover la card cambia immagine.
		if ( max( 1, $item[6] ) ) {
			$gallery = array();

			for ( $g = 1; $g <= max( 1, $item[6] ); $g++ ) {
				$gallery[] = starter_demo_image( $item[0] . ' ' . ( $g + 1 ), $i + $g );
			}

			$product->set_gallery_image_ids( array_filter( $gallery ) );
		}

		$id = $product->save();

		if ( $id ) {
			update_post_meta( $id, '_starter_demo', 1 );
			++$count;
		}
	}

	return $count;
}

/* Menu "Header di prova": Home, Chi siamo, Servizi, Shop (con sottomenu), Blog (voce singola), Contatti; assegnato a Header e Footer. */
function starter_demo_menu( $blog_id ) {
	if ( starter_demo_menu_id() ) {
		return;
	}

	$menu_id = wp_create_nav_menu( __( 'Header di prova', 'slug-theme' ) );

	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	update_term_meta( $menu_id, '_starter_demo', 1 );

	$add = function ( $title, $url, $parent = 0, $object_id = 0 ) use ( $menu_id ) {
		$args = array(
			'menu-item-title'     => $title,
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $parent,
		);

		if ( $object_id ) {
			$args['menu-item-object']    = 'page';
			$args['menu-item-object-id'] = $object_id;
			$args['menu-item-type']      = 'post_type';
		} else {
			$args['menu-item-url']  = $url;
			$args['menu-item-type'] = 'custom';
		}

		return (int) wp_update_nav_menu_item( $menu_id, 0, $args );
	};

	foreach ( array( 'home' => __( 'Home', 'slug-theme' ), 'chi-siamo' => __( 'Chi siamo', 'slug-theme' ), 'servizi' => __( 'Servizi', 'slug-theme' ) ) as $slug => $title ) {
		$page = starter_demo_page_by_slug( $slug );
		$add( $title, home_url( '/' . ( 'home' === $slug ? '' : $slug . '/' ) ), 0, $page );
	}

	if ( starter_has_woocommerce() ) {
		$shop = $add( __( 'Shop', 'slug-theme' ), wc_get_page_permalink( 'shop' ) );

		foreach ( array( 'casa', 'accessori', 'ufficio' ) as $slug ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );

			if ( $term ) {
				$add( $term->name, get_term_link( $term ), $shop );
			}
		}

		$add( __( 'Tutti i prodotti', 'slug-theme' ), wc_get_page_permalink( 'shop' ), $shop );
	}

	foreach ( array( 'portfolio' => 'starter_portfolio_page_id', 'immobili' => 'starter_immobili_page_id' ) as $starter_module_id => $starter_page_fn ) {
		if ( starter_module_active( $starter_module_id ) && function_exists( $starter_page_fn ) && call_user_func( $starter_page_fn ) ) {
			$add( get_the_title( call_user_func( $starter_page_fn ) ), get_permalink( call_user_func( $starter_page_fn ) ), 0, call_user_func( $starter_page_fn ) );
		}
	}

	// Blog: voce singola, senza sottomenu.
	$add( __( 'Blog', 'slug-theme' ), '', 0, $blog_id );
	$add( __( 'Contatti', 'slug-theme' ), home_url( '/contatti/' ), 0, starter_demo_page_by_slug( 'contatti' ) );

	$locations                   = get_theme_mod( 'nav_menu_locations', array() );
	$locations['header']         = $menu_id;
	$locations['footer-link']    = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/* ID del menu di prova (marcato con _starter_demo; il nome cambia con la lingua del sito), 0 se non c'è. */
function starter_demo_menu_id() {
	$menus = get_terms( array( 'taxonomy' => 'nav_menu', 'hide_empty' => false, 'meta_key' => '_starter_demo', 'fields' => 'ids', 'number' => 1 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key

	if ( ! is_wp_error( $menus ) && $menus ) {
		return (int) $menus[0];
	}

	$menu = wp_get_nav_menu_object( 'Header di prova' ); // Siti creati prima che il menu fosse marcato.

	return $menu ? (int) $menu->term_id : 0;
}

/* ----------------------------------------------------------------- Elimina */
function starter_demo_delete() {
	$count = 0;

	$posts = get_posts(
		array(
			'post_type'      => array( 'post', 'page', 'product', 'portfolio', 'immobile', 'attachment' ),
			'post_status'    => 'any',
			'meta_key'       => '_starter_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	foreach ( $posts as $id ) {
		if ( wp_delete_post( $id, true ) ) {
			++$count;
		}
	}

	$menu = starter_demo_menu_id();

	if ( $menu ) {
		wp_delete_nav_menu( $menu );
		++$count;
	}

	foreach ( array( 'product_cat', 'category', 'portfolio_category' ) as $taxonomy ) {
		foreach ( (array) get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false, 'meta_key' => '_starter_demo' ) ) as $term ) { // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			if ( $term instanceof WP_Term && wp_delete_term( $term->term_id, $taxonomy ) ) {
				++$count;
			}
		}
	}

	return $count;
}
