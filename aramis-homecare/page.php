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
      </article>
    <?php endwhile; ?>
  </div>
</main>
<?php get_footer(); ?>
