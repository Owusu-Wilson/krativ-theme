<?php

namespace Krativ\Setup;

/**
 * Applies the Theme Settings → Design tab options to the front end.
 *
 * Works by overriding the Tailwind v4 design-token CSS custom properties at
 * runtime (--color-*, --font-*) so every utility class that references them
 * (bg-accent, text-navy, font-sans, …) picks the new value without a rebuild.
 * Button roundness is applied via the .teg-btn class emitted by the
 * Components::button() helper.
 */
class DesignSettings
{
    protected static array $font_stacks = [
        'plus-jakarta' => "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif",
        'inter'        => "'Inter', ui-sans-serif, system-ui, sans-serif",
        'dm-sans'      => "'DM Sans', ui-sans-serif, system-ui, sans-serif",
        'poppins'      => "'Poppins', ui-sans-serif, system-ui, sans-serif",
        'space-grotesk'=> "'Space Grotesk', ui-sans-serif, system-ui, sans-serif",
        'geist'        => "'Geist', ui-sans-serif, system-ui, sans-serif",
        'system'       => "ui-sans-serif, system-ui, sans-serif",
    ];

    protected static array $font_families = [
        'plus-jakarta' => 'Plus Jakarta Sans',
        'inter'        => 'Inter',
        'dm-sans'      => 'DM Sans',
        'poppins'      => 'Poppins',
        'space-grotesk'=> 'Space Grotesk',
        'geist'        => 'Geist',
    ];

    public static function output(): void
    {
        if (!function_exists('get_field')) {
            return;
        }

        $colors = [
            'design_primary_color'    => ['--color-accent', '--color-brand-red', '--color-accent-cyan', '--color-accent-teal', '--color-grad-start'],
            'design_primary_hover'    => ['--color-accent-hover', '--color-grad-end'],
            'design_secondary_color'  => ['--color-navy', '--color-brand-navy'],
            'design_ink_color'        => ['--color-ink', '--color-primary-dark', '--color-brand-charcoal'],
            'design_line_color'       => ['--color-line', '--color-brand-medium-gray'],
        ];

        $root = [];
        foreach ($colors as $field => $vars) {
            $value = teg_field($field, 'option');
            if (is_string($value) && preg_match('/^#[0-9a-fA-F]{3,8}$/', $value)) {
                foreach ($vars as $var) {
                    $root[$var] = $value;
                }
            }
        }

        $heading_font = teg_field('design_font_heading', 'option');
        $body_font    = teg_field('design_font_body', 'option');

        if (!empty($heading_font) && isset(self::$font_stacks[$heading_font])) {
            $root['--font-display']     = self::$font_stacks[$heading_font];
            $root['--font-family-display'] = self::$font_stacks[$heading_font];
        }
        if (!empty($body_font) && isset(self::$font_stacks[$body_font])) {
            $root['--font-sans']       = self::$font_stacks[$body_font];
            $root['--font-mono']       = self::$font_stacks[$body_font];
            $root['--font-family-sans'] = self::$font_stacks[$body_font];
        }

        $rounded   = teg_field('design_button_rounded', 'option');
        $radius    = teg_field('design_button_radius', 'option');
        $radius    = is_numeric($radius) ? (float) $radius : 5.0;
        $btn_radius = ($rounded === false || $rounded === 0 || $rounded === '0') ? 0 : $radius;
        $root['--teg-btn-radius'] = round($btn_radius, 2) . 'px';

        $font_links = self::fontLinks(array_filter([$heading_font, $body_font]));
        foreach ($font_links as $link) {
            echo $link;
        }

        if (empty($root)) {
            return;
        }

        $vars = '';
        foreach ($root as $var => $value) {
            $vars .= '  ' . $var . ': ' . $value . ";\n";
        }

        echo "<style id=\"krativ-design-settings\">\n:root {\n" . $vars . "}\n";
        echo "h1, h2, h3, h4, h5, h6 { font-family: var(--font-display); }\n";
        echo "a.teg-btn, button.teg-btn { border-radius: var(--teg-btn-radius, 5px); }\n";
        echo "</style>\n";
    }

    /**
     * Google Fonts <link> tags for the selected families (default family is
     * already enqueued by the header template, so it is skipped).
     */
    protected static function fontLinks(array $selected): array
    {
        $family = [];
        foreach (array_unique(array_values($selected)) as $key) {
            if ($key === 'plus-jakarta' || $key === 'system' || !isset(self::$font_families[$key])) {
                continue;
            }
            $family[] = str_replace(' ', '+', self::$font_families[$key]) . ':wght@300;400;500;600;700;800';
        }
        if (empty($family)) {
            return [];
        }

        return [
            '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n",
            '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n",
            '<link href="https://fonts.googleapis.com/css2?family=' . implode('&family=', $family) . '&display=swap" rel="stylesheet">' . "\n",
        ];
    }
}
