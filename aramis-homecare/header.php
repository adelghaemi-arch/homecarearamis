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
      <a href="tel:<?php echo esc_attr($phone1_t); ?>" class="phone-pill">☎ <?php echo esc_html($phone1); ?></a>
      <a href="<?php echo esc_url($home_url . '#admission'); ?>" class="btn btn-primary btn-sm">ثبت درخواست</a>
      <button class="mobile-menu-btn" id="menuBtn" aria-label="منو">☰</button>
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
      <button class="ms-close" type="button" onclick="aramisCloseMenu()" aria-label="بستن منو">✕</button>
    </div>
    <div class="ms-body">
      <a href="<?php echo esc_url($home_url); ?>" class="m-link" onclick="aramisCloseMenu()">🏠 صفحه اصلی</a>
      <a href="<?php echo esc_url($home_url . '#services'); ?>" class="m-link" onclick="aramisCloseMenu()">🩺 خدمات تخصصی آرامیس</a>
      <?php if (aramis_get_option('show_packages')) : ?>
        <a href="<?php echo esc_url($home_url . '#packages'); ?>" class="m-link" onclick="aramisCloseMenu()">📦 بسته‌های خدمات در منزل</a>
      <?php endif; ?>
      <?php if (aramis_get_option('show_b2b')) : ?>
        <a href="<?php echo esc_url($home_url . '#b2b'); ?>" class="m-link" onclick="aramisCloseMenu()">🏢 خدمات سازمانی و شرکت‌ها (B2B)</a>
      <?php endif; ?>
      <?php if (aramis_get_option('show_videos')) : ?>
        <a href="<?php echo esc_url($home_url . '#videos'); ?>" class="m-link" onclick="aramisCloseMenu()">🎬 ویدئوهای آموزشی (آپارات)</a>
      <?php endif; ?>
      <a href="<?php echo esc_url($home_url . '#admission'); ?>" class="m-link" onclick="aramisCloseMenu()">📝 فرم پذیرش آنلاین</a>
      <?php if (aramis_get_option('show_faq')) : ?>
        <a href="<?php echo esc_url($home_url . '#faq'); ?>" class="m-link" onclick="aramisCloseMenu()">❓ سوالات متداول</a>
      <?php endif; ?>
      <a href="<?php echo esc_url($home_url . '#contact'); ?>" class="m-link" onclick="aramisCloseMenu()" style="border-bottom:none;">☎ تماس با آرامیس</a>
    </div>
    <div class="ms-foot">
      <a href="tel:<?php echo esc_attr($phone1_t); ?>" class="btn btn-primary btn-sm btn-block" style="margin-bottom:8px;">☎ تماس: <?php echo esc_html($phone1); ?></a>
      <div><?php echo esc_html(aramis_get_option('address')); ?></div>
    </div>
  </aside>
</header>
