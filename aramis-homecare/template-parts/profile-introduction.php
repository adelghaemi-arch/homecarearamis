<?php
if (!defined('ABSPATH')) exit;
global $post,$aramis_intro_profile_post,$aramis_intro_content_post;
$post=$aramis_intro_content_post; setup_postdata($post);
$profile=$aramis_intro_profile_post; $pid=$profile->ID; $page=$aramis_intro_content_post; $type=aramis_profile_meta($pid,'profile_type','doctor');
$image=get_the_post_thumbnail_url($pid,'medium'); $kind=$type==='clinic'?'مرکز درمانی':($type==='therapist'?'درمانگر':'پزشک');
add_filter('document_title_parts',function($parts)use($profile,$page){$parts['title']=get_the_title($page).' | '.get_the_title($profile);return $parts;},50);
add_action('wp_head',function()use($profile,$page,$pid){
  $desc=get_the_excerpt($page); $image=get_the_post_thumbnail_url($pid,'large');
  echo '<meta name="description" content="'.esc_attr(wp_strip_all_tags($desc)).'">'."\n";
  if (!aramis_is_primary_service_referral($page)) {
      echo '<link rel="canonical" href="'.esc_url(aramis_profile_intro_url($pid,$page->ID)).'">'."\n";
  }
  echo '<meta property="og:type" content="article"><meta property="og:title" content="'.esc_attr(get_the_title($page).' | '.get_the_title($profile)).'"><meta property="og:description" content="'.esc_attr(wp_strip_all_tags($desc)).'">'."\n";
  if($image) echo '<meta property="og:image" content="'.esc_url($image).'">'."\n";
  $kind=aramis_profile_meta($profile->ID,'profile_type','doctor'); $schemaType=$kind==='clinic'?'MedicalClinic':($kind==='therapist'?'Person':'Physician');
  $schema=['@context'=>'https://schema.org','@type'=>$schemaType,'name'=>get_the_title($profile),'url'=>get_permalink($profile),'description'=>wp_strip_all_tags(get_the_excerpt($profile)),'image'=>$image,'telephone'=>aramis_profile_meta($profile->ID,'phone'),'address'=>['@type'=>'PostalAddress','streetAddress'=>aramis_profile_meta($profile->ID,'address'),'addressLocality'=>aramis_profile_meta($profile->ID,'location'),'addressRegion'=>aramis_profile_meta($profile->ID,'geo_region'),'addressCountry'=>'IR'],'mainEntityOfPage'=>['@type'=>'WebPage','@id'=>aramis_profile_intro_url($profile->ID,$page->ID)]];
  $lat=aramis_profile_meta($profile->ID,'latitude'); $lng=aramis_profile_meta($profile->ID,'longitude'); if(is_numeric($lat)&&is_numeric($lng))$schema['geo']=['@type'=>'GeoCoordinates','latitude'=>(float)$lat,'longitude'=>(float)$lng];
  $specialties=aramis_profile_lines($profile->ID,'specialties'); if($specialties)$schema['knowsAbout']=$specialties;
  $rating=(float)aramis_profile_meta($profile->ID,'rating'); $reviewCount=(int)aramis_profile_meta($profile->ID,'rating_count'); if($rating>0&&$reviewCount>0)$schema['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'bestRating'=>5,'ratingCount'=>$reviewCount];
  echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).'</script>'."\n";
},35);
get_header();
?>
<main class="aramis-directory-shell aramis-introduction-shell">
  <div class="container aramis-directory-container">
    <nav class="aramis-directory-crumb" aria-label="مسیر"><a href="<?php echo esc_url(home_url('/')); ?>">خانه</a><span>←</span><a href="<?php echo esc_url(get_permalink($pid)); ?>"><?php echo esc_html(get_the_title($profile)); ?></a><span>←</span><?php echo esc_html(get_the_title($page)); ?></nav>
    <section class="aramis-intro-profile-card">
      <div class="aramis-intro-avatar"><?php if($image): ?><img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title($profile)); ?>" /><?php else: ?><span>✚</span><?php endif; ?></div>
      <div class="aramis-intro-identity"><span class="aramis-profile-kind"><?php echo esc_html($kind); ?> · معرفی‌شده توسط آرامیس</span><h2><?php echo esc_html(get_the_title($profile)); ?></h2><?php if(aramis_profile_meta($pid,'job_title')): ?><p><?php echo esc_html(aramis_profile_meta($pid,'job_title')); ?></p><?php endif; ?><?php if(aramis_profile_meta($pid,'location')): ?><small>⌖ <?php echo esc_html(aramis_profile_meta($pid,'location')); ?></small><?php endif; ?></div>
      <a class="btn btn-outline" href="<?php echo esc_url(get_permalink($pid)); ?>">مشاهده پروفایل کامل <span>←</span></a>
    </section>
    <article class="aramis-intro-page-card"><header><span>راهنمای بیمار</span><h1><?php echo esc_html(get_the_title($page)); ?></h1><?php if(has_post_thumbnail($page)): ?><img class="aramis-intro-featured" src="<?php echo esc_url(get_the_post_thumbnail_url($page,'large')); ?>" alt="<?php echo esc_attr(get_post_meta(get_post_thumbnail_id($page->ID),'_wp_attachment_image_alt',true) ?: get_the_title($page)); ?>" /><?php endif; ?></header><div class="aramis-directory-content"><?php echo apply_filters('the_content',$page->post_content); ?></div></article>
  </div>
</main>
<?php wp_reset_postdata(); get_footer(); ?>
