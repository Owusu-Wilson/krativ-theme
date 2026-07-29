<?php

namespace Krativ\Walkers;

/**
 * Mobile accordion walker for the primary navigation drawer.
 *
 * Depth behaviour:
 *   0  — Top-level item. Items with children get an Alpine-driven accordion toggle.
 *   1  — First sub-level: shown/hidden by the accordion.
 *   2  — Second sub-level: indented under the depth-1 item.
 */
class MobileMenuWalker extends \Walker_Nav_Menu
{
    /** Incrementing ID so each accordion group is unique. */
    private int $accordionId = 0;

    // -------------------------------------------------------------------------
    // Sub-level opening tag
    // -------------------------------------------------------------------------

    public function start_lvl(&$output, $depth = 0, $args = null): void
    {
        if ($depth === 0) {
            $output .= '<ul x-show="open" x-cloak x-collapse class="mt-1 space-y-1 pl-4">';
        } else {
            $output .= '<ul class="mt-1 space-y-1 pl-4">';
        }
    }

    // -------------------------------------------------------------------------
    // Sub-level closing tag
    // -------------------------------------------------------------------------

    public function end_lvl(&$output, $depth = 0, $args = null): void
    {
        $output .= '</ul>';
    }

    // -------------------------------------------------------------------------
    // Item opening tag
    // -------------------------------------------------------------------------

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0): void
    {
        $classes      = empty($item->classes) ? [] : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        $is_current   = in_array('current-menu-item', $classes) || in_array('current-menu-ancestor', $classes);

        if ($depth === 0 && $has_children) {
            $this->accordionId++;
            $output .= sprintf('<li x-data="{ open: %s }">', $is_current ? 'true' : 'false');

            // Row with label + chevron toggle
            $output .= '<div class="flex items-center justify-between">';

            // The label links to the item URL if it has one, otherwise is non-clickable
            $link_class = 'flex-1 py-3 font-medium transition-colors ' . ($is_current ? 'text-accent-cyan' : 'text-primary-dark hover:text-accent-cyan');
            $output    .= sprintf(
                '<a href="%s" class="%s"%s>%s</a>',
                esc_url($item->url !== '#' ? $item->url : 'javascript:void(0)'),
                esc_attr($link_class),
                $is_current ? ' aria-current="page"' : '',
                esc_html(apply_filters('the_title', $item->title, $item->ID))
            );

            // Chevron toggle button
            $output .= '<button @click="open = !open" class="flex h-10 w-10 items-center justify-center text-primary-dark/60 hover:text-primary-dark" aria-label="' . esc_attr__('Expand submenu', 'krativ') . '" :aria-expanded="open.toString()">';
            $output .= '<svg class="h-4 w-4 transition-transform duration-200" :class="{ \'rotate-180\': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>';
            $output .= '</button>';
            $output .= '</div>';
        } else {
            $output .= '<li>';

            $link_class = $depth === 0
                ? 'block py-3 font-medium transition-colors ' . ($is_current ? 'text-accent-cyan' : 'text-primary-dark hover:text-accent-cyan')
                : 'flex items-center gap-2 rounded-lg px-3 py-2 text-sm transition-colors ' . ($is_current ? 'bg-brand-light-gray text-primary-dark font-medium' : 'text-brand-charcoal/70 hover:bg-brand-light-gray hover:text-primary-dark');

            $atts = [
                'href'  => esc_url($item->url),
                'class' => $link_class,
            ];

            if ($is_current) {
                $atts['aria-current'] = 'page';
            }

            $attrs_html = '';
            foreach ($atts as $key => $value) {
                $attrs_html .= sprintf(' %s="%s"', esc_attr($key), esc_attr($value));
            }

            $output .= sprintf(
                '<a%s>%s</a>',
                $attrs_html,
                esc_html(apply_filters('the_title', $item->title, $item->ID))
            );
        }
    }

    // -------------------------------------------------------------------------
    // Item closing tag
    // -------------------------------------------------------------------------

    public function end_el(&$output, $item, $depth = 0, $args = null): void
    {
        $output .= '</li>';
    }
}
