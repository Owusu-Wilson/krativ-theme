<?php
/**
 * Single project (project CPT). Hero, labeled details, description, image grid,
 * building plan carousel, and a "Related Projects" sidebar.
 * Redesigned: sharp edges, improved hierarchy, architectural aesthetic.
 */
get_header();

while (have_posts()): the_post();
  $current_id        = get_the_ID();
  $client            = get_field('client');
  $location          = get_field('location');
  $completion_date   = get_field('completion_date');
  $project_type      = get_field('project_type');
  $duration          = get_field('duration');
  $building_size     = get_field('building_size');
  $region            = get_field('region');
  $services_provided = get_field('services_provided');
  $description       = get_field('description');
  $project_images    = get_field('project_images');
  $plan_images       = get_field('building_plan_images');
  $gallery           = get_field('gallery');

  /* ---------------------------------------------------------------------
   * Related projects: prefer same project_type / region, backfill with
   * the most recent other projects so the panel is never sparse.
   * ------------------------------------------------------------------- */
  $related_ids = [];

  if ($project_type || $region) {
    $meta_query = ['relation' => 'OR'];
    if ($project_type) $meta_query[] = ['key' => 'project_type', 'value' => $project_type];
    if ($region)        $meta_query[] = ['key' => 'region', 'value' => $region];

    $related_q = new WP_Query([
      'post_type'      => 'project',
      'post__not_in'   => [$current_id],
      'posts_per_page' => 4,
      'meta_query'     => $meta_query,
      'fields'         => 'ids',
      'orderby'        => 'date',
      'order'          => 'DESC',
    ]);
    $related_ids = $related_q->posts;
  }

  if (count($related_ids) < 4) {
    $needed    = 4 - count($related_ids);
    $backfill_q = new WP_Query([
      'post_type'      => 'project',
      'post__not_in'   => array_merge([$current_id], $related_ids),
      'posts_per_page' => $needed,
      'fields'         => 'ids',
      'orderby'        => 'date',
      'order'          => 'DESC',
    ]);
    $related_ids = array_merge($related_ids, $backfill_q->posts);
  }

  // Prepare detail groups
  $overview_items = array_filter([
    [__('Client', 'krativ'), $client],
    [__('Project Type', 'krativ'), $project_type],
    [__('Region', 'krativ'), $region],
  ], fn($i) => !empty($i[1]));

  $timeline_items = array_filter([
    [__('Location', 'krativ'), $location],
    [__('Duration', 'krativ'), $duration],
    [__('Completed', 'krativ'), $completion_date],
  ], fn($i) => !empty($i[1]));

  $has_scope = !empty($building_size) || !empty($services_provided);
?>
  <article <?php post_class('project-single'); ?>>

    <!-- ==========================================
         HERO: Full-bleed architectural header (unchanged from old code)
         ========================================== -->
    <section class="relative overflow-hidden bg-accent text-white">
<?php if (has_post_thumbnail()): ?>
<?php the_post_thumbnail('full', ['class' => 'absolute inset-0 h-full w-full object-cover', 'loading' => 'eager', 'alt' => '']); ?>
<?php endif; ?>
      <div class="absolute inset-0 bg-gradient-to-t from-navy via-navy/85 to-navy/50"></div>

      <div class="relative z-10 mx-auto max-w-container-wide px-5 pb-16 pt-28 md:px-8 md:pb-20 md:pt-36">
<?php \Krativ\Helpers\Components::button([
'url'      => get_post_type_archive_link('project'),
'label'    => __('All Projects', 'krativ'),
'base'     => 'inline-flex items-center gap-2 font-medium transition-colors duration-300',
'size'     => 'clean',
'class'    => 'text-sm text-white/80 hover:text-white',
'icon'     => 'arrow-left',
'icon_pos' => 'left',
        ]); ?>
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

    <!-- ==========================================
         MAIN CONTENT GRID
         ========================================== -->
    <div class="bg-paper">
      <div class="mx-auto max-w-container-wide px-5 py-16 md:px-8 md:py-20">
        
        <div class="grid gap-12 lg:grid-cols-3">

          <!-- LEFT COLUMN: Content -->
          <div class="lg:col-span-2 space-y-12">
            
            <!-- Project Specification Header (now inside left column) -->
            <div class="border border-line bg-white">
              <div class="border-b border-line bg-accent px-6 py-4 md:px-8">
                <h2 class="text-xs font-bold uppercase tracking-widest text-white/80">
                  <?= __('Project Specifications', 'krativ') ?>
                </h2>
              </div>
              <div class="p-6 md:p-8">
                <!-- Stat row -->
                <div class="flex flex-wrap divide-x divide-line">
<?php if ($building_size): ?><div class="pr-6"><div class="font-semibold text-primary-dark"><?= esc_html($building_size) ?></div><div class="mt-0.5 text-xs uppercase tracking-wide text-muted"><?php _e('Building Size', 'krativ'); ?></div></div><?php endif; ?>
<?php if ($location): ?><div class="px-6"><div class="font-semibold text-primary-dark"><?= esc_html($location) ?></div><div class="mt-0.5 text-xs uppercase tracking-wide text-muted"><?php _e('Location', 'krativ'); ?></div></div><?php endif; ?>
<?php if ($project_type): ?><div class="px-6"><div class="font-semibold text-primary-dark"><?= esc_html($project_type) ?></div><div class="mt-0.5 text-xs uppercase tracking-wide text-muted"><?php _e('Project Type', 'krativ'); ?></div></div><?php endif; ?>
<?php if ($completion_date): ?><div class="px-6"><div class="font-semibold text-primary-dark"><?= esc_html($completion_date) ?></div><div class="mt-0.5 text-xs uppercase tracking-wide text-muted"><?php _e('Completed', 'krativ'); ?></div></div><?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Client line -->
<?php if ($client): ?>
            <div class="flex items-center gap-3 border-b border-line py-5">
              <div class="grid h-11 w-11 flex-shrink-0 place-items-center rounded-full bg-accent font-bold text-white"><?= esc_html(mb_substr($client, 0, 1)) ?></div>
              <div>
                <div class="font-semibold text-primary-dark"><?= sprintf(esc_html__('Delivered for %s', 'krativ'), esc_html($client)) ?></div>
<?php if ($region): ?><div class="text-sm text-muted"><?= esc_html($region) ?></div><?php endif; ?>
              </div>
            </div>
<?php endif; ?>

            <!-- About This Project - Combined Description + Image Grid -->
            <section class="project-about">
              <!-- Project Photo Grid (moved before description) -->
              <?php if ($project_images): ?>
                <div class="project-photos mb-10">
                  <div class="mb-6 flex items-end justify-between">
                    <div>
                      <h3 class="text-lg font-bold text-primary-dark"><?= __('Project Gallery', 'krativ') ?></h3>
                      <p class="text-sm text-muted"><?= __('Visual documentation of the build process.', 'krativ') ?></p>
                    </div>
                    <span class="text-xs font-mono text-muted"><?= count($project_images) ?> <?= __('images', 'krativ') ?></span>
                  </div>

                  <div class="grid gap-1 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($project_images as $index => $img_id): 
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
                </div>
              <?php endif; ?>

              <!-- Description -->
              <div class="mb-6 flex items-center gap-4">
                <h3 class="text-lg font-bold text-primary-dark"><?= __('About this Project', 'krativ') ?></h3>
              </div>
              
<?php if ($description): ?>
              <div class="prose prose-lg max-w-none text-ink leading-relaxed">
                <?= wp_kses_post($description) ?>
              </div>
<?php else: ?>
              <div class="entry-content max-w-none text-ink leading-relaxed">
                <?php the_content(); ?>
              </div>
<?php endif; ?>
            </section>

          </div>

          <!-- RIGHT COLUMN: Sidebar (from new code) -->
          <aside class="lg:col-span-1">
            <div class="sticky top-24 space-y-6">

              <!-- Related Projects -->
              <?php if (!empty($related_ids)): ?>
                <div class="border border-line bg-white">
                  <div class="border-b border-line bg-blue-950 px-5 py-3">
                    <h2 class="text-[10px] font-bold uppercase tracking-widest text-white/80">
                      <?= __('Related Projects', 'krativ') ?>
                    </h2>
                  </div>
                  
                  <ul class="divide-y divide-line">
                    <?php foreach ($related_ids as $rid): ?>
                      <li>
                        <a href="<?= esc_url(get_permalink($rid)) ?>" class="group flex items-start gap-4 p-4 transition-colors hover:bg-paper">
                          <?php if (has_post_thumbnail($rid)): ?>
                            <?= get_the_post_thumbnail($rid, 'thumbnail', [
                              'class' => 'h-16 w-16 object-cover'
                            ]) ?>
                          <?php else: ?>
                            <span class="grid h-16 w-16 place-items-center bg-accent text-white/30">
                              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M4 21V7l8-4 8 4v14M9 21v-6h6v6" />
                              </svg>
                            </span>
                          <?php endif; ?>
                          
                          <div class="flex-1 pt-0.5">
                            <h3 class="text-sm font-semibold leading-snug text-primary-dark transition-colors group-hover:text-accent line-clamp-2">
                              <?= esc_html(get_the_title($rid)) ?>
                            </h3>
                            <?php 
                              $r_type = get_field('project_type', $rid);
                              if ($r_type): 
                            ?>
                              <span class="mt-1 block text-xs text-muted uppercase tracking-wide"><?= esc_html($r_type) ?></span>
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
              <div class="border border-accent bg-blue-950 p-6 text-center">
                <h3 class="text-lg font-bold text-white"><?= __('Ready to Build?', 'krativ') ?></h3>
                <p class="mt-2 text-sm text-white/80 leading-relaxed">
                  <?= __('Let\'s discuss your next project and bring your vision to life.', 'krativ') ?>
                </p>
                <?php \Krativ\Helpers\Components::button([
                  'url'     => home_url('/contact'),
                  'label'   => __('Start a Project', 'krativ'),
                  'variant' => 'outline',
                  'class'   => 'mt-4 w-full justify-center border-white text-white hover:bg-white hover:text-accent',
                  'icon'    => 'arrow-right-header',
                ]); ?>
              </div>

            </div>
          </aside>

        </div>
      </div>
    </div>

    <!-- ==========================================
         BUILDING PLANS: Technical drawings section
         ========================================== -->
    <?php if (!empty($plan_images)): 
      $plan_urls = array_map('wp_get_attachment_image_url', $plan_images, array_fill(0, count($plan_images), 'full'));
    ?>
      <section class="bg-white border-y border-line">
        <div class="mx-auto max-w-container-wide px-5 py-16 md:px-8 md:py-20">
          
          <div class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
              <span class="text-[10px] font-bold uppercase tracking-widest text-accent"><?= __('Technical', 'krativ') ?></span>
              <h2 class="mt-2 text-3xl font-bold text-primary-dark"><?= __('Building Plans', 'krativ') ?></h2>
              <p class="mt-2 text-muted max-w-xl"><?= __('Architectural drawings, floor plans, and technical diagrams for this project.', 'krativ') ?></p>
            </div>
            <span class="text-xs font-mono text-muted"><?= count($plan_images) ?> <?= __('drawings', 'krativ') ?></span>
          </div>

          <div class="relative bg-paper border border-line"
               x-data="{
                 images: <?= json_encode($plan_urls) ?>,
                 current: 0,
                 get total() { return Math.ceil(this.images.length / 2); },
                 get pair() { return this.images.slice(this.current * 2, this.current * 2 + 2); },
                 prev() { this.current = Math.max(0, this.current - 1); },
                 next() { this.current = Math.min(this.total - 1, this.current + 1); }
               }">
            
            <!-- Plan viewer -->
            <div class="grid grid-cols-1 gap-px bg-line md:grid-cols-2">
              <template x-for="(src, i) in pair" :key="current * 2 + i">
                <div class="relative bg-white p-4 md:p-8">
                  <div class="flex items-center justify-center bg-paper border border-line">
                    <img :src="src" 
                         :alt="'Building plan ' + (current * 2 + i + 1)"
                         class="h-auto max-h-[300px] w-full object-contain p-2 md:max-h-[520px]" 
                         loading="lazy" />
                  </div>
                  <div class="mt-3 flex items-center justify-between">
                    <span class="text-xs font-mono text-muted" x-text="'Sheet ' + String(current * 2 + i + 1).padStart(2, '0')"></span>
                    <span class="text-xs font-mono text-muted uppercase">A<?= esc_attr($current_id) ?>-<span x-text="String(current * 2 + i + 1).padStart(2, '0')"></span></span>
                  </div>
                </div>
              </template>
              
              <!-- Fill empty slot if odd number -->
              <template x-if="pair.length === 1 && images.length > 1">
                <div class="hidden bg-paper md:block"></div>
              </template>
            </div>

            <!-- Controls -->
            <div class="flex items-center justify-between border-t border-line bg-white px-6 py-4">
              <div class="flex items-center gap-3">
                <?php \Krativ\Helpers\Components::button([
                  'url'     => '#',
                  'base'    => 'grid place-items-center transition-all duration-200',
                  'size'    => 'clean',
                  'class'   => 'h-10 w-10 border border-line bg-white text-primary-dark hover:bg-accent hover:text-white hover:border-navy disabled:opacity-30 disabled:cursor-not-allowed disabled:hover:bg-white disabled:hover:text-primary-dark disabled:hover:border-line',
                  'content' => '<svg class=\"h-4 w-4\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"2\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M15 19l-7-7 7-7\" /></svg>',
                  'attrs'   => ['@click' => 'prev()', ':disabled' => 'current === 0', 'aria-label' => __('Previous', 'krativ')],
                ]); ?>
                
                <div class="flex items-center gap-1 text-sm font-mono text-muted">
                  <span class="font-bold text-primary-dark" x-text="String(current + 1).padStart(2, '0')"></span>
                  <span>/</span>
                  <span x-text="String(total).padStart(2, '0')"></span>
                </div>

                <?php \Krativ\Helpers\Components::button([
                  'url'     => '#',
                  'base'    => 'grid place-items-center transition-all duration-200',
                  'size'    => 'clean',
                  'class'   => 'h-10 w-10 border border-line bg-white text-primary-dark hover:bg-accent hover:text-white hover:border-navy disabled:opacity-30 disabled:cursor-not-allowed disabled:hover:bg-white disabled:hover:text-primary-dark disabled:hover:border-line',
                  'content' => '<svg class=\"h-4 w-4\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"2\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M9 5l7 7-7 7\" /></svg>',
                  'attrs'   => ['@click' => 'next()', ':disabled' => 'current >= total - 1', 'aria-label' => __('Next', 'krativ')],
                ]); ?>
              </div>

              <!-- Thumbnail strip -->
              <div class="hidden md:flex items-center gap-1">
                <template x-for="(_, idx) in Array.from({length: total})" :key="idx">
                  <button 
                    @click="current = idx"
                    class="h-1.5 w-8 transition-colors"
                    :class="idx === current ? 'bg-accent' : 'bg-line hover:bg-muted'"
                    :aria-label="'Go to page ' + (idx + 1)">
                  </button>
                </template>
              </div>
            </div>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- ==========================================
         LEGACY GALLERY FALLBACK
         ========================================== -->
    <?php if (empty($project_images) && !empty($gallery)): ?>
      <section class="bg-paper border-y border-line">
        <div class="mx-auto max-w-container-wide px-5 py-16 md:px-8 md:py-20" x-data="{ open: false, src: '', active: 0 }">
          
          <div class="mb-10">
            <span class="text-[10px] font-bold uppercase tracking-widest text-accent"><?= __('Gallery', 'krativ') ?></span>
            <h2 class="mt-2 text-3xl font-bold text-primary-dark"><?= __('Project Gallery', 'krativ') ?></h2>
          </div>

          <div class="grid gap-1 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($gallery as $index => $item):
              $id = is_array($item) ? ($item['image'] ?? 0) : $item;
              if (!$id) continue;
              $full = wp_get_attachment_image_url($id, 'full');
            ?>
              <button type="button" 
                      @click="open = true; src = '<?= esc_url($full) ?>'; active = <?= $index ?>"
                      class="group relative block overflow-hidden bg-accent">
                <?= wp_get_attachment_image($id, 'large', false, [
                  'class' => 'h-72 w-full object-cover transition-all duration-700 group-hover:scale-105 group-hover:opacity-90',
                  'alt'   => ''
                ]) ?>
                <div class="absolute inset-0 flex items-center justify-center bg-accent/0 transition-colors duration-500 group-hover:bg-accent/40">
                  <svg class="h-8 w-8 text-white opacity-0 transition-opacity duration-300 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                  </svg>
                </div>
              </button>
            <?php endforeach; ?>
          </div>

          <!-- Lightbox -->
          <div x-show="open" 
               x-cloak 
               x-transition.opacity
               @click="open = false" 
               @keydown.escape.window="open = false"
               class="fixed inset-0 z-[100] flex items-center justify-center bg-black/95 p-4">
            
            <img :src="src" 
                 alt="" 
                 class="max-h-[90vh] max-w-full object-contain" 
                 @click.stop />

            <?php \Krativ\Helpers\Components::button([
              'url'     => '#',
              'base'    => 'grid place-items-center transition-colors duration-200',
              'size'    => 'clean',
              'class'   => 'absolute right-6 top-6 h-12 w-12 border border-white/20 text-white hover:bg-white hover:text-navy',
              'content' => '<svg class=\"h-5 w-5\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"2\"><path stroke-linecap=\"round\" d=\"M6 6l12 12M18 6L6 18\" /></svg>',
              'attrs'   => ['@click' => 'open = false', 'aria-label' => __('Close', 'krativ')],
            ]); ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

  </article>
<?php
endwhile;

get_footer();