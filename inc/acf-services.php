<?php
/**
 * ACF Field Group: Service Details
 *
 * Attached to the `service` custom post type.
 * Registered via PHP so it is version-controlled and fails gracefully
 * when ACF is not active.
 *
 * @package Krativ
 */

add_action('acf/init', function () {
    if (! function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key'      => 'group_service_details',
        'title'    => 'Service Details',
        'fields'   => [
            [
                'key'           => 'field_service_icon',
                'label'         => 'Icon',
                'name'          => 'icon',
                'type'          => 'image',
                'instructions'  => 'Small SVG/icon badge shown on service cards and the archive page.',
                'required'      => 0,
                'return_format' => 'id',
                'preview_size'  => 'thumbnail',
                'library'       => 'all',
                'mime_types'    => 'jpg,jpeg,png,svg,webp',
            ],
            [
                'key'          => 'field_service_short_description',
                'label'        => 'Short Description',
                'name'         => 'short_description',
                'type'         => 'textarea',
                'instructions' => 'Teaser text for homepage cards and the services archive/alternating sections. Keep it to 1–2 sentences. Falls back to get_the_excerpt() if empty.',
                'required'     => 0,
                'rows'         => 3,
                'new_lines'    => '',
            ],
            [
                'key'          => 'field_service_number',
                'label'        => 'Number Override',
                'name'         => 'number',
                'type'         => 'text',
                'instructions' => 'Optional manual override for the "01, 02…" badge (e.g. if a service is removed and numbering needs to stay fixed). If empty, templates auto-generate the number from loop position.',
                'required'     => 0,
                'placeholder'  => 'e.g. 01',
            ],
            [
                'key'          => 'field_service_description',
                'label'        => 'Description',
                'name'         => 'description',
                'type'         => 'wysiwyg',
                'instructions' => 'Main service description displayed prominently on the single service page. Falls back to post content if empty.',
                'required'     => 0,
                'media_upload' => 1,
                'tabs'         => 'visual',
                'toolbar'      => 'basic',
            ],
            [
                'key'           => 'field_service_benefits',
                'label'         => 'Key Benefits',
                'name'          => 'benefits',
                'type'          => 'repeater',
                'instructions'  => 'Bullet list of benefits shown in the sidebar on the single service page.',
                'required'      => 0,
                'layout'        => 'table',
                'button_label'  => 'Add Benefit',
                'sub_fields'    => [
                    [
                        'key'   => 'field_service_benefit',
                        'label' => 'Benefit',
                        'name'  => 'benefit',
                        'type'  => 'text',
                        'required' => 1,
                    ],
                ],
            ],
            [
                'key'           => 'field_service_gallery',
                'label'         => 'Gallery',
                'name'          => 'gallery',
                'type'          => 'gallery',
                'instructions'  => 'Optional additional images shown on the single service page below the main content.',
                'required'      => 0,
                'return_format' => 'id',
                'preview_size'  => 'medium',
                'library'       => 'all',
                'min'           => 0,
                'max'           => 0,
                'mime_types'    => '',
            ],
            [
                'key'               => 'field_service_related_projects',
                'label'             => 'Related Projects',
                'name'              => 'related_projects',
                'type'              => 'relationship',
                'instructions'      => 'Optional. Link this service to relevant past work (filters to the project post type).',
                'required'          => 0,
                'post_type'         => ['project'],
                'taxonomy'          => [],
                'filters'           => ['search', 'post_type', 'taxonomy'],
                'elements'          => ['featured_image'],
                'return_format'     => 'object',
                'min'               => 0,
                'max'               => 0,
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'service',
                ],
            ],
        ],
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen'        => '',
        'active'                => true,
        'description'           => '',
        'show_in_rest'          => 0,
    ]);
});
