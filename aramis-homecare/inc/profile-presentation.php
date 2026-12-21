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
function aramis_profile_date_normalize($value): string {
    if (!is_scalar($value)) return '';
    $date = strtr(trim((string) $value), ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9','/'=>'-','−'=>'-']);
    if (!preg_match('/^([0-9]{4})-([0-9]{1,2})-([0-9]{1,2})$/D', $date, $m)) return '';
    if ((int) $m[1] < 1900 || (int) $m[1] > 2199 || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) return '';
    return sprintf('%04d-%02d-%02d', $m[1], $m[2], $m[3]);
}
function aramis_profile_timeline_rows($input, string $key, bool $sorted = false): array {
    if (!is_array($input)) return [];
    $rows = [];
    foreach (array_slice($input,0,12) as $row) {
        if (!is_array($row) || !isset($row['title']) || !is_scalar($row['title'])) continue;
        $title=sanitize_text_field((string) $row['title']);
        if ($title==='') continue;
        $org=isset($row['organization'])&&is_scalar($row['organization'])?sanitize_text_field((string) $row['organization']):'';
        $start=aramis_profile_date_normalize($row['start']??'');
        $end=$key==='work_timeline'?aramis_profile_date_normalize($row['end']??''):'';
        $invalid = (!empty($row['start']) && $start==='') || ($key==='work_timeline' && !empty($row['end']) && $end==='')
            || ($end!=='' && $start!=='' && strcmp($end,$start)<0);
        if ($invalid) continue;
        $rows[]=['title'=>$title,'organization'=>$org,'start'=>$start,'end'=>$end];
    }
    if ($sorted) usort($rows, static function ($a,$b) use ($key): int {
        $sort=static function ($r) use ($key): string {
            return $key==='work_timeline' && $r['start']!=='' && $r['end']==='' ? '9'.$r['start'] : '0'.($r['end'] ?: $r['start']);
        };
        return strcmp($sort($b),$sort($a)) ?: strcmp($b['start'],$a['start']);
    });
    return $rows;
}
function aramis_profile_timeline(int $id,string $key,bool $sorted=false): array {
    return aramis_profile_timeline_rows(get_post_meta($id,'_aramis_'.$key,true),$key,$sorted);
}
function aramis_profile_format_timeline_date(string $iso): string {
    if (class_exists('IntlDateFormatter')) {
        $formatter = new IntlDateFormatter('fa_IR@calendar=persian', IntlDateFormatter::LONG, IntlDateFormatter::NONE, 'UTC', IntlDateFormatter::TRADITIONAL);
        $text = $formatter->format(new DateTimeImmutable($iso, new DateTimeZone('UTC')));
        if (is_string($text) && $text!=='') return $text;
    }
    return aramis_fa_num(str_replace('-','/',$iso)).' میلادی';
}
function aramis_profile_render_timeline(array $rows,string $key): void {
    if (!$rows) return;
    echo '<ol class="aramis-profile-timeline">';
    foreach ($rows as $item) {
        echo '<li><strong>'.esc_html($item['title']).'</strong>';
        if ($item['organization']!=='') echo '<span>'.esc_html($item['organization']).'</span>';
        if ($item['start']!=='' || $item['end']!=='') {
            echo '<span class="aramis-profile-timeline-date">';
            if ($item['start']!=='') echo '<time datetime="'.esc_attr($item['start']).'">'.esc_html(aramis_profile_format_timeline_date($item['start'])).'</time>';
            if ($key==='work_timeline') {
                if ($item['end']!=='') echo ($item['start']!==''?' تا ':'پایان: ').'<time datetime="'.esc_attr($item['end']).'">'.esc_html(aramis_profile_format_timeline_date($item['end'])).'</time>';
                elseif ($item['start']!=='') echo ' تا اکنون';
            }
            echo '</span>';
        }
        echo '</li>';
    }
    echo '</ol>';
}
function aramis_profile_timeline_controls(int $id,string $key,string $label): void {
    $rows=aramis_profile_timeline($id,$key);
    echo '<fieldset class="aramis-profile-timeline-admin"><legend><strong>'.esc_html($label).'</strong></legend><p class="description">ردیف‌ها اختیاری‌اند. تاریخ را به‌صورت سال/ماه/روز میلادی مانند ۲۰۲۵/۰۳/۲۱ وارد کنید. برای سابقهٔ جاری، تاریخ پایان را خالی بگذارید.</p>';
    for ($i=0;$i<12;$i++) {
        $row=$rows[$i]??[];
        echo '<details'.($i===0||$row?' open':'').'><summary>'.esc_html($row['title']??('ردیف '.aramis_fa_num((string) ($i+1)))).'</summary><div class="aramis-profile-admin-grid">';
        $fields=['title'=>'عنوان','organization'=>'سازمان یا نهاد','start'=>$key==='work_timeline'?'شروع (میلادی)':'تاریخ مدرک (میلادی)'];
        if ($key==='work_timeline') $fields['end']='پایان (میلادی)';
        foreach ($fields as $field=>$caption) {
            $name='aramis_profile_timeline['.$key.']['.$i.']['.$field.']';
            $date=$field==='start'||$field==='end';
            echo '<label>'.esc_html($caption).' <input type="text" '.($date?'dir="ltr" inputmode="numeric" placeholder="YYYY-MM-DD"':'').' name="'.esc_attr($name).'" value="'.esc_attr($row[$field]??'').'"></label>';
        }
        echo '</div></details>';
    }
    echo '</fieldset>';
}

function aramis_profile_mark_input_warning(): void {
    add_filter('redirect_post_location', static function ($url) { return add_query_arg('aramis_profile_input_warning', '1', $url); });
}
add_action('admin_notices', static function (): void {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type!=='aramis_profile' || !isset($_GET['aramis_profile_input_warning'])) return;
    echo '<div class="notice notice-warning"><p>یک نشانی شبکه یا ردیف زمانی نامعتبر بود. مقدار قبلی آن بخش تغییر نکرد؛ نشانی HTTPS پلتفرم یا تاریخ میلادی معتبر را بررسی کنید.</p></div>';
});