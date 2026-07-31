<?php
/**
 * Title: Newsletter / llamada a la accion
 * Slug: vesti/cta-section
 * Categories: vesti, call-to-action
 * Keywords: newsletter, cta, suscripcion, correo
 * Viewport Width: 1400
 *
 * @package Vesti
 */

declare(strict_types=1);

defined('ABSPATH') || exit;
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","textColor":"base","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}}} -->
<div class="wp-block-group alignfull has-base-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">
	<!-- wp:heading {"textAlign":"center","level":2,"textColor":"base"} -->
	<h2 class="wp-block-heading has-text-align-center has-base-color has-text-color"><?php esc_html_e('Unete a Vesti', 'vesti'); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"sand","style":{"spacing":{"margin":{"top":"var:preset|spacing|s"}}}} -->
	<p class="has-text-align-center has-sand-color has-text-color" style="margin-top:var(--wp--preset--spacing--s)"><?php esc_html_e('Recibe antes que nadie las nuevas piezas y un 10% en tu primera compra.', 'vesti'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|l"}}}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"base","textColor":"primary"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-primary-color has-base-background-color has-text-color has-background wp-element-button" href="/contacto/"><?php esc_html_e('Suscribirme', 'vesti'); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:paragraph {"align":"center","textColor":"sand","fontSize":"x-small","style":{"spacing":{"margin":{"top":"var:preset|spacing|m"}}}} -->
	<p class="has-text-align-center has-sand-color has-text-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--m)"><?php esc_html_e('Sin spam. Puedes darte de baja cuando quieras.', 'vesti'); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
