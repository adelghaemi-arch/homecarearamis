<?php
/**
 * Full page for a homepage section (/?aramis_section=…)
 * این فایل توسط inc/sections.php رندر می‌شود و همهٔ آیتم‌های یک بخش را نشان می‌دهد.
 */
if (!defined('ABSPATH')) {
    exit;
}

$aramis_key      = isset($aramis_section_key) ? (string) $aramis_section_key : '';
$aramis_sections = aramis_full_sections();

if (!isset($aramis_sections[$aramis_key])) {
    wp_safe_redirect(home_url('/'));
    exit;
}

$aramis_meta  = $aramis_sections[$aramis_key];
$aramis_title = aramis_text($aramis_meta['title']);
$aramis_label = $aramis_meta['label'];
$aramis_phone = aramis_get_option('phone_1');
$aramis_home  = home_url('/');
$aramis_pg    = isset($_GET['pg']) ? max(1, (int) $_GET['pg']) : 1;

get_header();
?>
<main class="section aramis-full-section">
  <div class="container">

    <nav class="aramis-breadcrumb" aria-label="مسیر صفحه">
      <a href="<?php echo esc_url($aramis_home); ?>">صفحه اصلی</a>
      <span aria-hidden="true">›</span>
      <span><?php echo esc_html($aramis_label); ?></span>
    </nav>

    <header class="aramis-full-head">
      <span class="eyebrow"><?php echo esc_html($aramis_label); ?></span>
      <h1 class="section-title"><?php echo esc_html($aramis_title); ?></h1>
      <p class="section-sub">همهٔ موارد این بخش در یک صفحه؛ برای بازگشت به صفحه اصلی از مسیر بالا استفاده کنید.</p>
    </header>

    <?php if ($aramis_key === 'services') : ?>
      <?php
      $aramis_items = aramis_parse_lines('services_list');
      ?>
      <?php if (!empty($aramis_items)) : ?>
        <div class="services-grid">
          <?php foreach ($aramis_items as $aramis_i => $aramis_item) : ?>
            <article class="service-card">
              <div class="service-num"><?php echo esc_html(str_pad((string) ($aramis_i + 1), 2, '0', STR_PAD_LEFT)); ?></div>
              <div>
                <h2><?php echo esc_html($aramis_item); ?></h2>
                <button type="button" class="service-req" onclick="aramisSelectService('<?php echo esc_js($aramis_item); ?>')"><?php echo aramis_text_e('services_cta'); ?></button>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else : ?>
        <p class="section-sub">موردی ثبت نشده است.</p>
      <?php endif; ?>

    <?php elseif ($aramis_key === 'packages') : ?>
      <?php $aramis_packages = aramis_get_packages(); ?>
      <?php if (!empty($aramis_packages)) : ?>
        <div class="packages-grid">
          <?php foreach ($aramis_packages as $aramis_pkg) : ?>
            <div class="pkg-card<?php echo $aramis_pkg['featured'] ? ' featured' : ''; ?>">
              <?php if ($aramis_pkg['tag'] !== '') : ?>
                <span class="pkg-tag"><?php echo esc_html($aramis_pkg['tag']); ?></span>
              <?php endif; ?>
              <h2 style="font-size:1.05rem;"><?php echo esc_html($aramis_pkg['title']); ?></h2>
              <p><?php echo esc_html($aramis_pkg['desc']); ?></p>
              <ul>
                <?php foreach ($aramis_pkg['features'] as $aramis_feature) : ?>
                  <li><?php echo esc_html($aramis_feature); ?></li>
                <?php endforeach; ?>
              </ul>
              <button type="button" class="btn <?php echo $aramis_pkg['featured'] ? 'btn-primary' : 'btn-outline'; ?> btn-block" onclick="aramisSelectService('<?php echo esc_js($aramis_pkg['title']); ?>')"><?php echo aramis_text_e('packages_cta'); ?></button>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else : ?>
        <p class="section-sub">موردی ثبت نشده است.</p>
      <?php endif; ?>

    <?php elseif ($aramis_key === 'areas') : ?>
      <?php
      $aramis_area_q = new WP_Query([
          'post_type'      => 'aramis_area',
          'post_status'    => 'publish',
          'posts_per_page' => -1,
          'orderby'        => 'title',
          'order'          => 'ASC',
      ]);
      ?>
      <?php if ($aramis_area_q->have_posts()) : ?>
        <div class="areas-cards">
          <?php while ($aramis_area_q->have_posts()) : $aramis_area_q->the_post(); ?>
            <article class="area-card">
              <div>
                <h2 style="font-size:1.02rem; font-weight:800; color:var(--primary-dark); margin-bottom:8px;">
                  <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
                <p style="font-size:0.86rem; color:var(--muted); margin-bottom:14px;"><?php echo esc_html(get_the_excerpt()); ?></p>
              </div>
              <a href="<?php the_permalink(); ?>" class="service-req"><?php echo aramis_text_e('areas_cta'); ?></a>
            </article>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      <?php else : ?>
        <p class="section-sub">موردی ثبت نشده است.</p>
      <?php endif; ?>

    <?php elseif ($aramis_key === 'videos') : ?>
      <?php
      $aramis_videos = aramis_get_videos();
      $aramis_first  = $aramis_videos[0] ?? null;
      ?>
      <?php if (!empty($aramis_videos)) : ?>
        <div class="video-grid" style="margin-top:20px;">
          <div class="aparat-frame" id="aparatPlayerBox">
            <?php if ($aramis_first && !empty($aramis_first['url'])) : ?>
              <iframe src="<?php echo esc_url($aramis_first['url']); ?>" allowFullScreen="true" webkitallowfullscreen="true" mozallowfullscreen="true" title="<?php echo esc_attr($aramis_first['title']); ?>"></iframe>
            <?php else : ?>
              <div class="aparat-inner">
                <h2 style="font-size:1.1rem; margin-bottom:6px;"><?php echo esc_html($aramis_first['title'] ?? 'ویدئوهای آرامیس'); ?></h2>
                <p style="font-size:0.84rem; color:rgba(255,255,255,0.75);"><?php echo aramis_text_e('videos_empty_note'); ?></p>
              </div>
            <?php endif; ?>
          </div>
          <div class="vid-list">
            <?php foreach ($aramis_videos as $aramis_vi => $aramis_v) : ?>
              <button type="button" class="vid-item <?php echo $aramis_vi === 0 ? 'active' : ''; ?>" onclick="aramisSetVideo(this, '<?php echo esc_js($aramis_v['title']); ?>', '<?php echo esc_js($aramis_v['url']); ?>')">
                <strong><?php echo esc_html(($aramis_vi + 1) . '. ' . $aramis_v['title']); ?></strong>
                <span>پخش از آپارات</span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      <?php else : ?>
        <p class="section-sub">موردی ثبت نشده است.</p>
      <?php endif; ?>

    <?php elseif ($aramis_key === 'testimonials') : ?>
      <?php $aramis_testimonials = aramis_parse_pairs('testimonials_list'); ?>
      <?php if (!empty($aramis_testimonials)) : ?>
        <div class="t-grid">
          <?php foreach ($aramis_testimonials as $aramis_t) : ?>
            <div class="t-card">
              <p>«<?php echo esc_html($aramis_t['b']); ?>»</p>
              <strong style="display:block; margin-top:12px; color:var(--primary-dark);"><?php echo esc_html($aramis_t['a']); ?></strong>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else : ?>
        <p class="section-sub">موردی ثبت نشده است.</p>
      <?php endif; ?>

    <?php elseif ($aramis_key === 'faq') : ?>
      <?php $aramis_faqs = aramis_parse_pairs('faq_list'); ?>
      <?php if (!empty($aramis_faqs)) : ?>
        <div class="faq-list" style="margin-top:12px;">
          <?php foreach ($aramis_faqs as $aramis_fi => $aramis_f) : ?>
            <div class="faq-item <?php echo $aramis_fi === 0 ? 'open' : ''; ?>">
              <button class="faq-q" onclick="this.parentElement.classList.toggle('open')">
                <span><?php echo esc_html($aramis_f['a']); ?></span><span>+</span>
              </button>
              <div class="faq-a"><?php echo esc_html($aramis_f['b']); ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else : ?>
        <p class="section-sub">موردی ثبت نشده است.</p>
      <?php endif; ?>

    <?php elseif ($aramis_key === 'articles') : ?>
      <?php
      $aramis_per_page = 12;
      $aramis_blog_q   = new WP_Query([
          'post_type'      => 'post',
          'post_status'    => 'publish',
          'posts_per_page' => $aramis_per_page,
          'paged'          => $aramis_pg,
      ]);
      ?>
      <?php if ($aramis_blog_q->have_posts()) : ?>
        <div class="services-grid">
          <?php while ($aramis_blog_q->have_posts()) : $aramis_blog_q->the_post(); ?>
            <?php
            $aramis_id   = get_the_ID();
            $aramis_cats = get_the_category($aramis_id);
            $aramis_cat  = !empty($aramis_cats) ? $aramis_cats[0]->name : 'آموزش سلامت';
            $aramis_exc  = wp_trim_words(wp_strip_all_tags(get_the_excerpt() ?: get_the_content()), 24, '...');
            $aramis_img  = function_exists('aramis_get_post_image_url') ? aramis_get_post_image_url($aramis_id) : get_the_post_thumbnail_url($aramis_id, 'medium_large');
            ?>
            <article class="service-card" style="display:flex;flex-direction:column;justify-content:space-between;overflow:hidden;">
              <div>
                <?php if ($aramis_img) : ?>
                  <a class="article-card-media" href="<?php the_permalink(); ?>">
                    <img src="<?php echo esc_url($aramis_img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy" />
                  </a>
                <?php else : ?>
                  <a class="article-card-media is-placeholder" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                  </a>
                <?php endif; ?>
                <span class="service-num" style="width:auto;padding:4px 10px;font-size:0.74rem;"><?php echo esc_html($aramis_cat); ?></span>
                <h2 style="margin-top:8px;font-size:1.05rem;"><a href="<?php the_permalink(); ?>" style="color:var(--primary-dark);"><?php the_title(); ?></a></h2>
                <p style="font-size:0.84rem;color:var(--muted);margin-top:6px;"><?php echo esc_html($aramis_exc); ?></p>
              </div>
              <a href="<?php the_permalink(); ?>" class="service-link" style="margin-top:12px;"><?php echo aramis_text_e('blog_cta'); ?></a>
            </article>
          <?php endwhile; ?>
        </div>

        <?php
        $aramis_pages = (int) $aramis_blog_q->max_num_pages;
        if ($aramis_pages > 1) :
            $aramis_base = aramis_section_url('articles');
            $aramis_sep  = (strpos($aramis_base, '?') !== false) ? '&' : '?';
            ?>
          <nav class="aramis-pager" aria-label="صفحه‌بندی مقالات">
            <?php
            $aramis_start = max(1, $aramis_pg - 3);
            $aramis_end   = min($aramis_pages, $aramis_start + 6);
            if ($aramis_pg > 1) :
                ?>
              <a class="aramis-pager-link" href="<?php echo esc_url($aramis_base . $aramis_sep . 'pg=' . ($aramis_pg - 1)); ?>">→ صفحه قبل</a>
            <?php endif; ?>
            <?php for ($aramis_p = $aramis_start; $aramis_p <= $aramis_end; $aramis_p++) : ?>
              <a class="aramis-pager-link <?php echo $aramis_p === $aramis_pg ? 'is-current' : ''; ?>" href="<?php echo esc_url($aramis_base . $aramis_sep . 'pg=' . $aramis_p); ?>"><?php echo esc_html(aramis_fa_num($aramis_p)); ?></a>
            <?php endfor; ?>
            <?php if ($aramis_pg < $aramis_pages) : ?>
              <a class="aramis-pager-link" href="<?php echo esc_url($aramis_base . $aramis_sep . 'pg=' . ($aramis_pg + 1)); ?>">صفحه بعد ←</a>
            <?php endif; ?>
          </nav>
        <?php endif; wp_reset_postdata(); ?>
      <?php else : ?>
        <p class="section-sub">هنوز مقاله‌ای منتشر نشده است.</p>
      <?php endif; ?>
    <?php endif; ?>

    <div class="aramis-full-cta">
      <a class="btn btn-primary" href="<?php echo esc_url(aramis_admission_href($aramis_home . '#admission')); ?>"<?php echo aramis_admission_link_attrs(); ?>><?php echo aramis_text_e('hero_cta_primary'); ?></a>
      <a class="btn btn-outline" href="tel:<?php echo esc_attr(aramis_get_option('phone_1_tel')); ?>">☎ <?php echo aramis_phone_html($aramis_phone); ?></a>
    </div>

  </div>
</main>
<?php get_footer(); ?>
