<?php

/**
 * Front page — TEG Ghana Limited.
 *
 * Design direction: premium construction/architecture portfolio style
 * (Dribbble/Envato reference points) — large confident typography,
 * layered photography with real depth (floating cards, overlapping
 * images, shadow), numbered/editorial service presentation, and color
 * used in bold deliberate blocks rather than scattered small accents.
 *
 * Palette: navy + white + accent red. Same tokens as before
 * (navy, primary-navy, primary-dark, muted, ink, accent, accent-hover,
 * paper-soft, line) — no new custom colors invented.
 */

$hero_frame_fields = [
  get_field('hero_frame_1', 'option'),
  get_field('hero_frame_2', 'option'),
  get_field('hero_frame_3', 'option'),
];
$hero_images = [];
foreach ($hero_frame_fields as $f) {
  if (is_array($f) && !empty($f['url'])) {
    $hero_images[] = $f['url'];
  } elseif (is_string($f) && $f !== '') {
    $hero_images[] = $f;
  }
}
if (empty($hero_images)) {
  $single = get_field('hero_image', 'option');
  $url = is_array($single) ? ($single['url'] ?? '') : (is_string($single) ? $single : '');
  $hero_images = [$url ?: 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2400&q=80'];
}

$img = [
  'about_bg' => get_field('about_bg', 'option') ?: 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2400&q=80',
];
if (is_array($img['about_bg'])) {
  $img['about_bg'] = $img['about_bg']['url'] ?? '';
}
$about_label = get_field('about_label', 'option') ?: __('About Us', 'krativ');
$about_title = get_field('about_title', 'option') ?: __('Engineering excellence, since 2015.', 'krativ');
$about_text  = get_field('about_text', 'option') ?: __('TEG Ghana Limited is an engineering and construction company providing smart, reliable, and elegant building solutions for residential, commercial, industrial, and development projects — combining advanced digital technologies with modern construction methods to deliver high-quality solutions across Ghana and Africa.', 'krativ');
$about_cta   = get_field('about_cta_url', 'option') ?: home_url('/about');
$phone = get_field('phone', 'option') ?: '+233 54 509 5099';

use Krativ\Helpers\Components;

get_header();
?>

<!-- ============================ HERO ============================ -->
<?php
$hero_count    = count($hero_images);
$slide_seconds = 5; // seconds each image is fully visible
$fade_seconds  = 1.2; // crossfade duration
$cycle_seconds = max($hero_count, 1) * $slide_seconds;
?>

<?php if ($hero_count > 1): ?>
  <style>
    /* Pure-CSS hero carousel — no JS dependency, so it always animates
     even if Alpine/JS fails to hydrate on a given page load. */
    @keyframes tegHeroFade {
      0% {
        opacity: 0;
      }

      <?= round(($fade_seconds / $cycle_seconds) * 100, 2) ?>% {
        opacity: 1;
      }

      <?= round((($slide_seconds - $fade_seconds) / $cycle_seconds) * 100, 2) ?>% {
        opacity: 1;
      }

      <?= round(($slide_seconds / $cycle_seconds) * 100, 2) ?>% {
        opacity: 0;
      }

      100% {
        opacity: 0;
      }
    }

    .teg-hero-slide {
      animation-name: tegHeroFade;
      animation-duration: <?= $cycle_seconds ?>s;
      animation-iteration-count: infinite;
      animation-timing-function: ease-in-out;
    }

    @media (prefers-reduced-motion: reduce) {
      .teg-hero-slide {
        animation: none !important;
        opacity: 1 !important;
      }

      .teg-hero-slide:not(:first-child) {
        display: none;
      }
    }
  </style>
<?php endif; ?>

<section class="relative bg-navy text-white">

  <!-- Carousel backgrounds -->
  <?php foreach ($hero_images as $i => $hero_img): ?>
    <div
      class="absolute inset-0 <?= $hero_count > 1 ? 'teg-hero-slide' : '' ?>"
      style="<?= $hero_count > 1 ? 'animation-delay:' . round($i * $slide_seconds, 2) . 's; opacity:' . ($i === 0 ? '1' : '0') . ';' : 'opacity:1;' ?>">
      <img
        src="<?= esc_url($hero_img) ?>"
        alt=""
        class="h-full w-full object-cover"
        loading="<?= $i === 0 ? 'eager' : 'lazy' ?>" />
    </div>
  <?php endforeach; ?>

  <!-- Single overlay: darkest bottom-left (behind the text), fading
       fully transparent toward the top-right. -->
  <div class="absolute inset-0 bg-gradient-to-tr from-navy/95 via-navy/55 to-transparent"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-navy/70 via-transparent to-transparent"></div>

  <div class="relative mx-auto max-w-container-wide px-5 pt-24 pb-32 md:px-8 md:pt-36 md:pb-48">
    <div class="max-w-3xl">
      <div class="mb-6 inline-flex items-center gap-3">
        <span class="h-px w-10 bg-accent"></span>
        <span class="text-sm font-semibold tracking-[0.2em] text-white/80 uppercase"><?php _e('TEG Ghana Limited', 'krativ'); ?></span>
      </div>

      <h1 class="text-[2.5rem] leading-[1.05] font-black tracking-tight xs:text-5xl sm:text-6xl lg:text-7xl">
        <?php _e('Steel, Roofs,', 'krativ'); ?><br />
        <?php _e('and Smarter Buildings', 'krativ'); ?>
      </h1>

      <p class="mt-8 max-w-lg text-lg leading-relaxed text-white/70">
        <?php _e('Since 2015 — light gauge steel, BlueScope roofing, BIM design, and turnkey construction for residential, commercial, and industrial projects across Ghana.', 'krativ'); ?>
      </p>

      <div class="mt-10 flex flex-wrap items-center gap-5">
        <?php Components::button([
          'url'       => home_url('/contact'),
          'label'     => __('Request a Quote', 'krativ'),
          'variant'   => 'primary',
          'class'     => 'shadow-lg shadow-accent/30 hover:-translate-y-0.5 group',
          'icon_html' => '<span class="grid h-8 w-8 place-items-center rounded-full bg-white/20 transition-transform group-hover:translate-x-0.5"><svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg></span>',
        ]); ?>
        <?php Components::button([
          'url'   => home_url('/projects'),
          'label' => __('See Our Work', 'krativ'),
          'base'  => 'inline-flex font-semibold transition-colors duration-300',
          'size'  => 'clean',
          'class' => 'text-sm tracking-wide text-white underline decoration-white/40 underline-offset-8 hover:decoration-white',
        ]); ?>
      </div>
    </div>
  </div>
</section>

<!-- Floating stat card — sits between hero and services. Kept OUTSIDE
     the hero <section> (which uses full-bleed absolute backgrounds) so
     an overflow-hidden on the hero can never clip it. This is a plain
     sibling block, pulled upward with a negative top margin instead of
     relying on the previous section's overflow behaviour. -->
<div class="relative z-10 mx-auto -mt-20 max-w-container-wide px-5 md:-mt-24 md:px-8">
  <div class="grid grid-cols-2 gap-px overflow-hidden rounded-none bg-line shadow-2xl md:grid-cols-4">
    <?php foreach (
      [
        ['10+', 'Years of Experience'],
        ['50+', 'Projects Completed'],
        ['24,600m²+', 'Total Built Area'],
        ['6', 'Regions Covered'],
      ] as $stat
    ): ?>
      <div class="bg-white px-6 py-8 text-center md:py-10">
        <div class="text-3xl font-black text-accent md:text-4xl" x-data="counter('<?= esc_js($stat[0]) ?>')" x-intersect.once="run()">
          <span x-text="display"><?= esc_html($stat[0]) ?></span>
        </div>
        <div class="mt-1 text-xs font-medium tracking-wide text-muted uppercase"><?= esc_html($stat[1]) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- ============================ SERVICES ============================ -->
<?php
// Services are now sourced exclusively from the `service` CPT (seeded via ServiceSeeder).
// No hardcoded fallback — if no services exist the grid will be empty until seeded.
$service_q = new WP_Query([
  'post_type'      => 'service',
  'posts_per_page' => 6,
  'post_status'    => 'publish',
  'orderby'        => 'menu_order title',
  'order'          => 'ASC',
  'no_found_rows'  => true,
]);
$services = [];
if ($service_q->have_posts()) {
  $idx = 0;
  while ($service_q->have_posts()) {
    $service_q->the_post();
    $services[] = [
      'number'      => get_field('number') ?: sprintf('%02d', $idx + 1),
      'title'       => get_the_title(),
      'description' => get_field('short_description') ?: get_the_excerpt(),
      'short_description' => get_field('short_description') ?: get_the_excerpt(),
      'icon'        => get_field('icon'),
      'url'         => get_permalink() ?: home_url('/services'),
    ];
    $idx++;
  }
  wp_reset_postdata();
}
?>
<section class="bg-neutral-50 pt-20 pb-16 md:pt-28 md:pb-28">
  <div class="mx-auto max-w-container-wide px-5 md:px-8">
    <div class="mb-16 flex flex-col items-end justify-between gap-6 md:flex-row">
      <div class="max-w-xl">
        <div class="mb-4 inline-flex items-center gap-3">
          <span class="h-px w-10 bg-accent"></span>
          <span class="text-sm font-semibold tracking-[0.2em] text-muted uppercase"><?php _e('What We Do', 'krativ'); ?></span>
        </div>
        <h2 class="text-4xl font-black tracking-tight text-primary-dark md:text-5xl">
          <?php _e('Full-service engineering, built around precision.', 'krativ'); ?>
        </h2>
      </div>
      <?php Components::button([
        'url'     => home_url('/services'),
        'label'   => __('All Services', 'krativ'),
        'variant' => 'outline',
        'class'   => 'hidden flex-shrink-0 md:inline-flex',
      ]); ?>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($services as $s): ?>
        <?php
          $s_number = $s['number'] ?? $s[0] ?? '';
          $s_title  = $s['title'] ?? $s[1] ?? '';
          $s_desc   = $s['description'] ?? $s['short_description'] ?? $s[2] ?? '';
          if (isset($s[2]) && empty($s_desc)) { $s_desc = $s[2]; }
          $s_icon   = $s['icon'] ?? $s[3] ?? null;
          $s_url    = $s['url'] ?? home_url('/services');
        ?>
        <div class="group flex flex-col rounded-2xl border border-line bg-white p-7  duration-300 hover:shadow-lg hover:bg-accent-teal/20 transition-all">
          <div class="mb-8 flex items-start justify-between">
            <span class="text-4xl font-black text-line select-none"><?= esc_html($s_number) ?></span>
            <?php if (!empty($s_icon) && is_numeric($s_icon)): ?>
              <span class="flex h-10 w-10 items-center justify-center rounded-full border border-line bg-white group-hover:border-accent/30">
                <?= wp_get_attachment_image((int) $s_icon, 'thumbnail', false, ['class' => 'h-6 w-6 object-contain']) ?>
              </span>
            <?php elseif (!empty($s_icon) && is_string($s_icon)): ?>
              <span class="text-primary-dark/80 transition-colors group-hover:text-accent">
                <?= wp_kses($s_icon, ['svg' => ['class' => [], 'viewbox' => [], 'fill' => [], 'xmlns' => [], 'width' => [], 'height' => []], 'path' => ['d' => [], 'fill' => [], 'stroke' => [], 'stroke-width' => [], 'stroke-linecap' => [], 'stroke-linejoin' => []]]) ?>
              </span>
            <?php else: ?>
              <span class="flex h-10 w-10 items-center justify-center rounded-full border border-line text-primary-dark/60">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v18M3 9h18" />
                </svg>
              </span>
            <?php endif; ?>
          </div>

          <h3 class="mb-3 text-xl font-bold text-primary-dark"><?= esc_html($s_title) ?></h3>
          <p class="mb-6 text-sm leading-relaxed text-muted"><?= esc_html($s_desc) ?></p>

          <div class="mt-auto">
            <?php Components::button([
              'url'   => esc_url($s_url),
              'label' => __('Learn more', 'krativ'),
              'base'  => 'group/link inline-flex items-center gap-1.5 font-semibold hover:text-accent  transition-all duration-300',
              'size'  => 'clean',
              'class' => 'text-sm text-primary-dark',
              'icon_html' => '<svg class="h-3.5 w-3.5 transition-transform group-hover/link:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>',
            ]); ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================ CLIENTS ============================ -->
<?php
$client_logos = get_field('clients', 'option');
?>
<?php if (is_array($client_logos) && !empty($client_logos)): ?>
  <section class="overflow-hidden bg-paper-soft py-10 md:py-16">
    <div class="mx-auto max-w-container-wide px-5 md:px-8">
      <div class="mb-10 flex items-center justify-between gap-6">
        <div class="flex items-center gap-3">
          <span class="h-px w-10 bg-accent"></span>
          <span class="text-sm font-semibold tracking-[0.2em] text-muted uppercase"><?php _e('Trusted by', 'krativ'); ?></span>
        </div>

        <!-- Prev / Next controls -->
        <div class="flex items-center gap-2"
          x-data="{
             scrollByCard(dir) {
               const track = $refs.tegClientTrack;
               const card = track.querySelector('.client-card');
               if (!card) return;
               const gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || 0);
               track.scrollBy({ left: dir * (card.offsetWidth + gap), behavior: 'smooth' });
             }
           }">
          <?php Components::button([
            'url' => '#',
            'base' => 'grid place-items-center transition-colors duration-300',
            'size' => 'clean',
            'class' => 'h-10 w-10 rounded-full border border-line bg-white text-primary-dark hover:border-accent hover:text-accent',
            'content' => '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>',
            'attrs' => ['@click' => 'scrollByCard(-1)', 'aria-label' => __('Previous', 'krativ')],
          ]); ?>
          <?php Components::button([
            'url' => '#',
            'base' => 'grid place-items-center transition-colors duration-300',
            'size' => 'clean',
            'class' => 'h-10 w-10 rounded-full border border-line bg-white text-primary-dark hover:border-accent hover:text-accent',
            'content' => '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>',
            'attrs' => ['@click' => 'scrollByCard(1)', 'aria-label' => __('Next', 'krativ')],
          ]); ?>
        </div>
      </div>

      <div x-ref="tegClientTrack"
        id="teg-clients-track"
        class="flex snap-x snap-mandatory gap-8 overflow-x-auto scroll-smooth pb-2 md:gap-14"
        style="scrollbar-width: none; -ms-overflow-style: none;">
        <style>
          #teg-clients-track::-webkit-scrollbar {
            display: none;
          }
        </style>
        <?php foreach ($client_logos as $c):
          $name = $c['name'] ?? '';
          $logo = $c['logo'] ?? '';
          if (!$logo) continue;
        ?>
          <div class="client-card flex w-36 flex-shrink-0 snap-start flex-col items-center gap-4 sm:w-44 sm:gap-6 lg:w-52">
            <div class="flex h-32 w-full items-center justify-center overflow-hidden rounded-none bg-white shadow-md sm:h-40">
              <img src="<?= esc_url($logo) ?>" alt="<?= esc_attr($name) ?>"
                class="h-full w-full object-contain p-4"
                loading="lazy" />
            </div>
            <span class="text-center text-sm font-semibold tracking-wide text-primary-dark"><?= esc_html($name) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- ============================ ABOUT ============================ -->
<!-- Full-width background-image treatment — no side-by-side image
     block. A single full-bleed photo with a dark navy overlay carries
     the section; copy sits directly on top, left-aligned, editorial
     style. Vision/Mission and the expertise list live underneath on a
     plain surface so the section still has rhythm without going back
     to a two-column image layout. -->
<section class="relative bg-navy py-20 text-white md:py-36">
  <div class="absolute inset-0">
    <img src="<?= esc_url($img['about_bg']) ?>" alt="<?= esc_attr($about_label) ?>" class="h-full w-full object-cover" loading="lazy" />
  </div>
  <div class="absolute inset-0 bg-gradient-to-r from-navy via-navy/85 to-navy/40"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-navy via-navy/20 to-transparent"></div>

  <div class="relative mx-auto max-w-container-wide px-5 md:px-8">
    <div class="max-w-2xl">
      <div class="mb-4 inline-flex items-center gap-3">
        <span class="h-px w-10 bg-accent"></span>
        <span class="text-sm font-semibold tracking-[0.2em] text-white/70 uppercase"><?= esc_html($about_label); ?></span>
      </div>
      <h2 class="text-4xl font-black tracking-tight md:text-5xl">
        <?= esc_html($about_title); ?>
      </h2>
      <p class="mt-6 text-lg leading-relaxed text-white/75">
        <?= esc_html($about_text); ?>
      </p>

      <?php Components::button([
        'url'       => esc_url($about_cta),
        'label'     => get_field('about_cta_label', 'option') ?: __('More About Us', 'krativ'),
        'variant'   => 'primary',
        'class'     => 'mt-8 shadow-lg shadow-accent/30 hover:-translate-y-0.5 group',
        'icon_html' => '<span class="grid h-8 w-8 place-items-center rounded-full bg-white/20 transition-transform group-hover:translate-x-0.5"><svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg></span>',
      ]); ?>
    </div>
  </div>
</section>




<!-- ============================ PROJECTS ============================ -->
<!-- Rebuilt for a cleaner, more consistent editorial look: uniform card
     ratio (no lopsided spanning cell), numbered index, category pill,
     and location line — reads as a portfolio grid rather than a random
     photo dump. -->
<?php
$project_q = new WP_Query([
  'post_type'      => 'project',
  'posts_per_page' => 4,
  'post_status'    => 'publish',
]);
$project_cards = [];
if ($project_q->have_posts()) {
  while ($project_q->have_posts()) {
    $project_q->the_post();
    $terms = get_the_terms(get_the_ID(), 'project-category');
    $project_cards[] = [
      'title'    => get_the_title(),
      'url'      => get_permalink(),
      'image'    => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '',
      'cat'      => ($terms && !is_wp_error($terms)) ? $terms[0]->name : (get_field('project_type') ?: __('Project', 'krativ')),
      'location' => get_field('project_location') ?: '',
    ];
  }
  wp_reset_postdata();
}
if (empty($project_cards)) {
  $project_cards = [
    ['title' => 'First Love Church Tower', 'url' => home_url('/projects'), 'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=900&q=80', 'cat' => 'Trusses &amp; Roofing', 'location' => 'East Legon'],
    ['title' => 'Hisense Showroom &amp; Offices', 'url' => home_url('/projects'), 'image' => 'https://images.unsplash.com/photo-1632150402203-2cc6c895aa14?w=900&q=80', 'cat' => 'LGS Structural Build', 'location' => 'Legon'],
    ['title' => 'KAFF University', 'url' => home_url('/projects'), 'image' => 'https://images.unsplash.com/photo-1618220179428-22790b461013?w=900&q=80', 'cat' => 'Ceiling Works', 'location' => 'Legon'],
    ['title' => 'Anagkazo Great Hall', 'url' => home_url('/projects'), 'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=900&q=80', 'cat' => 'Refurbishment &amp; Roofing', 'location' => 'Mampong'],
  ];
}
?>
<section class="bg-paper-soft py-20 md:py-32">
  <div class="mx-auto max-w-container-wide px-5 md:px-8">
    <div class="mb-14 flex flex-col items-end justify-between gap-6 md:flex-row">
      <div class="max-w-xl">
        <div class="mb-4 inline-flex items-center gap-3">
          <span class="h-px w-10 bg-accent"></span>
          <span class="text-sm font-semibold tracking-[0.2em] text-muted uppercase"><?php _e('Selected Work', 'krativ'); ?></span>
        </div>
        <h2 class="text-4xl font-black tracking-tight text-primary-dark md:text-5xl">
          <?php _e('Recently completed projects.', 'krativ'); ?>
        </h2>
      </div>
      <?php Components::button([
        'url'     => home_url('/projects'),
        'label'   => __('View All Projects', 'krativ'),
        'variant' => 'outline',
        'class'   => 'hidden flex-shrink-0 bg-white md:inline-flex',
      ]); ?>
    </div>

    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($project_cards as $i => $p): ?>
        <a href="<?= esc_url($p['url']) ?>" class="group block">
          <div class="relative aspect-[4/5] w-full overflow-hidden rounded-xs bg-cyan-900 shadow-sm ring-1 ring-line transition-shadow group-hover:shadow-xl">
            <?php if ($p['image']): ?>
              <img src="<?= esc_url($p['image']) ?>" alt="" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" />
            <?php endif; ?>
            <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/10 to-transparent"></div>

            <span class="absolute top-4 left-4 text-xs font-black text-white/60"><?= esc_html(sprintf('%02d', $i + 1)) ?></span>
            <span class="absolute top-4 right-4 grid h-9 w-9 translate-y-1 place-items-center rounded-full bg-white/15 opacity-0 backdrop-blur-sm transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
              <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
              </svg>
            </span>

            <div class="absolute inset-x-0 bottom-0 p-5">
              <span class="inline-block rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-semibold tracking-[0.1em] text-white uppercase backdrop-blur-sm"><?= esc_html($p['cat']) ?></span>
              <h3 class="mt-3 text-lg leading-snug font-bold text-white"><?= esc_html($p['title']) ?></h3>
              <?php if (!empty($p['location'])): ?>
                <p class="mt-1 text-xs font-medium text-white/60"><?= esc_html($p['location']) ?></p>
              <?php endif; ?>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================ CTA ============================ -->
<section class="relative overflow-hidden bg-navy py-20 md:py-32">
  <p class="pointer-events-none absolute -bottom-10 left-1/2 -translate-x-1/2 text-[14vw] leading-none font-black whitespace-nowrap text-white/[0.04] select-none">
    <?php _e('TEG GHANA', 'krativ'); ?>
  </p>

  <div class="relative mx-auto max-w-container-wide px-5 text-center md:px-8">
    <div class="mb-4 inline-flex items-center gap-3">
      <span class="h-px w-10 bg-accent"></span>
      <span class="text-sm font-semibold tracking-[0.2em] text-white/70 uppercase"><?php _e('Get In Touch', 'krativ'); ?></span>
      <span class="h-px w-10 bg-accent"></span>
    </div>
    <h2 class="mx-auto max-w-3xl text-4xl font-black tracking-tight text-white md:text-6xl">
      <?php _e('Let&rsquo;s build something exceptional together.', 'krativ'); ?>
    </h2>
    <p class="mx-auto mt-6 max-w-xl text-white/70">
      <?php _e('Since 2015, TEG Ghana has delivered smart, reliable, and elegant building solutions across Ghana.', 'krativ'); ?>
    </p>
    <div class="mt-10 flex flex-wrap items-center justify-center gap-5">
      <?php Components::button([
        'url'       => home_url('/contact'),
        'label'     => __('Make Enquiry', 'krativ'),
        'variant'   => 'primary',
        'class'     => 'shadow-lg shadow-accent/30 hover:-translate-y-0.5 group',
        'icon_html' => '<span class="grid h-8 w-8 place-items-center rounded-full bg-white/20 transition-transform group-hover:translate-x-0.5"><svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg></span>',
      ]); ?>

    </div>
  </div>
</section>

<?php get_footer(); ?>