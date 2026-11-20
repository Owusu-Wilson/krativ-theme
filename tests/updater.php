<?php
// Standalone regression checks: php tests/updater.php
define('HOUR_IN_SECONDS', 3600);
class WP_Error {}
function is_wp_error($value) { return $value instanceof WP_Error; }
function get_site_transient($key) { return false; }
function set_site_transient(...$args) {}
function wp_get_theme($slug) { return new class { function get($key) { return '2.0.0'; } }; }
function wp_remote_get(...$args) { return []; }
function wp_remote_retrieve_response_code($response) { return 200; }
function wp_remote_retrieve_body($response) { return json_encode($GLOBALS['release']); }
require dirname(__DIR__) . '/app/Setup/GitHubUpdater.php';
$updater = new Krativ\Setup\GitHubUpdater();
$GLOBALS['release'] = ['tag_name' => 'v3.0.0', 'zipball_url' => 'https://example.com/source.zip'];
$failures = 0;
function check($condition, $message) {
    global $failures;
    echo ($condition ? 'PASS ' : 'FAIL ') . $message . PHP_EOL;
    if (!$condition) $failures++;
}
try { check($updater->checkUpdate(false) === false, 'Preserves invalid transient without a fatal error'); }
catch (Throwable $e) { check(false, 'Invalid transient: ' . $e->getMessage()); }
$result = $updater->checkUpdate((object) ['response' => []]);
check(empty($result->response), 'Does not offer unbuilt GitHub source archives');
$GLOBALS['release']['assets'] = [['name' => 'teg-custom.zip', 'browser_download_url' => 'https://github.com/example/releases/download/v3.0.0/teg-custom.zip']];
$result = $updater->checkUpdate((object) ['response' => []]);
check(isset($result->response['teg-custom']), 'Uses installed theme directory as update key');
check(($result->response['teg-custom']['requires_php'] ?? '') === '8.3', 'Declares PHP requirement to WordPress');
$error = new WP_Error();
try { check($updater->fixZipFolder($error, '', null, ['theme' => 'teg-custom']) === $error, 'Preserves upstream upgrade errors'); }
catch (Throwable $e) { check(false, 'Upstream error: ' . $e->getMessage()); }
function trailingslashit($path) { return rtrim($path, '/') . '/'; }
function untrailingslashit($path) { return rtrim($path, '/'); }
function __($text, $domain) { return $text; }
$wp_filesystem = new class {
    public $complete = false;
    public $movable = true;
    function exists($path) { return $this->complete; }
    function move($from, $to) { return $this->movable; }
};
check(is_wp_error($updater->fixZipFolder('/tmp/release/', '/tmp/', null, ['theme' => 'teg-custom'])), 'Rejects incomplete package before replacement');
$wp_filesystem->complete = true;
check($updater->fixZipFolder('/tmp/release/', '/tmp/', null, ['theme' => 'teg-custom']) === '/tmp/teg-custom/', 'Prepares complete package using WordPress filesystem');
$wp_filesystem->movable = false;
check(is_wp_error($updater->fixZipFolder('/tmp/release/', '/tmp/', null, ['theme' => 'teg-custom'])), 'Stops update when moving package fails');
check($updater->fixZipFolder('/tmp/other/', '/tmp/', null, ['theme' => 'other']) === '/tmp/other/', 'Leaves other theme updates alone');
exit($failures ? 1 : 0);
