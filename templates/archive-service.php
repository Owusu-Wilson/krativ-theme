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
        <article <?php post_class('group relative flex min-h-[340px] flex-col justify-end overflow-hidden rounded-2xl bg-ink shadow-card transition-all duration-300 hover:-translate-y-1 hover:shadow-elevated'); ?>>
          <?php if (has_post_thumbnail()): ?>
            <?php the_post_thumbnail('large', ['class' => 'absolute inset-0 h-full w-full object-cover transition-transform duration-[600ms] ease-out group-hover:scale-105', 'loading' => 'lazy', 'alt' => '']); ?>
          <?php endif; ?>
          <!-- Black overlay (keeps the image readable, text grounded in white) -->
          <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/60 to-black/30"></div>
          <div class="absolute inset-0 bg-black/20 transition-colors duration-300 group-hover:bg-black/40"></div>

          <div class="relative z-10 p-8">
            <?php if ($icon = teg_field('icon')): ?>
              <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl border border-white/25 bg-white/10 backdrop-blur-sm">
                <?= wp_get_attachment_image($icon, 'square', false, ['class' => 'h-6 w-6 brightness-0 invert']); ?>
              </div>
            <?php endif; ?>
            <h2 class="text-xl font-bold text-white">
              <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0"><?php the_title(); ?></a>
            </h2>
            <div class="mt-3 text-sm leading-relaxed text-white/80"><?php the_excerpt(); ?></div>
            <div class="mt-6 flex items-center gap-1 text-sm font-semibold text-white">
              <?php _e('Learn more', 'krativ'); ?>
              <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">&rarr;</span>
            </div>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
