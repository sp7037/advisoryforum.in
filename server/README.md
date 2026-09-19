# Server-side mail API (cPanel / PHP)

Static VitePress frontend posts to these endpoints. SMTP credentials never belong in the browser or in Git.

## Public identity vs SMTP transport

| Role | Value |
| --- | --- |
| **Public / reply address (website)** | `secretary@advisoryforum.in` |
| **Website SMTP transport** | `secy.advisory@gmail.com` via `smtp.gmail.com` |
| Desk recipient (To) | `secretary@advisoryforum.in` |
| Initial SMTP port | `587` (configurable in private config) |
| Initial SMTP encryption | `tls` (configurable in private config) |

Gmail is used **only** for outbound transactional mail from the contact and public-interest forms. It must **not** replace the public website email.

A future migration to domain SMTP (`mail.advisoryforum.in`) or Google Workspace may follow after deliverability testing.

### Envelope behaviour

| Message | From | To | Reply-To |
| --- | --- | --- | --- |
| Desk (contact / concern) | Indian Advisory Forum \<secy.advisory@gmail.com\> | secretary@advisoryforum.in | visitor email |
| Acknowledgement | Indian Advisory Forum \<secy.advisory@gmail.com\> | visitor email | secretary@advisoryforum.in |

Visitor email is never used as SMTP From. Acknowledgement bodies must not include the Gmail address.

### HTML acknowledgements

Contact and concern mail uses institutional HTML (table layout + inline CSS) with a plain-text `AltBody` fallback. Templates live in `src/EmailTemplate.php`. The Forum emblem is embedded via PHPMailer CID from `assets/advisory-forum-logo-email.png` when present; otherwise the production HTTPS logo URL is used.

Local preview (no SMTP send):

```bash
php qa/email_template_preview.php
```

## Local setup (XAMPP)

1. From `server/`:

```bash
composer install --no-dev --optimize-autoloader
```

2. Copy config:

```bash
copy config\config.example.php config\config.php
```

Edit `config.php` and set `smtp_password` to the **Gmail App Password** (local only — never commit).

3. Ensure Apache serves this folder, e.g.:

`http://127.0.0.1/advisoryforum.in/server/api/contact.php`

4. Run VitePress with the proxy in `docs/.vitepress/config.ts` so browser calls to `/api/*` reach the PHP endpoints.

## Production (cPanel)

1. Upload VitePress `docs/.vitepress/dist/` contents to `public_html/`.
2. Place thin wrappers in `public_html/api/` (see `server/deploy/public_html_api/`).
3. Upload `server/` runtime preferably **outside** `public_html`.
4. Place real config **outside** the document root, e.g.:

`/home/CPANEL_USERNAME/private/advisoryforum-config.php`

5. Set `AF_CONFIG_PATH` to that file.

6. Ensure `storage/` is writable by PHP and not web-accessible.

## Composer on hosting without Composer

Run `composer install --no-dev --optimize-autoloader` locally and upload the resulting `vendor/` directory with the API.

## Security notes

- Never log or echo the Gmail App Password.
- PHPMailer SMTP debug remains off (`SMTPDebug = 0`).
- Rate-limit files store hashed IP keys only, briefly.
- Visitor IPs are not included in acknowledgement emails.
