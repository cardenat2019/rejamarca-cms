<?php
declare(strict_types=1);

/**
 * Rejamarca — bootstrap.
 *
 * Block theme (FSE): el diseño vive en theme.json. Aquí solo cargamos
 * setup mínimo, assets, patrones, y refuerzos de seguridad/performance.
 *
 * @package Rejamarca
 * @since 0.1.0
 */

namespace Rejamarca;

defined('ABSPATH') || exit;

/**
 * Versión del tema (para cache-busting de assets).
 */
define('REJAMARCA_VERSION', wp_get_theme()->get('Version') ?: '0.1.0');
define('REJAMARCA_DIR', get_template_directory());
define('REJAMARCA_URI', get_template_directory_uri());

/**
 * Cargar módulos separados.
 */
require_once REJAMARCA_DIR . '/inc/setup.php';
require_once REJAMARCA_DIR . '/inc/performance.php';
require_once REJAMARCA_DIR . '/inc/security.php';
require_once REJAMARCA_DIR . '/inc/social.php';

/**
 * Encolar estilos y scripts del front.
 */
function enqueue_assets(): void {
    $css = REJAMARCA_DIR . '/assets/css/main.css';
    if (file_exists($css)) {
        wp_enqueue_style(
            'rejamarca-main',
            REJAMARCA_URI . '/assets/css/main.css',
            [],
            (string) filemtime($css)
        );
    }

    $js = REJAMARCA_DIR . '/assets/js/main.js';
    if (file_exists($js)) {
        wp_enqueue_script(
            'rejamarca-main',
            REJAMARCA_URI . '/assets/js/main.js',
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
        register_block_pattern_category('rejamarca', [
            'label' => __('Rejamarca', 'rejamarca'),
        ]);
    }
}
add_action('init', __NAMESPACE__ . '\\register_pattern_category');
