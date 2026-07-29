<?php

namespace Krativ\Helpers;

class Components
{
  protected static array $icons = [
    'arrow-right' => '<svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>',
    'arrow-left'  => '<svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>',
    'diagonal'    => '<span aria-hidden="true">&#8599;</span>',
    'arrow'       => '<span aria-hidden="true">&rarr;</span>',
    'arrow-right-header' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>',
  ];

  protected static array $variants = [
    'primary'       => 'bg-accent text-white hover:bg-accent-hover',
    'secondary'     => 'bg-navy text-white',
    'outline'       => 'border border-line text-primary-dark hover:border-accent hover:text-accent',
    'gradient'      => 'gradient-btn',
    'light'         => 'bg-paper text-ink hover:bg-white',
    'white-outline' => 'border-2 border-white/30 text-white hover:border-white hover:bg-white/10',
    'brand-red'     => 'bg-brand-red text-white hover:bg-red-700',
  ];

  public static function button(array $a = []): void
  {
    echo self::renderButton($a);
  }

  public static function renderButton(array $a): string
  {
    $label    = $a['label'] ?? '';
    $url      = $a['url'] ?? '#';
    $variant  = $a['variant'] ?? 'primary';
    $icon     = $a['icon'] ?? null;
    $icon_html = $a['icon_html'] ?? null;
    $content  = $a['content'] ?? null;
    $class    = $a['class'] ?? '';
    $attrs    = $a['attrs'] ?? [];
    $tag      = (!empty($url) && $url !== '#') ? 'a' : 'button';
    $size     = $a['size'] ?? 'md';

    $sizes = [
      'sm' => 'px-5 py-2 text-sm',
      'md' => 'px-6 py-3 text-sm',
      'lg' => 'px-8 py-4 text-base',
    ];
    $size_class = $sizes[$size] ?? $sizes['md'];

    $base = 'inline-flex items-center gap-2 rounded-full font-semibold transition-all duration-300';
    $variant_class = self::$variants[$variant] ?? self::$variants['primary'];
    $all_classes = trim("$base $size_class $variant_class $class");

    $href = ($tag === 'a') ? ' href="' . esc_url($url) . '"' : '';

    $attr_str = '';
    foreach ($attrs as $key => $val) {
      $attr_str .= ' ' . $key . '="' . esc_attr($val) . '"';
    }

    $html = "<{$tag}{$href} class=\"" . esc_attr($all_classes) . "\"{$attr_str}>";

    if ($content !== null) {
      $html .= $content;
    } else {
      $html .= esc_html($label);
      if ($icon_html) {
        $html .= $icon_html;
      } elseif ($icon && isset(self::$icons[$icon])) {
        $html .= self::$icons[$icon];
      }
    }

    $html .= "</{$tag}>";

    return $html;
  }
}
