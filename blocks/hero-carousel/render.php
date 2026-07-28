<?php
/**
 * Block: Hero Carousel.
 * Full-width hero with a crossfading carousel of image slides (Alpine-powered).
 */
$fields   = $args['fields'] ?? [];
$slides   = $fields['slides'] ?? [];
$autoplay = !empty($fields['autoplay']);
$interval = (int) ($fields['interval'] ?? 5);
if ($interval < 2) {
  $interval = 5;
}
$class_name = $args['block']['className'] ?? '';
$anchor     = $args['block']['anchor'] ?? '';
$count      = is_array($slides) ? count($slides) : 0;

if ($count === 0) : ?>
  <section class="flex min-h-[40vh] items-center justify-center bg-navy px-5 text-center text-white/70">
    <p><?php _e('Add one or more slides to the Hero Carousel block.', 'krativ'); ?></p>
  </section>
  <?php return;
endif;
?>

<section <?php if ($anchor) echo 'id="' . esc_attr($anchor) . '"'; ?>
         class="relative flex min-h-[90vh] items-center overflow-hidden bg-navy text-white <?= esc_attr($class_name) ?>"
         x-data="{
           active: 0,
           count: <?= $count ?>,
           autoplay: <?= $autoplay ? 'true' : 'false' ?>,
           interval: <?= $interval * 1000 ?>,
           timer: null,
           start() {
             if (!this.autoplay || this.count < 2) return;
             if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
             this.stop();
             this.timer = setInterval(() => this.next(), this.interval);
           },
           stop() { if (this.timer) { clearInterval(this.timer); this.timer = null; } },
           next() { this.active = (this.active + 1) % this.count; },
           prev() { this.active = (this.active - 1 + this.count) % this.count; },
           go(i) { this.active = i; },
         }"
         x-init="start()"
         @mouseenter="stop()" @mouseleave="start()">

  <?php foreach ($slides as $i => $slide):
    $image = $slide['image'] ?? '';
    $heading = $slide['heading'] ?? '';
    $desc = $slide['description'] ?? '';
    $button = $slide['button'] ?? [];
  ?>
    <div class="absolute inset-0 flex items-center transition-opacity duration-700 ease-out"
         style="opacity: <?= $i === 0 ? '1' : '0' ?>;"
         :style="{ opacity: active === <?= $i ?> ? 1 : 0 }"
         :class="active === <?= $i ?> ? 'z-10' : 'z-0'"
         :aria-hidden="active === <?= $i ?> ? 'false' : 'true'">
      <?php if ($image): ?>
        <img src="<?= esc_url($image) ?>" alt="" class="absolute inset-0 h-full w-full object-cover" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>" />
      <?php endif; ?>
      <div class="absolute inset-0 bg-gradient-to-r from-navy via-navy/90 to-navy/40"></div>

      <div class="relative z-10 mx-auto w-full max-w-container-wide px-5 py-28 md:px-8">
        <div class="max-w-2xl">
          <?php if ($heading): ?>
            <h2 class="text-4xl font-bold leading-[1.1] sm:text-5xl lg:text-6xl"><?= esc_html($heading) ?></h2>
          <?php endif; ?>
          <?php if ($desc): ?>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/70"><?= esc_html($desc) ?></p>
          <?php endif; ?>
          <?php if (!empty($button['url'])): ?>
            <div class="mt-10">
              <a href="<?= esc_url($button['url']) ?>"
                 <?= !empty($button['target']) ? 'target="' . esc_attr($button['target']) . '"' : '' ?>
                 class="inline-flex items-center gap-2 rounded-md bg-paper px-7 py-4 text-sm font-semibold text-ink transition-colors hover:bg-white">
                <?= esc_html($button['title'] ?: __('Learn More', 'krativ')) ?><span aria-hidden="true">&#8599;</span>
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <?php if ($count > 1): ?>
    <!-- Prev / next -->
    <button type="button" @click="stop(); prev()"
            class="absolute left-4 top-1/2 z-20 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-white/15 text-white transition-colors hover:bg-white/30 md:left-6"
            aria-label="<?php esc_attr_e('Previous slide', 'krativ'); ?>">
      <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
    </button>
    <button type="button" @click="stop(); next()"
            class="absolute right-4 top-1/2 z-20 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-white/15 text-white transition-colors hover:bg-white/30 md:right-6"
            aria-label="<?php esc_attr_e('Next slide', 'krativ'); ?>">
      <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
    </button>

    <!-- Dots -->
    <div class="absolute bottom-6 left-1/2 z-20 flex -translate-x-1/2 items-center gap-2.5">
      <?php for ($i = 0; $i < $count; $i++): ?>
        <button type="button" @click="stop(); go(<?= $i ?>)"
                class="h-2.5 rounded-full transition-all duration-300"
                :class="active === <?= $i ?> ? 'w-8 bg-white' : 'w-2.5 bg-white/50 hover:bg-white/80'"
                aria-label="<?php echo esc_attr(sprintf(__('Go to slide %d', 'krativ'), $i + 1)); ?>"></button>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</section>
