  </main>

  <?php
  $address = get_field('address', 'option');
  $email   = get_field('email', 'option');
  $phone   = get_field('phone', 'option');
  $socials = get_field('social_links', 'option');

  $col_solutions = [
    __('Light Gauge Steel Structures', 'krativ'),
    __('Roofing & Waterproofing', 'krativ'),
    __('Force Ceiling Systems', 'krativ'),
    __('Design Consultancy', 'krativ'),
    __('Cost Management & QS', 'krativ'),
  ];
  $col_industries = [
    __('About us', 'krativ'),
    __('Related Projects', 'krativ'),
    __('TEG Training ORG', 'krativ'),
    __('Careers', 'krativ'),
    __('Contact us', 'krativ'),
  ];
  $col_company = [
    __('Who We Are', 'krativ'),
    __('Our Team', 'krativ'),
    __('Products & Systems', 'krativ'),
    __('Applications & Services', 'krativ'),
  ];
  ?>

  <footer id="colophon" class="bg-navy text-paper">
    <div class="mx-auto max-w-container-wide px-5 py-16 md:px-8 md:py-20">

      <div class="flex flex-col gap-6 border-b border-paper/10 pb-10 md:flex-row md:items-start md:justify-between">
        <div class="flex items-center gap-2.5">
          <?php if (has_custom_logo()): ?>
            <?= wp_get_attachment_image(get_theme_mod('custom_logo'), 'full', false, ['class' => 'max-h-10 w-auto brightness-0 invert', 'loading' => 'lazy', 'alt' => get_bloginfo('name'), 'style' => 'height:2.5rem;width:auto']) ?>
          <?php else: ?>
            <span class="grid h-9 w-9 place-items-center rounded-xl gradient-bg text-sm font-bold text-white">T</span>
            <span class="text-xl font-bold"><?php bloginfo('name'); ?><span class="text-accent-cyan">.</span></span>
          <?php endif; ?>
        </div>
        <div class="font-mono text-[13px] leading-relaxed text-paper/60 md:text-right">
          <?php if ($address): ?>
            <p><?= wp_kses_post($address); ?></p>
          <?php else: ?>
            <p><?php _e('Accra, Ghana', 'krativ'); ?></p>
          <?php endif; ?>
          <p class="mt-1">
            <a href="tel:<?= esc_attr(preg_replace('/[^\d+]/', '', $phone ?: '+233545095099')); ?>" class="transition-colors hover:text-paper"><?= esc_html($phone ?: '+233 54 509 5099'); ?></a>
          </p>
          <p class="mt-1">
            <a href="mailto:<?= esc_attr(antispambot($email ?: 'info@tegghana.com')); ?>" class="transition-colors hover:text-paper"><?= esc_html(antispambot($email ?: 'info@tegghana.com')); ?></a>
          </p>
        </div>
      </div>

      <div class="grid gap-12 py-14 md:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1fr]">
        <div class="max-w-sm">
          <h2 class="text-3xl font-bold leading-tight md:text-4xl">
            <?php _e('Building beautiful,', 'krativ'); ?> <span class="gradient-text"><?php _e('elegant structures', 'krativ'); ?></span>
          </h2>
          <p class="mt-5 text-sm leading-relaxed text-paper/55">
            <?php _e('Designers and producers of load-bearing light gauge steel structures in Ghana — delivering safe, standards-compliant buildings for over 13 years.', 'krativ'); ?>
          </p>

          <div class="mt-7 flex items-center gap-3">
            <?php
            $default_socials = [
              ['network' => 'facebook',  'url' => '#'],
              ['network' => 'instagram', 'url' => '#'],
              ['network' => 'linkedin',  'url' => '#'],
              ['network' => 'x',         'url' => '#'],
            ];
            $render_socials = !empty($socials) ? $socials : $default_socials;
            foreach ($render_socials as $social):
              if (empty($social['url'])) continue; ?>
              <a href="<?= esc_url($social['url']); ?>"
                 aria-label="<?= esc_attr(ucfirst($social['network'] ?? 'social')); ?>"
                 class="grid h-9 w-9 place-items-center rounded-full border border-paper/20 text-paper/70 transition-colors hover:border-paper hover:text-paper"
                 <?= $social['url'] !== '#' ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                <span class="text-sm font-semibold"><?= esc_html(substr($social['network'] ?? 'x', 0, 1)); ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <div>
          <h3 class="text-sm font-semibold text-paper/40"><?php _e('Solutions', 'krativ'); ?></h3>
          <ul class="mt-5 space-y-3 text-sm text-paper/70">
            <?php foreach ($col_solutions as $item): ?>
              <li><a href="<?= esc_url(home_url('/services')) ?>" class="transition-colors hover:text-paper"><?= esc_html($item) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div>
          <h3 class="text-sm font-semibold text-paper/40"><?php _e('Industries', 'krativ'); ?></h3>
          <ul class="mt-5 space-y-3 text-sm text-paper/70">
            <?php foreach ($col_industries as $item): ?>
              <li><a href="<?= esc_url(home_url('/')) ?>" class="transition-colors hover:text-paper"><?= esc_html($item) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div>
          <h3 class="text-sm font-semibold text-paper/40"><?php _e('Company', 'krativ'); ?></h3>
          <ul class="mt-5 space-y-3 text-sm text-paper/70">
            <?php foreach ($col_company as $item): ?>
              <li><a href="<?= esc_url(home_url('/')) ?>" class="transition-colors hover:text-paper"><?= esc_html($item) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <div class="flex flex-col gap-4 border-t border-paper/10 pt-8 text-sm text-paper/40 sm:flex-row sm:items-center sm:justify-between">
        <p>&copy; <?= date('Y') ?> <?php bloginfo('name'); ?>. <?php _e('All Rights Reserved.', 'krativ'); ?></p>
        <div class="flex items-center gap-6">
          <a href="<?= esc_url(home_url('/privacy-policy')) ?>" class="transition-colors hover:text-paper"><?php _e('Privacy Policy', 'krativ'); ?></a>
          <a href="mailto:<?= esc_attr(antispambot($email ?: 'info@tegghana.com')); ?>" class="transition-colors hover:text-paper"><?= esc_html(antispambot($email ?: 'info@tegghana.com')); ?></a>
        </div>
      </div>
    </div>
  </footer>

</div>

<?php wp_footer(); ?>
</body>
</html>
