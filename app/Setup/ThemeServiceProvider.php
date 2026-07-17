<?php

namespace Krativ\Setup;

use Krativ\Blocks\BlockRegistrar;
use Krativ\PostTypes\Project;
use Krativ\PostTypes\Service;
use Krativ\Setup\OptionsPages;
use Krativ\Taxonomies\ProjectCategory;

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
        add_action('wp_enqueue_scripts', [$instance, 'enqueueAssets']);
        add_action('enqueue_block_assets', [$instance, 'enqueueBlockAssets']);

        add_filter('block_categories_all', [$instance, 'registerBlockCategory'], 10, 2);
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
    }

    public function registerBlocks(): void
    {
        BlockRegistrar::registerAll();
    }

    public function registerOptionsPages(): void
    {
        OptionsPages::register();
    }

    public function enqueueAssets(): void
    {
        AssetRegistrar::enqueue();
    }

    public function enqueueBlockAssets(): void
    {
        AssetRegistrar::enqueueEditor();
    }

    public function registerBlockCategory(array $categories, $post): array
    {
        return BlockCategoryRegistrar::register($categories);
    }
}
