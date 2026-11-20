<?php

namespace Krativ\Setup;

use WP_Query;

/**
 * Seeds the 6 canonical services into the `service` CPT with ACF fields.
 *
 * Source of truth is the same list used on the front page / Services helper.
 * Idempotent: existing services matched by slug/title are updated, not duplicated.
 */
class ServiceSeeder
{
    /**
     * Canonical data — seeded exactly as provided.
     * Titles are stored decoded (e.g. `&amp;` → `&`) for post_title.
     *
     * @return array<int, array{number:string,title:string,description:string}>
     */
    public static function data(): array
    {
        // Keep in sync with \Krativ\Helpers\Services::defaults()
        return [
            ['number' => '01', 'title' => 'LGS Trusses & Building Systems', 'description' => 'Design, manufacture and installation of light gauge steel structures for residential, commercial and industrial buildings.'],
            ['number' => '02', 'title' => 'BlueScope® Roofing Supply & Installation', 'description' => 'Premium roofing sheets, standing seam systems, and waterproofing solutions engineered for Ghana\'s climate.'],
            ['number' => '03', 'title' => 'GIS, Drone Surveying & Geospatial Intelligence', 'description' => 'Topographical surveys, terrain modelling, digital mapping, and engineering survey support using drone technology.'],
            ['number' => '04', 'title' => 'BIM & Digital Design Solutions', 'description' => 'Architectural design, structural engineering, 3D visualisation, construction documentation, and shop drawings.'],
            ['number' => '05', 'title' => 'Hiteknova Machinery & Software', 'description' => 'Authorised representative for Hiteknova roll forming machines, CNC equipment, and BuildiPro BIM design software.'],
            ['number' => '06', 'title' => 'Turnkey Design–Build Construction', 'description' => 'End-to-end residential, commercial, industrial, and institutional building projects from concept to completion.'],
        ];
    }

    /**
     * Seed all services. Returns number of posts created/updated.
     */
    public static function seed(bool $forceUpdate = true): int
    {
        $count = 0;

        foreach (self::data() as $index => $service) {
            $title = html_entity_decode($service['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $desc  = html_entity_decode($service['description'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $number = $service['number'];
            $slug  = sanitize_title($title);

            // Find existing by slug or exact title to avoid duplicates.
            $existingId = self::findExistingId($title, $slug);

            if ($existingId) {
                if (! $forceUpdate) {
                    continue;
                }
                $postId = $existingId;
                // Update core fields (keep status, but ensure ordering/title/excerpt are correct).
                wp_update_post([
                    'ID'          => $postId,
                    'post_title'  => $title,
                    'post_name'   => $slug,
                    'post_content'=> $desc, // full single-page content; edit in WP if richer content needed.
                    'post_excerpt'=> $desc, // fallback teaser for archive/front-page when short_description empty.
                    'menu_order'  => $index,
                ]);
            } else {
                $postId = wp_insert_post([
                    'post_title'   => $title,
                    'post_name'    => $slug,
                    'post_content' => $desc,
                    'post_excerpt' => $desc,
                    'post_type'    => 'service',
                    'post_status'  => 'publish',
                    'post_author'  => 1,
                    'menu_order'   => $index,
                    'comment_status' => 'closed',
                    'ping_status'    => 'closed',
                ], true);

                if (is_wp_error($postId) || ! $postId) {
                    continue;
                }
            }

            // ACF fields — use field names (requires ACF active, fails gracefully otherwise).
            if (function_exists('update_field')) {
                // Icon: leave empty (user can upload SVG/icon via admin). Keep existing if already set.
                $existingIcon = teg_field('icon', $postId);
                if (empty($existingIcon)) {
                    // Do not set a default; badge will show fallback placeholder on front-end.
                }
                // Short Description: teaser for cards/archive (1-2 sentences)
                update_field('short_description', $desc, $postId);
                // Description: full WYSIWYG for single service page — seed with same text
                // so single-service.php shows content even before editors enrich it.
                // Only overwrite if empty to preserve manual edits.
                $existingDesc = teg_field('description', $postId);
                if (empty($existingDesc)) {
                    update_field('description', $desc, $postId);
                }
                // Ensure post_content also has description for the_content() fallback.
                $post = get_post($postId);
                if ($post && empty(trim($post->post_content))) {
                    wp_update_post(['ID' => $postId, 'post_content' => $desc]);
                }
                update_field('number', $number, $postId);
                // Gallery / related_projects intentionally empty on seed; editors can populate later.
                $existingGallery = teg_field('gallery', $postId);
                if ($existingGallery === false || $existingGallery === null) {
                    update_field('gallery', [], $postId);
                }
                $existingRelated = teg_field('related_projects', $postId);
                if ($existingRelated === false || $existingRelated === null) {
                    update_field('related_projects', [], $postId);
                }
            } else {
                // Fallback to post meta if ACF not active yet (ACF will pick it up on sync).
                update_post_meta($postId, 'short_description', $desc);
                update_post_meta($postId, 'description', $desc);
                update_post_meta($postId, 'number', $number);
            }

            $count++;
        }

        return $count;
    }

    private static function findExistingId(string $title, string $slug): ?int
    {
        // Try slug first (fast, exact).
        $bySlug = get_page_by_path($slug, OBJECT, 'service');
        if ($bySlug && isset($bySlug->ID)) {
            return (int) $bySlug->ID;
        }

        // Fallback: query by title.
        $q = new WP_Query([
            'post_type'      => 'service',
            'post_status'    => 'any',
            'title'          => $title,
            'posts_per_page' => 1,
            'no_found_rows'  => true,
            'fields'         => 'ids',
        ]);
        if (! empty($q->posts)) {
            return (int) $q->posts[0];
        }

        // Last resort: exact title match via get_page_by_title (case-sensitive).
        $byTitle = get_page_by_title($title, OBJECT, 'service');
        if ($byTitle && isset($byTitle->ID)) {
            return (int) $byTitle->ID;
        }

        return null;
    }

    /**
     * Hook: run once on theme activation, and allow manual re-run via ?krativ_seed_services=1
     * Also auto-backfills missing descriptions on admin loads (fixes prior seeds without descriptions).
     */
    public static function registerHooks(): void
    {
        add_action('after_switch_theme', [self::class, 'onThemeActivation']);

        // Auto-backfill: if any service has empty short_description / description / post_content,
        // re-run seed on admin pages. Rate-limited via transient to avoid every-request overhead.
        add_action('admin_init', [self::class, 'maybeBackfillMissingDescriptions']);
        add_action('admin_init', [self::class, 'maybeManualSeed']);

        // Also allow front-end init backfill for Local dev where admin may not be visited.
        add_action('init', [self::class, 'maybeBackfillOnInit']);

        // WP-CLI: wp krativ seed-services
        if (defined('WP_CLI') && WP_CLI) {
            \WP_CLI::add_command('krativ seed-services', [self::class, 'cliSeed']);
        }
    }

    public static function onThemeActivation(): void
    {
        // Seed if no services exist yet, or if existing ones are missing descriptions.
        $existing = (new WP_Query([
            'post_type'      => 'service',
            'post_status'    => 'any',
            'posts_per_page' => 1,
            'no_found_rows'  => true,
            'fields'         => 'ids',
        ]))->found_posts;

        if ($existing === 0) {
            self::seed();
        } else {
            // Backfill missing ACF descriptions for existing installs.
            self::maybeBackfillMissingDescriptions(true);
        }
    }

    public static function maybeBackfillOnInit(): void
    {
        // Run on front-end too (rate-limited) so Local dev backfills without visiting wp-admin.
        // is_admin() already handled by maybeBackfillMissingDescriptions via admin_init,
        // this covers front-end requests.
        if (is_admin()) {
            return;
        }
        self::maybeBackfillMissingDescriptions();
    }

    public static function maybeBackfillMissingDescriptions(bool $force = false): void
    {
        // Rate limit: once per 5 minutes unless forced via manual trigger.
        if (! $force && get_transient('krativ_services_backfill_checked')) {
            return;
        }
        set_transient('krativ_services_backfill_checked', 1, 5 * MINUTE_IN_SECONDS);

        $needsBackfill = false;
        $q = new WP_Query([
            'post_type'      => 'service',
            'post_status'    => 'any',
            'posts_per_page' => 6,
            'no_found_rows'  => true,
        ]);
        if ($q->have_posts()) {
            while ($q->have_posts()) {
                $q->the_post();
                $id = get_the_ID();
                $short = function_exists('get_field') ? teg_field('short_description', $id) : get_post_meta($id, 'short_description', true);
                $desc  = function_exists('get_field') ? teg_field('description', $id) : get_post_meta($id, 'description', true);
                $content = get_post_field('post_content', $id);
                if (empty($short) || empty($desc) || empty(trim($content))) {
                    $needsBackfill = true;
                    break;
                }
            }
            wp_reset_postdata();
        } else {
            $needsBackfill = true;
        }

        if ($needsBackfill) {
            self::seed(true);
        }
    }

    public static function maybeManualSeed(): void
    {
        if (! isset($_GET['krativ_seed_services'])) {
            return;
        }
        if (! current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions.', 'krativ'));
        }
        check_admin_referer('krativ_seed_services');

        $count = self::seed(true);

        add_action('admin_notices', function () use ($count) {
            printf(
                '<div class="notice notice-success is-dismissible"><p>%s</p></div>',
                esc_html(sprintf(__('Seeded %d services.', 'krativ'), $count))
            );
        });
    }

    public static function cliSeed($args, $assocArgs): void
    {
        $count = self::seed(true);
        \WP_CLI::success(sprintf('Seeded %d services.', $count));
    }
}
