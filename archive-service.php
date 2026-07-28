<?php
/**
 * Services archive (service CPT, at /services). Falls back to TEG&rsquo;s core products
 * and services when no services have been published yet, so the page is never empty.
 */
get_header();

get_template_part('template-parts/page-hero', null, [
  'eyebrow'  => __('Products & Services', 'krativ'),
  'title'    => __('Products, systems & professional services', 'krativ'),
  'subtitle' => __('From structural design and light gauge steel manufacturing to roofing, ceilings, cost management, and training.', 'krativ'),
  'image'    => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=2000&q=80',
]);
?>

<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <?php if (have_posts()): ?>
      <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <?php while (have_posts()): the_post();
          $icon = get_field('icon'); ?>
          <article class="group relative flex min-h-[340px] flex-col justify-end overflow-hidden rounded-2xl bg-ink shadow-card transition-all duration-300 hover:-translate-y-1 hover:shadow-elevated">
            <?php if (has_post_thumbnail()): ?>
              <?php the_post_thumbnail('large', ['class' => 'absolute inset-0 h-full w-full object-cover transition-transform duration-[600ms] ease-out group-hover:scale-105', 'loading' => 'lazy', 'alt' => '']); ?>
            <?php endif; ?>
            <!-- Black overlay: keeps the image readable while grounding text in white -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/60 to-black/30"></div>
            <div class="absolute inset-0 bg-black/20 transition-colors duration-300 group-hover:bg-black/40"></div>

            <div class="relative z-10 p-8">
              <?php if ($icon): ?>
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl border border-white/25 bg-white/10 backdrop-blur-sm">
                  <?= wp_get_attachment_image($icon, 'square', false, ['class' => 'h-6 w-6 brightness-0 invert']) ?>
                </div>
              <?php endif; ?>
              <h2 class="text-xl font-bold text-white">
                <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0"><?php the_title(); ?></a>
              </h2>
              <div class="mt-3 text-sm leading-relaxed text-white/80"><?= esc_html(get_the_excerpt()) ?></div>
              <div class="mt-6 flex items-center gap-1 text-sm font-semibold text-white">
                <?php _e('Learn more', 'krativ'); ?>
                <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">&rarr;</span>
              </div>
            </div>
          </article>
        <?php endwhile; ?>
      </div>
      <?php the_posts_pagination(); ?>
    <?php else: ?>
      <?php
      $services = [
        ['Light Gauge Steel Structures', 'Load-bearing building structures manufactured from light gauge steel for residential and commercial projects.'],
        ['Roofing & Waterproofing', 'Durable roofing sheets and waterproofing systems engineered for Ghana’s climate.'],
        ['Force Ceiling Systems', 'Precision ceiling systems for a clean, elegant, and durable interior finish.'],
        ['Design Consultancy', 'Professional architecture and structural engineering advice tailored to each project.'],
        ['Cost Management & Quantity Surveying', 'Accurate cost planning and quantity surveying to keep every project on budget.'],
        ['TEG Training ORG', 'Professional training and certification in light gauge steel design and construction.'],
      ];
      ?>
      <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($services as $i => $s): ?>
          <article class="flex flex-col rounded-sm border border-line bg-paper p-8">
            <span class="font-mono text-xs text-accent"><?= sprintf('%02d', $i + 1) ?></span>
            <h2 class="mt-14 text-lg font-medium text-ink"><?= esc_html($s[0]) ?></h2>
            <p class="mt-3 text-sm leading-relaxed text-muted"><?= esc_html($s[1]) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
