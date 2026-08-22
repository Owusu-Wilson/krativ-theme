<?php

namespace Krativ\Helpers;

/**
 * Single source of truth for TEG's core services.
 *
 * The front page, services archive fallback, and footer fallback previously
 * each hard-coded their own list. This helper keeps them in sync.
 *
 * Titles / descriptions match front-page.php (Jan 2026 editorial list).
 */
class Services
{
    /**
     * Canonical list — 6 services. Order is display order.
     *
     * @return array<int, array{number:string,title:string,description:string}>
     */
    public static function defaults(): array
    {
        return [
            [
                'number'      => '01',
                'title'       => __('LGS Trusses & Building Systems', 'krativ'),
                'description' => __('Design, manufacture and installation of light gauge steel structures for residential, commercial and industrial buildings.', 'krativ'),
            ],
            [
                'number'      => '02',
                'title'       => __('BlueScope® Roofing Supply & Installation', 'krativ'),
                'description' => __('Premium roofing sheets, standing seam systems, and waterproofing solutions engineered for Ghana\'s climate.', 'krativ'),
            ],
            [
                'number'      => '03',
                'title'       => __('GIS, Drone Surveying & Geospatial Intelligence', 'krativ'),
                'description' => __('Topographical surveys, terrain modelling, digital mapping, and engineering survey support using drone technology.', 'krativ'),
            ],
            [
                'number'      => '04',
                'title'       => __('BIM & Digital Design Solutions', 'krativ'),
                'description' => __('Architectural design, structural engineering, 3D visualisation, construction documentation, and shop drawings.', 'krativ'),
            ],
            [
                'number'      => '05',
                'title'       => __('Hiteknova Machinery & Software', 'krativ'),
                'description' => __('Authorised representative for Hiteknova roll forming machines, CNC equipment, and BuildiPro BIM design software.', 'krativ'),
            ],
            [
                'number'      => '06',
                'title'       => __('Turnkey Design–Build Construction', 'krativ'),
                'description' => __('End-to-end residential, commercial, industrial, and institutional building projects from concept to completion.', 'krativ'),
            ],
        ];
    }

    /**
     * For front-page.php: [number, title, description] numeric arrays.
     *
     * @return array<int, array{0:string,1:string,2:string}>
     */
    public static function forFrontPage(): array
    {
        return array_map(
            fn (array $s) => [$s['number'], $s['title'], $s['description']],
            self::defaults()
        );
    }

    /**
     * For archive-service.php fallback: [title, description] pairs.
     *
     * @return array<int, array{0:string,1:string}>
     */
    public static function forArchiveFallback(): array
    {
        return array_map(
            fn (array $s) => [$s['title'], $s['description']],
            self::defaults()
        );
    }

    /**
     * For footer.php fallback: [{label, url}, …].
     *
     * @return array<int, array{label:string,url:string}>
     */
    public static function forFooterFallback(): array
    {
        return array_map(
            fn (array $s) => ['label' => $s['title'], 'url' => home_url('/services')],
            self::defaults()
        );
    }
}
