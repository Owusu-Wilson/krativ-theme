<?php

namespace Krativ\Setup;

/**
 * Prints analytics and other administrator-supplied tags in <head>.
 *
 * The Google Analytics Measurement ID (Theme Settings → Others) is turned
 * into the standard gtag.js snippet here, so the settings form only submits
 * a short ID instead of raw <script> tags. The Head Tags field is printed
 * verbatim for services that still require pasted code.
 */
class HeadScripts
{
    public static function register(): void
    {
        add_action('wp_head', [self::class, 'output'], 99);
    }

    public static function output(): void
    {
        $measurement_id = self::measurementId();

        if ($measurement_id !== '') {
            echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . esc_attr($measurement_id) . '"></script>' . "\n";
            echo "<script>window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', '" . esc_js($measurement_id) . "');</script>\n";
        }

        $tags = trim((string) teg_field('head_scripts', 'option'));

        if ($tags !== '') {
            echo "<!-- Krativ: head tags -->\n" . $tags . "\n";
        }
    }

    /**
     * Valid GA4 Measurement ID (G-XXXXXXXXXX), or '' when unset or malformed.
     */
    private static function measurementId(): string
    {
        $id = trim((string) teg_field('google_analytics_id', 'option'));

        return preg_match('/^G-[A-Z0-9]{4,}$/i', $id) ? strtoupper($id) : '';
    }
}
