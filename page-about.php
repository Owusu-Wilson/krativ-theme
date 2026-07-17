<?php
/**
 * About page. Auto-used for the page with slug "about".
 */
get_header();

get_template_part('template-parts/page-hero', null, [
  'eyebrow'  => __('About Us', 'krativ'),
  'title'    => __('A trusted partner in responsible mining', 'krativ'),
  'subtitle' => __('We combine decades of field experience with modern technology to deliver mining operations that are safe, efficient, and built to last.', 'krativ'),
  'image'    => 'https://images.unsplash.com/photo-1518623489648-a173ef7824f3?w=2000&q=80',
]);
?>

<!-- Mission statement + stats -->
<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="grid gap-14 lg:grid-cols-[0.9fr_2fr]">
      <p class="font-mono text-[11px] uppercase tracking-[0.25em] text-muted"><?php _e('Our Mission', 'krativ'); ?></p>
      <div>
        <p class="max-w-3xl text-2xl leading-[1.45] tracking-tight md:text-[2rem]">
          <span class="text-ink"><?php _e('We exist to prove that resource extraction and environmental stewardship belong together.', 'krativ'); ?></span>
          <span class="text-muted"> <?php _e('From exploration to rehabilitation, every decision weighs productivity against the long-term health of the land and the communities around it.', 'krativ'); ?></span>
        </p>

        <dl class="mt-16">
          <?php
          $stats = [
            ['Founded', '1998'],
            ['Team Members', '1,200+'],
            ['Countries of Operation', '9'],
            ['Land Rehabilitated', '14,000 ha'],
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

<!-- Values (dark, dashed list) -->
<section class="bg-ink text-paper">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-28">
    <div class="grid gap-14 lg:grid-cols-[0.9fr_2fr]">
      <div>
        <p class="font-mono text-[11px] uppercase tracking-[0.25em] text-paper/40"><?php _e('What We Value', 'krativ'); ?></p>
        <h2 class="mt-6 max-w-xs text-3xl font-light leading-[1.15] tracking-tight md:text-4xl">
          <?php _e('Principles that guide every operation', 'krativ'); ?>
        </h2>
      </div>
      <div class="max-w-2xl">
        <?php
        $values = [
          ['Safety without compromise', 'No target justifies putting a person at risk. Zero-harm is the baseline, not the aspiration.'],
          ['Transparency with communities', 'The people nearest an operation deserve a clear account of what we do and how we restore it.'],
          ['Evidence over instinct', 'Data-driven planning and real-time monitoring keep our operations efficient and accountable.'],
          ['Restoration by design', 'Rehabilitation is planned before the first excavation, not improvised after the last.'],
        ];
        foreach ($values as $v): ?>
          <div class="border-t border-dashed border-paper/20 py-7 first:border-t-0 first:pt-0">
            <h3 class="text-lg font-medium"><?= esc_html($v[0]) ?></h3>
            <p class="mt-2 text-sm leading-relaxed text-paper/55"><?= esc_html($v[1]) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Optional page body content -->
<?php if (have_posts()):
  while (have_posts()): the_post();
    if (trim(get_the_content())): ?>
      <section class="bg-paper">
        <div class="prose prose-lg mx-auto max-w-container-narrow px-5 py-24 md:px-8">
          <?php the_content(); ?>
        </div>
      </section>
    <?php endif;
  endwhile;
endif; ?>

<!-- Closing CTA -->
<section class="bg-paper-soft">
  <div class="mx-auto max-w-container-wide px-5 py-20 text-center md:px-8">
    <h2 class="mx-auto max-w-2xl text-3xl font-light leading-[1.15] tracking-tight text-ink md:text-4xl">
      <?php _e('Let&rsquo;s build a safer, more sustainable operation together', 'krativ'); ?>
    </h2>
    <a href="<?= esc_url(home_url('/contact')) ?>"
       class="mt-8 inline-flex items-center gap-2 rounded-md bg-ink px-7 py-4 font-mono text-[11px] uppercase tracking-[0.2em] text-paper transition-colors hover:bg-ink-soft">
      <?php _e('Get in Touch', 'krativ'); ?><span aria-hidden="true">&#8599;</span>
    </a>
  </div>
</section>

<?php get_footer(); ?>
