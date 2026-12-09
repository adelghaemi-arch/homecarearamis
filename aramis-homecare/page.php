<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<?php while (have_posts()) : the_post(); ?>
  <?php
  $request_page_slug = rawurldecode((string) get_post_field('post_name', get_the_ID()));
  if ($request_page_slug === 'ثبت-درخواست-خدمات') :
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
          <ul style="display:flex;flex-wrap:wrap;gap:12px 24px;list-style:none;padding:0;margin:20px 0 0;">
            <li><a href="<?php echo esc_url(home_url('/home-visit-doctor/')); ?>">ویزیت پزشک در منزل</a></li>
            <li><a href="<?php echo esc_url(home_url('/home-care-services/')); ?>">مراقبت و پرستاری در منزل</a></li>
            <li><a href="<?php echo esc_url(home_url('/physiotherapy-at-home/')); ?>">فیزیوتراپی در منزل</a></li>
            <li><a href="<?php echo esc_url(home_url('/home-lab-tests/')); ?>">آزمایش در منزل</a></li>
          </ul>
        </div>
      </section>
    </main>
  <?php else : ?>
    <main class="section">
      <div class="container" style="max-width:880px;">
        <article>
          <h1 class="section-title" style="margin-bottom:18px;"><?php the_title(); ?></h1>
          <div class="entry-content"><?php the_content(); ?></div>
          <?php $page_tags = get_the_tags(); if (!empty($page_tags) && !is_wp_error($page_tags)) : ?>
            <div style="margin-top:24px;padding-top:14px;border-top:1px solid var(--border);display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
              <strong style="font-size:.86rem;color:var(--primary-dark);">موضوع‌ها:</strong>
              <?php foreach ($page_tags as $page_tag) : ?>
                <a href="<?php echo esc_url(get_tag_link($page_tag->term_id)); ?>" style="background:var(--primary-soft);border:1px solid var(--border);color:var(--primary);padding:4px 11px;border-radius:8px;font-size:.82rem;font-weight:700;">#<?php echo esc_html(str_replace(' ', '_', $page_tag->name)); ?></a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </article>
      </div>
    </main>
  <?php endif; ?>
<?php endwhile; ?>
<?php get_footer(); ?>
