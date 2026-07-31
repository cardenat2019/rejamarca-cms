<?php
/**
 * Title: Hero de portada
 * Slug: vesti/hero-section
 * Categories: vesti, featured, banner
 * Keywords: hero, portada, cabecera, coleccion
 * Viewport Width: 1400
 *
 * @package Vesti
 */

declare(strict_types=1);

defined('ABSPATH') || exit;
?>
<!-- wp:group {"align":"full","backgroundColor":"base-alt","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}}} -->
<div class="wp-block-group alignfull has-base-alt-background-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">
	<!-- wp:paragraph {"align":"center","textColor":"accent","fontSize":"x-small","style":{"typography":{"letterSpacing":"0.18em","textTransform":"uppercase","fontWeight":"600"}}} -->
	<p class="has-text-align-center has-accent-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:0.18em;text-transform:uppercase"><?php esc_html_e('Nueva temporada', 'vesti'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"huge","style":{"spacing":{"margin":{"top":"var:preset|spacing|s"}}}} -->
	<h1 class="wp-block-heading has-text-align-center has-huge-font-size" style="margin-top:var(--wp--preset--spacing--s)"><?php esc_html_e('Ropa que perdura', 'vesti'); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted","style":{"spacing":{"margin":{"top":"var:preset|spacing|s"}}}} -->
	<p class="has-text-align-center has-muted-color has-text-color" style="margin-top:var(--wp--preset--spacing--s)"><?php esc_html_e('Prendas atemporales en tejidos naturales, pensadas para acompanarte temporada tras temporada.', 'vesti'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|s"}}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/tienda/"><?php esc_html_e('Ver la coleccion', 'vesti'); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/categoria-producto/mujer/"><?php esc_html_e('Novedades', 'vesti'); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
