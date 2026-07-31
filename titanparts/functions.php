<?php
declare(strict_types=1);

/**
 * TitanParts — bootstrap.
 *
 * Block theme (FSE): el diseño vive en theme.json. Aquí solo cargamos
 * setup mínimo, assets, patrones, y refuerzos de seguridad/performance.
 *
 * @package TitanParts
 * @since 0.1.0
 */

namespace TitanParts;

defined('ABSPATH') || exit;

/**
 * Versión del tema (para cache-busting de assets).
 */
define('TITANPARTS_VERSION', wp_get_theme()->get('Version') ?: '0.1.0');
define('TITANPARTS_DIR', get_template_directory());
define('TITANPARTS_URI', get_template_directory_uri());

/**
 * Cargar módulos separados.
 */
require_once TITANPARTS_DIR . '/inc/setup.php';
require_once TITANPARTS_DIR . '/inc/performance.php';
require_once TITANPARTS_DIR . '/inc/security.php';

/**
 * Encolar estilos y scripts del front.
 */
function enqueue_assets(): void {
    $css = TITANPARTS_DIR . '/assets/css/main.css';
    if (file_exists($css)) {
        wp_enqueue_style(
            'titanparts-main',
            TITANPARTS_URI . '/assets/css/main.css',
            [],
            (string) filemtime($css)
        );
    }

    $js = TITANPARTS_DIR . '/assets/js/main.js';
    if (file_exists($js)) {
        wp_enqueue_script(
            'titanparts-main',
            TITANPARTS_URI . '/assets/js/main.js',
            [],
            (string) filemtime($js),
            true
        );
    }
}
add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_assets');

/**
 * Registrar categoría de patrones propia.
 */
function register_pattern_category(): void {
    if (function_exists('register_block_pattern_category')) {
        register_block_pattern_category('titanparts', [
            'label' => __('TitanParts', 'titanparts'),
        ]);
    }
}
add_action('init', __NAMESPACE__ . '\\register_pattern_category');
