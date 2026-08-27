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

<!-- Page Loader -->
<div id="site-loader" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-paper transition-opacity duration-500">
  <div class="loader"></div>
</div>
<script>
(function(){
  var loader = document.getElementById('site-loader');
  if (!loader) return;
  window.addEventListener('load', function(){
    loader.style.opacity = '0';
    setTimeout(function(){ loader.remove(); }, 500);
  });
})();
</script>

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

// ── Topbar data (Theme Settings → General / Social) ──────────────────────────
$tb_address = function_exists('get_field') ? (string) get_field('address', 'option') : '';
$tb_address = wp_strip_all_tags(str_replace(['<br />', '<br>', "\n"], ', ', $tb_address));
$tb_email   = function_exists('get_field') ? (string) get_field('email', 'option') : '';
$tb_hotline = function_exists('get_field') ? (string) get_field('phone_secondary', 'option') : '';
if ($tb_hotline === '') {
    $tb_hotline = function_exists('get_field') ? (string) get_field('phone', 'option') : '';
}
$tb_hotline_tel = preg_replace('/[^\d+]/', '', $tb_hotline);

// Social links come from the same repeater the footer uses.
$social_icon_paths = [
    'facebook'  => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
    'instagram' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0z',
    'x'         => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
    'linkedin'  => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
    'youtube'   => 'M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z',
    'whatsapp'  => 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-1.102-.982-1.846-2.194-2.062-2.564-.216-.37-.023-.57.163-.754.164-.165.371-.428.556-.642.185-.214.247-.36.37-.601.124-.24.062-.452-.031-.636-.094-.184-.67-1.618-.918-2.216-.242-.582-.487-.502-.67-.511-.173-.008-.371-.01-.57-.01-.199 0-.521.074-.794.372-.273.297-1.045 1.02-1.045 2.49s1.07 2.888 1.22 3.088c.149.2 2.11 3.22 5.11 4.52.714.31 1.27.495 1.704.634.714.226 1.363.194 1.875.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.273-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z',
];
$tb_socials = [];
foreach ((array) (function_exists('get_field') ? get_field('social_links', 'option') : []) as $s) {
    $n = $s['network'] ?? '';
    $u = $s['url'] ?? '';
    if ($n && $u && isset($social_icon_paths[$n])) {
        $tb_socials[] = ['network' => $n, 'url' => $u];
    }
}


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
       Data-driven from Theme Settings → General (address, email, phone) and
       → Social (social_links). Items render only when configured. Not
       sticky/fixed: sits in normal document flow above the nav, so it scrolls
       away naturally while the nav below (sticky top-0) locks to the top. -->
  <div id="topbar" class="hidden bg-accent text-white lg:block">
    <div class="mx-auto flex h-10 max-w-container-wide items-center justify-between px-5 text-xs md:px-8">
      <div class="flex items-center gap-6">
        <?php if ($tb_address): ?>
          <span class="flex items-center gap-2">
            <svg class="h-3.5 w-3.5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c-4.418-3.5-7-6.86-7-10a7 7 0 1 1 14 0c0 3.14-2.582 6.5-7 10Z" />
              <circle cx="12" cy="11" r="2.5" />
            </svg>
            <?= esc_html($tb_address) ?>
          </span>
        <?php endif; ?>
        <?php if ($tb_email): ?>
          <a href="mailto:<?= esc_attr($tb_email) ?>" class="flex items-center gap-2 transition-opacity hover:opacity-80">
            <svg class="h-3.5 w-3.5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z" />
            </svg>
            <?= esc_html($tb_email) ?>
          </a>
        <?php endif; ?>
      </div>

      <div class="flex items-center gap-6">
        <?php if ($tb_hotline): ?>
          <a href="tel:<?= esc_attr($tb_hotline_tel) ?>" class="flex items-center gap-2 font-medium transition-opacity hover:opacity-80">
            <svg class="h-3.5 w-3.5 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 0 1 2-2h2.28a1 1 0 0 1 .97.76l.9 3.6a1 1 0 0 1-.27.96L7.4 9.8a12 12 0 0 0 6.8 6.8l1.48-1.48a1 1 0 0 1 .96-.27l3.6.9a1 1 0 0 1 .76.97V19a2 2 0 0 1-2 2h-1C9.8 21 3 14.2 3 6V5Z" />
            </svg>
            <?= esc_html__('Hotline:', 'krativ') ?> <?= esc_html($tb_hotline) ?>
          </a>
        <?php endif; ?>

        <?php if ($tb_socials): ?>
          <div class="flex items-center gap-3 border-l border-white/20 pl-6">
            <?php foreach ($tb_socials as $s): ?>
              <a href="<?= esc_url($s['url']) ?>" target="_blank" rel="noopener noreferrer"
                 class="transition-opacity hover:opacity-80" aria-label="<?= esc_attr(ucfirst($s['network'])) ?>">
                <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24"><path d="<?= esc_attr($social_icon_paths[$s['network']]) ?>"/></svg>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <header id="masthead"
          class="sticky top-0 z-50 w-full bg-white/95 shadow-sm backdrop-blur"
          x-data="{ open: false }"
          @keydown.escape.window="open = false">

    <div class="mx-auto flex h-16 max-w-container-header items-center justify-between px-5 md:px-8 lg:h-24">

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