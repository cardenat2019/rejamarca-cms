<?php
/**
 * Title: Ventajas del distribuidor
 * Slug: titanparts/value-props
 * Categories: titanparts, featured
 * Keywords: garantia, despacho, compatibilidad, soporte, ventajas
 * Viewport Width: 1400
 *
 * @package TitanParts
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

$tp_props = [
	[
		'title' => __('Despacho en 24 h', 'titanparts'),
		'text'  => __('Stock real en almacen, no bajo pedido', 'titanparts'),
	],
	[
		'title' => __('Compatibilidad verificada', 'titanparts'),
		'text'  => __('Buscamos por numero de parte OEM', 'titanparts'),
	],
	[
		'title' => __('12 meses de garantia', 'titanparts'),
		'text'  => __('En todas las referencias del catalogo', 'titanparts'),
	],
	[
		'title' => __('Soporte tecnico', 'titanparts'),
		'text'  => __('Ingenieros que conocen tu equipo', 'titanparts'),
	],
];
?>
<!-- wp:group {"align":"full","backgroundColor":"base-alt","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|l","bottom":"var:preset|spacing|l"}},"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}}}} -->
<div class="wp-block-group alignfull has-base-alt-background-color has-background" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|l"}}}} -->
	<div class="wp-block-columns alignwide">
	<?php foreach ($tp_props as $tp_prop) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"align":"center","fontSize":"x-small","style":{"typography":{"letterSpacing":"0.08em","textTransform":"uppercase","fontWeight":"700"}}} -->
			<p class="has-text-align-center has-x-small-font-size" style="font-weight:700;letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html($tp_prop['title']); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
			<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php echo esc_html($tp_prop['text']); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
