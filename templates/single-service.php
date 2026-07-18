<?php
/**
 * Template Name: Single Service
 */

get_header();

while (have_posts()): the_post();

  $icon = get_field('icon');
  $benefits = get_field('benefits');
  ?>

  <article <?php post_class(); ?>>
    <div class="bg-brand-navy px-4 py-20">
      <div class="mx-auto max-w-container-default">
        <div class="flex items-center gap-4">
          <?php if ($icon): ?>
            <?= wp_get_attachment_image($icon, 'square', false, ['class' => 'h-12 w-12']); ?>
          <?php endif; ?>
          <h1 class="text-4xl font-bold text-white md:text-5xl"><?php the_title(); ?></h1>
        </div>
      </div>
    </div>

    <div class="mx-auto max-w-container-default px-4 py-section">
      <?php if (has_post_thumbnail()): ?>
        <div class="mb-12 overflow-hidden rounded-2xl">
          <?php the_post_thumbnail('wide', ['class' => 'w-full']); ?>
        </div>
      <?php endif; ?>

      <div class="grid gap-12 lg:grid-cols-3">
        <div class="prose prose-lg max-w-none lg:col-span-2">
          <?php the_content(); ?>
        </div>

        <?php if (!empty($benefits)): ?>
          <aside class="lg:col-span-1">
            <div class="rounded-xl bg-brand-light-gray p-8">
              <h3 class="text-lg font-semibold text-brand-charcoal"><?php _e('Key Benefits', 'krativ'); ?></h3>
              <ul class="mt-4 space-y-3">
                <?php foreach ($benefits as $benefit): ?>
                  <li class="flex items-start gap-3 text-brand-charcoal/70">
                    <svg class="mt-1 h-5 w-5 flex-shrink-0 text-brand-red" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <?= esc_html($benefit['benefit'] ?? $benefit); ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </aside>
        <?php endif; ?>
      </div>
    </div>
  </article>

<?php
endwhile;

get_footer();
