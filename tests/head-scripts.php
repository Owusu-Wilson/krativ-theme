<?php
// Standalone head output checks: php tests/head-scripts.php
$GLOBALS['fields'] = [];
function teg_field($selector, $post_id = false) { return $GLOBALS['fields'][$selector] ?? ''; }
function add_action(...$args) {}
function esc_attr($text) { return htmlspecialchars((string) $text, ENT_QUOTES); }
function esc_js($text) { return addslashes((string) $text); }
require dirname(__DIR__) . '/app/Setup/HeadScripts.php';
$failures = 0;
function check($condition, $message) {
    global $failures;
    echo ($condition ? 'PASS ' : 'FAIL ') . $message . PHP_EOL;
    if (!$condition) $failures++;
}
function renderHead() { ob_start(); Krativ\Setup\HeadScripts::output(); return ob_get_clean(); }

$GLOBALS['fields'] = [];
check(renderHead() === '', 'Prints nothing when no tag is configured');

$GLOBALS['fields']['google_analytics_id'] = 'g-abc123xyz';
$html = renderHead();
check(str_contains($html, 'googletagmanager.com/gtag/js?id=G-ABC123XYZ'), 'Builds the gtag script from the Measurement ID');
check(str_contains($html, "gtag('config', 'G-ABC123XYZ')"), 'Configures the Measurement ID');
check(!str_contains($html, 'g-abc123xyz'), 'Normalizes the ID to uppercase');

$GLOBALS['fields']['google_analytics_id'] = 'not-an-id';
check(!str_contains(renderHead(), 'googletagmanager'), 'Ignores malformed Measurement IDs');

$GLOBALS['fields'] = ['head_scripts' => '<meta name="verify" content="1">'];
check(str_contains(renderHead(), '<meta name="verify" content="1">'), 'Still prints raw head tags');
exit($failures ? 1 : 0);
