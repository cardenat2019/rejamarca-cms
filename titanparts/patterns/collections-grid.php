<?php
/**
 * Title: Categorias de repuestos
 * Slug: titanparts/collections-grid
 * Categories: titanparts, featured
 * Keywords: categorias, repuestos, hidraulica, filtros, motor, montacargas
 * Viewport Width: 1400
 *
 * @package TitanParts
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

$tp_cats = [
	['name' => __('Montacargas', 'titanparts'),      'desc' => __('Horquillas, mastiles, ruedas y baterias', 'titanparts'), 'slug' => 'montacargas'],
	['name' => __('Hidraulica', 'titanparts'),       'desc' => __('Bombas, cilindros, mangueras y sellos', 'titanparts'),   'slug' => 'hidraulica'],
	['name' => __('Motor y transmision', 'titanparts'), 'desc' => __('Kits, embragues, turbos y correas', 'titanparts'),    'slug' => 'motor-y-transmision'],
	['name' => __('Filtros y lubricantes', 'titanparts'), 'desc' => __('Aire, aceite, combustible e hidraulico', 'titanparts'), 'slug' => 'filtros-y-lubricantes'],
	['name' => __('Tren de rodaje', 'titanparts'),   'desc' => __('Cadenas, rodillos, zapatas y ruedas guia', 'titanparts'), 'slug' => 'tren-de-rodaje'],
	['name' => __('Electrico', 'titanparts'),        'desc' => __('Alternadores, arranques, sensores y arneses', 'titanparts'), 'slug' => 'electrico'],
];
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e('Categorias', 'titanparts'); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|l"}}}} -->
	<p class="has-text-align-center has-muted-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--l)"><?php esc_html_e('Encuentra la pieza por sistema o busca directamente por numero de parte.', 'titanparts'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|m"}}}} -->
	<div class="wp-block-columns alignwide">
	<?php foreach (array_slice($tp_cats, 0, 3) as $tp_cat) : ?>
		<!-- wp:column {"backgroundColor":"base-alt","className":"tp-cat-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|m","bottom":"var:preset|spacing|l","left":"var:preset|spacing|m"}},"border":{"color":"var:preset|color|border","width":"1px","radius":"3px"}}} -->
		<div class="wp-block-column tp-cat-card has-base-alt-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:3px;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html($tp_cat['name']); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html($tp_cat['desc']); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"x-small","style":{"spacing":{"margin":{"top":"var:preset|spacing|s"}},"typography":{"fontWeight":"600","letterSpacing":"0.06em","textTransform":"uppercase"}}} -->
			<p class="has-x-small-font-size" style="font-weight:600;letter-spacing:0.06em;margin-top:var(--wp--preset--spacing--s);text-transform:uppercase"><a href="/categoria-producto/<?php echo esc_attr($tp_cat['slug']); ?>/"><?php esc_html_e('Ver repuestos', 'titanparts'); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|m"},"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|m"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--m)">
	<?php foreach (array_slice($tp_cats, 3, 3) as $tp_cat) : ?>
		<!-- wp:column {"backgroundColor":"base-alt","className":"tp-cat-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|m","bottom":"var:preset|spacing|l","left":"var:preset|spacing|m"}},"border":{"color":"var:preset|color|border","width":"1px","radius":"3px"}}} -->
		<div class="wp-block-column tp-cat-card has-base-alt-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:3px;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html($tp_cat['name']); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html($tp_cat['desc']); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"x-small","style":{"spacing":{"margin":{"top":"var:preset|spacing|s"}},"typography":{"fontWeight":"600","letterSpacing":"0.06em","textTransform":"uppercase"}}} -->
			<p class="has-x-small-font-size" style="font-weight:600;letter-spacing:0.06em;margin-top:var(--wp--preset--spacing--s);text-transform:uppercase"><a href="/categoria-producto/<?php echo esc_attr($tp_cat['slug']); ?>/"><?php esc_html_e('Ver repuestos', 'titanparts'); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
