<?php

namespace Krativ\Taxonomies;

class ServiceType extends Taxonomy
{
    protected string $slug = 'service-type';
    protected string $singular = 'Service Type';
    protected string $plural = 'Service Types';
    protected array $postTypes = ['project'];

    protected function defaultOptions(): array
    {
        return [
            'public'            => true,
            'show_in_rest'      => true,
            'hierarchical'      => true,
            'rewrite'           => ['slug' => 'projects/service-type'],
            'show_admin_column' => true,
        ];
    }
}
