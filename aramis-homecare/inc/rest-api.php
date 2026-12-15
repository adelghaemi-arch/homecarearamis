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

function aramis_api_resolve_article(string $identifier, string $requested_type = 'post', string $identifier_type = 'auto') {
    $allowed_types = ['post', 'page'];
    if (!in_array($requested_type, array_merge($allowed_types, ['any']), true)) {
        return new WP_Error('invalid_post_type', 'post_type must be post, page, or any.', ['status' => 400]);
    }
    if (!in_array($identifier_type, ['auto', 'id', 'slug'], true)) return new WP_Error('invalid_identifier_type', 'key_type must be id, slug, or auto.', ['status' => 400]);
    if ($identifier_type === 'id' && !ctype_digit($identifier)) return new WP_Error('invalid_identifier', 'A numeric post ID is required when key_type is id.', ['status' => 400]);
    if ($identifier_type === 'id' || ($identifier_type === 'auto' && ctype_digit($identifier))) {
        $post = get_post((int) $identifier);
        if (!$post || (!in_array($post->post_type, $allowed_types, true)) || ($requested_type !== 'any' && $post->post_type !== $requested_type)) {
            return new WP_Error('article_not_found', 'Article not found.', ['status' => 404]);
        }
        return $post;
    }
    $slug = sanitize_title(rawurldecode($identifier));
    if ($slug === '') return new WP_Error('invalid_identifier', 'A numeric post ID or non-empty slug is required.', ['status' => 400]);
    $types = $requested_type === 'any' ? $allowed_types : [$requested_type];
    $posts = get_posts([
        'name' => $slug,
        'post_type' => $types,
        'post_status' => ['publish', 'draft', 'pending', 'future', 'private', 'aramis_med_review'],
        'posts_per_page' => 3,
        'orderby' => 'ID',
        'order' => 'ASC',
    ]);
    if (!$posts) return new WP_Error('article_not_found', 'Article not found for the supplied slug.', ['status' => 404]);
    if (count($posts) > 1) return new WP_Error('ambiguous_slug', 'This slug matches more than one post type; request by numeric ID or specify post_type.', ['status' => 409]);
    return $posts[0];
}

function aramis_api_article_response(WP_Post $post): array {
    $payload = function_exists('aramis_article_transfer_fields') ? aramis_article_transfer_fields((int) $post->ID) : [];
    return [
        'id' => (int) $post->ID,
        'post_type' => (string) $post->post_type,
        'status' => (string) $post->post_status,
        'modified_gmt' => (string) $post->post_modified_gmt,
        'url' => (string) get_permalink($post->ID),
        'format' => 'aramis-article',
        'version' => 1,
        'fields' => $payload['fields'] ?? [],
    ];
}

function aramis_api_update_article(WP_REST_Request $request, WP_Post $post) {
    $body = $request->get_json_params();
    if (!is_array($body)) $body = $request->get_params();
    if (is_array($body) && isset($body['fields'])) $fields = $body['fields'];
    else {
        $fields = $body;
        if (is_array($fields)) foreach (['format', 'version', 'post_type', 'post_id', 'exported_at', 'id', 'identifier', 'key_type', 'status', 'modified_gmt', 'url', 'page', 'per_page'] as $envelope_key) unset($fields[$envelope_key]);
    }
    if (!is_array($fields)) return new WP_Error('invalid_fields', 'Request body must contain an object named fields.', ['status' => 400]);
    $allowed = ['title', 'slug', 'excerpt', 'content', 'seo_title', 'meta_description', 'focus_keyword', 'canonical_url', 'robots_directive', 'og_title', 'og_description', 'geo_primary_service', 'geo_target_area', 'geo_entity_name', 'geo_latitude', 'geo_longitude', 'tags', 'categories', 'featured_image'];
    $unknown = array_diff(array_keys($fields), $allowed);
    if ($unknown) return new WP_Error('unknown_fields', 'Unsupported article field(s): ' . implode(', ', array_map('sanitize_key', $unknown)), ['status' => 400]);
    if (!$fields) return new WP_Error('empty_update', 'At least one article field is required.', ['status' => 400]);
    if (strtoupper($request->get_method()) === 'PUT') {
        $missing = array_diff($allowed, array_keys($fields));
        if ($missing) return new WP_Error('incomplete_replacement', 'PUT requires every article field; use PATCH for partial updates. Missing: ' . implode(', ', $missing), ['status' => 400]);
    }
    foreach (['title', 'slug', 'excerpt', 'content', 'seo_title', 'meta_description', 'focus_keyword', 'canonical_url', 'robots_directive', 'og_title', 'og_description', 'geo_primary_service', 'geo_target_area', 'geo_entity_name', 'geo_latitude', 'geo_longitude'] as $key) {
        if (array_key_exists($key, $fields) && !is_string($fields[$key])) return new WP_Error('invalid_field_type', $key . ' must be a string.', ['status' => 400]);
    }
    foreach (['tags', 'categories'] as $key) {
        if (array_key_exists($key, $fields)) {
            if (!is_array($fields[$key]) || count($fields[$key]) > 100) return new WP_Error('invalid_taxonomy', $key . ' must be an array of at most 100 names.', ['status' => 400]);
            foreach ($fields[$key] as $name) if (!is_string($name) || strlen($name) > 200) return new WP_Error('invalid_taxonomy', $key . ' contains an invalid term name.', ['status' => 400]);
        }
    }
    if (array_key_exists('robots_directive', $fields) && !in_array($fields['robots_directive'], ['', 'index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow'], true)) return new WP_Error('invalid_robots', 'robots_directive is not supported.', ['status' => 400]);
    if (array_key_exists('canonical_url', $fields) && $fields['canonical_url'] !== '' && (!filter_var($fields['canonical_url'], FILTER_VALIDATE_URL) || !preg_match('#^https://#i', $fields['canonical_url']))) return new WP_Error('invalid_canonical', 'canonical_url must be empty or a valid HTTPS URL.', ['status' => 400]);
    if (array_key_exists('slug', $fields) && ($fields['slug'] === '' || sanitize_title($fields['slug']) !== $fields['slug'] || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $fields['slug']))) return new WP_Error('invalid_slug', 'slug must use lowercase English letters, numbers, and hyphens.', ['status' => 400]);
    if (array_key_exists('featured_image', $fields) && !is_null($fields['featured_image']) && (!is_array($fields['featured_image']) || !isset($fields['featured_image']['id'], $fields['featured_image']['url'], $fields['featured_image']['alt']) || !is_numeric($fields['featured_image']['id']) || !is_string($fields['featured_image']['url']) || !is_string($fields['featured_image']['alt']))) return new WP_Error('invalid_featured_image', 'featured_image must be null or an object with id, url, and alt.', ['status' => 400]);

    $current = aramis_api_article_response($post)['fields'];
    $latitude = array_key_exists('geo_latitude', $fields) ? ($fields['geo_latitude'] === '' ? null : (is_numeric($fields['geo_latitude']) ? (float) $fields['geo_latitude'] : null)) : (($current['geo_latitude'] ?? '') === '' ? null : (float) $current['geo_latitude']);
    $longitude = array_key_exists('geo_longitude', $fields) ? ($fields['geo_longitude'] === '' ? null : (is_numeric($fields['geo_longitude']) ? (float) $fields['geo_longitude'] : null)) : (($current['geo_longitude'] ?? '') === '' ? null : (float) $current['geo_longitude']);
    if ((array_key_exists('geo_latitude', $fields) && $fields['geo_latitude'] !== '' && $latitude === null) || (array_key_exists('geo_longitude', $fields) && $fields['geo_longitude'] !== '' && $longitude === null) || (($latitude !== null || $longitude !== null) && ($latitude === null || $longitude === null || $latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180))) return new WP_Error('invalid_geo_coordinates', 'Latitude and longitude must both be supplied and within valid ranges.', ['status' => 400]);
    if (array_key_exists('categories', $fields)) {
        foreach (array_values(array_unique(array_map('sanitize_text_field', $fields['categories']))) as $name) {
            $term = get_term_by('name', $name, 'category');
            if (!$term || is_wp_error($term)) return new WP_Error('category_not_found', 'Category does not exist: ' . $name, ['status' => 400]);
        }
    }
    $resolved_image_id = null;
    if (array_key_exists('featured_image', $fields) && is_array($fields['featured_image'])) {
        $image_url = esc_url_raw($fields['featured_image']['url']);
        $candidate_id = absint($fields['featured_image']['id']);
        if ($image_url && $candidate_id && get_post_type($candidate_id) === 'attachment' && (string) wp_get_attachment_url($candidate_id) === $image_url) $resolved_image_id = $candidate_id;
        else {
            $site_host = strtolower((string) wp_parse_url(home_url('/'), PHP_URL_HOST));
            if (!$image_url || strtolower((string) wp_parse_url($image_url, PHP_URL_HOST)) !== $site_host) return new WP_Error('external_featured_image', 'External images are not fetched by the API; upload the image to this site first.', ['status' => 400]);
            $resolved_image_id = (int) attachment_url_to_postid($image_url);
        }
        if (!$resolved_image_id || get_post_type($resolved_image_id) !== 'attachment') return new WP_Error('featured_image_not_found', 'The featured image is not present in this site media library.', ['status' => 400]);
    }

    $update = ['ID' => (int) $post->ID];
    if (array_key_exists('title', $fields)) $update['post_title'] = sanitize_text_field($fields['title']);
    if (array_key_exists('slug', $fields)) $update['post_name'] = sanitize_title($fields['slug']);
    if (array_key_exists('excerpt', $fields)) $update['post_excerpt'] = sanitize_textarea_field($fields['excerpt']);
    if (array_key_exists('content', $fields)) $update['post_content'] = wp_kses_post($fields['content']);
    $content_changed = isset($update['post_content']) && (string) $update['post_content'] !== (string) $post->post_content;
    $requires_review = $content_changed && $post->post_status === 'publish';
    if ($requires_review) $update['post_status'] = 'aramis_med_review';
    $update['post_modified'] = current_time('mysql');
    $update['post_modified_gmt'] = current_time('mysql', true);
    $result = wp_update_post(wp_slash($update), true);
    if (is_wp_error($result)) return $result;

    $text_fields = ['seo_title', 'meta_description', 'focus_keyword', 'canonical_url', 'robots_directive', 'og_title', 'og_description', 'geo_primary_service', 'geo_target_area', 'geo_entity_name', 'geo_latitude', 'geo_longitude'];
    foreach (array_intersect(array_keys($fields), $text_fields) as $key) {
        $value = $fields[$key];
        if (in_array($key, ['seo_title', 'focus_keyword', 'og_title', 'geo_primary_service', 'geo_target_area', 'geo_entity_name'], true)) $value = sanitize_text_field($value);
        elseif (in_array($key, ['meta_description', 'og_description'], true)) $value = sanitize_textarea_field($value);
        elseif ($key === 'canonical_url') $value = $value === '' ? '' : esc_url_raw($value);
        elseif (in_array($key, ['geo_latitude', 'geo_longitude'], true)) $value = $value === '' ? '' : (string) (float) $value;
        $meta_key = '_aramis_' . $key;
        if ($value === '') delete_post_meta($post->ID, $meta_key); else update_post_meta($post->ID, $meta_key, $value);
    }
    $plugin_pairs = ['seo_title' => ['_yoast_wpseo_title', 'rank_math_title'], 'meta_description' => ['_yoast_wpseo_metadesc', 'rank_math_description'], 'focus_keyword' => ['_yoast_wpseo_focuskw', 'rank_math_focus_keyword'], 'canonical_url' => ['_yoast_wpseo_canonical', 'rank_math_canonical_url'], 'og_title' => ['_yoast_wpseo_opengraph-title', 'rank_math_facebook_title'], 'og_description' => ['_yoast_wpseo_opengraph-description', 'rank_math_facebook_description']];
    foreach ($plugin_pairs as $key => $pair) if (array_key_exists($key, $fields)) foreach ([defined('WPSEO_VERSION') ? $pair[0] : '', defined('RANK_MATH_VERSION') ? $pair[1] : ''] as $meta_key) if ($meta_key) { $value = (string) get_post_meta($post->ID, '_aramis_' . $key, true); if ($value === '') delete_post_meta($post->ID, $meta_key); else update_post_meta($post->ID, $meta_key, $value); }
    if (array_key_exists('robots_directive', $fields)) {
        $robots = $fields['robots_directive'];
        if (defined('WPSEO_VERSION')) { if ($robots === '') { delete_post_meta($post->ID, '_yoast_wpseo_meta-robots-noindex'); delete_post_meta($post->ID, '_yoast_wpseo_meta-robots-nofollow'); } else { update_post_meta($post->ID, '_yoast_wpseo_meta-robots-noindex', strpos($robots, 'noindex') === 0 ? '1' : '0'); update_post_meta($post->ID, '_yoast_wpseo_meta-robots-nofollow', strpos($robots, 'nofollow') !== false ? '1' : '0'); } }
        if (defined('RANK_MATH_VERSION')) { $rank_robots = []; if (strpos($robots, 'noindex') === 0) $rank_robots[] = 'noindex'; if (strpos($robots, 'nofollow') !== false) $rank_robots[] = 'nofollow'; if ($rank_robots) update_post_meta($post->ID, 'rank_math_robots', $rank_robots); else delete_post_meta($post->ID, 'rank_math_robots'); }
    }
    foreach (['tags' => 'post_tag', 'categories' => 'category'] as $key => $taxonomy) if (array_key_exists($key, $fields)) {
        $names = array_values(array_unique(array_map('sanitize_text_field', $fields[$key])));
        if ($key === 'categories' && $names) { $ids = []; foreach ($names as $name) { $term = get_term_by('name', $name, 'category'); if ($term && !is_wp_error($term)) $ids[] = (int) $term->term_id; } $saved_terms = wp_set_post_terms($post->ID, $ids, 'category', false); }
        else $saved_terms = wp_set_post_terms($post->ID, $names, $taxonomy, false);
        if (is_wp_error($saved_terms)) return $saved_terms;
    }
    if (array_key_exists('featured_image', $fields)) {
        if ($resolved_image_id) set_post_thumbnail($post->ID, $resolved_image_id); else delete_post_thumbnail($post->ID);
        if ($resolved_image_id) { $alt = sanitize_text_field($fields['featured_image']['alt']); if ($alt === '') delete_post_meta($resolved_image_id, '_wp_attachment_image_alt'); else update_post_meta($resolved_image_id, '_wp_attachment_image_alt', $alt); }
    }
    if ($requires_review) update_post_meta($post->ID, '_aramis_med_ai_review_note', 'محتوای منتشرشده از طریق REST API ویرایش شد و برای بازبینی پزشکی در کارتابل قرار گرفت.');
    delete_post_meta($post->ID, '_aramis_ai_seo_score');
    delete_post_meta($post->ID, '_aramis_ai_seo_checked_gmt');
    if (function_exists('aramis_litespeed_purge_post')) aramis_litespeed_purge_post((int) $post->ID);
    return ['id' => (int) $post->ID, 'updated' => true, 'modified_gmt' => get_post_field('post_modified_gmt', $post->ID), 'status' => get_post_status($post->ID), 'url' => get_permalink($post->ID), 'review_required' => (bool) $requires_review, 'fields' => array_values(array_keys($fields))];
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
                'version'        => defined('ARAMIS_THEME_VERSION') ? ARAMIS_THEME_VERSION : '3.17.0',
                'release_date'   => '2026-11-29',
                'latest_changes' => [
                    'سایت‌مپ News فقط URL مقاله‌های منتشرشده در ۴۸ ساعت اخیر را نگه می‌دارد و URL قدیمی از آن حذف می‌شود.',
                    'ویرایش محتوای وردپرس اکنون بر override پوسته اولویت دارد؛ اصلاح خودکار SEO/GEO، امتیازدهی و purge کش LiteSpeed برای برگه‌ها و مقاله‌ها اضافه شد.',
                    'قالب برگه‌های عمومی به ساختار واکنش‌گرا و خواناتر ارتقا یافت؛ صفحهٔ درخواست فرم مشترک خود را حفظ می‌کند و صفحات utility CTA خدمات نمی‌گیرند.',
                    'SEO برگه‌ها از metadata صریح استفاده می‌کند و برای description خالی، از متن همان برگه fallback می‌سازد؛ URL و canonical تغییر نمی‌کنند.',
                    'برگهٔ ثبت درخواست خدمات با محتوای هدفمند SEO/GEO نمایش داده می‌شود و همان فرم مشترک صفحه اصلی را از template-part واحد می‌گیرد؛ نامک و canonical فعلی حفظ می‌شوند.',
                    'گزارش AI پاسخ‌های ساختاریافته را برای پیشنهادهای قابل‌اعمال بهتر می‌خواند؛ پیش/پس هر تغییر با انتخاب جداگانه نمایش می‌یابد و یافته‌های بدون تغییر امن برای اصلاح دستی مشخص می‌شوند.',
                    'هنگام تایید و انتشار مقاله توسط معاون درمان، تاریخ انتشار گذشته به زمان فعلی سایت تغییر می‌کند؛ تاریخ آینده حفظ می‌شود.',
                    'پشتیبانی از termهای متصل به custom post typeها در بازسازی taxonomy؛ termها و تخصیص‌های خارج از نوشته/برگه snapshot و حفظ می‌شوند.',
                    'رفع خطای Fatal در اعتبارسنجی بازسازی taxonomy و نمایش پیش‌اعتبارسنجی امن در پیشخوان.',
                    'افزودن ابزار پیش‌نمایش و بازسازی یک‌بارهٔ taxonomy در پیشخوان ابزارها، با اعتبارسنجی موجودی، snapshot خودکار و امکان بازگردانی.',
                    'افزودن endpoint فقط‌خواندنی /taxonomy/inventory برای دریافت تگ‌ها، دسته‌ها، ارتباط مقاله‌ها و متادیتای SEO آرشیوها؛ بدون متن مقاله یا کلید API.',
                    'افزودن API احرازشده برای فهرست صفحه‌بندی‌شدهٔ همه مقاله‌ها و فراخوانی/ویرایش کامل فیلدهای مقاله با شناسه یا اسلاگ؛ تغییر متن مقاله منتشرشده به بررسی پزشکی ارجاع می‌شود.',
                    'افزودن ورود و خروجی JSON کامل مقاله همراه با ویزارد پیش‌نمایش و انتخاب جداگانه فیلدها در ویرایشگر.',
                    'افزودن فیلدهای مستقیم SEO و GEO به ویرایشگر مقاله و برگه.',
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

    // 4. GET /content — Paginated list of articles; status=all includes editable non-trash statuses.
    register_rest_route('aramis/v1', '/content', [
        'methods' => 'GET',
        'permission_callback' => 'aramis_api_permission_check',
        'callback' => function (WP_REST_Request $request) {
            $raw_page = $request->get_param('page');
            $raw_per_page = $request->get_param('per_page');
            $raw_status = $request->get_param('status');
            if (($raw_page !== null && !is_scalar($raw_page)) || ($raw_per_page !== null && !is_scalar($raw_per_page)) || ($raw_status !== null && !is_string($raw_status))) return new WP_Error('invalid_query', 'page and per_page must be scalar values; status must be a string.', ['status' => 400]);
            $page = max(1, absint($raw_page ?: 1));
            $per_page = min(100, max(1, absint($raw_per_page ?: 50)));
            $status = sanitize_key((string) ($raw_status ?: 'publish'));
            $known_statuses = ['publish', 'draft', 'pending', 'future', 'private', 'aramis_med_review'];
            if (!in_array($status, array_merge(['all'], $known_statuses), true)) return new WP_Error('invalid_status', 'status must be publish, a supported post status, or all.', ['status' => 400]);
            $post_status = $status === 'all' ? $known_statuses : $status;
            $query = new WP_Query([
                'post_type' => 'post',
                'post_status' => $post_status,
                'posts_per_page' => $per_page,
                'paged' => $page,
                'orderby' => 'modified',
                'order' => 'DESC',
                'ignore_sticky_posts' => true,
                'no_found_rows' => false,
            ]);
            $news_posts = function_exists('aramis_get_news_sitemap_posts') ? aramis_get_news_sitemap_posts() : [];
            $news_ids = array_map(static function ($post) { return (int) $post->ID; }, $news_posts);
            $items = [];
            foreach ($query->posts as $post) {
                $items[] = [
                    'id' => (int) $post->ID,
                    'title' => (string) $post->post_title,
                    'slug' => (string) $post->post_name,
                    'status' => (string) $post->post_status,
                    'url' => (string) get_permalink($post->ID),
                    'modified_gmt' => (string) $post->post_modified_gmt,
                    'in_news_sitemap' => $post->post_status === 'publish' && in_array((int) $post->ID, $news_ids, true),
                    'item_endpoint' => rest_url('aramis/v1/content/item/' . rawurlencode((string) $post->ID)),
                ];
            }
            aramis_api_log_event($request->get_route(), 'GET', '200', 'Listed ' . count($items) . ' articles (page ' . $page . ')', sanitize_text_field((string) $request->get_header('X-Aramis-Caller')));
            return rest_ensure_response([
                'count' => count($items),
                'total' => (int) $query->found_posts,
                'page' => $page,
                'per_page' => $per_page,
                'total_pages' => (int) $query->max_num_pages,
                'news_sitemap_url' => home_url('/news-sitemap.xml'),
                'news_sitemap_note' => 'The Google News sitemap contains up to 50 published posts from the rolling previous 48 hours; older URLs are excluded. This API list is paginated and can include all supported post statuses.',
                'items' => $items,
            ]);
        },
    ]);

    // 5. GET /taxonomy/inventory — Read-only SEO-safe inventory for taxonomy review/migration.
    register_rest_route('aramis/v1', '/taxonomy/inventory', [
        'methods' => 'GET',
        'permission_callback' => 'aramis_api_permission_check',
        'callback' => function (WP_REST_Request $request) {
            $raw_page = $request->get_param('page');
            $raw_per_page = $request->get_param('per_page');
            if (($raw_page !== null && !is_scalar($raw_page)) || ($raw_per_page !== null && !is_scalar($raw_per_page))) return new WP_Error('invalid_query', 'page and per_page must be scalar values.', ['status' => 400]);
            $page = max(1, absint($raw_page ?: 1));
            $per_page = min(200, max(1, absint($raw_per_page ?: 100)));
            $term_seo_pattern = '/(seo|meta|canonical|robots|og|title|description|focus|keyword|noindex|schema|aioseo|rank_math|wpseo)/i';
            $wpseo_taxonomy_meta = get_option('wpseo_taxonomy_meta', []);
            if (!is_array($wpseo_taxonomy_meta)) $wpseo_taxonomy_meta = [];
            $terms = [];
            foreach (['category', 'post_tag'] as $taxonomy) {
                $taxonomy_terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]);
                if (is_wp_error($taxonomy_terms)) continue;
                foreach ($taxonomy_terms as $term) {
                    $seo_meta = [];
                    $term_meta = get_term_meta((int) $term->term_id);
                    foreach ($term_meta as $meta_key => $values) {
                        if (!preg_match($term_seo_pattern, (string) $meta_key)) continue;
                        $seo_meta[(string) $meta_key] = maybe_unserialize($values[0] ?? '');
                    }
                    $yoast_meta = $wpseo_taxonomy_meta[$taxonomy][(string) $term->term_id] ?? $wpseo_taxonomy_meta[$taxonomy][(int) $term->term_id] ?? [];
                    if (is_array($yoast_meta)) foreach ($yoast_meta as $meta_key => $value) if (preg_match($term_seo_pattern, (string) $meta_key)) $seo_meta['yoast_' . sanitize_key((string) $meta_key)] = $value;
                    $term_url = get_term_link($term);
                    $terms[] = [
                        'taxonomy' => $taxonomy,
                        'id' => (int) $term->term_id,
                        'name' => (string) $term->name,
                        'slug' => (string) $term->slug,
                        'description' => (string) $term->description,
                        'parent_id' => (int) $term->parent,
                        'count' => (int) $term->count,
                        'archive_url' => is_wp_error($term_url) ? '' : (string) $term_url,
                        'seo_meta' => $seo_meta,
                    ];
                }
            }
            $known_statuses = ['publish', 'draft', 'pending', 'future', 'private', 'aramis_med_review'];
            $query = new WP_Query([
                'post_type' => ['post', 'page'],
                'post_status' => $known_statuses,
                'posts_per_page' => $per_page,
                'paged' => $page,
                'orderby' => 'modified',
                'order' => 'DESC',
                'ignore_sticky_posts' => true,
                'no_found_rows' => false,
            ]);
            $news_posts = function_exists('aramis_get_news_sitemap_posts') ? aramis_get_news_sitemap_posts() : [];
            $news_ids = array_map(static function ($post) { return (int) $post->ID; }, $news_posts);
            $articles = [];
            foreach ($query->posts as $post) {
                $categories = wp_get_post_terms($post->ID, 'category', ['fields' => 'ids']);
                $tags = wp_get_post_terms($post->ID, 'post_tag', ['fields' => 'ids']);
                if (is_wp_error($categories)) $categories = [];
                if (is_wp_error($tags)) $tags = [];
                $seo_title = (string) get_post_meta($post->ID, '_aramis_seo_title', true);
                if ($seo_title === '') $seo_title = (string) (get_post_meta($post->ID, '_yoast_wpseo_title', true) ?: get_post_meta($post->ID, 'rank_math_title', true));
                $meta_description = (string) get_post_meta($post->ID, '_aramis_meta_description', true);
                if ($meta_description === '') $meta_description = (string) (get_post_meta($post->ID, '_yoast_wpseo_metadesc', true) ?: get_post_meta($post->ID, 'rank_math_description', true));
                $canonical = (string) get_post_meta($post->ID, '_aramis_canonical_url', true);
                if ($canonical === '') $canonical = (string) (get_post_meta($post->ID, '_yoast_wpseo_canonical', true) ?: get_post_meta($post->ID, 'rank_math_canonical_url', true));
                $robots = (string) get_post_meta($post->ID, '_aramis_robots_directive', true);
                if ($robots === '') {
                    $noindex = get_post_meta($post->ID, '_yoast_wpseo_meta-robots-noindex', true) === '1';
                    $nofollow = get_post_meta($post->ID, '_yoast_wpseo_meta-robots-nofollow', true) === '1';
                    $rank_robots = get_post_meta($post->ID, 'rank_math_robots', true);
                    if (is_array($rank_robots)) { $noindex = in_array('noindex', $rank_robots, true); $nofollow = in_array('nofollow', $rank_robots, true); }
                    if ($noindex || $nofollow) $robots = ($noindex ? 'noindex' : 'index') . ',' . ($nofollow ? 'nofollow' : 'follow');
                }
                $thumbnail_id = (int) get_post_thumbnail_id($post->ID);
                $articles[] = [
                    'id' => (int) $post->ID,
                    'post_type' => (string) $post->post_type,
                    'status' => (string) $post->post_status,
                    'title' => (string) $post->post_title,
                    'slug' => (string) $post->post_name,
                    'url' => (string) get_permalink($post->ID),
                    'modified_gmt' => (string) $post->post_modified_gmt,
                    'categories' => array_values(array_map('intval', $categories)),
                    'tags' => array_values(array_map('intval', $tags)),
                    'seo' => [
                        'seo_title' => $seo_title,
                        'meta_description' => $meta_description,
                        'focus_keyword' => (string) (get_post_meta($post->ID, '_aramis_focus_keyword', true) ?: get_post_meta($post->ID, '_yoast_wpseo_focuskw', true) ?: get_post_meta($post->ID, 'rank_math_focus_keyword', true)),
                        'canonical_url' => $canonical,
                        'og_title' => (string) (get_post_meta($post->ID, '_aramis_og_title', true) ?: get_post_meta($post->ID, '_yoast_wpseo_opengraph-title', true) ?: get_post_meta($post->ID, 'rank_math_facebook_title', true)),
                        'og_description' => (string) (get_post_meta($post->ID, '_aramis_og_description', true) ?: get_post_meta($post->ID, '_yoast_wpseo_opengraph-description', true) ?: get_post_meta($post->ID, 'rank_math_facebook_description', true)),
                        'robots_directive' => $robots,
                        'geo_primary_service' => (string) get_post_meta($post->ID, '_aramis_geo_primary_service', true),
                        'geo_target_area' => (string) get_post_meta($post->ID, '_aramis_geo_target_area', true),
                        'geo_entity_name' => (string) get_post_meta($post->ID, '_aramis_geo_entity_name', true),
                        'geo_latitude' => (string) get_post_meta($post->ID, '_aramis_geo_latitude', true),
                        'geo_longitude' => (string) get_post_meta($post->ID, '_aramis_geo_longitude', true),
                        'featured_image_alt' => $thumbnail_id ? (string) get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true) : '',
                    ],
                    'in_news_sitemap' => $post->post_type === 'post' && $post->post_status === 'publish' && in_array((int) $post->ID, $news_ids, true),
                ];
            }
            aramis_api_log_event($request->get_route(), 'GET', '200', 'Exported read-only taxonomy inventory page ' . $page, sanitize_text_field((string) $request->get_header('X-Aramis-Caller')));
            return rest_ensure_response([
                'format' => 'aramis-taxonomy-inventory',
                'version' => 1,
                'exported_at' => current_time('c'),
                'terms' => $terms,
                'articles' => $articles,
                'article_count' => (int) $query->found_posts,
                'page' => $page,
                'per_page' => $per_page,
                'total_pages' => (int) $query->max_num_pages,
                'note' => 'Read-only inventory. It contains taxonomy assignments and SEO metadata but never article body content or API credentials.',
            ]);
        },
    ]);

    // 6. GET/PATCH/PUT /content/item/{id-or-slug} — Full article retrieval and selective SEO/GEO update.
    register_rest_route('aramis/v1', '/content/item/(?P<identifier>[^/]+)', [
        [
            'methods' => 'GET',
            'permission_callback' => 'aramis_api_permission_check',
            'callback' => function (WP_REST_Request $request) {
                $identifier = (string) $request['identifier'];
                $raw_post_type = $request->get_param('post_type');
                $raw_key_type = $request->get_param('key_type');
                if (($raw_post_type !== null && !is_string($raw_post_type)) || ($raw_key_type !== null && !is_string($raw_key_type))) return new WP_Error('invalid_lookup', 'post_type and key_type must be strings.', ['status' => 400]);
                $post_type = sanitize_key((string) ($raw_post_type ?: 'post'));
                $key_type = sanitize_key((string) ($raw_key_type ?: 'auto'));
                $post = aramis_api_resolve_article($identifier, $post_type, $key_type);
                if (is_wp_error($post)) return $post;
                aramis_api_log_event($request->get_route(), 'GET', '200', 'Retrieved article #' . $post->ID, sanitize_text_field((string) $request->get_header('X-Aramis-Caller')));
                return rest_ensure_response(aramis_api_article_response($post));
            },
        ],
        [
            'methods' => ['PATCH', 'PUT'],
            'permission_callback' => 'aramis_api_permission_check',
            'callback' => function (WP_REST_Request $request) {
                $identifier = (string) $request['identifier'];
                $raw_post_type = $request->get_param('post_type');
                $raw_key_type = $request->get_param('key_type');
                if (($raw_post_type !== null && !is_string($raw_post_type)) || ($raw_key_type !== null && !is_string($raw_key_type))) return new WP_Error('invalid_lookup', 'post_type and key_type must be strings.', ['status' => 400]);
                $post_type = sanitize_key((string) ($raw_post_type ?: 'post'));
                $key_type = sanitize_key((string) ($raw_key_type ?: 'auto'));
                $post = aramis_api_resolve_article($identifier, $post_type, $key_type);
                if (is_wp_error($post)) return $post;
                $result = aramis_api_update_article($request, $post);
                if (is_wp_error($result)) return $result;
                aramis_api_log_event($request->get_route(), $request->get_method(), '200', 'Updated article #' . $post->ID . ' fields: ' . implode(',', $result['fields']), sanitize_text_field((string) $request->get_header('X-Aramis-Caller')));
                return rest_ensure_response($result);
            },
            'args' => [
                'identifier' => ['required' => true, 'type' => 'string'],
                'post_type' => ['required' => false, 'type' => 'string', 'enum' => ['post', 'page', 'any'], 'default' => 'post'],
                'key_type' => ['required' => false, 'type' => 'string', 'enum' => ['auto', 'id', 'slug'], 'default' => 'auto'],
            ],
        ],
    ]);

    // 7. POST /wp-json/aramis/v1/seo/fix-areas — Remove "ICU هوشمند" across all aramis_area posts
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
