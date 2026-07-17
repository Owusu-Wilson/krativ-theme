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

        Theme::instance()->assets()->withCompiler($compiler)->enqueueAssets();
    }
}
