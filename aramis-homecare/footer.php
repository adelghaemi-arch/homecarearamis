<?php
if (!defined('ABSPATH')) {
    exit;
}
$brand       = aramis_get_option('brand_name');
$slogan      = aramis_get_option('slogan');
$address     = aramis_get_option('address');
$phone1      = aramis_get_option('phone_1');
$phone1_t    = aramis_get_option('phone_1_tel');
$phone2      = aramis_get_option('phone_2');
$phone2_t    = aramis_get_option('phone_2_tel');
$home_url    = home_url('/');
$areas       = get_posts(['post_type' => 'aramis_area', 'posts_per_page' => 6, 'post_status' => 'publish']);
$footer_logo = aramis_footer_logo_url();
$footer_menu = aramis_text_pairs('footer_links');
?>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <?php if ($footer_logo) : ?>
          <a href="<?php echo esc_url($home_url); ?>" class="footer-logo-link">
            <img src="<?php echo esc_url($footer_logo); ?>" alt="<?php echo esc_attr($brand); ?>" loading="lazy" />
          </a>
        <?php endif; ?>
        <h3><?php echo esc_html($brand); ?></h3>
        <p style="font-size:0.88rem; color:var(--footer-accent); font-weight:700; margin-bottom:6px;"><?php echo esc_html($slogan); ?></p>
        <p style="font-size:0.86rem;">📍 <?php echo esc_html($address); ?></p>
        <p style="font-size:0.86rem; margin-top:6px;">
          <a href="tel:<?php echo esc_attr($phone1_t); ?>" style="color:var(--footer-accent); font-weight:700;"><?php echo aramis_phone_html($phone1); ?></a>
          &nbsp;|&nbsp;
          <a href="tel:<?php echo esc_attr($phone2_t); ?>" style="color:var(--footer-accent);"><?php echo aramis_phone_html($phone2); ?></a>
        </p>
        <?php $enamad = aramis_get_option('enamad_code'); if ($enamad) : ?>
          <div class="enamad-box" style="margin-top:14px; background:#fff; padding:8px; border-radius:10px; display:inline-block;">
            <?php echo $enamad; ?>
          </div>
        <?php endif; ?>
      </div>
      <div>
        <h3><?php echo aramis_text_e('footer_services_title'); ?></h3>
        <ul>
          <?php
          $home_service_links = is_front_page() ? [
              home_url('/home-visit-doctor/') => 'ویزیت پزشک در منزل تهران',
              home_url('/home-lab-tests-north-west-tehran/') => 'آزمایش در منزل شمال و غرب تهران',
          ] : [];
          foreach ($footer_menu as $item) :
              $link = $item['b'];
              if (strpos($link, 'http') !== 0) {
                  $link = $home_url . ltrim($link, '/');
              }
              if (is_front_page() && untrailingslashit($link) === untrailingslashit(home_url('/home-lab-tests/'))) {
                  $link = home_url('/home-lab-tests-north-west-tehran/');
              }
              foreach ($home_service_links as $service_link => $service_label) {
                  if (untrailingslashit($link) === untrailingslashit($service_link)) unset($home_service_links[$service_link]);
              }
              ?>
            <li><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($item['a']); ?></a></li>
          <?php endforeach; ?>
          <?php foreach ($home_service_links as $link => $label) : ?>
            <li><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($label); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h3><?php echo aramis_text_e('footer_areas_title'); ?></h3>
        <ul>
          <?php foreach ($areas as $a) : ?>
            <li><a href="<?php echo esc_url(get_permalink($a)); ?>"><?php echo esc_html($a->post_title); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <div style="border-top:1px solid rgba(255,255,255,0.1); padding-top:16px; font-size:0.8rem; display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px;">
      <span><?php echo esc_html(aramis_get_option('footer_copyright') ?: ('© ' . $brand)); ?></span>
      <span><?php echo aramis_phone_html($phone1 . ' | ' . $phone2); ?></span>
    </div>
  </div>
</footer>

<!-- 5-Item Mobile Bottom Navigation (Crisp SVG Icons) -->
<nav class="mobile-sticky" aria-label="ناوبری پایین موبایل">
  <a href="<?php echo esc_url($home_url); ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
    <span><?php echo aramis_text_e('bn_home'); ?></span>
  </a>
  <a href="<?php echo esc_url($home_url . '#services'); ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/></svg>
    <span><?php echo aramis_text_e('bn_services'); ?></span>
  </a>
  <a href="<?php echo esc_url(aramis_admission_href($home_url . '#admission')); ?>"<?php echo aramis_admission_link_attrs(); ?> class="ms-center">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></svg>
    <span><?php echo aramis_text_e('bn_admission'); ?></span>
  </a>
  <a href="<?php echo esc_url($home_url . '#packages'); ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
    <span><?php echo aramis_text_e('bn_packages'); ?></span>
  </a>
  <a href="tel:<?php echo esc_attr($phone1_t); ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
    <span><?php echo aramis_text_e('bn_contact'); ?></span>
  </a>
</nav>

<?php wp_footer(); ?>
</body>
</html>
