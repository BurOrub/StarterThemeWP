<?php
/**
 * Slide di un progetto nella visualizzazione "Slider" del blocco "Elenco progetti": copertina (o video) a tutta area,
 * categorie in alto a sinistra, riassunto e nome del cliente al centro (tag e colori come nella scheda Titolo del blocco).
 * $args: stessi di card.php (cats, cats_opts, titles, video).
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$starter_style  = isset( $args['cats'] ) && is_string( $args['cats'] ) ? $args['cats'] : 'testo';
$starter_cats   = starter_portfolio_cats_html( starter_portfolio_cats(), $starter_style, isset( $args['cats_opts'] ) ? (array) $args['cats_opts'] : array() );
$starter_video  = ! isset( $args['video'] ) || $args['video'] ? starter_portfolio_hover_video() : '';
$starter_titles = starter_portfolio_titles_html( isset( $args['titles'] ) ? (array) $args['titles'] : array(), 0, 'sotto' );
?>
<article <?php post_class( 'project-card project-slide__card' ); ?> id="post-<?php the_ID(); ?>">
	<a class="project-card__link project-slide__link" href="<?php the_permalink(); ?>" data-name="<?php echo esc_attr( starter_portfolio_client_name() ); ?>">
		<span class="project-slide__media project-card__media">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'starter-hero', array( 'sizes' => '100vw', 'loading' => 'lazy', 'decoding' => 'async' ) ); // 2000px al massimo: l'originale può pesare molto di più. ?>
			<?php endif; ?>
			<?php if ( $starter_video ) : ?>
				<video class="project-slide__video" muted loop playsinline disablepictureinpicture preload="none" aria-hidden="true" tabindex="-1">
					<?php echo starter_video_sources( $starter_video ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- starter_video_sources() scappa gli URL. ?>
				</video>
			<?php endif; ?>
		</span>
		<?php if ( $starter_cats ) : ?>
			<span class="project-slide__cats"><?php echo $starter_cats; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML scappato da starter_portfolio_cats_html(). ?></span>
		<?php endif; ?>
		<?php echo $starter_titles; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML scappato da starter_portfolio_titles_html(). ?>
	</a>
</article>
