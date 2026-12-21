<?php
/** Stable, share-only aliases for public content and active profiles. */
if (!defined('ABSPATH')) {
    exit;
}

function aramis_short_target(int $id): ?WP_Post {
    $post = $id > 0 ? get_post($id) : null;
    return $post instanceof WP_Post && in_array($post->post_type, ['post', 'page', 'aramis_profile'], true)
        && $post->post_status === 'publish' && $post->post_password === ''
        && ($post->post_type !== 'aramis_profile' || !aramis_profile_cooperation_ended($id)) ? $post : null;
}

function aramis_short_key(string $kind, string $code): string {
    return 'aramis_share_' . $kind . '_' . $code;
}

function aramis_short_url(string $kind, string $code): string {
    return home_url('/' . $kind . '/' . $code);
}

function aramis_short_code(string $code): bool {
    return (bool) preg_match('/\A[a-z0-9][a-z0-9-]{1,39}\z/D', $code);
}

function aramis_short_reserved_collision(string $kind, string $code): bool {
    $page = get_page_by_path($kind . '/' . $code);
    return $page instanceof WP_Post && $page->post_status === 'publish';
}

function aramis_short_insert(string $key, array $record): bool {
    global $wpdb;
    // INSERT IGNORE is atomic: simultaneous creators cannot replace a claimed alias.
    $saved = $wpdb->query($wpdb->prepare(
        "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'no')",
        $key, maybe_serialize($record)
    ));
    wp_cache_delete($key, 'options');
    wp_cache_delete('notoptions', 'options');
    return $saved === 1;
}

function aramis_short_auto_code(int $id): string {
    return 'a' . base_convert((string) $id, 10, 36);
}

function aramis_short_state(array $record): string {
    $now = time();
    if (!empty($record['paused'])) return 'paused';
    if (!empty($record['end']) && $now >= $record['end']) return 'expired';
    if (!aramis_short_target((int) $record['target'])) return 'unavailable';
    if (!empty($record['start']) && $now < $record['start']) return 'scheduled';
    return 'active';
}

// WordPress already strips its installation subdirectory in $wp->request.
// Match the actual request path, not public query parameters. No rewrite flush is needed.
add_action('parse_request', static function ($wp): void {
    if (!preg_match('#\A([sf])/([a-z0-9][a-z0-9-]{1,39})\z#D', $wp->request, $match)) return;
    if (aramis_short_reserved_collision($match[1], $match[2])) return;
    if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
    do_action('litespeed_control_set_nocache', 'Aramis timed short link');
    nocache_headers();
    header('X-Robots-Tag: noindex, follow', true);
    header('X-Content-Type-Options: nosniff', true);
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method !== 'GET' && $method !== 'HEAD') {
        header('Allow: GET, HEAD');
        status_header(405);
        exit;
    }
    $record = get_option(aramis_short_key($match[1], $match[2]));
    $state = is_array($record) ? aramis_short_state($record) : 'unavailable';
    if ($state === 'active') {
        $url = get_permalink((int) $record['target']);
        $home = wp_parse_url(home_url('/'));
        $dest = $url ? wp_parse_url($url) : false;
        // An alias resolves to a published object, never to an arbitrary host or another alias.
        $base_path = trailingslashit($home['path'] ?? '/');
        if (is_array($dest) && ($dest['scheme'] ?? '') === ($home['scheme'] ?? '')
            && strtolower($dest['host'] ?? '') === strtolower($home['host'] ?? '')
            && ($dest['port'] ?? null) === ($home['port'] ?? null)
            && !isset($dest['user']) && !isset($dest['pass'])
            && str_starts_with($dest['path'] ?? '/', $base_path)
            && !preg_match('#\A[fs]/[a-z0-9-]+/?\z#D', substr($dest['path'] ?? '/', strlen($base_path)))
            && wp_safe_redirect($url, 302, 'Aramis Short Links')) exit;
        $state = 'unavailable';
    }
    status_header($state === 'expired' ? 410 : 404);
    header('Content-Type: text/html; charset=UTF-8');
    if ($method !== 'HEAD') {
        $messages = [
            'expired' => 'اعتبار این لینک به پایان رسیده است.',
            'scheduled' => 'زمان استفاده از این لینک هنوز نرسیده است.',
        ];
        $message = $messages[$state] ?? 'این لینک در دسترس نیست.';
        echo '<!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'
            . esc_html($message) . '</title><main><h1>' . esc_html($message) . '</h1><p><a href="'
            . esc_url(home_url('/')) . '">بازگشت به سایت آرامیس</a></p></main></html>';
    }
    exit;
}, -100);

function aramis_short_admin_url(array $query = []): string {
    return add_query_arg(array_merge(['page' => 'aramis-short-links'], $query), admin_url('admin.php'));
}

function aramis_short_qr_url(string $kind, string $code): string {
    return add_query_arg(['action' => 'aramis_short_qr', 'kind' => $kind, 'code' => $code], admin_url('admin-post.php'));
}

add_action('admin_post_aramis_short_qr', static function (): void {
    $kind = aramis_short_input($_GET, 'kind');
    $code = aramis_short_input($_GET, 'code');
    $record = in_array($kind, ['s', 'f'], true) && aramis_short_code($code)
        ? get_option(aramis_short_key($kind, $code)) : false;
    if (!is_array($record) || !current_user_can('manage_options')) {
        wp_die('لینک پیدا نشد یا اجازهٔ دسترسی ندارید.', '', ['response' => 404]);
    }
    nocache_headers();
    header('X-Robots-Tag: noindex, nofollow', true);
    header('Content-Type: text/html; charset=UTF-8');
    $url = aramis_short_url($kind, $code);
    $base = get_template_directory_uri();
    ?>
    <!doctype html>
    <html lang="fa" dir="rtl"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR لینک کوتاه آرامیس</title>
    <link rel="stylesheet" href="<?php echo esc_url($base . '/assets/css/short-links-qr.css'); ?>">
    <script defer src="<?php echo esc_url($base . '/assets/vendor/qrcode/qrcode.js?v=2.0.4'); ?>"></script>
    <script defer src="<?php echo esc_url($base . '/assets/js/short-links.js?v=1'); ?>"></script>
    </head><body><main>
        <p>آرامیس / لینک‌های کوتاه</p>
        <h1>QR لینک کوتاه</h1>
        <p>این کد را می‌توانید برای چاپ یا ارسال دانلود کنید.</p>
        <?php if (aramis_short_state($record) !== 'active') : ?><p role="status">این لینک در حال حاضر فعال نیست.</p><?php endif; ?>
        <div id="aramis-qr" data-aramis-qr-url="<?php echo esc_url($url); ?>" data-aramis-qr-filename="<?php echo esc_attr('aramis-' . $kind . '-' . $code); ?>"></div>
        <p><a dir="ltr" href="<?php echo esc_url($url); ?>"><?php echo esc_html($url); ?></a></p>
        <p><a class="button" id="aramis-qr-download" hidden>دانلود SVG</a> <button class="button" type="button" data-aramis-short-copy="<?php echo esc_url($url); ?>">کپی لینک</button></p>
        <noscript><p>برای ساخت تصویر QR جاوااسکریپت مرورگر را فعال کنید.</p></noscript>
    </main></body></html>
    <?php
    exit;
});

function aramis_short_script(): void {
    $script = '/assets/js/short-links.js';
    wp_enqueue_script('aramis-short-links', get_template_directory_uri() . $script, [],
        (string) filemtime(get_template_directory() . $script), true);
}

add_action('wp_enqueue_scripts', static function (): void {
    if (is_admin_bar_showing() && is_singular(['post', 'page', 'aramis_profile']) && !is_preview() && !get_query_var('aramis_intro_profile')
        && current_user_can('manage_options') && aramis_short_target(get_queried_object_id())) {
        aramis_short_script();
    }
});

add_action('admin_bar_menu', static function ($bar): void {
    if (is_admin() || !is_singular(['post', 'page', 'aramis_profile']) || is_preview() || get_query_var('aramis_intro_profile')) return;
    $id = get_queried_object_id();
    if (!current_user_can('manage_options') || !aramis_short_target($id)) return;
    $code = aramis_short_auto_code($id);
    $record = get_option(aramis_short_key('s', $code));
    $create_url = add_query_arg(['action' => 'aramis_short_auto', 'id' => $id,
        '_wpnonce' => wp_create_nonce('aramis_short_auto_' . $id)], admin_url('admin-post.php'));
    $bar->add_node([
        'id' => 'aramis-short-link',
        'title' => $record ? 'کپی لینک کوتاه' : 'ساخت لینک کوتاه',
        'href' => $create_url,
    ]);
    $bar->add_node([
        'id' => 'aramis-short-link-qr',
        'title' => 'نمایش QR',
        'href' => $record ? aramis_short_qr_url('s', $code) : add_query_arg('qr', '1', $create_url),
        'meta' => ['target' => '_blank', 'rel' => 'noopener'],
    ]);
}, 85);

function aramis_short_get_auto(int $id): string {
    $code = aramis_short_auto_code($id);
    if (aramis_short_reserved_collision('s', $code)) return '';
    $key = aramis_short_key('s', $code);
    $current = get_option($key);
    if (!is_array($current)) {
        aramis_short_insert($key, ['target' => $id, 'start' => 0, 'end' => 0, 'paused' => false, 'created' => time()]);
        $current = get_option($key);
    }
    return is_array($current) && (int) $current['target'] === $id ? aramis_short_url('s', $code) : '';
}

add_action('admin_post_aramis_short_auto', static function (): void {
    $id = absint($_REQUEST['id'] ?? 0);
    if (!current_user_can('manage_options') || !aramis_short_target($id)) wp_die('دسترسی ندارید.', '', ['response' => 403]);
    check_admin_referer('aramis_short_auto_' . $id);
    $posting = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
    $url = $posting ? aramis_short_get_auto($id) : '';
    if ($posting && isset($_POST['json'])) {
        if (!$url) wp_send_json_error(['message' => 'لینک کوتاه ذخیره نشد.'], 500);
        $record = get_option(aramis_short_key('s', aramis_short_auto_code($id)));
        wp_send_json_success(['url' => $url, 'state' => aramis_short_state($record)]);
    }
    if ($posting && !$url) wp_die('لینک کوتاه ذخیره نشد.', '', ['response' => 500]);
    if ($url && aramis_short_input($_REQUEST, 'qr') === '1') {
        wp_safe_redirect(aramis_short_qr_url('s', aramis_short_auto_code($id)), 303);
        exit;
    }
    if ($url) {
        echo '<p><label for="aramis-short-copy">لینک کوتاه:</label> <input readonly dir="ltr" id="aramis-short-copy" size="38" value="'
            . esc_attr($url) . '"></p><p><a href="' . esc_url(get_permalink($id)) . '">بازگشت به محتوا</a></p>';
    } else {
        echo '<form method="post" dir="rtl" action="' . esc_url(admin_url('admin-post.php')) . '">';
        wp_nonce_field('aramis_short_auto_' . $id);
        if (aramis_short_input($_GET, 'qr') === '1') echo '<input type="hidden" name="qr" value="1">';
        echo '<input type="hidden" name="action" value="aramis_short_auto"><input type="hidden" name="id" value="' . esc_attr($id)
            . '"><button type="submit">ساخت یا نمایش لینک کوتاه</button></form>';
    }
    wp_die('', 'لینک کوتاه آرامیس', ['response' => 200]);
});

add_action('admin_menu', static function (): void {
    $hook = add_submenu_page(ARAMIS_ADMIN_PARENT, 'لینک‌های کوتاه آرامیس', 'لینک‌های کوتاه آرامیس', 'manage_options',
        'aramis-short-links', 'aramis_short_admin');
    add_action('admin_print_scripts-' . $hook, 'aramis_short_script');
});

function aramis_short_input(array $source, string $key): string {
    return isset($source[$key]) && is_string($source[$key]) ? trim(wp_unslash($source[$key])) : '';
}

function aramis_short_date(string $value): ?int {
    if ($value === '') return 0;
    $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value, wp_timezone());
    return $date && $date->format('Y-m-d\TH:i') === $value && $date->getTimestamp() > 0
        ? $date->getTimestamp() : null;
}

add_action('admin_post_aramis_short_save', static function (): void {
    if (!current_user_can('manage_options')) wp_die('دسترسی ندارید.', '', ['response' => 403]);
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') wp_die('این درخواست مجاز نیست.', '', ['response' => 405]);
    check_admin_referer('aramis_short_save');
    $kind = aramis_short_input($_POST, 'kind');
    $code = strtolower(aramis_short_input($_POST, 'code'));
    $editing = aramis_short_input($_POST, 'mode') === 'edit';
    if (!in_array($kind, ['s', 'f'], true) || !aramis_short_code($code) || (!$editing && $kind !== 'f')) {
        wp_die('مسیر یا نام لینک معتبر نیست.', '', ['response' => 400, 'back_link' => true]);
    }
    if (aramis_short_reserved_collision($kind, $code)) {
        wp_die('این نشانی قبلاً متعلق به یک برگه است.', '', ['response' => 409, 'back_link' => true]);
    }
    $key = aramis_short_key($kind, $code);
    $old = get_option($key);
    if (($editing && !is_array($old)) || (!$editing && $old !== false)) {
        wp_die('لینک پیدا نشد یا این نام قبلاً استفاده شده است.', '', ['response' => 409, 'back_link' => true]);
    }
    $id = $kind === 's' ? (int) $old['target'] : absint(aramis_short_input($_POST, 'target'));
    $start = aramis_short_date(aramis_short_input($_POST, 'start'));
    $end = aramis_short_date(aramis_short_input($_POST, 'end'));
    if (($kind === 'f' && !aramis_short_target($id) && (!$editing || $id !== (int) $old['target']))
        || $start === null || $end === null || ($start && $end && $end <= $start)) {
        wp_die('مقصد باید عمومی باشد و پایان باید بعد از شروع باشد.', '', ['response' => 400, 'back_link' => true]);
    }
    $record = ['target' => $id, 'start' => $start, 'end' => $end, 'paused' => isset($_POST['paused']),
        'created' => (int) ($old['created'] ?? time())];
    $saved = $editing ? ($old === $record || update_option($key, $record, false)) : aramis_short_insert($key, $record);
    if (!$saved) wp_die('ذخیره انجام نشد. اگر نام تکراری است، نام دیگری بزنید.', '', ['response' => 409, 'back_link' => true]);
    do_action('litespeed_purge_url', aramis_short_url($kind, $code));
    wp_safe_redirect(aramis_short_admin_url(['tab' => $kind, 'kind' => $kind, 'code' => $code, 'saved' => '1']));
    exit;
});

function aramis_short_admin(): void {
    if (!current_user_can('manage_options')) return;
    global $wpdb;
    $tab = aramis_short_input($_GET, 'tab');
    $tab = in_array($tab, ['s', 'f'], true) ? $tab : 'all';
    $form_kind = aramis_short_input($_GET, 'kind');
    $form_code = aramis_short_input($_GET, 'code');
    $editing = in_array($form_kind, ['s', 'f'], true) && aramis_short_code($form_code)
        ? get_option(aramis_short_key($form_kind, $form_code)) : false;
    $labels = ['all' => 'همه', 's' => 'خودکار /s/', 'f' => 'دستی /f/'];
    $states = ['active' => 'فعال', 'paused' => 'متوقف', 'expired' => 'منقضی', 'scheduled' => 'زمان‌بندی‌شده', 'unavailable' => 'مقصد در دسترس نیست'];
    $q = substr(sanitize_text_field(aramis_short_input($_GET, 'q')), 0, 40);
    $query_page = min(100000, max(1, absint($_GET['links_page'] ?? 1)));
    $prefix = 'aramis_share_' . ($tab !== 'all' ? $tab . '_' : '');
    $like = $wpdb->esc_like($prefix) . '%';
    $search = $q === '' ? '%' : ($tab === 'all' ? $wpdb->esc_like('aramis_share_') . '_' . $wpdb->esc_like('_') : $wpdb->esc_like($prefix))
        . '%' . $wpdb->esc_like($q) . '%';
    // Indexed option-name prefix; aliases are not autoloaded and create no public post type.
    $count = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE %s AND option_name LIKE %s", $like, $search));
    $pages = max(1, (int) ceil($count / 25));
    $query_page = min($pages, $query_page);
    $names = $wpdb->get_col($wpdb->prepare("SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s AND option_name LIKE %s ORDER BY option_name LIMIT %d OFFSET %d",
        $like, $search, 25, ($query_page - 1) * 25));
    $format_date = static function (int $ts): string {
        return $ts ? wp_date('Y-m-d H:i', $ts) : '—';
    };
    ?>
    <div class="wrap">
        <h1>لینک‌های کوتاه آرامیس</h1>
        <p>خودکار: از نوار بالای برگه یا مقاله. دستی: نام دلخواه و مقصد انتخابی. هیچ‌کدام جای نشانی اصلی محتوا را نمی‌گیرند.</p>
        <?php if (aramis_short_input($_GET, 'saved') === '1') : ?><div class="notice notice-success is-dismissible"><p>لینک ذخیره شد.</p></div><?php endif; ?>
        <h2><?php echo $editing ? 'ویرایش لینک' : 'ساخت لینک دستی'; ?></h2>
        <?php if ($editing) : ?>
            <p><a class="button" target="_blank" rel="noopener" href="<?php echo esc_url(aramis_short_qr_url($form_kind, $form_code)); ?>">نمایش و دانلود QR</a>
                <button type="button" class="button" data-aramis-short-copy="<?php echo esc_url(aramis_short_url($form_kind, $form_code)); ?>">کپی لینک</button></p>
        <?php else : ?><p class="description">پس از ذخیره، QR لینک قابل نمایش و دانلود است.</p><?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('aramis_short_save'); ?>
            <input type="hidden" name="action" value="aramis_short_save">
            <input type="hidden" name="kind" value="<?php echo esc_attr($editing ? $form_kind : 'f'); ?>">
            <input type="hidden" name="mode" value="<?php echo $editing ? 'edit' : 'create'; ?>">
            <table class="form-table"><tbody>
                <tr><th scope="row"><label for="aramis-short-code">نشانی کوتاه</label></th><td dir="ltr" style="text-align:right">
                    <code>/<?php echo esc_html($editing ? $form_kind : 'f'); ?>/</code>
                    <input id="aramis-short-code" name="code" required maxlength="40" pattern="[a-zA-Z0-9][a-zA-Z0-9\-]{1,39}" value="<?php echo esc_attr($editing ? $form_code : ''); ?>" <?php wp_readonly((bool) $editing); ?> placeholder="rio">
                    <p class="description" dir="rtl">۲ تا ۴۰ حرف لاتین، عدد یا خط تیره؛ برای حفظ لینک‌های پخش‌شده، نشانی بعد از ساخت ثابت است.</p>
                </td></tr>
                <tr><th scope="row"><label for="aramis-short-target">مقصد</label></th><td>
                    <?php if ($editing && $form_kind === 's') : ?>
                        <?php echo esc_html(get_the_title((int) $editing['target']) ?: 'محتوای حذف‌شده'); ?> <span class="description">(مقصد خودکار ثابت است.)</span>
                    <?php else : ?>
                        <div data-aramis-target-picker hidden>
                          <div style="display:flex;flex-wrap:wrap;gap:.45rem 1rem;align-items:end;margin-block:.1rem .5rem">
                            <label for="aramis-short-target-search">جست‌وجوی مقصد<br><input type="search" dir="auto" id="aramis-short-target-search" maxlength="100" class="regular-text" placeholder="عنوان، نامک یا شناسه" aria-controls="aramis-short-target" autocomplete="off"></label>
                            <label for="aramis-short-target-type">نوع محتوا<br><select id="aramis-short-target-type" aria-controls="aramis-short-target">
                              <option value="">همهٔ نوع‌ها</option>
                              <option value="page">برگه</option><option value="post">نوشته</option><option value="aramis_profile">پروفایل فعال</option>
                            </select></label>
                            <button type="button" class="button" data-aramis-target-clear>پاک‌کردن فیلتر</button>
                          </div>
                          <p class="description" id="aramis-short-target-status" role="status" aria-live="polite"></p>
                        </div>
                        <select name="target" id="aramis-short-target" required aria-describedby="aramis-short-target-status" style="max-width:100%"><option value="">یک مقصد عمومی انتخاب کنید</option>
                            <?php $current = (int) ($editing['target'] ?? 0);
                            if ($current && !aramis_short_target($current)) : ?>
                                <option value="<?php echo $current; ?>" selected data-aramis-target-unavailable>مقصد فعلی در دسترس نیست</option>
                            <?php endif;
                            foreach (['page'=>'برگه‌ها','post'=>'نوشته‌ها','aramis_profile'=>'پروفایل‌های فعال'] as $type=>$label) : ?>
                                <optgroup label="<?php echo esc_attr($label); ?>" data-aramis-target-type="<?php echo esc_attr($type); ?>">
                                <?php
                                $destinations=get_posts(['post_type'=>$type,'post_status'=>'publish','has_password'=>false,
                                    'numberposts'=>-1,'orderby'=>'title','order'=>'ASC','update_post_term_cache'=>false]);
                                foreach ($destinations as $destination) {
                                    $id=(int)$destination->ID;
                                    if (!aramis_short_target($id)) continue;
                                    printf('<option value="%d" data-aramis-target-slug="%s"%s>%s</option>', $id,
                                        esc_attr(rawurldecode($destination->post_name)),selected($current,$id,false),
                                        esc_html((get_the_title($id)?:'بدون عنوان').' (#'.$id.')'));
                                }
                                ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </td></tr>
                <?php foreach (['start' => 'شروع اعتبار', 'end' => 'پایان اعتبار'] as $field => $title) : ?>
                    <tr><th scope="row"><label for="aramis-short-<?php echo esc_attr($field); ?>"><?php echo esc_html($title); ?></label></th>
                        <td><input type="datetime-local" dir="ltr" id="aramis-short-<?php echo esc_attr($field); ?>" name="<?php echo esc_attr($field); ?>"
                            value="<?php echo esc_attr(!empty($editing[$field]) ? wp_date('Y-m-d\TH:i', $editing[$field]) : ''); ?>">
                            <span class="description"><?php echo $field === 'start' ? 'خالی = فوری' : 'خالی = بدون انقضا'; ?></span></td></tr>
                <?php endforeach; ?>
                <tr><th scope="row">وضعیت</th><td><label><input type="checkbox" name="paused" <?php checked(!empty($editing['paused'])); ?>> توقف دستی</label>
                    <p class="description">تقویم ورودی میلادی؛ ساعت بر اساس تنظیمات وردپرس: <bdi><?php echo esc_html(wp_timezone_string()); ?></bdi>.</p></td></tr>
            </tbody></table>
            <?php submit_button($editing ? 'ذخیره تغییرات' : 'ساخت لینک دستی', 'primary', 'submit', false); ?>
            <?php if ($editing) : ?><a class="button" href="<?php echo esc_url(aramis_short_admin_url(['tab' => $tab])); ?>">بازگشت</a><?php endif; ?>
        </form>
        <hr>
        <nav class="nav-tab-wrapper" aria-label="نوع لینک"><?php foreach ($labels as $value => $label) : ?>
            <a class="nav-tab<?php echo $value === $tab ? ' nav-tab-active' : ''; ?>" href="<?php echo esc_url(aramis_short_admin_url(['tab' => $value])); ?>"><?php echo esc_html($label); ?></a>
        <?php endforeach; ?></nav>
        <form method="get" action="<?php echo esc_url(admin_url('admin.php')); ?>">
            <input type="hidden" name="page" value="aramis-short-links"><input type="hidden" name="tab" value="<?php echo esc_attr($tab); ?>">
            <p><label for="aramis-short-q">جست‌وجوی کد</label> <input type="search" dir="ltr" id="aramis-short-q" name="q" value="<?php echo esc_attr($q); ?>" maxlength="40">
            <?php submit_button('جست‌وجو', 'secondary', 'search', false); ?> <span><?php echo esc_html(number_format_i18n($count)); ?> لینک</span></p>
        </form>
        <table class="widefat striped"><thead><tr><th>نشانی کوتاه</th><th>نوع</th><th>مقصد</th><th>شروع</th><th>پایان</th><th>وضعیت</th><th>کارها</th></tr></thead><tbody>
            <?php if (!$names) : ?><tr><td colspan="7">لینکی پیدا نشد.</td></tr><?php endif; ?>
            <?php foreach ($names as $name) :
                if (!preg_match('/\Aaramis_share_([sf])_([a-z0-9-]+)\z/', $name, $parts)) continue;
                $record = get_option($name);
                if (!is_array($record)) continue;
                [, $kind, $code] = $parts;
                $url = aramis_short_url($kind, $code);
                $state = aramis_short_state($record);
                $target = get_post((int) $record['target']);
                ?>
                <tr><td><code dir="ltr">/<?php echo esc_html($kind . '/' . $code); ?></code></td>
                    <td><?php echo esc_html($labels[$kind]); ?></td>
                    <td><?php echo esc_html($target ? ($target->post_title ?: 'بدون عنوان') : 'حذف‌شده'); ?></td>
                    <td><bdi><?php echo esc_html($format_date((int) $record['start'])); ?></bdi></td>
                    <td><bdi><?php echo esc_html($format_date((int) $record['end'])); ?></bdi></td>
                    <td><?php echo esc_html($states[$state]); ?></td>
                    <td><a href="<?php echo esc_url(aramis_short_admin_url(['tab' => $tab, 'kind' => $kind, 'code' => $code])); ?>">ویرایش</a>
                        <a target="_blank" rel="noopener" href="<?php echo esc_url(aramis_short_qr_url($kind, $code)); ?>">QR</a>
                        <button type="button" class="button button-small" data-aramis-short-copy="<?php echo esc_url($url); ?>">کپی</button>
                        <?php if ($state === 'active') : ?><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">باز کردن</a><?php endif; ?>
                    </td></tr>
            <?php endforeach; ?>
        </tbody></table>
        <?php if ($pages > 1) : ?><p>صفحه <?php echo esc_html(number_format_i18n($query_page)); ?> از <?php echo esc_html(number_format_i18n($pages)); ?>
            <?php if ($query_page > 1) : ?><a class="button" href="<?php echo esc_url(aramis_short_admin_url(['tab' => $tab, 'q' => $q, 'links_page' => $query_page - 1])); ?>">قبلی</a><?php endif; ?>
            <?php if ($query_page < $pages) : ?><a class="button" href="<?php echo esc_url(aramis_short_admin_url(['tab' => $tab, 'q' => $q, 'links_page' => $query_page + 1])); ?>">بعدی</a><?php endif; ?>
        </p><?php endif; ?>
    </div>
    <?php
}

add_action('add_meta_boxes', static function ($type): void {
    if (!current_user_can('manage_options') || !in_array($type, ['post', 'page', 'aramis_profile'], true)) return;
    add_meta_box('aramis-short-links', 'لینک کوتاه و QR آرامیس', static function (WP_Post $post): void {
        if (!aramis_short_target($post->ID) || !current_user_can('manage_options')) {
            echo '<p>ساخت لینک کوتاه و QR پس از انتشار عمومی محتوا در دسترس است.</p>';
            return;
        }
        $code = aramis_short_auto_code($post->ID);
        $record = get_option(aramis_short_key('s', $code));
        $action = add_query_arg(['action' => 'aramis_short_auto', 'id' => $post->ID,
            '_wpnonce' => wp_create_nonce('aramis_short_auto_' . $post->ID)], admin_url('admin-post.php'));
        $qr = $record ? aramis_short_qr_url('s', $code) : add_query_arg('qr', '1', $action);
        echo '<p><a class="button" data-aramis-short-auto href="' . esc_url($action) . '">'
            . ($record ? 'کپی لینک کوتاه' : 'ساخت لینک کوتاه') . '</a></p>';
        echo '<p><a class="button" data-aramis-short-qr target="_blank" rel="noopener" href="'
            . esc_url($qr) . '">نمایش و دانلود QR</a></p>';
        if ($record && aramis_short_state($record) !== 'active') echo '<p>لینک در حال حاضر فعال نیست.</p>';
    }, $type, 'side');
}, 10, 1);

add_action('admin_enqueue_scripts', static function (string $hook): void {
    if (!in_array($hook, ['post.php', 'post-new.php'], true)) return;
    $screen = get_current_screen();
    if (current_user_can('manage_options') && $screen && in_array($screen->post_type, ['post', 'page', 'aramis_profile'], true)) aramis_short_script();
});
