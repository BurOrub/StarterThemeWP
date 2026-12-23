<?php
/**
 * Header — Minimale (slug "transparent").
 *
 * Sopra la hero è trasparente, con logo e menu chiari. Scorrendo prende lo sfondo del sito, si rimpicciolisce e logo e menu passano al colore
 * del testo (due loghi sovrapposti che si scambiano in dissolvenza). Nelle pagine senza hero parte già con lo sfondo. Sotto gli 820px:
 * hamburger e menu a tutto schermo nel colore principale.
 *
 * Markup proprio (classi "htr"), ma con gli id che il JS del tema già conosce: site-header (riceve is-scrolled scorrendo), site-header-nav-wrap
 * (il menu a tutto schermo) e hamburger-toggle (apre e chiude, con Esc e clic fuori). Usa il menu "Header", la ricerca e la CTA (si spengono
 * dalle opzioni dell'header); il selettore lingua è sempre il pulsante con icona; social e icone dello shop non si applicano. Logo allo scroll "icona": l'icona prende il posto del logo.
 *
 * Loghi (Identità del sito): "Logo" = quello scuro, per lo sfondo chiaro; "Logo per l'header trasparente" = quello chiaro, per la hero.
 * Con un solo logo (quello normale) sulla hero il tema lo rende bianco da solo.
 *
 * @package Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$starter_htr_name  = get_bloginfo( 'name' );
$starter_htr_light = (string) get_theme_mod( 'starter_dark_logo', '' );
$starter_htr_dark  = (int) get_theme_mod( 'custom_logo' );
$starter_htr_icon  = 'icon' === starter_header_scroll_logo() ? (string) get_theme_mod( 'starter_header_logo_icon', '' ) : '';
$starter_htr_cta   = starter_wpml_translate_string( 'cta_text', (string) get_theme_mod( 'starter_cta_text', __( 'Contattami', 'slug-theme' ) ) );
?>
<header class="htr<?php echo ( $starter_htr_light && $starter_htr_dark ) ? '' : ' htr--single-logo'; ?>" id="site-header">
	<div class="htr__bar">

		<a class="htr__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( $starter_htr_name ); ?>">
			<?php if ( $starter_htr_light ) : ?>
				<?php echo starter_htr_logo_img( $starter_htr_light, 'htr__img htr__img--light', $starter_htr_name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- scappato nella funzione. ?>
			<?php endif; ?>
			<?php if ( $starter_htr_dark ) : ?>
				<?php echo wp_get_attachment_image( $starter_htr_dark, 'full', false, array( 'class' => 'htr__img htr__img--dark', 'alt' => $starter_htr_light ? '' : $starter_htr_name, 'decoding' => 'async' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<?php if ( ! $starter_htr_light && ! $starter_htr_dark ) : ?>
				<span class="htr__name"><?php echo esc_html( $starter_htr_name ); ?></span>
			<?php endif; ?>
			<?php if ( $starter_htr_icon ) : ?>
				<?php echo starter_option_logo_html( $starter_htr_icon, array( 'class' => 'htr__img htr__img--icon', 'alt' => '', 'sizes' => '48px', 'decoding' => 'async' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</a>

		<?php // Sopra gli 820px il menu sta nella riga. Sotto, questo contenitore diventa il menu a tutto schermo. ?>
		<div class="htr__nav-wrap" id="site-header-nav-wrap" data-lenis-prevent>
			<nav class="htr__nav" aria-label="<?php esc_attr_e( 'Menu principale', 'slug-theme' ); ?>">
				<?php
				add_filter( 'nav_menu_item_id', '__return_empty_string' ); // Gli id dei <li> sarebbero doppi se lo stesso menu sta anche nel footer.
				wp_nav_menu(
					array(
						'theme_location' => 'header',
						'container'      => false,
						'menu_class'     => 'htr__menu',
						'menu_id'        => '',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				remove_filter( 'nav_menu_item_id', '__return_empty_string' );
				?>
			</nav>

			<?php if ( $starter_htr_cta ) : ?>
				<a
					href="<?php echo esc_url( apply_filters( 'wpml_permalink', get_theme_mod( 'starter_cta_url', '#' ) ) ); ?>"
					class="button button--cta htr__cta"
					<?php echo get_theme_mod( 'starter_cta_new_tab', false ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>
				>
					<span class="button__text-wrap">
						<span class="button__text"><?php echo esc_html( $starter_htr_cta ); ?></span>
						<span class="button__text button__text--clone" aria-hidden="true"><?php echo esc_html( $starter_htr_cta ); ?></span>
					</span>
				</a>
			<?php endif; ?>
		</div>

		<?php $starter_htr_lang = starter_header_lang_html( true ); // Selettore lingua: sempre il pulsante con icona. ?>
		<?php if ( starter_header_search_enabled() || $starter_htr_lang ) : ?>
			<?php // Stesse classi delle altre versioni: lente e lingua prendono lo stile delle icone scelto in Opzioni → Header. ?>
			<div class="site-header__tools htr__tools">
				<?php if ( starter_header_search_enabled() ) : ?>
					<div class="site-header__icons">
						<?php
						echo starter_header_icon_btn( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							array(
								'icon'  => 'search',
								'label' => __( 'Cerca nel sito', 'slug-theme' ),
								'attrs' => 'data-search-open aria-controls="search-panel" aria-expanded="false"',
							)
						);
						?>
					</div>
				<?php endif; ?>
				<?php echo $starter_htr_lang; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>

		<button type="button" class="htr__burger" id="hamburger-toggle" aria-expanded="false" aria-controls="site-header-nav-wrap" aria-label="<?php esc_attr_e( 'Apri il menu', 'slug-theme' ); ?>">
			<span class="htr__burger-lines" aria-hidden="true"><i></i><i></i><i></i></span>
		</button>

	</div>
</header>
