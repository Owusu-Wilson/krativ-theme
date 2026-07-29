<?php

get_header();

get_template_part('template-parts/page-hero', null, [
  'eyebrow'  => __('About Us', 'krativ'),
  'title'    => __('Design, Engineering &amp; Technology Solutions for Modern Construction', 'krativ'),
  'subtitle' => __('Since 2015, TEG Ghana has transformed engineering concepts into completed projects across Ghana — delivering smart, reliable, and elegant building solutions.', 'krativ'),
  'image'    => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2000&q=80',
]);
?>

<!-- Company Profile -->
<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-28">
    <div class="grid gap-14 lg:grid-cols-[0.9fr_2fr]">
      <div data-aos="fade-right">
        <p class="text-base font-semibold text-accent"><?php _e('Company Profile', 'krativ'); ?></p>
        <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1000&q=80"
             alt="<?php esc_attr_e('TEG Ghana construction project', 'krativ'); ?>"
             class="mt-6 aspect-[4/5] w-full rounded-2xl object-cover lg:sticky lg:top-28" loading="lazy" />
      </div>
      <div data-aos="fade-up" data-aos-delay="100">
        <p class="max-w-3xl text-2xl font-medium leading-[1.4] tracking-tight text-ink md:text-[1.9rem]">
          <?php _e('TEG Ghana Limited is an engineering and construction company providing smart, reliable, and elegant building solutions for residential, commercial, industrial, and development projects.', 'krativ'); ?>
        </p>

        <div class="mt-8 space-y-6 text-base leading-relaxed text-muted">
          <p><?php _e('Since 2015, we have remained persistent and focused, making progressive advancements while building strong relationships and earning the trust of our clients through quality, innovation, and dependable project delivery.', 'krativ'); ?></p>
          <p><?php _e('We combine advanced digital technologies with modern construction methods to deliver high-quality solutions across Ghana and Africa. With a team of experienced professionals, TEG Ghana provides integrated engineering, construction, and technology solutions that meet international standards while promoting innovation, sustainability, and client satisfaction.', 'krativ'); ?></p>
        </div>

        <div class="mt-10 grid gap-3 sm:grid-cols-2">
          <?php foreach ([
            'Light Gauge Steel (LGS) Trusses &amp; Building Systems',
            'BlueScope® Roofing Supply &amp; Installation',
            'GIS, Drone Surveying &amp; Geospatial Intelligence',
            'BIM &amp; Digital Design Solutions',
            'Hiteknova Machines, Software &amp; Manufacturing Solutions',
            'Turnkey Design–Build Construction Projects',
            'Professional Training in LGS Engineering &amp; Construction Technology',
          ] as $item): ?>
            <div class="flex items-start gap-2.5">
              <span class="mt-1 grid h-5 w-5 flex-shrink-0 place-items-center rounded-full bg-accent/10 text-xs text-accent">&#10003;</span>
              <span class="text-sm text-ink"><?= wp_kses($item, []) ?></span>
            </div>
          <?php endforeach; ?>
        </div>

        <dl class="mt-16">
          <?php
          $stats = [
            ['Years of Experience', '10+'],
            ['Projects Completed', '50+'],
            ['Total Built Area', '24,600m²+'],
            ['Regions Covered', '6'],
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

<!-- Mission & Vision -->
<section class="bg-primary-navy text-paper">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-28">
    <div class="max-w-2xl" data-aos="fade-up">
      <p class="text-base font-semibold text-white/80"><?php _e('Mission &amp; Vision', 'krativ'); ?></p>
      <h2 class="mt-6 text-3xl font-bold leading-tight md:text-4xl">
        <?php _e('What drives TEG Ghana', 'krativ'); ?>
      </h2>
    </div>

    <div class="mt-12 grid gap-6 md:grid-cols-2">
      <?php
      $pillars = [
        ['Vision', 'To be a leading engineering and construction technology company delivering innovative and sustainable solutions across Africa.', 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z'],
        ['Mission', 'To provide world-class engineering, digital construction, and building technology solutions through innovation, quality, professionalism, and integrity.', 'M13 10V3L4 14h7v7l9-11h-7z'],
      ];
      foreach ($pillars as $i => $p): ?>
        <div class="rounded-2xl border border-white/10 bg-white/5 p-8" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
          <div class="grid h-14 w-14 place-items-center rounded-xl bg-white/10 text-white">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="<?= esc_attr($p[2]) ?>" /></svg>
          </div>
          <h3 class="mt-6 text-xl font-bold"><?= esc_html($p[0]) ?></h3>
          <p class="mt-3 leading-relaxed text-white/70"><?= esc_html($p[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Our Commitment -->
<section class="bg-paper-soft">
  <div class="mx-auto max-w-container-wide px-5 py-20 text-center md:px-8 md:py-24" data-aos="fade-up">
    <div class="mx-auto max-w-3xl">
      <span class="text-base font-semibold text-accent"><?php _e('Our Commitment', 'krativ'); ?></span>
      <h2 class="mt-4 text-3xl font-bold text-primary-dark md:text-4xl">
        <?php _e('Delivering smart engineering solutions that create lasting value for our clients, partners, and communities.', 'krativ'); ?>
      </h2>
    </div>
  </div>
</section>

<!-- Team -->
<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-28">
    <div class="mx-auto mb-14 max-w-2xl text-center" data-aos="fade-up">
      <div class="mb-4 flex items-center justify-center gap-2">
        <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
        <span class="text-sm font-semibold text-muted"><?php _e('Our Team', 'krativ'); ?></span>
      </div>
      <h2 class="text-4xl font-bold text-primary-dark md:text-5xl">
        <?php _e('Meet the', 'krativ'); ?> <span class="gradient-text"><?php _e('leadership', 'krativ'); ?></span>
      </h2>
    </div>

    <?php
    $team = [
      ['name' => 'Ankudey Ebenezer', 'title' => 'Engineering & Design Manager', 'bio' => 'BSc in Geomatic Engineering. Experienced in applying geospatial technologies to support land administration, planning, and infrastructure projects. Proficient in GIS software, CAD applications, photogrammetry, and spatial data processing.'],
      ['name' => 'Wilson Owusu', 'title' => 'Software Developer', 'bio' => 'BSc. Statistics and Computer Science. Detail-oriented Full-Stack Software Developer leading the development of TEG Ghana\'s digital platforms, including corporate websites, client portals, and cloud-based software solutions.'],
      ['name' => 'Ignatius', 'title' => 'Operations Officer', 'bio' => 'Construction and business management professional with expertise in LGS/structural engineering, project management, and digital construction technologies. Leading the transformation into a Digital LGS and Structural Engineering Company.'],
    ];
    ?>
    <div class="grid gap-8 md:grid-cols-3">
      <?php foreach ($team as $i => $m): ?>
        <div class="rounded-2xl bg-white p-8 text-center shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
          <span class="mx-auto grid h-20 w-20 place-items-center rounded-full gradient-bg text-2xl font-bold text-white"><?= esc_html(substr($m['name'], 0, 1)) ?></span>
          <h3 class="mt-6 text-xl font-bold text-primary-dark"><?= esc_html($m['name']) ?></h3>
          <p class="mt-1 text-sm font-semibold text-accent"><?= esc_html($m['title']) ?></p>
          <p class="mt-4 text-sm leading-relaxed text-muted"><?= esc_html($m['bio']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Regional Achievement Dashboard -->
<section class="bg-primary-navy text-white">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-28">
    <div class="mx-auto mb-14 max-w-2xl text-center" data-aos="fade-up">
      <div class="mb-4 flex items-center justify-center gap-2">
        <span class="h-2 w-2 rounded-full bg-white/40"></span>
        <span class="text-sm font-semibold text-white/70"><?php _e('Our Reach', 'krativ'); ?></span>
      </div>
      <h2 class="text-4xl font-bold md:text-5xl">
        <?php _e('Regional Achievement', 'krativ'); ?> <span class="text-white/60"><?php _e('Dashboard', 'krativ'); ?></span>
      </h2>
    </div>

    <?php
    $regions = [
      ['Greater Accra', '12,420m²'],
      ['Central Region', '1,730m²'],
      ['Volta Region', '550m²'],
      ['Western Region', '400m²'],
      ['Eastern Region', '9,000m²'],
      ['Brong Ahafo', '500m²'],
    ];
    $total = '24,600m²+';
    ?>
    <div class="grid gap-4 md:grid-cols-3 lg:grid-cols-6" data-aos="fade-up">
      <?php foreach ($regions as $i => $r): ?>
        <div class="rounded-xl border border-white/10 bg-white/5 p-6 text-center">
          <p class="text-sm font-medium text-white/70"><?= esc_html($r[0]) ?></p>
          <p class="mt-2 text-2xl font-bold"><?= esc_html($r[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="mt-4 rounded-xl bg-white/10 p-6 text-center" data-aos="fade-up" data-aos-delay="100">
      <p class="text-lg font-semibold text-white/80"><?php _e('Total Completed Area', 'krativ'); ?></p>
      <p class="mt-1 text-4xl font-bold"><?= esc_html($total) ?></p>
    </div>

    <div class="mt-12 grid gap-6 md:grid-cols-3" data-aos="fade-up">
      <?php foreach ([
        ['10+', 'Years of Experience'],
        ['5,000+', 'm² of Roofing Installed'],
        ['4,000+', 'm² of LGS Construction'],
      ] as $s): ?>
        <div class="rounded-xl border border-white/10 bg-white/5 p-6 text-center">
          <p class="text-3xl font-bold text-accent-cyan"><?= esc_html($s[0]) ?></p>
          <p class="mt-2 text-sm text-white/70"><?= esc_html($s[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Clients & Organizations -->
<section class="bg-paper-soft">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-28">
    <div class="mx-auto mb-14 max-w-2xl text-center" data-aos="fade-up">
      <div class="mb-4 flex items-center justify-center gap-2">
        <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
        <span class="text-sm font-semibold text-muted"><?php _e('Trusted By', 'krativ'); ?></span>
      </div>
      <h2 class="text-4xl font-bold text-primary-dark md:text-5xl">
        <?php _e('Major clients &amp;', 'krativ'); ?> <span class="gradient-text"><?php _e('organizations served', 'krativ'); ?></span>
      </h2>
    </div>

    <?php
    $clients = [
      ['First Love Church', 'Church Tower & Auditorium Roofing', 'East Legon & Miotso'],
      ['Hisense Ghana', 'Showroom & Office Building (LGS)', 'Legon'],
      ['KAFF University', 'Auditoriums & Worship Centres', 'Kasoa'],
      ['Commercial Stores & Shops', 'Roofing Supply & Installation', 'Achimota'],
      ['Private Residential Developers', 'Luxury Residential Buildings', 'Various Locations'],
      ['Industrial & Manufacturing Clients', 'Factory Buildings & Industrial Roofing', 'Various Locations'],
    ];
    ?>
    <div class="grid gap-4" data-aos="fade-up">
      <?php foreach ($clients as $i => $c): ?>
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl bg-white p-6 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md">
          <div class="min-w-0 flex-1">
            <h3 class="font-bold text-primary-dark"><?= esc_html($c[0]) ?></h3>
            <p class="text-sm text-muted"><?= esc_html($c[1]) ?></p>
          </div>
          <span class="shrink-0 text-sm font-medium text-accent"><?= esc_html($c[2]) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<?php
$cta_phone = get_field('phone', 'option') ?: '+233 545 095 099';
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
