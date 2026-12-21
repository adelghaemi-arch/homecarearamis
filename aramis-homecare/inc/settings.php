<?php
if (!defined('ABSPATH')) {
    exit;
}

function aramis_default_options(): array {
    return [
        // 1. General & Brand
        'brand_name'       => 'آرامیس',
        'brand_subtitle'   => 'پزشکی، پرستاری و ICU در منزل تهران',
        'slogan'           => 'همه از درمان می‌گویند، ما از زندگی',
        'phone_1'          => '۰۲۱-۹۱۰۰۹۳۳۱',
        'phone_1_tel'      => '+982191009331',
        'phone_2'          => '۰۹۹۸-۱۰۰-۹۳۳۱',
        'phone_2_tel'      => '+989981009331',
        'address'          => 'تهران، خیابان شریعتی، پایین‌تر از پل صدر، انتهای بن‌بست الهیه',
        'sla_text'         => 'حدود ۱ ساعت',
        'logo_url'         => 'https://homecarearamis.ir/wp-content/uploads/2025/12/aramis-1.png',
        'footer_logo_url'  => '',
        'site_icon_url'    => '',
        'apple_icon_url'   => '',
        'og_image_url'     => '',
        'hero_image_url'   => 'https://homecarearamis.ir/wp-content/uploads/2026/01/%D8%AE%D8%AF%D9%85%D8%A7%D8%AA-%D8%AF%D8%B1%D9%85%D8%A7%D9%86%DB%8C-%D8%AF%D8%B1-%D9%85%D9%86%D8%B2%D9%84-%D8%A2%D8%B1%D8%A7%D9%85%DB%8C%D8%B3.webp',
        'b2b_catalog_url'  => '',
        'color_theme'      => 'aramis_teal',
        'primary_color'    => '#0b6e75',
        'primary_dark'     => '#074e53',
        'texts'            => [],

        // 2. Typography
        'font_family'      => 'Vazirmatn',
        'base_font_size'   => 16,
        'line_height'      => '1.85',

        // 3. Section Visibility & Editable Content
        'show_services'     => 1,
        'show_packages'     => 1,
        'show_b2b'          => 1,
        'show_areas'        => 1,
        'show_videos'       => 1,
        'show_testimonials' => 1,
        'show_faq'          => 1,
        'show_blog'         => 1,
        'show_profiles'     => 1,

        // 3.b How many items of each section appear on the homepage (0 = show all)
        'count_services'     => 0,
        'count_packages'     => 0,
        'count_areas'        => 6,
        'count_videos'       => 0,
        'count_testimonials' => 0,
        'count_faq'          => 0,
        'count_articles'     => 3,
        'count_profiles'     => 6,

        'hero_intro'        => 'آرامیس به‌عنوان مرکز تخصصی خدمات پزشکی و پرستاری در منزل تهران، با بهره‌گیری از پزشکان، پرستاران و کادر درمان مجرب، خدمات درمانی ایمن، استاندارد و باکیفیت را در منزل شما ارائه می‌دهد.',
        'services_list'     => "کنترل و مدیریت دردهای حاد و مزمن\nطب تسکینی و مراقبت از بیماران پایان حیات (End of Life Care)\nراه‌اندازی و مدیریت ICU در منزل\nمراقبت تخصصی از بیماران مبتلا به بیماری‌های مغز و اعصاب و بیماری‌های ناتوان‌کننده\nمراقبت و درمان بیماران دارای مشکلات تنفسی حاد و مزمن\nمشاوره تخصصی اختلالات خواب توسط پزشک فلوشیپ خواب\nمشاوره تغذیه، رژیم‌درمانی و مدیریت تغذیه بیماران بدحال و افراد مبتلا به چاقی\nغربالگری‌های بالینی، غربالگری سرطان و مشاوره ژنتیک\nبرنامه‌ریزی و مدیریت درمان چاقی از رژیم درمانی تا جراحی و خدمات زیبایی\nانجام سونوگرافی و اکوکاردیوگرافی در منزل",
        'testimonials_list' => "مهرناز عبادی | پشتیبانی و پیگیری تیم آرامیس باعث شد با خیال راحت از خدماتشون استفاده کنیم.\nمجتبی شمس | کیفیت خدمات و برخورد پرستار عالی بود. بدون معطلی خدمات مورد نیاز بیمار ما در منزل انجام شد.\nفاطمه مرادی | خیلی خوبه که بدون مراجعه به مرکز درمانی، همه خدمات در منزل انجام میشه. کاملاً راضی بودیم.",
        'faq_list'          => "خدمات پزشکی و پرستاری در منزل آرامیس شامل چه خدماتی است؟ | شامل ویزیت پزشک در منزل، اعزام پرستار، مراقبت از سالمند و بیمار، تزریقات، سرم‌تراپی، پانسمان، نمونه‌گیری آزمایش، سونوگرافی و ICU در منزل.\nچگونه می‌توان از خدمات پزشک در منزل تهران استفاده کرد؟ | فرم پذیرش آنلاین را تکمیل کنید یا با مرکز تماس بگیرید تا کارشناسان ما شرایط بیمار را بررسی و هماهنگ کنند.\nآیا آرامیس خدمات ICU در منزل ارائه می‌دهد؟ | بله، خدمات مراقبت تخصصی بیماران بدحال و ICU در منزل با کادر درمان مجرب و تجهیزات کامل ارائه می‌شود.\nآیا امکان انجام آزمایش، سونوگرافی و اکو در منزل وجود دارد؟ | بله، نمونه‌گیری آزمایش، سونوگرافی و اکوکاردیوگرافی در منزل توسط تیم تشخیصی آرامیس انجام می‌شود.",
        'aparat_videos'     => "معرفی مرکز خدمات پزشکی و پرستاری در منزل آرامیس |\nراه‌اندازی و مدیریت ICU در منزل |\nنحوه انجام آزمایش، سونوگرافی و اکو در منزل |\nنکات کلیدی مراقبت از سالمندان در منزل |",

        // 4. Form & Map Settings
        'enable_map_picker' => 1, // 1 = نقشه فعال، 0 = فقط آدرس متنی
        'captcha_threshold' => 3, // تعداد تلاش در ۳۰ دقیقه قبل از نمایش کپچا
        'recruitment_portal_enabled' => 0, // Separate, opt-in clinician recruitment link.
        'referral_enabled'  => 0, // 1 = دکمه‌های «ثبت درخواست» به سامانه بیرونی ارجاع می‌شوند
        'referral_url'      => '', // آدرس مقصد، مثلاً https://req.homecarearamis.ir
        'referral_new_tab'  => 0, // 1 = باز کردن مقصد در تب جدید

        // 5. Kavenegar SMS
        'kavenegar_enabled'  => 0,
        'kavenegar_api_key'  => '',
        'kavenegar_template'   => 'AramisNewLead',
        'kavenegar_phones'   => '',

        // 6. eNamad & Footer
        'enamad_code'       => '',
        'footer_copyright'  => '© مرکز خدمات پزشکی و پرستاری در منزل آرامیس تهران',

        // 7. Custom CSS / JS / Header / Footer Codes & API / Clinical Governance
        'custom_css'            => '',
        'code_head'             => '',
        'medical_deputy_user_id' => 0,
        'medical_deputy_name'   => 'دکتر مریم توانای فرهی',
        'medical_director_name' => 'دکتر علی‌اکبر تسویه‌چی',
        'aramis_api_enabled'    => 0,
        'aramis_api_key'        => '',
        'code_body_open'    => '',
        'code_footer'       => '',
    ];
}

function aramis_get_option(string $key) {
    $defaults = aramis_default_options();
    $saved    = get_option('aramis_theme_options', []);
    if (!is_array($saved)) {
        $saved = [];
    }
    return array_key_exists($key, $saved) ? $saved[$key] : ($defaults[$key] ?? '');
}

/**
 * مقصد سامانه/صفحهٔ بیرونی ثبت درخواست (اگر تنظیم شده باشد).
 */
function aramis_referral_url(): string {
    $url = trim((string) aramis_get_option('referral_url'));
    if ($url === '') {
        return '';
    }
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    return (string) esc_url_raw($url);
}

/**
 * آیا ارجاع «ثبت درخواست» به صفحه/سامانه بیرونی فعال است؟
 */
function aramis_referral_active(): bool {
    return (int) aramis_get_option('referral_enabled') === 1 && aramis_referral_url() !== '';
}

/**
 * آدرس نهایی همه دکمه‌های «ثبت درخواست».
 */
function aramis_admission_href(string $fallback = '#admission'): string {
    if (aramis_referral_active()) {
        return aramis_referral_url();
    }
    return $fallback;
}

/**
 * نمایش امن شماره تلفن در چیدمان راست‌به‌چپ.
 * در متن RTL، خط‌تیره میان دو دسته رقم باعث جابه‌جایی (برعکس دیده شدن) شماره می‌شود؛
 * با <bdi dir="ltr"> جهت شماره ایزوله و همیشه درست نمایش داده می‌شود.
 */
function aramis_phone_html($phone): string {
    $phone = trim((string) $phone);
    if ($phone === '') {
        return '';
    }
    return '<bdi class="aramis-phone" dir="ltr">' . esc_html($phone) . '</bdi>';
}

/**
 * صفات تکمیلی لینک ثبت درخواست (تب جدید / امنیت).
 */
function aramis_admission_link_attrs(): string {
    if (aramis_referral_active() && (int) aramis_get_option('referral_new_tab') === 1) {
        return ' target="_blank" rel="noopener noreferrer"';
    }
    return '';
}

add_action('admin_menu', function () {
    add_menu_page(
        'تنظیمات آرامیس',
        'تنظیمات آرامیس',
        'manage_options',
        'aramis-settings',
        'aramis_render_settings_page',
        'dashicons-admin-generic',
        58
    );
});

add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'toplevel_page_aramis-settings') {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_style('aramis-admin-css', get_template_directory_uri() . '/assets/css/admin-settings.css', [], ARAMIS_THEME_VERSION);
    wp_enqueue_script('aramis-admin-js', get_template_directory_uri() . '/assets/js/admin-settings.js', ['jquery'], ARAMIS_THEME_VERSION, true);

    // Palette tokens for the live preview inside the settings screen
    $palettes = [];
    foreach (aramis_color_themes() as $pkey => $ptheme) {
        if ($pkey !== 'custom') {
            $palettes[$pkey] = $ptheme['tokens'];
        }
    }
    wp_localize_script('aramis-admin-js', 'AramisPalettes', [
        'themes' => $palettes,
        'custom' => aramis_active_palette()['tokens'],
    ]);
});

add_action('admin_init', function () {
    register_setting('aramis_settings_group', 'aramis_theme_options', [
        'sanitize_callback' => 'aramis_sanitize_options',
    ]);
});

function aramis_sanitize_options($input): array {
    $defaults = aramis_default_options();
    $input = is_array($input) ? $input : [];
    $previous = array_merge($defaults, (array) get_option('aramis_theme_options', []));
    $clean    = [];

    $text_keys = [
        'brand_name', 'brand_subtitle', 'slogan', 'phone_1', 'phone_1_tel',
        'phone_2', 'phone_2_tel', 'address', 'sla_text', 'primary_color', 'primary_dark',
        'font_family', 'line_height', 'kavenegar_api_key', 'kavenegar_template',
        'kavenegar_phones', 'footer_copyright', 'custom_login_slug',
        'medical_deputy_name', 'medical_director_name', 'aramis_api_key',
    ];
    foreach ($text_keys as $k) {
        $clean[$k] = isset($input[$k]) ? sanitize_text_field($input[$k]) : $defaults[$k];
    }
    $clean['custom_login_slug'] = sanitize_title($clean['custom_login_slug'] ?? '');
    if (in_array($clean['custom_login_slug'], ['wp-admin', 'wp-login', 'admin', 'login'], true)) {
        $clean['custom_login_slug'] = '';
    }

    // Brand colors must be valid hex values (used by the "تم سفارشی" palette)
    foreach (['primary_color', 'primary_dark'] as $ck) {
        if (!function_exists('aramis_is_hex_color') || !aramis_is_hex_color((string) ($clean[$ck] ?? ''))) {
            $clean[$ck] = $defaults[$ck];
        }
    }

    $clean['base_font_size']         = max(13, min(20, (int) ($input['base_font_size'] ?? 16)));
    $clean['captcha_threshold']      = max(1, min(10, (int) ($input['captcha_threshold'] ?? 3)));
    $clean['medical_deputy_user_id'] = max(0, (int) ($input['medical_deputy_user_id'] ?? 0));

    // Homepage item counts per section (0 = نمایش همه)
    foreach (['count_services', 'count_packages', 'count_areas', 'count_videos', 'count_testimonials', 'count_faq', 'count_articles', 'count_profiles'] as $count_key) {
        $clean[$count_key] = max(0, min(60, (int) ($input[$count_key] ?? ($defaults[$count_key] ?? 0))));
    }

    // Track Medical Deputy tenure history whenever active deputy user changes
    $prev_opt = (array) get_option('aramis_theme_options', []);
    $prev_uid = (int) ($prev_opt['medical_deputy_user_id'] ?? 0);
    $new_uid  = $clean['medical_deputy_user_id'];
    if ($new_uid > 0 && $new_uid !== $prev_uid) {
        $history = get_option('aramis_medical_deputy_history', []);
        if (!is_array($history)) {
            $history = [];
        }
        $now_jalali = function_exists('aramis_jalali_datetime') ? aramis_jalali_datetime(time()) : current_time('Y/m/d H:i');
        // Close previous active tenure
        if (!empty($history) && empty($history[0]['to_date'])) {
            $history[0]['to_date'] = $now_jalali;
        }
        $u = get_userdata($new_uid);
        if ($u) {
            array_unshift($history, [
                'user_id'   => $new_uid,
                'name'      => $u->display_name ?: $u->user_login,
                'url'       => $u->user_url ?: '',
                'from_date' => $now_jalali,
                'to_date'   => '',
            ]);
            update_option('aramis_medical_deputy_history', array_slice($history, 0, 50), false);
        }
    }

    foreach (['logo_url', 'footer_logo_url', 'site_icon_url', 'apple_icon_url', 'og_image_url', 'hero_image_url', 'b2b_catalog_url', 'referral_url'] as $k) {
        // An explicit empty string means clear the saved URL; an omitted field must not reset it.
        $raw_url = array_key_exists($k, $input) ? trim((string) $input[$k]) : (string) ($previous[$k] ?? '');
        $clean[$k] = $raw_url === '' ? '' : esc_url_raw($raw_url);
    }

    // Active color theme (a preset palette or the fully custom one)
    $theme_keys = function_exists('aramis_color_themes') ? array_keys(aramis_color_themes()) : ['aramis_teal', 'custom'];
    $theme      = sanitize_key((string) ($input['color_theme'] ?? 'aramis_teal'));
    $clean['color_theme'] = in_array($theme, $theme_keys, true) ? $theme : 'aramis_teal';

    // Editable theme strings (only keys that exist in the registry)
    $clean['texts'] = [];
    $defs = function_exists('aramis_text_defs') ? aramis_text_defs() : [];
    $incoming = (isset($input['texts']) && is_array($input['texts'])) ? $input['texts'] : [];
    foreach ($incoming as $key => $value) {
        $key = sanitize_key((string) $key);
        if (!isset($defs[$key]) || !is_string($value)) {
            continue;
        }
        $type  = $defs[$key]['type'] ?? 'text';
        $clean_value = ($type === 'textarea')
            ? sanitize_textarea_field(wp_unslash($value))
            : sanitize_text_field(wp_unslash($value));
        // Keep intentional blanks ("" / spaces) so templates can hide the UI;
        // do not drop the key — missing key still means "use default".
        $clean['texts'][$key] = trim($clean_value);
    }

    $toggles = [
        'show_services', 'show_packages', 'show_b2b', 'show_areas',
        'show_videos', 'show_testimonials', 'show_faq', 'show_blog', 'show_profiles',
        'enable_map_picker', 'kavenegar_enabled', 'aramis_api_enabled',
        'referral_enabled', 'referral_new_tab', 'recruitment_portal_enabled',
    ];
    foreach ($toggles as $k) {
        $clean[$k] = !empty($input[$k]) ? 1 : 0;
    }

    foreach (['hero_intro', 'services_list', 'testimonials_list', 'faq_list', 'aparat_videos', 'custom_css'] as $k) {
        $clean[$k] = isset($input[$k]) ? sanitize_textarea_field($input[$k]) : $defaults[$k];
    }

    // Raw HTML/JS fields allowed only for administrators with unfiltered_html
    foreach (['enamad_code', 'code_head', 'code_body_open', 'code_footer'] as $k) {
        if (current_user_can('unfiltered_html')) {
            $clean[$k] = isset($input[$k]) ? (string) $input[$k] : $defaults[$k];
        } else {
            $clean[$k] = isset($input[$k]) ? wp_kses_post($input[$k]) : $defaults[$k];
        }
    }

    return $clean;
}

function aramis_render_settings_page(): void {
    if (!current_user_can('manage_options')) {
        return;
    }
    $opt = array_merge(aramis_default_options(), (array) get_option('aramis_theme_options', []));
    ?>
    <div class="wrap aramis-admin-wrap" dir="rtl">
      <div class="aramis-admin-header">
        <div>
          <h1>تنظیمات پوسته آرامیس</h1>
          <p>تنظیمات در ۵ گروه دسته‌بندی شده است: کسب‌وکار · محتوا و ظاهر · فرم و ارتباط · اعتماد و امنیت · توسعه و داده</p>
        </div>
        <span style="background:rgba(255,255,255,0.16); padding:6px 14px; border-radius:999px; font-size:0.8rem;">نسخه <?php echo esc_html(ARAMIS_THEME_VERSION); ?></span>
      </div>
      <?php if (!empty($_GET['aramis_msg'])) : ?>
        <div class="notice notice-success is-dismissible" style="margin:14px 0;padding:10px 14px;font-weight:700;">
          <?php echo esc_html(wp_unslash($_GET['aramis_msg'])); ?>
        </div>
      <?php endif; ?>

      <form method="post" action="options.php">
        <?php settings_fields('aramis_settings_group'); ?>

        <div class="aramis-admin-shell">
          <aside class="aramis-admin-tabs">
            <div class="aramis-tab-group-label">کسب‌وکار</div>
            <button type="button" class="aramis-tab-btn active" data-tab="general">🏥 برند و اطلاعات تماس</button>

            <div class="aramis-tab-group-label">محتوا و ظاهر</div>
            <button type="button" class="aramis-tab-btn" data-tab="palette">🎨 تم رنگی و فونت</button>
            <button type="button" class="aramis-tab-btn" data-tab="media">🖼 لوگو، آیکون و تصاویر</button>
            <button type="button" class="aramis-tab-btn" data-tab="texts">✍️ متن‌ها و محتوا</button>
            <button type="button" class="aramis-tab-btn" data-tab="sections">🧩 نمایش بخش‌ها</button>

            <div class="aramis-tab-group-label">فرم و ارتباط</div>
            <button type="button" class="aramis-tab-btn" data-tab="form-map">📝 فرم پذیرش و نقشه</button>
            <button type="button" class="aramis-tab-btn" data-tab="sms">💬 پیامک کاوه‌نگار</button>

            <div class="aramis-tab-group-label">اعتماد و امنیت</div>
            <button type="button" class="aramis-tab-btn" data-tab="enamad">🛡 اینماد و فوتر</button>
            <button type="button" class="aramis-tab-btn" data-tab="security">🔐 امنیت ورود</button>

            <div class="aramis-tab-group-label">توسعه و داده</div>
            <button type="button" class="aramis-tab-btn" data-tab="codes">💻 کدهای سفارشی</button>
            <button type="button" class="aramis-tab-btn" data-tab="api">🔌 API و اتوماسیون</button>
            <button type="button" class="aramis-tab-btn" data-tab="clinical">🩺 معاونت درمان</button>
            <button type="button" class="aramis-tab-btn" data-tab="backup">📦 پشتیبان‌گیری و انتقال</button>
          </aside>

          <div class="aramis-admin-panels">
            <!-- Business / brand -->
            <?php $saved_texts = (isset($opt['texts']) && is_array($opt['texts'])) ? $opt['texts'] : []; ?>
            <div class="aramis-panel active" id="panel-general">
              <h2>برند، اطلاعات تماس و فایل‌های سازمانی</h2>
              <p class="aramis-panel-sub">نام برند، شعار، شماره‌های تماس، آدرس و زمان پاسخگویی در سراسر سایت (هدر، فوتر، کادر تماس و داده‌های ساختاریافته) استفاده می‌شوند.</p>
              <div class="aramis-grid-2">
                <div class="aramis-field-row"><label>نام برند</label><input type="text" name="aramis_theme_options[brand_name]" value="<?php echo esc_attr($opt['brand_name']); ?>" /></div>
                <div class="aramis-field-row"><label>زیرعنوان هدر</label><input type="text" name="aramis_theme_options[brand_subtitle]" value="<?php echo esc_attr($opt['brand_subtitle']); ?>" /></div>
                <div class="aramis-field-row"><label>شعار برند</label><input type="text" name="aramis_theme_options[slogan]" value="<?php echo esc_attr($opt['slogan']); ?>" /></div>
                <div class="aramis-field-row"><label>زمان پاسخگویی (KPI)</label><input type="text" name="aramis_theme_options[sla_text]" value="<?php echo esc_attr($opt['sla_text']); ?>" /></div>
                <div class="aramis-field-row"><label>تلفن ۱ (نمایشی)</label><input type="text" dir="ltr" name="aramis_theme_options[phone_1]" value="<?php echo esc_attr($opt['phone_1']); ?>" placeholder="۰۲۱-۹۱۰۰۹۳۳۱" /><p style="font-size:11.5px;color:#52667a;margin:4px 0 0;">شماره را به همان ترتیب واقعی (مثلاً <code dir="ltr">۰۲۱-۹۱۰۰۹۳۳۱</code>) وارد کنید؛ جهت نمایش در سایت به‌صورت خودکار اصلاح می‌شود و ارقام هرگز برعکس دیده نمی‌شوند.</p></div>
                <div class="aramis-field-row"><label>تلفن ۱ (لینک tel)</label><input type="text" dir="ltr" name="aramis_theme_options[phone_1_tel]" value="<?php echo esc_attr($opt['phone_1_tel']); ?>" /></div>
                <div class="aramis-field-row"><label>تلفن ۲ (نمایشی)</label><input type="text" name="aramis_theme_options[phone_2]" value="<?php echo esc_attr($opt['phone_2']); ?>" /></div>
                <div class="aramis-field-row"><label>تلفن ۲ (لینک tel)</label><input type="text" dir="ltr" name="aramis_theme_options[phone_2_tel]" value="<?php echo esc_attr($opt['phone_2_tel']); ?>" /></div>
              </div>
              <div class="aramis-field-row"><label>آدرس مرکز</label><input type="text" name="aramis_theme_options[address]" value="<?php echo esc_attr($opt['address']); ?>" /></div>
              <div class="aramis-field-row">
                <label>فایل PDF کاتالوگ سازمانی (B2B) — دکمه دانلود در بخش خدمات سازمانی صفحه اصلی</label>
                <div class="aramis-media-group">
                  <input id="opt_b2b_url" type="url" dir="ltr" name="aramis_theme_options[b2b_catalog_url]" value="<?php echo esc_attr($opt['b2b_catalog_url']); ?>" placeholder="نشانی فایل PDF بروشور" />
                  <button type="button" class="button aramis-upload-btn" data-target="opt_b2b_url" data-mime="application/pdf">انتخاب PDF</button>
                  <button type="button" class="button aramis-clear-media-btn" data-target="opt_b2b_url">حذف فایل انتخاب‌شده</button>
                </div>
                <p class="description">برای تغییر، PDF تازه را انتخاب کنید؛ برای حذف، دکمهٔ حذف را بزنید و سپس «ذخیره تمام تنظیمات» را انتخاب کنید.</p>
              </div>
            </div>

            <!-- Appearance: color theme + typography -->
            <div class="aramis-panel" id="panel-palette">
              <h2>تم رنگی و تایپوگرافی</h2>
              <p class="aramis-panel-sub">انتخاب پالت رنگ کل پوسته و تنظیم فونت، سایز متن و فاصله خطوط. هر تغییر بلافاصله پس از ذخیره روی همه صفحات اعمال می‌شود.</p>
              <p class="aramis-hint-line">تم رنگی روی تمام پوسته (هدر، دکمه‌ها، کارت‌ها، فوتر، نوار موبایل و کارت‌های شبکه‌های اجتماعی) اعمال می‌شود. «آرامیس فیروزه‌ای» همان هویت فعلی سایت است.</p>

              <div class="aramis-palette-grid" id="aramisPaletteGrid">
                <?php
                $themes       = aramis_color_themes();
                $active_theme = isset($opt['color_theme']) && isset($themes[$opt['color_theme']]) ? $opt['color_theme'] : 'aramis_teal';
                $live_tokens  = aramis_active_palette()['tokens'];
                foreach ($themes as $tkey => $theme) :
                    $tk = ($tkey === 'custom') ? $live_tokens : $theme['tokens'];
                    ?>
                  <label class="aramis-palette-card<?php echo $active_theme === $tkey ? ' selected' : ''; ?>" data-palette="<?php echo esc_attr($tkey); ?>">
                    <input type="radio" name="aramis_theme_options[color_theme]" value="<?php echo esc_attr($tkey); ?>" <?php checked($active_theme, $tkey); ?> />
                    <span class="aramis-swatch-row">
                      <i style="background:<?php echo esc_attr($tk['primary']); ?>"></i>
                      <i style="background:<?php echo esc_attr($tk['primary_dark']); ?>"></i>
                      <i style="background:<?php echo esc_attr($tk['accent']); ?>"></i>
                      <i style="background:<?php echo esc_attr($tk['primary_light']); ?>"></i>
                      <i style="background:<?php echo esc_attr($tk['footer_bg']); ?>"></i>
                    </span>
                    <strong><?php echo esc_html($theme['label']); ?></strong>
                    <small><?php echo esc_html($theme['desc']); ?></small>
                    <span class="aramis-palette-check">✓</span>
                  </label>
                <?php endforeach; ?>
              </div>

              <div class="aramis-palette-custom">
                <div class="aramis-grid-2">
                  <div class="aramis-field-row"><label>رنگ اصلی برند (فقط برای «تم سفارشی»)</label><input type="color" id="aramisPrimaryColor" name="aramis_theme_options[primary_color]" value="<?php echo esc_attr($opt['primary_color']); ?>" /></div>
                  <div class="aramis-field-row"><label>رنگ تیره برند (فقط برای «تم سفارشی»)</label><input type="color" id="aramisPrimaryDark" name="aramis_theme_options[primary_dark]" value="<?php echo esc_attr($opt['primary_dark']); ?>" /></div>
                </div>
              </div>

              <h3 class="aramis-sub-title">پیش‌نمایش زندهٔ تم</h3>
              <div class="aramis-preview" id="aramisPalettePreview" style="--aramis-pv-primary:<?php echo esc_attr($live_tokens['primary']); ?>;--aramis-pv-dark:<?php echo esc_attr($live_tokens['primary_dark']); ?>;--aramis-pv-light:<?php echo esc_attr($live_tokens['primary_light']); ?>;--aramis-pv-soft:<?php echo esc_attr($live_tokens['primary_soft']); ?>;--aramis-pv-text:<?php echo esc_attr($live_tokens['text']); ?>;--aramis-pv-muted:<?php echo esc_attr($live_tokens['muted']); ?>;--aramis-pv-border:<?php echo esc_attr($live_tokens['border']); ?>;--aramis-pv-footer:<?php echo esc_attr($live_tokens['footer_bg']); ?>;--aramis-pv-footer-text:<?php echo esc_attr($live_tokens['footer_text']); ?>;">
                <div class="aramis-preview-top">
                  <span class="aramis-preview-logo" data-role="logo">آرامیس</span>
                  <span class="aramis-preview-btn" data-role="btn">ثبت درخواست</span>
                </div>
                <div class="aramis-preview-body" data-role="body">
                  <strong data-role="title">خدمات پزشکی و پرستاری در منزل</strong>
                  <span class="aramis-preview-pill" data-role="pill">کیفیت، اعتماد و تجربه</span>
                  <span class="aramis-preview-line" data-role="line"></span>
                  <span class="aramis-preview-line short" data-role="line2"></span>
                </div>
                <div class="aramis-preview-footer" data-role="footer">فوتر سایت با تم رنگی انتخابی</div>
              </div>

              <h3 class="aramis-sub-title">🔤 فونت و تایپوگرافی</h3>
              <div class="aramis-grid-2">
                <div class="aramis-field-row">
                  <label>فونت اصلی سایت</label>
                  <select name="aramis_theme_options[font_family]">
                    <option value="Vazirmatn" <?php selected($opt['font_family'], 'Vazirmatn'); ?>>وزیرمتن (Vazirmatn)</option>
                    <option value="IRANSans" <?php selected($opt['font_family'], 'IRANSans'); ?>>ایران‌سنس (در صورت نصب روی سایت)</option>
                    <option value="YekanBakh" <?php selected($opt['font_family'], 'YekanBakh'); ?>>یکان بخ (در صورت نصب روی سایت)</option>
                    <option value="Tahoma" <?php selected($opt['font_family'], 'Tahoma'); ?>>تاهوما / سیستم</option>
                  </select>
                </div>
                <div class="aramis-field-row">
                  <label>سایز پایه متن (پیکسل)</label>
                  <input type="number" min="13" max="20" name="aramis_theme_options[base_font_size]" value="<?php echo esc_attr($opt['base_font_size']); ?>" />
                </div>
                <div class="aramis-field-row">
                  <label>فاصله خطوط (Line Height)</label>
                  <input type="text" dir="ltr" name="aramis_theme_options[line_height]" value="<?php echo esc_attr($opt['line_height']); ?>" />
                </div>
              </div>
            </div>

            <!-- Media & icons -->
            <div class="aramis-panel" id="panel-media">
              <h2>لوگو، آیکون سایت و تصاویر</h2>
              <p class="aramis-panel-sub">مدیریت لوگوی هدر و فوتر، فاوآیکون و آیکون اپلیکیشن، تصویر هیرو و تصویر پیش‌فرض اشتراک‌گذاری در شبکه‌های اجتماعی.</p>
              <p class="aramis-hint-line">اگر هیچ آیکونی آپلود نشود، آیکون رسمی آرامیس (فیروزه‌ای با صلیب سفید) به‌صورت خودکار در تب مرورگر، موبایل، اپلیکیشن و همه صفحات نمایش داده می‌شود. آیکون سایت وردپرس (Customizer ← Site Icon) هم به‌عنوان گزینه دوم شناسایی می‌شود.</p>

              <div class="aramis-media-card">
                <div class="aramis-media-thumb">
                  <img src="<?php echo esc_url(aramis_site_icon_url()); ?>" alt="آیکون سایت" />
                </div>
                <div class="aramis-media-body">
                  <strong>آیکون سایت / فاوآیکون (۵۱۲×۵۱۲ PNG)</strong>
                  <div class="aramis-media-group">
                    <input id="opt_site_icon" type="url" dir="ltr" name="aramis_theme_options[site_icon_url]" value="<?php echo esc_attr($opt['site_icon_url']); ?>" placeholder="خالی = آیکون پیش‌فرض آرامیس" />
                    <button type="button" class="button aramis-upload-btn" data-target="opt_site_icon">انتخاب از رسانه</button>
                  </div>
                  <small>در تب مرورگر، بوکمارک، آیکون اپلیکیشن موبایل و PWA استفاده می‌شود.</small>
                </div>
              </div>

              <div class="aramis-media-card">
                <div class="aramis-media-thumb">
                  <img src="<?php echo esc_url(aramis_apple_icon_url()); ?>" alt="Apple Touch Icon" />
                </div>
                <div class="aramis-media-body">
                  <strong>آیکون اپل / Apple Touch Icon (۱۸۰×۱۸۰ PNG)</strong>
                  <div class="aramis-media-group">
                    <input id="opt_apple_icon" type="url" dir="ltr" name="aramis_theme_options[apple_icon_url]" value="<?php echo esc_attr($opt['apple_icon_url']); ?>" placeholder="خالی = همان آیکون سایت" />
                    <button type="button" class="button aramis-upload-btn" data-target="opt_apple_icon">انتخاب از رسانه</button>
                  </div>
                </div>
              </div>

              <div class="aramis-media-card">
                <div class="aramis-media-thumb">
                  <?php if (!empty($opt['logo_url'])) : ?><img src="<?php echo esc_url($opt['logo_url']); ?>" alt="لوگو" /><?php else : ?><span>—</span><?php endif; ?>
                </div>
                <div class="aramis-media-body">
                  <strong>لوگوی اصلی (هدر و آیکون پشتیبان)</strong>
                  <div class="aramis-media-group">
                    <input id="opt_logo_url" type="url" dir="ltr" name="aramis_theme_options[logo_url]" value="<?php echo esc_attr($opt['logo_url']); ?>" />
                    <button type="button" class="button aramis-upload-btn" data-target="opt_logo_url">انتخاب از رسانه</button>
                  </div>
                </div>
              </div>

              <div class="aramis-media-card">
                <div class="aramis-media-thumb">
                  <?php if (!empty($opt['footer_logo_url'])) : ?><img src="<?php echo esc_url($opt['footer_logo_url']); ?>" alt="لوگوی فوتر" /><?php else : ?><span>—</span><?php endif; ?>
                </div>
                <div class="aramis-media-body">
                  <strong>لوگوی فوتر (نسخه روشن/سفید — خالی = همان لوگوی اصلی)</strong>
                  <div class="aramis-media-group">
                    <input id="opt_footer_logo" type="url" dir="ltr" name="aramis_theme_options[footer_logo_url]" value="<?php echo esc_attr($opt['footer_logo_url']); ?>" />
                    <button type="button" class="button aramis-upload-btn" data-target="opt_footer_logo">انتخاب از رسانه</button>
                  </div>
                </div>
              </div>

              <div class="aramis-media-card">
                <div class="aramis-media-thumb">
                  <?php if (!empty($opt['hero_image_url'])) : ?><img src="<?php echo esc_url($opt['hero_image_url']); ?>" alt="تصویر هیرو" /><?php else : ?><span>—</span><?php endif; ?>
                </div>
                <div class="aramis-media-body">
                  <strong>تصویر بخش هیرو (صفحه اصلی)</strong>
                  <div class="aramis-media-group">
                    <input id="opt_hero_url" type="url" dir="ltr" name="aramis_theme_options[hero_image_url]" value="<?php echo esc_attr($opt['hero_image_url']); ?>" />
                    <button type="button" class="button aramis-upload-btn" data-target="opt_hero_url">انتخاب از رسانه</button>
                  </div>
                </div>
              </div>

              <div class="aramis-media-card">
                <div class="aramis-media-thumb">
                  <?php if (!empty($opt['og_image_url'])) : ?><img src="<?php echo esc_url($opt['og_image_url']); ?>" alt="تصویر اشتراک‌گذاری" /><?php else : ?><span>—</span><?php endif; ?>
                </div>
                <div class="aramis-media-body">
                  <strong>تصویر پیش‌فرض اشتراک‌گذاری (OG — ۱۲۰۰×۶۷۵)</strong>
                  <div class="aramis-media-group">
                    <input id="opt_og_image" type="url" dir="ltr" name="aramis_theme_options[og_image_url]" value="<?php echo esc_attr($opt['og_image_url']); ?>" placeholder="برای صفحات و مقالات بدون تصویر شاخص" />
                    <button type="button" class="button aramis-upload-btn" data-target="opt_og_image">انتخاب از رسانه</button>
                  </div>
                </div>
              </div>

            </div>

            <!-- Content: texts & lists -->
            <div class="aramis-panel" id="panel-texts">
              <h2>متن‌ها و محتوای صفحه اصلی</h2>
              <p class="aramis-panel-sub">همه متن‌های ثابت پوسته (هدر، هیرو، عنوان و توضیح بخش‌ها، کارت بسته‌ها، B2B، فرم پذیرش، فوتر و صفحه مقاله) و لیست‌های محتوایی (خدمات، بسته‌ها، نظرات، سوالات متداول و ویدئوها) از همین‌جا ویرایش می‌شوند. فیلد را خالی بگذارید تا همان بخش در سایت دیده نشود. برای برگشت به متن پیش‌فرض، دکمهٔ بازنشانی همان فیلد را بزنید یا متن پیش‌فرض را دوباره بنویسید. متن مقالات و برگه‌ها همچنان از پیشخوان وردپرس ویرایش می‌شود.</p>
              <?php foreach (aramis_text_groups() as $gkey => $glabel) : ?>
                <details class="aramis-text-group" <?php echo $gkey === 'hero' ? 'open' : ''; ?>>
                  <summary><?php echo esc_html($glabel); ?></summary>
                  <?php foreach (aramis_text_defs() as $tkey => $tdef) :
                      if (($tdef['group'] ?? '') !== $gkey) {
                          continue;
                      }
                      $saved_val = isset($saved_texts[$tkey]) ? (string) $saved_texts[$tkey] : '';
                      $field_id  = 'txt_' . $tkey;
                      ?>
                    <?php
                    // Some content lists are stored in their own top-level option.
                    $legacy_option = $tdef['option'] ?? '';
                    $field_name    = $legacy_option
                        ? 'aramis_theme_options[' . $legacy_option . ']'
                        : 'aramis_theme_options[texts][' . $tkey . ']';
                    $field_value   = $legacy_option ? (string) ($opt[$legacy_option] ?? '') : $saved_val;
                    $field_rows    = (int) ($tdef['rows'] ?? 4);
                    $field_place   = $legacy_option ? '' : ($tdef['default'] ?? '');
                    ?>
                    <div class="aramis-field-row">
                      <label for="<?php echo esc_attr($field_id); ?>"><?php echo esc_html($tdef['label']); ?></label>
                      <?php if (($tdef['type'] ?? 'text') === 'textarea') : ?>
                        <textarea id="<?php echo esc_attr($field_id); ?>" rows="<?php echo esc_attr((string) $field_rows); ?>" name="<?php echo esc_attr($field_name); ?>" placeholder="<?php echo esc_attr($field_place); ?>"><?php echo esc_textarea($field_value); ?></textarea>
                      <?php else : ?>
                        <input id="<?php echo esc_attr($field_id); ?>" type="text" name="<?php echo esc_attr($field_name); ?>" value="<?php echo esc_attr($field_value); ?>" placeholder="<?php echo esc_attr($field_place); ?>" />
                      <?php endif; ?>
                      <?php if (!empty($tdef['hint'])) : ?>
                        <small class="aramis-field-hint"><?php echo esc_html($tdef['hint']); ?></small>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                </details>
              <?php endforeach; ?>
            </div>

            <!-- Section visibility -->
            <div class="aramis-panel" id="panel-sections">
              <h2>نمایش بخش‌ها و تعداد نمایش هر بخش در صفحه اصلی</h2>
              <p class="aramis-panel-sub">
                هر بخش را روشن یا خاموش کنید و مشخص کنید چند مورد از آن در صفحه اصلی نمایش داده شود. عدد <strong>۰ = نمایش همه</strong>.
                هر بخش یک <strong>صفحه کامل مستقل</strong> دارد (مثل «مشاهده همه خدمات» یا «مشاهده همه مقالات») که همهٔ موارد را با آدرس مخصوص خودش نشان می‌دهد؛ وقتی تعداد صفحه اصلی کمتر از کل موارد باشد، دکمهٔ «مشاهده همه» به‌صورت خودکار زیر همان بخش در سایت ظاهر می‌شود.
              </p>
              <?php
              $section_rows = [
                  'show_services'     => ['label' => 'بخش خدمات تخصصی',        'count' => 'count_services',     'section' => 'services',     'total' => count(aramis_parse_lines('services_list'))],
                  'show_packages'     => ['label' => 'بخش بسته‌های خدمات',      'count' => 'count_packages',     'section' => 'packages',     'total' => count(aramis_get_packages())],
                  'show_b2b'          => ['label' => 'بخش کاتالوگ سازمانی (B2B)', 'count' => '',                 'section' => '',             'total' => 0],
                  'show_areas'        => ['label' => 'بخش مناطق تحت پوشش',      'count' => 'count_areas',        'section' => 'areas',        'total' => aramis_published_areas_count()],
                  'show_videos'       => ['label' => 'بخش ویدئوهای آپارات',     'count' => 'count_videos',       'section' => 'videos',       'total' => count(aramis_get_videos())],
                  'show_testimonials' => ['label' => 'بخش نظرات مراجعین',       'count' => 'count_testimonials', 'section' => 'testimonials', 'total' => count(aramis_parse_pairs('testimonials_list'))],
                  'show_faq'          => ['label' => 'بخش سوالات متداول',       'count' => 'count_faq',          'section' => 'faq',          'total' => count(aramis_parse_pairs('faq_list'))],
                  'show_blog'         => ['label' => 'بخش مقالات و مجله سلامت', 'count' => 'count_articles',     'section' => 'articles',     'total' => aramis_published_articles_count()],
                  'show_profiles'     => ['label' => 'بخش کلینیک‌ها و درمانگران', 'count' => 'count_profiles', 'section' => '', 'total' => count(aramis_profile_query())],
              ];
              foreach ($section_rows as $toggle_key => $row) :
                  $count_key = $row['count'];
                  $limit_now = $count_key ? (int) ($opt[$count_key] ?? 0) : 0;
                  ?>
                <div class="aramis-field-row aramis-section-row">
                  <label class="aramis-toggle-card">
                    <span><?php echo esc_html($row['label']); ?></span>
                    <input type="checkbox" name="aramis_theme_options[<?php echo esc_attr($toggle_key); ?>]" value="1" <?php checked(1, (int) ($opt[$toggle_key] ?? 0)); ?> />
                  </label>
                  <div class="aramis-count-field">
                    <?php if ($count_key) : ?>
                      <label>تعداد در صفحه اصلی</label>
                      <input type="number" min="0" max="60" name="aramis_theme_options[<?php echo esc_attr($count_key); ?>]" value="<?php echo esc_attr((string) $limit_now); ?>" />
                    <?php else : ?>
                      <label>تعداد ثابت (بخش معرفی)</label>
                      <input type="text" value="—" disabled />
                    <?php endif; ?>
                  </div>
                  <div style="font-size:11.5px;color:#52667a;line-height:1.8;">
                    <?php if (!empty($row['section'])) : ?>
                      مجموع موارد: <strong><?php echo esc_html(aramis_fa_num($row['total'])); ?></strong><br />
                      <a class="button button-small" href="<?php echo esc_url(aramis_section_url($row['section'])); ?>" target="_blank" rel="noopener">پیش‌نمایش صفحه کامل</a>
                    <?php elseif ($toggle_key === 'show_profiles') : ?>
                      <a class="button button-small" href="<?php echo esc_url(get_post_type_archive_link('aramis_profile')); ?>" target="_blank" rel="noopener">پیش‌نمایش آرشیو پروفایل‌ها</a>
                    <?php else : ?>
                      کارت معرفی B2B بدون فهرست است.
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
              <p style="font-size:12px;color:#52667a;margin:10px 0 0;line-height:1.9;">
                آدرس صفحات کامل: <code dir="ltr"><?php echo esc_html(home_url('/?aramis_section=services')); ?></code>
                (<code>services</code>، <code>packages</code>، <code>areas</code>، <code>videos</code>، <code>testimonials</code>، <code>faq</code>، <code>articles</code>).
                اگر در وردپرس صفحه‌ای به‌عنوان «صفحه نوشته‌ها» تعیین شده باشد، دکمهٔ «مشاهده همه مقالات» به همان آدرس می‌رود.
              </p>
            </div>

            <div class="aramis-panel" id="panel-form-map">
              <h2>فرم پذیرش، نقشه و کپچا</h2>
              <p class="aramis-panel-sub">تنظیم رفتار فرم پذیرش صفحه اصلی: ارجاع دکمه‌های «ثبت درخواست» به سامانه بیرونی، نمایش اختیاری نقشه (بدون درخواست خودکار موقعیت) و تعداد تلاش مجاز پیش از نمایش کپچا. برچسب‌ها و متن‌های فرم از تب «✍️ متن‌ها و محتوا» قابل ویرایش است.</p>

              <div class="aramis-field-row" style="background:#fff9e8;border:1px solid #f0d79a;border-radius:12px;padding:14px;margin-bottom:18px;">
                <label style="color:#7a4f01;font-weight:800;">↪️ ارجاع «ثبت درخواست» به سامانه یا صفحه دیگر</label>
                <label class="aramis-toggle-card" style="max-width:640px;margin:10px 0;">
                  <span>فعال بودن ارجاع — با کلیک کاربر روی هر دکمه «ثبت درخواست» (هدر، هیرو، کارت خدمات و بسته‌ها، B2B، صفحات مناطق، مجله و نوار پایین موبایل) به آدرس زیر منتقل می‌شود و دیگر به فرم صفحه اصلی اسکرول نمی‌شود.</span>
                  <input type="checkbox" name="aramis_theme_options[referral_enabled]" value="1" <?php checked(1, (int) ($opt['referral_enabled'] ?? 0)); ?> />
                </label>
                <div style="display:grid;grid-template-columns:minmax(0,1fr) 220px;gap:12px;align-items:end;">
                  <div>
                    <label style="font-size:12px;">آدرس مقصد (سامانه یا صفحه ثبت درخواست)</label>
                    <input type="text" dir="ltr" name="aramis_theme_options[referral_url]" value="<?php echo esc_attr($opt['referral_url'] ?? ''); ?>" placeholder="https://req.homecarearamis.ir" style="width:100%;" />
                  </div>
                  <label class="aramis-toggle-card" style="margin:0;">
                    <span>باز کردن در تب جدید</span>
                    <input type="checkbox" name="aramis_theme_options[referral_new_tab]" value="1" <?php checked(1, (int) ($opt['referral_new_tab'] ?? 0)); ?> />
                  </label>
                </div>
                <p style="font-size:12px;color:#8a6d1d;margin:10px 0 0;line-height:1.95;">
                  فرم پذیرش صفحه اصلی حذف نمی‌شود؛ فقط دکمه‌های ثبت درخواست به مقصد بالا می‌روند. اگر کاربری خودش فرم صفحه اصلی را دستی پر و ارسال کند، لید مثل قبل در وردپرس ثبت و پیامک کاوه‌نگار ارسال می‌شود.
                  <?php if (aramis_referral_active()) : ?>
                    <br />وضعیت فعلی: <strong style="color:#1e8449;">فعال</strong> → <a href="<?php echo esc_url(aramis_referral_url()); ?>" target="_blank" rel="noopener" dir="ltr"><?php echo esc_html(aramis_referral_url()); ?></a>
                  <?php else : ?>
                    <br />وضعیت فعلی: <strong>غیرفعال</strong> (دکمه‌ها به فرم همان صفحه می‌روند).
                  <?php endif; ?>
                </p>
              </div>

              <div class="aramis-field-row">
                <h3>درخواست همکاری کادر درمان</h3>
                <label class="aramis-toggle-card">
                  <span>فعال‌کردن دکمهٔ «درخواست همکاری» در الگوی برگهٔ همکاری با تیم درمان آرامیس</span>
                  <input type="checkbox" name="aramis_theme_options[recruitment_portal_enabled]" value="1" <?php checked(1, (int) ($opt['recruitment_portal_enabled'] ?? 0)); ?> />
                </label>
                <p class="description">مقصد ثابت: <code dir="ltr"><?php echo esc_html(aramis_recruitment_portal_url()); ?></code>. فقط پس از آماده‌شدن سامانه و آزمایش مسیر فعال کنید. این گزینه به فرم پذیرش بیمار ارتباطی ندارد.</p>
              </div>

              <div class="aramis-field-row">
                <label class="aramis-toggle-card" style="max-width:480px;">
                  <span>فعال بودن «ثبت موقعیت روی نقشه» در فرم پذیرش (در صورت خاموش بودن فقط آدرس متنی نمایش داده می‌شود)</span>
                  <input type="checkbox" name="aramis_theme_options[enable_map_picker]" value="1" <?php checked(1, (int) $opt['enable_map_picker']); ?> />
                </label>
              </div>
              <div class="aramis-field-row">
                <label>آستانه نمایش کپچا (تعداد تلاش از یک IP/مرورگر در ۳۰ دقیقه)</label>
                <input type="number" min="1" max="10" name="aramis_theme_options[captcha_threshold]" value="<?php echo esc_attr($opt['captcha_threshold']); ?>" style="max-width:140px;" />
              </div>
            </div>

            <div class="aramis-panel" id="panel-sms">
              <h2>پیامک کاوه‌نگار</h2>
              <p class="aramis-panel-sub">ارسال خودکار پیامک اطلاع‌رسانی به مدیر مجموعه هنگام ثبت هر لید، با الگوی تاییدشده کاوه‌نگار.</p>
              <div class="aramis-field-row">
                <label class="aramis-toggle-card" style="max-width:420px;">
                  <span>ارسال خودکار پیامک هنگام ثبت هر لید</span>
                  <input type="checkbox" name="aramis_theme_options[kavenegar_enabled]" value="1" <?php checked(1, (int) $opt['kavenegar_enabled']); ?> />
                </label>
              </div>
              <div class="aramis-field-row"><label>API Key کاوه‌نگار</label><input type="text" dir="ltr" name="aramis_theme_options[kavenegar_api_key]" value="<?php echo esc_attr($opt['kavenegar_api_key']); ?>" /></div>
              <div class="aramis-field-row"><label>نام الگوی تاییدشده (Template)</label><input type="text" dir="ltr" name="aramis_theme_options[kavenegar_template]" value="<?php echo esc_attr($opt['kavenegar_template']); ?>" /></div>
              <div class="aramis-field-row"><label>شماره(های) گیرنده پیامک (با کاما <code>,</code> جدا کنید)</label><input type="text" dir="ltr" name="aramis_theme_options[kavenegar_phones]" value="<?php echo esc_attr($opt['kavenegar_phones']); ?>" placeholder="09121112233,09981009331" /></div>
              <div class="aramis-field-row">
                <button type="button" class="button button-secondary" id="aramisTestSmsBtn" data-nonce="<?php echo esc_attr(wp_create_nonce('aramis_test_sms')); ?>">ارسال پیامک تست (بعد از ذخیره تنظیمات)</button>
                <div id="aramisTestSmsResult" style="margin-top:10px; font-weight:700; font-size:0.86rem;"></div>
              </div>
            </div>

            <div class="aramis-panel" id="panel-enamad">
              <h2>اینماد و فوتر</h2>
              <p class="aramis-panel-sub">نمایش نماد اعتماد الکترونیکی و مجوزها در فوتر (زیر آدرس) و متن کپی‌رایت پایین سایت.</p>
              <div class="aramis-field-row">
                <label>کد HTML اینماد و مجوزها (در فوتر نمایش داده می‌شود)</label>
                <textarea rows="5" dir="ltr" name="aramis_theme_options[enamad_code]" placeholder="<a referrerpolicy='origin' target='_blank' href='...'>...</a>"><?php echo esc_textarea($opt['enamad_code']); ?></textarea>
              </div>
              <div class="aramis-field-row"><label>متن کپی‌رایت فوتر</label><input type="text" name="aramis_theme_options[footer_copyright]" value="<?php echo esc_attr($opt['footer_copyright']); ?>" /></div>
            </div>

            <!-- Security: custom login URL -->
            <div class="aramis-panel" id="panel-security">
              <h2>امنیت ورود به پیشخوان</h2>
              <p class="aramis-panel-sub">مخفی‌سازی آدرس ورود وردپرس برای کاهش حملات ورود خودکار (Brute-force). لینک‌های پیامکی دیسپچرها به‌صورت خودکار به همین آدرس هدایت می‌شوند.</p>
              <div class="aramis-field-row" style="background:#f2fafa;border:1px solid #cce6e8;border-radius:12px;padding:14px;margin-bottom:18px;">
                <label style="color:#074e53;font-weight:800;">تغییر آدرس ورود وردپرس (مخفی‌سازی wp-login و wp-admin)</label>
                <input type="text" dir="ltr" name="aramis_theme_options[custom_login_slug]" value="<?php echo esc_attr($opt['custom_login_slug'] ?? ''); ?>" placeholder="مثلاً: aramis-portal" />
                <p style="font-size:12px;color:#52667a;margin:6px 0 0;">
                  در صورت خالی بودن، آدرس استاندارد <code>wp-login.php</code> فعال است. اگر عبارتی مانند <code>aramis-portal</code> وارد کنید، آدرس ورود به <code><?php echo esc_html(home_url('/')); ?>aramis-portal/</code> تغییر می‌کند، دسترسی مستقیم کاربران لاگین‌نشده به <code>wp-login.php</code> و <code>wp-admin</code> مسدود (404) می‌شود و لینک‌های پیامکی دیسپچرها به‌صورت خودکار به همین آدرس جدید هدایت و پس از ورود به صفحه لید برگردانده می‌شوند.
                </p>
              </div>
            </div>

            <!-- Custom CSS / JS / tracking codes -->
            <div class="aramis-panel" id="panel-codes">
              <h2>کدهای سفارشی (CSS، JS و کدهای ردیابی)</h2>
              <p class="aramis-panel-sub">برای افزودن استایل دلخواه، اسکریپت‌های تحلیلی (Google Analytics/GTM)، تگ تایید سرچ کنسول یا ابزارهای گفت‌وگو.</p>
              <div class="aramis-field-row"><label>CSS سفارشی (Custom CSS)</label><textarea rows="5" dir="ltr" name="aramis_theme_options[custom_css]"><?php echo esc_textarea($opt['custom_css']); ?></textarea></div>
              <div class="aramis-field-row"><label>کدهای داخل &lt;head&gt; (مثل گوگل آنالیتیکس، سرچ کنسول، GTM)</label><textarea rows="4" dir="ltr" name="aramis_theme_options[code_head]"><?php echo esc_textarea($opt['code_head']); ?></textarea></div>
              <div class="aramis-field-row"><label>کدهای ابتدای &lt;body&gt;</label><textarea rows="3" dir="ltr" name="aramis_theme_options[code_body_open]"><?php echo esc_textarea($opt['code_body_open']); ?></textarea></div>
              <div class="aramis-field-row"><label>کدهای انتهای &lt;body&gt; / فوتر (JS سفارشی، گفتینو و...)</label><textarea rows="4" dir="ltr" name="aramis_theme_options[code_footer]"><?php echo esc_textarea($opt['code_footer']); ?></textarea></div>
            </div>

            <!-- Clinical governance: active Medical Deputy -->
            <div class="aramis-panel" id="panel-clinical">
              <h2>حاکمیت بالینی و معاونت درمان</h2>
              <p class="aramis-panel-sub">انتخاب معاون درمان فعال، حفظ سابقه تایید علمی هر مقاله و دسترسی به داشبورد بازبینی بالینی. این بخش مستقل از API است.</p>
              <div class="aramis-field-row" style="background:#f2fafa;border:1px solid #cce6e8;border-radius:12px;padding:14px;margin-bottom:18px;">
                <label style="color:#074e53;font-weight:800;">🩺 حاکمیت بالینی (تایید علمی مقالات و داشبورد معاونت درمان)</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:8px;">
                  <div>
                    <label style="font-size:12px;">انتخاب کاربر «معاون درمان» فعال (نام و سایت از پروفایل کاربری خوانده می‌شود)</label>
                    <?php
                    $all_users = get_users(['orderby' => 'display_name', 'order' => 'ASC']);
                    $sel_uid   = (int) ($opt['medical_deputy_user_id'] ?? 0);
                    ?>
                    <select name="aramis_theme_options[medical_deputy_user_id]" style="width:100%;">
                      <option value="0">— انتخاب از فهرست کاربران وردپرس —</option>
                      <?php foreach ($all_users as $u) : ?>
                        <option value="<?php echo (int) $u->ID; ?>" <?php selected($sel_uid, (int) $u->ID); ?>>
                          <?php echo esc_html($u->display_name . ' (' . $u->user_login . ')' . ($u->user_url ? ' — ' . $u->user_url : '')); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div>
                    <label style="font-size:12px;">نام صاحب امتیاز و مسئول فنی</label>
                    <input type="text" name="aramis_theme_options[medical_director_name]" value="<?php echo esc_attr($opt['medical_director_name'] ?? 'دکتر علی‌اکبر تسویه‌چی'); ?>" />
                  </div>
                </div>
                <p style="font-size:12px;color:#52667a;margin:8px 0 0;">
                  سوابق تایید مقالات قبلی به‌صورت دائمی به نام همان معاون درمان وقت حفظ می‌شود و فقط کارتابل جدید به معاون درمان انتخاب‌شده منتقل می‌گردد.
                  داشبورد معاون درمان: <a href="<?php echo esc_url(home_url('/?aramis_medical_dashboard=1')); ?>" target="_blank"><code><?php echo esc_html(home_url('/?aramis_medical_dashboard=1')); ?></code></a>
                </p>
                <?php
                $dep_history = get_option('aramis_medical_deputy_history', []);
                if (!empty($dep_history) && is_array($dep_history)) :
                ?>
                  <div style="margin-top:12px;background:#fff;border:1px solid #d2e7e9;border-radius:8px;padding:8px;">
                    <strong style="font-size:12px;color:#074e53;display:block;margin-bottom:6px;">📜 تاریخچه معاونان درمان (سوابق دوره مسئولیت):</strong>
                    <table style="width:100%;font-size:11.5px;border-collapse:collapse;">
                      <thead><tr style="background:#eef7f8;"><th style="padding:5px;text-align:right;">نام معاون درمان</th><th style="padding:5px;text-align:right;">وب‌سایت</th><th style="padding:5px;text-align:right;">از تاریخ</th><th style="padding:5px;text-align:right;">تا تاریخ</th></tr></thead>
                      <tbody>
                        <?php foreach ($dep_history as $h) : ?>
                          <tr style="border-top:1px solid #eef2f3;">
                            <td style="padding:5px;font-weight:700;"><?php echo esc_html($h['name'] ?? ''); ?></td>
                            <td style="padding:5px;" dir="ltr"><?php echo !empty($h['url']) ? '<a href="' . esc_url($h['url']) . '" target="_blank">' . esc_html($h['url']) . '</a>' : '—'; ?></td>
                            <td style="padding:5px;"><?php echo esc_html($h['from_date'] ?? ''); ?></td>
                            <td style="padding:5px;font-weight:700;color:<?php echo empty($h['to_date']) ? '#1e8449' : '#52667a'; ?>;"><?php echo !empty($h['to_date']) ? esc_html($h['to_date']) : 'فعال (تا کنون)'; ?></td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                <?php endif; ?>
              </div>

              <div class="aramis-field-row" style="background:#fff9e8;border:1px solid #f0d79a;border-radius:12px;padding:14px;margin-bottom:18px;">
                <label style="color:#7a4f01;font-weight:800;">👁 نقش «صاحب امتیاز» (نظارت فقط-مشاهده)</label>
                <p style="font-size:12.5px;color:#52667a;margin:8px 0 10px;line-height:1.95;">
                  کاربری که نقش <strong>«صاحب امتیاز آرامیس»</strong> را داشته باشد می‌تواند لیدها، فهرست محتواها و کارتابل بازبینی بالینی را <strong>فقط ببیند</strong> و هیچ اقدامی انجام نمی‌دهد:
                  نه تایید یا رد علمی، نه تغییر وضعیت یا لغو لید، نه ثبت یادداشت پیگیری، نه ویرایش/انتشار/حذف مطلب و نه ارسال پیامک.
                  این محدودیت در سطح سرور اعمال می‌شود (نه فقط پنهان‌کردن دکمه‌ها) و نقش به‌طور خودکار هنگام فعال‌سازی قالب ساخته و قفل می‌شود.
                </p>
                <?php
                $lh_users = [];
                foreach ($all_users as $u) {
                    if (in_array('aramis_license_holder', (array) $u->roles, true)) {
                        $lh_users[] = $u;
                    }
                }
                ?>
                <?php if (!empty($lh_users)) : ?>
                  <div style="background:#fff;border:1px solid #ecd9a3;border-radius:8px;padding:8px 10px;">
                    <strong style="font-size:12px;color:#7a4f01;display:block;margin-bottom:6px;">کاربران دارای نقش صاحب امتیاز:</strong>
                    <ul style="margin:0;padding:0;list-style:none;display:grid;gap:6px;font-size:12px;">
                      <?php foreach ($lh_users as $lh) : ?>
                        <li style="display:flex;justify-content:space-between;gap:8px;background:#fffdf6;border:1px solid #f4e8c6;border-radius:6px;padding:6px 8px;">
                          <span style="font-weight:800;color:#3f2d05;"><?php echo esc_html($lh->display_name); ?></span>
                          <span dir="ltr" style="color:#8a6d1d;"><?php echo esc_html($lh->user_login); ?></span>
                          <a href="<?php echo esc_url(get_edit_user_link($lh->ID)); ?>">پروفایل / تغییر</a>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php else : ?>
                  <p style="font-size:12px;color:#8a6d1d;margin:0;background:#fffdf6;border:1px dashed #ecd9a3;border-radius:8px;padding:10px;">
                    هنوز هیچ کاربری این نقش را ندارد. برای نمونه با نقش «صاحب امتیاز» به نام «<?php echo esc_html($opt['medical_director_name'] ?? 'دکتر علی‌اکبر تسویه‌چی'); ?>» یک کاربر بسازید.
                  </p>
                <?php endif; ?>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;">
                  <a class="button" href="<?php echo esc_url(add_query_arg('role', 'aramis_license_holder', admin_url('user-new.php'))); ?>">➕ ساخت کاربر با نقش صاحب امتیاز</a>
                  <a class="button" href="<?php echo esc_url(admin_url('users.php')); ?>">👥 مدیریت کاربران و نقش‌ها</a>
                  <a class="button" href="<?php echo esc_url(home_url('/?aramis_leads_list=1')); ?>" target="_blank">📋 فهرست لیدها</a>
                  <a class="button button-primary" href="<?php echo esc_url(home_url('/?aramis_medical_dashboard=1')); ?>" target="_blank">👁 کارتابل نظارت</a>
                </div>
                <p style="font-size:11.5px;color:#8a6d1d;margin:10px 0 0;line-height:1.9;">
                  برای دادن این نقش به کاربر موجود، در «مدیریت کاربران» روی نام کاربر رفته و نقش را به «صاحب امتیاز آرامیس» تغییر دهید.
                  صاحب امتیاز پس از ورود مستقیم به کارتابل نظارت هدایت می‌شود و به پیشخوان وردپرس دسترسی ویرایشی ندارد.
                </p>
              </div>

            </div>

            <!-- REST API -->
            <div class="aramis-panel" id="panel-api">
              <h2>API اختصاصی آرامیس و اتوماسیون</h2>
              <p class="aramis-panel-sub">فعال/غیرفعال کردن REST API اختصاصی، ساخت کلید امن، مستند اتصال برای هوش مصنوعی و مشاهده سوابق فراخوانی‌ها.</p>
              <div class="aramis-field-row" style="background:#f9f8ff;border:1px solid #dcd6f7;border-radius:12px;padding:14px;margin-bottom:18px;">
                <label style="color:#3d2c8d;font-weight:800;">🔑 تنظیمات API Key اختصاصی آرامیس</label>
                <label class="aramis-toggle-card" style="max-width:460px;margin:8px 0;">
                  <span>فعال بودن REST API اختصاصی (<code>/wp-json/aramis/v1/</code>)</span>
                  <input type="checkbox" name="aramis_theme_options[aramis_api_enabled]" value="1" <?php checked(1, (int) ($opt['aramis_api_enabled'] ?? 0)); ?> />
                </label>
                <div style="display:flex;gap:8px;align-items:center;margin-top:6px;">
                  <input type="text" id="aramisApiKeyInput" dir="ltr" name="aramis_theme_options[aramis_api_key]" value="<?php echo esc_attr($opt['aramis_api_key'] ?? ''); ?>" placeholder="کلید امن API (هدر X-Aramis-Api-Key)" style="flex:1;" />
                  <button type="button" class="button" onclick="var c='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';var k='arm_';for(var i=0;i<40;i++)k+=c[Math.floor(Math.random()*c.length)];document.getElementById('aramisApiKeyInput').value=k;">تولید کلید امن</button>
                </div>

                <?php
                $base_api = esc_url(home_url('/wp-json/aramis/v1'));
                $api_docs = "Base URL: {$base_api}\nAuth Header: X-Aramis-Api-Key: <YOUR_API_KEY>\nOptional Caller Header: X-Aramis-Caller: AI-Writer\n\n"
                  . "1) Public Version Check (No API Key):\nGET {$base_api}/version\n\n"
                  . "2) Full SEO/GEO Site Audit:\nGET {$base_api}/audit\n\n"
                  . "3) Create Article into Medical Deputy Review (English slug required):\nPOST {$base_api}/content/create\n"
                  . "Body JSON: {\"title\":\"عنوان زیر ۶۰ کاراکتر\",\"slug\":\"english-slug-only\",\"excerpt\":\"متادیسکریپشن\",\"content\":\"<h2>...</h2>\",\"tags\":[\"تگ۱\",\"تگ۲\"],\"status\":\"aramis_med_review\"}\n\n"
                  . "4) Update Existing Post/Page/Area:\nPOST {$base_api}/content/update\n"
                  . "Body JSON: {\"id\":123,\"title\":\"...\",\"slug\":\"english-slug\",\"content\":\"...\",\"status\":\"aramis_med_review\"}\n\n"
                  . "5) Auto-Fix 'ICU هوشمند' across Area Pages:\nPOST {$base_api}/seo/fix-areas";
                ?>
                <div style="margin-top:14px;">
                  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                    <strong style="font-size:12px;color:#3d2c8d;">📄 مستند اتصال API (آماده کپی برای هوش مصنوعی و برنامه‌نویس):</strong>
                    <button type="button" class="button button-small" onclick="navigator.clipboard.writeText(document.getElementById('aramisApiDocsBox').value);this.textContent='✓ کپی شد';">کپی مستند API</button>
                  </div>
                  <textarea id="aramisApiDocsBox" rows="11" dir="ltr" readonly style="width:100%;font-family:monospace;font-size:11.5px;background:#fff;border:1px solid #d5d0f2;border-radius:8px;padding:10px;"><?php echo esc_textarea($api_docs); ?></textarea>
                </div>

                <?php
                $api_logs = get_option('aramis_api_audit_log', []);
                if (!empty($api_logs) && is_array($api_logs)) :
                ?>
                  <div style="margin-top:12px;max-height:190px;overflow-y:auto;background:#fff;border:1px solid #e4e2f2;border-radius:8px;padding:8px;">
                    <strong style="font-size:12px;display:block;margin-bottom:6px;">سوابق آخرین فراخوانی‌های API (<?php echo count($api_logs); ?> مورد اخیر):</strong>
                    <table style="width:100%;font-size:11px;border-collapse:collapse;">
                      <thead><tr style="background:#f3f2fa;"><th style="padding:4px;text-align:right;">زمان</th><th style="padding:4px;text-align:right;">مسیر</th><th style="padding:4px;">وضعیت</th><th style="padding:4px;text-align:right;">کاربر/کلاینت</th><th style="padding:4px;text-align:right;">IP</th><th style="padding:4px;text-align:right;">خلاصه</th></tr></thead>
                      <tbody>
                        <?php foreach (array_slice($api_logs, 0, 20) as $lg) : ?>
                          <tr style="border-top:1px solid #eee;">
                            <td style="padding:4px;" dir="ltr"><?php echo esc_html($lg['time'] ?? ''); ?></td>
                            <td style="padding:4px;" dir="ltr"><?php echo esc_html(($lg['method'] ?? '') . ' ' . ($lg['endpoint'] ?? '')); ?></td>
                            <td style="padding:4px;text-align:center;font-weight:700;"><?php echo esc_html($lg['status'] ?? ''); ?></td>
                            <td style="padding:4px;"><?php echo esc_html($lg['caller'] ?? ''); ?></td>
                            <td style="padding:4px;" dir="ltr"><?php echo esc_html($lg['ip'] ?? ''); ?></td>
                            <td style="padding:4px;"><?php echo esc_html($lg['summary'] ?? ''); ?></td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                <?php endif; ?>
              </div>            </div>

            <!-- Backup -->
            <div class="aramis-panel" id="panel-backup">
              <h2>پشتیبان‌گیری و انتقال</h2>
              <p class="aramis-panel-sub">خروجی/ورود تنظیمات قالب به‌صورت JSON و انتقال کامل مقالات، برگه‌های مناطق، تصاویر و متای سئو به‌صورت پکیج ZIP.</p>

              <div class="aramis-field-row" style="background:#f2fafa;border:1px solid #cce6e8;border-radius:12px;padding:16px;margin-bottom:18px;">
                <label style="color:#074e53;font-weight:800;">۱. خروجی و ورود تمام تنظیمات قالب (فرمت JSON)</label>
                <p style="font-size:12.5px;color:#52667a;margin:6px 0 12px;">شامل تمام تنظیمات برند، رنگ‌ها، فونت‌ها، بخش‌ها، نقشه، کاوه‌نگار، اینماد، کدهای سفارشی، API و حاکمیت بالینی.</p>
                <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                  <button type="submit" form="aramisExportSettingsForm" class="button button-primary">⬇️ دانلود خروجی JSON تنظیمات</button>
                  <input type="file" form="aramisImportSettingsForm" name="settings_json" accept=".json" required style="max-width:260px;" />
                  <button type="submit" form="aramisImportSettingsForm" class="button button-secondary">⬆️ ورود تنظیمات از JSON</button>
                </div>
              </div>

              <div class="aramis-field-row" style="background:#f9f8ff;border:1px solid #dcd6f7;border-radius:12px;padding:16px;">
                <label style="color:#3d2c8d;font-weight:800;">۲. خروجی و ورود کامل مقالات، برگه‌های محله، تصاویر شاخص و جزئیات سئو/GEO (پکیج ZIP)</label>
                <p style="font-size:12.5px;color:#52667a;margin:6px 0 12px;">تمام مقالات + برگه‌های مناطق تهران + تصاویر شاخص + دسته‌بندی‌ها + برچسب‌ها + متای سئو (Yoast/RankMath) + سوابق تایید معاونت درمان به‌صورت یک فایل ZIP.</p>
                <div style="margin-bottom:14px;">
                  <button type="submit" form="aramisExportZipForm" class="button button-primary">⬇️ دانلود پکیج کامل ZIP مقالات و تصاویر</button>
                </div>
                <hr style="border:none;border-top:1px solid #e4e2f2;margin:14px 0;">
                <label style="font-size:13px;font-weight:700;display:block;margin-bottom:8px;">ورود پکیج ZIP و تعیین تکلیف موارد تکراری (تشخیص خودکار بر اساس اسلاگ):</label>
                <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:12px;font-size:12.5px;">
                  <label><input type="radio" form="aramisImportZipForm" name="duplicate_mode" value="skip" checked /> <strong>رد کردن تکراری‌ها (Skip):</strong> فقط موارد جدید اضافه شوند و مقالات فعلی سایت دست‌نخورده بمانند.</label>
                  <label><input type="radio" form="aramisImportZipForm" name="duplicate_mode" value="overwrite" /> <strong>جایگزینی کامل تکراری‌ها (Overwrite):</strong> متن، متای سئو/GEO، سوابق تایید و تصویر موارد تکراری با فایل ZIP بروزرسانی شود.</label>
                  <label><input type="radio" form="aramisImportZipForm" name="duplicate_mode" value="duplicate" /> <strong>ساخت نسخه جدید (Duplicate):</strong> برای موارد تکراری یک نسخه جدید با اسلاگ جدید (<code>-copy</code>) ساخته شود.</label>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                  <input type="file" form="aramisImportZipForm" name="content_zip" accept=".zip" required style="max-width:280px;" />
                  <button type="submit" form="aramisImportZipForm" class="button button-secondary">⬆️ ورود پکیج ZIP مقالات و تصاویر</button>
                </div>
              </div>
            </div>

            <div class="aramis-save-bar">
              <span style="font-size:0.82rem; color:#52667a;">تمام تغییرات بلافاصله پس از ذخیره روی سایت اعمال می‌شوند.</span>
              <?php submit_button('ذخیره تمام تنظیمات', 'primary large', 'submit', false); ?>
            </div>
          </div>
        </div>
      </form>

      <!-- Standalone Export/Import Forms (HTML5 form="" target) -->
      <form id="aramisExportSettingsForm" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display:none;">
        <input type="hidden" name="action" value="aramis_export_settings" />
        <?php wp_nonce_field('aramis_backup_action'); ?>
      </form>
      <form id="aramisImportSettingsForm" method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display:none;">
        <input type="hidden" name="action" value="aramis_import_settings" />
        <?php wp_nonce_field('aramis_backup_action'); ?>
      </form>
      <form id="aramisExportZipForm" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display:none;">
        <input type="hidden" name="action" value="aramis_export_content_zip" />
        <?php wp_nonce_field('aramis_backup_action'); ?>
      </form>
      <form id="aramisImportZipForm" method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display:none;">
        <input type="hidden" name="action" value="aramis_import_content_zip" />
        <?php wp_nonce_field('aramis_backup_action'); ?>
      </form>
    </div>
    <?php
}
