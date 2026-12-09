<?php

namespace Krativ\Setup;

/**
 * Prints the raw tags saved in Theme Settings → Others → Head Tags.
 *
 * Used for analytics (e.g. Google Analytics), tracking pixels and site
 * verification tags. The value is intentionally not escaped: it is code
 * authored by an administrator, not visitor content.
 */
class HeadScripts
{
    public static function register(): void
    {
        add_action('wp_head', [self::class, 'output'], 99);
    }

    public static function output(): void
    {
        $tags = trim((string) teg_field('head_scripts', 'option'));

        if ($tags === '') {
            return;
        }

        echo "<!-- Krativ: head tags -->\n" . $tags . "\n";
    }
}
