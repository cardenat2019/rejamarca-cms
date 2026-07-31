<?php
/**
 * Buscador de compatibilidad: marca → modelo.
 *
 * Funciona sin JavaScript: el formulario envía por GET la query var de la
 * taxonomía (?tp_compat=<slug-del-modelo>), que WordPress resuelve de forma
 * nativa hacia el archivo de ese término. El JS solo mejora la experiencia
 * filtrando los modelos según la marca elegida.
 *
 * @package TitanPartsCompat
 */

declare(strict_types=1);

namespace TitanParts\Compat;

defined('ABSPATH') || exit;

/**
 * Renderiza el formulario de búsqueda por compatibilidad.
 *
 * @param array<string, string>|string $atts Atributos del shortcode.
 * @return string
 */
function render_search_form($atts = []): string {
    $atts = shortcode_atts(
        [
            'title'    => __('Encuentra tu repuesto', 'titanparts-compat'),
            'subtitle' => __('Selecciona la marca y el modelo de tu equipo.', 'titanparts-compat'),
        ],
        (array) $atts,
        'tp_buscador_compatibilidad'
    );

    $brands = get_brands();

    if (empty($brands)) {
        return '';
    }

    // Mapa marca => modelos, para poblar el segundo desplegable.
    $map = [];
    foreach ($brands as $brand) {
        foreach (get_models((int) $brand->term_id) as $model) {
            $map[$brand->slug][] = [
                'slug' => $model->slug,
                'name' => $model->name,
            ];
        }
    }

    $selected = isset($_GET['tp_compat']) ? sanitize_title(wp_unslash((string) $_GET['tp_compat'])) : '';

    ob_start();
    ?>
    <div class="tp-finder">
    <form method="get" action="<?php echo esc_url(home_url('/')); ?>" role="search">
        <?php if ('' !== $atts['title']) : ?>
            <h2 class="tp-finder__title"><?php echo esc_html($atts['title']); ?></h2>
        <?php endif; ?>

        <?php if ('' !== $atts['subtitle']) : ?>
            <p class="tp-finder__subtitle"><?php echo esc_html($atts['subtitle']); ?></p>
        <?php endif; ?>

        <div class="tp-finder__row">
            <div class="tp-finder__field">
                <label class="tp-finder__label" for="tp-finder-brand">
                    <?php esc_html_e('Marca', 'titanparts-compat'); ?>
                </label>
                <select class="tp-finder__select" id="tp-finder-brand" name="tp_brand">
                    <option value=""><?php esc_html_e('Todas las marcas', 'titanparts-compat'); ?></option>
                    <?php foreach ($brands as $brand) : ?>
                        <option value="<?php echo esc_attr($brand->slug); ?>">
                            <?php echo esc_html($brand->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="tp-finder__field">
                <label class="tp-finder__label" for="tp-finder-model">
                    <?php esc_html_e('Modelo', 'titanparts-compat'); ?>
                </label>
                <select class="tp-finder__select" id="tp-finder-model" name="tp_compat" required>
                    <option value=""><?php esc_html_e('Selecciona un modelo', 'titanparts-compat'); ?></option>
                    <?php foreach ($map as $brand_slug => $models) : ?>
                        <?php foreach ($models as $model) : ?>
                            <option value="<?php echo esc_attr($model['slug']); ?>"
                                    data-brand="<?php echo esc_attr((string) $brand_slug); ?>"
                                    <?php selected($selected, $model['slug']); ?>>
                                <?php echo esc_html($model['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="tp-finder__field tp-finder__field--action">
                <button type="submit" class="tp-finder__submit">
                    <?php esc_html_e('Ver repuestos', 'titanparts-compat'); ?>
                </button>
            </div>
        </div>

    </form>

    <div class="tp-finder__oem">
        <form method="get" action="<?php echo esc_url(home_url('/')); ?>" role="search">
            <p class="tp-finder__subtitle" style="margin-bottom:0.9rem;">
                <?php esc_html_e('¿Tienes el número de parte? Búscalo directamente.', 'titanparts-compat'); ?>
            </p>
            <div class="tp-finder__oem-row">
                <label class="screen-reader-text" for="tp-finder-oem">
                    <?php esc_html_e('Número de parte OEM o referencia', 'titanparts-compat'); ?>
                </label>
                <input type="search"
                       class="tp-finder__input"
                       id="tp-finder-oem"
                       name="s"
                       value="<?php echo esc_attr(get_search_query()); ?>"
                       placeholder="<?php esc_attr_e('Ej. 1R-0750 o TP-HI-4120', 'titanparts-compat'); ?>" />
                <input type="hidden" name="post_type" value="product" />
                <button type="submit" class="tp-finder__submit">
                    <?php esc_html_e('Buscar', 'titanparts-compat'); ?>
                </button>
            </div>
        </form>
        <p class="tp-finder__hint">
            <?php esc_html_e('Aceptamos la referencia con o sin guiones. Si no aparece, solicita una cotización.', 'titanparts-compat'); ?>
        </p>
    </div>
    </div>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('tp_buscador_compatibilidad', __NAMESPACE__ . '\\render_search_form');

/**
 * Encolar el script del buscador solo cuando el shortcode está presente.
 */
function enqueue_finder_script(): void {
    $js = TPC_DIR . 'assets/compat.js';

    if (! file_exists($js)) {
        return;
    }

    wp_enqueue_script(
        'tp-compat-finder',
        TPC_URL . 'assets/compat.js',
        [],
        (string) filemtime($js),
        true
    );
}
add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_finder_script');
