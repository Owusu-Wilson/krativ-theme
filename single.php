<?php get_header(); ?>

<?php while (have_posts()): the_post(); ?>
  <section class="relative overflow-hidden bg-navy text-paper">
    <div class="relative z-10 mx-auto max-w-container-narrow px-5 pb-16 pt-36 md:px-8 md:pb-20 md:pt-44">
      <div class="flex items-center gap-3 font-mono text-[11px] uppercase tracking-wider text-paper/40">
        <time datetime="<?= get_the_date('c'); ?>"><?= get_the_date('M j, Y') ?></time>
        <span aria-hidden="true">&middot;</span>
        <span><?php the_author(); ?></span>
      </div>
      <h1 class="mt-5 text-4xl font-light leading-[1.1] tracking-tight md:text-5xl"><?php the_title(); ?></h1>
    </div>
  </section>

  <article id="post-<?php the_ID(); ?>" <?php post_class('bg-paper'); ?>>
    <div class="mx-auto max-w-container-narrow px-5 py-20 md:px-8">
      <?php if (has_post_thumbnail()): ?>
        <div class="mb-14 overflow-hidden rounded-sm">
          <?php the_post_thumbnail('wide', ['class' => 'w-full']); ?>
        </div>
      <?php endif; ?>

      <div class="prose prose-lg max-w-none">
        <?php the_content(); ?>
      </div>

      <?php wp_link_pages(); ?>
    </div>
  </article>
<?php endwhile; ?>

<?php get_footer(); ?>
