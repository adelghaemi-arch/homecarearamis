<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * One-time, administrator-only taxonomy reset based on the reviewed inventory.
 * The tool is deliberately fail-closed: it verifies the known post set before
 * changing anything, creates an automatic restorable snapshot, and keeps a
 * preview/explicit apply step in wp-admin.
 */

function aramis_taxonomy_migration_plan(): array {
    return [
        'categories' => [
            'health' => ['name' => 'آموزش سلامت', 'slug' => 'آموزش سلامت', 'aliases' => []],
            'nursing' => ['name' => 'پرستاری در منزل', 'slug' => 'پرستاری در منزل', 'aliases' => []],
            'doctor' => ['name' => 'ویزیت در منزل', 'slug' => 'ویزیت در منزل', 'aliases' => []],
            'injections' => ['name' => 'تزریقات و سرم‌تراپی در منزل', 'slug' => 'پرستاری و تزریقات در منزل', 'aliases' => ['پرستاری و تزریقات در منزل']],
            'pricing' => ['name' => 'تعرفه و راهنمای خدمات', 'slug' => 'تعرفه و راهنمای خدمات', 'aliases' => []],
            'physiotherapy' => ['name' => 'فیزیوتراپی در منزل', 'slug' => 'فیزیوتراپی در منزل', 'aliases' => []],
            'lab' => ['name' => 'آزمایش و تشخیص در منزل', 'slug' => 'آزمایش و تشخیص در منزل', 'aliases' => []],
            'icu' => ['name' => 'مراقبت ویژه و ICU', 'slug' => 'مراقبت ویژه و ICU', 'aliases' => []],
        ],
        'tags' => [
            'آنفولانزا' => ['aliases' => []],
            'سالمند' => ['aliases' => []],
            'HPV' => ['aliases' => []],
            'زگیل تناسلی' => ['aliases' => []],
            'کبد چرب' => ['aliases' => []],
            'دیابت' => ['aliases' => []],
            'فیزیوتراپی سالمندان' => ['aliases' => ['توانبخشی سالمندان', 'فیزیوتراپی برای سالمندان']],
            'فیزیوتراپی بعد از جراحی' => ['aliases' => []],
            'نمونه‌گیری خون' => ['aliases' => []],
            'سونوگرافی' => ['aliases' => ['سونوگرافی پرتابل']],
            'مراقبت پس از ترخیص' => ['aliases' => []],
            'اکسیژن‌درمانی در منزل' => ['aliases' => []],
        ],
        'posts' => [
            3724 => ['title' => 'مراقبت از سالمند بیمار در منزل؛ کاهش خطر عفونت، زمین‌خوردن و شکستگی', 'category' => 'nursing', 'tags' => []],
            3714 => ['title' => 'موج آنفلوآنزا در تهران؛ مراقبت از سالمندان و بیماران در منزل و زمان مراجعه به پزشک', 'category' => 'health', 'tags' => ['آنفولانزا', 'سالمند']],
            3700 => ['title' => 'پرستار سالمند', 'category' => 'nursing', 'tags' => ['سالمند']],
            3690 => ['title' => 'تفاوت ویزیت پزشک عمومی و متخصص داخلی در منزل تهران', 'category' => 'doctor', 'tags' => []],
            2890 => ['title' => 'فیزیوتراپی در منزل', 'category' => 'physiotherapy', 'tags' => ['فیزیوتراپی سالمندان']],
            2906 => ['title' => 'واکسن گارداسیل', 'category' => 'health', 'tags' => ['HPV', 'زگیل تناسلی']],
            3491 => ['title' => 'آنفولانزا چیست؟ علائم، درمان و مراقبت از بیمار در منزل', 'category' => 'health', 'tags' => ['آنفولانزا']],
            3520 => ['title' => 'کبد چرب چیست؟ علائم، علت‌ها، درمان و رژیم غذایی مناسب', 'category' => 'health', 'tags' => ['کبد چرب']],
            3530 => ['title' => 'دیابت چیست؟ علائم، انواع دیابت، تشخیص و روش‌های درمان', 'category' => 'health', 'tags' => ['دیابت']],
            3597 => ['title' => 'راهنمای کامل فیزیوتراپی در منزل تهران برای سالمندان و بیماران پس از جراحی', 'category' => 'physiotherapy', 'tags' => ['فیزیوتراپی سالمندان', 'فیزیوتراپی بعد از جراحی']],
            3598 => ['title' => 'نکات مهم آزمایش خون و سونوگرافی در منزل شمال و غرب تهران', 'category' => 'lab', 'tags' => ['نمونه‌گیری خون', 'سونوگرافی']],
            3599 => ['title' => 'مراقبت از بیمار پس از ترخیص و شرایط راه‌اندازی ICU در منزل تهران', 'category' => 'icu', 'tags' => ['مراقبت پس از ترخیص', 'اکسیژن‌درمانی در منزل']],
            3605 => ['title' => 'نرخ ویزیت پزشک عمومی و قیمت خدمات پرستاری در منزل تهران چگونه محاسبه می‌شود؟', 'category' => 'pricing', 'tags' => []],
            3604 => ['title' => 'تزریقات و سرم‌تراپی در منزل تهران | نکات ایمنی، اصول استریل و پوشش مناطق', 'category' => 'injections', 'tags' => []],
            3613 => ['title' => 'ویزیت پزشک در منزل برای آنفولانزا؛ چه زمانی جایگزین درمانگاه می‌شود؟', 'category' => 'doctor', 'tags' => ['آنفولانزا']],
        ],
    ];
}

function aramis_taxonomy_migration_statuses(): array {
    return ['publish', 'future', 'draft', 'pending', 'private', 'aramis_med_review'];
}

function aramis_taxonomy_migration_snapshot_statuses(): array {
    return ['publish', 'future', 'draft', 'pending', 'private', 'aramis_med_review', 'trash', 'auto-draft'];
}

/** Return terms used by non-post/page types so they can be preserved untouched. */
function aramis_taxonomy_migration_protected_terms() {
    $protected = ['category' => [], 'post_tag' => [], 'details' => []];
    foreach (['category', 'post_tag'] as $taxonomy) {
        $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]);
        if (is_wp_error($terms)) {
            return $terms;
        }
        foreach ($terms as $term) {
            $object_ids = get_objects_in_term((int) $term->term_id, $taxonomy);
            if (is_wp_error($object_ids)) {
                return $object_ids;
            }
            foreach ($object_ids as $object_id) {
                $post = get_post((int) $object_id);
                if (!$post || in_array($post->post_type, ['post', 'page'], true)) {
                    continue;
                }
                $protected[$taxonomy][] = (int) $term->term_id;
                $protected['details'][] = [
                    'taxonomy' => $taxonomy,
                    'term_id' => (int) $term->term_id,
                    'term_name' => (string) $term->name,
                    'object_id' => (int) $post->ID,
                    'object_type' => (string) $post->post_type,
                    'title' => (string) $post->post_title,
                ];
            }
        }
        $protected[$taxonomy] = array_values(array_unique($protected[$taxonomy]));
    }
    return $protected;
}

function aramis_taxonomy_migration_snapshot() {
    $snapshot = [
        'format' => 'aramis-taxonomy-backup',
        'version' => 1,
        'created_at' => current_time('c'),
        'default_category' => (int) get_option('default_category'),
        'default_category_slug' => '',
        'wpseo_taxonomy_meta' => get_option('wpseo_taxonomy_meta', []),
        'terms' => ['category' => [], 'post_tag' => []],
        'objects' => [],
    ];

    foreach (['category', 'post_tag'] as $taxonomy) {
        $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]);
        if (is_wp_error($terms)) {
            return $terms;
        }
        foreach ($terms as $term) {
            if ($taxonomy === 'category' && (int) $term->term_id === (int) $snapshot['default_category']) {
                $snapshot['default_category_slug'] = $term->slug;
            }
            $snapshot['terms'][$taxonomy][] = [
                'term_id' => (int) $term->term_id,
                'name' => $term->name,
                'slug' => $term->slug,
                'description' => $term->description,
                'parent_slug' => $term->parent ? (string) get_term_field('slug', $term->parent, $taxonomy) : '',
                'meta' => get_term_meta($term->term_id),
            ];
        }
    }

    $object_ids = get_posts([
        'post_type' => ['post', 'page'],
        'post_status' => aramis_taxonomy_migration_snapshot_statuses(),
        'posts_per_page' => -1,
        'orderby' => 'ID',
        'order' => 'ASC',
        'fields' => 'ids',
        'suppress_filters' => true,
    ]);
    $object_ids = array_fill_keys(array_map('intval', $object_ids), true);
    foreach (['category', 'post_tag'] as $taxonomy) {
        foreach ($snapshot['terms'][$taxonomy] as $term) {
            $related_ids = get_objects_in_term((int) $term['term_id'], $taxonomy);
            if (is_wp_error($related_ids)) {
                return $related_ids;
            }
            foreach ($related_ids as $related_id) {
                if (get_post((int) $related_id)) {
                    $object_ids[(int) $related_id] = true;
                }
            }
        }
    }
    foreach (array_keys($object_ids) as $post_id) {
        $post = get_post((int) $post_id);
        if (!$post) {
            continue;
        }
        $snapshot['objects'][(string) $post_id] = ['post_type' => $post->post_type, 'category' => [], 'post_tag' => []];
        foreach (['category', 'post_tag'] as $taxonomy) {
            $object_terms = wp_get_object_terms((int) $post_id, $taxonomy, ['fields' => 'slugs']);
            if (is_wp_error($object_terms)) {
                return $object_terms;
            }
            $snapshot['objects'][(string) $post_id][$taxonomy] = array_values($object_terms);
        }
    }

    return $snapshot;
}

function aramis_taxonomy_migration_validate() {
    $plan = aramis_taxonomy_migration_plan();
    $expected_ids = array_map('intval', array_keys($plan['posts']));
    sort($expected_ids);
    $current_ids = get_posts([
        'post_type' => 'post',
        'post_status' => aramis_taxonomy_migration_statuses(),
        'posts_per_page' => -1,
        'orderby' => 'ID',
        'order' => 'ASC',
        'fields' => 'ids',
        'suppress_filters' => true,
    ]);
    $current_ids = array_map('intval', $current_ids);
    sort($current_ids);
    if ($current_ids !== $expected_ids) {
        return new WP_Error('inventory_stale', 'تعداد/شناسه نوشته‌های سایت با موجودی بررسی‌شده یکی نیست. موجودی تازه بگیرید تا نوشتهٔ تازه یا حذف‌شده از قلم نیفتد.');
    }

    foreach ($plan['posts'] as $post_id => $expected) {
        $post = get_post($post_id);
        if (!$post || $post->post_type !== 'post' || $post->post_title !== $expected['title']) {
            return new WP_Error('post_changed', 'عنوان یا نوع نوشتهٔ شناسه ' . (int) $post_id . ' با موجودی بررسی‌شده فرق دارد؛ مهاجرت لغو شد.');
        }
    }

    $protected = aramis_taxonomy_migration_protected_terms();
    if (is_wp_error($protected)) {
        return $protected;
    }
    return [];
}

function aramis_taxonomy_migration_find_or_create_term($taxonomy, $name, $aliases = [], $preferred_slug = '', $protected_ids = []) {
    $candidate_names = array_values(array_unique(array_merge([$name], (array) $aliases)));
    $term = false;
    foreach ($candidate_names as $candidate) {
        $candidate_term = get_term_by('name', $candidate, $taxonomy);
        if (!$candidate_term || is_wp_error($candidate_term)) {
            continue;
        }
        if ($candidate !== $name && in_array((int) $candidate_term->term_id, $protected_ids, true)) {
            continue;
        }
        $term = $candidate_term;
        break;
    }
    if ($term && !is_wp_error($term)) {
        $args = ['name' => $name];
        if ($preferred_slug && !in_array((int) $term->term_id, $protected_ids, true)) {
            $args['slug'] = sanitize_title($preferred_slug);
        }
        $updated = wp_update_term($term->term_id, $taxonomy, $args);
        return is_wp_error($updated) ? $updated : (int) $term->term_id;
    }
    $args = [];
    if ($preferred_slug) {
        $args['slug'] = sanitize_title($preferred_slug);
    }
    $created = wp_insert_term($name, $taxonomy, $args);
    if (is_wp_error($created)) {
        return $created;
    }
    return (int) $created['term_id'];
}

function aramis_taxonomy_migration_abort($snapshot, $error) {
    $message = is_wp_error($error) ? $error->get_error_message() : 'اجرای مهاجرت با خطای نامشخص متوقف شد.';
    $rollback = aramis_taxonomy_migration_restore($snapshot);
    if (is_wp_error($rollback)) {
        return new WP_Error('migration_failed_rollback_failed', $message . ' بازگردانی خودکار هم کامل نشد: ' . $rollback->get_error_message());
    }
    delete_option('aramis_taxonomy_migration_snapshot');
    return new WP_Error('migration_failed_rolled_back', $message . ' تغییرات انجام‌شده به‌صورت خودکار بازگردانده شد.');
}

function aramis_taxonomy_migration_apply() {
    $validation = aramis_taxonomy_migration_validate();
    if (is_wp_error($validation)) {
        return $validation;
    }
    if (get_option('aramis_taxonomy_migration_applied')) {
        return new WP_Error('already_applied', 'این مهاجرت قبلاً اجرا شده است. برای برگرداندن، از نسخهٔ پشتیبان استفاده کنید.');
    }
    $protected = aramis_taxonomy_migration_protected_terms();
    if (is_wp_error($protected)) {
        return $protected;
    }

    $snapshot = aramis_taxonomy_migration_snapshot();
    if (is_wp_error($snapshot)) {
        return $snapshot;
    }
    update_option('aramis_taxonomy_migration_snapshot', $snapshot, false);

    $plan = aramis_taxonomy_migration_plan();
    $category_ids = [];
    foreach ($plan['categories'] as $key => $definition) {
        $id = aramis_taxonomy_migration_find_or_create_term('category', $definition['name'], $definition['aliases'], $definition['slug'], $protected['category']);
        if (is_wp_error($id)) {
            return aramis_taxonomy_migration_abort($snapshot, $id);
        }
        $category_ids[$key] = $id;
    }
    $tag_ids = [];
    foreach ($plan['tags'] as $name => $definition) {
        $id = aramis_taxonomy_migration_find_or_create_term('post_tag', $name, $definition['aliases'], '', $protected['post_tag']);
        if (is_wp_error($id)) {
            return aramis_taxonomy_migration_abort($snapshot, $id);
        }
        $tag_ids[$name] = $id;
    }

    foreach ($plan['posts'] as $post_id => $assignment) {
        $category_id = $category_ids[$assignment['category']];
        $saved = wp_set_object_terms((int) $post_id, [$category_id], 'category', false);
        if (is_wp_error($saved)) {
            return aramis_taxonomy_migration_abort($snapshot, $saved);
        }
        $post_tag_ids = [];
        foreach ($assignment['tags'] as $tag_name) {
            $post_tag_ids[] = $tag_ids[$tag_name];
        }
        $saved = wp_set_object_terms((int) $post_id, $post_tag_ids, 'post_tag', false);
        if (is_wp_error($saved)) {
            return aramis_taxonomy_migration_abort($snapshot, $saved);
        }
    }

    // Static pages are not part of the editorial taxonomy; clear their old category/tag assignments.
    $page_ids = get_posts([
        'post_type' => 'page',
        'post_status' => aramis_taxonomy_migration_statuses(),
        'posts_per_page' => -1,
        'fields' => 'ids',
        'suppress_filters' => true,
    ]);
    foreach ($page_ids as $page_id) {
        foreach (['category', 'post_tag'] as $taxonomy) {
            $saved = wp_set_object_terms((int) $page_id, [], $taxonomy, false);
            if (is_wp_error($saved)) {
                return aramis_taxonomy_migration_abort($snapshot, $saved);
            }
        }
    }

    // Set the new default before deleting the old default (usually Uncategorized).
    update_option('default_category', $category_ids['health']);
    foreach (['category' => array_values(array_unique(array_merge($category_ids, $protected['category']))), 'post_tag' => array_values(array_unique(array_merge($tag_ids, $protected['post_tag'])))] as $taxonomy => $keep_ids) {
        $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false, 'fields' => 'ids']);
        if (is_wp_error($terms)) {
            return aramis_taxonomy_migration_abort($snapshot, $terms);
        }
        foreach ($terms as $term_id) {
            if (!in_array((int) $term_id, $keep_ids, true)) {
                $deleted = wp_delete_term((int) $term_id, $taxonomy);
                if (is_wp_error($deleted) || $deleted === false) {
                    $delete_error = is_wp_error($deleted) ? $deleted : new WP_Error('term_delete_failed', 'حذف یکی از termهای خارج از برنامه انجام نشد.');
                    return aramis_taxonomy_migration_abort($snapshot, $delete_error);
                }
            }
        }
    }

    $yoast_taxonomy_meta = get_option('wpseo_taxonomy_meta', []);
    if (is_array($yoast_taxonomy_meta)) {
        foreach (['category', 'post_tag'] as $taxonomy) {
            if (!isset($yoast_taxonomy_meta[$taxonomy]) || !is_array($yoast_taxonomy_meta[$taxonomy])) {
                continue;
            }
            foreach (array_keys($yoast_taxonomy_meta[$taxonomy]) as $old_term_id) {
                if (!term_exists((int) $old_term_id, $taxonomy)) {
                    unset($yoast_taxonomy_meta[$taxonomy][$old_term_id]);
                }
            }
        }
        update_option('wpseo_taxonomy_meta', $yoast_taxonomy_meta);
    }

    update_option('aramis_taxonomy_migration_applied', [
        'applied_at' => current_time('c'),
        'categories' => $category_ids,
        'tags' => $tag_ids,
        'post_count' => count($plan['posts']),
        'pages_cleared' => count($page_ids),
        'protected_assignments' => count($protected['details']),
    ], false);
    return get_option('aramis_taxonomy_migration_applied');
}

function aramis_taxonomy_migration_restore($snapshot) {
    if (!is_array($snapshot) || ($snapshot['format'] ?? '') !== 'aramis-taxonomy-backup' || empty($snapshot['terms']) || empty($snapshot['objects'])) {
        return new WP_Error('invalid_snapshot', 'نسخهٔ پشتیبان معتبر نیست.');
    }

    // Temporarily point WordPress at a category that will survive the rebuild.
    $existing_categories = get_terms(['taxonomy' => 'category', 'hide_empty' => false, 'fields' => 'ids']);
    if (!is_wp_error($existing_categories) && $existing_categories) {
        update_option('default_category', (int) $existing_categories[0]);
    }
    foreach (['category', 'post_tag'] as $taxonomy) {
        $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false, 'fields' => 'ids']);
        if (is_wp_error($terms)) {
            return $terms;
        }
        foreach ($terms as $term_id) {
            $deleted = wp_delete_term((int) $term_id, $taxonomy);
            if (is_wp_error($deleted) || $deleted === false) {
                return is_wp_error($deleted) ? $deleted : new WP_Error('restore_delete_failed', 'حذف term فعلی هنگام بازگردانی ناموفق بود.');
            }
        }
    }

    $slug_to_id = ['category' => [], 'post_tag' => []];
    $old_to_new_id = ['category' => [], 'post_tag' => []];
    foreach (['category', 'post_tag'] as $taxonomy) {
        foreach ((array) ($snapshot['terms'][$taxonomy] ?? []) as $saved_term) {
            $parent_id = 0;
            if (!empty($saved_term['parent_slug']) && isset($slug_to_id[$taxonomy][$saved_term['parent_slug']])) {
                $parent_id = $slug_to_id[$taxonomy][$saved_term['parent_slug']];
            }
            $inserted = wp_insert_term($saved_term['name'], $taxonomy, [
                'slug' => $saved_term['slug'],
                'description' => $saved_term['description'],
                'parent' => $parent_id,
            ]);
            if (is_wp_error($inserted) && $inserted->get_error_code() === 'term_exists') {
                $existing = get_term_by('slug', $saved_term['slug'], $taxonomy);
                $term_id = $existing && !is_wp_error($existing) ? (int) $existing->term_id : 0;
            } elseif (is_wp_error($inserted)) {
                return $inserted;
            } else {
                $term_id = (int) $inserted['term_id'];
            }
            if (!$term_id) {
                return new WP_Error('restore_term_failed', 'بازیابی یکی از termها ناموفق بود.');
            }
            $slug_to_id[$taxonomy][$saved_term['slug']] = $term_id;
            if (!empty($saved_term['term_id'])) {
                $old_to_new_id[$taxonomy][(string) $saved_term['term_id']] = $term_id;
            }
            foreach ((array) ($saved_term['meta'] ?? []) as $meta_key => $values) {
                foreach ((array) $values as $meta_value) {
                    add_term_meta($term_id, $meta_key, $meta_value);
                }
            }
        }
    }

    foreach ((array) $snapshot['objects'] as $post_id => $taxonomies) {
        if (!get_post((int) $post_id)) {
            continue;
        }
        foreach (['category', 'post_tag'] as $taxonomy) {
            $ids = [];
            foreach ((array) ($taxonomies[$taxonomy] ?? []) as $slug) {
                if (isset($slug_to_id[$taxonomy][$slug])) {
                    $ids[] = $slug_to_id[$taxonomy][$slug];
                }
            }
            $set = wp_set_object_terms((int) $post_id, $ids, $taxonomy, false);
            if (is_wp_error($set)) {
                return $set;
            }
        }
    }

    $saved_yoast_meta = $snapshot['wpseo_taxonomy_meta'] ?? null;
    if (is_array($saved_yoast_meta)) {
        $restored_yoast_meta = $saved_yoast_meta;
        foreach (['category', 'post_tag'] as $taxonomy) {
            if (!isset($saved_yoast_meta[$taxonomy]) || !is_array($saved_yoast_meta[$taxonomy])) {
                continue;
            }
            $restored_yoast_meta[$taxonomy] = [];
            foreach ($saved_yoast_meta[$taxonomy] as $old_term_id => $meta_values) {
                $old_key = (string) $old_term_id;
                if (isset($old_to_new_id[$taxonomy][$old_key])) {
                    $restored_yoast_meta[$taxonomy][(string) $old_to_new_id[$taxonomy][$old_key]] = $meta_values;
                }
            }
        }
        update_option('wpseo_taxonomy_meta', $restored_yoast_meta);
    }

    $default_slug = (string) ($snapshot['default_category_slug'] ?? '');
    $default_id = isset($slug_to_id['category'][$default_slug]) ? (int) $slug_to_id['category'][$default_slug] : 0;
    if (!$default_id || !term_exists($default_id, 'category')) {
        $first_category = reset($slug_to_id['category']);
        $default_id = (int) $first_category;
    }
    update_option('default_category', $default_id);
    delete_option('aramis_taxonomy_migration_applied');
    return ['restored_at' => current_time('c')];
}

add_action('admin_menu', function () {
    add_submenu_page(ARAMIS_ADMIN_PARENT, 'بازسازی دسته‌ها و تگ‌های آرامیس', 'بازسازی taxonomy آرامیس', 'manage_options', 'aramis-taxonomy-migration', 'aramis_render_taxonomy_migration_page');
});

function aramis_render_taxonomy_migration_page() {
    if (!current_user_can('manage_options')) {
        wp_die('عدم دسترسی', 403);
    }
    $plan = aramis_taxonomy_migration_plan();
    $applied = get_option('aramis_taxonomy_migration_applied');
    $snapshot = get_option('aramis_taxonomy_migration_snapshot');
    $preflight = (!$applied && !$snapshot) ? aramis_taxonomy_migration_validate() : null;
    $protected = (!$applied && !$snapshot) ? aramis_taxonomy_migration_protected_terms() : null;
    $notice = sanitize_text_field(wp_unslash($_GET['aramis_taxonomy_notice'] ?? ''));
    $error = sanitize_text_field(wp_unslash($_GET['aramis_taxonomy_error'] ?? ''));
    echo '<div class="wrap"><h1>بازسازی دسته‌ها و تگ‌های آرامیس</h1>';
    if ($notice) {
        echo '<div class="notice notice-success"><p>' . esc_html($notice) . '</p></div>';
    }
    if ($error) {
        echo '<div class="notice notice-error"><p>' . esc_html($error) . '</p></div>';
    }
    echo '<p>این ابزار فقط termها و تخصیص دسته/تگ را تغییر می‌دهد؛ متن مقاله، نامک مقاله و فیلدهای SEO/GEO را ویرایش نمی‌کند. پیش از اعمال، نسخهٔ پشتیبان خودکار می‌سازد. اعمال فقط یک‌بار ممکن است و بازگردانی از همین صفحه در دسترس است. آرشیو termهای حذف‌شده redirect نمی‌گیرند؛ URL دسته‌های هدف موجود تا جای ممکن با حفظ نامک نگه داشته می‌شود.</p>';
    echo '<h2>پیش‌نمایش برنامه</h2><p><strong>۸ دستهٔ هدف</strong>، <strong>' . esc_html((string) count($plan['tags'])) . ' تگ هدف</strong> و <strong>' . esc_html((string) count($plan['posts'])) . ' نوشتهٔ مشخص‌شده</strong>. دسته و تگ همهٔ برگه‌ها پاک می‌شود. دسته‌ها و تگ‌های قدیمی خارج از این فهرست حذف می‌شوند؛ termهای متصل به انواع محتوای دیگر (مثل صفحات منطقه) برای حفظ ارتباط فعلی دست‌نخورده می‌مانند.</p>';
    echo '<h3>دسته‌ها</h3><ul>';
    foreach ($plan['categories'] as $category) {
        echo '<li>' . esc_html($category['name']) . '</li>';
    }
    echo '</ul><h3>نوشته‌ها و دستهٔ مقصد</h3><ul>';
    foreach ($plan['posts'] as $post_id => $assignment) {
        $category_name = $plan['categories'][$assignment['category']]['name'];
        echo '<li>#' . esc_html((string) $post_id) . ' — ' . esc_html($assignment['title']) . ' → ' . esc_html($category_name) . '</li>';
    }
    echo '</ul>';
    if (is_array($protected) && !empty($protected['details'])) {
        echo '<div class="notice notice-info"><p>' . esc_html((string) count($protected['details'])) . ' تخصیص روی انواع محتوای غیرنوشته/برگه شناسایی شد؛ این تخصیص‌ها و termهای مربوط به آن‌ها حذف یا بازنام‌گذاری نمی‌شوند:</p><ul>';
        foreach ($protected['details'] as $detail) {
            echo '<li>' . esc_html($detail['taxonomy'] . ': ' . $detail['term_name'] . ' → ' . $detail['object_type'] . ' #' . $detail['object_id'] . ' ' . $detail['title']) . '</li>';
        }
        echo '</ul></div>';
    }
    if ($applied) {
        echo '<div class="notice notice-success"><p>مهاجرت اجرا شده در ' . esc_html($applied['applied_at'] ?? '') . '؛ ' . esc_html((string) ($applied['post_count'] ?? 0)) . ' نوشته بازدسته‌بندی شد و دسته/تگ ' . esc_html((string) ($applied['pages_cleared'] ?? 0)) . ' برگه پاک شد؛ ' . esc_html((string) ($applied['protected_assignments'] ?? 0)) . ' تخصیص روی انواع دیگر حفظ شد.</p></div>';
        if ($snapshot) {
            echo '<p><a class="button" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=aramis_taxonomy_download_backup'), 'aramis_taxonomy_download_backup')) . '">دانلود نسخهٔ پشتیبان</a></p>';
            echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" onsubmit="return confirm(\'بازیابی، taxonomy فعلی را با نسخهٔ پشتیبان جایگزین می‌کند. ادامه می‌دهید؟\');">';
            wp_nonce_field('aramis_taxonomy_restore');
            echo '<input type="hidden" name="action" value="aramis_taxonomy_restore"><label>برای بازگردانی عبارت RESTORE را وارد کنید: <input type="text" name="confirmation" required></label> <button class="button button-secondary">بازگردانی نسخهٔ پشتیبان</button></form>';
        }
    } elseif ($snapshot) {
        echo '<div class="notice notice-error"><p>یک snapshot وجود دارد اما اجرای مهاجرت کامل نشده است. برای جلوگیری از اجرای دوباره، ابتدا وضعیت را با نسخهٔ پشتیبان بازگردانید.</p></div>';
        echo '<p><a class="button" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=aramis_taxonomy_download_backup'), 'aramis_taxonomy_download_backup')) . '">دانلود نسخهٔ پشتیبان</a></p>';
        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" onsubmit="return confirm(\'taxonomy با نسخهٔ پشتیبان جایگزین می‌شود. ادامه می‌دهید؟\');">';
        wp_nonce_field('aramis_taxonomy_restore');
        echo '<input type="hidden" name="action" value="aramis_taxonomy_restore"><label>برای بازگردانی عبارت RESTORE را وارد کنید: <input type="text" name="confirmation" required></label> <button class="button button-secondary">بازگردانی نسخهٔ پشتیبان</button></form>';
    } elseif (is_wp_error($preflight)) {
        echo '<div class="notice notice-error"><p>اعتبارسنجی متوقف شد؛ هیچ تغییری اعمال نشده است. جزئیات: ' . esc_html($preflight->get_error_message()) . '</p></div>';
        echo '<p>این ابزار فعلاً غیرفعال است تا تخصیص taxonomy روی نوع محتوای مشخص‌شده بررسی شود. همین پیام را برای پشتیبانی ارسال کنید.</p>';
    } else {
        echo '<div class="notice notice-warning"><p>قبل از اعمال، نسخهٔ پشتیبان تنظیمات/محتوای سایت را هم از مسیر پشتیبان‌گیری وردپرس نگه دارید. اگر موجودی پس از ایجاد/حذف نوشته‌ها گرفته شده، این مهاجرت به‌صورت ایمن متوقف می‌شود.</p></div>';
        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" onsubmit="return confirm(\'تمام termهای خارج از برنامه حذف می‌شوند. از نسخهٔ پشتیبان اطمینان دارید؟\');">';
        wp_nonce_field('aramis_taxonomy_apply');
        echo '<input type="hidden" name="action" value="aramis_taxonomy_apply"><label>برای اعمال عبارت REBUILD را وارد کنید: <input type="text" name="confirmation" required></label> <button class="button button-primary">اعمال بازسازی taxonomy</button></form>';
    }
    echo '</div>';
}

function aramis_taxonomy_migration_redirect($key, $value) {
    $url = add_query_arg($key, $value, admin_url('admin.php?page=aramis-taxonomy-migration'));
    wp_safe_redirect($url);
    exit;
}

add_action('admin_post_aramis_taxonomy_apply', function () {
    if (!current_user_can('manage_options')) {
        wp_die('عدم دسترسی', 403);
    }
    check_admin_referer('aramis_taxonomy_apply');
    $confirmation = sanitize_text_field(wp_unslash($_POST['confirmation'] ?? ''));
    if ($confirmation !== 'REBUILD') {
        aramis_taxonomy_migration_redirect('aramis_taxonomy_error', 'عبارت تأیید درست نیست؛ هیچ تغییری اعمال نشد.');
    }
    $result = aramis_taxonomy_migration_apply();
    if (is_wp_error($result)) {
        aramis_taxonomy_migration_redirect('aramis_taxonomy_error', $result->get_error_message());
    }
    aramis_taxonomy_migration_redirect('aramis_taxonomy_notice', 'بازسازی با موفقیت انجام شد؛ نسخهٔ پشتیبان خودکار در همین صفحه قابل دانلود است.');
});

add_action('admin_post_aramis_taxonomy_download_backup', function () {
    if (!current_user_can('manage_options')) {
        wp_die('عدم دسترسی', 403);
    }
    check_admin_referer('aramis_taxonomy_download_backup');
    $snapshot = get_option('aramis_taxonomy_migration_snapshot');
    if (!is_array($snapshot)) {
        wp_die('نسخهٔ پشتیبان در دسترس نیست.', 404);
    }
    nocache_headers();
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="aramis-taxonomy-backup-' . gmdate('Ymd-His') . '.json"');
    echo wp_json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
});

add_action('admin_post_aramis_taxonomy_restore', function () {
    if (!current_user_can('manage_options')) {
        wp_die('عدم دسترسی', 403);
    }
    check_admin_referer('aramis_taxonomy_restore');
    $confirmation = sanitize_text_field(wp_unslash($_POST['confirmation'] ?? ''));
    if ($confirmation !== 'RESTORE') {
        aramis_taxonomy_migration_redirect('aramis_taxonomy_error', 'عبارت بازگردانی درست نیست؛ هیچ تغییری اعمال نشد.');
    }
    $snapshot = get_option('aramis_taxonomy_migration_snapshot');
    $result = aramis_taxonomy_migration_restore($snapshot);
    if (is_wp_error($result)) {
        aramis_taxonomy_migration_redirect('aramis_taxonomy_error', $result->get_error_message());
    }
    aramis_taxonomy_migration_redirect('aramis_taxonomy_notice', 'taxonomy و تخصیص‌های نسخهٔ پشتیبان بازگردانی شدند.');
});
