<?php
/**
 * Plugin Name: Karlflow Widget
 * Plugin URI: https://www.karlflow.fr
 * Description: Injecte automatiquement le widget Karlflow generique sur le site.
 * Version: 0.3.1
 * Author: Karlflow
 * Author URI: https://www.karlflow.fr
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: karlflow-widget
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

define('KARLFLOW_WIDGET_BASE_URL_OPTION', 'karlflow_widget_base_url');
define('KARLFLOW_WIDGET_DEFAULT_BASE_URL', 'https://www.karlflow.fr');
define('KARLFLOW_WIDGET_VERSION', '0.3.1');

function karlflow_widget_sanitize_base_url($value): string
{
    $raw = trim((string) $value);
    if ($raw === '') {
        return KARLFLOW_WIDGET_DEFAULT_BASE_URL;
    }

    $url = esc_url_raw($raw, ['http', 'https']);
    if ($url === '') {
        return KARLFLOW_WIDGET_DEFAULT_BASE_URL;
    }

    return untrailingslashit($url);
}

function karlflow_widget_register_settings(): void
{
    register_setting('karlflow_widget_settings_group', KARLFLOW_WIDGET_BASE_URL_OPTION, [
        'type' => 'string',
        'sanitize_callback' => 'karlflow_widget_sanitize_base_url',
        'default' => KARLFLOW_WIDGET_DEFAULT_BASE_URL,
    ]);
}
add_action('admin_init', 'karlflow_widget_register_settings');

function karlflow_widget_add_menu_page(): void
{
    add_options_page(
        __('Karlflow Widget', 'karlflow-widget'),
        __('Karlflow Widget', 'karlflow-widget'),
        'manage_options',
        'karlflow-widget',
        'karlflow_widget_render_settings_page'
    );
}
add_action('admin_menu', 'karlflow_widget_add_menu_page');

function karlflow_widget_render_settings_page(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $base_url = (string) get_option(KARLFLOW_WIDGET_BASE_URL_OPTION, KARLFLOW_WIDGET_DEFAULT_BASE_URL);
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Karlflow Widget', 'karlflow-widget'); ?></h1>
        <p>
            <?php esc_html_e("Le plugin injecte automatiquement le widget Karlflow generique. Aucun token artisan n'est necessaire dans WordPress.", 'karlflow-widget'); ?>
        </p>
        <p>
            <?php esc_html_e('Pour que le widget fonctionne, le domaine de ce site doit etre renseigne dans Karlflow.', 'karlflow-widget'); ?>
        </p>

        <form method="post" action="options.php">
            <?php settings_fields('karlflow_widget_settings_group'); ?>

            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">
                        <label for="karlflow_widget_base_url"><?php esc_html_e('URL Karlflow', 'karlflow-widget'); ?></label>
                    </th>
                    <td>
                        <input
                            type="url"
                            id="karlflow_widget_base_url"
                            name="<?php echo esc_attr(KARLFLOW_WIDGET_BASE_URL_OPTION); ?>"
                            value="<?php echo esc_attr($base_url); ?>"
                            class="regular-text"
                        />
                        <p class="description">
                            <?php
                            printf(
                                /* translators: %s: Default URL value. */
                                esc_html__('Par defaut : %s. Ne modifiez ce champ que si Karlflow vous le demande.', 'karlflow-widget'),
                                esc_html(KARLFLOW_WIDGET_DEFAULT_BASE_URL)
                            );
                            ?>
                        </p>
                    </td>
                </tr>
            </table>

            <?php submit_button(__('Enregistrer', 'karlflow-widget')); ?>
        </form>
    </div>
    <?php
}

function karlflow_widget_enqueue_script(): void
{
    if (is_admin()) {
        return;
    }

    $base_url = (string) get_option(KARLFLOW_WIDGET_BASE_URL_OPTION, KARLFLOW_WIDGET_DEFAULT_BASE_URL);
    $base_url = karlflow_widget_sanitize_base_url($base_url);
    $script_src = $base_url . '/widget/chatbot.js';

    wp_register_script(
        'karlflow-widget-loader',
        esc_url($script_src),
        [],
        KARLFLOW_WIDGET_VERSION,
        true
    );
    wp_add_inline_script(
        'karlflow-widget-loader',
        'window.KarlFlowConfig = { autoResolve: true, baseUrl: ' . wp_json_encode($base_url) . ' };',
        'before'
    );
    wp_enqueue_script('karlflow-widget-loader');
}
add_action('wp_enqueue_scripts', 'karlflow_widget_enqueue_script');
