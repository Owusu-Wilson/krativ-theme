<?php
/**
 * Front page — TEG Ghana Limited.
 * Faithful PHP/HTML port of the ProShield reference homepage
 * (Hero → Stats → Services → About → Projects → CTA), in TEG's red/navy palette.
 */

$img = [
  'hero'      => get_field('hero_image', 'option') ?: 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?w=2000&q=80',
  // Structural BIM renders used in the hero — drop your files at this path,
  // or wire up the two ACF fields below via the Options page.
  'hero_frame_1' => get_field('hero_frame_1', 'option') ?: get_template_directory_uri() . '/assets/img/hero/steel-frame-01.jpg',
  'hero_frame_2' => get_field('hero_frame_2', 'option') ?: get_template_directory_uri() . '/assets/img/hero/steel-frame-02.jpg',
  'hero_frame_3' => get_field('hero_frame_3', 'option') ?: get_template_directory_uri() . '/assets/img/hero/steel-frame-03.jpg',
  'about1'    => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=700&q=80',
  'about2'    => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=700&q=80',
  'about3'    => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=700&q=80',
  'innovate'  => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?w=300&q=80',
  'cta'       => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1400&q=80',
];
$phone = get_field('phone', 'option') ?: '+233 54 509 5099';

get_header();
?>

<!-- ============================ HERO (structural frame background) ============================ -->
<?php
$hero_slides = [
  ['src' => $img['hero_frame_1']],
  ['src' => $img['hero_frame_2']],
  ['src' => $img['hero_frame_3']],
];
?>
<style>
  /* Hero-scoped structural-frame treatment. Move into your build pipeline when ready. */
  .hero-frame-img{
    animation-fill-mode: both;
  }
  @media (prefers-reduced-motion: no-preference){
    .hero-frame-img[data-active="true"].hero-frame-assemble{
      animation: heroAssemble 1.3s cubic-bezier(.2,.7,.2,1) both;
    }
  }
  @keyframes heroAssemble{
    from{ clip-path: inset(0 0 100% 0); opacity:.4; }
    to{ clip-path: inset(0 0 0% 0); opacity:1; }
  }

</style>
<section class="relative flex min-h-[90vh] items-center overflow-hidden bg-navy text-white"
         x-data="{
           active: 0,
           count: <?= count($hero_slides) ?>,
           timer: null,
           start() {
             if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
             this.stop();
             this.timer = setInterval(() => this.active = (this.active + 1) % this.count, 7000);
           },
           stop() { if (this.timer) { clearInterval(this.timer); this.timer = null; } },
           go(i) { this.active = i; this.start(); },
         }"
         x-init="start()" @mouseenter="stop()" @mouseleave="start()">

  <div class="absolute inset-0 z-0">
    <?php foreach ($hero_slides as $i => $slide): ?>
      <img src="<?= esc_url($slide['src']) ?>" alt=""
           class="hero-frame-img absolute inset-0 h-full w-full object-cover object-right transition-opacity duration-1000 ease-out <?= $i === 0 ? 'hero-frame-assemble' : '' ?>"
           data-active="<?= $i === 0 ? 'true' : 'false' ?>"
           style="opacity: <?= $i === 0 ? '1' : '0' ?>"
           :style="{ opacity: active === <?= $i ?> ? 1 : 0 }"
           loading="<?= $i === 0 ? 'eager' : 'lazy' ?>" />
    <?php endforeach; ?>

    <!-- Overlay: solid navy behind the copy on the left, fading to near-transparent
         on the right so the structural frame reads clearly. -->
    <div class="absolute inset-0 bg-gradient-to-r from-navy from-10% via-navy/60 via-45% to-navy/10"></div>


  </div>

  <div class="relative z-10 mx-auto w-full max-w-container-wide px-5 py-24 md:px-8">
    <div class="max-w-2xl">
      <div class="hero-rise mb-6 flex items-center gap-2.5" style="animation-delay:.05s">
        <span class="h-2.5 w-2.5 rounded-full gradient-bg"></span>
        <span class="text-sm font-semibold text-white/80"><?php _e('TEG Ghana Limited', 'krativ'); ?></span>
      </div>

      <h1 class="hero-rise text-4xl font-bold leading-[1.1] sm:text-5xl lg:text-6xl" style="animation-delay:.15s">
        <?php _e('Built from the frame', 'krativ'); ?>
        <span class="gradient-text"><?php _e('outward', 'krativ'); ?></span>
      </h1>

      <p class="hero-rise mt-6 max-w-xl text-lg leading-relaxed text-white/70" style="animation-delay:.3s">
        <?php _e('Every wall stud, joist and truss is modeled, coded and load-checked before a single sheet of steel is cut — design, production, and installation of light gauge steel structures, roofing, and ceilings, built to international best practices across Ghana.', 'krativ'); ?>
      </p>

      <div class="hero-rise mt-10 flex flex-wrap items-center gap-6" style="animation-delay:.45s">
        <a href="<?= esc_url(home_url('/services')) ?>" class="gradient-btn inline-flex items-center gap-2 rounded-full px-8 py-4 font-medium transition-opacity">
          <?php _e('Explore Our Systems', 'krativ'); ?>
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
        </a>
        <a href="<?= esc_url(home_url('/projects')) ?>" class="group inline-flex items-center gap-3 font-medium text-white">
          <span class="grid h-14 w-14 place-items-center rounded-full bg-white/15 transition-colors group-hover:bg-white/25">
            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z" /></svg>
          </span>
          <?php _e('Our Work', 'krativ'); ?>
        </a>
      </div>

      <div class="hero-rise mt-12 space-y-3" style="animation-delay:.6s">
        <?php foreach ([
          __('In-house design &amp; production', 'krativ'),
          __('Roofing &amp; waterproofing systems', 'krativ'),
          __('Standards-compliant structures', 'krativ'),
        ] as $feature): ?>
          <div class="flex items-center gap-2.5 text-white/85">
            <svg class="h-5 w-5 text-accent-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
            <span><?= wp_kses($feature, []) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Pager dots -->
  <div class="absolute bottom-8 left-1/2 z-20 flex -translate-x-1/2 items-center gap-2.5">
    <?php for ($i = 0; $i < count($hero_slides); $i++): ?>
      <button type="button" @click="go(<?= $i ?>)"
              class="h-2.5 rounded-full transition-all duration-300"
              :class="active === <?= $i ?> ? 'w-8 bg-white' : 'w-2.5 bg-white/50 hover:bg-white/80'"
              aria-label="<?php echo esc_attr(sprintf(__('Show slide %d', 'krativ'), $i + 1)); ?>"></button>
    <?php endfor; ?>
  </div>
</section>

<!-- ============================ STATS ============================ -->
<?php
$stats = [
  ['13+', 'Years of Experience', 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
  ['100%', 'Standards Conformity', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
  ['6', 'Core Building Systems', 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
  ['500+', 'Projects Delivered', 'M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 2H21l-3 6 3 6h-8.5l-1-2H5a2 2 0 00-2 2zm9-13.5V9'],
];
?>
<section class="border-t border-white/10 bg-primary-navy py-14">
  <div class="mx-auto max-w-container-wide px-5 md:px-8">
    <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
      <?php foreach ($stats as $i => $stat): ?>
        <div class="text-center" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
          <div class="mx-auto mb-4 grid h-12 w-12 place-items-center rounded-xl bg-white/10 text-white">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="<?= esc_attr($stat[2]) ?>" /></svg>
          </div>
          <div x-data="counter('<?= esc_attr($stat[0]) ?>')" x-intersect.once="run()" x-text="display" class="text-4xl font-bold text-white"><?= esc_html($stat[0]) ?></div>
          <div class="mt-2 text-sm text-white/60"><?= esc_html($stat[1]) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================ SERVICES ============================ -->
<?php
$services = [
  ['Light Gauge Steel Structures', 'Load-bearing building structures manufactured from light gauge steel for residential and commercial projects.', 'M3 21V8l9-5 9 5v13M9 21v-6h6v6'],
  ['Roofing &amp; Waterproofing', 'Durable roofing sheets and waterproofing systems engineered for Ghana&rsquo;s climate.', 'M3 12l9-8 9 8M5 10v10h14V10'],
  ['Force Ceiling Systems', 'Precision ceiling systems for a clean, elegant, and durable interior finish.', 'M4 6h16M4 10h16M4 14h16M4 18h16'],
  ['Design &amp; Engineering Consultancy', 'Professional architecture and structural engineering advice tailored to each project.', 'M12 3l9 6-9 6-9-6 9-6zm0 12l9-6M3 9l9 6'],
  ['Cost Management &amp; QS', 'Accurate cost planning and quantity surveying to keep every project on budget.', 'M7 7h10v10H7zM10 3v4M14 3v4M10 17v4M14 17v4'],
  ['Training &amp; Development', 'Hands-on training in light gauge steel design, production, and installation.', 'M12 14l9-5-9-5-9 5 9 5zm0 0v7'],
];
?>
<section class="bg-accent-teal/10">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-24">
    <div class="mx-auto mb-12 max-w-2xl text-center" data-aos="fade-up">
      <div class="mb-4 flex items-center justify-center gap-2">
        <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
        <span class="text-sm font-semibold text-muted"><?php _e('Our Services', 'krativ'); ?></span>
      </div>
      <h2 class="text-4xl font-bold text-primary-dark md:text-5xl">
        <?php _e('Innovative steel building', 'krativ'); ?><br />
        <span class="gradient-text"><?php _e('solutions for growth', 'krativ'); ?></span>
      </h2>
    </div>

    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($services as $s): ?>
        <div class="group rounded-2xl bg-white p-8 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
          <div class="mb-6 grid h-12 w-12 place-items-center rounded-xl bg-accent-teal/10 text-accent transition-all duration-300 group-hover:-rotate-12 group-hover:scale-110">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="<?= esc_attr($s[2]) ?>" /></svg>
          </div>
          <h3 class="mb-3 text-xl font-bold text-primary-dark"><?= wp_kses($s[0], []) ?></h3>
          <p class="mb-6 text-muted"><?= wp_kses($s[1], []) ?></p>
          <a href="<?= esc_url(home_url('/services')) ?>" class="inline-flex items-center font-semibold text-accent transition-colors hover:text-accent-hover">
            <?php _e('Learn more', 'krativ'); ?>
            <svg class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================ ABOUT ============================ -->
<section class="bg-accent-teal/10">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-24">
    <div class="grid items-center gap-12 lg:grid-cols-2">

      <!-- Left: image collage + badge -->
      <div class="relative" data-aos="fade-right">
        <div class="grid grid-cols-2 gap-4">
          <div class="space-y-4">
            <img src="<?= esc_url($img['about1']) ?>" alt="" class="h-56 w-full rounded-2xl object-cover" loading="lazy" />
            <img src="<?= esc_url($img['about2']) ?>" alt="" class="h-40 w-full rounded-2xl object-cover" loading="lazy" />
          </div>
          <div class="pt-10">
            <img src="<?= esc_url($img['about3']) ?>" alt="" class="h-[26rem] w-full rounded-2xl object-cover" loading="lazy" />
          </div>
        </div>
        <div class="absolute bottom-4 left-1/2 flex -translate-x-1/2 items-center gap-3 rounded-xl bg-white px-4 py-3 shadow-lg">
          <span class="grid h-9 w-9 place-items-center rounded-lg gradient-bg text-sm font-bold text-white">T</span>
          <span class="text-sm font-semibold text-primary-dark"><?php _e('Free Site Consultation', 'krativ'); ?></span>
        </div>
      </div>

      <!-- Right: content -->
      <div data-aos="fade-left">
        <div class="mb-4 flex items-center gap-2">
          <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
          <span class="text-sm font-semibold text-muted"><?php _e('About Us', 'krativ'); ?></span>
        </div>
        <h2 class="mb-4 text-4xl font-bold text-primary-dark md:text-5xl">
          <?php _e('Your trusted partner in', 'krativ'); ?> <span class="gradient-text"><?php _e('light gauge steel', 'krativ'); ?></span>
        </h2>
        <p class="mb-8 text-muted">
          <?php _e('TEG Ghana offers exceptional service, quality products, and guaranteed workmanship — designing and supplying light gauge steel structures, roofing, ceilings, and engineering consultancy across the region.', 'krativ'); ?>
        </p>

        <!-- Highlight card -->
        <div class="mb-8 rounded-2xl bg-gradient-to-r from-navy to-navy-soft p-6">
          <div class="flex items-start gap-4">
            <img src="<?= esc_url($img['innovate']) ?>" alt="" class="h-20 w-24 flex-shrink-0 rounded-lg object-cover" loading="lazy" />
            <div>
              <h3 class="mb-2 font-semibold text-accent-cyan"><?php _e('In-House Production', 'krativ'); ?></h3>
              <p class="text-sm text-white/70"><?php _e('From architectural and structural design through manufacturing, light gauge steel is produced under one roof for full quality control.', 'krativ'); ?></p>
            </div>
          </div>
        </div>

        <!-- Features -->
        <div class="mb-8 grid gap-4 md:grid-cols-2">
          <?php foreach ([
            __('Custom Structural Design', 'krativ'),
            __('Roofing &amp; Waterproofing', 'krativ'),
            __('Force Ceiling Systems', 'krativ'),
            __('Standards Conformity', 'krativ'),
          ] as $feat): ?>
            <div class="flex items-center gap-2 text-ink">
              <svg class="h-5 w-5 text-accent-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
              <span><?= wp_kses($feat, []) ?></span>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Phone + CTA -->
        <div class="flex flex-wrap items-center gap-6">
          <div class="flex items-center gap-3">
            <div class="grid h-12 w-12 place-items-center rounded-full bg-accent-cyan/10 text-accent">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
            </div>
            <div>
              <span class="text-sm text-muted"><?php _e('Call Us', 'krativ'); ?></span>
              <p class="font-semibold text-primary-dark"><?= esc_html($phone) ?></p>
            </div>
          </div>
          <a href="<?= esc_url(home_url('/about')) ?>" class="gradient-btn inline-flex items-center gap-2 rounded-full px-8 py-4 font-medium transition-opacity">
            <?php _e('More About', 'krativ'); ?>
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================ PROJECTS ============================ -->
<section class="bg-paper-soft">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-24">
    <div class="mx-auto mb-12 max-w-2xl text-center" data-aos="fade-up">
      <div class="mb-4 flex items-center justify-center gap-2">
        <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
        <span class="text-sm font-semibold text-muted"><?php _e('Our Projects', 'krativ'); ?></span>
      </div>
      <h2 class="text-4xl font-bold text-primary-dark md:text-5xl">
        <?php _e('Showcasing our', 'krativ'); ?><br />
        <span class="gradient-text"><?php _e('completed projects', 'krativ'); ?></span>
      </h2>
    </div>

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
          'title' => get_the_title(),
          'url'   => get_permalink(),
          'image' => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '',
          'cat'   => ($terms && !is_wp_error($terms)) ? $terms[0]->name : (get_field('project_type') ?: __('Project', 'krativ')),
        ];
      }
      wp_reset_postdata();
    }
    if (empty($project_cards)) {
      $project_cards = [
        ['title' => 'Residential Steel Structure', 'url' => home_url('/projects'), 'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&q=80', 'cat' => 'Structures'],
        ['title' => 'Commercial Roofing', 'url' => home_url('/projects'), 'image' => 'https://images.unsplash.com/photo-1632150402203-2cc6c895aa14?w=800&q=80', 'cat' => 'Roofing'],
        ['title' => 'Force Ceiling Install', 'url' => home_url('/projects'), 'image' => 'https://images.unsplash.com/photo-1618220179428-22790b461013?w=800&q=80', 'cat' => 'Ceilings'],
        ['title' => 'Steel Building Frame', 'url' => home_url('/projects'), 'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=800&q=80', 'cat' => 'Structures'],
      ];
    }
    ?>
    <div class="mb-8 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($project_cards as $i => $p): ?>
        <div class="group relative overflow-hidden rounded-2xl bg-navy" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 100 ?>">
          <?php if ($p['image']): ?>
            <img src="<?= esc_url($p['image']) ?>" alt="" class="h-80 w-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy" />
          <?php else: ?>
            <div class="h-80 w-full"></div>
          <?php endif; ?>
          <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent"></div>
          <div class="absolute inset-x-0 bottom-0 p-6">
            <span class="mb-2 inline-block rounded-full bg-accent-cyan/20 px-3 py-1 text-sm text-white"><?= esc_html($p['cat']) ?></span>
            <h3 class="mb-3 text-lg font-bold text-white"><?= esc_html($p['title']) ?></h3>
            <a href="<?= esc_url($p['url']) ?>" class="grid h-10 w-10 place-items-center rounded-full bg-white text-accent transition-colors hover:bg-accent hover:text-white" aria-label="<?php esc_attr_e('View project', 'krativ'); ?>">
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center">
      <p class="text-muted">
        <?php _e('Explore our completed light gauge steel structures, roofing, and ceiling projects across Ghana.', 'krativ'); ?>
        <a href="<?= esc_url(home_url('/projects')) ?>" class="font-medium text-accent hover:underline"><?php _e('All Projects', 'krativ'); ?></a>
      </p>
    </div>
  </div>
</section>

<!-- ============================ CTA ============================ -->
<section class="bg-white">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8">
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-accent-cyan to-accent-teal" data-aos="zoom-in">
      <div class="grid items-center gap-8 lg:grid-cols-2">
        <div class="p-10 md:p-14">
          <h2 class="mb-8 text-3xl font-bold leading-tight text-white md:text-4xl">
            <?php _e('Ready to build in light gauge steel? We&rsquo;ve got you.', 'krativ'); ?>
          </h2>
          <div class="flex flex-wrap gap-8">
            <div class="flex items-center gap-4">
              <div class="grid h-14 w-14 place-items-center rounded-full bg-white/20 text-white">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
              </div>
              <div>
                <span class="text-sm text-white/70"><?php _e('Call us now', 'krativ'); ?></span>
                <p class="font-bold text-white"><?= esc_html($phone) ?></p>
              </div>
            </div>
            <div class="flex items-center gap-4">
              <div class="grid h-14 w-14 place-items-center rounded-full bg-white/20 text-white">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
              </div>
              <div>
                <span class="text-sm text-white/70"><?php _e('Email us', 'krativ'); ?></span>
                <p class="font-bold text-white"><?= esc_html(antispambot(get_field('email', 'option') ?: 'info@tegghana.com')) ?></p>
              </div>
            </div>
          </div>
        </div>
        <div class="relative hidden h-full min-h-[320px] lg:block">
          <img src="<?= esc_url($img['cta']) ?>" alt="" class="absolute inset-0 h-full w-full object-cover" loading="lazy" />
          <div class="absolute inset-0 bg-gradient-to-r from-accent-cyan/60 to-transparent"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>