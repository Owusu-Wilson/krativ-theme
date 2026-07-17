<?php
/**
 * Contact page (slug "contact"). Renders ACF Site Settings contact details plus a
 * self-processing form that emails the site (or ACF) address via wp_mail.
 */
get_header();

$sent = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['krativ_contact_nonce'])
    && wp_verify_nonce($_POST['krativ_contact_nonce'], 'krativ_contact')) {

    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $subject = sanitize_text_field($_POST['subject'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if ($name && is_email($email) && $message) {
        $to   = get_field('email', 'option') ?: get_option('admin_email');
        $body = "Name: {$name}\nEmail: {$email}\n\n{$message}";
        $sent = wp_mail(
            $to,
            '[' . get_bloginfo('name') . '] ' . ($subject ?: 'New enquiry'),
            $body,
            ['Reply-To: ' . $name . ' <' . $email . '>']
        );
    } else {
        $sent = false;
    }
}

$address   = get_field('address', 'option');
$phone     = get_field('phone', 'option');
$email     = get_field('email', 'option');
$map_embed = get_field('map_embed', 'option');

get_template_part('template-parts/page-hero', null, [
  'eyebrow'  => __('Contact', 'krativ'),
  'title'    => __('Let&rsquo;s talk about your project', 'krativ'),
  'subtitle' => __('Tell us about your build and goals. Our team will get back to you within two business days.', 'krativ'),
  'image'    => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2000&q=80',
]);
?>

<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="grid gap-16 lg:grid-cols-[1fr_1.4fr]">

      <!-- Details -->
      <div>
        <p class="font-mono text-[11px] uppercase tracking-[0.25em] text-accent"><?php _e('Reach Us', 'krativ'); ?></p>
        <?php
        $c_address = $address ?: __('Accra, Ghana', 'krativ');
        $c_email   = $email ?: 'info@tegghana.com';
        $c_phone   = $phone ?: '+233 54 509 5099';
        ?>
        <dl class="mt-8 space-y-8">
          <div class="border-t border-line pt-5">
            <dt class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php _e('Address', 'krativ'); ?></dt>
            <dd class="mt-2 text-ink"><?= wp_kses_post($c_address) ?></dd>
          </div>
          <div class="border-t border-line pt-5">
            <dt class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php _e('Phone', 'krativ'); ?></dt>
            <dd class="mt-2 text-ink"><a class="hover:text-accent" href="tel:<?= esc_attr(preg_replace('/[^\d+]/', '', $c_phone)) ?>"><?= esc_html($c_phone) ?></a></dd>
          </div>
          <div class="border-t border-line pt-5">
            <dt class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php _e('Email', 'krativ'); ?></dt>
            <dd class="mt-2 text-ink"><a class="hover:text-accent" href="mailto:<?= esc_attr(antispambot($c_email)) ?>"><?= esc_html(antispambot($c_email)) ?></a></dd>
          </div>
        </dl>

        <?php if ($map_embed): ?>
          <div class="mt-10 overflow-hidden rounded-sm border border-line [&_iframe]:block [&_iframe]:h-64 [&_iframe]:w-full">
            <?= $map_embed ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Form -->
      <div class="rounded-sm border border-line bg-paper-soft p-8 md:p-10">
        <?php if ($sent === true): ?>
          <div class="mb-6 rounded-sm border border-accent/40 bg-accent/10 px-5 py-4 text-sm text-ink">
            <?php _e('Thanks — your message is on its way. We&rsquo;ll be in touch shortly.', 'krativ'); ?>
          </div>
        <?php elseif ($sent === false): ?>
          <div class="mb-6 rounded-sm border border-ink/20 bg-ink/5 px-5 py-4 text-sm text-ink">
            <?php _e('Something didn&rsquo;t go through. Check the fields and try again.', 'krativ'); ?>
          </div>
        <?php endif; ?>

        <form method="post" class="space-y-6">
          <?php wp_nonce_field('krativ_contact', 'krativ_contact_nonce'); ?>
          <div class="grid gap-6 sm:grid-cols-2">
            <label class="block">
              <span class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php _e('Name', 'krativ'); ?></span>
              <input type="text" name="name" required
                     class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink">
            </label>
            <label class="block">
              <span class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php _e('Email', 'krativ'); ?></span>
              <input type="email" name="email" required
                     class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink">
            </label>
          </div>
          <label class="block">
            <span class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php _e('Subject', 'krativ'); ?></span>
            <input type="text" name="subject"
                   class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink">
          </label>
          <label class="block">
            <span class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php _e('Message', 'krativ'); ?></span>
            <textarea name="message" rows="5" required
                      class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink"></textarea>
          </label>
          <button type="submit"
                  class="inline-flex items-center gap-2 rounded-md bg-accent px-7 py-4 font-mono text-[11px] uppercase tracking-[0.2em] text-white transition-colors hover:bg-accent-hover">
            <?php _e('Send Message', 'krativ'); ?><span aria-hidden="true">&#8599;</span>
          </button>
        </form>
      </div>

    </div>
  </div>
</section>

<?php get_footer(); ?>
