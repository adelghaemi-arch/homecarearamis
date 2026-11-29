<?php
if (!defined('ABSPATH')) {
    exit;
}
$default_area = $args['default_area'] ?? 'سعادت‌آباد';
$sla_text     = aramis_get_option('sla_text') ?: 'حدود ۱ ساعت';
?>
<section class="section" id="admission">
  <div class="container">
    <span class="eyebrow">پذیرش آنلاین</span>
    <h2 class="section-title">فرم پذیرش و ثبت درخواست خدمات در منزل</h2>
    <p class="section-sub">
      پس از ثبت درخواست، کارشناسان آرامیس شرایط بیمار را بررسی کرده و ظرف <?php echo esc_html($sla_text); ?> جهت هماهنگی با شما تماس می‌گیرند.
    </p>

    <div class="form-card">
      <form id="admissionForm">
        <div class="form-grid">
          <div class="field">
            <label for="fName">نام و نام خانوادگی *</label>
            <input id="fName" class="control" required placeholder="نام و نام خانوادگی" />
          </div>
          <div class="field">
            <label for="fPhone">شماره تماس *</label>
            <input id="fPhone" type="tel" class="control" required placeholder="۰۹۱۲۳۴۵۶۷۸۹" />
          </div>
          <div class="field">
            <label for="fService">نوع خدمت یا بسته مورد نیاز *</label>
            <select id="fService" class="control" required>
              <option value="">--- انتخاب گزینه ---</option>
              <option value="ویزیت پزشک در منزل">ویزیت پزشک در منزل</option>
              <option value="اعزام پرستار سالمند و بیمار">پرستار سالمند و بیمار</option>
              <option value="تزریقات، سرم‌تراپی و پانسمان">تزریقات، سرم‌تراپی و پانسمان</option>
              <option value="نمونه‌گیری آزمایش در منزل">آزمایش در منزل</option>
              <option value="راه‌اندازی ICU هوشمند در منزل">ICU هوشمند در منزل</option>
              <option value="سونوگرافی و اکوکاردیوگرافی در منزل">سونوگرافی و اکوکاردیوگرافی در منزل</option>
              <option value="بسته ویزیت و چکاپ در منزل">بسته ویزیت و چکاپ در منزل</option>
              <option value="بسته مراقبت از سالمند و بیمار">بسته مراقبت از سالمند و بیمار</option>
              <option value="بسته تزریقات، سرم و پانسمان">بسته تزریقات، سرم و پانسمان</option>
              <option value="بسته ICU هوشمند در منزل">بسته ICU هوشمند در منزل</option>
              <option value="خدمات سازمانی و قرارداد B2B">خدمات سازمانی و قرارداد B2B</option>
              <option value="دریافت کاتالوگ خدمات سازمانی (B2B)">دریافت کاتالوگ خدمات سازمانی (B2B)</option>
              <option value="سایر خدمات">سایر خدمات</option>
            </select>
          </div>
          <div class="field">
            <label for="fArea">منطقه تهران *</label>
            <select id="fArea" class="control">
              <?php
              $area_choices = ['سعادت‌آباد', 'الهیه و فرشته', 'نیاوران و فرمانیه', 'شهرک غرب', 'قیطریه و شریعتی', 'پاسداران و دروس', 'سایر مناطق تهران'];
              foreach ($area_choices as $ac) : ?>
                <option value="<?php echo esc_attr($ac); ?>" <?php selected($default_area, $ac); ?>><?php echo esc_html($ac); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field full">
            <label for="fNotes">آدرس کوتاه و توضیحات شرایط بیمار</label>
            <textarea id="fNotes" rows="3" class="control" placeholder="آدرس کوتاه و توضیح نیاز درمانی بیمار..."></textarea>
          </div>

          <?php if (aramis_get_option('enable_map_picker')) : ?>
          <div class="field full">
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:8px;">
              <label style="margin-bottom:0;">ثبت موقعیت روی نقشه (اختیاری)</label>
              <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <button type="button" class="btn btn-outline btn-sm" id="toggleMapBtn">📍 ثبت موقعیت روی نقشه</button>
                <button type="button" class="btn btn-outline btn-sm" id="clearLocBtn" style="display:none;">✕ حذف موقعیت</button>
              </div>
            </div>
            <input type="hidden" id="fLat" name="lat" />
            <input type="hidden" id="fLng" name="lng" />
            <div id="locStatus" style="font-size:0.83rem; color:var(--muted); margin-bottom:8px;">
              در صورت تمایل می‌توانید نقطه دقیق منزل را روی نقشه انتخاب کنید (سایت به‌صورت خودکار دسترسی موقعیت نمی‌خواهد).
            </div>
            <div id="mapWrap" style="display:none; border:1.5px solid var(--border); border-radius:14px; overflow:hidden; background:#f8fafc;">
              <div style="padding:10px 12px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; border-bottom:1px solid var(--border); font-size:0.82rem; color:var(--muted);">
                <span>روی نقشه کلیک کنید یا نشانگر را جابه‌جا نمایید</span>
                <button type="button" class="btn btn-outline btn-sm" id="myLocBtn" style="padding:5px 10px; font-size:0.78rem;">🎯 یافتن موقعیت من (با اجازه شما)</button>
              </div>
              <div id="aramisMap" style="width:100%; height:280px;"></div>
            </div>
          </div>
          <?php endif; ?>
          <!-- Conditional Captcha (shown after 3 attempts in 30 minutes) -->
          <div class="field full" id="captchaBox" style="display:none; background:var(--primary-soft); border:1.5px solid var(--primary); border-radius:12px; padding:14px;">
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
              <label for="fCaptcha" id="captchaLabel" style="margin-bottom:0; color:var(--primary-dark);">سوال امنیتی:</label>
              <button type="button" class="btn btn-outline btn-sm" id="refreshCaptchaBtn" style="padding:4px 10px; font-size:0.78rem;">↻ سوال جدید</button>
            </div>
            <input type="hidden" id="fCaptchaToken" />
            <input id="fCaptcha" type="text" inputmode="numeric" class="control" placeholder="پاسخ عددی را وارد کنید" />
          </div>
        </div>
        <button type="submit" class="btn btn-primary" style="margin-top:14px; min-width:220px;">ثبت نهایی درخواست</button>
        <div id="formOk" style="display:none; margin-top:14px; padding:14px; border-radius:12px; font-weight:700;"></div>
      </form>
    </div>
  </div>
</section>
