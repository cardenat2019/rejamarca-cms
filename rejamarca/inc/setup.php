<?php
declare(strict_types=1);

/**
 * Setup del tema.
 *
 * @package Rejamarca
 */

namespace Rejamarca\Setup;

defined('ABSPATH') || exit;

/**
 * Soportes del tema.
 *
 * En un block theme, muchos soportes (title-tag, post-thumbnails, HTML5,
 * responsive-embeds, align-wide, editor-styles) se activan automáticamente,
 * pero declararlos explícitamente no molesta y documenta la intención.
 */
function after_setup_theme(): void {
    // Traducciones.
    load_theme_textdomain('rejamarca', \REJAMARCA_DIR . '/languages');

    // Feeds RSS automáticos.
    add_theme_support('automatic-feed-links');

    // <title> gestionado por WordPress.
    add_theme_support('title-tag');

    // Imágenes destacadas + tamaños propios.
    add_theme_support('post-thumbnails');
    add_image_size('rejamarca-featured', 1200, 630, true);
    add_image_size('rejamarca-card', 600, 400, true);

    // Marcado HTML5.
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
        'navigation-widgets',
    ]);

    // Embeds responsivos.
    add_theme_support('responsive-embeds');

    // Estilos base de bloques del core.
    add_theme_support('wp-block-styles');

    // --- WooCommerce ---------------------------------------------------
    // Declarar soporte evita el aviso de "tema incompatible" y habilita
    // la galeria de producto (zoom, lightbox y slider).
    add_theme_support('woocommerce', [
        'thumbnail_image_width' => 600,
        'single_image_width'    => 1200,
        'product_grid'          => [
            'default_rows'    => 3,
            'min_rows'        => 1,
            'default_columns' => 3,
            'min_columns'     => 2,
            'max_columns'     => 4,
        ],
    ]);
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', __NAMESPACE__ . '\\after_setup_theme');

/**
 * Traducir los prefijos fijos de la plantilla de producto de WooCommerce.
 *
 * WooCommerce arma la meta del producto con bloques core/post-terms cuyo prefijo
 * («Category: », «Tag: ») viaja como atributo dentro del HTML de la plantilla, no
 * como cadena traducible. Por eso queda en ingles aunque el sitio este en espanol.
 * Lo sustituimos en el render, sin apropiarnos de la plantilla de WooCommerce.
 */
function translate_product_meta_prefixes(string $content, array $block): string {
    if (('core/post-terms' !== ($block['blockName'] ?? '')) || is_admin()) {
        return $content;
    }

    $map = [
        'Category:'   => __('Categoría:', 'rejamarca'),
        'Categories:' => __('Categorías:', 'rejamarca'),
        'Tag:'        => __('Etiqueta:', 'rejamarca'),
        'Tags:'       => __('Etiquetas:', 'rejamarca'),
    ];

    return str_replace(array_keys($map), array_values($map), $content);
}
add_filter('render_block', __NAMESPACE__ . '\\translate_product_meta_prefixes', 10, 2);
