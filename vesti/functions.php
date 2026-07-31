<?php
declare(strict_types=1);

/**
 * Vestí — bootstrap.
 *
 * Block theme (FSE): el diseño vive en theme.json. Aquí solo cargamos
 * setup mínimo, assets, patrones, y refuerzos de seguridad/performance.
 *
 * @package Vesti
 * @since 0.1.0
 */

namespace Vesti;

defined('ABSPATH') || exit;

/**
 * Versión del tema (para cache-busting de assets).
 */
define('VESTI_VERSION', wp_get_theme()->get('Version') ?: '0.1.0');
define('VESTI_DIR', get_template_directory());
define('VESTI_URI', get_template_directory_uri());

/**
 * Cargar módulos separados.
 */
require_once VESTI_DIR . '/inc/setup.php';
require_once VESTI_DIR . '/inc/performance.php';
require_once VESTI_DIR . '/inc/security.php';

/**
 * Encolar estilos y scripts del front.
 */
function enqueue_assets(): void {
    $css = VESTI_DIR . '/assets/css/main.css';
    if (file_exists($css)) {
        wp_enqueue_style(
            'vesti-main',
            VESTI_URI . '/assets/css/main.css',
            [],
            (string) filemtime($css)
        );
    }

    $js = VESTI_DIR . '/assets/js/main.js';
    if (file_exists($js)) {
        wp_enqueue_script(
            'vesti-main',
            VESTI_URI . '/assets/js/main.js',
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
        register_block_pattern_category('vesti', [
            'label' => __('Vestí', 'vesti'),
        ]);
    }
}
add_action('init', __NAMESPACE__ . '\\register_pattern_category');
