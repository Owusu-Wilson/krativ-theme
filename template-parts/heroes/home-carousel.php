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
$slide_seconds = max(2, (int) ($args['duration'] ?? 6));
?>

<style>
  /* Split & Assemble entrance — the image is cut into 4 pieces that fly
     apart while hidden and assemble when the slide activates.
     dir-h: horizontal bands · dir-v: vertical strips · dir-d: diagonal wedges */
  .teg-split .shard {
    position: absolute;
    inset: 0;
    opacity: 0;
    will-change: transform, opacity;
    transition: opacity .6s ease, transform .9s cubic-bezier(.22, .9, .3, 1);
  }
  .teg-split .shard img { display: block; width: 100%; height: 100%; object-fit: cover; }

  .dir-h .shard:nth-child(1) { clip-path: inset(0 0 75% 0);   transform: translateY(-70px) scale(1.04); }
  .dir-h .shard:nth-child(2) { clip-path: inset(25% 0 50% 0); transform: translateY(70px) scale(1.04); }
  .dir-h .shard:nth-child(3) { clip-path: inset(50% 0 25% 0); transform: translateY(-70px) scale(1.04); }
  .dir-h .shard:nth-child(4) { clip-path: inset(75% 0 0 0);   transform: translateY(70px) scale(1.04); }

  .dir-v .shard:nth-child(1) { clip-path: inset(0 75% 0 0);   transform: translateX(-70px) scale(1.04); }
  .dir-v .shard:nth-child(2) { clip-path: inset(0 50% 0 25%); transform: translateX(70px) scale(1.04); }
  .dir-v .shard:nth-child(3) { clip-path: inset(0 25% 0 50%); transform: translateX(-70px) scale(1.04); }
  .dir-v .shard:nth-child(4) { clip-path: inset(0 0 0 75%);   transform: translateX(70px) scale(1.04); }

  .dir-d .shard:nth-child(1) { clip-path: polygon(0 0, 100% 0, 50% 50%);    transform: translate(-60px, -80px) scale(1.04); }
  .dir-d .shard:nth-child(2) { clip-path: polygon(100% 0, 100% 100%, 50% 50%); transform: translate(80px, -60px) scale(1.04); }
  .dir-d .shard:nth-child(3) { clip-path: polygon(100% 100%, 0 100%, 50% 50%); transform: translate(60px, 80px) scale(1.04); }
  .dir-d .shard:nth-child(4) { clip-path: polygon(0 100%, 0 0, 50% 50%);    transform: translate(-80px, 60px) scale(1.04); }

  .teg-slide.is-active .teg-split .shard { opacity: 1; transform: none; }
  .teg-slide.is-active .shard:nth-child(1) { transition-delay: .05s; }
  .teg-slide.is-active .shard:nth-child(2) { transition-delay: .15s; }
  .teg-slide.is-active .shard:nth-child(3) { transition-delay: .25s; }
  .teg-slide.is-active .shard:nth-child(4) { transition-delay: .35s; }

  @media (prefers-reduced-motion: reduce) {
    .teg-split .shard { transition: none; transform: none; opacity: 1; }
  }
</style>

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
  x-init="
    // Static markup ships with slide 1 active (no-JS first paint). Once
    // Alpine boots, strip those seed classes so :class bindings own the state.
    $el.querySelectorAll('.teg-slide').forEach((el) => {
      el.classList.remove('is-active', 'opacity-100', 'opacity-0', 'z-[1]', 'z-0');
    });
    restart();
  "
>

  <!-- Backgrounds: all present in the DOM at all times, opacity-driven.
       First one is visible by default via plain class — works with zero JS.
       Videos autoplay muted and loop; images may use the split entrance. -->
  <?php foreach ($media as $i => $m):
    $is_video = ($m['type'] ?? 'image') === 'video';
    $dir      = [
      'split-horizontal' => 'dir-h',
      'split-vertical'   => 'dir-v',
      'split-diagonal'   => 'dir-d',
    ][$m['anim'] ?? ''] ?? null;
    ?>
    <div
      class="teg-slide absolute inset-0 transition-opacity duration-1000 ease-in-out <?= $i === 0 ? 'is-active opacity-100' : 'opacity-0' ?>"
      :class="active === <?= $i ?> ? 'is-active opacity-100 z-[1]' : 'opacity-0 z-0'"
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
      <?php elseif ($dir): ?>
        <div class="teg-split <?= $dir ?> absolute inset-0 overflow-hidden" aria-hidden="true">
          <?php for ($k = 0; $k < 4; $k++): ?>
            <div class="shard">
              <img src="<?= esc_url($m['src']) ?>" alt="" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>" />
            </div>
          <?php endfor; ?>
        </div>
      <?php else: ?>
        <img src="<?= esc_url($m['src']) ?>" alt="" class="h-full w-full object-cover" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>" />
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <div class="absolute inset-0 z-[2] bg-gradient-to-r from-navy/95 via-navy/45 to-transparent"></div>
  <div class="absolute inset-0 z-[2] bg-gradient-to-t from-navy/70 via-transparent to-transparent"></div>

  <!-- Prev / Next arrows -->
  <button @click="prev()" aria-label="<?php esc_attr_e('Previous slide', 'krativ'); ?>" class="group absolute top-1/2 left-4 z-20 hidden -translate-y-1/2 cursor-pointer md:left-8 md:block">
    <svg class="h-8 w-8 text-white/50 transition-colors group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
      <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
    </svg>
  </button>
  <button @click="next()" aria-label="<?php esc_attr_e('Next slide', 'krativ'); ?>" class="group absolute top-1/2 right-4 z-20 hidden -translate-y-1/2 cursor-pointer md:right-8 md:block">
    <svg class="h-8 w-8 text-white/50 transition-colors group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
    </svg>
  </button>

  <!-- Slide content: same pattern — slide 0 visible by default, no JS required.
       Copy comes from Theme Settings → Hero → Hero Slides; presets fill blanks. -->
  <div class="relative z-10 mx-auto max-w-container-wide px-5 pt-24 pb-32 md:px-8 md:pt-36 md:pb-48">
    <?php
    $resolve_cta = static function ($cta, string $fallbackLabel) {
        return !empty($cta['url'])
          ? ['label' => ($cta['label'] ?? '') !== '' ? $cta['label'] : $fallbackLabel, 'url' => $cta['url']]
          : null;
    };
    ?>
    <?php foreach ($media as $i => $m):
      $preset = $captions[$i % count($captions)];
      $pick   = static function (string $key) use ($m, $preset) {
          return ($m[$key] ?? '') !== '' ? $m[$key] : ($preset[$key] ?? '');
      };
      $cta1 = $resolve_cta($m['cta_1'] ?? null, __('Make Enquiries', 'krativ'));
      $cta2 = $resolve_cta($m['cta_2'] ?? null, __('View Services', 'krativ'));
      ?>
      <div
        class="transition-opacity duration-700 <?= $i === 0 ? 'opacity-100' : 'hidden opacity-0' ?>"
        :class="active === <?= $i ?> ? 'block opacity-100' : 'hidden opacity-0'"
      >

        <?php if (($preset['variant'] ?? 'clean') === 'bars'): ?>
          <!-- "Bars" variant -->
          <?php $bar_cta = $cta1 ?: $preset['cta']; ?>
          <div class="max-w-2xl space-y-1">
            <p class="inline-block bg-black/40 px-5 py-3 text-sm font-semibold tracking-[0.15em] text-white/90 uppercase backdrop-blur-sm">
              <?= esc_html($pick('eyebrow')) ?>
            </p>
            <div class="flex flex-wrap items-stretch">
              <h1 class="bg-black/40 px-5 py-4 text-2xl font-bold text-white backdrop-blur-sm sm:text-3xl md:text-4xl">
                <?= esc_html($pick('heading_pre') !== '' ? $pick('heading_pre') : $preset['heading']) ?>
              </h1>
              <a href="<?= esc_url($bar_cta['url']) ?>" class="flex items-center bg-accent px-6 text-sm font-bold tracking-wide text-white uppercase transition-colors hover:bg-accent-hover">
                <?= esc_html($bar_cta['label']) ?>
              </a>
            </div>
            <p class="inline-block bg-black/30 px-5 py-3 text-sm text-white/80 backdrop-blur-sm">
              <?= esc_html($pick('subtext')) ?>
            </p>
          </div>

        <?php else: ?>
          <!-- "Clean" variant -->
          <div class="max-w-3xl">
            <?php if ($pick('eyebrow') !== ''): ?>
              <div class="mb-6 inline-flex items-center gap-3">
                <span class="h-px w-10 bg-accent"></span>
                <span class="text-sm font-semibold tracking-[0.2em] text-white/80 uppercase"><?= esc_html($pick('eyebrow')) ?></span>
              </div>
            <?php endif; ?>

            <h1 class="text-[2.5rem] leading-[1.05] font-black tracking-tight sm:text-6xl lg:text-7xl">
              <?= esc_html($pick('heading_pre')) ?><br />
              <span class="font-medium"><?= esc_html($pick('heading_bold')) ?></span>
            </h1>

            <?php if ($pick('subtext') !== ''): ?>
              <p class="mt-8 max-w-lg text-lg leading-relaxed text-white/70">
                <?= esc_html($pick('subtext')) ?>
              </p>
            <?php endif; ?>

            <?php
            $buttons = [];
            if ($cta1) { $buttons[] = ['label' => $cta1['label'], 'url' => $cta1['url'], 'variant' => 'primary']; }
            if ($cta2) { $buttons[] = ['label' => $cta2['label'], 'url' => $cta2['url'], 'variant' => 'outline']; }
            if (!$buttons) { $buttons = $preset['buttons']; }
            ?>
            <div class="mt-10 flex flex-wrap items-center gap-5">
              <?php foreach ($buttons as $btn): ?>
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
