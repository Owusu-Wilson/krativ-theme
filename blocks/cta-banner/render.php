<?php
$fields = $args['fields'] ?? [];
$heading = $fields['heading'] ?? '';
$description = $fields['description'] ?? '';
$button = $fields['button'] ?? [];
$background = $fields['background'] ?? '';
$class_name = $args['block']['className'] ?? '';
$anchor = $args['block']['anchor'] ?? '';
?>

<section <?php if ($anchor) echo "id=\"$anchor\""; ?>
         class="relative overflow-hidden py-section px-4 <?= esc_attr($class_name) ?>">
  <div class="relative z-10">
    <div class="mx-auto max-w-container-default">
      <div class="relative overflow-hidden rounded-2xl bg-brand-navy px-8 py-16 md:px-16 md:py-20">
        <?php if ($background): ?>
          <div class="absolute inset-0 z-0">
            <img src="<?= esc_url($background) ?>"
                 alt=""
                 class="h-full w-full object-cover opacity-10"
                 loading="lazy" />
          </div>
        <?php endif; ?>

        <div class="relative z-10 flex flex-col items-center text-center">
          <?php if ($heading): ?>
            <h2 class="max-w-2xl text-3xl font-bold text-white md:text-5xl">
              <?= esc_html($heading) ?>
            </h2>
          <?php endif; ?>

          <?php if ($description): ?>
            <p class="mt-4 max-w-xl text-lg text-white/70">
              <?= esc_html($description) ?>
            </p>
          <?php endif; ?>

          <?php if (!empty($button['url'])): ?>
            <div class="mt-10">
              <a href="<?= esc_url($button['url']) ?>"
                 class="inline-flex items-center gap-2 rounded-lg bg-brand-red px-10 py-4 text-base font-semibold text-white transition-all duration-300 hover:bg-red-700 hover:shadow-lg">
                <?= esc_html($button['title'] ?: 'Get in Touch') ?>
                <span aria-hidden="true">&rarr;</span>
              </a>
            </div>
          <?php endif; ?>
        </div>

        <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-brand-red/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-20 h-48 w-48 rounded-full bg-white/5 blur-3xl"></div>
      </div>
    </div>
  </div>
</section>
