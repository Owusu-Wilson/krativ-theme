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

        // Registers the Vite compiler and hooks wp_enqueue_scripts / editor styles.
        // Called during theme load (from functions.php) so those hooks are still upcoming.
        AssetRegistrar::register();
    }

    public function setup(): void
    {
        EditorSetup::configure();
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
}
