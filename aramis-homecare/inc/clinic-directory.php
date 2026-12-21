<?php
if (!defined('ABSPATH')) { exit; }

/** Clinics and care professionals directory, profile SEO, and patient-introduction links. */
require_once __DIR__ . '/profile-presentation.php';
add_action('init', function (): void {
    register_post_type('aramis_profile', [
        'labels' => [
            'name' => 'کلینیک‌ها و درمانگران', 'singular_name' => 'پروفایل',
            'add_new' => 'افزودن پروفایل', 'add_new_item' => 'افزودن کلینیک یا درمانگر',
            'edit_item' => 'ویرایش پروفایل', 'new_item' => 'پروفایل جدید', 'view_item' => 'مشاهده پروفایل',
            'search_items' => 'جستجوی پروفایل‌ها', 'not_found' => 'پروفایلی پیدا نشد',
            'all_items' => 'همه پروفایل‌ها', 'menu_name' => 'کلینیک‌ها و درمانگران',
        ],
        'public' => true, 'show_in_rest' => true, 'has_archive' => 'care-team',
        'rewrite' => ['slug' => 'care-team', 'with_front' => false],
        'menu_icon' => 'dashicons-id-alt', 'menu_position' => 25,
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
    ]);
    add_rewrite_rule('^introductions/([^/]+)/([^/]+)/?$', 'index.php?aramis_intro_profile=$matches[1]&aramis_intro_page=$matches[2]', 'top');
});
add_filter('query_vars', function (array $vars): array { $vars[]='aramis_intro_profile'; $vars[]='aramis_intro_page'; return $vars; });
add_action('init',function():void {
    if (get_option('aramis_profile_rewrite_version') !== '1') {
        flush_rewrite_rules(false);
        update_option('aramis_profile_rewrite_version','1',false);
    }
},99);
add_action('wp_enqueue_scripts',function():void {
    if (is_singular('aramis_profile') || is_post_type_archive('aramis_profile') || get_query_var('aramis_intro_profile')) {
        wp_enqueue_style('aramis-clinic-directory',get_template_directory_uri().'/assets/css/clinic-directory.css',['aramis-style'],(string) filemtime(get_template_directory().'/assets/css/clinic-directory.css'));
    }
});

function aramis_profile_fields(): array {
    return [
        'profile_type'=>['نوع پروفایل','select'], 'job_title'=>['عنوان تخصصی / نوع مرکز','text'],
        'location'=>['شهر و محدوده فعالیت','text'], 'geo_region'=>['استان/منطقه جغرافیایی برای GEO (اختیاری)','text'], 'address'=>['نشانی کامل','textarea'],
        'phone'=>['تلفن تماس','text'], 'direct_phone'=>['تلفن مستقیم (اختیاری)','text'], 'website'=>['وب‌سایت رسمی','url'],
        'instagram'=>['اینستاگرام','social_url'], 'telegram'=>['تلگرام','social_url'], 'linkedin'=>['لینکدین','social_url'],
        'youtube'=>['یوتیوب','social_url'], 'aparat'=>['آپارات','social_url'],
        'whatsapp_channel'=>['کانال واتس‌اپ','social_url'], 'bale'=>['بله','social_url'], 'eitaa'=>['ایتا','social_url'],
        'hero_image'=>['آدرس تصویر زمینه هیرو','image'], 'hero_label'=>['متن کوتاه روی هیرو','text'],
        'specialties'=>['تخصص‌ها / خدمات (هر خط یک مورد)','textarea'], 'credentials'=>['مدارک و اعتبار (هر خط یک مورد)','textarea'], 'team'=>['اعضای کلیدی تیم (هر خط: نام | سمت)','textarea'],
        'experience'=>['سابقه حرفه‌ای','text'], 'languages'=>['زبان‌ها','text'], 'rating'=>['امتیاز (از ۵)','rating'], 'rating_count'=>['تعداد دیدگاه‌ها','number'], 'hours'=>['ساعت فعالیت (هر خط یک مورد)','textarea'],
        'amenities'=>['امکانات (هر خط یک مورد)','textarea'], 'latitude'=>['عرض جغرافیایی','text'], 'longitude'=>['طول جغرافیایی','text'],
        'seo_title'=>['عنوان SEO سفارشی','text'], 'seo_description'=>['توضیحات SEO سفارشی','textarea'],
        'og_image'=>['تصویر شبکه‌های اجتماعی (در صورت خالی بودن تصویر شاخص)','image'],
        'sponsor'=>['حامی / اسپانسر','checkbox'], 'sponsor_priority'=>['اولویت اسپانسر (عدد بزرگ‌تر بالاتر)','number'],
        'profile_accent'=>['رنگ تأکیدی پروفایل (HEX)','color'], 'profile_font'=>['فونت پروفایل','select_font'],
    ];
}
add_action('add_meta_boxes', function (): void {
    add_meta_box('aramis-profile-details','اطلاعات حرفه‌ای، تماس، SEO و نمایش', 'aramis_profile_metabox', 'aramis_profile', 'normal', 'high');
});
function aramis_profile_metabox(WP_Post $post): void {
    wp_nonce_field('aramis_profile_save','aramis_profile_nonce');
    echo '<p class="description">نامک انگلیسی را در بخش «نامک» تنظیم کنید. تصویر شاخص، عکس پروفایل است؛ تصویر هیرو جداگانه قابل انتخاب است. پروفایل فقط پس از انتشار عمومی می‌شود.</p><div class="aramis-profile-admin-grid">';
    foreach (aramis_profile_fields() as $key=>$def) {
        [$label,$type]=$def; $value=get_post_meta($post->ID,'_aramis_'.$key,true); $id='aramis-profile-'.$key;
        echo '<div class="aramis-profile-admin-field"><label for="'.esc_attr($id).'">'.esc_html($label).'</label>';
        if ($key==='profile_type') {
            echo '<select id="'.esc_attr($id).'" name="aramis_profile['.esc_attr($key).']">';
            foreach (['doctor'=>'پزشک','therapist'=>'درمانگر','clinic'=>'کلینیک / مرکز درمانی'] as $v=>$t) echo '<option value="'.esc_attr($v).'" '.selected($value?:'doctor',$v,false).'>'.esc_html($t).'</option>';
            echo '</select>';
        } elseif ($type==='select_font') {
            echo '<select id="'.esc_attr($id).'" name="aramis_profile['.esc_attr($key).']"><option value="inherit">فونت پوسته</option><option value="Vazirmatn" '.selected($value,'Vazirmatn',false).'>وزیرمتن</option><option value="system-ui" '.selected($value,'system-ui',false).'>فونت پیش‌فرض دستگاه</option></select>';
        } elseif ($type==='checkbox') {
            echo '<label class="aramis-profile-check"><input type="checkbox" id="'.esc_attr($id).'" name="aramis_profile['.esc_attr($key).']" value="1" '.checked((bool)$value,true,false).'> نشان‌گذاری به‌عنوان حامی</label>';
        } elseif ($type==='image') {
            echo '<div class="aramis-profile-image-control"><input class="widefat" type="url" id="'.esc_attr($id).'" name="aramis_profile['.esc_attr($key).']" value="'.esc_attr($value).'"/><button type="button" class="button aramis-profile-media">انتخاب تصویر</button></div>';
        } elseif ($type==='textarea') {
            echo '<textarea rows="4" id="'.esc_attr($id).'" name="aramis_profile['.esc_attr($key).']">'.esc_textarea($value).'</textarea>';
        } elseif ($type==='color') {
            echo '<input type="text" class="regular-text" placeholder="#367d70" id="'.esc_attr($id).'" name="aramis_profile['.esc_attr($key).']" value="'.esc_attr($value).'">';
        } elseif ($type==='rating') {
            echo '<input type="number" min="0" max="5" step="0.1" id="'.esc_attr($id).'" name="aramis_profile['.esc_attr($key).']" value="'.esc_attr($value).'">';
        } else {
            echo '<input type="'.esc_attr($type==='number'?'number':(($type==='url'||$type==='social_url')?'url':'text')).'" '.($type==='number'?'min="0" step="1"':''). ' id="'.esc_attr($id).'" name="aramis_profile['.esc_attr($key).']" value="'.esc_attr($value).'">';
        }
        echo '</div>';
    }
    echo '</div><p class="description">ترتیب کلی را از «ترتیب» در جعبه ویژگی‌های برگه تنظیم کنید؛ حامی‌ها ابتدا و سپس بر اساس اولویت اسپانسر مرتب می‌شوند. نامک پروفایل و برگه بهتر است انگلیسی باشد.</p>';
    aramis_profile_timeline_controls((int) $post->ID,'work_timeline','خط زمانی سوابق کاری');
    aramis_profile_timeline_controls((int) $post->ID,'credentials_timeline','خط زمانی مدارک و اعتبار حرفه‌ای');
    echo '<input type="hidden" name="aramis_profile_timeline_present" value="1">';
    echo '<p class="description">برای شبکه‌های اجتماعی از نشانی HTTPS همان پلتفرم استفاده کنید. برای واتس‌اپ فقط نشانی کانال پذیرفته می‌شود.</p>';
    $pages = aramis_profile_related_page_choices();
    echo '<hr><h3>وضعیت همکاری</h3><p><label><input type="checkbox" name="aramis_profile_cooperation_ended" value="1" ' . checked(aramis_profile_cooperation_ended($post->ID), true, false) . '> پایان همکاری</label></p><p class="description">اگر پروفایل منتشرشده باشد، همان نشانی با پیام پایان همکاری باقی می‌ماند؛ از فهرست همکاران فعال و معرفی بیمار خارج می‌شود. وضعیت انتشار تغییر نمی‌کند.</p>';
    echo '<input type="hidden" name="aramis_profile_directory_present" value="1">';
    if (aramis_profile_cooperation_ended($post->ID)) return;
    echo '<hr><h3>ساخت لینک اختصاصی معرفی بیمار</h3><p>این آدرس، خلاصه این پروفایل را بالای محتوای برگه انتخابی نمایش می‌دهد.</p><div class="aramis-profile-link-builder"><select id="aramis-intro-page"><option value="">یک برگه یا مقاله انتخاب کنید…</option>';
    foreach($pages as $page) echo '<option value="'.esc_url(aramis_profile_intro_url($post->ID,$page->ID)).'">'.esc_html($page->post_title).' ('.esc_html($page->post_name).')</option>';
    echo '</select><input type="url" readonly id="aramis-intro-url" value=""><button type="button" class="button" id="aramis-intro-copy">کپی لینک</button></div>';
}
add_action('save_post_aramis_profile', function (int $post_id): void {
    if (!isset($_POST['aramis_profile_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['aramis_profile_nonce'])),'aramis_profile_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE || !current_user_can('edit_post',$post_id)) return;
    $input=isset($_POST['aramis_profile']) && is_array($_POST['aramis_profile']) ? wp_unslash($_POST['aramis_profile']) : [];
    foreach (aramis_profile_fields() as $key=>$def) {
        [$label,$type]=$def; $raw=$input[$key]??'';
        if ($type==='checkbox') { update_post_meta($post_id,'_aramis_'.$key, empty($raw)?0:1); continue; }
        if ($type==='textarea') $value=sanitize_textarea_field((string)$raw);
        elseif ($type==='social_url') {
            if (!is_scalar($raw)) continue;
            $value=aramis_profile_social_url($key,(string) $raw);
            if ($value==='' && trim((string) $raw)!=='') { aramis_profile_mark_input_warning(); continue; }
        }
        elseif ($type==='url' || $type==='image') $value=esc_url_raw((string)$raw);
        elseif ($type==='number') $value=max(0,(int)$raw);
        elseif ($type==='rating') { $value=is_numeric($raw)?number_format(max(0,min(5,(float)$raw)),1,'.',''):''; }
        elseif ($type==='color') { $value=sanitize_hex_color((string)$raw); if (!$value) $value=''; }
        elseif ($key==='profile_type') { $value=sanitize_key((string)$raw); if (!in_array($value,['doctor','therapist','clinic'],true)) $value='doctor'; }
        elseif ($key==='profile_font') { $value=in_array($raw,['inherit','Vazirmatn','system-ui'],true)?$raw:'inherit'; }
        else $value=sanitize_text_field((string)$raw);
        if ($value==='') delete_post_meta($post_id,'_aramis_'.$key); else update_post_meta($post_id,'_aramis_'.$key,$value);
    }
    if (($_POST['aramis_profile_timeline_present'] ?? null) === '1' && isset($_POST['aramis_profile_timeline_section']) && is_array($_POST['aramis_profile_timeline_section']) && (!isset($_POST['aramis_profile_timeline']) || is_array($_POST['aramis_profile_timeline']))) {
        $all = wp_unslash($_POST['aramis_profile_timeline'] ?? []);
        foreach (['work_timeline','credentials_timeline'] as $timeline_key) {
            if (($_POST['aramis_profile_timeline_section'][$timeline_key] ?? null) !== '1') continue;
            $input = $all[$timeline_key] ?? [];
            if (!is_array($input)) { aramis_profile_mark_input_warning(); continue; }
            $requested = array_filter(array_slice($input,0,12), static function ($row): bool {
                if (!is_array($row)) return true;
                foreach (['title','organization','year','from_year','to_year','ongoing'] as $key) if (array_key_exists($key,$row) && (!is_scalar($row[$key]) || trim((string) $row[$key])!=='')) return true;
                return false;
            });
            $normalized = aramis_profile_timeline_rows($input,$timeline_key);
            if (count($requested)!==count($normalized)) { aramis_profile_mark_input_warning(); continue; }
            $order=is_array($_POST['aramis_profile_timeline_order']??null)?($_POST['aramis_profile_timeline_order'][$timeline_key]??null):null;
            aramis_profile_timeline_store($post_id,$timeline_key,$normalized,$order==='1'?true:null);
        }
    }
    if (isset($_POST['aramis_profile_directory_present'])) {
        $was_ended = aramis_profile_cooperation_ended($post_id);
        $ended = isset($_POST['aramis_profile_cooperation_ended']) && $_POST['aramis_profile_cooperation_ended'] === '1';
        if ($ended) update_post_meta($post_id, '_aramis_cooperation_ended', '1');
        else delete_post_meta($post_id, '_aramis_cooperation_ended');
        do_action('litespeed_purge_post', $post_id);
        do_action('litespeed_purge_url', home_url('/'));
        $archive_url = get_post_type_archive_link('aramis_profile');
        if ($archive_url) do_action('litespeed_purge_url', $archive_url);
        // Old combined links must not serve a cached affiliation after cooperation ends.
        $was_public = get_post_status($post_id) === 'publish';
        if ($was_ended !== $ended && $was_public) do_action('litespeed_purge_all');
    }
    delete_post_meta($post_id,'_aramis_ai_seo_score');
},10);
add_action('save_post_aramis_profile',function(int $post_id,WP_Post $post,bool $update):void {
    if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id) || !current_user_can('edit_post',$post_id)) return;
    if (preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/i',$post->post_name)) return;
    $kind=aramis_profile_meta($post_id,'profile_type','doctor'); $prefix=$kind==='clinic'?'clinic':($kind==='therapist'?'therapist':'doctor');
    wp_update_post(['ID'=>$post_id,'post_name'=>$prefix.'-'.$post_id]);
},20,3);
add_action('enqueue_block_editor_assets', function (): void {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'aramis_profile') return;

    $hint = 'دربارهٔ پروفایل: در ویرایشگر اصلی متن معرفی را بنویسید. برای افزودن عکس میان متن، «+» را بزنید و بلوک «تصویر» یا «گالری» را انتخاب کنید. این عکس‌ها مستقل از تصویر شاخص و جلد هستند.';
    wp_register_script('aramis-profile-about-editor', false, ['wp-dom-ready', 'wp-notices'], ARAMIS_THEME_VERSION, true);
    wp_enqueue_script('aramis-profile-about-editor');
    wp_add_inline_script('aramis-profile-about-editor', 'wp.domReady(function(){wp.data.dispatch("core/notices").createInfoNotice(' . wp_json_encode($hint) . ',{id:"aramis-profile-about-help"});});', 'after');
}, 20);

add_action('edit_form_after_title', function (WP_Post $post): void {
    if ($post->post_type !== 'aramis_profile') return;
    echo '<p class="description">' . esc_html('دربارهٔ پروفایل: متن معرفی را در ویرایشگر زیر بنویسید. برای قرار دادن عکس میان متن، نشانگر را در جای دلخواه بگذارید و «افزودن پرونده چندرسانه‌ای» را بزنید.') . '</p>';
});

add_action('admin_enqueue_scripts',function(string $hook):void {
    if (!in_array($hook,['post.php','post-new.php'],true)) return;
    $screen=get_current_screen(); if (!$screen || $screen->post_type!=='aramis_profile') return;
    wp_enqueue_media(); wp_enqueue_script('aramis-profile-admin',get_template_directory_uri().'/assets/js/profile-admin.js',['jquery'],(string) filemtime(get_template_directory().'/assets/js/profile-admin.js'),true);
    wp_register_style('aramis-profile-admin-style',false,[],ARAMIS_THEME_VERSION); wp_enqueue_style('aramis-profile-admin-style');
    wp_add_inline_style('aramis-profile-admin-style', '.aramis-profile-admin-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.aramis-profile-admin-field{padding:12px;border:1px solid #dcdcde;border-radius:8px;background:#fff}.aramis-profile-admin-field>label{display:block;font-weight:600;margin-bottom:7px}.aramis-profile-admin-field input:not([type=checkbox]),.aramis-profile-admin-field select,.aramis-profile-admin-field textarea{width:100%}.aramis-profile-image-control{display:flex;gap:8px}.aramis-profile-image-control input{flex:1}.aramis-profile-check{font-weight:400!important}.aramis-profile-link-builder{display:flex;gap:8px;max-width:900px}.aramis-profile-link-builder select,.aramis-profile-link-builder input{flex:1;min-width:0}@media(max-width:782px){.aramis-profile-admin-grid{grid-template-columns:1fr}.aramis-profile-link-builder{flex-wrap:wrap}.aramis-profile-link-builder>*{flex-basis:100%}}.aramis-profile-timeline-admin{margin:1rem 0;padding:.8rem;border:1px solid #dfe9e3;border-radius:10px;background:#fcfdfc}.aramis-profile-timeline-admin legend{padding-inline:.4rem;font-size:1.1em;color:#294941}.aramis-profile-timeline-admin>p{margin:.05rem 0 .7rem}.aramis-profile-timeline-admin details{margin:.4rem 0;border:1px solid #e3ebe5;border-radius:7px;background:#fff}.aramis-profile-timeline-admin summary{cursor:pointer;padding:.55rem .65rem;color:#35564d;font-weight:650}.aramis-profile-timeline-admin summary:focus-visible{outline:2px solid #357d67;outline-offset:1px}.aramis-profile-timeline-admin details[open] summary{background:#eff6f2;border-radius:7px 7px 0 0}.aramis-profile-timeline-admin .aramis-profile-admin-grid{gap:.55rem .8rem;padding:.7rem}.aramis-profile-timeline-admin label{display:grid;gap:.25rem;font-weight:550;min-inline-size:0}.aramis-profile-timeline-admin input,.aramis-profile-timeline-admin select{width:100%;max-inline-size:100%;min-block-size:32px}.aramis-timeline-mode{grid-column:1/-1}.aramis-timeline-mode select{max-inline-size:18rem}.aramis-profile-timeline-admin .aramis-timeline-ongoing{display:flex;align-items:center;gap:.45rem;grid-column:1/-1}.aramis-profile-timeline-admin .aramis-timeline-ongoing input{width:1rem;min-block-size:0}.aramis-timeline-row-actions{flex-wrap:wrap}.aramis-timeline-group-actions,.aramis-timeline-row-actions{display:flex;align-items:center;gap:12px;padding:.55rem .65rem}.aramis-timeline-group-actions{padding-inline:0}.aramis-timeline-row-actions{padding-block-start:0}.aramis-timeline-empty{padding:.5rem .65rem;background:#f1f5f2;color:#43594f;border-radius:6px}.aramis-profile-timeline-admin :is(button,input):focus-visible{outline:2px solid #357d67;outline-offset:2px}.aramis-profile-timeline-admin [hidden]{display:none!important}');
});

add_filter('manage_aramis_profile_posts_columns',function(array $columns):array {
    $columns['aramis_profile_type']='نوع پروفایل'; $columns['aramis_sponsor']='حامی'; $columns['aramis_sponsor_priority']='اولویت';
    return $columns;
});
add_action('manage_aramis_profile_posts_custom_column',function(string $column,int $post_id):void {
    if($column==='aramis_profile_type') { $type=aramis_profile_meta($post_id,'profile_type','doctor'); echo esc_html($type==='clinic'?'کلینیک / مرکز':($type==='therapist'?'درمانگر':'پزشک')); }
    elseif($column==='aramis_sponsor') echo get_post_meta($post_id,'_aramis_sponsor',true)?'✓':'—';
    elseif($column==='aramis_sponsor_priority') echo esc_html((string)(int)get_post_meta($post_id,'_aramis_sponsor_priority',true));
},10,2);
function aramis_profile_meta(int $id,string $key,string $default=''): string { return (string)(get_post_meta($id,'_aramis_'.$key,true) ?: $default); }
function aramis_profile_lines(int $id,string $key): array { return array_values(array_filter(array_map('trim',preg_split('/\r\n|\r|\n/',aramis_profile_meta($id,$key))))); }
function aramis_profile_intro_url(int $profile_id,int $page_id): string { $profile_slug=get_post_field('post_name',$profile_id); $page_slug=rawurldecode((string)get_post_field('post_name',$page_id)); return home_url('/introductions/'.rawurlencode($profile_slug).'/'.rawurlencode($page_slug).'/'); }
function aramis_profile_query(array $args=[]): array {
    $defaults = [
        'post_type' => 'aramis_profile', 'post_status' => 'publish', 'has_password' => false,
        'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC',
        'meta_query' => ['relation' => 'OR',
            ['key' => '_aramis_cooperation_ended', 'compare' => 'NOT EXISTS'],
            ['key' => '_aramis_cooperation_ended', 'value' => '1', 'compare' => '!='],
        ],
    ];
    return get_posts(array_merge($defaults,$args));
}

function aramis_profile_cooperation_ended(int $id): bool {
    return get_post_meta($id, '_aramis_cooperation_ended', true) === '1';
}

function aramis_profile_can_intro($profile, $page): bool {
    return $profile instanceof WP_Post && $profile->post_type === 'aramis_profile'
        && $profile->post_status === 'publish' && $profile->post_password === ''
        && !aramis_profile_cooperation_ended($profile->ID)
        && $page instanceof WP_Post && in_array($page->post_type, ['page', 'post'], true)
        && $page->post_status === 'publish' && $page->post_password === '';
}

function aramis_profile_is_related_page($page): bool {
    if (!$page instanceof WP_Post || $page->post_type !== 'page'
        || $page->post_status !== 'publish' || $page->post_password !== '') {
        return false;
    }
    $url = untrailingslashit((string) get_permalink($page));
    // Known legacy redirects are not canonical service landing pages.
    foreach (['/home-icu/', '/home-lab-tests/', '/https-homecarearamis-com-psychology-consultation/'] as $old_path) {
        if ($url === untrailingslashit(home_url($old_path))) return false;
    }
    return $url !== '';
}

function aramis_profile_resolve_related_pages(array $ids): array {
    $pages = [];
    foreach (array_slice($ids, 0, 12) as $raw) {
        if (!is_scalar($raw) || !preg_match('/^[0-9]+$/D', (string) $raw)) continue;
        $id = (int) $raw;
        if ($id < 1 || isset($pages[$id])) continue;
        $page = get_post($id);
        if (aramis_profile_is_related_page($page)) $pages[$id] = $page;
    }
    return $pages;
}

function aramis_profile_related_pages(int $id): array {
    $stored = get_post_meta($id, '_aramis_related_page_ids', true);
    return is_array($stored) ? aramis_profile_resolve_related_pages($stored) : [];
}

function aramis_profile_related_page_choices(): array {
    $results = get_posts([
        'post_type' => 'page', 'post_status' => 'publish', 'has_password' => false,
        'posts_per_page' => 150, 'orderby' => 'title', 'order' => 'ASC',
    ]);
    $pages = [];
    foreach ($results as $page) if (aramis_profile_is_related_page($page)) $pages[$page->ID] = $page;
    return $pages;
}

function aramis_profile_render_related_pages(int $id): void {
    $pages = aramis_activity_profile_pages($id);
    if (!$pages) return;
    $render_items = static function (array $items): void {
        echo '<ul class="aramis-directory-related-list">';
        foreach ($items as $item) {
            echo '<li><a href="' . esc_url(get_permalink($item)) . '">' . esc_html(get_the_title($item)) . '</a></li>';
        }
        echo '</ul>';
    };
    echo '<section class="aramis-directory-card aramis-directory-related" aria-labelledby="aramis-profile-related-heading"><h2 id="aramis-profile-related-heading">برگه‌های مرتبط</h2>';
    $render_items(array_slice($pages, 0, 4));
    if (count($pages) > 4) {
        echo '<details><summary>برگه‌های بیشتر</summary>';
        $render_items(array_slice($pages, 4));
        echo '</details>';
    }
    echo '</section>';
}

add_filter('wp_robots', static function (array $robots): array {
    if (is_singular('aramis_profile') && aramis_profile_cooperation_ended((int) get_queried_object_id())) {
        unset($robots['index']);
        $robots['noindex'] = true;
    }
    return $robots;
});
add_action('template_redirect', static function (): void {
    if (is_singular('aramis_profile') && aramis_profile_cooperation_ended((int) get_queried_object_id())) {
        header('X-Robots-Tag: noindex, follow', true);
    }
}, 0);

add_action('template_redirect',function():void {
    $profile_slug=get_query_var('aramis_intro_profile'); $page_slug=get_query_var('aramis_intro_page');
    if (!$profile_slug || !$page_slug) return;
    $profile=get_page_by_path(sanitize_title($profile_slug),OBJECT,'aramis_profile');
    $page=get_page_by_path(sanitize_title($page_slug),OBJECT,['page','post']);
    if (!aramis_profile_can_intro($profile, $page)) { global $wp_query; $wp_query->set_404(); status_header(404); nocache_headers(); include get_404_template(); exit; }
    global $aramis_intro_profile_post,$aramis_intro_content_post,$wp_query,$post;
    $aramis_intro_profile_post=$profile; $aramis_intro_content_post=$page; $post=$page;
    if ($wp_query instanceof WP_Query) {
        $wp_query->is_404=false; $wp_query->is_singular=true; $wp_query->is_page=$page->post_type==='page'; $wp_query->is_single=$page->post_type==='post';
        $wp_query->queried_object=$page; $wp_query->queried_object_id=$page->ID; $wp_query->post=$page; $wp_query->posts=[$page]; $wp_query->post_count=1; $wp_query->found_posts=1;
    }
    setup_postdata($page); remove_action('wp_head','rel_canonical');
    status_header(200);
    // All profile/content combinations are share links, not independent search landing pages.
    header('X-Robots-Tag: noindex, follow', true);
    include get_template_directory().'/template-parts/profile-introduction.php';
    exit;
},1);

add_action('wp_head',function():void {
    if (is_singular('aramis_profile')) remove_action('wp_head','rel_canonical');
},1);
add_action('wp_head',function():void {
    if (!is_singular('aramis_profile')) return;
    $id=get_queried_object_id();
    if (aramis_profile_cooperation_ended((int) $id) || post_password_required($id)) return; $title=aramis_profile_meta($id,'seo_title',get_the_title($id).' | '.aramis_profile_meta($id,'job_title','پروفایل درمانی'));
    $description=aramis_profile_meta($id,'seo_description',get_the_excerpt($id)); $image=aramis_profile_meta($id,'og_image',get_the_post_thumbnail_url($id,'large'));
    echo '<meta name="description" content="'.esc_attr(wp_strip_all_tags($description)).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url(get_permalink($id)).'">'."\n";
    echo '<meta property="og:type" content="profile">'."\n".'<meta property="og:title" content="'.esc_attr($title).'">'."\n".'<meta property="og:description" content="'.esc_attr(wp_strip_all_tags($description)).'">'."\n";
    if ($image) echo '<meta property="og:image" content="'.esc_url($image).'">'."\n";
    $type=aramis_profile_meta($id,'profile_type','doctor'); $schemaType=$type==='clinic'?'MedicalClinic':($type==='therapist'?'Person':'Physician');
    $schema=['@context'=>'https://schema.org','@type'=>$schemaType,'name'=>get_the_title($id),'url'=>get_permalink($id),'description'=>wp_strip_all_tags($description),'image'=>$image,'telephone'=>aramis_profile_meta($id,'phone'),'address'=>['@type'=>'PostalAddress','streetAddress'=>aramis_profile_meta($id,'address'),'addressLocality'=>aramis_profile_meta($id,'location'),'addressRegion'=>aramis_profile_meta($id,'geo_region'),'addressCountry'=>'IR']];
    $lat=aramis_profile_meta($id,'latitude'); $lng=aramis_profile_meta($id,'longitude'); if (is_numeric($lat)&&is_numeric($lng)) $schema['geo']=['@type'=>'GeoCoordinates','latitude'=>(float)$lat,'longitude'=>(float)$lng];
    $specialties=aramis_profile_lines($id,'specialties'); if($specialties)$schema['knowsAbout']=$specialties;
    $rating=(float)aramis_profile_meta($id,'rating'); $reviewCount=(int)aramis_profile_meta($id,'rating_count'); if($rating>0&&$reviewCount>0)$schema['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'bestRating'=>5,'ratingCount'=>$reviewCount];
    echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).'</script>'."\n";
},30);
add_filter('document_title_parts',function(array $parts):array { if (is_singular('aramis_profile')) { $id=get_queried_object_id(); $parts['title']=aramis_profile_meta($id,'seo_title',get_the_title($id)); } return $parts; });
add_filter('post_type_link',function(string $url,WP_Post $post):string { return $url; },10,2);
