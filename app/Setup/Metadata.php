<?php
namespace Krativ\Setup;

class Metadata
{
    public static function register(): void
    {
        add_action('wp_head', [self::class, 'output'], 5);
        add_filter('document_title_parts', [self::class, 'teamMemberTitle']);
        add_action('customize_register', [self::class, 'settings']);
        add_action('admin_notices', static function () {
            if (current_user_can('activate_plugins') && !function_exists('get_field')) {
                echo '<div class="notice notice-warning"><p>' . esc_html__('TEG Custom: activate Advanced Custom Fields to restore your configured content. Default content is being shown meanwhile.', 'krativ') . '</p></div>';
            }
        });
    }

    public static function settings($customizer): void
    {
        $customizer->add_section('teg_hero', ['title' => __('Homepage Hero', 'krativ')]);
        $customizer->add_setting('teg_hero_layout', ['default' => 'video', 'sanitize_callback' => static function ($value) {
            return in_array($value, ['video', 'existing'], true) ? $value : 'video';
        }]);
        $customizer->add_control('teg_hero_layout', ['section' => 'teg_hero', 'type' => 'select',
            'label' => __('Hero layout', 'krativ'), 'choices' => ['video' => __('Image & video carousel', 'krativ'),
            'existing' => __('Existing slider (Theme Settings)', 'krativ')],
            'description' => __('Uses the images, videos and captions from Hero Slides in their saved order.', 'krativ')]);
        $customizer->add_section('teg_metadata', ['title' => __('Search & Sharing', 'krativ')]);
        $customizer->add_setting('teg_meta_description', ['sanitize_callback' => 'sanitize_textarea_field']);
        $customizer->add_control('teg_meta_description', [
            'section' => 'teg_metadata', 'type' => 'textarea',
            'label' => __('Homepage description', 'krativ'),
            'description' => __('Other pages use their excerpt or content. An active SEO plugin takes priority.', 'krativ'),
        ]);
        $customizer->add_setting('teg_social_image', ['sanitize_callback' => 'absint']);
        $customizer->add_control(new \WP_Customize_Media_Control($customizer, 'teg_social_image', [
            'section' => 'teg_metadata', 'mime_type' => 'image',
            'label' => __('Default sharing image', 'krativ'),
            'description' => __('Use a clear image at least 1200 × 630 pixels.', 'krativ'),
        ]));
    }

    /**
     * Team member profiles are virtual pages, so WordPress would otherwise
     * label them as the blog home ("TEG Ghana" + /journal/ canonical).
     */
    public static function teamMemberTitle(array $parts): array
    {
        $member = get_query_var('team_member') ? teg_team_member(get_query_var('team_member')) : null;
        if ($member) {
            $role = trim((string) ($member['title'] ?? ''));
            $parts['title'] = $role
                ? sprintf('%s – %s', $member['name'], $role)
                : (string) $member['name'];
        }
        return $parts;
    }

    public static function output(): void
    {
        $managed = defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION')
            || defined('SEOPRESS_VERSION') || defined('THE_SEO_FRAMEWORK_VERSION');
        if (apply_filters('teg_metadata_managed_by_plugin', $managed) || is_feed() || is_404() || is_search()) {
            return;
        }
        $title = wp_get_document_title();
        $description = '';
        $image_id = (int) get_theme_mod('teg_social_image', 0);
        if (!$image_id) {
            $image_id = (int) get_theme_mod('custom_logo', 0);
        }
        $url = '';
        $member = get_query_var('team_member') ? teg_team_member(get_query_var('team_member')) : null;
        if ($member) {
            $description = (string) ($member['bio'] ?? '');
            $photo = $member['photo'] ?? null;
            if (is_array($photo) && !empty($photo['ID'])) {
                $image_id = (int) $photo['ID'];
            }
            $url = teg_team_member_url($member['name'] ?? '');
        } elseif (is_front_page()) {
            $description = get_theme_mod('teg_meta_description', '') ?: get_bloginfo('description');
            $url = home_url('/');
        } elseif (is_singular()) {
            $post = get_queried_object();
            // Do not expose protected content in search or sharing previews.
            if (!post_password_required($post)) {
                $description = $post->post_excerpt ?: $post->post_content;
                $image_id = get_post_thumbnail_id($post) ?: $image_id;
            }
            $url = get_permalink($post);
        } elseif (is_category() || is_tag() || is_tax()) {
            $description = term_description();
            $link = get_term_link(get_queried_object());
            $url = is_wp_error($link) ? '' : $link;
        } elseif (is_home()) {
            $url = get_permalink((int) get_option('page_for_posts'));
        } elseif (is_post_type_archive()) {
            $url = get_post_type_archive_link(get_queried_object()->name);
            $description = get_queried_object()->description;
        }
        $description = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags(strip_shortcodes($description))));
        $description = wp_html_excerpt($description, 160, '…');
        if (get_query_var('paged') > 1) {
            $url = get_pagenum_link((int) get_query_var('paged'));
        }
        $tags = ['og:title' => $title, 'og:site_name' => get_bloginfo('name'),
            'og:type' => is_singular('post') ? 'article' : 'website', 'og:locale' => get_locale()];
        if ($description !== '') {
            echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
            $tags['og:description'] = $description;
            echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
        }
        if ($url) {
            $tags['og:url'] = $url;
            // WordPress already emits a canonical URL for singular pages.
            if (!is_singular()) {
                echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";
            }
        }
        $image = wp_get_attachment_image_src($image_id, 'full');
        if ($image) {
            $tags['og:image'] = $image[0];
            $tags['og:image:width'] = $image[1];
            $tags['og:image:height'] = $image[2];
            $tags['og:image:alt'] = get_post_meta($image_id, '_wp_attachment_image_alt', true);
            echo '<meta name="twitter:image" content="' . esc_url($image[0]) . '">' . "\n";
        }
        foreach ($tags as $property => $value) {
            echo '<meta property="' . esc_attr($property) . '" content="' . esc_attr($value) . '">' . "\n";
        }
        echo '<meta name="twitter:card" content="' . ($image ? 'summary_large_image' : 'summary') . '">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    }
}
