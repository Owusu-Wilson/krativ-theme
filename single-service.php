<?php
/**
 * Single service (service CPT). Hero with featured image, description,
 * gallery grid (same style as the project page), benefits sidebar and CTA.
 */
get_header();

while (have_posts()): the_post();
  $current_id  = get_the_ID();
  $icon        = get_field('icon');
  $benefits    = get_field('benefits');
  $description = get_field('description');
  $gallery     = get_field('gallery');

  // Other services for sidebar — mirrors single-project.php Related Projects pattern, no images.
  $other_service_ids = [];
  $other_q = new WP_Query([
    'post_type'      => 'service',
    'post__not_in'   => [$current_id],
    'posts_per_page' => 4,
    'orderby'        => 'menu_order title',
    'order'          => 'ASC',
    'fields'         => 'ids',
    'no_found_rows'  => true,
  ]);
  $other_service_ids = $other_q->posts;
?>

  <article <?php post_class('service-single'); ?>>

    <!-- ==========================================
         HERO
         ========================================== -->
    <section class="relative overflow-hidden bg-accent text-white">
<?php if (has_post_thumbnail()): ?>
<?php the_post_thumbnail('full', ['class' => 'absolute inset-0 h-full w-full object-cover', 'loading' => 'eager', 'alt' => '']); ?>
<?php endif; ?>
      <div class="absolute inset-0 bg-gradient-to-t from-navy via-navy/85 to-navy/50"></div>

      <div class="relative z-10 mx-auto max-w-container-wide px-5 pb-16 pt-28 md:px-8 md:pb-20 md:pt-36">
<?php \Krativ\Helpers\Components::button([
'url'   => get_post_type_archive_link('service'),
'label' => __('All Services', 'krativ'),
'base'  => 'inline-flex items-center gap-2 font-medium transition-colors duration-300',
'size'  => 'clean',
'class' => 'text-sm text-white/80 hover:text-white',
'icon'  => 'arrow-left',
        ]); ?>
        <div class="mt-6 flex items-center gap-4">
          <?php if ($icon): ?>
            <?= wp_get_attachment_image($icon, 'thumbnail', false, ['class' => 'h-14 w-14 object-contain', 'alt' => '']); ?>
          <?php endif; ?>
          <h1 class="max-w-3xl text-4xl font-bold leading-tight md:text-6xl"><?php the_title(); ?></h1>
        </div>
      </div>
    </section>

    <!-- ==========================================
         MAIN CONTENT GRID
         ========================================== -->
    <div class="bg-paper">
      <div class="mx-auto max-w-container-wide px-5 py-16 md:px-8 md:py-20">

        <div class="grid gap-12 lg:grid-cols-3">

          <!-- LEFT COLUMN: Description + Gallery -->
          <div class="space-y-12 lg:col-span-2">

            <!-- Description -->
            <section>
              <h3 class="text-2xl font-bold text-primary-dark md:text-3xl"><?= __('About this Service', 'krativ') ?></h3>

<?php if ($description): ?>
              <div class="prose prose-lg mt-6 max-w-none leading-relaxed text-ink">
                <?= wp_kses_post($description) ?>
              </div>
<?php else: ?>
              <div class="entry-content prose prose-lg mt-6 max-w-none leading-relaxed text-ink">
                <?php the_content(); ?>
              </div>
<?php endif; ?>
            </section>

            <!-- Gallery grid — same style as the projects page -->
            <?php if (!empty($gallery)): ?>
              <section>
                <div class="mb-6 flex items-end justify-between">
                  <div>
                    <h3 class="text-2xl font-bold text-primary-dark md:text-3xl"><?= __('Service Gallery', 'krativ') ?></h3>
                    <p class="text-sm text-muted"><?= __('A look at this service in action.', 'krativ') ?></p>
                  </div>
                  <span class="font-mono text-xs text-muted"><?= count($gallery) ?> <?= __('images', 'krativ') ?></span>
                </div>

                <div class="grid gap-1 sm:grid-cols-2 lg:grid-cols-3">
                  <?php foreach ($gallery as $index => $img_id):
                    $img_meta = wp_get_attachment_metadata($img_id);
                    $is_landscape = isset($img_meta['width'], $img_meta['height']) && $img_meta['width'] > $img_meta['height'];
                    $span_class = ($index === 0 && $is_landscape) ? 'sm:col-span-2' : '';
                  ?>
                    <div class="group relative overflow-hidden bg-accent <?= esc_attr($span_class) ?>">
                      <?= wp_get_attachment_image($img_id, 'large', false, [
                        'class'   => 'h-56 w-full object-cover transition-all duration-700 group-hover:scale-105 group-hover:opacity-90 md:h-72',
                        'loading' => $index < 3 ? 'eager' : 'lazy'
                      ]) ?>
                      <div class="absolute inset-0 bg-accent/0 transition-colors duration-500 group-hover:bg-accent/20"></div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </section>
            <?php endif; ?>

          </div>

          <!-- RIGHT COLUMN: Sidebar -->
          <aside class="lg:col-span-1">
            <div class="sticky top-24 space-y-6">

              <!-- Key Benefits -->
              <?php if (!empty($benefits)): ?>
                <div class="border border-line bg-white">
                  <div class="border-b border-line bg-accent px-5 py-3">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-white/80"><?= __('Key Benefits', 'krativ') ?></h2>
                  </div>
                  <ul class="divide-y divide-line">
                    <?php foreach ($benefits as $benefit): ?>
                      <li class="flex items-start gap-3 p-4 text-sm leading-relaxed text-ink">
                        <svg class="mt-0.5 h-4 w-4 flex-shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <?= esc_html($benefit['benefit'] ?? $benefit) ?>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>

              <!-- Other Services — no images, same panel style as single-project.php Related Projects -->
              <?php if (!empty($other_service_ids)): ?>
                <div class="border border-line bg-white">
                  <div class="border-b border-line bg-accent px-5 py-3">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-white/80"><?= __('Other Services', 'krativ') ?></h2>
                  </div>
                  <ul class="divide-y divide-line">
                    <?php foreach ($other_service_ids as $sid): ?>
                      <li>
                        <a href="<?= esc_url(get_permalink($sid)) ?>" class="group flex items-start gap-4 p-4 transition-colors hover:bg-paper">
                          <?php
                            $s_number = get_field('number', $sid);
                            if (empty($s_number)) {
                              // Fallback: derive number from menu_order if available
                              $s_number = '';
                            }
                          ?>
                          <?php if (!empty($s_number)): ?>
                            <span class="font-mono text-xs font-bold text-accent"><?= esc_html($s_number) ?></span>
                          <?php endif; ?>
                          <div class="flex-1 pt-0.5">
                            <h3 class="text-sm font-semibold leading-snug text-primary-dark transition-colors group-hover:text-accent">
                              <?= esc_html(get_the_title($sid)) ?>
                            </h3>
                            <?php
                              $s_short = get_field('short_description', $sid);
                              if (empty($s_short)) {
                                $s_short = get_the_excerpt($sid);
                              }
                              if (!empty($s_short)):
                            ?>
                              <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-muted"><?= esc_html(wp_trim_words($s_short, 14)) ?></p>
                            <?php endif; ?>
                          </div>
                          <svg class="mt-1 h-4 w-4 flex-shrink-0 text-line transition-colors group-hover:text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                          </svg>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>

              <!-- CTA -->
              <div class="border border-accent bg-accent p-6 text-center">
                <h3 class="text-xl font-bold text-white md:text-2xl"><?= __('Interested in this Service?', 'krativ') ?></h3>
                <p class="mt-2 text-sm leading-relaxed text-white/80">
                  <?= __('Get in touch with our team for a quote or to discuss your requirements.', 'krativ') ?>
                </p>
                <?php \Krativ\Helpers\Components::button([
                  'url'     => home_url('/contact'),
                  'label'   => __('Contact Us', 'krativ'),
                  'variant' => 'outline',
                  'class'   => 'mt-4 w-full justify-center border-white text-white hover:bg-white hover:text-accent',
                ]); ?>
              </div>

            </div>
          </aside>

        </div>
      </div>
    </div>

  </article>
<?php
endwhile;

get_footer();
