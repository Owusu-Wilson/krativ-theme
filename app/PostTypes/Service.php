<?php

namespace Krativ\PostTypes;

class Service extends PostType
{
    protected string $slug = 'service';
    protected string $singular = 'Service';
    protected string $plural = 'Services';

    protected function defaultOptions(): array
    {
        return [
            'public'                => true,
            'show_in_rest'          => true,
            'menu_icon'             => 'dashicons-admin-tools',
            'supports'              => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
            'has_archive'           => true,
            'rewrite'               => ['slug' => 'services'],
            'show_in_graphql'       => true,
            'graphql_single_name'   => 'service',
            'graphql_plural_name'   => 'services',
        ];
    }
}
