<?php
/**
 * Front page — BUMI mining landing.
 *
 * Static marketing layout. Uses free Unsplash imagery (swap for uploads any time).
 */

$img = [
  'hero'         => 'https://images.unsplash.com/photo-1615811361523-6bd03d7748e7?w=2000&q=80',
  'why'          => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=1400&q=80',
  'testimonial1' => 'https://images.unsplash.com/photo-1516214104703-d870798883c5?w=1000&q=80',
  'testimonial2' => 'https://images.unsplash.com/photo-1611273426858-450d8e3c9fce?w=1000&q=80',
  'cta'          => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=2000&q=80',
];

get_header();
?>

<!-- ============================ HERO ============================ -->
<section class="relative flex min-h-screen flex-col overflow-hidden bg-ink text-paper">
  <img src="<?= esc_url($img['hero']) ?>" alt=""
       class="absolute inset-0 h-full w-full object-cover opacity-70" loading="eager" />
  <div class="absolute inset-0 bg-gradient-to-b from-ink/70 via-ink/30 to-ink/90"></div>

  <div class="relative z-10 mx-auto flex w-full max-w-container-wide flex-1 flex-col px-5 pb-12 pt-32 md:px-8 md:pb-16 md:pt-40">
    <h1 class="max-w-4xl text-[2.75rem] font-light leading-[1.05] tracking-tight sm:text-6xl lg:text-[5rem]">
      <?php _e('Promoting Sustainable and Responsible Mining Practices', 'krativ'); ?>
    </h1>

    <div class="mt-auto flex flex-col gap-8 pt-16 md:flex-row md:items-end md:justify-between">
      <a href="<?= esc_url(home_url('/services')) ?>"
         class="inline-flex w-fit items-center gap-2 rounded-md bg-paper px-7 py-4 font-mono text-[11px] uppercase tracking-[0.2em] text-ink transition-colors hover:bg-white">
        <?php _e('Explore Operations', 'krativ'); ?><span aria-hidden="true">&#8599;</span>
      </a>
      <p class="max-w-md text-sm leading-relaxed text-paper/75 md:text-right">
        <?php _e('Complete mining solutions focused on safety, efficiency, and environmental care — ensuring sustainable, responsible operations that respect ecology and community health.', 'krativ'); ?>
      </p>
    </div>
  </div>
</section>

<!-- ============================ ABOUT + STATS ============================ -->
<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="grid gap-14 lg:grid-cols-[0.9fr_2fr]">
      <p class="font-mono text-[11px] uppercase tracking-[0.25em] text-muted"><?php _e('About Us', 'krativ'); ?></p>

      <div>
        <p class="max-w-3xl text-2xl leading-[1.45] tracking-tight md:text-[2rem]">
          <span class="text-ink"><?php _e('We are a trusted mining partner delivering integrated solutions across exploration, extraction, and environmental management.', 'krativ'); ?></span>
          <span class="text-muted"> <?php _e('With a strong commitment to safety and sustainability, we help maximize resource value while minimizing environmental impact.', 'krativ'); ?></span>
        </p>

        <dl class="mt-16 space-y-0">
          <?php
          $stats = [
            ['Industry Experience', '30+ Years'],
            ['Active Mining Operations', '25+ Sites'],
            ['Annual Production Capacity', '10M+ Tons'],
            ['Safety Compliance Rate', '98%'],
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
<section class="bg-ink text-paper">
  <div class="grid lg:grid-cols-2">
    <div class="flex flex-col justify-center px-5 py-20 md:px-8 md:py-24 lg:pl-[max(2rem,calc((100vw-1360px)/2+2rem))]">
      <p class="font-mono text-[11px] uppercase tracking-[0.25em] text-paper/40"><?php _e('Why Choose Us', 'krativ'); ?></p>
      <h2 class="mt-6 max-w-md text-3xl font-light leading-[1.15] tracking-tight md:text-[2.75rem]">
        <?php _e('Why Choose Us Your Trusted Mining Partner', 'krativ'); ?>
      </h2>

      <div class="mt-12 max-w-lg">
        <?php
        $reasons = [
          ['Proven Industry Expertise', 'Decades of hands-on experience across diverse mining operations, delivering consistent and measurable results.'],
          ['Advanced Mining Technology', 'Utilizing data-driven systems, automation, and real-time monitoring to optimize productivity and efficiency.'],
          ['Safety-First Culture', 'Strict adherence to international safety standards, ensuring zero-harm operations across all project sites.'],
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
      <img src="<?= esc_url($img['why']) ?>" alt="<?php esc_attr_e('Open-pit mining operation in the mountains', 'krativ'); ?>"
           class="absolute inset-0 h-full w-full object-cover" loading="lazy" />
    </div>
  </div>
</section>

<!-- ============================ SERVICES ============================ -->
<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div>
        <p class="font-mono text-[11px] uppercase tracking-[0.25em] text-muted"><?php _e('Our Services', 'krativ'); ?></p>
        <h2 class="mt-6 max-w-xl text-3xl font-light leading-[1.15] tracking-tight text-ink md:text-[2.75rem]">
          <?php _e('Comprehensive Mining Value Chain Overview', 'krativ'); ?>
        </h2>
      </div>
      <p class="max-w-sm text-sm leading-relaxed text-muted">
        <?php _e('We provide efficient, safe, and sustainable mining solutions from exploration through production and environmental management.', 'krativ'); ?>
      </p>
    </div>

    <?php
    $services = [
      ['Exploration & Survey', 'Geological mapping, resource estimation, and feasibility studies to identify high-potential mining sites.', 'M4 20l6-14 5 8 3-5 2 11', 'lg:col-start-2 lg:row-start-1'],
      ['Mine Planning & Development', 'Strategic mine design, infrastructure planning, and operational setup to ensure efficient project execution.', 'M3 21V8l9-5 9 5v13M9 21v-6h6v6', 'lg:col-start-3 lg:row-start-1'],
      ['Equipment & Fleet Management', 'Maintenance, monitoring, and optimization of heavy machinery to maximize uptime and productivity.', 'M3 16h13v-5l4 2v3h1M6.5 19a1.5 1.5 0 100-3 1.5 1.5 0 000 3zm11 0a1.5 1.5 0 100-3 1.5 1.5 0 000 3z', 'lg:col-start-1 lg:row-start-2'],
      ['Environmental Management', 'Sustainable mining practices, land rehabilitation, and regulatory compliance to minimize environmental impact.', 'M12 3c4 4 6 7 6 10a6 6 0 11-12 0c0-3 2-6 6-10z', 'lg:col-start-2 lg:row-start-2'],
      ['Environmental & Sustainability', 'Responsible mining and resource development through environmental protection and stewardship programs.', 'M12 21c5-2 8-6 8-11V5l-8-2-8 2v5c0 5 3 9 8 11z', 'lg:col-start-3 lg:row-start-3'],
    ];
    ?>
    <div class="mt-20 grid gap-6 lg:grid-cols-3 lg:grid-rows-3">
      <?php foreach ($services as $s): ?>
        <article class="flex flex-col rounded-sm border border-line bg-paper p-8 transition-colors hover:border-ink/40 <?= esc_attr($s[3]) ?>">
          <span class="grid h-12 w-12 place-items-center rounded-sm border border-line text-accent">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
              <path stroke-linecap="round" stroke-linejoin="round" d="<?= esc_attr($s[2]) ?>" />
            </svg>
          </span>
          <h3 class="mt-24 text-lg font-medium text-ink"><?= esc_html($s[0]) ?></h3>
          <p class="mt-3 text-sm leading-relaxed text-muted"><?= esc_html($s[1]) ?></p>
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
        <p class="font-mono text-[11px] uppercase tracking-[0.25em] text-muted"><?php _e('Testimonial', 'krativ'); ?></p>
        <h2 class="mt-6 max-w-xl text-3xl font-light leading-[1.15] tracking-tight text-ink md:text-[2.75rem]">
          <?php _e('Trusted by Industry Partners', 'krativ'); ?>
        </h2>
      </div>
      <p class="max-w-sm text-sm leading-relaxed text-muted">
        <?php _e('We build long-term partnerships by delivering consistent performance, safety, and operational excellence across every project.', 'krativ'); ?>
      </p>
    </div>

    <div class="mt-16 grid items-stretch gap-6 lg:grid-cols-3">
      <?php
      $quotes = [
        ['A dependable partner, their team ensures timely delivery with strict discipline, prioritizing safety and efficiency in all operations.', 'Project Director', 'Global Mining Company'],
        ['A reliable partner, their team guarantees on-time delivery, maintaining strict discipline while prioritizing safety and efficiency throughout every operation.', 'CO-Founder', 'Global Mining Company'],
      ];
      $render = function ($q) {
        ?>
        <article class="flex flex-col justify-between rounded-sm border border-line bg-paper p-8">
          <p class="text-base leading-relaxed text-ink/80"><?= esc_html($q[0]) ?></p>
          <div class="mt-10 flex items-center gap-3 border-t border-line pt-6">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-ink font-mono text-xs text-paper"><?= esc_html(substr($q[1], 0, 1)) ?></span>
            <div>
              <div class="text-sm font-medium text-ink"><?= esc_html($q[1]) ?></div>
              <div class="font-mono text-[11px] uppercase tracking-wider text-muted"><?= esc_html($q[2]) ?></div>
            </div>
          </div>
        </article>
        <?php
      };
      $render($quotes[0]);
      ?>
      <div class="relative min-h-[300px] overflow-hidden rounded-sm">
        <img src="<?= esc_url($img['testimonial1']) ?>" alt="<?php esc_attr_e('Mining site operations', 'krativ'); ?>"
             class="absolute inset-0 h-full w-full object-cover" loading="lazy" />
      </div>
      <?php $render($quotes[1]); ?>
    </div>
  </div>
</section>

<!-- ============================ CTA ============================ -->
<section class="relative overflow-hidden bg-ink">
  <img src="<?= esc_url($img['cta']) ?>" alt=""
       class="absolute inset-0 h-full w-full object-cover opacity-45" loading="lazy" />
  <div class="absolute inset-0 bg-gradient-to-b from-ink/60 to-ink/85"></div>

  <div class="relative z-10 mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="mx-auto max-w-2xl rounded-sm bg-paper px-8 py-16 text-center md:px-16">
      <h2 class="text-3xl font-light leading-[1.15] tracking-tight text-ink md:text-[2.75rem]">
        <?php _e('Ready to Optimize Your Mining Operations?', 'krativ'); ?>
      </h2>
      <p class="mx-auto mt-5 max-w-md text-sm leading-relaxed text-muted">
        <?php _e('Partner with us to deliver safer, more efficient, and sustainable mining solutions tailored to your project needs.', 'krativ'); ?>
      </p>
      <a href="<?= esc_url(home_url('/contact')) ?>"
         class="mt-10 inline-flex items-center gap-2 rounded-md bg-ink px-7 py-4 font-mono text-[11px] uppercase tracking-[0.2em] text-paper transition-colors hover:bg-ink-soft">
        <?php _e('Explore Operations', 'krativ'); ?><span aria-hidden="true">&#8599;</span>
      </a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
