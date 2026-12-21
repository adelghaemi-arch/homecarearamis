<?php
/**
 * Template Name: همکاری با تیم درمان آرامیس
 * Template Post Type: page
 */
if (!defined('ABSPATH')) exit;
get_header();
?>
<main class="aramis-page-shell aramis-recruitment-page">
<?php while (have_posts()) : the_post(); ?>
  <?php if (post_password_required()) : ?>
    <section class="section"><div class="container"><?php echo get_the_password_form(); ?></div></section>
  <?php else :
    $portal = aramis_recruitment_cta_url((int) get_the_ID());
    [$switchboard, $switchboard_label] = aramis_recruitment_switchboard();
  ?>
    <section class="aramis-page-hero" aria-labelledby="aramis-recruitment-title">
      <div class="container">
        <p class="eyebrow">فرصت همکاری حرفه‌ای در تهران</p>
        <h1 class="aramis-page-title" id="aramis-recruitment-title">همکاری با تیم درمان آرامیس</h1>
        <p class="aramis-recruitment-lead">مهارتت را به جایی برسان که خانواده به آن نیاز دارد: خانه.</p>
        <p class="section-sub">آرامیس از پزشکان، پرستاران و درمانگرانی که به ارائهٔ خدمات در منزل علاقه دارند دعوت می‌کند برای همکاری در تهران اعلام آمادگی کنند.</p>
        <p><a class="btn btn-outline" href="#aramis-recruitment-steps">گام‌های همکاری را ببینید</a></p>
      </div>
    </section>
    <section class="section" aria-labelledby="aramis-recruitment-roles">
      <div class="container">
        <h2 class="section-title" id="aramis-recruitment-roles">این دعوت برای چه کسانی است؟</h2>
        <ul class="aramis-content-grid aramis-recruitment-roles">
          <li class="aramis-content-card"><h3>پزشکان</h3><p>پزشکان عمومی و متخصصی که مایل‌اند زمینه و محدودهٔ همکاری خود را برای ویزیت در منزل اعلام کنند.</p></li>
          <li class="aramis-content-card"><h3>پرستاران</h3><p>پرستارانی که می‌خواهند تجربه و امکان همکاری خود را در مراقبت و خدمات پرستاری در منزل مطرح کنند.</p></li>
          <li class="aramis-content-card"><h3>درمانگران</h3><p>درمانگران توان‌بخشی و سایر حرفه‌های درمانی که می‌خواهند حوزهٔ فعالیت و شرایط همکاری‌شان بررسی شود.</p></li>
        </ul>
      </div>
    </section>
    <section class="section alt" aria-labelledby="aramis-recruitment-steps">
      <div class="container aramis-page-article">
        <h2 id="aramis-recruitment-steps">از اعلام آمادگی تا هماهنگی همکاری</h2>
        <ol>
          <li><strong>ترجیحاتت را مشخص کن.</strong> حوزهٔ تخصص، محدودهٔ فعالیت در تهران و زمان‌های ترجیحی‌ات را در درخواست اعلام کن.</li>
          <li><strong>درخواست بررسی می‌شود.</strong> تیم آرامیس سوابق و مدارک حرفه‌ای لازم را بررسی می‌کند. اگر اطلاعات تکمیلی لازم باشد، از مسیر رسمی با تو هماهنگ می‌شود.</li>
          <li><strong>دربارهٔ شکل همکاری گفت‌وگو کن.</strong> اگر نیاز و شرایط دو طرف هم‌خوان باشد، نوع خدمت و شیوهٔ هماهنگی پیش از شروع همکاری مشخص می‌شود.</li>
        </ol>
        <p>ثبت درخواست به معنی پذیرش نهایی یا تعهد به ارجاع کار نیست.</p>
      </div>
    </section>
    <section class="section" aria-labelledby="aramis-recruitment-contact">
      <div class="container">
        <aside class="aramis-page-cta">
          <div>
            <h2 id="aramis-recruitment-contact">آماده‌ای دربارهٔ همکاری صحبت کنیم؟</h2>
            <p>پس از تماس، گزینهٔ جذب و همکاری را انتخاب کنید. این مسیر برای همکاری حرفه‌ای است، نه ثبت درخواست یا نوبت بیمار.</p>
          </div>
          <div class="aramis-recruitment-actions">
            <?php if ($portal !== '') : ?>
              <a class="btn btn-primary" href="<?php echo esc_url($portal); ?>">درخواست همکاری</a>
            <?php endif; ?>
            <a class="btn <?php echo $portal !== '' ? 'btn-outline' : 'btn-primary'; ?>" href="<?php echo esc_url($switchboard); ?>">تماس برای همکاری: <bdi><?php echo esc_html($switchboard_label); ?></bdi></a>
            <?php if ($portal === '') : ?>
              <p class="aramis-recruitment-status"><strong>سامانه درخواست همکاری به‌زودی فعال می‌شود.</strong></p>
            <?php endif; ?>
          </div>
        </aside>
      </div>
    </section>
  <?php endif; ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
