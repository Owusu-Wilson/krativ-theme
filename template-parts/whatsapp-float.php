<?php
/**
 * Floating WhatsApp button — fixed to the bottom-right on every page.
 * Raised above the bottom-right language switcher to avoid overlap.
 * Uses the same WhatsApp URL as the contact page's social links.
 */

$wa_url = '';
$wa_socials = teg_field('social_links', 'option');
if (is_array($wa_socials)) {
    foreach ($wa_socials as $wa_link) {
        if (strtolower($wa_link['network'] ?? '') === 'whatsapp' && !empty($wa_link['url'])) {
            $wa_url = $wa_link['url'];
            break;
        }
    }
}

// Fallback keeps the button present if ACF or the social link is unavailable.
if ($wa_url === '') {
    $wa_url = 'https://wa.me/233545095099';
}
?>

<a href="<?= esc_url($wa_url) ?>" target="_blank" rel="noopener noreferrer"
   class="fixed bottom-20 right-5 z-50 grid h-12 w-12 place-items-center rounded-full bg-[#25D366] text-white shadow-lg transition-transform duration-300 hover:-translate-y-1 hover:scale-105 hover:shadow-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#25D366] sm:bottom-24 sm:right-6 sm:h-14 sm:w-14"
   aria-label="<?php esc_attr_e('Chat with us on WhatsApp', 'krativ'); ?>"
   title="<?php esc_attr_e('Chat with us on WhatsApp', 'krativ'); ?>">
  <svg class="h-6 w-6 sm:h-7 sm:w-7" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-1.102-.982-1.846-2.194-2.062-2.564-.216-.37-.023-.57.163-.754.164-.165.371-.428.556-.642.185-.214.247-.36.37-.601.124-.24.062-.452-.031-.636-.094-.184-.67-1.618-.918-2.216-.242-.582-.487-.502-.67-.511-.173-.008-.371-.01-.57-.01-.199 0-.521.074-.794.372-.273.297-1.045 1.02-1.045 2.49s1.07 2.888 1.22 3.088c.149.2 2.11 3.22 5.11 4.52.714.31 1.27.495 1.704.634.714.226 1.363.194 1.875.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.273-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
  </svg>
</a>
