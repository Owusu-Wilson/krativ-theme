  </main>

  <?php
  $address = get_field('address', 'option');
  $email   = get_field('email', 'option');
  $phone   = get_field('phone', 'option');
  $socials = get_field('social_links', 'option');

  $col_solutions = [
    __('Exploration & Survey', 'krativ'),
    __('Mine Planning', 'krativ'),
    __('Mining Operations', 'krativ'),
    __('Fleet Management', 'krativ'),
    __('Environmental Management', 'krativ'),
  ];
  $col_industries = [
    __('About us', 'krativ'),
    __('Journal', 'krativ'),
    __('Careers', 'krativ'),
    __('Contact us', 'krativ'),
    __('Testimonials', 'krativ'),
  ];
  $col_company = [
    __('Help Center', 'krativ'),
    __('Documentation', 'krativ'),
    __('API Reference', 'krativ'),
    __('Status', 'krativ'),
  ];
  ?>

  <footer id="colophon" class="bg-ink text-paper">
    <div class="mx-auto max-w-container-wide px-5 py-16 md:px-8 md:py-20">

      <div class="flex flex-col gap-6 border-b border-paper/10 pb-10 md:flex-row md:items-start md:justify-between">
        <div class="flex items-center gap-2.5">
          <?php if (has_custom_logo()): ?>
            <span class="max-w-[150px] brightness-0 invert"><?php the_custom_logo(); ?></span>
          <?php else: ?>
            <span class="grid h-8 w-8 place-items-center rounded-full border border-paper/40 text-[13px]">&#9670;</span>
            <span class="text-lg font-semibold uppercase tracking-[0.35em]"><?php bloginfo('name'); ?></span>
          <?php endif; ?>
        </div>
        <div class="font-mono text-[13px] leading-relaxed text-paper/60 md:text-right">
          <?php if ($address): ?>
            <p><?= wp_kses_post($address); ?></p>
          <?php else: ?>
            <p><?php _e('410 Sandtown, California 94001, USA', 'krativ'); ?></p>
          <?php endif; ?>
          <p class="mt-1">
            <a href="mailto:<?= esc_attr(antispambot($email ?: 'info@company.com')); ?>" class="transition-colors hover:text-paper"><?= esc_html(antispambot($email ?: 'info@company.com')); ?></a>
          </p>
        </div>
      </div>

      <div class="grid gap-12 py-14 md:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1fr]">
        <div class="max-w-sm">
          <h2 class="text-3xl font-medium leading-[1.15] tracking-tight md:text-4xl">
            <?php _e('Building Tomorrow&rsquo;s Mining Industry', 'krativ'); ?>
          </h2>
          <p class="mt-5 text-sm leading-relaxed text-paper/55">
            <?php _e('Providing safe and efficient mining solutions with advanced technology and responsibility at the core of every operation.', 'krativ'); ?>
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
                <span class="font-mono text-[11px] uppercase"><?= esc_html(substr($social['network'] ?? 'x', 0, 1)); ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <div>
          <h3 class="font-mono text-[11px] uppercase tracking-[0.2em] text-paper/40"><?php _e('Solutions', 'krativ'); ?></h3>
          <ul class="mt-5 space-y-3 text-sm text-paper/70">
            <?php foreach ($col_solutions as $item): ?>
              <li><a href="<?= esc_url(home_url('/services')) ?>" class="transition-colors hover:text-paper"><?= esc_html($item) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div>
          <h3 class="font-mono text-[11px] uppercase tracking-[0.2em] text-paper/40"><?php _e('Industries', 'krativ'); ?></h3>
          <ul class="mt-5 space-y-3 text-sm text-paper/70">
            <?php foreach ($col_industries as $item): ?>
              <li><a href="<?= esc_url(home_url('/')) ?>" class="transition-colors hover:text-paper"><?= esc_html($item) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div>
          <h3 class="font-mono text-[11px] uppercase tracking-[0.2em] text-paper/40"><?php _e('Company', 'krativ'); ?></h3>
          <ul class="mt-5 space-y-3 text-sm text-paper/70">
            <?php foreach ($col_company as $item): ?>
              <li><a href="<?= esc_url(home_url('/')) ?>" class="transition-colors hover:text-paper"><?= esc_html($item) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <div class="flex flex-col gap-4 border-t border-paper/10 pt-8 font-mono text-[12px] uppercase tracking-[0.15em] text-paper/40 sm:flex-row sm:items-center sm:justify-between">
        <p>&copy; <?= date('Y') ?> <?php bloginfo('name'); ?>. <?php _e('All Rights Reserved.', 'krativ'); ?></p>
        <div class="flex items-center gap-6">
          <a href="<?= esc_url(home_url('/privacy-policy')) ?>" class="transition-colors hover:text-paper"><?php _e('Privacy Policy', 'krativ'); ?></a>
          <a href="mailto:<?= esc_attr(antispambot($email ?: 'info@company.com')); ?>" class="transition-colors hover:text-paper"><?= esc_html(antispambot($email ?: 'info@company.com')); ?></a>
        </div>
      </div>
    </div>
  </footer>

</div>

<?php wp_footer(); ?>
</body>
</html>
