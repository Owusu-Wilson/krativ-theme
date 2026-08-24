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
// ── ACF header options ────────────────────────────────────────────────────────
$menu_id     = function_exists('get_field') ? (int) get_field('header_nav_menu', 'option')     : 0;
$cta_enabled = function_exists('get_field') ? (bool) get_field('header_cta_enabled', 'option') : true;
$cta_label   = function_exists('get_field') ? (string) get_field('header_cta_label', 'option') : '';
$cta_url     = function_exists('get_field') ? (string) get_field('header_cta_url', 'option')   : '';
$cta_new_tab = function_exists('get_field') ? (bool) get_field('header_cta_new_tab', 'option') : false;

// Default values explicitly enforcing "Make Enquiry" linked to /contact
if (empty($cta_label)) $cta_label = __('Make Enquiry', 'krativ');
if (empty($cta_url))   $cta_url   = home_url('/contact');

// Build base menu args
$menu_args_base = ['echo' => false, 'fallback_cb' => false];

if ($menu_id) {
    $menu_args_base['menu'] = $menu_id;
} elseif (has_nav_menu('primary')) {
    $menu_args_base['theme_location'] = 'primary';
} else {
    $all_menus = wp_get_nav_menus();
    if (!empty($all_menus)) {
        $menu_args_base['menu'] = $all_menus[0]->term_id;
    }
}
?>

<div id="page" class="flex min-h-screen flex-col bg-paper">

  <!-- ============================ TOP UTILITY BAR ============================
       Static placeholders for now — swap for ACF fields later.
       Not sticky/fixed: sits in normal document flow above the nav, so it
       scrolls away naturally while the nav below (sticky top-0) locks to
       the top the moment this bar has scrolled past. -->
  <div id="topbar" class="hidden bg-primary-dark text-white lg:block">
    <div class="mx-auto flex h-10 max-w-container-wide items-center justify-between px-5 text-xs md:px-8">
      <div class="flex items-center gap-6">
        <span class="flex items-center gap-2">
          <svg class="h-3.5 w-3.5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c-4.418-3.5-7-6.86-7-10a7 7 0 1 1 14 0c0 3.14-2.582 6.5-7 10Z" />
            <circle cx="12" cy="11" r="2.5" />
          </svg>
          1st Floor, Virtue Trust Building, Opp. Ghana Trade Fair
        </span>
        <a href="mailto:info@example.com" class="flex items-center gap-2 transition-opacity hover:opacity-80">
          <svg class="h-3.5 w-3.5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z" />
          </svg>
          info@example.com
        </a>
      </div>

      <div class="flex items-center gap-6">
        <a href="tel:+233000000000" class="flex items-center gap-2 font-medium transition-opacity hover:opacity-80">
          <svg class="h-3.5 w-3.5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 0 1 2-2h2.28a1 1 0 0 1 .97.76l.9 3.6a1 1 0 0 1-.27.96L7.4 9.8a12 12 0 0 0 6.8 6.8l1.48-1.48a1 1 0 0 1 .96-.27l3.6.9a1 1 0 0 1 .76.97V19a2 2 0 0 1-2 2h-1C9.8 21 3 14.2 3 6V5Z" />
          </svg>
          Hotline: +233 000 000 000
        </a>

        <div class="flex items-center gap-3 border-l border-white/20 pl-6">
          <a href="#" class="transition-opacity hover:opacity-80" aria-label="Facebook">
            <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.1 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12Z"/></svg>
          </a>
          <a href="#" class="transition-opacity hover:opacity-80" aria-label="LinkedIn">
            <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.38-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.07 2.07 0 1 1 0-4.13 2.07 2.07 0 0 1 0 4.13ZM7.12 20.45H3.56V9h3.56v11.45Z"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>

  <header id="masthead"
          class="sticky top-0 z-50 w-full bg-white/95 shadow-sm backdrop-blur"
          x-data="{ open: false }"
          @keydown.escape.window="open = false">

    <div class="mx-auto flex h-16 max-w-container-wide items-center justify-between px-5 md:px-8 lg:h-24">

      <a href="<?= esc_url(home_url('/')) ?>"
         class="flex shrink-0 items-center gap-3 text-primary-dark">
        <?php if (has_custom_logo()): ?>
          <?= wp_get_attachment_image(
                get_theme_mod('custom_logo'),
                'full',
                false,
                ['class' => 'max-h-16 w-auto object-contain lg:max-h-24', 'loading' => 'eager', 'alt' => get_bloginfo('name'), 'style' => 'height:5rem;width:auto']
              ) ?>
        <?php else: ?>
          <span class="grid h-10 w-10 place-items-center rounded-xl gradient-bg text-base font-bold text-white lg:h-12 lg:w-12 lg:text-xl">T</span>
          <span class="text-xl font-bold text-primary-dark lg:text-2xl"><?php bloginfo('name'); ?><span class="text-accent-cyan">.</span></span>
        <?php endif; ?>
      </a>

      <nav class="relative hidden items-center lg:flex"
           aria-label="<?php esc_attr_e('Primary', 'krativ'); ?>">
        <?php
        echo wp_nav_menu(array_merge($menu_args_base, [
            'container'   => false,
            'menu_class'  => 'flex items-center gap-6 lg:gap-8  font-medium text-slate-700',
            'items_wrap'  => '<ul id="%1$s" class="%2$s">%3$s</ul>',
            'depth'       => 3,
            'walker'      => new \Krativ\Walkers\PrimaryMenuWalker(),
        ]));
        ?>
      </nav>

      <?php if ($cta_enabled): ?>
        <div class="hidden lg:flex items-center shrink-0">
            <?php \Krativ\Helpers\Components::button([
              'url'    => $cta_url,
              'label'  => $cta_label,
              'variant'=> 'primary',
              'class'  => 'inline-flex items-center justify-center',
              'target' => $cta_new_tab ? '_blank' : '_self',
              'rel'    => $cta_new_tab ? 'noopener noreferrer' : '',
            ]); ?>
        </div>
      <?php endif; ?>

      <button @click="open = !open"
              class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-slate-200 text-primary-dark lg:hidden"
              aria-label="<?php esc_attr_e('Toggle menu', 'krativ'); ?>"
              :aria-expanded="open.toString()">
        <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>

    </div><div x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="border-t border-line bg-white px-6 pb-8 pt-4 lg:hidden max-h-[85vh] overflow-y-auto">

      <?php
      echo wp_nav_menu(array_merge($menu_args_base, [
          'container'   => false,
          'menu_class'  => 'flex flex-col space-y-2 w-full',
          'items_wrap'  => '<ul id="%1$s" class="%2$s">%3$s</ul>',
          'depth'       => 3,
          'walker'      => new \Krativ\Walkers\MobileMenuWalker(),
      ]));
      ?>

      <?php if ($cta_enabled): ?>
        <div class="mt-6 border-t border-slate-100 pt-5">
          <?php \Krativ\Helpers\Components::button([
            'url'    => $cta_url,
            'label'  => $cta_label,
            'variant'=> 'primary',
            'class'  => 'w-full justify-center py-3 text-center',
            'target' => $cta_new_tab ? '_blank' : '_self',
            'rel'    => $cta_new_tab ? 'noopener noreferrer' : '',
          ]); ?>
        </div>
      <?php endif; ?>

    </div></header>

  <main id="main" class="flex-1">