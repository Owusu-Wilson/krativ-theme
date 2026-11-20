<?php

namespace Krativ\Setup;

class GitHubUpdater
{
    private const GITHUB_REPO = 'Owusu-Wilson/krativ-theme';
    private static function themeSlug(): string
    {
        return basename(dirname(__DIR__, 2));
    }

    public static function register(): void
    {
        $instance = new self();
        add_filter('pre_set_site_transient_update_themes', [$instance, 'checkUpdate']);
        add_filter('upgrader_source_selection', [$instance, 'fixZipFolder'], 10, 4);
        add_action('admin_init', [$instance, 'maybeClearCache']);
    }

    public function checkUpdate($transient)
    {
        if (!is_object($transient)) {
            return $transient;
        }
        $remote = $this->getRemoteInfo();
        if (!$remote || is_wp_error($remote)) {
            return $transient;
        }

        $installed_version = wp_get_theme(self::themeSlug())->get('Version');

        if (version_compare($remote['version'], $installed_version, '>')) {
            $response = [
                'new_version' => $remote['version'],
                'url'         => $remote['homepage'],
                'package'     => $remote['package'],
                'slug'        => self::themeSlug(),
                'requires_php' => '8.3',
            ];
            $transient->response[self::themeSlug()] = $response;
        }

        return $transient;
    }

    public function fixZipFolder($source, $remote_source, $upgrader, $extra)
    {
        if (is_wp_error($source) || ($extra['theme'] ?? '') !== self::themeSlug()) {
            return $source;
        }

        // Reject incomplete packages before WordPress replaces the working theme.
        global $wp_filesystem;
        foreach (['style.css', 'functions.php', 'app/Setup/ThemeServiceProvider.php',
                  'vendor/autoload.php', 'dist/.vite/manifest.json'] as $required) {
            if (!$wp_filesystem->exists(trailingslashit($source) . $required)) {
                return new \WP_Error('teg_incomplete_release',
                    __('Update cancelled: the release is missing required theme files. Install a built release ZIP.', 'krativ'));
            }
        }

        $target = trailingslashit($remote_source) . self::themeSlug();
        if (untrailingslashit($source) === untrailingslashit($target)) {
            return $source;
        }
        if (!$wp_filesystem->move($source, $target)) {
            return new \WP_Error('teg_release_move_failed',
                __('Update cancelled: the release directory could not be prepared.', 'krativ'));
        }
        return trailingslashit($target);
    }

    public function maybeClearCache(): void
    {
        if (!isset($_GET['force-theme-update']) || !current_user_can('update_themes')) {
            return;
        }

        check_admin_referer('teg-force-theme-update');
        delete_site_transient('teg_github_release_v2');
        delete_site_transient('update_themes');
        wp_safe_redirect(admin_url('themes.php?theme-update-cleared=1'));
        exit;
    }

    private function getRemoteInfo(): ?array
    {
        $cache_key = 'teg_github_release_v2';
        $cached    = get_site_transient($cache_key);
        if ($cached) {
            return $cached;
        }

        $response = wp_remote_get(
            'https://api.github.com/repos/' . self::GITHUB_REPO . '/releases/latest',
            [
                'timeout' => 15,
                'headers' => ['Accept' => 'application/vnd.github.v3+json'],
            ]
        );

        if (is_wp_error($response)) {
            return null;
        }

        $code = wp_remote_retrieve_response_code($response);
        if ($code !== 200) {
            return null;
        }

        $release = json_decode(wp_remote_retrieve_body($response), true);
        if (!$release || !isset($release['tag_name'])) {
            return null;
        }

        $version = ltrim($release['tag_name'], 'v');
        $zip_url = '';
        // GitHub source archives exclude vendor/ and dist/. Only built assets are installable.
        foreach (($release['assets'] ?? []) as $asset) {
            if (($asset['name'] ?? '') === self::themeSlug() . '.zip') {
                $candidate = $asset['browser_download_url'] ?? '';
                if (is_string($candidate) && str_starts_with($candidate, 'https://')) {
                    $zip_url = $candidate;
                }
                break;
            }
        }

        if (empty($zip_url)) {
            return null;
        }

        $info = [
            'version'   => $version,
            'homepage'  => $release['html_url'] ?? '',
            'package'   => $zip_url,
        ];

        set_site_transient($cache_key, $info, HOUR_IN_SECONDS);

        return $info;
    }
}
