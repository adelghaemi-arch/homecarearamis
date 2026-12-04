<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Full Settings JSON Export/Import & Articles + Images + SEO/GEO/Medical Metadata ZIP Package Export/Import.
 */

// 1. Export Settings JSON
add_action('admin_post_aramis_export_settings', function () {
    if (!current_user_can('manage_options')) {
        wp_die('عدم دسترسی', 403);
    }
    check_admin_referer('aramis_backup_action');

    $payload = [
        'type'        => 'aramis_theme_settings',
        'version'     => defined('ARAMIS_THEME_VERSION') ? ARAMIS_THEME_VERSION : '2.6.0',
        'exported_at' => current_time('c'),
        'site_url'    => home_url('/'),
        'options'     => array_merge(aramis_default_options(), (array) get_option('aramis_theme_options', [])),
    ];

    $filename = 'aramis-settings-' . date('Y-m-d-His') . '.json';
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo wp_json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
});

// 2. Import Settings JSON
add_action('admin_post_aramis_import_settings', function () {
    if (!current_user_can('manage_options')) {
        wp_die('عدم دسترسی', 403);
    }
    check_admin_referer('aramis_backup_action');

    $redirect = admin_url('admin.php?page=aramis-theme-settings&tab=backup');
    if (empty($_FILES['settings_json']['tmp_name'])) {
        wp_safe_redirect(add_query_arg('aramis_msg', rawurlencode('لطفاً فایل JSON تنظیمات را انتخاب کنید.'), $redirect));
        exit;
    }

    $raw  = file_get_contents($_FILES['settings_json']['tmp_name']);
    $data = json_decode((string) $raw, true);
    if (!is_array($data) || empty($data['options']) || !is_array($data['options'])) {
        wp_safe_redirect(add_query_arg('aramis_msg', rawurlencode('ساختار فایل JSON معتبر نیست.'), $redirect));
        exit;
    }

    $sanitized = aramis_sanitize_options($data['options']);
    update_option('aramis_theme_options', $sanitized);
    wp_safe_redirect(add_query_arg('aramis_msg', rawurlencode('✅ تمام تنظیمات قالب آرامیس با موفقیت از فایل JSON وارد و ذخیره شد.'), $redirect));
    exit;
});

// 3. Export Articles + Areas + Images + SEO/GEO/Medical Meta as ZIP
add_action('admin_post_aramis_export_content_zip', function () {
    if (!current_user_can('manage_options')) {
        wp_die('عدم دسترسی', 403);
    }
    check_admin_referer('aramis_backup_action');

    if (!class_exists('ZipArchive')) {
        wp_die('افزونه PHP ZipArchive روی سرور فعال نیست.');
    }

    $posts = get_posts([
        'post_type'      => ['post', 'aramis_area'],
        'post_status'    => ['publish', 'draft', 'pending', 'aramis_med_review'],
        'posts_per_page' => -1,
        'orderby'        => 'ID',
        'order'          => 'ASC',
    ]);

    $tmp_zip = wp_tempnam('aramis-content-package.zip');
    $zip     = new ZipArchive();
    if ($zip->open($tmp_zip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        wp_die('خطا در ساخت فایل ZIP.');
    }

    $items = [];
    foreach ($posts as $p) {
        $all_meta = get_post_meta($p->ID);
        $seo_meta = [];
        foreach ($all_meta as $mk => $mv) {
            if (
                strpos($mk, '_aramis_') === 0 ||
                strpos($mk, '_yoast_wpseo_') === 0 ||
                strpos($mk, 'rank_math_') === 0 ||
                strpos($mk, '_aioseo_') === 0
            ) {
                $seo_meta[$mk] = maybe_unserialize($mv[0] ?? '');
            }
        }

        $thumb_rel = '';
        $thumb_id  = get_post_thumbnail_id($p->ID);
        if ($thumb_id) {
            $file_path = get_attached_file($thumb_id);
            if ($file_path && file_exists($file_path)) {
                $base = $p->ID . '-' . basename($file_path);
                $thumb_rel = 'images/' . $base;
                $zip->addFile($file_path, $thumb_rel);
            }
        }

        // Also package all inline images inside post_content from wp-content/uploads/
        $inline_map = [];
        $upload_dir = wp_upload_dir();
        $base_url   = trailingslashit($upload_dir['baseurl']);
        $base_dir   = trailingslashit($upload_dir['basedir']);
        if (preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $p->post_content, $m)) {
            foreach (array_unique($m[1]) as $img_url) {
                $decoded_url = rawurldecode($img_url);
                $pos = strpos($decoded_url, '/wp-content/uploads/');
                if ($pos !== false) {
                    $rel_upload = ltrim(substr($decoded_url, $pos + strlen('/wp-content/uploads/')), '/');
                    $local_file = $base_dir . $rel_upload;
                    if (file_exists($local_file) && is_file($local_file)) {
                        $zip_key = 'inline_images/' . substr(md5($rel_upload), 0, 10) . '-' . basename($local_file);
                        if ($zip->locateName($zip_key) === false) {
                            $zip->addFile($local_file, $zip_key);
                        }
                        $inline_map[$img_url] = $zip_key;
                    }
                }
            }
        }

        $cats = ($p->post_type === 'post') ? wp_get_post_terms($p->ID, 'category', ['fields' => 'names']) : [];
        $tags = ($p->post_type === 'post') ? wp_get_post_terms($p->ID, 'post_tag', ['fields' => 'names']) : [];

        $items[] = [
            'post_type'      => $p->post_type,
            'post_status'    => $p->post_status,
            'post_title'     => $p->post_title,
            'post_name'      => urldecode($p->post_name),
            'post_date'      => $p->post_date,
            'post_excerpt'   => $p->post_excerpt,
            'post_content'   => $p->post_content,
            'categories'     => is_array($cats) ? $cats : [],
            'tags'           => is_array($tags) ? $tags : [],
            'meta'           => $seo_meta,
            'thumbnail_file' => $thumb_rel,
            'inline_images'  => $inline_map,
        ];
    }

    $manifest = [
        'type'        => 'aramis_content_package',
        'version'     => defined('ARAMIS_THEME_VERSION') ? ARAMIS_THEME_VERSION : '2.6.0',
        'exported_at' => current_time('c'),
        'count'       => count($items),
        'items'       => $items,
    ];
    $zip->addFromString('manifest.json', wp_json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
    $zip->close();

    $filename = 'aramis-content-package-' . date('Y-m-d-His') . '.zip';
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($tmp_zip));
    readfile($tmp_zip);
    @unlink($tmp_zip);
    exit;
});

// 4. Import Articles + Areas + Images + SEO/GEO/Medical Meta from ZIP with Duplicate Handling
add_action('admin_post_aramis_import_content_zip', function () {
    if (!current_user_can('manage_options')) {
        wp_die('عدم دسترسی', 403);
    }
    check_admin_referer('aramis_backup_action');

    $redirect = admin_url('admin.php?page=aramis-theme-settings&tab=backup');
    if (!class_exists('ZipArchive') || empty($_FILES['content_zip']['tmp_name'])) {
        wp_safe_redirect(add_query_arg('aramis_msg', rawurlencode('لطفاً فایل ZIP معتبر انتخاب کنید.'), $redirect));
        exit;
    }

    $dup_mode = isset($_POST['duplicate_mode']) ? sanitize_key($_POST['duplicate_mode']) : 'skip';
    if (!in_array($dup_mode, ['skip', 'overwrite', 'duplicate'], true)) {
        $dup_mode = 'skip';
    }

    $zip = new ZipArchive();
    if ($zip->open($_FILES['content_zip']['tmp_name']) !== true) {
        wp_safe_redirect(add_query_arg('aramis_msg', rawurlencode('خطا در باز کردن فایل ZIP.'), $redirect));
        exit;
    }

    $manifest_raw = $zip->getFromName('manifest.json');
    $manifest     = json_decode((string) $manifest_raw, true);
    if (!is_array($manifest) || empty($manifest['items']) || !is_array($manifest['items'])) {
        $zip->close();
        wp_safe_redirect(add_query_arg('aramis_msg', rawurlencode('فایل manifest.json داخل ZIP یافت نشد یا معتبر نیست.'), $redirect));
        exit;
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';

    $created = 0;
    $updated = 0;
    $skipped = 0;
    $images  = 0;

    foreach ($manifest['items'] as $item) {
        $ptype = in_array($item['post_type'] ?? '', ['post', 'aramis_area'], true) ? $item['post_type'] : 'post';
        $slug  = sanitize_title((string) ($item['post_name'] ?? ''));
        $title = sanitize_text_field((string) ($item['post_title'] ?? ''));
        if ($title === '') {
            continue;
        }

        // Duplicate detection by slug + post_type
        $existing = null;
        if ($slug !== '') {
            $found = get_posts([
                'name'           => $slug,
                'post_type'      => $ptype,
                'post_status'    => ['publish', 'draft', 'pending', 'aramis_med_review'],
                'posts_per_page' => 1,
            ]);
            if (!empty($found)) {
                $existing = $found[0];
            }
        }

        $post_data = [
            'post_type'    => $ptype,
            'post_status'  => in_array($item['post_status'] ?? '', ['publish', 'draft', 'pending', 'aramis_med_review'], true) ? $item['post_status'] : 'draft',
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_excerpt' => (string) ($item['post_excerpt'] ?? ''),
            'post_content' => (string) ($item['post_content'] ?? ''),
        ];

        $pid = 0;
        if ($existing) {
            if ($dup_mode === 'skip') {
                $skipped++;
                continue;
            } elseif ($dup_mode === 'overwrite') {
                $post_data['ID'] = $existing->ID;
                $pid = (int) wp_update_post($post_data, true);
                if ($pid > 0) {
                    $updated++;
                }
            } elseif ($dup_mode === 'duplicate') {
                $post_data['post_name'] = $slug . '-copy-' . wp_rand(100, 999);
                $pid = (int) wp_insert_post($post_data, true);
                if ($pid > 0) {
                    $created++;
                }
            }
        } else {
            $pid = (int) wp_insert_post($post_data, true);
            if ($pid > 0) {
                $created++;
            }
        }

        if ($pid <= 0) {
            continue;
        }

        // Restore categories & tags
        if ($ptype === 'post') {
            if (!empty($item['categories']) && is_array($item['categories'])) {
                $cat_ids = [];
                foreach ($item['categories'] as $cname) {
                    $term = term_exists($cname, 'category');
                    if (!$term) {
                        $term = wp_insert_term($cname, 'category');
                    }
                    if (!is_wp_error($term) && !empty($term['term_id'])) {
                        $cat_ids[] = (int) $term['term_id'];
                    }
                }
                if ($cat_ids) {
                    wp_set_post_categories($pid, $cat_ids);
                }
            }
            if (!empty($item['tags']) && is_array($item['tags'])) {
                wp_set_post_tags($pid, array_map('sanitize_text_field', $item['tags']));
            }
        }

        // Restore all SEO, GEO & Medical Review metadata
        if (!empty($item['meta']) && is_array($item['meta'])) {
            foreach ($item['meta'] as $mk => $mv) {
                update_post_meta($pid, sanitize_key($mk), $mv);
            }
        }

        // Restore Featured Image from ZIP
        if (!empty($item['thumbnail_file'])) {
            $img_bytes = $zip->getFromName($item['thumbnail_file']);
            if ($img_bytes !== false) {
                $img_name = basename($item['thumbnail_file']);
                $upload   = wp_upload_bits($img_name, null, $img_bytes);
                if (empty($upload['error']) && !empty($upload['file'])) {
                    $filetype = wp_check_filetype($upload['file']);
                    $attach_id = wp_insert_attachment([
                        'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
                        'post_title'     => sanitize_file_name(pathinfo($img_name, PATHINFO_FILENAME)),
                        'post_content'   => '',
                        'post_status'    => 'inherit',
                    ], $upload['file'], $pid);
                    if (!is_wp_error($attach_id) && $attach_id > 0) {
                        $attach_meta = wp_generate_attachment_metadata($attach_id, $upload['file']);
                        wp_update_attachment_metadata($attach_id, $attach_meta);
                        set_post_thumbnail($pid, $attach_id);
                        $images++;
                    }
                }
            }
        }
        // Restore inline images inside post_content (deduplicated by filename) & rewrite URLs
        if (!empty($item['inline_images']) && is_array($item['inline_images'])) {
            $updated_content = (string) ($item['post_content'] ?? '');
            $changed_content = false;
            foreach ($item['inline_images'] as $orig_url => $zip_key) {
                $img_bytes = $zip->getFromName($zip_key);
                if ($img_bytes === false) {
                    continue;
                }
                $clean_name = preg_replace('/^[a-f0-9]{10}-/', '', basename($zip_key));
                // Check if an attachment with this exact filename already exists to avoid duplicates
                $existing_att = get_posts([
                    'post_type'      => 'attachment',
                    'post_status'    => 'inherit',
                    'posts_per_page' => 1,
                    'meta_query'     => [
                        ['key' => '_wp_attached_file', 'value' => $clean_name, 'compare' => 'LIKE'],
                    ],
                ]);
                $new_url = '';
                if (!empty($existing_att)) {
                    $new_url = wp_get_attachment_url($existing_att[0]->ID);
                } else {
                    $upload = wp_upload_bits($clean_name, null, $img_bytes);
                    if (empty($upload['error']) && !empty($upload['file'])) {
                        $filetype  = wp_check_filetype($upload['file']);
                        $attach_id = wp_insert_attachment([
                            'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
                            'post_title'     => sanitize_file_name(pathinfo($clean_name, PATHINFO_FILENAME)),
                            'post_content'   => '',
                            'post_status'    => 'inherit',
                        ], $upload['file'], $pid);
                        if (!is_wp_error($attach_id) && $attach_id > 0) {
                            $attach_meta = wp_generate_attachment_metadata($attach_id, $upload['file']);
                            wp_update_attachment_metadata($attach_id, $attach_meta);
                            $new_url = $upload['url'];
                            $images++;
                        }
                    }
                }
                if ($new_url && $new_url !== $orig_url) {
                    $updated_content = str_replace($orig_url, $new_url, $updated_content);
                    $changed_content = true;
                }
            }
            if ($changed_content) {
                wp_update_post(['ID' => $pid, 'post_content' => $updated_content]);
            }
        }
    }

    $zip->close();
    $msg = "✅ ورود پکیج ZIP انجام شد — جدید: {$created} | جایگزین‌شده: {$updated} | ردشده (تکراری): {$skipped} | تصاویر واردشده: {$images}";
    wp_safe_redirect(add_query_arg('aramis_msg', rawurlencode($msg), $redirect));
    exit;
});
