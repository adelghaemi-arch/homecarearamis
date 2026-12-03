<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * WordPress Admin Menu: تحلیل سئو و سرچ کنسول (GSC API + CSV Import + Strategic Analyzer)
 */
add_action('admin_menu', function () {
    add_submenu_page(
        'aramis-settings',
        'تحلیل سئو و سرچ کنسول',
        'تحلیل سئو (GSC)',
        'manage_options',
        'aramis-seo-analytics',
        'aramis_render_seo_analytics_page'
    );
});

function aramis_default_gsc_rows(): array {
    return [
        ['q' => 'آرامیس', 'c' => 5, 'i' => 331],
        ['q' => 'پرستاری در منزل', 'c' => 5, 'i' => 222],
        ['q' => 'مراقبت تسکینی در منزل', 'c' => 4, 'i' => 54],
        ['q' => 'فیزیوتراپی در منزل', 'c' => 3, 'i' => 345],
        ['q' => 'تزریقات در منزل شبانه روزی', 'c' => 3, 'i' => 243],
        ['q' => 'طب تسکینی چیست', 'c' => 3, 'i' => 214],
        ['q' => 'تزریقات در منزل', 'c' => 2, 'i' => 306],
        ['q' => 'ویزیت پزشک عمومی در منزل تهران', 'c' => 2, 'i' => 115],
        ['q' => 'فیزیوتراپی در منزل تهران', 'c' => 0, 'i' => 297],
        ['q' => 'آزمایش در منزل تهران', 'c' => 0, 'i' => 214],
        ['q' => 'فیزیوتراپی در منزل در تهران', 'c' => 0, 'i' => 189],
        ['q' => 'آزمایش در منزل', 'c' => 0, 'i' => 170],
        ['q' => 'خدمات پرستاری در منزل', 'c' => 0, 'i' => 139],
        ['q' => 'آزمایش در منزل شمال تهران', 'c' => 0, 'i' => 133],
        ['q' => 'icu در منزل', 'c' => 0, 'i' => 129],
        ['q' => 'تزریق در منزل تهران', 'c' => 0, 'i' => 123],
        ['q' => 'ویزیت در منزل تهران', 'c' => 0, 'i' => 122],
        ['q' => 'فیزیوتراپی در منزل توسط خانم', 'c' => 0, 'i' => 106],
        ['q' => 'رادیولوژی در منزل تهران', 'c' => 0, 'i' => 102],
        ['q' => 'آزمایش در منزل غرب تهران', 'c' => 0, 'i' => 90],
        ['q' => 'فیزیوتراپی در منزل با بیمه', 'c' => 0, 'i' => 86],
        ['q' => 'ای سی یو در منزل', 'c' => 0, 'i' => 76],
        ['q' => 'ویزیت متخصص داخلی در منزل تهران', 'c' => 0, 'i' => 72],
        ['q' => 'آزمایش خون در منزل شمال تهران', 'c' => 0, 'i' => 55],
        ['q' => 'سونوگرافی در منزل تهران', 'c' => 0, 'i' => 54],
        ['q' => 'قیمت خدمات پرستاری در منزل تهران', 'c' => 0, 'i' => 44],
        ['q' => 'رادیولوژی در منزل شمال تهران', 'c' => 0, 'i' => 31],
        ['q' => 'آزمایش در منزل با بیمه تامین اجتماعی', 'c' => 0, 'i' => 30],
        ['q' => 'سونوگرافی در منزل شمال تهران', 'c' => 0, 'i' => 29],
        ['q' => 'نرخ ویزیت پزشک عمومی در منزل', 'c' => 0, 'i' => 28],
        ['q' => 'هزینه ویزیت پزشک عمومی در منزل', 'c' => 0, 'i' => 24],
    ];
}

/**
 * Fetch live data from Google Search Console API if Access Token is provided
 */
function aramis_fetch_gsc_live(string $site_url, string $access_token): array {
    $end   = gmdate('Y-m-d');
    $start = gmdate('Y-m-d', strtotime('-90 days'));
    $api   = 'https://www.googleapis.com/webmasters/v3/sites/' . rawurlencode($site_url) . '/searchAnalytics/query';

    $res = wp_remote_post($api, [
        'timeout' => 15,
        'headers' => [
            'Authorization' => 'Bearer ' . $access_token,
            'Content-Type'  => 'application/json',
        ],
        'body' => wp_json_encode([
            'startDate'  => $start,
            'endDate'    => $end,
            'dimensions' => ['query'],
            'rowLimit'   => 100,
        ]),
    ]);

    if (is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200) {
        return ['error' => 'خطا در اتصال به Google Search Console API. لطفاً توکن دسترسی و آدرس سایت را بررسی کنید.'];
    }

    $body = json_decode((string) wp_remote_retrieve_body($res), true);
    $rows = [];
    foreach (($body['rows'] ?? []) as $r) {
        $rows[] = [
            'q' => (string) ($r['keys'][0] ?? ''),
            'c' => (int) ($r['clicks'] ?? 0),
            'i' => (int) ($r['impressions'] ?? 0),
        ];
    }
    return ['rows' => $rows];
}

function aramis_render_seo_analytics_page(): void {
    if (!current_user_can('manage_options')) {
        return;
    }

    $notice = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aramis_gsc_nonce']) && wp_verify_nonce($_POST['aramis_gsc_nonce'], 'aramis_gsc_action')) {
        // 1. Live GSC API Sync
        if (!empty($_POST['gsc_sync'])) {
            $site_url = sanitize_text_field(wp_unslash($_POST['gsc_site_url'] ?? 'sc-domain:homecarearamis.ir'));
            if (strpos($site_url, 'resource_id=') !== false) {
                $parts = wp_parse_url($site_url);
                if (!empty($parts['query'])) {
                    parse_str($parts['query'], $qs);
                    if (!empty($qs['resource_id'])) {
                        $site_url = sanitize_text_field($qs['resource_id']);
                    }
                }
            }
            $token    = sanitize_text_field(wp_unslash($_POST['gsc_access_token'] ?? ''));
            update_option('aramis_gsc_site_url', $site_url);
            if ($token) {
                $fetched = aramis_fetch_gsc_live($site_url, $token);
                if (!empty($fetched['rows'])) {
                    update_option('aramis_gsc_rows', $fetched['rows']);
                    $notice = '✓ داده‌های ۹۰ روز اخیر با موفقیت از Google Search Console دریافت شد.';
                } else {
                    $notice = '✕ ' . ($fetched['error'] ?? 'داده‌ای دریافت نشد.');
                }
            }
        }

        // 2. CSV Import from GSC
        if (!empty($_POST['gsc_csv_import']) && !empty($_FILES['gsc_csv']['tmp_name'])) {
            $handle = fopen($_FILES['gsc_csv']['tmp_name'], 'r');
            $parsed = [];
            if ($handle) {
                $row_i = 0;
                while (($data = fgetcsv($handle)) !== false) {
                    $row_i++;
                    if ($row_i === 1 || count($data) < 3) continue;
                    $parsed[] = [
                        'q' => sanitize_text_field($data[0]),
                        'c' => (int) $data[1],
                        'i' => (int) $data[2],
                    ];
                }
                fclose($handle);
            }
            if (!empty($parsed)) {
                update_option('aramis_gsc_rows', $parsed);
                $notice = '✓ فایل CSV سرچ کنسول با موفقیت ایمپورت و تحلیل شد (' . count($parsed) . ' کلیدواژه).';
            }
        }

        // 3. One-click Seed Golden GSC SEO/GEO Pages
        if (!empty($_POST['gsc_seed_pages']) && function_exists('aramis_seed_gsc_seo_pages')) {
            $cnt    = aramis_seed_gsc_seo_pages();
            $notice = $cnt > 0
                ? '✓ ' . $cnt . ' صفحه و مقاله تخصصی سئو و GEO با موفقیت ساخته و منتشر شد.'
                : '✓ همه صفحات و مقالات تخصصی سئو قبلاً روی سایت ایجاد شده‌اند.';
        }

        // 4. One-click Bulk Instant Indexing (Google WebSub + IndexNow)
        if (!empty($_POST['gsc_bulk_index']) && function_exists('aramis_bulk_instant_index')) {
            $notice = '✓ ' . aramis_bulk_instant_index();
        }

        // 5. One-click Regenerate 1200x675 Google Discover Featured Images
        if (!empty($_POST['gsc_fix_discover_imgs']) && function_exists('aramis_regenerate_discover_thumbnails')) {
            $fixed  = aramis_regenerate_discover_thumbnails();
            $notice = '✓ تعداد ' . $fixed . ' تصویر شاخص با موفقیت به سایز استاندارد گوگل دیسکاور (1200×675) تبدیل شد.';
        }
    }

    $rows = get_option('aramis_gsc_rows');
    if (!is_array($rows) || empty($rows)) {
        $rows = aramis_default_gsc_rows();
    }

    // Compute Quick Wins (High Impressions, 0 Clicks)
    $quick_wins = array_values(array_filter($rows, fn($r) => (int) $r['c'] === 0 && (int) $r['i'] >= 50));
    usort($quick_wins, fn($a, $b) => $b['i'] <=> $a['i']);

    $total_clicks = array_sum(array_column($rows, 'c'));
    $total_imp    = array_sum(array_column($rows, 'i'));
    $site_url     = get_option('aramis_gsc_site_url', 'sc-domain:homecarearamis.ir');
    ?>
    <div class="wrap" dir="rtl" style="max-width:1180px;">
      <h1>تحلیل هوشمند سئو و گوگل سرچ کنسول آرامیس</h1>
      <?php if ($notice) : ?>
        <div class="notice notice-info"><p><strong><?php echo esc_html($notice); ?></strong></p></div>
      <?php endif; ?>

      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin:18px 0;">
        <div style="background:#fff;padding:18px;border-radius:12px;border:1px solid #d9e5e7;">
          <div style="color:#52667a;font-size:13px;">کل کلیک‌ها (بازه ذخیره)</div>
          <strong style="font-size:24px;color:#0b6e75;"><?php echo esc_html((string) $total_clicks); ?></strong>
        </div>
        <div style="background:#fff;padding:18px;border-radius:12px;border:1px solid #d9e5e7;">
          <div style="color:#52667a;font-size:13px;">کل نمایش‌ها (Impressions)</div>
          <strong style="font-size:24px;color:#074e53;"><?php echo esc_html((string) $total_imp); ?></strong>
        </div>
        <div style="background:#fff;padding:18px;border-radius:12px;border:1px solid #d9e5e7;">
          <div style="color:#52667a;font-size:13px;">فرصت‌های طلایی (نمایش بالا، ۰ کلیک)</div>
          <strong style="font-size:24px;color:#d97706;"><?php echo esc_html((string) count($quick_wins)); ?> کلیدواژه</strong>
        </div>
      </div>

      <!-- Connection & Import -->
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:16px;margin-bottom:24px;">
        <form method="post" style="background:#fff;padding:18px;border-radius:12px;border:1px solid #d9e5e7;">
          <?php wp_nonce_field('aramis_gsc_action', 'aramis_gsc_nonce'); ?>
          <h2 style="margin-top:0;">۱. اتصال مستقیم به Google Search Console API</h2>
          <p><label>آدرس Property در سرچ کنسول:<br/><input type="text" dir="ltr" name="gsc_site_url" value="<?php echo esc_attr($site_url); ?>" class="regular-text" style="width:100%;" /></label></p>
          <p><label>OAuth Access Token:<br/><input type="password" dir="ltr" name="gsc_access_token" placeholder="ya29...." class="regular-text" style="width:100%;" /></label></p>
          <button type="submit" name="gsc_sync" value="1" class="button button-primary">دریافت زنده ۹۰ روز اخیر از GSC</button>
        </form>

        <form method="post" enctype="multipart/form-data" style="background:#fff;padding:18px;border-radius:12px;border:1px solid #d9e5e7;">
          <?php wp_nonce_field('aramis_gsc_action', 'aramis_gsc_nonce'); ?>
          <h2 style="margin-top:0;">۲. ایمپورت سریع فایل CSV خروجی سرچ کنسول</h2>
          <p>فایل <code>Queries.csv</code> خروجی گرفته از <a href="https://search.google.com/search-console" target="_blank" rel="noopener"><strong>گوگل سرچ کنسول</strong></a> (Performance ← Export ← Download CSV) را اینجا بارگذاری کنید (ساده‌ترین روش بدون نیاز به توکن):</p>
          <p><input type="file" name="gsc_csv" accept=".csv" required /></p>
          <button type="submit" name="gsc_csv_import" value="1" class="button button-secondary">بارگذاری و تحلیل CSV</button>
        </form>
      </div>

      <form method="post" style="background:#f2fafa;padding:16px 20px;border-radius:12px;border:1px solid #b8dcde;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <?php wp_nonce_field('aramis_gsc_action', 'aramis_gsc_nonce'); ?>
        <div>
          <strong style="color:#074e53;display:block;">ساخت خودکار ۴ صفحه طلایی سئو و GEO (بر اساس دیتای ۳ ماه اخیر سرچ کنسول)</strong>
          <span style="font-size:12px;color:#52667a;">فیزیوتراپی توسط خانم/بیمه • آزمایش شمال و غرب تهران • ICU در منزل • راهنمای تعرفه و هزینه</span>
        </div>
          <button type="submit" name="gsc_seed_pages" value="1" class="button button-primary">ساخت خودکار صفحات و مقالات سئو</button>
          <button type="submit" name="gsc_bulk_index" value="1" class="button button-secondary" style="margin-right:8px;">ارسال آنی همه لینک‌ها به گوگل و IndexNow</button>
          <button type="submit" name="gsc_fix_discover_imgs" value="1" class="button button-secondary" style="margin-right:8px;">تبدیل عکس‌های شاخص به 1200px (دیسکاور)</button>
      </form>

      <!-- Quick Wins Table -->
      <div style="background:#fff;padding:20px;border-radius:12px;border:1px solid #d9e5e7;">
        <h2 style="margin-top:0;color:#074e53;">فرصت‌های طلایی سئو (نمایش بالا بدون کلیک — اولویت فوری تولید محتوا و بهبود Title)</h2>
        <table class="widefat striped">
          <thead>
            <tr>
              <th>کلیدواژه</th>
              <th>نمایش (Impressions)</th>
              <th>کلیک</th>
              <th>پیشنهاد ساختار سایت و سئو</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (array_slice($quick_wins, 0, 20) as $r) :
              $q = $r['q'];
              $advice = 'بهینه‌سازی Title و Meta Description + افزودن FAQ مرتبط';
              if (str_contains($q, 'شمال تهران') || str_contains($q, 'غرب تهران')) {
                  $advice = 'لینک‌سازی به صفحات اختصاصی مناطق (/areas/saadat-abad/ و شمال/غرب تهران)';
              } elseif (str_contains($q, 'قیمت') || str_contains($q, 'نرخ') || str_contains($q, 'هزینه')) {
                  $advice = 'افزودن جدول شفاف تعرفه و عوامل تعیین قیمت + اسکیمای FAQ';
              } elseif (str_contains($q, 'بیمه')) {
                  $advice = 'افزودن بخش «شرایط بیمه تکمیلی و تامین اجتماعی» در صفحه آزمایش و فیزیوتراپی';
              } elseif (str_contains($q, 'خانم')) {
                  $advice = 'تاکید شفاف بر امکان اعزام فیزیوتراپیست و پرستار خانم در تیتر و متن صفحه';
              } elseif (str_contains($q, 'icu') || str_contains($q, 'ای سی یو')) {
                  $advice = 'تقویت صفحه اختصاصی /home-icu/ با ویدئوی آپارات و چک‌لیست تجهیزات';
              }
            ?>
              <tr>
                <td><strong><?php echo esc_html($q); ?></strong></td>
                <td><?php echo esc_html((string) $r['i']); ?></td>
                <td><?php echo esc_html((string) $r['c']); ?></td>
                <td><?php echo esc_html($advice); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php
}
