<?php
/**
 * Title: Colecciones (Mujer / Hombre / Accesorios)
 * Slug: vesti/collections-grid
 * Categories: vesti, featured
 * Keywords: colecciones, categorias, tienda, mujer, hombre, accesorios
 * Viewport Width: 1400
 *
 * @package Vesti
 */

declare(strict_types=1);

defined('ABSPATH') || exit;
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e('Colecciones', 'vesti'); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|l"},"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|m"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--l)">
		<!-- wp:column {"backgroundColor":"sand","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","right":"var:preset|spacing|m","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|m"}}}} -->
		<div class="wp-block-column has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:heading {"textAlign":"center","level":3} -->
			<h3 class="wp-block-heading has-text-align-center"><?php esc_html_e('Mujer', 'vesti'); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
			<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php esc_html_e('Vestidos, blusas y abrigos', 'vesti'); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|m"}}}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/categoria-producto/mujer/"><?php esc_html_e('Explorar', 'vesti'); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"backgroundColor":"base-alt","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","right":"var:preset|spacing|m","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|m"}}}} -->
		<div class="wp-block-column has-base-alt-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:heading {"textAlign":"center","level":3} -->
			<h3 class="wp-block-heading has-text-align-center"><?php esc_html_e('Hombre', 'vesti'); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
			<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php esc_html_e('Camisas, chaquetas y punto', 'vesti'); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|m"}}}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/categoria-producto/hombre/"><?php esc_html_e('Explorar', 'vesti'); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"backgroundColor":"sand","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","right":"var:preset|spacing|m","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|m"}}}} -->
		<div class="wp-block-column has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:heading {"textAlign":"center","level":3} -->
			<h3 class="wp-block-heading has-text-align-center"><?php esc_html_e('Accesorios', 'vesti'); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
			<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php esc_html_e('Bolsos, cinturones y panuelos', 'vesti'); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|m"}}}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/categoria-producto/accesorios/"><?php esc_html_e('Explorar', 'vesti'); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
