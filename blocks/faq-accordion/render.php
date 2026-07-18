<?php
$fields = $args['fields'] ?? [];
$heading = $fields['heading'] ?? '';
$description = $fields['description'] ?? '';
$faqs = $fields['faqs'] ?? [];
$class_name = $args['block']['className'] ?? '';
$anchor = $args['block']['anchor'] ?? '';
?>

<section <?php if ($anchor) echo "id=\"$anchor\""; ?>
         class="py-section px-4 <?= esc_attr($class_name) ?>">
  <div class="mx-auto max-w-container-narrow">
    <?php if ($heading || $description): ?>
      <div class="mb-12 max-w-2xl">
        <?php if ($heading): ?>
          <h2 class="text-4xl font-bold text-brand-charcoal"><?= esc_html($heading) ?></h2>
        <?php endif; ?>
        <?php if ($description): ?>
          <p class="mt-4 text-lg text-brand-charcoal/70"><?= esc_html($description) ?></p>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($faqs)): ?>
      <div class="space-y-3">
        <?php foreach ($faqs as $index => $faq): ?>
          <div x-data="{ open: false }"
               class="overflow-hidden rounded-xl border border-brand-medium-gray/40 transition-all duration-300"
               :class="{ 'shadow-card': open }">
            <button @click="open = !open"
                    class="flex w-full items-center justify-between px-6 py-5 text-left transition-colors hover:bg-brand-light-gray/50"
                    aria-expanded="false"
                    :aria-expanded="open.toString()">
              <span class="pr-4 text-lg font-semibold text-brand-charcoal">
                <?= esc_html($faq['question'] ?? '') ?>
              </span>
              <svg class="h-5 w-5 flex-shrink-0 text-brand-red transition-transform duration-300"
                   :class="{ 'rotate-45': open }"
                   fill="none"
                   viewBox="0 0 24 24"
                   stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
            </button>
            <div x-show="open"
                 x-collapse.duration.300ms
                 class="border-t border-brand-medium-gray/20">
              <div class="px-6 py-5 text-brand-charcoal/70 leading-relaxed">
                <?= wp_kses_post($faq['answer'] ?? '') ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
