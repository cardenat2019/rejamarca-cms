<?php
/**
 * Referencias OEM (numeros de parte originales) buscables.
 *
 * Se guardan como meta del producto, no como taxonomia: son cientos de valores
 * casi unicos por producto y no aportan archivos utiles.
 *
 *   _tp_oem        texto libre, una referencia por linea (para mostrar)
 *   _tp_oem_index  version normalizada y delimitada por "|" (para buscar)
 *
 * La normalizacion elimina todo lo que no sea alfanumerico y pasa a mayusculas,
 * de modo que "1r-0750", "1R 0750" y "1R0750" encuentran el mismo repuesto.
 *
 * @package TitanPartsCompat
 */

declare(strict_types=1);

namespace TitanParts\Compat;

defined('ABSPATH') || exit;

const META_OEM       = '_tp_oem';
const META_OEM_INDEX = '_tp_oem_index';

/**
 * Normaliza una referencia: mayusculas y solo alfanumericos.
 */
function normalize_ref(string $ref): string {
    $ref = strtoupper(trim($ref));

    return (string) preg_replace('/[^A-Z0-9]/', '', $ref);
}

/**
 * Convierte el texto libre en una lista limpia de referencias.
 *
 * @return string[]
 */
function parse_refs(string $raw): array {
    $parts = preg_split('/[\r\n,;]+/', $raw) ?: [];
    $out   = [];

    foreach ($parts as $part) {
        $part = trim($part);

        if ('' === $part || '' === normalize_ref($part)) {
            continue;
        }

        $out[] = $part;
    }

    return array_values(array_unique($out));
}

/**
 * Referencias OEM de un producto, tal como se escribieron.
 *
 * @return string[]
 */
function get_oem_refs(int $product_id): array {
    $raw = get_post_meta($product_id, META_OEM, true);

    return is_string($raw) && '' !== $raw ? parse_refs($raw) : [];
}

/**
 * Guarda las referencias y reconstruye el indice normalizado.
 */
function save_oem_refs(int $product_id, string $raw): void {
    $refs = parse_refs($raw);

    if (empty($refs)) {
        delete_post_meta($product_id, META_OEM);
        delete_post_meta($product_id, META_OEM_INDEX);

        return;
    }

    $index = '|' . implode('|', array_map(__NAMESPACE__ . '\\normalize_ref', $refs)) . '|';

    update_post_meta($product_id, META_OEM, implode("\n", $refs));
    update_post_meta($product_id, META_OEM_INDEX, $index);
}

/* ------------------------------------------------------------------ */
/* Registro de la meta (para REST y WP-CLI)                            */
/* ------------------------------------------------------------------ */

function register_meta_fields(): void {
    $can_edit = static fn(): bool => current_user_can('edit_products');

    register_post_meta('product', META_OEM, [
        'type'              => 'string',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => static fn($value): string => sanitize_textarea_field((string) $value),
        'auth_callback'     => $can_edit,
    ]);

    register_post_meta('product', META_OEM_INDEX, [
        'type'              => 'string',
        'single'            => true,
        'show_in_rest'      => false,
        'sanitize_callback' => static fn($value): string => sanitize_text_field((string) $value),
        'auth_callback'     => $can_edit,
    ]);
}
add_action('init', __NAMESPACE__ . '\\register_meta_fields');

/**
 * Mantener el indice sincronizado si la meta se escribe por REST o WP-CLI.
 */
function sync_index_on_meta_update($meta_id, $object_id, $meta_key, $meta_value): void {
    if (META_OEM !== $meta_key) {
        return;
    }

    $refs = parse_refs((string) $meta_value);

    if (empty($refs)) {
        delete_post_meta((int) $object_id, META_OEM_INDEX);

        return;
    }

    $index = '|' . implode('|', array_map(__NAMESPACE__ . '\\normalize_ref', $refs)) . '|';
    update_post_meta((int) $object_id, META_OEM_INDEX, $index);
}
add_action('updated_post_meta', __NAMESPACE__ . '\\sync_index_on_meta_update', 10, 4);
add_action('added_post_meta', __NAMESPACE__ . '\\sync_index_on_meta_update', 10, 4);

/* ------------------------------------------------------------------ */
/* Campo en el admin de WooCommerce                                    */
/* ------------------------------------------------------------------ */

/**
 * Textarea en la pestana Inventario de los datos del producto.
 */
function admin_field(): void {
    global $post;

    if (! $post instanceof \WP_Post) {
        return;
    }

    $raw = get_post_meta((int) $post->ID, META_OEM, true);

    echo '<div class="options_group">';
    woocommerce_wp_textarea_input([
        'id'          => META_OEM,
        'label'       => __('Referencias OEM', 'titanparts-compat'),
        'placeholder' => "1R-0750\n4285557",
        'description' => __('Una referencia por linea. Se usan para que el cliente encuentre el repuesto buscando el numero de parte original.', 'titanparts-compat'),
        'desc_tip'    => false,
        'value'       => is_string($raw) ? $raw : '',
        'rows'        => 5,
    ]);
    echo '</div>';
}
add_action('woocommerce_product_options_inventory_product_data', __NAMESPACE__ . '\\admin_field');

/**
 * Guardado. WooCommerce ya verifico nonce y permisos antes de este hook,
 * pero comprobamos la capacidad de nuevo por defensa en profundidad.
 */
function admin_save(\WC_Product $product): void {
    if (! current_user_can('edit_product', $product->get_id())) {
        return;
    }

    $raw = isset($_POST[META_OEM])
        ? sanitize_textarea_field(wp_unslash((string) $_POST[META_OEM]))
        : '';

    save_oem_refs($product->get_id(), $raw);
}
add_action('woocommerce_admin_process_product_object', __NAMESPACE__ . '\\admin_save');

/* ------------------------------------------------------------------ */
/* Busqueda: incluir SKU y referencias OEM                             */
/* ------------------------------------------------------------------ */

/**
 * ¿Debemos ampliar esta consulta de busqueda?
 */
function should_extend_search(\WP_Query $query): bool {
    if (is_admin() || ! $query->is_main_query() || ! $query->is_search()) {
        return false;
    }

    $types = $query->get('post_type');

    if (empty($types) || 'any' === $types) {
        return true;
    }

    return in_array('product', (array) $types, true);
}

/**
 * Termino de busqueda normalizado, o cadena vacia si no aplica.
 */
function search_needle(\WP_Query $query): string {
    $s = (string) $query->get('s');

    if ('' === trim($s)) {
        return '';
    }

    return normalize_ref($s);
}

/**
 * LEFT JOIN a postmeta para poder mirar el indice OEM y el SKU.
 */
function search_join(string $join, \WP_Query $query): string {
    global $wpdb;

    if (! should_extend_search($query) || '' === search_needle($query)) {
        return $join;
    }

    $join .= " LEFT JOIN {$wpdb->postmeta} AS tp_oem ON ({$wpdb->posts}.ID = tp_oem.post_id AND tp_oem.meta_key = '" . META_OEM_INDEX . "') ";
    $join .= " LEFT JOIN {$wpdb->postmeta} AS tp_sku ON ({$wpdb->posts}.ID = tp_sku.post_id AND tp_sku.meta_key = '_sku') ";

    return $join;
}
add_filter('posts_join', __NAMESPACE__ . '\\search_join', 10, 2);

/**
 * Anadir la condicion OR sobre el indice OEM y el SKU.
 *
 * No usamos $wpdb->prepare() aqui: convierte los % del patron LIKE en su
 * "placeholder escape" interno, y ese marcador no se deshace correctamente al
 * inyectarlo desde este filtro, con lo que la comparacion nunca coincide.
 * El termino ya viene normalizado a [A-Z0-9] por normalize_ref(), asi que no
 * hay vector de inyeccion; aun asi lo pasamos por esc_sql() por defensa.
 */
function search_where(string $search, \WP_Query $query): string {
    global $wpdb;

    if ('' === $search || ! should_extend_search($query)) {
        return $search;
    }

    $needle = search_needle($query);

    if ('' === $needle) {
        return $search;
    }

    $like = "'%" . esc_sql($wpdb->esc_like($needle)) . "%'";

    // WordPress anade " AND (post_password = '')" al final de $search. Lo
    // separamos para que la comprobacion de contrasena siga siendo un AND y no
    // quede absorbida por nuestro OR.
    $password_clause = '';
    $pattern         = '/\s+AND\s+\(\s*' . preg_quote($wpdb->posts, '/') . '\.post_password\s*=\s*\x27\x27\s*\)/';

    if (preg_match($pattern, $search, $matches)) {
        $password_clause = $matches[0];
        $search          = str_replace($matches[0], '', $search);
    }

    $core = (string) preg_replace('/^\s*AND\s*/', '', $search);

    $extra  = ' OR (tp_oem.meta_value LIKE ' . $like . ')';
    $extra .= " OR (REPLACE(REPLACE(UPPER(tp_sku.meta_value), '-', ''), ' ', '') LIKE " . $like . ')';

    return ' AND ( ( ' . $core . $extra . ' )' . $password_clause . ' ) ';
}
add_filter('posts_search', __NAMESPACE__ . '\\search_where', 10, 2);

/**
 * Evitar filas duplicadas por el JOIN.
 */
function search_distinct(string $distinct, \WP_Query $query): string {
    if (! should_extend_search($query) || '' === search_needle($query)) {
        return $distinct;
    }

    return 'DISTINCT';
}
add_filter('posts_distinct', __NAMESPACE__ . '\\search_distinct', 10, 2);

/* ------------------------------------------------------------------ */
/* Presentacion                                                        */
/* ------------------------------------------------------------------ */

/**
 * Bloque de referencias OEM para la ficha de producto.
 */
function render_oem_refs(int $product_id): string {
    $refs = get_oem_refs($product_id);

    if (empty($refs)) {
        return '';
    }

    ob_start();
    ?>
    <div class="tp-oem">
        <p class="tp-oem__intro">
            <?php esc_html_e('Sustituye a las siguientes referencias originales:', 'titanparts-compat'); ?>
        </p>
        <ul class="tp-oem__list">
            <?php foreach ($refs as $ref) : ?>
                <li class="tp-oem__ref"><?php echo esc_html($ref); ?></li>
            <?php endforeach; ?>
        </ul>
        <p class="tp-oem__note">
            <?php esc_html_e('Los numeros de parte se citan solo con fines de identificacion. Las marcas pertenecen a sus respectivos titulares.', 'titanparts-compat'); ?>
        </p>
    </div>
    <?php

    return (string) ob_get_clean();
}

/**
 * Shortcode [tp_oem id="123"].
 *
 * @param array<string, string>|string $atts Atributos.
 */
function shortcode_oem($atts): string {
    $atts = shortcode_atts(['id' => 0], (array) $atts, 'tp_oem');
    $id   = absint($atts['id']);

    if (0 === $id) {
        $id = (int) get_the_ID();
    }

    if (0 === $id || 'product' !== get_post_type($id)) {
        return '';
    }

    return render_oem_refs($id);
}
add_shortcode('tp_oem', __NAMESPACE__ . '\\shortcode_oem');
