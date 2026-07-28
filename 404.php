<?php get_header(); ?>

<section class="flex min-h-screen flex-col items-center justify-center bg-paper px-5 text-center text-navy">
  <div class="text-2xl font-semibold text-accent md:text-3xl"><?php _e('Error 404', 'krativ'); ?></div>
  <h1 class="mt-6 max-w-xl text-4xl font-light leading-[1.1] tracking-tight md:text-6xl">
    <?php _e('This page is still under construction', 'krativ'); ?>
  </h1>
  <p class="mt-5 max-w-md text-sm leading-relaxed text-navy/55">
    <?php _e('The page you&rsquo;re looking for doesn&rsquo;t exist or has been moved.', 'krativ'); ?>
  </p>
  <a href="<?= esc_url(home_url('/')); ?>"
     class="mt-10 inline-flex items-center gap-2 rounded-md bg-navy px-7 py-4 text-sm font-semibold text-paper transition-colors hover:bg-navy-soft">
    <?php _e('Back to Home', 'krativ'); ?><span aria-hidden="true">&#8599;</span>
  </a>
</section>

<?php get_footer(); ?>
