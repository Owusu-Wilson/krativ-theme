<?php

namespace Krativ\Setup;

/**
 * Admin UI: transforms the Hero Slides repeater into a vertical sidebar-tab
 * interface — slide list on the left, one editing pane on the right.
 * Only loads on the Krativ → Settings page.
 */
class HeroSlidesAdminUi
{
    public static function register(): void
    {
        add_action('admin_enqueue_scripts', [self::class, 'maybeEnqueue']);
    }

    public static function maybeEnqueue(string $hook): void
    {
        if ($hook !== 'toplevel_page_krivat' && $hook !== 'krativ_page_krivat-settings') {
            return;
        }
        if (!isset($_GET['page']) || $_GET['page'] !== 'krativ-settings') {
            return;
        }

        add_action('admin_footer', [self::class, 'renderAssets']);
    }

    public static function renderAssets(): void
    {
        ?>
<style>
/* ── Krativ hero slides: vertical sidebar tabs ─────────────────────────── */
.krativ-slides-ui{display:flex;gap:18px;align-items:flex-start;margin-top:6px}
.krativ-slides-ui .krativ-nav{flex:0 0 230px;position:sticky;top:46px;display:flex;flex-direction:column;gap:8px}
.krativ-slides-ui .krativ-nav-item{display:flex;align-items:center;gap:10px;width:100%;box-sizing:border-box;background:#fff;border:1px solid #dfe3e8;border-radius:10px;padding:11px 13px;cursor:pointer;font-size:13px;font-weight:600;color:#1d2327;text-align:left;transition:border-color .15s ease,box-shadow .15s ease}
.krativ-slides-ui .krativ-nav-item:hover{border-color:#a3aaae}
.krativ-slides-ui .krativ-nav-item.is-active{border-color:#a3211c;box-shadow:0 0 0 1px #a3211c;background:#fff}
.krativ-slides-ui .krativ-num{display:grid;place-items:center;width:24px;height:24px;border-radius:7px;background:#16273c;color:#fff;font-size:11px;font-weight:700;flex:0 0 auto}
.krativ-slides-ui .krativ-nav-item.is-active .krativ-num{background:#a3211c}
.krativ-slides-ui .krativ-badge{margin-left:auto;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;padding:3px 8px;border-radius:99px;background:#eef1f4;color:#475467}
.krativ-slides-ui .krativ-badge.is-video{background:#fdf0ee;color:#a3211c}
.krativ-slides-ui .krativ-panes{flex:1;min-width:0}
.krativ-slides-ui .acf-row{display:none}
.krativ-slides-ui .acf-row.is-current{display:block}
/* Hide the clone row template */
.krativ-slides-ui .acf-row.acf-clone{display:none!important}
@media(max-width:900px){.krativ-slides-ui{flex-direction:column}.krativ-slides-ui .krativ-nav{position:static;flex-direction:row;overflow-x:auto;width:100%}}
</style>
<script>
(function() {
    var field = document.querySelector('.acf-field-hero-slides');
    if (!field) return;

    var repeater = field.querySelector('.acf-repeater');
    if (!repeater || repeater.dataset.krativUi) return;
    repeater.dataset.krativUi = '1';

    var table = repeater.querySelector('.acf-repeater-table') || repeater.querySelector('table');
    var addBtn = repeater.querySelector('.acf-actions .acf-button, a.acf-button[data-event="add-row"]');
    if (!table) return;

    // Build UI skeleton
    var ui = document.createElement('div');
    ui.className = 'krativ-slides-ui';
    var nav = document.createElement('div');
    nav.className = 'krativ-nav';
    var panes = document.createElement('div');
    panes.className = 'krativ-panes';
    ui.appendChild(nav);
    ui.appendChild(panes);
    table.parentNode.insertBefore(ui, table);
    panes.appendChild(table);

    var current = -1;

    function rows() {
        return [...panes.querySelectorAll('.acf-repeater-table > .acf-row, table > tbody > tr.acf-row')]
            .filter(function(r) { return !r.classList.contains('acf-clone'); });
    }

    function typeBadge(row) {
        var sel = row.querySelector('select[data-name="media_type"]');
        var v = sel ? sel.value : 'image';
        return v === 'video' ? 'Video' : 'Image';
    }

    function buildNav() {
        var list = rows();
        nav.innerHTML = '';
        list.forEach(function(row, i) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'krativ-nav-item' + (i === current ? ' is-active' : '');
            b.innerHTML =
                '<span class="krativ-num">' + (i + 1) + '</span>' +
                '<span>Slide ' + (i + 1) + '</span>' +
                '<span class="krativ-badge' + (typeBadge(row) === 'Video' ? ' is-video' : '') + '">' + typeBadge(row) + '</span>';
            b.addEventListener('click', function() { select(i); });
            nav.appendChild(b);

            row.querySelectorAll('select[data-name="media_type"]').forEach(function(sel) {
                if (sel.dataset.krativBound) return;
                sel.dataset.krativBound = '1';
                sel.addEventListener('change', buildNav);
            });
        });
        if (current >= list.length) current = list.length - 1;
        if (current < 0 && list.length) current = 0;
        select(current);
    }

    function select(i) {
        current = i;
        rows().forEach(function(row, idx) {
            row.classList.toggle('is-current', idx === i);
        });
        nav.querySelectorAll('.krativ-nav-item').forEach(function(item, idx) {
            item.classList.toggle('is-active', idx === i);
        });
    }

    // Initial pass after ACF renders
    function boot() {
        if (!rows().length) { setTimeout(boot, 120); return; }
        buildNav();
        if (window.acf) {
            acf.addAction('append', function($el) {
                if ($el.closest && $el.closest('.acf-field-hero-slides')) setTimeout(buildNav, 30);
            });
            acf.addAction('remove', function($el) {
                if ($el.closest && $el.closest('.acf-field-hero-slides')) setTimeout(buildNav, 30);
            });
        }
        if (addBtn) addBtn.addEventListener('click', function() { setTimeout(buildNav, 60); });
    }

    boot();
})();
</script>
        <?php
    }
}
