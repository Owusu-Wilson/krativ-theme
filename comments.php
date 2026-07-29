<?php if (post_password_required()) return; ?>

<div id="comments" class="mx-auto max-w-container-narrow px-4 py-section">
  <?php if (have_comments()): ?>
    <h2 class="text-2xl font-bold text-brand-charcoal">
      <?php
      printf(
        _n('One comment', '%1$s comments', get_comments_number(), 'krativ'),
        number_format_i18n(get_comments_number())
      );
      ?>
    </h2>

    <ol class="mt-8 space-y-6">
      <?php
      wp_list_comments([
        'style'       => 'ol',
        'short_ping'  => true,
        'avatar_size' => 60,
      ]);
      ?>
    </ol>

    <?php if (get_comment_pages_count() > 1 && get_option('page_comments')): ?>
      <nav class="mt-8 flex justify-between">
        <div class="text-sm font-medium text-brand-red"><?php previous_comments_link(__('Older Comments', 'krativ')); ?></div>
        <div class="text-sm font-medium text-brand-red"><?php next_comments_link(__('Newer Comments', 'krativ')); ?></div>
      </nav>
    <?php endif; ?>
  <?php endif; ?>

  <?php if (!comments_open() && get_comments_number()): ?>
    <p class="mt-8 text-brand-charcoal/60"><?php _e('Comments are closed.', 'krativ'); ?></p>
  <?php endif; ?>

  <?php comment_form([
    'class_submit' => 'inline-flex items-center gap-2 rounded-full bg-brand-red px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-red-700 cursor-pointer',
  ]); ?>
</div>
