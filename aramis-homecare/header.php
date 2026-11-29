<?php
if (!defined('ABSPATH')) {
    exit;
}
$brand    = aramis_get_option('brand_name');
$subtitle = aramis_get_option('brand_subtitle');
$slogan   = aramis_get_option('slogan');
$phone1   = aramis_get_option('phone_1');
$phone1_t = aramis_get_option('phone_1_tel');
$phone2   = aramis_get_option('phone_2');
$phone2_t = aramis_get_option('phone_2_tel');
$logo     = aramis_get_option('logo_url');
$home_url = home_url('/');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <meta name="geo.region" content="IR-07" />
  <meta name="geo.placename" content="Tehran" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="topbar">
  <div class="container topbar-inner">
    <div><?php echo esc_html($slogan); ?> • کیفیت، اعتماد و تجربه</div>
    <div class="topbar-left">
      <a href="tel:<?php echo esc_attr($phone1_t); ?>">☎ <?php echo esc_html($phone1); ?></a>
      <a href="tel:<?php echo esc_attr($phone2_t); ?>">📱 <?php echo esc_html($phone2); ?></a>
    </div>
  </div>
</div>

<header class="header">
  <div class="container header-inner">
    <a href="<?php echo esc_url($home_url); ?>" class="brand">
      <div class="brand-logo">
        <?php if ($logo) : ?>
          <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($brand); ?>" />
        <?php else : ?>
          <strong style="color:#0b6e75">آرامیس</strong>
        <?php endif; ?>
      </div>
      <div class="brand-text">
        <strong><?php echo esc_html($brand); ?></strong>
        <span><?php echo esc_html($subtitle); ?></span>
      </div>
    </a>

    <nav class="nav" aria-label="منوی اصلی">
      <div class="nav-item">
        <a href="<?php echo esc_url($home_url . '#services'); ?>" class="nav-link">خدمات تخصصی <span class="nav-caret">▾</span></a>
        <div class="dropdown mega">
          <a href="<?php echo esc_url($home_url . '#services'); ?>"><span>01</span> ویزیت پزشک عمومی و متخصص</a>
          <a href="<?php echo esc_url($home_url . '#services'); ?>"><span>02</span> راه‌اندازی ICU هوشمند در منزل</a>
          <a href="<?php echo esc_url($home_url . '#services'); ?>"><span>03</span> تزریقات، سرم‌تراپی و پانسمان</a>
          <a href="<?php echo esc_url($home_url . '#services'); ?>"><span>04</span> نمونه‌گیری آزمایش در منزل</a>
          <a href="<?php echo esc_url($home_url . '#services'); ?>"><span>05</span> سونوگرافی و اکو در منزل</a>
          <a href="<?php echo esc_url($home_url . '#services'); ?>"><span>06</span> طب تسکینی و مدیریت درد</a>
          <a href="<?php echo esc_url($home_url . '#services'); ?>"><span>07</span> مراقبت بیماران تنفسی و اعصاب</a>
          <a href="<?php echo esc_url($home_url . '#services'); ?>"><span>08</span> مشاوره تغذیه و فلوشیپ خواب</a>
        </div>
      </div>

      <?php if (aramis_get_option('show_packages')) : ?>
        <a href="<?php echo esc_url($home_url . '#packages'); ?>" class="nav-link">بسته‌های خدمات</a>
      <?php endif; ?>

      <?php if (aramis_get_option('show_b2b')) : ?>
        <a href="<?php echo esc_url($home_url . '#b2b'); ?>" class="nav-link">خدمات سازمانی</a>
      <?php endif; ?>

      <?php if (aramis_get_option('show_videos')) : ?>
        <a href="<?php echo esc_url($home_url . '#videos'); ?>" class="nav-link">ویدئوها</a>
      <?php endif; ?>

      <?php if (aramis_get_option('show_faq')) : ?>
        <a href="<?php echo esc_url($home_url . '#faq'); ?>" class="nav-link">سوالات متداول</a>
      <?php endif; ?>

      <a href="<?php echo esc_url($home_url . '#contact'); ?>" class="nav-link">تماس با ما</a>
    </nav>

    <div class="header-actions">
      <a href="tel:<?php echo esc_attr($phone1_t); ?>" class="phone-pill">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        <span><?php echo esc_html($phone1); ?></span>
      </a>
      <a href="<?php echo esc_url($home_url . '#admission'); ?>" class="btn btn-primary btn-sm">ثبت درخواست</a>
      <button class="mobile-menu-btn" id="menuBtn" aria-label="منو">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
    </div>
  </div>

  <!-- Professional Slide-Over Mobile Sidebar -->
  <div class="mobile-backdrop" id="mobileBackdrop" onclick="aramisCloseMenu()"></div>
  <aside class="mobile-sidebar" id="mobileDrawer" aria-label="منوی موبایل">
    <div class="ms-head">
      <div>
        <strong style="display:block; font-size:0.95rem;"><?php echo esc_html($brand); ?></strong>
        <span style="font-size:0.72rem; color:#d6f2f2;"><?php echo esc_html($slogan); ?></span>
      </div>
      <button class="ms-close" type="button" onclick="aramisCloseMenu()" aria-label="بستن منو">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="ms-body">
      <a href="<?php echo esc_url($home_url); ?>" class="m-link" onclick="aramisCloseMenu()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg><span>صفحه اصلی</span></a>
      <a href="<?php echo esc_url($home_url . '#services'); ?>" class="m-link" onclick="aramisCloseMenu()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/></svg><span>خدمات تخصصی آرامیس</span></a>
      <?php if (aramis_get_option('show_packages')) : ?>
        <a href="<?php echo esc_url($home_url . '#packages'); ?>" class="m-link" onclick="aramisCloseMenu()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg><span>بسته‌های خدمات در منزل</span></a>
      <?php endif; ?>
      <?php if (aramis_get_option('show_b2b')) : ?>
        <a href="<?php echo esc_url($home_url . '#b2b'); ?>" class="m-link" onclick="aramisCloseMenu()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="9" y1="22" x2="9" y2="18"/><line x1="15" y1="22" x2="15" y2="18"/><line x1="8" y1="6" x2="10" y2="6"/><line x1="14" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="10" y2="10"/><line x1="14" y1="10" x2="16" y2="10"/></svg><span>خدمات سازمانی (B2B)</span></a>
      <?php endif; ?>
      <?php if (aramis_get_option('show_videos')) : ?>
        <a href="<?php echo esc_url($home_url . '#videos'); ?>" class="m-link" onclick="aramisCloseMenu()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg><span>ویدئوهای آموزشی</span></a>
      <?php endif; ?>
      <a href="<?php echo esc_url($home_url . '#admission'); ?>" class="m-link" onclick="aramisCloseMenu()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></svg><span>فرم پذیرش آنلاین</span></a>
      <?php if (aramis_get_option('show_faq')) : ?>
        <a href="<?php echo esc_url($home_url . '#faq'); ?>" class="m-link" onclick="aramisCloseMenu()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg><span>سوالات متداول</span></a>
      <?php endif; ?>
      <a href="<?php echo esc_url($home_url . '#contact'); ?>" class="m-link" onclick="aramisCloseMenu()" style="border-bottom:none;"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span>تماس با آرامیس</span></a>
    </div>
    <div class="ms-foot">
      <a href="tel:<?php echo esc_attr($phone1_t); ?>" class="btn btn-primary btn-sm btn-block" style="margin-bottom:8px;">تماس: <?php echo esc_html($phone1); ?></a>
      <div><?php echo esc_html(aramis_get_option('address')); ?></div>
    </div>
  </aside>
</header>
