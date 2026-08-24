<?php

namespace Krativ\Setup;

/**
 * Krativ → Hero Slides — a purpose-built management view for the ACF-managed
 * hero slides repeater. ACF remains the data layer; this page provides a
 * sidebar-list + editor-pane interface (media library pickers, live preview,
 * add/remove/reorder-free simple management) instead of the raw repeater UI.
 */
class HeroSlidesManager
{
    protected const SLIDES_FIELD   = 'field_hero_slides';
    protected const DURATION_FIELD = 'field_hero_slide_duration';
    protected const NONCE          = 'krativ_save_slides';

    protected const ANIMS = [
        'fade'             => 'Fade (current)',
        'split-horizontal' => 'Split & Assemble — Horizontal',
        'split-vertical'   => 'Split & Assemble — Vertical',
        'split-diagonal'   => 'Split & Assemble — Diagonal',
    ];

    public static function register(): void
    {
        add_action('admin_menu', [self::class, 'addPage'], 20);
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
            'krativ-hero-slides',
            [self::class, 'render']
        );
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
            esc_url(admin_url('admin.php?page=krativ-hero-slides')),
            esc_html__('Krativ → Hero Slides', 'krativ')
        );
        return $field;
    }

    /**
     * Normalized slide rows straight from ACF.
     */
    protected static function getSlides(): array
    {
        $rows = function_exists('get_field') ? (array) get_field('hero_slides', 'option') : [];
        $out  = [];
        foreach ($rows as $r) {
            $type = ($r['media_type'] ?? 'image') === 'video' ? 'video' : 'image';
            $src  = $r[$type] ?? '';
            $src  = is_array($src) ? ($src['url'] ?? '') : (string) $src;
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

            $anim = $text($s['anim'] ?? '');
            $rows[] = [
                'field_hero_slide_type'         => $type,
                'field_hero_slide_' . $type     => $media_value,
                'field_hero_slide_anim'         => isset(self::ANIMS[$anim]) ? $anim : 'fade',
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
            wp_safe_redirect(admin_url('admin.php?page=krativ-hero-slides&error=no-media'));
            exit;
        }

        update_field(self::SLIDES_FIELD, $rows, 'option');
        update_field(
            self::DURATION_FIELD,
            max(2, min(60, (int) ($_POST['duration'] ?? 6))),
            'option'
        );

        wp_safe_redirect(admin_url('admin.php?page=krativ-hero-slides&updated=1'));
        exit;
    }

    public static function render(): void
    {
        wp_enqueue_media();

        $slides   = self::getSlides();
        $duration = function_exists('get_field') ? (int) get_field(self::DURATION_FIELD, 'option') : 0;
        $duration = $duration >= 2 ? $duration : 6;

        $save_url = admin_url('admin-post.php');
        ?>
<div class="wrap">
  <h1 class="khs-title"><?php esc_html_e('Hero Slides', 'krativ'); ?></h1>
  <?php if (isset($_GET['updated'])): ?>
    <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Hero slides saved.', 'krativ'); ?></p></div>
  <?php endif; ?>
  <?php if (isset($_GET['error']) && $_GET['error'] === 'no-media'): ?>
    <div class="notice notice-error is-dismissible"><p><?php esc_html_e('Nothing was saved — every slide needs an image or video chosen before saving.', 'krativ'); ?></p></div>
  <?php endif; ?>

  <p class="khs-sub"><?php esc_html_e('Manage the media and copy for the front-page hero carousel. Select a slide on the left to edit it.', 'krativ'); ?></p>

  <form method="post" action="<?= esc_url($save_url) ?>" id="khs-form">
    <input type="hidden" name="action" value="krativ_save_slides">
    <?php wp_nonce_field(self::NONCE, 'krativ_nonce'); ?>

    <div class="khs-bar">
      <div class="khs-bar-left">
        <span class="khs-count" id="khs-count"></span>
        <label class="khs-duration">
          <?php esc_html_e('Stay time', 'krativ'); ?>
          <input type="number" name="duration" min="2" max="60" step="1" value="<?= esc_attr($duration) ?>"> s
        </label>
      </div>
      <button type="submit" class="button button-primary khs-save"><?php esc_html_e('Save Slides', 'krativ'); ?></button>
    </div>

    <div class="khs-layout">
      <!-- ── Sidebar: slide list ─────────────────────────────── -->
      <aside class="khs-nav">
        <p class="khs-nav-title"><?php esc_html_e('Slides', 'krativ'); ?></p>
        <div id="khs-nav-list"></div>
        <button type="button" class="khs-add" id="khs-add">＋ <?php esc_html_e('Add Slide', 'krativ'); ?></button>
      </aside>

      <!-- ── Editor panes ─────────────────────────────────────── -->
      <div class="khs-panes" id="khs-panes">
        <?php foreach ($slides as $i => $s): ?>
          <?php self::renderPane($i, $s); ?>
        <?php endforeach; ?>
        <?php if (empty($slides)): ?>
          <div class="khs-empty" id="khs-empty"><?php esc_html_e('No slides yet — click “Add Slide” to create your first one.', 'krativ'); ?></div>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <template id="khs-pane-template"><?php self::renderPane('__I__', []); ?></template>
</div>

<style>
.khs-title{padding-top:8px}
.khs-sub{color:#667085;margin-top:-4px}
.khs-bar{display:flex;align-items:center;justify-content:space-between;background:#fff;border:1px solid #dfe3e8;border-radius:12px;padding:10px 16px;margin:14px 0 18px}
.khs-bar-left{display:flex;align-items:center;gap:18px}
.khs-count{font-weight:700;color:#16273c;font-size:13px}
.khs-duration{display:flex;align-items:center;gap:7px;font-size:12px;color:#475467;font-weight:600}
.khs-duration input{width:64px;height:28px;border-radius:6px;border:1px solid #d0d5dd;padding:0 8px}
.khs-layout{display:flex;gap:22px;align-items:flex-start}
.khs-nav{flex:0 0 262px;position:sticky;top:46px;display:flex;flex-direction:column;gap:10px}
.khs-nav-title{margin:0;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#98a2b3}
#khs-nav-list{display:flex;flex-direction:column;gap:9px}
.khs-item{display:flex;align-items:center;gap:11px;width:100%;box-sizing:border-box;background:#fff;border:1px solid #dfe3e8;border-radius:11px;padding:9px 12px;cursor:pointer;font-size:13px;font-weight:600;color:#1d2327;text-align:left;transition:border-color .15s ease,box-shadow .15s ease}
.khs-item:hover{border-color:#a3aaae}
.khs-item.is-active{border-color:#a3211c;box-shadow:0 0 0 1px #a3211c}
.khs-thumb{width:52px;height:36px;border-radius:7px;background:#16273c;display:grid;place-items:center;color:#fff;font-size:15px;flex:0 0 auto;overflow:hidden;line-height:1}
.khs-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.khs-item-txt{min-width:0;flex:1}
.khs-item-name{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.khs-item-badge{display:inline-block;margin-top:3px;font-size:9px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;padding:2px 7px;border-radius:99px;background:#eef1f4;color:#475467}
.khs-item-badge.is-video{background:#fdf0ee;color:#a3211c}
.khs-add{background:#16273c;color:#fff!important;border:none;border-radius:11px;padding:12px;font-weight:700;font-size:13px;cursor:pointer;transition:background .15s ease}
.khs-add:hover{background:#a3211c}
.khs-panes{flex:1;min-width:0;max-width:880px}
.khs-pane{display:none;background:#fff;border:1px solid #dfe3e8;border-radius:14px;padding:26px 28px 22px;margin-bottom:18px}
.khs-pane.is-current{display:block}
.khs-empty{background:#fff;border:1px dashed #d0d5dd;border-radius:14px;padding:48px;text-align:center;color:#667085}
.khs-sec{font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.09em;color:#a3211c;margin:26px 0 12px;padding-top:18px;border-top:1px solid #eef1f4}
.khs-pane > .khs-sec:first-child{margin-top:0;padding-top:0;border-top:none}
.khs-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 18px}
.khs-field{display:flex;flex-direction:column;gap:6px}
.khs-field.khs-full{grid-column:1/-1}
.khs-label{font-size:12px;font-weight:700;color:#344054}
.khs-label em{font-style:normal;font-weight:500;color:#98a2b3}
.khs-input,.khs-select,.khs-textarea{width:100%;box-sizing:border-box;border:1px solid #d0d5dd;border-radius:8px;padding:8px 11px;font-size:13px;background:#fff}
.khs-textarea{min-height:74px;resize:vertical}
.khs-media{display:flex;align-items:center;gap:14px;background:#f6f7f9;border:1px solid #e4e7ec;border-radius:10px;padding:12px}
.khs-preview{width:120px;height:68px;border-radius:8px;background:#16273c;display:grid;place-items:center;color:#fff;overflow:hidden;flex:0 0 auto;font-size:11px;text-align:center;line-height:1.3}
.khs-preview img{width:100%;height:100%;object-fit:cover;display:block}
.khs-media-meta{flex:1;min-width:0;font-size:12px;color:#475467;word-break:break-all}
.khs-media-btns{display:flex;flex-direction:column;gap:7px}
.khs-media-btns .button{white-space:nowrap}
.khs-remove-row{display:flex;justify-content:flex-end;padding-top:18px;margin-top:24px;border-top:1px solid #f2f4f7}
.khs-remove{color:#a3211c!important;border-color:#a3211c!important}
@media(max-width:1100px){.khs-layout{flex-direction:column}.khs-nav{position:static;width:100%;flex:auto}}
</style>

<script>
(function() {
    var form = document.getElementById('khs-form');
    if (!form) return;

    var listEl  = document.getElementById('khs-nav-list');
    var panesEl = document.getElementById('khs-panes');
    var emptyEl = document.getElementById('khs-empty');
    var tpl     = document.getElementById('khs-pane-template');

    function panes() { return [...panesEl.querySelectorAll('.khs-pane:not(.khs-removing)')]; }
    function idxOf(p) { return parseInt(p.dataset.index, 10); }

    function paneTitle(p) {
        var h = p.querySelector('[data-role="heading_pre"]');
        return h && h.value.trim() ? h.value.trim() : ('Slide ' + (idxOf(p) + 1));
    }
    function paneType(p) { return p.querySelector('[data-role="media_type"]').value === 'video' ? 'Video' : 'Image'; }
    function paneThumb(p) {
        var src = p.querySelector('[data-role="src"]').value.trim();
        var t = p.querySelector('[data-role="media_type"]').value;
        if (src && t !== 'video') return '<img src="' + src + '" alt="">';
        if (src && t === 'video') return '<span style="font-size:17px">🎬</span>';
        return '<span style="opacity:.55">🖼️</span>';
    }

    function rebuildNav() {
        var ps = panes();
        ps.forEach(function(p, i) {
            p.dataset.index = i;
            p.querySelectorAll('[name]').forEach(function(inp) {
                inp.name = inp.name.replace(/slides\[\d*\]/, 'slides[' + i + ']');
            });
        });
        document.getElementById('khs-count').textContent =
            ps.length + (ps.length === 1 ? ' slide' : ' slides');
        emptyEl && emptyEl.remove();

        listEl.innerHTML = '';
        ps.forEach(function(p, i) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'khs-item' + (p.classList.contains('is-current') ? ' is-active' : '');
            b.innerHTML =
                '<span class="khs-thumb">' + paneThumb(p) + '</span>' +
                '<span class="khs-item-txt"><span class="khs-item-name">' + paneTitle(p) + '</span>' +
                '<span class="khs-item-badge' + (paneType(p) === 'Video' ? ' is-video' : '') + '">' + paneType(p) + '</span></span>';
            b.addEventListener('click', function() { select(b); });
            listEl.appendChild(b);
        });

        if (!listEl.children.length && !document.getElementById('khs-empty')) {
            var e = document.createElement('div');
            e.id = 'khs-empty'; e.className = 'khs-empty';
            e.textContent = '<?php echo esc_js(__('No slides yet — click “Add Slide” to create your first one.', 'krativ')); ?>';
            panesEl.appendChild(e);
        }
    }

    function select(itemBtn) {
        listEl.querySelectorAll('.khs-item').forEach(function(x) { x.classList.toggle('is-active', x === itemBtn); });
        var i = [...listEl.children].indexOf(itemBtn);
        panes().forEach(function(p, pi) { p.classList.toggle('is-current', pi === i); });
    }

    function currentPane() {
        var i = [...listEl.querySelectorAll('.khs-item')].findIndex(function(x) { return x.classList.contains('is-active'); });
        return panes()[Math.max(i, 0)] || null;
    }

    /* ── media library ─────────────────────────────── */
    function openMedia(btn) {
        var pane = btn.closest('.khs-pane');
        var kind = btn.dataset.type; // image | video
        var frame = wp.media({
            title: kind === 'video' ? 'Select video' : 'Select image',
            multiple: false,
            library: { type: kind }
        });
        frame.on('select', function() {
            var att = frame.state().get('selection').first().toJSON();
            pane.querySelector('[data-role="src"]').value = att.url;
            syncPreview(pane);
            rebuildNav();
        });
        frame.open();
    }

    function syncPreview(p) {
        var src = p.querySelector('[data-role="src"]').value.trim();
        var t = p.querySelector('[data-role="media_type"]').value;
        var prev = p.querySelector('.khs-preview');
        var meta = p.querySelector('[data-role="meta"]');
        if (!src) { prev.innerHTML = '<span style="opacity:.55">None</span>'; }
        else { prev.innerHTML = (t === 'video') ? '<span>🎬 Video</span>' : '<img src="' + src + '" alt="">'; }
        if (meta) meta.textContent = src || '—';
    }

    function syncFields(p) {
        var v = p.querySelector('[data-role="media_type"]').value === 'video';
        p.querySelector('[data-role="pick-image"]').style.display = v ? 'none' : '';
        p.querySelector('[data-role="pick-video"]').style.display = v ? '' : 'none';
    }

    /* ── delegated events ──────────────────────────── */
    form.addEventListener('click', function(e) {
        var t = e.target.closest('button, a');
        if (!t || !form.contains(t)) return;

        if (t.id === 'khs-add' || t.dataset.role === 'add') { addSlide(); return; }
        if (t.classList.contains('khs-pick'))  { openMedia(t); return; }
        if (t.classList.contains('khs-clear')) {
            var p = t.closest('.khs-pane');
            p.querySelector('[data-role="src"]').value = '';
            syncPreview(p); rebuildNav(); return;
        }
        if (t.classList.contains('khs-remove')) {
            var pane = t.closest('.khs-pane');
            if (confirm('<?php echo esc_js(__('Remove this slide?', 'krativ')); ?>')) {
                pane.remove(); rebuildNav();
                var first = listEl.querySelector('.khs-item');
                first && first.click();
            }
        }
    });

    form.addEventListener('change', function(e) {
        var p = e.target.closest('.khs-pane');
        if (!p) return;
        if (e.target.dataset.role === 'media_type') { syncFields(p); syncPreview(p); rebuildNav(); }
    });

    form.addEventListener('input', function(e) {
        var p = e.target.closest('.khs-pane');
        if (!p) return;
        if (['heading_pre'].includes(e.target.dataset.role)) { rebuildNav(); }
    });

    function addSlide() {
        var html = tpl.innerHTML.replaceAll('__I__', String(panes().length));
        var holder = document.createElement('div');
        holder.innerHTML = html;
        var pane = holder.firstElementChild;
        panesEl.appendChild(pane);
        syncFields(pane); syncPreview(pane); rebuildNav();
        listEl.lastElementChild.click();
        pane.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    /* boot */
    panes().forEach(function(p) { syncFields(p); syncPreview(p); });
    rebuildNav();
    var first = listEl.querySelector('.khs-item');
    first && first.click();
})();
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
        $type = $slide['type'] ?? 'image';
        $src  = $slide['src'] ?? '';
        $anim = $slide['anim'] ?? 'fade';
        $val  = static fn(string $k): string => htmlspecialchars((string) ($slide[$k] ?? ''), ENT_QUOTES);
        ?>
<section class="khs-pane" data-index="<?= esc_attr($i) ?>">
  <div class="khs-sec"><?php esc_html_e('Media', 'krativ'); ?></div>
  <div class="khs-grid">
    <div class="khs-field">
      <span class="khs-label"><?php esc_html_e('Media Type', 'krativ'); ?></span>
      <select class="khs-select" name="slides[<?= esc_attr($i) ?>][media_type]" data-role="media_type">
        <option value="image" <?= selected($type, 'image', false) ?>><?php esc_html_e('Image', 'krativ'); ?></option>
        <option value="video" <?= selected($type, 'video', false) ?>><?php esc_html_e('Video', 'krativ'); ?></option>
      </select>
    </div>
    <div class="khs-field">
      <span class="khs-label"><?php esc_html_e('Entrance Animation', 'krativ'); ?> <em>(<?php esc_html_e('images', 'krativ'); ?>)</em></span>
      <select class="khs-select" name="slides[<?= esc_attr($i) ?>][anim]">
        <?php foreach (self::ANIMS as $k => $lbl): ?>
          <option value="<?= esc_attr($k) ?>" <?= selected($anim, $k, false) ?>><?= esc_html($lbl) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="khs-field khs-full">
      <span class="khs-label"><?php echo $type === 'video' ? esc_html__('Video File', 'krativ') : esc_html__('Image', 'krativ'); ?></span>
      <div class="khs-media">
        <div class="khs-preview"><?php
            if ($src === '') {
                echo '<span style="opacity:.55">' . esc_html__('None', 'krativ') . '</span>';
            } elseif ($type === 'video') {
                echo '<span>🎬</span>';
            } else {
                echo '<img src="' . esc_url($src) . '" alt="">';
            }
        ?></div>
        <div class="khs-media-meta" data-role="meta"><?= esc_html($src) ?></div>
        <input type="hidden" name="slides[<?= esc_attr($i) ?>][src]" value="<?= esc_url($src) ?>" data-role="src">
        <div class="khs-media-btns">
          <button type="button" class="button khs-pick" data-type="image" data-role="pick-image"><?php esc_html_e('Choose Image', 'krativ'); ?></button>
          <button type="button" class="button khs-pick" data-type="video" data-role="pick-video"><?php esc_html_e('Choose Video', 'krativ'); ?></button>
          <button type="button" class="button-link-delete khs-clear" style="font-size:11px;"><?php esc_html_e('Clear', 'krativ'); ?></button>
        </div>
      </div>
    </div>
  </div>

  <div class="khs-sec"><?php esc_html_e('Text Content', 'krativ'); ?></div>
  <div class="khs-grid">
    <div class="khs-field">
      <span class="khs-label"><?php esc_html_e('Eyebrow Text', 'krativ'); ?></span>
      <input class="khs-input" type="text" name="slides[<?= esc_attr($i) ?>][eyebrow]" value="<?= $val('eyebrow') ?>" placeholder="<?php esc_attr_e('Small kicker above the headline', 'krativ') ?>">
    </div>
    <div class="khs-field">
      <span class="khs-label"><?php esc_html_e('Headline', 'krativ'); ?></span>
      <input class="khs-input" type="text" name="slides[<?= esc_attr($i) ?>][heading_pre]" value="<?= $val('heading_pre') ?>" data-role="heading_pre" placeholder="<?php esc_attr_e('First line of the headline', 'krativ') ?>">
    </div>
    <div class="khs-field">
      <span class="khs-label"><?php esc_html_e('Headline Accent', 'krativ'); ?> <em>(<?php esc_html_e('italic', 'krativ'); ?>)</em></span>
      <input class="khs-input" type="text" name="slides[<?= esc_attr($i) ?>][heading_bold]" value="<?= $val('heading_bold') ?>">
    </div>
    <div class="khs-field">
      <span class="khs-label"><?php esc_html_e('Subtext', 'krativ'); ?></span>
      <textarea class="khs-textarea" name="slides[<?= esc_attr($i) ?>][subtext]" rows="3"><?= $val('subtext') ?></textarea>
    </div>
  </div>

  <div class="khs-sec"><?php esc_html_e('Action Buttons', 'krativ'); ?></div>
  <div class="khs-grid">
    <?php foreach ([1 => 'Primary', 2 => 'Secondary'] as $n => $wording):
        $ctaArr = is_array($slide['cta_' . $n] ?? null) ? $slide['cta_' . $n] : [];
        $ctaLabel = htmlspecialchars((string) ($ctaArr['label'] ?? ''), ENT_QUOTES);
        $ctaUrl   = htmlspecialchars((string) ($ctaArr['url'] ?? ''), ENT_QUOTES);
        ?>
      <div class="khs-field">
        <span class="khs-label"><?php echo esc_html("Button $n ($wording)"); ?></span>
        <input class="khs-input" type="text" name="slides[<?= esc_attr($i) ?>][cta_<?= $n ?>][label]"
               value="<?= $ctaLabel ?>"
               placeholder="<?php esc_attr_e('Button label', 'krativ') ?>" style="margin-bottom:8px">
        <input class="khs-input" type="url" name="slides[<?= esc_attr($i) ?>][cta_<?= $n ?>][url]"
               value="<?= $ctaUrl ?>"
               placeholder="https://">
      </div>
    <?php endforeach; ?>
  </div>

  <div class="khs-remove-row">
    <button type="button" class="button khs-remove"><?php esc_html_e('Remove Slide', 'krativ'); ?></button>
  </div>
</section>
        <?php
    }
}
