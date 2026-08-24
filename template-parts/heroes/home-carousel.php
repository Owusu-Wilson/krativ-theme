<?php
/**
 * Front-page hero — Carousel with per-slide content (Kallyas-style ref).
 * CSS-first: slide 1 is visible by default with no JS required.
 * Alpine only adds the crossfade/arrows/dots on top.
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

// Caption presets, cycled across slides.
$captions = [
  [
    'variant' => 'bars',
    'eyebrow' => __('For Over a Decade', 'krativ'),
    'heading' => __('We Deliver Results', 'krativ'),
    'subtext' => __('For hundreds of successful businesses worldwide', 'krativ'),
    'cta'     => ['label' => __('See Portfolio', 'krativ'), 'url' => home_url('/projects')],
  ],
  [
    'variant'      => 'clean',
    'eyebrow'      => __('Steel • Roofing • Construction', 'krativ'),
    'heading_pre'  => __('TEG Ghana Is A Trusted Partner', 'krativ'),
    'heading_bold' => __('That Will Build Your Vision', 'krativ'),
    'subtext'      => __('Since 2015, delivering smart, reliable engineering solutions across Ghana.', 'krativ'),
    'buttons'      => [
      ['label' => __('Request a Quote', 'krativ'), 'url' => home_url('/contact'), 'variant' => 'primary'],
      ['label' => __('More Details', 'krativ'), 'url' => home_url('/about'), 'variant' => 'outline'],
    ],
  ],
];

$slide_count   = count($media);
$slide_seconds = 6;
?>

<section
  class="relative flex min-h-[max(480px,calc(100svh-15rem))] flex-col justify-center overflow-hidden bg-navy text-white lg:min-h-[max(520px,calc(100svh-9.5rem))]"
  x-data="{
    active: 0,
    total: <?= (int) $slide_count ?>,
    timer: null,
    next() { this.active = (this.active + 1) % this.total; this.restart(); },
    prev() { this.active = (this.active - 1 + this.total) % this.total; this.restart(); },
    restart() {
      clearInterval(this.timer);
      this.timer = setInterval(() => { this.active = (this.active + 1) % this.total; }, <?= $slide_seconds * 1000 ?>);
    }
  }"
  x-init="restart()"
>

  <!-- Backgrounds: all present in the DOM at all times, opacity-driven.
       First one is opacity-100 by default via plain class — works with zero JS. -->
  <?php foreach ($media as $i => $m):
    $is_video = ($m['type'] ?? 'image') === 'video';
    ?>
    <div
      class="absolute inset-0 transition-opacity duration-1000 ease-in-out <?= $i === 0 ? 'opacity-100' : 'opacity-0' ?>"
      :class="active === <?= $i ?> ? 'opacity-100 z-[1]' : 'opacity-0 z-0'"
    >
      <?php if ($is_video): ?>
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
    </div>
  <?php endforeach; ?>

  <div class="absolute inset-0 z-[2] bg-gradient-to-tr from-navy/95 via-navy/55 to-transparent"></div>
  <div class="absolute inset-0 z-[2] bg-gradient-to-t from-navy/70 via-transparent to-transparent"></div>

  <!-- Prev / Next arrows -->
  <button @click="prev()" aria-label="<?php esc_attr_e('Previous slide', 'krativ'); ?>" class="group absolute top-1/2 left-4 z-20 hidden -translate-y-1/2 md:left-8 md:block">
    <svg class="h-8 w-8 text-white/50 transition-colors group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
      <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
    </svg>
  </button>
  <button @click="next()" aria-label="<?php esc_attr_e('Next slide', 'krativ'); ?>" class="group absolute top-1/2 right-4 z-20 hidden -translate-y-1/2 md:right-8 md:block">
    <svg class="h-8 w-8 text-white/50 transition-colors group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
    </svg>
  </button>

  <!-- Slide content: same pattern — slide 0 visible by default, no JS required -->
  <div class="relative z-10 mx-auto max-w-container-wide px-5 pt-24 pb-32 md:px-8 md:pt-36 md:pb-48">
    <?php foreach ($media as $i => $m): $cap = $captions[$i % count($captions)]; ?>
      <div
        class="transition-opacity duration-700 <?= $i === 0 ? 'opacity-100' : 'hidden opacity-0' ?>"
        :class="active === <?= $i ?> ? 'block opacity-100' : 'hidden opacity-0'"
      >

        <?php if (($cap['variant'] ?? 'clean') === 'bars'): ?>
          <!-- "Bars" variant -->
          <div class="max-w-2xl space-y-1">
            <p class="inline-block bg-black/40 px-5 py-3 text-sm font-semibold tracking-[0.15em] text-white/90 uppercase backdrop-blur-sm">
              <?= esc_html($cap['eyebrow']) ?>
            </p>
            <div class="flex flex-wrap items-stretch">
              <h1 class="bg-black/40 px-5 py-4 text-2xl font-bold text-white backdrop-blur-sm sm:text-3xl md:text-4xl">
                <?= esc_html($cap['heading']) ?>
              </h1>
              <a href="<?= esc_url($cap['cta']['url']) ?>" class="flex items-center bg-accent px-6 text-sm font-bold tracking-wide text-white uppercase transition-colors hover:bg-accent-hover">
                <?= esc_html($cap['cta']['label']) ?>
              </a>
            </div>
            <p class="inline-block bg-black/30 px-5 py-3 text-sm text-white/80 backdrop-blur-sm">
              <?= esc_html($cap['subtext']) ?>
            </p>
          </div>

        <?php else: ?>
          <!-- "Clean" variant -->
          <div class="max-w-3xl">
            <div class="mb-6 inline-flex items-center gap-3">
              <span class="h-px w-10 bg-accent"></span>
              <span class="text-sm font-semibold tracking-[0.2em] text-white/80 uppercase"><?= esc_html($cap['eyebrow']) ?></span>
            </div>

            <h1 class="text-[2.5rem] leading-[1.05] font-black tracking-tight sm:text-6xl lg:text-7xl">
              <?= esc_html($cap['heading_pre']) ?><br />
              <span class="font-medium italic"><?= esc_html($cap['heading_bold']) ?></span>
            </h1>

            <p class="mt-8 max-w-lg text-lg leading-relaxed text-white/70">
              <?= esc_html($cap['subtext']) ?>
            </p>

            <div class="mt-10 flex flex-wrap items-center gap-5">
              <?php foreach ($cap['buttons'] as $btn): ?>
                <?php Components::button([
                  'url'       => $btn['url'],
                  'label'     => $btn['label'],
                  'variant'   => $btn['variant'] ?? 'primary',
                  'class'     => ($btn['variant'] ?? 'primary') === 'primary'
                      ? 'shadow-lg shadow-accent/30 hover:-translate-y-0.5 group'
                      : 'border-white/40 text-white hover:border-white group',
                  'icon_html' => '<span class="grid h-8 w-8 place-items-center rounded-full bg-white/20 transition-transform group-hover:translate-x-0.5"><svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg></span>',
                ]); ?>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

      </div>
    <?php endforeach; ?>
  </div>

  <!-- Dot indicators -->
  <div class="absolute bottom-8 left-1/2 z-20 flex -translate-x-1/2 gap-2">
    <?php foreach ($media as $i => $m): ?>
      <button @click="active = <?= $i ?>; restart()" :class="active === <?= $i ?> ? 'w-8 bg-accent' : 'w-2 bg-white/40'" class="h-2 rounded-full transition-all duration-300" aria-label="<?php echo esc_attr(sprintf(__('Go to slide %d', 'krativ'), $i + 1)); ?>"></button>
    <?php endforeach; ?>
  </div>

</section>
