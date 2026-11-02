<?php
/**
 * Footer — Stile 4 (4 colonne), ripreso da Symbolikamente.
 *
 * Riga in alto (zone brand-a e brand-b: di solito logo e frase), poi 4 colonne (col-1…col-4: di solito contatti e social,
 * menu "Link", menu "Riferimenti", form) e riga finale con copyright e link legali.
 *
 * Il contenuto di ogni zona si sceglie da Personalizza → Opzioni → Footer → "Contenuto del footer" (inc/footer-builder.php).
 * Colori e font: quelli del footer (Opzioni → Colori).
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$starter_footer_brand   = starter_footer_slots_html( 'style-4', array( 'brand-a', 'brand-b' ) );
$starter_footer_columns = starter_footer_slots_html( 'style-4', array( 'col-1', 'col-2', 'col-3', 'col-4' ) );
$starter_footer_bottom  = starter_footer_slots_html( 'style-4', array( 'bottom-l', 'bottom-r' ) );
?>

<footer class="site-footer site-footer--4" id="site-footer">
	<div class="site-footer__inner">

		<?php if ( $starter_footer_brand ) : ?>
			<div class="footer-row footer-row--brand"><?php echo $starter_footer_brand; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- costruito e scappato in starter_footer_slots_html(). ?></div>
		<?php endif; ?>

		<?php if ( $starter_footer_columns ) : ?>
			<div class="footer-row footer-row--columns"><?php echo $starter_footer_columns; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

		<?php if ( $starter_footer_bottom ) : ?>
			<div class="footer-row footer-row--bottom"><?php echo $starter_footer_bottom; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

	</div>
</footer>
