<?php
if (!defined('ABSPATH')) exit;
get_header();
$id=get_the_ID();
if (aramis_profile_cooperation_ended((int) $id)) { ?>
<main class="aramis-directory-shell"><div class="container aramis-directory-container">
  <article class="aramis-directory-card"><h1><?php the_title(); ?></h1>
    <p><strong>پایان همکاری</strong></p><p>این پروفایل دیگر در فهرست همکاران فعال آرامیس نیست.</p>
    <p><a href="<?php echo esc_url(get_post_type_archive_link('aramis_profile')); ?>">مشاهدهٔ فهرست همکاران فعال</a></p>
  </article>
</div></main>
<?php get_footer(); return; }
if (post_password_required()) { ?>
<main class="aramis-directory-shell"><div class="container aramis-directory-container"><?php echo get_the_password_form(); ?></div></main>
<?php get_footer(); return; }
$type=aramis_profile_meta($id,'profile_type','doctor');
$type_label=$type==='clinic'?'کلینیک و مرکز درمانی':($type==='therapist'?'درمانگر':'پزشک');
$accent=aramis_profile_meta($id,'profile_accent','#367d70');
if (!preg_match('/^#[a-f0-9]{6}$/i',$accent)) $accent='#367d70';
$font=aramis_profile_meta($id,'profile_font','inherit');
$font_css=$font==='inherit'?'inherit':($font==='Vazirmatn'?"'Vazirmatn',sans-serif":'system-ui,sans-serif');
$image=get_the_post_thumbnail_url($id,'large'); $hero=aramis_profile_meta($id,'hero_image');
$specialties=aramis_profile_lines($id,'specialties'); $credentials=aramis_profile_lines($id,'credentials'); $hours=aramis_profile_lines($id,'hours'); $amenities=aramis_profile_lines($id,'amenities');
$work_timeline=aramis_profile_timeline((int) $id,'work_timeline',true);
$credentials_timeline=aramis_profile_timeline((int) $id,'credentials_timeline',true);
$social_links=aramis_profile_social_links((int) $id);
$phone=aramis_profile_meta($id,'phone'); $direct=aramis_profile_meta($id,'direct_phone'); $address=aramis_profile_meta($id,'address'); $location=aramis_profile_meta($id,'location');
$lat=aramis_profile_meta($id,'latitude'); $lng=aramis_profile_meta($id,'longitude');
$map_url=is_numeric($lat)&&is_numeric($lng)?'https://www.google.com/maps/search/?api=1&query='.rawurlencode($lat.','.$lng):'https://www.google.com/maps/search/?api=1&query='.rawurlencode($address?:$location);
?>
<main class="aramis-directory-shell" style="--directory-accent:<?php echo esc_attr($accent); ?>;--directory-font:<?php echo esc_attr($font_css); ?>">
  <div class="container aramis-directory-container">
    <nav class="aramis-directory-crumb" aria-label="مسیر"><a href="<?php echo esc_url(home_url('/')); ?>">خانه</a><span>←</span><a href="<?php echo esc_url(get_post_type_archive_link('aramis_profile')); ?>">کلینیک‌ها و درمانگران</a><span>←</span><?php the_title(); ?></nav>
    <header class="aramis-directory-hero <?php echo $hero?'has-cover':''; ?>" <?php if($hero): ?>style="--profile-cover:url('<?php echo esc_url($hero); ?>')"<?php endif; ?>>
      <div class="aramis-directory-hero-shade"></div><div class="aramis-directory-identity">
        <div class="aramis-directory-avatar"><?php if($image): ?><img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" fetchpriority="high" /><?php else: ?><span aria-hidden="true">✚</span><?php endif; ?></div>
        <div class="aramis-directory-title"><div class="aramis-profile-review-heading"><span class="aramis-directory-badge"><span>✓</span> پروفایل <?php echo esc_html($type_label); ?></span></div><div class="aramis-profile-name-line"><h1><?php the_title(); ?></h1><?php aramis_profile_review_badge((int)$id,'profile',aramis_profile_review((int)$id)); ?></div>
          <?php if(aramis_profile_meta($id,'job_title')): ?><div class="aramis-directory-subtitle"><?php echo esc_html(aramis_profile_meta($id,'job_title')); ?></div><?php endif; ?>
          <div class="aramis-directory-meta"><?php if($location): ?><span>⌖ <?php echo esc_html($location); ?></span><?php endif; ?><?php if(aramis_profile_meta($id,'experience')): ?><span>◷ <?php echo esc_html(aramis_profile_meta($id,'experience')); ?> سابقه</span><?php endif; ?><?php if(aramis_profile_meta($id,'languages')): ?><span>◉ <?php echo esc_html(aramis_profile_meta($id,'languages')); ?></span><?php endif; ?><?php if((float)aramis_profile_meta($id,'rating')>0): ?><span class="aramis-directory-rating"><b>★ <?php echo esc_html(aramis_profile_meta($id,'rating')); ?></b><?php if((int)aramis_profile_meta($id,'rating_count')>0): ?> · <?php echo esc_html(aramis_fa_num(aramis_profile_meta($id,'rating_count'))); ?> دیدگاه<?php endif; ?></span><?php endif; ?></div>
        </div>
        <?php if($phone): ?><a class="aramis-directory-call" href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/','',$phone)); ?>">☎ <span>تماس با <?php echo $type==='clinic'?'مرکز':'پروفایل'; ?></span></a><?php endif; ?>
      </div>
      <?php if(aramis_profile_meta($id,'hero_label')): ?><div class="aramis-directory-cover-label"><?php echo esc_html(aramis_profile_meta($id,'hero_label')); ?></div><?php endif; ?>
    </header>
    <?php if($specialties): ?><div class="aramis-directory-tags"><?php foreach($specialties as $item): ?><span><?php echo esc_html($item); ?></span><?php endforeach; ?></div><?php endif; ?>
    <div class="aramis-directory-layout">
      <div class="aramis-directory-main">
        <?php if(trim(get_the_content())): ?><section class="aramis-directory-card"><div class="aramis-directory-card-heading"><span>معرفی</span><h2><?php echo $type==='clinic'?'درباره مرکز':'معرفی حرفه‌ای'; ?></h2></div><div class="aramis-directory-content aramis-profile-about"><?php the_content(); ?></div></section><?php endif; ?>
        <?php if($specialties): ?><section class="aramis-directory-card"><div class="aramis-directory-card-heading"><span>01</span><h2><?php echo $type==='clinic'?'خدمات مرکز':'حوزه‌های تخصصی'; ?></h2></div><div class="aramis-directory-service-grid"><?php foreach($specialties as $item): ?><div class="aramis-directory-service"><span>✳</span><b><?php echo esc_html($item); ?></b></div><?php endforeach; ?></div></section><?php endif; ?>
        <?php if($work_timeline): ?><section class="aramis-directory-card"><div class="aramis-directory-card-heading"><h2>سوابق کاری</h2></div><?php aramis_profile_render_timeline($work_timeline); ?></section><?php endif; ?>
        <?php if($credentials || $credentials_timeline): ?><section class="aramis-directory-card"><div class="aramis-directory-card-heading"><h2>مدارک و اعتبار حرفه‌ای</h2></div>
          <?php aramis_profile_render_timeline($credentials_timeline); ?>
          <?php if($credentials): ?><ul class="aramis-profile-legacy-credentials"><?php foreach($credentials as $item): ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?></ul><?php endif; ?>
        </section><?php endif; ?>
        <?php $team=aramis_profile_lines($id,'team'); if($team): ?><section class="aramis-directory-card"><div class="aramis-directory-card-heading"><h2>تیم <?php echo $type==='clinic'?'مرکز':'حرفه‌ای'; ?></h2></div><div class="aramis-directory-team-grid"><?php foreach($team as $member): $parts=array_map('trim',explode('|',$member,2)); ?><div class="aramis-directory-team-member"><span>✚</span><div><b><?php echo esc_html($parts[0]); ?></b><?php if(!empty($parts[1])): ?><small><?php echo esc_html($parts[1]); ?></small><?php endif; ?></div></div><?php endforeach; ?></div></section><?php endif; ?>
      </div>
      <aside class="aramis-directory-side">
        <section class="aramis-directory-card"><div class="aramis-directory-card-heading"><span>اطلاعات</span><h2>در یک نگاه</h2></div><div class="aramis-directory-facts"><div><b><?php echo esc_html($type_label); ?></b><span>نوع پروفایل</span></div><?php if(aramis_profile_meta($id,'experience')): ?><div><b><?php echo esc_html(aramis_profile_meta($id,'experience')); ?></b><span>سابقه فعالیت</span></div><?php endif; ?><?php if(aramis_profile_meta($id,'languages')): ?><div><b><?php echo esc_html(aramis_profile_meta($id,'languages')); ?></b><span>زبان‌های ارتباطی</span></div><?php endif; ?><?php if($location): ?><div><b><?php echo esc_html($location); ?></b><span>محدوده فعالیت</span></div><?php endif; ?></div></section>
        <?php if($address||$location): ?><section class="aramis-directory-card"><div class="aramis-directory-card-heading"><span>⌖</span><h2>نشانی و مسیریابی</h2></div><p class="aramis-directory-address"><?php echo esc_html($address?:$location); ?></p><a class="aramis-directory-map" href="<?php echo esc_url($map_url); ?>" target="_blank" rel="noopener noreferrer">مشاهده در نقشه <span>↗</span></a><?php if(is_numeric($lat)&&is_numeric($lng)): ?><small class="aramis-directory-coords">مختصات: <?php echo esc_html($lat.', '.$lng); ?></small><?php endif; ?></section><?php endif; ?>
        <?php if($phone||$direct||aramis_profile_meta($id,'website')||$social_links): ?><section class="aramis-directory-card"><div class="aramis-directory-card-heading"><span>↗</span><h2>راه‌های ارتباطی</h2></div><div class="aramis-directory-contact-list"><?php foreach([['تلفن پذیرش',$phone,'tel'],['تماس مستقیم',$direct,'tel'],['وب‌سایت رسمی',aramis_profile_meta($id,'website'),'url']] as $line): if(!$line[1]) continue; ?><div><small><?php echo esc_html($line[0]); ?></small><a href="<?php echo esc_url($line[2]==='tel'?'tel:'.preg_replace('/[^+0-9]/','',$line[1]):$line[1]); ?>" <?php echo $line[2]==='url'?'target="_blank" rel="noopener noreferrer"':''; ?>><?php echo esc_html($line[1]); ?></a></div><?php endforeach; ?></div><?php if($social_links): ?><ul class="aramis-directory-socials" aria-label="شبکه‌های اجتماعی"><?php foreach($social_links as $key=>[$label,$url]): ?><li><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer"><?php echo aramis_profile_social_icon($key); ?><span><?php echo esc_html($label); ?></span></a></li><?php endforeach; ?></ul><?php endif; ?></section><?php endif; ?>
        <?php if($hours): ?><section class="aramis-directory-card"><div class="aramis-directory-card-heading"><span>◷</span><h2>ساعت فعالیت</h2></div><div class="aramis-directory-hours"><?php foreach($hours as $line): ?><div><?php echo esc_html($line); ?></div><?php endforeach; ?></div></section><?php endif; ?>
        <?php if($amenities): ?><section class="aramis-directory-card"><div class="aramis-directory-card-heading"><span>✧</span><h2>امکانات و دسترسی</h2></div><div class="aramis-directory-amenities"><?php foreach($amenities as $item): ?><span><?php echo esc_html($item); ?></span><?php endforeach; ?></div></section><?php endif; ?>
      </aside>
    </div>
    <?php aramis_profile_render_related_pages((int) $id); ?>
  </div>
</main>
<?php get_footer(); ?>
