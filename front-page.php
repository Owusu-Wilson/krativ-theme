<?php
/**
 * Front page — TEG Ghana Limited.
 *
 * Static marketing layout. Uses free Unsplash imagery (swap for uploads any time).
 */

$hero_img = get_field('hero_image', 'option')
  ?: 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?w=2000&q=80';
$img = [
  'hero'         => $hero_img,
  'why'          => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1400&q=80',
  'testimonial1' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1000&q=80',
  'cta'          => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=2000&q=80',
];

get_header();

/*
 * Editable homepage.
 * If a static front page is assigned (Settings → Reading) and it has content
 * (blocks added in the editor), render that page's blocks full-width and stop.
 * Otherwise fall back to the built-in marketing layout below.
 */
$krativ_front = get_queried_object();
if ($krativ_front instanceof WP_Post && trim($krativ_front->post_content) !== '') {
  while (have_posts()) {
    the_post();
    the_content();
  }
  get_footer();
  return;
}
?>

<!-- ============================ HERO ============================ -->
<section class="relative flex min-h-[90vh] items-center overflow-hidden bg-primary-dark text-white">
  <div class="absolute inset-0 z-0">
    <img src="<?= esc_url($img['hero']) ?>" alt="" class="h-full w-full object-cover" loading="eager" />
    <div class="absolute inset-0 bg-gradient-to-r from-primary-dark via-primary-dark/90 to-primary-dark/40"></div>
  </div>

  <div class="relative z-10 mx-auto w-full max-w-container-wide px-5 py-28 md:px-8">
    <div class="max-w-2xl" data-aos="fade-up">
      <div class="mb-6 flex items-center gap-2.5">
        <span class="h-2.5 w-2.5 rounded-full gradient-bg"></span>
        <span class="text-sm font-medium tracking-wide text-white/80"><?php _e('TEG Ghana Limited', 'krativ'); ?></span>
      </div>

      <h1 class="text-4xl font-bold leading-[1.1] sm:text-5xl lg:text-6xl">
        <?php _e('Beautiful, elegant buildings', 'krativ'); ?>
        <span class="gradient-text"><?php _e('engineered in light gauge steel', 'krativ'); ?></span>
      </h1>

      <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/70">
        <?php _e('Design, production, and installation of load-bearing light gauge steel structures, roofing, and ceilings — built to international best practices across Ghana.', 'krativ'); ?>
      </p>

      <div class="mt-10 flex flex-wrap items-center gap-6">
        <a href="<?= esc_url(home_url('/services')) ?>"
           class="gradient-btn inline-flex items-center gap-2 rounded-full px-8 py-4 font-medium transition-opacity">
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

      <div class="mt-12 space-y-3">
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
</section>

<!-- ============================ STATS BAND ============================ -->
<?php
$stats = [
  ['13+', 'Years of Experience'],
  ['100%', 'Standards Conformity'],
  ['6', 'Core Building Systems'],
  ['Nationwide', 'Coverage'],
];
?>
<section class="bg-primary-navy py-14">
  <div class="mx-auto max-w-container-wide px-5 md:px-8">
    <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
      <?php foreach ($stats as $i => $stat): ?>
        <div class="text-center" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
          <div x-data="counter('<?= esc_attr($stat[0]) ?>')" x-intersect.once="run()" x-text="display"
               class="gradient-text text-4xl font-bold md:text-5xl"><?= esc_html($stat[0]) ?></div>
          <div class="mt-2 text-sm text-white/60"><?= esc_html($stat[1]) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================ ABOUT ============================ -->
<section class="bg-white">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-28">
    <div class="grid gap-14 lg:grid-cols-[0.9fr_2fr]">
      <div data-aos="fade-up">
        <div class="mb-4 flex items-center gap-2">
          <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
          <span class="text-sm font-medium tracking-wide text-muted"><?php _e('About Us', 'krativ'); ?></span>
        </div>
      </div>

      <div data-aos="fade-up" data-aos-delay="100">
        <p class="max-w-3xl text-2xl leading-[1.45] md:text-[2rem]">
          <span class="font-semibold text-primary-dark"><?php _e('For over 13 years, TEG Ghana has designed and produced load-bearing structures manufactured from light gauge steel.', 'krativ'); ?></span>
          <span class="text-muted"> <?php _e('We offer professional advice in architecture and structural engineering, delivering safe, elegant buildings at a competitive price and in full conformity with international design standards.', 'krativ'); ?></span>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ============================ WHY CHOOSE US ============================ -->
<section class="bg-primary-dark py-24 text-white md:py-28">
  <div class="mx-auto max-w-container-wide px-5 md:px-8">
    <div class="grid items-center gap-12 lg:grid-cols-2">
      <div class="relative" data-aos="fade-right">
        <img src="<?= esc_url($img['why']) ?>" alt="<?php esc_attr_e('Light gauge steel construction on site', 'krativ'); ?>"
             class="h-full w-full rounded-2xl object-cover" loading="lazy" />
      </div>

      <div data-aos="fade-left">
        <div class="mb-4 flex items-center gap-2">
          <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
          <span class="text-sm font-medium tracking-wide text-white/60"><?php _e('Why Choose Us', 'krativ'); ?></span>
        </div>
        <h2 class="max-w-md text-3xl font-bold leading-tight md:text-4xl">
          <?php _e('Your trusted', 'krativ'); ?> <span class="gradient-text"><?php _e('light gauge steel partner', 'krativ'); ?></span>
        </h2>

        <div class="mt-8 space-y-4">
          <?php
          $reasons = [
            ['International Standards Conformity', 'Every structure is designed and built to international best practices and design-standard requirements.', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
            ['In-House Design &amp; Production', 'From architectural and structural design through manufacturing, light gauge steel is produced under one roof for full quality control.', 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
            ['Safety &amp; Value Engineering', 'Safe working conditions and disciplined cost management deliver competitive pricing without compromising structural integrity.', 'M13 10V3L4 14h7v7l9-11h-7z'],
          ];
          foreach ($reasons as $i => $reason): ?>
            <div class="flex gap-4 rounded-2xl bg-white p-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
              <div class="grid h-14 w-14 flex-shrink-0 place-items-center rounded-xl bg-accent-cyan/10 text-accent-cyan">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="<?= esc_attr($reason[2]) ?>" /></svg>
              </div>
              <div>
                <h3 class="text-lg font-bold text-primary-dark"><?= wp_kses($reason[0], []) ?></h3>
                <p class="mt-1.5 text-sm leading-relaxed text-muted"><?= wp_kses($reason[1], []) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================ PRODUCTS & SERVICES ============================ -->
<section class="bg-accent-teal/10">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-28">
    <div class="mx-auto max-w-2xl text-center" data-aos="fade-up">
      <div class="mb-4 flex items-center justify-center gap-2">
        <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
        <span class="text-sm font-medium tracking-wide text-muted"><?php _e('Products &amp; Services', 'krativ'); ?></span>
      </div>
      <h2 class="text-3xl font-bold leading-tight text-primary-dark md:text-4xl">
        <?php _e('Complete steel building', 'krativ'); ?> <span class="gradient-text"><?php _e('systems &amp; services', 'krativ'); ?></span>
      </h2>
      <p class="mt-4 text-muted">
        <?php _e('From structural design and manufacturing to roofing, ceilings, cost management, and training.', 'krativ'); ?>
      </p>
    </div>

    <?php
    $services = [
      ['Light Gauge Steel Structures', 'Load-bearing building structures manufactured from light gauge steel for residential and commercial projects.', 'https://images.unsplash.com/photo-1578996952317-c8126f6bfecf?w=800&q=80'],
      ['Roofing &amp; Waterproofing', 'Durable roofing sheets and waterproofing systems engineered for Ghana&rsquo;s climate.', 'https://images.unsplash.com/photo-1632150402203-2cc6c895aa14?w=800&q=80'],
      ['Force Ceiling Systems', 'Precision ceiling systems for a clean, elegant, and durable interior finish.', 'https://images.unsplash.com/photo-1618220179428-22790b461013?w=800&q=80'],
      ['Design Consultancy', 'Professional architecture and structural engineering advice tailored to each project.', 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=800&q=80'],
      ['Cost Management &amp; QS', 'Accurate cost planning and quantity surveying to keep every project on budget.', 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=800&q=80'],
      ['Training &amp; Development', 'Hands-on training in light gauge steel design, production, and installation best practices.', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80'],
    ];
    ?>
    <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($services as $i => $s): ?>
        <article class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                 data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
          <div class="relative h-48 overflow-hidden">
            <img src="<?= esc_url($s[2]) ?>" alt="" class="h-full w-full object-cover transition-transform duration-[600ms] ease-out group-hover:scale-105" loading="lazy" />
          </div>
          <div class="flex flex-1 flex-col p-7">
            <h3 class="text-xl font-bold text-primary-dark"><?= wp_kses($s[0], []) ?></h3>
            <p class="mt-3 flex-1 text-sm leading-relaxed text-muted"><?= wp_kses($s[1], []) ?></p>
            <a href="<?= esc_url(home_url('/services')) ?>" class="mt-6 inline-flex items-center gap-2 font-semibold text-accent-cyan transition-colors hover:text-accent-hover">
              <?php _e('Learn more', 'krativ'); ?>
              <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================ STANDARDS & COMPLIANCE ============================ -->
<section class="bg-white">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-28">
    <div class="mx-auto max-w-2xl text-center" data-aos="fade-up">
      <div class="mb-4 flex items-center justify-center gap-2">
        <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
        <span class="text-sm font-medium tracking-wide text-muted"><?php _e('Standards &amp; Compliance', 'krativ'); ?></span>
      </div>
      <h2 class="text-3xl font-bold leading-tight text-primary-dark md:text-4xl">
        <?= esc_html(get_field('standards_heading', 'option') ?: __('Designed to recognised standards', 'krativ')) ?>
      </h2>
      <p class="mt-4 text-muted">
        <?= esc_html(get_field('standards_description', 'option') ?: __('We design our structures in accordance with Ghana Standards Authority specifications and international cold-formed steel standards.', 'krativ')) ?>
      </p>
    </div>

    <?php $standards = get_field('standards', 'option'); ?>
    <?php if (!empty($standards)): ?>
      <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($standards as $i => $s): ?>
          <article class="flex flex-col rounded-2xl border border-line bg-white p-8 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                   data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 100 ?>">
            <div class="flex h-16 items-center">
              <?php if (!empty($s['logo'])): ?>
                <img src="<?= esc_url($s['logo']) ?>" alt="<?= esc_attr($s['name']) ?> logo" class="max-h-14 w-auto max-w-[150px] object-contain" loading="lazy">
              <?php endif; ?>
            </div>
            <h3 class="mt-8 text-base font-bold text-primary-dark"><?= esc_html($s['name']) ?></h3>
            <?php if (!empty($s['code'])): ?>
              <p class="mt-1 text-sm text-accent-cyan"><?= esc_html($s['code']) ?></p>
            <?php endif; ?>
            <?php if (!empty($s['description'])): ?>
              <p class="mt-3 text-sm leading-relaxed text-muted"><?= wp_kses_post($s['description']) ?></p>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ============================ TESTIMONIALS ============================ -->
<section class="bg-accent-teal/10">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-28">
    <div class="mx-auto max-w-2xl text-center" data-aos="fade-up">
      <div class="mb-4 flex items-center justify-center gap-2">
        <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
        <span class="text-sm font-medium tracking-wide text-muted"><?php _e('Testimonials', 'krativ'); ?></span>
      </div>
      <h2 class="text-3xl font-bold leading-tight text-primary-dark md:text-4xl">
        <?php _e('Trusted by clients', 'krativ'); ?> <span class="gradient-text"><?php _e('across Ghana', 'krativ'); ?></span>
      </h2>
    </div>

    <div class="mt-14 grid items-stretch gap-8 lg:grid-cols-3">
      <?php
      $quotes = [
        ['TEG delivered our steel structure ahead of schedule and to exact specification. The finish speaks for itself.', 'Kwabena Mensah', 'Residential Developer'],
        ['Professional from design through installation. Their standards conformity gave us total confidence on a commercial build.', 'Ama Boateng', 'Project Manager'],
      ];
      $render = function ($q, $delay) {
        ?>
        <article class="flex flex-col justify-between rounded-2xl bg-white p-8 shadow-sm" data-aos="fade-up" data-aos-delay="<?= (int) $delay ?>">
          <p class="text-base leading-relaxed text-primary-dark/80"><?= esc_html($q[0]) ?></p>
          <div class="mt-8 flex items-center gap-3 border-t border-line pt-6">
            <span class="grid h-11 w-11 place-items-center rounded-full gradient-bg text-sm font-bold text-white"><?= esc_html(substr($q[1], 0, 1)) ?></span>
            <div>
              <div class="text-sm font-bold text-primary-dark"><?= esc_html($q[1]) ?></div>
              <div class="text-sm text-muted"><?= esc_html($q[2]) ?></div>
            </div>
          </div>
        </article>
        <?php
      };
      $render($quotes[0], 0);
      ?>
      <div class="relative min-h-[300px] overflow-hidden rounded-2xl" data-aos="zoom-in" data-aos-delay="100">
        <img src="<?= esc_url($img['testimonial1']) ?>" alt="<?php esc_attr_e('Completed light gauge steel building', 'krativ'); ?>"
             class="absolute inset-0 h-full w-full object-cover" loading="lazy" />
      </div>
      <?php $render($quotes[1], 200); ?>
    </div>
  </div>
</section>

<!-- ============================ CTA ============================ -->
<section class="bg-white">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8">
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-accent-cyan to-accent-teal" data-aos="zoom-in">
      <div class="grid items-center gap-8 lg:grid-cols-2">
        <div class="p-10 md:p-14">
          <h2 class="text-3xl font-bold leading-tight text-white md:text-4xl">
            <?php _e('Ready to build in light gauge steel?', 'krativ'); ?>
          </h2>
          <p class="mt-5 max-w-md leading-relaxed text-white/85">
            <?php _e('Partner with TEG Ghana for design, production, and installation that meets international best practices and design standards.', 'krativ'); ?>
          </p>
          <a href="<?= esc_url(home_url('/contact')) ?>"
             class="mt-8 inline-flex items-center gap-2 rounded-full bg-white px-8 py-4 font-semibold text-primary-dark transition-transform hover:-translate-y-0.5">
            <?php _e('Request a Quote', 'krativ'); ?>
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
          </a>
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
