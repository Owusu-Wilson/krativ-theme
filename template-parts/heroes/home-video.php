<?php
/** Mixed image/video carousel. Media order and captions come from Hero Slides. */
$slides = $args['slides'] ?? [];
if (!$slides) {
    $slides = [['type' => 'image', 'src' => get_theme_file_uri('assets/images/steel-frame-02-remade.webp')]];
}
?>
<section class="teg-video-hero" data-teg-carousel data-duration="<?= (int) ($args['duration'] ?? 6) ?>" aria-label="<?= esc_attr__('TEG Ghana highlights', 'krativ') ?>" aria-roledescription="carousel">
  <?php foreach ($slides as $i => $video):
$heading_pre = ($video['heading_pre'] ?? '') ?: __('Built on expertise.', 'krativ');
$heading_end = ($video['heading_bold'] ?? '') ?: __('Engineered to last.', 'krativ');
$description = ($video['subtext'] ?? '') ?: __('From precision steel structures to complete buildings. We design, manufacture and build for Ghana’s future.', 'krativ');
$primary = $video['cta_1'] ?? [];
$secondary = $video['cta_2'] ?? [];
$poster = get_theme_file_uri('assets/images/hero-project.jpg');
?>
  <?php
  $transition = in_array($video['transition'] ?? '', ['crossfade', 'slide', 'wipe', 'zoom'], true)
    ? $video['transition']
    : 'crossfade';
  ?>
  <div class="teg-hero-slide teg-transition--<?= esc_attr($transition) ?>" data-teg-slide data-transition="<?= esc_attr($transition) ?>" <?= $i ? 'hidden inert' : '' ?> role="group" aria-roledescription="slide" aria-label="<?= esc_attr(sprintf(__('%1$d of %2$d', 'krativ'), $i + 1, count($slides))) ?>">
    <div class="teg-video-hero__media" aria-hidden="true">
      <?php if (($video['type'] ?? '') === 'video'): ?>
        <video class="teg-video-hero__video" muted loop playsinline preload="none" poster="<?= esc_url($poster) ?>" tabindex="-1"><source src="<?= esc_url($video['src']) ?>"></video>
      <?php else: ?>
        <img class="teg-video-hero__poster" src="<?= esc_url($video['src']) ?>" alt="" loading="eager" fetchpriority="<?= $i ? 'auto' : 'high' ?>">
      <?php endif; ?>
    </div>
    <div class="teg-video-hero__inner">
      <div class="teg-video-hero__topline"><p><?= esc_html(($video['eyebrow'] ?? '') ?: __('TEG Ghana Limited', 'krativ')) ?></p></div>
    <div class="teg-video-hero__intro">
      <<?= $i === 0 ? 'h1' : 'h2' ?> class="teg-hero-heading"><span><?= esc_html($heading_pre) ?></span><span><?= esc_html($heading_end) ?></span></<?= $i === 0 ? 'h1' : 'h2' ?>>
      <p class="teg-video-hero__description"><?= esc_html($description) ?></p>
      <div class="teg-video-hero__actions">
        <a class="teg-video-hero__primary" href="<?= esc_url(($primary['url'] ?? '') ?: home_url('/contact/')) ?>"><span><?= esc_html(($primary['label'] ?? '') ?: __('Start your project', 'krativ')) ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M5 19 19 5M5 5h14v14"/></svg></a>
        <a class="teg-video-hero__secondary" href="<?= esc_url(($secondary['url'] ?? '') ?: home_url('/projects/')) ?>"><?= esc_html(($secondary['label'] ?? '') ?: __('Explore our projects', 'krativ')) ?></a>
      </div>
    </div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (count($slides) > 1): ?>
  <div class="teg-hero-navigation" data-teg-navigation hidden aria-label="<?= esc_attr__('Slideshow controls', 'krativ') ?>">
    <button class="teg-hero-arrow teg-hero-arrow--prev" type="button" data-teg-prev aria-label="<?= esc_attr__('Previous slide', 'krativ') ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
    </button>
    <button class="teg-hero-arrow teg-hero-arrow--next" type="button" data-teg-next aria-label="<?= esc_attr__('Next slide', 'krativ') ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
    </button>
    <div class="teg-hero-dots">
      <?php foreach ($slides as $i => $slide): ?>
      <button type="button" data-teg-dot="<?= $i ?>" aria-label="<?= esc_attr(sprintf(__('Go to slide %d', 'krativ'), $i + 1)) ?>" aria-current="<?= $i === 0 ? 'true' : 'false' ?>"></button>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</section>
