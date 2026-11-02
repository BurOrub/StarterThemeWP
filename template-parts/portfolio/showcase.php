<?php
/**
 * Card "con video al centro" (visualizzazione "Anteprima con video" del blocco "Elenco progetti"): la copertina del progetto (immagine in evidenza) come sfondo verticale,
 * il video del sito (lo stesso del campo "Video" del progetto) al centro, fermo sul primo fotogramma e in riproduzione al passaggio del mouse; in alto a sinistra il nome
 * del cliente (maiuscolo, misura H5) con le categorie a destra, in basso a sinistra il riassunto.
 * $args: cats, cats_opts, titles (tag, colori), come card.php.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$starter_style  = isset( $args['cats'] ) && is_string( $args['cats'] ) ? $args['cats'] : 'testo';
$starter_cats   = starter_portfolio_cats_html( starter_portfolio_cats(), $starter_style, isset( $args['cats_opts'] ) ? (array) $args['cats_opts'] : array() );
$starter_opts   = isset( $args['titles'] ) ? (array) $args['titles'] : array();
$starter_tags   = array_keys( starter_portfolio_tag_choices() );
$starter_ttag   = in_array( $starter_opts['cli_tag'] ?? '', $starter_tags, true ) ? $starter_opts['cli_tag'] : 'span';
$starter_stag   = in_array( $starter_opts['sum_tag'] ?? '', $starter_tags, true ) ? $starter_opts['sum_tag'] : 'h3';
$starter_csize  = starter_portfolio_size_class( $starter_opts['cli_size'] ?? 'title-5' ); // Misura del nome: una delle classi del tema scelta nel blocco (predefinita H5).
$starter_ssize  = starter_portfolio_size_class( $starter_opts['sum_size'] ?? 'small' ); // Misura del riassunto: una delle classi del tema (title-h1…h5, s, m, l, xl, xxl) scelta nel blocco.
$starter_video  = starter_portfolio_hover_video();
$starter_summ   = has_excerpt() ? wp_strip_all_tags( get_the_excerpt() ) : '';
$starter_style_t = '';
$starter_style_s = '';

if ( ! empty( $starter_opts['cli_col'] ) && starter_resolve_named_color( $starter_opts['cli_col'] ) ) {
	$starter_style_t = ' style="--text-c:' . esc_attr( starter_resolve_named_color( $starter_opts['cli_col'] ) ) . '"';
}

if ( ! empty( $starter_opts['sum_col'] ) && starter_resolve_named_color( $starter_opts['sum_col'] ) ) {
	$starter_style_s = ' style="--text-c:' . esc_attr( starter_resolve_named_color( $starter_opts['sum_col'] ) ) . '"';
}

// Il primo fotogramma si vede già a video fermo: #t=0.001 nell'indirizzo (poster naturale, senza file in più).
$starter_sources = $starter_video ? preg_replace( '/(<source src="[^"#]+)"/', '$1#t=0.001"', starter_video_sources( $starter_video ) ) : '';
?>
<article <?php post_class( 'project-card project-showcase' ); ?> id="post-<?php the_ID(); ?>">
	<a class="project-card__link project-showcase__link" href="<?php the_permalink(); ?>" data-name="<?php echo esc_attr( starter_portfolio_client_name() ); ?>">
		<span class="project-showcase__media project-card__media">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'large', array( 'sizes' => '(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 33vw' ) ); ?>
			<?php else : ?>
				<span class="project-card__placeholder"></span>
			<?php endif; ?>
			<?php if ( $starter_sources ) : ?>
				<span class="project-showcase__screen" aria-hidden="true">
					<video class="project-showcase__video" muted loop playsinline disablepictureinpicture preload="metadata" tabindex="-1">
						<?php echo $starter_sources; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- starter_video_sources() scappa gli URL. ?>
					</video>
				</span>
			<?php endif; ?>
			<span class="project-showcase__top">
				<<?php echo esc_html( $starter_ttag ); ?> class="project-showcase__title <?php echo esc_attr( $starter_csize ); ?>"<?php echo $starter_style_t; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php the_title(); ?></<?php echo esc_html( $starter_ttag ); ?>>
				<?php if ( $starter_cats ) : ?>
					<span class="project-showcase__cats"><?php echo $starter_cats; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML scappato da starter_portfolio_cats_html(). ?></span>
				<?php endif; ?>
			</span>
			<?php if ( $starter_summ ) : ?>
				<<?php echo esc_html( $starter_stag ); ?> class="project-showcase__summary <?php echo esc_attr( $starter_ssize ); ?>"<?php echo $starter_style_s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $starter_summ ); ?></<?php echo esc_html( $starter_stag ); ?>>
			<?php endif; ?>
		</span>
	</a>
</article>
