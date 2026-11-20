<?php

namespace Krativ\Setup;

/**
 * "Krativ" admin hub: a branded top-level menu containing a custom-designed
 * Dashboard page and the Settings page (ACF options) as a sub-page.
 */
class OptionsPages
{
    public static function register(): void
    {
        add_menu_page(
            __('Krativ Theme', 'krativ'),
            __('Krativ', 'krativ'),
            'manage_options',
            'krativ',
            [self::class, 'renderDashboard'],
            'data:image/svg+xml;base64,' . base64_encode(
                '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><rect width="24" height="24" rx="5" fill="#a3211c"/><path d="M8 5v14M8 12l7-7M9.2 11l6.3 8" stroke="#fff" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>'
            ),
            3
        );

        add_submenu_page(
            'krativ',
            __('Dashboard', 'krativ'),
            __('Dashboard', 'krativ'),
            'manage_options',
            'krativ',
            [self::class, 'renderDashboard']
        );

        if (!function_exists('acf_add_options_page')) {
            return;
        }

        acf_add_options_page([
            'page_title'  => __('Krativ Settings', 'krativ'),
            'menu_title'  => __('Settings', 'krativ'),
            'menu_slug'   => 'krativ-settings',
            'parent_slug' => 'krativ',
            'capability'  => 'manage_options',
            'redirect'    => false,
        ]);
    }

    /**
     * Custom-designed Dashboard page.
     */
    public static function renderDashboard(): void
    {
        $theme      = wp_get_theme();
        $name       = $theme->get('Name');
        $version    = $theme->get('Version');
        $author     = $theme->get('Author');
        $projects   = (int) (get_post_type_object('project') ? wp_count_posts('project')->publish : 0);
        $services   = (int) (get_post_type_object('service') ? wp_count_posts('service')->publish : 0);
        $team       = function_exists('get_field') ? count((array) teg_field('team_members', 'option')) : 0;
        $slides     = function_exists('get_field') ? count((array) teg_field('hero_slides', 'option')) : 0;
        $settingsUrl = admin_url('admin.php?page=krativ-settings');

        $cards = [
            [
                'label' => __('Projects', 'krativ'), 'value' => $projects,
                'desc'  => __('Published projects shown in the portfolio grid.', 'krativ'),
                'link'  => admin_url('edit.php?post_type=project'), 'linkLabel' => __('Manage projects', 'krativ'),
            ],
            [
                'label' => __('Services', 'krativ'), 'value' => $services,
                'desc'  => __('Services powering the front-page grid and footer.', 'krativ'),
                'link'  => admin_url('edit.php?post_type=service'), 'linkLabel' => __('Manage services', 'krativ'),
            ],
            [
                'label' => __('Hero Slides', 'krativ'), 'value' => $slides,
                'desc'  => __('Media set for the front-page hero carousel.', 'krativ'),
                'link'  => admin_url('admin.php?page=krativ-hero-slides'), 'linkLabel' => __('Configure slides', 'krativ'),
            ],
            [
                'label' => __('Team Members', 'krativ'), 'value' => $team,
                'desc'  => __('Profiles displayed on the Our Team page.', 'krativ'),
                'link'  => admin_url('admin.php?page=krativ-team-members'), 'linkLabel' => __('Edit team', 'krativ'),
            ],
        ];

        $quick = [
            ['icon' => '🎨', 'label' => __('Customize Design', 'krativ'), 'url' => admin_url('customize.php')],
            ['icon' => '🧭', 'label' => __('Navigation Menus', 'krativ'), 'url' => admin_url('nav-menus.php')],
            ['icon' => '⚙️', 'label' => __('Theme Settings', 'krativ'), 'url' => $settingsUrl],
            ['icon' => '🌍', 'label' => __('View Site', 'krativ'), 'url' => home_url('/')],
        ];
        ?>
<div id="krativ-dash" class="wrap">

  <header class="kd-hero">
    <div class="kd-logo" aria-hidden="true">K</div>
    <div class="kd-heading">
      <h1><?php echo esc_html($name); ?>
        <span class="kd-version">v<?php echo esc_html($version); ?></span>
      </h1>
      <p><?php esc_html_e('Premium engineering & construction theme — smart, reliable, elegant.', 'krativ'); ?></p>
    </div>
    <a class="kd-cta" href="<?php echo esc_url($settingsUrl); ?>"><?php esc_html_e('Open Settings', 'krativ'); ?></a>
  </header>

  <section class="kd-stats">
    <?php foreach ($cards as $c): ?>
      <article class="kd-card">
        <span class="kd-value"><?php echo esc_html($c['value']); ?></span>
        <span class="kd-label"><?php echo esc_html($c['label']); ?></span>
        <p class="kd-desc"><?php echo esc_html($c['desc']); ?></p>
        <a href="<?php echo esc_url($c['link']); ?>"><?php echo esc_html($c['linkLabel']); ?> &rarr;</a>
      </article>
    <?php endforeach; ?>
  </section>

  <div class="kd-columns">
    <section class="kd-panel">
      <h2><?php esc_html_e('Theme Information', 'krativ'); ?></h2>
      <dl>
        <dt><?php esc_html_e('Theme', 'krativ'); ?></dt>       <dd><?php echo esc_html($name); ?></dd>
        <dt><?php esc_html_e('Version', 'krativ'); ?></dt>     <dd><?php echo esc_html($version); ?></dd>
        <dt><?php esc_html_e('Author', 'krativ'); ?></dt>      <dd><?php echo wp_kses_post($author); ?></dd>
        <dt><?php esc_html_e('Text Domain', 'krativ'); ?></dt> <dd>krativ</dd>
      </dl>
    </section>

    <section class="kd-panel">
      <h2><?php esc_html_e('Quick Actions', 'krativ'); ?></h2>
      <div class="kd-actions">
        <?php foreach ($quick as $q): ?>
          <a class="kd-action" href="<?php echo esc_url($q['url']); ?>">
            <span aria-hidden="true"><?php echo esc_html($q['icon']); ?></span>
            <?php echo esc_html($q['label']); ?>
          </a>
        <?php endforeach; ?>
      </div>
      <h2 class="kd-mt"><?php esc_html_e('Getting Started', 'krativ'); ?></h2>
      <ol class="kd-steps">
        <li><?php esc_html_e('Set your brand colors and fonts under Settings → Design.', 'krativ'); ?></li>
        <li><?php esc_html_e('Add image or video slides under Settings → Hero for the front page.', 'krativ'); ?></li>
        <li><?php esc_html_e('Choose the front-page hero style: Carousel or Cinematic Slider.', 'krativ'); ?></li>
        <li><?php esc_html_e('Seed or edit Services so the front-page grid is never empty.', 'krativ'); ?></li>
      </ol>
    </section>
  </div>

</div>
<style>
#krativ-dash{--knavy:#16273c;--kred:#a3211c;max-width:1200px;margin-top:14px}
#krativ-dash .kd-hero{display:flex;align-items:center;gap:22px;background:linear-gradient(120deg,var(--knavy),#0e1a29);color:#fff;border-radius:16px;padding:30px 34px;box-shadow:0 10px 30px rgba(13,25,40,.25)}
#krativ-dash .kd-logo{width:64px;height:64px;flex:0 0 auto;display:grid;place-items:center;background:var(--kred);border-radius:16px;font-size:32px;font-weight:800;font-family:Georgia,serif}
#krativ-dash h1{margin:0;font-size:26px;line-height:1.15;color:#fff;display:flex;align-items:center;gap:10px}
#krativ-dash .kd-version{font-size:11px;font-weight:700;background:rgba(255,255,255,.14);padding:3px 9px;border-radius:99px;letter-spacing:.05em}
#krativ-dash .kd-heading p{margin:6px 0 0;color:rgba(255,255,255,.72);font-size:13px}
#krativ-dash .kd-cta{margin-left:auto;background:var(--kred);color:#fff!important;text-decoration:none;font-weight:600;font-size:13px;padding:11px 20px;border-radius:10px;transition:transform .15s ease}
#krativ-dash .kd-cta:hover{transform:translateY(-1px)}
#krativ-dash .kd-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:18px;margin:22px 0}
#krativ-dash .kd-card{background:#fff;border:1px solid #dfe3e8;border-radius:14px;padding:20px 22px;box-shadow:0 1px 2px rgba(16,24,40,.04)}
#krativ-dash .kd-value{display:block;font-size:32px;font-weight:800;color:var(--kred)}
#krativ-dash .kd-label{font-weight:700;color:#1d2327;font-size:14px}
#krativ-dash .kd-desc{margin:6px 0 12px;color:#667085;font-size:12px;line-height:1.5}
#krativ-dash .kd-card a{text-decoration:none;font-size:12px;font-weight:600;color:var(--kred)}
#krativ-dash .kd-columns{display:grid;grid-template-columns:1fr 1fr;gap:18px}
@media(max-width:1100px){#krativ-dash .kd-columns{grid-template-columns:1fr}}
#krativ-dash .kd-panel{background:#fff;border:1px solid #dfe3e8;border-radius:14px;padding:22px 24px}
#krativ-dash .kd-panel h2{margin:0 0 14px;font-size:15px;text-transform:uppercase;letter-spacing:.06em;color:#475467}
#krativ-dash .kd-panel h2.kd-mt{margin-top:24px}
#krativ-dash dl{margin:0;display:grid;grid-template-columns:auto 1fr;gap:8px 18px;font-size:13px}
#krativ-dash dt{color:#98a2b3;font-weight:600}
#krativ-dash dd{margin:0;color:#1d2327}
#krativ-dash .kd-actions{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px}
#krativ-dash .kd-action{display:flex;align-items:center;gap:9px;background:#f6f7f9;border:1px solid #e4e7ec;border-radius:10px;padding:11px 14px;text-decoration:none;color:#1d2327!important;font-weight:600;font-size:13px;transition:border-color .15s ease,background .15s ease}
#krativ-dash .kd-action:hover{background:#fff;border-color:var(--kred)}
#krativ-dash .kd-steps{margin:0;padding-left:20px;color:#475467;font-size:13px;line-height:1.9}
</style>
        <?php
    }
}
