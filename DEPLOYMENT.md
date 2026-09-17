# Deployment Guide — advisoryforum.in

This project has **two** deployable parts:

1. **Static website** (VitePress build)
2. **PHP form API** (PHPMailer → Gmail SMTP transport)

Do **not** deploy from this workspace automatically. Do **not** change DNS from this guide.

---

## A. Static website deployment

### Build locally

```bash
npm install
npm run build
```

### Production output folder

Upload the **contents** of:

```text
docs/.vitepress/dist/
```

into the domain document root (typically `public_html/`), so the root contains approximately:

```text
index.html
assets/
about/
regulators/
compliance/
public-interest/
resources/
updates/
contact/
legal/
robots.txt
sitemap.xml
```

### Do not upload to the public web root

- `node_modules/`
- VitePress source (`docs/` Markdown / `.vitepress` theme) except what already exists inside `dist`
- `.git/`
- `server/config/config.php` (secrets)
- local development files

### Clean URLs

VitePress uses `cleanUrls: true`. If needed, copy `.htaccess.example` to `.htaccess` beside `index.html`.

---

## B. PHP form API deployment

Preferred production endpoints (same origin):

```text
https://advisoryforum.in/api/contact.php
https://advisoryforum.in/api/concern.php
```

### Minimal public files

Into `public_html/api/` place thin wrappers (see `server/deploy/public_html_api/`):

- `contact.php`
- `concern.php`

Edit each wrapper so `AF_SERVER_ROOT` points at the private server directory and `AF_CONFIG_PATH` points at the private config file.

### Private runtime (outside document root)

Upload outside `public_html`, for example:

```text
/home/CPANEL_USERNAME/private/advisoryforum-server/
  api/contact.php
  api/concern.php
  src/
  bootstrap.php
  composer.json
  vendor/
  storage/          (writable by PHP; not web-accessible)
```

Alternatively keep the full `server/` tree private and only expose the two wrappers under `public_html/api/`.

### Dependencies

From `server/` locally:

```bash
composer install --no-dev --optimize-autoloader
```

If the host has no Composer, upload the prepared `vendor/` directory with the private server files.

---

## C. Private SMTP config (OUTSIDE web root)

**Never** place real SMTP passwords / Gmail App Passwords in:

- Git
- `public_html/`
- VitePress / Vue / Markdown
- screenshots or logs

Preferred production path:

```text
/home/CPANEL_USERNAME/private/advisoryforum-config.php
```

Create it from `server/config/config.example.php` (placeholders only in the repo).

Set:

```text
AF_CONFIG_PATH=/home/CPANEL_USERNAME/private/advisoryforum-config.php
```

### Public identity vs website SMTP transport

| Role | Value |
| --- | --- |
| **Public / reply address** | `secretary@advisoryforum.in` |
| **Website SMTP transport** | `secy.advisory@gmail.com` @ `smtp.gmail.com` |
| From (forms) | Indian Advisory Forum \<secy.advisory@gmail.com\> |
| To (desk) | `secretary@advisoryforum.in` |
| Reply-To (desk mail) | visitor email |
| Reply-To (acknowledgement) | `secretary@advisoryforum.in` |
| Initial port | `587` (still configurable in private config) |
| Initial encryption | `tls` (still configurable in private config) |

Do **not** display the Gmail address on the public website. Do **not** put the Gmail address in acknowledgement email bodies.

After deliverability testing, a future migration to domain SMTP or Google Workspace may replace this transport without changing the public contact address.

---

## D. Local development (XAMPP + VitePress)

1. Start Apache (+ PHP) in XAMPP.
2. From `server/`: `composer install --no-dev --optimize-autoloader`
3. Copy `config.example.php` → `config.php`; set the Gmail App Password locally only.
4. Confirm PHP endpoints, e.g. `http://127.0.0.1/advisoryforum.in/server/api/contact.php`
5. From project root: `npm run dev` (VitePress on port 5173 proxies `/api` → XAMPP).

Production frontend uses **relative** `/api/*.php` (no hardcoded localhost in the build).

Optional override for unusual setups: `VITE_API_BASE` (leave empty for production).

---

## E. Post-deployment test (manual)

After production upload:

1. https://advisoryforum.in/
2. https://advisoryforum.in/contact/
3. https://advisoryforum.in/public-interest/raise-a-concern/

Then one controlled form submission using non-sensitive test data only.

Confirm:

- desk email received at `secretary@advisoryforum.in` (via routing as configured for that mailbox)
- acknowledgement received at the test address (From Gmail transport; Reply-To public address)
- reference ID shown on success

---

## F. What this guide does not do

- Does not deploy for you
- Does not change DNS
- Does not push Git remotes
- Does not store form submissions in a database (email-only in v1)
