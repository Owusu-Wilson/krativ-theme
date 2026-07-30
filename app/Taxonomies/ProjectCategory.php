<?php

namespace Krativ\Taxonomies;

class ProjectCategory extends Taxonomy
{
    protected string $slug = 'project-category';
    protected string $singular = 'Project Category';
    protected string $plural = 'Project Categories';
    protected array $postTypes = ['project'];

    protected function defaultOptions(): array
    {
        return [
            'public'            => true,
            'show_in_rest'      => true,
            'hierarchical'      => true,
            'rewrite'           => ['slug' => 'projects', 'with_front' => false],
            'show_admin_column' => true,
            'show_in_graphql'   => true,
            'graphql_single_name' => 'projectCategory',
            'graphql_plural_name' => 'projectCategories',
        ];
    }
}
