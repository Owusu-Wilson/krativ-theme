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

$img = [
  'hero'       => get_field('hero_image', 'option') ?: 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2400&q=80',
  'about_main' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1000&q=80',
  'about_accent' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=600&q=80',
];
$phone = get_field('phone', 'option') ?: '+233 54 509 5099';

get_header();
?>

<!-- ============================ HERO ============================ -->
<section class="relative overflow-hidden bg-navy text-white">
  <div class="absolute inset-0">
    <img src="<?= esc_url($img['hero']) ?>" alt="" class="h-full w-full object-cover" loading="eager" />
    <div class="absolute inset-0 bg-gradient-to-t from-navy via-navy/70 to-navy/40"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-navy/95 via-navy/50 to-transparent"></div>
  </div>

  <div class="relative mx-auto max-w-container-wide px-5 pt-28 pb-40 md:px-8 md:pt-36 md:pb-48">
    <div class="max-w-3xl">
      <div class="mb-6 inline-flex items-center gap-3">
        <span class="h-px w-10 bg-accent"></span>
        <span class="text-sm font-semibold tracking-[0.2em] text-white/80 uppercase"><?php _e('TEG Ghana Limited', 'krativ'); ?></span>
      </div>

      <h1 class="text-5xl leading-[1.05] font-black tracking-tight sm:text-6xl lg:text-7xl">
        <?php _e('We build the', 'krativ'); ?><br />
        <?php _e('structures Ghana', 'krativ'); ?><br />
        <?php _e('is built on.', 'krativ'); ?>
      </h1>

      <p class="mt-8 max-w-lg text-lg leading-relaxed text-white/70">
        <?php _e('Since 2015 — light gauge steel, BlueScope roofing, BIM design, and turnkey construction for residential, commercial, and industrial projects across Ghana.', 'krativ'); ?>
      </p>

      <div class="mt-10 flex flex-wrap items-center gap-5">
        <a href="<?= esc_url(home_url('/contact')) ?>" class="group inline-flex items-center gap-3 rounded-full bg-accent py-4 pr-3 pl-7 font-semibold text-white shadow-lg shadow-accent/30 transition-transform hover:-translate-y-0.5">
          <?php _e('Request a Quote', 'krativ'); ?>
          <span class="grid h-9 w-9 place-items-center rounded-full bg-white/20 transition-transform group-hover:translate-x-0.5">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
          </span>
        </a>
        <a href="<?= esc_url(home_url('/projects')) ?>" class="text-sm font-semibold tracking-wide text-white underline decoration-white/40 underline-offset-8 transition-colors hover:decoration-white">
          <?php _e('See Our Work', 'krativ'); ?>
        </a>
      </div>
    </div>
  </div>

  <!-- Floating stat card — overlaps hero/next-section boundary -->
  <div class="relative z-10 mx-auto max-w-container-wide px-5 md:px-8">
    <div class="-mb-20 grid grid-cols-2 gap-px overflow-hidden rounded-2xl bg-line shadow-2xl md:-mb-24 md:grid-cols-4">
      <?php foreach ([
        ['10+', 'Years of Experience'],
        ['50+', 'Projects Completed'],
        ['24,600m²+', 'Total Built Area'],
        ['6', 'Regions Covered'],
      ] as $stat): ?>
        <div class="bg-white px-6 py-8 text-center md:py-10">
          <div class="text-3xl font-black text-primary-dark md:text-4xl"><?= esc_html($stat[0]) ?></div>
          <div class="mt-1 text-xs font-medium tracking-wide text-muted uppercase"><?= esc_html($stat[1]) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================ SERVICES ============================ -->
<?php
$services = [
  ['01', 'LGS Trusses &amp; Building Systems', 'Design, manufacture and installation of light gauge steel structures for residential, commercial and industrial buildings.'],
  ['02', 'BlueScope® Roofing Supply &amp; Installation', 'Premium roofing sheets, standing seam systems, and waterproofing solutions engineered for Ghana\'s climate.'],
  ['03', 'GIS, Drone Surveying &amp; Geospatial Intelligence', 'Topographical surveys, terrain modelling, digital mapping, and engineering survey support using drone technology.'],
  ['04', 'BIM &amp; Digital Design Solutions', 'Architectural design, structural engineering, 3D visualisation, construction documentation, and shop drawings.'],
  ['05', 'Hiteknova Machinery &amp; Software', 'Authorised representative for Hiteknova roll forming machines, CNC equipment, and BuildiPro BIM design software.'],
  ['06', 'Turnkey Design–Build Construction', 'End-to-end residential, commercial, industrial, and institutional building projects from concept to completion.'],
];
?>
<section class="bg-white pt-32 pb-20 md:pt-40 md:pb-28">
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
      <a href="<?= esc_url(home_url('/services')) ?>" class="hidden flex-shrink-0 items-center gap-2 rounded-full border border-line px-6 py-3 text-sm font-semibold text-primary-dark transition-colors hover:border-accent hover:text-accent md:inline-flex">
        <?php _e('All Services', 'krativ'); ?>
      </a>
    </div>

    <div class="grid gap-x-10 gap-y-14 md:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($services as $s): ?>
        <div class="group relative border-t border-line pt-6">
          <span class="pointer-events-none absolute -top-3 right-0 text-5xl font-black text-line select-none transition-colors group-hover:text-accent/15"><?= esc_html($s[0]) ?></span>
          <h3 class="mb-3 max-w-[85%] text-xl font-bold text-primary-dark"><?= wp_kses($s[1], []) ?></h3>
          <p class="mb-4 text-sm leading-relaxed text-muted"><?= wp_kses($s[2], []) ?></p>
          <a href="<?= esc_url(home_url('/services')) ?>" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent">
            <?php _e('Learn more', 'krativ'); ?>
            <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================ AUTHORISED PARTNERS ============================ -->
<section class="border-y border-line bg-paper-soft">
  <div class="mx-auto max-w-container-wide px-5 py-8 md:px-8">
    <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
      <p class="text-xs font-semibold tracking-[0.2em] text-muted uppercase"><?php _e('Authorised Representative', 'krativ'); ?></p>
      <div class="flex flex-wrap items-center justify-center gap-x-12 gap-y-2 text-lg font-black tracking-tight text-primary-dark/60">
        <span>BlueScope&reg;</span>
        <span>Hiteknova</span>
      </div>
    </div>
  </div>
</section>

<!-- ============================ ABOUT ============================ -->
<section class="overflow-hidden bg-white py-24 md:py-32">
  <div class="mx-auto max-w-container-wide px-5 md:px-8">
    <div class="grid items-center gap-16 lg:grid-cols-2 lg:gap-8">

      <!-- Layered image composition -->
      <div class="relative">
        <img src="<?= esc_url($img['about_main']) ?>" alt="" class="aspect-[4/5] w-full rounded-2xl object-cover shadow-xl" loading="lazy" />
        <img src="<?= esc_url($img['about_accent']) ?>" alt=""
             class="absolute -bottom-10 -left-10 hidden h-52 w-44 rounded-2xl border-8 border-white object-cover shadow-2xl sm:block" loading="lazy" />
        <div class="absolute -top-6 -right-6 grid h-28 w-28 place-items-center rounded-full bg-accent text-center text-white shadow-lg">
          <div>
            <div class="text-2xl font-black">10+</div>
            <div class="text-[10px] font-semibold tracking-wide uppercase">Years</div>
          </div>
        </div>
      </div>

      <!-- Content -->
      <div class="lg:pl-8">
        <div class="mb-4 inline-flex items-center gap-3">
          <span class="h-px w-10 bg-accent"></span>
          <span class="text-sm font-semibold tracking-[0.2em] text-muted uppercase"><?php _e('About Us', 'krativ'); ?></span>
        </div>
        <h2 class="mb-6 text-4xl font-black tracking-tight text-primary-dark md:text-5xl">
          <?php _e('Engineering excellence, engineered to scale.', 'krativ'); ?>
        </h2>
        <p class="mb-4 text-muted">
          <?php _e('TEG Ghana Limited combines advanced digital technologies with modern construction methods to deliver high-quality engineering and building solutions across Ghana and Africa.', 'krativ'); ?>
        </p>
        <p class="mb-8 text-muted">
          <?php _e('From concept through completion, our team of experienced professionals provides integrated engineering, construction, and technology solutions that meet international standards.', 'krativ'); ?>
        </p>

        <div class="mb-8 grid grid-cols-2 gap-4">
          <?php foreach ([
            __('Light Gauge Steel Structures', 'krativ'),
            __('BlueScope® Roofing Systems', 'krativ'),
            __('BIM &amp; Digital Design', 'krativ'),
            __('GIS &amp; Drone Surveys', 'krativ'),
          ] as $feat): ?>
            <div class="flex items-start gap-2.5">
              <svg class="mt-0.5 h-4 w-4 flex-shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
              <span class="text-sm font-medium text-ink"><?= wp_kses($feat, []) ?></span>
            </div>
          <?php endforeach; ?>
        </div>

        <a href="<?= esc_url(home_url('/about')) ?>" class="inline-flex items-center gap-3 rounded-full bg-navy py-4 pr-3 pl-7 font-semibold text-white transition-transform hover:-translate-y-0.5">
          <?php _e('More About Us', 'krativ'); ?>
          <span class="grid h-9 w-9 place-items-center rounded-full bg-white/15">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
          </span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ============================ PROJECTS ============================ -->
<section class="bg-paper-soft py-24 md:py-32">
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
      <a href="<?= esc_url(home_url('/projects')) ?>" class="hidden flex-shrink-0 items-center gap-2 rounded-full border border-line bg-white px-6 py-3 text-sm font-semibold text-primary-dark transition-colors hover:border-accent hover:text-accent md:inline-flex">
        <?php _e('View All Projects', 'krativ'); ?>
      </a>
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
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($project_cards as $i => $p): ?>
        <a href="<?= esc_url($p['url']) ?>" class="group relative block overflow-hidden rounded-2xl <?= $i === 0 ? 'md:col-span-2 md:row-span-2' : '' ?>">
          <div class="<?= $i === 0 ? 'aspect-[4/5] md:aspect-square' : 'aspect-[4/5]' ?> w-full bg-navy">
            <?php if ($p['image']): ?>
              <img src="<?= esc_url($p['image']) ?>" alt="" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy" />
            <?php endif; ?>
          </div>
          <div class="absolute inset-0 bg-gradient-to-t from-navy/95 via-navy/10 to-transparent"></div>
          <div class="absolute inset-x-0 bottom-0 p-6">
            <span class="text-xs font-semibold tracking-[0.15em] text-accent uppercase"><?= esc_html($p['cat']) ?></span>
            <h3 class="mt-1 text-lg font-bold text-white"><?= esc_html($p['title']) ?></h3>
          </div>
          <span class="absolute top-5 right-5 grid h-10 w-10 place-items-center rounded-full bg-white/15 opacity-0 backdrop-blur-sm transition-opacity group-hover:opacity-100">
            <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================ CTA ============================ -->
<section class="relative overflow-hidden bg-navy py-24 md:py-32">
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
      <a href="<?= esc_url(home_url('/contact')) ?>" class="group inline-flex items-center gap-3 rounded-full bg-accent py-4 pr-3 pl-7 font-semibold text-white shadow-lg shadow-accent/30 transition-transform hover:-translate-y-0.5">
        <?php _e('Get a Quote', 'krativ'); ?>
        <span class="grid h-9 w-9 place-items-center rounded-full bg-white/20 transition-transform group-hover:translate-x-0.5">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
        </span>
      </a>
      <a href="tel:<?= esc_attr(preg_replace('/[^\d+]/', '', $phone)) ?>" class="text-sm font-semibold tracking-wide text-white underline decoration-white/40 underline-offset-8 transition-colors hover:decoration-white">
        <?= esc_html($phone) ?>
      </a>
    </div>
  </div>
</section>

<?php get_footer(); ?>