<?php
/** Versioned, per-item editorial JSON. No changes touch the site-wide backup. */
if (!defined('ABSPATH')) exit;

const ARAMIS_CONTENT_JSON_MAX = 1048576;
function aramis_content_json_types(): array {
    return ['post'=>'نوشته / مقاله','page'=>'برگه','aramis_profile'=>'پروفایل پزشک یا مرکز','aramis_area'=>'منطقهٔ تحت پوشش'];
}
function aramis_content_json_site(): string { return untrailingslashit(home_url('/')); }
function aramis_content_json_fields(string $type): array {
    $fields=['title'=>'text','slug'=>'slug','excerpt'=>'textarea','content'=>'html','featured_image'=>'image'];
    $fields+=['seo_title'=>'text','meta_description'=>'textarea','focus_keyword'=>'text','related_keywords'=>'keywords','geo_summary'=>'textarea'];
    if ($type!=='aramis_profile') $fields+=['canonical_url'=>'canonical','robots_directive'=>'robots','og_title'=>'text','og_description'=>'textarea','geo_primary_service'=>'text','geo_target_area'=>'text','geo_entity_name'=>'text','geo_latitude'=>'latitude','geo_longitude'=>'longitude'];
    if ($type==='aramis_area') $fields['streets']='textarea';
    if ($type==='aramis_profile') $fields+=['profile_type'=>'profile_type','job_title'=>'text','location'=>'text','geo_region'=>'text','address'=>'textarea','phone'=>'text','website'=>'link','instagram'=>'social','telegram'=>'social','linkedin'=>'social','youtube'=>'social','aparat'=>'social','whatsapp_channel'=>'social','bale'=>'social','eitaa'=>'social','hero_image'=>'image_url','hero_label'=>'text','og_image'=>'image_url','specialties'=>'textarea','credentials'=>'textarea','team'=>'textarea','experience'=>'text','languages'=>'text','hours'=>'textarea','amenities'=>'textarea','latitude'=>'latitude','longitude'=>'longitude','work_timeline'=>'timeline','credentials_timeline'=>'timeline'];
    foreach (aramis_content_json_taxonomies() as $key=>$tax) if (is_object_in_taxonomy($type,$tax)) $fields[$key]='terms';
    if ($type==='page') $fields['activity_page_role']='activity_role';
    return $fields;
}
function aramis_content_json_taxonomies(): array { return ['categories'=>'category','tags'=>'post_tag','activities'=>'aramis_activity']; }
function aramis_content_json_core(): array { return ['title'=>'post_title','slug'=>'post_name','excerpt'=>'post_excerpt','content'=>'post_content']; }
function aramis_content_json_meta_key(string $type,string $key): string {
    return '_aramis_'.($type==='aramis_profile' && $key==='meta_description'?'seo_description':$key);
}
function aramis_content_json_fail(string $message,string $code='invalid_json'): WP_Error { return new WP_Error($code,$message); }
function aramis_content_json_target(int $id) {
    $p=$id?get_post($id):null;
    if (!$p || !isset(aramis_content_json_types()[$p->post_type]) || !in_array($p->post_status,['draft','pending','aramis_med_review','publish','future'],true) || $p->post_password!=='' || !current_user_can('edit_post',$id)) {
        return aramis_content_json_fail('محتوا در این ابزار قابل دسترسی نیست.','forbidden');
    }
    return $p;
}
function aramis_content_json_can_create(string $type): bool {
    $obj=get_post_type_object($type);
    return isset(aramis_content_json_types()[$type]) && $obj && current_user_can($obj->cap->create_posts);
}
function aramis_content_json_attachment(int $id,string $url=''): bool {
    $a=$id?get_post($id):null;
    if (!$a || $a->post_type!=='attachment' || !wp_attachment_is_image($id) || !current_user_can('read_post',$id)) return false;
    if ($a->post_parent && !current_user_can('read_post',$a->post_parent)) return false;
    $actual=(string) wp_get_attachment_url($id);
    return $actual!=='' && aramis_content_json_local_upload($actual) && ($url==='' || $actual===$url);
}
function aramis_content_json_local_upload(string $url): bool {
    $u=wp_parse_url($url);
    $base=wp_parse_url((string) (wp_get_upload_dir()['baseurl']??''));
    if (!is_array($u)||!is_array($base)||!isset($u['host'],$base['host'],$u['path'],$base['path'])) return false;
    if (isset($u['user'])||isset($u['pass'])||isset($u['fragment'])||isset($u['query'])) return false;
    $path=rawurldecode($u['path']);
    return in_array($u['scheme']??'',['http','https'],true) && ($u['scheme']??'')===($base['scheme']??'')
        && strtolower($u['host'])===strtolower($base['host']) && ($u['port']??null)===($base['port']??null)
        && strpos($path,'\\')===false && !preg_match('#(?:^|/)\.\.?(/|$)#',$path)
        && strpos($path,trailingslashit(rawurldecode($base['path'])))===0;
}
function aramis_content_json_json($value,bool $pretty=false): string {
    return (string) wp_json_encode($value,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|($pretty?JSON_PRETTY_PRINT:0));
}
function aramis_content_json_export(WP_Post $p): array {
    $type=$p->post_type;
    $core=aramis_content_json_core();
    $legacy=in_array($type,['post','page','aramis_area'],true)?(aramis_article_transfer_fields((int)$p->ID)['fields']??[]):[];
    $fields=[];
    foreach (aramis_content_json_fields($type) as $key=>$kind) {
        if (isset($core[$key])) { $fields[$key]=(string)$p->{$core[$key]}; continue; }
        if ($kind==='terms') {
            $terms=wp_get_object_terms($p->ID,aramis_content_json_taxonomies()[$key],['fields'=>'slugs']);
            $fields[$key]=!is_wp_error($terms)?array_values($terms):[];
            sort($fields[$key],SORT_STRING);
            if ($key==='activities' && !$fields[$key] && !get_post_meta($p->ID,'_aramis_activity_classification_reviewed',true)) unset($fields[$key]);
            continue;
        }
        if ($kind==='image') {
            $id=(int)get_post_thumbnail_id($p);
            if (!$id) $fields[$key]=null;
            elseif (aramis_content_json_attachment($id)) $fields[$key]=['id'=>$id,'url'=>(string)wp_get_attachment_url($id)];
            continue;
        }
        if ($kind==='timeline') { $fields[$key]=aramis_profile_timeline((int)$p->ID,$key,true); continue; }
        $v=get_post_meta($p->ID,aramis_content_json_meta_key($type,$key),true);
        if ($kind==='image_url' && is_string($v) && $v!=='') {
            $id=(int)attachment_url_to_postid($v);
            if (!aramis_content_json_attachment($id,$v)) continue;
        }
        $fields[$key]=$kind==='keywords'?(is_array($v)?array_values($v):[]):(is_scalar($v)?(string)$v:'');
        if (isset($legacy[$key]) && is_string($legacy[$key]) && $fields[$key]==='') $fields[$key]=$legacy[$key];
    }
    return ['format'=>'aramis-content','version'=>1,'site'=>aramis_content_json_site(),'post_type'=>$type,'fields'=>(object)$fields];
}
function aramis_content_json_snapshot(?WP_Post $p): string {
    return $p?hash('sha256',aramis_content_json_json([$p->post_status,$p->post_modified_gmt,aramis_content_json_export($p)])):'new';
}
function aramis_content_json_body(string $html,bool $site_match) {
    // WordPress static markup only: imported JSON must not invoke shortcode, embed or server-rendered blocks.
    global $shortcode_tags;
    if (($shortcode_tags && preg_match('/'.get_shortcode_regex().'/s',$html)) || (preg_match('#^\s*https?://[^\s<>]+\s*$#mi',$html)||preg_match('#<p(?:\s[^>]*)?>\s*https?://[^\s<>]+\s*</p>#i',$html))) {
        return aramis_content_json_fail('در متن JSON از لینک HTML استفاده کنید؛ اجرای شورت‌کد یا دریافت محتوای خارجی مجاز نیست.');
    }
    $todo=parse_blocks($html);
    if (!is_array($todo)) return aramis_content_json_fail('بلوک‌های بدنه معتبر نیستند.');
    $count=0;
    while ($todo) {
        $block=array_pop($todo);
        if (++$count>2000) return aramis_content_json_fail('تعداد بلوک‌های متن بیش از حد مجاز است.');
        if ($block['blockName']) {
            $registered=WP_Block_Type_Registry::get_instance()->get_registered($block['blockName']);
            // Some static editorial blocks have presentation callbacks in newer WordPress versions.
            $safe=['core/paragraph','core/heading','core/list','core/list-item','core/quote','core/pullquote','core/image','core/gallery','core/table','core/group','core/columns','core/column','core/cover','core/media-text','core/separator','core/spacer','core/buttons','core/button','core/details','core/code','core/preformatted','core/verse'];
            if (!$registered || !in_array($block['blockName'],$safe,true) || !empty($block['attrs']['metadata']['bindings'])) {
                return aramis_content_json_fail('این نوع بلوک یا اتصال داده در انتقال JSON مجاز نیست: '.$block['blockName']);
            }
            $attrs=$block['attrs']??[];
            if (in_array($block['blockName'],['core/image','core/gallery','core/cover','core/media-text'],true)) {
                foreach (array_merge(array_intersect_key($attrs,array_flip(['id','mediaId'])),(array)($attrs['ids']??[])) as $asset_id) {
                    if ($asset_id && (!$site_match || !is_numeric($asset_id) || !aramis_content_json_attachment((int)$asset_id))) {
                        return aramis_content_json_fail('شناسهٔ تصویرِ بلوک باید از کتابخانهٔ همین سایت باشد.');
                    }
                }
                foreach (['url','mediaUrl'] as $key) if (!empty($attrs[$key]) && (!$site_match || !is_string($attrs[$key]) || !aramis_content_json_local_upload($attrs[$key]))) return aramis_content_json_fail('نشانی تصویر بلوک باید متعلق به کتابخانهٔ همین سایت باشد.');
            }
        }
        foreach ($block['innerBlocks']??[] as $child) $todo[]=$child;
    }
    if (!class_exists('WP_HTML_Tag_Processor')) return aramis_content_json_fail('برای بررسی امن HTML، وردپرس باید به‌روز شود.');
    $clean=wp_kses_post($html);
    $tags=new WP_HTML_Tag_Processor($clean);
    while ($tags->next_tag()) {
        $tag=$tags->get_tag();
        $style=$tags->get_attribute('style');
        if (is_string($style) && preg_match_all('~url\(\s*["\']?([^)"\']+)["\']?\s*\)~i',$style,$styles)) {
            foreach ($styles[1] as $style_url) if (!$site_match || !aramis_content_json_local_upload(trim($style_url))) return aramis_content_json_fail('تصویر پس‌زمینه باید در رسانه‌های همین سایت باشد.');
        }
        if (in_array($tag,['IMG','SOURCE','VIDEO','AUDIO'],true)) {
            foreach (['src','poster','srcset'] as $attr) {
                $value=$tags->get_attribute($attr);
                if (!is_string($value)||$value==='') continue;
                $urls=$attr==='srcset'?array_map(static function ($entry) { return preg_split('/\s+/',trim($entry))[0]; },explode(',',$value)):[$value];
                foreach ($urls as $url) if (!$site_match || !aramis_content_json_local_upload($url)) return aramis_content_json_fail('رسانهٔ داخل متن باید در پوشهٔ رسانهٔ همین سایت باشد؛ ابتدا آن را در کتابخانهٔ وردپرس بارگذاری کنید.');
            }
        }
    }
    return $clean;
}
function aramis_content_json_terms(string $key,$value,string $type,bool $legacy) {
    $tax=aramis_content_json_taxonomies()[$key];
    $obj=get_taxonomy($tax);
    if (!$obj || !is_object_in_taxonomy($type,$tax) || !current_user_can($obj->cap->assign_terms)) return aramis_content_json_fail('اجازهٔ تغییر این دسته‌بندی را ندارید.','forbidden');
    if (!is_array($value)||count($value)>50) return aramis_content_json_fail('فهرست دسته‌بندی یا برچسب معتبر نیست: '.$key);
    $slugs=[];
    foreach ($value as $item) {
        if (!is_string($item)||$item===''||strlen($item)>200) return aramis_content_json_fail('نامک دسته‌بندی یا برچسب معتبر نیست: '.$key);
        $t=get_term_by($legacy?'name':'slug',$item,$tax);
        if (!$t || is_wp_error($t) || ($key==='activities' && !aramis_activity_leaf((int)$t->term_id))) return aramis_content_json_fail('فقط نامک موارد موجود و معتبر را وارد کنید: '.$item);
        $slugs[]=$t->slug;
    }
    $slugs=array_values(array_unique($slugs));
    sort($slugs,SORT_STRING);
    return $slugs;
}

function aramis_content_json_validate(string $raw,int $id) {
    if ($raw==='' || strlen($raw)>ARAMIS_CONTENT_JSON_MAX) return aramis_content_json_fail('اندازهٔ JSON باید حداکثر یک مگابایت باشد.');
    if (strncmp($raw,"\xEF\xBB\xBF",3)===0) $raw=substr($raw,3);
    try { $data=json_decode($raw,false,30,JSON_THROW_ON_ERROR); }
    catch (JsonException $error) { return aramis_content_json_fail('فایل یا متن، JSON معتبر و UTF-8 نیست.'); }
    if (!is_object($data) || !in_array($data->format??null,['aramis-content','aramis-article'],true) || ($data->version??null)!==1 || !is_object($data->fields??null) || !is_string($data->post_type??null)) return aramis_content_json_fail('قالب، نسخه یا نوع محتوا معتبر نیست.');
    $legacy=$data->format==='aramis-article';
    $allow=$legacy?['format','version','post_type','fields','exported_at']:['format','version','site','post_type','fields'];
    if (array_diff(array_keys(get_object_vars($data)),$allow)) return aramis_content_json_fail('کلید ناشناخته در سطح اصلی JSON.');
    $type=$data->post_type;
    if (!isset(aramis_content_json_types()[$type]) || ($legacy && !in_array($type,['post','page'],true))) return aramis_content_json_fail('نوع محتوا در این ابزار پشتیبانی نمی‌شود.');
    $p=$id?aramis_content_json_target($id):null;
    if (is_wp_error($p)) return $p;
    if ($p && $p->post_type!==$type) return aramis_content_json_fail('نوع JSON با نوع محتوای مقصد یکی نیست.');
    if (!$p && !aramis_content_json_can_create($type)) return aramis_content_json_fail('اجازهٔ ساخت این نوع محتوا را ندارید.','forbidden');
    if ($p && in_array($p->post_status,['publish','future'],true)) return aramis_content_json_fail('برای حفظ نسخهٔ منتشرشده یا زمان‌بندی‌شده، JSON را برای «پیش‌نویس تازه» وارد کنید و از مسیر بازبینی معمول پیش بروید.');
    $site_match=isset($data->site) && $data->site===aramis_content_json_site();
    if (isset($data->site) && !is_string($data->site)) return aramis_content_json_fail('مقدار site معتبر نیست.');
    $schema=aramis_content_json_fields($type);
    $prev=$p?get_object_vars(aramis_content_json_export($p)['fields']):[];
    $patch=[];
    foreach (get_object_vars($data->fields) as $key=>$v) {
        if (!isset($schema[$key])) return aramis_content_json_fail('فیلد برای این نوع محتوا مجاز نیست: '.$key);
        $kind=$schema[$key];
        if (array_key_exists($key,$prev) && aramis_content_json_json($v)===aramis_content_json_json($prev[$key])) continue;
        if ($kind==='terms') {
            $v=aramis_content_json_terms($key,$v??[],$type,$legacy);
            if (is_wp_error($v)) return $v;
        } elseif ($kind==='image') {
            if ($v!==null) {
                if (!is_object($v) || array_diff(array_keys(get_object_vars($v)),$legacy?['id','url','alt']:['id','url']) || !is_int($v->id??null) || !is_string($v->url??null) || (!$site_match && !$legacy) || !aramis_content_json_attachment($v->id,$v->url)) return aramis_content_json_fail('تصویر شاخص باید از کتابخانهٔ همین سایت و دارای شناسه و نشانی دقیق باشد.');
                $v=['id'=>$v->id,'url'=>$v->url];
            }
        } elseif ($kind==='keywords') {
            $v=$v??[];
            if (!is_array($v)||count($v)>30) return aramis_content_json_fail('حداکثر ۳۰ عبارت مرتبط مجاز است.');
            foreach ($v as $word) if (!is_string($word)||strlen($word)>300||sanitize_text_field($word)==='') return aramis_content_json_fail('مقدار related_keywords باید فهرست عبارت‌های متنی باشد.');
            $v=array_values(array_unique(array_map('sanitize_text_field',$v)));
        } elseif ($kind==='timeline') {
            $v=$v??[];
            if (!is_array($v)||count($v)>12) return aramis_content_json_fail('خط زمانی حداکثر ۱۲ ردیف دارد.');
            $rows=[];
            foreach ($v as $row) {
                if (!is_object($row)||array_diff(array_keys(get_object_vars($row)),['title','organization','year','from_year','to_year','ongoing'])) return aramis_content_json_fail('ردیف خط زمانی شامل عنوان، سازمان و یک سال شمسی یا یک بازهٔ شمسی است.');
                foreach (get_object_vars($row) as $part=>$text) {
                    if ($part==='ongoing' ? $text!==true : ($text!==null && (!is_string($text)||strlen($text)>600))) return aramis_content_json_fail('فیلد خط زمانی معتبر نیست: '.$part);
                }
                $rows[]=array_map(static function ($val) { return $val??''; },get_object_vars($row));
            }
            $v=aramis_profile_timeline_rows($rows,$key);
            if (count($v)!==count($rows)) return aramis_content_json_fail('دورهٔ ردیف معتبر نیست: یک سال، بازهٔ آغاز و پایان، یا سال آغاز همراه با تا کنون را وارد کنید.');
        } else {
            if ($v===null) $v='';
            if (!is_string($v) || strlen($v)>($kind==='html'?786432:8192)) return aramis_content_json_fail('این فیلد باید رشتهٔ متنی با طول مجاز باشد: '.$key);
            if ($kind==='html') {
                $v=aramis_content_json_body($v,$site_match||$legacy);
                if (is_wp_error($v)) return $v;
            } elseif ($kind==='slug') {
                if ($v!=='' && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$v)) return aramis_content_json_fail('نامک باید لاتین کوچک و با خط تیره باشد؛ مقدار خالی یعنی نامک خودکار وردپرس.');
            } elseif ($kind==='robots') {
                if (!in_array($v,['','index,follow','noindex,follow','index,nofollow','noindex,nofollow'],true)) return aramis_content_json_fail('دستور robots معتبر نیست.');
            } elseif ($kind==='latitude'||$kind==='longitude') {
                $max=$kind==='latitude'?90:180;
                if ($v!=='' && (!is_numeric($v)||abs((float)$v)>$max)) return aramis_content_json_fail('مختصات GEO معتبر نیست.');
                if ($v!=='') $v=(string)(float)$v;
            } elseif ($kind==='canonical'||$kind==='link') {
                if ($v!=='' && (!filter_var($v,FILTER_VALIDATE_URL)||!in_array(wp_parse_url($v,PHP_URL_SCHEME),$kind==='canonical'?['https']:['http','https'],true)||wp_parse_url($v,PHP_URL_USER))) return aramis_content_json_fail('نشانی فیلد معتبر یا از نوع مجاز نیست: '.$key);
                $v=esc_url_raw($v);
            } elseif ($kind==='image_url') {
                if ($v!=='' && (!$site_match||!aramis_content_json_attachment((int)attachment_url_to_postid($v),$v))) return aramis_content_json_fail('عکس پروفایل باید از کتابخانهٔ رسانهٔ همین سایت باشد: '.$key);
            } elseif ($kind==='social') {
                if ($v!=='' && aramis_profile_social_url($key,$v)==='') return aramis_content_json_fail('پیوند شبکهٔ اجتماعی معتبر نیست: '.$key);
                $v=aramis_profile_social_url($key,$v);
            } elseif ($kind==='profile_type'||$kind==='activity_role') {
                if (!in_array($v,$kind==='profile_type'?['','doctor','therapist','clinic']:['','guide','service'],true)) return aramis_content_json_fail('گزینهٔ فیلد معتبر نیست: '.$key);
            } else {
                $v=$kind==='textarea'?sanitize_textarea_field($v):sanitize_text_field($v);
            }
        }
        if (!array_key_exists($key,$prev) || aramis_content_json_json($v)!==aramis_content_json_json($prev[$key])) $patch[$key]=$v;
    }
    foreach ([['geo_latitude','geo_longitude'],['latitude','longitude']] as [$lat,$lon]) {
        if (!array_key_exists($lat,$patch) && !array_key_exists($lon,$patch)) continue;
        if ((($patch[$lat]??$prev[$lat]??'')==='') !== (($patch[$lon]??$prev[$lon]??'')==='')) return aramis_content_json_fail('عرض و طول جغرافیایی باید با هم ثبت یا هر دو خالی شوند.');
    }
    if (!$p && trim($patch['title']??'')==='') return aramis_content_json_fail('پیش‌نویس تازه باید عنوان داشته باشد.');
    if (!$patch) return aramis_content_json_fail('تغییری برای ذخیره نیست.');
    $slug_conflict=false;
    if (!empty($patch['slug'])) {
        $other=get_posts(['post_type'=>$type,'post_status'=>['publish','future'],'name'=>$patch['slug'],'post__not_in'=>$id?[$id]:[],'numberposts'=>1,'fields'=>'ids','no_found_rows'=>true,'suppress_filters'=>true]);
        $slug_conflict=(bool)$other;
    }
    return ['post_id'=>$id,'post_type'=>$type,'base'=>aramis_content_json_snapshot($p),'patch'=>$patch,'raw'=>$raw,'before'=>array_intersect_key($prev,$patch),'slug_conflict'=>$slug_conflict];
}
function aramis_content_json_set_meta(int $id,string $key,$value): void {
    if ($value===''||$value===[]||$value===null) delete_post_meta($id,$key);
    else update_post_meta($id,$key,wp_slash($value));
}
function aramis_content_json_sync(int $id,string $key,string $v): void {
    $known=['seo_title'=>['_yoast_wpseo_title','rank_math_title'],'meta_description'=>['_yoast_wpseo_metadesc','rank_math_description'],'focus_keyword'=>['_yoast_wpseo_focuskw','rank_math_focus_keyword'],'canonical_url'=>['_yoast_wpseo_canonical','rank_math_canonical_url'],'og_title'=>['_yoast_wpseo_opengraph-title','rank_math_facebook_title'],'og_description'=>['_yoast_wpseo_opengraph-description','rank_math_facebook_description']];
    if (isset($known[$key])) {
        if (defined('WPSEO_VERSION') || $v==='') aramis_content_json_set_meta($id,$known[$key][0],$v);
        if (defined('RANK_MATH_VERSION') || $v==='') aramis_content_json_set_meta($id,$known[$key][1],$v);
    } elseif ($key==='robots_directive') {
        $noindex=strpos($v,'noindex')===0;
        $nofollow=strpos($v,'nofollow')!==false;
        if (defined('WPSEO_VERSION') || $v==='') {
            aramis_content_json_set_meta($id,'_yoast_wpseo_meta-robots-noindex',$v===''?'':($noindex?'1':'0'));
            aramis_content_json_set_meta($id,'_yoast_wpseo_meta-robots-nofollow',$v===''?'':($nofollow?'1':'0'));
        }
        if (defined('RANK_MATH_VERSION') || $v==='') aramis_content_json_set_meta($id,'rank_math_robots',array_values(array_filter([$noindex?'noindex':'',$nofollow?'nofollow':''])));
    }
}
function aramis_content_json_write(array $plan) {
    $id=(int)$plan['post_id'];
    $type=$plan['post_type'];
    $core=aramis_content_json_core();
    $rules=aramis_content_json_fields($type);
    $fields=$plan['patch'];
    $update=$id?['ID'=>$id]:['post_type'=>$type,'post_status'=>'draft'];
    foreach ($core as $key=>$native) if (array_key_exists($key,$fields)) $update[$native]=$fields[$key];
    $id=$id?wp_update_post(wp_slash($update),true):wp_insert_post(wp_slash($update),true);
    if (is_wp_error($id)||!$id) return is_wp_error($id)?$id:aramis_content_json_fail('ذخیرهٔ محتوای وردپرس ناموفق بود.');
    foreach ($fields as $key=>$value) {
        if (isset($core[$key])) continue;
        if ($key==='featured_image') {
            if ($value) set_post_thumbnail($id,$value['id']); else delete_post_thumbnail($id);
        } elseif ($rules[$key]==='terms') {
            $tax=aramis_content_json_taxonomies()[$key];
            $ids=[];
            foreach ($value as $slug) {
                $t=get_term_by('slug',$slug,$tax);
                if (!$t) return aramis_content_json_fail('یکی از دسته‌بندی‌های انتخابی عوض شد؛ تغییرات ذخیره‌شده را در ویرایشگر بررسی کنید.');
                $ids[]=(int)$t->term_id;
            }
            $terms=wp_set_object_terms($id,$ids,$tax,false);
            if (is_wp_error($terms)) return $terms;
            if ($key==='activities') update_post_meta($id,'_aramis_activity_classification_reviewed','1');
        } elseif ($rules[$key]==='timeline') {
            aramis_profile_timeline_store($id,$key,$value,true);
        } else {
            aramis_content_json_set_meta($id,aramis_content_json_meta_key($type,$key),$value);
            if ($type!=='aramis_profile' && is_string($value)) aramis_content_json_sync($id,$key,$value);
        }
    }
    delete_post_meta($id,'_aramis_ai_seo_score');
    delete_post_meta($id,'_aramis_ai_seo_checked_gmt');
    return $id;
}

function aramis_content_json_url(int $id=0): string {
    return add_query_arg(array_filter(['page'=>'aramis-content-json','post_id'=>$id]),admin_url('tools.php'));
}
function aramis_content_json_editor_link(WP_Post $p): void {
    echo '<p>JSON همین محتوا را دانلود کنید، ویرایش کنید یا ابتدا تغییرها را پیش‌نمایش بگیرید. تغییر مستقیم نسخهٔ منتشرشده یا زمان‌بندی‌شده مجاز نیست.</p><a class="button" href="'.esc_url(aramis_content_json_url($p->post_status==='auto-draft'?0:(int)$p->ID)).'">باز کردن ورود و خروج JSON</a>';
}
add_action('add_meta_boxes',static function (): void {
    foreach (array_keys(aramis_content_json_types()) as $type) add_meta_box('aramis-content-json','ورود و خروج محتوا با JSON','aramis_content_json_editor_link',$type,'side','low');
});
add_action('admin_menu',static function (): void {
    add_management_page('ورود و خروج محتوا با JSON','ورود و خروج محتوا با JSON','read','aramis-content-json','aramis_content_json_screen');
});
function aramis_content_json_has_access(): bool {
    foreach (array_keys(aramis_content_json_types()) as $type) {
        $obj=get_post_type_object($type);
        if ($obj && current_user_can($obj->cap->edit_posts)) return true;
    }
    return false;
}
add_action('admin_post_aramis_content_json_export',static function (): void {
    $id=isset($_GET['post_id']) && is_scalar($_GET['post_id'])?absint($_GET['post_id']):0;
    check_admin_referer('aramis_content_json_export_'.$id);
    $p=aramis_content_json_target($id);
    if (is_wp_error($p)) wp_die(esc_html($p->get_error_message()),'', ['response'=>403]);
    nocache_headers();
    header('Content-Type: application/json; charset=UTF-8');
    header('Content-Disposition: attachment; filename="aramis-content-'.$id.'.json"');
    echo aramis_content_json_json(aramis_content_json_export($p),true);
    exit;
});
function aramis_content_json_token_key(string $token): string {
    return 'aramis_cj_'.get_current_user_id().'_'.hash('sha256',wp_get_session_token().'|'.$token);
}
function aramis_content_json_input() {
    $raw=isset($_POST['json_payload']) && is_string($_POST['json_payload'])?wp_unslash($_POST['json_payload']):'';
    $file=$_FILES['json_file']??null;
    if (!is_array($file)||($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return $raw;
    if (!empty($file['error'])||!is_string($file['tmp_name']??null)||!is_uploaded_file($file['tmp_name'])||(int)($file['size']??0)>ARAMIS_CONTENT_JSON_MAX) return aramis_content_json_fail('خواندن فایل ممکن نیست یا حجم از یک مگابایت بیشتر است.');
    $raw=file_get_contents($file['tmp_name'],false,null,0,ARAMIS_CONTENT_JSON_MAX+1);
    return is_string($raw)?$raw:aramis_content_json_fail('خواندن فایل ممکن نیست.');
}
function aramis_content_json_screen(): void {
    if (!aramis_content_json_has_access()) wp_die('دسترسی ندارید.','',['response'=>403]);
    $source=($_SERVER['REQUEST_METHOD']??'')==='POST'?$_POST:$_GET;
    $raw_id=$source['post_id']??'0';
    if (!is_scalar($raw_id)||!preg_match('/^[0-9]+$/D',(string)$raw_id)) wp_die('شناسهٔ مقصد معتبر نیست.','',['response'=>400]);
    $id=(int)$raw_id;
    $raw=''; $error=null; $preview=null; $token=''; $done=0;
    if (($_SERVER['REQUEST_METHOD']??'')==='POST') {
        check_admin_referer('aramis_content_json','aramis_json_nonce');
        $step=$_POST['aramis_json_step']??'';
        if ($step==='preview') {
            $raw=aramis_content_json_input();
            if (is_wp_error($raw)) { $error=$raw; $raw=''; }
            else {
                $plan=aramis_content_json_validate($raw,$id);
                if (is_wp_error($plan)) $error=$plan;
                else {
                    $token=wp_generate_password(40,false,false);
                    if (set_transient(aramis_content_json_token_key($token),['raw'=>$raw,'id'=>$id,'base'=>$plan['base']],15*MINUTE_IN_SECONDS)) $preview=$plan;
                    else $error=aramis_content_json_fail('پیش‌نمایش ذخیره نشد؛ دوباره امتحان کنید.');
                }
            }
        } elseif ($step==='apply') {
            $submitted=$_POST['aramis_json_token']??'';
            $key=is_string($submitted) && preg_match('/^[a-zA-Z0-9]{40}$/D',$submitted)?aramis_content_json_token_key($submitted):'';
            $saved=$key?get_transient($key):false;
            if (!$saved || !delete_transient($key)) $error=aramis_content_json_fail('پیش‌نمایش مصرف شده یا منقضی است؛ دوباره پیش‌نمایش بگیرید.');
            else {
                $id=(int)$saved['id']; $raw=$saved['raw'];
                $plan=aramis_content_json_validate($raw,$id);
                if (is_wp_error($plan)) $error=$plan;
                elseif (!hash_equals($saved['base'],$plan['base'])) $error=aramis_content_json_fail('این محتوا بعد از پیش‌نمایش عوض شده است؛ دوباره پیش‌نمایش بگیرید.');
                else {
                    $result=aramis_content_json_write($plan);
                    if (is_wp_error($result)) $error=$result;
                    else { $done=(int)$result; $id=$done; $raw=''; }
                }
            }
        } else $error=aramis_content_json_fail('مرحلهٔ عملیات معتبر نیست.');
    }
    $target=$id?aramis_content_json_target($id):null;
    if (is_wp_error($target)) { if (!$error) $error=$target; $target=null; }
    $example=['format'=>'aramis-content','version'=>1,'post_type'=>'post','fields'=>['title'=>'عنوان مقاله نمونه','slug'=>'example-article','excerpt'=>'خلاصه مقاله','content'=>'<!-- wp:paragraph --><p>متن مقاله</p><!-- /wp:paragraph -->','seo_title'=>'عنوان سئو','meta_description'=>'توضیحات جست‌وجو','focus_keyword'=>'عبارت اصلی','related_keywords'=>['عبارت مرتبط اول','عبارت مرتبط دوم'],'geo_primary_service'=>'نام خدمت','geo_target_area'=>'محدودهٔ واقعی خدمت','geo_summary'=>'خلاصهٔ مستند از خدمت و محدودهٔ آن']];
    if ($raw==='' && $target) {
        $export=aramis_content_json_json(aramis_content_json_export($target),true);
        if (strlen($export)<=ARAMIS_CONTENT_JSON_MAX) $raw=$export;
    }
    ?>
    <div class="wrap">
      <h1>ورود و خروج محتوا با JSON</h1>
      <p>نوشته، برگه، پروفایل یا منطقه را دانلود کنید؛ متن JSON را اینجا تغییر دهید یا فایل بدهید. هیچ تغییری بدون پیش‌نمایش و تأیید ذخیره نمی‌شود.</p>
      <?php if ($error): ?><div class="notice notice-error"><p><?php echo esc_html($error->get_error_message()); ?></p></div><?php endif; ?>
      <?php if ($done): ?><div class="notice notice-success"><p>محتوا ذخیره شد. <a href="<?php echo esc_url(get_edit_post_link($done)); ?>">باز کردن در ویرایشگر وردپرس</a></p></div><?php endif; ?>
      <?php if ($target):
        $download=wp_nonce_url(add_query_arg(['action'=>'aramis_content_json_export','post_id'=>$target->ID],admin_url('admin-post.php')),'aramis_content_json_export_'.$target->ID);
      ?><p><strong><?php echo esc_html($target->post_title); ?></strong> (شناسه <?php echo (int)$target->ID; ?>) · <a class="button" href="<?php echo esc_url($download); ?>">دانلود JSON محتوا</a> <a class="button" href="<?php echo esc_url(aramis_content_json_url()); ?>">صفحهٔ پیش‌نویس تازه</a></p><?php endif; ?>
      <form method="get" action="<?php echo esc_url(admin_url('tools.php')); ?>">
        <input type="hidden" name="page" value="aramis-content-json"><label for="aramis-json-load-id">شناسهٔ محتوای موجود</label>
        <input id="aramis-json-load-id" name="post_id" type="number" min="1" value="<?php echo $id?(int)$id:''; ?>">
        <button class="button">باز کردن</button>
      </form>
      <?php if ($preview): ?>
      <section aria-labelledby="aramis-json-preview-heading">
        <h2 id="aramis-json-preview-heading">پیش‌نمایش تغییرات</h2>
        <p><strong>مقصد:</strong> <?php echo esc_html(($target?$target->post_title.' (#'.$target->ID.')':'پیش‌نویس تازه').' · '.aramis_content_json_types()[$preview['post_type']]); ?>. فقط فیلدهای زیر تغییر می‌کنند.</p>
        <?php if ($preview['slug_conflict']): ?><p class="notice notice-warning">این نامک روی نسخهٔ منتشرشده یا زمان‌بندی‌شدهٔ دیگری استفاده می‌شود. آن رکورد تغییر نمی‌کند؛ ممکن است وردپرس هنگام انتشار بعدی، نامک پیش‌نویس را تغییر دهد. اگر نشانی خاصی می‌خواهید، نامک دیگری وارد کنید.</p><?php endif; ?>
        <div style="max-width:72rem;overflow:auto"><table class="widefat striped"><thead><tr><th>فیلد</th><th>مقدار فعلی</th><th>مقدار پس از ذخیره</th></tr></thead><tbody>
          <?php foreach ($preview['patch'] as $field=>$value): ?><tr><th scope="row"><code><?php echo esc_html($field); ?></code></th>
          <td><pre style="white-space:pre-wrap;overflow-wrap:anywhere;max-height:12rem;overflow:auto"><?php echo esc_html(array_key_exists($field,$preview['before'])?aramis_content_json_json($preview['before'][$field],true):'—'); ?></pre></td>
          <td><pre style="white-space:pre-wrap;overflow-wrap:anywhere;max-height:12rem;overflow:auto"><?php echo esc_html(aramis_content_json_json($value,true)); ?></pre></td></tr><?php endforeach; ?>
        </tbody></table></div>
        <form method="post" action="<?php echo esc_url(aramis_content_json_url($id)); ?>">
          <?php wp_nonce_field('aramis_content_json','aramis_json_nonce'); ?>
          <input type="hidden" name="aramis_json_step" value="apply"><input type="hidden" name="aramis_json_token" value="<?php echo esc_attr($token); ?>">
          <p><button class="button button-primary">تأیید و ذخیرهٔ تغییرات</button></p>
        </form>
      </section>
      <?php endif; ?>
      <form method="post" enctype="multipart/form-data" action="<?php echo esc_url(aramis_content_json_url($id)); ?>">
        <?php wp_nonce_field('aramis_content_json','aramis_json_nonce'); ?>
        <input type="hidden" name="aramis_json_step" value="preview">
        <h2>وارد کردن یا ویرایش JSON</h2>
        <p><label for="aramis-json-destination">مقصد: شناسهٔ محتوا یا صفر برای پیش‌نویس تازه</label> <input id="aramis-json-destination" type="number" name="post_id" required min="0" value="<?php echo (int)$id; ?>"></p>
        <?php if ($target && in_array($target->post_status,['publish','future'],true)): ?><p>این نسخه فقط قابل دانلود است. برای بازبینی بدون تغییر نسخهٔ اصلی، مقصد را صفر بگذارید و پیش از انتشار بعدی، نامک و canonical را بررسی کنید.</p><?php endif; ?>
        <p><label for="aramis-json-file">بارگذاری فایل JSON (حداکثر ۱ مگابایت؛ اگر انتخاب شود جایگزین متن زیر است)</label> <input id="aramis-json-file" name="json_file" type="file" accept=".json,application/json"></p>
        <p><label for="aramis-json-payload">متن JSON</label><br><textarea id="aramis-json-payload" name="json_payload" spellcheck="false" dir="ltr" rows="18" class="large-text code"><?php echo esc_textarea(strlen($raw)<=ARAMIS_CONTENT_JSON_MAX?$raw:''); ?></textarea></p>
        <p><button class="button button-secondary">پیش‌نمایش تغییرات</button></p>
      </form>
      <details><summary>نمونهٔ JSON و راهنمای فیلدها</summary>
      <p>فیلد حذف‌شده از فایل بدون تغییر می‌ماند؛ مقدار خالی یا null فیلد اختیاری را پاک می‌کند. دسته‌ها، برچسب‌ها و حوزه‌ها فقط با نامک موجود ثبت می‌شوند. related_keywords و geo_summary فیلدهای اختصاصی آرامیس هستند، نه تنظیمات افزونه.</p>
      <p>برای تصویر شاخص، از شناسه و نشانی دقیق تصویر همین سایت در خروجی استفاده کنید. متن جایگزین و خود فایل رسانه در کتابخانهٔ اصلی تغییر نمی‌کنند. JSON وضعیت انتشار، تنظیمات سایت، یا رکوردهای درخواست خدمات را منتقل نمی‌کند.</p>
      <p>در ردیف‌های سابقه و مدرک پروفایل، از <code>year</code> برای یک سال شمسی، از جفت <code>from_year</code> و <code>to_year</code> برای بازه، یا از <code>from_year</code> همراه <code>ongoing: true</code> برای «تا کنون» استفاده کنید. ترتیب آرایهٔ تغییریافته در صفحهٔ پروفایل حفظ می‌شود.</p>
      <pre dir="ltr" style="white-space:pre-wrap"><?php echo esc_html(aramis_content_json_json($example,true)); ?></pre></details>
    </div>
    <?php
}
