<?php
/**
 * Dark page-header band (ProShield PageHeader style): solid dark overlay,
 * bold white title, and subtitle. Breadcrumb rendering lives in
 * template-parts/breadcrumbs.php.
 * Args: eyebrow, title, subtitle, image (url).
 */
$eyebrow  = $args['eyebrow'] ?? '';
$title    = $args['title'] ?? '';
$subtitle = $args['subtitle'] ?? '';
$image    = $args['image'] ?? '';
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

      <?php get_template_part('template-parts/breadcrumbs', null, [
        'crumb'       => $args['crumb'] ?? '',
        'breadcrumbs' => $args['breadcrumbs'] ?? null,
        'title'       => $title,
      ]); ?>
    </div>
  </div>
</section>
