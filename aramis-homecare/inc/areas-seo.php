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
        'show_in_menu' => ARAMIS_ADMIN_PARENT,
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
        echo "- راه‌اندازی و مدیریت ICU در منزل\n";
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
 * Seed 4 high-impact SEO/GEO/LLM pages directly from Google Search Console opportunities
 */
function aramis_seed_gsc_seo_pages(): int {
    $pages = [
        [
            'slug'    => 'physiotherapy-tehran-home',
            'title'   => 'فیزیوتراپی در منزل تهران توسط فیزیوتراپیست خانم و آقا (با فاکتور بیمه)',
            'content' => '<h2>فیزیوتراپی تخصصی در منزل تهران با کادر مجرب آرامیس</h2>
<p>مرکز خدمات پزشکی و پرستاری در منزل آرامیس (با شعار «همه از درمان می‌گویند، ما از زندگی») خدمات تخصصی <strong>فیزیوتراپی در منزل تهران</strong> را برای سالمندان، بیماران پس از جراحی ارتوپدی، سکته مغزی و بیماران ام‌اس (MS) با بهره‌گیری از <strong>فیزیوتراپیست خانم و آقا</strong> ارائه می‌دهد.</p>
<h3>مزایای فیزیوتراپی در منزل با آرامیس</h3>
<ul>
<li>امکان انتخاب <strong>فیزیوتراپیست خانم</strong> یا آقا متناسب با راحتی بیمار و خانواده</li>
<li>ارائه <strong>فاکتور رسمی و معتبر جهت دریافت هزینه از بیمه تکمیلی</strong></li>
<li>پوشش کامل مناطق تهران از جمله سعادت‌آباد، شهرک غرب، الهیه، نیاوران، فرمانیه، قیطریه و پاسداران</li>
<li>تمرکز بر توانبخشی سالمندان، بیماران ام‌اس (MS)، تعویض مفصل زانو و لگن</li>
</ul>
<h3>سوالات متداول فیزیوتراپی در منزل</h3>
<p><strong>آیا امکان اعزام فیزیوتراپیست خانم در منزل وجود دارد؟</strong> بله، در زمان ثبت درخواست می‌توانید درخواست فیزیوتراپیست خانم را ثبت کنید.</p>
<p><strong>آیا فیزیوتراپی در منزل شامل بیمه می‌شود؟</strong> آرامیس فاکتور رسمی و مورد تایید بیمه‌های تکمیلی را برای ارائه به بیمه صادر می‌کند.</p>',
        ],
        [
            'slug'    => 'home-lab-tests-north-west-tehran',
            'title'   => 'آزمایش خون و نمونه‌گیری در منزل شمال و غرب تهران (سعادت‌آباد، الهیه، شهرک غرب)',
            'content' => '<h2>نمونه‌گیری آزمایش در منزل تهران بدون نیاز به مراجعه حضوری</h2>
<p>انجام <strong>آزمایش خون در منزل تهران</strong> به‌ویژه در مناطق پرتقاضای <strong>شمال تهران و غرب تهران</strong> (سعادت‌آباد، شهرک غرب، الهیه، فرشته، نیاوران، فرمانیه، قیطریه و پاسداران) یکی از خدمات استاندارد آرامیس برای سالمندان، کودکان و افرادی است که به کیفیت و آرامش اهمیت می‌دهند.</p>
<h3>انواع آزمایش‌های قابل انجام در منزل</h3>
<ul>
<li>آزمایش خون کامل (CBC)، چکاپ کامل سالمندان، قند، چربی، تیروئید و ویتامین‌ها</li>
<li>نمونه‌گیری ادرار، کشت و آزمایش‌های تخصصی</li>
<li>ارائه مدارک و فاکتور معتبر برای بیمه‌های تکمیلی و راهنمایی جهت پوشش بیمه</li>
</ul>
<p>نمونه‌ها با رعایت کامل زنجیره سرد و استانداردهای آزمایشگاهی به آزمایشگاه‌های معتبر منتقل شده و جواب آزمایش به‌صورت آنلاین برای شما ارسال می‌شود.</p>',
        ],
        [
            'slug'    => 'smart-home-icu-tehran',
            'title'   => 'راه‌اندازی و مدیریت ICU در منزل تهران | مراقبت ویژه در خانه',
            'content' => '<h2>ICU در منزل تهران؛ استاندارد بیمارستانی در آرامش خانه</h2>
<p>بسیاری از بیماران بدحال، بیماران نیازمند مراقبت‌های ویژه پس از ترخیص از بیمارستان، یا بیماران تنفسی و مغز و اعصاب می‌توانند با <strong>راه‌اندازی ICU در منزل</strong> تحت مراقبت استاندارد قرار بگیرند و از ریسک عفونت‌های بیمارستانی در امان بمانند.</p>
<h3>تجهیزات و کادر ICU در منزل آرامیس</h3>
<ul>
<li>تأمین و نصب تخت برقی ICU، مانیتور علائم حیاتی، ونتیلاتور، بای‌پپ، اکسیژن‌ساز و ساکشن</li>
<li>اعزام پرستاران مجرب بخش ویژه (ICU) و ویزیت منظم پزشک متخصص</li>
<li>انجام سونوگرافی، اکوکاردیوگرافی، رادیولوژی پرتابل و آزمایش در منزل بدون جابجایی بیمار</li>
</ul>',
        ],
        [
            'slug'    => 'homecare-pricing-guide-tehran',
            'title'   => 'راهنمای تعرفه و هزینه خدمات پزشکی و پرستاری در منزل تهران',
            'content' => '<h2>هزینه ویزیت پزشک و خدمات پرستاری در منزل چگونه محاسبه می‌شود؟</h2>
<p>شفافیت مالی، کیفیت، اعتماد و تجربه اصول اصلی مرکز خدمات درمانی در منزل آرامیس است. <strong>تعرفه ویزیت پزشک عمومی و متخصص در منزل</strong> و <strong>قیمت خدمات پرستاری در منزل تهران</strong> بر اساس تعرفه‌های مصوب و متناسب با شرایط دقیق هر بیمار تعیین می‌شود.</p>
<h3>عوامل موثر بر هزینه خدمات در منزل</h3>
<ul>
<li>نوع خدمت (ویزیت پزشک عمومی یا متخصص داخلی، تزریقات و سرم‌تراپی، پرستاری روزانه/۲۴ ساعته یا ICU در منزل)</li>
<li>مدت زمان مراقبت و نیاز به تجهیزات پزشکی یا خدمات تشخیصی همراه (آزمایش، نوار قلب، سونوگرافی)</li>
<li>ارائه فاکتور رسمی جهت استفاده از پوشش بیمه‌های تکمیلی</li>
</ul>
<p>برای دریافت مشاوره دقیق و برآورد شفاف هزینه متناسب با شرایط بیمار، فرم پذیرش را ثبت کنید یا با شماره ۰۲۱-۹۱۰۰۹۳۳۱ تماس بگیرید.</p>',
        ],
    ];

    $pages[] = [
        'slug'    => 'tehran-homecare-services',
        'title'   => 'خدمات پزشکی و پرستاری در منزل تهران | راهنمای جامع آرامیس',
        'content' => '<p>مرکز خدمات پزشکی و پرستاری در منزل <strong>آرامیس</strong> با شعار «همه از درمان می‌گویند، ما از زندگی» و با تکیه بر سه اصل <strong>کیفیت، اعتماد و تجربه</strong>، مجموعه کاملی از خدمات درمانی استاندارد را در سراسر شهر تهران ارائه می‌دهد.</p>'
            . '<h2>خدمات اصلی درمانی و مراقبتی آرامیس در تهران</h2>'
            . '<ul>'
            . '<li><a href="/physiotherapy-tehran-home/">فیزیوتراپی در منزل تهران</a> (توسط فیزیوتراپیست خانم و آقا با فاکتور بیمه تکمیلی)</li>'
            . '<li><a href="/home-lab-tests-north-west-tehran/">آزمایش خون، سونوگرافی و رادیولوژی در منزل</a> (شمال، غرب و سراسر تهران)</li>'
            . '<li><a href="/smart-home-icu-tehran/">راه‌اندازی و مدیریت ICU در منزل تهران</a> با تجهیزات کامل بیمارستانی</li>'
            . '<li>ویزیت پزشک عمومی و متخصص، پرستاری سالمند، تزریقات، سرم‌تراپی و پانسمان</li>'
            . '<li><a href="/homecare-pricing-guide-tehran/">راهنمای شفاف تعرفه و هزینه خدمات در منزل تهران</a></li>'
            . '</ul>'
            . '<h2>مناطق تحت پوشش در تهران</h2>'
            . '<p>تمامی مناطق تهران تحت پوشش تیم آرامیس است؛ از جمله <a href="/areas/saadat-abad/">سعادت‌آباد</a>، <a href="/areas/elahieh-fereshteh/">الهیه و فرشته</a>، <a href="/areas/niavaran-farmanieh/">نیاوران و فرمانیه</a>، <a href="/areas/shahrak-gharb/">شهرک غرب</a>، <a href="/areas/gheytariyeh/">قیطریه و شریعتی</a> و <a href="/areas/pasdaran-darrous/">پاسداران و دروس</a>.</p>',
    ];

    $pages[] = [
        'slug'    => 'privacy-policy',
        'title'   => 'حریم خصوصی و محرمانگی اطلاعات سلامتجویان | آرامیس',
        'content' => '<p>مرکز خدمات پزشکی و پرستاری در منزل <strong>آرامیس تهران</strong> به حفظ حریم خصوصی و محرمانگی اطلاعات پزشکی و هویتی سلامتجویان متعهد است.</p><h2>اطلاعاتی که دریافت می‌کنیم</h2><p>اطلاعاتی که از طریق فرم پذیرش آنلاین (نام، شماره تماس، منطقه، شرح کوتاه نیاز درمانی و در صورت تمایل موقعیت روی نقشه) ثبت می‌کنید، صرفاً برای هماهنگی اعزام کادر درمان و پیگیری پرونده سلامت استفاده می‌شود و تحت هیچ شرایطی در اختیار اشخاص ثالث غیرمرتبط قرار نمی‌گیرد.</p><h2>تماس در خصوص حریم خصوصی</h2><p>برای هرگونه پرسش می‌توانید با شماره ۰۲۱-۹۱۰۰۹۳۳۱ تماس بگیرید.</p>',
    ];

    $pages[] = [
        'slug'    => 'terms-of-service',
        'title'   => 'قوانین و شرایط استفاده از خدمات آرامیس',
        'content' => '<p>استفاده از وب‌سایت و ثبت درخواست در مرکز خدمات پزشکی و پرستاری در منزل <strong>آرامیس</strong> به معنای پذیرش شرایط زیر است:</p><ul><li>خدمات آرامیس مبتنی بر استانداردهای پزشکی، کیفیت، اعتماد و تجربه ارائه می‌شود و جایگزین فوریت‌های اورژانس ۱۱۵ نیست.</li><li>پس از ثبت فرم پذیرش آنلاین، کارشناسان آرامیس شرایط بیمار را بررسی کرده و در اولین فرصت جهت هماهنگی و اعلام جزئیات تماس می‌گیرند.</li><li>تمامی مطالب آموزشی منتشرشده در مجله سلامت آرامیس جنبه اطلاع‌رسانی دارند و جایگزین ویزیت مستقیم پزشک نیستند.</li></ul>',
    ];

    $created = 0;
    foreach ($pages as $p) {
        $existing_p = get_page_by_path($p['slug'], OBJECT, 'page');
        if (!$existing_p) {
            $id = wp_insert_post([
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_name'    => $p['slug'],
                'post_title'   => $p['title'],
                'post_content' => $p['content'],
            ]);
            if ($id && !is_wp_error($id)) {
                $created++;
            }
        } elseif ($existing_p->post_status !== 'publish') {
            wp_update_post([
                'ID'           => $existing_p->ID,
                'post_status'  => 'publish',
                'post_title'   => $p['title'],
                'post_content' => $p['content'],
            ]);
            $created++;
        }
    }

    // Seed 3 GEO-targeted Tehran blog articles with SEO categories & tags (idempotent)
    $articles = [
        [
            'slug'    => 'guide-home-physiotherapy-seniors-tehran',
            'title'   => 'راهنمای کامل فیزیوتراپی در منزل تهران برای سالمندان و بیماران پس از جراحی',
            'cat'     => 'فیزیوتراپی در منزل',
            'tags'    => ['فیزیوتراپی', 'سالمندان', 'توانبخشی', 'تهران'],
            'content' => '<p>جابه‌جایی سالمندان و بیماران پس از جراحی‌های ارتوپدی یا سکته مغزی در ترافیک تهران، فشار زیادی به بیمار و خانواده وارد می‌کند. <a href="/physiotherapy-tehran-home/">فیزیوتراپی در منزل تهران</a> توسط فیزیوتراپیست خانم و آقا، روند توانبخشی را ایمن و مستمر می‌کند.</p><h2>مزایای انجام فیزیوتراپی در محیط خانه</h2><ul><li>تمرکز کامل فیزیوتراپیست بر شرایط اختصاصی بیمار</li><li>امکان صدور فاکتور رسمی برای بیمه‌های تکمیلی</li><li>پوشش کامل در <a href="/areas/saadat-abad/">سعادت‌آباد</a>، <a href="/areas/shahrak-gharb/">شهرک غرب</a>، <a href="/areas/elahieh-fereshteh/">الهیه</a> و سایر مناطق تهران</li></ul>',
        ],
        [
            'slug'    => 'home-lab-and-ultrasound-north-west-tehran',
            'title'   => 'نکات مهم آزمایش خون و سونوگرافی در منزل شمال و غرب تهران',
            'cat'     => 'آزمایش و تشخیص در منزل',
            'tags'    => ['آزمایش خون در منزل', 'سونوگرافی در منزل', 'شمال تهران', 'غرب تهران', 'آرامیس'],
            'content' => '<p>برای انجام آزمایش خون ناشتا یا سونوگرافی پرتابل بدون نیاز به خروج از خانه، <a href="/home-lab-tests-north-west-tehran/">خدمات آزمایشگاهی در منزل آرامیس</a> با رعایت کامل زنجیره سرد نمونه‌گیری در شمال و غرب تهران انجام می‌شود.</p><h2>آمادگی‌های قبل از نمونه‌گیری در منزل</h2><ul><li>رعایت ۸ تا ۱۲ ساعت ناشتایی برای آزمایش‌های قند و چربی</li><li>هماهنگی دقیق ساعت مراجعه با کارشناسان آرامیس</li><li>پوشش مناطق <a href="/areas/niavaran-farmanieh/">نیاوران و فرمانیه</a>، <a href="/areas/gheytariyeh/">قیطریه</a> و <a href="/areas/pasdaran-darrous/">پاسداران</a></li></ul>',
        ],
        [
            'slug'    => 'post-discharge-home-icu-care-tehran',
            'title'   => 'مراقبت از بیمار پس از ترخیص و شرایط راه‌اندازی ICU در منزل تهران',
            'cat'     => 'مراقبت ویژه و ICU',
            'tags'    => ['ICU در منزل', 'مراقبت پس از ترخیص', 'پرستاری در منزل تهران', 'آرامیس'],
            'content' => '<p>بسیاری از بیماران پس از ترخیص از بخش مراقبت‌های ویژه بیمارستان همچنان به پایش علائم حیاتی، اکسیژن‌درمانی و پرستاری تخصصی نیاز دارند. <a href="/smart-home-icu-tehran/">راه‌اندازی ICU در منزل تهران</a> با استاندارد بیمارستانی، ریسک عفونت‌های بیمارستانی را کاهش می‌دهد و آرامش خانواده را حفظ می‌کند.</p><h2>چگونه هزینه و تجهیزات را برآورد کنیم؟</h2><p>برای اطلاع از جزئیات و عوامل تعیین هزینه می‌توانید <a href="/homecare-pricing-guide-tehran/">راهنمای تعرفه خدمات در منزل تهران</a> را مطالعه کرده یا از طریق <a href="/tehran-homecare-services/">صفحه جامع خدمات آرامیس</a> درخواست مشاوره ثبت کنید.</p>',
        ],
        [
            'slug'    => 'home-injections-iv-therapy-tehran-guide',
            'title'   => 'تزریقات و سرم‌تراپی در منزل تهران | نکات ایمنی، اصول استریل و پوشش مناطق',
            'cat'     => 'پرستاری و تزریقات در منزل',
            'tags'    => ['تزریقات', 'سرم', 'پرستاری', 'تهران'],
            'content' => '<p>انجام <strong>تزریقات عضلانی، وریدی، سرم‌تراپی و پانسمان زخم</strong> بدون نیاز به خروج از خانه و تحمل صف درمانگاه، یکی از پرتقاضاترین خدمات <a href="/tehran-homecare-services/">مرکز خدمات پزشکی و پرستاری در منزل آرامیس</a> در سراسر تهران است.</p><h2>استانداردهای ایمنی آرامیس در تزریقات و سرم‌تراپی</h2><ul><li>اعزام پرستاران مجرب و دارای نظام پرستاری با تجهیزات کاملاً استریل و یک‌بارمصرف</li><li>بررسی نسخه پزشک، علائم حیاتی و سابقه حساسیت دارویی پیش از انجام تزریق</li><li>امکان اعزام پرستار خانم یا آقا در مناطق <a href="/areas/saadat-abad/">سعادت‌آباد</a>، <a href="/areas/shahrak-gharb/">شهرک غرب</a>، <a href="/areas/elahieh-fereshteh/">الهیه</a>، <a href="/areas/niavaran-farmanieh/">نیاوران</a> و سراسر تهران</li></ul><h2>ثبت درخواست تزریقات و سرم در منزل</h2><p>برای هماهنگی دقیق با کارشناسان آرامیس کافیست از طریق <a href="/#admission">فرم پذیرش آنلاین</a> درخواست خود را ثبت کنید تا در اولین فرصت با شما تماس گرفته شود.</p>',
        ],
        [
            'slug'    => 'home-doctor-visit-nursing-pricing-tehran',
            'title'   => 'نرخ ویزیت پزشک عمومی و قیمت خدمات پرستاری در منزل تهران چگونه محاسبه می‌شود؟',
            'cat'     => 'تعرفه و راهنمای خدمات',
            'tags'    => ['تعرفه', 'ویزیت', 'پرستاری', 'تهران'],
            'content' => '<p>شفافیت تعرفه و آگاهی پیش از دریافت خدمت، حق طبیعی هر خانواده است. در <a href="/homecare-pricing-guide-tehran/">راهنمای تعرفه خدمات پزشکی و پرستاری در منزل تهران</a>، تمامی عوامل مؤثر بر هزینه ویزیت پزشک عمومی، متخصص و پرستاری سالمند به‌صورت شفاف توضیح داده شده است.</p><h2>عوامل تعیین‌کننده هزینه ویزیت و پرستاری در منزل</h2><ul><li><strong>نوع تخصص:</strong> تفاوت تعرفه ویزیت پزشک عمومی با پزشک متخصص داخلی، مغز و اعصاب یا طب تسکینی</li><li><strong>مدت و سطح مراقبت:</strong> پرستاری مقطعی (تزریقات/پانسمان) در مقایسه با شیفت‌های ۱۲ یا ۲۴ ساعته مراقبت از سالمند</li><li><strong>صدور فاکتور رسمی:</strong> امکان ارائه فاکتور معتبر برای ارائه به بیمه‌های تکمیلی</li></ul><p>برای دریافت برآورد دقیق متناسب با شرایط بیمار، درخواست خود را در <a href="/#admission">فرم پذیرش آرامیس</a> ثبت کنید.</p>',
        ],
    ];
    foreach ($articles as $a) {
        $existing = get_page_by_path($a['slug'], OBJECT, 'post');
        if (!$existing) {
            $id = wp_insert_post([
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'comment_status' => 'open',
                'post_name'      => $a['slug'],
                'post_title'     => $a['title'],
                'post_content'   => $a['content'],
            ]);
            if ($id && !is_wp_error($id)) {
                $created++;
                $existing = get_post($id);
            }
        }
        if ($existing && !is_wp_error($existing)) {
            $term = term_exists($a['cat'], 'category');
            if (!$term) {
                $term = wp_insert_term($a['cat'], 'category');
            }
            if (!is_wp_error($term) && !empty($term['term_id'])) {
                wp_set_post_categories($existing->ID, [(int) $term['term_id']]);
            }
            wp_set_post_tags($existing->ID, $a['tags'], false);
        }
    }

    return $created;
}

/**
 * Seed default high-demand Tehran neighborhood SEO pages on theme activation
 */
add_action('after_switch_theme', function () {
    aramis_seed_gsc_seo_pages();
    $defaults = [
        [
            'slug'    => 'saadat-abad',
            'title'   => 'خدمات پزشکی و پرستاری در منزل سعادت‌آباد',
            'excerpt' => 'ارائه خدمات استاندارد ویزیت پزشک، پرستار سالمند، تزریقات، آزمایش، سونوگرافی و ICU در منزل در منطقه سعادت‌آباد تهران.',
            'streets' => 'میدان کاج، بلوار فرهنگ، بلوار دریا، بلوار سرو غربی و شرقی، علامه شمالی و جنوبی، میدان کتاب',
        ],
        [
            'slug'    => 'elahieh-fereshteh',
            'title'   => 'خدمات پزشکی و پرستاری در منزل الهیه و فرشته',
            'excerpt' => 'هماهنگی و ارائه خدمات ویزیت پزشک متخصص، پرستار خصوصی، آزمایش و ICU در منزل در محدوده الهیه، فرشته و شریعتی.',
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
        'image'    => aramis_get_option('hero_image_url') ?: $logo,
        'telephone'=> array_values(array_filter([$phone1, $phone2])),
        'priceRange' => '$$',
        'medicalSpecialty' => ['HomeHealthCare', 'Nursing', 'Physiotherapy', 'PalliativeCare', 'CriticalCare'],
        'geo' => [
            '@type'     => 'GeoCoordinates',
            'latitude'  => 35.7798,
            'longitude' => 51.4418,
        ],
        'openingHoursSpecification' => [
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'opens'     => '00:00',
            'closes'    => '23:59',
        ],
        'address'  => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $address,
            'addressLocality' => 'تهران',
            'addressRegion'   => 'تهران',
            'addressCountry'  => 'IR',
        ],
        'areaServed' => ['تهران', 'سعادت‌آباد', 'الهیه', 'فرشته', 'نیاوران', 'فرمانیه', 'شهرک غرب', 'قیطریه', 'پاسداران', 'دروس'],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name'  => 'خدمات پزشکی و پرستاری در منزل تهران آرامیس',
            'itemListElement' => [
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'ویزیت پزشک عمومی و متخصص در منزل تهران']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'پرستاری و مراقبت از سالمند و بیمار در منزل']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'فیزیوتراپی در منزل تهران توسط خانم و آقا']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'آزمایش خون، سونوگرافی و رادیولوژی در منزل']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'تزریقات، سرم‌تراپی و پانسمان در منزل']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'راه‌اندازی و مدیریت ICU در منزل تهران']],
            ],
        ],
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";

    // FAQPage JSON-LD on homepage (rich snippets + direct AI/LLM Q&A extraction)
    if (is_front_page()) {
        $faqs = aramis_get_option('faqs');
        if (is_array($faqs) && !empty($faqs)) {
            $faq_entities = [];
            foreach ($faqs as $f) {
                if (!empty($f['q']) && !empty($f['a'])) {
                    $faq_entities[] = [
                        '@type' => 'Question',
                        'name'  => wp_strip_all_tags((string) $f['q']),
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => wp_strip_all_tags((string) $f['a']),
                        ],
                    ];
                }
            }
            if (!empty($faq_entities)) {
                $faq_schema = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    'mainEntity' => $faq_entities,
                ];
                echo '<script type="application/ld+json">' . wp_json_encode($faq_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
            }
        }
    }

    // BreadcrumbList JSON-LD on area pages and standard pages
    if (is_singular('aramis_area') || is_page()) {
        $bc = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'صفحه اصلی آرامیس',
                    'item'     => home_url('/'),
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => get_the_title(),
                    'item'     => get_permalink(),
                ],
            ],
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($bc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }
}, 5);

/**
 * Professional SEO-Friendly RSS Feed:
 * 1. Include Tehran area pages (aramis_area) alongside blog posts in /feed/
 * 2. Append canonical brand attribution link to every RSS item (anti-scraper SEO protection)
 */
add_filter('request', function (array $qv): array {
    if (isset($qv['feed']) && !isset($qv['post_type'])) {
        $qv['post_type'] = ['post', 'aramis_area'];
    }
    return $qv;
});

add_filter('the_content_feed', function (string $content): string {
    $link  = get_permalink();
    $title = get_the_title();
    $brand = aramis_get_option('brand_name') ?: 'مرکز خدمات پزشکی و پرستاری در منزل آرامیس تهران';
    $footer = sprintf(
        '<p style="margin-top:16px;padding-top:10px;border-top:1px solid #e2ecee;">منبع: <a href="%s">%s</a> — <a href="%s">%s</a></p>',
        esc_url($link),
        esc_html($title),
        esc_url(home_url('/')),
        esc_html($brand)
    );
    return $content . $footer;
});

add_filter('the_excerpt_rss', function (string $excerpt): string {
    $brand = aramis_get_option('brand_name') ?: 'آرامیس تهران';
    return $excerpt . ' — ' . $brand . ' (' . home_url('/') . ')';
});

/**
 * Dynamic, Auto-Regenerated XML Sitemap (/aramis-sitemap.xml) & Enriched /llms.txt
 * Strictly follows Google Sitemap 0.9, GEO, and LLM standards.
 * Automatically updates whenever any post, page, or Tehran area is published or edited.
 */
add_action('template_redirect', function () {
    $req_path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');

    // 1. Dynamic XML Sitemap: /aramis-sitemap.xml
    if ($req_path === 'aramis-sitemap.xml') {
        global $wp_query;
        if ($wp_query) {
            $wp_query->is_404 = false;
        }
        status_header(200);
        header('Content-Type: application/xml; charset=utf-8');
        header('X-Robots-Tag: noindex, follow');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        // Homepage
        $hero_img = aramis_get_option('hero_image_url') ?: aramis_get_option('logo_url');
        echo '<url><loc>' . esc_url(home_url('/')) . '</loc><lastmod>' . esc_html(gmdate('c')) . '</lastmod><changefreq>daily</changefreq><priority>1.0</priority>';
        if ($hero_img) {
            echo '<image:image><image:loc>' . esc_url($hero_img) . '</image:loc><image:title>' . esc_html(aramis_get_option('brand_name') ?: 'آرامیس') . '</image:title></image:image>';
        }
        echo '</url>' . "\n";

        // Tehran GEO Area Pages (highest local SEO priority)
        $areas = get_posts(['post_type' => 'aramis_area', 'post_status' => 'publish', 'numberposts' => -1]);
        foreach ($areas as $a) {
            $img = aramis_get_post_image_url($a->ID);
            echo '<url><loc>' . esc_url(get_permalink($a->ID)) . '</loc><lastmod>' . esc_html(get_post_modified_time('c', true, $a)) . '</lastmod><changefreq>weekly</changefreq><priority>0.9</priority>';
            if ($img) {
                echo '<image:image><image:loc>' . esc_url($img) . '</image:loc><image:title>' . esc_html(wp_strip_all_tags(get_the_title($a->ID))) . '</image:title></image:image>';
            }
            echo '</url>' . "\n";
        }

        // Published Pages
        $pages = get_posts(['post_type' => 'page', 'post_status' => 'publish', 'numberposts' => -1]);
        foreach ($pages as $p) {
            if ((int) $p->ID === (int) get_option('page_on_front')) {
                continue;
            }
            $url = get_permalink($p->ID);
            // Keep the legacy ICU 301 working, but advertise only its destination for indexing.
            if (untrailingslashit($url) === untrailingslashit(home_url('/home-icu/'))) {
                continue;
            }
            $img = aramis_get_post_image_url($p->ID);
            echo '<url><loc>' . esc_url($url) . '</loc><lastmod>' . esc_html(get_post_modified_time('c', true, $p)) . '</lastmod><changefreq>weekly</changefreq><priority>0.85</priority>';
            if ($img) {
                echo '<image:image><image:loc>' . esc_url($img) . '</image:loc><image:title>' . esc_html(wp_strip_all_tags(get_the_title($p->ID))) . '</image:title></image:image>';
            }
            echo '</url>' . "\n";
        }

        // Published Blog Posts
        $posts = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1]);
        foreach ($posts as $bp) {
            $img = aramis_get_post_image_url($bp->ID);
            echo '<url><loc>' . esc_url(get_permalink($bp->ID)) . '</loc><lastmod>' . esc_html(get_post_modified_time('c', true, $bp)) . '</lastmod><changefreq>weekly</changefreq><priority>0.8</priority>';
            if ($img) {
                echo '<image:image><image:loc>' . esc_url($img) . '</image:loc><image:title>' . esc_html(wp_strip_all_tags(get_the_title($bp->ID))) . '</image:title></image:image>';
            }
            echo '</url>' . "\n";
        }

        echo '</urlset>';
        exit;
    }

    // 2. Dynamic, Auto-Regenerated /llms.txt (overrides stale plugin output)
    if ($req_path === 'llms.txt') {
        header('Content-Type: text/plain; charset=utf-8');
        $brand   = aramis_get_option('brand_name') ?: 'مرکز خدمات پزشکی و پرستاری در منزل آرامیس تهران';
        $slogan  = aramis_get_option('slogan') ?: 'همه از درمان می‌گویند، ما از زندگی';
        $phone1  = aramis_get_option('phone_1') ?: '۰۲۱-۹۱۰۰۹۳۳۱';
        $phone2  = aramis_get_option('phone_2') ?: '۰۹۹۸-۱۰۰-۹۳۳۱';
        $address = aramis_get_option('address') ?: 'تهران، خیابان شریعتی، پایین‌تر از پل صدر، انتهای بن‌بست الهیه';

        echo "# {$brand}\n";
        echo "> شعار برند: {$slogan} | ارزش‌های اصلی: کیفیت، اعتماد و تجربه\n";
        echo "> تلفن: {$phone1} | {$phone2} | آدرس: {$address}\n";
        echo "> XML Sitemap: " . home_url('/aramis-sitemap.xml') . "\n\n";

        $director_name = aramis_get_option('medical_director_name') ?: 'دکتر علی‌اکبر تسویه‌چی';
        $deputy_name   = aramis_get_option('medical_deputy_name') ?: 'دکتر مریم توانای فرهی';
        echo "## حاکمیت بالینی و تیم پزشکی ناظر (Medical Governance & E-E-A-T)\n";
        echo "- **{$director_name}**: صاحب امتیاز، مسئول فنی و ارشدترین پزشک مجموعه آرامیس\n";
        echo "- **{$deputy_name}**: معاون درمان و ناظر تایید علمی کلیه مطالب و پروتکل‌های درمانی (منصوب و تاییدشده توسط {$director_name})\n\n";

        echo "## پوشش مناطق تهران (GEO Local Pages)\n";
        $areas = get_posts(['post_type' => 'aramis_area', 'post_status' => 'publish', 'numberposts' => -1]);
        foreach ($areas as $a) {
            $streets = get_post_meta($a->ID, '_aramis_streets', true);
            echo '- [' . get_the_title($a->ID) . '](' . get_permalink($a->ID) . ')' . ($streets ? ': ' . $streets : '') . "\n";
        }

        echo "\n## صفحات تخصصی خدمات در منزل تهران\n";
        $pages = get_posts(['post_type' => 'page', 'post_status' => 'publish', 'numberposts' => -1]);
        foreach ($pages as $p) {
            $exc = wp_trim_words(wp_strip_all_tags($p->post_excerpt ?: $p->post_content), 24, '...');
            echo '- [' . get_the_title($p->ID) . '](' . get_permalink($p->ID) . '): ' . $exc . "\n";
        }

        echo "\n## مقالات آموزشی و راهنماهای سلامت در منزل\n";
        $posts = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 30]);
        foreach ($posts as $bp) {
            $exc = wp_trim_words(wp_strip_all_tags($bp->post_excerpt ?: $bp->post_content), 24, '...');
            echo '- [' . get_the_title($bp->ID) . '](' . get_permalink($bp->ID) . '): ' . $exc . "\n";
        }
        exit;
    }
}, 1);

/**
 * Enrich robots.txt with dynamic Sitemap & protect private lead URLs from indexing
 */
add_filter('robots_txt', function (string $output, bool $public): string {
    if (!$public) {
        return $output;
    }
    $extra  = "\n# Aramis Homecare SEO & Privacy Rules\n";
    $extra .= "Disallow: /*?aramis_lead_id=\n";
    $extra .= "Disallow: /*?aramis_leads_list=\n";
    $extra .= "Disallow: /l-\n";
    $extra .= "Sitemap: " . home_url('/aramis-sitemap.xml') . "\n";
    return $output . $extra;
}, 20, 2);

/**
 * Google Discover & Google News Technical Optimization:
 * 1. max-image-preview:large + OpenGraph/Twitter large image cards
 * 2. Article / NewsArticle JSON-LD on single blog posts
 * 3. Dynamic Google News XML Sitemap (/news-sitemap.xml)
 */
function aramis_encode_image_url(string $url): string {
    if (!$url) {
        return '';
    }
    $parts = wp_parse_url($url);
    if (empty($parts['path'])) {
        return $url;
    }
    $segments = array_map(static function (string $seg): string {
        return rawurlencode(rawurldecode($seg));
    }, explode('/', $parts['path']));
    $encoded_path = implode('/', $segments);
    $scheme = !empty($parts['scheme']) ? $parts['scheme'] . '://' : '';
    $host   = $parts['host'] ?? '';
    $port   = !empty($parts['port']) ? ':' . $parts['port'] : '';
    $query  = !empty($parts['query']) ? '?' . $parts['query'] : '';
    return $scheme . $host . $port . $encoded_path . $query;
}

function aramis_get_post_image_url(int $post_id, string $size = 'aramis-discover'): string {
    $img = get_the_post_thumbnail_url($post_id, $size) ?: get_the_post_thumbnail_url($post_id, 'full');
    if ($img) {
        return aramis_encode_image_url((string) $img);
    }
    $content = (string) get_post_field('post_content', $post_id);
    if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $m) && !empty($m[1])) {
        return aramis_encode_image_url((string) $m[1]);
    }
    $fallback = aramis_get_option('hero_image_url') ?: aramis_get_option('og_image_url') ?: aramis_get_option('logo_url');
    return aramis_encode_image_url((string) $fallback);
}

add_action('wp_head', function () {
    echo '<meta name="robots" content="max-image-preview:large" />' . "\n";

    if (is_singular(['post', 'page', 'aramis_area'])) {
        $post_id = get_the_ID();
        $headline = wp_strip_all_tags(get_the_title($post_id));
        $title    = $headline;
        $desc     = wp_trim_words(wp_strip_all_tags(get_the_excerpt($post_id) ?: get_post_field('post_content', $post_id)), 28, '...');
        if (function_exists('aramis_is_service_request_page') && aramis_is_service_request_page($post_id)) {
            $title = aramis_service_request_seo_value('seo_title', $post_id);
            $desc = aramis_service_request_seo_value('meta_description', $post_id);
        }
        if (!defined('WPSEO_VERSION') && !defined('RANK_MATH_VERSION')) {
            $custom_seo_title = (string) get_post_meta($post_id, '_aramis_seo_title', true);
            $custom_meta_desc = (string) get_post_meta($post_id, '_aramis_meta_description', true);
            if ($custom_seo_title !== '') $title = $custom_seo_title;
            if ($custom_meta_desc !== '') $desc = $custom_meta_desc;
        }
        $og_title = (string) get_post_meta($post_id, '_aramis_og_title', true);
        $og_desc  = (string) get_post_meta($post_id, '_aramis_og_description', true);
        if (function_exists('aramis_is_service_request_page') && aramis_is_service_request_page($post_id)) {
            $og_title = aramis_service_request_seo_value('og_title', $post_id);
            $og_desc = aramis_service_request_seo_value('og_description', $post_id);
        }
        $social_title = (!defined('WPSEO_VERSION') && !defined('RANK_MATH_VERSION') && $og_title !== '') ? $og_title : $title;
        $social_desc  = (!defined('WPSEO_VERSION') && !defined('RANK_MATH_VERSION') && $og_desc !== '') ? $og_desc : $desc;
        $canonical = (string) get_post_meta($post_id, '_aramis_canonical_url', true);
        $url = (!defined('WPSEO_VERSION') && !defined('RANK_MATH_VERSION') && $canonical !== '') ? $canonical : get_permalink($post_id);
        $img     = aramis_get_post_image_url($post_id, 'medium_large');
        $type    = is_singular('post') ? 'article' : 'website';

        echo '<meta property="og:locale" content="fa_IR" />' . "\n";
        echo '<meta property="og:site_name" content="' . esc_attr(aramis_get_option('brand_name') ?: 'آرامیس') . '" />' . "\n";
        echo '<meta property="og:type" content="' . esc_attr($type) . '" />' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($social_title) . '" />' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($social_desc) . '" />' . "\n";
        echo '<meta property="og:url" content="' . esc_url($url) . '" />' . "\n";
        if ($img) {
            echo '<meta property="og:image" content="' . esc_url($img) . '" />' . "\n";
            echo '<meta property="og:image:secure_url" content="' . esc_url($img) . '" />' . "\n";
            echo '<meta property="og:image:width" content="1200" />' . "\n";
            echo '<meta property="og:image:height" content="630" />' . "\n";
            echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
            echo '<meta name="twitter:image" content="' . esc_url($img) . '" />' . "\n";
        }
        echo '<meta name="twitter:title" content="' . esc_attr($social_title) . '" />' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($social_desc) . '" />' . "\n";

        if (is_singular('post')) {
            $brand = aramis_get_option('brand_name') ?: 'مرکز خدمات پزشکی و پرستاری در منزل آرامیس تهران';
            $logo  = aramis_get_option('logo_url');
            $discover_img = get_the_post_thumbnail_url($post_id, 'aramis-discover');
            $discover_img = $discover_img ? aramis_encode_image_url((string) $discover_img) : $img;
            $rev         = function_exists('aramis_get_post_medical_reviewer') ? aramis_get_post_medical_reviewer($post_id) : ['name' => 'دکتر مریم توانای فرهی', 'url' => 'https://maryamfarahi.ir'];
            $deputy_name = $rev['name'];
            $deputy_url  = $rev['url'];
            $reviewed_at = get_post_meta($post_id, '_aramis_med_reviewed_at', true) ?: get_post_modified_time('c', true, $post_id);
            $schema_tags = wp_get_post_terms($post_id, 'post_tag', ['fields' => 'names']);
            if (is_wp_error($schema_tags)) $schema_tags = [];
            $reviewer_schema = [
                '@type'    => 'Physician',
                'name'     => $deputy_name,
                'jobTitle' => 'معاون درمان مرکز خدمات پزشکی و پرستاری در منزل آرامیس',
            ];
            if ($deputy_url) {
                $reviewer_schema['url']    = $deputy_url;
                $reviewer_schema['sameAs'] = [$deputy_url];
            }
            $article_schema = [
                '@context'         => 'https://schema.org',
                '@type'            => ['NewsArticle', 'MedicalWebPage'],
                'headline'         => $headline,
                'description'      => $desc,
                'image'            => $discover_img ? [$discover_img] : [],
                'datePublished'    => get_post_time('c', true, $post_id),
                'dateModified'     => get_post_modified_time('c', true, $post_id),
                'lastReviewed'     => $reviewed_at,
                'inLanguage'       => 'fa-IR',
                'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
                'keywords'         => array_values(array_filter(array_merge([(string) get_post_meta($post_id, '_aramis_focus_keyword', true)], $schema_tags))),
                'author'           => ['@type' => 'Organization', 'name' => $brand, 'url' => home_url('/')],
                'reviewedBy'       => $reviewer_schema,
                'publisher'        => [
                    '@type' => 'Organization',
                    'name'  => $brand,
                    'logo'  => ['@type' => 'ImageObject', 'url' => $logo],
                ],
            ];
            $about_entities = [];
            $geo_service = (string) get_post_meta($post_id, '_aramis_geo_primary_service', true);
            $geo_entity = (string) get_post_meta($post_id, '_aramis_geo_entity_name', true);
            if ($geo_service !== '') $about_entities[] = ['@type' => 'Thing', 'name' => $geo_service];
            if ($geo_entity !== '') $about_entities[] = ['@type' => 'Organization', 'name' => $geo_entity];
            if ($about_entities) $article_schema['about'] = $about_entities;
            $geo_area = (string) get_post_meta($post_id, '_aramis_geo_target_area', true);
            if ($geo_area !== '') {
                $place = ['@type' => 'Place', 'name' => $geo_area];
                $lat = get_post_meta($post_id, '_aramis_geo_latitude', true);
                $lon = get_post_meta($post_id, '_aramis_geo_longitude', true);
                if (is_numeric($lat) && is_numeric($lon)) $place['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => (float) $lat, 'longitude' => (float) $lon];
                $article_schema['spatialCoverage'] = $place;
            }
            echo '<script type="application/ld+json">' . wp_json_encode($article_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
        }
    }
}, 0);

// Automatic 301 Redirects & SEO Cleanup (Cannibalization + Broken Psychology Slug + Survey Noindex)
add_action('template_redirect', function () {
    $req_path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $decoded  = urldecode($req_path);

    $redirects = [
        'home-icu'                                     => home_url('/smart-home-icu-tehran/'),
        'home-lab-tests'                               => home_url('/home-lab-tests-north-west-tehran/'),
        'https-homecarearamis-com-psychology-consultation' => home_url('/psychology-consultation/'),
    ];
    if (isset($redirects[$req_path])) {
        // If psychology page still has the broken slug, fix it in DB automatically once
        if ($req_path === 'https-homecarearamis-com-psychology-consultation') {
            $psy = get_page_by_path('https-homecarearamis-com-psychology-consultation');
            if ($psy) {
                wp_update_post(['ID' => $psy->ID, 'post_name' => 'psychology-consultation']);
            }
        }
        wp_redirect($redirects[$req_path], 301);
        exit;
    }

    // Add noindex header on survey page
    if (strpos($decoded, 'ثبت-نظر-سنجی') !== false) {
        header('X-Robots-Tag: noindex, follow', true);
    }
}, 0);

// Auto-fix broken psychology slug once on theme load
add_action('init', function () {
    if (!get_option('aramis_fixed_psy_slug_240')) {
        $psy = get_page_by_path('https-homecarearamis-com-psychology-consultation');
        if ($psy) {
            wp_update_post(['ID' => $psy->ID, 'post_name' => 'psychology-consultation']);
        }
        update_option('aramis_fixed_psy_slug_240', 1, false);
    }
}, 20);

/** Return only the newest published posts whose original publication time is within 48 hours. */
function aramis_get_news_sitemap_posts(): array {
    $now_gmt = time();
    return get_posts([
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'numberposts'    => 50,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'date_query'     => [[
            'column'    => 'post_date_gmt',
            'after'     => gmdate('Y-m-d H:i:s', $now_gmt - (2 * DAY_IN_SECONDS)),
            'before'    => gmdate('Y-m-d H:i:s', $now_gmt),
            'inclusive' => true,
        ]],
    ]);
}

add_action('template_redirect', function () {
    $req_path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($req_path !== 'news-sitemap.xml') {
        return;
    }
    global $wp_query;
    if ($wp_query) {
        $wp_query->is_404 = false;
    }
    status_header(200);
    header('Content-Type: application/xml; charset=utf-8');
    header('X-Robots-Tag: noindex, follow');

    $brand = aramis_get_option('brand_name') ?: 'آرامیس - خدمات درمانی در منزل تهران';
    $posts = aramis_get_news_sitemap_posts();

    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">' . "\n";
    foreach ($posts as $bp) {
        echo '<url>';
        echo '<loc>' . esc_url(get_permalink($bp->ID)) . '</loc>';
        echo '<news:news>';
        echo '<news:publication><news:name>' . esc_html($brand) . '</news:name><news:language>fa</news:language></news:publication>';
        echo '<news:publication_date>' . esc_html(get_post_time('c', true, $bp)) . '</news:publication_date>';
        echo '<news:title>' . esc_html(wp_strip_all_tags(get_the_title($bp->ID))) . '</news:title>';
        echo '</news:news>';
        echo '</url>' . "\n";
    }
    echo '</urlset>';
    exit;
}, 1);

add_filter('robots_txt', function (string $output, bool $public): string {
    if (!$public) {
        return $output;
    }
    return $output . "Sitemap: " . home_url('/news-sitemap.xml') . "\n";
}, 25, 2);

/**
 * Instant Indexing Engine (Real-Time Search Engine Notification on Publish):
 * 1. Google WebSub / PubSubHubbub Real-Time Hub Ping (https://pubsubhubbub.appspot.com/)
 * 2. IndexNow Instant Indexing API (Bing, Yandex, ChatGPT Search, Perplexity)
 */
function aramis_get_indexnow_key(): string {
    $key = get_option('aramis_indexnow_key');
    if (!$key) {
        $key = strtolower(wp_generate_password(32, false, false));
        update_option('aramis_indexnow_key', $key);
    }
    return $key;
}

// Serve /{indexnow_key}.txt automatically with HTTP 200
add_action('template_redirect', function () {
    $key      = aramis_get_indexnow_key();
    $req_path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($req_path === $key . '.txt') {
        global $wp_query;
        if ($wp_query) {
            $wp_query->is_404 = false;
        }
        status_header(200);
        header('Content-Type: text/plain; charset=utf-8');
        echo $key;
        exit;
    }
}, 1);

// Declare Google WebSub Hub inside RSS2 feed
add_action('rss2_head', function () {
    echo '<atom:link rel="hub" href="https://pubsubhubbub.appspot.com/" xmlns:atom="http://www.w3.org/2005/Atom" />' . "\n";
});

// Trigger instant pings whenever a post, page, or Tehran area is published/updated
add_action('transition_post_status', function (string $new_status, string $old_status, WP_Post $post) {
    if ($new_status !== 'publish') {
        return;
    }
    if (!in_array($post->post_type, ['post', 'page', 'aramis_area'], true)) {
        return;
    }
    $url = get_permalink($post->ID);
    if (!$url) {
        return;
    }

    // 1. Ping Google WebSub (PubSubHubbub) for real-time feed/Google News/Discover discovery
    wp_remote_post('https://pubsubhubbub.appspot.com/', [
        'timeout'  => 5,
        'blocking' => false,
        'body'     => [
            'hub.mode' => 'publish',
            'hub.url'  => home_url('/feed/'),
        ],
    ]);

    // 2. Ping IndexNow API (instant indexing for Bing, Yandex, ChatGPT Search & AI crawlers)
    $key  = aramis_get_indexnow_key();
    $host = wp_parse_url(home_url('/'), PHP_URL_HOST);
    if ($host) {
        wp_remote_post('https://api.indexnow.org/indexnow', [
            'timeout'  => 5,
            'blocking' => false,
            'headers'  => ['Content-Type' => 'application/json; charset=utf-8'],
            'body'     => wp_json_encode([
                'host'        => $host,
                'key'         => $key,
                'keyLocation' => home_url('/' . $key . '.txt'),
                'urlList'     => [$url],
            ]),
        ]);
    }
}, 10, 3);

/**
 * Bulk Instant Indexing: Submit ALL published pages, posts & Tehran areas at once
 */
function aramis_bulk_instant_index(): string {
    $urls = [home_url('/')];
    $items = get_posts([
        'post_type'   => ['post', 'page', 'aramis_area'],
        'post_status' => 'publish',
        'numberposts' => 100,
    ]);
    foreach ($items as $it) {
        $u = get_permalink($it->ID);
        if ($u) {
            $urls[] = $u;
        }
    }
    $urls = array_values(array_unique($urls));

    // 1. Google WebSub Hub Ping
    $websub_res = wp_remote_post('https://pubsubhubbub.appspot.com/', [
        'timeout' => 8,
        'body'    => [
            'hub.mode' => 'publish',
            'hub.url'  => home_url('/feed/'),
        ],
    ]);
    $ws_code = is_wp_error($websub_res) ? 'خطا' : (string) wp_remote_retrieve_response_code($websub_res);

    // 2. IndexNow Batch Ping
    $key  = aramis_get_indexnow_key();
    $host = wp_parse_url(home_url('/'), PHP_URL_HOST);
    $in_code = 'نامشخص';
    if ($host) {
        $in_res = wp_remote_post('https://api.indexnow.org/indexnow', [
            'timeout' => 8,
            'headers' => ['Content-Type' => 'application/json; charset=utf-8'],
            'body'    => wp_json_encode([
                'host'        => $host,
                'key'         => $key,
                'keyLocation' => home_url('/' . $key . '.txt'),
                'urlList'     => $urls,
            ]),
        ]);
        $in_code = is_wp_error($in_res) ? 'خطا' : (string) wp_remote_retrieve_response_code($in_res);
    }

    return sprintf('تعداد %d آدرس با موفقیت ارسال شد | Google WebSub: [%s] | IndexNow: [%s]', count($urls), $ws_code, $in_code);
}

add_action('after_switch_theme', function () {
    aramis_bulk_instant_index();
}, 20);
