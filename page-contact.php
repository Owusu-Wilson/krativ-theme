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

$address      = get_field('address', 'option');
$phone        = get_field('phone', 'option');
$phone2       = get_field('phone_secondary', 'option');
$email        = get_field('email', 'option');
$map_embed    = get_field('map_embed', 'option');
$social_links = get_field('social_links', 'option');

get_template_part('template-parts/page-hero', null, [
  'eyebrow'  => __('', 'krativ'),
  'title'    => __('Contact Us', 'krativ'),
  'subtitle' => __('We are always ready to help you and answer your questions', 'krativ'),
  'image'    => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2000&q=80',
]);
?>

<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-24 md:px-8 md:py-32">
    <div class="grid gap-16 lg:grid-cols-[1fr_1.4fr]">

      <!-- Details - Left Column -->
      <div>
        <p class="text-6xl font-extrabold leading-none tracking-tight md:text-6xl"
           style="-webkit-text-stroke: 2px var(--color-accent); color: transparent;">
            <?php _e('Make an enquiry', 'krativ'); ?>
        </p>
        
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-8">
          <?php if ($phone || $phone2): ?>
          <div>
            <h3 class="flex items-center gap-2 text-sm font-semibold text-primary-dark">
              <svg class="h-5 w-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
              <?php _e('Call Center', 'krativ'); ?>
            </h3>
            <div class="mt-2 space-y-1">
              <?php if ($phone): ?><p class="text-ink text-lg"><?= esc_html($phone) ?></p><?php endif; ?>
              <?php if ($phone2): ?><p class="text-ink text-lg"><?= esc_html($phone2) ?></p><?php endif; ?>
            </div>
          </div>
          <?php endif; ?>

          <?php if ($email): ?>
          <div>
            <h3 class="flex items-center gap-2 text-sm font-semibold text-primary-dark">
              <svg class="h-5 w-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
              <?php _e('Email', 'krativ'); ?>
            </h3>
            <p class="mt-2 text-ink text-lg"><?= esc_html($email) ?></p>
          </div>
          <?php endif; ?>

          <?php if ($address): ?>
          <div>
            <h3 class="flex items-center gap-2 text-sm font-semibold text-primary-dark">
              <svg class="h-5 w-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              <?php _e('Our Location', 'krativ'); ?>
            </h3>
            <div class="mt-2 text-ink text-lg"><?= wp_kses_post($address) ?></div>
          </div>
          <?php endif; ?>

          <?php if (!empty($social_links)): ?>
          <div>
            <h3 class="flex items-center gap-2 text-sm font-semibold text-primary-dark">
              <svg class="h-5 w-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
              </svg>
              <?php _e('Social network', 'krativ'); ?>
            </h3>
            <div class="mt-2 flex items-center gap-6">
              <?php foreach ($social_links as $link): ?>
                <a href="<?= esc_url($link['url']) ?>"
                   class="text-ink transition-colors hover:text-accent"
                   target="_blank" rel="noopener noreferrer"
                   aria-label="<?= esc_attr($link['network']) ?>">
                  <?php 
                  // Improved social icons with nicer SVG icons
                  $network = strtolower($link['network']);
                  $icon = '';
                  
                  switch($network) {
                    case 'facebook':
                      $icon = '<svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>';
                      break;
                    case 'twitter':
                    case 'x':
                      $icon = '<svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>';
                      break;
                    case 'linkedin':
                      $icon = '<svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>';
                      break;
                    case 'instagram':
                      $icon = '<svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>';
                      break;
                    case 'youtube':
                      $icon = '<svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>';
                      break;
                    case 'whatsapp':
                      $icon = '<svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-1.102-.982-1.846-2.194-2.062-2.564-.216-.37-.023-.57.163-.754.164-.165.371-.428.556-.642.185-.214.247-.36.37-.601.124-.24.062-.452-.031-.636-.094-.184-.67-1.618-.918-2.216-.242-.582-.487-.502-.67-.511-.173-.008-.371-.01-.57-.01-.199 0-.521.074-.794.372-.273.297-1.045 1.02-1.045 2.49s1.07 2.888 1.22 3.088c.149.2 2.11 3.22 5.11 4.52.714.31 1.27.495 1.704.634.714.226 1.363.194 1.875.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.273-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
                      break;
                    default:
                      $icon = '<svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12c0-5.523-4.477-10-10-10z"/></svg>';
                  }
                  
                  echo $icon;
                  ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Form - Right Column -->
      <div class="lg:pl-16 bg-accent/5 px-5 py-10 md:px-8 md:py-16">
        <h2 class="text-2xl font-bold text-primary-dark"><?php _e('Get in Touch', 'krativ'); ?></h2>
        <p class="mt-2 text-muted"><?php _e('Define your goals and identify areas where AI can add value to your business', 'krativ'); ?></p>

        <?php if ($sent === true): ?>
          <div class="mt-6 rounded-sm border border-accent/40 bg-accent/10 px-5 py-4 text-sm text-ink">
            <?php _e('Thanks — your message is on its way. We&rsquo;ll be in touch shortly.', 'krativ'); ?>
          </div>
        <?php elseif ($sent === false): ?>
          <div class="mt-6 rounded-sm border border-ink/20 bg-ink/5 px-5 py-4 text-sm text-ink">
            <?php _e('Something didn&rsquo;t go through. Check the fields and try again.', 'krativ'); ?>
          </div>
        <?php endif; ?>

        <form method="post" class="mt-8 space-y-5">
          <?php wp_nonce_field('krativ_contact', 'krativ_contact_nonce'); ?>
          
          <div>
            <label class="block">
              <span class="text-sm font-medium text-muted"><?php _e('Full name', 'krativ'); ?></span>
              <input type="text" name="name" required
                     class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink">
            </label>
          </div>
          
          <div>
            <label class="block">
              <span class="text-sm font-medium text-muted"><?php _e('Email', 'krativ'); ?></span>
              <input type="email" name="email" required
                     class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink">
            </label>
          </div>
          
          <div>
            <label class="block">
              <span class="text-sm font-medium text-muted"><?php _e('Subject', 'krativ'); ?></span>
              <input type="text" name="subject"
                     class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink">
            </label>
          </div>
          
          <div>
            <label class="block">
              <span class="text-sm font-medium text-muted"><?php _e('Message', 'krativ'); ?></span>
              <textarea name="message" rows="5" required
                        class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink"></textarea>
            </label>
          </div>
          
          <?php \Krativ\Helpers\Components::button([
            'label' => __('Send a message', 'krativ'),
            'variant' => 'primary',
            'icon' => 'diagonal',
          ]); ?>
        </form>
      </div>

    </div>

    <!-- Map - Now below the two-column layout -->
    <?php if ($map_embed): ?>
      <div class="mt-20 overflow-hidden rounded-sm border border-line [&_iframe]:block [&_iframe]:h-[250px] [&_iframe]:w-full md:[&_iframe]:h-[500px]">
        <?= $map_embed ?>
      </div>
    <?php endif; ?>

  </div>
</section>

<?php get_footer(); ?>