<?php
/**
 * Front-page hero — Cinematic slider (Kallyas iOS-Slider-inspired structure):
 * full-bleed slides with per-slide directional overlays, staggered editorial
 * captions that alternate entry side per slide, edge chevron arrows and
 * hover-revealed progress-bar pagination.
 * CSS-first: slide 1 renders fully without JS; Alpine adds rotation/nav.
 * Args: slides (array of ['type' => 'image|video', 'src' => url]).
 */
use Krativ\Helpers\Components;

$media = $args['slides'] ?? [];
if (empty($media)) {
  $media = [
    ['type' => 'image', 'src' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=2400&q=80'],
    ['type' => 'image', 'src' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2400&q=80'],
  ];
}

// Caption presets, cycled across slides (Kallyas-style per-slide content).
$captions = [
  [
    'eyebrow' => __('TEG Ghana Limited', 'krativ'),
    'title'   => __('We Provide Effective Roofing Solutions', 'krativ'),
    'subtext' => __('Our team is dedicated to delivering top-tier roofing solutions, focused on quality craftsmanship and client satisfaction.', 'krativ'),
  ],
  [
    'eyebrow' => __('Steel • Roofing • Construction', 'krativ'),
    'title'   => __('A Trusted Partner That Will Build Your Vision', 'krativ'),
    'subtext' => __('Since 2015 — light gauge steel, BlueScope roofing, BIM design, and turnkey construction across Ghana.', 'krativ'),
  ],
  [
    'eyebrow' => __('Engineering Excellence', 'krativ'),
    'title'   => __('Built to Last, Designed to Impress', 'krativ'),
    'subtext' => __('Structural design, manufacturing, and installation delivered under one roof.', 'krativ'),
  ],
];

$slide_count   = count($media);
$slide_seconds = 6;
$ctas          = [
  ['label' => __('Get Your Estimate', 'krativ'), 'url' => home_url('/contact'), 'variant' => 'primary'],
  ['label' => __('View Services', 'krativ'), 'url' => home_url('/services'), 'variant' => 'outline'],
];
?>

<style>
  /* Staggered caption entrances — Kallyas .fromleft/.fromright pattern */
  .teg-cap > * {
    opacity: 0;
    transform: translateX(-60px);
    transition: opacity .9s cubic-bezier(.23, 1, .32, 1), transform .9s cubic-bezier(.23, 1, .32, 1);
  }
  .teg-cap.fromright > * { transform: translateX(60px); }
  .teg-cap.is-active > * { opacity: 1; transform: none; }
  .teg-cap > *:nth-child(1) { transition-delay: .15s; }
  .teg-cap > *:nth-child(2) { transition-delay: .28s; }
  .teg-cap > *:nth-child(3) { transition-delay: .41s; }
  .teg-cap > *:nth-child(4) { transition-delay: .54s; }

  /* Slow settle-zoom on the active slide's photo */
  .teg-slide img { transform: scale(1.07); transition: transform 6s ease-out; }
  .teg-slide.is-active img { transform: scale(1); }

  @media (prefers-reduced-motion: reduce) {
    .teg-cap > * { transition: none; opacity: 1; transform: none; }
    .teg-slide img { transition: none; transform: none; }
  }
</style>

<section
  class="group/hero relative isolate flex min-h-[max(480px,calc(100svh-15rem))] flex-col overflow-hidden bg-navy text-white lg:min-h-[max(520px,calc(100svh-9.5rem))]"
  x-data="{
    active: 0,
    total: <?= (int) $slide_count ?>,
    timer: null,
    next() { this.active = (this.active + 1) % this.total; this.restart(); },
    prev() { this.active = (this.active - 1 + this.total) % this.total; this.restart(); },
    go(i) { this.active = i; this.restart(); },
    restart() {
      clearInterval(this.timer);
      this.timer = setInterval(() => { this.active = (this.active + 1) % this.total; }, <?= $slide_seconds * 1000 ?>);
    }
  }"
  x-init="
    // Static markup ships with slide 1 active (no-JS first paint). Once
    // Alpine boots, strip those seed classes so the :class bindings below
    // exclusively own the active/hidden state.
    $el.querySelectorAll('.teg-slide, .teg-cap').forEach((el) => {
      el.classList.remove('is-active', 'opacity-100', 'opacity-0', 'hidden', 'block', 'z-[1]', 'z-0');
    });
    restart();
  "
  @mouseenter="clearInterval(timer)"
  @mouseleave="restart()"
  aria-roledescription="carousel"
>

  <?php foreach ($media as $i => $m):
    $overlay = $i % 2 === 0
      ? 'bg-gradient-to-r from-navy/95 via-navy/55 to-transparent'
      : 'bg-gradient-to-l from-navy/95 via-navy/55 to-transparent';
    ?>
    <!-- Slide background -->
    <div
      class="teg-slide absolute inset-0 <?= $i === 0 ? 'is-active opacity-100' : 'opacity-0' ?>"
      :class="active === <?= $i ?> ? 'is-active opacity-100 z-[1]' : 'opacity-0 z-0'"
      :aria-hidden="active !== <?= $i ?>"
    >
      <?php if (($m['type'] ?? 'image') === 'video'): ?>
        <video
          src="<?= esc_url($m['src']) ?>"
          class="h-full w-full object-cover"
          autoplay muted loop playsinline
          preload="<?= $i === 0 ? 'auto' : 'none' ?>"
          tabindex="-1" aria-hidden="true"
          x-effect="active === <?= $i ?> ? ($el.play().catch(() => {})) : $el.pause()"
        ></video>
      <?php else: ?>
        <img src="<?= esc_url($m['src']) ?>" alt="" class="h-full w-full object-cover" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>" />
      <?php endif; ?>
      <div class="absolute inset-0 <?= $overlay ?>"></div>
    </div>
  <?php endforeach; ?>

  <!-- Captions -->
  <div class="relative z-10 mx-auto flex w-full max-w-container-wide flex-1 items-center px-5 py-16 md:px-8 md:py-20">
    <?php foreach ($media as $i => $m):
      $cap      = $captions[$i % count($captions)];
      $from_dir = $i % 2 === 0 ? 'fromleft' : 'fromright';
      ?>
      <div
        class="teg-cap <?= $from_dir ?> <?= $i === 0 ? 'is-active' : 'hidden' ?>"
        :class="active === <?= $i ?> ? 'is-active block' : 'hidden'"
      >
        <div class="mb-5 inline-flex items-center gap-3">
          <span class="h-px w-10 bg-accent"></span>
          <p class="text-sm font-semibold uppercase tracking-[0.2em] text-white/80"><?= esc_html($cap['eyebrow']) ?></p>
        </div>

        <h1 class="max-w-3xl text-[2.5rem] leading-[1.08] font-black tracking-tight sm:text-5xl lg:text-6xl">
          <?= esc_html($cap['title']) ?>
        </h1>

        <!-- Kallyas separator line: hairlines with an accent segment -->
        <div class="mt-6 mb-6 flex items-center gap-2" aria-hidden="true">
          <span class="h-px w-14 bg-white/25"></span>
          <span class="h-[3px] w-16 bg-accent"></span>
          <span class="h-px w-14 bg-white/25"></span>
        </div>

        <p class="max-w-xl text-base leading-relaxed text-white/75 md:text-lg">
          <?= esc_html($cap['subtext']) ?>
        </p>

        <div class="mt-9 flex flex-wrap items-center gap-4">
          <?php foreach ($ctas as $btn): ?>
            <?php Components::button([
              'url'       => $btn['url'],
              'label'     => $btn['label'],
              'variant'   => $btn['variant'],
              'class'     => $btn['variant'] === 'primary'
                ? 'shadow-lg shadow-accent/30 hover:-translate-y-0.5 group/btn'
                : 'border-white/40 text-white hover:border-white group/btn',
              'icon_html' => '<span class="grid h-8 w-8 place-items-center rounded-full ' . ($btn['variant'] === 'primary' ? 'bg-white/20' : 'border border-white/40') . ' transition-transform group-hover/btn:translate-x-0.5"><svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg></span>',
            ]); ?>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Edge chevron arrows (Kallyas znSlickNav): translucent, slide inward on hover -->
  <button
    type="button"
    @click="prev()"
    aria-label="<?php esc_attr_e('Previous slide', 'krativ'); ?>"
    class="absolute top-1/2 left-4 z-20 hidden -translate-y-1/2 opacity-40 transition-all duration-300 hover:left-2 hover:opacity-100 md:block lg:left-8"
  >
    <svg class="h-11 w-11 text-white" fill="none" viewBox="0 0 256 256" stroke="currentColor" stroke-width="18" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="184,16 72,128 184,240"></polyline>
    </svg>
  </button>
  <button
    type="button"
    @click="next()"
    aria-label="<?php esc_attr_e('Next slide', 'krativ'); ?>"
    class="absolute top-1/2 right-4 z-20 hidden -translate-y-1/2 opacity-40 transition-all duration-300 hover:right-2 hover:opacity-100 md:block lg:right-8"
  >
    <svg class="h-11 w-11 text-white" fill="none" viewBox="0 0 256 256" stroke="currentColor" stroke-width="18" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="72,16 184,128 72,240"></polyline>
    </svg>
  </button>

  <!-- Progress-bar pagination (Kallyas bullets2): revealed on hero hover -->
  <div class="absolute inset-x-0 bottom-7 z-20 flex justify-center gap-2 opacity-100 transition-opacity duration-300 lg:opacity-0 lg:group-hover/hero:opacity-100">
    <?php foreach ($media as $i => $m): ?>
      <button
        type="button"
        @click="go(<?= $i ?>)"
        class="h-[3px] rounded-full transition-all duration-300 <?= $i === 0 ? 'w-12 bg-white' : 'w-8 bg-white/40' ?>"
        :class="active === <?= $i ?> ? 'w-12 bg-white' : 'w-8 bg-white/40'"
        aria-label="<?php echo esc_attr(sprintf(__('Go to slide %d', 'krativ'), $i + 1)); ?>"
      ></button>
    <?php endforeach; ?>
  </div>

</section>
