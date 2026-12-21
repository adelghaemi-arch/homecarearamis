<?php
/** Compact landing-page preview; directory filtering and editorial ordering happen upstream. */
if (!defined('ABSPATH')) exit;
$profiles=$args['profiles']??[];
if (!$profiles) return;

$archive=get_post_type_archive_link('aramis_profile');
$recruitment=get_page_by_path('join-care-team',OBJECT,'page');
$recruitment_url=$recruitment instanceof WP_Post
    && $recruitment->post_status==='publish'
    && $recruitment->post_password===''
    && get_page_template_slug($recruitment->ID)==='templates/join-care-team.php'
    ? get_permalink($recruitment) : '';
[$recruitment_phone]=aramis_recruitment_switchboard();
$member_count=count($profiles);
$kicker=trim(aramis_text('profiles_eyebrow'))?:'شبکهٔ درمان آرامیس';
$title=trim(aramis_text('profiles_title'))?:'با پزشکان، درمانگران و کلینیک‌های آرامیس آشنا شوید';
$intro=trim(aramis_text('profiles_sub'))?:'پروفایل‌ها را ببینید و با حوزهٔ فعالیت هر پزشک، درمانگر یا مرکز آشنا شوید.';
$browse=trim(aramis_text('profiles_view_all'))?:'مشاهدهٔ تیم درمان';
$rail_class=$member_count===1?' is-single':($member_count===2?' is-pair':($member_count===3?' is-trio':''));
$arrow='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M19 12H5m7 7-7-7 7-7"/></svg>';
?>
<section class="aramis-home-care" id="care-team" aria-labelledby="aramis-home-care-title">
  <div class="container">
    <div class="aramis-home-care-panel">
      <header class="aramis-home-care-head">
        <div>
          <p class="aramis-home-care-kicker"><span aria-hidden="true"></span><?php echo esc_html($kicker); ?></p>
          <h2 id="aramis-home-care-title"><?php echo esc_html($title); ?></h2>
          <p class="aramis-home-care-intro"><?php echo esc_html($intro); ?></p>
        </div>
        <?php if ($archive): ?>
          <a class="aramis-home-care-action" href="<?php echo esc_url($archive); ?>"><?php echo esc_html($browse); ?><?php echo $arrow; ?></a>
        <?php endif; ?>
      </header>

      <ul class="aramis-home-care-rail<?php echo esc_attr($rail_class); ?>" role="list">
        <?php foreach ($profiles as $profile):
            $id=(int)$profile->ID;
            $kind=aramis_profile_meta($id,'profile_type','doctor');
            $kind_label=$kind==='clinic'?'کلینیک / مرکز':($kind==='therapist'?'درمانگر':'پزشک');
            $name=trim(get_the_title($profile))?:$kind_label;
            $job=trim(aramis_profile_meta($id,'job_title'));
            $location=trim(aramis_profile_meta($id,'location'));
            $portrait=get_the_post_thumbnail($profile,'thumbnail',['class'=>'aramis-home-care-img','alt'=>'','loading'=>'lazy','decoding'=>'async','sizes'=>'(max-width: 39rem) 58px, 68px']);
            $review=aramis_profile_review($id);
            ?>
          <li<?php if ($review['state']==='active') echo ' class="has-aramis-approval"'; ?>>
            <article class="aramis-home-care-member">
              <span class="aramis-home-care-portrait<?php echo $kind==='clinic'?' is-clinic':''; ?>" aria-hidden="true">
                <?php if ($portrait): echo $portrait; else: ?>
                  <?php if ($kind==='clinic'): ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.55" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 20V8l7-4 7 4v12m-16 0h18m-11 0v-4h4v4m-2-12v5m-2.5-2.5h5"/></svg>
                  <?php else: ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.55" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="3.1"/><path d="M5 20v-1a4.5 4.5 0 0 1 4.5-4.5h5A4.5 4.5 0 0 1 19 19v1"/></svg>
                  <?php endif; ?>
                <?php endif; ?>
              </span>
              <div class="aramis-home-care-member-body">
                <div class="aramis-home-care-kind aramis-profile-role-line">
                  <span><?php echo esc_html($kind_label); ?></span>
                  <?php aramis_profile_review_badge((int)$id,'home',$review); ?>
                </div>
                <a class="aramis-home-care-name" href="<?php echo esc_url(get_permalink($profile)); ?>"><?php echo esc_html($name); ?></a>
                <?php if ($job!=='' || $location!==''): ?><span class="aramis-home-care-meta"><?php echo esc_html($job!==''?$job:$location); ?></span><?php endif; ?>
              </div>
              <span class="aramis-home-care-member-arrow" aria-hidden="true"><?php echo $arrow; ?></span>
            </article>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="aramis-home-care-partner">
        <div class="aramis-home-care-partner-copy">
          <strong>پزشک، درمانگر یا مدیر مرکز هستید؟</strong>
          <span><?php echo $recruitment_url?'با مسیر همکاری با آرامیس و معرفی خدمات‌تان آشنا شوید.':'پس از تماس، از منوی تلفنی گزینهٔ جذب و همکاری را انتخاب کنید.'; ?></span>
        </div>
        <a class="aramis-home-care-partner-link" href="<?php echo esc_url($recruitment_url?:$recruitment_phone,['https','http','tel']); ?>"><?php echo $recruitment_url?'درخواست همکاری':'تماس برای همکاری'; ?><?php echo $arrow; ?></a>
      </div>
    </div>
  </div>
</section>
