  </main>

  <?php
  $address = get_field('address', 'option') ?: __('Accra, Ghana', 'krativ');
  $email   = get_field('email', 'option') ?: 'info@tegghana.com';
  $phone   = get_field('phone', 'option') ?: '+233 545 095 099';
  $socials = get_field('social_links', 'option');

  $quick_links = [
    ['Home', home_url('/')],
    ['About Us', home_url('/about')],
    ['Services', home_url('/services')],
    ['Projects', home_url('/projects')],
    ['Blog', home_url('/blog')],
  ];
  $service_links = [
    __('Light Gauge Steel Structures', 'krativ'),
    __('Roofing & Waterproofing', 'krativ'),
    __('Force Ceiling Systems', 'krativ'),
    __('Design Consultancy', 'krativ'),
    __('Cost Management & QS', 'krativ'),
  ];

  // Brand icon paths keyed by network.
  $social_paths = [
    'facebook'  => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
    'instagram' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0z',
    'x'         => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
    'twitter'   => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
    'linkedin'  => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
  ];
  $render_socials = !empty($socials) ? $socials : [
    ['network' => 'facebook', 'url' => '#'],
    ['network' => 'instagram', 'url' => '#'],
    ['network' => 'x', 'url' => '#'],
    ['network' => 'linkedin', 'url' => '#'],
  ];
  ?>

  <footer id="colophon" class="relative overflow-hidden bg-primary-navy text-white">
    <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2000&q=80" alt=""
         class="absolute inset-0 h-full w-full object-cover opacity-10" loading="lazy" />
    <div class="absolute inset-0 bg-gradient-to-br from-primary-navy via-primary-navy/95 to-primary-navy/90"></div>

    <div class="relative z-10">
    <div class="mx-auto max-w-container-wide px-5 py-16 md:px-8">
      <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-5">

        <!-- Logo, socials & newsletter -->
        <div class="lg:col-span-2">
          <a href="<?= esc_url(home_url('/')) ?>" class="mb-6 flex items-center gap-2.5">
            <?php if (has_custom_logo()): ?>
              <?= wp_get_attachment_image(get_theme_mod('custom_logo'), 'full', false, ['class' => 'max-h-16 w-auto brightness-0 invert', 'loading' => 'lazy', 'alt' => get_bloginfo('name'), 'style' => 'height:4rem;width:auto']) ?>
            <?php else: ?>
              <span class="grid h-9 w-9 place-items-center rounded-xl gradient-bg text-sm font-bold text-white">T</span>
              <span class="text-2xl font-bold"><?php bloginfo('name'); ?><span class="text-accent-cyan">.</span></span>
            <?php endif; ?>
          </a>

          <div class="mb-8 flex gap-3">
            <?php foreach ($render_socials as $social):
              $net = strtolower($social['network'] ?? '');
              if (empty($social['url']) || empty($social_paths[$net])) continue; ?>
              <?php
              $social_attrs = ['aria-label' => ucfirst($net)];
              if ($social['url'] !== '#') {
                $social_attrs['target'] = '_blank';
                $social_attrs['rel'] = 'noopener noreferrer';
              }
              \Krativ\Helpers\Components::button([
                'url'     => $social['url'],
                'base'    => 'grid place-items-center transition-colors duration-300',
                'size'    => 'clean',
                'class'   => 'h-10 w-10 rounded-full border border-white/20 text-white hover:border-accent-cyan hover:bg-accent-cyan',
                'content' => '<svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="' . esc_attr($social_paths[$net]) . '" /></svg>',
                'attrs'   => $social_attrs,
              ]); ?>
            <?php endforeach; ?>
          </div>

          <h3 class="mb-4 font-bold"><?php _e('Subscribe to our newsletter', 'krativ'); ?></h3>
          <p class="mb-4 max-w-sm text-sm text-white/60"><?php _e('Get updates on our latest projects, systems, and building solutions.', 'krativ'); ?></p>
          <form action="<?= esc_url(admin_url('admin-post.php')) ?>" method="post" class="flex max-w-sm gap-2">
            <input type="hidden" name="action" value="krativ_newsletter" />
            <input type="email" name="email" required placeholder="<?php esc_attr_e('Enter Your Email', 'krativ'); ?>"
                   class="flex-1 rounded-full border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 focus:border-accent-cyan focus:outline-none" />
            <?php \Krativ\Helpers\Components::button([
              'url' => '#',
              'base' => 'grid place-items-center transition-colors duration-300',
              'size' => 'clean',
              'class' => 'gradient-btn h-12 w-12 flex-shrink-0 rounded-full text-white',
              'content' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>',
              'attrs' => ['aria-label' => __('Subscribe', 'krativ')],
            ]); ?>
          </form>
        </div>

        <!-- Quick Link -->
        <div>
          <h3 class="mb-6 font-bold"><?php _e('Quick Link', 'krativ'); ?></h3>
          <ul class="space-y-3 text-sm">
            <?php foreach ($quick_links as [$label, $url]): ?>
              <li><a href="<?= esc_url($url) ?>" class="text-white/60 transition-colors hover:text-accent-cyan"><?= esc_html($label) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Services -->
        <div>
          <h3 class="mb-6 font-bold"><?php _e('Services', 'krativ'); ?></h3>
          <ul class="space-y-3 text-sm">
            <?php foreach ($service_links as $item): ?>
              <li><a href="<?= esc_url(home_url('/services')) ?>" class="text-white/60 transition-colors hover:text-accent-cyan"><?= esc_html($item) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Contact -->
        <div>
          <h3 class="mb-6 font-bold"><?php _e('Contact', 'krativ'); ?></h3>
          <ul class="space-y-3 text-sm">
            <li><a href="tel:<?= esc_attr(preg_replace('/[^\d+]/', '', $phone)) ?>" class="text-white/60 transition-colors hover:text-accent-cyan"><?= esc_html($phone) ?></a></li>
            <li><a href="mailto:<?= esc_attr(antispambot($email)) ?>" class="text-white/60 transition-colors hover:text-accent-cyan"><?= esc_html(antispambot($email)) ?></a></li>
            <li><span class="text-white/60"><?= wp_kses_post($address) ?></span></li>
          </ul>
        </div>

      </div>
    </div>

    <!-- Copyright -->
    <div class="border-t border-white/10">
      <div class="mx-auto max-w-container-wide px-5 py-6 text-center text-sm text-white/60 md:px-8">
        <?php printf(esc_html__('Copyright © %1$s %2$s | All Rights Reserved.', 'krativ'), date('Y'), esc_html(get_bloginfo('name'))); ?>
      </div>
    </div>
    </div>
  </footer>

</div>

<?php wp_footer(); ?>
</body>
</html>
