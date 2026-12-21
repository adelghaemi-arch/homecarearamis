<?php
if (!defined('ABSPATH')) {
    exit;
}

define('ARAMIS_THEME_VERSION', '3.18.0');

require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/page-content.php';
require_once get_template_directory() . '/inc/appearance.php';
require_once get_template_directory() . '/inc/leads.php';
require_once get_template_directory() . '/inc/areas-seo.php';
require_once get_template_directory() . '/inc/clinic-directory.php';
require_once get_template_directory() . '/inc/internal-team.php';
require_once get_template_directory() . '/inc/medical-activity.php';
require_once get_template_directory() . '/inc/clinician-recruitment.php';
require_once get_template_directory() . '/inc/seo-analytics.php';
require_once get_template_directory() . '/inc/ai-seo.php';
require_once get_template_directory() . '/inc/content-json.php';
require_once get_template_directory() . '/inc/short-links.php';
require_once get_template_directory() . '/inc/medical-governance.php';
require_once get_template_directory() . '/inc/sections.php';
require_once get_template_directory() . '/inc/rest-api.php';
require_once get_template_directory() . '/inc/backup-import.php';
require_once get_template_directory() . '/inc/taxonomy-migration.php';
require_once get_template_directory() . '/inc/security-hardening.php';
require_once get_template_directory() . '/inc/admin-menu.php';

/** Purge a single post/page from LiteSpeed Cache when its saved content or metadata changes. */
function aramis_litespeed_purge_post(int $post_id): void {
    if ($post_id <= 0 || wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) return;
    $post = get_post($post_id);
    if (!$post || !in_array($post->post_type, ['post', 'page'], true)) return;
    do_action('litespeed_purge_post', $post_id);
}

add_action('save_post', function ($post_id, $post, $update) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!$post instanceof WP_Post || !in_array($post->post_type, ['post', 'page'], true)) return;
    delete_post_meta((int) $post_id, '_aramis_ai_seo_score');
    delete_post_meta((int) $post_id, '_aramis_ai_seo_checked_gmt');
    aramis_litespeed_purge_post((int) $post_id);
}, 999, 3);

add_action('update_option_aramis_theme_options', function ($old, $new): void {
    $old = is_array($old) ? $old : [];
    $new = is_array($new) ? $new : [];
    if (($old['b2b_catalog_url'] ?? '') !== ($new['b2b_catalog_url'] ?? '')) {
        do_action('litespeed_purge_url', home_url('/'));
    }
}, 10, 2);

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
        'referralUrl'      => function_exists('aramis_referral_active') && aramis_referral_active() ? aramis_referral_url() : '',
        'referralNewTab'   => (int) aramis_get_option('referral_new_tab'),
    ]);
});

add_filter('script_loader_tag', static function ($tag, $handle) {
    if (!in_array($handle, ['aramis-main', 'leaflet-js'], true)) {
        return $tag;
    }
    if (strpos($tag, 'data-no-defer') === false) {
        $tag = str_replace('<script ', '<script data-no-defer="1" data-no-optimize="1" ', $tag);
    }
    return $tag;
}, 10, 2);

add_filter('litespeed_optm_js_defer_exc', static function ($excludes) {
    $excludes   = is_array($excludes) ? $excludes : [];
    $excludes[] = 'aramis.js';
    $excludes[] = 'AramisConfig';
    $excludes[] = 'leaflet.js';
    return $excludes;
});

add_filter('litespeed_optimize_js_excludes', static function ($excludes) {
    $excludes   = is_array($excludes) ? $excludes : [];
    $excludes[] = 'aramis.js';
    $excludes[] = 'AramisConfig';
    return $excludes;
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

// Palette + typography CSS now lives in inc/appearance.php (aramis_print_dynamic_css).
// Only the raw <head> code field is printed here.
add_action('wp_head', function () {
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

/**
 * Custom Login URL & wp-admin/wp-login.php Protection (100% compatible with dispatcher SMS lead redirects)
 */
function aramis_get_custom_login_slug(): string {
    $slug = sanitize_title((string) aramis_get_option('custom_login_slug'));
    if (!$slug || in_array($slug, ['wp-admin', 'wp-login', 'admin', 'login'], true)) {
        return '';
    }
    return $slug;
}

add_filter('login_url', function (string $login_url, string $redirect = '', bool $force_reauth = false): string {
    $slug = aramis_get_custom_login_slug();
    if (!$slug) {
        return $login_url;
    }
    $url = home_url('/' . $slug . '/');
    if ($redirect !== '') {
        $url = add_query_arg('redirect_to', urlencode($redirect), $url);
    }
    if ($force_reauth) {
        $url = add_query_arg('reauth', '1', $url);
    }
    return $url;
}, 10, 3);

add_filter('site_url', function (string $url, string $path, ?string $scheme): string {
    $slug = aramis_get_custom_login_slug();
    if ($slug && strpos($path, 'wp-login.php') === 0) {
        $query = wp_parse_url($url, PHP_URL_QUERY);
        $new   = home_url('/' . $slug . '/');
        return $query ? $new . '?' . $query : $new;
    }
    return $url;
}, 10, 3);

add_action('init', function () {
    $slug = aramis_get_custom_login_slug();
    if (!$slug) {
        return;
    }
    $req_path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');

    // 1. Serve WordPress login natively on /{custom_login_slug}
    if ($req_path === $slug) {
        define('ARAMIS_CUSTOM_LOGIN_ACTIVE', true);
        global $pagenow, $error, $interim_login, $action, $user_login;
        $pagenow = 'wp-login.php';
        require_once ABSPATH . 'wp-login.php';
        exit;
    }

    // 2. Redirect direct access to wp-login.php for logged-out visitors to homepage (except logout/postpass)
    $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $act    = $_REQUEST['action'] ?? '';
    if ($script === 'wp-login.php' && !defined('ARAMIS_CUSTOM_LOGIN_ACTIVE') && !in_array($act, ['logout', 'postpass'], true)) {
        wp_safe_redirect(home_url('/'));
        exit;
    }

    // 3. Redirect direct access to /wp-admin for logged-out visitors to homepage (allow admin-ajax.php & admin-post.php)
    if (is_admin() && !is_user_logged_in() && !wp_doing_ajax() && $script !== 'admin-post.php') {
        wp_safe_redirect(home_url('/'));
        exit;
    }
}, 1);

/**
 * Make comment email optional (replaced by optional mobile phone) and save mobile phone as private comment meta
 */
add_filter('pre_option_require_name_email', '__return_zero');

add_action('comment_post', function (int $comment_id) {
    if (!empty($_POST['aramis_cm_phone'])) {
        $phone = sanitize_text_field(wp_unslash($_POST['aramis_cm_phone']));
        add_comment_meta($comment_id, '_aramis_cm_phone', $phone, true);
    }
});

/**
 * Google Discover 1200x675 Featured Image Engine (auto-upscales images <1200px cleanly)
 */
add_action('after_setup_theme', function () {
    add_image_size('aramis-discover', 1200, 675, true);
}, 20);

add_filter('image_resize_dimensions', function ($default, $orig_w, $orig_h, $new_w, $new_h, $crop) {
    if (!$crop || (int) $new_w !== 1200 || (int) $new_h !== 675) {
        return $default;
    }
    if ($orig_w >= 1200 && $orig_h >= 675) {
        return $default;
    }
    $size_ratio = max($new_w / max(1, $orig_w), $new_h / max(1, $orig_h));
    $crop_w     = (int) round($new_w / $size_ratio);
    $crop_h     = (int) round($new_h / $size_ratio);
    $s_x        = (int) floor(($orig_w - $crop_w) / 2);
    $s_y        = (int) floor(($orig_h - $crop_h) / 2);
    return [0, 0, $s_x, $s_y, (int) $new_w, (int) $new_h, $crop_w, $crop_h];
}, 10, 6);

function aramis_regenerate_discover_thumbnails(): int {
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $posts = get_posts([
        'post_type'   => ['post', 'page', 'aramis_area'],
        'post_status' => 'publish',
        'numberposts' => -1,
    ]);
    $count = 0;
    foreach ($posts as $p) {
        $thumb_id = get_post_thumbnail_id($p->ID);
        if (!$thumb_id) {
            continue;
        }
        $file = get_attached_file($thumb_id);
        if ($file && file_exists($file)) {
            $meta = wp_generate_attachment_metadata($thumb_id, $file);
            if (!is_wp_error($meta) && !empty($meta)) {
                wp_update_attachment_metadata($thumb_id, $meta);
                $count++;
            }
        }
    }
    return $count;
}

// Favicon / Apple Touch Icon / PWA manifest now live in inc/appearance.php
// (aramis_site_icon_url() chain: custom icon → WordPress Site Icon → logo → bundled Aramis mark).
