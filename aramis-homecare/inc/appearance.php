<?php
/**
 * Appearance Engine — Color Themes (Palettes), Editable Site Texts, Media / Icons
 *
 * @package Aramis_Homecare
 */

if (!defined('ABSPATH')) {
    exit;
}

/* -------------------------------------------------------------------------
 * 1) COLOR THEMES (PALETTES)
 * ---------------------------------------------------------------------- */

/**
 * All built-in color palettes. The first one (`aramis_teal`) is exactly the
 * identity the site used before, so activating the theme changes nothing.
 */
function aramis_color_themes(): array {
    return [
        'aramis_teal' => [
            'label'  => 'آرامیس فیروزه‌ای — تم فعلی',
            'desc'   => 'فیروزه‌ای آرام، درمانی و حرفه‌ای. هویت اصلی برند آرامیس.',
            'tokens' => [
                'primary'        => '#0b6e75',
                'primary_dark'   => '#074e53',
                'accent'         => '#14919b',
                'primary_light'  => '#e6f4f4',
                'primary_soft'   => '#f2fafa',
                'bg'             => '#ffffff',
                'bg_alt'         => '#f7fafb',
                'text'           => '#102a43',
                'muted'          => '#52667a',
                'border'         => '#e2ecee',
                'footer_bg'      => '#0d2329',
                'footer_text'    => '#cbd5e1',
                'footer_accent'  => '#5eead4',
                'stage_bg'       => '#0d2b30',
            ],
        ],
        'medical_blue' => [
            'label'  => 'آبی درمانی',
            'desc'   => 'آبی کلینیکی و قابل اعتماد؛ مناسب فضای پزشکی و بیمارستانی.',
            'tokens' => [
                'primary'        => '#1565c0',
                'primary_dark'   => '#0b3d75',
                'accent'         => '#2f80ed',
                'primary_light'  => '#e8f1fd',
                'primary_soft'   => '#f4f8fe',
                'bg'             => '#ffffff',
                'bg_alt'         => '#f6f9fd',
                'text'           => '#0f2744',
                'muted'          => '#4f6b8a',
                'border'         => '#dbe7f5',
                'footer_bg'      => '#0a2340',
                'footer_text'    => '#c7d7ea',
                'footer_accent'  => '#93c5fd',
                'stage_bg'       => '#0b2545',
            ],
        ],
        'emerald' => [
            'label'  => 'سبز سلامت',
            'desc'   => 'سبز زمردی؛ حس تازگی، تندرستی و آرامش.',
            'tokens' => [
                'primary'        => '#0f7a4f',
                'primary_dark'   => '#0a5537',
                'accent'         => '#16a34a',
                'primary_light'  => '#e6f7ee',
                'primary_soft'   => '#f1fbf6',
                'bg'             => '#ffffff',
                'bg_alt'         => '#f5fbf8',
                'text'           => '#10291f',
                'muted'          => '#4f6b5d',
                'border'         => '#d9ebe1',
                'footer_bg'      => '#08251a',
                'footer_text'    => '#c2d9cc',
                'footer_accent'  => '#86efac',
                'stage_bg'       => '#0b2c1f',
            ],
        ],
        'royal_purple' => [
            'label'  => 'بنفش آرامش',
            'desc'   => 'بنفش ملایم برای خدمات روان‌شناسی، مشاوره و مراقبت تسکینی.',
            'tokens' => [
                'primary'        => '#6d3fbf',
                'primary_dark'   => '#4a2887',
                'accent'         => '#8b5cf6',
                'primary_light'  => '#f0e9fd',
                'primary_soft'   => '#f8f4ff',
                'bg'             => '#ffffff',
                'bg_alt'         => '#f9f6ff',
                'text'           => '#221436',
                'muted'          => '#5f5273',
                'border'         => '#e6ddf5',
                'footer_bg'      => '#1c1130',
                'footer_text'    => '#cfc4e0',
                'footer_accent'  => '#c4b5fd',
                'stage_bg'       => '#1e1236',
            ],
        ],
        'warm_gold' => [
            'label'  => 'طلایی لوکس',
            'desc'   => 'خاکستری گرم و طلایی؛ حس خدمات ویژه و پریمیوم.',
            'tokens' => [
                'primary'        => '#9a6b1f',
                'primary_dark'   => '#6f4b12',
                'accent'         => '#c08a33',
                'primary_light'  => '#faf1df',
                'primary_soft'   => '#fdf9f1',
                'bg'             => '#ffffff',
                'bg_alt'         => '#fbf8f2',
                'text'           => '#2b2317',
                'muted'          => '#6b6052',
                'border'         => '#ece1cc',
                'footer_bg'      => '#221a10',
                'footer_text'    => '#d8ccba',
                'footer_accent'  => '#f0d9a8',
                'stage_bg'       => '#261d12',
            ],
        ],
        'rose_care' => [
            'label'  => 'صورتی مراقبت',
            'desc'   => 'صورتی گرم و دلسوزانه؛ مناسب مراقبت مادر و نوزاد و پرستاری.',
            'tokens' => [
                'primary'        => '#b23a68',
                'primary_dark'   => '#86264b',
                'accent'         => '#e0568a',
                'primary_light'  => '#fde8ef',
                'primary_soft'   => '#fdf3f7',
                'bg'             => '#ffffff',
                'bg_alt'         => '#fdf6f9',
                'text'           => '#2d121c',
                'muted'          => '#6d5560',
                'border'         => '#f2dde6',
                'footer_bg'      => '#260f18',
                'footer_text'    => '#e2c9d3',
                'footer_accent'  => '#fbcfe8',
                'stage_bg'       => '#2a1119',
            ],
        ],
        'custom' => [
            'label'  => 'تم سفارشی (انتخاب رنگ آزاد)',
            'desc'   => 'دو رنگ اصلی و تیره برند را خودتان انتخاب کنید؛ بقیه رنگ‌ها خودکار ساخته می‌شوند.',
            'tokens' => [],
        ],
    ];
}

/**
 * Convert a hex color to [r, g, b].
 */
function aramis_hex_to_rgb(string $hex): array {
    $hex = ltrim(trim($hex), '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    if (strlen($hex) !== 6 || !ctype_xdigit($hex)) {
        return [11, 110, 117];
    }
    return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
}

/**
 * Mix two hex colors. $ratio = share of $second (0..1).
 */
function aramis_mix_hex(string $first, string $second, float $ratio): string {
    $a = aramis_hex_to_rgb($first);
    $b = aramis_hex_to_rgb($second);
    $ratio = max(0.0, min(1.0, $ratio));
    $out = [];
    for ($i = 0; $i < 3; $i++) {
        $out[] = (int) round($a[$i] + ($b[$i] - $a[$i]) * $ratio);
    }
    return sprintf('#%02x%02x%02x', $out[0], $out[1], $out[2]);
}

function aramis_is_hex_color(string $value): bool {
    return (bool) preg_match('/^#([a-f0-9]{3}|[a-f0-9]{6})$/i', trim($value));
}

/**
 * Resolve the currently active palette: key, label and full token set.
 */
function aramis_active_palette(): array {
    $themes = aramis_color_themes();
    $key    = (string) aramis_get_option('color_theme');
    if ($key === '' || !isset($themes[$key])) {
        $key = 'aramis_teal';
    }

    if ($key === 'custom') {
        $primary = (string) aramis_get_option('primary_color');
        $dark    = (string) aramis_get_option('primary_dark');
        $primary = aramis_is_hex_color($primary) ? $primary : '#0b6e75';
        $dark    = aramis_is_hex_color($dark) ? $dark : '#074e53';

        $tokens = [
            'primary'       => $primary,
            'primary_dark'  => $dark,
            'accent'        => aramis_mix_hex($primary, '#ffffff', 0.18),
            'primary_light' => aramis_mix_hex($primary, '#ffffff', 0.88),
            'primary_soft'  => aramis_mix_hex($primary, '#ffffff', 0.95),
            'bg'            => '#ffffff',
            'bg_alt'        => aramis_mix_hex($primary, '#ffffff', 0.97),
            'text'          => aramis_mix_hex($dark, '#0b1a24', 0.72),
            'muted'         => aramis_mix_hex($dark, '#64748b', 0.55),
            'border'        => aramis_mix_hex($primary, '#ffffff', 0.90),
            'footer_bg'     => aramis_mix_hex($dark, '#04161a', 0.60),
            'footer_text'   => aramis_mix_hex($dark, '#cbd5e1', 0.78),
            'footer_accent' => aramis_mix_hex($primary, '#ffffff', 0.55),
            'stage_bg'      => aramis_mix_hex($dark, '#04161a', 0.55),
        ];
    } else {
        $tokens = $themes[$key]['tokens'];
    }

    return [
        'key'    => $key,
        'label'  => $themes[$key]['label'],
        'tokens' => $tokens,
    ];
}

/**
 * Build the CSS custom properties block for the active palette.
 */
function aramis_palette_css_vars(): string {
    $tokens = aramis_active_palette()['tokens'];
    $p_rgb  = implode(',', aramis_hex_to_rgb($tokens['primary']));
    $pd_rgb = implode(',', aramis_hex_to_rgb($tokens['primary_dark']));

    $map = [
        '--primary'         => $tokens['primary'],
        '--primary-rgb'     => $p_rgb,
        '--primary-dark'    => $tokens['primary_dark'],
        '--primary-dark-rgb' => $pd_rgb,
        '--primary-light'   => $tokens['primary_light'],
        '--primary-soft'    => $tokens['primary_soft'],
        '--accent'          => $tokens['accent'],
        '--bg'              => $tokens['bg'],
        '--bg-alt'          => $tokens['bg_alt'],
        '--bg-soft'         => $tokens['bg_alt'],
        '--text'            => $tokens['text'],
        '--muted'           => $tokens['muted'],
        '--border'          => $tokens['border'],
        '--footer-bg'       => $tokens['footer_bg'],
        '--footer-text'     => $tokens['footer_text'],
        '--footer-accent'   => $tokens['footer_accent'],
        '--stage-bg'        => $tokens['stage_bg'],
        '--shadow'          => '0 12px 32px rgba(' . $pd_rgb . ', 0.10)',
        '--shadow-sm'       => '0 2px 10px rgba(' . $pd_rgb . ', 0.06)',
        '--shadow-md'       => '0 12px 32px rgba(' . $pd_rgb . ', 0.10)',
    ];

    $css = [];
    foreach ($map as $name => $value) {
        $css[] = $name . ':' . $value;
    }
    return ':root{' . implode(';', $css) . ';}';
}

/**
 * Palette variables as a standalone <style> block, for the theme's own
 * full-page portals (lead list, lead detail, medical review dashboard)
 * which do not load style.css.
 */
function aramis_palette_head_style(): string {
    return '<style id="aramis-palette-vars">' . aramis_palette_css_vars() . '</style>' . "\n";
}

/**
 * Print palette + typography + custom CSS in <head>.
 */
function aramis_print_dynamic_css(): void {
    $ff  = str_replace('"', '', (string) aramis_get_option('font_family')) ?: 'Vazirmatn';
    $fs  = (int) (aramis_get_option('base_font_size') ?: 16);
    $lh  = (string) (aramis_get_option('line_height') ?: '1.85');
    $lh  = preg_match('/^\d(\.\d+)?$/', $lh) ? $lh : '1.85';
    $css = (string) aramis_get_option('custom_css');

    echo "<style id='aramis-dynamic-vars'>" . aramis_palette_css_vars()
        . "html{font-size:{$fs}px;}"
        . "body{font-family:\"{$ff}\",system-ui,-apple-system,sans-serif;line-height:{$lh};}"
        . $css . "</style>\n";
}
add_action('wp_head', 'aramis_print_dynamic_css', 20);

/**
 * Add the active palette key as a body class (useful for per-theme tweaks).
 */
add_filter('body_class', function (array $classes): array {
    $classes[] = 'aramis-theme-' . sanitize_html_class(aramis_active_palette()['key']);
    return $classes;
});

/* -------------------------------------------------------------------------
 * 2) EDITABLE SITE TEXTS
 * ---------------------------------------------------------------------- */

/**
 * Group labels used by the settings screen.
 */
function aramis_text_groups(): array {
    return [
        'header'    => 'هدر و منوی اصلی',
        'hero'      => 'بخش هیرو (بالای صفحه اصلی)',
        'services'  => 'خدمات تخصصی (متن‌ها و لیست خدمات)',
        'packages'  => 'بخش بسته‌های خدمات',
        'b2b'       => 'بخش خدمات سازمانی (B2B)',
        'areas'     => 'بخش مناطق تهران',
        'profiles'  => 'بخش کلینیک‌ها و درمانگران',
        'videos'    => 'ویدئوهای آپارات (متن‌ها و لیست)',
        'admission' => 'فرم پذیرش و نقشه',
        'social'    => 'نظرات، سوالات متداول، مجله و CTA',
        'footer'    => 'فوتر و نوار پایین موبایل',
        'article'   => 'صفحه مقاله و دیدگاه‌ها',
    ];
}

/**
 * Registry of every editable string that is hard-coded inside the theme
 * templates (i.e. not editable from a WordPress page/post).
 */
function aramis_text_defs(): array {
    static $defs = null;
    if (is_array($defs)) {
        return $defs;
    }

    $defs = [
        /* Header */
        'topbar_note' => ['group' => 'header', 'label' => 'متن نوار بالای هدر (کنار شعار)', 'default' => 'کیفیت، اعتماد و تجربه'],
        'nav_services' => ['group' => 'header', 'label' => 'منو: خدمات', 'default' => 'خدمات تخصصی'],
        'nav_packages' => ['group' => 'header', 'label' => 'منو: بسته‌ها', 'default' => 'بسته‌های خدمات'],
        'nav_b2b' => ['group' => 'header', 'label' => 'منو: خدمات سازمانی', 'default' => 'خدمات سازمانی'],
        'nav_videos' => ['group' => 'header', 'label' => 'منو: ویدئوها', 'default' => 'ویدئوها'],
        'nav_faq' => ['group' => 'header', 'label' => 'منو: سوالات متداول', 'default' => 'سوالات متداول'],
        'nav_contact' => ['group' => 'header', 'label' => 'منو: تماس با ما', 'default' => 'تماس با ما'],
        'nav_cta' => ['group' => 'header', 'label' => 'دکمه هدر (ثبت درخواست)', 'default' => 'ثبت درخواست'],

        /* Hero */
        'hero_intro' => ['group' => 'hero', 'label' => 'پاراگراف اول معرفی هیرو', 'type' => 'textarea', 'rows' => 3, 'option' => 'hero_intro'],
        'hero_title_before' => ['group' => 'hero', 'label' => 'تیتر اصلی — بخش اول', 'default' => 'ارائه‌دهنده '],
        'hero_title_highlight' => ['group' => 'hero', 'label' => 'تیتر اصلی — عبارت رنگی', 'default' => 'خدمات پزشکی و پرستاری در منزل'],
        'hero_title_after' => ['group' => 'hero', 'label' => 'تیتر اصلی — بخش آخر', 'default' => ' در شهر تهران'],
        'hero_intro_2' => ['group' => 'hero', 'label' => 'پاراگراف دوم هیرو', 'type' => 'textarea', 'default' => 'هدف ما ارائه خدمات باکیفیت، کاهش نیاز به مراجعه حضوری، تسریع روند درمان و ایجاد آرامش خاطر برای بیماران و خانواده‌ها در سراسر تهران است.'],
        'hero_cta_primary' => ['group' => 'hero', 'label' => 'دکمه اصلی هیرو', 'default' => 'ثبت درخواست خدمات در منزل'],
        'hero_call_prefix' => ['group' => 'hero', 'label' => 'متن دکمه تماس هیرو (قبل از شماره)', 'default' => 'تماس با'],
        'hero_badge_title' => ['group' => 'hero', 'label' => 'عنوان کارت شناور روی تصویر هیرو', 'default' => 'کیفیت، اعتماد و تجربه'],
        'hero_badge_text' => ['group' => 'hero', 'label' => 'متن کارت شناور ({sla} = زمان پاسخگویی)', 'default' => 'بررسی شرایط بیمار و هماهنگی دقیق طی {sla}'],
        'hero_image_alt' => ['group' => 'hero', 'label' => 'متن جایگزین (alt) تصویر هیرو', 'default' => 'خدمات درمانی و پرستاری در منزل آرامیس تهران'],

        /* Services */
        'services_eyebrow' => ['group' => 'services', 'label' => 'برچسب بالای عنوان', 'default' => 'خدمات آرامیس'],
        'services_title' => ['group' => 'services', 'label' => 'عنوان بخش', 'default' => 'خدمات تخصصی پزشکی و مراقبت در منزل'],
        'services_sub' => ['group' => 'services', 'label' => 'توضیح زیر عنوان', 'type' => 'textarea', 'default' => 'آرامیس مجموعه‌ای از خدمات پزشکی، پرستاری، مراقبتی و تشخیصی را متناسب با شرایط بیماران و نیاز خانواده‌ها ارائه می‌دهد.'],
        'services_cta' => ['group' => 'services', 'label' => 'متن دکمه هر خدمت', 'default' => 'درخواست این خدمت ←'],
        'services_list' => ['group' => 'services', 'label' => 'لیست خدمات تخصصی (هر خط یک خدمت)', 'type' => 'textarea', 'rows' => 8, 'option' => 'services_list', 'hint' => 'ترتیب همین خطوط، ترتیب کارت‌ها و منوی کشویی هدر را تعیین می‌کند.'],

        /* Packages */
        'packages_eyebrow' => ['group' => 'packages', 'label' => 'برچسب بالای عنوان', 'default' => 'بسته‌های خدمات آرامیس'],
        'packages_title' => ['group' => 'packages', 'label' => 'عنوان بخش', 'default' => 'بسته‌های آماده مراقبتی و درمانی در منزل'],
        'packages_sub' => ['group' => 'packages', 'label' => 'توضیح زیر عنوان', 'type' => 'textarea', 'default' => 'بسته مورد نظر خود را انتخاب کنید تا بلافاصله در فرم پذیرش ثبت شود.'],
        'packages_cta' => ['group' => 'packages', 'label' => 'متن دکمه ثبت بسته', 'default' => 'انتخاب و ثبت درخواست'],
        'packages_list' => [
            'group'   => 'packages',
            'label'   => 'لیست بسته‌ها (هر خط: برچسب | عنوان | توضیح | ویژگی۱، ویژگی۲، ویژگی۳)',
            'type'    => 'textarea',
            'hint'    => 'برای نمایش برجسته یک بسته، ابتدای خط یک * بگذارید (مثل *پرتقاضا).',
            'default' => "*پرتقاضا | بسته ویزیت و چکاپ در منزل | مناسب سالمندان و بررسی کامل سلامت بدون مراجعه به مطب | ویزیت پزشک عمومی یا متخصص، نمونه‌گیری آزمایش خون در منزل، کنترل علائم حیاتی و نوار قلب\nپیشنهاد خانواده‌ها | بسته مراقبت از سالمند و بیمار | پرستاری مستمر برای سالمندان و بیماران پس از ترخیص | پرستار روزانه، شبانه یا ۲۴ ساعته، مدیریت دارو، قند، فشار و تغذیه، پانسمان و گزارش روزانه به خانواده\nخدمات پرستاری | بسته تزریقات، سرم و پانسمان | انجام ایمن و استریل خدمات پرستاری با هماهنگی دقیق در منزل | سرم‌تراپی و تزریقات، پانسمان زخم جراحی و دیابتی، سوندگذاری و واکسیناسیون در منزل\nمراقبت ویژه | بسته ICU در منزل | مراقبت‌های ویژه بیمارستانی با استاندارد کامل در خانه | تخت، مانیتور، ونتیلاتور و اکسیژن‌ساز، پرستار تخصصی ICU و ویزیت پزشک، سونوگرافی و اکو پرتابل در منزل",
        ],

        /* B2B */
        'b2b_eyebrow' => ['group' => 'b2b', 'label' => 'برچسب بالای عنوان', 'default' => 'خدمات سازمانی و شرکت‌ها (B2B)'],
        'b2b_title' => ['group' => 'b2b', 'label' => 'عنوان بخش', 'default' => 'کاتالوگ خدمات سلامت سازمانی آرامیس'],
        'b2b_sub' => ['group' => 'b2b', 'label' => 'توضیح زیر عنوان', 'type' => 'textarea', 'default' => 'آرامیس علاوه بر خدمات خانگی، با شرکت‌ها، سازمان‌ها و مجموعه‌های معتبر تهران برای ارتقای سلامت کارکنان و خانواده‌های آن‌ها همکاری می‌کند.'],
        'b2b_features' => ['group' => 'b2b', 'label' => 'لیست خدمات سازمانی (هر خط یک مورد)', 'type' => 'textarea', 'default' => "چکاپ و آزمایش دوره‌ای در محل شرکت\nواکسیناسیون سازمانی\nویزیت پزشک و مشاوره تغذیه پرسنل\nپشتیبانی سلامت خانواده کارکنان\nغربالگری‌های بالینی مدیران"],
        'b2b_benefits_title' => ['group' => 'b2b', 'label' => 'عنوان کادر مزایا', 'default' => 'مزایای همکاری سازمانی با آرامیس'],
        'b2b_benefits' => ['group' => 'b2b', 'label' => 'لیست مزایا (هر خط یک مورد)', 'type' => 'textarea', 'default' => "کاهش غیبت کاری با انجام آزمایش و واکسیناسیون در محل شرکت\nتعرفه و بسته‌های اختصاصی برای پرسنل و خانواده‌ها\nگزارش‌دهی منظم و مدیریت پرونده سلامت سازمانی"],
        'b2b_cta' => ['group' => 'b2b', 'label' => 'دکمه درخواست مشاوره', 'default' => 'درخواست مشاوره و قرارداد سازمانی'],
        'b2b_catalog_label' => ['group' => 'b2b', 'label' => 'دکمه دانلود کاتالوگ (وقتی فایل PDF ثبت شده)', 'default' => '📄 دانلود کاتالوگ سازمانی (PDF)'],
        'b2b_catalog_fallback' => ['group' => 'b2b', 'label' => 'دکمه درخواست کاتالوگ (وقتی فایل ثبت نشده)', 'default' => '📄 دریافت کاتالوگ خدمات سازمانی'],

        /* Areas */
        'areas_eyebrow' => ['group' => 'areas', 'label' => 'برچسب بالای عنوان', 'default' => 'پوشش مناطق تهران'],
        'areas_title' => ['group' => 'areas', 'label' => 'عنوان بخش', 'default' => 'خدمات پزشکی و پرستاری در منزل در سراسر تهران'],
        'areas_sub' => ['group' => 'areas', 'label' => 'توضیح زیر عنوان', 'type' => 'textarea', 'default' => 'آرامیس در تمامی مناطق تهران آماده خدمت‌رسانی است. برای مشاهده صفحه اختصاصی هر منطقه کلیک کنید:'],
        'areas_cta' => ['group' => 'areas', 'label' => 'متن لینک هر کارت منطقه', 'default' => 'مشاهده جزئیات منطقه ←'],
        'profiles_eyebrow' => ['group' => 'profiles', 'label' => 'کلینیک‌ها و درمانگران — برچسب', 'default' => 'شبکه درمانی آرامیس'],
        'profiles_title' => ['group' => 'profiles', 'label' => 'کلینیک‌ها و درمانگران — عنوان', 'default' => 'کلینیک‌ها و درمانگران'],
        'profiles_sub' => ['group' => 'profiles', 'label' => 'کلینیک‌ها و درمانگران — توضیح', 'type' => 'textarea', 'default' => 'با مراکز درمانی و متخصصان همکار ما آشنا شوید.'],
        'profiles_view_all' => ['group' => 'profiles', 'label' => 'دکمه مشاهده همه کلینیک‌ها و درمانگران', 'default' => 'مشاهده همه کلینیک‌ها و درمانگران'],

        /* Videos */
        'videos_eyebrow' => ['group' => 'videos', 'label' => 'برچسب بالای عنوان', 'default' => 'ویدئوهای آرامیس • پخش از آپارات'],
        'videos_title' => ['group' => 'videos', 'label' => 'عنوان بخش', 'default' => 'ویدئوهای معرفی خدمات و آموزش مراقبت در منزل'],
        'videos_empty_note' => ['group' => 'videos', 'label' => 'پیام وقتی لینک ویدئو ثبت نشده', 'default' => 'لینک Embed آپارات را از پیشخوان وردپرس ← تنظیمات آرامیس وارد کنید.'],
        'aparat_videos' => ['group' => 'videos', 'label' => 'ویدئوهای آپارات (هر خط: عنوان | لینک Embed)', 'type' => 'textarea', 'rows' => 5, 'option' => 'aparat_videos'],

        /* Admission */
        'admission_eyebrow' => ['group' => 'admission', 'label' => 'برچسب بالای عنوان', 'default' => 'پذیرش آنلاین'],
        'admission_title' => ['group' => 'admission', 'label' => 'عنوان بخش', 'default' => 'فرم پذیرش و ثبت درخواست خدمات در منزل'],
        'admission_sub' => ['group' => 'admission', 'label' => 'توضیح زیر عنوان', 'type' => 'textarea', 'default' => 'پس از ثبت درخواست، کارشناسان آرامیس شرایط بیمار را بررسی کرده و در اولین فرصت جهت هماهنگی با شما تماس می‌گیرند.'],
        'admission_referral_note' => ['group' => 'admission', 'label' => 'توضیح کارت ارجاع به سامانه بیرونی (فقط وقتی ارجاع فعال است)', 'type' => 'textarea', 'default' => 'ثبت درخواست آنلاین آرامیس در سامانه اختصاصی پذیرش انجام می‌شود. با دکمه روبه‌رو به سامانه منتقل می‌شوید؛ در صورت تمایل می‌توانید همین فرم را نیز دستی تکمیل کنید.'],
        'admission_referral_btn' => ['group' => 'admission', 'label' => 'متن دکمه ارجاع به سامانه بیرونی', 'default' => '↪ انتقال به سامانه ثبت درخواست'],
        'services_view_all' => ['group' => 'services', 'label' => 'دکمه «مشاهده همه» بخش خدمات', 'default' => 'مشاهده همه خدمات'],
        'packages_view_all' => ['group' => 'packages', 'label' => 'دکمه «مشاهده همه» بخش بسته‌ها', 'default' => 'مشاهده همه بسته‌ها'],
        'areas_view_all'    => ['group' => 'areas', 'label' => 'دکمه «مشاهده همه» بخش مناطق', 'default' => 'مشاهده همه مناطق تحت پوشش'],
        'videos_view_all'   => ['group' => 'videos', 'label' => 'دکمه «مشاهده همه» بخش ویدئوها', 'default' => 'مشاهده همه ویدئوها'],
        'testimonials_view_all' => ['group' => 'social', 'label' => 'دکمه «مشاهده همه» نظرات مراجعین', 'default' => 'مشاهده همه نظرات'],
        'faq_view_all'      => ['group' => 'social', 'label' => 'دکمه «مشاهده همه» سوالات متداول', 'default' => 'مشاهده همه سوالات متداول'],
        'blog_view_all'     => ['group' => 'social', 'label' => 'دکمه «مشاهده همه» مقالات', 'default' => 'مشاهده همه مقالات'],
        'form_name_label' => ['group' => 'admission', 'label' => 'برچسب نام و نام خانوادگی', 'default' => 'نام و نام خانوادگی *'],
        'form_phone_label' => ['group' => 'admission', 'label' => 'برچسب شماره تماس', 'default' => 'شماره تماس *'],
        'form_service_label' => ['group' => 'admission', 'label' => 'برچسب نوع خدمت', 'default' => 'نوع خدمت یا بسته مورد نیاز *'],
        'form_area_label' => ['group' => 'admission', 'label' => 'برچسب منطقه تهران', 'default' => 'منطقه تهران *'],
        'form_notes_label' => ['group' => 'admission', 'label' => 'برچسب توضیحات', 'default' => 'آدرس کوتاه و توضیحات شرایط بیمار'],
        'form_notes_placeholder' => ['group' => 'admission', 'label' => 'متن راهنمای توضیحات', 'default' => 'آدرس کوتاه و توضیح نیاز درمانی بیمار...'],
        'form_area_choices' => ['group' => 'admission', 'label' => 'گزینه‌های منطقه تهران (هر خط یک منطقه)', 'type' => 'textarea', 'default' => "سعادت‌آباد\nالهیه و فرشته\nنیاوران و فرمانیه\nشهرک غرب\nقیطریه و شریعتی\nپاسداران و دروس\nسایر مناطق تهران"],
        'form_name_placeholder' => ['group' => 'admission', 'label' => 'راهنمای فیلد نام', 'default' => 'نام و نام خانوادگی'],
        'form_phone_placeholder' => ['group' => 'admission', 'label' => 'راهنمای فیلد شماره تماس', 'default' => '۰۹۱۲۳۴۵۶۷۸۹'],
        'form_service_choices' => [
            'group'   => 'admission',
            'label'   => 'گزینه‌های «نوع خدمت» (هر خط یک گزینه)',
            'type'    => 'textarea',
            'hint'    => 'عنوان بسته‌ها و خدمات باید با همین متن در بخش‌های خدمات/بسته‌ها/سازمانی نوشته شود تا با کلیک روی هر کارت، خودکار در فرم انتخاب گردد.',
            'default' => "ویزیت پزشک در منزل
پرستار سالمند و بیمار
تزریقات، سرم‌تراپی و پانسمان
آزمایش در منزل
ICU در منزل
سونوگرافی و اکوکاردیوگرافی در منزل
بسته ویزیت و چکاپ در منزل
بسته مراقبت از سالمند و بیمار
بسته تزریقات، سرم و پانسمان
بسته ICU در منزل
خدمات سازمانی و قرارداد B2B
دریافت کاتالوگ خدمات سازمانی (B2B)
سایر خدمات",
        ],
        'form_submit' => ['group' => 'admission', 'label' => 'متن دکمه ثبت نهایی', 'default' => 'ثبت نهایی درخواست'],
        'form_map_toggle' => ['group' => 'admission', 'label' => 'متن دکمه نقشه', 'default' => '📍 ثبت موقعیت روی نقشه'],
        'form_map_hint' => ['group' => 'admission', 'label' => 'توضیح زیر دکمه نقشه', 'type' => 'textarea', 'default' => 'در صورت تمایل می‌توانید نقطه دقیق منزل را روی نقشه انتخاب کنید (سایت به‌صورت خودکار دسترسی موقعیت نمی‌خواهد).'],
        'form_map_click_hint' => ['group' => 'admission', 'label' => 'راهنمای بالای نقشه', 'default' => 'روی نقشه کلیک کنید یا نشانگر را جابه‌جا نمایید'],
        'form_locate_btn' => ['group' => 'admission', 'label' => 'دکمه یافتن موقعیت من', 'default' => '🎯 یافتن موقعیت من (با اجازه شما)'],
        'form_captcha_label' => ['group' => 'admission', 'label' => 'برچسب سوال امنیتی', 'default' => 'سوال امنیتی:'],
        'form_captcha_new' => ['group' => 'admission', 'label' => 'دکمه سوال جدید', 'default' => '↻ سوال جدید'],

        /* Social proof, blog, CTA */
        'testimonials_eyebrow' => ['group' => 'social', 'label' => 'نظرات — برچسب بالا', 'default' => 'انتخاب آرامیس'],
        'testimonials_title' => ['group' => 'social', 'label' => 'نظرات — عنوان', 'default' => 'چرا آرامیس را برای خدمات پزشکی و پرستاری در منزل انتخاب کنیم؟'],
        'testimonials_sub' => ['group' => 'social', 'label' => 'نظرات — توضیح', 'type' => 'textarea', 'default' => 'آرامیس با تمرکز بر کیفیت، اعتماد و تجربه، تلاش می‌کند مراقبتی ایمن، استاندارد و متناسب با شرایط هر بیمار را در محیط آرام منزل فراهم کند.'],
        'testimonials_list' => ['group' => 'social', 'label' => 'نظرات مراجعین (هر خط: نام | متن نظر)', 'type' => 'textarea', 'rows' => 4, 'option' => 'testimonials_list'],
        'faq_eyebrow' => ['group' => 'social', 'label' => 'سوالات متداول — برچسب بالا', 'default' => 'سوالات متداول'],
        'faq_title' => ['group' => 'social', 'label' => 'سوالات متداول — عنوان', 'default' => 'سوالات متداول خدمات پزشکی و پرستاری در منزل'],
        'faq_list' => ['group' => 'social', 'label' => 'سوالات متداول (هر خط: سوال | پاسخ)', 'type' => 'textarea', 'rows' => 6, 'option' => 'faq_list'],
        'blog_eyebrow' => ['group' => 'social', 'label' => 'مجله — برچسب بالا', 'default' => 'مجله سلامت آرامیس'],
        'blog_title' => ['group' => 'social', 'label' => 'مجله — عنوان', 'default' => 'آخرین مقالات و راهنماهای پزشکی در منزل'],
        'blog_sub' => ['group' => 'social', 'label' => 'مجله — توضیح', 'type' => 'textarea', 'default' => 'مطالب آموزشی و کاربردی درباره مراقبت از بیمار، سالمند و خدمات درمانی استاندارد در منزل تهران'],
        'blog_cta' => ['group' => 'social', 'label' => 'مجله — متن لینک هر مقاله', 'default' => 'مطالعه کامل مقاله ←'],
        'cta_title' => ['group' => 'social', 'label' => 'کادر تماس پایانی — عنوان', 'default' => 'برای دریافت خدمات پزشکی و پرستاری در منزل با آرامیس تماس بگیرید'],
        'cta_sub' => ['group' => 'social', 'label' => 'کادر تماس پایانی — توضیح', 'default' => 'شرایط بیمار بررسی و خدمت متناسب با نیاز شما هماهنگ می‌شود.'],

        /* Footer */
        'footer_services_title' => ['group' => 'footer', 'label' => 'فوتر — عنوان ستون خدمات', 'default' => 'خدمات'],
        'footer_areas_title' => ['group' => 'footer', 'label' => 'فوتر — عنوان ستون مناطق', 'default' => 'مناطق تحت پوشش تهران'],
        'footer_links' => ['group' => 'footer', 'label' => 'فوتر — لینک‌های ستون خدمات (هر خط: عنوان | لینک)', 'type' => 'textarea', 'default' => "ویزیت پزشک در منزل | #services\nتزریقات، سرم و پانسمان | #services\nICU در منزل | #services\nخدمات سازمانی (B2B) | #b2b"],
        'bn_home' => ['group' => 'footer', 'label' => 'نوار پایین موبایل — خانه', 'default' => 'خانه'],
        'bn_services' => ['group' => 'footer', 'label' => 'نوار پایین موبایل — خدمات', 'default' => 'خدمات'],
        'bn_admission' => ['group' => 'footer', 'label' => 'نوار پایین موبایل — پذیرش', 'default' => 'پذیرش'],
        'bn_packages' => ['group' => 'footer', 'label' => 'نوار پایین موبایل — بسته‌ها', 'default' => 'بسته‌ها'],
        'bn_contact' => ['group' => 'footer', 'label' => 'نوار پایین موبایل — تماس', 'default' => 'تماس'],

        /* Article page */
        'article_author_prefix' => ['group' => 'article', 'label' => 'نویسنده مقاله (پیش از تاریخ)', 'default' => 'نویسنده: تیم تخصصی آرامیس'],
        'article_tags_label' => ['group' => 'article', 'label' => 'برچسب بخش هشتگ‌ها', 'default' => 'برچسب‌ها:'],
        'article_share_label' => ['group' => 'article', 'label' => 'عنوان کادر اشتراک‌گذاری', 'default' => 'اشتراک‌گذاری این مطلب:'],
        'article_cta_title' => ['group' => 'article', 'label' => 'کادر CTA مقاله — عنوان', 'default' => 'نیاز به مشاوره یا اعزام تیم درمانی آرامیس دارید؟'],
        'article_cta_sub' => ['group' => 'article', 'label' => 'کادر CTA مقاله — توضیح', 'default' => 'کارشناسان ما در اولین فرصت جهت هماهنگی با شما تماس می‌گیرند.'],
        'article_cta_btn' => ['group' => 'article', 'label' => 'کادر CTA مقاله — دکمه', 'default' => 'ثبت درخواست آنلاین'],
        'comments_title' => ['group' => 'article', 'label' => 'عنوان بخش دیدگاه‌ها ({count} = تعداد)', 'default' => 'دیدگاه‌ها و پرسش‌های کاربران ({count})'],
        'comments_empty' => ['group' => 'article', 'label' => 'پیام نبود دیدگاه', 'default' => 'هنوز دیدگاهی ثبت نشده است. اولین نفری باشید که سوال یا نظر خود را می‌نویسید.'],
        'comments_note' => ['group' => 'article', 'label' => 'یادداشت بالای فرم دیدگاه', 'default' => 'شماره موبایل شما صرفاً برای پاسخگویی کارشناسان است و هرگز منتشر نمی‌شود.'],
        'comments_submit' => ['group' => 'article', 'label' => 'دکمه ارسال دیدگاه', 'default' => 'ارسال دیدگاه'],
        'comments_name_label' => ['group' => 'article', 'label' => 'برچسب نام در فرم دیدگاه', 'default' => 'نام و نام خانوادگی *'],
        'comments_phone_label' => ['group' => 'article', 'label' => 'برچسب موبایل در فرم دیدگاه', 'default' => 'شماره موبایل (اختیاری)'],
        'comments_comment_label' => ['group' => 'article', 'label' => 'برچسب متن دیدگاه', 'default' => 'متن دیدگاه یا سوال شما *'],
    ];

    return $defs;
}

/**
 * Read an editable text (falls back to the registered default).
 */
function aramis_text(string $key): string {
    $defs    = aramis_text_defs();
    $default = isset($defs[$key]) ? (string) $defs[$key]['default'] : '';
    $saved   = get_option('aramis_theme_options', []);
    // If the key was saved (even as "" / spaces), respect it — do not revive the default.
    if (is_array($saved) && isset($saved['texts']) && array_key_exists($key, $saved['texts'])) {
        return trim((string) $saved['texts'][$key]);
    }
    return $default;
}

/**
 * Escaped output helper.
 */
function aramis_text_e(string $key): string {
    return esc_html(aramis_text($key));
}

/**
 * Multiline text as trimmed lines.
 */
function aramis_text_lines(string $key): array {
    $raw = aramis_text($key);
    return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
}

/**
 * Multiline `title | value` pairs (URLs are allowed in the second column).
 */
function aramis_text_pairs(string $key): array {
    $pairs = [];
    foreach (aramis_text_lines($key) as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        if ($parts[0] !== '' && isset($parts[1])) {
            $pairs[] = ['a' => $parts[0], 'b' => $parts[1]];
        }
    }
    return $pairs;
}

/**
 * Parse the packages registry into structured cards.
 */
function aramis_get_packages(): array {
    $cards = [];
    foreach (aramis_text_lines('packages_list') as $line) {
        $featured = false;
        $line     = trim($line);
        if (strpos($line, '*') === 0) {
            $featured = true;
            $line     = ltrim($line, '*');
        }
        $parts = array_map('trim', explode('|', $line));
        if (empty($parts[1])) {
            continue;
        }
        $features = [];
        if (!empty($parts[3])) {
            foreach (preg_split('/[،,]/u', $parts[3]) as $f) {
                $f = trim($f);
                if ($f !== '') {
                    $features[] = $f;
                }
            }
        }
        $cards[] = [
            'tag'      => $parts[0],
            'title'    => $parts[1],
            'desc'     => $parts[2] ?? '',
            'features' => $features,
            'featured' => $featured,
        ];
    }
    return $cards;
}

/* -------------------------------------------------------------------------
 * 3) MEDIA, SITE ICON & FAVICON
 * ---------------------------------------------------------------------- */

function aramis_bundled_asset(string $file): string {
    return get_template_directory_uri() . '/assets/img/' . ltrim($file, '/');
}

function aramis_media_url(string $key, string $fallback = ''): string {
    $url = (string) aramis_get_option($key);
    return $url !== '' ? $url : $fallback;
}

/**
 * Best available icon: custom upload → WordPress Site Icon → logo → bundled.
 */
function aramis_site_icon_url(): string {
    $custom = (string) aramis_get_option('site_icon_url');
    if ($custom !== '') {
        return $custom;
    }
    $core = function_exists('get_site_icon_url') ? (string) get_site_icon_url(512) : '';
    if ($core !== '') {
        return $core;
    }
    $logo = (string) aramis_get_option('logo_url');
    if ($logo !== '') {
        return $logo;
    }
    return aramis_bundled_asset('icon-512.png');
}

/**
 * True when no custom icon/logo exists and the bundled Aramis mark is used.
 */
function aramis_using_bundled_icon(): bool {
    return aramis_site_icon_url() === aramis_bundled_asset('icon-512.png');
}

function aramis_apple_icon_url(): string {
    $custom = (string) aramis_get_option('apple_icon_url');
    return $custom !== '' ? $custom : aramis_site_icon_url();
}

function aramis_logo_url(): string {
    return aramis_media_url('logo_url');
}

function aramis_footer_logo_url(): string {
    $footer_logo = aramis_media_url('footer_logo_url', aramis_logo_url());
    return $footer_logo !== '' ? $footer_logo : aramis_bundled_asset('icon-192.png');
}

// Our icon chain already honours the WordPress Site Icon, so disable the core
// output to avoid duplicate / conflicting <link rel="icon"> tags.
add_action('init', function () {
    remove_action('wp_head', 'wp_site_icon');
}, 5);

/**
 * Output favicon, app icons, theme-color and PWA manifest link.
 */
add_action('wp_head', function () {
    $primary = aramis_active_palette()['tokens']['primary'];

    if (aramis_using_bundled_icon()) {
        echo '<link rel="icon" href="' . esc_url(aramis_bundled_asset('aramis-icon.svg')) . '" type="image/svg+xml" />' . "\n";
        echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url(aramis_bundled_asset('favicon-32.png')) . '" />' . "\n";
        echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url(aramis_bundled_asset('icon-192.png')) . '" />' . "\n";
        echo '<link rel="shortcut icon" href="' . esc_url(aramis_bundled_asset('favicon.ico')) . '" />' . "\n";
    } else {
        $icon = aramis_site_icon_url();
        echo '<link rel="icon" href="' . esc_url($icon) . '" sizes="any" />' . "\n";
        echo '<link rel="shortcut icon" href="' . esc_url($icon) . '" />' . "\n";
    }

    echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url(aramis_apple_icon_url()) . '" />' . "\n";
    echo '<link rel="manifest" href="' . esc_url(home_url('/aramis-site.webmanifest')) . '" />' . "\n";
    echo '<meta name="theme-color" content="' . esc_attr($primary) . '" />' . "\n";
    echo '<meta name="msapplication-TileColor" content="' . esc_attr($primary) . '" />' . "\n";
}, 2);

/**
 * Dynamic web app manifest (/aramis-site.webmanifest) built from settings.
 */
add_action('template_redirect', function () {
    $path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($path !== 'aramis-site.webmanifest') {
        return;
    }
    $icon192 = aramis_using_bundled_icon() ? aramis_bundled_asset('icon-192.png') : aramis_site_icon_url();
    $icon512 = aramis_using_bundled_icon() ? aramis_bundled_asset('icon-512.png') : aramis_site_icon_url();
    $tokens  = aramis_active_palette()['tokens'];

    $manifest = [
        'name'             => aramis_get_option('brand_name') ?: get_bloginfo('name'),
        'short_name'       => function_exists('mb_substr') ? mb_substr((string) (aramis_get_option('brand_name') ?: get_bloginfo('name')), 0, 12) : 'آرامیس',
        'description'      => aramis_get_option('brand_subtitle') ?: get_bloginfo('description'),
        'lang'             => 'fa-IR',
        'dir'              => 'rtl',
        'start_url'        => home_url('/'),
        'scope'            => home_url('/'),
        'display'          => 'standalone',
        'background_color' => $tokens['bg'],
        'theme_color'      => $tokens['primary'],
        'icons'            => [
            ['src' => $icon192, 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => $icon512, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => $icon512, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
        ],
    ];

    header('Content-Type: application/manifest+json; charset=utf-8');
    header('Cache-Control: public, max-age=3600');
    echo wp_json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}, 2);

/**
 * /favicon.ico — serve the bundled icon (or redirect to the configured one)
 * so browsers never see a 404.
 */
add_action('template_redirect', function () {
    $path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($path !== 'favicon.ico') {
        return;
    }
    if (aramis_using_bundled_icon()) {
        $file = get_template_directory() . '/assets/img/favicon.ico';
        if (is_readable($file)) {
            nocache_headers();
            header('Content-Type: image/vnd.microsoft.icon');
            header('Content-Length: ' . (string) filesize($file));
            readfile($file);
            exit;
        }
    }
    $icon = aramis_site_icon_url();
    if ($icon) {
        wp_redirect($icon, 302);
        exit;
    }
}, 1);
