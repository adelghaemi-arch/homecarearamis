<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Clinical Governance, Medical Deputy Role (دکتر مریم توانای فرهی),
 * License Holder / Medical Director (دکتر علی‌اکبر تسویه‌چی),
 * Custom Post Status (aramis_med_review), and Dedicated Review Dashboard.
 */

// 1. Register dedicated Medical Deputy role (معاون درمان آرامیس)
function aramis_register_medical_deputy_role() {
    $caps = [
        'read'                 => true,
        'edit_posts'           => true,
        'edit_others_posts'    => true,
        'edit_published_posts' => true,
        'publish_posts'        => true,
        'edit_pages'           => true,
        'edit_others_pages'    => true,
        'edit_published_pages' => true,
        'publish_pages'        => true,
        'upload_files'         => true,
        'aramis_view_leads'    => true,
        'aramis_med_approve'   => true,
    ];
    if (!get_role('aramis_medical_deputy')) {
        add_role('aramis_medical_deputy', 'معاون درمان آرامیس', $caps);
    } else {
        $role = get_role('aramis_medical_deputy');
        if ($role) {
            foreach ($caps as $k => $v) {
                $role->add_cap($k, $v);
            }
        }
    }
    $admin = get_role('administrator');
    if ($admin) {
        $admin->add_cap('aramis_med_approve', true);
    }
}
add_action('init', 'aramis_register_medical_deputy_role');
add_action('after_switch_theme', 'aramis_register_medical_deputy_role');

// 1.b Register read-only License Holder role (صاحب امتیاز آرامیس)
//     Only views leads, articles and the governance dashboard — can never approve, edit or change status.
function aramis_register_license_holder_role() {
    $caps = [
        'read'                  => true,
        'aramis_view_oversight' => true,
        'aramis_view_leads'     => true,
    ];
    $forbidden = [
        'manage_options', 'edit_posts', 'publish_posts', 'delete_posts', 'edit_others_posts',
        'edit_published_posts', 'edit_pages', 'publish_pages', 'edit_others_pages',
        'edit_published_pages', 'upload_files', 'edit_aramis_leads', 'edit_others_aramis_leads',
        'publish_aramis_leads', 'delete_aramis_leads', 'aramis_med_approve', 'aramis_manage_leads',
    ];

    if (!get_role('aramis_license_holder')) {
        add_role('aramis_license_holder', 'صاحب امتیاز آرامیس', $caps);
    } else {
        $role = get_role('aramis_license_holder');
        if ($role) {
            foreach ($forbidden as $cap) {
                $role->remove_cap($cap);
            }
            foreach ($caps as $cap => $grant) {
                $role->add_cap($cap, $grant);
            }
        }
    }

    $admin = get_role('administrator');
    if ($admin) {
        $admin->add_cap('aramis_view_oversight', true);
        $admin->add_cap('aramis_view_leads', true);
    }
}
add_action('init', 'aramis_register_license_holder_role');
add_action('after_switch_theme', 'aramis_register_license_holder_role');

/**
 * Is the current user a read-only oversight user (صاحب امتیاز) rather than a reviewer/admin?
 */
function aramis_user_is_readonly_oversight(): bool {
    if (!is_user_logged_in()) {
        return false;
    }
    if (current_user_can('manage_options') || current_user_can('aramis_med_approve')) {
        return false;
    }
    return current_user_can('aramis_view_oversight');
}

/**
 * Users who currently hold the License Holder role.
 */
function aramis_get_license_holders(): array {
    return get_users([
        'role'    => 'aramis_license_holder',
        'orderby' => 'display_name',
        'order'   => 'ASC',
    ]);
}

// 1.c License Holders land on the oversight dashboard, never in wp-admin editing screens
add_filter('login_redirect', function ($redirect_to, $requested, $user) {
    if ($user instanceof WP_User && in_array('aramis_license_holder', (array) $user->roles, true)) {
        if (empty($requested) || strpos((string) $requested, 'wp-admin') !== false) {
            return home_url('/?aramis_medical_dashboard=1');
        }
    }
    return $redirect_to;
}, 10, 3);

add_action('admin_init', function () {
    if (!is_user_logged_in() || wp_doing_ajax()) {
        return;
    }
    $user = wp_get_current_user();
    if (!in_array('aramis_license_holder', (array) $user->roles, true)) {
        return;
    }
    $script = isset($_SERVER['SCRIPT_NAME']) ? basename(sanitize_text_field(wp_unslash($_SERVER['SCRIPT_NAME']))) : '';
    if (in_array($script, ['profile.php', 'admin-post.php', 'admin-ajax.php'], true)) {
        return;
    }
    wp_safe_redirect(home_url('/?aramis_medical_dashboard=1'));
    exit;
});

// Admin bar shortcut to the oversight dashboard
add_action('admin_bar_menu', function ($bar) {
    if (!is_user_logged_in() || !current_user_can('aramis_view_oversight')) {
        return;
    }
    $bar->add_node([
        'id'    => 'aramis-oversight',
        'title' => '👁 کارتابل نظارت آرامیس',
        'href'  => home_url('/?aramis_medical_dashboard=1'),
    ]);
}, 100);

// 2. Register Custom Post Status: aramis_med_review (ارسال به معاونت درمان)
add_action('init', function () {
    register_post_status('aramis_med_review', [
        'label'                     => 'ارسال به معاونت درمان',
        'public'                    => false,
        'exclude_from_search'       => true,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop(
            'ارسال به معاونت درمان <span class="count">(%s)</span>',
            'ارسال به معاونت درمان <span class="count">(%s)</span>'
        ),
    ]);

    // Links a cartable review draft to the live money-page that should receive the merge on approve.
    register_post_meta('', '_aramis_review_target', [
        'type'              => 'integer',
        'single'            => true,
        'show_in_rest'      => true,
        'auth_callback'     => static function () {
            return current_user_can('edit_posts') || current_user_can('edit_pages');
        },
        'sanitize_callback' => 'absint',
    ]);
});

/**
 * Resolve live target page ID for a cartable review draft.
 */
function aramis_med_resolve_review_target(int $review_id, $review_post = null): int {
    $target_id = (int) get_post_meta($review_id, '_aramis_review_target', true);
    if ($target_id > 0) {
        return $target_id;
    }
    $review_post = $review_post ?: get_post($review_id);
    if (!$review_post) {
        return 0;
    }
    if (preg_match('/<!--\s*aramis-review-target:(\d+)\s*-->/', (string) $review_post->post_content, $m)) {
        return (int) $m[1];
    }
    return 0;
}

/**
 * Remove internal review markers before merging into the live page.
 */
function aramis_med_strip_review_markers(string $content): string {
    $content = preg_replace('/<!--\s*aramis-review-target:\d+\s*-->\s*/', '', $content);
    $content = preg_replace('/<!--\s*aramis-seo-review-draft\s*-->\s*/', '', $content);
    return trim($content);
}

// Add custom status to Classic Editor & Quick Edit dropdowns
add_action('admin_footer-post.php', 'aramis_med_review_status_js');
add_action('admin_footer-post-new.php', 'aramis_med_review_status_js');
function aramis_med_review_status_js() {
    global $post;
    if (!$post || !in_array($post->post_type, ['post', 'page', 'aramis_area'], true)) {
        return;
    }
    $selected = ($post->post_status === 'aramis_med_review') ? ' selected="selected"' : '';
    ?>
    <script>
    jQuery(function($){
        var $sel = $('select#post_status');
        if ($sel.length && !$sel.find('option[value="aramis_med_review"]').length) {
            $sel.append('<option value="aramis_med_review"<?php echo $selected; ?>>ارسال به معاونت درمان</option>');
        }
        <?php if ($post->post_status === 'aramis_med_review') : ?>
        $('#post-status-display').text('ارسال به معاونت درمان');
        <?php endif; ?>
    });
    </script>
    <?php
}

// Show clinical review status & reject notes in WP Admin Posts/Pages list
add_filter('display_post_states', function ($states, $post) {
    if ($post->post_status === 'aramis_med_review') {
        $states['aramis_med_review'] = '🩺 در انتظار تایید معاونت درمان';
    } elseif (get_post_meta($post->ID, '_aramis_med_reject_note', true) && $post->post_status === 'draft') {
        $states['aramis_med_rejected'] = '↩️ نیازمند اصلاح (توضیح معاونت درمان)';
    } elseif (get_post_meta($post->ID, '_aramis_med_reviewed_by', true) && $post->post_status === 'publish') {
        $states['aramis_med_approved'] = '✅ تایید علمی معاونت درمان';
    }
    return $states;
}, 10, 2);

// Keep the medical/oversight dashboard with Aramis tools without changing role permissions.
add_action('admin_menu', static function (): void {
    $cap = current_user_can('aramis_med_approve') ? 'aramis_med_approve' : 'aramis_view_oversight';
    if (!current_user_can($cap)) return;
    $hook = add_submenu_page(ARAMIS_ADMIN_PARENT, 'کارتابل بررسی پزشکی و نظارت', 'بررسی پزشکی و نظارت',
        $cap, 'aramis-medical-dashboard-redirect', static function (): void {
            echo '<div class="wrap"><p><a href="' . esc_url(home_url('/?aramis_medical_dashboard=1')) . '">باز کردن کارتابل آرامیس</a></p></div>';
        });
    if ($hook) {
        add_action('load-' . $hook, static function (): void {
            wp_safe_redirect(home_url('/?aramis_medical_dashboard=1'));
            exit;
        });
    }
});

// Helper: Get currently active Medical Deputy from WP User Profile (name + website URL)
function aramis_get_active_medical_deputy(): array {
    $uid = (int) aramis_get_option('medical_deputy_user_id');
    if ($uid > 0) {
        $u = get_userdata($uid);
        if ($u) {
            return [
                'user_id' => (int) $u->ID,
                'name'    => $u->display_name ?: 'دکتر مریم توانای فرهی',
                'url'     => $u->user_url ? esc_url_raw($u->user_url) : '',
            ];
        }
    }
    return [
        'user_id' => 0,
        'name'    => aramis_get_option('medical_deputy_name') ?: 'دکتر مریم توانای فرهی',
        'url'     => 'https://maryamfarahi.ir',
    ];
}

// Helper: Get immutable historical reviewer for a specific post (falls back to active deputy if unstamped)
function aramis_get_post_medical_reviewer($post_id): array {
    $saved_name = get_post_meta($post_id, '_aramis_med_reviewed_by', true);
    $saved_url  = get_post_meta($post_id, '_aramis_med_reviewed_url', true);
    $saved_uid  = (int) get_post_meta($post_id, '_aramis_med_reviewed_uid', true);
    if ($saved_name) {
        return [
            'user_id' => $saved_uid,
            'name'    => $saved_name,
            'url'     => $saved_url ? esc_url_raw($saved_url) : '',
        ];
    }
    return aramis_get_active_medical_deputy();
}

// 3. Dedicated Frontend Clinical Review Dashboard (/?aramis_medical_dashboard=1)
add_action('template_redirect', function () {
    if (!isset($_GET['aramis_medical_dashboard'])) {
        return;
    }
    if (!is_user_logged_in()) {
        wp_safe_redirect(wp_login_url(home_url('/?aramis_medical_dashboard=1')));
        exit;
    }
    $active_deputy = aramis_get_active_medical_deputy();
    $current_uid   = get_current_user_id();
    $is_active_dep = ($active_deputy['user_id'] > 0)
        ? ($current_uid === $active_deputy['user_id'])
        : current_user_can('aramis_med_approve');

    // Reviewer = admin or the active Medical Deputy holding the approve cap.
    $can_review   = current_user_can('manage_options') || ($is_active_dep && current_user_can('aramis_med_approve'));
    // Oversight = License Holder role: full visibility, zero actions.
    $is_oversight = current_user_can('aramis_view_oversight');
    $read_only    = !$can_review;

    if (!$can_review && !$is_oversight) {
        wp_die('شما در حال حاضر به عنوان معاون درمان فعال انتخاب نشده‌اید و مجوز دسترسی به این کارتابل را ندارید.', 'عدم دسترسی', ['response' => 403]);
    }

    $deputy_name   = $active_deputy['name'];
    $deputy_url    = $active_deputy['url'];
    $director_name = aramis_get_option('medical_director_name') ?: 'دکتر علی‌اکبر تسویه‌چی';
    $flash_msg     = '';

    // Handle Approve / Reject POST actions (reviewers only — صاحب امتیاز is read-only)
    if (!$read_only && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aramis_med_action'], $_POST['post_id'], $_POST['_wpnonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'aramis_med_review_action')) {
            $pid    = (int) $_POST['post_id'];
            $action = sanitize_key($_POST['aramis_med_action']);
            $note   = isset($_POST['reject_note']) ? sanitize_textarea_field(wp_unslash($_POST['reject_note'])) : '';

            if ($pid > 0 && get_post($pid)) {
                if ($action === 'approve_publish') {
                    $post_to_approve = get_post($pid);
                    $target_id = aramis_med_resolve_review_target($pid, $post_to_approve);
                    $now_local = current_time('mysql');

                    if ($target_id > 0 && $target_id !== $pid && get_post($target_id)) {
                        // SEO-safe rewrite: merge approved content into the live money-page URL.
                        $merge_title = preg_replace('/^\[بازبینی سئو\]\s*/u', '', (string) $post_to_approve->post_title);
                        $merge_content = aramis_med_strip_review_markers((string) $post_to_approve->post_content);
                        $merge_update = [
                            'ID'           => $target_id,
                            'post_title'   => $merge_title,
                            'post_content' => $merge_content,
                            'post_excerpt' => (string) $post_to_approve->post_excerpt,
                            'post_status'  => 'publish',
                        ];
                        $publish_result = wp_update_post($merge_update, true);
                        if (is_wp_error($publish_result)) {
                            $flash_msg = 'خطا در ادغام محتوا روی صفحه زنده: ' . esc_html($publish_result->get_error_message());
                        } else {
                            update_post_meta($target_id, '_aramis_med_reviewed_uid', $active_deputy['user_id'] ?: $current_uid);
                            update_post_meta($target_id, '_aramis_med_reviewed_by', $deputy_name);
                            update_post_meta($target_id, '_aramis_med_reviewed_url', $deputy_url);
                            update_post_meta($target_id, '_aramis_med_reviewed_at', current_time('c'));
                            update_post_meta($target_id, '_aramis_med_license_holder', $director_name);
                            delete_post_meta($target_id, '_aramis_med_reject_note');
                            delete_post_meta($target_id, '_aramis_med_ai_review_note');
                            wp_trash_post($pid);
                            $target_link = get_permalink($target_id);
                            $flash_msg = '✅ تایید علمی ' . esc_html($deputy_name) . ' روی صفحه زنده اعمال شد (بدون URL موازی): '
                                . '<a href="' . esc_url($target_link) . '" target="_blank" rel="noopener">' . esc_html($target_link) . '</a>'
                                . ' — پیش‌نویس کارتابل به زباله‌دان منتقل شد.';
                        }
                    } else {
                        $publish_update = ['ID' => $pid, 'post_status' => 'publish'];
                        if ($post_to_approve && $post_to_approve->post_date < $now_local) {
                            // Do not publish newly approved content with a backdated publication date.
                            $publish_update['post_date'] = $now_local;
                            $publish_update['post_date_gmt'] = current_time('mysql', true);
                        }
                        $publish_result = wp_update_post($publish_update, true);
                        if (is_wp_error($publish_result)) {
                            $flash_msg = 'خطا در انتشار مطلب پس از تایید: ' . esc_html($publish_result->get_error_message());
                        } else {
                            // Permanently freeze historical reviewer snapshot on this post.
                            update_post_meta($pid, '_aramis_med_reviewed_uid', $active_deputy['user_id'] ?: $current_uid);
                            update_post_meta($pid, '_aramis_med_reviewed_by', $deputy_name);
                            update_post_meta($pid, '_aramis_med_reviewed_url', $deputy_url);
                            update_post_meta($pid, '_aramis_med_reviewed_at', current_time('c'));
                            update_post_meta($pid, '_aramis_med_license_holder', $director_name);
                            delete_post_meta($pid, '_aramis_med_reject_note');
                            delete_post_meta($pid, '_aramis_med_ai_review_note');
                            $flash_msg = '✅ مطلب با تایید علمی ' . esc_html($deputy_name) . ' منتشر شد و سابقه تایید به‌صورت دائمی ثبت گردید.';
                        }
                    }
                } elseif ($action === 'reject_return') {
                    wp_update_post(['ID' => $pid, 'post_status' => 'draft']);
                    update_post_meta($pid, '_aramis_med_reject_note', $note ?: 'نیازمند بازنگری و اصلاح توسط ادمین سیستم.');
                    update_post_meta($pid, '_aramis_med_rejected_at', current_time('c'));
                    update_post_meta($pid, '_aramis_med_rejected_by', $deputy_name);
                    $flash_msg = '↩️ مطلب با توضیحات اصلاحی به پیش‌نویس ادمین برگردانده شد.';
                }
            }
        }
    }

    $tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'pending';
    $view_id = isset($_GET['view']) ? (int) $_GET['view'] : 0;

    // Pending: oldest planned publish date first (deputy reviews calendar order).
    $pending_posts = get_posts([
        'post_type'      => ['post', 'page', 'aramis_area'],
        'post_status'    => 'aramis_med_review',
        'posts_per_page' => 50,
        'orderby'        => 'date',
        'order'          => 'ASC',
    ]);
    $approved_posts = get_posts([
        'post_type'      => ['post', 'page', 'aramis_area'],
        'post_status'    => 'publish',
        'posts_per_page' => 30,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);
    $rejected_posts = get_posts([
        'post_type'      => ['post', 'page', 'aramis_area'],
        'post_status'    => 'draft',
        'posts_per_page' => 30,
        'meta_key'       => '_aramis_med_reject_note',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    $active_list = $pending_posts;
    if ($tab === 'approved') {
        $active_list = $approved_posts;
    } elseif ($tab === 'rejected') {
        $active_list = $rejected_posts;
    }

    $current_post = $view_id ? get_post($view_id) : (!empty($active_list) ? $active_list[0] : null);
    $has_explicit_view = $view_id > 0;

    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow', true);
    ?>
    <!DOCTYPE html>
    <html lang="fa" dir="rtl">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
      <meta name="robots" content="noindex, nofollow">
      <title><?php echo $read_only ? 'داشبورد نظارت آرامیس (صاحب امتیاز)' : 'داشبورد معاونت درمان آرامیس — ' . esc_html($deputy_name); ?></title>
      <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/fonts/vazirmatn.css'); ?>">
      <?php echo aramis_palette_head_style(); ?>
      <style>
        *,*::before,*::after{box-sizing:border-box}
        html,body{margin:0;padding:0;overflow-x:hidden;font-family:'Vazirmatn',Tahoma,sans-serif;background:var(--bg-alt);color:#142329;line-height:1.85}
        .layout{display:grid;grid-template-columns:270px 1fr;min-height:100vh}
        .sidebar{background:var(--footer-bg);color:#fff;padding:20px 16px;display:flex;flex-direction:column;gap:10px}
        .brand{border-bottom:1px solid rgba(255,255,255,.15);padding-bottom:12px}
        .brand h1{margin:0 0 4px;font-size:1.02rem;color:#fff}
        .brand p{margin:0;font-size:.8rem;color:#bfe7e7}
        .nav-link{display:flex;align-items:center;justify-content:space-between;padding:11px 13px;border-radius:12px;color:var(--primary-light);text-decoration:none;font-size:.88rem;font-weight:600;transition:.15s}
        .nav-link:hover,.nav-link.active{background:rgba(255,255,255,.15);color:#fff}
        .nav-link.leads-btn{background:var(--primary);border:1px solid rgba(255,255,255,.25);margin-top:6px}
        .badge{background:#e67e22;color:#fff;padding:2px 8px;border-radius:999px;font-size:.76rem;font-weight:700}
        .badge.ok{background:#1e8449}
        .mob-header{display:none;position:sticky;top:0;z-index:50;background:var(--footer-bg);color:#fff;padding:12px 14px;align-items:center;justify-content:space-between;gap:10px;box-shadow:0 4px 14px rgba(0,0,0,.12)}
        .mob-header h2{margin:0;font-size:.95rem;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .mob-menu-btn{background:rgba(255,255,255,.15);border:none;color:#fff;border-radius:10px;padding:7px 11px;font-family:inherit;font-weight:700;font-size:.86rem;cursor:pointer}
        .mob-drawer-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:90}
        .mob-drawer-bg.open{display:block}
        .main{padding:20px;display:grid;grid-template-columns:310px 1fr;gap:18px;align-items:start;min-width:0}
        .card{background:#fff;border:1px solid #d9e6ea;border-radius:16px;padding:16px;box-shadow:0 6px 20px rgba(11,58,64,.05);min-width:0;max-width:100%;overflow:hidden}
        .flash{grid-column:1/-1;background:#e8f8f0;border:1px solid #8ad4ad;color:#145a32;padding:12px 14px;border-radius:12px;font-weight:700;font-size:.9rem}
        .list-item{display:block;padding:12px;border:1px solid #e4eef1;border-radius:12px;margin-bottom:10px;text-decoration:none;color:inherit;transition:.15s}
        .list-item:hover,.list-item.selected{border-color:var(--primary);background:var(--primary-soft)}
        .list-item h3{margin:0 0 4px;font-size:.93rem;color:var(--footer-bg);line-height:1.55}
        .meta{font-size:.78rem;color:#5a6b73;word-break:break-word}
        .reader-toolbar{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid #e4eef1}
        .zoom-group{display:inline-flex;align-items:center;gap:6px;background:#f0f6f7;padding:4px 8px;border-radius:10px}
        .zoom-btn{border:1px solid #cbd9de;background:#fff;color:var(--footer-bg);border-radius:8px;padding:4px 10px;font-family:inherit;font-weight:800;font-size:.82rem;cursor:pointer}
        .back-list-btn{display:none;background:var(--primary-light);color:var(--primary-dark);text-decoration:none;padding:6px 12px;border-radius:9px;font-size:.82rem;font-weight:700}
        .slug-warn{background:#fff3cd;border:1px solid #f0c36d;color:#7a4f01;padding:8px 12px;border-radius:10px;font-size:.82rem;margin:10px 0;word-break:break-word}
        .reject-box{background:#fdecea;border:1px solid #f5b7b1;color:#78281f;padding:10px 14px;border-radius:10px;font-size:.86rem;margin:10px 0}
        .preview-featured{margin:14px 0 0;border-radius:14px;overflow:hidden;border:1px solid #e4eef1;background:#f4f8fa}
        .preview-featured img{display:block;width:100%;height:auto;max-height:360px;object-fit:cover}
        .preview-featured-caption{font-size:.78rem;color:#5a6b73;padding:8px 12px;border-top:1px solid #e4eef1}
        .list-item-thumb{width:56px;height:56px;border-radius:10px;object-fit:cover;flex:0 0 56px;background:#eef5f6;border:1px solid #e4eef1}
        .list-item-row{display:flex;gap:10px;align-items:flex-start}
        .list-item-main{min-width:0;flex:1 1 auto}
        .preview-body{border-top:1px solid #e4eef1;margin-top:12px;padding-top:12px;font-size:1rem;line-height:2;overflow-wrap:break-word;word-wrap:break-word;max-width:100%}
        .preview-body img,.preview-body figure,.preview-body video,.preview-body iframe{max-width:100% !important;width:auto !important;height:auto !important;border-radius:10px;display:block;margin:10px auto}
        .preview-body figcaption,.preview-body .wp-caption-text,.preview-body .wp-element-caption{display:none !important}
        .preview-body table{display:block;max-width:100%;overflow-x:auto;border-collapse:collapse}
        .preview-body a{color:var(--primary);font-weight:700;word-break:break-word}
        /* Phone LTR — same as front theme (.aramis-phone); dashboard CSS previously lacked this */
        .preview-body .aramis-phone,
        .preview-body bdi[dir="ltr"],
        .preview-body [dir="ltr"]{direction:ltr;unicode-bidi:isolate;white-space:nowrap;font-variant-numeric:tabular-nums;display:inline-block;vertical-align:middle}
        /* Content CTAs must not inherit admin .btn rules */
        .preview-body .aramis-cta-row{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin:14px 0 0}
        .preview-body .aramis-cta-row br{display:none}
        .preview-body a.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 16px;border-radius:12px;font-weight:700;font-size:.9rem;text-decoration:none;width:auto;flex:0 0 auto;word-break:normal;border:1.5px solid transparent;box-sizing:border-box}
        .preview-body a.btn-primary{background:var(--primary);color:#fff;box-shadow:0 4px 14px rgba(11,58,64,.18)}
        .preview-body a.btn-outline{background:#fff;color:var(--primary-dark,var(--primary));border-color:var(--primary);flex:0 0 auto}
        .actions{margin-top:18px;border-top:2px solid #e4eef1;padding-top:16px;display:flex;flex-direction:column;gap:12px}
        textarea{width:100%;padding:10px 12px;border:1px solid #cbd9de;border-radius:10px;font-family:inherit;font-size:.9rem;min-height:76px}
        .btn-row{display:flex;gap:10px;flex-wrap:wrap}
        /* Scope admin action buttons so they do not restyle preview content .btn */
        .actions .btn{border:none;border-radius:11px;padding:12px 16px;font-family:inherit;font-weight:700;cursor:pointer;font-size:.92rem;text-align:center}
        .actions .btn-approve{background:#1e8449;color:#fff;flex:1 1 180px}
        .actions .btn-reject{background:#c0392b;color:#fff;flex:1 1 180px}
        .actions .btn-outline{background:#fff;border:1px solid var(--primary);color:var(--primary);text-decoration:none;display:inline-flex;align-items:center;justify-content:center;flex:1 1 140px}
        .ro-badge{background:#fff3cd;border:1px solid #f0c36d;color:#7a4f01;border-radius:10px;padding:8px 10px;font-size:.76rem;font-weight:800;text-align:center;line-height:1.7}
        .ro-note{background:#f4f8fa;border:1px dashed #b9cfd6;color:#33505c;border-radius:12px;padding:12px 14px;font-size:.88rem;line-height:1.9}
        .mob-bottom-nav{display:none;position:fixed;bottom:0;left:0;right:0;z-index:60;background:#fff;border-top:1px solid #d9e6ea;padding:6px 4px;justify-content:space-around;box-shadow:0 -4px 14px rgba(0,0,0,.06)}
        .mob-bottom-nav a{display:flex;flex-direction:column;align-items:center;gap:2px;text-decoration:none;color:#5a6b73;font-size:.72rem;font-weight:700;padding:4px 6px;border-radius:8px}
        .mob-bottom-nav a.active{color:var(--primary);background:var(--primary-soft)}
        @media(max-width:980px){
          body{padding-bottom:68px}
          .layout{grid-template-columns:1fr}
          .mob-header{display:flex}
          .mob-bottom-nav{display:flex}
          .sidebar{position:fixed;top:0;right:-290px;bottom:0;width:270px;z-index:100;transition:right .22s ease;overflow-y:auto}
          .sidebar.open{right:0}
          .main{grid-template-columns:1fr;padding:12px;gap:12px}
          .back-list-btn{display:inline-flex}
          <?php if ($has_explicit_view) : ?>
          .list-col{display:none}
          <?php else : ?>
          .reader-col{display:none}
          <?php endif; ?>
        }
      </style>
    </head>
    <body>
      <header class="mob-header">
        <button type="button" class="mob-menu-btn" onclick="document.getElementById('medSidebar').classList.add('open');document.getElementById('medDrawerBg').classList.add('open');">☰ منو</button>
        <h2><?php echo $read_only ? '👁 نظارت صاحب امتیاز' : '🩺 معاونت درمان — ' . esc_html($deputy_name); ?></h2>
        <a href="<?php echo esc_url(home_url('/?aramis_leads_list=1')); ?>" style="color:#bfe7e7;text-decoration:none;font-size:.8rem;font-weight:700">📋 لیدها</a>
      </header>
      <div id="medDrawerBg" class="mob-drawer-bg" onclick="document.getElementById('medSidebar').classList.remove('open');this.classList.remove('open');"></div>

      <div class="layout">
        <aside id="medSidebar" class="sidebar">
          <div class="brand">
            <h1>🩺 داشبورد معاونت درمان</h1>
            <p><?php echo esc_html($deputy_name); ?></p>
            <p style="font-size:.75rem;opacity:.85;margin-top:4px">زیر نظر: <?php echo esc_html($director_name); ?> (صاحب امتیاز)</p>
            <?php if ($read_only) : ?>
              <div class="ro-badge" style="margin-top:8px">👁 مشاهدهٔ صاحب امتیاز<br>بدون امکان تایید یا تغییر</div>
            <?php endif; ?>
          </div>
          <a class="nav-link <?php echo $tab === 'pending' ? 'active' : ''; ?>" href="<?php echo esc_url(home_url('/?aramis_medical_dashboard=1&tab=pending')); ?>">
            <span>در انتظار تایید علمی</span>
            <span class="badge"><?php echo count($pending_posts); ?></span>
          </a>
          <a class="nav-link <?php echo $tab === 'approved' ? 'active' : ''; ?>" href="<?php echo esc_url(home_url('/?aramis_medical_dashboard=1&tab=approved')); ?>">
            <span>تایید و منتشرشده</span>
            <span class="badge ok"><?php echo count($approved_posts); ?></span>
          </a>
          <a class="nav-link <?php echo $tab === 'rejected' ? 'active' : ''; ?>" href="<?php echo esc_url(home_url('/?aramis_medical_dashboard=1&tab=rejected')); ?>">
            <span>برگشت‌خورده برای اصلاح</span>
            <span class="badge"><?php echo count($rejected_posts); ?></span>
          </a>
          <hr style="border:none;border-top:1px solid rgba(255,255,255,.15);width:100%">
          <a class="nav-link leads-btn" href="<?php echo esc_url(home_url('/?aramis_leads_list=1')); ?>">
            <span>📋 فهرست لیدها و پذیرش بیماران</span>
            <span>←</span>
          </a>
          <a class="nav-link" href="<?php echo esc_url(home_url('/')); ?>" style="margin-top:auto">🏠 بازگشت به سایت آرامیس</a>
        </aside>

        <main class="main">
          <?php if ($flash_msg) : ?>
            <div class="flash"><?php echo $flash_msg; ?></div>
          <?php endif; ?>

          <section class="card list-col">
            <h2 style="margin:0 0 12px;font-size:1rem">فهرست مطالب (<?php echo count($active_list); ?>)</h2>
            <?php if (empty($active_list)) : ?>
              <p class="meta">در این بخش مطلبی وجود ندارد.</p>
            <?php else : ?>
              <?php foreach ($active_list as $p) :
                $list_thumb_id = (int) get_post_thumbnail_id($p);
                if ($list_thumb_id <= 0) {
                    $list_target_id = aramis_med_resolve_review_target((int) $p->ID, $p);
                    if ($list_target_id > 0) {
                        $list_thumb_id = (int) get_post_thumbnail_id($list_target_id);
                    }
                }
                ?>
                <a class="list-item <?php echo ($current_post && $current_post->ID === $p->ID) ? 'selected' : ''; ?>" href="<?php echo esc_url(home_url('/?aramis_medical_dashboard=1&tab=' . $tab . '&view=' . $p->ID)); ?>">
                  <div class="list-item-row">
                    <?php if ($list_thumb_id > 0) : ?>
                      <?php echo wp_get_attachment_image($list_thumb_id, [112, 112], false, ['class' => 'list-item-thumb', 'alt' => '']); ?>
                    <?php endif; ?>
                    <div class="list-item-main">
                      <h3><?php echo esc_html($p->post_title ?: '(بدون عنوان)'); ?></h3>
                      <div class="meta">
                        تاریخ انتشار: <strong><?php echo esc_html(get_the_date('Y/m/d H:i', $p)); ?></strong>
                        • شناسه #<?php echo (int) $p->ID; ?>
                        • اسلاگ: <span dir="ltr"><?php echo esc_html(urldecode($p->post_name)); ?></span>
                      </div>
                    </div>
                  </div>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </section>

          <section class="card reader-col">
            <?php if ($current_post) :
              $slug_decoded = urldecode($current_post->post_name);
              $is_ascii_slug = (bool) preg_match('/^[a-z0-9\-]+$/', $slug_decoded);
              $prev_note = get_post_meta($current_post->ID, '_aramis_med_reject_note', true);
              $rev_by    = get_post_meta($current_post->ID, '_aramis_med_reviewed_by', true);
              $review_target_id = aramis_med_resolve_review_target((int) $current_post->ID, $current_post);
              $review_target    = $review_target_id > 0 ? get_post($review_target_id) : null;
            ?>
              <div class="reader-toolbar">
                <a class="back-list-btn" href="<?php echo esc_url(home_url('/?aramis_medical_dashboard=1&tab=' . $tab)); ?>">→ بازگشت به فهرست</a>
                <div class="zoom-group" aria-label="تغییر اندازه فونت">
                  <button type="button" class="zoom-btn" onclick="aramisMedZoom(-0.1)">A-</button>
                  <button type="button" class="zoom-btn" onclick="aramisMedZoom(0)">A</button>
                  <button type="button" class="zoom-btn" onclick="aramisMedZoom(0.1)">A+</button>
                </div>
              </div>

              <h2 style="margin:0 0 6px;font-size:1.15rem;color:var(--footer-bg);line-height:1.55"><?php echo esc_html($current_post->post_title); ?></h2>
              <div class="meta">
                تاریخ انتشار: <strong><?php echo esc_html(get_the_date('Y/m/d H:i', $current_post)); ?></strong>
                <?php
                $date_gmt = get_post_time('c', true, $current_post);
                if ($date_gmt) :
                    ?> • <span dir="ltr"><?php echo esc_html(get_the_date('D', $current_post)); ?></span><?php
                endif;
                ?>
                • نوع: <strong><?php echo esc_html($current_post->post_type); ?></strong>
                • اسلاگ: <code dir="ltr"><?php echo esc_html($slug_decoded); ?></code>
                <?php if ($rev_by) : ?> • تاییدشده توسط: <strong><?php echo esc_html($rev_by); ?></strong><?php endif; ?>
              </div>

              <?php if ($review_target) : ?>
                <div class="reject-box" style="border-color:#1e8449;background:#eafaf1">
                  <strong>بازنویسی صفحه زنده (بدون URL موازی):</strong>
                  پس از تایید، این محتوا روی
                  <a href="<?php echo esc_url(get_permalink($review_target)); ?>" target="_blank" rel="noopener"><?php echo esc_html(get_permalink($review_target)); ?></a>
                  (ID <?php echo (int) $review_target_id; ?>) ادغام می‌شود و این پیش‌نویس به زباله‌دان می‌رود. برای money page نیازی به ۳۰۱ نیست.
                </div>
              <?php endif; ?>

              <?php if (!$is_ascii_slug) : ?>
                <div class="slug-warn">⚠️ هشدار سئو: اسلاگ این مطلب فارسی یا غیراستاندارد است (<code dir="ltr"><?php echo esc_html($slug_decoded); ?></code>).</div>
              <?php endif; ?>

              <?php if ($prev_note) : ?>
                <div class="reject-box"><strong>توضیح اصلاحیه قبلی معاونت درمان:</strong> <?php echo esc_html($prev_note); ?></div>
              <?php endif; ?>
              <?php $ai_review_note = get_post_meta($current_post->ID, '_aramis_med_ai_review_note', true); if ($ai_review_note) : ?>
                <div class="reject-box"><strong>یادداشت بازبینی:</strong> <?php echo esc_html($ai_review_note); ?></div>
              <?php endif; ?>

              <?php
              $featured_id = (int) get_post_thumbnail_id($current_post);
              $featured_source = $featured_id > 0 ? 'self' : '';
              if ($featured_id <= 0 && $review_target_id > 0) {
                  $featured_id = (int) get_post_thumbnail_id($review_target_id);
                  if ($featured_id > 0) {
                      $featured_source = 'target';
                  }
              }
              if ($featured_id <= 0) {
                  $attached = get_attached_media('image', $current_post);
                  if (!empty($attached)) {
                      $first = reset($attached);
                      $featured_id = (int) $first->ID;
                      $featured_source = 'attached';
                  }
              }
              if ($featured_id <= 0 && $review_target_id > 0) {
                  $attached = get_attached_media('image', $review_target_id);
                  if (!empty($attached)) {
                      $first = reset($attached);
                      $featured_id = (int) $first->ID;
                      $featured_source = 'attached_target';
                  }
              }
              if ($featured_id > 0) :
                  $featured_alt = trim((string) get_post_meta($featured_id, '_wp_attachment_image_alt', true));
                  if ($featured_alt === '') {
                      $featured_alt = $current_post->post_title;
                  }
                  $featured_caption = [
                      'self'            => 'عکس شاخص',
                      'target'          => 'عکس شاخص — از صفحه زنده (هدف ادغام)',
                      'attached'        => 'تصویر پیوست مطلب (عکس شاخص رسمی تنظیم نشده)',
                      'attached_target' => 'تصویر پیوست صفحه زنده (عکس شاخص رسمی تنظیم نشده)',
                  ][$featured_source] ?? 'عکس شاخص';
                  ?>
                <figure class="preview-featured">
                  <?php echo wp_get_attachment_image($featured_id, 'large', false, [
                      'alt' => $featured_alt,
                  ]); ?>
                  <figcaption class="preview-featured-caption"><?php echo esc_html($featured_caption); ?></figcaption>
                </figure>
              <?php else : ?>
                <div class="slug-warn" style="margin-top:14px">🖼 عکس شاخص برای این مطلب تنظیم نشده است.</div>
              <?php endif; ?>

              <div id="aramisMedReaderBody" class="preview-body">
                <?php
                $aramis_med_allowed = wp_kses_allowed_html('post');
                $aramis_med_allowed['bdi'] = [
                    'class' => true,
                    'dir'   => true,
                    'lang'  => true,
                    'id'    => true,
                    'style' => true,
                ];
                echo wp_kses(apply_filters('the_content', $current_post->post_content), $aramis_med_allowed);
                ?>
              </div>

              <div class="actions">
                <?php if ($read_only) : ?>
                  <div class="ro-note">
                    👁 شما با نقش <strong>صاحب امتیاز</strong> وارد شده‌اید؛ این کارتابل برای شما <strong>فقط مشاهده</strong> است.
                    تایید علمی، رد و برگشت برای اصلاح، یا تغییر وضعیت فقط توسط <strong>معاون درمان فعال</strong> یا مدیر سایت انجام می‌شود.
                  </div>
                  <?php if ($current_post->post_status === 'publish') : ?>
                    <a class="btn btn-outline" href="<?php echo esc_url(get_permalink($current_post)); ?>" target="_blank" rel="noopener">🔗 مشاهده مطلب منتشرشده در سایت</a>
                  <?php endif; ?>
                <?php else : ?>
                  <form method="post">
                    <?php wp_nonce_field('aramis_med_review_action'); ?>
                    <input type="hidden" name="post_id" value="<?php echo (int) $current_post->ID; ?>">
                    <label style="display:block;font-weight:700;font-size:.88rem;margin-bottom:6px">توضیح اصلاحی (در صورت رد و برگشت به ادمین):</label>
                    <textarea name="reject_note" placeholder="توضیح اصلاحی برای ادمین سیستم..."></textarea>
                    <div class="btn-row" style="margin-top:12px">
                      <button type="submit" name="aramis_med_action" value="approve_publish" class="btn btn-approve"><?php echo $review_target ? '✅ تایید علمی و اعمال روی صفحه زنده' : '✅ تایید علمی و انتشار'; ?></button>
                      <button type="submit" name="aramis_med_action" value="reject_return" class="btn btn-reject">↩️ رد و برگشت برای اصلاح</button>
                      <a class="btn btn-outline" href="<?php echo esc_url(get_edit_post_link($current_post->ID)); ?>" target="_blank">✏️ ویرایش در وردپرس</a>
                    </div>
                  </form>
                <?php endif; ?>
              </div>
            <?php else : ?>
              <p class="meta">مطلبی برای بررسی انتخاب نشده است.</p>
            <?php endif; ?>
          </section>
        </main>
      </div>

      <nav class="mob-bottom-nav" aria-label="ناوبری پایین معاونت درمان">
        <a class="<?php echo $tab === 'pending' ? 'active' : ''; ?>" href="<?php echo esc_url(home_url('/?aramis_medical_dashboard=1&tab=pending')); ?>"><span>🩺</span><span>در انتظار (<?php echo count($pending_posts); ?>)</span></a>
        <a class="<?php echo $tab === 'approved' ? 'active' : ''; ?>" href="<?php echo esc_url(home_url('/?aramis_medical_dashboard=1&tab=approved')); ?>"><span>✅</span><span>منتشرشده</span></a>
        <a class="<?php echo $tab === 'rejected' ? 'active' : ''; ?>" href="<?php echo esc_url(home_url('/?aramis_medical_dashboard=1&tab=rejected')); ?>"><span>↩️</span><span>برگشتی</span></a>
        <a href="<?php echo esc_url(home_url('/?aramis_leads_list=1')); ?>"><span>📋</span><span>لیدها</span></a>
      </nav>

      <script>
        var aramisMedFontSize = 1.0;
        function aramisMedZoom(delta) {
          aramisMedFontSize = (delta === 0) ? 1.0 : Math.min(1.55, Math.max(0.8, aramisMedFontSize + delta));
          var el = document.getElementById('aramisMedReaderBody');
          if (el) el.style.fontSize = aramisMedFontSize.toFixed(2) + 'rem';
        }
      </script>
    </body>
    </html>
    <?php
    exit;
});

// 4. E-E-A-T Medical Review Badge for single.php (always preserves immutable historical reviewer)
function aramis_render_medical_review_badge($post_id) {
    $rev           = aramis_get_post_medical_reviewer($post_id);
    $deputy_name   = $rev['name'];
    $deputy_url    = $rev['url'];
    $director_name = get_post_meta($post_id, '_aramis_med_license_holder', true) ?: (aramis_get_option('medical_director_name') ?: 'دکتر علی‌اکبر تسویه‌چی');
    $reviewed_at   = get_post_meta($post_id, '_aramis_med_reviewed_at', true) ?: get_the_modified_date('c', $post_id);
    $ts = strtotime($reviewed_at) ?: time();
    $display_date = function_exists('aramis_jalali_datetime') ? aramis_jalali_datetime($ts) : date_i18n('Y/m/d', $ts);
    $name_html = $deputy_url
        ? '<a href="' . esc_url($deputy_url) . '" target="_blank" rel="noopener" style="color:var(--primary-dark);font-weight:800;border-bottom:1px dashed var(--primary);">' . esc_html($deputy_name) . '</a>'
        : '<strong>' . esc_html($deputy_name) . '</strong>';
    ?>
    <aside class="aramis-med-review-box" style="margin:24px 0;padding:18px 20px;background:var(--primary-soft);border:1px solid #bce0e2;border-right:4px solid var(--primary);border-radius:14px">
      <div style="font-weight:800;color:var(--primary-dark);font-size:.98rem;margin-bottom:6px">🩺 تایید و بازبینی علمی (استاندارد بالینی آرامیس)</div>
      <div style="font-size:.9rem;color:#2c3e45;line-height:1.85">
        این مطلب از نظر علمی و بالینی توسط <?php echo $name_html; ?> (معاون درمان مرکز خدمات پزشکی و پرستاری در منزل آرامیس) زیر نظر <strong><?php echo esc_html($director_name); ?></strong> (صاحب امتیاز و مسئول فنی مجموعه) بازبینی و تایید شده است.
        <span style="display:inline-block;margin-right:8px;color:#5a6b73;font-size:.82rem">آخرین بازبینی: <?php echo esc_html($display_date); ?></span>
      </div>
    </aside>
    <?php
}
