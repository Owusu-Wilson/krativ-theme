<?php
/**
 * Template Name: Blank Canvas
 */

get_header();
?>

<div class="mx-auto max-w-container-default px-4 py-section">
  <?php while (have_posts()): the_post(); ?>
    <article <?php post_class(); ?>>
      <?php the_content(); ?>
    </article>
  <?php endwhile; ?>
</div>

<?php get_footer(); ?>
