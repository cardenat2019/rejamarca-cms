<?php
declare(strict_types=1);

/**
 * Endurecimiento (hardening) básico a nivel de tema.
 *
 * Nota: la seguridad real vive en servidor + plugins dedicados. Esto son
 * mejoras de bajo riesgo que un tema puede aportar sin efectos colaterales.
 *
 * @package TitanParts
 */

namespace TitanParts\Security;

defined('ABSPATH') || exit;

/**
 * No revelar la versión de WordPress en el <head> ni en feeds.
 */
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');

/**
 * Quitar el enlace a la API REST y a Windows Live Writer del <head>
 * (no rompe la REST API; solo elimina la auto-detección expuesta).
 */
remove_action('wp_head', 'rest_output_link_wp_head');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');

/**
 * Cabeceras de seguridad recomendadas.
 * X-Frame-Options y nosniff son seguras por defecto. La CSP se deja
 * comentada porque debe ajustarse a los orígenes reales del proyecto.
 */
function security_headers(array $headers): array {
    $headers['X-Content-Type-Options'] = 'nosniff';
    $headers['X-Frame-Options']        = 'SAMEORIGIN';
    $headers['Referrer-Policy']        = 'strict-origin-when-cross-origin';
    // $headers['Content-Security-Policy'] = "default-src 'self'; img-src 'self' data: https:;";
    return $headers;
}
add_filter('wp_headers', __NAMESPACE__ . '\\security_headers');
