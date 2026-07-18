<?php
$fields = $args['fields'] ?? [];
$heading = $fields['heading'] ?? '';
$description = $fields['description'] ?? '';
$background = $fields['background'] ?? '';
$primary_button = $fields['primary_button'] ?? [];
$secondary_button = $fields['secondary_button'] ?? [];
$statistics = $fields['statistics'] ?? [];
$class_name = $args['block']['className'] ?? '';
$anchor = $args['block']['anchor'] ?? '';
?>

<section <?php if ($anchor) echo "id=\"$anchor\""; ?>
         class="relative overflow-hidden bg-brand-navy text-white <?= esc_attr($class_name) ?>">
  <div class="relative z-10 py-section px-4">
    <div class="mx-auto max-w-container-default">
      <div class="max-w-3xl">
        <?php if ($heading): ?>
          <h1 class="text-5xl md:text-7xl font-bold leading-tight tracking-tight">
            <?= esc_html($heading) ?>
          </h1>
        <?php endif; ?>

        <?php if ($description): ?>
          <p class="mt-6 text-lg md:text-xl text-white/80 max-w-2xl">
            <?= esc_html($description) ?>
          </p>
        <?php endif; ?>

        <div class="mt-10 flex flex-wrap gap-4">
          <?php if (!empty($primary_button['url'])): ?>
            <a href="<?= esc_url($primary_button['url']) ?>"
               class="inline-flex items-center gap-2 rounded-lg bg-brand-red px-8 py-4 text-base font-semibold text-white transition-all duration-300 hover:bg-red-700 hover:shadow-lg">
              <?= esc_html($primary_button['title'] ?: 'Get Started') ?>
              <span aria-hidden="true">&rarr;</span>
            </a>
          <?php endif; ?>

          <?php if (!empty($secondary_button['url'])): ?>
            <a href="<?= esc_url($secondary_button['url']) ?>"
               class="inline-flex items-center gap-2 rounded-lg border-2 border-white/30 px-8 py-4 text-base font-semibold text-white transition-all duration-300 hover:border-white hover:bg-white/10">
              <?= esc_html($secondary_button['title'] ?: 'Learn More') ?>
            </a>
          <?php endif; ?>
        </div>
      </div>

      <?php if (!empty($statistics)): ?>
        <div class="mt-20 grid grid-cols-2 gap-8 md:grid-cols-4">
          <?php foreach ($statistics as $stat): ?>
            <div class="border-l-2 border-brand-red pl-6">
              <div class="text-4xl md:text-5xl font-bold text-white"
                   x-data="{}"
                   x-intersect="$el.textContent = '<?= esc_js($stat['number'] ?? '0') ?>'">
                0
              </div>
              <div class="mt-2 text-sm font-medium text-white/60">
                <?= esc_html($stat['label'] ?? '') ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($background): ?>
    <div class="absolute inset-0 z-0">
      <img src="<?= esc_url($background) ?>"
           alt=""
           class="h-full w-full object-cover opacity-20"
           loading="lazy" />
      <div class="absolute inset-0 bg-gradient-to-r from-brand-navy/95 via-brand-navy/80 to-transparent"></div>
    </div>
  <?php else: ?>
    <div class="absolute inset-0 z-0 bg-gradient-to-br from-brand-navy via-brand-navy/95 to-brand-navy/80">
      <div class="absolute right-0 top-0 h-[800px] w-[800px] translate-x-1/3 -translate-y-1/4 rounded-full bg-brand-red/10 blur-3xl"></div>
    </div>
  <?php endif; ?>
</section>
