<?php
/**
 * Commenti: elenco e modulo. Serve perché da WordPress 3.0 un tema senza comments.php è "deprecato"
 * (con WP_DEBUG compare un avviso); le pagine e gli articoli lo caricano solo se i commenti sono attivi.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			printf(
				/* translators: %s: numero di commenti */
				esc_html( _n( '%s commento', '%s commenti', get_comments_number(), 'slug-theme' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 48 ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="no-comments"><?php esc_html_e( 'I commenti sono chiusi.', 'slug-theme' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
