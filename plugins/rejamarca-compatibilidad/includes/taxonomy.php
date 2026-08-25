<?php
/**
 * Taxonomía jerárquica de compatibilidad: Marca > Modelo.
 *
 * @package RejamarcaCompat
 */

declare(strict_types=1);

namespace Rejamarca\Compat;

defined('ABSPATH') || exit;

/**
 * Registrar la taxonomía.
 *
 * Jerárquica a propósito: el término padre es la marca (CAT, Komatsu…) y el
 * hijo el modelo (320, PC200…). A los productos se les asigna SIEMPRE el
 * término hijo, de modo que el par marca+modelo queda unido y no se puede
 * inferir una combinación inexistente.
 */
function register_taxonomy_compat(): void {
    $labels = [
        'name'              => _x('Compatibilidad', 'taxonomy general name', 'rejamarca-compat'),
        'singular_name'     => _x('Compatibilidad', 'taxonomy singular name', 'rejamarca-compat'),
        'search_items'      => __('Buscar marca o modelo', 'rejamarca-compat'),
        'all_items'         => __('Todas las marcas y modelos', 'rejamarca-compat'),
        'parent_item'       => __('Marca', 'rejamarca-compat'),
        'parent_item_colon' => __('Marca:', 'rejamarca-compat'),
        'edit_item'         => __('Editar', 'rejamarca-compat'),
        'update_item'       => __('Actualizar', 'rejamarca-compat'),
        'add_new_item'      => __('Añadir marca o modelo', 'rejamarca-compat'),
        'new_item_name'     => __('Nombre', 'rejamarca-compat'),
        'menu_name'         => __('Compatibilidad', 'rejamarca-compat'),
        'not_found'         => __('Sin resultados.', 'rejamarca-compat'),
        'back_to_items'     => __('← Volver a compatibilidad', 'rejamarca-compat'),
    ];

    register_taxonomy(
        TAXONOMY,
        ['product'],
        [
            'labels'             => $labels,
            'hierarchical'       => true,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_admin_column'  => true,
            'show_in_nav_menus'  => true,
            'show_in_rest'       => true,
            'show_in_quick_edit' => true,
            'query_var'          => true,
            'rewrite'            => [
                'slug'         => 'compatibilidad',
                'hierarchical' => true,
                'with_front'   => false,
            ],
        ]
    );
}
add_action('init', __NAMESPACE__ . '\\register_taxonomy_compat', 5);

/**
 * Devuelve las marcas (términos padre) con al menos un modelo o producto.
 *
 * @return \WP_Term[]
 */
function get_brands(): array {
    $terms = get_terms([
        'taxonomy'   => TAXONOMY,
        'parent'     => 0,
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ]);

    return is_wp_error($terms) ? [] : $terms;
}

/**
 * Devuelve los modelos de una marca.
 *
 * @param int $brand_id ID del término padre.
 * @return \WP_Term[]
 */
function get_models(int $brand_id): array {
    $terms = get_terms([
        'taxonomy'   => TAXONOMY,
        'parent'     => $brand_id,
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ]);

    return is_wp_error($terms) ? [] : $terms;
}

/**
 * Compatibilidad de un producto agrupada por marca.
 *
 * @param int $product_id ID del producto.
 * @return array<string, array{brand: \WP_Term, models: \WP_Term[]}>
 */
function get_product_compatibility(int $product_id): array {
    $terms = wp_get_object_terms($product_id, TAXONOMY);

    if (is_wp_error($terms) || empty($terms)) {
        return [];
    }

    $grouped = [];

    foreach ($terms as $term) {
        // Solo nos interesan los modelos (términos hijo).
        if (0 === $term->parent) {
            continue;
        }

        $brand = get_term($term->parent, TAXONOMY);

        if (! $brand instanceof \WP_Term) {
            continue;
        }

        if (! isset($grouped[$brand->slug])) {
            $grouped[$brand->slug] = [
                'brand'  => $brand,
                'models' => [],
            ];
        }

        $grouped[$brand->slug]['models'][] = $term;
    }

    ksort($grouped);

    foreach ($grouped as &$group) {
        usort(
            $group['models'],
            static fn(\WP_Term $a, \WP_Term $b): int => strnatcasecmp($a->name, $b->name)
        );
    }
    unset($group);

    return $grouped;
}
