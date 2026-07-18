<?php
$fields = $args['fields'] ?? [];
$heading = $fields['heading'] ?? '';
$description = $fields['description'] ?? '';
$testimonials = $fields['testimonials'] ?? [];
$layout = $fields['layout'] ?? 'grid';
$class_name = $args['block']['className'] ?? '';
$anchor = $args['block']['anchor'] ?? '';
?>

<section <?php if ($anchor) echo "id=\"$anchor\""; ?>
         class="py-section bg-brand-light-gray px-4 <?= esc_attr($class_name) ?>">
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

    <?php if (!empty($testimonials)): ?>
      <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($testimonials as $item): ?>
          <div class="flex flex-col rounded-xl bg-white p-8 shadow-card">
            <div class="mb-4 flex items-center gap-1">
              <?php for ($i = 0; $i < 5; $i++): ?>
                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              <?php endfor; ?>
            </div>

            <blockquote class="flex-1 text-brand-charcoal/80">
              "<?= esc_html($item['testimonial'] ?? '') ?>"
            </blockquote>

            <div class="mt-6 flex items-center gap-4 border-t border-brand-light-gray pt-6">
              <?php if (!empty($item['avatar'])): ?>
                <?= wp_get_attachment_image($item['avatar'], 'square', false, ['class' => 'h-12 w-12 rounded-full object-cover']) ?>
              <?php endif; ?>
              <div>
                <div class="font-semibold text-brand-charcoal"><?= esc_html($item['client_name'] ?? '') ?></div>
                <div class="text-sm text-brand-charcoal/50">
                  <?= esc_html($item['position'] ?? '') ?>
                  <?php if ($item['company'] ?? ''): ?>
                    <span class="mx-1">&middot;</span>
                    <?= esc_html($item['company']) ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
