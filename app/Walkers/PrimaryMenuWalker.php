<?php

namespace Krativ\Walkers;

/**
 * Dropdown walker for the primary navigation.
 *
 * Depth behaviour:
 *   0  — Top-level nav item. Items with children become a dropdown trigger.
 *   1  — Child link listed vertically in the dropdown panel.
 *   2  — Nested child link indented under a depth-1 item.
 *
 * Items with no children at depth 0 render as plain links.
 */
class PrimaryMenuWalker extends \Walker_Nav_Menu
{
    // -------------------------------------------------------------------------
    // Sub-level opening tag
    // -------------------------------------------------------------------------

    public function start_lvl(&$output, $depth = 0, $args = null): void
    {
        if ($depth === 0) {
            // Dropdown panel — positioned below the trigger item
            $output .= '<div class="dropdown-panel absolute left-0 top-full z-50 min-w-[220px] pt-2 opacity-0 invisible pointer-events-none group-hover/item:opacity-100 group-hover/item:visible group-hover/item:pointer-events-auto transition-all duration-200 ease-out">';
            $output .= '<ul class="flex flex-col bg-white py-2 shadow-elevated ring-1 ring-black/5">';
        } elseif ($depth === 1) {
            // Nested sub-links
            $output .= '<ul class="ml-3 mt-1 flex flex-col border-l border-line pl-3">';
        } else {
            $output .= '<ul class="ml-3 mt-1 flex flex-col border-l border-line pl-3">';
        }
    }

    // -------------------------------------------------------------------------
    // Sub-level closing tag
    // -------------------------------------------------------------------------

    public function end_lvl(&$output, $depth = 0, $args = null): void
    {
        if ($depth === 0) {
            $output .= '</ul></div>';
        } else {
            $output .= '</ul>';
        }
    }

    // -------------------------------------------------------------------------
    // Item opening tag
    // -------------------------------------------------------------------------

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0): void
    {
        $classes      = empty($item->classes) ? [] : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        $is_current   = in_array('current-menu-item', $classes) || in_array('current-menu-ancestor', $classes);

        if ($depth === 0) {
            // Top-level item — relative so the dropdown panel anchors to it
            $output .= '<li class="relative group/item flex items-stretch">';

            $link_class  = 'flex items-center gap-1.5 py-2 text-base font-medium transition-colors duration-150 ';
            $link_class .= $is_current
                ? 'text-accent'
                : 'text-primary-dark hover:text-accent';

            if ($has_children) {
                $link_class .= ' cursor-default select-none';
            }

            $atts = [
                'href'  => $has_children ? '#' : esc_url($item->url),
                'class' => $link_class,
            ];

            if ($is_current && !$has_children) {
                $atts['aria-current'] = 'page';
            }

            if ($has_children) {
                $atts['aria-haspopup'] = 'true';
                $atts['aria-expanded'] = 'false';
                $atts['onclick']       = 'return false;';
            }

            $output .= sprintf('<a%s>', $this->buildAttrs($atts));
            $output .= esc_html(apply_filters('the_title', $item->title, $item->ID));

            if ($has_children) {
                $output .= '<svg class="h-3.5 w-3.5 shrink-0 transition-transform duration-200 group-hover/item:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>';
            }

            $output .= '</a>';
        } else {
            // Depth 1+ — dropdown item
            $output .= '<li>';

            $link_class  = 'flex items-center gap-2 px-4 py-2 text-sm text-ink/75 transition-colors hover:bg-paper-soft hover:text-primary-dark';
            $link_class .= $is_current ? ' bg-paper-soft text-primary-dark font-medium' : '';

            $atts = [
                'href'  => esc_url($item->url),
                'class' => $link_class,
            ];

            if ($is_current) {
                $atts['aria-current'] = 'page';
            }

            $output .= sprintf('<a%s>%s</a>', $this->buildAttrs($atts), esc_html(apply_filters('the_title', $item->title, $item->ID)));
        }
    }

    // -------------------------------------------------------------------------
    // Item closing tag
    // -------------------------------------------------------------------------

    public function end_el(&$output, $item, $depth = 0, $args = null): void
    {
        $output .= '</li>';
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function buildAttrs(array $atts): string
    {
        $html = '';
        foreach ($atts as $key => $value) {
            $html .= sprintf(' %s="%s"', esc_attr($key), esc_attr($value));
        }
        return $html;
    }
}
