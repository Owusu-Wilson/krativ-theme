<?php

namespace Krativ\Setup;

class OptionsPages
{
    public static function register(): void
    {
        if (!function_exists('acf_add_options_page')) {
            return;
        }

        acf_add_options_page([
            'page_title' => __('Theme Settings', 'krativ'),
            'menu_title' => __('Theme Settings', 'krativ'),
            'menu_slug'  => 'site-settings',
            'capability' => 'manage_options',
            'position'   => 59,
            'icon_url'   => 'dashicons-admin-generic',
            'redirect'   => false,
        ]);
    }
}
