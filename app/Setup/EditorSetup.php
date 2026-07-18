<?php

namespace Krativ\Setup;

class EditorSetup
{
    public static function configure(): void
    {
        add_theme_support('title-tag');
        add_theme_support('custom-logo');
        add_theme_support('post-thumbnails');
        add_theme_support('align-wide');
        add_theme_support('wp-block-styles');
        add_theme_support('responsive-embeds');
        add_theme_support('html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ]);

        add_theme_support('editor-styles');

        add_image_size('hero', 1920, 1080, true);
        add_image_size('card', 800, 600, true);
        add_image_size('square', 600, 600, true);
        add_image_size('wide', 1600, 900, true);

        register_nav_menus([
            'primary' => __('Primary Menu', 'krativ'),
            'footer'  => __('Footer Menu', 'krativ'),
        ]);
    }
}
