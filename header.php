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
  ['label' => __('Journal', 'krativ'),   'url' => home_url('/journal')],
];
?>

<div id="page" class="flex min-h-screen flex-col bg-paper">

  <header id="masthead"
          class="absolute inset-x-0 top-0 z-40 w-full"
          x-data="{ open: false }">
    <div class="mx-auto flex h-20 max-w-container-wide items-center justify-between px-5 md:px-8">

      <a href="<?= esc_url(home_url('/')) ?>"
         class="flex items-center gap-2.5 text-paper">
        <?php if (has_custom_logo()): ?>
          <span class="max-w-[150px] brightness-0 invert"><?php the_custom_logo(); ?></span>
        <?php else: ?>
          <span class="grid h-8 w-8 place-items-center rounded-full border border-paper/40 text-[13px]">&#9670;</span>
          <span class="text-lg font-semibold tracking-[0.35em] uppercase"><?php bloginfo('name'); ?></span>
        <?php endif; ?>
      </a>

      <nav class="hidden items-center gap-9 lg:flex" aria-label="<?php esc_attr_e('Primary', 'krativ'); ?>">
        <?php foreach ($nav_links as $link): ?>
          <a href="<?= esc_url($link['url']) ?>"
             class="text-sm text-paper/80 transition-colors hover:text-paper"><?= esc_html($link['label']) ?></a>
        <?php endforeach; ?>
      </nav>

      <a href="<?= esc_url(home_url('/contact')) ?>"
         class="hidden items-center gap-2 rounded-md border border-paper/30 px-5 py-2.5 font-mono text-[11px] uppercase tracking-[0.2em] text-paper transition-colors hover:bg-paper hover:text-ink lg:inline-flex">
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
         class="border-t border-paper/10 bg-ink/95 px-5 pb-6 pt-2 backdrop-blur lg:hidden">
      <?php foreach ($nav_links as $link): ?>
        <a href="<?= esc_url($link['url']) ?>" class="block py-3 text-paper/80 hover:text-paper"><?= esc_html($link['label']) ?></a>
      <?php endforeach; ?>
      <a href="<?= esc_url(home_url('/contact')) ?>" class="mt-3 inline-flex items-center gap-2 rounded-md border border-paper/30 px-5 py-2.5 font-mono text-[11px] uppercase tracking-[0.2em] text-paper">
        <?php _e('Book a Call', 'krativ'); ?> <span aria-hidden="true">&#8599;</span>
      </a>
    </div>
  </header>

  <main id="main" class="flex-1">
