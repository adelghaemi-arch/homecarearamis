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
        <p class="hero-text"><?php echo esc_html(aramis_get_option('hero_intro')); ?></p>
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
        $services = aramis_parse_lines('services_list');
        foreach ($services as $idx => $title) :
          $num = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT); ?>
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
          <h3>بسته ICU در منزل</h3>
          <p>مراقبت‌های ویژه بیمارستانی با استاندارد کامل در خانه</p>
          <ul><li>تخت، مانیتور، ونتیلاتور و اکسیژن‌ساز</li><li>پرستار تخصصی ICU و ویزیت پزشک</li><li>سونوگرافی و اکو پرتابل در منزل</li></ul>
          <button type="button" class="btn btn-outline btn-block" onclick="aramisSelectService('بسته ICU در منزل')">انتخاب و ثبت درخواست</button>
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
        <?php foreach (aramis_parse_pairs('testimonials_list') as $t) : ?>
          <div class="t-card">
            <p>«<?php echo esc_html($t['b']); ?>»</p>
            <strong style="display:block; margin-top:12px; color:var(--primary-dark);"><?php echo esc_html($t['a']); ?></strong>
          </div>
        <?php endforeach; ?>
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
        <?php foreach (aramis_parse_pairs('faq_list') as $i => $f) : ?>
          <div class="faq-item <?php echo $i === 0 ? 'open' : ''; ?>">
            <button class="faq-q" onclick="this.parentElement.classList.toggle('open')">
              <span><?php echo esc_html($f['a']); ?></span><span>+</span>
            </button>
            <div class="faq-a"><?php echo esc_html($f['b']); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Latest SEO & Health Articles -->
  <?php
  $latest_posts = get_posts([
      'post_type'      => 'post',
      'post_status'    => 'publish',
      'posts_per_page' => 3,
      'orderby'        => 'date',
      'order'          => 'DESC',
  ]);
  if (!empty($latest_posts)) : ?>
  <section class="section" id="blog" style="background:var(--bg-soft);">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">مجله سلامت آرامیس</span>
        <h2>آخرین مقالات و راهنماهای پزشکی در منزل</h2>
        <p>مطالب آموزشی و کاربردی درباره مراقبت از بیمار، سالمند و خدمات درمانی استاندارد در منزل تهران</p>
      </div>
      <div class="services-grid">
        <?php foreach ($latest_posts as $bp) :
            $bcats = get_the_category($bp->ID);
            $bcat  = !empty($bcats) ? $bcats[0]->name : 'آموزش سلامت';
            $bexc  = wp_trim_words(wp_strip_all_tags($bp->post_excerpt ?: $bp->post_content), 22, '...');
            $bimg  = function_exists('aramis_get_post_image_url') ? aramis_get_post_image_url($bp->ID) : get_the_post_thumbnail_url($bp->ID, 'medium_large');
        ?>
          <article class="service-card" style="display:flex;flex-direction:column;justify-content:space-between;overflow:hidden;">
            <div>
              <?php if ($bimg) : ?>
                <a href="<?php echo esc_url(get_permalink($bp->ID)); ?>" style="display:block;margin:-22px -22px 14px -22px;overflow:hidden;">
                  <img src="<?php echo esc_url($bimg); ?>" alt="<?php echo esc_attr(get_the_title($bp->ID)); ?>" loading="lazy" style="width:100%;height:175px;object-fit:cover;display:block;" />
                </a>
              <?php endif; ?>
              <span class="service-num" style="width:auto;padding:4px 10px;font-size:0.74rem;"><?php echo esc_html($bcat); ?></span>
              <h3 style="margin-top:8px;"><a href="<?php echo esc_url(get_permalink($bp->ID)); ?>" style="color:var(--primary-dark);"><?php echo esc_html(get_the_title($bp->ID)); ?></a></h3>
              <p style="font-size:0.84rem;color:var(--muted);margin-top:6px;"><?php echo esc_html($bexc); ?></p>
            </div>
            <a href="<?php echo esc_url(get_permalink($bp->ID)); ?>" class="service-link" style="margin-top:12px;">مطالعه کامل مقاله ←</a>
          </article>
        <?php endforeach; ?>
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
