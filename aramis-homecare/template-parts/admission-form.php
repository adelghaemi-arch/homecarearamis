<?php
if (!defined('ABSPATH')) {
    exit;
}
$default_area = $args['default_area'] ?? 'سعادت‌آباد';
$sla_text     = aramis_get_option('sla_text') ?: 'حدود ۱ ساعت';
?>
<section class="section" id="admission">
  <div class="container">
    <span class="eyebrow"><?php echo aramis_text_e('admission_eyebrow'); ?></span>
    <h2 class="section-title"><?php echo aramis_text_e('admission_title'); ?></h2>
    <p class="section-sub">
      <?php echo aramis_text_e('admission_sub'); ?>
    </p>

    <?php if (function_exists('aramis_referral_active') && aramis_referral_active()) : ?>
      <div class="referral-card">
        <div class="referral-card-text">
          <strong>↪ سامانه اختصاصی ثبت درخواست آرامیس</strong>
          <p><?php echo aramis_text_e('admission_referral_note'); ?></p>
        </div>
        <a class="btn btn-primary" href="<?php echo esc_url(aramis_referral_url()); ?>"<?php echo aramis_admission_link_attrs(); ?>><?php echo aramis_text_e('admission_referral_btn'); ?></a>
      </div>
    <?php endif; ?>

    <div class="form-card">
      <form id="admissionForm">
        <div class="form-grid">
          <div class="field">
            <label for="fName"><?php echo aramis_text_e('form_name_label'); ?></label>
            <input id="fName" class="control" required placeholder="<?php echo esc_attr(aramis_text('form_name_placeholder')); ?>" />
          </div>
          <div class="field">
            <label for="fPhone"><?php echo aramis_text_e('form_phone_label'); ?></label>
            <input id="fPhone" type="tel" class="control" required placeholder="<?php echo esc_attr(aramis_text('form_phone_placeholder')); ?>" />
          </div>
          <div class="field">
            <label for="fService"><?php echo aramis_text_e('form_service_label'); ?></label>
            <select id="fService" class="control" required>
              <option value="">--- انتخاب گزینه ---</option>
              <?php foreach (aramis_text_lines('form_service_choices') as $service_choice) : ?>
                <option value="<?php echo esc_attr($service_choice); ?>"><?php echo esc_html($service_choice); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label for="fArea"><?php echo aramis_text_e('form_area_label'); ?></label>
            <select id="fArea" class="control">
              <?php
              $area_choices = aramis_text_lines('form_area_choices');
              foreach ($area_choices as $ac) : ?>
                <option value="<?php echo esc_attr($ac); ?>" <?php selected($default_area, $ac); ?>><?php echo esc_html($ac); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field full">
            <label for="fNotes"><?php echo aramis_text_e('form_notes_label'); ?></label>
            <textarea id="fNotes" rows="3" class="control" placeholder="<?php echo esc_attr(aramis_text('form_notes_placeholder')); ?>"></textarea>
          </div>

          <?php if (aramis_get_option('enable_map_picker')) : ?>
          <div class="field full">
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:8px;">
              <label style="margin-bottom:0;"><?php echo esc_html(str_replace('📍', '', aramis_text('form_map_toggle'))); ?> (اختیاری)</label>
              <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <button type="button" class="btn btn-outline btn-sm" id="toggleMapBtn"><?php echo aramis_text_e('form_map_toggle'); ?></button>
                <button type="button" class="btn btn-outline btn-sm" id="clearLocBtn" style="display:none;">✕ حذف موقعیت</button>
              </div>
            </div>
            <input type="hidden" id="fLat" name="lat" />
            <input type="hidden" id="fLng" name="lng" />
            <div id="locStatus" style="font-size:0.83rem; color:var(--muted); margin-bottom:8px;">
              <?php echo aramis_text_e('form_map_hint'); ?>
            </div>
            <div id="mapWrap" style="display:none; border:1.5px solid var(--border); border-radius:14px; overflow:hidden; background:#f8fafc;">
              <div style="padding:10px 12px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; border-bottom:1px solid var(--border); font-size:0.82rem; color:var(--muted);">
                <span><?php echo aramis_text_e('form_map_click_hint'); ?></span>
                <button type="button" class="btn btn-outline btn-sm" id="myLocBtn" style="padding:5px 10px; font-size:0.78rem;"><?php echo aramis_text_e('form_locate_btn'); ?></button>
              </div>
              <div id="aramisMap" style="width:100%; height:280px;"></div>
            </div>
          </div>
          <?php endif; ?>
          <!-- Conditional Captcha (shown after 3 attempts in 30 minutes) -->
          <div class="field full" id="captchaBox" style="display:none; background:var(--primary-soft); border:1.5px solid var(--primary); border-radius:12px; padding:14px;">
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
              <label for="fCaptcha" id="captchaLabel" style="margin-bottom:0; color:var(--primary-dark);"><?php echo aramis_text_e('form_captcha_label'); ?></label>
              <button type="button" class="btn btn-outline btn-sm" id="refreshCaptchaBtn" style="padding:4px 10px; font-size:0.78rem;"><?php echo aramis_text_e('form_captcha_new'); ?></button>
            </div>
            <input type="hidden" id="fCaptchaToken" />
            <input id="fCaptcha" type="text" inputmode="numeric" class="control" placeholder="پاسخ عددی را وارد کنید" />
          </div>
        </div>
        <button type="submit" class="btn btn-primary" style="margin-top:14px; min-width:220px;"><?php echo aramis_text_e('form_submit'); ?></button>
        <div id="formOk" style="display:none; margin-top:14px; padding:14px; border-radius:12px; font-weight:700;"></div>
      </form>
    </div>
  </div>
</section>
