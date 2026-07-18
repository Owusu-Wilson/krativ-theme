<?php

namespace Krativ\Setup;

class BlockCategoryRegistrar
{
    public static function register(array $categories): array
    {
        return array_merge([
            [
                'slug'  => 'krativ',
                'title' => __('Krativ Blocks', 'krativ'),
            ],
        ], $categories);
    }
}
