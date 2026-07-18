<?php get_header(); ?>

<section class="flex min-h-screen flex-col items-center justify-center bg-navy px-5 text-center text-paper">
  <div class="text-sm font-semibold text-paper/40"><?php _e('Error 404', 'krativ'); ?></div>
  <h1 class="mt-6 max-w-xl text-4xl font-light leading-[1.1] tracking-tight md:text-6xl">
    <?php _e('This page is still under construction', 'krativ'); ?>
  </h1>
  <p class="mt-5 max-w-md text-sm leading-relaxed text-paper/55">
    <?php _e('The page you&rsquo;re looking for doesn&rsquo;t exist or has been moved.', 'krativ'); ?>
  </p>
  <a href="<?= esc_url(home_url('/')); ?>"
     class="mt-10 inline-flex items-center gap-2 rounded-md bg-paper px-7 py-4 text-sm font-semibold text-ink transition-colors hover:bg-white">
    <?php _e('Back to Home', 'krativ'); ?><span aria-hidden="true">&#8599;</span>
  </a>
</section>

<?php get_footer(); ?>
