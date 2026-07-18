<?php

namespace Krativ\Walkers;

class PrimaryMenuWalker extends \Walker_Nav_Menu
{
    public function start_lvl(&$output, $depth = 0, $args = null): void
    {
        if ($depth === 0) {
            $output .= '<ul class="absolute left-0 top-full z-50 mt-2 min-w-[220px] rounded-xl bg-white p-2 shadow-popover opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">';
        } else {
            $output .= '<ul class="pl-4 mt-2 space-y-1">';
        }
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0): void
    {
        $classes = empty($item->classes) ? [] : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        $is_current = in_array('current-menu-item', $classes);

        $li_class = $depth === 0 ? 'relative group' : '';

        $output .= sprintf(
            '<li class="%s">',
            esc_attr($li_class)
        );

        $atts = [
            'href'  => esc_url($item->url),
            'class' => $depth === 0
                ? 'flex items-center gap-1 py-2 text-sm font-medium text-brand-charcoal/70 transition-colors hover:text-brand-navy'
                : 'block rounded-lg px-4 py-2.5 text-sm text-brand-charcoal/70 transition-colors hover:bg-brand-light-gray hover:text-brand-navy',
        ];

        if ($is_current) {
            $atts['class'] .= ' text-brand-navy font-semibold';
        }

        if ($has_children && $depth === 0) {
            $atts['class'] .= ' cursor-default';
        }

        $attributes = '';
        foreach ($atts as $attr => $value) {
            $attributes .= sprintf(' %s="%s"', $attr, esc_attr($value));
        }

        $title = apply_filters('the_title', $item->title, $item->ID);

        $output .= sprintf('<a%s>%s', $attributes, $title);

        if ($has_children && $depth === 0) {
            $output .= '<svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>';
        }

        $output .= '</a>';
    }

    public function end_el(&$output, $item, $depth = 0, $args = null): void
    {
        $output .= '</li>';
    }

    public function end_lvl(&$output, $depth = 0, $args = null): void
    {
        $output .= '</ul>';
    }
}
