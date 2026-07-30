<?php
/**
 * Template Name: Project Archive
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
  <?php
  $categories = get_terms(['taxonomy' => 'project-category', 'hide_empty' => true]);
  if (!empty($categories)): ?>
    <div class="mb-12 flex flex-wrap gap-3">
      <?php
      $all_active = !is_tax();
      \Krativ\Helpers\Components::button([
        'url'   => get_post_type_archive_link('project'),
        'label' => __('All', 'krativ'),
        'size'  => 'sm',
        'class' => $all_active ? 'bg-brand-navy text-white border-brand-navy' : 'text-brand-charcoal/60 border-brand-medium-gray hover:border-brand-navy hover:text-brand-navy',
      ]);
      foreach ($categories as $cat):
        $cat_active = is_tax('project-category', $cat->slug);
        \Krativ\Helpers\Components::button([
          'url'   => get_term_link($cat),
          'label' => $cat->name,
          'size'  => 'sm',
          'class' => $cat_active ? 'bg-brand-navy text-white border-brand-navy' : 'text-brand-charcoal/60 border-brand-medium-gray hover:border-brand-navy hover:text-brand-navy',
        ]);
      endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if (have_posts()): ?>
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
      <?php while (have_posts()): the_post(); ?>
        <article <?php post_class('group rounded-xl bg-white shadow-card overflow-hidden transition-all duration-300 hover:shadow-elevated'); ?>>
          <?php if (has_post_thumbnail()): ?>
            <a href="<?php the_permalink(); ?>" class="block aspect-[4/3] overflow-hidden">
              <?php the_post_thumbnail('card', ['class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-105']); ?>
            </a>
          <?php endif; ?>
          <div class="p-6">
            <?php $cats = get_the_terms(get_the_ID(), 'project-category'); ?>
            <?php if ($cats && !is_wp_error($cats)): ?>
              <div class="mb-3 flex flex-wrap gap-2">
                <?php foreach (array_slice($cats, 0, 2) as $cat): ?>
                  <span class="rounded-md bg-brand-red/10 px-3 py-1 text-xs font-semibold text-brand-red"><?= esc_html($cat->name); ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <h2 class="text-xl font-semibold text-brand-charcoal">
              <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0"><?php the_title(); ?></a>
            </h2>
            <?php if ($location = get_field('location')): ?>
              <p class="mt-2 text-sm text-brand-charcoal/50"><?= esc_html($location); ?></p>
            <?php endif; ?>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
