<?php
$fields = $args['fields'] ?? [];
$heading = $fields['heading'] ?? '';
$description = $fields['description'] ?? '';
$images = $fields['images'] ?? [];
$columns = $fields['columns'] ?? 3;
$lightbox = $fields['lightbox'] ?? true;
$class_name = $args['block']['className'] ?? '';
$anchor = $args['block']['anchor'] ?? '';

$grid_cols = match ((int) $columns) {
    2 => 'grid-cols-1 sm:grid-cols-2',
    4 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
    default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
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

    <?php if (!empty($images)): ?>
      <div class="<?= $grid_cols ?> gap-4"
           x-data="{ active: null }">
        <?php foreach ($images as $image): ?>
          <?php $img = $image['image'] ?? ''; ?>
          <?php if (!$img) continue; ?>
          <div class="group relative overflow-hidden rounded-xl">
            <?= wp_get_attachment_image($img, 'wide', false, [
              'class'   => 'h-64 w-full object-cover transition-transform duration-500 group-hover:scale-105',
              'loading' => 'lazy',
            ]) ?>
            <?php if ($lightbox): ?>
              <button @click="active = '<?= wp_get_attachment_image_url($img, 'full') ?>'"
                      class="absolute inset-0 flex items-center justify-center bg-black/0 text-white transition-all duration-300 group-hover:bg-black/40">
                <svg class="h-8 w-8 opacity-0 transition-opacity duration-300 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                </svg>
              </button>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>

        <?php if ($lightbox): ?>
          <div x-show="active"
               x-transition.opacity.duration.300ms
               @click="active = null"
               @keydown.escape="active = null"
               class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4"
               role="dialog"
               aria-modal="true">
            <img :src="active" alt="" class="max-h-full max-w-full rounded-lg object-contain">
            <button @click="active = null" class="absolute right-6 top-6 text-white transition-colors hover:text-brand-red">
              <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
