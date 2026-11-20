<?php
/** Read optional ACF data while allowing templates to use their existing defaults. */
function teg_field($selector, $post_id = false, $format_value = true)
{
    return function_exists('get_field') ? get_field($selector, $post_id, $format_value) : false;
}

/**
 * Permalink of the page using the "Our Team" template.
 * The listing page can have any slug (e.g. /our-team/), so never hardcode it.
 */
function teg_team_url()
{
    static $url = null;

    if ($url !== null) {
        return $url;
    }

    $pages = get_pages([
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'page-team.php',
        'number'     => 1,
    ]);

    $url = !empty($pages) ? get_permalink($pages[0]) : home_url('/our-team/');
    return $url;
}

/**
 * Public URL for a single team member profile.
 */
function teg_team_member_url($name)
{
    return trailingslashit(home_url('/team/' . sanitize_title($name)));
}

/**
 * Find a single team member in the options repeater by slug.
 */
function teg_team_member($slug)
{
    foreach ((array) teg_field('team_members', 'option') as $member) {
        if (sanitize_title($member['name'] ?? '') === sanitize_title($slug)) {
            return $member;
        }
    }
    return null;
}
