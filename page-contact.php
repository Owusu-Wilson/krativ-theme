<?php
/**
 * Contact page (slug "contact"). Renders ACF Site Settings contact details plus a
 * self-processing form that emails the recipients via wp_mail and records every
 * submission for Krativ → Messages.
 */

// The form posts back to this URL — never let caches serve a stale page/nonce.
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    nocache_headers();
}

wp_enqueue_script('krativ-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', [], null, ['strategy' => 'defer', 'in_footer' => true]);

get_header();

$done      = false; // valid submission recorded
$error     = null;  // 'expired' | 'fields' | 'verification'
$attempted = false;
$values = [];
foreach (['contact_name', 'contact_email', 'subject', 'message'] as $field) {
    $values[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? wp_unslash($_POST[$field]) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['krativ_contact_nonce'])) {
    $attempted = true;

    if (!is_string($_POST['krativ_contact_nonce']) || !wp_verify_nonce(wp_unslash($_POST['krativ_contact_nonce']), 'krativ_contact')) {
        $error = 'expired';
    } else {
        // NOTE: field names avoid WP-reserved query vars ("name" would hijack routing).
        $name    = sanitize_text_field($values['contact_name']);
        $email   = sanitize_email($values['contact_email']);
        $subject = sanitize_text_field($values['subject']);
        $message = sanitize_textarea_field($values['message']);

    if (!$name || !is_email($email) || !$message) {
        $error = 'fields';
    } elseif (!\Krativ\Setup\Turnstile::verify(wp_unslash($_POST['cf-turnstile-response'] ?? ''))) {
        $error = 'verification';
    } else {
        $to   = \Krativ\Setup\ContactMessages::recipients();

        // Branded HTML notification.
        $received = wp_date(get_option('date_format') . ' \a\t ' . get_option('time_format'));
        $details  = \Krativ\Setup\ContactMessages::detailTable([
            [\__('Name', 'krativ'),    esc_html($name)],
            [\__('Email', 'krativ'),   '<a href="mailto:' . esc_attr($email) . '" style="color:#a3211c;">' . esc_html($email) . '</a>'],
            [\__('Subject', 'krativ'), esc_html($subject !== '' ? $subject : __('(none)', 'krativ'))],
            [\__('Received', 'krativ'), esc_html($received)],
        ]);
        $html = \Krativ\Setup\ContactMessages::mailTemplate(
            __('New enquiry via the website', 'krativ'),
            sprintf(__('You have received a new message through the Contact Us form on %s.', 'krativ'), get_bloginfo('name')),
            $details
            . '<p style="margin:22px 0 0 0;font-family:\'Helvetica Neue\',Helvetica,Arial,sans-serif;font-size:14px;line-height:150%;color:#444444;background:#f9f9f9;border:1px solid #eeeeee;border-radius:6px;padding:16px 18px;white-space:pre-wrap;">'
            . nl2br(esc_html($message))
            . '</p>'
        );

        $sent = wp_mail(
            $to,
            '[' . get_bloginfo('name') . '] ' . ($subject ?: 'New enquiry'),
            $html,
            [
                'Content-Type: text/html; charset=UTF-8',
                'Reply-To: ' . $name . ' <' . $email . '>',
            ]
        );

        // Store the submission so it shows in Krativ → Messages even if mailing fails.
        \Krativ\Setup\ContactMessages::record($name, $email, $subject, $message, (bool) $sent);
        $done = true;
    }
    }
}

$address      = teg_field('address', 'option');
$phone        = teg_field('phone', 'option');
$phone2       = teg_field('phone_secondary', 'option');
$email        = teg_field('email', 'option');
$social_links = teg_field('social_links', 'option');

// Icon paths for the "Connect with us" sidebar.
$contact_icons = [
    'facebook'  => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
    'instagram' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z',
    'x'         => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
    'twitter'   => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
    'linkedin'  => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
    'youtube'   => 'M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z',
    'whatsapp'  => 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-1.102-.982-1.846-2.194-2.062-2.564-.216-.37-.023-.57.163-.754.164-.165.371-.428.556-.642.185-.214.247-.36.37-.601.124-.24.062-.452-.031-.636-.094-.184-.67-1.618-.918-2.216-.242-.582-.487-.502-.67-.511-.173-.008-.371-.01-.57-.01-.199 0-.521.074-.794.372-.273.297-1.045 1.02-1.045 2.49s1.07 2.888 1.22 3.088c.149.2 2.11 3.22 5.11 4.52.714.31 1.27.495 1.704.634.714.226 1.363.194 1.875.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.273-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z',
];

get_template_part('template-parts/page-hero', null, [
  'page_slug' => 'contact',
  'eyebrow'   => __('', 'krativ'),
  'title'     => __('Contact Us', 'krativ'),
  'subtitle'  => __('We are always ready to help you and answer your questions', 'krativ'),
  'image'     => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2000&q=80',
]);
?>

<!-- Contact channels — full-width tinted band -->
<section class="border-y border-line bg-paper-soft">
  <div class="mx-auto max-w-container-wide px-5 py-16 md:px-8 md:py-20">

    <!-- 3 Cards Row - Mail, Phone, Location -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
      <?php if ($email): ?>
      <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-line transition-all hover:shadow-md hover:-translate-y-1">
        <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-accent/10 text-accent mb-4">
          <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
        </div>
        <h4 class="text-sm font-semibold text-primary-dark uppercase tracking-wide"><?php _e('Email', 'krativ'); ?></h4>
        <p class="mt-2 text-ink text-lg font-medium"><?= esc_html($email) ?></p>
        <p class="mt-1 text-sm text-muted"><?php _e('We reply within 24h', 'krativ'); ?></p>
      </div>
      <?php endif; ?>

      <?php if ($phone || $phone2): ?>
      <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-line transition-all hover:shadow-md hover:-translate-y-1">
        <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-accent/10 text-accent mb-4">
          <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
          </svg>
        </div>
        <h4 class="text-sm font-semibold text-primary-dark uppercase tracking-wide"><?php _e('Phone', 'krativ'); ?></h4>
        <?php if ($phone): ?><p class="mt-2 text-ink text-lg font-medium"><?= esc_html($phone) ?></p><?php endif; ?>
        <?php if ($phone2): ?><p class="text-ink text-lg font-medium"><?= esc_html($phone2) ?></p><?php endif; ?>
        <p class="mt-1 text-sm text-muted"><?php _e('Mon–Fri 9am – 6pm', 'krativ'); ?></p>
      </div>
      <?php endif; ?>

      <?php if ($address): ?>
      <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-line transition-all hover:shadow-md hover:-translate-y-1">
        <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-accent/10 text-accent mb-4">
          <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
        </div>
        <h4 class="text-sm font-semibold text-primary-dark uppercase tracking-wide"><?php _e('Location', 'krativ'); ?></h4>
        <div class="mt-2 text-ink text-lg font-medium"><?= wp_kses_post($address) ?></div>
        <p class="mt-1 text-sm text-muted"><?php _e('Find us on the map', 'krativ'); ?></p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Enquiry — form, connect, map -->
<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-24">

    <!-- Enquiry heading -->
  

    <div class="grid gap-8 lg:grid-cols-[1.5fr_1fr] items-start mb-16">

      <!-- Contact form -->
      <div id="enquiry-form" class="bg-accent/5 px-5 py-10 md:px-9 md:py-12 rounded-2xl scroll-mt-32">
        <h2 class="text-2xl font-bold text-primary-dark"><?php _e('Get in Touch', 'krativ'); ?></h2>
        <p class="mt-2 text-muted"><?php _e('Tell us about your project or enquiry — from light gauge steel structures to roofing and ceilings, our team is ready to help.', 'krativ'); ?></p>


        <?php if ($done): ?>
          <div class="mt-6 flex items-start gap-4 rounded-md border border-green-600/30 bg-green-50 px-5 py-5">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-green-600 text-white" aria-hidden="true">
              <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
              </svg>
            </span>
            <div>
              <p class="text-sm font-bold text-primary-dark"><?php _e('Message sent successfully!', 'krativ'); ?></p>
              <p class="mt-1 text-sm leading-relaxed text-muted"><?php _e('Thank you for reaching out — we have received your message and will get back to you as soon as possible.', 'krativ'); ?></p>
            </div>
          </div>
        <?php elseif ($error === 'expired'): ?>
          <div class="mt-6 rounded-md border border-red-600/30 bg-red-50 px-5 py-4 text-sm text-ink">
            <?php _e('Your session expired while filling the form — please try submitting again.', 'krativ'); ?>
          </div>
        <?php elseif ($error === 'verification'): ?>
          <div role="alert" class="mt-6 rounded-md border border-red-600/30 bg-red-50 px-5 py-4 text-sm text-ink">
            <?php _e('We could not verify your submission. Please complete the security check and try again. If this continues, contact us by email or phone.', 'krativ'); ?>
          </div>
        <?php elseif ($error === 'fields'): ?>
          <div class="mt-6 rounded-md border border-red-600/30 bg-red-50 px-5 py-4 text-sm text-ink">
            <?php _e('Please fill in your name, a valid email, and a message.', 'krativ'); ?>
          </div>
        <?php endif; ?>

        <form method="post" class="mt-8 space-y-5">
          <?php wp_nonce_field('krativ_contact', 'krativ_contact_nonce'); ?>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block">
                <span class="text-sm font-medium text-muted"><?php _e('Full name', 'krativ'); ?> *</span>
                <input type="text" name="contact_name" value="<?= esc_attr($done ? '' : $values['contact_name']) ?>" required
                       class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink">
              </label>
            </div>
            
            <div>
              <label class="block">
                <span class="text-sm font-medium text-muted"><?php _e('Email', 'krativ'); ?> *</span>
                <input type="email" name="contact_email" value="<?= esc_attr($done ? '' : $values['contact_email']) ?>" required
                       class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink">
              </label>
            </div>
          </div>
          
          <div>
            <label class="block">
              <span class="text-sm font-medium text-muted"><?php _e('Subject', 'krativ'); ?></span>
              <input type="text" name="subject" value="<?= esc_attr($done ? '' : $values['subject']) ?>"
                     class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink">
            </label>
          </div>
          
          <div>
            <label class="block">
              <span class="text-sm font-medium text-muted"><?php _e('Message', 'krativ'); ?> *</span>
              <textarea name="message" rows="5" required
                        class="mt-2 w-full rounded-sm border border-line bg-paper px-4 py-3 text-ink outline-none transition-colors focus:border-ink"><?= esc_textarea($done ? '' : $values['message']) ?></textarea>
            </label>
          </div>
          
          <div class="cf-turnstile" data-sitekey="<?= esc_attr(\Krativ\Setup\Turnstile::SITE_KEY) ?>" data-action="contact" data-size="flexible"></div>
          <noscript><?php esc_html_e('Please enable JavaScript to complete the security check, or contact us by email or phone.', 'krativ'); ?></noscript>

          <?php \Krativ\Helpers\Components::button([
            'label' => __('Send a message', 'krativ'),
            'variant' => 'primary',
            'icon' => 'diagonal',
            'attrs' => ['type' => 'submit'],
          ]); ?>
        </form>
      </div>

      <?php if (!empty($social_links)): ?>
      <!-- Connect With Us -->
      <aside class="rounded-2xl border border-line bg-paper-soft p-7 md:p-9 lg:sticky lg:top-32">
        <span class="inline-flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.18em] text-muted">
          <span class="h-px w-8 bg-accent"></span><?php _e('Connect with us', 'krativ'); ?>
        </span>
        <h3 class="mt-4 text-2xl font-bold leading-snug text-primary-dark"><?php _e('Follow TEG Ghana', 'krativ'); ?></h3>
        <p class="mt-3 text-sm leading-relaxed text-muted"><?php _e('Projects, site updates and engineering insight — follow along on your favourite platform.', 'krativ'); ?></p>

        <div class="mt-8 flex flex-col gap-3">
<?php foreach ($social_links as $link):
      $network = strtolower($link['network']); ?>
          <a href="<?= esc_url($link['url']) ?>" target="_blank" rel="noopener noreferrer"
             class="group flex items-center gap-4 rounded-xl border border-line bg-white px-4 py-3 shadow-sm transition-all hover:-translate-y-0.5 hover:border-accent"
             aria-label="<?= esc_attr($network) ?>">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-accent/10 text-accent transition-colors group-hover:bg-accent group-hover:text-white">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="<?= $contact_icons[$network] ?? '' ?>"/></svg>
            </span>
            <span class="font-semibold text-primary-dark"><?= esc_html(ucfirst($network)) ?></span>
            <svg class="ml-auto h-4 w-4 text-muted transition-all duration-300 group-hover:translate-x-1 group-hover:text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
<?php endforeach; ?>
        </div>

        <?php if ($phone || $email): ?>
        <div class="mt-8 space-y-2.5 border-t border-line pt-6 text-sm">
<?php if ($phone): ?>
          <p class="flex items-center gap-3 text-muted"><svg class="h-4 w-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><?= esc_html($phone) ?></p>
<?php endif; ?>
<?php if ($email): ?>
          <p class="flex items-center gap-3 text-muted"><svg class="h-4 w-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg><?= esc_html($email) ?></p>
<?php endif; ?>
        </div>
        <?php endif; ?>
      </aside>
      <?php endif; ?>
    </div>

    <!-- Map — full width. Hardcoded here because the host WAF blocks embedded
         HTML submitted through admin forms. -->
    <div class="overflow-hidden rounded-2xl border border-line mb-16 [&_iframe]:block [&_iframe]:w-full [&_iframe]:h-[340px] md:[&_iframe]:h-[440px]" data-aos="fade-up">
      <iframe
        src="https://www.google.com/maps?q=TEG+Ghana+Ltd.+Office,+MR4M%2BP3G,+Accra&output=embed"
        width="600"
        height="700"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

  </div>
</section>

<!-- ============================================================
     LET'S TALK CTA — same structure as the Teams page
     ============================================================ -->
<section class="bg-navy text-white">
    <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-24">
        <div class="flex flex-col items-center gap-8 text-center md:flex-row md:justify-between md:text-left" data-aos="fade-up">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-white/60"><?php _e("Let's Talk", 'krativ'); ?></p>
                <h2 class="mt-3 text-3xl font-bold leading-tight md:text-4xl">
                    <?php _e('Have a project in mind?', 'krativ'); ?>
                </h2>
                <p class="mt-3 max-w-xl text-white/70">
                    <?php _e("We'd love to hear about it — send us a message and we'll get back to you within 24 hours.", 'krativ'); ?>
                </p>
            </div>
            <?php \Krativ\Helpers\Components::button([
                'url'     => '#enquiry-form',
                'label'   => __('Start a project', 'krativ'),
                'variant' => 'light',
                'icon'    => 'arrow-right',
            ]); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
