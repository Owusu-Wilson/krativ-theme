<?php
/**
 * Template Name: Single Project
 */

get_header();

while (have_posts()): the_post();

  $client = get_field('client');
  $location = get_field('location');
  $completion_date = get_field('completion_date');
  $project_type = get_field('project_type');
  $services_provided = get_field('services_provided');
  $gallery = get_field('gallery');
  ?>

  <article <?php post_class(); ?>>
    <?php if (has_post_thumbnail()): ?>
      <div class="relative h-[50vh] min-h-[400px] overflow-hidden md:h-[70vh]">
        <?php the_post_thumbnail('hero', ['class' => 'h-full w-full object-cover']); ?>
        <div class="absolute inset-0 bg-gradient-to-t from-brand-navy/80 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-8 md:p-16">
          <div class="mx-auto max-w-container-default">
            <h1 class="text-4xl font-bold text-white md:text-6xl"><?php the_title(); ?></h1>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="bg-brand-navy px-4 py-20">
        <div class="mx-auto max-w-container-default">
          <h1 class="text-4xl font-bold text-white md:text-6xl"><?php the_title(); ?></h1>
        </div>
      </div>
    <?php endif; ?>

    <div class="mx-auto max-w-container-default px-4 py-section">
      <div class="grid gap-12 lg:grid-cols-3">
        <div class="lg:col-span-2">
          <div class="prose prose-lg max-w-none">
            <?php the_content(); ?>
          </div>

          <?php if (!empty($gallery)): ?>
            <div class="mt-12 grid gap-4 sm:grid-cols-2">
              <?php foreach ($gallery as $image): ?>
                <div class="overflow-hidden rounded-xl">
                  <?= wp_get_attachment_image($image['image'], 'wide', false, ['class' => 'w-full h-64 object-cover transition-transform duration-500 hover:scale-105']); ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <aside class="lg:col-span-1">
          <div class="sticky top-28 space-y-6 rounded-xl bg-brand-light-gray p-8">
            <?php if ($client): ?>
              <div>
                <h4 class="text-xs font-semibold text-brand-charcoal/40"><?php _e('Client', 'krativ'); ?></h4>
                <p class="mt-1 font-semibold text-brand-charcoal"><?= esc_html($client); ?></p>
              </div>
            <?php endif; ?>

            <?php if ($location): ?>
              <div>
                <h4 class="text-xs font-semibold text-brand-charcoal/40"><?php _e('Location', 'krativ'); ?></h4>
                <p class="mt-1 font-semibold text-brand-charcoal"><?= esc_html($location); ?></p>
              </div>
            <?php endif; ?>

            <?php if ($completion_date): ?>
              <div>
                <h4 class="text-xs font-semibold text-brand-charcoal/40"><?php _e('Completed', 'krativ'); ?></h4>
                <p class="mt-1 font-semibold text-brand-charcoal"><?= esc_html($completion_date); ?></p>
              </div>
            <?php endif; ?>

            <?php if ($project_type): ?>
              <div>
                <h4 class="text-xs font-semibold text-brand-charcoal/40"><?php _e('Project Type', 'krativ'); ?></h4>
                <p class="mt-1 font-semibold text-brand-charcoal"><?= esc_html($project_type); ?></p>
              </div>
            <?php endif; ?>

            <?php if (!empty($services_provided)): ?>
              <div>
                <h4 class="text-xs font-semibold text-brand-charcoal/40"><?php _e('Services', 'krativ'); ?></h4>
                <ul class="mt-2 space-y-1">
                  <?php foreach ($services_provided as $service): ?>
                    <li class="text-sm text-brand-charcoal/70">&bullet; <?= esc_html($service['service_name'] ?? $service); ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
          </div>
        </aside>
      </div>
    </div>
  </article>

<?php
endwhile;

get_footer();
