<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main class="section">
  <div class="container">
    <h1 class="section-title"><?php wp_title(''); ?></h1>
    <?php if (have_posts()) : ?>
      <div class="areas-cards" style="margin-top:24px;">
        <?php while (have_posts()) : the_post(); ?>
          <article class="area-card">
            <div>
              <h2 style="font-size:1.05rem; margin-bottom:8px;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <p style="font-size:0.86rem; color:var(--muted); margin-bottom:12px;"><?php echo esc_html(get_the_excerpt()); ?></p>
            </div>
            <a href="<?php the_permalink(); ?>" class="service-req">ادامه مطلب ←</a>
          </article>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
