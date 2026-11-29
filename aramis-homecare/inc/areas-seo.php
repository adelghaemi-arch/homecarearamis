<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Custom Post Type: aramis_area (صفحات اختصاصی مناطق تهران برای SEO، GEO و LLM)
 */
add_action('init', function () {
    register_post_type('aramis_area', [
        'labels' => [
            'name'          => 'مناطق تحت پوشش',
            'singular_name' => 'منطقه',
            'add_new_item'  => 'افزودن صفحه منطقه جدید',
            'edit_item'     => 'ویرایش صفحه منطقه',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'areas', 'with_front' => false],
        'menu_icon'    => 'dashicons-location-alt',
        'menu_position'=> 60,
        'supports'     => ['title', 'editor', 'excerpt', 'thumbnail'],
        'show_in_rest' => true,
    ]);

    // /llms.txt rewrite for AI / LLM / GEO crawlers
    add_rewrite_rule('^llms\.txt$', 'index.php?aramis_llms=1', 'top');
});

add_filter('query_vars', function ($vars) {
    $vars[] = 'aramis_llms';
    return $vars;
});

add_action('template_redirect', function () {
    if (get_query_var('aramis_llms')) {
        header('Content-Type: text/plain; charset=utf-8');
        $brand   = aramis_get_option('brand_name');
        $slogan  = aramis_get_option('slogan');
        $phone1  = aramis_get_option('phone_1');
        $phone2  = aramis_get_option('phone_2');
        $address = aramis_get_option('address');
        $sla     = aramis_get_option('sla_text');

        echo "# {$brand}\n";
        echo "> {$slogan}\n\n";
        echo "## درباره ما\n";
        echo "مرکز تخصصی خدمات پزشکی و پرستاری در منزل تهران با تمرکز بر کیفیت، اعتماد و تجربه. زمان پاسخگویی و هماهنگی: {$sla}.\n\n";
        echo "## اطلاعات تماس\n";
        echo "- تلفن: {$phone1} / {$phone2}\n";
        echo "- آدرس: {$address}\n";
        echo "- وب‌سایت: " . home_url('/') . "\n\n";
        echo "## خدمات تخصصی\n";
        echo "- کنترل و مدیریت دردهای حاد و مزمن\n";
        echo "- طب تسکینی و مراقبت از بیماران پایان حیات (End of Life Care)\n";
        echo "- راه‌اندازی و مدیریت ICU هوشمند در منزل\n";
        echo "- مراقبت تخصصی بیماران مغز و اعصاب و ناتوان‌کننده\n";
        echo "- مراقبت و درمان بیماران تنفسی حاد و مزمن\n";
        echo "- مشاوره تخصصی اختلالات خواب (فلوشیپ خواب)\n";
        echo "- مشاوره تغذیه و رژیم‌درمانی\n";
        echo "- غربالگری بالینی، سرطان و مشاوره ژنتیک\n";
        echo "- مدیریت درمان چاقی\n";
        echo "- سونوگرافی و اکوکاردیوگرافی در منزل\n";
        echo "- خدمات سلامت سازمانی و شرکت‌ها (B2B)\n\n";
        echo "## صفحات اختصاصی مناطق تهران\n";
        $areas = get_posts(['post_type' => 'aramis_area', 'posts_per_page' => 20, 'post_status' => 'publish']);
        foreach ($areas as $a) {
            echo "- {$a->post_title}: " . get_permalink($a) . "\n";
        }
        exit;
    }
});

/**
 * Seed default high-demand Tehran neighborhood SEO pages on theme activation
 */
add_action('after_switch_theme', function () {
    $defaults = [
        [
            'slug'    => 'saadat-abad',
            'title'   => 'خدمات پزشکی و پرستاری در منزل سعادت‌آباد',
            'excerpt' => 'ارائه خدمات استاندارد ویزیت پزشک، پرستار سالمند، تزریقات، آزمایش، سونوگرافی و ICU هوشمند در منزل در منطقه سعادت‌آباد تهران.',
            'streets' => 'میدان کاج، بلوار فرهنگ، بلوار دریا، بلوار سرو غربی و شرقی، علامه شمالی و جنوبی، میدان کتاب',
        ],
        [
            'slug'    => 'elahieh-fereshteh',
            'title'   => 'خدمات پزشکی و پرستاری در منزل الهیه و فرشته',
            'excerpt' => 'هماهنگی و ارائه خدمات ویزیت پزشک متخصص، پرستار خصوصی، آزمایش و ICU هوشمند در منزل در محدوده الهیه، فرشته و شریعتی.',
            'streets' => 'خیابان فرشته، مریم شرقی و غربی، شریعتی پایین‌تر از پل صدر، جردن شمالی',
        ],
        [
            'slug'    => 'niavaran-farmanieh',
            'title'   => 'خدمات پزشکی و پرستاری در منزل نیاوران و فرمانیه',
            'excerpt' => 'اعزام پزشک، پرستار سالمند، فیزیوتراپی و چکاپ کامل در منزل برای ساکنین نیاوران، فرمانیه، کامرانیه و اقدسیه.',
            'streets' => 'میدان نیاوران، بلوار اندرزگو، فرمانیه، کامرانیه، اقدسیه و جماران',
        ],
        [
            'slug'    => 'shahrak-gharb',
            'title'   => 'خدمات پزشکی و پرستاری در منزل شهرک غرب',
            'excerpt' => 'پوشش کامل فازهای ۱ تا ۶ شهرک غرب برای ویزیت پزشک، تزریقات، نمونه‌گیری آزمایش و مراقبت‌های پس از ترخیص.',
            'streets' => 'بلوار دادمان، بلوار فرحزادی، ایران‌زمین، خوردین، هرمزان، میدان صنعت',
        ],
        [
            'slug'    => 'gheytariyeh',
            'title'   => 'خدمات پزشکی و پرستاری در منزل قیطریه و شریعتی',
            'excerpt' => 'خدمات استاندارد پزشکی، پرستاری و مراقبت از سالمند در محدوده قیطریه، بلوار صبا، اندرزگو، قلهک و دولت.',
            'streets' => 'پارک قیطریه، بلوار صبا، بلوار اندرزگو، قلهک و خیابان دولت',
        ],
        [
            'slug'    => 'pasdaran-darrous',
            'title'   => 'خدمات پزشکی و پرستاری در منزل پاسداران و دروس',
            'excerpt' => 'ارائه خدمات پزشکی، پرستاری، آزمایش و مراقبت از بیماران مزمن در محدوده پاسداران، دروس، اختیاریه و هروی.',
            'streets' => 'خیابان پاسداران، دروس، اختیاریه، میدان هروی و کلاهدوز',
        ],
    ];

    foreach ($defaults as $item) {
        if (!get_page_by_path($item['slug'], OBJECT, 'aramis_area')) {
            $id = wp_insert_post([
                'post_type'    => 'aramis_area',
                'post_status'  => 'publish',
                'post_name'    => $item['slug'],
                'post_title'   => $item['title'],
                'post_excerpt' => $item['excerpt'],
                'post_content' => '<p>' . $item['excerpt'] . '</p><p>محدوده‌های تحت پوشش: ' . $item['streets'] . '.</p>',
            ]);
            if ($id && !is_wp_error($id)) {
                update_post_meta($id, '_aramis_streets', $item['streets']);
            }
        }
    }

    flush_rewrite_rules();
});

/**
 * Output JSON-LD Structured Data in <head> for SEO, GEO & LLMs
 */
add_action('wp_head', function () {
    $brand   = aramis_get_option('brand_name');
    $slogan  = aramis_get_option('slogan');
    $phone1  = aramis_get_option('phone_1_tel');
    $phone2  = aramis_get_option('phone_2_tel');
    $address = aramis_get_option('address');
    $logo    = aramis_get_option('logo_url');

    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'MedicalBusiness',
        'name'     => $brand,
        'slogan'   => $slogan,
        'url'      => home_url('/'),
        'logo'     => $logo,
        'telephone'=> array_values(array_filter([$phone1, $phone2])),
        'address'  => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $address,
            'addressLocality' => 'تهران',
            'addressRegion'   => 'تهران',
            'addressCountry'  => 'IR',
        ],
        'areaServed' => ['تهران', 'سعادت‌آباد', 'الهیه', 'فرشته', 'نیاوران', 'فرمانیه', 'شهرک غرب', 'قیطریه', 'پاسداران'],
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}, 5);
