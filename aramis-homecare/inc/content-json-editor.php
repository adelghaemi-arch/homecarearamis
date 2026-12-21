<?php
/** Inline per-post JSON workspace: controls do not submit the native WordPress form. */
if (!defined('ABSPATH')) exit;

function aramis_content_json_inline_source(int $id) {
    $post=get_post($id);
    // WordPress opens New Post/Page on an auto-draft. It can only seed an independent draft from this editor.
    if ($post instanceof WP_Post && $post->post_status==='auto-draft') {
        if (!isset(aramis_content_json_types()[$post->post_type]) || $post->post_password!==''
            || (int)$post->post_author!==get_current_user_id() || !current_user_can('edit_post',$id)
            || !aramis_content_json_can_create($post->post_type)) {
            return aramis_content_json_fail('این ویرایشگر در دسترس نیست.','forbidden');
        }
        return $post;
    }
    return aramis_content_json_target($id);
}

function aramis_content_json_inline_editable(WP_Post $post): bool {
    return in_array($post->post_status,['draft','pending','aramis_med_review'],true);
}

function aramis_content_json_inline_example(string $type): array {
    return [
        'format'=>'aramis-content','version'=>1,'site'=>aramis_content_json_site(),'post_type'=>$type,
        'fields'=>[
            'title'=>'عنوان نمونه','slug'=>'example-title','excerpt'=>'خلاصهٔ کوتاه',
            'content'=>'<!-- wp:paragraph --><p>متن نمونه</p><!-- /wp:paragraph -->',
            'seo_title'=>'عنوان سئو','meta_description'=>'توضیح متا','focus_keyword'=>'عبارت اصلی',
            'related_keywords'=>['عبارت مرتبط یک','عبارت مرتبط دو'],'geo_summary'=>'خلاصهٔ مکانی و موضوعی محتوا',
        ],
    ];
}

function aramis_content_json_inline_box(WP_Post $candidate): void {
    $post=aramis_content_json_inline_source((int) $candidate->ID);
    if (is_wp_error($post)) return;
    $editable=aramis_content_json_inline_editable($post);
    $make_draft=aramis_content_json_can_create($post->post_type);
    $has_saved=$post->post_status!=='auto-draft';
    $export=$has_saved?aramis_content_json_json(aramis_content_json_export($post),true):'';
    $raw=strlen($export)<=ARAMIS_CONTENT_JSON_MAX?$export:'';
    $download=$has_saved?wp_nonce_url(add_query_arg(['action'=>'aramis_content_json_export','post_id'=>$post->ID],admin_url('admin-post.php')),'aramis_content_json_export_'.$post->ID):'';
    $id='aramis-json-inline-'.$post->ID;
    $first=$has_saved?'export':'import';
    ?>
    <div class="aramis-json-inline" data-aramis-json-inline
         data-ajax="<?php echo esc_url(admin_url('admin-ajax.php')); ?>"
         data-source="<?php echo (int) $post->ID; ?>"
         data-nonce="<?php echo esc_attr(wp_create_nonce('aramis_content_json_inline_'.$post->ID)); ?>"
         data-type="<?php echo esc_attr($post->post_type); ?>"
         data-limit="<?php echo (int) ARAMIS_CONTENT_JSON_MAX; ?>">
      <header class="aramis-json-inline__intro">
        <p>خروجی و ورود JSON برای همین <?php echo esc_html(aramis_content_json_types()[$post->post_type]); ?>، بدون خروج از ویرایشگر.</p>
        <span class="aramis-json-inline__badge"><?php echo esc_html($editable?'ویرایش پیش‌نویس یا ایجاد نسخهٔ جدید':($has_saved?'نسخهٔ مستقل؛ بدون تغییر محتوای فعلی':'ایجاد پیش‌نویس مستقل')); ?></span>
      </header>
      <noscript><p>برای کار مستقیم با JSON، جاوااسکریپت مرورگر را فعال کنید یا از <a href="<?php echo esc_url(aramis_content_json_url($has_saved?(int)$post->ID:0)); ?>">ابزار ایمن JSON آرامیس</a> استفاده کنید.</p></noscript>
      <div class="aramis-json-inline__tabs" role="tablist" aria-label="کار با JSON">
        <?php foreach (['export'=>'خروجی JSON','import'=>'ورود و ویرایش','help'=>'راهنما و نمونه'] as $tab=>$label): ?>
          <button type="button" class="aramis-json-inline__tab" role="tab" id="<?php echo esc_attr($id.'-tab-'.$tab); ?>"
            aria-controls="<?php echo esc_attr($id.'-pane-'.$tab); ?>" aria-selected="<?php echo $tab===$first?'true':'false'; ?>"
            tabindex="<?php echo $tab===$first?'0':'-1'; ?>" data-json-tab="<?php echo esc_attr($tab); ?>"><?php echo esc_html($label); ?></button>
        <?php endforeach; ?>
      </div>
      <div role="tabpanel" aria-labelledby="<?php echo esc_attr($id.'-tab-export'); ?>" id="<?php echo esc_attr($id.'-pane-export'); ?>" data-json-pane="export" <?php if ($first!=='export') echo 'hidden'; ?>>
        <?php if ($has_saved): ?>
          <p>این خروجی بر اساس آخرین نسخهٔ ذخیره‌شده است؛ تغییرات ذخیره‌نشدهٔ صفحه در آن نیستند.</p>
          <div class="aramis-json-inline__actions">
            <a class="button button-primary" href="<?php echo esc_url($download); ?>">دانلود فایل JSON</a>
            <?php if ($raw!==''): ?>
              <button type="button" class="button" data-json-action="copy-export">کپی JSON</button>
              <button type="button" class="button" data-json-action="load-export">کپی به بخش ویرایش JSON</button>
            <?php endif; ?>
          </div>
          <?php if ($raw!==''): ?>
            <label for="<?php echo esc_attr($id.'-export'); ?>" class="screen-reader-text">خروجی نسخهٔ ذخیره‌شده</label>
            <textarea id="<?php echo esc_attr($id.'-export'); ?>" dir="ltr" spellcheck="false" rows="9" readonly class="aramis-json-inline__code" data-json-export><?php echo esc_textarea($raw); ?></textarea>
          <?php else: ?>
            <p>حجم خروجی برای نمایش در ویرایشگر زیاد است. برای دریافت کامل آن، از دکمهٔ دانلود استفاده کنید.</p>
          <?php endif; ?>
        <?php else: ?>
          <p>این محتوا هنوز نسخهٔ ذخیره‌شده ندارد. می‌توانید از نمونهٔ JSON یک پیش‌نویس مستقل بسازید.</p>
        <?php endif; ?>
      </div>
      <div role="tabpanel" aria-labelledby="<?php echo esc_attr($id.'-tab-import'); ?>" id="<?php echo esc_attr($id.'-pane-import'); ?>" data-json-pane="import" <?php if ($first!=='import') echo 'hidden'; ?>>
        <div class="aramis-json-inline__destination">
          <label for="<?php echo esc_attr($id.'-mode'); ?>"><strong>نتیجه کجا ذخیره شود؟</strong></label>
          <select id="<?php echo esc_attr($id.'-mode'); ?>" data-json-mode <?php disabled(!$editable&&!$make_draft); ?>>
            <?php if ($editable): ?><option value="current">به‌روزرسانی همین پیش‌نویس</option><?php endif; ?>
            <?php if ($make_draft): ?><option value="draft">ایجاد پیش‌نویس مستقل</option><?php endif; ?>
          </select>
          <?php if (!$editable && $has_saved): ?><p>این محتوا برای جلوگیری از تغییر نسخهٔ فعلی فقط قابل دریافت یا تبدیل به یک پیش‌نویس مستقل است.</p><?php endif; ?>
        </div>
        <div class="aramis-json-inline__actions aramis-json-inline__toolbar">
          <label for="<?php echo esc_attr($id.'-file'); ?>" class="button">باز کردن فایل JSON</label>
          <input id="<?php echo esc_attr($id.'-file'); ?>" class="screen-reader-text aramis-json-inline__file" data-json-file type="file" accept=".json,application/json">
          <button type="button" class="button" data-json-action="format">مرتب‌سازی (Beautify)</button>
          <button type="button" class="button" data-json-action="check">بررسی ساختار</button>
          <button type="button" class="button" data-json-action="copy-input">کپی متن</button>
        </div>
        <label for="<?php echo esc_attr($id.'-input'); ?>"><strong>متن JSON</strong></label>
        <textarea id="<?php echo esc_attr($id.'-input'); ?>" data-json-input spellcheck="false" dir="ltr" rows="12"
            class="aramis-json-inline__code" placeholder="JSON را اینجا جای‌گذاری کنید"></textarea>
        <div class="aramis-json-inline__actions">
           <button type="button" class="button button-primary" data-json-action="preview" <?php disabled(!$editable&&!$make_draft); ?>>پیش‌نمایش تغییرات</button>
           <span>پیش‌نمایش چیزی ذخیره نمی‌کند.</span>
        </div>
        <section class="aramis-json-inline__preview" data-json-preview aria-label="مقایسهٔ تغییرات" hidden>
          <h3>تغییراتی که قرار است ذخیره شوند</h3>
          <p data-json-preview-note></p>
          <div data-json-diff></div>
          <div class="aramis-json-inline__actions">
            <button type="button" class="button button-primary" data-json-action="apply">تأیید و ذخیره</button>
            <button type="button" class="button" data-json-action="cancel">لغو پیش‌نمایش</button>
          </div>
        </section>
        <div class="aramis-json-inline__result" data-json-result hidden></div>
      </div>
      <div role="tabpanel" aria-labelledby="<?php echo esc_attr($id.'-tab-help'); ?>" id="<?php echo esc_attr($id.'-pane-help'); ?>" data-json-pane="help" hidden>
        <ul class="ul-disc">
          <li>برای ویرایش، ابتدا خروجی نسخهٔ ذخیره‌شده را بگیرید؛ فقط فیلدهای مدنظر را عوض کنید.</li>
          <li>فیلد حذف‌شده از JSON تغییر نمی‌کند؛ <code>null</code> فیلد اختیاری را پاک می‌کند.</li>
          <li>تصویر باید از رسانه‌های همین سایت باشد. نوشته یا برگهٔ منتشرشده مستقیماً بازنویسی نمی‌شود.</li>
          <li>برای پیشینهٔ درمانگر و مرکز می‌توانید سال تکی، بازه یا «تا کنون» و ترتیب ردیف‌های دلخواه را نگه دارید.</li>
        </ul>
        <div class="aramis-json-inline__actions"><button type="button" class="button" data-json-action="load-example">استفاده از نمونه در بخش ورود</button></div>
        <textarea dir="ltr" spellcheck="false" rows="9" readonly class="aramis-json-inline__code" data-json-example aria-label="نمونهٔ JSON"><?php echo esc_textarea(aramis_content_json_json(aramis_content_json_inline_example($post->post_type),true)); ?></textarea>
      </div>
      <p class="aramis-json-inline__message" data-json-message role="status" aria-live="polite"></p>
    </div>
    <?php
}

add_action('admin_enqueue_scripts',static function ($hook): void {
    if (!in_array($hook,['post.php','post-new.php'],true)) return;
    $screen=get_current_screen();
    if (!$screen || !isset(aramis_content_json_types()[$screen->post_type]) || !aramis_content_json_has_access()) return;
    foreach (['css'=>'aramis-content-json-admin.css','js'=>'aramis-content-json-admin.js'] as $kind=>$file) {
        $path='/assets/'.$kind.'/'.$file;
        $version=is_file(get_template_directory().$path)?(string)filemtime(get_template_directory().$path):null;
        $url=get_template_directory_uri().$path;
        if ($kind==='css') wp_enqueue_style('aramis-content-json-inline',$url,[],$version);
        else wp_enqueue_script('aramis-content-json-inline',$url,[],$version,true);
    }
});

add_action('wp_ajax_aramis_content_json_inline',static function (): void {
    $raw_id=$_POST['source_id']??'';
    if (!is_scalar($raw_id)||!preg_match('/^[1-9][0-9]*$/D',(string)$raw_id)) wp_send_json_error(['message'=>'محتوای مقصد مشخص نیست.'],400);
    $id=(int)$raw_id;
    if (!check_ajax_referer('aramis_content_json_inline_'.$id,'nonce',false)) wp_send_json_error(['message'=>'اعتبار این نشست تمام شده است. صفحه را دوباره بار کنید.'],403);
    $post=aramis_content_json_inline_source($id);
    if (is_wp_error($post)) wp_send_json_error(['message'=>$post->get_error_message()],403);
    $step=$_POST['step']??'';
    if ($step==='preview') {
        $mode=$_POST['mode']??'';
        if (!in_array($mode,['current','draft'],true)) wp_send_json_error(['message'=>'محل ذخیره را مشخص کنید.'],400);
        if ($mode==='current'&&!aramis_content_json_inline_editable($post)) wp_send_json_error(['message'=>'این نسخه مستقیماً ویرایش نمی‌شود. پیش‌نویس مستقل را انتخاب کنید.'],403);
        $target=$mode==='current'?$id:0;
        $raw=isset($_POST['payload'])&&is_string($_POST['payload'])?wp_unslash($_POST['payload']):'';
        $plan=aramis_content_json_validate($raw,$target);
        if (is_wp_error($plan)) wp_send_json_error(['message'=>$plan->get_error_message()],400);
        if ($plan['post_type']!==$post->post_type) wp_send_json_error(['message'=>'نوع JSON باید با نوع محتوای این ویرایشگر یکسان باشد.'],400);
        $token=wp_generate_password(40,false,false);
        $key=aramis_content_json_token_key('inline|'.$token);
        if (!set_transient($key,['raw'=>$raw,'target'=>$target,'source'=>$id,'base'=>$plan['base']],15*MINUTE_IN_SECONDS)) wp_send_json_error(['message'=>'ایجاد پیش‌نمایش ممکن نشد. دوباره تلاش کنید.'],500);
        $diff=[];
        foreach ($plan['patch'] as $field=>$value) $diff[]=[
            'field'=>$field,
            'before'=>array_key_exists($field,$plan['before'])?aramis_content_json_json($plan['before'][$field],true):'—',
            'after'=>aramis_content_json_json($value,true),
        ];
        wp_send_json_success(['token'=>$token,'mode'=>$mode,'diff'=>$diff,'slug_conflict'=>!empty($plan['slug_conflict'])]);
    }
    if ($step==='apply') {
        $token=$_POST['token']??'';
        $key=is_string($token)&&preg_match('/^[a-zA-Z0-9]{40}$/D',$token)?aramis_content_json_token_key('inline|'.$token):'';
        $saved=$key?get_transient($key):false;
        if (!$saved||(int)$saved['source']!==$id||!delete_transient($key)) wp_send_json_error(['message'=>'پیش‌نمایش اعتبار ندارد؛ دوباره بررسی کنید.'],409);
        $target=(int)$saved['target'];
        if ($target && ($target!==$id||!aramis_content_json_inline_editable($post))) wp_send_json_error(['message'=>'نسخهٔ فعلی دیگر برای ورود مستقیم JSON آماده نیست.'],403);
        $plan=aramis_content_json_validate($saved['raw'],$target);
        if (is_wp_error($plan)) wp_send_json_error(['message'=>$plan->get_error_message()],400);
        if ($plan['post_type']!==$post->post_type || !hash_equals($saved['base'],$plan['base'])) wp_send_json_error(['message'=>'محتوا پس از پیش‌نمایش تغییر کرده است. دوباره پیش‌نمایش بگیرید.'],409);
        $result=aramis_content_json_write($plan);
        if (is_wp_error($result)) wp_send_json_error(['message'=>$result->get_error_message()],400);
        wp_send_json_success(['post_id'=>(int)$result,'same_item'=>(int)$result===$id,'edit_url'=>get_edit_post_link($result,'raw')]);
    }
    wp_send_json_error(['message'=>'این عملیات شناخته‌شده نیست.'],400);
});
