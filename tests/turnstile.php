<?php
require dirname(__DIR__) . '/app/Setup/Turnstile.php';

function get_option($key, $default = '') { return $GLOBALS['options'][$key] ?? $default; }
function update_option($key, $value, $autoload) { $GLOBALS['options'][$key] = $value; if ($autoload !== false) { throw new RuntimeException('Secret must not autoload'); } }
function current_user_can($cap) { return $GLOBALS['is_admin'] ?? false; }
function __($text, $domain) { return $text; }
function home_url($path) { return 'https://example.com' . $path; }
function wp_parse_url($url, $component) { return parse_url($url, $component); }
function is_wp_error($value) { return $value instanceof Exception; }
function wp_remote_post($url, $args) {
    $GLOBALS['calls']++;
    if ($url !== 'https://challenges.cloudflare.com/turnstile/v0/siteverify' || $args['body']['secret'] !== 'test-secret') {
        throw new RuntimeException('Unexpected verification request');
    }
    return $GLOBALS['response'];
}
function wp_remote_retrieve_response_code($r) { return $r['status']; }
function wp_remote_retrieve_body($r) { return $r['body']; }
function check($expected, $token, $label) {
    if (\Krativ\Setup\Turnstile::verify($token) !== $expected) {
        throw new RuntimeException($label);
    }
    echo "PASS $label\n";
}
putenv('TURNSTILE_SECRET');
check(false, 'token', 'Missing secret fails closed');
putenv('TURNSTILE_SECRET=test-secret');
$calls = 0;
foreach (['', [], str_repeat('a', 2049)] as $token) {
    check(false, $token, 'Malformed token rejected');
}
if ($calls !== 0) { throw new RuntimeException('Invalid tokens must not call Cloudflare'); }
$valid = ['success' => true, 'action' => 'contact', 'hostname' => 'example.com'];
foreach ([
    [$valid, true, 'Valid verification accepted'],
    [array_replace($valid, ['success' => false]), false, 'Invalid or replayed token rejected'],
    [array_replace($valid, ['success' => 'true']), false, 'Non-boolean success rejected'],
    [array_replace($valid, ['action' => 'login']), false, 'Wrong action rejected'],
    [array_replace($valid, ['hostname' => 'localhost']), false, 'Wrong hostname rejected'],
] as [$body, $expected, $label]) {
    $response = ['status' => 200, 'body' => json_encode($body)];
    check($expected, 'token', $label);
}
$response = ['status' => 200, 'body' => 'invalid json'];
check(false, 'token', 'Malformed API response rejected');
$response = ['status' => 500, 'body' => json_encode($valid)];
check(false, 'token', 'HTTP failure rejected');
$response = new Exception('timeout');
check(false, 'token', 'Network failure rejected');
putenv('TURNSTILE_SECRET');

$is_admin = true;
\Krativ\Setup\Turnstile::saveSecret(' test-secret ', 'options', []);
if (\Krativ\Setup\Turnstile::secret() !== 'test-secret') { throw new RuntimeException('Database secret not used'); }
\Krativ\Setup\Turnstile::saveSecret('', 'options', []);
if (\Krativ\Setup\Turnstile::secret() !== 'test-secret') { throw new RuntimeException('Blank save erased secret'); }
$field = \Krativ\Setup\Turnstile::prepareSecret(['value' => 'test-secret']);
if ($field['value'] !== '') { throw new RuntimeException('Secret exposed in form'); }
$is_admin = false;
\Krativ\Setup\Turnstile::saveSecret('unauthorized', 'options', []);
if (\Krativ\Setup\Turnstile::secret() !== 'test-secret' || \Krativ\Setup\Turnstile::prepareSecret([]) !== false) { throw new RuntimeException('Capability guard failed'); }
$is_admin = true;
\Krativ\Setup\Turnstile::saveSecret('wrong-context', 123, []);
if (\Krativ\Setup\Turnstile::secret() !== 'test-secret') { throw new RuntimeException('Wrong save context'); }
$response = ['status' => 200, 'body' => json_encode($valid)];
check(true, 'token', 'Database secret verifies submissions');
putenv('TURNSTILE_SECRET=environment-override');
if (\Krativ\Setup\Turnstile::secret() !== 'environment-override') { throw new RuntimeException('Environment precedence failed'); }
putenv('TURNSTILE_SECRET');
echo "PASS Secret storage, blank preservation, masking, capabilities and configuration precedence\n";
