<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();

$slogan      = aramis_get_option('slogan');
$hero_img    = aramis_media_url('hero_image_url');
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
        <h1><?php echo aramis_text_e('hero_title_before'); ?><span><?php echo aramis_text_e('hero_title_highlight'); ?></span><?php echo aramis_text_e('hero_title_after'); ?></h1>
        <p class="hero-text"><?php echo esc_html(aramis_get_option('hero_intro')); ?></p>
        <p class="hero-text"><?php echo aramis_text_e('hero_intro_2'); ?></p>
        <div class="hero-actions">
          <a href="<?php echo esc_url(aramis_admission_href('#admission')); ?>"<?php echo aramis_admission_link_attrs(); ?> class="btn btn-primary"><?php echo aramis_text_e('hero_cta_primary'); ?></a>
          <a href="tel:<?php echo esc_attr($phone1_t); ?>" class="btn btn-outline"><?php echo aramis_text_e('hero_call_prefix'); ?> <?php echo aramis_phone_html($phone1); ?></a>
        </div>
      </div>

      <div class="hero-media">
        <?php if ($hero_img) : ?>
          <img src="<?php echo esc_url($hero_img); ?>" alt="<?php echo esc_attr(aramis_text('hero_image_alt')); ?>" />
        <?php endif; ?>
        <?php
        $hero_badge_title = aramis_text('hero_badge_title');
        $hero_badge_text  = trim(str_replace('{sla}', $sla_text, aramis_text('hero_badge_text')));
        if ($hero_badge_title !== '' || $hero_badge_text !== '') :
        ?>
        <div class="hero-badge-float">
          <?php if ($hero_badge_title !== '') : ?><strong><?php echo esc_html($hero_badge_title); ?></strong><?php endif; ?>
          <?php echo esc_html($hero_badge_text); ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- 10 Specialized Services -->
  <?php if (aramis_get_option('show_services')) : ?>
  <section class="section" id="services">
    <div class="container">
      <span class="eyebrow"><?php echo aramis_text_e('services_eyebrow'); ?></span>
      <h2 class="section-title"><?php echo aramis_text_e('services_title'); ?></h2>
      <p class="section-sub"><?php echo aramis_text_e('services_sub'); ?></p>
      <div class="services-grid">
        <?php
        $services_all = aramis_parse_lines('services_list');
        $services     = aramis_section_limit($services_all, 'services');
        foreach ($services as $idx => $title) :
          $num = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT); ?>
          <article class="service-card">
            <div class="service-num"><?php echo esc_html($num); ?></div>
            <div>
              <h3><?php echo esc_html($title); ?></h3>
              <button type="button" class="service-req" onclick="aramisSelectService('<?php echo esc_js($title); ?>')"><?php echo aramis_text_e('services_cta'); ?></button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?php if (aramis_section_has_more('services', count($services_all))) : ?>
        <div class="text-center" style="margin-top:26px;"><?php echo aramis_section_view_all_link('services'); ?></div>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- Packages -->
  <?php
  $packages_all = aramis_get_packages();
  $packages     = aramis_section_limit($packages_all, 'packages');
  if (aramis_get_option('show_packages') && !empty($packages)) : ?>
  <section class="section alt" id="packages">
    <div class="container">
      <span class="eyebrow"><?php echo aramis_text_e('packages_eyebrow'); ?></span>
      <h2 class="section-title"><?php echo aramis_text_e('packages_title'); ?></h2>
      <p class="section-sub"><?php echo aramis_text_e('packages_sub'); ?></p>
      <div class="packages-grid">
        <?php foreach ($packages as $pkg) : ?>
          <div class="pkg-card<?php echo $pkg['featured'] ? ' featured' : ''; ?>">
            <?php if ($pkg['tag'] !== '') : ?>
              <span class="pkg-tag"><?php echo esc_html($pkg['tag']); ?></span>
            <?php endif; ?>
            <h3><?php echo esc_html($pkg['title']); ?></h3>
            <p><?php echo esc_html($pkg['desc']); ?></p>
            <ul>
              <?php foreach ($pkg['features'] as $feature) : ?>
                <li><?php echo esc_html($feature); ?></li>
              <?php endforeach; ?>
            </ul>
            <button type="button" class="btn <?php echo $pkg['featured'] ? 'btn-primary' : 'btn-outline'; ?> btn-block" onclick="aramisSelectService('<?php echo esc_js($pkg['title']); ?>')"><?php echo aramis_text_e('packages_cta'); ?></button>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (aramis_section_has_more('packages', count($packages_all))) : ?>
        <div class="text-center" style="margin-top:26px;"><?php echo aramis_section_view_all_link('packages'); ?></div>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- B2B Corporate Catalog -->
  <?php if (aramis_get_option('show_b2b')) : ?>
  <section class="section" id="b2b">
    <div class="container">
      <div class="geo-panel" style="background:linear-gradient(135deg, var(--primary-soft) 0%, var(--bg) 100%); border-color:rgba(var(--primary-rgb),0.2);">
        <div>
          <span class="eyebrow"><?php echo aramis_text_e('b2b_eyebrow'); ?></span>
          <h2 class="section-title"><?php echo aramis_text_e('b2b_title'); ?></h2>
          <p class="section-sub" style="margin-bottom:18px;">
            <?php echo aramis_text_e('b2b_sub'); ?>
          </p>
          <div class="geo-streets" style="margin-bottom:20px;">
            <?php foreach (aramis_text_lines('b2b_features') as $b2b_feature) : ?>
              <span class="geo-street"><?php echo esc_html($b2b_feature); ?></span>
            <?php endforeach; ?>
          </div>
          <div style="display:flex; flex-wrap:wrap; gap:10px;">
            <button type="button" class="btn btn-primary" onclick="aramisSelectService('خدمات سازمانی و قرارداد B2B')"><?php echo aramis_text_e('b2b_cta'); ?></button>
            <?php if ($catalog_url) : ?>
              <a href="<?php echo esc_url($catalog_url); ?>" target="_blank" rel="noopener" class="btn btn-outline"><?php echo aramis_text_e('b2b_catalog_label'); ?></a>
            <?php else : ?>
              <button type="button" class="btn btn-outline" onclick="aramisSelectService('دریافت کاتالوگ خدمات سازمانی (B2B)')"><?php echo aramis_text_e('b2b_catalog_fallback'); ?></button>
            <?php endif; ?>
          </div>
        </div>
        <div class="geo-box" style="background:var(--bg);">
          <strong style="display:block; color:var(--primary-dark); margin-bottom:10px;"><?php echo aramis_text_e('b2b_benefits_title'); ?></strong>
          <ul style="list-style:none; font-size:0.86rem; color:var(--muted); display:flex; flex-direction:column; gap:8px;">
            <?php foreach (aramis_text_lines('b2b_benefits') as $benefit) : ?>
              <li>✓ <?php echo esc_html($benefit); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Tehran Areas (Dedicated SEO/GEO Pages) -->
  <?php if (aramis_get_option('show_areas')) :
    $area_limit = aramis_section_count('areas');
    $area_posts = get_posts([
        'post_type'      => 'aramis_area',
        'posts_per_page' => $area_limit > 0 ? $area_limit : -1,
        'post_status'    => 'publish',
    ]);
    if (!empty($area_posts)) : ?>
    <section class="section alt" id="areas">
      <div class="container">
        <span class="eyebrow"><?php echo aramis_text_e('areas_eyebrow'); ?></span>
        <h2 class="section-title"><?php echo aramis_text_e('areas_title'); ?></h2>
        <p class="section-sub"><?php echo aramis_text_e('areas_sub'); ?></p>
        <div class="areas-cards">
          <?php foreach ($area_posts as $ap) : ?>
            <article class="area-card">
              <div>
                <h3 style="font-size:1.02rem; font-weight:800; color:var(--primary-dark); margin-bottom:8px;">
                  <a href="<?php echo esc_url(get_permalink($ap)); ?>"><?php echo esc_html($ap->post_title); ?></a>
                </h3>
                <p style="font-size:0.86rem; color:var(--muted); margin-bottom:14px;"><?php echo esc_html($ap->post_excerpt); ?></p>
              </div>
              <a href="<?php echo esc_url(get_permalink($ap)); ?>" class="service-req"><?php echo aramis_text_e('areas_cta'); ?></a>
            </article>
          <?php endforeach; ?>
        </div>
        <?php if (aramis_section_has_more('areas', aramis_published_areas_count())) : ?>
          <div class="text-center" style="margin-top:26px;"><?php echo aramis_section_view_all_link('areas'); ?></div>
        <?php endif; ?>
      </div>
    </section>
  <?php endif; endif; ?>

  <!-- Clinics and care professionals -->
  <?php if (aramis_get_option('show_profiles')) :
    $profiles_all = aramis_profile_query();
    usort($profiles_all, static function ($a, $b) {
      $as = (int) get_post_meta($a->ID, '_aramis_sponsor', true); $bs = (int) get_post_meta($b->ID, '_aramis_sponsor', true);
      if ($as !== $bs) return $bs <=> $as;
      $ap = (int) get_post_meta($a->ID, '_aramis_sponsor_priority', true); $bp = (int) get_post_meta($b->ID, '_aramis_sponsor_priority', true);
      if ($ap !== $bp) return $bp <=> $ap;
      if ((int)$a->menu_order !== (int)$b->menu_order) return (int)$a->menu_order <=> (int)$b->menu_order;
      return strcasecmp($a->post_title, $b->post_title);
    });
    $profiles = aramis_section_limit($profiles_all, 'profiles');
    if ($profiles) : ?>
    <section class="section alt" id="care-team">
      <div class="container">
        <span class="eyebrow"><?php echo aramis_text_e('profiles_eyebrow'); ?></span>
        <h2 class="section-title"><?php echo aramis_text_e('profiles_title'); ?></h2>
        <p class="section-sub"><?php echo aramis_text_e('profiles_sub'); ?></p>
        <div class="aramis-profiles-grid">
          <?php foreach ($profiles as $profile) :
            $kind = aramis_profile_meta($profile->ID, 'profile_type', 'doctor');
            $kind_label = $kind === 'clinic' ? 'مرکز درمانی' : ($kind === 'therapist' ? 'درمانگر' : 'پزشک');
            $image = get_the_post_thumbnail_url($profile, 'medium_large'); ?>
            <article class="aramis-profile-card">
              <a class="aramis-profile-avatar" href="<?php echo esc_url(get_permalink($profile)); ?>" aria-label="<?php echo esc_attr(get_the_title($profile)); ?>">
                <?php if ($image) : ?><img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title($profile)); ?>" loading="lazy" /><?php else : ?><span>✚</span><?php endif; ?>
              </a>
              <div class="aramis-profile-card-body">
                <span class="aramis-profile-kind"><?php echo esc_html($kind_label); ?><?php if (get_post_meta($profile->ID, '_aramis_sponsor', true)) : ?> · همکار ویژه<?php endif; ?></span>
                <h3><a href="<?php echo esc_url(get_permalink($profile)); ?>"><?php echo esc_html(get_the_title($profile)); ?></a></h3>
                <?php if (aramis_profile_meta($profile->ID, 'job_title')) : ?><p><?php echo esc_html(aramis_profile_meta($profile->ID, 'job_title')); ?></p><?php endif; ?>
                <?php if (aramis_profile_meta($profile->ID, 'location')) : ?><small>⌖ <?php echo esc_html(aramis_profile_meta($profile->ID, 'location')); ?></small><?php endif; ?>
                <?php if ((float) aramis_profile_meta($profile->ID, 'rating') > 0) : ?><small class="aramis-profile-rating">★ <?php echo esc_html(aramis_profile_meta($profile->ID, 'rating')); ?><?php if ((int) aramis_profile_meta($profile->ID, 'rating_count') > 0) : ?> · <?php echo esc_html(aramis_fa_num(aramis_profile_meta($profile->ID, 'rating_count'))); ?> دیدگاه<?php endif; ?></small><?php endif; ?>
                <a class="aramis-profile-link" href="<?php echo esc_url(get_permalink($profile)); ?>">مشاهده پروفایل <span aria-hidden="true">←</span></a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <?php if (count($profiles_all) > count($profiles)) : ?><div class="text-center" style="margin-top:26px"><a class="btn btn-outline" href="<?php echo esc_url(get_post_type_archive_link('aramis_profile')); ?>"><?php echo aramis_text_e('profiles_view_all'); ?></a></div><?php endif; ?>
      </div>
    </section>
  <?php endif; endif; ?>

  <!-- Aparat Videos (Toggleable ON/OFF) -->
  <?php if (aramis_get_option('show_videos')) :
    $videos_all = aramis_get_videos();
    $videos     = aramis_section_limit($videos_all, 'videos');
    if (!empty($videos)) :
      $first_v = $videos[0]; ?>
    <section class="section" id="videos">
      <div class="container">
        <span class="eyebrow"><?php echo aramis_text_e('videos_eyebrow'); ?></span>
        <h2 class="section-title"><?php echo aramis_text_e('videos_title'); ?></h2>
        <div class="video-grid" style="margin-top:20px;">
          <div class="aparat-frame" id="aparatPlayerBox">
            <?php if (!empty($first_v['url'])) : ?>
              <iframe src="<?php echo esc_url($first_v['url']); ?>" allowFullScreen="true" webkitallowfullscreen="true" mozallowfullscreen="true" title="<?php echo esc_attr($first_v['title']); ?>"></iframe>
            <?php else : ?>
              <div class="aparat-inner">
                <h3 style="font-size:1.1rem; margin-bottom:6px;"><?php echo esc_html($first_v['title']); ?></h3>
                <p style="font-size:0.84rem; color:rgba(255,255,255,0.75);"><?php echo aramis_text_e('videos_empty_note'); ?></p>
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
        <?php if (aramis_section_has_more('videos', count($videos_all))) : ?>
          <div class="text-center" style="margin-top:26px;"><?php echo aramis_section_view_all_link('videos'); ?></div>
        <?php endif; ?>
      </div>
    </section>
  <?php endif; endif; ?>

  <!-- Admission Form -->
  <?php get_template_part('template-parts/admission-form'); ?>

  <!-- Testimonials -->
  <?php if (aramis_get_option('show_testimonials')) : ?>
  <section class="section alt">
    <div class="container">
      <span class="eyebrow"><?php echo aramis_text_e('testimonials_eyebrow'); ?></span>
      <h2 class="section-title"><?php echo aramis_text_e('testimonials_title'); ?></h2>
      <p class="section-sub" style="max-width:960px;">
        <?php echo aramis_text_e('testimonials_sub'); ?>
      </p>
      <div class="t-grid">
        <?php
        $testimonials_all = aramis_parse_pairs('testimonials_list');
        foreach (aramis_section_limit($testimonials_all, 'testimonials') as $t) : ?>
          <div class="t-card">
            <p>«<?php echo esc_html($t['b']); ?>»</p>
            <strong style="display:block; margin-top:12px; color:var(--primary-dark);"><?php echo esc_html($t['a']); ?></strong>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (aramis_section_has_more('testimonials', count($testimonials_all))) : ?>
        <div class="text-center" style="margin-top:26px;"><?php echo aramis_section_view_all_link('testimonials'); ?></div>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- FAQ -->
  <?php if (aramis_get_option('show_faq')) : ?>
  <section class="section" id="faq">
    <div class="container">
      <div class="text-center">
        <span class="eyebrow"><?php echo aramis_text_e('faq_eyebrow'); ?></span>
        <h2 class="section-title"><?php echo aramis_text_e('faq_title'); ?></h2>
      </div>
      <div class="faq-list" style="margin-top:22px;">
        <?php
        $faq_all = aramis_parse_pairs('faq_list');
        foreach (aramis_section_limit($faq_all, 'faq') as $i => $f) : ?>
          <div class="faq-item <?php echo $i === 0 ? 'open' : ''; ?>">
            <button class="faq-q" onclick="this.parentElement.classList.toggle('open')">
              <span><?php echo esc_html($f['a']); ?></span><span>+</span>
            </button>
            <div class="faq-a"><?php echo esc_html($f['b']); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (aramis_section_has_more('faq', count($faq_all))) : ?>
        <div class="text-center" style="margin-top:26px;"><?php echo aramis_section_view_all_link('faq'); ?></div>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- Latest SEO & Health Articles -->
  <?php
  $blog_limit   = aramis_section_count('articles');
  $latest_posts = aramis_get_option('show_blog') ? get_posts([
      'post_type'      => 'post',
      'post_status'    => 'publish',
      'posts_per_page' => $blog_limit > 0 ? $blog_limit : -1,
      'orderby'        => 'date',
      'order'          => 'DESC',
  ]) : [];
  if (!empty($latest_posts)) : ?>
  <section class="section" id="blog" style="background:var(--bg-alt);">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow"><?php echo aramis_text_e('blog_eyebrow'); ?></span>
        <h2><?php echo aramis_text_e('blog_title'); ?></h2>
        <p><?php echo aramis_text_e('blog_sub'); ?></p>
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
                <a class="article-card-media" href="<?php echo esc_url(get_permalink($bp->ID)); ?>">
                  <img src="<?php echo esc_url($bimg); ?>" alt="<?php echo esc_attr(get_the_title($bp->ID)); ?>" loading="lazy" />
                </a>
              <?php else : ?>
                <a class="article-card-media is-placeholder" href="<?php echo esc_url(get_permalink($bp->ID)); ?>" aria-label="<?php echo esc_attr(get_the_title($bp->ID)); ?>">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                </a>
              <?php endif; ?>
              <span class="service-num" style="width:auto;padding:4px 10px;font-size:0.74rem;"><?php echo esc_html($bcat); ?></span>
              <h3 style="margin-top:8px;"><a href="<?php echo esc_url(get_permalink($bp->ID)); ?>" style="color:var(--primary-dark);"><?php echo esc_html(get_the_title($bp->ID)); ?></a></h3>
              <p style="font-size:0.84rem;color:var(--muted);margin-top:6px;"><?php echo esc_html($bexc); ?></p>
            </div>
            <a href="<?php echo esc_url(get_permalink($bp->ID)); ?>" class="service-link" style="margin-top:12px;"><?php echo aramis_text_e('blog_cta'); ?></a>
          </article>
        <?php endforeach; ?>
      </div>
      <div class="text-center" style="margin-top:26px;">
        <?php if (aramis_section_has_more('articles', aramis_published_articles_count())) : ?>
          <?php echo aramis_section_view_all_link('articles'); ?>
        <?php else : ?>
          <a class="btn btn-outline" href="<?php echo esc_url(aramis_section_url('articles')); ?>"><?php echo aramis_text_e('blog_view_all'); ?></a>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Contact CTA -->
  <section class="section" id="contact" style="padding-top:10px;">
    <div class="container">
      <div class="cta-box">
        <h2 style="font-size:1.6rem; margin-bottom:8px;"><?php echo aramis_text_e('cta_title'); ?></h2>
        <p style="color:rgba(255,255,255,0.86); margin-bottom:20px;"><?php echo aramis_text_e('cta_sub'); ?></p>
        <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
          <a href="tel:<?php echo esc_attr($phone1_t); ?>" class="btn" style="background:var(--bg); color:var(--primary-dark);">☎ <?php echo aramis_phone_html($phone1); ?></a>
          <a href="tel:<?php echo esc_attr($phone2_t); ?>" class="btn" style="background:var(--bg); color:var(--primary-dark);">📱 <?php echo aramis_phone_html($phone2); ?></a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
