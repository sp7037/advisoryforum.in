# Email assets (server-side)

| File | Purpose |
| --- | --- |
| `advisory-forum-logo-email.png` | Resized official emblem for PHPMailer CID embedding (~60px display height). Derived from `docs/public/assets/advisory-forum-logo.png`. |

If this file is missing on a host, `Mailer` falls back to the production HTTPS URL:

`https://advisoryforum.in/assets/advisory-forum-logo.png`

Do not commit full-resolution multi-megabyte PNGs here — keep the email asset small.
