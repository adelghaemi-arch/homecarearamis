<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Secure Aramis REST API (/wp-json/aramis/v1/) with API Key authentication
 * and full persistent Audit Log in Aramis Settings Tab 7.
 */

function aramis_api_log_event(string $endpoint, string $method, string $status, string $summary, string $caller = '') {
    $logs = get_option('aramis_api_audit_log', []);
    if (!is_array($logs)) {
        $logs = [];
    }
    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
    array_unshift($logs, [
        'time'     => current_time('Y-m-d H:i:s'),
        'endpoint' => $endpoint,
        'method'   => $method,
        'status'   => $status,
        'caller'   => $caller ?: 'API Client',
        'ip'       => $ip,
        'summary'  => $summary,
    ]);
    $logs = array_slice($logs, 0, 100);
    update_option('aramis_api_audit_log', $logs, false);
}

function aramis_api_permission_check(WP_REST_Request $request) {
    $enabled = (int) aramis_get_option('aramis_api_enabled');
    $stored  = trim((string) aramis_get_option('aramis_api_key'));
    $caller  = sanitize_text_field((string) $request->get_header('X-Aramis-Caller'));

    if (!$enabled || $stored === '') {
        aramis_api_log_event($request->get_route(), $request->get_method(), '403', 'API disabled or key not configured', $caller);
        return new WP_Error('aramis_api_disabled', 'Aramis API is disabled.', ['status' => 403]);
    }

    $provided = trim((string) $request->get_header('X-Aramis-Api-Key'));
    if ($provided === '' && $request->get_param('api_key')) {
        $provided = trim((string) $request->get_param('api_key'));
    }

    if ($provided === '' || !hash_equals($stored, $provided)) {
        aramis_api_log_event($request->get_route(), $request->get_method(), '401', 'Invalid API Key', $caller);
        return new WP_Error('aramis_api_unauthorized', 'Invalid API Key.', ['status' => 401]);
    }

    return true;
}

add_action('rest_api_init', function () {
    // 0. Public GET /wp-json/aramis/v1/version — No API Key required, but respects Master API Kill-Switch
    register_rest_route('aramis/v1', '/version', [
        'methods'             => 'GET',
        'permission_callback' => function () {
            if (!(int) aramis_get_option('aramis_api_enabled')) {
                return new WP_Error('aramis_api_disabled', 'Aramis API is disabled.', ['status' => 403]);
            }
            return true;
        },
        'callback'            => function () {
            return rest_ensure_response([
                'theme'          => 'aramis-homecare',
                'version'        => defined('ARAMIS_THEME_VERSION') ? ARAMIS_THEME_VERSION : '3.7.0',
                'release_date'   => '2026-11-29',
                'latest_changes' => [
                    'افزودن دکمه بررسی یک‌کلیکی پیش از انتشار در ویرایشگر مقاله و برگه، همراه با ممیزی ریتم نگارش، خوانایی، نیت جست‌وجو، سئو، GEO، لینک‌های داخلی، دسته‌ها، تگ‌ها، اعتماد پزشکی و داده ساختاریافته.',
                    'نمایش گزارش وضعیت برای همه محورهای بازبینی و پیشنهادهای جداگانه قبل/بعد؛ اصلاحات فقط با انتخاب مدیر اعمال می‌شوند.',
                    'حفظ دسته‌ها و تگ‌های فعلی، قفل نسخه برای جلوگیری از اعمال پیشنهاد کهنه، و ارسال تغییر محتوای منتشرشده به بررسی دوباره معاونت درمان.',
                ],
            ]);
        },
    ]);

    // 1. GET /wp-json/aramis/v1/audit — Full SEO/GEO site audit
    register_rest_route('aramis/v1', '/audit', [
        'methods'             => 'GET',
        'permission_callback' => 'aramis_api_permission_check',
        'callback'            => function (WP_REST_Request $request) {
            $posts = get_posts([
                'post_type'      => ['post', 'page', 'aramis_area'],
                'post_status'    => ['publish', 'draft', 'pending', 'aramis_med_review'],
                'posts_per_page' => 200,
                'orderby'        => 'modified',
                'order'          => 'DESC',
            ]);
            $items = [];
            foreach ($posts as $p) {
                $slug = urldecode($p->post_name);
                $items[] = [
                    'id'              => $p->ID,
                    'type'            => $p->post_type,
                    'status'          => $p->post_status,
                    'title'           => $p->post_title,
                    'title_len'       => mb_strlen($p->post_title),
                    'slug'            => $slug,
                    'is_english_slug' => (bool) preg_match('/^[a-z0-9\-]+$/', $slug),
                    'url'             => get_permalink($p->ID),
                    'word_count'      => str_word_count(wp_strip_all_tags($p->post_content)),
                    'has_thumbnail'   => has_post_thumbnail($p->ID),
                    'med_reviewed_by' => get_post_meta($p->ID, '_aramis_med_reviewed_by', true),
                    'reject_note'     => get_post_meta($p->ID, '_aramis_med_reject_note', true),
                ];
            }
            $caller = sanitize_text_field((string) $request->get_header('X-Aramis-Caller'));
            aramis_api_log_event('/aramis/v1/audit', 'GET', '200', 'Audited ' . count($items) . ' items', $caller);
            return rest_ensure_response(['count' => count($items), 'items' => $items]);
        },
    ]);

    // 2. POST /wp-json/aramis/v1/content/create — Create new content into aramis_med_review
    register_rest_route('aramis/v1', '/content/create', [
        'methods'             => 'POST',
        'permission_callback' => 'aramis_api_permission_check',
        'callback'            => function (WP_REST_Request $request) {
            $title   = sanitize_text_field((string) $request->get_param('title'));
            $slug    = sanitize_title((string) $request->get_param('slug'));
            $content = wp_kses_post((string) $request->get_param('content'));
            $excerpt = sanitize_textarea_field((string) $request->get_param('excerpt'));
            $type    = in_array($request->get_param('post_type'), ['post', 'page', 'aramis_area'], true) ? $request->get_param('post_type') : 'post';
            $status  = in_array($request->get_param('status'), ['aramis_med_review', 'draft'], true) ? $request->get_param('status') : 'aramis_med_review';

            if ($title === '' || $content === '') {
                return new WP_Error('missing_fields', 'title and content are required.', ['status' => 400]);
            }
            if ($slug === '' || !preg_match('/^[a-z0-9\-]+$/', $slug)) {
                return new WP_Error('invalid_slug', 'slug must be lowercase English letters, numbers, and hyphens only.', ['status' => 400]);
            }

            $pid = wp_insert_post([
                'post_title'   => $title,
                'post_name'    => $slug,
                'post_content' => $content,
                'post_excerpt' => $excerpt,
                'post_type'    => $type,
                'post_status'  => $status,
            ], true);

            if (is_wp_error($pid)) {
                return $pid;
            }
            $tags = $request->get_param('tags');
            if (is_array($tags) && $type === 'post') {
                wp_set_post_tags($pid, array_map('sanitize_text_field', $tags));
            }

            $caller = sanitize_text_field((string) $request->get_header('X-Aramis-Caller'));
            aramis_api_log_event('/aramis/v1/content/create', 'POST', '201', "Created #{$pid} ({$slug}) -> {$status}", $caller);
            return rest_ensure_response(['id' => $pid, 'status' => $status, 'slug' => $slug, 'dashboard_url' => home_url('/?aramis_medical_dashboard=1&tab=pending&view=' . $pid)]);
        },
    ]);

    // 3. POST /wp-json/aramis/v1/content/update — Update existing post/page/area
    register_rest_route('aramis/v1', '/content/update', [
        'methods'             => 'POST',
        'permission_callback' => 'aramis_api_permission_check',
        'callback'            => function (WP_REST_Request $request) {
            $pid = (int) $request->get_param('id');
            if (!$pid || !get_post($pid)) {
                return new WP_Error('not_found', 'Post not found.', ['status' => 404]);
            }
            $update = ['ID' => $pid];
            if ($request->get_param('title') !== null) {
                $update['post_title'] = sanitize_text_field((string) $request->get_param('title'));
            }
            if ($request->get_param('slug') !== null) {
                $slug = sanitize_title((string) $request->get_param('slug'));
                if (!preg_match('/^[a-z0-9\-]+$/', $slug)) {
                    return new WP_Error('invalid_slug', 'slug must be English lowercase with hyphens.', ['status' => 400]);
                }
                $update['post_name'] = $slug;
            }
            if ($request->get_param('content') !== null) {
                $update['post_content'] = wp_kses_post((string) $request->get_param('content'));
            }
            if ($request->get_param('excerpt') !== null) {
                $update['post_excerpt'] = sanitize_textarea_field((string) $request->get_param('excerpt'));
            }
            if (in_array($request->get_param('status'), ['aramis_med_review', 'draft', 'publish'], true)) {
                $update['post_status'] = $request->get_param('status');
            }
            $res = wp_update_post($update, true);
            if (is_wp_error($res)) {
                return $res;
            }
            $caller = sanitize_text_field((string) $request->get_header('X-Aramis-Caller'));
            aramis_api_log_event('/aramis/v1/content/update', 'POST', '200', "Updated #{$pid}", $caller);
            return rest_ensure_response(['id' => $pid, 'updated' => true, 'url' => get_permalink($pid)]);
        },
    ]);

    // 4. POST /wp-json/aramis/v1/seo/fix-areas — Remove "ICU هوشمند" across all aramis_area posts
    register_rest_route('aramis/v1', '/seo/fix-areas', [
        'methods'             => 'POST',
        'permission_callback' => 'aramis_api_permission_check',
        'callback'            => function (WP_REST_Request $request) {
            $areas = get_posts(['post_type' => 'aramis_area', 'post_status' => 'any', 'posts_per_page' => 100]);
            $fixed = 0;
            foreach ($areas as $a) {
                $new_content = str_replace('ICU هوشمند', 'ICU', $a->post_content);
                if ($new_content !== $a->post_content) {
                    wp_update_post(['ID' => $a->ID, 'post_content' => $new_content]);
                    $fixed++;
                }
            }
            $caller = sanitize_text_field((string) $request->get_header('X-Aramis-Caller'));
            aramis_api_log_event('/aramis/v1/seo/fix-areas', 'POST', '200', "Fixed {$fixed} area pages", $caller);
            return rest_ensure_response(['fixed' => $fixed]);
        },
    ]);
});
