<?php

namespace Krativ\Setup;

/**
 * Krativ → Team Members — a purpose-built management view for the ACF
 * team_members repeater. ACF remains the data layer; this page gives each
 * member a focused editor pane (Profile / Biography / Social links) selected
 * from a sidebar list, instead of one long stack of repeater fields.
 */
class TeamMembersManager
{
    protected const TEAM_FIELD = 'field_team_members';
    protected const NONCE      = 'krativ_save_team';

    public static function register(): void
    {
        add_action('admin_menu', [self::class, 'addPage'], 21);
        add_action('admin_post_krativ_save_team', [self::class, 'handleSave']);

        // Point the raw repeater on the Settings page at this manager.
        add_filter('acf/load_field/key=' . self::TEAM_FIELD, [self::class, 'asNoticeField']);
    }

    public static function addPage(): void
    {
        add_submenu_page(
            'krativ',
            __('Team Members', 'krativ'),
            __('Team Members', 'krativ'),
            'manage_options',
            'krativ-team-members',
            [self::class, 'render']
        );
    }

    /**
     * Replace the repeater with a pointer on the Settings page. Values are
     * untouched — only the editing UI changes.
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
        $field['esc_html']     = 0;
        $field['new_lines']    = 'wpautop';
        $field['message']      = sprintf(
            '%s <a href="%s">%s</a>',
            esc_html__('Team members are managed on the dedicated page:', 'krativ'),
            esc_url(admin_url('admin.php?page=krativ-team-members')),
            esc_html__('Krativ → Team Members', 'krativ')
        );
        return $field;
    }

    /**
     * Normalized member rows from ACF.
     */
    protected static function getMembers(): array
    {
        $rows = function_exists('get_field') ? (array) teg_field('team_members', 'option') : [];
        $out  = [];
        foreach ($rows as $r) {
            $photo = $r['photo'] ?? null;
            $src   = is_array($photo) ? ($photo['url'] ?? '') : (string) $photo;
            $alt   = is_array($photo) ? ($photo['alt'] ?? '') : '';
            $out[] = [
                'photo'      => $src,
                'photo_alt'  => $alt,
                'name'       => (string) ($r['name'] ?? ''),
                'title'      => (string) ($r['title'] ?? ''),
                'department' => (string) ($r['department'] ?? ''),
                'featured'   => !empty($r['featured']),
                'bio'        => (string) ($r['bio'] ?? ''),
                'linkedin'   => (string) ($r['linkedin'] ?? ''),
                'twitter'    => (string) ($r['twitter'] ?? ''),
                'email'      => (string) ($r['email'] ?? ''),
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

        $rows = [];
        foreach ((array) ($_POST['members'] ?? []) as $m) {
            $m    = (array) $m;
            $name = $text($m['name'] ?? '');
            if ($name === '') {
                continue; // never save blank members
            }

            $photo_url     = $url($m['photo'] ?? '');
            $attachment_id = $photo_url !== '' ? (int) attachment_url_to_postid($photo_url) : 0;

            $rows[] = [
                'field_team_photo'      => $attachment_id > 0 ? $attachment_id : '',
                'field_team_name'       => $name,
                'field_team_title'      => $text($m['title'] ?? ''),
                'field_team_department' => $text($m['department'] ?? ''),
                'field_team_featured'   => !empty($m['featured']) ? 1 : 0,
                'field_team_bio'        => sanitize_textarea_field(trim((string) ($m['bio'] ?? ''))),
                'field_team_linkedin'   => $url($m['linkedin'] ?? ''),
                'field_team_twitter'    => $url($m['twitter'] ?? ''),
                'field_team_email'      => sanitize_email((string) ($m['email'] ?? '')),
            ];
        }

        if (function_exists('update_field')) {
            update_field(self::TEAM_FIELD, $rows, 'option');
        } else {
            update_option('team_members', $rows);
        }

        wp_safe_redirect(admin_url('admin.php?page=krativ-team-members&updated=1'));
        exit;
    }

    public static function render(): void
    {
        wp_enqueue_media();

        $members  = self::getMembers();
        $save_url = admin_url('admin-post.php');
        ?>
<div class="wrap">
  <h1 class="ktm-title"><?php esc_html_e('Team Members', 'krativ'); ?></h1>
  <?php if (isset($_GET['updated'])): ?>
    <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Team members saved.', 'krativ'); ?></p></div>
  <?php endif; ?>

  <p class="ktm-sub"><?php esc_html_e('Select a member on the left to edit their details. Use the arrows to change the order shown on the site.', 'krativ'); ?></p>

  <form method="post" action="<?= esc_url($save_url) ?>" id="ktm-form">
    <input type="hidden" name="action" value="krativ_save_team">
    <?php wp_nonce_field(self::NONCE, 'krativ_nonce'); ?>

    <div class="ktm-bar">
      <div class="ktm-bar-left">
        <span class="ktm-count" id="ktm-count"></span>
        <span class="ktm-hint"><?php esc_html_e('Featured members appear large in the top row of the Our Team page.', 'krativ'); ?></span>
      </div>
      <button type="submit" class="button button-primary ktm-save"><?php esc_html_e('Save Team', 'krativ'); ?></button>
    </div>

    <div class="ktm-layout">
      <!-- ── Sidebar: member list ───────────────────────────── -->
      <aside class="ktm-nav">
        <p class="ktm-nav-title"><?php esc_html_e('Members', 'krativ'); ?></p>
        <div id="ktm-nav-list"></div>
        <button type="button" class="ktm-add" id="ktm-add">＋ <?php esc_html_e('Add Team Member', 'krativ'); ?></button>
      </aside>

      <!-- ── Editor panes ───────────────────────────────────── -->
      <div class="ktm-panes" id="ktm-panes">
        <?php foreach ($members as $i => $member): ?>
          <?php self::renderPane($i, $member); ?>
        <?php endforeach; ?>
        <?php if (empty($members)): ?>
          <div class="ktm-empty" id="ktm-empty"><?php esc_html_e('No members yet — click “Add Team Member” to create the first one.', 'krativ'); ?></div>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <template id="ktm-pane-template"><?php self::renderPane('__I__', ['featured' => true]); ?></template>
</div>

<style>
.ktm-title{padding-top:8px}
.ktm-sub{color:#667085;margin-top:-4px}
.ktm-bar{display:flex;align-items:center;justify-content:space-between;gap:16px;background:#fff;border:1px solid #dfe3e8;border-radius:12px;padding:10px 16px;margin:14px 0 18px}
.ktm-bar-left{display:flex;align-items:center;gap:18px;flex-wrap:wrap}
.ktm-count{font-weight:700;color:#16273c;font-size:13px}
.ktm-hint{font-size:12px;color:#98a2b3}
.ktm-layout{display:flex;gap:22px;align-items:flex-start}
.ktm-nav{flex:0 0 262px;position:sticky;top:46px;display:flex;flex-direction:column;gap:10px}
.ktm-nav-title{margin:0;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#98a2b3}
#ktm-nav-list{display:flex;flex-direction:column;gap:9px}
.ktm-item{display:flex;align-items:stretch;background:#fff;border:1px solid #dfe3e8;border-radius:11px;overflow:hidden;transition:border-color .15s ease,box-shadow .15s ease}
.ktm-item:hover{border-color:#a3aaae}
.ktm-item.is-active{border-color:#a3211c;box-shadow:0 0 0 1px #a3211c}
.ktm-select{display:flex;align-items:center;gap:11px;flex:1;min-width:0;background:none;border:0;padding:9px 11px;cursor:pointer;font-size:13px;font-weight:600;color:#1d2327;text-align:left}
.ktm-thumb{width:46px;height:46px;border-radius:8px;background:#16273c;display:grid;place-items:center;color:#fff;font-size:16px;flex:0 0 auto;overflow:hidden;line-height:1}
.ktm-thumb img{width:100%;height:100%;object-fit:cover;object-position:top;display:block}
.ktm-item-txt{min-width:0;flex:1}
.ktm-item-name{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ktm-item-badge{display:inline-block;margin-top:3px;font-size:9px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;padding:2px 7px;border-radius:99px;background:#eef1f4;color:#475467;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ktm-item-badge.is-featured{background:#fdf0ee;color:#a3211c}
.ktm-tools{display:flex;flex-direction:column;border-left:1px solid #eef1f4}
.ktm-tools button{width:28px;flex:1;background:#f9fafb;border:0;color:#667085;cursor:pointer;font-size:12px;line-height:1}
.ktm-tools button:hover{background:#f2f4f7;color:#a3211c}
.ktm-tools button:disabled{opacity:.3;cursor:default}
.ktm-add{background:#16273c;color:#fff!important;border:none;border-radius:11px;padding:12px;font-weight:700;font-size:13px;cursor:pointer;transition:background .15s ease}
.ktm-add:hover{background:#a3211c}
.ktm-panes{flex:1;min-width:0;max-width:880px}
.ktm-pane{display:none;background:#fff;border:1px solid #dfe3e8;border-radius:14px;padding:26px 28px 22px;margin-bottom:18px}
.ktm-pane.is-current{display:block}
.ktm-empty{background:#fff;border:1px dashed #d0d5dd;border-radius:14px;padding:48px;text-align:center;color:#667085}
.ktm-sec{font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.09em;color:#a3211c;margin:26px 0 12px;padding-top:18px;border-top:1px solid #eef1f4}
.ktm-pane > .ktm-sec:first-child{margin-top:0;padding-top:0;border-top:none}
.ktm-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 18px}
.ktm-field{display:flex;flex-direction:column;gap:6px;min-width:0}
.ktm-field.ktm-full{grid-column:1/-1}
.ktm-label{font-size:12px;font-weight:700;color:#344054}
.ktm-label em{font-style:normal;font-weight:500;color:#98a2b3}
.ktm-input,.ktm-select,.ktm-textarea{width:100%;box-sizing:border-box;border:1px solid #d0d5dd;border-radius:8px;padding:8px 11px;font-size:13px;background:#fff}
.ktm-textarea{min-height:90px;resize:vertical}
.ktm-media{display:flex;align-items:center;gap:14px;background:#f6f7f9;border:1px solid #e4e7ec;border-radius:10px;padding:12px}
.ktm-photo{width:96px;height:120px;border-radius:8px;background:#16273c;display:grid;place-items:center;color:#fff;overflow:hidden;flex:0 0 auto;font-size:11px;text-align:center}
.ktm-photo img{width:100%;height:100%;object-fit:cover;object-position:top;display:block}
.ktm-media-meta{flex:1;min-width:0;font-size:12px;color:#475467;word-break:break-all}
.ktm-media-btns{display:flex;flex-direction:column;gap:7px}
.ktm-media-btns .button{white-space:nowrap}
.ktm-toggle{display:flex;align-items:center;gap:9px;font-size:12px;font-weight:700;color:#344054;background:#fdf0ee;border:1px solid #f4d9d6;border-radius:8px;padding:9px 12px;cursor:pointer}
.ktm-toggle input{width:16px;height:16px;accent-color:#a3211c}
.ktm-remove-row{display:flex;justify-content:flex-end;padding-top:18px;margin-top:24px;border-top:1px solid #f2f4f7}
.ktm-remove{color:#a3211c!important;border-color:#a3211c!important}
@media(max-width:1100px){.ktm-layout{flex-direction:column}.ktm-nav{position:static;width:100%;flex:auto}}
</style>

<script>
(function() {
    var form = document.getElementById('ktm-form');
    if (!form) return;

    var listEl  = document.getElementById('ktm-nav-list');
    var panesEl = document.getElementById('ktm-panes');
    var emptyEl = document.getElementById('ktm-empty');
    var tpl     = document.getElementById('ktm-pane-template');

    function panes() { return [...panesEl.querySelectorAll('.ktm-pane:not(.ktm-removing)')]; }

    function paneName(p) {
        var n = p.querySelector('[data-role="name"]');
        return n && n.value.trim() ? n.value.trim() : '<?php echo esc_js(__('Untitled member', 'krativ')); ?>';
    }
    function paneRole(p) {
        var r = p.querySelector('[data-role="title"]');
        return r && r.value.trim() ? r.value.trim() : '<?php echo esc_js(__('No role set', 'krativ')); ?>';
    }
    function paneThumb(p) {
        var src = p.querySelector('[data-role="photo"]').value.trim();
        return src ? '<img src="' + src + '" alt="">' : '<span>👤</span>';
    }

    function rebuildNav() {
        var ps = panes();
        ps.forEach(function(p, i) {
            p.dataset.index = i;
            p.querySelectorAll('[name]').forEach(function(inp) {
                inp.name = inp.name.replace(/members\[\d*\]/, 'members[' + i + ']');
            });
        });
        document.getElementById('ktm-count').textContent =
            ps.length + (ps.length === 1 ? ' member' : ' members');
        if (emptyEl) { emptyEl.remove(); emptyEl = null; }

        listEl.innerHTML = '';
        ps.forEach(function(p, i) {
            var featured = p.querySelector('[data-role="featured"]').checked;
            var item = document.createElement('div');
            item.className = 'ktm-item' + (p.classList.contains('is-current') ? ' is-active' : '');
            item.innerHTML =
                '<button type="button" class="ktm-select">' +
                  '<span class="ktm-thumb">' + paneThumb(p) + '</span>' +
                  '<span class="ktm-item-txt"><span class="ktm-item-name">' + paneName(p) + '</span>' +
                  '<span class="ktm-item-badge' + (featured ? ' is-featured' : '') + '">' +
                    (featured ? '★ ' : '') + paneRole(p) +
                  '</span></span>' +
                '</button>' +
                '<span class="ktm-tools">' +
                  '<button type="button" data-role="move" data-dir="-1" title="<?php echo esc_js(__('Move up', 'krativ')); ?>"' + (i === 0 ? ' disabled' : '') + '>↑</button>' +
                  '<button type="button" data-role="move" data-dir="1" title="<?php echo esc_js(__('Move down', 'krativ')); ?>"' + (i === ps.length - 1 ? ' disabled' : '') + '>↓</button>' +
                '</span>';
            item.querySelector('.ktm-select').addEventListener('click', function() { select(i); });
            item.querySelectorAll('[data-role="move"]').forEach(function(b) {
                b.addEventListener('click', function() { move(i, parseInt(b.dataset.dir, 10)); });
            });
            listEl.appendChild(item);
        });

        if (!listEl.children.length && !document.getElementById('ktm-empty')) {
            var e = document.createElement('div');
            e.id = 'ktm-empty'; e.className = 'ktm-empty';
            e.textContent = '<?php echo esc_js(__('No members yet — click “Add Team Member” to create the first one.', 'krativ')); ?>';
            panesEl.appendChild(e);
            emptyEl = e;
        }
    }

    function select(i) {
        panes().forEach(function(p, pi) { p.classList.toggle('is-current', pi === i); });
        [...listEl.children].forEach(function(el, ei) { el.classList.toggle('is-active', ei === i); });
    }

    function move(i, dir) {
        var ps = panes();
        var j = i + dir;
        if (j < 0 || j >= ps.length) return;
        if (dir < 0) { ps[j].before(ps[i]); } else { ps[j].after(ps[i]); }
        rebuildNav();
        select(j);
    }

    /* ── media library ─────────────────────────────── */
    function openMedia(btn) {
        var pane = btn.closest('.ktm-pane');
        var frame = wp.media({ title: '<?php echo esc_js(__('Select member photo', 'krativ')); ?>', multiple: false, library: { type: 'image' } });
        frame.on('select', function() {
            var att = frame.state().get('selection').first().toJSON();
            pane.querySelector('[data-role="photo"]').value = att.url;
            syncPhoto(pane);
            rebuildNav();
        });
        frame.open();
    }

    function syncPhoto(p) {
        var src = p.querySelector('[data-role="photo"]').value.trim();
        var prev = p.querySelector('.ktm-photo');
        prev.innerHTML = src ? '<img src="' + src + '" alt="">' : '<span>' +
            '<?php echo esc_js(__('No photo', 'krativ')); ?>' + '</span>';
        var meta = p.querySelector('[data-role="meta"]');
        if (meta) meta.textContent = src || '—';
    }

    /* ── delegated events ──────────────────────────── */
    form.addEventListener('click', function(e) {
        var t = e.target.closest('button');
        if (!t || !form.contains(t)) return;

        if (t.id === 'ktm-add') { addMember(); return; }
        if (t.classList.contains('ktm-pick')) { openMedia(t); return; }
        if (t.classList.contains('ktm-clear')) {
            var p = t.closest('.ktm-pane');
            p.querySelector('[data-role="photo"]').value = '';
            syncPhoto(p); rebuildNav(); return;
        }
        if (t.classList.contains('ktm-remove')) {
            var pane = t.closest('.ktm-pane');
            if (confirm('<?php echo esc_js(__('Remove this team member?', 'krativ')); ?>')) {
                var idx = panes().indexOf(pane);
                pane.remove(); rebuildNav();
                select(Math.max(0, Math.min(idx, panes().length - 1)));
            }
        }
    });

    form.addEventListener('input', function(e) {
        var p = e.target.closest('.ktm-pane');
        if (!p) return;
        if (['name', 'title'].includes(e.target.dataset.role)) { rebuildNav(); }
    });
    form.addEventListener('change', function(e) {
        var p = e.target.closest('.ktm-pane');
        if (!p) return;
        if (e.target.dataset.role === 'featured') { rebuildNav(); }
    });

    function addMember() {
        var html = tpl.innerHTML.replaceAll('__I__', String(panes().length));
        var holder = document.createElement('div');
        holder.innerHTML = html;
        var pane = holder.firstElementChild;
        panesEl.appendChild(pane);
        syncPhoto(pane); rebuildNav();
        select(panes().length - 1);
        pane.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    /* boot */
    panes().forEach(function(p) { syncPhoto(p); });
    rebuildNav();
    if (panes().length) select(0);
})();
</script>
        <?php
    }

    /**
     * One editor pane (also used as the JS template with __I__ placeholders).
     *
     * @param int|string $i      Index or placeholder token.
     * @param array      $member Normalized member data.
     */
    protected static function renderPane($i, array $member): void
    {
        $val  = static fn(string $k): string => htmlspecialchars((string) ($member[$k] ?? ''), ENT_QUOTES);
        $src  = (string) ($member['photo'] ?? '');
        $featured = !empty($member['featured']);
        ?>
<section class="ktm-pane" data-index="<?= esc_attr($i) ?>">
  <div class="ktm-sec"><?php esc_html_e('Profile', 'krativ'); ?></div>
  <div class="ktm-grid">
    <div class="ktm-field ktm-full">
      <span class="ktm-label"><?php esc_html_e('Photo', 'krativ'); ?></span>
      <div class="ktm-media">
        <div class="ktm-photo"><?php
            if ($src === '') {
                echo '<span>' . esc_html__('No photo', 'krativ') . '</span>';
            } else {
                echo '<img src="' . esc_url($src) . '" alt="">';
            }
        ?></div>
        <div class="ktm-media-meta" data-role="meta"><?= esc_html($src ?: '—') ?></div>
        <input type="hidden" name="members[<?= esc_attr($i) ?>][photo]" value="<?= esc_url($src) ?>" data-role="photo">
        <div class="ktm-media-btns">
          <button type="button" class="button ktm-pick"><?php esc_html_e('Choose Photo', 'krativ'); ?></button>
          <button type="button" class="button-link-delete ktm-clear" style="font-size:11px;"><?php esc_html_e('Clear', 'krativ'); ?></button>
        </div>
      </div>
    </div>
    <div class="ktm-field">
      <span class="ktm-label"><?php esc_html_e('Name', 'krativ'); ?> <em>*</em></span>
      <input class="ktm-input" type="text" name="members[<?= esc_attr($i) ?>][name]" value="<?= $val('name') ?>" data-role="name" placeholder="<?php esc_attr_e('Full name', 'krativ') ?>">
    </div>
    <div class="ktm-field">
      <span class="ktm-label"><?php esc_html_e('Title / Role', 'krativ'); ?></span>
      <input class="ktm-input" type="text" name="members[<?= esc_attr($i) ?>][title]" value="<?= $val('title') ?>" data-role="title" placeholder="<?php esc_attr_e('e.g. Managing Director', 'krativ') ?>">
    </div>
    <div class="ktm-field">
      <span class="ktm-label"><?php esc_html_e('Expertise', 'krativ'); ?></span>
      <input class="ktm-input" type="text" name="members[<?= esc_attr($i) ?>][department]" value="<?= $val('department') ?>" placeholder="<?php esc_attr_e('e.g. Structural engineering, Urban design', 'krativ') ?>">
    </div>
    <div class="ktm-field">
      <span class="ktm-label"><?php esc_html_e('Display', 'krativ'); ?></span>
      <label class="ktm-toggle">
        <input type="checkbox" name="members[<?= esc_attr($i) ?>][featured]" value="1" data-role="featured" <?php checked($featured); ?>>
        <?php esc_html_e('Featured — large card in the top row', 'krativ'); ?>
      </label>
    </div>
  </div>

  <div class="ktm-sec"><?php esc_html_e('Biography', 'krativ'); ?></div>
  <div class="ktm-grid">
    <div class="ktm-field ktm-full">
      <span class="ktm-label"><?php esc_html_e('Short Bio', 'krativ'); ?></span>
      <textarea class="ktm-textarea" name="members[<?= esc_attr($i) ?>][bio]" rows="4" placeholder="<?php esc_attr_e('A short sentence about this team member.', 'krativ') ?>"><?= $val('bio') ?></textarea>
    </div>
  </div>

  <div class="ktm-sec"><?php esc_html_e('Social Links', 'krativ'); ?></div>
  <div class="ktm-grid">
    <div class="ktm-field">
      <span class="ktm-label"><?php esc_html_e('LinkedIn URL', 'krativ'); ?></span>
      <input class="ktm-input" type="url" name="members[<?= esc_attr($i) ?>][linkedin]" value="<?= $val('linkedin') ?>" placeholder="https://linkedin.com/in/">
    </div>
    <div class="ktm-field">
      <span class="ktm-label"><?php esc_html_e('X / Twitter URL', 'krativ'); ?></span>
      <input class="ktm-input" type="url" name="members[<?= esc_attr($i) ?>][twitter]" value="<?= $val('twitter') ?>" placeholder="https://x.com/">
    </div>
    <div class="ktm-field ktm-full">
      <span class="ktm-label"><?php esc_html_e('Email Address', 'krativ'); ?></span>
      <input class="ktm-input" type="email" name="members[<?= esc_attr($i) ?>][email]" value="<?= $val('email') ?>" placeholder="name@tegghana.com">
    </div>
  </div>

  <div class="ktm-remove-row">
    <button type="button" class="button ktm-remove"><?php esc_html_e('Remove Team Member', 'krativ'); ?></button>
  </div>
</section>
        <?php
    }
}
