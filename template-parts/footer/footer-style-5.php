<?php
/**
 * Footer — Stile 5 (titolo grande).
 *
 * Zona head (di solito riga piccola e nome del sito gigante), zona headline (frase grande), due zone sotto (cols-l e cols-r:
 * di solito contatti con social e sedi) e riga finale. Colori di sfondo e testo: quelli del footer (Opzioni → Colori).
 *
 * Il contenuto di ogni zona si sceglie da Personalizza → Opzioni → Footer → "Contenuto del footer" (inc/footer-builder.php).
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$starter_footer_columns = starter_footer_slots_html( 'style-5', array( 'cols-l', 'cols-r' ) );
$starter_footer_bottom  = starter_footer_slots_html( 'style-5', array( 'bottom-l', 'bottom-r' ) );
?>

<footer class="site-footer site-footer--mega" id="site-footer">
	<div class="site-footer__inner">

		<?php echo starter_footer_slots_html( 'style-5', array( 'head' => 'footer-mega__head', 'headline' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- costruito e scappato in starter_footer_slots_html(). ?>

		<?php if ( $starter_footer_columns ) : ?>
			<div class="footer-mega__cols"><?php echo $starter_footer_columns; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

		<?php if ( $starter_footer_bottom ) : ?>
			<div class="footer-row footer-row--bottom"><?php echo $starter_footer_bottom; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

	</div>
</footer>
