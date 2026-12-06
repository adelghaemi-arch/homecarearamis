<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Full-width "view all" pages for every homepage section
 * (/?aramis_section=services|packages|areas|videos|testimonials|faq|articles)
 *
 * هر بخش صفحه اصلی یک صفحهٔ کامل و مستقل دارد تا کاربر بتواند همهٔ موارد را ببیند،
 * و تعداد نمایش هر بخش در صفحه اصلی از تنظیمات کنترل می‌شود (۰ = نمایش همه).
 */

/**
 * تبدیل ارقام لاتین به فارسی برای نمایش تعداد و شماره صفحه.
 */
function aramis_fa_num($number): string {
    return strtr((string) $number, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']);
}

/**
 * فهرست بخش‌هایی که صفحهٔ کامل دارند.
 */
function aramis_full_sections(): array {
    return [
        'services'     => ['label' => 'خدمات تخصصی',            'title' => 'services_title',     'count' => 'count_services',     'toggle' => 'show_services',     'view_all' => 'services_view_all'],
        'packages'     => ['label' => 'بسته‌های خدمات',          'title' => 'packages_title',     'count' => 'count_packages',     'toggle' => 'show_packages',     'view_all' => 'packages_view_all'],
        'areas'        => ['label' => 'مناطق تحت پوشش تهران',    'title' => 'areas_title',        'count' => 'count_areas',        'toggle' => 'show_areas',        'view_all' => 'areas_view_all'],
        'videos'       => ['label' => 'ویدئوها',                 'title' => 'videos_title',       'count' => 'count_videos',       'toggle' => 'show_videos',       'view_all' => 'videos_view_all'],
        'testimonials' => ['label' => 'نظرات مراجعین',           'title' => 'testimonials_title', 'count' => 'count_testimonials', 'toggle' => 'show_testimonials', 'view_all' => 'testimonials_view_all'],
        'faq'          => ['label' => 'سوالات متداول',           'title' => 'faq_title',          'count' => 'count_faq',          'toggle' => 'show_faq',          'view_all' => 'faq_view_all'],
        'articles'     => ['label' => 'مقالات و مجله سلامت',     'title' => 'blog_title',         'count' => 'count_articles',     'toggle' => 'show_blog',         'view_all' => 'blog_view_all'],
    ];
}

/**
 * تعداد نمایش یک بخش در صفحه اصلی (۰ = همه).
 */
function aramis_section_count(string $key): int {
    return max(0, (int) aramis_get_option('count_' . $key));
}

/**
 * محدود کردن یک آرایهٔ آیتم‌ها به تعداد تنظیم‌شده.
 */
function aramis_section_limit(array $items, string $key): array {
    $limit = aramis_section_count($key);
    return $limit > 0 ? array_slice($items, 0, $limit) : $items;
}

/**
 * آیا آیتمی پنهان مانده که «مشاهده همه» را ضروری کند؟
 */
function aramis_section_has_more(string $key, int $total): bool {
    $limit = aramis_section_count($key);
    return $limit > 0 && $total > $limit;
}

/**
 * آدرس صفحهٔ کامل یک بخش.
 */
function aramis_section_url(string $key): string {
    if ($key === 'articles') {
        $blog_page = (int) get_option('page_for_posts');
        if ($blog_page > 0) {
            $permalink = get_permalink($blog_page);
            if ($permalink) {
                return $permalink;
            }
        }
    }
    return home_url('/?aramis_section=' . rawurlencode($key));
}

/**
 * لینک «مشاهده همه» با برچسب قابل ویرایش.
 */
function aramis_section_view_all_link(string $key, string $classes = 'btn btn-outline'): string {
    $sections = aramis_full_sections();
    if (!isset($sections[$key])) {
        return '';
    }
    $label_key = $sections[$key]['view_all'] ?? '';
    $label     = $label_key ? aramis_text($label_key) : 'مشاهده همه';
    return '<a class="' . esc_attr($classes) . '" href="' . esc_url(aramis_section_url($key)) . '">' . esc_html($label) . '</a>';
}

/**
 * تعداد کل مقالات منتشرشده.
 */
function aramis_published_articles_count(): int {
    $counts = wp_count_posts('post');
    return isset($counts->publish) ? (int) $counts->publish : 0;
}

/**
 * تعداد کل مناطق منتشرشده.
 */
function aramis_published_areas_count(): int {
    $counts = wp_count_posts('aramis_area');
    return isset($counts->publish) ? (int) $counts->publish : 0;
}

/**
 * مسیر مستقل هر بخش: /?aramis_section=…
 */
add_action('template_redirect', function () {
    if (empty($_GET['aramis_section'])) {
        return;
    }
    $key = sanitize_key(wp_unslash($_GET['aramis_section']));
    if ($key === '' || !isset(aramis_full_sections()[$key])) {
        return;
    }
    status_header(200);
    nocache_headers();
    $aramis_section_key = $key;
    include get_template_directory() . '/template-parts/section-full.php';
    exit;
}, 5);

/**
 * عنوان سند (title) صفحه‌های کامل بخش‌ها.
 */
add_filter('document_title_parts', function ($parts) {
    if (empty($_GET['aramis_section'])) {
        return $parts;
    }
    $key      = sanitize_key(wp_unslash($_GET['aramis_section']));
    $sections = aramis_full_sections();
    if (isset($sections[$key])) {
        $parts['title'] = aramis_text($sections[$key]['title']);
    }
    return $parts;
});
