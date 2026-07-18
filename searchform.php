<form role="search" method="get" action="<?= esc_url(home_url('/')); ?>" class="flex gap-3">
  <label class="sr-only" for="s"><?php _e('Search for:', 'krativ'); ?></label>
  <input type="search"
         id="s"
         name="s"
         value="<?= get_search_query(); ?>"
         placeholder="<?php esc_attr_e('Search...', 'krativ'); ?>"
         class="flex-1 rounded-lg border border-brand-medium-gray bg-white px-4 py-3 text-brand-charcoal outline-none transition-colors focus:border-brand-red" />
  <button type="submit"
          class="rounded-lg bg-brand-red px-6 py-3 font-semibold text-white transition-colors hover:bg-red-700">
    <?php _e('Search', 'krativ'); ?>
  </button>
</form>
