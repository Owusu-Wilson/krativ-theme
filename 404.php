<?php get_header(); ?>

<section class="flex min-h-screen flex-col items-center justify-center bg-paper px-5 text-center text-navy">
  <div class="text-2xl font-semibold text-accent md:text-3xl"><?php _e('Error 404', 'krativ'); ?></div>
  <h1 class="mt-6 max-w-xl text-4xl font-light leading-[1.1] tracking-tight md:text-6xl">
    <?php _e('This page is still under construction', 'krativ'); ?>
  </h1>
  <p class="mt-5 max-w-md text-sm leading-relaxed text-navy/55">
    <?php _e('The page you&rsquo;re looking for doesn&rsquo;t exist or has been moved.', 'krativ'); ?>
  </p>
  <?php \Krativ\Helpers\Components::button([
    'url' => home_url('/'),
    'label' => __('Back to Home', 'krativ'),
    'variant' => 'secondary',
    'class' => 'mt-10',
    'icon' => 'diagonal',
  ]); ?>
</section>

<?php get_footer(); ?>
