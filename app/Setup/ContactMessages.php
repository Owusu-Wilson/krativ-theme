<?php

namespace Krativ\Setup;

/**
 * Krativ → Messages — stores every contact-form submission and provides a
 * two-tab management page:
 *
 *   • Inbox          — submitted messages (newest first, unread highlighting)
 *   • Notifications  — the email addresses notified on each submission
 *
 * Submissions are stored as private `krativ_message` posts so they survive
 * independent of the mail transport (wp_mail may fail; the record remains).
 */
class ContactMessages
{
    protected const POST_TYPE   = 'krativ_message';
    protected const RECIPIENTS  = 'krativ_contact_recipients';
    protected const NONCE_DEL   = 'krativ_delete_message';
    protected const NONCE_RCPT  = 'krativ_save_recipients';

    public static function register(): void
    {
        add_action('init', [self::class, 'registerPostType']);
        add_action('admin_menu', [self::class, 'addPage'], 20);
        add_action('admin_post_krativ_save_recipients', [self::class, 'handleSaveRecipients']);
        add_action('admin_post_krativ_delete_message', [self::class, 'handleDelete']);
    }

    public static function registerPostType(): void
    {
        register_post_type(self::POST_TYPE, [
            'labels' => [
                'name'          => __('Contact Messages', 'krativ'),
                'singular_name' => __('Contact Message', 'krativ'),
            ],
            'public'              => false,
            'publicly_queryable'  => false,
            'exclude_from_search' => true,
            'show_ui'             => false,
            'show_in_menu'        => false,
            'show_in_rest'        => false,
            'supports'            => ['title', 'editor'],
            'capability_type'     => 'post',
        ]);
    }

    /**
     * Email addresses notified on every submission.
     * Falls back to Settings → General → Email, then the admin email.
     */
    public static function recipients(): array
    {
        $saved = (array) get_option(self::RECIPIENTS, []);
        $valid = array_values(array_filter($saved, static fn($e) => (bool) is_email($e)));

        if ($valid) {
            return $valid;
        }
        $general = function_exists('get_field') ? (string) get_field('email', 'option') : '';
        return [$general !== '' ? $general : (string) get_option('admin_email')];
    }

    /**
     * Persist a contact-form submission. Called from page-contact.php.
     */
    public static function record(string $name, string $email, string $subject, string $message, bool $mailSent): int
    {
        $id = wp_insert_post([
            'post_type'    => self::POST_TYPE,
            'post_status'  => 'publish',
            'post_title'   => $subject !== '' ? $subject : sprintf(_x('%s — enquiry', 'name — enquiry', 'krativ'), $name),
            'post_content' => $message,
            'meta_input'   => [
                '_sender_name'  => $name,
                '_sender_email' => $email,
                '_mail_status'  => $mailSent ? 'sent' : 'failed',
                '_unread'       => 1,
            ],
        ], true);

        return is_wp_error($id) ? 0 : (int) $id;
    }

    protected static function unreadCount(): int
    {
        return (int) get_posts([
            'post_type'      => self::POST_TYPE,
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'post_status'    => 'publish',
            'meta_key'       => '_unread',
            'meta_value'     => 1,
        ]);
    }

    public static function addPage(): void
    {
        $unread = self::unreadCount();
        $title  = __('Messages', 'krativ');
        if ($unread > 0) {
            $title .= ' <span class="awaiting-mod">' . esc_html(number_format_i18n($unread)) . '</span>';
        }

        add_submenu_page(
            'krativ',
            __('Contact Messages', 'krativ'),
            $title,
            'manage_options',
            'krativ-messages',
            [self::class, 'render']
        );
    }

    /**
     * Site logo <img> for emails (absolute URL required). Falls back to a
     * wordmark when no Customizer logo is set.
     */
    protected static function logoHtml(): string
    {
        $name = get_bloginfo('name');
        if (has_custom_logo()) {
            $src = wp_get_attachment_image_url((int) get_theme_mod('custom_logo'), 'full');
            if ($src) {
                return '<img src="' . esc_url($src) . '" alt="' . esc_attr($name) . '" width="180" style="outline:none;text-decoration:none;width:auto;clear:both;-ms-interpolation-mode:bicubic;display:inline-block !important;max-width:220px;height:auto;border:0;" />';
            }
        }
        return '<span style="font-family:\'Helvetica Neue\',Helvetica,Arial,sans-serif;font-size:24px;font-weight:800;color:#16273c;text-decoration:none;">'
             . esc_html($name) . '<span style="color:#a3211c;">.</span></span>';
    }

    /**
     * Branded HTML email shell (table-based, client-safe inline styles).
     *
     * @param string $heading  Bold lead line, e.g. "New contact enquiry".
     * @param string $subtitle Grey supporting sentence under the heading.
     * @param string $content  Inner HTML (tables/paragraphs) of the card.
     */
    public static function mailTemplate(string $heading, string $subtitle, string $content): string
    {
        $siteUrl = home_url('/');
        $site    = get_bloginfo('name');
        $adminUrl = admin_url('admin.php?page=krativ-messages');

        $base = "border-collapse:collapse;border-spacing:0;vertical-align:top;mso-table-lspace:0pt;mso-table-rspace:0pt;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;";
        $cell = "word-wrap:break-word;-webkit-hyphens:auto;-moz-hyphens:auto;hyphens:auto;border-collapse:collapse !important;vertical-align:top;mso-table-lspace:0pt;mso-table-rspace:0pt;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;color:#444444;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-weight:normal;padding:0;margin:0;font-size:14px;mso-line-height-rule:exactly;line-height:140%;";
        $p    = "-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-weight:normal;padding:0;text-align:left;mso-line-height-rule:exactly;line-height:150%;overflow-wrap:break-word;word-wrap:break-word;word-break:break-word;color:#555555;font-size:14px;margin:0 0 14px 0;";

        return '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">'
            . '<html xmlns="http://www.w3.org/1999/xhtml"><head>'
            . '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">'
            . '<meta name="viewport" content="width=device-width">'
            . '<title>' . esc_html($heading) . '</title>'
            . '<style type="text/css">@media only screen and (max-width:599px){table.main-tbl{width:95% !important}.content{padding:30px 28px 24px 28px !important}}</style>'
            . '</head><body style="' . $base . '-moz-box-sizing:border-box;-webkit-box-sizing:border-box;box-sizing:border-box;-webkit-font-smoothing:antialiased;background-color:#e9eaec;color:#444444;font-family:\'Helvetica Neue\',Helvetica,Arial,sans-serif;font-weight:normal;padding:0;margin:0;text-align:left;font-size:14px;mso-line-height-rule:exactly;line-height:140%;">'
            . '<table class="main-tbl" style="' . $base . 'margin:0 auto;padding:0;text-align:left;width:600px;">'
            // Logo
            . '<tr><td style="' . $cell . 'padding:30px 0 22px 0;text-align:center;">' . self::logoHtml() . '</td></tr>'
            // Card
            . '<tr><td class="content" style="' . $cell . 'padding:44px 52px 38px 52px;background-color:#ffffff;border-top:3px solid #a3211c;border-right:1px solid #dddddd;border-bottom:1px solid #dddddd;border-left:1px solid #dddddd;">'
            . '<h1 style="margin:0 0 4px 0;font-family:\'Helvetica Neue\',Helvetica,Arial,sans-serif;font-weight:bold;line-height:130%;font-size:19px;color:#16273c;">' . esc_html($heading) . '</h1>'
            . '<p style="' . $p . 'color:#888888;font-size:15px;margin:0 0 20px 0;">' . esc_html($subtitle) . '</p>'
            . $content
            . '<p style="' . $p . 'margin:28px 0 0 0;color:#98a2b3;font-size:12px;">'
            . esc_html__('You can review every submission in', 'krativ') . ' <a href="' . esc_url($adminUrl) . '" style="color:#a3211c;text-decoration:underline;">' . esc_html__('Krativ → Messages', 'krativ') . '</a>.'
            . '</p>'
            . '</td></tr>'
            // Footer
            . '<tr><td style="' . $cell . 'padding:26px;color:#72777c;font-size:12px;text-align:center;">'
            . sprintf(
                /* translators: %1$s: site url, %2$s: site name */
                esc_html__('This email was auto-generated and sent from %1$s.', 'krativ'),
                '<a href="' . esc_url($siteUrl) . '" style="color:#72777c;text-decoration:underline;">' . esc_html($site) . '</a>'
            )
            . '</td></tr>'
            . '</table></body></html>';
    }

    /**
     * Detail row set shared by notification mails.
     */
    public static function detailTable(array $rows): string
    {
        $base = "border-collapse:collapse;border-spacing:0;width:100%;margin:16px 0 8px 0;";
        $th   = "font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;text-align:left;font-size:13px;font-weight:700;color:#777777;background:#f6f6f6;border:1px solid #eeeeee;padding:11px 16px;width:130px;";
        $td   = "font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;text-align:left;font-size:14px;color:#222222;background:#ffffff;border:1px solid #eeeeee;padding:11px 16px;";

        $html = '<table style="' . $base . '">';
        foreach ($rows as [$label, $value]) {
            $html .= '<tr><td style="' . $th . '">' . $label . '</td><td style="' . $td . '">' . $value . '</td></tr>';
        }
        return $html . '</table>';
    }

    public static function handleSaveRecipients(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Insufficient permissions.', 'krativ'));
        }
        check_admin_referer(self::NONCE_RCPT, 'krativ_nonce');

        $raw    = (string) ($_POST['recipients'] ?? '');
        $parts  = preg_split('/[\r\n,]+/', $raw) ?: [];
        $emails = array_values(array_unique(array_filter(
            array_map(static fn($e) => strtolower(trim($e)), $parts),
            static fn($e) => (bool) is_email($e)
        )));

        update_option(self::RECIPIENTS, $emails, false);
        wp_safe_redirect(admin_url('admin.php?page=krativ-messages&tab=notifications&updated=1'));
        exit;
    }

    public static function handleDelete(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Insufficient permissions.', 'krativ'));
        }
        $id  = (int) ($_GET['message'] ?? 0);
        check_admin_referer(self::NONCE_DEL . '_' . $id, 'krativ_nonce');

        if ($id > 0 && get_post_type($id) === self::POST_TYPE) {
            wp_delete_post($id, true);
        }
        wp_safe_redirect(admin_url('admin.php?page=krativ-messages&deleted=1'));
        exit;
    }

    public static function render(): void
    {
        $tab        = ($_GET['tab'] ?? 'inbox') === 'notifications' ? 'notifications' : 'inbox';
        $recipients = (array) get_option(self::RECIPIENTS, []);
        ?>
<div class="wrap">
  <h1 class="kcm-title"><?php esc_html_e('Contact Messages', 'krativ'); ?></h1>
  <?php if (isset($_GET['updated'])): ?>
    <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Notification recipients saved.', 'krativ'); ?></p></div>
  <?php endif; ?>
  <?php if (isset($_GET['deleted'])): ?>
    <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Message deleted.', 'krativ'); ?></p></div>
  <?php endif; ?>

  <nav class="kcm-tabs nav-tab-wrapper">
    <a href="?page=krativ-messages&tab=inbox" class="nav-tab <?= $tab === 'inbox' ? 'nav-tab-active' : '' ?>">
      <?php esc_html_e('Inbox', 'krativ'); ?>
      <?php $u = self::unreadCount(); if ($u): ?><span class="awaiting-mod"><?= esc_html(number_format_i18n($u)) ?></span><?php endif; ?>
    </a>
    <a href="?page=krativ-messages&tab=notifications" class="nav-tab <?= $tab === 'notifications' ? 'nav-tab-active' : '' ?>">
      <?php esc_html_e('Notifications', 'krativ'); ?>
    </a>
  </nav>

  <?php if ($tab === 'inbox'): ?>
    <?php self::renderInbox(); ?>
  <?php else: ?>
    <?php self::renderNotifications($recipients); ?>
  <?php endif; ?>
</div>
<style>
.kcm-title{padding-top:8px}
.kcm-table{margin-top:16px;border-radius:8px;overflow:hidden;box-shadow:0 1px 2px rgba(16,24,40,.06)}
.kcm-table th{font-weight:700;color:#344054}
.kcm-table td{vertical-align:top;font-size:13px}
.kcm-col-sender{width:220px}
.kcm-col-date{width:120px}
.kcm-col-status{width:130px}
.kcm-col-actions{width:90px}
.kcm-row.is-unread td{background:#fff8f7}
.kcm-row.is-unread td:first-child{box-shadow:inset 4px 0 0 #a3211c}
.kcm-mail{color:#a3211c;text-decoration:none;font-weight:600}
.kcm-view{text-decoration:none!important;color:#1d2327;padding:0;cursor:pointer}
.kcm-view strong{font-weight:600}
.kcm-view:hover strong{color:#a3211c}
.kcm-excerpt{margin-top:4px;color:#667085;line-height:1.5}
.kcm-time{color:#98a2b3;font-size:11px}
.kcm-pill{display:inline-block;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.05em;padding:2px 8px;border-radius:99px;background:#eef1f4;color:#475467;margin:1px 2px 1px 0}
.kcm-pill.is-new{background:#fdf0ee;color:#a3211c}
.kcm-pill.is-failed{background:#fdf0ee;color:#a3211c}
.kcm-delete{color:#a3211c!important;text-decoration:none;font-size:12px;font-weight:600}
.kcm-detail td{background:#f9fafb;border-left:4px solid #e4e7ec}
.kcm-body{margin:0;font-size:13px;line-height:1.65;color:#344054;white-space:pre-wrap}
.kcm-empty{background:#fff;border:1px dashed #d0d5dd;border-radius:12px;padding:48px;text-align:center;color:#667085;margin-top:14px}
#kcm-notifications{max-width:640px;background:#fff;border:1px solid #dfe3e8;border-radius:14px;padding:26px 28px;margin-top:16px}
#kcm-notifications h2{margin:0 0 6px;font-size:15px}
#kcm-notifications .kcm-help{font-size:12px;color:#667085;line-height:1.6}
#kcm-notifications textarea{width:100%;min-height:120px;margin:14px 0 16px;font-family:monospace;font-size:13px}
.kcm-chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:6px}
.kcm-chip{background:#f6f7f9;border:1px solid #e4e7ec;border-radius:99px;padding:4px 12px;font-size:12px;color:#1d2327}
</style>
<script>
document.getElementById('kcm-inbox').addEventListener('click', function(e) {
    var btn = e.target.closest('.kcm-view');
    if (!btn) return;
    var row = document.getElementById('kcm-detail-' + btn.dataset.toggle);
    if (row) row.hidden = !row.hidden;
});
</script>
        <?php
    }

    protected static function renderInbox(): void
    {
        $messages = get_posts([
            'post_type'      => self::POST_TYPE,
            'posts_per_page' => 100,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);

        if (empty($messages)) {
            echo '<div id="kcm-inbox"><div class="kcm-empty">' .
                 esc_html__('No messages yet. Submissions from the Contact Us form will appear here.', 'krativ') .
                 '</div></div>';
            return;
        }

        $excerpt = static function ($content): string {
            return esc_html(wp_html_excerpt(wp_strip_all_tags((string) $content), 110, '…'));
        };

        echo '<div id="kcm-inbox">';
        echo '<table class="wp-list-table widefat fixed striped kcm-table">';
        echo '<thead><tr>'
           . '<th class="kcm-col-sender">' . esc_html__('Sender', 'krativ') . '</th>'
           . '<th>' . esc_html__('Subject & Message', 'krativ') . '</th>'
           . '<th class="kcm-col-date">' . esc_html__('Received', 'krativ') . '</th>'
           . '<th class="kcm-col-status">' . esc_html__('Status', 'krativ') . '</th>'
           . '<th class="kcm-col-actions">' . esc_html__('Actions', 'krativ') . '</th>'
           . '</tr></thead><tbody>';

        foreach ($messages as $m) {
            $name     = (string) get_post_meta($m->ID, '_sender_name', true);
            $email    = (string) get_post_meta($m->ID, '_sender_email', true);
            $status   = (string) get_post_meta($m->ID, '_mail_status', true);
            $unread   = (bool) get_post_meta($m->ID, '_unread', false);
            $subject  = (string) $m->post_title;
            $body     = (string) get_post_field('post_content', $m->ID);
            $delUrl   = wp_nonce_url(
                admin_url('admin-post.php?action=krativ_delete_message&message=' . $m->ID),
                self::NONCE_DEL . '_' . $m->ID,
                'krativ_nonce'
            );
            ?>
<tr class="kcm-row<?= $unread ? ' is-unread' : '' ?>" data-message="<?= (int) $m->ID ?>">
  <td>
    <strong><?= esc_html($name !== '' ? $name : __('Unknown sender', 'krativ')) ?></strong>
    <?php if ($email !== ''): ?><br /><a class="kcm-mail" href="mailto:<?= esc_attr($email) ?>"><?= esc_html($email) ?></a><?php endif; ?>
  </td>
  <td>
    <button type="button" class="kcm-view button-link" data-toggle="<?= (int) $m->ID ?>">
      <strong><?= esc_html($subject !== '' ? $subject : __('(no subject)', 'krativ')) ?></strong>
    </button>
    <div class="kcm-excerpt"><?= $excerpt($body) ?></div>
  </td>
  <td><?= esc_html(get_the_date('', $m)) ?><br /><span class="kcm-time"><?= esc_html(get_the_time('', $m)) ?></span></td>
  <td>
    <?php if ($unread): ?><span class="kcm-pill is-new"><?php esc_html_e('New', 'krativ'); ?></span><?php endif; ?>
    <span class="kcm-pill <?= $status === 'failed' ? 'is-failed' : '' ?>">
      <?= $status === 'failed' ? esc_html__('Mail failed', 'krativ') : esc_html__('Mailed', 'krativ') ?>
    </span>
  </td>
  <td>
    <a class="kcm-delete" href="<?= esc_url($delUrl) ?>"
       onclick="return confirm('<?php echo esc_js(__('Delete this message permanently?', 'krativ')); ?>');">
      <?php esc_html_e('Delete', 'krativ'); ?>
    </a>
  </td>
</tr>
<tr class="kcm-detail" id="kcm-detail-<?= (int) $m->ID ?>" hidden>
  <td colspan="5">
    <p class="kcm-body"><?= nl2br(esc_html($body)) ?></p>
  </td>
</tr>
            <?php
        }
        echo '</tbody></table></div>';

        // Viewing the inbox clears unread flags.
        foreach ($messages as $m) {
            if ((bool) get_post_meta($m->ID, '_unread', false)) {
                update_post_meta($m->ID, '_unread', 0);
            }
        }
    }

    protected static function renderNotifications(array $recipients): void
    {
        ?>
<form id="kcm-notifications" method="post" action="<?= esc_url(admin_url('admin-post.php')) ?>">
  <?php wp_nonce_field(self::NONCE_RCPT, 'krativ_nonce'); ?>
  <input type="hidden" name="action" value="krativ_save_recipients">

  <h2><?php esc_html_e('Notification Recipients', 'krativ'); ?></h2>
  <p class="kcm-help"><?php esc_html_e('Every address listed here receives an email whenever someone submits the Contact Us form.', 'krativ'); ?></p>

  <?php if (!empty($recipients)): ?>
    <div class="kcm-chips">
      <?php foreach ($recipients as $r): ?>
        <span class="kcm-chip"><?= esc_html($r) ?></span>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <textarea name="recipients" spellcheck="false"><?= esc_html(implode("\n", $recipients)) ?></textarea>
  <p class="kcm-help"><?php esc_html_e('One address per line (or comma-separated). Invalid addresses are ignored. If left empty, notifications go to Settings → General → Email.', 'krativ'); ?></p>

  <?php submit_button(__('Save Recipients', 'krativ'), 'primary', 'submit', false); ?>
</form>
        <?php
    }
}
