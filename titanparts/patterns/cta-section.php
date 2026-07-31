<?php
/**
 * Title: Cotizacion / llamada a la accion
 * Slug: titanparts/cta-section
 * Categories: titanparts, call-to-action
 * Keywords: cotizacion, contacto, presupuesto, cta
 * Viewport Width: 1400
 *
 * @package TitanParts
 */

declare(strict_types=1);

defined('ABSPATH') || exit;
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","textColor":"base","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}}} -->
<div class="wp-block-group alignfull has-base-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">
	<!-- wp:heading {"textAlign":"center","level":2,"textColor":"base"} -->
	<h2 class="wp-block-heading has-text-align-center has-base-color has-text-color"><?php esc_html_e('No encuentras tu referencia?', 'titanparts'); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"sand","style":{"spacing":{"margin":{"top":"var:preset|spacing|s"}}}} -->
	<p class="has-text-align-center has-sand-color has-text-color" style="margin-top:var(--wp--preset--spacing--s)"><?php esc_html_e('Enviamos el numero de parte, marca y modelo de tu equipo y te cotizamos en menos de 4 horas habiles.', 'titanparts'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|s"}}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contacto/"><?php esc_html_e('Solicitar cotizacion', 'titanparts'); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline","textColor":"base"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-base-color has-text-color wp-element-button" href="tel:+10000000000"><?php esc_html_e('Llamar a ventas', 'titanparts'); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"x-small","style":{"spacing":{"margin":{"top":"var:preset|spacing|m"}}}} -->
	<p class="has-text-align-center has-muted-color has-text-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--m)"><?php esc_html_e('Atencion a distribuidores y flotas. Lunes a viernes, 8:00 a 18:00.', 'titanparts'); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
