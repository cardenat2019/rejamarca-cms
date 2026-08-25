<?php
/**
 * Title: Categorias de repuestos
 * Slug: rejamarca/collections-grid
 * Categories: rejamarca, featured
 * Keywords: categorias, repuestos, hidraulica, filtros, motor, montacargas
 * Viewport Width: 1400
 *
 * @package Rejamarca
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

$tp_cats = [
	['name' => __('Montacargas', 'rejamarca'),          'desc' => __('Horquillas, mastiles, ruedas y baterias', 'rejamarca'),        'slug' => 'montacargas'],
	['name' => __('Motor y transmision', 'rejamarca'),  'desc' => __('Culatas, pistones, bombas, radiadores y embragues', 'rejamarca'), 'slug' => 'motor-y-transmision'],
	['name' => __('Hidraulica', 'rejamarca'),           'desc' => __('Bombas, cilindros, torres y sellos', 'rejamarca'),             'slug' => 'hidraulica'],
	['name' => __('Electrico', 'rejamarca'),            'desc' => __('Alternadores, arranques, encendido y baterias', 'rejamarca'),  'slug' => 'electrico'],
	['name' => __('Frenos', 'rejamarca'),               'desc' => __('Bombas, cilindros, bandas y tambores', 'rejamarca'),           'slug' => 'frenos'],
	['name' => __('Sistema de gas (LPG)', 'rejamarca'), 'desc' => __('Bombonas, vaporizadores y valvulas', 'rejamarca'),            'slug' => 'sistema-de-gas-lpg'],
	['name' => __('Tren de rodaje', 'rejamarca'),       'desc' => __('Rodamientos, bujes, terminales y soportes', 'rejamarca'),      'slug' => 'tren-de-rodaje'],
	['name' => __('Filtros y lubricantes', 'rejamarca'),'desc' => __('Aire, aceite, combustible e hidraulico', 'rejamarca'),        'slug' => 'filtros-y-lubricantes'],
	['name' => __('Accesorios y cabina', 'rejamarca'),  'desc' => __('Asientos, espejos, luces, alarmas e instrumentos', 'rejamarca'), 'slug' => 'accesorios-y-cabina'],
];
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e('Categorias', 'rejamarca'); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|l"}}}} -->
	<p class="has-text-align-center has-muted-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--l)"><?php esc_html_e('Encuentra la pieza por sistema o busca directamente por numero de parte.', 'rejamarca'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|m"},"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|m"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--m)">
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
			<p class="has-x-small-font-size" style="font-weight:600;letter-spacing:0.06em;margin-top:var(--wp--preset--spacing--s);text-transform:uppercase"><a href="/categoria-producto/<?php echo esc_attr($tp_cat['slug']); ?>/"><?php esc_html_e('Ver repuestos', 'rejamarca'); ?></a></p>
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
			<p class="has-x-small-font-size" style="font-weight:600;letter-spacing:0.06em;margin-top:var(--wp--preset--spacing--s);text-transform:uppercase"><a href="/categoria-producto/<?php echo esc_attr($tp_cat['slug']); ?>/"><?php esc_html_e('Ver repuestos', 'rejamarca'); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|m"},"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|m"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--m)">
	<?php foreach (array_slice($tp_cats, 6, 3) as $tp_cat) : ?>
		<!-- wp:column {"backgroundColor":"base-alt","className":"tp-cat-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|m","bottom":"var:preset|spacing|l","left":"var:preset|spacing|m"}},"border":{"color":"var:preset|color|border","width":"1px","radius":"3px"}}} -->
		<div class="wp-block-column tp-cat-card has-base-alt-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:3px;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html($tp_cat['name']); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html($tp_cat['desc']); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"x-small","style":{"spacing":{"margin":{"top":"var:preset|spacing|s"}},"typography":{"fontWeight":"600","letterSpacing":"0.06em","textTransform":"uppercase"}}} -->
			<p class="has-x-small-font-size" style="font-weight:600;letter-spacing:0.06em;margin-top:var(--wp--preset--spacing--s);text-transform:uppercase"><a href="/categoria-producto/<?php echo esc_attr($tp_cat['slug']); ?>/"><?php esc_html_e('Ver repuestos', 'rejamarca'); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
