<?php
/** One role-aware WordPress sidebar for Aramis theme tools. */
if (!defined('ABSPATH')) exit;

const ARAMIS_ADMIN_PARENT = 'aramis-settings';

function aramis_admin_landing(): void {
    if (current_user_can('manage_options')) {
        aramis_render_settings_page();
        return;
    }
    global $submenu;
    echo '<div class="wrap"><h1>آرامیس</h1><p>بخش‌های در دسترس شما:</p><ul>';
    foreach ($submenu[ARAMIS_ADMIN_PARENT] ?? [] as $item) {
        [$label, $cap, $slug] = $item;
        if ($slug === ARAMIS_ADMIN_PARENT || !current_user_can($cap)) continue;
        $url = str_contains($slug, '.php?') ? admin_url($slug)
            : add_query_arg('page', $slug, admin_url('admin.php'));
        echo '<li><a href="' . esc_url($url) . '">' . esc_html(wp_strip_all_tags($label)) . '</a></li>';
    }
    echo '</ul></div>';
}

// WordPress attaches custom post types at the normal admin_menu priority (10).
add_action('admin_menu', static function (): void {
    $has_access = current_user_can('manage_options') || aramis_content_json_has_access()
        || current_user_can('edit_aramis_leads') || current_user_can('aramis_med_approve')
        || current_user_can('aramis_view_oversight') || current_user_can('manage_categories');
    if (!$has_access) return;
    $label = current_user_can('manage_options') ? 'تنظیمات پوسته' : 'نمای کلی';
    add_menu_page('آرامیس', 'آرامیس', 'read', ARAMIS_ADMIN_PARENT, 'aramis_admin_landing',
        'dashicons-heart', 58);
    add_submenu_page(ARAMIS_ADMIN_PARENT, 'آرامیس', $label, 'read', ARAMIS_ADMIN_PARENT);

    $taxonomy = 'edit-tags.php?taxonomy=aramis_activity&post_type=aramis_profile';
    add_submenu_page(ARAMIS_ADMIN_PARENT, 'حوزه‌های فعالیت پزشکی', 'حوزه‌های فعالیت',
        'manage_categories', $taxonomy);
}, 5);

function aramis_admin_current_native_item(): string {
    $screen = get_current_screen();
    if (!$screen) return '';
    if ($screen->taxonomy === 'aramis_activity') return 'edit-tags.php?taxonomy=aramis_activity&post_type=aramis_profile';
    return in_array($screen->post_type, ['aramis_profile', 'aramis_team_member', 'aramis_lead', 'aramis_area'], true)
        && in_array($screen->base, ['post', 'edit'], true) ? 'edit.php?post_type=' . $screen->post_type : '';
}

add_filter('parent_file', static function ($main) {
    return aramis_admin_current_native_item() !== '' ? ARAMIS_ADMIN_PARENT : $main;
});
add_filter('submenu_file', static function ($current) {
    return aramis_admin_current_native_item() ?: $current;
});

// Preserve old bookmarks, deep links, and already-open forms after moving these screens.
add_action('init', static function (): void {
    if (!is_admin() || !is_user_logged_in()) return;
    global $pagenow;
    $value = $_GET['page'] ?? '';
    if (!is_string($value)) return;
    $page = wp_unslash($value);
    $allowed = [];
    if ($pagenow === 'tools.php') {
        $allowed = [
            'aramis-short-links' => ['tab','kind','code','saved','q','links_page','target','target_type','target_query'],
            'aramis-content-json' => ['post_id'],
            'aramis-taxonomy-migration' => ['aramis_taxonomy_notice','aramis_taxonomy_error'],
        ];
    } elseif ($pagenow === 'admin.php' && $page === 'aramis-theme-settings') {
        $allowed = ['aramis-theme-settings' => ['tab','aramis_msg']];
    }
    if (!isset($allowed[$page])) return;
    if ($page === 'aramis-content-json' ? !aramis_content_json_has_access() : !current_user_can('manage_options')) {
        wp_die('دسترسی ندارید.', '', ['response' => 403]);
    }
    $query = ['page' => $page === 'aramis-theme-settings' ? ARAMIS_ADMIN_PARENT : $page];
    foreach ($allowed[$page] as $key) {
        if (isset($_GET[$key]) && is_string($_GET[$key])) {
            $query[$key] = sanitize_text_field(wp_unslash($_GET[$key]));
        }
    }
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    // Keep an old POST body (e.g. JSON preview) intact, with its normal nonce guard at the new URL.
    wp_safe_redirect(add_query_arg($query, admin_url('admin.php')), $method === 'POST' ? 307 : 302);
    exit;
}, 99);

// Keep daily operations first and maintenance screens last.
add_action('admin_menu', static function (): void {
    global $submenu;
    if (empty($submenu[ARAMIS_ADMIN_PARENT])) return;
    $order = array_flip([
        ARAMIS_ADMIN_PARENT,
        'edit.php?post_type=aramis_lead',
        'edit.php?post_type=aramis_profile',
        'edit.php?post_type=aramis_team_member',
        'edit-tags.php?taxonomy=aramis_activity&post_type=aramis_profile',
        'edit.php?post_type=aramis_area',
        'aramis-short-links', 'aramis-content-json',
        'aramis-seo-analytics', 'aramis-ai-seo',
        'aramis-medical-dashboard-redirect', 'aramis-taxonomy-migration',
    ]);
    usort($submenu[ARAMIS_ADMIN_PARENT], static function (array $a, array $b) use ($order): int {
        return ($order[$a[2]] ?? PHP_INT_MAX) <=> ($order[$b[2]] ?? PHP_INT_MAX);
    });
}, 99);
