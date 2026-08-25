<?php
/**
 * Title: Hero de portada
 * Slug: rejamarca/hero-section
 * Categories: rejamarca, featured, banner
 * Keywords: hero, portada, repuestos, maquinaria, montacargas
 * Viewport Width: 1400
 *
 * @package Rejamarca
 */

declare(strict_types=1);

defined('ABSPATH') || exit;
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","textColor":"base","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}}} -->
<div class="wp-block-group alignfull has-base-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">
	<!-- wp:paragraph {"align":"center","textColor":"accent","fontSize":"x-small","style":{"typography":{"letterSpacing":"0.16em","textTransform":"uppercase","fontWeight":"600"}}} -->
	<p class="has-text-align-center has-accent-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:0.16em;text-transform:uppercase"><?php esc_html_e('Maquinaria pesada y montacargas', 'rejamarca'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":1,"textColor":"base","fontSize":"huge","style":{"spacing":{"margin":{"top":"var:preset|spacing|s"}}}} -->
	<h1 class="wp-block-heading has-text-align-center has-base-color has-text-color has-huge-font-size" style="margin-top:var(--wp--preset--spacing--s)"><?php esc_html_e('Tu maquina no puede parar', 'rejamarca'); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"sand","style":{"spacing":{"margin":{"top":"var:preset|spacing|s"}}}} -->
	<p class="has-text-align-center has-sand-color has-text-color" style="margin-top:var(--wp--preset--spacing--s)"><?php esc_html_e('Mas de 12.000 referencias originales y alternativas. Compatibilidad verificada por numero de parte y despacho en 24 horas.', 'rejamarca'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|s"}}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/tienda/"><?php esc_html_e('Ver catalogo', 'rejamarca'); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline","textColor":"base"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-base-color has-text-color wp-element-button" href="/contacto/"><?php esc_html_e('Solicitar cotizacion', 'rejamarca'); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"x-small","style":{"spacing":{"margin":{"top":"var:preset|spacing|l"}},"typography":{"letterSpacing":"0.1em"}},"className":"tp-brands"} -->
	<p class="tp-brands has-text-align-center has-muted-color has-text-color has-x-small-font-size" style="letter-spacing:0.1em;margin-top:var(--wp--preset--spacing--l)"><?php esc_html_e('CAT · KOMATSU · HYSTER · TOYOTA · YALE · JCB · CROWN', 'rejamarca'); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
