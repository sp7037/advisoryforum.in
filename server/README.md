# Server-side mail API (cPanel / PHP)

Static VitePress frontend posts to these endpoints. SMTP credentials never belong in the browser or in Git.

## Public vs transport identity

| Role | Address |
| --- | --- |
| Public contact (website) | `secretary@advisoryforum.in` |
| SMTP transport / From | `secy.advisory@gmail.com` |
| Desk recipient (To) | `secretary@advisoryforum.in` |

Do **not** spoof `secretary@advisoryforum.in` as SMTP From unless it is verified as a Gmail Send-As identity.

## Local setup (XAMPP)

1. From `server/`:

```bash
composer install --no-dev --optimize-autoloader
```

2. Copy config:

```bash
copy config\config.example.php config\config.php
```

Edit `config.php` and set `smtp_password` to the Gmail App Password (local only — never commit).

3. Ensure Apache serves this folder, e.g.:

`http://127.0.0.1/advisoryforum.in/server/api/contact.php`

4. Run VitePress with the proxy in `docs/.vitepress/config.ts` so browser calls to `/api/*` reach the PHP endpoints.

## Production (cPanel)

1. Upload VitePress `docs/.vitepress/dist/` contents to `public_html/`.
2. Upload `server/api/*.php` to `public_html/api/`.
3. Upload `server/src/`, `server/bootstrap.php`, `server/vendor/` to a path **outside** `public_html` if possible, OR keep a private sibling folder and adjust `require` paths in the API entry files.
4. Place real config **outside** the document root, e.g.:

`/home/ACCOUNT/private/advisoryforum-config.php`

5. Set environment variable `AF_CONFIG_PATH` to that file, or create a thin local `config.php` that only `require`s the private file.

6. Ensure `storage/` is writable by PHP and not web-accessible.

## Composer on hosting without Composer

Run `composer install --no-dev --optimize-autoloader` locally and upload the resulting `vendor/` directory with the API.

## Security notes

- Never log or echo SMTP passwords.
- Rate-limit files store hashed IP keys only, briefly.
- Visitor IPs are not included in acknowledgement emails.
