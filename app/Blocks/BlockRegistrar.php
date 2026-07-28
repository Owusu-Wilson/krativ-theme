<?php

namespace Krativ\Blocks;

class BlockRegistrar
{
    protected static array $blocks = [
        'hero' => [
            'title'       => 'Hero',
            'description' => 'Full-width hero section with heading, description, buttons, and background.',
        ],
        'hero-carousel' => [
            'title'       => 'Hero Carousel',
            'description' => 'Full-width hero with a crossfading carousel of image slides, each with its own heading, text, and button.',
        ],
        'statistics' => [
            'title'       => 'Statistics',
            'description' => 'Display statistical data with numbers, labels, and icons.',
        ],
        'services-grid' => [
            'title'       => 'Services Grid',
            'description' => 'Grid layout showcasing services with optional section heading.',
        ],
        'projects-showcase' => [
            'title'       => 'Projects Showcase',
            'description' => 'Showcase projects with category filtering and multiple layout options.',
        ],
        'testimonials' => [
            'title'       => 'Testimonials',
            'description' => 'Client testimonial carousel or grid.',
        ],
        'cta-banner' => [
            'title'       => 'CTA Banner',
            'description' => 'Call-to-action banner with heading, description, and button.',
        ],
        'process-timeline' => [
            'title'       => 'Process Timeline',
            'description' => 'Vertical timeline showing process steps.',
        ],
        'gallery' => [
            'title'       => 'Gallery',
            'description' => 'Image gallery with lightbox support.',
        ],
        'faq-accordion' => [
            'title'       => 'FAQ Accordion',
            'description' => 'Expandable FAQ accordion block.',
        ],
    ];

    public static function registerAll(): void
    {
        if (!function_exists('acf_register_block_type')) {
            return;
        }

        foreach (static::$blocks as $slug => $config) {
            acf_register_block_type([
                'name'            => $slug,
                'title'           => $config['title'],
                'description'     => $config['description'],
                'render_callback' => function ($block, $content = '', $is_preview = false) use ($slug) {
                    $context = [
                        'block'      => $block,
                        'content'    => $content,
                        'is_preview' => $is_preview,
                        'fields'     => get_fields(),
                    ];

                    get_template_part("blocks/{$slug}/render", null, $context);
                },
                'category'        => 'krativ',
                'icon'            => self::getIcon($slug),
                'keywords'        => [$slug, 'krativ'],
                'supports'        => [
                    'align'  => ['wide', 'full'],
                    'anchor' => true,
                    'mode'   => true,
                    'jsx'    => true,
                ],
            ]);
        }
    }

    protected static function getIcon(string $slug): string
    {
        $icons = [
            'hero'              => 'cover-image',
            'hero-carousel'     => 'images-alt2',
            'statistics'        => 'chart-bar',
            'services-grid'     => 'grid-view',
            'projects-showcase' => 'portfolio',
            'testimonials'      => 'testimonial',
            'cta-banner'        => 'megaphone',
            'process-timeline'  => 'excerpt-view',
            'gallery'           => 'images-alt2',
            'faq-accordion'     => 'list-view',
        ];

        return $icons[$slug] ?? 'block-default';
    }
}
