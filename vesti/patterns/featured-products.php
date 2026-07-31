<?php
/**
 * Title: Productos destacados
 * Slug: vesti/featured-products
 * Categories: vesti, featured, woocommerce
 * Keywords: productos, tienda, novedades, destacados, woocommerce
 * Viewport Width: 1400
 *
 * @package Vesti
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

// Este patron requiere WooCommerce. Si no esta activo, no se muestra nada.
if (! class_exists('WooCommerce')) {
    return;
}
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e('Novedades', 'vesti'); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|l"}}}} -->
	<p class="has-text-align-center has-muted-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--l)"><?php esc_html_e('Ultimas piezas incorporadas a la coleccion.', 'vesti'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"align":"wide"} -->
	<div class="wp-block-group alignwide">
		<!-- wp:woocommerce/product-new {"columns":4,"rows":1,"alignButtons":false,"contentVisibility":{"image":true,"title":true,"price":true,"rating":false,"button":true}} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|l"}}}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/tienda/"><?php esc_html_e('Ver todo', 'vesti'); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
