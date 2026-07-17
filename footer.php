  </main>

  <footer id="colophon" class="bg-brand-navy text-white">
    <div class="mx-auto max-w-container-default px-4 py-16">
      <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
        <div class="lg:col-span-2">
          <?php if (has_custom_logo()): ?>
            <div class="max-w-[180px] brightness-0 invert">
              <?php the_custom_logo(); ?>
            </div>
          <?php else: ?>
            <span class="text-2xl font-bold tracking-tight">
              <span class="text-brand-red">K</span>rativ
            </span>
          <?php endif; ?>
          <p class="mt-4 max-w-sm text-white/60">
            <?php _e('Engineering excellence through innovation, precision, and reliability.', 'krativ'); ?>
          </p>
        </div>

        <div>
          <h3 class="mb-4 text-sm font-semibold uppercase tracking-widest text-white/40">
            <?php _e('Quick Links', 'krativ'); ?>
          </h3>
          <?php if (has_nav_menu('footer')): ?>
            <?php wp_nav_menu([
              'theme_location' => 'footer',
              'container'      => false,
              'menu_class'     => 'space-y-3',
              'fallback_cb'    => false,
              'depth'          => 1,
            ]); ?>
          <?php else: ?>
            <ul class="space-y-3 text-white/60">
              <li><a href="<?= esc_url(home_url('/projects')) ?>" class="transition-colors hover:text-white"><?php _e('Projects', 'krativ'); ?></a></li>
              <li><a href="<?= esc_url(home_url('/services')) ?>" class="transition-colors hover:text-white"><?php _e('Services', 'krativ'); ?></a></li>
              <li><a href="<?= esc_url(home_url('/about')) ?>" class="transition-colors hover:text-white"><?php _e('About', 'krativ'); ?></a></li>
              <li><a href="<?= esc_url(home_url('/contact')) ?>" class="transition-colors hover:text-white"><?php _e('Contact', 'krativ'); ?></a></li>
            </ul>
          <?php endif; ?>
        </div>

        <div>
          <h3 class="mb-4 text-sm font-semibold uppercase tracking-widest text-white/40">
            <?php _e('Contact', 'krativ'); ?>
          </h3>
          <?php
          $address = get_field('address', 'option');
          $phone   = get_field('phone', 'option');
          $email   = get_field('email', 'option');
          $socials = get_field('social_links', 'option');
          ?>
          <address class="not-italic text-white/60 space-y-3">
            <?php if ($address): ?>
              <p><?= wp_kses_post($address); ?></p>
            <?php else: ?>
              <p><?php _e('123 Engineering Drive', 'krativ'); ?><br><?php _e('Accra, Ghana', 'krativ'); ?></p>
            <?php endif; ?>
            <?php if ($phone): ?>
              <p>
                <a href="tel:<?= esc_attr(preg_replace('/[^\d+]/', '', $phone)); ?>" class="transition-colors hover:text-white"><?= esc_html($phone); ?></a>
              </p>
            <?php endif; ?>
            <?php if ($email): ?>
              <p>
                <a href="mailto:<?= esc_attr(antispambot($email)); ?>" class="transition-colors hover:text-white"><?= esc_html(antispambot($email)); ?></a>
              </p>
            <?php endif; ?>
          </address>

          <?php if (!empty($socials)): ?>
            <ul class="mt-5 flex flex-wrap gap-4 text-sm">
              <?php foreach ($socials as $social): ?>
                <?php if (empty($social['url'])) continue; ?>
                <li>
                  <a href="<?= esc_url($social['url']); ?>"
                     class="text-white/60 transition-colors hover:text-white"
                     target="_blank" rel="noopener noreferrer">
                    <?= esc_html(ucfirst($social['network'] ?? '')); ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </div>

      <div class="mt-12 border-t border-white/10 pt-8 text-center text-sm text-white/40">
        &copy; <?= date('Y') ?> Krativ. <?php _e('All rights reserved.', 'krativ'); ?>
      </div>
    </div>
  </footer>

</div>

<?php wp_footer(); ?>
</body>
</html>
