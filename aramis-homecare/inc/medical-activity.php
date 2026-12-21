<?php
if (!defined('ABSPATH')) exit;

const ARAMIS_ACTIVITY_TAX = 'aramis_activity';

/** Internal shared classification. Only an existing approved WordPress Page can represent a term publicly. */
add_action('init', static function (): void {
    register_taxonomy(ARAMIS_ACTIVITY_TAX, ['page', 'aramis_profile'], [
        'labels' => ['name' => 'حوزه‌های فعالیت پزشکی', 'singular_name' => 'حوزهٔ فعالیت پزشکی',
            'search_items' => 'جست‌وجوی حوزه‌ها', 'all_items' => 'همهٔ حوزه‌ها',
            'parent_item' => 'حوزهٔ مادر', 'edit_item' => 'ویرایش حوزه',
            'add_new_item' => 'افزودن حوزه', 'menu_name' => 'حوزه‌های فعالیت پزشکی'],
        'hierarchical' => true, 'public' => false, 'publicly_queryable' => false,
        'show_ui' => true, 'show_in_menu' => false, 'show_in_rest' => false,
        'rewrite' => false, 'query_var' => false, 'meta_box_cb' => false,
        'capabilities' => ['manage_terms' => 'manage_categories', 'edit_terms' => 'manage_categories',
            'delete_terms' => 'manage_categories', 'assign_terms' => 'edit_posts'],
    ]);
}, 20);

function aramis_activity_seed_data(): array {
    return [
        'medical-visits' => ['ویزیت و مشاوره پزشکی', ['general-physician'=>'پزشک عمومی','internal-medicine'=>'داخلی','pediatrics'=>'اطفال','womens-medicine'=>'زنان']],
        'nursing-care' => ['پرستاری و مراقبت', ['injection-and-iv'=>'تزریقات و سرم','wound-dressing'=>'زخم و پانسمان','older-adult-care'=>'مراقبت سالمند','critical-care'=>'مراقبت ویژه']],
        'lab-sampling' => ['آزمایش و نمونه‌گیری', ['general-lab'=>'آزمایش‌های عمومی','womens-pregnancy-lab'=>'آزمایش‌های مرتبط با سلامت زنان و بارداری']],
        'imaging-diagnostics' => ['تصویربرداری و تشخیص', ['ultrasound'=>'سونوگرافی','radiology'=>'رادیولوژی','echo-ecg'=>'اکو و نوار قلب']],
        'rehabilitation' => ['توان‌بخشی', ['physiotherapy'=>'فیزیوتراپی','occupational-therapy'=>'کاردرمانی','speech-therapy'=>'گفتاردرمانی']],
        'skin-hair-aesthetics' => ['پوست، مو و زیبایی', ['liposuction'=>'لیپوساکشن','aesthetic-injections'=>'تزریقات زیبایی','laser'=>'لیزر','skin-and-hair'=>'پوست و مو']],
        'mental-health-nutrition' => ['سلامت روان و تغذیه', ['psychology'=>'روان‌شناسی','psychiatry'=>'روان‌پزشکی','nutrition'=>'تغذیه']],
    ];
}

function aramis_activity_seed_term(string $slug, string $name, int $parent): int {
    $existing = get_term_by('slug', $slug, ARAMIS_ACTIVITY_TAX);
    if ($existing instanceof WP_Term) return (int) $existing->term_id;
    $result = wp_insert_term($name, ARAMIS_ACTIVITY_TAX, ['slug'=>$slug, 'parent'=>$parent]);
    if (is_wp_error($result)) return $result->get_error_code() === 'term_exists' ? (int) $result->get_error_data() : 0;
    return (int) $result['term_id'];
}

add_action('admin_init', static function (): void {
    if (!current_user_can('manage_categories') || (int) get_option('aramis_activity_seed_version') >= 1) return;
    $ok = true;
    foreach (aramis_activity_seed_data() as $slug => [$name, $children]) {
        $root = aramis_activity_seed_term($slug, $name, 0);
        if (!$root) { $ok = false; continue; }
        foreach ($children as $child_slug => $child_name) {
            if (!aramis_activity_seed_term($child_slug, $child_name, $root)) $ok = false;
        }
    }
    if ($ok) update_option('aramis_activity_seed_version', 1, false);
});

function aramis_activity_term(int $id): ?WP_Term {
    $term = $id > 0 ? get_term($id, ARAMIS_ACTIVITY_TAX) : null;
    return $term instanceof WP_Term ? $term : null;
}
function aramis_activity_leaf(int $id): bool {
    $term = aramis_activity_term($id);
    $root = $term && $term->parent ? aramis_activity_term((int) $term->parent) : null;
    return $root && !(int) $root->parent;
}

add_filter('pre_insert_term', static function ($term, $tax, $args = []) {
    if ($tax !== ARAMIS_ACTIVITY_TAX || is_wp_error($term)) return $term;
    $parent_id = (int) ($args['parent'] ?? 0);
    $parent = aramis_activity_term($parent_id);
    if ($parent_id && (!$parent || (int) $parent->parent)) {
        return new WP_Error('aramis_activity_depth', 'فقط حوزهٔ مادر و یک سطح زیرحوزه مجاز است.');
    }
    return $term;
}, 10, 3);

add_filter('wp_update_term_parent', static function ($parent, $id, $tax, $options = [], $args = []) {
    if ($tax !== ARAMIS_ACTIVITY_TAX || !$parent) return $parent;
    $target = aramis_activity_term((int) $parent);
    $existing = aramis_activity_term((int) $id);
    $children = get_terms(['taxonomy'=>ARAMIS_ACTIVITY_TAX,'parent'=>(int) $id,'fields'=>'ids','hide_empty'=>false,'number'=>1]);
    return !$target || $target->parent || (int) $parent === (int) $id || is_wp_error($children) || $children
        ? (int) ($existing->parent ?? 0) : $parent;
}, 10, 5);

add_filter('wp_update_term_data', static function (array $data, $id, $taxonomy): array {
    if ($taxonomy === ARAMIS_ACTIVITY_TAX && ($term = aramis_activity_term((int) $id))) {
        $data['slug'] = $term->slug;
    }
    return $data;
}, 10, 3);

function aramis_activity_valid_leaves(array $ids): array {
    $out = [];
    foreach ($ids as $raw) {
        if (!is_scalar($raw) || !preg_match('/^[0-9]+$/D', (string) $raw)) continue;
        $id = (int) $raw;
        if ($id && !isset($out[$id]) && aramis_activity_leaf($id)) $out[$id] = $id;
    }
    return array_values($out);
}

function aramis_activity_object_leaves(int $id): array {
    $terms = wp_get_object_terms($id, ARAMIS_ACTIVITY_TAX, ['fields'=>'ids']);
    return is_array($terms) ? aramis_activity_valid_leaves($terms) : [];
}

add_action('add_meta_boxes', static function (): void {
    add_meta_box('aramis-activity', 'حوزه‌های فعالیت پزشکی', 'aramis_activity_metabox', ['page','aramis_profile'], 'normal', 'default');
});

function aramis_activity_metabox(WP_Post $post): void {
    $tree = get_terms(['taxonomy'=>ARAMIS_ACTIVITY_TAX,'hide_empty'=>false,'orderby'=>'name']);
    if (!is_array($tree)) return;
    $selected = aramis_activity_object_leaves((int) $post->ID);
    wp_nonce_field('aramis_activity_save', 'aramis_activity_nonce');
    echo '<div id="aramis-activity-choices"><p>فقط موارد تأییدشدهٔ این برگه یا پروفایل را انتخاب کنید. این دسته‌بندی جایگزین مدرک، مجوز یا تأیید ارائهٔ خدمت نیست.</p>';
    foreach ($tree as $root) {
        if ($root->parent) continue;
        $leaves = array_filter($tree, static function ($t) use ($root) { return (int) $t->parent === (int) $root->term_id; });
        if (!$leaves) continue;
        echo '<fieldset data-aramis-activity-group><legend><strong>' . esc_html($root->name) . '</strong></legend>';
        foreach ($leaves as $leaf) {
            echo '<label style="display:inline-block;margin:4px 0 4px 14px"><input type="checkbox" name="aramis_activity_leaves[]" value="' . (int) $leaf->term_id . '" ' . checked(in_array((int) $leaf->term_id, $selected, true), true, false) . '> ' . esc_html($leaf->name) . '</label>';
        }
        echo '<p><button type="button" class="button" data-aramis-activity-all>همهٔ زیرحوزه‌های فعلی</button></p></fieldset>';
    }
    if ($post->post_type === 'page') {
        $role = get_post_meta($post->ID, '_aramis_activity_page_role', true);
        echo '<p><label for="aramis-activity-role">نوع این برگه: </label><select name="aramis_activity_role" id="aramis-activity-role"><option value="guide" ' . selected($role !== 'service', true, false) . '>راهنما و اطلاعات (پیش‌فرض)</option><option value="service" ' . selected($role, 'service', false) . '>صفحهٔ خدمت</option></select></p>';
    }
    if ($post->post_type === 'aramis_profile' && !$selected && !get_post_meta($post->ID, '_aramis_activity_classification_reviewed', true)) {
        echo '<p><label><input type="checkbox" name="aramis_activity_review_empty" value="1"> تأیید می‌کنم برای این پروفایل زیرحوزه‌ای ثبت نشود و پیوندهای دستی قبلی هم نمایش داده نشوند.</label></p>';
    }
    echo '<input type="hidden" name="aramis_activity_present" value="1"></div>';
    echo '<script>document.getElementById("aramis-activity-choices").addEventListener("click",function(e){if(!e.target.matches("[data-aramis-activity-all]"))return;e.target.closest("[data-aramis-activity-group]").querySelectorAll("input[type=checkbox]").forEach(function(box){box.checked=true;});});</script>';
}

add_action('save_post', static function (int $id, WP_Post $post): void {
    if (!in_array($post->post_type, ['page','aramis_profile'], true) || empty($_POST['aramis_activity_present']) ||
        !isset($_POST['aramis_activity_nonce']) || !is_string($_POST['aramis_activity_nonce']) ||
        !wp_verify_nonce(wp_unslash($_POST['aramis_activity_nonce']), 'aramis_activity_save') ||
        wp_is_post_revision($id) || wp_is_post_autosave($id) ||
        !current_user_can('edit_post', $id) || !current_user_can('edit_posts')) return;
    $raw = isset($_POST['aramis_activity_leaves']) && is_array($_POST['aramis_activity_leaves']) ? wp_unslash($_POST['aramis_activity_leaves']) : [];
    $confirmed = $post->post_type === 'page' || $raw || aramis_activity_object_leaves($id)
        || get_post_meta($id, '_aramis_activity_classification_reviewed', true)
        || ($_POST['aramis_activity_review_empty'] ?? '') === '1';
    if (!$confirmed || !aramis_activity_store_leaves($id, $raw)) return;
    if ($post->post_type === 'page') {
        update_post_meta($id, '_aramis_activity_page_role', ($_POST['aramis_activity_role'] ?? '') === 'service' ? 'service' : 'guide');
    }
    do_action('litespeed_purge_post', $id);
}, 20, 2);

function aramis_activity_store_leaves(int $id, array $raw): bool {
    if (is_wp_error(wp_set_object_terms($id, aramis_activity_valid_leaves($raw), ARAMIS_ACTIVITY_TAX, false))) return false;
    update_post_meta($id, '_aramis_activity_classification_reviewed', '1');
    return true;
}

function aramis_activity_canonical_page($page): bool {
    if (!aramis_profile_is_related_page($page) || (int) $page->post_parent) return false;
    $permalink = untrailingslashit((string) get_permalink($page));
    foreach (['_aramis_canonical_url','_yoast_wpseo_canonical','rank_math_canonical_url'] as $key) {
        $value = trim((string) get_post_meta($page->ID, $key, true));
        if ($value !== '' && untrailingslashit($value) !== $permalink) return false;
    }
    if (strpos((string) get_post_meta($page->ID, '_aramis_robots_directive', true), 'noindex') !== false
        || (string) get_post_meta($page->ID, '_yoast_wpseo_meta-robots-noindex', true) === '1'
        || in_array('noindex', (array) get_post_meta($page->ID, 'rank_math_robots', true), true)) return false;
    return true;
}

function aramis_activity_matched_pages(array $ids, int $exclude = 0): array {
    $ids = aramis_activity_valid_leaves($ids);
    if (!$ids) return [];
    $items = get_posts([
        'post_type'=>'page','post_status'=>'publish','has_password'=>false,'post_parent'=>0,
        'post__not_in'=>$exclude ? [$exclude] : [],'posts_per_page'=>48,
        'orderby'=>['menu_order'=>'ASC','title'=>'ASC','ID'=>'ASC'],
        'tax_query'=>[['taxonomy'=>ARAMIS_ACTIVITY_TAX,'field'=>'term_id','terms'=>$ids,'operator'=>'IN','include_children'=>false]],
    ]);
    $out = [];
    foreach ($items as $item) if (aramis_activity_canonical_page($item)) $out[$item->ID] = $item;
    return $out;
}

function aramis_activity_profile_pages(int $id): array {
    if (aramis_profile_cooperation_ended($id)) return [];
    $leaves = aramis_activity_object_leaves($id);
    if ($leaves || get_post_meta($id, '_aramis_activity_classification_reviewed', true)) return aramis_activity_matched_pages($leaves);
    return array_filter(aramis_profile_related_pages($id), 'aramis_activity_canonical_page');
}

/** Term editor: public representative is an explicit existing Page, never a new taxonomy URL. */
add_action(ARAMIS_ACTIVITY_TAX . '_edit_form_fields', static function (WP_Term $term): void {
    $id = (int) get_term_meta($term->term_id, '_aramis_activity_landing_page_id', true);
    wp_nonce_field('aramis_activity_term_landing', 'aramis_activity_term_landing_nonce');
    echo '<tr class="form-field"><th><label for="aramis-activity-landing">برگهٔ اصلیِ تأییدشده</label></th><td><input type="number" min="0" name="aramis_activity_landing" id="aramis-activity-landing" value="' . esc_attr((string) $id) . '"><p class="description">شناسهٔ یک برگهٔ عمومی، منتشرشده و دارای نشانی اصلی. صفر یعنی این حوزه برگهٔ اصلی ندارد. صفحهٔ جدیدی ایجاد نمی‌شود.</p></td></tr>';
});
add_action('edited_' . ARAMIS_ACTIVITY_TAX, static function (int $id): void {
    if (!current_user_can('manage_categories') || !isset($_POST['aramis_activity_term_landing_nonce'], $_POST['aramis_activity_landing']) ||
        !is_string($_POST['aramis_activity_term_landing_nonce']) ||
        !wp_verify_nonce(wp_unslash($_POST['aramis_activity_term_landing_nonce']), 'aramis_activity_term_landing') ||
        !is_scalar($_POST['aramis_activity_landing']) || !preg_match('/^[0-9]+$/D', (string) $_POST['aramis_activity_landing'])) return;
    $page_id = (int) $_POST['aramis_activity_landing'];
    if (!$page_id) delete_term_meta($id, '_aramis_activity_landing_page_id');
    elseif (current_user_can('edit_post', $page_id) && aramis_activity_canonical_page(get_post($page_id))) {
        update_term_meta($id, '_aramis_activity_landing_page_id', $page_id);
    }
});

function aramis_activity_render_landing(int $page_id): void {
    if (is_preview() || !aramis_activity_canonical_page(get_post($page_id))) return;
    $terms = get_terms(['taxonomy'=>ARAMIS_ACTIVITY_TAX,'hide_empty'=>false,'meta_query'=>[
        ['key'=>'_aramis_activity_landing_page_id','value'=>(string) $page_id],
    ]]);
    if (!is_array($terms) || !$terms) return;
    $leaves = [];
    foreach ($terms as $term) {
        if ($term->parent) { $leaves[] = (int) $term->term_id; continue; }
        // A curated broad landing can explicitly summarize its current branches.
        $children = get_terms(['taxonomy'=>ARAMIS_ACTIVITY_TAX,'parent'=>(int) $term->term_id,'hide_empty'=>false,'fields'=>'ids']);
        if (is_array($children)) $leaves = array_merge($leaves, $children);
    }
    $leaves = aramis_activity_valid_leaves($leaves);
    if (!$leaves) return;
    $pages = aramis_activity_matched_pages($leaves, $page_id);
    $profiles = aramis_profile_query(['posts_per_page'=>12,'tax_query'=>[
        ['taxonomy'=>ARAMIS_ACTIVITY_TAX,'field'=>'term_id','terms'=>$leaves,'operator'=>'IN','include_children'=>false],
    ]]);
    $profiles = array_filter($profiles, static function (WP_Post $post): bool {
        return $post->post_status === 'publish' && $post->post_password === '' && !aramis_profile_cooperation_ended((int) $post->ID);
    });
    if (!$pages && !$profiles) return;
    echo '<section class="aramis-page-article" aria-labelledby="aramis-activity-landing-related"><h2 id="aramis-activity-landing-related">برگه‌ها و پروفایل‌های مرتبط</h2>';
    if ($pages) {
        echo '<h3>برگه‌های مرتبط</h3><ul>';
        foreach (array_slice($pages, 0, 12) as $page) {
            $guide = get_post_meta($page->ID, '_aramis_activity_page_role', true) !== 'service';
            echo '<li><a href="' . esc_url(get_permalink($page)) . '">' . esc_html(get_the_title($page)) . '</a> <small>' . ($guide ? 'راهنما' : 'صفحهٔ خدمت') . '</small></li>';
        }
        echo '</ul>';
    }
    if ($profiles) {
        echo '<h3>پروفایل‌های مرتبط با این حوزه</h3><p>هم‌موضوعی پروفایل‌ها به معنی تأیید ارائهٔ یک خدمت مشخص، دسترسی فعلی یا توصیهٔ درمانی نیست.</p><ul>';
        foreach ($profiles as $profile) echo '<li><a href="' . esc_url(get_permalink($profile)) . '">' . esc_html(get_the_title($profile)) . '</a></li>';
        echo '</ul>';
    }
    echo '</section>';
}
