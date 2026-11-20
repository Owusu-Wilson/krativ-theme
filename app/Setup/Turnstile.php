<?php

namespace Krativ\Setup;

/** Server-side gate and administrator-only secret configuration. */
class Turnstile
{
    public const SITE_KEY = '0x4AAAAAAFkFMDy98I5HrdtI';
    private const SECRET_OPTION = 'krativ_turnstile_secret';

    public static function register(): void
    {
        add_filter('acf/prepare_field/key=field_turnstile_secret', [self::class, 'prepareSecret']);
        add_filter('acf/update_value/key=field_turnstile_secret', [self::class, 'saveSecret'], 10, 3);
    }

    public static function secret(): string
    {
        $configured = defined('TURNSTILE_SECRET') ? constant('TURNSTILE_SECRET') : getenv('TURNSTILE_SECRET');
        return is_string($configured) && trim($configured) !== ''
            ? $configured : (string) get_option(self::SECRET_OPTION, '');
    }

    public static function prepareSecret(array $field)
    {
        if (!current_user_can('manage_options')) {
            return false;
        }
        // Never send the saved secret back to the browser, even as a masked value.
        $field['value'] = '';
        $field['placeholder'] = get_option(self::SECRET_OPTION, '') !== ''
            ? __('Secret saved — leave blank to keep it', 'krativ')
            : __('Paste your Turnstile secret key', 'krativ');
        return $field;
    }

    public static function saveSecret($value, $postId, $field): string
    {
        // ACF validates its settings form nonce before invoking this save filter.
        if (current_user_can('manage_options') && in_array($postId, ['option', 'options'], true)
            && is_string($value) && trim($value) !== '') {
            update_option(self::SECRET_OPTION, trim($value), false);
        }
        // Keep ACF's own field empty; the private option is not exposed via REST.
        return '';
    }

    public static function verify($token): bool
    {
        $secret = self::secret();
        // home_url is trusted WordPress configuration, never the request Host header.
        $hostname = wp_parse_url(home_url('/'), PHP_URL_HOST);
        if (!is_string($secret) || trim($secret) === '' || !$hostname
            || !is_string($token) || $token === '' || strlen($token) > 2048) {
            return false;
        }

        $response = wp_remote_post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
            'timeout' => 10,
            'redirection' => 0,
            'body' => ['secret' => $secret, 'response' => $token],
        ]);
        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            return false;
        }

        $result = json_decode(wp_remote_retrieve_body($response), true);
        return is_array($result)
            && ($result['success'] ?? false) === true
            && ($result['action'] ?? '') === 'contact'
            && ($result['hostname'] ?? '') === $hostname;
    }
}
