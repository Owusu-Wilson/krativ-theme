<?php
require dirname(__DIR__) . '/app/Helpers/Fields.php';
if (teg_field('hero_slides', 'option') !== false) {
    throw new RuntimeException('Missing ACF must return false for template defaults.');
}
echo "PASS Missing ACF uses template defaults without fatal errors\n";
eval('function get_field($name, $post = false, $format = true) { return [$name, $post, $format]; }');
if (teg_field('hero_slides', 'option') !== ['hero_slides', 'option', true]) {
    throw new RuntimeException('ACF arguments must be forwarded.');
}
echo "PASS Installed ACF receives field arguments\n";
