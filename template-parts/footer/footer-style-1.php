<?php
/**
 * Footer — Stile 1.
 *
 * Struttura e stile ispirati al footer di GoCanopy (via footer.design): griglia a 3 colonne (zone a, b, c) con sotto
 * social e spazio libero (zone d, e), logo enorme (zona wordmark) e riga finale con copyright e link legali.
 *
 * Il contenuto di ogni zona si sceglie da Personalizza → Opzioni → Footer → "Contenuto del footer" (inc/footer-builder.php);
 * finché non si tocca nulla restano i testi dei vecchi campi di Opzioni → Footer.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$starter_footer_grid   = starter_footer_slots_html( 'style-1', array( 'a', 'b', 'c', 'd', 'e' ) );
$starter_footer_bottom = starter_footer_slots_html( 'style-1', array( 'bottom-l', 'bottom-r' ) );
?>

<footer class="site-footer" id="site-footer">
	<div class="site-footer__inner">

		<?php if ( $starter_footer_grid ) : ?>
			<div class="footer-grid"><?php echo $starter_footer_grid; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- costruito e scappato in starter_footer_slots_html(). ?></div>
		<?php endif; ?>

		<?php echo starter_footer_slots_html( 'style-1', array( 'wordmark' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<?php if ( $starter_footer_bottom ) : ?>
			<div class="footer-row footer-row--bottom"><?php echo $starter_footer_bottom; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

	</div>
</footer>
