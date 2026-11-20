# Contact form Turnstile setup

The contact page uses the existing widget `0x4AAAAAAFkFMDy98I5HrdtI` with action `contact`.
The PHP handler verifies tokens before sending email or storing messages. Missing configuration,
invalid tokens, network failures, and unexpected actions or hostnames reject the submission.

In WordPress, open **Krativ → Settings → Others**, paste the **Turnstile Secret Key**,
and save settings. The secret is stored in a non-autoloaded WordPress option. Only users
with `manage_options` can edit it. The saved value is never filled back into the browser.
Leave the field blank to preserve it; paste a new key to replace it. Database and backup
administrators can read the stored value.

Alternatively, set `TURNSTILE_SECRET` in the PHP server environment, or define it in the site's private
`wp-config.php` before WordPress loads. Use the secret belonging to this existing widget.
Never put the real secret in theme files, Git, browser JavaScript, or chat.

```php
define('TURNSTILE_SECRET', 'REPLACE_PRIVATELY_WITH_WIDGET_SECRET');
```

The expected hostname is taken from the configured WordPress Home URL, not the request
Host header. Add that exact hostname to the widget's allowed hostnames in Cloudflare.
For local testing, also allow the local site's hostname on the widget; the production
backend still accepts only its own configured hostname.

Run `php tests/turnstile.php` for mocked validation checks. Before deployment, test a real
submission and verify that resubmitting its same token is rejected. These live checks
require the secret and a reachable WordPress instance; unit tests do not replace them.
