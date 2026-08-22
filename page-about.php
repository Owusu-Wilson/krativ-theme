<?php
/**
 * Template Name: About
 * About page — full company profile.
 */
get_header();

get_template_part('template-parts/page-hero', null, [
    'eyebrow'  => __('About Us', 'krativ'),
    'title'    => __('Design, Engineering &amp; Technology Solutions for Modern Construction', 'krativ'),
    'subtitle' => __('TEG Ghana Limited — an engineering and construction company delivering smart, reliable building solutions across Ghana since 2015.', 'krativ'),
    'image'    => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2000&q=80',
]);
?>

<!-- ============================================================
     1. WHO WE ARE — asymmetric editorial layout
     ============================================================ -->
<section class="bg-paper overflow-hidden">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="grid gap-16 lg:grid-cols-12 lg:gap-8 items-center">

      <!-- Image column: breaks grid on purpose -->
      <div class="lg:col-span-5 relative" data-aos="fade-right">
        <div class="relative">
          <div class="absolute -top-4 -left-4 w-24 h-24 border-t-2 border-l-2 border-accent/30"></div>
          <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1000&q=80"
               alt="<?php esc_attr_e('TEG Ghana construction project', 'krativ'); ?>"
               class="aspect-[4/5] w-full object-cover shadow-2xl relative z-10" loading="lazy" />
          <div class="absolute -bottom-4 -right-4 w-32 h-32 bg-accent/5 z-0"></div>
        </div>
        
        <!-- Floating stat card -->
        <div class="hidden md:block absolute -bottom-8 -right-4 md:right-8 bg-white shadow-xl p-6 z-20 max-w-[200px]" data-aos="zoom-in" data-aos-delay="300">
          <p class="text-4xl font-bold text-accent">10+</p>
          <p class="text-sm text-muted mt-1 leading-tight"><?php _e('Years of proven excellence in Ghana', 'krativ'); ?></p>
        </div>
      </div>

      <!-- Content column -->
      <div class="lg:col-span-6 lg:col-start-7" data-aos="fade-up" data-aos-delay="150">
        <p class="text-sm font-semibold uppercase tracking-widest text-accent mb-4"><?php _e('Company Profile', 'krativ'); ?></p>
        <h2 class="text-3xl md:text-4xl font-bold leading-tight text-primary-dark mb-6">
          <?php _e('Building Ghana\'s Future with', 'krativ'); ?> <span class="gradient-text"><?php _e('Precision & Purpose', 'krativ'); ?></span>
        </h2>
        
        <div class="space-y-5 text-base leading-relaxed text-muted">
          <p class="text-lg text-ink font-medium"><?php _e('TEG Ghana Limited is an engineering and construction company providing smart, reliable, and elegant building solutions for residential, commercial, industrial, and development projects.', 'krativ'); ?></p>
          <p><?php _e('Since 2015, we have remained persistent and focused, making progressive advancements while building strong relationships and earning the trust of our clients through quality, innovation, and dependable project delivery.', 'krativ'); ?></p>
          <p><?php _e('We combine advanced digital technologies with modern construction methods to deliver high-quality solutions across Ghana and Africa. With a team of experienced professionals, TEG Ghana provides integrated engineering, construction, and technology solutions that meet international standards while promoting innovation, sustainability, and client satisfaction.', 'krativ'); ?></p>
        </div>

        <div class="mt-10 flex flex-wrap gap-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-accent/10 flex items-center justify-center text-accent">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="text-sm font-semibold text-ink">ISO-Aligned Processes</span>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-accent/10 flex items-center justify-center text-accent">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="text-sm font-semibold text-ink">BlueScope® Certified</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================================================
     2. SNAPSHOT STATS — bold dark strip with animated counters
     ============================================================ -->
<section class="bg-primary-navy text-white relative overflow-hidden">
  <!-- Background pattern -->
  <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>
  
  <div class="mx-auto max-w-container-wide px-5 py-16 md:px-8 md:py-24 relative z-10" data-aos="fade-up">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8 lg:gap-4">
      <?php foreach ([
        ['10+',       'Years of Experience',       'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['50+',       'Projects Completed',        'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
        ['24,600m²+', 'Total Built Area',          'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
        ['6',         'Regions Across Ghana',      'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064'],
      ] as $i => $s): ?>
        <div class="flex flex-col items-center text-center group" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
          <div class="w-14 h-14 rounded-full bg-white/10 flex items-center justify-center mb-4 group-hover:bg-accent/20 transition-colors duration-300">
            <svg class="w-6 h-6 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="<?= esc_attr($s[2]) ?>" />
            </svg>
          </div>
          <dd class="text-4xl md:text-5xl font-bold tracking-tight mb-2"><?= esc_html($s[0]) ?></dd>
          <dt class="text-sm text-white/60 uppercase tracking-wider font-medium"><?= esc_html($s[1]) ?></dt>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ============================================================
     3. OUR EXPERTISE — bento-style grid with icons
     ============================================================ -->
<section class="bg-paper-soft">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    
    <!-- Header -->
    <div class="max-w-2xl mb-16" data-aos="fade-up">
      <p class="text-sm font-semibold uppercase tracking-widest text-accent mb-3"><?php _e('What We Do', 'krativ'); ?></p>
      <h2 class="text-3xl md:text-4xl font-bold leading-tight text-primary-dark mb-4">
        <?php _e('Our', 'krativ'); ?> <span class="gradient-text"><?php _e('Expertise', 'krativ'); ?></span>
      </h2>
      <p class="text-base leading-relaxed text-muted">
        <?php _e('A focused set of specialisms built over a decade of delivery. For the full service breakdown, visit our Services page.', 'krativ'); ?>
      </p>
    </div>

    <!-- Bento Grid -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3" data-aos="fade-up" data-aos-delay="100">
      <?php 
      $expertise = [
        ['Light Gauge Steel (LGS) Trusses & Building Systems', 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
        ['BlueScope® Roofing Supply & Installation', 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z'],
        ['GIS, Drone Surveying & Geospatial Intelligence', 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 7m0 13V7'],
        ['BIM & Digital Design Solutions', 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ['Hiteknova Machines, Software & Manufacturing Solutions', 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
        ['Turnkey Design–Build Construction Projects', 'M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z'],
        ['Professional Training in LGS Engineering & Construction Technology', 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
      ];
      foreach ($expertise as $i => $item): ?>
        <div class="group relative bg-white border border-line p-6 md:p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
          <div class="flex items-start gap-4">
            <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-accent/10 flex items-center justify-center text-accent group-hover:bg-accent group-hover:text-white transition-colors duration-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="<?= esc_attr($item[1]) ?>" />
              </svg>
            </div>
            <div>
              <h3 class="font-semibold text-ink text-lg leading-snug mb-2"><?= wp_kses($item[0], []) ?></h3>
              <div class="w-8 h-0.5 bg-accent/30 group-hover:w-16 group-hover:bg-accent transition-all duration-300"></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="mt-12 text-center">
      <?php \Krativ\Helpers\Components::button([
          'url'     => home_url('/services'),
          'label'   => __('View all services', 'krativ'),
          'variant' => 'outline',
          'icon'    => 'arrow-right',
      ]); ?>
    </div>
  </div>
</section>

<!-- ============================================================
     4. VISION / MISSION / COMMITMENT — editorial overlay panel
     ============================================================ -->
<section class="relative overflow-hidden bg-primary-navy text-white">
  <img src="https://images.unsplash.com/photo-1541976590-713941681591?w=2000&q=80"
       alt=""
       class="absolute inset-0 h-full w-full object-cover opacity-20" loading="lazy" />
  <div class="absolute inset-0 bg-gradient-to-b from-primary-navy via-primary-navy/95 to-primary-navy"></div>

  <div class="relative mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="grid gap-12 lg:grid-cols-[1fr_2fr]">

      <!-- Vision -->
      <div class="relative" data-aos="fade-up">
        <span class="pointer-events-none absolute -left-2 -top-10 select-none text-[7rem] font-bold leading-none text-white/5 md:text-[9rem]">01</span>
        <p class="relative text-lg font-semibold uppercase tracking-widest text-accent-teal"><?php _e('Vision', 'krativ'); ?></p>
        <p class="relative mt-4 text-2xl font-medium leading-snug md:text-[1.75rem]">
          <?php _e('To be a leading engineering and construction technology company delivering innovative and sustainable solutions across Africa.', 'krativ'); ?>
        </p>
      </div>

      <!-- Divider -->
      <div class="hidden border-l border-white/15 lg:block"></div>

      <!-- Mission -->
      <div class="relative -mt-2 lg:col-start-2 lg:row-start-1 lg:pl-14" data-aos="fade-up" data-aos-delay="100">
        <span class="pointer-events-none absolute -left-4 -top-10 select-none text-[7rem] font-bold leading-none text-white/5 md:text-[9rem] lg:left-6">02</span>
        <p class="relative text-lg font-semibold uppercase tracking-widest text-accent-teal"><?php _e('Mission', 'krativ'); ?></p>
        <p class="relative mt-4 text-2xl font-medium leading-snug md:text-[1.75rem]">
          <?php _e('To provide world-class engineering, digital construction, and building technology solutions through innovation, quality, professionalism, and integrity.', 'krativ'); ?>
        </p>
      </div>
    </div>

   
  </div>
</section>
 

<!-- ============================================================
     6. STANDARDS & CERTIFICATIONS — icon badge grid
     ============================================================ -->
<section class="bg-paper-soft">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-24">
    <div class="mx-auto mb-14 max-w-2xl text-center" data-aos="fade-up">
      <p class="text-sm font-semibold uppercase tracking-widest text-accent"><?php _e('Quality Assurance', 'krativ'); ?></p>
      <h2 class="mt-4 text-3xl font-bold leading-tight text-primary-dark md:text-4xl">
        <?php _e('Standards &amp;', 'krativ'); ?> <span class="gradient-text"><?php _e('Certifications', 'krativ'); ?></span>
      </h2>
    </div>
 
    <?php
    $standards = [
      [
        'name' => 'Ghana Standards Authority',
        'code' => 'GSA',
        'desc' => 'National standards body — all materials and workmanship conform to Ghana Standards Authority requirements for construction quality and safety.',
        'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
      ],
      [
        'name' => 'Ghana Building Code',
        'code' => 'GS 1207:2018',
        'desc' => 'Compliance with the Ghana Building Code governing structural design, material performance, and construction practice for building projects.',
        'icon' => 'M3 21h18M4 21V8l8-5 8 5v13M9 21v-6h6v6',
      ],
      [
        'name' => 'BlueScope Steel Technical',
        'code' => 'BlueScope® Specs',
        'desc' => 'Authorised installer and supplier operating under BlueScope Steel\'s technical specifications for roofing systems, fixing details, and warranty requirements.',
        'icon' => 'M4 6h16M4 12h16M4 18h7',
      ],
      [
        'name' => 'Eurocode Structural Standards',
        'code' => 'EN 1990–EN 1999',
        'desc' => 'LGS structural design carried out in accordance with Eurocode principles covering basis of structural design, actions, and steel construction.',
        'icon' => 'M12 2l9 4.5v9L12 20l-9-4.5v-9L12 2z',
      ],
    ];
    ?>
 
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($standards as $i => $row): ?>
        <div class="flex flex-col rounded-2xl bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
             data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
          <div class="grid h-12 w-12 place-items-center rounded-xl bg-accent/10 text-accent">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
              <path stroke-linecap="round" stroke-linejoin="round" d="<?= esc_attr($row['icon']) ?>" />
            </svg>
          </div>
          <span class="mt-5 inline-block w-fit rounded bg-primary-navy/5 px-2.5 py-1 text-xs font-bold uppercase tracking-wider text-primary-navy">
            <?= esc_html($row['code']) ?>
          </span>
          <h3 class="mt-3 text-base font-bold text-primary-dark"><?= esc_html($row['name']) ?></h3>
          <p class="mt-2 text-sm leading-relaxed text-muted"><?= esc_html($row['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
 


<!-- ============================================================
     7. TESTIMONIALS — carousel with navigation
     ============================================================ -->
<section class="bg-paper overflow-hidden">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12" data-aos="fade-up">
      <div class="max-w-2xl">
        <p class="text-sm font-semibold uppercase tracking-widest text-accent mb-3"><?php _e('Client Feedback', 'krativ'); ?></p>
        <h2 class="text-3xl md:text-4xl font-bold leading-tight text-primary-dark">
          <?php _e('What our clients', 'krativ'); ?> <span class="gradient-text"><?php _e('say', 'krativ'); ?></span>
        </h2>
      </div>
      
      <!-- Carousel Controls -->
      <div class="flex items-center gap-3">
        <?php \Krativ\Helpers\Components::button([
          'tag'     => 'button',
          'base'    => 'flex items-center justify-center transition-all duration-300 disabled:opacity-30',
          'size'    => 'clean',
          'class'   => 'testimonial-prev w-12 h-12 rounded-full border-2 border-line text-muted hover:border-accent hover:text-accent hover:bg-accent/5',
          'content' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>',
          'attrs'   => ['aria-label' => __('Previous testimonial', 'krativ')],
        ]); ?>
        <?php \Krativ\Helpers\Components::button([
          'tag'     => 'button',
          'base'    => 'flex items-center justify-center transition-all duration-300 disabled:opacity-30',
          'size'    => 'clean',
          'class'   => 'testimonial-next w-12 h-12 rounded-full border-2 border-line text-muted hover:border-accent hover:text-accent hover:bg-accent/5',
          'content' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>',
          'attrs'   => ['aria-label' => __('Next testimonial', 'krativ')],
        ]); ?>
      </div>
    </div>

    <!-- Carousel Container -->
    <div class="testimonial-carousel relative" data-aos="fade-up" data-aos-delay="100">
      <div class="testimonial-track flex transition-transform duration-500 ease-out will-change-transform">
        <?php
        $testimonials = [
          [
            'quote'  => 'TEG Ghana delivered our church roofing project with exceptional professionalism, excellent workmanship and timely completion. Their team exceeded our expectations at every stage of the project.',
            'name'   => 'Project Committee',
            'org'    => 'First Love Church',
            'rating' => 5,
          ],
          [
            'quote'  => 'The roofing installation was completed safely, efficiently and within schedule. The quality of materials and workmanship was excellent. We highly recommend their services.',
            'name'   => 'Property Owner',
            'org'    => 'Mile 7 Commercial Stores & Shops',
            'rating' => 5,
          ],
          [
            'quote'  => 'The Light Gauge Steel building was completed to a very high standard. The team\'s engineering expertise and project coordination were outstanding throughout the entire process.',
            'name'   => 'Project Development Team',
            'org'    => 'TEG Ghana Client',
            'rating' => 5,
          ],
          [
            'quote'  => 'Working with TEG Ghana transformed our approach to construction. Their digital solutions and attention to detail saved us both time and resources on our development project.',
            'name'   => 'Operations Director',
            'org'    => 'Accra Residential Developments',
            'rating' => 5,
          ],
          [
            'quote'  => 'Their training program equipped our team with practical LGS engineering skills. The knowledge transfer was comprehensive and the ongoing support has been invaluable.',
            'name'   => 'Technical Lead',
            'org'    => 'Ghana Construction Institute',
            'rating' => 5,
          ],
        ];
        foreach ($testimonials as $t):
        ?>
          <div class="testimonial-slide w-full md:w-1/2 lg:w-1/3 flex-shrink-0 px-3 first:pl-0 last:pr-0">
            <div class="h-full bg-white p-8 md:p-10 border border-line hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
              <!-- Stars -->
              <div class="flex gap-1 mb-6">
                <?php for ($i = 0; $i < $t['rating']; $i++): ?>
                  <svg class="w-5 h-5 text-accent" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <?php endfor; ?>
              </div>
              
              <svg class="h-8 w-8 text-accent/20 mb-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
              </svg>
              
              <p class="flex-1 text-base leading-relaxed text-muted mb-8">"<?= esc_html($t['quote']) ?>"</p>
              
              <div class="border-t border-line pt-6 flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-primary-navy/10 flex items-center justify-center text-primary-navy font-bold text-sm">
                  <?= esc_html(substr($t['name'], 0, 1)) ?>
                </div>
                <div>
                  <p class="font-semibold text-primary-dark"><?= esc_html($t['name']) ?></p>
                  <p class="text-sm text-muted"><?= wp_kses($t['org'], []) ?></p>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Dots Indicator -->
    <div class="flex justify-center gap-2 mt-8 testimonial-dots">
      <!-- Populated by JS -->
    </div>

  </div>
</section>

<script>
(function() {
  const track = document.querySelector('.testimonial-track');
  const slides = document.querySelectorAll('.testimonial-slide');
  const prevBtn = document.querySelector('.testimonial-prev');
  const nextBtn = document.querySelector('.testimonial-next');
  const dotsContainer = document.querySelector('.testimonial-dots');
  
  if (!track || slides.length === 0) return;
  
  let currentIndex = 0;
  let slidesPerView = 1;
  
  function getSlidesPerView() {
    if (window.innerWidth >= 1024) return 3;
    if (window.innerWidth >= 768) return 2;
    return 1;
  }
  
  function updateSlidesPerView() {
    slidesPerView = getSlidesPerView();
    updateCarousel();
    generateDots();
  }
  
  function updateCarousel() {
    const slideWidth = slides[0].offsetWidth;
    track.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
    
    // Update buttons
    if (prevBtn) prevBtn.disabled = currentIndex === 0;
    if (nextBtn) nextBtn.disabled = currentIndex >= slides.length - slidesPerView;
    
    // Update dots
    const dots = dotsContainer.querySelectorAll('button');
    dots.forEach((dot, i) => {
      if (i === currentIndex) {
        dot.classList.add('bg-accent', 'w-8');
        dot.classList.remove('bg-line', 'w-2');
      } else {
        dot.classList.remove('bg-accent', 'w-8');
        dot.classList.add('bg-line', 'w-2');
      }
    });
  }
  
  function generateDots() {
    if (!dotsContainer) return;
    dotsContainer.innerHTML = '';
    const maxIndex = Math.max(0, slides.length - slidesPerView);
    for (let i = 0; i <= maxIndex; i++) {
      const dot = document.createElement('button');
      dot.className = 'h-2 rounded-full transition-all duration-300 ' + (i === currentIndex ? 'bg-accent w-8' : 'bg-line w-2');
      dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      dot.addEventListener('click', () => {
        currentIndex = i;
        updateCarousel();
      });
      dotsContainer.appendChild(dot);
    }
  }
  
  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      if (currentIndex > 0) {
        currentIndex--;
        updateCarousel();
      }
    });
  }
  
  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      if (currentIndex < slides.length - slidesPerView) {
        currentIndex++;
        updateCarousel();
      }
    });
  }
  
  window.addEventListener('resize', () => {
    const newSlidesPerView = getSlidesPerView();
    if (newSlidesPerView !== slidesPerView) {
      currentIndex = Math.min(currentIndex, Math.max(0, slides.length - newSlidesPerView));
      updateSlidesPerView();
    } else {
      updateCarousel();
    }
  });
  
  // Touch support
  let startX = 0;
  let isDragging = false;
  
  track.addEventListener('touchstart', (e) => {
    startX = e.touches[0].clientX;
    isDragging = true;
  }, { passive: true });
  
  track.addEventListener('touchmove', () => {
    if (!isDragging) return;
  }, { passive: true });
  
  track.addEventListener('touchend', (e) => {
    if (!isDragging) return;
    isDragging = false;
    const endX = e.changedTouches[0].clientX;
    const diff = startX - endX;
    
    if (Math.abs(diff) > 50) {
      if (diff > 0 && currentIndex < slides.length - slidesPerView) {
        currentIndex++;
      } else if (diff < 0 && currentIndex > 0) {
        currentIndex--;
      }
      updateCarousel();
    }
  }, { passive: true });
  
  // Init
  updateSlidesPerView();
})();
</script>

<?php get_footer(); ?>