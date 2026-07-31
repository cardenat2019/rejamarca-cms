<?php
/**
 * Title: Buscador de compatibilidad
 * Slug: titanparts/compat-finder
 * Categories: titanparts, featured
 * Keywords: buscador, compatibilidad, marca, modelo, repuesto
 * Viewport Width: 1400
 *
 * @package TitanParts
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

// Requiere el plugin TitanParts — Compatibilidad.
if (! function_exists('TitanParts\\Compat\\render_search_form')) {
	return;
}

// Nota: los shortcodes NO se ejecutan dentro de plantillas FSE, por eso
// llamamos a la funcion directamente y volcamos el HTML en un bloque core/html.
$tp_finder_html = \TitanParts\Compat\render_search_form();

if ('' === $tp_finder_html) {
	return;
}
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:group {"align":"wide"} -->
	<div class="wp-block-group alignwide">
		<!-- wp:html -->
		<?php echo $tp_finder_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML ya escapado en render_search_form(). ?>
		<!-- /wp:html -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
