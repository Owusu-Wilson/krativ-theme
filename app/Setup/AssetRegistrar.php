<?php

namespace Krativ\Setup;

use TailPress\Framework\Assets\ViteCompiler;
use TailPress\Framework\Theme;

class AssetRegistrar
{
    /**
     * Register the Vite compiler and enqueue theme assets.
     *
     * When `npm run dev` is running (env local/development) assets are served from
     * the Vite dev server; otherwise they are read from dist/.vite/manifest.json.
     * This also wires up the block editor stylesheet.
     */
    public static function register(): void
    {
        if (!class_exists(Theme::class)) {
            return;
        }

        $compiler = new ViteCompiler(serverUrl: 'http://localhost:3000');

        $compiler->registerAsset('resources/js/app.js');
        $compiler->registerAsset('resources/css/app.css');
        $compiler->editorStyleFile('resources/css/editor-style.css');

        // The framework's dev-mode filter only matches its base "tailpress"
        // handle, never the enqueued script handles ("tailpress-app",
        // "vite-client"), so app.js is served without type="module" and its
        // ES imports fatal — Alpine then never boots. Force module mode on
        // all Vite-injected scripts here (idempotently).
        add_filter('script_loader_tag', function ($tag, $handle) {
            if (in_array($handle, ['vite-client', 'tailpress-app'], true)
                && str_contains($tag, 'type="module"') === false) {
                $tag = str_replace('<script ', '<script type="module" ', $tag);
            }
            return $tag;
        }, 10, 2);

        Theme::instance()->assets()->withCompiler($compiler)->enqueueAssets();
    }
}
