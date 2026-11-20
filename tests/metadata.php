<?php
// Standalone metadata behavior checks, independent of the WordPress database.
$scenario = 'home';
function apply_filters($name, $value) { return $GLOBALS['scenario'] === 'plugin'; }
function is_feed() { return false; }
function is_404() { return false; }
function is_search() { return false; }
function is_front_page() { return $GLOBALS['scenario'] === 'home'; }
function is_singular($type = '') { return in_array($GLOBALS['scenario'], ['page', 'protected'], true); }
function wp_get_document_title() { return 'TEG "Ghana"'; }
function get_theme_mod($key, $default = false) { return $key === 'teg_meta_description' ? 'Engineering & construction' : $default; }
function get_bloginfo($key) { return 'TEG Ghana'; }
function home_url($path) { return 'https://example.com' . $path; }
function get_queried_object() { return (object) ['post_excerpt' => 'Private project details', 'post_content' => '']; }
function post_password_required($post) { return $GLOBALS['scenario'] === 'protected'; }
function get_post_thumbnail_id($post) { return 0; }
function get_permalink($post) { return 'https://example.com/project/'; }
function wp_strip_all_tags($text) { return strip_tags($text); }
function strip_shortcodes($text) { return $text; }
function wp_html_excerpt($text, $length, $more) { return $text; }
function get_query_var($name) { return 0; }
function get_locale() { return 'en_US'; }
function wp_get_attachment_image_src($id, $size) { return false; }
function esc_attr($text) { return htmlspecialchars((string) $text, ENT_QUOTES); }
function esc_url($text) { return esc_attr($text); }
require dirname(__DIR__) . '/app/Setup/Metadata.php';
function renderMeta() { ob_start(); Krativ\Setup\Metadata::output(); return ob_get_clean(); }
function verifyMeta($condition, $label) {
    if (!$condition) throw new RuntimeException($label);
    echo "PASS $label\n";
}
$html = renderMeta();
verifyMeta(str_contains($html, 'name="description"') && str_contains($html, 'og:description'), 'Homepage search and social descriptions');
verifyMeta(str_contains($html, '&quot;Ghana&quot;') && str_contains($html, 'Engineering &amp; construction'), 'Escapes metadata attributes');
$scenario = 'page';
$html = renderMeta();
verifyMeta(str_contains($html, 'Private project details'), 'Singular page uses excerpt');
verifyMeta(!str_contains($html, 'rel="canonical"'), 'Does not duplicate WordPress singular canonical');
$scenario = 'protected';
verifyMeta(!str_contains(renderMeta(), 'Private project details'), 'Does not expose password-protected content');
$scenario = 'plugin';
verifyMeta(renderMeta() === '', 'Defers metadata to SEO plugin');
