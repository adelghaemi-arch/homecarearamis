<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main class="section">
  <div class="container">
    <h1 class="section-title"><?php wp_title(''); ?></h1>
    <?php if (is_tag()) :
      $tag_archive = get_queried_object();
      $tag_first_posts = $tag_archive && !is_wp_error($tag_archive) ? get_posts([
          'post_type' => ['post', 'page'], 'post_status' => 'publish', 'posts_per_page' => 1,
          'orderby' => 'date', 'order' => 'DESC', 'tax_query' => [[
              'taxonomy' => 'post_tag', 'field' => 'term_id', 'terms' => (int) $tag_archive->term_id,
          ]],
      ]) : [];
      if (!empty($tag_first_posts)) :
        $tag_image = function_exists('aramis_get_post_image_url') ? aramis_get_post_image_url((int) $tag_first_posts[0]->ID, 'aramis-discover') : '';
        if ($tag_image) : ?>
          <div style="max-width:860px;margin:18px auto 26px;border-radius:16px;overflow:hidden;aspect-ratio:16/9;background:var(--primary-soft);">
            <img src="<?php echo esc_url($tag_image); ?>" alt="<?php echo esc_attr(single_tag_title('', false)); ?>" loading="eager" style="width:100%;height:100%;object-fit:cover;display:block;" />
          </div>
        <?php endif;
      endif;
    endif; ?>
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
