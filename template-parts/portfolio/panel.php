<?php
/**
 * Slide dello "Slider con pannello" (visualizzazione "Slider" del blocco "Elenco progetti", versione "Slider con pannello"): sfondo a tutta area con il video del
 * progetto (campo "Video"; se manca, la copertina), al centro un pannello chiaro con la copertina in piccolo, riassunto e nome del cliente in basso a sinistra e le
 * categorie in basso a destra. Tag, misure e colori dei testi e stile delle categorie vengono dalle schede Titolo e Categorie del blocco.
 * $args: cats, cats_opts, titles, come card.php.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$starter_style  = isset( $args['cats'] ) && is_string( $args['cats'] ) ? $args['cats'] : 'testo';
$starter_cats   = starter_portfolio_cats_html( starter_portfolio_cats(), $starter_style, isset( $args['cats_opts'] ) ? (array) $args['cats_opts'] : array() );
$starter_titles = starter_portfolio_titles_html( isset( $args['titles'] ) ? (array) $args['titles'] : array(), 0, 'sotto' );
$starter_video  = starter_portfolio_hover_video();
$starter_poster = has_post_thumbnail() ? (string) get_the_post_thumbnail_url( null, 'large' ) : '';
?>
<article <?php post_class( 'project-card project-panel' ); ?> id="post-<?php the_ID(); ?>">
	<a class="project-card__link project-panel__link" href="<?php the_permalink(); ?>" data-name="<?php echo esc_attr( starter_portfolio_client_name() ); ?>">
		<span class="project-panel__bg" aria-hidden="true">
			<?php if ( $starter_video ) : ?>
				<video class="project-pslide__video" muted loop playsinline disablepictureinpicture preload="metadata" tabindex="-1"<?php echo $starter_poster ? ' poster="' . esc_url( $starter_poster ) . '"' : ''; ?>>
					<?php echo starter_video_sources( $starter_video ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- starter_video_sources() scappa gli URL. ?>
				</video>
			<?php elseif ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'starter-hero', array( 'sizes' => '100vw', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
			<?php endif; ?>
		</span>
		<span class="project-panel__shade" aria-hidden="true"></span>
		<span class="project-panel__box">
			<?php if ( has_post_thumbnail() ) : ?>
				<span class="project-panel__thumb"><?php the_post_thumbnail( 'medium_large', array( 'sizes' => '260px', 'loading' => 'lazy' ) ); ?></span>
			<?php endif; ?>
			<span class="project-panel__text"><?php echo $starter_titles; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML scappato da starter_portfolio_titles_html(). ?></span>
			<?php if ( $starter_cats ) : ?>
				<span class="project-panel__cats"><?php echo $starter_cats; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML scappato da starter_portfolio_cats_html(). ?></span>
			<?php endif; ?>
		</span>
	</a>
</article>
