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
     * Count rows of an ACF repeater/option safely (get_field() can return false/null).
     */
    private static function countOption(string $key): int
    {
        if (!function_exists('teg_field')) {
            return 0;
        }

        $value = teg_field($key, 'option');

        return is_array($value) ? count($value) : 0;
    }

    private static function countPosts(string $type): int
    {
        return post_type_exists($type) ? (int) wp_count_posts($type)->publish : 0;
    }

    /**
     * Custom-designed Dashboard page.
     */
    public static function renderDashboard(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $theme       = wp_get_theme();
        $name        = $theme->get('Name');
        $version     = $theme->get('Version');
        $author      = $theme->get('Author');
        $settingsUrl = admin_url('admin.php?page=krativ-settings');

        $projects = self::countPosts('project');
        $services = self::countPosts('service');
        $team     = self::countOption('team_members');
        $slides   = self::countOption('hero_slides');

        $stats = [
            [
                'icon'  => 'dashicons-portfolio',
                'label' => __('Projects', 'krativ'),
                'value' => $projects,
                'desc'  => __('Shown in the portfolio grid', 'krativ'),
                'url'   => admin_url('edit.php?post_type=project'),
            ],
            [
                'icon'  => 'dashicons-hammer',
                'label' => __('Services', 'krativ'),
                'value' => $services,
                'desc'  => __('Front-page grid and footer', 'krativ'),
                'url'   => admin_url('edit.php?post_type=service'),
            ],
            [
                'icon'  => 'dashicons-images-alt2',
                'label' => __('Hero slides', 'krativ'),
                'value' => $slides,
                'desc'  => __('Front-page hero carousel', 'krativ'),
                'url'   => admin_url('admin.php?page=krativ-hero-slides'),
            ],
            [
                'icon'  => 'dashicons-groups',
                'label' => __('Team members', 'krativ'),
                'value' => $team,
                'desc'  => __('Shown on the Our Team page', 'krativ'),
                'url'   => admin_url('admin.php?page=krativ-team-members'),
            ],
        ];

        // Setup checklist: completion is derived from real content, not stored flags.
        $checklist = [
            [
                'done'  => $slides > 0,
                'title' => __('Add hero slides', 'krativ'),
                'desc'  => __('Upload image or video slides for the front-page hero.', 'krativ'),
                'url'   => admin_url('admin.php?page=krativ-hero-slides'),
                'cta'   => $slides > 0 ? __('Edit slides', 'krativ') : __('Add slides', 'krativ'),
            ],
            [
                'done'  => $services > 0,
                'title' => __('Publish your services', 'krativ'),
                'desc'  => __('The front-page grid and footer are built from your services.', 'krativ'),
                'url'   => admin_url($services > 0 ? 'edit.php?post_type=service' : 'post-new.php?post_type=service'),
                'cta'   => $services > 0 ? __('Manage services', 'krativ') : __('Add a service', 'krativ'),
            ],
            [
                'done'  => $projects > 0,
                'title' => __('Showcase a project', 'krativ'),
                'desc'  => __('Add at least one project to fill the portfolio grid.', 'krativ'),
                'url'   => admin_url($projects > 0 ? 'edit.php?post_type=project' : 'post-new.php?post_type=project'),
                'cta'   => $projects > 0 ? __('Manage projects', 'krativ') : __('Add a project', 'krativ'),
            ],
            [
                'done'  => $team > 0,
                'title' => __('Introduce your team', 'krativ'),
                'desc'  => __('Add profiles for the Our Team page.', 'krativ'),
                'url'   => admin_url('admin.php?page=krativ-team-members'),
                'cta'   => $team > 0 ? __('Edit team', 'krativ') : __('Add team members', 'krativ'),
            ],
        ];

        $doneCount = count(array_filter(array_column($checklist, 'done')));
        $total     = count($checklist);
        $percent   = $total ? (int) round(($doneCount / $total) * 100) : 0;

        $links = [
            ['icon' => 'dashicons-admin-generic',   'label' => __('Theme settings', 'krativ'),    'url' => $settingsUrl],
            ['icon' => 'dashicons-admin-appearance', 'label' => __('Customize design', 'krativ'),  'url' => admin_url('customize.php')],
            ['icon' => 'dashicons-menu',            'label' => __('Navigation menus', 'krativ'),  'url' => admin_url('nav-menus.php')],
            ['icon' => 'dashicons-external',        'label' => __('View site', 'krativ'),         'url' => home_url('/'), 'external' => true],
        ];
        ?>
<div id="krativ-dash">

  <header class="kd-header">
    <div class="kd-brand">
      <span class="kd-logo" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M8 5v14M8 12l7-7M9.2 11l6.3 8"/></svg>
      </span>
      <div class="kd-title">
        <h1><?php echo esc_html($name); ?></h1>
        <span class="kd-version"><?php echo esc_html(sprintf(__('Version %s', 'krativ'), $version)); ?></span>
      </div>
    </div>
    <div class="kd-header-actions">
      <a class="button" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener"><?php esc_html_e('View site', 'krativ'); ?></a>
      <a class="button button-primary" href="<?php echo esc_url($settingsUrl); ?>"><?php esc_html_e('Theme settings', 'krativ'); ?></a>
    </div>
  </header>

  <!-- Keeps WordPress admin notices out of the header -->
  <hr class="wp-header-end">

  <div class="kd-body">

    <section class="kd-stats" aria-label="<?php esc_attr_e('Content overview', 'krativ'); ?>">
      <?php foreach ($stats as $s): ?>
        <a class="kd-stat" href="<?php echo esc_url($s['url']); ?>">
          <span class="kd-stat-icon dashicons <?php echo esc_attr($s['icon']); ?>" aria-hidden="true"></span>
          <span class="kd-stat-text">
            <span class="kd-stat-value"><?php echo esc_html(number_format_i18n($s['value'])); ?></span>
            <span class="kd-stat-label"><?php echo esc_html($s['label']); ?></span>
            <span class="kd-stat-desc"><?php echo esc_html($s['desc']); ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </section>

    <div class="kd-grid">

      <section class="kd-panel kd-main">
        <div class="kd-panel-head">
          <div>
            <h2><?php esc_html_e('Site setup', 'krativ'); ?></h2>
            <p>
              <?php
              echo esc_html(
                  $doneCount === $total
                      ? __('Everything is set up. Your site content is ready to go.', 'krativ')
                      : sprintf(__('%1$d of %2$d steps complete', 'krativ'), $doneCount, $total)
              );
              ?>
            </p>
          </div>
          <span class="kd-percent"><?php echo esc_html($percent); ?>%</span>
        </div>

        <div class="kd-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr($percent); ?>">
          <span style="width:<?php echo esc_attr($percent); ?>%"></span>
        </div>

        <ul class="kd-checklist">
          <?php foreach ($checklist as $item): ?>
            <li class="<?php echo $item['done'] ? 'is-done' : ''; ?>">
              <span class="kd-check dashicons <?php echo $item['done'] ? 'dashicons-yes' : ''; ?>" aria-hidden="true"></span>
              <div class="kd-item-text">
                <strong><?php echo esc_html($item['title']); ?></strong>
                <span><?php echo esc_html($item['desc']); ?></span>
              </div>
              <a class="button <?php echo $item['done'] ? '' : 'button-primary'; ?>" href="<?php echo esc_url($item['url']); ?>">
                <?php echo esc_html($item['cta']); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>

      <aside class="kd-side">
        <section class="kd-panel">
          <h2><?php esc_html_e('Quick links', 'krativ'); ?></h2>
          <ul class="kd-links">
            <?php foreach ($links as $l): ?>
              <li>
                <a href="<?php echo esc_url($l['url']); ?>"<?php echo !empty($l['external']) ? ' target="_blank" rel="noopener"' : ''; ?>>
                  <span class="dashicons <?php echo esc_attr($l['icon']); ?>" aria-hidden="true"></span>
                  <?php echo esc_html($l['label']); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>

        <section class="kd-panel">
          <h2><?php esc_html_e('Theme details', 'krativ'); ?></h2>
          <dl class="kd-meta">
            <dt><?php esc_html_e('Theme', 'krativ'); ?></dt>
            <dd><?php echo esc_html($name); ?></dd>
            <dt><?php esc_html_e('Version', 'krativ'); ?></dt>
            <dd><?php echo esc_html($version); ?></dd>
            <dt><?php esc_html_e('Author', 'krativ'); ?></dt>
            <dd><?php echo wp_kses_post($author); ?></dd>
            <dt><?php esc_html_e('Text domain', 'krativ'); ?></dt>
            <dd><code>krativ</code></dd>
          </dl>
        </section>
      </aside>

    </div>

    <footer class="kd-footer">
      <span>
        <?php
        printf(
            /* translators: %s: link to the theme creator's website */
            esc_html__('Designed and developed by %s', 'krativ'),
            '<a href="' . esc_url('https://slabsgh.tech') . '" target="_blank" rel="noopener">Sparrow Technologies Ghana</a>'
        );
        ?>
      </span>
    </footer>
  </div>
</div>

<style>
#krativ-dash{
  --kd-accent:#a3211c;
  --kd-accent-dark:#861a16;
  --kd-ink:#1d2327;
  --kd-muted:#646970;
  --kd-line:#dcdcde;
  --kd-soft:#f6f7f7;
  --kd-ok:#00a32a;
  margin:0 0 0 -20px;
  color:var(--kd-ink);
}
@media(max-width:782px){#krativ-dash{margin-left:-10px}}

/* Header bar */
#krativ-dash .kd-header{
  display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;
  background:#fff;border-bottom:1px solid var(--kd-line);padding:18px 32px;
}
#krativ-dash .kd-brand{display:flex;align-items:center;gap:14px}
#krativ-dash .kd-logo{
  width:40px;height:40px;display:grid;place-items:center;flex:0 0 auto;
  background:var(--kd-accent);border-radius:8px;
}
#krativ-dash .kd-title{display:flex;align-items:baseline;gap:10px;flex-wrap:wrap}
#krativ-dash .kd-title h1{margin:0;padding:0;font-size:20px;font-weight:600;line-height:1.3}
#krativ-dash .kd-version{font-size:12px;color:var(--kd-muted)}
#krativ-dash .kd-header-actions{display:flex;gap:8px}
#krativ-dash .button-primary{background:var(--kd-accent);border-color:var(--kd-accent-dark);color:#fff}
#krativ-dash .button-primary:hover,
#krativ-dash .button-primary:focus{background:var(--kd-accent-dark);border-color:var(--kd-accent-dark);color:#fff}
#krativ-dash .button:focus-visible,
#krativ-dash a:focus-visible{outline:2px solid var(--kd-accent);outline-offset:2px;box-shadow:none}

/* Body */
#krativ-dash .kd-body{padding:24px 32px 40px;max-width:1280px}
@media(max-width:782px){
  #krativ-dash .kd-header,#krativ-dash .kd-body{padding-left:16px;padding-right:16px}
}

/* Stat tiles */
#krativ-dash .kd-stats{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:20px;
}
#krativ-dash .kd-stat{
  display:flex;align-items:flex-start;gap:14px;background:#fff;border:1px solid var(--kd-line);
  border-radius:6px;padding:18px 20px;text-decoration:none;color:inherit;
  transition:border-color .12s ease;
}
#krativ-dash .kd-stat:hover{border-color:var(--kd-accent)}
#krativ-dash .kd-stat-icon{
  flex:0 0 auto;width:38px;height:38px;display:grid;place-items:center;
  background:#fbeceb;color:var(--kd-accent);border-radius:8px;font-size:20px;
}
#krativ-dash .kd-stat-icon:before{width:20px;height:20px;font-size:20px;line-height:20px}
#krativ-dash .kd-stat-text{display:flex;flex-direction:column;min-width:0}
#krativ-dash .kd-stat-value{font-size:26px;font-weight:600;line-height:1.1;font-variant-numeric:tabular-nums}
#krativ-dash .kd-stat-label{margin-top:4px;font-size:13px;font-weight:600}
#krativ-dash .kd-stat-desc{margin-top:2px;font-size:12px;color:var(--kd-muted);line-height:1.4}

/* Layout */
#krativ-dash .kd-grid{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:20px;align-items:start}
@media(max-width:1100px){#krativ-dash .kd-grid{grid-template-columns:1fr}}
#krativ-dash .kd-side{display:grid;gap:20px}

/* Panels */
#krativ-dash .kd-panel{background:#fff;border:1px solid var(--kd-line);border-radius:6px;padding:20px 24px}
#krativ-dash .kd-panel h2{margin:0;padding:0;font-size:15px;font-weight:600;line-height:1.4}
#krativ-dash .kd-panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:16px}
#krativ-dash .kd-panel-head p{margin:2px 0 0;color:var(--kd-muted);font-size:13px}
#krativ-dash .kd-percent{font-size:22px;font-weight:600;font-variant-numeric:tabular-nums}
#krativ-dash .kd-side .kd-panel h2{margin-bottom:12px}

/* Progress */
#krativ-dash .kd-progress{height:6px;background:#e7e8ea;border-radius:99px;overflow:hidden;margin:14px 0 6px}
#krativ-dash .kd-progress span{display:block;height:100%;background:var(--kd-accent);border-radius:99px}

/* Checklist */
#krativ-dash .kd-checklist{margin:0;padding:0;list-style:none}
#krativ-dash .kd-checklist li{
  display:flex;align-items:center;gap:14px;padding:14px 0;border-top:1px solid #eceded;margin:0;
}
#krativ-dash .kd-checklist li:first-child{border-top:0}
#krativ-dash .kd-check{
  flex:0 0 auto;width:22px;height:22px;border:2px solid #c3c4c7;border-radius:50%;
  display:grid;place-items:center;color:#fff;box-sizing:border-box;
}
#krativ-dash .kd-check:before{width:16px;height:16px;font-size:16px;line-height:16px}
#krativ-dash .is-done .kd-check{background:var(--kd-ok);border-color:var(--kd-ok)}
#krativ-dash .kd-item-text{flex:1;min-width:0;display:flex;flex-direction:column;gap:2px}
#krativ-dash .kd-item-text strong{font-size:13px}
#krativ-dash .kd-item-text span{font-size:12px;color:var(--kd-muted);line-height:1.5}
#krativ-dash .is-done .kd-item-text strong{color:var(--kd-muted)}
@media(max-width:600px){
  #krativ-dash .kd-checklist li{flex-wrap:wrap}
  #krativ-dash .kd-checklist .button{margin-left:36px}
}

/* Quick links */
#krativ-dash .kd-links{margin:0;padding:0;list-style:none}
#krativ-dash .kd-links li{margin:0}
#krativ-dash .kd-links a{
  display:flex;align-items:center;gap:10px;padding:10px 8px;margin:0 -8px;border-radius:5px;
  text-decoration:none;color:var(--kd-ink);font-size:13px;font-weight:500;
}
#krativ-dash .kd-links a:hover{background:var(--kd-soft);color:var(--kd-accent)}
#krativ-dash .kd-links .dashicons{color:var(--kd-muted)}
#krativ-dash .kd-links a:hover .dashicons{color:var(--kd-accent)}

/* Footer */
#krativ-dash .kd-footer{
  display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;
  margin-top:28px;padding-top:18px;border-top:1px solid var(--kd-line);
  font-size:12px;color:var(--kd-muted);
}
#krativ-dash .kd-footer a{color:var(--kd-accent);text-decoration:none;font-weight:600}
#krativ-dash .kd-footer a:hover{color:var(--kd-accent-dark);text-decoration:underline}

/* Theme details */
#krativ-dash .kd-meta{margin:0;display:grid;grid-template-columns:auto 1fr;gap:10px 16px;font-size:13px}
#krativ-dash .kd-meta dt{color:var(--kd-muted)}
#krativ-dash .kd-meta dd{margin:0;text-align:right;word-break:break-word}
#krativ-dash .kd-meta code{background:var(--kd-soft);padding:2px 6px;border-radius:4px;font-size:12px}
</style>
        <?php
    }
}