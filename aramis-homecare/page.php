<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main class="section">
  <div class="container" style="max-width:880px;">
    <?php while (have_posts()) : the_post(); ?>
      <article>
        <h1 class="section-title" style="margin-bottom:18px;"><?php the_title(); ?></h1>
        <div class="entry-content"><?php the_content(); ?></div>
        <?php $page_tags = get_the_tags(); if (!empty($page_tags) && !is_wp_error($page_tags)) : ?>
          <div style="margin-top:24px;padding-top:14px;border-top:1px solid var(--border);display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
            <strong style="font-size:.86rem;color:var(--primary-dark);">موضوع‌ها:</strong>
            <?php foreach ($page_tags as $page_tag) : ?>
              <a href="<?php echo esc_url(get_tag_link($page_tag->term_id)); ?>" style="background:var(--primary-soft);border:1px solid var(--border);color:var(--primary);padding:4px 11px;border-radius:8px;font-size:.82rem;font-weight:700;">#<?php echo esc_html(str_replace(' ', '_', $page_tag->name)); ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </article>
    <?php endwhile; ?>
  </div>
</main>
<?php get_footer(); ?>
