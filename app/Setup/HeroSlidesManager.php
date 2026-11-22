<?php

namespace Krativ\Setup;

/**
 * Krativ → Hero Slides — a purpose-built management view for the ACF-managed
 * hero slides repeater. ACF remains the data layer; this page provides a
 * slide list (drag to reorder), an editor with a live preview, media library
 * pickers, and client-side validation instead of the raw repeater UI.
 */
class HeroSlidesManager
{
    protected const SLIDES_FIELD   = 'field_hero_slides';
    protected const DURATION_FIELD = 'field_hero_slide_duration';
    protected const NONCE          = 'krativ_save_slides';
    protected const PAGE_SLUG      = 'krativ-hero-slides';

    protected const ANIMS = [
        'fade'             => 'Fade (default)',
        'split-horizontal' => 'Split and assemble, horizontal',
        'split-vertical'   => 'Split and assemble, vertical',
        'split-diagonal'   => 'Split and assemble, diagonal',
    ];

    protected const TRANSITIONS = [
        'crossfade' => 'Crossfade (default)',
        'slide'     => 'Slide in from right',
        'wipe'      => 'Wipe in from left',
        'zoom'      => 'Zoom in',
    ];

    public static function register(): void
    {
        add_action('admin_menu', [self::class, 'addPage'], 20);
        add_action('admin_enqueue_scripts', [self::class, 'enqueue']);
        add_action('admin_post_krativ_save_slides', [self::class, 'handleSave']);

        // On the Settings page, collapse the repeater + duration into notices
        // pointing at the dedicated manager page (values remain untouched).
        add_filter('acf/load_field/key=' . self::SLIDES_FIELD, [self::class, 'asNoticeField']);
        add_filter('acf/load_field/key=' . self::DURATION_FIELD, [self::class, 'asNoticeField']);
    }

    public static function addPage(): void
    {
        add_submenu_page(
            'krativ',
            __('Hero Slides', 'krativ'),
            __('Hero Slides', 'krativ'),
            'manage_options',
            self::PAGE_SLUG,
            [self::class, 'render']
        );
    }

    /**
     * Load the media library and drag-to-reorder support on this page only.
     */
    public static function enqueue(): void
    {
        if (!isset($_GET['page']) || sanitize_key(wp_unslash($_GET['page'])) !== self::PAGE_SLUG) {
            return;
        }
        wp_enqueue_media();
        wp_enqueue_script('jquery-ui-sortable');
    }

    /**
     * Render the repeater/duration as an informational note on the Settings tab.
     */
    public static function asNoticeField(array $field): array
    {
        if (!is_admin() || !isset($_GET['page']) || $_GET['page'] !== 'krativ-settings') {
            return $field;
        }
        $field['type']         = 'message';
        $field['name']         = '';
        $field['label']        = '';
        $field['instructions'] = '';
        // Required by ACF's message field renderer on PHP 8+.
        $field['esc_html']     = 0;
        $field['new_lines']    = 'wpautop';
        $field['message']      = sprintf(
            '%s <a href="%s">%s</a>',
            esc_html__('Hero slides are managed on the dedicated page:', 'krativ'),
            esc_url(admin_url('admin.php?page=' . self::PAGE_SLUG)),
            esc_html__('Krativ → Hero Slides', 'krativ')
        );
        return $field;
    }

    /**
     * Normalized slide rows straight from ACF.
     */
    protected static function getSlides(): array
    {
        $rows = function_exists('teg_field') ? teg_field('hero_slides', 'option') : [];
        $rows = is_array($rows) ? $rows : [];
        $out  = [];
        foreach ($rows as $r) {
            if (!is_array($r)) {
                continue;
            }
            $type = ($r['media_type'] ?? 'image') === 'video' ? 'video' : 'image';
            $src  = $r[$type] ?? '';
            if (is_array($src)) {
                $src = $src['url'] ?? '';
            } elseif (is_numeric($src) && (int) $src > 0) {
                $src = wp_get_attachment_url((int) $src) ?: '';
            }
            $src  = (string) $src;
            $cta  = static function ($link): array {
                $link = is_array($link) ? $link : [];
                return [
                    'label' => trim((string) ($link['title'] ?? '')),
                    'url'   => (string) ($link['url'] ?? ''),
                ];
            };
            $out[] = [
                'type'         => $type,
                'src'          => $src,
                'anim'         => (string) ($r['entrance_animation'] ?? 'fade'),
                'transition'   => (string) ($r['slide_transition'] ?? 'crossfade'),
                'eyebrow'      => (string) ($r['eyebrow'] ?? ''),
                'heading_pre'  => (string) ($r['heading_pre'] ?? ''),
                'heading_bold' => (string) ($r['heading_bold'] ?? ''),
                'subtext'      => (string) ($r['subtext'] ?? ''),
                'cta_1'        => $cta($r['cta_1'] ?? null),
                'cta_2'        => $cta($r['cta_2'] ?? null),
            ];
        }
        return $out;
    }

    public static function handleSave(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Insufficient permissions.', 'krativ'));
        }
        check_admin_referer(self::NONCE, 'krativ_nonce');

        $text = static fn($v): string => sanitize_text_field((string) ($v ?? ''));
        $url  = static fn($v): string => esc_url_raw(trim((string) ($v ?? '')));
        $cta  = static function ($c) use ($text, $url): array {
            $c = (array) ($c ?? []);
            return ['title' => $text($c['label'] ?? ''), 'url' => $url($c['url'] ?? ''), 'target' => ''];
        };

        $rows = [];
        foreach ((array) ($_POST['slides'] ?? []) as $s) {
            $s = (array) $s;

            $type = ($text($s['media_type'] ?? '') === 'video') ? 'video' : 'image';
            $src  = $url($s['src'] ?? '');
            if ($src === '') {
                continue; // skip incomplete slides
            }

            // ACF image/file sub-fields store the ATTACHMENT ID (return_format
            // converts to URL on read). Resolve the picked URL back to its ID;
            // fall back to the raw URL only when no attachment matches.
            $attachment_id = (int) attachment_url_to_postid($src);
            $media_value   = $attachment_id > 0 ? $attachment_id : $src;

            // Collapse stray whitespace in copy fields.
            $clean_text = static function ($v) use ($text): string {
                return (string) preg_replace('/\s+/u', ' ', trim($text($v)));
            };

            $anim       = $text($s['anim'] ?? '');
            $transition = $text($s['transition'] ?? '');
            $rows[] = [
                'field_hero_slide_type'         => $type,
                'field_hero_slide_' . $type     => $media_value,
                'field_hero_slide_anim'         => isset(self::ANIMS[$anim]) ? $anim : 'fade',
                'field_hero_slide_transition'   => isset(self::TRANSITIONS[$transition]) ? $transition : 'crossfade',
                'field_hero_slide_eyebrow'      => $clean_text($s['eyebrow'] ?? ''),
                'field_hero_slide_heading_pre'  => $clean_text($s['heading_pre'] ?? ''),
                'field_hero_slide_heading_bold' => $clean_text($s['heading_bold'] ?? ''),
                'field_hero_slide_subtext'      => sanitize_textarea_field(trim((string) ($s['subtext'] ?? ''))),
                'field_hero_slide_cta_1'        => $cta($s['cta_1'] ?? []),
                'field_hero_slide_cta_2'        => $cta($s['cta_2'] ?? []),
            ];
        }

        // Never wipe existing slides just because every incoming row lacked
        // media — bounce back with an explanatory error instead.
        $incoming_count = count((array) ($_POST['slides'] ?? []));
        if ($incoming_count > 0 && count($rows) === 0) {
            wp_safe_redirect(admin_url('admin.php?page=' . self::PAGE_SLUG . '&error=no-media'));
            exit;
        }

        update_field(self::SLIDES_FIELD, $rows, 'option');
        update_field(
            self::DURATION_FIELD,
            max(2, min(60, (int) ($_POST['duration'] ?? 6))),
            'option'
        );

        wp_safe_redirect(admin_url('admin.php?page=' . self::PAGE_SLUG . '&updated=1'));
        exit;
    }

    public static function render(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $slides   = self::getSlides();
        $duration = function_exists('teg_field') ? (int) teg_field(self::DURATION_FIELD, 'option') : 0;
        $duration = $duration >= 2 ? $duration : 6;

        $save_url = admin_url('admin-post.php');

        $i18n = [
            'slideN'              => __('Slide %d', 'krativ'),
            'slideOf'             => __('Slide %1$d of %2$d', 'krativ'),
            'one'                 => __('1 slide', 'krativ'),
            'many'                => __('%d slides', 'krativ'),
            'image'               => __('Image', 'krativ'),
            'video'               => __('Video', 'krativ'),
            'noMedia'             => __('No media', 'krativ'),
            'noImage'             => __('No image selected', 'krativ'),
            'noVideo'             => __('No video selected', 'krativ'),
            'chooseImage'         => __('Choose image', 'krativ'),
            'replaceImage'        => __('Replace image', 'krativ'),
            'chooseVideo'         => __('Choose video', 'krativ'),
            'replaceVideo'        => __('Replace video', 'krativ'),
            'selectImage'         => __('Select image', 'krativ'),
            'selectVideo'         => __('Select video', 'krativ'),
            'useMedia'            => __('Use this file', 'krativ'),
            'useBundled'          => __('Use bundled drone shot', 'krativ'),
            'headlinePlaceholder' => __('Your headline', 'krativ'),
            'confirmRemove'       => __('Remove this slide? This cannot be undone after you save.', 'krativ'),
            'needsMedia'          => __('Choose an image or video for every slide before saving. Slides without media are marked in the list.', 'krativ'),
            'save'                => __('Save slides', 'krativ'),
            'saving'              => __('Saving…', 'krativ'),
        ];
        ?>
<div id="krativ-hs">

  <header class="khs-head">
    <div class="khs-head-text">
      <h1><?php esc_html_e('Hero slides', 'krativ'); ?></h1>
      <p><?php esc_html_e('Media, text and buttons for the front-page hero carousel.', 'krativ'); ?></p>
    </div>
    <div class="khs-head-actions">
      <span class="khs-dirty" id="khs-dirty" hidden><?php esc_html_e('Unsaved changes', 'krativ'); ?></span>
      <label class="khs-duration" title="<?php esc_attr_e('How long each slide stays on screen', 'krativ'); ?>">
        <span><?php esc_html_e('Stay time', 'krativ'); ?></span>
        <input type="number" id="khs-duration" form="khs-form" name="duration" min="2" max="60" step="1" value="<?= esc_attr($duration) ?>">
        <span><?php esc_html_e('seconds', 'krativ'); ?></span>
      </label>
      <button type="submit" form="khs-form" id="khs-save" class="button button-primary button-large"><?php esc_html_e('Save slides', 'krativ'); ?></button>
    </div>
  </header>

  <!-- Keeps WordPress admin notices out of the header -->
  <hr class="wp-header-end">

  <?php if (isset($_GET['updated'])): ?>
    <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Hero slides saved.', 'krativ'); ?></p></div>
  <?php endif; ?>
  <?php if (isset($_GET['error']) && $_GET['error'] === 'no-media'): ?>
    <div class="notice notice-error is-dismissible"><p><?php esc_html_e('Nothing was saved. Every slide needs an image or video before saving.', 'krativ'); ?></p></div>
  <?php endif; ?>
  <div class="notice notice-error inline" id="khs-error" role="alert" hidden><p></p></div>

  <form method="post" action="<?= esc_url($save_url) ?>" id="khs-form" novalidate>
    <input type="hidden" name="action" value="krativ_save_slides">
    <?php wp_nonce_field(self::NONCE, 'krativ_nonce'); ?>

    <div class="khs-layout">

      <!-- Slide list -->
      <aside class="khs-nav">
        <div class="khs-nav-head">
          <h2><?php esc_html_e('Slides', 'krativ'); ?></h2>
          <span class="khs-count" id="khs-count"></span>
        </div>
        <div id="khs-nav-list"></div>
        <button type="button" class="button khs-add" id="khs-add" data-act="add">
          <span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
          <?php esc_html_e('Add slide', 'krativ'); ?>
        </button>
        <p class="khs-nav-hint"><?php esc_html_e('Drag the handle to change the order slides appear in.', 'krativ'); ?></p>
      </aside>

      <!-- Editor -->
      <div class="khs-panes" id="khs-panes">
        <div class="khs-empty" id="khs-empty" hidden>
          <span class="dashicons dashicons-images-alt2" aria-hidden="true"></span>
          <strong><?php esc_html_e('No slides yet', 'krativ'); ?></strong>
          <span><?php esc_html_e('Add your first slide to start building the hero.', 'krativ'); ?></span>
          <button type="button" class="button button-primary" data-act="add"><?php esc_html_e('Add slide', 'krativ'); ?></button>
        </div>
        <?php foreach ($slides as $i => $s): ?>
          <?php self::renderPane($i, $s); ?>
        <?php endforeach; ?>
      </div>

    </div>
  </form>

  <template id="khs-pane-template"><?php self::renderPane('__I__', []); ?></template>
</div>

<style>
#krativ-hs{
  --khs-accent:#a3211c;
  --khs-accent-dark:#861a16;
  --khs-ink:#1d2327;
  --khs-muted:#646970;
  --khs-line:#dcdcde;
  --khs-soft:#f6f7f7;
  --khs-warn:#b32d2e;
  margin:0 0 0 -20px;
  color:var(--khs-ink);
}
@media(max-width:782px){#krativ-hs{margin-left:-10px}}
#krativ-hs [hidden]{display:none!important}
#krativ-hs button:focus-visible,
#krativ-hs a:focus-visible,
#krativ-hs input:focus-visible,
#krativ-hs select:focus-visible,
#krativ-hs textarea:focus-visible{outline:2px solid var(--khs-accent);outline-offset:1px;box-shadow:none}

/* Header */
#krativ-hs .khs-head{
  display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;
  background:#fff;border-bottom:1px solid var(--khs-line);padding:14px 32px;z-index:50;
}
@media(min-width:783px){#krativ-hs .khs-head{position:sticky;top:32px}}
#krativ-hs .khs-head h1{margin:0;padding:0;font-size:20px;font-weight:600;line-height:1.3}
#krativ-hs .khs-head p{margin:2px 0 0;color:var(--khs-muted);font-size:13px}
#krativ-hs .khs-head-actions{display:flex;align-items:center;gap:16px;flex-wrap:wrap}
#krativ-hs .khs-dirty{background:#fcf9e8;border:1px solid #dba617;color:#614a00;font-size:12px;font-weight:600;padding:3px 10px;border-radius:99px}
#krativ-hs .khs-duration{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--khs-muted)}
#krativ-hs .khs-duration input{width:68px;min-height:32px;text-align:center}
#krativ-hs .button-primary{background:var(--khs-accent);border-color:var(--khs-accent-dark);color:#fff}
#krativ-hs .button-primary:hover,
#krativ-hs .button-primary:focus{background:var(--khs-accent-dark);border-color:var(--khs-accent-dark);color:#fff}
#krativ-hs .button-primary[disabled]{background:#c98b88!important;border-color:#c98b88!important;color:#fff!important}
@media(max-width:782px){#krativ-hs .khs-head{padding-left:16px;padding-right:16px}}

/* Notices */
#krativ-hs > .notice{margin:16px 32px 0}
@media(max-width:782px){#krativ-hs > .notice{margin:12px 16px 0}}

/* Layout */
#krativ-hs .khs-layout{display:flex;gap:20px;align-items:flex-start;padding:24px 32px 48px;max-width:1360px}
@media(max-width:782px){#krativ-hs .khs-layout{padding:16px}}
@media(max-width:1000px){#krativ-hs .khs-layout{flex-direction:column}}

/* Slide list */
#krativ-hs .khs-nav{flex:0 0 260px;width:260px;background:#fff;border:1px solid var(--khs-line);border-radius:6px;padding:16px;display:flex;flex-direction:column;gap:12px}
@media(min-width:1001px){#krativ-hs .khs-nav{position:sticky;top:116px}}
@media(max-width:1000px){#krativ-hs .khs-nav{flex:auto;width:100%;box-sizing:border-box}}
#krativ-hs .khs-nav-head{display:flex;align-items:baseline;justify-content:space-between}
#krativ-hs .khs-nav-head h2{margin:0;padding:0;font-size:14px;font-weight:600}
#krativ-hs .khs-count{font-size:12px;color:var(--khs-muted)}
#krativ-hs #khs-nav-list{display:flex;flex-direction:column;gap:8px}
#krativ-hs .khs-item{display:flex;align-items:center;gap:6px;background:#fff;border:1px solid var(--khs-line);border-radius:6px;padding:6px 8px 6px 4px;transition:border-color .12s ease}
#krativ-hs .khs-item:hover{border-color:#a7aaad}
#krativ-hs .khs-item.is-active{border-color:var(--khs-accent);box-shadow:0 0 0 1px var(--khs-accent)}
#krativ-hs .khs-grip{flex:0 0 auto;color:#a7aaad;cursor:grab;width:18px;height:20px;font-size:18px;line-height:20px}
#krativ-hs .khs-grip:active{cursor:grabbing}
#krativ-hs .khs-item-main{flex:1;min-width:0;display:flex;align-items:center;gap:10px;background:none;border:0;padding:0;margin:0;cursor:pointer;text-align:left;color:inherit;font:inherit;border-radius:4px}
#krativ-hs .khs-thumb{width:56px;height:36px;flex:0 0 auto;border-radius:4px;background:#f0f0f1;color:#8c8f94;display:grid;place-items:center;overflow:hidden}
#krativ-hs .khs-thumb img{width:100%;height:100%;object-fit:cover;display:block}
#krativ-hs .khs-item-txt{min-width:0;display:flex;flex-direction:column;gap:1px}
#krativ-hs .khs-item-name{font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
#krativ-hs .khs-item-meta{font-size:12px;color:var(--khs-muted)}
#krativ-hs .khs-item-meta.is-warn{color:var(--khs-warn);font-weight:600}
#krativ-hs .khs-item-ph{border:1px dashed var(--khs-accent);border-radius:6px;background:#fbeceb;height:50px}
#krativ-hs .ui-sortable-helper{box-shadow:0 6px 16px rgba(0,0,0,.16)}
#krativ-hs .khs-add{display:flex;align-items:center;justify-content:center;gap:6px;min-height:36px}
#krativ-hs .khs-add .dashicons{font-size:16px;width:16px;height:16px}
#krativ-hs .khs-nav-hint{margin:0;font-size:12px;color:var(--khs-muted);line-height:1.5}

/* Editor */
#krativ-hs .khs-panes{flex:1;min-width:0}
#krativ-hs .khs-empty{background:#fff;border:1px dashed #c3c4c7;border-radius:6px;padding:56px 24px;display:flex;flex-direction:column;align-items:center;gap:8px;text-align:center;color:var(--khs-muted)}
#krativ-hs .khs-empty .dashicons{font-size:32px;width:32px;height:32px;color:#a7aaad}
#krativ-hs .khs-empty strong{color:var(--khs-ink);font-size:15px}
#krativ-hs .khs-empty .button{margin-top:8px}
#krativ-hs .khs-pane{display:none}
#krativ-hs .khs-pane.is-current{display:block}
#krativ-hs .khs-pane-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}
#krativ-hs .khs-pane-id{min-width:0}
#krativ-hs .khs-pane-id h2{margin:0;padding:0;font-size:18px;font-weight:600;line-height:1.3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
#krativ-hs .khs-pane-id span{font-size:12px;color:var(--khs-muted)}
#krativ-hs .khs-tools{display:flex;gap:6px;flex:0 0 auto}
#krativ-hs .khs-icon{width:32px;height:32px;display:inline-grid;place-items:center;padding:0;background:#fff;border:1px solid #c3c4c7;border-radius:4px;cursor:pointer;color:#50575e}
#krativ-hs .khs-icon .dashicons{font-size:18px;width:18px;height:18px}
#krativ-hs .khs-icon:hover:not([disabled]){border-color:var(--khs-accent);color:var(--khs-accent)}
#krativ-hs .khs-icon.is-danger:hover:not([disabled]){border-color:var(--khs-warn);color:var(--khs-warn)}
#krativ-hs .khs-icon[disabled]{opacity:.4;cursor:default}

#krativ-hs .khs-pane-body{display:grid;grid-template-columns:minmax(0,1fr);gap:20px;align-items:start}
@media(min-width:1320px){
  #krativ-hs .khs-pane-body{grid-template-columns:minmax(0,1fr) 400px}
  #krativ-hs .khs-preview-col{position:sticky;top:116px}
}
#krativ-hs .khs-preview-col{order:-1}
@media(min-width:1320px){#krativ-hs .khs-preview-col{order:0}}

/* Cards */
#krativ-hs .khs-card{background:#fff;border:1px solid var(--khs-line);border-radius:6px;padding:18px 20px;margin-bottom:16px}
#krativ-hs .khs-card:last-child{margin-bottom:0}
#krativ-hs .khs-card h3{margin:0 0 14px;padding:0;font-size:14px;font-weight:600}
#krativ-hs .khs-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
@media(max-width:700px){#krativ-hs .khs-grid{grid-template-columns:1fr}}
#krativ-hs .khs-full{grid-column:1/-1}
#krativ-hs .khs-field{display:flex;flex-direction:column;gap:6px;margin:0}
#krativ-hs .khs-label{font-size:13px;font-weight:600}
#krativ-hs .khs-help{font-size:12px;color:var(--khs-muted);line-height:1.4}
#krativ-hs .khs-input,
#krativ-hs .khs-select,
#krativ-hs .khs-textarea{width:100%;max-width:none;box-sizing:border-box;min-height:36px;border:1px solid #8c8f94;border-radius:4px;padding:6px 10px;font-size:14px;background:#fff}
#krativ-hs .khs-input:focus,
#krativ-hs .khs-select:focus,
#krativ-hs .khs-textarea:focus{border-color:var(--khs-accent)}
#krativ-hs .khs-textarea{min-height:84px;resize:vertical}
#krativ-hs .khs-btn-group{display:flex;flex-direction:column;gap:10px;padding:14px;background:var(--khs-soft);border:1px solid #eceded;border-radius:6px}
#krativ-hs .khs-btn-group strong{font-size:13px}

/* Media */
#krativ-hs .khs-seg{display:inline-flex;border:1px solid #8c8f94;border-radius:4px;overflow:hidden;align-self:flex-start}
#krativ-hs .khs-seg button{display:inline-flex;align-items:center;gap:6px;background:#fff;color:var(--khs-ink);border:0;padding:6px 14px;font-size:13px;cursor:pointer;margin:0}
#krativ-hs .khs-seg button + button{border-left:1px solid #8c8f94}
#krativ-hs .khs-seg button[aria-pressed="true"]{background:var(--khs-accent);color:#fff}
#krativ-hs .khs-seg .dashicons{font-size:16px;width:16px;height:16px}
#krativ-hs .khs-media{display:flex;align-items:center;gap:14px;margin:16px 0;padding:12px;border:1px dashed #c3c4c7;border-radius:6px;background:var(--khs-soft)}
#krativ-hs .khs-media-thumb{width:96px;height:54px;flex:0 0 auto;border-radius:4px;background:#e7e8ea;color:#8c8f94;display:grid;place-items:center;overflow:hidden}
#krativ-hs .khs-media-thumb img{width:100%;height:100%;object-fit:cover;display:block}
#krativ-hs .khs-media-meta{flex:1;min-width:0;font-size:13px}
#krativ-hs .khs-media-meta strong{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-weight:600}
#krativ-hs .khs-media-btns{display:flex;align-items:center;gap:12px;flex:0 0 auto}
#krativ-hs .khs-clear{color:var(--khs-warn)!important;text-decoration:none}
#krativ-hs .khs-clear:hover{text-decoration:underline}
@media(max-width:600px){#krativ-hs .khs-media{flex-wrap:wrap}}

/* Live preview */
#krativ-hs .khs-stage{position:relative;aspect-ratio:16/9;background:linear-gradient(120deg,#16273c,#0e1a29);border-radius:6px;overflow:hidden;container-type:inline-size;color:#fff;border:1px solid #0e1a29}
#krativ-hs .khs-stage-media,
#krativ-hs .khs-stage-media img,
#krativ-hs .khs-stage-media video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
#krativ-hs .khs-stage-scrim{position:absolute;inset:0;background:linear-gradient(90deg,rgba(10,18,28,.8),rgba(10,18,28,.25))}
#krativ-hs .khs-stage-copy{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:center;align-items:flex-start;gap:2.4cqw;padding:0 7cqw;max-width:78%;box-sizing:border-box}
#krativ-hs .khs-pv-eyebrow{font-size:2.8cqw;letter-spacing:.12em;color:rgba(255,255,255,.82);font-weight:600}
#krativ-hs .khs-pv-title{font-size:6.6cqw;line-height:1.1;font-weight:700;color:#fff}
#krativ-hs .khs-pv-title em{font-weight:400}
#krativ-hs .khs-pv-title.is-placeholder{opacity:.45}
#krativ-hs .khs-pv-sub{margin:0;font-size:3cqw;line-height:1.5;color:rgba(255,255,255,.88)}
#krativ-hs .khs-pv-btns{display:flex;gap:1.8cqw;margin-top:.8cqw}
#krativ-hs .khs-pv-btn{font-size:2.8cqw;font-weight:600;padding:1.4cqw 3cqw;border-radius:.7cqw;background:var(--khs-accent);color:#fff}
#krativ-hs .khs-pv-btn.is-secondary{background:transparent;box-shadow:inset 0 0 0 1px rgba(255,255,255,.75)}
#krativ-hs .khs-pv-eyebrow:empty,
#krativ-hs .khs-pv-sub:empty,
#krativ-hs .khs-pv-btn:empty{display:none}
#krativ-hs .khs-stage-pick{position:absolute;top:10px;right:10px}
#krativ-hs .khs-caption{margin:8px 0 0;font-size:12px;color:var(--khs-muted)}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('khs-form');
    if (!form) { return; }

    var i18n    = <?php echo wp_json_encode($i18n, JSON_HEX_TAG | JSON_HEX_AMP); ?>;
    var bundledVideo = <?php echo wp_json_encode(esc_url_raw(teg_bundled_hero_video_url()), JSON_HEX_TAG | JSON_HEX_AMP); ?>;
    var listEl  = document.getElementById('khs-nav-list');
    var panesEl = document.getElementById('khs-panes');
    var emptyEl = document.getElementById('khs-empty');
    var countEl = document.getElementById('khs-count');
    var dirtyEl = document.getElementById('khs-dirty');
    var saveBtn = document.getElementById('khs-save');
    var errEl   = document.getElementById('khs-error');
    var tpl     = document.getElementById('khs-pane-template');
    var uidSeq  = 0;
    var dirty   = false;

    /* ── helpers ─────────────────────────────────────── */
    function el(tag, cls, text) {
        var n = document.createElement(tag);
        if (cls) { n.className = cls; }
        if (text != null) { n.textContent = text; }
        return n;
    }
    function q(p, role) { return p.querySelector('[data-role="' + role + '"]'); }
    function panes() { return Array.prototype.slice.call(panesEl.querySelectorAll(':scope > .khs-pane')); }
    function isCurrent(p) { return p.classList.contains('is-current'); }
    function typeOf(p) { return q(p, 'media_type').value === 'video' ? 'video' : 'image'; }
    function srcOf(p) { return q(p, 'src').value.trim(); }
    function indexOf(p) { return parseInt(p.dataset.index, 10) || 0; }
    function titleOf(p) {
        var h = q(p, 'heading_pre').value.trim();
        return h || i18n.slideN.replace('%d', indexOf(p) + 1);
    }
    function fileName(url) {
        try {
            var u = new URL(url, window.location.href);
            return decodeURIComponent(u.pathname.split('/').pop() || url);
        } catch (e) { return url; }
    }
    function dashicon(name) { return el('span', 'dashicons dashicons-' + name); }

    function setDirty(v) {
        dirty = v;
        dirtyEl.hidden = !v;
        if (v) { errEl.hidden = true; }
    }

    /* ── pane lifecycle ──────────────────────────────── */
    function initPane(p) {
        p.dataset.uid = String(++uidSeq);
        p._srcs = { image: '', video: '' };
        p._srcs[typeOf(p)] = srcOf(p);
        p._mkey = null;
    }

    function updatePreview(p) {
        var type = typeOf(p), src = srcOf(p);
        var mediaEl = q(p, 'stage-media');
        var key = type + '|' + src;
        if (p._mkey !== key) {
            p._mkey = key;
            mediaEl.textContent = '';
            if (src && type === 'video') {
                var v = document.createElement('video');
                v.src = src; v.muted = true; v.loop = true; v.autoplay = true; v.playsInline = true;
                mediaEl.appendChild(v);
                var pr = v.play && v.play();
                if (pr && pr.catch) { pr.catch(function () {}); }
            } else if (src) {
                var im = new Image();
                im.alt = ''; im.src = src;
                mediaEl.appendChild(im);
            }
        }
        var pre = q(p, 'heading_pre').value.trim();
        var acc = q(p, 'heading_bold').value.trim();
        var hasTitle = pre !== '' || acc !== '';
        q(p, 'pv-pre').textContent = hasTitle ? pre : i18n.headlinePlaceholder;
        q(p, 'pv-accent').textContent = acc;
        q(p, 'pv-title').classList.toggle('is-placeholder', !hasTitle);
        q(p, 'pv-eyebrow').textContent = q(p, 'eyebrow').value.trim();
        q(p, 'pv-sub').textContent = q(p, 'subtext').value.trim();
        q(p, 'pv-b1').textContent = q(p, 'cta_1_label').value.trim();
        q(p, 'pv-b2').textContent = q(p, 'cta_2_label').value.trim();
    }

    function syncPane(p) {
        var type = typeOf(p), src = srcOf(p), video = type === 'video';

        p.querySelectorAll('[data-act="type"]').forEach(function (b) {
            b.setAttribute('aria-pressed', b.dataset.type === type ? 'true' : 'false');
        });
        q(p, 'anim-field').hidden = video;

        var thumb = q(p, 'media-thumb');
        thumb.textContent = '';
        if (src && !video) {
            var im = new Image(); im.alt = ''; im.src = src; thumb.appendChild(im);
        } else {
            thumb.appendChild(dashicon(video ? 'format-video' : 'format-image'));
        }

        var name = q(p, 'media-name');
        name.textContent = src ? fileName(src) : (video ? i18n.noVideo : i18n.noImage);
        name.title = src;

        var label = src ? (video ? i18n.replaceVideo : i18n.replaceImage)
                        : (video ? i18n.chooseVideo : i18n.chooseImage);
        q(p, 'pick').textContent = label;
        q(p, 'stage-pick').textContent = label;
        q(p, 'clear').hidden = !src;

        updatePreview(p);
    }

    /* ── numbering + navigation ──────────────────────── */
    function renumber() {
        var ps = panes();
        ps.forEach(function (p, i) {
            p.dataset.index = i;
            p.querySelectorAll('[name]').forEach(function (inp) {
                inp.name = inp.name.replace(/^slides\[[^\]]*\]/, 'slides[' + i + ']');
            });
            q(p, 'pane-pos').textContent = i18n.slideOf.replace('%1$d', i + 1).replace('%2$d', ps.length);
            q(p, 'pane-title').textContent = titleOf(p);
            p.querySelector('[data-act="up"]').disabled = (i === 0);
            p.querySelector('[data-act="down"]').disabled = (i === ps.length - 1);
        });
        countEl.textContent = ps.length === 1 ? i18n.one : i18n.many.replace('%d', ps.length);
        emptyEl.hidden = ps.length > 0;
        if (ps.length && !ps.some(isCurrent)) { ps[0].classList.add('is-current'); }
    }

    function renderNav() {
        listEl.textContent = '';
        panes().forEach(function (p) {
            var type = typeOf(p), src = srcOf(p);

            var item = el('div', 'khs-item' + (isCurrent(p) ? ' is-active' : ''));
            item.dataset.uid = p.dataset.uid;

            var grip = dashicon('menu');
            grip.classList.add('khs-grip');
            grip.setAttribute('aria-hidden', 'true');

            var main = el('button', 'khs-item-main');
            main.type = 'button';

            var thumb = el('span', 'khs-thumb');
            if (src && type === 'image') {
                var im = new Image(); im.alt = ''; im.src = src; thumb.appendChild(im);
            } else {
                thumb.appendChild(dashicon(type === 'video' ? 'format-video' : 'format-image'));
            }

            var txt  = el('span', 'khs-item-txt');
            var meta = el('span', 'khs-item-meta' + (src ? '' : ' is-warn'),
                          src ? (type === 'video' ? i18n.video : i18n.image) : i18n.noMedia);
            txt.appendChild(el('span', 'khs-item-name', titleOf(p)));
            txt.appendChild(meta);

            main.appendChild(thumb);
            main.appendChild(txt);
            main.addEventListener('click', function () { select(p); });

            item.appendChild(grip);
            item.appendChild(main);
            listEl.appendChild(item);
        });
        if (sortableReady) { window.jQuery(listEl).sortable('refresh'); }
    }

    function refresh() { renumber(); renderNav(); }

    function select(p) {
        panes().forEach(function (x) { x.classList.toggle('is-current', x === p); });
        renderNav();
    }

    /* ── drag to reorder ─────────────────────────────── */
    var sortableReady = false;
    if (window.jQuery && window.jQuery.fn.sortable) {
        window.jQuery(listEl).sortable({
            handle: '.khs-grip',
            items: '> .khs-item',
            axis: 'y',
            tolerance: 'pointer',
            placeholder: 'khs-item-ph',
            forcePlaceholderSize: true,
            update: function () {
                Array.prototype.forEach.call(listEl.children, function (item) {
                    var p = panesEl.querySelector('.khs-pane[data-uid="' + item.dataset.uid + '"]');
                    if (p) { panesEl.appendChild(p); }
                });
                setDirty(true);
                setTimeout(refresh, 0);
            }
        });
        sortableReady = true;
    }

    /* ── slide actions ───────────────────────────────── */
    function addSlide() {
        var node = document.importNode(tpl.content, true).firstElementChild;
        panesEl.appendChild(node);
        initPane(node);
        panes().forEach(function (x) { x.classList.remove('is-current'); });
        node.classList.add('is-current');
        syncPane(node);
        refresh();
        setDirty(true);
    }

    function duplicateSlide(p) {
        var clone = p.cloneNode(true);
        clone.classList.remove('is-current');
        p.parentNode.insertBefore(clone, p.nextSibling);
        initPane(clone);
        clone._srcs = Object.assign({}, p._srcs);
        syncPane(clone);
        setDirty(true);
        renumber();
        select(clone);
    }

    function removeSlide(p) {
        if (!window.confirm(i18n.confirmRemove)) { return; }
        var ps = panes(), i = ps.indexOf(p);
        var next = ps[i + 1] || ps[i - 1];
        p.remove();
        if (next) { next.classList.add('is-current'); }
        setDirty(true);
        refresh();
    }

    function moveSlide(p, dir) {
        var ps = panes(), i = ps.indexOf(p), sib = ps[i + dir];
        if (!sib) { return; }
        if (dir < 0) { panesEl.insertBefore(p, sib); } else { panesEl.insertBefore(sib, p); }
        setDirty(true);
        refresh();
    }

    function setType(p, type) {
        var old = typeOf(p);
        if (old === type) { return; }
        p._srcs[old] = srcOf(p);                 // remember the other type's file
        q(p, 'media_type').value = type;
        q(p, 'src').value = p._srcs[type] || '';
        syncPane(p);
        setDirty(true);
        renderNav();
    }

    function pickMedia(p) {
        var kind = typeOf(p);
        var frame = wp.media({
            title: kind === 'video' ? i18n.selectVideo : i18n.selectImage,
            button: { text: i18n.useMedia },
            multiple: false,
            library: { type: kind }
        });
        frame.on('select', function () {
            var att = frame.state().get('selection').first().toJSON();
            p._srcs[kind] = att.url;
            q(p, 'src').value = att.url;
            syncPane(p);
            setDirty(true);
            renderNav();
        });
        frame.open();
    }

    function useBundled(p) {
        if (typeOf(p) !== 'video') { setType(p, 'video'); }
        p._srcs.video = bundledVideo;
        q(p, 'src').value = bundledVideo;
        syncPane(p);
        setDirty(true);
        renderNav();
    }

    function clearMedia(p) {
        p._srcs[typeOf(p)] = '';
        q(p, 'src').value = '';
        syncPane(p);
        setDirty(true);
        renderNav();
    }

    /* ── events ──────────────────────────────────────── */
    form.addEventListener('click', function (e) {
        var b = e.target.closest('[data-act]');
        if (!b || !form.contains(b)) { return; }
        var p = b.closest('.khs-pane');
        switch (b.dataset.act) {
            case 'add':   addSlide(); break;
            case 'type':  p && setType(p, b.dataset.type); break;
            case 'pick':  p && pickMedia(p); break;
            case 'bundled': p && useBundled(p); break;
            case 'clear': p && clearMedia(p); break;
            case 'up':    p && moveSlide(p, -1); break;
            case 'down':  p && moveSlide(p, 1); break;
            case 'dup':   p && duplicateSlide(p); break;
            case 'remove': p && removeSlide(p); break;
        }
    });

    function onEdit(e) {
        var p = e.target.closest && e.target.closest('.khs-pane');
        if (!p) { return; }
        updatePreview(p);
        if (e.target.dataset.role === 'heading_pre') {
            q(p, 'pane-title').textContent = titleOf(p);
            renderNav();
        }
        setDirty(true);
    }
    form.addEventListener('input', onEdit);
    form.addEventListener('change', onEdit);
    document.getElementById('khs-duration').addEventListener('input', function () { setDirty(true); });

    form.addEventListener('submit', function (e) {
        var missing = panes().filter(function (p) { return srcOf(p) === ''; });
        if (missing.length) {
            e.preventDefault();
            select(missing[0]);
            errEl.querySelector('p').textContent = i18n.needsMedia;
            errEl.hidden = false;
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }
        dirty = false;
        saveBtn.disabled = true;
        saveBtn.textContent = i18n.saving;
    });

    window.addEventListener('beforeunload', function (e) {
        if (dirty) { e.preventDefault(); e.returnValue = ''; }
    });
    window.addEventListener('pageshow', function () {
        saveBtn.disabled = false;
        saveBtn.textContent = i18n.save;
    });

    /* ── boot ────────────────────────────────────────── */
    panes().forEach(function (p) { initPane(p); syncPane(p); });
    refresh();

    // Drop ?updated / ?error from the URL so a refresh doesn't replay the notice.
    if (window.history.replaceState && /[?&](updated|error)=/.test(window.location.search)) {
        var u = new URL(window.location.href);
        u.searchParams.delete('updated');
        u.searchParams.delete('error');
        window.history.replaceState(null, '', u.toString());
    }
});
</script>
        <?php
    }

    /**
     * One editor pane (also used as the JS template with __I__ placeholders).
     *
     * @param int|string $i     Index or placeholder token.
     * @param array      $slide Normalized slide data.
     */
    protected static function renderPane($i, array $slide): void
    {
        $type = ($slide['type'] ?? 'image') === 'video' ? 'video' : 'image';
        $src  = (string) ($slide['src'] ?? '');
        $anim = (string) ($slide['anim'] ?? 'fade');
        $transition = (string) ($slide['transition'] ?? 'crossfade');
        $idx  = esc_attr((string) $i);
        $val  = static fn(string $k): string => esc_attr((string) ($slide[$k] ?? ''));
        $cta  = static function (int $n, string $k) use ($slide): string {
            $arr = is_array($slide['cta_' . $n] ?? null) ? $slide['cta_' . $n] : [];
            return esc_attr((string) ($arr[$k] ?? ''));
        };
        ?>
<section class="khs-pane" data-index="<?= $idx ?>">

  <div class="khs-pane-head">
    <div class="khs-pane-id">
      <h2 data-role="pane-title"></h2>
      <span data-role="pane-pos"></span>
    </div>
    <div class="khs-tools">
      <button type="button" class="khs-icon" data-act="up" title="<?php esc_attr_e('Move earlier', 'krativ'); ?>" aria-label="<?php esc_attr_e('Move slide earlier', 'krativ'); ?>"><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button>
      <button type="button" class="khs-icon" data-act="down" title="<?php esc_attr_e('Move later', 'krativ'); ?>" aria-label="<?php esc_attr_e('Move slide later', 'krativ'); ?>"><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>
      <button type="button" class="khs-icon" data-act="dup" title="<?php esc_attr_e('Duplicate', 'krativ'); ?>" aria-label="<?php esc_attr_e('Duplicate slide', 'krativ'); ?>"><span class="dashicons dashicons-admin-page" aria-hidden="true"></span></button>
      <button type="button" class="khs-icon is-danger" data-act="remove" title="<?php esc_attr_e('Remove', 'krativ'); ?>" aria-label="<?php esc_attr_e('Remove slide', 'krativ'); ?>"><span class="dashicons dashicons-trash" aria-hidden="true"></span></button>
    </div>
  </div>

  <div class="khs-pane-body">

    <div class="khs-form-col">

      <!-- Media -->
      <section class="khs-card">
        <h3><?php esc_html_e('Media', 'krativ'); ?></h3>

        <div class="khs-field">
          <span class="khs-label"><?php esc_html_e('Media type', 'krativ'); ?></span>
          <input type="hidden" name="slides[<?= $idx ?>][media_type]" value="<?= esc_attr($type) ?>" data-role="media_type">
          <div class="khs-seg" role="group" aria-label="<?php esc_attr_e('Media type', 'krativ'); ?>">
            <button type="button" data-act="type" data-type="image" aria-pressed="<?= $type === 'image' ? 'true' : 'false' ?>"><span class="dashicons dashicons-format-image" aria-hidden="true"></span><?php esc_html_e('Image', 'krativ'); ?></button>
            <button type="button" data-act="type" data-type="video" aria-pressed="<?= $type === 'video' ? 'true' : 'false' ?>"><span class="dashicons dashicons-format-video" aria-hidden="true"></span><?php esc_html_e('Video', 'krativ'); ?></button>
          </div>
        </div>

        <div class="khs-media">
          <span class="khs-media-thumb" data-role="media-thumb"></span>
          <div class="khs-media-meta"><strong data-role="media-name"></strong></div>
          <input type="hidden" name="slides[<?= $idx ?>][src]" value="<?= esc_attr($src) ?>" data-role="src">
          <div class="khs-media-btns">
            <button type="button" class="button" data-act="pick" data-role="pick"></button>
            <button type="button" class="button-link" data-act="bundled" title="<?php esc_attr_e('Use the drone video included with the theme — no upload needed', 'krativ'); ?>"><?php esc_html_e('Use bundled drone shot', 'krativ'); ?></button>
            <button type="button" class="button-link khs-clear" data-act="clear" data-role="clear"><?php esc_html_e('Remove', 'krativ'); ?></button>
          </div>
        </div>

        <label class="khs-field" data-role="anim-field">
          <span class="khs-label"><?php esc_html_e('Entrance animation', 'krativ'); ?></span>
          <select class="khs-select" name="slides[<?= $idx ?>][anim]">
            <?php foreach (self::ANIMS as $k => $lbl): ?>
              <option value="<?= esc_attr($k) ?>" <?= selected($anim, $k, false) ?>><?= esc_html($lbl) ?></option>
            <?php endforeach; ?>
          </select>
          <span class="khs-help"><?php esc_html_e('Applies to image slides only.', 'krativ'); ?></span>
        </label>

        <label class="khs-field">
          <span class="khs-label"><?php esc_html_e('Slide transition', 'krativ'); ?></span>
          <select class="khs-select" name="slides[<?= $idx ?>][transition]">
            <?php foreach (self::TRANSITIONS as $k => $lbl): ?>
              <option value="<?= esc_attr($k) ?>" <?= selected($transition, $k, false) ?>><?= esc_html($lbl) ?></option>
            <?php endforeach; ?>
          </select>
          <span class="khs-help"><?php esc_html_e('How this slide enters when the carousel moves to it.', 'krativ'); ?></span>
        </label>
      </section>

      <!-- Text -->
      <section class="khs-card">
        <h3><?php esc_html_e('Text', 'krativ'); ?></h3>
        <div class="khs-grid">
          <label class="khs-field khs-full">
            <span class="khs-label"><?php esc_html_e('Eyebrow', 'krativ'); ?></span>
            <input class="khs-input" type="text" name="slides[<?= $idx ?>][eyebrow]" value="<?= $val('eyebrow') ?>" data-role="eyebrow" placeholder="<?php esc_attr_e('Small line above the headline', 'krativ'); ?>">
          </label>
          <label class="khs-field">
            <span class="khs-label"><?php esc_html_e('Headline', 'krativ'); ?></span>
            <input class="khs-input" type="text" name="slides[<?= $idx ?>][heading_pre]" value="<?= $val('heading_pre') ?>" data-role="heading_pre" placeholder="<?php esc_attr_e('Main headline', 'krativ'); ?>">
          </label>
          <label class="khs-field">
            <span class="khs-label"><?php esc_html_e('Headline accent', 'krativ'); ?></span>
            <input class="khs-input" type="text" name="slides[<?= $idx ?>][heading_bold]" value="<?= $val('heading_bold') ?>" data-role="heading_bold">
            <span class="khs-help"><?php esc_html_e('Shown in italics after the headline.', 'krativ'); ?></span>
          </label>
          <label class="khs-field khs-full">
            <span class="khs-label"><?php esc_html_e('Subtext', 'krativ'); ?></span>
            <textarea class="khs-textarea" name="slides[<?= $idx ?>][subtext]" rows="3" data-role="subtext"><?= esc_textarea((string) ($slide['subtext'] ?? '')) ?></textarea>
          </label>
        </div>
      </section>

      <!-- Buttons -->
      <section class="khs-card">
        <h3><?php esc_html_e('Buttons', 'krativ'); ?></h3>
        <div class="khs-grid">
          <?php foreach ([1 => __('Primary button', 'krativ'), 2 => __('Secondary button', 'krativ')] as $n => $title): ?>
            <div class="khs-btn-group">
              <strong><?= esc_html($title) ?></strong>
              <label class="khs-field">
                <span class="khs-label"><?php esc_html_e('Label', 'krativ'); ?></span>
                <input class="khs-input" type="text" name="slides[<?= $idx ?>][cta_<?= $n ?>][label]" value="<?= $cta($n, 'label') ?>" data-role="cta_<?= $n ?>_label" placeholder="<?php esc_attr_e('e.g. Get a quote', 'krativ'); ?>">
              </label>
              <label class="khs-field">
                <span class="khs-label"><?php esc_html_e('Link', 'krativ'); ?></span>
                <input class="khs-input" type="text" inputmode="url" name="slides[<?= $idx ?>][cta_<?= $n ?>][url]" value="<?= $cta($n, 'url') ?>" placeholder="https://  or  /contact">
              </label>
            </div>
          <?php endforeach; ?>
        </div>
      </section>

    </div>

    <!-- Live preview -->
    <div class="khs-preview-col">
      <div class="khs-stage">
        <div class="khs-stage-media" data-role="stage-media"></div>
        <div class="khs-stage-scrim"></div>
        <div class="khs-stage-copy">
          <span class="khs-pv-eyebrow" data-role="pv-eyebrow"></span>
          <div class="khs-pv-title" data-role="pv-title"><span data-role="pv-pre"></span> <em data-role="pv-accent"></em></div>
          <p class="khs-pv-sub" data-role="pv-sub"></p>
          <div class="khs-pv-btns">
            <span class="khs-pv-btn" data-role="pv-b1"></span>
            <span class="khs-pv-btn is-secondary" data-role="pv-b2"></span>
          </div>
        </div>
        <button type="button" class="button button-small khs-stage-pick" data-act="pick" data-role="stage-pick"></button>
      </div>
      <p class="khs-caption"><?php esc_html_e('Live preview. Fonts and spacing on the site may differ slightly.', 'krativ'); ?></p>
    </div>

  </div>
</section>
        <?php
    }
}