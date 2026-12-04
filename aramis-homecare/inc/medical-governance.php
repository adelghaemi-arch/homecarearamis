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
});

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

// Add quick admin menu link to Clinical Review Dashboard
add_action('admin_menu', function () {
    add_menu_page(
        'داشبورد معاونت درمان',
        'معاونت درمان',
        'aramis_med_approve',
        'aramis-medical-dashboard-redirect',
        function () {
            wp_safe_redirect(home_url('/?aramis_medical_dashboard=1'));
            exit;
        },
        'dashicons-heart',
        26
    );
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

    if (!$is_active_dep && !current_user_can('manage_options')) {
        wp_die('شما در حال حاضر به عنوان معاون درمان فعال انتخاب نشده‌اید و مجوز دسترسی به این کارتابل را ندارید.', 'عدم دسترسی', ['response' => 403]);
    }

    $deputy_name   = $active_deputy['name'];
    $deputy_url    = $active_deputy['url'];
    $director_name = aramis_get_option('medical_director_name') ?: 'دکتر علی‌اکبر تسویه‌چی';
    $flash_msg     = '';

    // Handle Approve / Reject POST actions
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aramis_med_action'], $_POST['post_id'], $_POST['_wpnonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'aramis_med_review_action')) {
            $pid    = (int) $_POST['post_id'];
            $action = sanitize_key($_POST['aramis_med_action']);
            $note   = isset($_POST['reject_note']) ? sanitize_textarea_field(wp_unslash($_POST['reject_note'])) : '';

            if ($pid > 0 && get_post($pid)) {
                if ($action === 'approve_publish') {
                    wp_update_post(['ID' => $pid, 'post_status' => 'publish']);
                    // Permanently freeze historical reviewer snapshot on this post
                    update_post_meta($pid, '_aramis_med_reviewed_uid', $active_deputy['user_id'] ?: $current_uid);
                    update_post_meta($pid, '_aramis_med_reviewed_by', $deputy_name);
                    update_post_meta($pid, '_aramis_med_reviewed_url', $deputy_url);
                    update_post_meta($pid, '_aramis_med_reviewed_at', current_time('c'));
                    update_post_meta($pid, '_aramis_med_license_holder', $director_name);
                    delete_post_meta($pid, '_aramis_med_reject_note');
                    $flash_msg = '✅ مطلب با تایید علمی ' . esc_html($deputy_name) . ' منتشر شد و سابقه تایید به‌صورت دائمی ثبت گردید.';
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

    $pending_posts = get_posts([
        'post_type'      => ['post', 'page', 'aramis_area'],
        'post_status'    => 'aramis_med_review',
        'posts_per_page' => 50,
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ]);
    $approved_posts = get_posts([
        'post_type'      => ['post', 'page', 'aramis_area'],
        'post_status'    => 'publish',
        'posts_per_page' => 30,
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ]);
    $rejected_posts = get_posts([
        'post_type'      => ['post', 'page', 'aramis_area'],
        'post_status'    => 'draft',
        'posts_per_page' => 30,
        'meta_key'       => '_aramis_med_reject_note',
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ]);

    $active_list = $pending_posts;
    if ($tab === 'approved') {
        $active_list = $approved_posts;
    } elseif ($tab === 'rejected') {
        $active_list = $rejected_posts;
    }

    $current_post = $view_id ? get_post($view_id) : (!empty($active_list) ? $active_list[0] : null);

    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow', true);
    ?>
    <!DOCTYPE html>
    <html lang="fa" dir="rtl">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="robots" content="noindex, nofollow">
      <title>داشبورد معاونت درمان آرامیس — <?php echo esc_html($deputy_name); ?></title>
      <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/fonts/vazirmatn.css'); ?>">
      <style>
        *{box-sizing:border-box}
        body{margin:0;font-family:'Vazirmatn',Tahoma,sans-serif;background:#f3f7f8;color:#142329;line-height:1.8}
        .layout{display:grid;grid-template-columns:280px 1fr;min-height:100vh}
        .sidebar{background:#0b3a40;color:#fff;padding:22px 18px;display:flex;flex-direction:column;gap:14px}
        .brand{border-bottom:1px solid rgba(255,255,255,.15);padding-bottom:14px}
        .brand h1{margin:0 0 4px;font-size:1.05rem;color:#fff}
        .brand p{margin:0;font-size:.82rem;color:#bfe7e7}
        .nav-link{display:flex;align-items:center;justify-content:space-between;padding:11px 14px;border-radius:12px;color:#e6f4f4;text-decoration:none;font-size:.9rem;font-weight:600;transition:.15s}
        .nav-link:hover,.nav-link.active{background:rgba(255,255,255,.14);color:#fff}
        .nav-link.leads-btn{background:#0b6e75;border:1px solid rgba(255,255,255,.25);margin-top:8px}
        .badge{background:#e67e22;color:#fff;padding:2px 8px;border-radius:999px;font-size:.78rem;font-weight:700}
        .badge.ok{background:#1e8449}
        .main{padding:24px;display:grid;grid-template-columns:320px 1fr;gap:20px;align-items:start}
        .card{background:#fff;border:1px solid #d9e6ea;border-radius:16px;padding:18px;box-shadow:0 6px 20px rgba(11,58,64,.05)}
        .flash{grid-column:1/-1;background:#e8f8f0;border:1px solid #8ad4ad;color:#145a32;padding:12px 16px;border-radius:12px;font-weight:700}
        .list-item{display:block;padding:12px;border:1px solid #e4eef1;border-radius:12px;margin-bottom:10px;text-decoration:none;color:inherit;transition:.15s}
        .list-item:hover,.list-item.selected{border-color:#0b6e75;background:#f0f9f9}
        .list-item h3{margin:0 0 4px;font-size:.93rem;color:#0b3a40}
        .meta{font-size:.78rem;color:#5a6b73}
        .slug-warn{background:#fff3cd;border:1px solid #f0c36d;color:#7a4f01;padding:8px 12px;border-radius:10px;font-size:.82rem;margin:10px 0}
        .reject-box{background:#fdecea;border:1px solid #f5b7b1;color:#78281f;padding:10px 14px;border-radius:10px;font-size:.86rem;margin:10px 0}
        .preview-body{border-top:1px solid #e4eef1;margin-top:14px;padding-top:14px;max-height:480px;overflow-y:auto;font-size:.95rem}
        .preview-body img{max-width:100%;height:auto;border-radius:10px}
        .actions{margin-top:18px;border-top:2px solid #e4eef1;padding-top:16px;display:flex;flex-direction:column;gap:12px}
        textarea{width:100%;padding:10px 12px;border:1px solid #cbd9de;border-radius:10px;font-family:inherit;font-size:.9rem;min-height:76px}
        .btn-row{display:flex;gap:10px;flex-wrap:wrap}
        .btn{border:none;border-radius:10px;padding:11px 18px;font-family:inherit;font-weight:700;cursor:pointer;font-size:.92rem}
        .btn-approve{background:#1e8449;color:#fff}
        .btn-reject{background:#c0392b;color:#fff}
        .btn-outline{background:#fff;border:1px solid #0b6e75;color:#0b6e75;text-decoration:none;display:inline-flex;align-items:center}
        @media(max-width:980px){.layout{grid-template-columns:1fr}.main{grid-template-columns:1fr}}
      </style>
    </head>
    <body>
      <div class="layout">
        <aside class="sidebar">
          <div class="brand">
            <h1>🩺 داشبورد معاونت درمان</h1>
            <p><?php echo esc_html($deputy_name); ?></p>
            <p style="font-size:.75rem;opacity:.85;margin-top:4px">زیر نظر: <?php echo esc_html($director_name); ?> (صاحب امتیاز)</p>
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

          <section class="card">
            <h2 style="margin:0 0 12px;font-size:1rem">فهرست مطالب (<?php echo count($active_list); ?>)</h2>
            <?php if (empty($active_list)) : ?>
              <p class="meta">در این بخش مطلبی وجود ندارد.</p>
            <?php else : ?>
              <?php foreach ($active_list as $p) : ?>
                <a class="list-item <?php echo ($current_post && $current_post->ID === $p->ID) ? 'selected' : ''; ?>" href="<?php echo esc_url(home_url('/?aramis_medical_dashboard=1&tab=' . $tab . '&view=' . $p->ID)); ?>">
                  <h3><?php echo esc_html($p->post_title ?: '(بدون عنوان)'); ?></h3>
                  <div class="meta">شناسه #<?php echo (int) $p->ID; ?> • اسلاگ: <span dir="ltr"><?php echo esc_html(urldecode($p->post_name)); ?></span></div>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </section>

          <section class="card">
            <?php if ($current_post) :
              $slug_decoded = urldecode($current_post->post_name);
              $is_ascii_slug = (bool) preg_match('/^[a-z0-9\-]+$/', $slug_decoded);
              $prev_note = get_post_meta($current_post->ID, '_aramis_med_reject_note', true);
              $rev_by    = get_post_meta($current_post->ID, '_aramis_med_reviewed_by', true);
            ?>
              <h2 style="margin:0 0 6px;font-size:1.2rem;color:#0b3a40"><?php echo esc_html($current_post->post_title); ?></h2>
              <div class="meta">
                نوع: <strong><?php echo esc_html($current_post->post_type); ?></strong> •
                اسلاگ: <code dir="ltr"><?php echo esc_html($slug_decoded); ?></code>
                <?php if ($rev_by) : ?> • تاییدشده توسط: <strong><?php echo esc_html($rev_by); ?></strong><?php endif; ?>
              </div>

              <?php if (!$is_ascii_slug) : ?>
                <div class="slug-warn">⚠️ هشدار سئو: اسلاگ این مطلب فارسی یا غیراستاندارد است (<code dir="ltr"><?php echo esc_html($slug_decoded); ?></code>). پیشنهاد می‌شود قبل از انتشار به اسلاگ انگلیسی اصلاح شود.</div>
              <?php endif; ?>

              <?php if ($prev_note) : ?>
                <div class="reject-box"><strong>توضیح اصلاحیه قبلی معاونت درمان:</strong> <?php echo esc_html($prev_note); ?></div>
              <?php endif; ?>

              <div class="preview-body">
                <?php echo wp_kses_post(apply_filters('the_content', $current_post->post_content)); ?>
              </div>

              <div class="actions">
                <form method="post">
                  <?php wp_nonce_field('aramis_med_review_action'); ?>
                  <input type="hidden" name="post_id" value="<?php echo (int) $current_post->ID; ?>">
                  <label style="display:block;font-weight:700;font-size:.88rem;margin-bottom:6px">توضیح اصلاحی (در صورت رد و برگشت به ادمین سیستم):</label>
                  <textarea name="reject_note" placeholder="مثلاً: لطفاً خط قرمزهای بالینی ارجاع به بیمارستان اضافه شود یا اسلاگ انگلیسی اصلاح گردد..."></textarea>
                  <div class="btn-row" style="margin-top:12px">
                    <button type="submit" name="aramis_med_action" value="approve_publish" class="btn btn-approve">✅ تایید علمی و انتشار</button>
                    <button type="submit" name="aramis_med_action" value="reject_return" class="btn btn-reject">↩️ رد و برگشت به ادمین برای اصلاح</button>
                    <a class="btn btn-outline" href="<?php echo esc_url(get_edit_post_link($current_post->ID)); ?>" target="_blank">✏️ ویرایش در وردپرس</a>
                  </div>
                </form>
              </div>
            <?php else : ?>
              <p class="meta">مطلبی برای بررسی انتخاب نشده است.</p>
            <?php endif; ?>
          </section>
        </main>
      </div>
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
        ? '<a href="' . esc_url($deputy_url) . '" target="_blank" rel="noopener" style="color:#074e53;font-weight:800;border-bottom:1px dashed #0b6e75;">' . esc_html($deputy_name) . '</a>'
        : '<strong>' . esc_html($deputy_name) . '</strong>';
    ?>
    <aside class="aramis-med-review-box" style="margin:24px 0;padding:18px 20px;background:#f0f9f9;border:1px solid #bce0e2;border-right:4px solid #0b6e75;border-radius:14px">
      <div style="font-weight:800;color:#074e53;font-size:.98rem;margin-bottom:6px">🩺 تایید و بازبینی علمی (استاندارد بالینی آرامیس)</div>
      <div style="font-size:.9rem;color:#2c3e45;line-height:1.85">
        این مطلب از نظر علمی و بالینی توسط <?php echo $name_html; ?> (معاون درمان مرکز خدمات پزشکی و پرستاری در منزل آرامیس) زیر نظر <strong><?php echo esc_html($director_name); ?></strong> (صاحب امتیاز و مسئول فنی مجموعه) بازبینی و تایید شده است.
        <span style="display:inline-block;margin-right:8px;color:#5a6b73;font-size:.82rem">آخرین بازبینی: <?php echo esc_html($display_date); ?></span>
      </div>
    </aside>
    <?php
}
