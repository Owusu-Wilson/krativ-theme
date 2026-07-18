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
<section class="relative flex min-h-screen flex-col overflow-hidden bg-navy text-paper">
  <div class="absolute inset-0">
    <img src="<?= esc_url($img['hero']) ?>" alt=""
         class="h-full w-full object-cover opacity-40" loading="eager" />
  </div>
  <div class="absolute inset-0 bg-gradient-to-b from-navy/60 to-navy"></div>

  <div class="relative z-10 mx-auto flex w-full max-w-container-wide flex-1 flex-col px-5 pb-12 pt-32 md:px-8 md:pb-16 md:pt-40">
    <p class="mb-6 text-sm font-semibold text-accent"><?php _e('TEG Ghana Limited', 'krativ'); ?></p>
    <h1 class="max-w-4xl text-[2.75rem] font-light leading-[1.05] tracking-tight sm:text-6xl lg:text-[4.75rem]">
      <?php _e('Beautiful, elegant buildings engineered in light gauge steel', 'krativ'); ?>
    </h1>

    <div class="mt-10 flex">
      <a href="<?= esc_url(home_url('/services')) ?>"
         class="inline-flex w-fit items-center gap-2 rounded-md bg-accent px-7 py-4 text-sm font-semibold text-white transition-colors hover:bg-accent-hover">
        <?php _e('Explore Our Systems', 'krativ'); ?><span aria-hidden="true">&#8599;</span>
      </a>
    </div>

    <div class="mt-auto flex">
      <p class="max-w-md text-sm leading-relaxed text-paper/75">
        <?php _e('Design, production, and installation of load-bearing light gauge steel structures, roofing, and ceilings — built to international best practices across Ghana.', 'krativ'); ?>
      </p>
    </div>
  </div>
</section>

<!-- ============================ ABOUT + STATS ============================ -->
<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="grid gap-14 lg:grid-cols-[0.9fr_2fr]">
      <p class="text-sm font-semibold text-accent"><?php _e('About Us', 'krativ'); ?></p>

      <div>
        <p class="max-w-3xl text-2xl leading-[1.45] tracking-tight md:text-[2rem]">
          <span class="text-ink"><?php _e('For over 13 years, TEG Ghana has designed and produced load-bearing structures manufactured from light gauge steel.', 'krativ'); ?></span>
          <span class="text-muted"> <?php _e('We offer professional advice in architecture and structural engineering, delivering safe, elegant buildings at a competitive price and in full conformity with international design standards.', 'krativ'); ?></span>
        </p>

        <dl class="mt-16 space-y-0">
          <?php
          $stats = [
            ['Years of Experience', '13+'],
            ['Standards Conformity', '100%'],
            ['Core Building Systems', '6'],
            ['Coverage', 'Nationwide'],
          ];
          foreach ($stats as $stat): ?>
            <div class="flex items-center justify-between gap-6 border-t border-line py-6 last:border-b">
              <dt class="text-sm text-muted"><?= esc_html($stat[0]) ?></dt>
              <dd class="text-3xl font-medium tracking-tight text-ink md:text-4xl"><?= esc_html($stat[1]) ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
      </div>
    </div>
  </div>
</section>

<!-- ============================ WHY CHOOSE US ============================ -->
<section class="bg-navy text-paper">
  <div class="grid lg:grid-cols-2">
    <div class="flex flex-col justify-center px-5 py-20 md:px-8 md:py-24 lg:pl-[max(2rem,calc((100vw-1360px)/2+2rem))]">
      <p class="text-sm font-semibold text-accent"><?php _e('Why Choose Us', 'krativ'); ?></p>
      <h2 class="mt-6 max-w-md text-3xl font-light leading-[1.15] tracking-tight md:text-[2.75rem]">
        <?php _e('Your trusted light gauge steel partner', 'krativ'); ?>
      </h2>

      <div class="mt-12 max-w-lg">
        <?php
        $reasons = [
          ['International Standards Conformity', 'Every structure is designed and built to international best practices and design-standard requirements.'],
          ['In-House Design & Production', 'From architectural and structural design through manufacturing, light gauge steel is produced under one roof for full quality control.'],
          ['Safety & Value Engineering', 'Safe working conditions and disciplined cost management deliver competitive pricing without compromising structural integrity.'],
        ];
        foreach ($reasons as $reason): ?>
          <div class="border-t border-dashed border-paper/20 py-7 first:border-t-0 first:pt-0">
            <h3 class="text-lg font-medium"><?= esc_html($reason[0]) ?></h3>
            <p class="mt-2 text-sm leading-relaxed text-paper/55"><?= esc_html($reason[1]) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="relative min-h-[360px] lg:min-h-full">
      <img src="<?= esc_url($img['why']) ?>" alt="<?php esc_attr_e('Light gauge steel construction on site', 'krativ'); ?>"
           class="absolute inset-0 h-full w-full object-cover" loading="lazy" />
    </div>
  </div>
</section>

<!-- ============================ STANDARDS & COMPLIANCE ============================ -->
<section class="bg-paper-soft">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-28">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div>
        <p class="text-sm font-semibold text-accent"><?php _e('Standards & Compliance', 'krativ'); ?></p>
        <h2 class="mt-6 max-w-xl text-3xl font-light leading-[1.15] tracking-tight text-ink md:text-[2.75rem]">
          <?= esc_html(get_field('standards_heading', 'option') ?: __('Designed to recognised standards', 'krativ')) ?>
        </h2>
      </div>
      <p class="max-w-md text-sm leading-relaxed text-muted">
        <?= esc_html(get_field('standards_description', 'option') ?: __('We design our structures in accordance with Ghana Standards Authority specifications and international cold-formed steel standards.', 'krativ')) ?>
      </p>
    </div>

    <?php $standards = get_field('standards', 'option'); ?>
    <?php if (!empty($standards)): ?>
      <div class="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($standards as $s): ?>
          <article class="flex flex-col rounded-sm border border-line bg-white p-8">
            <div class="flex h-16 items-center">
              <?php if (!empty($s['logo'])): ?>
                <img src="<?= esc_url($s['logo']) ?>" alt="<?= esc_attr($s['name']) ?> logo" class="max-h-14 w-auto max-w-[150px] object-contain" loading="lazy">
              <?php endif; ?>
            </div>
            <h3 class="mt-8 text-base font-medium text-ink"><?= esc_html($s['name']) ?></h3>
            <?php if (!empty($s['code'])): ?>
              <p class="mt-1 text-sm text-accent"><?= esc_html($s['code']) ?></p>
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

<!-- ============================ PRODUCTS & SERVICES ============================ -->
<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div>
        <p class="text-sm font-semibold text-accent"><?php _e('Products & Services', 'krativ'); ?></p>
        <h2 class="mt-6 max-w-xl text-3xl font-light leading-[1.15] tracking-tight text-ink md:text-[2.75rem]">
          <?php _e('Products, systems &amp; professional services', 'krativ'); ?>
        </h2>
      </div>
      <p class="max-w-sm text-sm leading-relaxed text-muted">
        <?php _e('A complete offering — from structural design and manufacturing to roofing, ceilings, cost management, and training.', 'krativ'); ?>
      </p>
    </div>

    <?php
    $services = [
      ['Light Gauge Steel Structures', 'Load-bearing building structures manufactured from light gauge steel for residential and commercial projects.', 'M3 21V8l9-5 9 5v13M9 21v-6h6v6', 'https://images.unsplash.com/photo-1578996952317-c8126f6bfecf?w=800&q=80'],
      ['Roofing & Waterproofing', 'Durable roofing sheets and waterproofing systems engineered for Ghana&rsquo;s climate.', 'M3 12l9-8 9 8M5 10v10h14V10', 'https://images.unsplash.com/photo-1632150402203-2cc6c895aa14?w=800&q=80'],
      ['Force Ceiling Systems', 'Precision ceiling systems for a clean, elegant, and durable interior finish.', 'M4 6h16M4 10h16M4 14h16M4 18h16', 'https://images.unsplash.com/photo-1618220179428-22790b461013?w=800&q=80'],
      ['Design Consultancy', 'Professional architecture and structural engineering advice tailored to each project.', 'M12 3l9 6-9 6-9-6 9-6zm0 12l9-6M3 9l9 6', 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=800&q=80'],
      ['Cost Management & QS', 'Accurate cost planning and quantity surveying to keep every project on budget.', 'M7 7h10v10H7zM10 3v4M14 3v4M10 17v4M14 17v4', 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=800&q=80'],
    ];
    ?>
    <div class="mt-20 grid gap-6 sm:grid-cols-2 lg:grid-cols-6">
      <?php foreach ($services as $i => $s): ?>
        <?php $span = $i >= 3 ? 'lg:col-span-3' : 'lg:col-span-2'; ?>
        <article class="group relative flex min-h-[320px] flex-col justify-between overflow-hidden rounded-sm bg-navy p-8 shadow-card transition-all duration-300 hover:shadow-elevated lg:min-h-[360px] <?= esc_attr($span) ?>">
          <img src="<?= esc_url($s[3]) ?>" alt=""
               class="absolute inset-0 h-full w-full object-cover transition-transform duration-[600ms] ease-out group-hover:scale-105"
               loading="lazy" />
          <!-- Dark brand overlay: keeps the image readable while grounding text in white -->
          <div class="absolute inset-0 bg-gradient-to-t from-navy via-navy/70 to-navy/25"></div>
          <div class="absolute inset-0 bg-ink/10 transition-colors duration-300 group-hover:bg-ink/30"></div>

          <div class="relative z-10">
            <span class="grid h-12 w-12 place-items-center rounded-sm border border-white/25 bg-white/10 text-white backdrop-blur-sm transition-colors duration-300 group-hover:border-accent group-hover:bg-accent">
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                <path stroke-linecap="round" stroke-linejoin="round" d="<?= esc_attr($s[2]) ?>" />
              </svg>
            </span>
          </div>

          <div class="relative z-10 transition-transform duration-300 group-hover:-translate-y-1">
            <h3 class="text-lg font-medium text-white"><?= wp_kses($s[0], []) ?></h3>
            <span class="mt-3 block h-0.5 w-8 bg-accent transition-all duration-300 group-hover:w-16"></span>
            <p class="mt-4 text-sm leading-relaxed text-white/80"><?= wp_kses_post($s[1]) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================ TESTIMONIALS ============================ -->
<section class="bg-paper-soft">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div>
        <p class="text-sm font-semibold text-accent"><?php _e('Testimonials', 'krativ'); ?></p>
        <h2 class="mt-6 max-w-xl text-3xl font-light leading-[1.15] tracking-tight text-ink md:text-[2.75rem]">
          <?php _e('Trusted by clients across Ghana', 'krativ'); ?>
        </h2>
      </div>
      <p class="max-w-sm text-sm leading-relaxed text-muted">
        <?php _e('We build long-term relationships by delivering elegant, standards-compliant structures on time and on budget.', 'krativ'); ?>
      </p>
    </div>

    <div class="mt-16 grid items-stretch gap-6 lg:grid-cols-3">
      <?php
      $quotes = [
        ['TEG delivered our steel structure ahead of schedule and to exact specification. The finish speaks for itself.', 'Kwabena Mensah', 'Residential Developer'],
        ['Professional from design through installation. Their standards conformity gave us total confidence on a commercial build.', 'Ama Boateng', 'Project Manager'],
      ];
      $render = function ($q) {
        ?>
        <article class="flex flex-col justify-between rounded-sm border border-line bg-paper p-8">
          <p class="text-base leading-relaxed text-ink/80"><?= esc_html($q[0]) ?></p>
          <div class="mt-10 flex items-center gap-3 border-t border-line pt-6">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-accent font-mono text-xs text-white"><?= esc_html(substr($q[1], 0, 1)) ?></span>
            <div>
              <div class="text-sm font-medium text-ink"><?= esc_html($q[1]) ?></div>
              <div class="text-sm text-muted"><?= esc_html($q[2]) ?></div>
            </div>
          </div>
        </article>
        <?php
      };
      $render($quotes[0]);
      ?>
      <div class="relative min-h-[300px] overflow-hidden rounded-sm">
        <img src="<?= esc_url($img['testimonial1']) ?>" alt="<?php esc_attr_e('Completed light gauge steel building', 'krativ'); ?>"
             class="absolute inset-0 h-full w-full object-cover" loading="lazy" />
      </div>
      <?php $render($quotes[1]); ?>
    </div>
  </div>
</section>

<!-- ============================ CTA ============================ -->
<section class="relative overflow-hidden bg-navy">
  <img src="<?= esc_url($img['cta']) ?>" alt=""
       class="absolute inset-0 h-full w-full object-cover opacity-40" loading="lazy" />
  <div class="absolute inset-0 bg-gradient-to-b from-navy/65 to-navy/90"></div>

  <div class="relative z-10 mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="mx-auto max-w-2xl rounded-sm bg-paper px-8 py-16 text-center md:px-16">
      <h2 class="text-3xl font-light leading-[1.15] tracking-tight text-ink md:text-[2.75rem]">
        <?php _e('Ready to build in light gauge steel?', 'krativ'); ?>
      </h2>
      <p class="mx-auto mt-5 max-w-md text-sm leading-relaxed text-muted">
        <?php _e('Partner with TEG Ghana for design, production, and installation that meets international best practices and design standards.', 'krativ'); ?>
      </p>
      <a href="<?= esc_url(home_url('/contact')) ?>"
         class="mt-10 inline-flex items-center gap-2 rounded-md bg-accent px-7 py-4 text-sm font-semibold text-white transition-colors hover:bg-accent-hover">
        <?php _e('Request a Quote', 'krativ'); ?><span aria-hidden="true">&#8599;</span>
      </a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
