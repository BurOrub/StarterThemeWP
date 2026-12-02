<?php
/**
 * Footer — Stile 6 (lineare).
 *
 * In alto, su una riga: il logo a sinistra e il menu a destra. Poi una linea. Sotto, su un'altra riga: i social a sinistra e a destra
 * copyright e link legali. Pensato per siti essenziali con il footer a tinta unita (colori in Opzioni → Colori → Menu, footer e social).
 *
 * Il contenuto di ogni zona si sceglie da Personalizza → Opzioni → Footer → "Contenuto del footer" (inc/footer-builder.php).
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$starter_footer_top    = starter_footer_slots_html( 'style-6', array( 'brand', 'nav' ) );
$starter_footer_bottom = starter_footer_slots_html( 'style-6', array( 'social', 'bottom' ) );
?>

<footer class="site-footer site-footer--lineare" id="site-footer">
	<div class="site-footer__inner">

		<?php if ( $starter_footer_top ) : ?>
			<div class="footer-line__top"><?php echo $starter_footer_top; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- costruito e scappato in starter_footer_slots_html(). ?></div>
		<?php endif; ?>

		<?php if ( $starter_footer_top && $starter_footer_bottom ) : ?>
			<div class="footer-line__rule" aria-hidden="true"></div>
		<?php endif; ?>

		<?php if ( $starter_footer_bottom ) : ?>
			<div class="footer-line__bottom"><?php echo $starter_footer_bottom; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

	</div>
</footer>
