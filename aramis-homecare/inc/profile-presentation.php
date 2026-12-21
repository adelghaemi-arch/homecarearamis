<?php
if (!defined('ABSPATH')) exit;

function aramis_profile_social_platforms(): array {
    return [
        'instagram'=>['اینستاگرام',['instagram.com','www.instagram.com']],
        'telegram'=>['تلگرام',['t.me','telegram.me','www.telegram.me']],
        'linkedin'=>['لینکدین',['linkedin.com','www.linkedin.com','ir.linkedin.com']],
        'youtube'=>['یوتیوب',['youtube.com','www.youtube.com','m.youtube.com','youtu.be']],
        'aparat'=>['آپارات',['aparat.com','www.aparat.com']],
        'whatsapp_channel'=>['کانال واتس‌اپ',['whatsapp.com','www.whatsapp.com']],
        'bale'=>['بله',['ble.ir','www.ble.ir','bale.ai','web.bale.ai']],
        'eitaa'=>['ایتا',['eitaa.com','www.eitaa.com','eitaa.ir','web.eitaa.com']],
    ];
}
function aramis_profile_social_url(string $platform, string $input): string {
    $items = aramis_profile_social_platforms();
    if (!isset($items[$platform])) return '';
    $raw = trim($input);
    $parsed = wp_parse_url($raw);
    if (!is_array($parsed) || strtolower((string) ($parsed['scheme'] ?? '')) !== 'https'
        || !in_array(strtolower((string) ($parsed['host'] ?? '')), $items[$platform][1], true)
        || isset($parsed['user']) || isset($parsed['pass']) || isset($parsed['port'])
        || preg_match('/[\\\\\x00-\x20]/', $raw)
        || empty($parsed['path']) || $parsed['path'] === '/') return '';
    if ($platform === 'whatsapp_channel' && !preg_match('~^/channel/[a-zA-Z0-9_-]+/?$~D', (string) $parsed['path'])) return '';
    return esc_url_raw($raw, ['https']);
}
function aramis_profile_social_links(int $id): array {
    $links = [];
    foreach (aramis_profile_social_platforms() as $key => [$label]) {
        $raw = (string) get_post_meta($id, '_aramis_'.$key, true);
        $url = aramis_profile_social_url($key, $raw);
        if ($url !== '') $links[$key] = [$label, $url];
    }
    return $links;
}
function aramis_profile_social_icon(string $key): string {
    $vectors = [
        'instagram' => '<g class="social-instagram" fill="none" stroke="#c13584" stroke-width="2.2"><rect x="2.5" y="2.5" width="19" height="19" rx="5"/><circle cx="12" cy="12" r="4.1"/><circle cx="17.5" cy="6.6" r="1.2" stroke="none" fill="#c13584"/></g>',
        'telegram' => '<g class="social-telegram"><circle cx="12" cy="12" r="11.5" fill="#168aca"/><path fill="#fff" d="M5.2 11.6l12.9-5c.6-.2 1 .2.9.9l-2.2 10.1c-.2.7-.6.9-1.2.5l-3.4-2.5-1.7 1.6c-.2.2-.3.3-.6.3l.2-3.4 6.2-5.6c.3-.3-.1-.4-.4-.2l-7.7 4.9-3.3-1c-.7-.2-.7-.7.3-1.1z"/></g>',
        'linkedin' => '<g class="social-linkedin"><rect x="1" y="1" width="22" height="22" rx="3" fill="#0a66c2"/><circle cx="6.7" cy="7" r="1.6" fill="#fff"/><path fill="#fff" d="M5.3 9.6h2.8v9H5.3zm4.8 0h2.7v1.2c.5-.8 1.4-1.5 2.8-1.5 2.8 0 3.4 1.7 3.4 4v5.3h-2.8v-4.7c0-1.1 0-2.5-1.6-2.5s-1.8 1.2-1.8 2.4v4.8h-2.7z"/></g>',
        'youtube' => '<rect x="1" y="4" width="22" height="16" rx="4" fill="#ff0033"/><path d="M10 8.5v7l6-3.5z" fill="#fff"/>',
        'whatsapp_channel'=>'<path fill="#168544" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.06-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.9 11.9 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.82 11.82 0 0 0-3.48-8.413A11.82 11.82 0 0 0 12.05 0Zm.005 21.785a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 5.46 0 9.883 4.426 9.881 9.892-.003 5.45-4.437 9.884-9.889 9.884Z"/>',
        'eitaa'=>'<path fill="#e67116" d="M5.968 23.942a6.624 6.624 0 0 1-2.332-.83c-1.62-.929-2.829-2.593-3.217-4.426-.151-.717-.17-1.623-.15-7.207C.288 5.47.274 5.78.56 4.79c.142-.493.537-1.34.823-1.767C2.438 1.453 3.99.445 5.913.08c.384-.073.94-.08 6.056-.08 6.251 0 6.045-.009 7.066.314a6.807 6.807 0 0 1 4.314 4.184c.33.937.346 1.087.369 3.555l.02 2.23-.391.268c-.558.381-1.29 1.06-2.316 2.15-1.182 1.256-2.376 2.42-2.982 2.907-1.309 1.051-2.508 1.651-3.726 1.864-.634.11-1.682.067-2.302-.095-.553-.144-.517-.168-.726.464a6.355 6.355 0 0 0-.318 1.546l-.031.407-.146-.03c-1.215-.241-2.419-1.285-2.884-2.5a3.583 3.583 0 0 1-.26-1.219l-.016-.34-.309-.284c-.644-.59-1.063-1.312-1.195-2.061-.212-1.193.34-2.542 1.538-3.756 1.264-1.283 3.127-2.29 4.953-2.68.658-.14 1.818-.177 2.403-.075 1.138.198 2.067.773 2.645 1.639.182.271.195.31.177.555a.812.812 0 0 1-.183.493c-.465.651-1.848 1.348-3.336 1.68-2.625.585-4.294-.142-4.033-1.759.026-.163.04-.304.031-.313-.032-.032-.293.104-.575.3-.479.334-.903.984-1.05 1.607-.036.156-.05.406-.034.65.02.331.053.454.192.736.092.186.275.45.408.589l.24.251-.096.122a4.845 4.845 0 0 0-.677 1.217 3.635 3.635 0 0 0-.105 1.815c.103.461.421 1.095.739 1.468.242.285.797.764.886.764.024 0 .044-.048.044-.106.001-.23.184-.973.326-1.327.423-1.058 1.351-1.96 2.82-2.74.245-.13.952-.47 1.572-.757 1.36-.63 2.103-1.015 2.511-1.305 1.176-.833 1.903-2.065 2.14-3.625.086-.57.086-1.634 0-2.207-.368-2.438-2.195-4.096-4.818-4.37-2.925-.307-6.648 1.953-8.942 5.427-1.116 1.69-1.87 3.565-2.187 5.443-.123.728-.169 2.08-.093 2.75.193 1.704.822 3.078 1.903 4.156a6.531 6.531 0 0 0 1.87 1.313c2.368 1.13 4.99 1.155 7.295.071.996-.469 1.974-1.196 3.023-2.25 1.02-1.025 1.71-1.88 3.592-4.458 1.04-1.423 1.864-2.368 2.272-2.605l.15-.086-.019 3.091c-.018 2.993-.022 3.107-.123 3.561-.6 2.678-2.54 4.636-5.195 5.242l-.468.107-5.775.01c-4.734.008-5.85-.002-6.19-.056z"/>',
    ];
    if (isset($vectors[$key])) return '<svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true" focusable="false">'.$vectors[$key].'</svg>';
    if (in_array($key, ['aparat','bale'], true) && is_file(get_template_directory().'/assets/profile-logos/'.$key.'.png')) {
        return '<img src="'.esc_url(get_template_directory_uri().'/assets/profile-logos/'.$key.'.png').'" alt="" width="19" height="19" loading="lazy">';
    }
    return '';
}
function aramis_profile_ascii_digits(string $value): string {
    return strtr($value, array_combine(preg_split('//u','۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩',-1,PREG_SPLIT_NO_EMPTY), str_split('01234567890123456789')));
}
function aramis_profile_year_normalize($value): string {
    if (!is_scalar($value)) return '';
    $year=aramis_profile_ascii_digits(trim((string) $value));
    return preg_match('/^1[2-5][0-9]{2}$/D',$year) ? $year : '';
}
/** Convert a legacy Gregorian date to its civil Solar Hijri year (Borkowski break-year method). */
function aramis_profile_year_from_legacy_date($value): string {
    if (!is_scalar($value)) return '';
    $date=str_replace('/','-',aramis_profile_ascii_digits(trim((string) $value)));
    if (!preg_match('/^([0-9]{4})-([0-9]{1,2})-([0-9]{1,2})$/D',$date,$m)) return '';
    $gregorian=(int) $m[1]; $month=(int) $m[2]; $day=(int) $m[3];
    if ($gregorian<1900 || $gregorian>2199 || !checkdate($month,$day,$gregorian)) return '';
    $jalali=$gregorian-621;
    $last=-61; $leaps=-14;
    foreach ([9,38,199,426,686,756,818,1111,1181,1210,1635,2060,2097,2192,2262,2324,2394,2456,3178] as $break) {
        $jump=$break-$last;
        if ($jalali<$break) break;
        $leaps+=intdiv($jump,33)*8+intdiv($jump%33,4);
        $last=$break;
    }
    $n=$jalali-$last;
    $leaps+=intdiv($n,33)*8+intdiv($n%33+3,4);
    if ($jump%33===4 && $jump-$n===4) $leaps++;
    $gregorian_leaps=intdiv($gregorian,4)-intdiv((intdiv($gregorian,100)+1)*3,4)-150;
    $nowruz_day=20+$leaps-$gregorian_leaps;
    if ($month<3 || ($month===3 && $day<$nowruz_day)) $jalali--;
    return (string) $jalali;
}
/** One optional year, or an inclusive range whose two endpoints were supplied. */
function aramis_profile_timeline_period(array $row,string $key,bool $legacy): ?array {
    $has_single=array_key_exists('year',$row);
    $has_ongoing=array_key_exists('ongoing',$row);
    $has_range=array_key_exists('from_year',$row)||array_key_exists('to_year',$row)||$has_ongoing;
    if ($has_single && $has_range) return null;
    if (isset($row['period_mode']) && !in_array($row['period_mode'],['single','range'],true)) return null;
    if (isset($row['period_mode']) && ($row['period_mode']==='range')!==$has_range) return null;
    if ($has_range) {
        $from=aramis_profile_year_normalize($row['from_year']??'');
        if ($has_ongoing) {
            if (!in_array($row['ongoing'],[true,'1'],true)||$from===''||array_key_exists('to_year',$row)) return null;
            return ['from_year'=>$from,'ongoing'=>true];
        }
        $to=aramis_profile_year_normalize($row['to_year']??'');
        return $from!=='' && $to!=='' && strcmp($from,$to)<=0 ? ['from_year'=>$from,'to_year'=>$to] : null;
    }
    if ($has_single) {
        if (!is_scalar($row['year'])) return null;
        $single=aramis_profile_year_normalize($row['year']);
        return $single!=='' || trim((string)$row['year'])==='' ? ['year'=>$single] : null;
    }
    if (!$legacy) return ['year'=>''];
    $start=aramis_profile_year_from_legacy_date($row['start']??'');
    $end=$key==='work_timeline'?aramis_profile_year_from_legacy_date($row['end']??''):'';
    if ($start!=='' && $end!=='' && strcmp($start,$end)<=0) return ['from_year'=>$start,'to_year'=>$end];
    return ['year'=>$start!==''?$start:$end];
}
function aramis_profile_timeline_rows($input, string $key, bool $sorted = false, bool $legacy = false): array {
    if (!is_array($input)) return [];
    $rows=[];
    foreach (array_slice($input,0,12) as $row) {
        if (!is_array($row) || !isset($row['title']) || !is_scalar($row['title'])) continue;
        $title=sanitize_text_field((string) $row['title']);
        if ($title==='') continue;
        $org=isset($row['organization'])&&is_scalar($row['organization'])?sanitize_text_field((string) $row['organization']):'';
        $period=aramis_profile_timeline_period($row,$key,$legacy);
        if ($period===null && !$legacy) continue;
        $rows[]=['title'=>$title,'organization'=>$org]+($period??['year'=>'']);
    }
    if ($sorted) usort($rows,static function ($a,$b): int {
        $end=static function (array $row): string {
            return !empty($row['ongoing']) ? '9'.$row['from_year'] : '0'.($row['to_year']??$row['year']??'');
        };
        return strcmp($end($b),$end($a))
            ?:strcmp($b['from_year']??$b['year']??'',$a['from_year']??$a['year']??'');
    });
    return $rows;
}

function aramis_profile_timeline_manual(int $id,string $key): bool {
    return get_post_meta($id,'_aramis_'.$key.'_manual_order',true)==='1';
}
function aramis_profile_timeline_store(int $id,string $key,array $rows,?bool $manual=null): void {
    if (!$rows) {
        delete_post_meta($id,'_aramis_'.$key);
        delete_post_meta($id,'_aramis_'.$key.'_manual_order');
        return;
    }
    update_post_meta($id,'_aramis_'.$key,wp_slash(array_values($rows)));
    if ($manual!==null) {
        if ($manual) update_post_meta($id,'_aramis_'.$key.'_manual_order','1');
        else delete_post_meta($id,'_aramis_'.$key.'_manual_order');
    }
}
function aramis_profile_timeline(int $id,string $key,bool $sorted=false): array {
    return aramis_profile_timeline_rows(get_post_meta($id,'_aramis_'.$key,true),$key,$sorted && !aramis_profile_timeline_manual($id,$key),true);
}
function aramis_profile_render_timeline(array $rows): void {
    if (!$rows) return;
    echo '<ol class="aramis-profile-timeline" role="list">';
    foreach ($rows as $item) {
        echo '<li class="aramis-profile-timeline-entry">';
        echo '<div class="aramis-profile-timeline-text"><h3>'.esc_html($item['title']).'</h3>';
        if ($item['organization']!=='') echo '<p>'.esc_html($item['organization']).'</p>';
        echo '</div>';
        $first=$item['from_year']??$item['year']??'';
        $last=$item['to_year']??$first;
        if ($first!=='') {
            $period=aramis_fa_num($first);
            if (!empty($item['ongoing'])) $period='از '.$period.' تا کنون';
            elseif ($last!==$first) $period.=' تا '.aramis_fa_num($last);
            echo '<span class="aramis-profile-timeline-year">'.esc_html($period).'</span>';
        }
        echo '</li>';
    }
    echo '</ol>';
}

function aramis_profile_timeline_controls(int $id,string $key,string $label): void {
    $rows=aramis_profile_timeline($id,$key,true);
    $work=$key==='work_timeline';
    $item_label=$work?'سابقهٔ کاری':'مدرک حرفه‌ای';
    $count=count($rows);
    $row_html=static function (array $row, string $index) use ($key,$work,$item_label): void {
        echo '<details class="aramis-timeline-edit-row" data-timeline-row="'.esc_attr($index).'"><summary><span data-timeline-title>'.esc_html($row['title']??$item_label.' جدید').'</span></summary><div class="aramis-profile-admin-grid">';
        $fields=['title'=>$work?'عنوان شغلی یا نقش':'عنوان مدرک یا گواهی','organization'=>$work?'محل کار یا سازمان':'صادرکننده یا دانشگاه'];
        $base='aramis_profile_timeline['.$key.']['.$index.']';
        foreach ($fields as $field=>$caption) {
            echo '<label><span>'.esc_html($caption).'</span><input type="text" data-timeline-field="'.esc_attr($field).'" name="'.esc_attr($base.'['.$field.']').'" value="'.esc_attr($row[$field]??'').'"></label>';
        }
        $range=isset($row['from_year']); $ongoing=!empty($row['ongoing']);
        echo '<label class="aramis-timeline-mode"><span>شیوهٔ ثبت سال</span><select data-timeline-field="period_mode" name="'.esc_attr($base.'[period_mode]').'">'
            .'<option value="single"'.selected($range,false,false).'>یک سال</option><option value="range"'.selected($range,true,false).'>از سال تا سال</option></select></label>';
        foreach (['year'=>'سال شمسی (اختیاری)','from_year'=>'از سال شمسی','to_year'=>'تا سال شمسی'] as $field=>$label) {
            $mode=$field==='year'?'single':'range';
            $inactive=$range!==($mode==='range') || ($field==='to_year' && $ongoing);
            echo '<label data-timeline-only="'.esc_attr($mode).'"'.($field==='to_year'?' data-timeline-end':'').($inactive?' hidden':'').'><span>'.esc_html($label).'</span>'
                .'<input type="text" dir="ltr" inputmode="numeric" maxlength="4" placeholder="۱۴۰۳" data-timeline-field="'.esc_attr($field).'" name="'.esc_attr($base.'['.$field.']').'" value="'.esc_attr(aramis_fa_num($row[$field]??'')).'"'.($inactive?' disabled':'').'></label>';
        }

        echo '<label data-timeline-only="range" class="aramis-timeline-ongoing"'.($range?'':' hidden').'><input type="checkbox" data-timeline-ongoing name="'.esc_attr($base.'[ongoing]').'" value="1"'.checked($ongoing,true,false).($range?'':' disabled').'><span>تا کنون</span></label>';
        echo '</div><div class="aramis-timeline-row-actions"><button type="button" class="button" data-timeline-move="up" hidden>انتقال به بالا</button> <button type="button" class="button" data-timeline-move="down" hidden>انتقال به پایین</button> <button type="button" class="button-link-delete" data-timeline-remove hidden>'.esc_html($work?'حذف این سابقه':'حذف این مدرک').'</button></div></details>';
    };
    echo '<fieldset class="aramis-profile-timeline-admin" data-timeline-group data-timeline-cap="12"><legend><strong>'.esc_html($label).'</strong></legend>';
    echo '<input type="hidden" name="aramis_profile_timeline_section['.esc_attr($key).']" value="1">';
    echo '<input type="hidden" data-timeline-manual name="aramis_profile_timeline_order['.esc_attr($key).']" value="'.(aramis_profile_timeline_manual($id,$key)?'1':'0').'">';
    echo '<p class="description">'.esc_html('یک سال شمسی یا یک بازه ثبت کنید. اگر دوره ادامه دارد، «تا کنون» را بزنید. برای جابه‌جایی، ردیف را باز کنید و از دکمهٔ انتقال به بالا یا پایین استفاده کنید.').'</p>';
    echo '<p class="aramis-timeline-empty" data-timeline-empty'.($count?' hidden':'').'>'.esc_html($work?'هنوز سابقه‌ای ثبت نشده است.':'هنوز مدرکی ثبت نشده است.').'</p>';
    echo '<div data-timeline-rows>';
    foreach ($rows as $i=>$row) $row_html($row,(string) $i);
    echo '</div><template data-timeline-template>';
    $row_html([],'__row__');
    echo '</template><div class="aramis-timeline-group-actions"><button type="button" class="button button-primary" data-timeline-add hidden>'.esc_html($work?'افزودن سابقه':'افزودن مدرک').'</button>';
    echo '<span class="description" data-timeline-status role="status" aria-live="polite"></span></div></fieldset>';
}


function aramis_profile_mark_input_warning(): void {
    add_filter('redirect_post_location', static function ($url) { return add_query_arg('aramis_profile_input_warning', '1', $url); });
}
add_action('admin_notices', static function (): void {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type!=='aramis_profile' || !isset($_GET['aramis_profile_input_warning'])) return;
    echo '<div class="notice notice-warning"><p>یک نشانی شبکه یا ردیف زمانی نامعتبر بود. مقدار قبلی آن بخش تغییر نکرد؛ نشانی HTTPS پلتفرم یا تاریخ میلادی معتبر را بررسی کنید.</p></div>';
});
