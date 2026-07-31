<?php
declare(strict_types=1);

/**
 * Setup del tema.
 *
 * @package TitanParts
 */

namespace TitanParts\Setup;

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
    load_theme_textdomain('titanparts', \TITANPARTS_DIR . '/languages');

    // Feeds RSS automáticos.
    add_theme_support('automatic-feed-links');

    // <title> gestionado por WordPress.
    add_theme_support('title-tag');

    // Imágenes destacadas + tamaños propios.
    add_theme_support('post-thumbnails');
    add_image_size('titanparts-featured', 1200, 630, true);
    add_image_size('titanparts-card', 600, 400, true);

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
