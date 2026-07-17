<?php get_header(); ?>

<?php get_template_part('template-parts/page-hero', null, [
  'eyebrow'  => __('Journal', 'krativ'),
  'title'    => __('Field notes & industry insight', 'krativ'),
]); ?>

<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <?php if (have_posts()): ?>
      <div class="grid gap-x-6 gap-y-14 md:grid-cols-2 lg:grid-cols-3">
        <?php while (have_posts()): the_post(); ?>
          <article id="post-<?php the_ID(); ?>" class="group flex flex-col">
            <a href="<?php the_permalink(); ?>" class="block aspect-[4/3] overflow-hidden rounded-sm bg-paper-soft">
              <?php if (has_post_thumbnail()): ?>
                <?php the_post_thumbnail('card', ['class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-105']); ?>
              <?php endif; ?>
            </a>
            <div class="mt-5 font-mono text-[11px] uppercase tracking-wider text-muted">
              <time datetime="<?= get_the_date('c'); ?>"><?= get_the_date('M j, Y') ?></time>
            </div>
            <?php the_title(sprintf('<h2 class="mt-3 text-xl font-medium leading-snug text-ink"><a class="transition-colors hover:text-accent" href="%s">', esc_url(get_permalink())), '</a></h2>'); ?>
            <p class="mt-2 text-sm leading-relaxed text-muted"><?= esc_html(wp_trim_words(get_the_excerpt(), 22)) ?></p>
          </article>
        <?php endwhile; ?>
      </div>
      <div class="mt-16"><?php the_posts_pagination(['prev_text' => '&larr;', 'next_text' => '&rarr;']); ?></div>
    <?php else: ?>
      <div class="rounded-sm border border-dashed border-line py-24 text-center">
        <h2 class="text-2xl font-light text-ink"><?php _e('Nothing found', 'krativ'); ?></h2>
        <p class="mt-3 text-sm text-muted"><?php _e('Try a different search or check back soon.', 'krativ'); ?></p>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
