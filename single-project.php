<?php
/**
 * Single project (project CPT). Text content + image gallery grid with lightbox.
 */
get_header();

while (have_posts()): the_post();
  $client            = get_field('client');
  $location          = get_field('location');
  $completion_date   = get_field('completion_date');
  $project_type      = get_field('project_type');
  $services_provided = get_field('services_provided');
  $gallery           = get_field('gallery');
?>
  <article <?php post_class(); ?>>

    <!-- Hero -->
    <section class="relative overflow-hidden bg-navy text-white">
      <?php if (has_post_thumbnail()): ?>
        <?php the_post_thumbnail('full', ['class' => 'absolute inset-0 h-full w-full object-cover', 'loading' => 'eager', 'alt' => '']); ?>
      <?php endif; ?>
      <div class="absolute inset-0 bg-gradient-to-t from-navy via-navy/85 to-navy/50"></div>

      <div class="relative z-10 mx-auto max-w-container-wide px-5 pb-16 pt-28 md:px-8 md:pb-20 md:pt-36">
        <a href="<?= esc_url(get_post_type_archive_link('project')) ?>"
           class="inline-flex items-center gap-2 text-sm font-medium text-white/80 transition-colors hover:text-white">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
          <?php _e('All Projects', 'krativ'); ?>
        </a>
        <h1 class="mt-6 max-w-3xl text-4xl font-bold leading-tight md:text-6xl"><?php the_title(); ?></h1>
        <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-2 text-white/80">
          <?php if ($project_type): ?><span class="font-medium"><?= esc_html($project_type) ?></span><?php endif; ?>
          <?php if ($location): ?>
            <span class="flex items-center gap-1.5">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
              <?= esc_html($location) ?>
            </span>
          <?php endif; ?>
          <?php if ($completion_date): ?><span><?= esc_html($completion_date) ?></span><?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Body -->
    <section class="bg-paper">
      <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-24">
        <div class="grid gap-12 lg:grid-cols-3">

          <div class="lg:col-span-2">
            <div class="entry-content max-w-none"><?php the_content(); ?></div>

            <?php if (!empty($gallery)): ?>
              <div class="mt-14" x-data="{ open: false, src: '' }" data-aos="fade-up">
                <h2 class="text-2xl font-bold text-primary-dark"><?php _e('Project Gallery', 'krativ'); ?></h2>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                  <?php foreach ($gallery as $item):
                    $id = is_array($item) ? ($item['image'] ?? 0) : $item;
                    if (!$id) continue;
                    $full = wp_get_attachment_image_url($id, 'full');
                  ?>
                    <button type="button" @click="open = true; src = '<?= esc_url($full) ?>'"
                            class="group block overflow-hidden rounded-xl">
                      <?= wp_get_attachment_image($id, 'large', false, ['class' => 'h-64 w-full object-cover transition-transform duration-500 group-hover:scale-105', 'alt' => '']) ?>
                    </button>
                  <?php endforeach; ?>
                </div>

                <!-- Lightbox -->
                <div x-show="open" x-cloak x-transition.opacity
                     @click="open = false" @keydown.escape.window="open = false"
                     class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4">
                  <img :src="src" alt="" class="max-h-[90vh] max-w-full rounded-lg object-contain" @click.stop />
                  <button type="button" @click="open = false" aria-label="<?php esc_attr_e('Close', 'krativ'); ?>"
                          class="absolute right-5 top-5 grid h-11 w-11 place-items-center rounded-full bg-white/15 text-white transition-colors hover:bg-white/25">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" /></svg>
                  </button>
                </div>
              </div>
            <?php endif; ?>
          </div>

          <!-- Details sidebar -->
          <aside class="lg:col-span-1">
            <div class="sticky top-28 space-y-6 rounded-2xl border border-line bg-white p-8 shadow-sm">
              <h2 class="text-lg font-bold text-primary-dark"><?php _e('Project Details', 'krativ'); ?></h2>

              <?php
              $meta = [
                [__('Client', 'krativ'), $client],
                [__('Location', 'krativ'), $location],
                [__('Completed', 'krativ'), $completion_date],
                [__('Project Type', 'krativ'), $project_type],
              ];
              foreach ($meta as [$label, $value]):
                if (!$value) continue; ?>
                <div class="border-t border-line pt-4">
                  <h3 class="text-sm font-semibold text-muted"><?= esc_html($label) ?></h3>
                  <p class="mt-1 font-semibold text-primary-dark"><?= esc_html($value) ?></p>
                </div>
              <?php endforeach; ?>

              <?php if (!empty($services_provided)): ?>
                <div class="border-t border-line pt-4">
                  <h3 class="text-sm font-semibold text-muted"><?php _e('Services Provided', 'krativ'); ?></h3>
                  <ul class="mt-2 space-y-1.5">
                    <?php foreach ($services_provided as $service): ?>
                      <li class="flex items-start gap-2 text-sm text-ink">
                        <span class="mt-1.5 h-1.5 w-1.5 flex-shrink-0 rounded-full bg-accent"></span>
                        <?= esc_html(is_array($service) ? ($service['service_name'] ?? '') : $service) ?>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>

              <a href="<?= esc_url(home_url('/contact')) ?>"
                 class="gradient-btn mt-2 inline-flex w-full items-center justify-center gap-2 rounded-full px-6 py-3 font-medium transition-opacity">
                <?php _e('Start a Project', 'krativ'); ?>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
              </a>
            </div>
          </aside>

        </div>
      </div>
    </section>
  </article>
<?php
endwhile;

get_footer();
