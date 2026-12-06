<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();

while (have_posts()) :
    the_post();
    $streets = get_post_meta(get_the_ID(), '_aramis_streets', true);
    $area_short = str_replace('خدمات پزشکی و پرستاری در منزل ', '', get_the_title());
?>
<main>
  <section class="hero">
    <div class="container">
      <span class="eyebrow">پوشش تخصصی مناطق تهران • <?php echo esc_html(aramis_get_option('slogan')); ?></span>
      <h1><?php the_title(); ?></h1>
      <div class="hero-text" style="max-width:820px;">
        <?php the_content(); ?>
      </div>
      <?php if ($streets) : ?>
        <div class="geo-streets" style="margin-top:18px;">
          <?php foreach (array_map('trim', explode('،', $streets)) as $st) : ?>
            <span class="geo-street">📍 <?php echo esc_html($st); ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="hero-actions">
        <a href="<?php echo esc_url(aramis_admission_href('#admission')); ?>"<?php echo aramis_admission_link_attrs(); ?> class="btn btn-primary">ثبت درخواست در <?php echo esc_html($area_short); ?></a>
        <a href="tel:<?php echo esc_attr(aramis_get_option('phone_1_tel')); ?>" class="btn btn-outline">تماس با <?php echo aramis_phone_html(aramis_get_option('phone_1')); ?></a>
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/admission-form', null, ['default_area' => $area_short]); ?>
</main>
<?php
endwhile;
get_footer();
