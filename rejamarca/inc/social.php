<?php
declare(strict_types=1);

/**
 * Redes sociales y boton flotante de WhatsApp.
 *
 * Los iconos de redes del pie se editan visualmente desde Apariencia > Editor
 * (bloque "Iconos sociales"). Aqui solo vive el boton flotante de WhatsApp,
 * que necesita PHP para inyectarse en todas las paginas.
 *
 * Configuracion: Ajustes > WhatsApp.
 *
 * @package Rejamarca
 */

namespace Rejamarca\Social;

defined('ABSPATH') || exit;

const OPTION_GROUP = 'rejamarca_whatsapp';
const OPT_ENABLED  = 'rejamarca_wa_enabled';
const OPT_NUMBER   = 'rejamarca_wa_number';
const OPT_MESSAGE  = 'rejamarca_wa_message';

/**
 * Deja solo digitos: wa.me exige el numero con prefijo de pais y sin simbolos.
 */
function sanitize_number($value): string {
    return (string) preg_replace('/\D/', '', (string) $value);
}

/**
 * Registro de opciones.
 */
function register_settings(): void {
    register_setting(OPTION_GROUP, OPT_ENABLED, [
        'type'              => 'boolean',
        'default'           => true,
        'sanitize_callback' => static fn($v): bool => (bool) $v,
    ]);

    register_setting(OPTION_GROUP, OPT_NUMBER, [
        'type'              => 'string',
        'default'           => '',
        'sanitize_callback' => __NAMESPACE__ . '\\sanitize_number',
    ]);

    register_setting(OPTION_GROUP, OPT_MESSAGE, [
        'type'              => 'string',
        'default'           => __('Hola, necesito informacion sobre un repuesto.', 'rejamarca'),
        'sanitize_callback' => 'sanitize_text_field',
    ]);
}
add_action('admin_init', __NAMESPACE__ . '\\register_settings');

/**
 * Pagina de ajustes.
 */
function add_settings_page(): void {
    add_options_page(
        __('WhatsApp', 'rejamarca'),
        __('WhatsApp', 'rejamarca'),
        'manage_options',
        'rejamarca-whatsapp',
        __NAMESPACE__ . '\\render_settings_page'
    );
}
add_action('admin_menu', __NAMESPACE__ . '\\add_settings_page');

function render_settings_page(): void {
    if (! current_user_can('manage_options')) {
        return;
    }

    $number  = (string) get_option(OPT_NUMBER, '');
    $message = (string) get_option(OPT_MESSAGE, '');
    $enabled = (bool) get_option(OPT_ENABLED, true);
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Boton flotante de WhatsApp', 'rejamarca'); ?></h1>
        <p><?php esc_html_e('Aparece en todas las paginas, abajo a la derecha. Si dejas el numero vacio, el boton no se muestra.', 'rejamarca'); ?></p>

        <form method="post" action="options.php">
            <?php settings_fields(OPTION_GROUP); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><?php esc_html_e('Activo', 'rejamarca'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="<?php echo esc_attr(OPT_ENABLED); ?>" value="1" <?php checked($enabled); ?> />
                            <?php esc_html_e('Mostrar el boton flotante', 'rejamarca'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="tp-wa-number"><?php esc_html_e('Numero de WhatsApp', 'rejamarca'); ?></label>
                    </th>
                    <td>
                        <input type="text" class="regular-text" id="tp-wa-number"
                               name="<?php echo esc_attr(OPT_NUMBER); ?>"
                               value="<?php echo esc_attr($number); ?>"
                               placeholder="584121234567" />
                        <p class="description">
                            <?php esc_html_e('Con prefijo de pais y solo digitos, sin +, espacios ni guiones. Ejemplo: 584121234567', 'rejamarca'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="tp-wa-message"><?php esc_html_e('Mensaje inicial', 'rejamarca'); ?></label>
                    </th>
                    <td>
                        <input type="text" class="large-text" id="tp-wa-message"
                               name="<?php echo esc_attr(OPT_MESSAGE); ?>"
                               value="<?php echo esc_attr($message); ?>" />
                        <p class="description">
                            <?php esc_html_e('Texto con el que se abre la conversacion.', 'rejamarca'); ?>
                        </p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

/**
 * URL de wa.me lista para usar, o cadena vacia si no procede mostrarla.
 */
function get_whatsapp_url(): string {
    if (! (bool) get_option(OPT_ENABLED, true)) {
        return '';
    }

    $number = sanitize_number(get_option(OPT_NUMBER, ''));

    if ('' === $number) {
        return '';
    }

    $url     = 'https://wa.me/' . $number;
    $message = trim((string) get_option(OPT_MESSAGE, ''));

    if ('' !== $message) {
        $url = add_query_arg('text', rawurlencode($message), $url);
    }

    /**
     * Permite alterar la URL final del boton de WhatsApp.
     */
    return (string) apply_filters('rejamarca_whatsapp_url', $url);
}

/**
 * Boton flotante en el pie de todas las paginas.
 */
function render_floating_button(): void {
    $url = get_whatsapp_url();

    if ('' === $url) {
        return;
    }

    $label = __('Escribenos por WhatsApp', 'rejamarca');
    ?>
    <a class="tp-wa" href="<?php echo esc_url($url); ?>"
       target="_blank" rel="noopener noreferrer"
       aria-label="<?php echo esc_attr($label); ?>">
        <svg class="tp-wa__icon" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true" focusable="false">
            <path fill="currentColor" d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.14-.14.3-.35.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.38-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35z"/>
            <path fill="currentColor" d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.87 9.87 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 1.82c2.16 0 4.19.84 5.72 2.37a8.03 8.03 0 0 1 2.37 5.72c0 4.46-3.63 8.09-8.1 8.09h-.01a8.2 8.2 0 0 1-4.17-1.14l-.3-.18-3.11.82.83-3.04-.2-.31a8.02 8.02 0 0 1-1.23-4.28c0-4.46 3.63-8.09 8.1-8.09z"/>
        </svg>
        <span class="tp-wa__text"><?php echo esc_html__('WhatsApp', 'rejamarca'); ?></span>
    </a>
    <?php
}
add_action('wp_footer', __NAMESPACE__ . '\\render_floating_button');
