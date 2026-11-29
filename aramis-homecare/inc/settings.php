<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Default theme options — fully editable from WP Admin -> تنظیمات آرامیس
 */
function aramis_default_options(): array {
    return [
        'brand_name'       => 'خدمات درمانی در منزل آرامیس',
        'brand_subtitle'   => 'پزشکی، پرستاری و ICU در منزل تهران',
        'slogan'           => 'همه از درمان می‌گویند، ما از زندگی',
        'phone_1'          => '۰۲۱-۹۱۰۰۹۳۳۱',
        'phone_1_tel'      => '+982191009331',
        'phone_2'          => '۰۹۹۸-۱۰۰-۹۳۳۱',
        'phone_2_tel'      => '+989981009331',
        'address'          => 'تهران، خیابان شریعتی، پایین‌تر از پل صدر، انتهای بن‌بست الهیه',
        'sla_text'         => 'حدود ۱ ساعت',
        'logo_url'         => 'https://homecarearamis.ir/wp-content/uploads/2025/12/aramis-1.png',
        'hero_image_url'   => 'https://homecarearamis.ir/wp-content/uploads/2026/01/%D8%AE%D8%AF%D9%85%D8%A7%D8%AA-%D8%AF%D8%B1%D9%85%D8%A7%D9%86%DB%8C-%D8%AF%D8%B1-%D9%85%D9%86%D8%B2%D9%84-%D8%A2%D8%B1%D8%A7%D9%85%DB%8C%D8%B3.webp',
        'b2b_catalog_url'  => '',

        // Section visibility toggles (1 = ON, 0 = OFF)
        'show_services'     => 1,
        'show_packages'     => 1,
        'show_b2b'          => 1,
        'show_areas'        => 1,
        'show_videos'       => 1,
        'show_testimonials' => 1,
        'show_faq'          => 1,

        // Aparat Videos (JSON or simple lines: Title | Aparat Embed URL)
        'aparat_videos'     => "معرفی مرکز خدمات پزشکی و پرستاری در منزل آرامیس |\nراه‌اندازی و مدیریت ICU هوشمند در منزل |\nنحوه انجام آزمایش، سونوگرافی و اکو در منزل |\nنکات کلیدی مراقبت از سالمندان در منزل |",

        // Kavenegar Template SMS (verify/lookup)
        'kavenegar_enabled'  => 0,
        'kavenegar_api_key'  => '',
        'kavenegar_template' => 'aramis-lead',
        'kavenegar_phones'   => '', // Comma-separated mobile numbers e.g. 09120000000,09981009331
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

add_action('admin_menu', function () {
    add_menu_page(
        'تنظیمات آرامیس',
        'تنظیمات آرامیس',
        'manage_options',
        'aramis-settings',
        'aramis_render_settings_page',
        'dashicons-heart',
        58
    );
});

add_action('admin_init', function () {
    register_setting('aramis_settings_group', 'aramis_theme_options', [
        'sanitize_callback' => 'aramis_sanitize_options',
    ]);
});

function aramis_sanitize_options($input): array {
    $defaults = aramis_default_options();
    $clean    = [];

    $text_keys = [
        'brand_name', 'brand_subtitle', 'slogan', 'phone_1', 'phone_1_tel',
        'phone_2', 'phone_2_tel', 'address', 'sla_text',
        'kavenegar_api_key', 'kavenegar_template', 'kavenegar_phones',
    ];
    foreach ($text_keys as $k) {
        $clean[$k] = isset($input[$k]) ? sanitize_text_field($input[$k]) : $defaults[$k];
    }

    $url_keys = ['logo_url', 'hero_image_url', 'b2b_catalog_url'];
    foreach ($url_keys as $k) {
        $clean[$k] = isset($input[$k]) ? esc_url_raw($input[$k]) : $defaults[$k];
    }

    $toggle_keys = [
        'show_services', 'show_packages', 'show_b2b', 'show_areas',
        'show_videos', 'show_testimonials', 'show_faq', 'kavenegar_enabled',
    ];
    foreach ($toggle_keys as $k) {
        $clean[$k] = !empty($input[$k]) ? 1 : 0;
    }

    $clean['aparat_videos'] = isset($input['aparat_videos'])
        ? sanitize_textarea_field($input['aparat_videos'])
        : $defaults['aparat_videos'];

    return $clean;
}

function aramis_render_settings_page(): void {
    if (!current_user_can('manage_options')) {
        return;
    }
    $opt = array_merge(aramis_default_options(), (array) get_option('aramis_theme_options', []));
    ?>
    <div class="wrap" dir="rtl">
      <h1>تنظیمات پوسته آرامیس (محتوا، بخش‌ها و پیامک کاوه‌نگار)</h1>
      <form method="post" action="options.php">
        <?php settings_fields('aramis_settings_group'); ?>

        <h2 class="title">۱. اطلاعات اصلی، آدرس و رسانه</h2>
        <table class="form-table" role="presentation">
          <tr><th>نام برند</th><td><input type="text" name="aramis_theme_options[brand_name]" value="<?php echo esc_attr($opt['brand_name']); ?>" class="regular-text" /></td></tr>
          <tr><th>زیرعنوان هدر</th><td><input type="text" name="aramis_theme_options[brand_subtitle]" value="<?php echo esc_attr($opt['brand_subtitle']); ?>" class="regular-text" /></td></tr>
          <tr><th>شعار برند</th><td><input type="text" name="aramis_theme_options[slogan]" value="<?php echo esc_attr($opt['slogan']); ?>" class="regular-text" /></td></tr>
          <tr><th>شماره تماس ۱ (نمایشی)</th><td><input type="text" name="aramis_theme_options[phone_1]" value="<?php echo esc_attr($opt['phone_1']); ?>" class="regular-text" /></td></tr>
          <tr><th>شماره تماس ۱ (لینک tel)</th><td><input type="text" name="aramis_theme_options[phone_1_tel]" value="<?php echo esc_attr($opt['phone_1_tel']); ?>" class="regular-text" dir="ltr" /></td></tr>
          <tr><th>شماره تماس ۲ (نمایشی)</th><td><input type="text" name="aramis_theme_options[phone_2]" value="<?php echo esc_attr($opt['phone_2']); ?>" class="regular-text" /></td></tr>
          <tr><th>شماره تماس ۲ (لینک tel)</th><td><input type="text" name="aramis_theme_options[phone_2_tel]" value="<?php echo esc_attr($opt['phone_2_tel']); ?>" class="regular-text" dir="ltr" /></td></tr>
          <tr><th>آدرس مرکز</th><td><input type="text" name="aramis_theme_options[address]" value="<?php echo esc_attr($opt['address']); ?>" class="large-text" /></td></tr>
          <tr><th>زمان پاسخگویی (KPI)</th><td><input type="text" name="aramis_theme_options[sla_text]" value="<?php echo esc_attr($opt['sla_text']); ?>" class="regular-text" /></td></tr>
          <tr><th>آدرس لوگو (از کتابخانه رسانه)</th><td><input type="url" name="aramis_theme_options[logo_url]" value="<?php echo esc_attr($opt['logo_url']); ?>" class="large-text" dir="ltr" /></td></tr>
          <tr><th>آدرس تصویر هیرو</th><td><input type="url" name="aramis_theme_options[hero_image_url]" value="<?php echo esc_attr($opt['hero_image_url']); ?>" class="large-text" dir="ltr" /></td></tr>
          <tr><th>لینک PDF کاتالوگ سازمانی (B2B)</th><td><input type="url" name="aramis_theme_options[b2b_catalog_url]" value="<?php echo esc_attr($opt['b2b_catalog_url']); ?>" class="large-text" dir="ltr" placeholder="https://homecarearamis.ir/wp-content/uploads/.../catalog.pdf" /></td></tr>
        </table>

        <h2 class="title">۲. روشن / خاموش کردن بخش‌های صفحه اصلی</h2>
        <table class="form-table" role="presentation">
          <?php
          $toggles = [
              'show_services'     => 'نمایش بخش ۱۰ خدمت تخصصی',
              'show_packages'     => 'نمایش بخش بسته‌های خدمات',
              'show_b2b'          => 'نمایش بخش کاتالوگ خدمات سازمانی (B2B)',
              'show_areas'        => 'نمایش بخش مناطق تحت پوشش تهران (سئو محلی)',
              'show_videos'       => 'نمایش بخش ویدئوهای آپارات',
              'show_testimonials' => 'نمایش بخش نظرات مراجعین',
              'show_faq'          => 'نمایش بخش سوالات متداول',
          ];
          foreach ($toggles as $key => $label) : ?>
            <tr>
              <th><?php echo esc_html($label); ?></th>
              <td><label><input type="checkbox" name="aramis_theme_options[<?php echo esc_attr($key); ?>]" value="1" <?php checked(1, (int) $opt[$key]); ?> /> فعال باشد</label></td>
            </tr>
          <?php endforeach; ?>
        </table>

        <h2 class="title">۳. ویدئوهای آپارات</h2>
        <p class="description">هر خط یک ویدئو با فرمت: <code>عنوان ویدئو | لینک Embed آپارات</code> (مثلاً <code>https://www.aparat.com/video/video/embed/videohash/XXXX/vt/frame</code>)</p>
        <textarea name="aramis_theme_options[aparat_videos]" rows="5" class="large-text" dir="auto"><?php echo esc_textarea($opt['aparat_videos']); ?></textarea>

        <h2 class="title">۴. تنظیمات پیامک کاوه‌نگار (مدل الگو / Template Lookup)</h2>
        <table class="form-table" role="presentation">
          <tr>
            <th>ارسال پیامک هنگام ثبت لید</th>
            <td><label><input type="checkbox" name="aramis_theme_options[kavenegar_enabled]" value="1" <?php checked(1, (int) $opt['kavenegar_enabled']); ?> /> فعال باشد</label></td>
          </tr>
          <tr><th>API Key کاوه‌نگار</th><td><input type="text" name="aramis_theme_options[kavenegar_api_key]" value="<?php echo esc_attr($opt['kavenegar_api_key']); ?>" class="large-text" dir="ltr" /></td></tr>
          <tr>
            <th>نام الگوی تاییدشده (Template)</th>
            <td>
              <input type="text" name="aramis_theme_options[kavenegar_template]" value="<?php echo esc_attr($opt['kavenegar_template']); ?>" class="regular-text" dir="ltr" />
              <p class="description">توکن‌های ارسالی به الگو: <code>token</code> (شماره تماس مشتری)، <code>token2</code> (نام خدمت بدون فاصله یا کوتاه)، <code>token3</code> (منطقه).</p>
            </td>
          </tr>
          <tr>
            <th>شماره(های) گیرنده پیامک</th>
            <td>
              <input type="text" name="aramis_theme_options[kavenegar_phones]" value="<?php echo esc_attr($opt['kavenegar_phones']); ?>" class="large-text" dir="ltr" placeholder="09121112233,09981009331" />
              <p class="description">می‌توانید چند شماره را با کاما <code>,</code> از هم جدا کنید تا به همه آن‌ها پیامک اطلاع‌رسانی ارسال شود.</p>
            </td>
          </tr>
        </table>

        <?php submit_button('ذخیره تنظیمات آرامیس'); ?>
      </form>
    </div>
    <?php
}
