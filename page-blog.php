<?php
/**
 * Template Name: Journal
 * Journal page (slug "journal"). Lists recent posts in the mining-editorial style.
 */
get_header();

get_template_part('template-parts/page-hero', null, [
  'page_slug' => 'blog',
  'eyebrow'   => __('Journal', 'krativ'),
  'title'     => __('News & Updates', 'krativ'),
  'subtitle'  => __('Updates from our projects, thinking on light gauge steel, and the practices shaping modern construction in Ghana.', 'krativ'),
]);

$journal = new WP_Query([
  'post_type'      => 'post',
  'post_status'    => 'publish',
  'posts_per_page' => 9,
  'paged'          => max(1, get_query_var('paged'), get_query_var('page')),
]);
?>

<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <?php if ($journal->have_posts()): ?>
      <div class="grid gap-x-6 gap-y-14 md:grid-cols-2 lg:grid-cols-3">
        <?php while ($journal->have_posts()): $journal->the_post(); ?>
          <article class="group flex flex-col">
            <a href="<?php the_permalink(); ?>" class="block aspect-[4/3] overflow-hidden rounded-sm bg-paper-soft">
              <?php if (has_post_thumbnail()): ?>
                <?php the_post_thumbnail('card', ['class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-105']); ?>
              <?php endif; ?>
            </a>
            <div class="mt-5 flex items-center gap-3 text-sm text-muted">
              <time datetime="<?= get_the_date('c') ?>"><?= get_the_date('M j, Y') ?></time>
              <?php $cat = get_the_category(); if ($cat): ?>
                <span aria-hidden="true">&middot;</span><span><?= esc_html($cat[0]->name) ?></span>
              <?php endif; ?>
            </div>
            <h2 class="mt-3 text-xl font-medium leading-snug text-ink">
              <a href="<?php the_permalink(); ?>" class="transition-colors hover:text-accent"><?php the_title(); ?></a>
            </h2>
            <p class="mt-2 text-sm leading-relaxed text-muted"><?= esc_html(wp_trim_words(get_the_excerpt(), 22)) ?></p>
          </article>
        <?php endwhile; ?>
      </div>

      <div class="mt-16 flex justify-center [&_.page-numbers]:mx-1 [&_.page-numbers]:rounded-md [&_.page-numbers]:border [&_.page-numbers]:border-line [&_.page-numbers]:px-4 [&_.page-numbers]:py-2 [&_.page-numbers]:text-sm [&_.current]:border-accent [&_.current]:bg-accent [&_.current]:text-white">
        <nav class="navigation pagination">
          <h2 class="screen-reader-text"><?php _e('Posts navigation', 'krativ'); ?></h2>
          <div class="nav-links">
            <?php echo paginate_links([
              'total'     => $journal->max_num_pages,
              'mid_size'  => 1,
              'prev_text' => __('Prev', 'krativ'),
              'next_text' => __('Next', 'krativ'),
            ]); ?>
          </div>
        </nav>
      </div>
    <?php else: ?>
      <div class="rounded-sm border border-dashed border-line py-24 text-center">
        <h2 class="text-2xl font-light text-ink"><?php _e('No entries yet', 'krativ'); ?></h2>
        <p class="mt-3 text-sm text-muted"><?php _e('New field notes and updates will appear here soon.', 'krativ'); ?></p>
      </div>
    <?php endif; wp_reset_postdata(); ?>
  </div>
</section>

<?php get_footer(); ?>
