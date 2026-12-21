<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<?php while (have_posts()) : the_post(); ?>
  <?php
  $page_id = (int) get_the_ID();
  $page_slug = rawurldecode((string) get_post_field('post_name', $page_id));
  if ($page_slug === 'ثبت-درخواست-خدمات') :
  ?>
    <main id="aramis-service-request-page">
      <section class="section alt">
        <div class="container" style="max-width:880px;">
          <span class="eyebrow">پذیرش آنلاین آرامیس</span>
          <h1 class="section-title" style="margin-bottom:16px;">ثبت درخواست خدمات پزشکی و پرستاری در منزل تهران</h1>
          <p class="section-sub" style="max-width:760px;margin-right:auto;margin-left:auto;">
            برای ثبت درخواست، نام، شماره تماس، خدمت موردنیاز و منطقه را در فرم یکپارچه آرامیس وارد کنید. توضیح شرایط بیمار و انتخاب موقعیت روی نقشه اختیاری است؛ کارشناسان برای بررسی درخواست و هماهنگی با شما تماس می‌گیرند.
          </p>
          <p class="text-center" style="margin-top:22px;">
            <a class="btn btn-primary" href="#admission">رفتن به فرم ثبت درخواست</a>
          </p>
        </div>
      </section>
      <?php get_template_part('template-parts/admission-form'); ?>
      <section class="section">
        <div class="container" style="max-width:880px;">
          <h2 class="section-title">انتخاب خدمت موردنیاز</h2>
          <p class="section-sub">در فرم، نوع خدمت را انتخاب کنید. برای آشنایی بیشتر با برخی خدمات آرامیس، راهنماهای زیر در دسترس‌اند:</p>
          <ul class="aramis-page-service-links">
            <li><a href="<?php echo esc_url(home_url('/home-visit-doctor/')); ?>">ویزیت پزشک در منزل</a></li>
            <li><a href="<?php echo esc_url(home_url('/home-care-services/')); ?>">مراقبت و پرستاری در منزل</a></li>
            <li><a href="<?php echo esc_url(home_url('/physiotherapy-at-home/')); ?>">فیزیوتراپی در منزل</a></li>
            <li><a href="<?php echo esc_url(home_url('/home-lab-tests/')); ?>">آزمایش در منزل</a></li>
          </ul>
        </div>
      </section>
    </main>
  <?php else :
    $page_override = function_exists('aramis_get_page_content_override') ? aramis_get_page_content_override($page_id) : null;
    // The verified service copy intentionally replaces the rendered body on two public pages only.
    // Saved WordPress content stays intact and still appears in editor previews and on other pages.
    $display_title = get_the_title($page_id);
    $saved_content = (string) get_the_content();
    $curated_content = is_array($page_override) ? (string) ($page_override['content'] ?? '') : '';
    $use_curated = $curated_content !== '' && aramis_use_curated_service_page_content($page_id);
    $content = $use_curated || trim($saved_content) === ''
      ? $curated_content
      : apply_filters('the_content', $saved_content);
    $has_content_h1 = is_string($content) && preg_match('/<h1\b/i', $content);
    $request_page_url = function_exists('aramis_service_request_page_url') ? aramis_service_request_page_url() : home_url('/%d8%ab%d8%a8%d8%aa-%d8%af%d8%b1%d8%ae%d9%88%d8%a7%d8%b3%d8%aa-%d8%ae%d8%af%d9%85%d8%a7%d8%aa/');
    $utility_slugs = ['terms-of-service', 'privacy-policy', 'ثبت-درخواست-خدمات', 'ثبت-نظر-سنجی-خدمات-درمانی-آرامیس', 'تماس-با-ما', 'about-us', 'آموزش'];
    $is_utility_page = in_array($page_slug, $utility_slugs, true)
      || preg_match('/(?:terms|privacy|policy|contact|about|survey|feedback|review|thank|قوانین|حریم|تماس|درباره|نظرسنجی|نظر)/iu', $page_slug);
    $show_service_cta = !$is_utility_page;
    ?>
    <main class="aramis-page-shell">
      <section class="aramis-page-hero">
        <div class="container">
          <nav class="aramis-breadcrumb" aria-label="مسیر صفحه">
            <a href="<?php echo esc_url(home_url('/')); ?>">صفحه اصلی</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?php echo esc_html($display_title); ?></span>
          </nav>
          <?php if (!$has_content_h1) : ?>
            <h1 class="aramis-page-title"><?php echo esc_html($display_title); ?></h1>
          <?php endif; ?>
          <?php if (!is_preview() && $page_id === aramis_team_about_id() && aramis_team_public_members()) : ?>
            <a class="aramis-team-jump" href="#aramis-internal-team-title">آشنایی با تیم آرامیس <span aria-hidden="true">↓</span></a>
          <?php endif; ?>
        </div>
      </section>
      <section class="section aramis-page-body">
        <div class="container">
          <article <?php post_class('aramis-page-article'); ?>>
            <?php if (has_post_thumbnail($page_id)) : ?>
              <figure class="aramis-page-featured-image">
                <?php echo get_the_post_thumbnail($page_id, 'large', ['loading' => 'eager', 'fetchpriority' => 'high']); ?>
              </figure>
            <?php endif; ?>
            <div class="entry-content aramis-page-content"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress the_content filters apply kses and shortcode rendering. ?></div>
          </article>
          <?php aramis_team_render_about($page_id); ?>
          <?php aramis_activity_render_landing($page_id); ?>
          <?php if ($show_service_cta) : ?>
            <aside class="aramis-page-cta" aria-label="ثبت درخواست خدمات">
              <div>
                <h2>برای خدمات در منزل درخواست ثبت کنید</h2>
                <p>نوع خدمت و منطقه موردنظر را انتخاب کنید تا کارشناسان آرامیس درخواست شما را بررسی و برای هماهنگی تماس بگیرند.</p>
              </div>
              <a class="btn btn-primary" href="<?php echo esc_url(aramis_admission_href($request_page_url . '#admission')); ?>"<?php echo aramis_admission_link_attrs(); ?>>ثبت درخواست خدمات</a>
            </aside>
          <?php endif; ?>
        </div>
      </section>
    </main>
  <?php endif; ?>
<?php endwhile; ?>
<?php get_footer(); ?>
