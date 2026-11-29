<?php
if (!defined('ABSPATH')) {
    exit;
}
$brand    = aramis_get_option('brand_name');
$slogan   = aramis_get_option('slogan');
$address  = aramis_get_option('address');
$phone1   = aramis_get_option('phone_1');
$phone1_t = aramis_get_option('phone_1_tel');
$phone2   = aramis_get_option('phone_2');
$home_url = home_url('/');
$areas    = get_posts(['post_type' => 'aramis_area', 'posts_per_page' => 6, 'post_status' => 'publish']);
?>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h3><?php echo esc_html($brand); ?></h3>
        <p style="font-size:0.88rem; color:#5eead4; font-weight:700; margin-bottom:6px;"><?php echo esc_html($slogan); ?></p>
        <p style="font-size:0.86rem;">📍 <?php echo esc_html($address); ?></p>
      </div>
      <div>
        <h3>خدمات</h3>
        <ul>
          <li><a href="<?php echo esc_url($home_url . '#services'); ?>">ویزیت پزشک در منزل</a></li>
          <li><a href="<?php echo esc_url($home_url . '#services'); ?>">تزریقات، سرم و پانسمان</a></li>
          <li><a href="<?php echo esc_url($home_url . '#services'); ?>">ICU هوشمند در منزل</a></li>
          <li><a href="<?php echo esc_url($home_url . '#b2b'); ?>">خدمات سازمانی (B2B)</a></li>
        </ul>
      </div>
      <div>
        <h3>مناطق تحت پوشش تهران</h3>
        <ul>
          <?php foreach ($areas as $a) : ?>
            <li><a href="<?php echo esc_url(get_permalink($a)); ?>"><?php echo esc_html($a->post_title); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <div style="border-top:1px solid rgba(255,255,255,0.1); padding-top:16px; font-size:0.8rem; display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px;">
      <span>© <?php echo esc_html($brand); ?></span>
      <span><?php echo esc_html($phone1 . ' | ' . $phone2); ?></span>
    </div>
  </div>
</footer>

<div class="mobile-sticky">
  <a href="tel:<?php echo esc_attr($phone1_t); ?>" style="background:var(--primary-light); color:var(--primary-dark);">☎ تماس با آرامیس</a>
  <a href="<?php echo esc_url($home_url . '#admission'); ?>" style="background:var(--primary); color:#fff;">📝 ثبت درخواست</a>
  <a href="<?php echo esc_url($home_url . '#packages'); ?>" style="background:var(--bg-alt); color:var(--text);">📦 بسته‌ها</a>
</div>

<?php wp_footer(); ?>
</body>
</html>
