<?php

namespace Krativ\PostTypes;

class Project extends PostType
{
    protected string $slug = 'project';
    protected string $singular = 'Project';
    protected string $plural = 'Projects';

    protected function defaultOptions(): array
    {
        return [
            'public'                => true,
            'show_in_rest'          => true,
            'menu_icon'             => 'dashicons-portfolio',
            'supports'              => ['title', 'editor', 'thumbnail', 'excerpt'],
            'has_archive'           => true,
            'rewrite'               => ['slug' => 'projects'],
            'show_in_graphql'       => true,
            'graphql_single_name'   => 'project',
            'graphql_plural_name'   => 'projects',
        ];
    }
}
