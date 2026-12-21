<?php
/** Funzioni di supporto condivise dai blocchi del tema. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Legge un campo di un contenuto (articolo o termine) o delle opzioni; senza il plugin Starter Blocks ripiega sul meta grezzo. */
function starter_field( $name, $post_id = null, $option = false ) {
	$target = $option ? 'option' : ( $post_id ? $post_id : get_the_ID() );

	if ( function_exists( 'starter_meta_get' ) ) {
		return starter_meta_get( $name, $target );
	}

	if ( $option ) {
		return get_option( 'options_' . $name, '' );
	}

	$value = is_string( $target ) && 0 === strpos( $target, 'term_' ) ? get_term_meta( (int) substr( $target, 5 ), $name, true ) : get_post_meta( (int) $target, $name, true );

	// Gallerie ed elenchi grezzi sono solo ID: chi li usa si aspetta foto e righe complete, quindi senza il plugin si lasciano vuoti.
	return is_array( $value ) && ! isset( $value['url'] ) ? '' : $value;
}

/* Campo del blocco che si sta disegnando (plugin Starter Blocks). $raw = valore grezzo salvato. */
function starter_block_field( $name, $raw = false ) {
	return function_exists( 'starter_bf' ) ? starter_bf( $name, $raw ) : '';
}

/* Attributi HTML di un campo "Link" (array url/title/target). */
function starter_link_attrs( $link, $class = '' ) {
	if ( ! is_array( $link ) || empty( $link['url'] ) ) {
		return '';
	}

	$attrs = 'href="' . esc_url( $link['url'] ) . '"';

	if ( ! empty( $link['target'] ) ) {
		$attrs .= ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"';
	}

	if ( $class ) {
		$attrs .= ' class="' . esc_attr( $class ) . '"';
	}

	return $attrs;
}

/* Stili di pulsante tra cui scegliere nei blocchi: sono le 4 varianti di Opzioni → Pulsanti (Pieno 1 e Contorno 1 = i pulsanti "principale" e "secondario" del sito). */
function starter_button_style_choices( $with_light = false ) {
	$choices = array(
		''          => __( 'Predefinito del blocco', 'slug-theme' ),
		'pieno-1'   => __( 'Pieno 1', 'slug-theme' ),
		'contorno-1' => __( 'Contorno 1', 'slug-theme' ),
		'pieno-2'   => __( 'Pieno 2', 'slug-theme' ),
		'contorno-2' => __( 'Contorno 2', 'slug-theme' ),
	);

	if ( $with_light ) {
		$choices['chiaro'] = __( 'Chiaro (sopra le foto)', 'slug-theme' );
	}

	return $choices;
}

/* Classi del pulsante di un blocco: lo stile scelto nel menu "Stile del pulsante", oppure quelle predefinite del blocco se è su "Predefinito". $extra = classi in più (es. split__button). */
function starter_button_class( $style, $default_class, $extra = '' ) {
	$map = array(
		'pieno-1'    => 'button',
		'contorno-1' => 'button button--outline',
		'pieno-2'    => 'button button--fill-2',
		'contorno-2' => 'button button--outline-2',
		'chiaro'     => 'button button--light',
	);

	if ( ! is_string( $style ) || ! isset( $map[ $style ] ) ) {
		return $default_class;
	}

	return trim( $map[ $style ] . ' ' . $extra );
}

/* Testo di un campo "Link", o un valore di ripiego se il titolo è vuoto. */
function starter_link_title( $link, $fallback = '' ) {
	return ( is_array( $link ) && ! empty( $link['title'] ) ) ? $link['title'] : $fallback;
}

/**
 * Icona a destra del testo di un pulsante, scelta nel campo Link del blocco (campo "icona" del link).
 * Se l'utente non ha mai scelto (contenuti vecchi: nessuna chiave) vale $default (la freccia che il blocco aveva già, o nessuna);
 * se ha scelto "nessuna" non compare; se ha scelto un'icona compare quella.
 */
function starter_link_icon( $link, $default = '', $size = 16, $stroke = 2 ) {
	$name = $default;

	if ( is_array( $link ) && array_key_exists( 'icon', $link ) ) {
		$name = (string) $link['icon'];
	}

	return '' !== $name && function_exists( 'starter_icon_exists' ) && starter_icon_exists( $name ) ? starter_icon( $name, $size, $stroke ) : '';
}

/* Id di allegati da un valore salvato: un id, un elenco di id, o (vecchi contenuti) array con 'ID'. */
function starter_attachment_ids( $value ) {
	$ids = array();

	if ( is_array( $value ) ) {
		if ( isset( $value['ID'] ) ) {
			return array( (int) $value['ID'] );
		}

		foreach ( $value as $item ) {
			$ids = array_merge( $ids, starter_attachment_ids( $item ) );
		}

		return $ids;
	}

	return is_numeric( $value ) && (int) $value > 0 ? array( (int) $value ) : array();
}

/**
 * Foto principale + seconda foto facoltativa di un blocco (max 2 id). Ogni foto è un campo immagine singolo.
 * Compatibile con i contenuti salvati quando erano una gallery: l'elenco vecchio ($main come array, oppure $legacy) vale ancora.
 */
function starter_photo_pair( $main, $second, $legacy = '' ) {
	$ids = array_merge(
		starter_attachment_ids( starter_block_field( $main, true ) ),
		starter_attachment_ids( starter_block_field( $second, true ) )
	);

	if ( ! $ids && $legacy ) {
		$ids = starter_attachment_ids( starter_block_field( $legacy, true ) );
	}

	return array_slice( array_values( array_unique( $ids ) ), 0, 2 );
}

/* Testo con HTML limitato consentito (titoli con <em>, ecc.). */
function starter_kses( $html ) {
	return wp_kses_post( (string) $html );
}

/* Testo scritto in un blocco (titolo, occhiello, testo, voce di un elenco…): permette solo la formattazione in linea (grassetto, corsivo, sottolineato, a capo, link), niente altro HTML. */
function starter_inline( $text ) {
	return wp_kses(
		(string) $text,
		array(
			'a'      => array(
				'href'   => true,
				'target' => true,
				'rel'    => true,
			),
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'u'      => array(),
			'br'     => array(),
			'sub'    => array(),
			'sup'    => array(),
			'mark'   => array( 'class' => true ),
			'span'   => array( 'style' => true ),
		)
	);
}

/* Testo di un pulsante con l'animazione "flip" già usata sul blocco Pulsante nativo (vedi starter_wp_block_button_flip_animation() in functions.php): stessa struttura HTML, riusa lo stesso CSS. */
function starter_flip_text( $text ) {
	$text = esc_html( $text );

	return '<span class="button__text-wrap"><span class="button__text">' . $text . '</span><span class="button__text button__text--clone" aria-hidden="true">' . $text . '</span></span>';
}

/* Tag ammessi per occhiello e titolo dei moduli (campi "Tag HTML" dei blocchi): da H1 a H6, span e paragrafo. */
function starter_heading_tag_choices() {
	return array(
		'auto' => __( 'Automatico (consigliato)', 'slug-theme' ),
		'h1'   => 'H1',
		'h2'   => 'H2',
		'h3'   => 'H3',
		'h4'   => 'H4',
		'h5'   => 'H5',
		'h6'   => 'H6',
		'span' => 'span',
		'p'    => 'p',
	);
}

/* Tag scelto: $value se è uno di quelli ammessi, altrimenti quello automatico ($auto). */
function starter_pick_tag( $value, $auto ) {
	$value = is_string( $value ) ? strtolower( trim( $value ) ) : '';

	return ( '' !== $value && 'auto' !== $value && isset( starter_heading_tag_choices()[ $value ] ) ) ? $value : $auto;
}

/**
 * Tag HTML scelto nel blocco per l'occhiello ($part = 'occhiello') o per il titolo ($part = 'titolo'): campi "Tag HTML" del modulo.
 * "Automatico" (o nessuna scelta, come nei contenuti vecchi) lascia il tag che il tema calcola per la gerarchia SEO ($auto).
 * Dentro una riga di un repeater legge la riga, altrimenti il campo del blocco; fuori da un blocco restituisce sempre $auto.
 */
function starter_heading_tag( $part, $auto ) {
	$name = $part . '_tag';

	if ( function_exists( 'starter_bf_active' ) && starter_bf_active() ) {
		return starter_pick_tag( starter_bf( $name ), $auto );
	}

	return $auto;
}

/* Tag heading di una sezione: occhiello (h1/h2) → titolo (un livello sotto) → eventuale figlio (un altro livello sotto). Il modulo può sostituire occhiello e titolo con il tag scelto. */
function starter_section_heading_tags( $has_eyebrow, $eyebrow_level = 2 ) {
	$eyebrow_level = in_array( (int) $eyebrow_level, array( 1, 2 ), true ) ? (int) $eyebrow_level : 2;
	$title_level   = $has_eyebrow ? $eyebrow_level + 1 : $eyebrow_level;

	$tags = array(
		'eyebrow' => starter_heading_tag( 'occhiello', 'h' . $eyebrow_level ),
		'title'   => starter_heading_tag( 'titolo', 'h' . $title_level ),
		'child'   => 'h' . ( $title_level + 1 ),
	);

	// Se il titolo è un H1-H5 scelto a mano, i titoli delle voci scendono di un livello rispetto a lui.
	if ( preg_match( '/^h([1-6])$/', $tags['title'], $m ) ) {
		$tags['child'] = 'h' . min( 6, (int) $m[1] + 1 );
	}

	return $tags;
}

/* Briciole di pane: $items = [ [ etichetta, url ], ... ], l'ultima senza url. */
function starter_breadcrumb( $items ) {
	echo '<nav class="breadcrumb mb05" aria-label="' . esc_attr__( 'Percorso', 'slug-theme' ) . '">'; // mb05: 0,5 rem sotto (vince sui 30px di ".page-header__main > .breadcrumb").

	foreach ( $items as $i => $item ) {
		if ( $i ) {
			echo '<span aria-hidden="true">/</span>';
		}

		if ( ! empty( $item[1] ) ) {
			echo '<a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a>';
		} else {
			echo '<span aria-current="page">' . esc_html( $item[0] ) . '</span>';
		}
	}

	echo '</nav>';
}

/* Briciole di una pagina: Home, pagine genitore, pagina corrente. */
function starter_page_breadcrumb() {
	$items = array( array( __( 'Home', 'slug-theme' ), home_url( '/' ) ) );

	foreach ( apply_filters( 'starter_breadcrumb_ancestors', array_reverse( get_post_ancestors( get_the_ID() ) ) ) as $ancestor ) {
		$items[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
	}

	$items[] = array( get_the_title(), '' );
	starter_breadcrumb( $items );
}

/* Contact Form 7: niente <p> automatici intorno ai campi (li gestisce già il markup del tema). */
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/* Messaggio in editor per un blocco ancora vuoto (sul sito non stampa niente). */
function starter_block_placeholder( $is_preview, $message ) {
	if ( $is_preview ) {
		echo '<p class="block-placeholder">' . esc_html( $message ) . '</p>';
	}
}

/* Intestazione di sezione dei blocchi: titolo (H2) e testo, centrati. Non stampa niente se sono vuoti. */
function starter_block_head( $title, $text, $eyebrow = '' ) {
	if ( ! $title && ! $text && ! $eyebrow ) {
		return;
	}

	// Struttura SEO come negli altri blocchi: con l'occhiello è lui l'H2 (con la parola chiave) e il titolo scende a H3.
	$tags = starter_section_heading_tags( (bool) $eyebrow );
	?>
	<div class="section-head section-head--center" data-reveal>
		<div class="section-head__text">
			<?php if ( $eyebrow ) : ?>
				<<?php echo esc_html( $tags['eyebrow'] ); ?> class="eyebrow"><?php echo starter_inline( $eyebrow ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></<?php echo esc_html( $tags['eyebrow'] ); ?>>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<<?php echo esc_html( $tags['title'] ); ?> class="text-balance"><?php echo starter_inline( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></<?php echo esc_html( $tags['title'] ); ?>>
			<?php endif; ?>
			<?php if ( $text ) : ?>
				<p class="txt"><?php echo starter_inline( $text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/* Classe CSS di una misura scelta in un campo "Dimensione": i titoli usano le classi .title-hN del tema, le misure di Gutenberg .has-…-font-size. */
function starter_font_size_class( $slug ) {
	if ( 'display' === $slug ) {
		return 'title-display';
	}

	if ( 'eyebrow' === $slug ) {
		return 'title-h6';
	}

	if ( preg_match( '/^title-([1-5])$/', (string) $slug, $m ) ) {
		return 'title-h' . $m[1];
	}

	return in_array( $slug, array( 'xx-large', 'x-large', 'large', 'medium', 'small' ), true ) ? 'has-' . $slug . '-font-size' : 'title-h5';
}

/* Script del blocco "Elenco con sfondo": si carica solo nelle pagine che lo contengono. */
function starter_bg_list_assets() {
	$file = starter_dist_ready() && file_exists( get_template_directory() . '/JS/dist/bg-list.min.js' ) ? 'JS/dist/bg-list.min.js' : 'JS/bg-list.js';

	wp_enqueue_script( 'starter-bg-list', get_template_directory_uri() . '/' . $file, array(), starter_asset_version( $file ), true );
}

/* Pulsante centrato sotto una griglia (campo "Link"). */
function starter_block_center_link( $link, $class = 'button button--outline', $style = '' ) {
	if ( ! is_array( $link ) || empty( $link['url'] ) ) {
		return;
	}

	$class = starter_button_class( $style, $class );
	?>
	<div class="section-foot">
		<a <?php echo starter_link_attrs( $link, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo starter_flip_text( starter_link_title( $link ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo starter_link_icon( $link ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	</div>
	<?php
}

/**
 * Titolo di pagina uguale a quello del blocco "Intestazione pagina" (Chi siamo, Servizi…): briciole, occhiello, titolo
 * grande e testo. Lo usano Blog, archivi, ricerca e Shop, così le pagine hanno tutte lo stesso aspetto.
 *
 * Struttura dei titoli (SEO): con "eyebrow_h1" l'occhiello è l'H1 (piccolo, con la parola chiave) e il titolo grande è
 * un H2 con la misura dell'H1; altrimenti l'occhiello è un semplice <span> e il titolo è l'H1.
 *
 * @param array $args eyebrow, title, lead_html (testo sotto, può avere HTML), eyebrow_h1 (bool).
 */
/* Aggancio per Starter Live (plugin di modifica dal frontend): restituisce gli attributi che rendono modificabile un elemento che non è un blocco
   (titolo della pagina, occhiello salvato come meta…). Senza il plugin, o per chi non può modificare, restituisce una stringa vuota. */
function starter_live_attrs( $args ) {
	return (string) apply_filters( 'starter_live_attrs', '', $args );
}

/* Stampa l'intestazione di pagina: briciole e titolo H1 */
function starter_page_header( $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'eyebrow'    => '',
			'title'      => '',
			'lead_html'  => '',
			'eyebrow_h1' => false,
			'live'       => array(), // array( 'post' => ID, 'title' => bool ): occhiello (meta) e titolo modificabili dal frontend con Starter Live.
		)
	);
	?>
	<section class="alignfull content-block page-header page-header--archive">
		<div class="block-wrap page-header__grid">
			<div class="page-header__main" data-reveal>
				<?php starter_breadcrumb_inline(); ?>
				<?php starter_page_header_titles( $args['eyebrow'], $args['title'], (bool) $args['eyebrow_h1'], false, (array) $args['live'] ); ?>
			</div>
			<?php if ( trim( wp_strip_all_tags( $args['lead_html'] ) ) ) : ?>
				<?php
				// Archivio di una categoria/tag: la descrizione del termine è modificabile dal frontend (Starter Live).
				$starter_lead_live = ( ! empty( $args['live']['term'] ) && ! empty( $args['live']['lead'] ) )
					? starter_live_attrs( array( 'src' => 'term', 'term' => (int) $args['live']['term'], 'tax' => (string) $args['live']['tax'], 'key' => 'description', 't' => 'rich', 'multiline' => true, 'label' => __( 'Testo introduttivo', 'slug-theme' ), 'value' => (string) get_term_field( 'description', (int) $args['live']['term'], (string) $args['live']['tax'], 'raw' ) ) )
					: '';
				?>
				<div class="page-header__lead" data-reveal<?php echo $starter_lead_live; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo wp_kses_post( $args['lead_html'] ); ?></div>
			<?php elseif ( ! empty( $args['live']['lead'] ) ) : ?>
				<?php
				// Nessun testo introduttivo: è facoltativo e ai visitatori non appare niente. Chi può modificare (con Starter Live) trova qui uno spazio vuoto
				// che compare solo in modalità modifica, per scriverlo; finché resta vuoto non si vede.
				if ( ! empty( $args['live']['term'] ) ) {
					$starter_lead_new = starter_live_attrs( array( 'src' => 'term', 'term' => (int) $args['live']['term'], 'tax' => (string) $args['live']['tax'], 'key' => 'description', 't' => 'rich', 'multiline' => true, 'label' => __( 'Testo introduttivo', 'slug-theme' ), 'value' => '' ) );
				} elseif ( ! empty( $args['live']['post'] ) ) {
					$starter_lead_new = starter_live_attrs( array( 'post' => (int) $args['live']['post'], 'src' => 'post', 'key' => 'post_intro', 't' => 'rich', 'multiline' => true, 'label' => __( 'Testo introduttivo', 'slug-theme' ), 'value' => '' ) );
				} else {
					$starter_lead_new = '';
				}
				?>
				<?php if ( $starter_lead_new ) : ?>
					<div class="page-header__lead" data-live-empty data-live-placeholder="<?php esc_attr_e( 'Aggiungi un testo introduttivo (facoltativo)', 'slug-theme' ); ?>"<?php echo $starter_lead_new; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>></div>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/* Occhiello + titolo di un titolo di pagina (vedi starter_page_header). $title_html: ammesso <em>/<br>. */
function starter_page_header_titles( $eyebrow, $title, $eyebrow_h1 = true, $title_html = false, $live = array() ) {
	$title_out = $title_html ? starter_kses( $title ) : esc_html( $title );
	$eb_live   = '';
	$ti_live   = '';

	if ( ! empty( $live['post'] ) ) {
		$eb_live = starter_live_attrs( array( 'post' => (int) $live['post'], 'src' => 'meta', 'key' => 'starter_eyebrow', 'label' => __( 'Occhiello', 'slug-theme' ), 'value' => (string) $eyebrow ) );

		if ( ! empty( $live['title'] ) && ! $title_html ) {
			$ti_live = starter_live_attrs( array( 'post' => (int) $live['post'], 'src' => 'post', 'key' => 'post_title', 'label' => __( 'Titolo', 'slug-theme' ), 'value' => (string) get_post_field( 'post_title', (int) $live['post'] ) ) );
		}
	} elseif ( ! empty( $live['term'] ) ) {
		// Categoria / tag / categoria prodotto: occhiello = campo extra del termine, titolo = nome del termine.
		$eb_live = starter_live_attrs( array( 'term' => (int) $live['term'], 'tax' => (string) $live['tax'], 'src' => 'termmeta', 'key' => 'starter_eyebrow', 'label' => __( 'Occhiello', 'slug-theme' ), 'value' => (string) $eyebrow ) );

		if ( ! empty( $live['title'] ) && ! $title_html ) {
			$ti_live = starter_live_attrs( array( 'term' => (int) $live['term'], 'tax' => (string) $live['tax'], 'src' => 'term', 'key' => 'name', 'label' => __( 'Titolo', 'slug-theme' ), 'value' => (string) $title ) );
		}
	}

	// Tag di occhiello e titolo: quelli automatici (SEO) oppure quelli scelti nel blocco.
	if ( $eyebrow && $eyebrow_h1 ) {
		$eb_tag = starter_heading_tag( 'occhiello', 'h1' );
		$ti_tag = starter_heading_tag( 'titolo', 'h2' );

		echo '<' . $eb_tag . $eb_live . ' class="page-header__eyebrow eyebrow title-h6">' . starter_inline( $eyebrow ) . '</' . $eb_tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<' . $ti_tag . $ti_live . ' class="page-header__title text-balance">' . $title_out . '</' . $ti_tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}

	if ( $eyebrow ) {
		$eb_tag = starter_heading_tag( 'occhiello', 'span' );

		echo '<' . $eb_tag . $eb_live . ' class="page-header__eyebrow eyebrow title-h6">' . starter_inline( $eyebrow ) . '</' . $eb_tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	$ti_tag = starter_heading_tag( 'titolo', 'h1' );

	echo '<' . $ti_tag . $ti_live . ' class="page-header__title text-balance">' . $title_out . '</' . $ti_tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Vero se la pagina apre già con la sua intestazione o hero (un blocco che la stampa): allora page.php non aggiunge il titolo.
 * I moduli (inc/modules.php) aggiungono i loro blocchi con il filtro starter_page_header_blocks.
 */
function starter_page_has_own_header() {
	$blocks = apply_filters(
		'starter_page_header_blocks',
		array( 'intestazione-pagina', 'hero-slider', 'hero-slideshow', 'hero-split', 'hero-media' )
	);

	foreach ( $blocks as $block ) {
		if ( has_block( 'starter-theme/' . $block ) ) {
			return true;
		}
	}

	return starter_page_starts_with_bg_list();
}

/* Vero se la pagina comincia con "Elenco con sfondo": vale come hero (header trasparente) e l'H1, nascosto alla vista, lo stampa il blocco. */
function starter_page_starts_with_bg_list() {
	return is_singular() && str_starts_with( ltrim( (string) get_post_field( 'post_content', get_queried_object_id() ) ), '<!-- wp:starter-theme/elenco-sfondo' );
}

/* ============================================================ Slideshow (blocco "Hero con slideshow") */

/**
 * Valore "vero/falso" di un campo con valore di partenza: vuoto (mai salvato) = $default.
 *
 * @param mixed $value   Valore del campo.
 * @param bool  $default Valore quando il campo non è mai stato salvato.
 * @return bool
 */
function starter_bool_field( $value, $default = true ) {
	return null === $value || '' === $value ? $default : (bool) $value;
}

/**
 * Icona dei pulsanti dello slideshow: esagono a lati curvi con una freccia dentro.
 *
 * @param string $name   "prev", "next" o "link".
 * @param string $stroke Spessore della linea.
 * @return string SVG.
 */
function starter_slideshow_icon( $name, $stroke = '1.2' ) {
	$hex   = 'M11.39 6.575A7 7 0 0 1 0 13.15A7 7 0 0 1 -11.39 6.575A7 7 0 0 1 -11.39 -6.575A7 7 0 0 1 0 -13.15A7 7 0 0 1 11.39 -6.575A7 7 0 0 1 11.39 6.575Z';
	$paths = array(
		'prev' => 'M6 0H-6M-2.5 -3.5L-6 0L-2.5 3.5',
		'next' => 'M-6 0H6M2.5 -3.5L6 0L2.5 3.5',
		'link' => 'M-5 5L5 -5M-1 -5H5V1',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return '<svg viewBox="-18 -18 36 36" fill="none" stroke="currentColor" stroke-width="' . esc_attr( $stroke ) . '" aria-hidden="true" focusable="false"><path d="' . $hex . '"></path><path d="' . $paths[ $name ] . '"></path></svg>';
}

/**
 * Le foto di uno slideshow: una sopra l'altra come "slide", la prima attiva. La prima è caricata subito, le altre quando servono.
 * Il testo alternativo è quello della Libreria media.
 *
 * @param int[]  $ids   Id delle immagini.
 * @param string $size  Misura di WordPress.
 * @param string $sizes Attributo sizes.
 * @return string HTML.
 */
function starter_slideshow_slides( $ids, $size = 'large', $sizes = '100vw' ) {
	$out = '';

	foreach ( array_values( (array) $ids ) as $i => $id ) {
		$out .= '<span class="hero-slideshow__slide' . ( 0 === $i ? ' is-active' : '' ) . '" data-hss-slide>'
			. wp_get_attachment_image(
				(int) $id,
				$size,
				false,
				array(
					'sizes'         => $sizes,
					'loading'       => 0 === $i ? 'eager' : 'lazy',
					'fetchpriority' => 0 === $i ? 'high' : 'low',
				)
			)
			. '</span>';
	}

	return $out;
}

/**
 * Frecce e barrette di uno slideshow (vuoto con una sola foto). Il comportamento è in JS/scripts.js (initHeroSlideshow).
 *
 * @param int $count Numero di foto.
 * @return string HTML.
 */
function starter_slideshow_nav( $count ) {
	if ( $count < 2 ) {
		return '';
	}

	$html  = '<div class="hero-slideshow__nav" role="group" aria-label="' . esc_attr__( 'Scorri le immagini', 'slug-theme' ) . '">';
	$html .= '<button type="button" class="hero-slideshow__arrow" data-hss-prev aria-label="' . esc_attr__( 'Immagine precedente', 'slug-theme' ) . '">' . starter_slideshow_icon( 'prev' ) . '</button>';

	for ( $i = 0; $i < $count; $i++ ) {
		/* translators: %d: numero dell'immagine. */
		$html .= '<button type="button" class="hero-slideshow__bar' . ( 0 === $i ? ' is-active' : '' ) . '" data-hss-go="' . (int) $i . '" aria-label="' . esc_attr( sprintf( __( 'Immagine %d', 'slug-theme' ), $i + 1 ) ) . '"' . ( 0 === $i ? ' aria-current="true"' : '' ) . '><span></span></button>';
	}

	$html .= '<button type="button" class="hero-slideshow__arrow" data-hss-next aria-label="' . esc_attr__( 'Immagine successiva', 'slug-theme' ) . '">' . starter_slideshow_icon( 'next' ) . '</button>';
	$html .= '</div>';

	return $html;
}
