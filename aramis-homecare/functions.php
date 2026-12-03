<?php
if (!defined('ABSPATH')) {
    exit;
}

define('ARAMIS_THEME_VERSION', '1.0.0');

require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/leads.php';
require_once get_template_directory() . '/inc/areas-seo.php';
require_once get_template_directory() . '/inc/seo-analytics.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
});

add_action('wp_enqueue_scripts', function () {
    $uri = get_template_directory_uri();
    wp_enqueue_style('vazirmatn-font', $uri . '/assets/fonts/vazirmatn.css', [], ARAMIS_THEME_VERSION);
    if (aramis_get_option('enable_map_picker')) {
        wp_enqueue_style('leaflet-css', $uri . '/assets/vendor/leaflet/leaflet.css', [], '1.9.4');
        wp_enqueue_script('leaflet-js', $uri . '/assets/vendor/leaflet/leaflet.js', [], '1.9.4', true);
    }
    wp_enqueue_style('aramis-style', get_stylesheet_uri(), ['vazirmatn-font'], ARAMIS_THEME_VERSION);

    $deps = aramis_get_option('enable_map_picker') ? ['leaflet-js'] : [];
    wp_enqueue_script('aramis-main', $uri . '/assets/js/aramis.js', $deps, ARAMIS_THEME_VERSION, true);

    wp_localize_script('aramis-main', 'AramisConfig', [
        'ajaxUrl'          => admin_url('admin-ajax.php'),
        'nonce'            => wp_create_nonce('aramis_lead_nonce'),
        'captchaThreshold' => (int) aramis_get_option('captcha_threshold'),
    ]);
});

// Prevent Elementor frontend JS/CSS conflicts (e.g. elementorFrontendConfig is not defined)
// on custom Aramis theme templates that do not use Elementor, while keeping inner Elementor pages intact
add_action('wp_enqueue_scripts', function () {
    if (is_front_page() || is_singular('aramis_area')) {
        $handles_js = [
            'elementor-frontend',
            'elementor-frontend-modules',
            'elementor-pro-frontend',
            'elementor-waypoints',
            'elementor-webpack-runtime',
            'elementor-pro-webpack-runtime',
        ];
        foreach ($handles_js as $h) {
            wp_dequeue_script($h);
            wp_deregister_script($h);
        }
        $handles_css = [
            'elementor-frontend',
            'elementor-pro',
            'elementor-icons',
            'elementor-animations',
        ];
        foreach ($handles_css as $h) {
            wp_dequeue_style($h);
        }
    }
}, 999);

// Output dynamic typography, colors, Custom CSS & Head/Body/Footer codes
add_action('wp_head', function () {
    $p   = esc_attr(aramis_get_option('primary_color') ?: '#0b6e75');
    $pd  = esc_attr(aramis_get_option('primary_dark') ?: '#074e53');
    $ff  = esc_attr(aramis_get_option('font_family') ?: 'Vazirmatn');
    $fs  = (int) (aramis_get_option('base_font_size') ?: 16);
    $lh  = esc_attr(aramis_get_option('line_height') ?: '1.85');
    $css = (string) aramis_get_option('custom_css');

    echo "<style id='aramis-dynamic-vars'>:root{--primary:{$p};--primary-dark:{$pd};}html{font-size:{$fs}px;}body{font-family:\"{$ff}\",system-ui,sans-serif;line-height:{$lh};}{$css}</style>\n";
    echo aramis_get_option('code_head');
}, 20);

add_action('wp_body_open', function () {
    echo aramis_get_option('code_body_open');
});

add_action('wp_footer', function () {
    echo aramis_get_option('code_footer');
}, 99);

function aramis_parse_lines(string $option_key): array {
    $raw = (string) aramis_get_option($option_key);
    return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
}

function aramis_parse_pairs(string $option_key): array {
    $pairs = [];
    foreach (aramis_parse_lines($option_key) as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        if (!empty($parts[0])) {
            $pairs[] = ['a' => $parts[0], 'b' => $parts[1] ?? ''];
        }
    }
    return $pairs;
}

/**
 * Parse Aparat videos configured in Settings
 */
function aramis_get_videos(): array {
    $raw   = (string) aramis_get_option('aparat_videos');
    $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw)));
    $items = [];
    foreach ($lines as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        $items[] = [
            'title' => $parts[0] ?? 'ویدئوی آرامیس',
            'url'   => $parts[1] ?? '',
        ];
    }
    return $items;
}

/**
 * Validate 2-digit + 1-digit Math CAPTCHA on public comments
 */
add_filter('preprocess_comment', function (array $commentdata): array {
    if (is_admin() || current_user_can('manage_options')) {
        return $commentdata;
    }
    $tok = sanitize_text_field(wp_unslash($_POST['aramis_cm_token'] ?? ''));
    $ans = trim(sanitize_text_field(wp_unslash($_POST['aramis_cm_answer'] ?? '')));
    $expected = $tok ? get_transient('aramis_cm_cap_' . $tok) : false;
    if ($expected === false || $ans !== (string) $expected) {
        wp_die('پاسخ سوال امنیتی (جمع عددی) اشتباه است. لطفاً به صفحه قبل برگردید و مجدداً تلاش کنید.', 'خطای سوال امنیتی', ['response' => 400, 'back_link' => true]);
    }
    delete_transient('aramis_cm_cap_' . $tok);
    return $commentdata;
});
