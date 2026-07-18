<?php
/**
 * Template Name: Service Archive
 */

get_header();
?>

<div class="bg-brand-navy px-4 py-20">
  <div class="mx-auto max-w-container-default">
    <h1 class="text-4xl font-bold text-white md:text-5xl"><?php post_type_archive_title(); ?></h1>
    <?php if (get_the_archive_description()): ?>
      <p class="mt-4 max-w-2xl text-lg text-white/60"><?= get_the_archive_description(); ?></p>
    <?php endif; ?>
  </div>
</div>

<div class="mx-auto max-w-container-default px-4 py-section">
  <?php if (have_posts()): ?>
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
      <?php while (have_posts()): the_post(); ?>
        <article <?php post_class('group relative rounded-xl bg-white p-8 shadow-card transition-all duration-300 hover:shadow-elevated hover:-translate-y-1'); ?>>
          <?php if ($icon = get_field('icon')): ?>
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-brand-red/10">
              <?= wp_get_attachment_image($icon, 'square', false, ['class' => 'h-6 w-6']); ?>
            </div>
          <?php endif; ?>
          <h2 class="text-xl font-semibold text-brand-charcoal">
            <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0"><?php the_title(); ?></a>
          </h2>
          <p class="mt-3 text-brand-charcoal/60"><?php the_excerpt(); ?></p>
          <div class="mt-6 flex items-center gap-1 text-sm font-semibold text-brand-red opacity-0 transition-all group-hover:opacity-100">
            <?php _e('Learn more', 'krativ'); ?>
            <span aria-hidden="true">&rarr;</span>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
