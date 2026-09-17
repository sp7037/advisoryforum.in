# Server-side mail API (cPanel / PHP)

Static VitePress frontend posts to these endpoints. SMTP credentials never belong in the browser or in Git.

## Production mail identity

| Role | Value |
| --- | --- |
| Public contact (website) | `secretary@advisoryforum.in` |
| SMTP host | `mail.advisoryforum.in` |
| SMTP username / From | `secretary@advisoryforum.in` |
| Desk recipient (To) | `secretary@advisoryforum.in` |
| SMTP port / encryption | **From cPanel → Email Accounts → secretary@advisoryforum.in → Connect Devices** (do not guess) |

### Envelope behaviour

| Message | From | To | Reply-To |
| --- | --- | --- | --- |
| Desk (contact / concern) | Indian Advisory Forum \<secretary@advisoryforum.in\> | secretary@advisoryforum.in | visitor email |
| Acknowledgement | Indian Advisory Forum \<secretary@advisoryforum.in\> | visitor email | secretary@advisoryforum.in |

Visitor email is never used as SMTP From.

### Gmail (optional admin only)

`secy.advisory@gmail.com` (or Gmail Send-As) may be used as a personal/admin inbox interface. It is **not** required by the website forms and is **not** the production SMTP transport.

## Local setup (XAMPP)

1. From `server/`:

```bash
composer install --no-dev --optimize-autoloader
```

2. Copy config:

```bash
copy config\config.example.php config\config.php
```

Edit `config.php`:

- set `smtp_password` to the mailbox password (local only — never commit)
- set `smtp_port` and `smtp_encryption` from cPanel **Connect Devices**

3. Ensure Apache serves this folder, e.g.:

`http://127.0.0.1/advisoryforum.in/server/api/contact.php`

4. Run VitePress with the proxy in `docs/.vitepress/config.ts` so browser calls to `/api/*` reach the PHP endpoints.

## Production (cPanel)

1. Upload VitePress `docs/.vitepress/dist/` contents to `public_html/`.
2. Place thin wrappers in `public_html/api/` (see `server/deploy/public_html_api/`).
3. Upload `server/` runtime (`api/`, `src/`, `bootstrap.php`, `vendor/`, `storage/`) preferably **outside** `public_html`.
4. Place real config **outside** the document root, e.g.:

`/home/CPANEL_USERNAME/private/advisoryforum-config.php`

5. Set `AF_CONFIG_PATH` to that file (deploy wrappers support this).

6. Ensure `storage/` is writable by PHP and not web-accessible.

## Composer on hosting without Composer

Run `composer install --no-dev --optimize-autoloader` locally and upload the resulting `vendor/` directory with the API.

## Security notes

- Never log or echo SMTP passwords.
- PHPMailer SMTP debug remains off (`SMTPDebug = 0`).
- Rate-limit files store hashed IP keys only, briefly.
- Visitor IPs are not included in acknowledgement emails.
