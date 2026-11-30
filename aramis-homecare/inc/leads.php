<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Custom Post Type: aramis_lead (سیستم ثبت و پیگیری لیدها)
 * + Dedicated WordPress Role: aramis_dispatcher (دیسپچر آرامیس)
 */
function aramis_setup_dispatcher_role(): void {
    $caps = [
        'read'                        => true,
        'read_aramis_lead'            => true,
        'read_private_aramis_leads'   => true,
        'edit_aramis_lead'            => true,
        'edit_aramis_leads'           => true,
        'edit_others_aramis_leads'    => true,
        'edit_published_aramis_leads' => true,
    ];

    if (!get_role('aramis_dispatcher')) {
        add_role('aramis_dispatcher', 'دیسپچر آرامیس', $caps);
    }

    $admin = get_role('administrator');
    if ($admin) {
        foreach (array_keys($caps) as $cap) {
            $admin->add_cap($cap);
        }
        $admin->add_cap('publish_aramis_leads');
        $admin->add_cap('delete_aramis_lead');
        $admin->add_cap('delete_aramis_leads');
        $admin->add_cap('delete_others_aramis_leads');
        $admin->add_cap('delete_published_aramis_leads');
    }
}
add_action('after_switch_theme', 'aramis_setup_dispatcher_role');

add_action('init', function () {
    aramis_setup_dispatcher_role();

    register_post_type('aramis_lead', [
        'labels' => [
            'name'          => 'پذیرش و لیدها',
            'singular_name' => 'لید',
            'menu_name'     => 'پذیرش و لیدها',
            'all_items'     => 'همه لیدها',
            'edit_item'     => 'بررسی و پیگیری لید',
        ],
        'public'          => false,
        'show_ui'         => true,
        'menu_icon'       => 'dashicons-clipboard',
        'menu_position'   => 59,
        'supports'        => ['title'],
        'capability_type' => ['aramis_lead', 'aramis_leads'],
        'map_meta_cap'    => true,
    ]);
});

function aramis_lead_statuses(): array {
    return [
        'new'         => 'جدید (پیگیری نشده)',
        'in_progress' => 'در حال پیگیری',
        'followed_up' => 'پیگیری شده',
        'completed'   => 'تکمیل شده',
        'cancelled'   => 'لغو شده',
    ];
}

// Filter leads by follow-up status in WP Admin list
add_action('restrict_manage_posts', function ($post_type) {
    if ($post_type !== 'aramis_lead') {
        return;
    }
    $current  = sanitize_key($_GET['aramis_lead_status'] ?? '');
    $statuses = aramis_lead_statuses();
    echo '<select name="aramis_lead_status"><option value="">همه وضعیت‌های پیگیری</option>';
    foreach ($statuses as $k => $label) {
        echo '<option value="' . esc_attr($k) . '" ' . selected($current, $k, false) . '>' . esc_html($label) . '</option>';
    }
    echo '</select>';
});

add_action('pre_get_posts', function ($query) {
    if (!is_admin() || !$query->is_main_query() || $query->get('post_type') !== 'aramis_lead') {
        return;
    }
    if (!empty($_GET['aramis_lead_status'])) {
        $query->set('meta_key', '_aramis_status');
        $query->set('meta_value', sanitize_key($_GET['aramis_lead_status']));
    }
});

// Admin columns for quick follow-up visibility
add_filter('manage_aramis_lead_posts_columns', function ($cols) {
    return [
        'cb'         => $cols['cb'],
        'title'      => 'نام متقاضی',
        'lead_phone' => 'شماره تماس',
        'lead_srv'   => 'خدمت / بسته',
        'lead_area'  => 'منطقه',
        'lead_map'   => 'موقعیت نقشه',
        'lead_stat'  => 'وضعیت پیگیری',
        'date'       => 'تاریخ ثبت',
    ];
});

add_action('manage_aramis_lead_posts_custom_column', function ($col, $post_id) {
    $statuses = aramis_lead_statuses();
    switch ($col) {
        case 'lead_phone':
            $phone = get_post_meta($post_id, '_aramis_phone', true);
            echo '<a href="tel:' . esc_attr($phone) . '" dir="ltr">' . esc_html($phone) . '</a>';
            break;
        case 'lead_srv':
            echo esc_html(get_post_meta($post_id, '_aramis_service', true));
            break;
        case 'lead_area':
            echo esc_html(get_post_meta($post_id, '_aramis_area', true));
            break;
        case 'lead_map':
            $lat = get_post_meta($post_id, '_aramis_lat', true);
            $lng = get_post_meta($post_id, '_aramis_lng', true);
            if ($lat && $lng) {
                $url = 'https://www.google.com/maps?q=' . rawurlencode($lat . ',' . $lng);
                echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener">مشاهده روی نقشه</a>';
            } else {
                echo '—';
            }
            break;
        case 'lead_stat':
            $st = get_post_meta($post_id, '_aramis_status', true) ?: 'new';
            $color = $st === 'new' ? '#d97706' : ($st === 'followed_up' || $st === 'completed' ? '#059669' : '#0b6e75');
            echo '<span style="display:inline-block;padding:3px 10px;border-radius:999px;background:' . esc_attr($color) . ';color:#fff;font-size:12px;font-weight:700;">' . esc_html($statuses[$st] ?? $st) . '</span>';
            break;
    }
}, 10, 2);

// Meta box for editing follow-up status & notes
add_action('add_meta_boxes', function () {
    add_meta_box('aramis_lead_details', 'جزئیات پذیرش و وضعیت پیگیری', 'aramis_render_lead_metabox', 'aramis_lead', 'normal', 'high');
});

function aramis_render_lead_metabox($post): void {
    wp_nonce_field('aramis_save_lead_meta', 'aramis_lead_meta_nonce');
    $phone   = get_post_meta($post->ID, '_aramis_phone', true);
    $service = get_post_meta($post->ID, '_aramis_service', true);
    $area    = get_post_meta($post->ID, '_aramis_area', true);
    $notes   = get_post_meta($post->ID, '_aramis_notes', true);
    $lat     = get_post_meta($post->ID, '_aramis_lat', true);
    $lng     = get_post_meta($post->ID, '_aramis_lng', true);
    $status  = get_post_meta($post->ID, '_aramis_status', true) ?: 'new';
    $staff   = get_post_meta($post->ID, '_aramis_followup_note', true);
    $sms_log = get_post_meta($post->ID, '_aramis_sms_log', true);
    $statuses = aramis_lead_statuses();
    ?>
    <table class="form-table" dir="rtl">
      <tr><th>شماره تماس</th><td><strong dir="ltr"><?php echo esc_html($phone); ?></strong></td></tr>
      <tr><th>خدمت / بسته</th><td><?php echo esc_html($service); ?></td></tr>
      <tr><th>منطقه</th><td><?php echo esc_html($area); ?></td></tr>
      <tr><th>توضیحات متقاضی</th><td><?php echo nl2br(esc_html($notes)); ?></td></tr>
      <?php if ($lat && $lng) : ?>
        <tr>
          <th>موقعیت ثبت‌شده</th>
          <td>
            <code dir="ltr"><?php echo esc_html($lat . ', ' . $lng); ?></code>
            — <a href="<?php echo esc_url('https://www.google.com/maps?q=' . rawurlencode($lat . ',' . $lng)); ?>" target="_blank" rel="noopener">باز کردن در نقشه</a>
          </td>
        </tr>
      <?php endif; ?>
      <tr>
        <th>وضعیت پیگیری</th>
        <td>
          <select name="aramis_status">
            <?php foreach ($statuses as $k => $label) : ?>
              <option value="<?php echo esc_attr($k); ?>" <?php selected($status, $k); ?>><?php echo esc_html($label); ?></option>
            <?php endforeach; ?>
          </select>
        </td>
      </tr>
      <tr>
        <th>یادداشت کارشناس پیگیری</th>
        <td><textarea name="aramis_followup_note" rows="3" class="large-text"><?php echo esc_textarea($staff); ?></textarea></td>
      </tr>
      <?php if ($sms_log) : ?>
        <tr><th>گزارش پیامک کاوه‌نگار</th><td><code><?php echo esc_html($sms_log); ?></code></td></tr>
      <?php endif; ?>
    </table>
    <?php
}

add_action('save_post_aramis_lead', function ($post_id) {
    if (!isset($_POST['aramis_lead_meta_nonce']) || !wp_verify_nonce($_POST['aramis_lead_meta_nonce'], 'aramis_save_lead_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['aramis_status'])) {
        update_post_meta($post_id, '_aramis_status', sanitize_key($_POST['aramis_status']));
    }
    if (isset($_POST['aramis_followup_note'])) {
        update_post_meta($post_id, '_aramis_followup_note', sanitize_textarea_field($_POST['aramis_followup_note']));
    }
});

/**
 * Translate Kavenegar status codes to clear Persian messages
 */
function aramis_kavenegar_error_label(int $code): string {
    $map = [
        200 => 'ارسال موفق',
        400 => 'پارامترها ناقص است',
        401 => 'حساب کاربری غیرفعال است',
        403 => 'API Key نامعتبر است',
        411 => 'شماره گیرنده نامعتبر است',
        418 => 'اعتبار حساب کاوه‌نگار کافی نیست',
        424 => 'الگوی (Template) مورد نظر پیدا نشد یا هنوز در کاوه‌نگار تایید نشده است',
        426 => 'استفاده از این متد نیازمند سرویس پیشرفته است',
        431 => 'ساختار توکن صحیح نیست (در توکن نباید فاصله/Space باشد)',
        432 => 'پارامتر توکن در متن الگو پیدا نشد',
    ];
    return $map[$code] ?? ('خطای کاوه‌نگار کد ' . $code);
}

/**
 * Send Kavenegar Template SMS (verify/lookup.json)
 * Template format:
 *   سرویس: %token   -> Requested service name
 *   مشاهده: %token2 -> Unique private lead link (requires WP login)
 *   تماس: %token3   -> Lead sender mobile phone
 */
function aramis_send_kavenegar_template_sms(string $service, string $lead_url, string $lead_phone): string {
    if (!aramis_get_option('kavenegar_enabled')) {
        return 'غیرفعال (از تنظیمات آرامیس فعال کنید)';
    }
    $api_key  = trim((string) aramis_get_option('kavenegar_api_key'));
    $template = trim((string) aramis_get_option('kavenegar_template'));
    $phones   = trim((string) aramis_get_option('kavenegar_phones'));

    if (!$api_key || !$template || !$phones) {
        return 'تنظیمات ناقص (API Key، نام الگو یا شماره گیرنده خالی است)';
    }

    // Kavenegar lookup tokens strictly forbid spaces, ZWNJ, commas, ?, &, =
    $clean_service = str_replace(["\u{200c}", "\u{200f}", '،', ',', '(', ')', '/', '\\', ':'], '-', trim($service));
    $clean_service = preg_replace('/[\s\-_]+/u', '-', $clean_service);
    $clean_service = trim((string) preg_replace('/[^\p{L}\p{N}\-]/u', '', $clean_service), '-');
    $t1            = $clean_service ? mb_substr($clean_service, 0, 30) : 'سفارش-آرامیس';

    // Convert ?aramis_lead_id=ID&k=KEY into Kavenegar-safe short link: domain.ir/l-ID-KEY
    $t2 = trim($lead_url);
    if (preg_match('/aramis_lead_id=(\d+)&k=([a-zA-Z0-9]+)/', $t2, $m)) {
        $host = wp_parse_url(home_url('/'), PHP_URL_HOST) ?: 'homecarearamis.ir';
        $t2   = $host . '/l-' . $m[1] . '-' . $m[2];
    } else {
        $t2 = preg_replace('#^https?://#', '', $t2);
        $t2 = preg_replace('/[^a-zA-Z0-9\.\-\/]/', '', $t2);
    }

    $t3 = preg_replace('/[^0-9]/', '', trim($lead_phone));
    if (!$t3) {
        $t3 = '09120000000';
    }

    $recipients = array_filter(array_map('trim', explode(',', $phones)));
    $results    = [];

    foreach ($recipients as $receptor) {
        $url = sprintf(
            'https://api.kavenegar.com/v1/%s/verify/lookup.json',
            rawurlencode($api_key)
        );
        $response = wp_remote_post($url, [
            'timeout' => 10,
            'body'    => [
                'receptor' => $receptor,
                'template' => $template,
                'token'    => $t1,
                'token2'   => $t2,
                'token3'   => $t3,
                'type'     => 'sms',
            ],
        ]);
        if (is_wp_error($response)) {
            $results[] = $receptor . ' => خطای ارتباط: ' . $response->get_error_message();
        } else {
            $http_code = (int) wp_remote_retrieve_response_code($response);
            $body      = json_decode((string) wp_remote_retrieve_body($response), true);
            $kv_status = (int) ($body['return']['status'] ?? $http_code);
            $kv_msg    = (string) ($body['return']['message'] ?? '');
            $fa_label  = aramis_kavenegar_error_label($kv_status);
            $masked_k  = strlen($api_key) > 10 ? substr($api_key, 0, 6) . '...' . substr($api_key, -4) : '***';
            $results[] = sprintf('%s => [%d] %s%s (الگو: %s | کلید: %s)', $receptor, $kv_status, $fa_label, $kv_msg ? ' - ' . $kv_msg : '', $template, $masked_k);
        }
    }

    return implode(' | ', $results);
}

add_action('wp_ajax_aramis_test_kavenegar_sms', function () {
    check_ajax_referer('aramis_test_sms', 'nonce');
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['message' => 'عدم دسترسی'], 403);
    }
    $result = aramis_send_kavenegar_template_sms('تست-آرامیس', home_url('/?aramis_lead_id=1&k=test'), '09120000000');
    $ok     = str_contains($result, '[200]');
    if ($ok) {
        wp_send_json_success(['message' => '✓ ' . $result]);
    }
    wp_send_json_error(['message' => '✕ ' . $result]);
});

/**
 * Private Logged-In Lead View & Quick Follow-Up Page (?aramis_lead_id=ID&k=SECRET)
 */
add_action('template_redirect', function () {
    // Support Kavenegar-safe short lead link: /l-123-secretkey
    $req_uri = $_SERVER['REQUEST_URI'] ?? '';
    if (preg_match('#^/l-(\d+)-([a-zA-Z0-9]+)/?$#', (string) wp_parse_url($req_uri, PHP_URL_PATH), $m)) {
        $_GET['aramis_lead_id'] = $m[1];
        $_GET['k']              = $m[2];
    }

    if (empty($_GET['aramis_lead_id'])) {
        return;
    }

    $lead_id = (int) $_GET['aramis_lead_id'];
    $key     = sanitize_text_field($_GET['k'] ?? '');

    if (!is_user_logged_in()) {
        $current_url = (is_ssl() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        wp_safe_redirect(wp_login_url($current_url));
        exit;
    }

    if (!current_user_can('aramis_manage_leads') && !current_user_can('edit_aramis_leads') && !current_user_can('manage_options')) {
        wp_die('شما مجوز مشاهده این لید را ندارید.', 'عدم دسترسی', ['response' => 403]);
    }

    $post = get_post($lead_id);
    $saved_key = get_post_meta($lead_id, '_aramis_secret_key', true);
    if (!$post || $post->post_type !== 'aramis_lead' || !$saved_key || !hash_equals($saved_key, $key)) {
        wp_die('لینک لید نامعتبر است یا یافت نشد.', 'یافت نشد', ['response' => 404]);
    }

    $updated_msg = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aramis_quick_nonce']) && wp_verify_nonce($_POST['aramis_quick_nonce'], 'aramis_quick_lead_' . $lead_id)) {
        if (!empty($_POST['new_status'])) {
            update_post_meta($lead_id, '_aramis_status', sanitize_key($_POST['new_status']));
        }
        if (isset($_POST['followup_note'])) {
            update_post_meta($lead_id, '_aramis_followup_note', sanitize_textarea_field($_POST['followup_note']));
        }
        $updated_msg = 'وضعیت پیگیری با موفقیت ثبت شد.';
    }

    $name    = get_post_meta($lead_id, '_aramis_name', true) ?: $post->post_title;
    $phone   = get_post_meta($lead_id, '_aramis_phone', true);
    $service = get_post_meta($lead_id, '_aramis_service', true);
    $area    = get_post_meta($lead_id, '_aramis_area', true);
    $notes   = get_post_meta($lead_id, '_aramis_notes', true);
    $lat     = get_post_meta($lead_id, '_aramis_lat', true);
    $lng     = get_post_meta($lead_id, '_aramis_lng', true);
    $status  = get_post_meta($lead_id, '_aramis_status', true) ?: 'new';
    $staff   = get_post_meta($lead_id, '_aramis_followup_note', true);
    $statuses = aramis_lead_statuses();
    ?>
    <!DOCTYPE html>
    <html lang="fa" dir="rtl">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <meta name="robots" content="noindex, nofollow" />
      <title>جزئیات لید #<?php echo esc_html($lead_id); ?> | آرامیس</title>
      <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/fonts/vazirmatn.css'); ?>" />
      <style>
        *,*::before,*::after{box-sizing:border-box;}
        body{font-family:Vazirmatn,Tahoma,sans-serif;background:#f2f7f8;color:#102a43;margin:0;padding:14px;}
        .card{max-width:560px;margin:0 auto;background:#fff;border-radius:18px;padding:18px;box-shadow:0 10px 30px rgba(7,78,83,.08);border:1px solid #e2ecee;}
        .topbar{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid #eef4f5;}
        .back-link{display:inline-flex;align-items:center;gap:5px;color:#074e53;font-weight:700;font-size:.84rem;text-decoration:none;background:#e6f4f4;padding:6px 12px;border-radius:9px;}
        .badge{display:inline-block;padding:4px 12px;border-radius:999px;background:#0b6e75;color:#fff;font-size:.8rem;font-weight:700;}
        .row{padding:10px 0;border-bottom:1px solid #f0f5f6;font-size:.92rem;line-height:1.7;}
        .row strong{color:#074e53;display:inline-block;min-width:90px;}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:11px 14px;border-radius:10px;border:none;font-family:inherit;font-weight:700;cursor:pointer;text-decoration:none;font-size:.88rem;max-width:100%;}
        .btn-done{background:#059669;color:#fff;width:100%;margin-top:10px;}
        .btn-call{background:#0b6e75;color:#fff;width:100%;margin-top:12px;}
        .btn-nav{background:#0284c7;color:#fff;width:100%;margin-top:8px;}
        .actions{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:10px;}
        .btn-soft{background:#e6f4f4;color:#074e53;}
        textarea{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:10px;font-family:inherit;margin-top:10px;}
        .ok{background:#ecfdf5;color:#065f46;padding:10px 14px;border-radius:10px;font-weight:700;margin-bottom:12px;font-size:.88rem;}
      </style>
    </head>
    <body>
      <div class="card">
        <div class="topbar">
          <a href="<?php echo esc_url(admin_url('edit.php?post_type=aramis_lead')); ?>" class="back-link">→ بازگشت به فهرست لیدها</a>
          <span class="badge"><?php echo esc_html($statuses[$status] ?? $status); ?></span>
        </div>
        <h1 style="margin:0 0 12px;font-size:1.12rem;color:#074e53;">جزئیات لید #<?php echo esc_html($lead_id); ?></h1>
        <?php if ($updated_msg) : ?><div class="ok">✓ <?php echo esc_html($updated_msg); ?></div><?php endif; ?>
        <div class="row"><strong>نام:</strong> <?php echo esc_html($name); ?></div>
        <div class="row"><strong>شماره تماس:</strong> <a href="tel:<?php echo esc_attr($phone); ?>" dir="ltr" style="color:#0b6e75;font-weight:800;"><?php echo esc_html($phone); ?></a></div>
        <div class="row"><strong>خدمت:</strong> <?php echo esc_html($service); ?></div>
        <div class="row"><strong>منطقه:</strong> <?php echo esc_html($area ?: 'تهران'); ?></div>
        <?php if ($notes) : ?><div class="row"><strong>توضیحات:</strong> <?php echo nl2br(esc_html($notes)); ?></div><?php endif; ?>

        <a href="tel:<?php echo esc_attr($phone); ?>" class="btn btn-call">تماس مستقیم با سلامتجو</a>
        <?php if ($lat && $lng) : ?>
          <a href="<?php echo esc_attr('geo:' . $lat . ',' . $lng . '?q=' . $lat . ',' . $lng); ?>" class="btn btn-nav">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
            مسیریابی در موبایل (نشان / بلد / نقشه)
          </a>
        <?php endif; ?>

        <form method="post">
          <?php wp_nonce_field('aramis_quick_lead_' . $lead_id, 'aramis_quick_nonce'); ?>
          <textarea name="followup_note" rows="2" placeholder="یادداشت پیگیری کارشناس..."><?php echo esc_textarea($staff); ?></textarea>
          <button type="submit" name="new_status" value="followed_up" class="btn btn-done">✓ انجام شد / پیگیری شد</button>
          <div class="actions">
            <button type="submit" name="new_status" value="in_progress" class="btn btn-soft">در حال پیگیری</button>
            <button type="submit" name="new_status" value="completed" class="btn btn-soft">تکمیل شده</button>
          </div>
        </form>
      </div>
    </body>
    </html>
    <?php
    exit;
});

/**
 * Helper: Get client IP safely
 */
function aramis_get_client_ip(): string {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $candidate = trim($parts[0]);
        if (filter_var($candidate, FILTER_VALIDATE_IP)) {
            $ip = $candidate;
        }
    }
    return $ip;
}

/**
 * Generate a simple, Iran-friendly math CAPTCHA (no external Google dependency)
 */
function aramis_generate_captcha(): array {
    $a = wp_rand(2, 9);
    $b = wp_rand(1, 9);
    $token = wp_generate_password(20, false, false);
    set_transient('aramis_cap_' . $token, (string) ($a + $b), 10 * MINUTE_IN_SECONDS);
    return [
        'token'    => $token,
        'question' => sprintf('حاصل %d + %d چند می‌شود؟', $a, $b),
    ];
}

add_action('wp_ajax_aramis_get_captcha', 'aramis_ajax_get_captcha');
add_action('wp_ajax_nopriv_aramis_get_captcha', 'aramis_ajax_get_captcha');
function aramis_ajax_get_captcha(): void {
    check_ajax_referer('aramis_lead_nonce', 'nonce');
    wp_send_json_success(aramis_generate_captcha());
}

/**
 * AJAX endpoint for front-end admission form submission
 * Enforces CAPTCHA after 3 attempts from the same IP within 30 minutes
 */
function aramis_handle_lead_submission(): void {
    check_ajax_referer('aramis_lead_nonce', 'nonce');

    $ip       = aramis_get_client_ip();
    $rl_key   = 'aramis_rl_' . md5($ip);
    $attempts = (int) get_transient($rl_key);

    // Require CAPTCHA after configured attempts (default 3) in 30 minutes
    $threshold = max(1, (int) aramis_get_option('captcha_threshold'));
    if ($attempts >= $threshold) {
        $cap_token  = sanitize_text_field($_POST['captcha_token'] ?? '');
        $cap_answer = trim(sanitize_text_field($_POST['captcha_answer'] ?? ''));
        // Convert Persian/Arabic digits to English digits
        $cap_answer = strtr($cap_answer, [
            '۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9',
            '٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9',
        ]);
        $expected = $cap_token ? get_transient('aramis_cap_' . $cap_token) : false;

        if (!$expected || $cap_answer !== (string) $expected) {
            $new_cap = aramis_generate_captcha();
            wp_send_json_error([
                'require_captcha'  => true,
                'captcha_token'    => $new_cap['token'],
                'captcha_question' => $new_cap['question'],
                'message'          => 'به‌دلیل ثبت چند درخواست متوالی، لطفاً پاسخ سوال امنیتی زیر را وارد کنید.',
            ], 429);
        }
        delete_transient('aramis_cap_' . $cap_token);
    }

    $name    = sanitize_text_field($_POST['name'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    $service = sanitize_text_field($_POST['service'] ?? '');
    $area    = sanitize_text_field($_POST['area'] ?? '');
    $notes   = sanitize_textarea_field($_POST['notes'] ?? '');
    $lat     = sanitize_text_field($_POST['lat'] ?? '');
    $lng     = sanitize_text_field($_POST['lng'] ?? '');

    if (!$name || !$phone || !$service) {
        wp_send_json_error(['message' => 'لطفاً نام، شماره تماس و نوع خدمت را تکمیل کنید.'], 400);
    }

    // Increment 30-minute IP attempt counter
    set_transient($rl_key, $attempts + 1, 30 * MINUTE_IN_SECONDS);

    $post_id = wp_insert_post([
        'post_type'   => 'aramis_lead',
        'post_status' => 'publish',
        'post_title'  => $name . ' - ' . $phone,
    ]);

    if (is_wp_error($post_id) || !$post_id) {
        wp_send_json_error(['message' => 'خطا در ثبت درخواست. لطفاً مجدداً تلاش کنید.'], 500);
    }

    $secret_key = wp_generate_password(12, false, false);
    update_post_meta($post_id, '_aramis_name', $name);
    update_post_meta($post_id, '_aramis_phone', $phone);
    update_post_meta($post_id, '_aramis_service', $service);
    update_post_meta($post_id, '_aramis_area', $area);
    update_post_meta($post_id, '_aramis_notes', $notes);
    update_post_meta($post_id, '_aramis_lat', $lat);
    update_post_meta($post_id, '_aramis_lng', $lng);
    update_post_meta($post_id, '_aramis_status', 'new');
    update_post_meta($post_id, '_aramis_secret_key', $secret_key);

    $lead_url = add_query_arg([
        'aramis_lead_id' => $post_id,
        'k'              => $secret_key,
    ], home_url('/'));

    $sms_log = aramis_send_kavenegar_template_sms($service, $lead_url, $phone);
    update_post_meta($post_id, '_aramis_sms_log', $sms_log);

    wp_send_json_success([
        'id'      => $post_id,
        'message' => sprintf(
            'سپاس %s عزیز؛ درخواست شما با کد پیگیری #%d با موفقیت ثبت شد. کارشناسان آرامیس در اولین فرصت جهت هماهنگی با شماره %s تماس خواهند گرفت.',
            $name,
            $post_id,
            $phone
        ),
    ]);
}
add_action('wp_ajax_aramis_submit_lead', 'aramis_handle_lead_submission');
add_action('wp_ajax_nopriv_aramis_submit_lead', 'aramis_handle_lead_submission');
