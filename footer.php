</main>

  <?php
  $address = teg_field('address', 'option') ?: __('Accra, Ghana', 'krativ');
  $email   = teg_field('email', 'option') ?: 'info@tegghana.com';
  $phone   = teg_field('phone', 'option') ?: '+233 545 095 099';
  $socials = teg_field('social_links', 'option');

  // Quick Links — editable per section via Theme Settings → Footer.
  $quick_links = [];
  $ql_raw = function_exists('get_field') ? teg_field('footer_quick_links', 'option') : null;
  if (is_array($ql_raw) && !empty($ql_raw)) {
    foreach ($ql_raw as $row) {
      $link = $row['link'] ?? null;
      if (is_array($link) && !empty($link['url'])) {
        $quick_links[] = [
          $link['title'] ?: __('Untitled', 'krativ'),
          $link['url'],
          $link['target'] ?? '',
        ];
      }
    }
  }
  if (empty($quick_links)) {
    $quick_links = [
      ['Home', home_url('/'), ''],
      ['About Us', home_url('/about'), ''],
      ['Services', home_url('/services'), ''],
      ['Projects', home_url('/projects'), ''],
      ['Blog', home_url('/journal'), ''],
    ];
  }

  // Services — editable per section via Theme Settings → Footer. Falls back to CPT.
  $service_links = [];
  $sl_raw = function_exists('get_field') ? teg_field('footer_services_links', 'option') : null;
  if (is_array($sl_raw) && !empty($sl_raw)) {
    foreach ($sl_raw as $row) {
      $link = $row['link'] ?? null;
      if (is_array($link) && !empty($link['url'])) {
        $service_links[] = [
          'label'  => $link['title'] ?: __('Untitled', 'krativ'),
          'url'    => $link['url'],
          'target' => $link['target'] ?? '',
        ];
      }
    }
  }
  if (empty($service_links)) {
    $service_query = new WP_Query([
      'post_type'      => 'service',
      'posts_per_page' => 8,
      'post_status'    => 'publish',
      'orderby'        => 'menu_order title',
      'order'          => 'ASC',
      'no_found_rows'  => true,
    ]);
    if ($service_query->have_posts()) {
      while ($service_query->have_posts()) {
        $service_query->the_post();
        $service_links[] = [
          'label'  => get_the_title(),
          'url'    => get_permalink(),
          'target' => '',
        ];
      }
      wp_reset_postdata();
    }
  }
  if (empty($service_links)) {
    // Synced with front-page / archive fallback via single source of truth.
    $service_links = array_map(function ($item) {
      return ['label' => $item['label'], 'url' => $item['url'], 'target' => ''];
    }, \Krativ\Helpers\Services::forFooterFallback());
  }
  // Enforce 2-column limit: max 8 services (4 per column).
  $service_links = array_slice($service_links, 0, 8);

  // Brand icon paths keyed by network.
  $social_paths = [
    'facebook'  => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
    'instagram' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0z',
    'x'         => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
    'twitter'   => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
    'linkedin'  => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
    'youtube'   => 'M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z',
    'whatsapp'  => 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-1.102-.982-1.846-2.194-2.062-2.564-.216-.37-.023-.57.163-.754.164-.165.371-.428.556-.642.185-.214.247-.36.37-.601.124-.24.062-.452-.031-.636-.094-.184-.67-1.618-.918-2.216-.242-.582-.487-.502-.67-.511-.173-.008-.371-.01-.57-.01-.199 0-.521.074-.794.372-.273.297-1.045 1.02-1.045 2.49s1.07 2.888 1.22 3.088c.149.2 2.11 3.22 5.11 4.52.714.31 1.27.495 1.704.634.714.226 1.363.194 1.875.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.273-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z',
    'default'   => 'M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12c0-5.523-4.477-10-10-10z',
  ];
  $render_socials = is_array($socials) && !empty($socials) ? $socials : [
    ['network' => 'facebook', 'url' => '#'],
    ['network' => 'instagram', 'url' => '#'],
    ['network' => 'x', 'url' => '#'],
    ['network' => 'linkedin', 'url' => '#'],
  ];
  ?>

  <footer id="colophon" class="relative overflow-hidden text-white">
    <!-- Background image with dark overlay -->
    <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2000&q=80" alt=""
         class="absolute inset-0 h-full w-full object-cover opacity-10" loading="lazy" />
    
    <!-- Gradient overlay - vibrant gradient from navy to teal/cyan -->
    <div class="absolute inset-0 bg-gradient-to-br from-primary-navy via-[#1a365d] to-[#0d9488]"></div>

    <div class="relative z-10">
    <div class="mx-auto max-w-container-wide px-5 py-12 md:px-8 md:py-16">
      <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-6">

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

          <p class="mb-6 max-w-sm text-sm leading-relaxed text-white/80">
            <?php _e('Engineering and construction company delivering smart, reliable, and elegant building solutions since 2015.', 'krativ'); ?>
          </p>

          <div class="mb-8 flex gap-3">
            <?php foreach ($render_socials as $social):
              $net = strtolower($social['network'] ?? '');
              if (empty($social['url'])) continue;
              $icon_path = $social_paths[$net] ?? $social_paths['default']; ?>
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
                'class'   => 'h-10 w-10 rounded-full border border-white/30 text-white hover:border-white hover:bg-white/20',
                'content' => '<svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="' . esc_attr($icon_path) . '" /></svg>',
                'attrs'   => $social_attrs,
              ]); ?>
            <?php endforeach; ?>
          </div>

        </div>

        <!-- Quick Link -->
        <div>
          <h3 class="mb-6 font-bold text-white"><?php _e('Quick Link', 'krativ'); ?></h3>
          <ul class="space-y-3 text-sm">
            <?php foreach ($quick_links as $ql):
              [$label, $url, $target] = array_pad($ql, 3, '');
              $ql_attrs = $target === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '';
            ?>
              <li><a href="<?= esc_url($url) ?>"<?= $ql_attrs ?> class="text-white/70 transition-colors hover:text-white hover:underline"><?= esc_html($label) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Services — 2 columns (max 8, 4 per column) -->
        <div class="lg:col-span-2">
          <h3 class="mb-6 font-bold text-white"><?php _e('Services', 'krativ'); ?></h3>
          <ul class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <?php foreach ($service_links as $item):
              $s_target = $item['target'] ?? '';
              $s_attrs = $s_target === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '';
            ?>
              <li><a href="<?= esc_url($item['url']) ?>"<?= $s_attrs ?> class="text-white/70 transition-colors hover:text-white hover:underline"><?= esc_html($item['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Contact -->
        <div>
          <h3 class="mb-6 font-bold text-white"><?php _e('Contact', 'krativ'); ?></h3>
          <ul class="space-y-3 text-sm">
            <li><a href="tel:<?= esc_attr(preg_replace('/[^\d+]/', '', $phone)) ?>" class="text-white/70 transition-colors hover:text-white hover:underline"><?= esc_html($phone) ?></a></li>
            <li><a href="mailto:<?= esc_attr(antispambot($email)) ?>" class="text-white/70 transition-colors hover:text-white hover:underline"><?= esc_html(antispambot($email)) ?></a></li>
            <li><span class="text-white/70"><?= wp_kses_post($address) ?></span></li>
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

<?php get_template_part('template-parts/whatsapp-float'); ?>

<?php wp_footer(); ?>
</body>
</html>