<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
</head>
<body <?php body_class('antialiased bg-paper text-ink font-sans'); ?>>

<?php wp_body_open(); ?>

<?php
$nav_links = [
  ['label' => __('Home', 'krativ'),      'url' => home_url('/')],
  ['label' => __('About us', 'krativ'),  'url' => home_url('/about')],
  ['label' => __('Services', 'krativ'),  'url' => home_url('/services')],
  ['label' => __('Projects', 'krativ'),  'url' => home_url('/projects')],
  ['label' => __('Blog', 'krativ'),   'url' => home_url('/blog')],
  ['label' => __('Contact', 'krativ'), 'url' => home_url('/contact')],
];
?>

<div id="page" class="flex min-h-screen flex-col bg-paper">

  <?php $req_path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/'); ?>
  <header id="masthead"
          class="sticky top-0 z-50 w-full bg-white/95 shadow-sm backdrop-blur"
          x-data="{ open: false }">
    <div class="mx-auto flex h-20 max-w-container-wide items-center justify-between px-5 md:px-8">

      <a href="<?= esc_url(home_url('/')) ?>"
         class="flex items-center gap-2.5 text-primary-dark">
        <?php if (has_custom_logo()): ?>
          <?= wp_get_attachment_image(get_theme_mod('custom_logo'), 'full', false, ['class' => 'max-h-20 w-auto', 'loading' => 'eager', 'alt' => get_bloginfo('name'), 'style' => 'height:4rem;width:auto']) ?>
        <?php else: ?>
          <span class="grid h-9 w-9 place-items-center rounded-xl gradient-bg text-sm font-bold text-white">T</span>
          <span class="text-2xl font-bold text-primary-dark"><?php bloginfo('name'); ?><span class="text-accent-cyan">.</span></span>
        <?php endif; ?>
      </a>

      <nav class="hidden items-center gap-8 lg:flex" aria-label="<?php esc_attr_e('Primary', 'krativ'); ?>">
        <?php foreach ($nav_links as $link):
          $link_path = trim((string) parse_url($link['url'], PHP_URL_PATH), '/');
          $is_active = $link_path === '' ? ($req_path === '') : ($req_path === $link_path || str_starts_with($req_path, $link_path . '/'));
        ?>
          <a href="<?= esc_url($link['url']) ?>"
             class="font-medium transition-colors <?= $is_active ? 'text-accent-cyan' : 'text-primary-dark hover:text-accent-cyan' ?>"
             <?= $is_active ? 'aria-current="page"' : '' ?>><?= esc_html($link['label']) ?></a>
        <?php endforeach; ?>
      </nav>

      <a href="<?= esc_url(home_url('/contact')) ?>"
         class="gradient-btn hidden items-center gap-2 rounded-full px-6 py-3 font-medium transition-opacity lg:inline-flex">
        <?php _e('Book a Call', 'krativ'); ?>
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
      </a>

      <button @click="open = !open"
              class="inline-flex h-10 w-10 items-center justify-center text-primary-dark lg:hidden"
              aria-label="<?php esc_attr_e('Toggle menu', 'krativ'); ?>"
              :aria-expanded="open.toString()">
        <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" /></svg>
        <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" /></svg>
      </button>
    </div>

    <div x-show="open" x-cloak x-transition
         class="border-t border-line bg-white px-5 pb-6 pt-2 lg:hidden">
      <?php foreach ($nav_links as $link): ?>
        <a href="<?= esc_url($link['url']) ?>" class="block py-3 font-medium text-primary-dark hover:text-accent-cyan"><?= esc_html($link['label']) ?></a>
      <?php endforeach; ?>
      <a href="<?= esc_url(home_url('/contact')) ?>" class="gradient-btn mt-3 inline-flex items-center gap-2 rounded-full px-6 py-3 font-medium">
        <?php _e('Book a Call', 'krativ'); ?>
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
      </a>
    </div>
  </header>

  <main id="main" class="flex-1">
