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
            'menu_class'  => 'flex items-center gap-6 lg:gap-8 text-sm font-medium text-slate-700',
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
            'variant'=> 'gradient',
            'class'  => 'inline-flex items-center justify-center px-6 py-3 font-semibold shadow-md transition-all hover:shadow-lg',
            'icon'   => 'arrow-right-header',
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
            'variant'=> 'gradient',
            'class'  => 'w-full justify-center py-3.5 text-center font-semibold shadow-md',
            'icon'   => 'arrow-right-header',
            'target' => $cta_new_tab ? '_blank' : '_self',
            'rel'    => $cta_new_tab ? 'noopener noreferrer' : '',
          ]); ?>
        </div>
      <?php endif; ?>

    </div></header>

  <main id="main" class="flex-1">