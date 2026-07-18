<?php

namespace Krativ\Taxonomies;

abstract class Taxonomy
{
    protected string $slug;
    protected string $singular;
    protected string $plural;
    protected array $postTypes = [];
    protected array $options = [];

    abstract protected function defaultOptions(): array;

    public function register(): void
    {
        $labels = [
            'name'                  => __($this->plural, 'krativ'),
            'singular_name'         => __($this->singular, 'krativ'),
            'search_items'          => sprintf(__('Search %s', 'krativ'), $this->plural),
            'all_items'             => sprintf(__('All %s', 'krativ'), $this->plural),
            'parent_item'           => sprintf(__('Parent %s', 'krativ'), $this->singular),
            'parent_item_colon'     => sprintf(__('Parent %s:', 'krativ'), $this->singular),
            'edit_item'             => sprintf(__('Edit %s', 'krativ'), $this->singular),
            'update_item'           => sprintf(__('Update %s', 'krativ'), $this->singular),
            'add_new_item'          => sprintf(__('Add New %s', 'krativ'), $this->singular),
            'new_item_name'         => sprintf(__('New %s Name', 'krativ'), $this->singular),
            'menu_name'             => __($this->plural, 'krativ'),
        ];

        $args = array_merge($this->defaultOptions(), [
            'labels' => $labels,
        ]);

        register_taxonomy($this->slug, $this->postTypes, $args);
    }
}
