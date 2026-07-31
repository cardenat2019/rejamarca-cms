<?php
declare(strict_types=1);

/**
 * Ajustes de performance / Core Web Vitals.
 *
 * @package TitanParts
 */

namespace TitanParts\Performance;

defined('ABSPATH') || exit;

/**
 * Quitar emojis del core (peso innecesario en la mayoría de sitios).
 */
function disable_emojis(): void {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', __NAMESPACE__ . '\\disable_emojis');

/**
 * Añadir preconnect/dns-prefetch para orígenes externos comunes.
 * Añade aquí los dominios que realmente uses (fuentes, analítica, CDN).
 */
function resource_hints(array $hints, string $relation_type): array {
    // Ejemplo (descomentar y ajustar según necesidad real):
    // if ('preconnect' === $relation_type) {
    //     $hints[] = [ 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' ];
    // }
    return $hints;
}
add_filter('wp_resource_hints', __NAMESPACE__ . '\\resource_hints', 10, 2);

/**
 * Marcar la imagen destacada above-the-fold como de alta prioridad.
 * WordPress 6.3+ ya aplica fetchpriority automáticamente; este filtro
 * queda como punto de extensión si necesitas afinarlo.
 */
function tune_lazy_loading(): void {
    // WordPress gestiona loading="lazy" y fetchpriority por defecto.
    // Placeholder intencional para overrides específicos del proyecto.
}
add_action('init', __NAMESPACE__ . '\\tune_lazy_loading');
