<?php
/**
 * Plugin Name:       TitanParts — Compatibilidad
 * Plugin URI:        https://titanparts.example.com
 * Description:       Tabla de compatibilidad por marca y modelo para repuestos de maquinaria pesada y montacargas. Registra la taxonomía Marca > Modelo, muestra la tabla en la ficha de producto y añade un buscador de compatibilidad.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.1
 * Author:            Tonny Cardenas
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       titanparts-compat
 * Domain Path:       /languages
 *
 * @package TitanPartsCompat
 */

declare(strict_types=1);

namespace TitanParts\Compat;

defined('ABSPATH') || exit;

define('TPC_VERSION', '1.0.0');
define('TPC_FILE', __FILE__);
define('TPC_DIR', plugin_dir_path(__FILE__));
define('TPC_URL', plugin_dir_url(__FILE__));

/** Slug de la taxonomía jerárquica Marca > Modelo. */
const TAXONOMY = 'tp_compat';

require_once TPC_DIR . 'includes/taxonomy.php';
require_once TPC_DIR . 'includes/display.php';
require_once TPC_DIR . 'includes/search.php';
require_once TPC_DIR . 'includes/oem.php';

/**
 * Al activar: registrar la taxonomía y refrescar las reglas de reescritura
 * para que los archivos /compatibilidad/<marca>/<modelo>/ funcionen.
 */
function activate(): void {
    register_taxonomy_compat();
    flush_rewrite_rules();
}
register_activation_hook(TPC_FILE, __NAMESPACE__ . '\\activate');

/**
 * Al desactivar: limpiar reglas de reescritura. Los datos se conservan.
 */
function deactivate(): void {
    flush_rewrite_rules();
}
register_deactivation_hook(TPC_FILE, __NAMESPACE__ . '\\deactivate');

/**
 * Cargar traducciones.
 */
function load_textdomain(): void {
    load_plugin_textdomain('titanparts-compat', false, dirname(plugin_basename(TPC_FILE)) . '/languages');
}
add_action('init', __NAMESPACE__ . '\\load_textdomain');

/**
 * Encolar estilos del front solo donde se usan.
 */
function enqueue_assets(): void {
    $css = TPC_DIR . 'assets/compat.css';
    if (file_exists($css)) {
        wp_enqueue_style(
            'tp-compat',
            TPC_URL . 'assets/compat.css',
            [],
            (string) filemtime($css)
        );
    }
}
add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_assets');
