<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Custom Post Type: aramis_lead (سیستم ثبت و پیگیری لیدها)
 */
add_action('init', function () {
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
        'capability_type' => 'post',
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
 * Send Kavenegar Template SMS (verify/lookup.json) to one or more admin numbers
 */
function aramis_send_kavenegar_template_sms(string $lead_phone, string $service, string $area): string {
    if (!aramis_get_option('kavenegar_enabled')) {
        return 'disabled';
    }
    $api_key  = trim((string) aramis_get_option('kavenegar_api_key'));
    $template = trim((string) aramis_get_option('kavenegar_template'));
    $phones   = trim((string) aramis_get_option('kavenegar_phones'));

    if (!$api_key || !$template || !$phones) {
        return 'missing_config';
    }

    // Kavenegar lookup tokens cannot contain spaces; sanitize tokens cleanly
    $t1 = preg_replace('/\s+/', '', $lead_phone);
    $t2 = mb_substr(preg_replace('/\s+/', '_', trim($service)), 0, 35);
    $t3 = mb_substr(preg_replace('/\s+/', '_', trim($area)), 0, 25);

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
            ],
        ]);
        if (is_wp_error($response)) {
            $results[] = $receptor . ':error';
        } else {
            $code = wp_remote_retrieve_response_code($response);
            $results[] = $receptor . ':' . $code;
        }
    }

    return implode(' | ', $results);
}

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

    update_post_meta($post_id, '_aramis_phone', $phone);
    update_post_meta($post_id, '_aramis_service', $service);
    update_post_meta($post_id, '_aramis_area', $area);
    update_post_meta($post_id, '_aramis_notes', $notes);
    update_post_meta($post_id, '_aramis_lat', $lat);
    update_post_meta($post_id, '_aramis_lng', $lng);
    update_post_meta($post_id, '_aramis_status', 'new');

    $sms_log = aramis_send_kavenegar_template_sms($phone, $service, $area ?: 'تهران');
    update_post_meta($post_id, '_aramis_sms_log', $sms_log);

    $sla = aramis_get_option('sla_text') ?: 'حدود ۱ ساعت';
    wp_send_json_success([
        'id'      => $post_id,
        'message' => sprintf(
            'سپاس %s عزیز؛ درخواست «%s» برای منطقه «%s» با کد پیگیری #%d ثبت شد. کارشناسان ما پس از بررسی، ظرف %s با شماره %s تماس می‌گیرند.',
            $name,
            $service,
            $area ?: 'تهران',
            $post_id,
            $sla,
            $phone
        ),
    ]);
}
add_action('wp_ajax_aramis_submit_lead', 'aramis_handle_lead_submission');
add_action('wp_ajax_nopriv_aramis_submit_lead', 'aramis_handle_lead_submission');
