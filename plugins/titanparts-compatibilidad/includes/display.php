<?php
/**
 * Presentación de la compatibilidad en la ficha de producto.
 *
 * @package TitanPartsCompat
 */

declare(strict_types=1);

namespace TitanParts\Compat;

defined('ABSPATH') || exit;

/**
 * Devuelve el HTML de la tabla de compatibilidad de un producto.
 *
 * @param int $product_id ID del producto.
 * @return string HTML escapado y listo para imprimir.
 */
function render_compatibility_table(int $product_id): string {
    $grouped = get_product_compatibility($product_id);

    if (empty($grouped)) {
        return '<p class="tp-compat__empty">'
            . esc_html__('Compatibilidad no especificada. Consulta con nuestro equipo técnico indicando el número de parte.', 'titanparts-compat')
            . '</p>';
    }

    $total = 0;
    foreach ($grouped as $group) {
        $total += count($group['models']);
    }

    ob_start();
    ?>
    <div class="tp-compat">
        <p class="tp-compat__intro">
            <?php
            printf(
                /* translators: %d: número de modelos compatibles. */
                esc_html(_n('Compatible con %d modelo:', 'Compatible con %d modelos:', $total, 'titanparts-compat')),
                (int) $total
            );
            ?>
        </p>

        <table class="tp-compat__table">
            <caption class="screen-reader-text">
                <?php esc_html_e('Marcas y modelos compatibles con este repuesto', 'titanparts-compat'); ?>
            </caption>
            <thead>
                <tr>
                    <th scope="col"><?php esc_html_e('Marca', 'titanparts-compat'); ?></th>
                    <th scope="col"><?php esc_html_e('Modelos', 'titanparts-compat'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($grouped as $group) : ?>
                    <tr>
                        <th scope="row" class="tp-compat__brand">
                            <?php echo esc_html($group['brand']->name); ?>
                        </th>
                        <td class="tp-compat__models">
                            <?php foreach ($group['models'] as $model) : ?>
                                <a class="tp-compat__model"
                                   href="<?php echo esc_url((string) get_term_link($model)); ?>">
                                    <?php echo esc_html($model->name); ?>
                                </a>
                            <?php endforeach; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="tp-compat__note">
            <?php esc_html_e('Verifica siempre el número de parte original antes de comprar. Si tu modelo no aparece, escríbenos y confirmamos la compatibilidad.', 'titanparts-compat'); ?>
        </p>
    </div>
    <?php
    return (string) ob_get_clean();
}

/**
 * Añadir una pestaña "Compatibilidad" a la ficha de producto de WooCommerce.
 *
 * @param array<string, array<string, mixed>> $tabs Pestañas existentes.
 * @return array<string, array<string, mixed>>
 */
function add_product_tab(array $tabs): array {
    global $post;

    if (! $post instanceof \WP_Post) {
        return $tabs;
    }

    $tabs['tp_compat'] = [
        'title'    => __('Compatibilidad', 'titanparts-compat'),
        'priority' => 15,
        'callback' => __NAMESPACE__ . '\\render_product_tab',
    ];

    return $tabs;
}
add_filter('woocommerce_product_tabs', __NAMESPACE__ . '\\add_product_tab');

/**
 * Contenido de la pestaña.
 */
function render_product_tab(): void {
    global $post;

    if (! $post instanceof \WP_Post) {
        return;
    }

    echo '<h2>' . esc_html__('Compatibilidad', 'titanparts-compat') . '</h2>';
    // El HTML ya viene escapado desde render_compatibility_table().
    echo wp_kses_post(render_compatibility_table((int) $post->ID));

    // Referencias OEM, si el producto las tiene.
    if (function_exists(__NAMESPACE__ . '\\render_oem_refs')) {
        echo wp_kses_post(render_oem_refs((int) $post->ID));
    }
}

/**
 * Respaldo: imprimir la tabla tras el resumen del producto.
 *
 * Las plantillas de bloques de WooCommerce no siempre renderizan las pestañas
 * clásicas. Este hook garantiza que la tabla se vea igualmente, y evita
 * duplicarla si las pestañas sí se han pintado.
 */
function maybe_render_after_summary(): void {
    global $post;

    if (! $post instanceof \WP_Post) {
        return;
    }

    if (did_action('woocommerce_product_after_tabs') || \did_action('woocommerce_product_tabs_rendered')) {
        return;
    }

    echo '<section class="tp-compat-section">';
    echo '<h2 class="tp-compat-section__title">' . esc_html__('Compatibilidad', 'titanparts-compat') . '</h2>';
    echo wp_kses_post(render_compatibility_table((int) $post->ID));

    if (function_exists(__NAMESPACE__ . '\\render_oem_refs')) {
        echo wp_kses_post(render_oem_refs((int) $post->ID));
    }

    echo '</section>';
}

/**
 * Shortcode [tp_compatibilidad] — tabla del producto actual o de uno concreto.
 *
 * @param array<string, string>|string $atts Atributos.
 * @return string
 */
function shortcode_table($atts): string {
    $atts = shortcode_atts(['id' => 0], (array) $atts, 'tp_compatibilidad');
    $id   = absint($atts['id']);

    if (0 === $id) {
        $id = (int) get_the_ID();
    }

    if (0 === $id || 'product' !== get_post_type($id)) {
        return '';
    }

    return render_compatibility_table($id);
}
add_shortcode('tp_compatibilidad', __NAMESPACE__ . '\\shortcode_table');
