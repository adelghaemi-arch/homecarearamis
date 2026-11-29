<?php
if (!defined('ABSPATH')) {
    exit;
}

define('ARAMIS_THEME_VERSION', '1.0.0');

require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/leads.php';
require_once get_template_directory() . '/inc/areas-seo.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('vazirmatn-font', 'https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800;900&display=swap', [], null);
    wp_enqueue_style('leaflet-css', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', [], '1.9.4');
    wp_enqueue_style('aramis-style', get_stylesheet_uri(), ['vazirmatn-font'], ARAMIS_THEME_VERSION);

    wp_enqueue_script('leaflet-js', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', [], '1.9.4', true);
    wp_enqueue_script('aramis-main', get_template_directory_uri() . '/assets/js/aramis.js', ['leaflet-js'], ARAMIS_THEME_VERSION, true);

    wp_localize_script('aramis-main', 'AramisConfig', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('aramis_lead_nonce'),
    ]);
});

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
