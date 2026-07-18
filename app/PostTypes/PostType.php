<?php

namespace Krativ\PostTypes;

abstract class PostType
{
    protected string $slug;
    protected string $singular;
    protected string $plural;
    protected array $options = [];

    abstract protected function defaultOptions(): array;

    public function register(): void
    {
        $labels = [
            'name'                  => __($this->plural, 'krativ'),
            'singular_name'         => __($this->singular, 'krativ'),
            'add_new'               => __('Add New', 'krativ'),
            'add_new_item'          => sprintf(__('Add New %s', 'krativ'), $this->singular),
            'edit_item'             => sprintf(__('Edit %s', 'krativ'), $this->singular),
            'new_item'              => sprintf(__('New %s', 'krativ'), $this->singular),
            'view_item'             => sprintf(__('View %s', 'krativ'), $this->singular),
            'search_items'          => sprintf(__('Search %s', 'krativ'), $this->plural),
            'not_found'             => sprintf(__('No %s found', 'krativ'), $this->plural),
            'not_found_in_trash'    => sprintf(__('No %s found in Trash', 'krativ'), $this->plural),
            'all_items'             => sprintf(__('All %s', 'krativ'), $this->plural),
            'menu_name'             => __($this->plural, 'krativ'),
        ];

        $args = array_merge($this->defaultOptions(), [
            'labels' => $labels,
        ]);

        register_post_type($this->slug, $args);
    }
}
