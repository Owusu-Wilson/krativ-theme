<?php
/**
 * Dark page-hero band. Clears the fixed transparent header and keeps the nav legible
 * on every page. Args: eyebrow, title, subtitle, image (url).
 */
$eyebrow  = $args['eyebrow'] ?? '';
$title    = $args['title'] ?? '';
$subtitle = $args['subtitle'] ?? '';
$image    = $args['image'] ?? '';
?>
<section class="relative overflow-hidden bg-navy text-paper">
  <?php if ($image): ?>
    <img src="<?= esc_url($image) ?>" alt="" class="absolute inset-0 h-full w-full object-cover opacity-35" loading="eager">
    <div class="absolute inset-0 bg-gradient-to-b from-navy/70 to-navy/90"></div>
  <?php endif; ?>
  <div class="relative z-10 mx-auto max-w-container-wide px-5 pb-16 pt-36 md:px-8 md:pb-24 md:pt-44">
    <?php if ($eyebrow): ?>
      <p class="font-mono text-[11px] uppercase tracking-[0.25em] text-accent"><?= esc_html($eyebrow) ?></p>
    <?php endif; ?>
    <h1 class="mt-6 max-w-3xl text-4xl font-light leading-[1.1] tracking-tight md:text-6xl"><?= esc_html($title) ?></h1>
    <?php if ($subtitle): ?>
      <p class="mt-6 max-w-xl text-base leading-relaxed text-paper/60"><?= esc_html($subtitle) ?></p>
    <?php endif; ?>
  </div>
</section>
