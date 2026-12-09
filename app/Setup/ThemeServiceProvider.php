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
        add_action('init', [$instance, 'registerProjectCategoryRewriteRules']);
        add_action('init', [$instance, 'registerTeamMemberRewriteRules']);
        add_filter('query_vars', [$instance, 'addTeamMemberQueryVar']);
        add_filter('template_include', [$instance, 'teamMemberTemplate']);
        add_action('after_switch_theme', [self::class, 'flushRewriteRules']);
        add_action('admin_init', [self::class, 'maybeFlushRewriteRules']);
        add_action('init', [$instance, 'registerBlocks']);
        add_filter('request', [$instance, 'disambiguateProjectCategory']);
        add_action('acf/init', [$instance, 'registerOptionsPages']);
        add_action('wp_head', [DesignSettings::class, 'output'], 50);
        add_action('pre_get_posts', [$instance, 'setPostsPerPage']);
        add_filter('manage_service_posts_columns', [$instance, 'addThumbnailColumn']);
        add_action('manage_service_posts_custom_column', [$instance, 'renderThumbnailColumn'], 10, 2);
        add_action('admin_head', [$instance, 'serviceThumbnailColumnWidth']);

        add_filter('block_categories_all', [$instance, 'registerBlockCategory'], 10, 2);

        // Populate the header nav menu select field with registered WordPress menus.
        add_filter('acf/load_field/key=field_header_nav_menu', [$instance, 'populateMenuChoices']);

        // Ensure Project Details and Service Details field groups always show
        // in the normal position (below the content editor), not the sidebar.
        add_filter('acf/get_field_groups', [$instance, 'enforceNormalPosition']);

        // Also directly force meta box position after all meta boxes are registered.
        add_action('add_meta_boxes', [$instance, 'moveMetaBoxesToNormal'], 9999);

        // Force ACF metaboxes to normal position via JavaScript in Gutenberg.
        add_action('admin_footer', [$instance, 'forceNormalPositionJs']);

        // One-time seeder for the 6 canonical services (idempotent, admin-triggerable).
        ServiceSeeder::registerHooks();

        // Visual thumbnail picker for Theme Settings → Hero → Front Page Hero Style.
        FrontHeroStyleAdmin::register();

        // Dedicated Hero Slides management page (Krativ → Hero Slides).
        HeroSlidesManager::register();

        // Dedicated Team Members management page (Krativ → Team Members).
        TeamMembersManager::register();

        // Contact form storage + Krativ → Messages page.
        ContactMessages::register();
        Turnstile::register();

        // Registers the Vite compiler and hooks wp_enqueue_scripts / editor styles.
        // Called during theme load (from functions.php) so those hooks are still upcoming.
        AssetRegistrar::register();
        Metadata::register();
        HeadScripts::register();

        // GitHub-based auto-updater — checks Owusu-Wilson/krativ-theme for new releases.
        GitHubUpdater::register();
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

    /**
     * Force Project Details and Service Details field groups to the normal position.
     */
    public function enforceNormalPosition(array $groups): array
    {
        $targets = ['group_project_details', 'group_service_details'];

        foreach ($groups as &$group) {
            if (in_array($group['key'], $targets, true)) {
                $group['position'] = 'normal';
            }
        }

        return $groups;
    }

    /**
     * Directly move ACF meta boxes from side to normal if they ended up in the sidebar.
     */
    public function moveMetaBoxesToNormal(string $post_type): void
    {
        if (!in_array($post_type, ['project', 'service'], true)) {
            return;
        }

        global $wp_meta_boxes;

        $targets = [
            'project' => 'acf-group_project_details',
            'service' => 'acf-group_service_details',
        ];

        $id = $targets[$post_type] ?? null;
        if (!$id) {
            return;
        }

        if (isset($wp_meta_boxes[$post_type]['side']['core'][$id])) {
            $box = $wp_meta_boxes[$post_type]['side']['core'][$id];
            unset($wp_meta_boxes[$post_type]['side']['core'][$id]);
            $wp_meta_boxes[$post_type]['normal']['default'][$id] = $box;
        }
    }

    /**
     * Force ACF field panels to normal position in Gutenberg via JavaScript.
     */
    public function forceNormalPositionJs(): void
    {
        $screen = get_current_screen();
        if (!$screen || !in_array($screen->post_type, ['project', 'service'], true) || !$screen->is_block_editor()) {
            return;
        }
        ?>
<script>
(function() {
    if (typeof acf === 'undefined' || !acf.data || !acf.data.field_groups) return;
    var targets = ['group_project_details', 'group_service_details'];
    acf.data.field_groups.forEach(function(g) {
        if (targets.indexOf(g.key) !== -1) {
            g.position = 'normal';
        }
    });
})();
</script>
        <?php
    }

    public function registerProjectCategoryRewriteRules(): void
    {
        add_rewrite_rule('projects/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$', 'index.php?project-category=$matches[1]&feed=$matches[2]', 'top');
        add_rewrite_rule('projects/([^/]+)/embed/?$', 'index.php?project-category=$matches[1]&embed=true', 'top');
        add_rewrite_rule('projects/([^/]+)/page/?([0-9]{1,})/?$', 'index.php?project-category=$matches[1]&paged=$matches[2]', 'top');
        add_rewrite_rule('projects/([^/]+)/?$', 'index.php?project-category=$matches[1]', 'top');
    }

    public function disambiguateProjectCategory(array $query_vars): array
    {
        if (!empty($query_vars['project-category'])) {
            $slug = $query_vars['project-category'];
            if (!get_term_by('slug', $slug, 'project-category')) {
                unset($query_vars['project-category']);
                $query_vars['project'] = $slug;
                $query_vars['name'] = $slug;
                $query_vars['post_type'] = 'project';
            }
        }
        return $query_vars;
    }

    public function registerTeamMemberRewriteRules(): void
    {
        add_rewrite_rule('team/([^/]+)/?$', 'index.php?team_member=$matches[1]', 'top');
        add_rewrite_rule('team/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$', 'index.php?team_member=$matches[1]&feed=$matches[2]', 'top');
        add_rewrite_rule('team/([^/]+)/embed/?$', 'index.php?team_member=$matches[1]&embed=true', 'top');
        add_rewrite_rule('team/([^/]+)/page/?([0-9]{1,})/?$', 'index.php?team_member=$matches[1]&paged=$matches[2]', 'top');
    }

    public function addTeamMemberQueryVar(array $vars): array
    {
        $vars[] = 'team_member';
        return $vars;
    }

    /**
     * Rewrite rules are stored in the database, so registering them on `init`
     * is not enough for an existing install. Flush once when the theme is
     * activated and self-heal if the rule is missing (e.g. after a deployment
     * that replaced the theme files without switching themes).
     */
    public static function flushRewriteRules(): void
    {
        flush_rewrite_rules();
    }

    public static function maybeFlushRewriteRules(): void
    {
        $rules = get_option('rewrite_rules');
        if (!is_array($rules) || !isset($rules['team/([^/]+)/?$'])) {
            self::flushRewriteRules();
        }
    }

    public function teamMemberTemplate(string $template): string
    {
        if (get_query_var('team_member')) {
            $member_template = locate_template(['page-team-member.php']);
            if ($member_template) {
                return $member_template;
            }
        }
        return $template;
    }

    public function setPostsPerPage(\WP_Query $query): void
    {
        if (is_admin() || !$query->is_main_query()) {
            return;
        }

        if ($query->is_post_type_archive('project')) {
            $query->set('posts_per_page', 9);
        }
    }

    public function addThumbnailColumn(array $columns): array
    {
        $new = [];
        foreach ($columns as $key => $label) {
            $new[$key] = $label;
            if ($key === 'cb') {
                $new['thumbnail'] = __('Featured Image', 'krativ');
            }
        }
        return $new;
    }

    public function renderThumbnailColumn(string $column, int $post_id): void
    {
        if ($column !== 'thumbnail') {
            return;
        }
        if (has_post_thumbnail($post_id)) {
            echo get_the_post_thumbnail($post_id, [120, 120]);
        }
    }

    public function serviceThumbnailColumnWidth(): void
    {
        $screen = get_current_screen();
        if (!$screen || $screen->post_type !== 'service' || $screen->base !== 'edit') {
            return;
        }
        echo '<style>.column-thumbnail{width:140px!important}</style>';
    }
}
