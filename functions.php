<?php

if (is_file(__DIR__ . '/vendor/autoload_packages.php')) {
    require_once __DIR__ . '/vendor/autoload_packages.php';
}

if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

require_once __DIR__ . '/app/Helpers/Fields.php';

\Krativ\Setup\ThemeServiceProvider::boot();

require_once __DIR__ . '/app/Helpers/Components.php';
require_once __DIR__ . '/app/Helpers/TeamIcons.php';
