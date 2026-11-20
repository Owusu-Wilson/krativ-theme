<?php get_header(); ?>

<?php while (have_posts()): the_post();
  $current_id = get_the_ID();

  /* ---------------------------------------------------------------------
   * Related posts: same category, backfill with most recent other posts.
   * ------------------------------------------------------------------- */
  $related_ids = [];
  $cats = get_the_category();
  if (!empty($cats)) {
    $cat_ids = array_map(fn($c) => $c->term_id, $cats);
    $related_q = new WP_Query([
      'post_type'      => 'post',
      'post__not_in'   => [$current_id],
      'category__in'   => $cat_ids,
      'posts_per_page' => 3,
      'fields'         => 'ids',
      'orderby'        => 'date',
      'order'          => 'DESC',
      'no_found_rows'  => true,
    ]);
    $related_ids = $related_q->posts;
  }

  if (count($related_ids) < 3) {
    $needed = 3 - count($related_ids);
    $backfill_q = new WP_Query([
      'post_type'      => 'post',
      'post__not_in'   => array_merge([$current_id], $related_ids),
      'posts_per_page' => $needed,
      'fields'         => 'ids',
      'orderby'        => 'date',
      'order'          => 'DESC',
      'no_found_rows'  => true,
    ]);
    $related_ids = array_merge($related_ids, $backfill_q->posts);
  }
?>

  <section class="relative overflow-hidden bg-navy text-paper">
    <div class="relative z-10 mx-auto max-w-container-wide px-5 pb-16 pt-28 md:px-8 md:pb-20 md:pt-36">
      <div class="flex items-center gap-3 text-sm text-paper/40">
        <time datetime="<?= get_the_date('c'); ?>"><?= get_the_date('M j, Y') ?></time>
        <?php $post_cats = get_the_category(); if ($post_cats): ?>
          <span aria-hidden="true">&middot;</span>
          <span><?= esc_html($post_cats[0]->name) ?></span>
        <?php endif; ?>
        <span aria-hidden="true">&middot;</span>
        <span><?php the_author(); ?></span>
      </div>
      <h1 class="mt-5 text-4xl font-light leading-[1.1] tracking-tight md:text-5xl"><?php the_title(); ?></h1>
    </div>
  </section>

  <article id="post-<?php the_ID(); ?>" <?php post_class('bg-paper'); ?>>
    <div class="mx-auto max-w-container-wide px-5 py-16 md:px-8 md:py-20">
      <div class="grid gap-12 lg:grid-cols-3">

        <!-- LEFT COLUMN: Featured image + Content -->
        <div class="lg:col-span-2 space-y-12">
          <?php if (has_post_thumbnail()): ?>
            <div class="mb-14 overflow-hidden rounded-sm">
              <?php the_post_thumbnail('wide', ['class' => 'w-full']); ?>
            </div>
          <?php endif; ?>

          <div class="entry-content prose prose-lg max-w-none">
            <?php the_content(); ?>
          </div>

          <?php wp_link_pages(); ?>
        </div>

        <!-- RIGHT COLUMN: Sidebar -->
        <aside class="lg:col-span-1">
          <div class="sticky top-24 space-y-6">

            <!-- Related Posts -->
            <?php if (!empty($related_ids)): ?>
              <div class="border border-line bg-white">
                <div class="border-b border-line bg-blue-950 px-5 py-3">
                  <h2 class="text-[10px] font-bold uppercase tracking-widest text-white/80">
                    <?= __('Related Posts', 'krativ') ?>
                  </h2>
                </div>

                <ul class="divide-y divide-line">
                  <?php foreach ($related_ids as $rid): ?>
                    <li>
                      <a href="<?= esc_url(get_permalink($rid)) ?>" class="group flex items-start gap-4 p-4 transition-colors hover:bg-paper">
                        <?php if (has_post_thumbnail($rid)): ?>
                          <?= get_the_post_thumbnail($rid, 'thumbnail', [
                            'class' => 'h-16 w-16 object-cover shrink-0'
                          ]) ?>
                        <?php else: ?>
                          <span class="grid h-16 w-16 place-items-center bg-accent text-white/30 shrink-0">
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
                            $r_excerpt = get_the_excerpt($rid);
                            if (!empty($r_excerpt)):
                          ?>
                            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-muted"><?= esc_html(wp_trim_words($r_excerpt, 14)) ?></p>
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
  </article>
<?php endwhile; ?>

<?php get_footer(); ?>
