<?php
/**
 * About page. Auto-used for the page with slug "about".
 */
get_header();

get_template_part('template-parts/page-hero', null, [
  'eyebrow'  => __('About Us', 'krativ'),
  'title'    => __('One of Ghana&rsquo;s leading light gauge steel builders', 'krativ'),
  'subtitle' => __('For over 13 years, TEG Ghana has designed and produced load-bearing structures manufactured from light gauge steel — to international best practices and design standards.', 'krativ'),
  'image'    => 'https://images.unsplash.com/photo-1416339306562-f3d12fefd36f?w=2000&q=80',
]);
?>

<!-- Mission statement + stats -->
<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="grid gap-14 lg:grid-cols-[0.9fr_2fr]">
      <p class="font-mono text-[11px] uppercase tracking-[0.25em] text-accent"><?php _e('Our Mission', 'krativ'); ?></p>
      <div>
        <p class="max-w-3xl text-2xl leading-[1.45] tracking-tight md:text-[2rem]">
          <span class="text-ink"><?php _e('We offer professional advice in architecture and structural engineering, and produce elegant, load-bearing buildings in light gauge steel.', 'krativ'); ?></span>
          <span class="text-muted"> <?php _e('Every project is delivered under safe working conditions, at a competitive price, and in full conformity with international design standards.', 'krativ'); ?></span>
        </p>

        <dl class="mt-16">
          <?php
          $stats = [
            ['Years in Business', '13+'],
            ['Design Standards Conformity', '100%'],
            ['Core Building Systems', '6'],
            ['Based in', 'Accra, Ghana'],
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
<section class="bg-navy text-paper">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-28">
    <div class="grid gap-14 lg:grid-cols-[0.9fr_2fr]">
      <div>
        <p class="font-mono text-[11px] uppercase tracking-[0.25em] text-accent"><?php _e('What We Value', 'krativ'); ?></p>
        <h2 class="mt-6 max-w-xs text-3xl font-light leading-[1.15] tracking-tight md:text-4xl">
          <?php _e('Principles behind every structure', 'krativ'); ?>
        </h2>
      </div>
      <div class="max-w-2xl">
        <?php
        $values = [
          ['Standards conformity', 'We design and build to international best practices — no shortcuts on structural integrity.'],
          ['Craft and elegance', 'Beautiful, elegant buildings are the standard we hold every project to, inside and out.'],
          ['Safety first', 'Safe working conditions protect our people and everyone on site, on every project.'],
          ['Fair, competitive pricing', 'Disciplined cost management and quantity surveying keep projects on budget.'],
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
      <?php _e('Let&rsquo;s build something elegant together', 'krativ'); ?>
    </h2>
    <a href="<?= esc_url(home_url('/contact')) ?>"
       class="mt-8 inline-flex items-center gap-2 rounded-md bg-accent px-7 py-4 font-mono text-[11px] uppercase tracking-[0.2em] text-white transition-colors hover:bg-accent-hover">
      <?php _e('Get in Touch', 'krativ'); ?><span aria-hidden="true">&#8599;</span>
    </a>
  </div>
</section>

<?php get_footer(); ?>
