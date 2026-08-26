<?php
/**
 * Projects archive (project CPT, at /projects). Grid of project cards.
 */
use Krativ\Helpers\Components;

get_header();

get_template_part('template-parts/page-hero', null, [
  'page_slug' => 'projects',
  'eyebrow'   => __('Our Work', 'krativ'),
  'title'     => post_type_archive_title('', false) ?: __('Projects', 'krativ'),
  'subtitle'  => __('A selection of light gauge steel structures, roofing, and ceiling projects delivered across Ghana.', 'krativ'),
  'image'     => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2000&q=80',
]);
?>

<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-28">

    <?php
    $categories = taxonomy_exists('project-category')
      ? get_terms(['taxonomy' => 'project-category', 'hide_empty' => true])
      : [];
    if (is_array($categories) && !empty($categories)): ?>
      <div class="mb-12 flex flex-wrap gap-3" data-aos="fade-up">
        <?php
        $all_active = !is_tax();
        Components::button([
          'url'   => get_post_type_archive_link('project'),
          'label' => __('All', 'krativ'),
          'size'  => 'sm',
          'class' => $all_active ? 'border border-accent bg-accent text-white' : 'border border-line text-muted hover:border-accent hover:text-accent',
        ]);
        foreach ($categories as $cat):
          $cat_active = is_tax('project-category', $cat->slug);
          Components::button([
            'url'   => get_term_link($cat),
            'label' => $cat->name,
            'size'  => 'sm',
            'class' => $cat_active ? 'border border-accent bg-accent text-white' : 'border border-line text-muted hover:border-accent hover:text-accent',
          ]);
        endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (have_posts()): ?>
      <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
        <?php while (have_posts()): the_post(); ?>
          <article class="group relative flex flex-col overflow-hidden bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl" data-aos="fade-up">
            <div class="aspect-[4/3] overflow-hidden bg-navy">
              <?php if (has_post_thumbnail()): ?>
                <?php the_post_thumbnail('large', ['class' => 'h-full w-full object-cover transition-transform duration-[600ms] ease-out group-hover:scale-105', 'alt' => '']); ?>
              <?php endif; ?>
            </div>
            <div class="p-6">
              <?php $cats = get_the_terms(get_the_ID(), 'project-category'); ?>
              <?php if ($cats && !is_wp_error($cats)): ?>
                <div class="mb-3 flex flex-wrap gap-2">
                  <?php foreach (array_slice($cats, 0, 2) as $cat): ?>
                    <span class="rounded-md bg-accent/10 px-3 py-1 text-xs font-semibold text-accent"><?= esc_html($cat->name); ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <h2 class="text-xl font-bold text-primary-dark">
                <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0"><?php the_title(); ?></a>
              </h2>
              <?php if ($location = get_field('location')): ?>
                <p class="mt-2 flex items-center gap-1.5 text-sm text-muted">
                  <svg class="h-4 w-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                  <?= esc_html($location); ?>
                </p>
              <?php endif; ?>
            </div>
          </article>
        <?php endwhile; ?>
      </div>
      <div class="mt-16 flex justify-center [&_.page-numbers]:mx-1 [&_.page-numbers]:rounded-md [&_.page-numbers]:border [&_.page-numbers]:border-line [&_.page-numbers]:px-4 [&_.page-numbers]:py-2 [&_.page-numbers]:text-sm [&_.current]:border-accent [&_.current]:bg-accent [&_.current]:text-white">
        <?php the_posts_pagination(['mid_size' => 1, 'prev_text' => __('Prev', 'krativ'), 'next_text' => __('Next', 'krativ')]); ?>
      </div>
    <?php else: ?>
      <p class="text-center text-muted"><?php _e('No projects have been published yet.', 'krativ'); ?></p>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
