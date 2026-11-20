<?php
$fields = $args['fields'] ?? [];
$heading = $fields['heading'] ?? '';
$description = $fields['description'] ?? '';
$services = $fields['services'] ?? [];
$columns = $fields['columns'] ?? 3;
$class_name = $args['block']['className'] ?? '';
$anchor = $args['block']['anchor'] ?? '';

$grid_cols = match ((int) $columns) {
    2 => 'md:grid-cols-2',
    4 => 'md:grid-cols-2 lg:grid-cols-4',
    default => 'md:grid-cols-2 lg:grid-cols-3',
};
?>

<section <?php if ($anchor) echo "id=\"$anchor\""; ?>
         class="py-section px-4 <?= esc_attr($class_name) ?>">
  <div class="mx-auto max-w-container-default">
    <?php if ($heading || $description): ?>
      <div class="mb-16 max-w-2xl">
        <?php if ($heading): ?>
          <h2 class="text-4xl font-bold text-brand-charcoal"><?= esc_html($heading) ?></h2>
        <?php endif; ?>
        <?php if ($description): ?>
          <p class="mt-4 text-lg text-brand-charcoal/70"><?= esc_html($description) ?></p>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($services)): ?>
      <div class="grid gap-6 <?= $grid_cols ?>">
        <?php foreach ($services as $service): ?>
          <?php $post = $service['service'] ?? null; ?>
          <?php if (!$post) continue; ?>
          <?php setup_postdata($post); ?>

          <article class="group relative overflow-hidden rounded-xl bg-white p-8 shadow-card transition-all duration-300 hover:shadow-elevated hover:-translate-y-1">
            <?php if ($icon = teg_field('icon', $post->ID)): ?>
              <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-brand-red/10 text-xl">
                <?= wp_get_attachment_image($icon, 'square', false, ['class' => 'h-6 w-6']) ?>
              </div>
            <?php endif; ?>

            <h3 class="text-xl font-semibold text-brand-charcoal">
              <a href="<?= get_permalink($post) ?>" class="after:absolute after:inset-0">
                <?= esc_html(get_the_title($post)) ?>
              </a>
            </h3>

            <p class="mt-3 text-brand-charcoal/60">
              <?= esc_html(get_the_excerpt($post)) ?>
            </p>

            <div class="mt-6 flex items-center gap-1 text-sm font-semibold text-brand-red opacity-0 transition-all duration-300 group-hover:opacity-100">
              <?php _e('Learn more', 'krativ'); ?>
              <span aria-hidden="true">&rarr;</span>
            </div>
          </article>
          <?php wp_reset_postdata(); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
