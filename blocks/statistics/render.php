<?php
$fields = $args['fields'] ?? [];
$heading = $fields['heading'] ?? '';
$description = $fields['description'] ?? '';
$stats = $fields['statistics'] ?? [];
$class_name = $args['block']['className'] ?? '';
$anchor = $args['block']['anchor'] ?? '';
?>

<section <?php if ($anchor) echo "id=\"$anchor\""; ?>
         class="py-section-sm px-4 <?= esc_attr($class_name) ?>">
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

    <?php if (!empty($stats)): ?>
      <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($stats as $stat): ?>
          <div class="group rounded-xl bg-white p-8 text-center transition-all duration-300 hover:shadow-elevated">
            <?php if (!empty($stat['icon'])): ?>
              <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-lg bg-brand-red/10 text-2xl text-brand-red transition-colors duration-300 group-hover:bg-brand-red group-hover:text-white">
                <?= wp_get_attachment_image($stat['icon'], 'square', false, ['class' => 'h-8 w-8']) ?>
              </div>
            <?php endif; ?>
            <div class="text-5xl font-bold text-brand-navy"
                 x-data="{}"
                 x-intersect="$el.textContent = '<?= esc_js($stat['number'] ?? '0') ?>'">
              0
            </div>
            <div class="mt-2 text-sm font-medium text-brand-charcoal/60">
              <?= esc_html($stat['label'] ?? '') ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
