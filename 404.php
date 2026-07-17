<?php get_header(); ?>

<section class="flex min-h-screen flex-col items-center justify-center bg-ink px-5 text-center text-paper">
  <div class="font-mono text-[11px] uppercase tracking-[0.3em] text-paper/40"><?php _e('Error 404', 'krativ'); ?></div>
  <h1 class="mt-6 max-w-xl text-4xl font-light leading-[1.1] tracking-tight md:text-6xl">
    <?php _e('This ground hasn&rsquo;t been surveyed', 'krativ'); ?>
  </h1>
  <p class="mt-5 max-w-md text-sm leading-relaxed text-paper/55">
    <?php _e('The page you&rsquo;re looking for doesn&rsquo;t exist or has been moved.', 'krativ'); ?>
  </p>
  <a href="<?= esc_url(home_url('/')); ?>"
     class="mt-10 inline-flex items-center gap-2 rounded-md bg-paper px-7 py-4 font-mono text-[11px] uppercase tracking-[0.2em] text-ink transition-colors hover:bg-white">
    <?php _e('Back to Home', 'krativ'); ?><span aria-hidden="true">&#8599;</span>
  </a>
</section>

<?php get_footer(); ?>
