<?php
/**
 * About page. Auto-used for the page with slug "about".
 */
get_header();

get_template_part('template-parts/page-hero', null, [
  'eyebrow'  => __('About Us', 'krativ'),
  'title'    => __('One of Ghana&rsquo;s leading light gauge steel builders', 'krativ'),
  'subtitle' => __('Exceptional service, quality products, and guaranteed workmanship — every time.', 'krativ'),
  'image'    => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2000&q=80',
]);
?>

<!-- About TEG Ghana -->
<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-28">
    <div class="grid gap-14 lg:grid-cols-[0.9fr_2fr]">
      <div data-aos="fade-right">
        <p class="text-base font-semibold text-accent"><?php _e('About TEG Ghana', 'krativ'); ?></p>
        <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1000&q=80"
             alt="<?php esc_attr_e('TEG Ghana light gauge steel construction on site', 'krativ'); ?>"
             class="mt-6 aspect-[4/5] w-full rounded-2xl object-cover lg:sticky lg:top-28" loading="lazy" />
      </div>
      <div data-aos="fade-up" data-aos-delay="100">
        <p class="max-w-3xl text-2xl font-medium leading-[1.4] tracking-tight text-ink md:text-[1.9rem]">
          <?php _e('TEG Ghana offers an exceptional service, quality products, and guaranteed workmanship every time — taking each job seriously to deliver the best value possible.', 'krativ'); ?>
        </p>

        <div class="mt-8 space-y-6 text-base leading-relaxed text-muted">
          <p><?php _e('TEG Ghana designs and supplies Light Gauge and HR steel structures, quality roofing sheets, ultra-modern force ceilings, laminated floor decor, and architectural &amp; engineering consultancy — technologies that are transforming the building industry. With a deep understanding of designing, construction, and manufacturing processes, we engineer, manufacture, and supply all forms of patented building components to our best capacity for our clients. Through our full-service approach — from architectural design and engineering to installation support — our involvement does not end once the products are delivered to site. We are there with you every step of the way to ensure a successful project completion.', 'krativ'); ?></p>
          <p><?php _e('With applications for many building types, our designs have been used by leading developers and architects on projects across West Africa, West Asia, and the Middle East to provide complete, new technological solutions in the global building industry.', 'krativ'); ?></p>
        </div>

        <dl class="mt-16">
          <?php
          $stats = [
            ['Years in Business', '13+'],
            ['Design Standards Conformity', '100%'],
            ['Core Building Systems', '6'],
            ['Regions Served', 'West Africa · West Asia · Middle East'],
          ];
          foreach ($stats as $stat): ?>
            <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-1 border-t border-line py-6 last:border-b">
              <dt class="text-sm text-muted"><?= esc_html($stat[0]) ?></dt>
              <dd class="text-xl font-medium tracking-tight text-ink md:text-3xl"><?= esc_html($stat[1]) ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
      </div>
    </div>
  </div>
</section>

<!-- Mission & Vision (dark) -->
<section class="bg-navy text-paper">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-28">
    <div class="max-w-2xl" data-aos="fade-up">
      <p class="text-base font-semibold text-white"><?php _e('Mission &amp; Vision', 'krativ'); ?></p>
      <h2 class="mt-6 text-3xl font-bold leading-tight md:text-4xl">
        <?php _e('What drives TEG Ghana', 'krativ'); ?>
      </h2>
    </div>

    <div class="mt-12 grid gap-6 md:grid-cols-2">
      <?php
      $pillars = [
        ['Vision', 'Empowering excellence through humble, passionate service and innovative solutions in the design and installation of light steel structures, roofing, cladding façade, and steel buildings.', 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z'],
        ['Mission', 'To provide excellent design, installation, and maintenance services for light steel structures, roofing, and steel buildings, leveraging expertise and technology to deliver durable, efficient, and cost-effective solutions that exceed client expectations.', 'M13 10V3L4 14h7v7l9-11h-7z'],
      ];
      foreach ($pillars as $i => $p): ?>
        <div class="rounded-2xl border border-white/10 bg-white/5 p-8" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
          <div class="grid h-14 w-14 place-items-center rounded-xl bg-white/10 text-white">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="<?= esc_attr($p[2]) ?>" /></svg>
          </div>
          <h3 class="mt-6 text-xl font-bold"><?= esc_html($p[0]) ?></h3>
          <p class="mt-3 leading-relaxed text-paper/70"><?= esc_html($p[1]) ?></p>
        </div>
      <?php endforeach; ?>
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

<!-- CTA -->
<?php
$cta_phone = get_field('phone', 'option') ?: '+233 54 509 5099';
$cta_email = get_field('email', 'option') ?: 'info@tegghana.com';
$cta_img   = 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1400&q=80';
?>
<section class="bg-white">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8">
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-accent-cyan to-accent-teal" data-aos="zoom-in">
      <div class="grid items-center gap-8 lg:grid-cols-2">
        <div class="p-10 md:p-14">
          <h2 class="mb-8 text-3xl font-bold leading-tight text-white md:text-4xl">
            <?php _e('Ready to build in light gauge steel? We&rsquo;ve got you.', 'krativ'); ?>
          </h2>
          <div class="flex flex-wrap gap-8">
            <div class="flex items-center gap-4">
              <div class="grid h-14 w-14 place-items-center rounded-full bg-white/20 text-white">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
              </div>
              <div>
                <span class="text-sm text-white/70"><?php _e('Call us now', 'krativ'); ?></span>
                <p class="font-bold text-white"><?= esc_html($cta_phone) ?></p>
              </div>
            </div>
            <div class="flex items-center gap-4">
              <div class="grid h-14 w-14 place-items-center rounded-full bg-white/20 text-white">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
              </div>
              <div>
                <span class="text-sm text-white/70"><?php _e('Email us', 'krativ'); ?></span>
                <p class="font-bold text-white"><?= esc_html(antispambot($cta_email)) ?></p>
              </div>
            </div>
          </div>
        </div>
        <div class="relative hidden h-full min-h-[320px] lg:block">
          <img src="<?= esc_url($cta_img) ?>" alt="" class="absolute inset-0 h-full w-full object-cover" loading="lazy" />
          <div class="absolute inset-0 bg-gradient-to-r from-accent-cyan/60 to-transparent"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
