<?php
$fields = $args['fields'] ?? [];
$heading = $fields['heading'] ?? '';
$description = $fields['description'] ?? '';
$steps = $fields['steps'] ?? [];
$class_name = $args['block']['className'] ?? '';
$anchor = $args['block']['anchor'] ?? '';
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

    <?php if (!empty($steps)): ?>
      <div class="relative">
        <div class="absolute left-8 top-0 h-full w-0.5 bg-brand-medium-gray md:left-1/2 md:-translate-x-px"></div>

        <div class="space-y-12">
          <?php foreach ($steps as $index => $step): ?>
            <?php $is_even = $index % 2 === 0; ?>
            <div class="relative flex flex-col md:flex-row <?= $is_even ? 'md:flex-row' : 'md:flex-row-reverse' ?>">
              <div class="hidden md:block md:w-1/2 <?= $is_even ? 'md:pr-16 md:text-right' : 'md:pl-16' ?>">
                <div class="rounded-xl bg-white p-8 shadow-card transition-all duration-300 hover:shadow-elevated">
                  <h3 class="text-xl font-semibold text-brand-charcoal"><?= esc_html($step['title'] ?? '') ?></h3>
                  <p class="mt-3 text-brand-charcoal/60"><?= esc_html($step['description'] ?? '') ?></p>
                </div>
              </div>

              <div class="flex items-start md:w-0">
                <div class="relative z-10 flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-full bg-brand-red text-white shadow-lg">
                  <span class="text-xl font-bold"><?= sprintf('%02d', $index + 1) ?></span>
                </div>
              </div>

              <div class="mt-4 md:hidden md:w-1/2">
                <div class="ml-20 rounded-xl bg-white p-6 shadow-card">
                  <h3 class="text-xl font-semibold text-brand-charcoal"><?= esc_html($step['title'] ?? '') ?></h3>
                  <p class="mt-3 text-brand-charcoal/60"><?= esc_html($step['description'] ?? '') ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
