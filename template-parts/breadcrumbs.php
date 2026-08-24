<?php
/**
 * Breadcrumb pill component.
 * Args: crumb (string, short label for the current page),
 *       breadcrumbs (array of ['label','url'] to fully override).
 */

// Short label for the current breadcrumb — never the long descriptive title.
$crumb = $args['crumb'] ?? '';
if ($crumb === '') {
  if (is_post_type_archive()) {
    $obj   = get_queried_object();
    $crumb = $obj->labels->name ?? post_type_archive_title('', false);
  } elseif (is_singular() || is_page()) {
    $crumb = get_the_title();
  } else {
    $crumb = $args['title'] ?? '';
  }
}
$breadcrumbs = $args['breadcrumbs'] ?? [
  ['label' => __('Home', 'krativ'), 'url' => home_url('/')],
  ['label' => $crumb],
];
?>
<?php if (!empty($breadcrumbs)): ?>
  <nav class="flex shrink-0 items-center gap-2 whitespace-nowrap rounded-sm bg-white/10 px-6 py-3 text-sm text-white/80 backdrop-blur-sm" aria-label="<?php esc_attr_e('Breadcrumb', 'krativ'); ?>" data-aos="fade-left">
    <?php foreach ($breadcrumbs as $i => $crumb):
      $is_last = $i === count($breadcrumbs) - 1; ?>
      <?php if (!empty($crumb['url']) && !$is_last): ?>
        <a href="<?= esc_url($crumb['url']) ?>" class="transition-colors hover:text-white"><?= esc_html($crumb['label']) ?></a>
      <?php else: ?>
        <span class="font-medium text-white"><?= esc_html($crumb['label']) ?></span>
      <?php endif; ?>
      <?php if (!$is_last): ?>
        <span class="text-white/40" aria-hidden="true">/</span>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
<?php endif; ?>
