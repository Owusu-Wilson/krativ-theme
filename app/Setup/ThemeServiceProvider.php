<?php

namespace Krativ\Setup;

use Krativ\Blocks\BlockRegistrar;
use Krativ\PostTypes\Project;
use Krativ\PostTypes\Service;
use Krativ\Setup\OptionsPages;
use Krativ\Taxonomies\ProjectCategory;
use Krativ\Taxonomies\ServiceType;

class ThemeServiceProvider
{
    public static function boot(): void
    {
        $instance = new self();

        add_action('after_setup_theme', [$instance, 'setup']);
        add_action('init', [$instance, 'registerPostTypes']);
        add_action('init', [$instance, 'registerTaxonomies']);
        add_action('init', [$instance, 'registerBlocks']);
        add_action('acf/init', [$instance, 'registerOptionsPages']);

        add_filter('block_categories_all', [$instance, 'registerBlockCategory'], 10, 2);

        // Populate the header nav menu select field with registered WordPress menus.
        add_filter('acf/load_field/key=field_header_nav_menu', [$instance, 'populateMenuChoices']);

        // Registers the Vite compiler and hooks wp_enqueue_scripts / editor styles.
        // Called during theme load (from functions.php) so those hooks are still upcoming.
        AssetRegistrar::register();
    }

    public function setup(): void
    {
        EditorSetup::configure();

        register_nav_menus([
            'primary' => __('Primary Navigation', 'krativ'),
            'mobile'  => __('Mobile Navigation', 'krativ'),
        ]);
    }

    public function registerPostTypes(): void
    {
        (new Project())->register();
        (new Service())->register();
    }

    public function registerTaxonomies(): void
    {
        (new ProjectCategory())->register();
        (new ServiceType())->register();
    }

    public function registerBlocks(): void
    {
        BlockRegistrar::registerAll();
    }

    public function registerOptionsPages(): void
    {
        OptionsPages::register();
    }

    public function registerBlockCategory(array $categories, $post): array
    {
        return BlockCategoryRegistrar::register($categories);
    }

    /**
     * Dynamically populate the header nav menu select with all registered WP menus.
     * The field value stored is the menu term_id so wp_nav_menu() can use it directly.
     */
    public function populateMenuChoices(array $field): array
    {
        $field['choices'] = [];

        $menus = wp_get_nav_menus();
        if (!empty($menus)) {
            foreach ($menus as $menu) {
                $field['choices'][$menu->term_id] = esc_html($menu->name);
            }
        }

        return $field;
    }
}
