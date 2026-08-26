<?php get_header(); ?>

<?php while (have_posts()): the_post(); ?>
  <?php get_template_part('template-parts/page-hero', null, [
    'page_slug' => get_post_field('post_name', get_the_ID()),
    'title'     => get_the_title(),
  ]); ?>

  <article id="post-<?php the_ID(); ?>" <?php post_class('bg-paper'); ?>>
    <div class="prose prose-lg mx-auto max-w-container-narrow px-5 py-24 md:px-8">
      <?php the_content(); ?>
      <?php wp_link_pages(); ?>
    </div>
  </article>
<?php endwhile; ?>

<?php get_footer(); ?>
