<?php

namespace Krativ\Setup;

/**
 * Admin UI for Theme Settings → Hero → Front Page Hero Style.
 * Decorates the front_hero_style radio field with visual thumbnail
 * cards (miniature wireframes of each hero layout).
 */
class FrontHeroStyleAdmin
{
    public static function register(): void
    {
        add_action('acf/render_field/key=field_front_hero_style', [self::class, 'renderPickerAssets'], 20);
    }

    /**
     * Miniature SVG wireframes, keyed by hero style value.
     */
    protected static function thumbnails(): array
    {
        return [
            // Carousel: layered crossfading slides, left-aligned copy, dots.
            'carousel' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 160 90"><rect width="160" height="90" fill="#101d2e"/><rect x="70" width="90" height="90" fill="#22354e"/><rect x="104" width="56" height="90" fill="#33475e"/><rect width="160" height="90" fill="#101d2e" opacity=".45"/><rect x="14" y="26" width="10" height="2.5" rx="1.25" fill="#a3211c"/><rect x="14" y="34" width="58" height="7" rx="2" fill="#ffffff"/><rect x="14" y="46" width="42" height="4" rx="2" fill="#9fb0c4"/><rect x="14" y="57" width="30" height="10" rx="5" fill="#a3211c"/><circle cx="72" cy="80" r="1.8" fill="#ffffff"/><circle cx="80" cy="80" r="1.8" fill="#ffffff" opacity=".45"/><circle cx="88" cy="80" r="1.8" fill="#ffffff" opacity=".45"/></svg>',
            // Cinematic: full-bleed slide, staggered left caption block,
            // edge chevrons, progress-bar dots.
            'cinematic' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 160 90"><rect width="160" height="90" fill="#101d2e"/><path d="M0 0h90L40 90H0Z" fill="#16273c" opacity=".8"/><rect x="104" width="56" height="90" fill="#22354e" opacity=".6"/><polyline points="12,38 6,45 12,52" stroke="#ffffff" stroke-opacity=".5" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/><polyline points="148,38 154,45 148,52" stroke="#ffffff" stroke-opacity=".5" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="22" y="22" width="10" height="2.5" rx="1.25" fill="#a3211c"/><rect x="22" y="30" width="54" height="8" rx="2" fill="#ffffff"/><rect x="22" y="44" width="16" height="3" rx="1.5" fill="#a3211c"/><rect x="42" y="44.5" width="14" height="2" rx="1" fill="#ffffff" opacity=".35"/><rect x="22" y="53" width="46" height="4" rx="2" fill="#9fb0c4"/><rect x="22" y="64" width="28" height="10" rx="5" fill="#a3211c"/><rect x="54" y="64" width="24" height="10" rx="5" fill="none" stroke="#ffffff" stroke-opacity=".6" stroke-width="1.5"/><rect x="62" y="80" width="12" height="2.5" rx="1.25" fill="#ffffff" opacity=".9"/><rect x="77" y="80" width="8" height="2.5" rx="1.25" fill="#ffffff" opacity=".4"/></svg>',
        ];
    }

    /**
     * Prints one-off CSS/JS right after the field markup.
     */
    public static function renderPickerAssets(): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;

        $thumbs = wp_json_encode(self::thumbnails());
        ?>
<style>
.krativ-front-hero-picker .acf-radio-list{display:flex;flex-wrap:wrap;gap:12px;margin-top:4px}
.krativ-front-hero-picker .acf-radio-list li{flex:1 1 180px;max-width:230px}
.krativ-front-hero-picker .acf-radio-list li label{display:flex;flex-direction:column;align-items:stretch;gap:8px;height:100%;box-sizing:border-box;margin:0;padding:10px;background:#fff;border:1px solid #dcdcde;border-radius:8px;cursor:pointer;transition:border-color .15s ease,box-shadow .15s ease}
.krativ-front-hero-picker .acf-radio-list li label:hover{border-color:#a3aaae}
.krativ-front-hero-picker li label.krativ-hero-selected{border-color:#a3211c;box-shadow:0 0 0 1px #a3211c}
.krativ-hero-thumb{width:100%;aspect-ratio:16/9;line-height:0;border-radius:4px;overflow:hidden;pointer-events:none}
.krativ-hero-thumb svg{display:block;width:100%;height:auto}
</style>
<script>
(function() {
    var thumbs = <?php echo $thumbs; ?>;
    document.querySelectorAll('.krativ-front-hero-picker .acf-radio-list').forEach(function(list) {
        function decorate() {
            list.querySelectorAll('li label').forEach(function(label) {
                var input = label.querySelector('input[type="radio"]');
                if (!input || !thumbs[input.value]) return;
                if (!label.querySelector('.krativ-hero-thumb')) {
                    var t = document.createElement('div');
                    t.className = 'krativ-hero-thumb';
                    t.innerHTML = thumbs[input.value];
                    label.prepend(t);
                }
                label.classList.toggle('krativ-hero-selected', input.checked);
            });
        }

        list.addEventListener('change', decorate);
        decorate();
    });
})();
</script>
        <?php
    }
}
