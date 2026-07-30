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
            'page_title' => __('Site Settings', 'krativ'),
            'menu_title' => __('Site Settings', 'krativ'),
            'menu_slug'  => 'site-settings',
            'capability' => 'manage_options',
            'position'   => 59,
            'icon_url'   => 'dashicons-admin-generic',
            'redirect'   => false,
        ]);

        acf_add_options_sub_page([
            'page_title'  => __('Header Settings', 'krativ'),
            'menu_title'  => __('Header', 'krativ'),
            'menu_slug'   => 'site-settings-header',
            'parent_slug' => 'site-settings',
            'capability'  => 'manage_options',
        ]);

        acf_add_options_sub_page([
            'page_title'  => __('Team Members', 'krativ'),
            'menu_title'  => __('Team', 'krativ'),
            'menu_slug'   => 'site-settings-team',
            'parent_slug' => 'site-settings',
            'capability'  => 'manage_options',
        ]);

        acf_add_options_sub_page([
            'page_title'  => __('Client Logos', 'krativ'),
            'menu_title'  => __('Clients', 'krativ'),
            'menu_slug'   => 'site-settings-clients',
            'parent_slug' => 'site-settings',
            'capability'  => 'manage_options',
        ]);
    }
}
