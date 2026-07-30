<?php get_header(); ?>

<section class="flex min-h-screen flex-col items-center justify-center bg-paper px-5 text-center text-navy">
  <div class="text-2xl font-semibold text-accent md:text-3xl"><?php _e('Error 404', 'krativ'); ?></div>
  <h1 class="mt-6 max-w-4xl text-3xl font-light leading-[1.1] tracking-tight md:text-5xl">
    <?php _e('We couldn\'t find the page you\'re looking for. It may have been moved, or no longer exists.', 'krativ'); ?>
  </h1>
   
  <?php \Krativ\Helpers\Components::button([
    'url' => home_url('/'),
    'label' => __('Back to Home', 'krativ'),
    'variant' => 'secondary',
    'class' => 'mt-10',
    'icon' => 'diagonal',
  ]); ?>
</section>

<?php get_footer(); ?>
