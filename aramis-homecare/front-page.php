<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();

$slogan      = aramis_get_option('slogan');
$hero_img    = aramis_get_option('hero_image_url');
$phone1      = aramis_get_option('phone_1');
$phone1_t    = aramis_get_option('phone_1_tel');
$phone2      = aramis_get_option('phone_2');
$phone2_t    = aramis_get_option('phone_2_tel');
$sla_text    = aramis_get_option('sla_text') ?: 'حدود ۱ ساعت';
$catalog_url = aramis_get_option('b2b_catalog_url');
?>

<main id="top">
  <!-- Hero -->
  <section class="hero">
    <div class="container hero-grid">
      <div>
        <span class="eyebrow"><?php echo esc_html($slogan); ?></span>
        <h1>ارائه‌دهنده <span>خدمات پزشکی و پرستاری در منزل</span> در شهر تهران</h1>
        <p class="hero-text">
          آرامیس به‌عنوان مرکز تخصصی <strong>خدمات پزشکی و پرستاری در منزل تهران</strong>، با بهره‌گیری از پزشکان، پرستاران و کادر درمان مجرب، خدمات درمانی ایمن، استاندارد و باکیفیت را در منزل شما ارائه می‌دهد.
        </p>
        <p class="hero-text">
          هدف ما ارائه خدمات باکیفیت، کاهش نیاز به مراجعه حضوری، تسریع روند درمان و ایجاد آرامش خاطر برای بیماران و خانواده‌ها در سراسر تهران است.
        </p>
        <div class="hero-actions">
          <a href="#admission" class="btn btn-primary">ثبت درخواست خدمات در منزل</a>
          <a href="tel:<?php echo esc_attr($phone1_t); ?>" class="btn btn-outline">تماس با <?php echo esc_html($phone1); ?></a>
        </div>
      </div>

      <div class="hero-media">
        <?php if ($hero_img) : ?>
          <img src="<?php echo esc_url($hero_img); ?>" alt="خدمات درمانی و پرستاری در منزل آرامیس تهران" />
        <?php endif; ?>
        <div class="hero-badge-float">
          <strong>کیفیت، اعتماد و تجربه</strong>
          بررسی شرایط بیمار و هماهنگی دقیق طی <?php echo esc_html($sla_text); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 10 Specialized Services -->
  <?php if (aramis_get_option('show_services')) : ?>
  <section class="section" id="services">
    <div class="container">
      <span class="eyebrow">خدمات آرامیس</span>
      <h2 class="section-title">خدمات تخصصی پزشکی و مراقبت در منزل</h2>
      <p class="section-sub">آرامیس مجموعه‌ای از خدمات پزشکی، پرستاری، مراقبتی و تشخیصی را متناسب با شرایط بیماران و نیاز خانواده‌ها ارائه می‌دهد.</p>
      <div class="services-grid">
        <?php
        $services = [
            '01' => 'کنترل و مدیریت دردهای حاد و مزمن',
            '02' => 'طب تسکینی و مراقبت از بیماران پایان حیات (End of Life Care)',
            '03' => 'راه‌اندازی و مدیریت ICU هوشمند در منزل',
            '04' => 'مراقبت تخصصی از بیماران مبتلا به بیماری‌های مغز و اعصاب و بیماری‌های ناتوان‌کننده',
            '05' => 'مراقبت و درمان بیماران دارای مشکلات تنفسی حاد و مزمن',
            '06' => 'مشاوره تخصصی اختلالات خواب توسط پزشک فلوشیپ خواب',
            '07' => 'مشاوره تغذیه، رژیم‌درمانی و مدیریت تغذیه بیماران بدحال و افراد مبتلا به چاقی',
            '08' => 'غربالگری‌های بالینی، غربالگری سرطان و مشاوره ژنتیک',
            '09' => 'برنامه‌ریزی و مدیریت درمان چاقی از رژیم درمانی تا جراحی و خدمات زیبایی',
            '10' => 'انجام سونوگرافی و اکوکاردیوگرافی در منزل',
        ];
        foreach ($services as $num => $title) : ?>
          <article class="service-card">
            <div class="service-num"><?php echo esc_html($num); ?></div>
            <div>
              <h3><?php echo esc_html($title); ?></h3>
              <button type="button" class="service-req" onclick="aramisSelectService('<?php echo esc_js($title); ?>')">درخواست این خدمت ←</button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Packages -->
  <?php if (aramis_get_option('show_packages')) : ?>
  <section class="section alt" id="packages">
    <div class="container">
      <span class="eyebrow">بسته‌های خدمات آرامیس</span>
      <h2 class="section-title">بسته‌های آماده مراقبتی و درمانی در منزل</h2>
      <p class="section-sub">بسته مورد نظر خود را انتخاب کنید تا بلافاصله در فرم پذیرش ثبت شود.</p>
      <div class="packages-grid">
        <div class="pkg-card">
          <span class="pkg-tag">پرتقاضا</span>
          <h3>بسته ویزیت و چکاپ در منزل</h3>
          <p>مناسب سالمندان و بررسی کامل سلامت بدون مراجعه به مطب</p>
          <ul><li>ویزیت پزشک عمومی یا متخصص</li><li>نمونه‌گیری آزمایش خون در منزل</li><li>کنترل علائم حیاتی و نوار قلب</li></ul>
          <button type="button" class="btn btn-outline btn-block" onclick="aramisSelectService('بسته ویزیت و چکاپ در منزل')">انتخاب و ثبت درخواست</button>
        </div>
        <div class="pkg-card featured">
          <span class="pkg-tag">پیشنهاد خانواده‌ها</span>
          <h3>بسته مراقبت از سالمند و بیمار</h3>
          <p>پرستاری مستمر برای سالمندان و بیماران پس از ترخیص</p>
          <ul><li>پرستار روزانه، شبانه یا ۲۴ ساعته</li><li>مدیریت دارو، قند، فشار و تغذیه</li><li>پانسمان و گزارش روزانه به خانواده</li></ul>
          <button type="button" class="btn btn-primary btn-block" onclick="aramisSelectService('بسته مراقبت از سالمند و بیمار')">انتخاب و ثبت درخواست</button>
        </div>
        <div class="pkg-card">
          <span class="pkg-tag">خدمات پرستاری</span>
          <h3>بسته تزریقات، سرم و پانسمان</h3>
          <p>انجام ایمن و استریل خدمات پرستاری با هماهنگی دقیق در منزل</p>
          <ul><li>سرم‌تراپی و تزریقات</li><li>پانسمان زخم جراحی و دیابتی</li><li>سوندگذاری و واکسیناسیون در منزل</li></ul>
          <button type="button" class="btn btn-outline btn-block" onclick="aramisSelectService('بسته تزریقات، سرم و پانسمان')">انتخاب و ثبت درخواست</button>
        </div>
        <div class="pkg-card">
          <span class="pkg-tag">مراقبت ویژه</span>
          <h3>بسته ICU هوشمند در منزل</h3>
          <p>مراقبت‌های ویژه بیمارستانی با استاندارد کامل در خانه</p>
          <ul><li>تخت، مانیتور، ونتیلاتور و اکسیژن‌ساز</li><li>پرستار تخصصی ICU و ویزیت پزشک</li><li>سونوگرافی و اکو پرتابل در منزل</li></ul>
          <button type="button" class="btn btn-outline btn-block" onclick="aramisSelectService('بسته ICU هوشمند در منزل')">انتخاب و ثبت درخواست</button>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- B2B Corporate Catalog -->
  <?php if (aramis_get_option('show_b2b')) : ?>
  <section class="section" id="b2b">
    <div class="container">
      <div class="geo-panel" style="background:linear-gradient(135deg, #f2fafa 0%, #ffffff 100%); border-color:rgba(11,110,117,0.2);">
        <div>
          <span class="eyebrow">خدمات سازمانی و شرکت‌ها (B2B)</span>
          <h2 class="section-title">کاتالوگ خدمات سلامت سازمانی آرامیس</h2>
          <p class="section-sub" style="margin-bottom:18px;">
            آرامیس علاوه بر خدمات خانگی، با شرکت‌ها، سازمان‌ها و مجموعه‌های معتبر تهران برای ارتقای سلامت کارکنان و خانواده‌های آن‌ها همکاری می‌کند.
          </p>
          <div class="geo-streets" style="margin-bottom:20px;">
            <span class="geo-street">چکاپ و آزمایش دوره‌ای در محل شرکت</span>
            <span class="geo-street">واکسیناسیون سازمانی</span>
            <span class="geo-street">ویزیت پزشک و مشاوره تغذیه پرسنل</span>
            <span class="geo-street">پشتیبانی سلامت خانواده کارکنان</span>
            <span class="geo-street">غربالگری‌های بالینی مدیران</span>
          </div>
          <div style="display:flex; flex-wrap:wrap; gap:10px;">
            <button type="button" class="btn btn-primary" onclick="aramisSelectService('خدمات سازمانی و قرارداد B2B')">درخواست مشاوره و قرارداد سازمانی</button>
            <?php if ($catalog_url) : ?>
              <a href="<?php echo esc_url($catalog_url); ?>" target="_blank" rel="noopener" class="btn btn-outline">📄 دانلود کاتالوگ سازمانی (PDF)</a>
            <?php else : ?>
              <button type="button" class="btn btn-outline" onclick="aramisSelectService('دریافت کاتالوگ خدمات سازمانی (B2B)')">📄 دریافت کاتالوگ خدمات سازمانی</button>
            <?php endif; ?>
          </div>
        </div>
        <div class="geo-box" style="background:#fff;">
          <strong style="display:block; color:var(--primary-dark); margin-bottom:10px;">مزایای همکاری سازمانی با آرامیس</strong>
          <ul style="list-style:none; font-size:0.86rem; color:var(--muted); display:flex; flex-direction:column; gap:8px;">
            <li>✓ کاهش غیبت کاری با انجام آزمایش و واکسیناسیون در محل شرکت</li>
            <li>✓ تعرفه و بسته‌های اختصاصی برای پرسنل و خانواده‌ها</li>
            <li>✓ گزارش‌دهی منظم و مدیریت پرونده سلامت سازمانی</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Tehran Areas (Dedicated SEO/GEO Pages) -->
  <?php if (aramis_get_option('show_areas')) :
    $area_posts = get_posts(['post_type' => 'aramis_area', 'posts_per_page' => 6, 'post_status' => 'publish']);
    if (!empty($area_posts)) : ?>
    <section class="section alt" id="areas">
      <div class="container">
        <span class="eyebrow">پوشش مناطق تهران</span>
        <h2 class="section-title">خدمات پزشکی و پرستاری در منزل در سراسر تهران</h2>
        <p class="section-sub">آرامیس در تمامی مناطق تهران آماده خدمت‌رسانی است. برای مشاهده صفحه اختصاصی هر منطقه کلیک کنید:</p>
        <div class="areas-cards">
          <?php foreach ($area_posts as $ap) : ?>
            <article class="area-card">
              <div>
                <h3 style="font-size:1.02rem; font-weight:800; color:var(--primary-dark); margin-bottom:8px;">
                  <a href="<?php echo esc_url(get_permalink($ap)); ?>"><?php echo esc_html($ap->post_title); ?></a>
                </h3>
                <p style="font-size:0.86rem; color:var(--muted); margin-bottom:14px;"><?php echo esc_html($ap->post_excerpt); ?></p>
              </div>
              <a href="<?php echo esc_url(get_permalink($ap)); ?>" class="service-req">مشاهده جزئیات منطقه ←</a>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; endif; ?>

  <!-- Aparat Videos (Toggleable ON/OFF) -->
  <?php if (aramis_get_option('show_videos')) :
    $videos = aramis_get_videos();
    if (!empty($videos)) :
      $first_v = $videos[0]; ?>
    <section class="section" id="videos">
      <div class="container">
        <span class="eyebrow">ویدئوهای آرامیس • پخش از آپارات</span>
        <h2 class="section-title">ویدئوهای معرفی خدمات و آموزش مراقبت در منزل</h2>
        <div class="video-grid" style="margin-top:20px;">
          <div class="aparat-frame" id="aparatPlayerBox">
            <?php if (!empty($first_v['url'])) : ?>
              <iframe src="<?php echo esc_url($first_v['url']); ?>" allowFullScreen="true" webkitallowfullscreen="true" mozallowfullscreen="true" title="<?php echo esc_attr($first_v['title']); ?>"></iframe>
            <?php else : ?>
              <div class="aparat-inner">
                <h3 style="font-size:1.1rem; margin-bottom:6px;"><?php echo esc_html($first_v['title']); ?></h3>
                <p style="font-size:0.84rem; color:#cbe4e6;">لینک Embed آپارات را از پیشخوان وردپرس ← تنظیمات آرامیس وارد کنید.</p>
              </div>
            <?php endif; ?>
          </div>
          <div class="vid-list">
            <?php foreach ($videos as $idx => $v) : ?>
              <button type="button" class="vid-item <?php echo $idx === 0 ? 'active' : ''; ?>" onclick="aramisSetVideo(this, '<?php echo esc_js($v['title']); ?>', '<?php echo esc_js($v['url']); ?>')">
                <strong><?php echo esc_html(($idx + 1) . '. ' . $v['title']); ?></strong>
                <span>پخش از آپارات</span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
  <?php endif; endif; ?>

  <!-- Admission Form -->
  <?php get_template_part('template-parts/admission-form'); ?>

  <!-- Testimonials -->
  <?php if (aramis_get_option('show_testimonials')) : ?>
  <section class="section alt">
    <div class="container">
      <span class="eyebrow">انتخاب آرامیس</span>
      <h2 class="section-title">چرا آرامیس را برای خدمات پزشکی و پرستاری در منزل انتخاب کنیم؟</h2>
      <p class="section-sub" style="max-width:960px;">
        آرامیس با تمرکز بر کیفیت، اعتماد و تجربه، تلاش می‌کند مراقبتی ایمن، استاندارد و متناسب با شرایط هر بیمار را در محیط آرام منزل فراهم کند.
      </p>
      <div class="t-grid">
        <div class="t-card"><p>«پشتیبانی و پیگیری تیم آرامیس باعث شد با خیال راحت از خدماتشون استفاده کنیم.»</p><strong style="display:block; margin-top:12px; color:var(--primary-dark);">مهرناز عبادی</strong></div>
        <div class="t-card"><p>«کیفیت خدمات و برخورد پرستار عالی بود. بدون معطلی خدمات مورد نیاز بیمار ما در منزل انجام شد.»</p><strong style="display:block; margin-top:12px; color:var(--primary-dark);">مجتبی شمس</strong></div>
        <div class="t-card"><p>«خیلی خوبه که بدون مراجعه به مرکز درمانی، همه خدمات در منزل انجام میشه. کاملاً راضی بودیم.»</p><strong style="display:block; margin-top:12px; color:var(--primary-dark);">فاطمه مرادی</strong></div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- FAQ -->
  <?php if (aramis_get_option('show_faq')) : ?>
  <section class="section" id="faq">
    <div class="container">
      <div class="text-center">
        <span class="eyebrow">سوالات متداول</span>
        <h2 class="section-title">سوالات متداول خدمات پزشکی و پرستاری در منزل</h2>
      </div>
      <div class="faq-list" style="margin-top:22px;">
        <div class="faq-item open"><button class="faq-q" onclick="this.parentElement.classList.toggle('open')"><span>خدمات پزشکی و پرستاری در منزل آرامیس شامل چه خدماتی است؟</span><span>+</span></button><div class="faq-a">شامل ویزیت پزشک در منزل، اعزام پرستار، مراقبت از سالمند و بیمار، تزریقات، سرم‌تراپی، پانسمان، نمونه‌گیری آزمایش، سونوگرافی و ICU هوشمند در منزل.</div></div>
        <div class="faq-item"><button class="faq-q" onclick="this.parentElement.classList.toggle('open')"><span>چگونه می‌توان از خدمات پزشک در منزل تهران استفاده کرد؟</span><span>+</span></button><div class="faq-a">فرم پذیرش آنلاین را تکمیل کنید یا با مرکز تماس بگیرید تا کارشناسان ما ظرف <?php echo esc_html($sla_text); ?> شرایط بیمار را بررسی و هماهنگ کنند.</div></div>
        <div class="faq-item"><button class="faq-q" onclick="this.parentElement.classList.toggle('open')"><span>آیا آرامیس خدمات ICU در منزل ارائه می‌دهد؟</span><span>+</span></button><div class="faq-a">بله، خدمات مراقبت تخصصی بیماران بدحال و ICU هوشمند در منزل با کادر درمان مجرب و تجهیزات کامل ارائه می‌شود.</div></div>
        <div class="faq-item"><button class="faq-q" onclick="this.parentElement.classList.toggle('open')"><span>آیا امکان انجام آزمایش، سونوگرافی و اکو در منزل وجود دارد؟</span><span>+</span></button><div class="faq-a">بله، نمونه‌گیری آزمایش، سونوگرافی و اکوکاردیوگرافی در منزل توسط تیم تشخیصی آرامیس انجام می‌شود.</div></div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Contact CTA -->
  <section class="section" id="contact" style="padding-top:10px;">
    <div class="container">
      <div class="cta-box">
        <h2 style="font-size:1.6rem; margin-bottom:8px;">برای دریافت خدمات پزشکی و پرستاری در منزل با آرامیس تماس بگیرید</h2>
        <p style="color:#d6f2f2; margin-bottom:20px;">شرایط بیمار بررسی و خدمت متناسب با نیاز شما هماهنگ می‌شود.</p>
        <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
          <a href="tel:<?php echo esc_attr($phone1_t); ?>" class="btn" style="background:#fff; color:var(--primary-dark);">☎ <?php echo esc_html($phone1); ?></a>
          <a href="tel:<?php echo esc_attr($phone2_t); ?>" class="btn" style="background:#fff; color:var(--primary-dark);">📱 <?php echo esc_html($phone2); ?></a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
