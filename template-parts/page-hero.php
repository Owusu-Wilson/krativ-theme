<?php
/**
 * Dark page-header band (ProShield PageHeader style): solid dark overlay,
 * bold white title, subtitle, and a breadcrumb pill.
 * Args: eyebrow, title, subtitle, image (url), breadcrumbs (array of ['label','url']).
 */
$eyebrow  = $args['eyebrow'] ?? '';
$title    = $args['title'] ?? '';
$subtitle = $args['subtitle'] ?? '';
$image    = $args['image'] ?? '';

// Short label for the current breadcrumb — never the long descriptive title.
$crumb = $args['crumb'] ?? '';
if ($crumb === '') {
  if (is_post_type_archive()) {
    $obj   = get_queried_object();
    $crumb = $obj->labels->name ?? post_type_archive_title('', false);
  } elseif (is_singular() || is_page()) {
    $crumb = get_the_title();
  } else {
    $crumb = $title;
  }
}
$breadcrumbs = $args['breadcrumbs'] ?? [
  ['label' => __('Home', 'krativ'), 'url' => home_url('/')],
  ['label' => $crumb],
];
?>
<section class="relative overflow-hidden bg-navy py-20 text-white md:py-28">
  <?php if ($image): ?>
    <img src="<?= esc_url($image) ?>" alt="" class="absolute inset-0 h-full w-full object-cover" loading="eager">
  <?php endif; ?>
  <div class="absolute inset-0 bg-navy/80"></div>

  <div class="relative z-10 mx-auto max-w-container-wide px-5 md:px-8">
    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
      <div data-aos="fade-up">
        <?php if ($eyebrow): ?>
          <p class="mb-3 text-base font-semibold text-white/80"><?= esc_html($eyebrow) ?></p>
        <?php endif; ?>
        <h1 class="text-4xl font-bold leading-tight md:text-5xl"><?= esc_html($title) ?></h1>
        <?php if ($subtitle): ?>
          <p class="mt-3 line-clamp-2 max-w-xl text-sm leading-relaxed text-white/70 md:text-base"><?= esc_html($subtitle) ?></p>
        <?php endif; ?>
      </div>

      <?php if (!empty($breadcrumbs)): ?>
        <nav class="flex shrink-0 items-center gap-2 whitespace-nowrap rounded-full bg-white/10 px-6 py-3 text-sm text-white/80 backdrop-blur-sm" aria-label="<?php esc_attr_e('Breadcrumb', 'krativ'); ?>" data-aos="fade-left">
          <?php foreach ($breadcrumbs as $i => $crumb):
            $is_last = $i === count($breadcrumbs) - 1; ?>
            <?php if (!empty($crumb['url']) && !$is_last): ?>
              <a href="<?= esc_url($crumb['url']) ?>" class="transition-colors hover:text-white"><?= esc_html($crumb['label']) ?></a>
            <?php else: ?>
              <span class="font-medium text-white"><?= esc_html($crumb['label']) ?></span>
            <?php endif; ?>
            <?php if (!$is_last): ?>
              <span class="text-white/40" aria-hidden="true">/</span>
            <?php endif; ?>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</section>
