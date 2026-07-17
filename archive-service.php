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
          <article class="group flex flex-col rounded-sm border border-line bg-paper p-8 transition-colors hover:border-accent/60">
            <span class="grid h-12 w-12 place-items-center rounded-sm border border-line text-accent">
              <?php if ($icon): ?>
                <?= wp_get_attachment_image($icon, 'square', false, ['class' => 'h-5 w-5']) ?>
              <?php else: ?>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M3 12h18" /></svg>
              <?php endif; ?>
            </span>
            <h2 class="mt-16 text-lg font-medium text-ink">
              <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0"><?php the_title(); ?></a>
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-muted"><?= esc_html(get_the_excerpt()) ?></p>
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
