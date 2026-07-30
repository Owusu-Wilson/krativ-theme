<?php
$fields = $args['fields'] ?? [];
$heading = $fields['heading'] ?? '';
$description = $fields['description'] ?? '';
$selected_projects = $fields['projects'] ?? [];
$layout = $fields['layout'] ?? 'grid';
$show_filter = $fields['show_filter'] ?? false;
$class_name = $args['block']['className'] ?? '';
$anchor = $args['block']['anchor'] ?? '';

if (empty($selected_projects)) {
    $projects_query = new WP_Query([
        'post_type'      => 'project',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
    ]);
    $projects = $projects_query->posts;
} else {
    $projects = array_map(function ($item) {
        return $item['project'];
    }, $selected_projects);
}

$categories = $show_filter ? get_terms(['taxonomy' => 'project-category', 'hide_empty' => true]) : [];
?>

<section <?php if ($anchor) echo "id=\"$anchor\""; ?>
         class="py-section px-4 <?= esc_attr($class_name) ?>">
  <div class="mx-auto max-w-container-default">
    <?php if ($heading || $description): ?>
      <div class="mb-16 flex flex-col items-start justify-between gap-4 md:flex-row md:items-end">
        <div class="max-w-2xl">
          <?php if ($heading): ?>
            <h2 class="text-4xl font-bold text-brand-charcoal"><?= esc_html($heading) ?></h2>
          <?php endif; ?>
          <?php if ($description): ?>
            <p class="mt-4 text-lg text-brand-charcoal/70"><?= esc_html($description) ?></p>
          <?php endif; ?>
        </div>
        <?php if (!empty($categories)): ?>
          <div class="flex flex-wrap gap-2">
            <?php \Krativ\Helpers\Components::button([
              'tag'     => 'button',
              'label'   => __('All', 'krativ'),
              'base'    => 'inline-flex items-center justify-center rounded-full font-medium transition-all',
              'size'    => 'clean',
              'class'   => 'px-5 py-2 text-sm border border-brand-medium-gray text-brand-charcoal/60 hover:border-brand-navy hover:text-brand-navy',
              'attrs'   => ['data-filter' => '*'],
            ]); ?>
            <?php foreach ($categories as $cat): ?>
              <?php \Krativ\Helpers\Components::button([
                'tag'     => 'button',
                'label'   => $cat->name,
                'base'    => 'inline-flex items-center justify-center rounded-full font-medium transition-all',
                'size'    => 'clean',
                'class'   => 'px-5 py-2 text-sm border border-brand-medium-gray text-brand-charcoal/60 hover:border-brand-navy hover:text-brand-navy',
                'attrs'   => ['data-filter' => esc_attr($cat->slug)],
              ]); ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($projects as $post): ?>
        <?php setup_postdata($post); ?>
        <?php $categories = get_the_terms($post, 'project-category'); ?>
        <article class="group relative overflow-hidden rounded-xl bg-white shadow-card transition-all duration-300 hover:shadow-elevated">
          <?php if (has_post_thumbnail()): ?>
            <div class="aspect-[4/3] overflow-hidden">
              <?= get_the_post_thumbnail($post, 'card', ['class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-105']) ?>
            </div>
          <?php endif; ?>

          <div class="p-6">
            <?php if ($categories && !is_wp_error($categories)): ?>
              <div class="mb-3 flex flex-wrap gap-2">
                <?php foreach (array_slice($categories, 0, 2) as $cat): ?>
                  <span class="rounded-md bg-brand-red/10 px-3 py-1 text-xs font-semibold text-brand-red">
                    <?= esc_html($cat->name) ?>
                  </span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <h3 class="text-xl font-semibold text-brand-charcoal">
              <a href="<?= get_permalink($post) ?>" class="after:absolute after:inset-0">
                <?= esc_html(get_the_title($post)) ?>
              </a>
            </h3>

            <?php if ($location = get_field('location', $post->ID)): ?>
              <p class="mt-2 text-sm text-brand-charcoal/50"><?= esc_html($location) ?></p>
            <?php endif; ?>
          </div>
        </article>
        <?php wp_reset_postdata(); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
