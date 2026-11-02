<?php
/**
 * Footer — Stile 3 (compatto).
 *
 * Una sola riga con tre zone (brand, nav, social: di solito logo, menu su una riga e social) più la riga finale con
 * copyright e link legali. Pensato per siti che non hanno bisogno di colonne; si può comunque mettere un qualunque
 * componente in ognuna delle zone.
 *
 * Il contenuto di ogni zona si sceglie da Personalizza → Opzioni → Footer → "Contenuto del footer" (inc/footer-builder.php).
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$starter_footer_row    = starter_footer_slots_html( 'style-3', array( 'brand', 'nav', 'social' ) );
$starter_footer_bottom = starter_footer_slots_html( 'style-3', array( 'bottom-l', 'bottom-r' ) );
?>

<footer class="site-footer site-footer--minimal" id="site-footer">
	<div class="site-footer__inner">

		<?php if ( $starter_footer_row ) : ?>
			<div class="footer-row footer-row--minimal"><?php echo $starter_footer_row; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- costruito e scappato in starter_footer_slots_html(). ?></div>
		<?php endif; ?>

		<?php if ( $starter_footer_bottom ) : ?>
			<div class="footer-row footer-row--bottom"><?php echo $starter_footer_bottom; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

	</div>
</footer>
