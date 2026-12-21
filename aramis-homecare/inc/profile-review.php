<?php
/** Explicit, time-limited Aramis review; intentionally unrelated to legacy paid placement. */
if (!defined('ABSPATH')) exit;

function aramis_profile_review_date($value): string {
    if (!is_string($value)||!preg_match('/^(20[0-9]{2})-([0-9]{2})-([0-9]{2})$/D',$value,$m)) return '';
    return checkdate((int)$m[2],(int)$m[3],(int)$m[1])?$value:'';
}

function aramis_profile_review(int $id): array {
    $record=get_post_meta($id,'_aramis_periodic_review',true);
    $reviewed=aramis_profile_review_date(is_array($record)?($record['reviewed_on']??null):null);
    $through=aramis_profile_review_date(is_array($record)?($record['valid_through']??null):null);
    $today=wp_date('Y-m-d');
    $state='missing';
    $expires=0;
    $post=get_post($id);
    if ($reviewed!=='' && $through!=='') {
        if ($reviewed>$today || $through<$reviewed) $state='invalid';
        elseif ($through<$today) $state='expired';
        elseif (!$post || $post->post_type!=='aramis_profile' || $post->post_status!=='publish' || $post->post_password!=='' || aramis_profile_cooperation_ended($id)) $state='unavailable';
        else {
            $state='active';
            $expires=(new DateTimeImmutable($through,wp_timezone()))->modify('+1 day')->getTimestamp();
        }
    }
    return ['reviewed_on'=>$reviewed,'valid_through'=>$through,'state'=>$state,'expires'=>$expires];
}

function aramis_profile_review_date_label(string $value): string {
    if (class_exists('IntlDateFormatter')) {
        $zone=wp_timezone();
        $format=new IntlDateFormatter('fa_IR@calendar=persian',IntlDateFormatter::LONG,IntlDateFormatter::NONE,$zone,IntlDateFormatter::TRADITIONAL);
        $localized=$format->format(new DateTimeImmutable($value,$zone));
        if (is_string($localized)&&$localized!=='') return $localized;
    }
    return aramis_fa_num(str_replace('-','/',$value)).' میلادی';
}

function aramis_profile_review_reason(array $review): void {
    echo '<p class="aramis-profile-approval-explainer">آرامیس این پروفایل را بر اساس شاخص‌های داخلی خود به‌صورت دوره‌ای بررسی کرده است. این نشان مجوز رسمی، رتبه‌بندی یا تضمین نتیجهٔ درمان نیست.</p>';
    echo '<dl class="aramis-profile-approval-dates"><div><dt>آخرین بررسی</dt><dd><time datetime="'.esc_attr($review['reviewed_on']).'">'.esc_html(aramis_profile_review_date_label($review['reviewed_on'])).'</time></dd></div>';
    echo '<div><dt>معتبر تا پایان</dt><dd><time datetime="'.esc_attr($review['valid_through']).'">'.esc_html(aramis_profile_review_date_label($review['valid_through'])).'</time></dd></div></dl>';
}

function aramis_profile_review_badge(int $id,string $placement,array $review): void {
    if ($review['state']!=='active' || !$review['expires']) return;
    $detail='aramis-review-'.sanitize_key($placement).'-'.$id;
    $icon='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2.8 19 6v5.5c0 4.1-2.6 7.3-7 9.7-4.4-2.4-7-5.6-7-9.7V6l7-3.2z"/><path d="m8.6 11.6 2.25 2.25 4.55-4.55"/></svg>';
    $label='جزئیات بررسی دوره‌ای آرامیس';
    ?>
    <div class="aramis-profile-approval" data-aramis-review-expires="<?php echo (int)$review['expires']; ?>" hidden>
      <button type="button" class="aramis-profile-approval-icon aramis-profile-approval-button" popovertarget="<?php echo esc_attr($detail); ?>" aria-label="<?php echo esc_attr($label); ?>"><?php echo $icon; ?></button>
      <div class="aramis-profile-approval-popover" id="<?php echo esc_attr($detail); ?>" popover="auto" role="dialog" aria-labelledby="<?php echo esc_attr($detail.'-title'); ?>">
        <div class="aramis-profile-approval-top"><strong id="<?php echo esc_attr($detail.'-title'); ?>">بررسی دوره‌ای آرامیس</strong><button type="button" popovertarget="<?php echo esc_attr($detail); ?>" popovertargetaction="hide" aria-label="بستن جزئیات">×</button></div>
        <?php aramis_profile_review_reason($review); ?>
      </div>
      <details class="aramis-profile-approval-fallback"><summary class="aramis-profile-approval-icon" aria-label="<?php echo esc_attr($label); ?>"><?php echo $icon; ?></summary>
        <div class="aramis-profile-approval-fallback-content"><?php aramis_profile_review_reason($review); ?></div>
      </details>
    </div>
    <?php
}

function aramis_profile_public_order(array $profiles): array {
    usort($profiles,static function (WP_Post $a,WP_Post $b): int {
        return ((int)$a->menu_order<=>(int)$b->menu_order)?:strcasecmp($a->post_title,$b->post_title)?:((int)$a->ID<=>(int)$b->ID);
    });
    return $profiles;
}

add_action('wp_enqueue_scripts',static function (): void {
    if (!(is_singular('aramis_profile')||is_post_type_archive('aramis_profile')||(is_front_page()&&aramis_get_option('show_profiles')))) return;
    $css='/assets/css/profile-approval.css';
    $js='/assets/js/profile-approval.js';
    wp_enqueue_style('aramis-profile-approval',get_template_directory_uri().$css,['aramis-style'],(string)filemtime(get_template_directory().$css));
    wp_enqueue_script('aramis-profile-approval',get_template_directory_uri().$js,[],(string)filemtime(get_template_directory().$js),true);
});

add_action('add_meta_boxes_aramis_profile',static function (WP_Post $post): void {
    if (!current_user_can('manage_options') || !current_user_can('edit_post',$post->ID)) return;
    add_meta_box('aramis-profile-periodic-review','بررسی دوره‌ای آرامیس','aramis_profile_review_metabox','aramis_profile','side','high');
});
function aramis_profile_review_metabox(WP_Post $post): void {
    $review=aramis_profile_review($post->ID);
    $labels=['active'=>'فعال؛ نشان در صفحهٔ عمومی نمایش داده می‌شود.','expired'=>'منقضی؛ نشان نمایش داده نمی‌شود.','missing'=>'بدون نشان؛ ثبت هر دو تاریخ الزامی است.','invalid'=>'تاریخ‌ها معتبر نیستند؛ نشان نمایش داده نمی‌شود.','unavailable'=>'پروفایل عمومی و فعال نیست؛ نشان نمایش داده نمی‌شود.'];
    wp_nonce_field('aramis_periodic_review_'.$post->ID,'aramis_periodic_review_nonce');
    echo '<p><strong>وضعیت: '.esc_html($labels[$review['state']]).'</strong></p>';
    echo '<p>پس از انجام بررسی داخلی، تاریخ بررسی و آخرین روز اعتبار را ثبت کنید. برای برداشتن نشان هر دو تاریخ را خالی کنید.</p>';
    foreach (['reviewed_on'=>'تاریخ آخرین بررسی','valid_through'=>'معتبر تا پایان روز'] as $key=>$label) {
        echo '<p><label for="aramis-review-'.esc_attr($key).'">'.esc_html($label).' (میلادی)</label><br><input type="date" dir="ltr" id="aramis-review-'.esc_attr($key).'" name="aramis_periodic_review['.esc_attr($key).']" min="2000-01-01" max="'.esc_attr($key==='reviewed_on'?wp_date('Y-m-d'):'2099-12-31').'" value="'.esc_attr($review[$key]).'"></p>';
    }
}
add_action('save_post_aramis_profile',static function (int $id): void {
    $nonce=$_POST['aramis_periodic_review_nonce']??null;
    $input=$_POST['aramis_periodic_review']??null;
    if (!is_string($nonce)||!wp_verify_nonce(wp_unslash($nonce),'aramis_periodic_review_'.$id)||
        !current_user_can('manage_options')||!current_user_can('edit_post',$id)||wp_is_post_autosave($id)||wp_is_post_revision($id)||
        !is_array($input)||!is_string($input['reviewed_on']??null)||!is_string($input['valid_through']??null)) return;
    $previous=get_post_meta($id,'_aramis_periodic_review',true);
    $review=['reviewed_on'=>aramis_profile_review_date(wp_unslash($input['reviewed_on'])),'valid_through'=>aramis_profile_review_date(wp_unslash($input['valid_through']))];
    if ($review['reviewed_on']==='' && $review['valid_through']==='') {
        if ($previous==='') return;
        delete_post_meta($id,'_aramis_periodic_review');
    } else {
        if ($previous===$review) return;
        update_post_meta($id,'_aramis_periodic_review',$review);
    }
    do_action('litespeed_purge_post',$id);
    do_action('litespeed_purge_url',home_url('/'));
    $archive=get_post_type_archive_link('aramis_profile');
    if ($archive) do_action('litespeed_purge_url',$archive);
},25);
