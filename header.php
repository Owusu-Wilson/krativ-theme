<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
</head>
<body <?php body_class('antialiased bg-paper text-ink font-sans'); ?>>

<?php wp_body_open(); ?>

<?php
$nav_links = [
  ['label' => __('Home', 'krativ'),      'url' => home_url('/')],
  ['label' => __('About us', 'krativ'),  'url' => home_url('/about')],
  ['label' => __('Services', 'krativ'),  'url' => home_url('/services')],
  ['label' => __('Blog', 'krativ'),   'url' => home_url('/blog')],
  ['label' => __('Contact', 'krativ'), 'url' => home_url('/contact')],
];
?>

<div id="page" class="flex min-h-screen flex-col bg-paper">

  <header id="masthead"
          class="fixed inset-x-0 top-0 z-40 w-full transition-colors duration-300"
          :class="scrolled ? 'bg-accent shadow-lg' : 'bg-transparent'"
          x-data="{ open: false, scrolled: false }"
          x-init="scrolled = window.scrollY > 20"
          @scroll.window="scrolled = window.scrollY > 20">
    <div class="mx-auto flex h-20 max-w-container-wide items-center justify-between px-5 md:px-8">

      <a href="<?= esc_url(home_url('/')) ?>"
         class="flex items-center gap-2.5 text-paper">
        <?php if (has_custom_logo()): ?>
          <?= wp_get_attachment_image(get_theme_mod('custom_logo'), 'full', false, ['class' => 'max-h-14 w-auto brightness-0 invert', 'loading' => 'eager', 'alt' => get_bloginfo('name'), 'style' => 'height:3.5rem;width:auto']) ?>
        <?php else: ?>
          <span class="grid h-8 w-8 place-items-center rounded-sm bg-accent text-[13px] font-bold text-white">T</span>
          <span class="text-lg font-semibold uppercase tracking-[0.3em]"><?php bloginfo('name'); ?></span>
        <?php endif; ?>
      </a>

      <nav class="hidden items-center gap-9 lg:flex" aria-label="<?php esc_attr_e('Primary', 'krativ'); ?>">
        <?php foreach ($nav_links as $link): ?>
          <a href="<?= esc_url($link['url']) ?>"
             class="text-base font-medium text-paper/90 transition-colors hover:text-paper"><?= esc_html($link['label']) ?></a>
        <?php endforeach; ?>
      </nav>

      <a href="<?= esc_url(home_url('/contact')) ?>"
         class="hidden items-center gap-2 rounded-md px-5 py-2.5 text-sm font-semibold transition-colors lg:inline-flex"
         :class="scrolled ? 'bg-white text-accent hover:bg-paper-soft' : 'bg-accent text-white hover:bg-accent-hover'">
        <?php _e('Book a Call', 'krativ'); ?>
        <span aria-hidden="true">&#8599;</span>
      </a>

      <button @click="open = !open"
              class="inline-flex h-10 w-10 items-center justify-center text-paper lg:hidden"
              aria-label="<?php esc_attr_e('Toggle menu', 'krativ'); ?>"
              :aria-expanded="open.toString()">
        <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" /></svg>
        <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" /></svg>
      </button>
    </div>

    <div x-show="open" x-cloak x-transition
         class="border-t border-paper/10 bg-navy/95 px-5 pb-6 pt-2 backdrop-blur lg:hidden">
      <?php foreach ($nav_links as $link): ?>
        <a href="<?= esc_url($link['url']) ?>" class="block py-3 text-paper/80 hover:text-paper"><?= esc_html($link['label']) ?></a>
      <?php endforeach; ?>
      <a href="<?= esc_url(home_url('/contact')) ?>" class="mt-3 inline-flex items-center gap-2 rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-white">
        <?php _e('Book a Call', 'krativ'); ?> <span aria-hidden="true">&#8599;</span>
      </a>
    </div>
  </header>

  <main id="main" class="flex-1">
