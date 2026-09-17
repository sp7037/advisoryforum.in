# Indian Advisory Forum for Legal & Institutional Compliance

Independent public-interest static website for institutional regulation, compliance knowledge and responsible accountability information.

**Domain:** https://advisoryforum.in  
**Contact desk:** Institutional Compliance & Public Interest Desk  
**Email:** secretary@advisoryforum.in

## Important status clarification

This Forum is an **independent voluntary public-interest initiative**. It is **not** a government department, statutory regulator, court, law firm or certifying authority. Regulatory decisions belong to the competent authorities.

## Technology

- VitePress (static site generator)
- TypeScript (config / data)
- Markdown content
- Custom VitePress theme + CSS
- Local search (built into VitePress)
- Optional PHP 8 + PHPMailer form API (`server/`) for contact / public-interest submissions (email-only; no database)
  - Public / reply address: `secretary@advisoryforum.in`
  - Website SMTP transport (initial): Gmail `secy.advisory@gmail.com` via `smtp.gmail.com` (App Password in private config only)
- No paid frontend dependencies

## Requirements

- Node.js 18+
- npm 9+
- PHP 8+ and Composer (only if using the form API locally or on hosting)

## Development

```bash
npm install
npm run dev
```

Open the local development URL printed by VitePress (default port 5173).

## Production build

```bash
npm run build
```

Output folder:

```text
docs/.vitepress/dist/
```

Preview the production build locally:

```bash
npm run preview
```

## Project structure

```text
docs/                     Markdown pages + public assets
docs/.vitepress/          VitePress config, theme, components, data
docs/public/              Static files copied to site root
server/                   PHP mail API (PHPMailer) — keep secrets out of Git
branding/                 Brand masters + archive (non-public archive)
qa/                       Local QA screenshots (not production)
README.md                 This file
DEPLOYMENT.md             Static site + PHP API + private SMTP config notes
CONTENT_GUIDELINES.md     Editorial and sourcing rules
.htaccess.example         Optional Apache rewrite helper for clean URLs
```

## Logo / emblem

Published emblem:

```text
docs/public/assets/advisory-forum-logo.png
```

Favicon / icons:

```text
docs/public/assets/favicon-32.png
docs/public/assets/apple-touch-icon.png
```

Approved master copy:

```text
branding/approved-indian-advisory-forum-emblem.png
```

Emblem wording:

- INDIAN ADVISORY FORUM
- LEGAL & INSTITUTIONAL COMPLIANCE

Header uses **text brand as primary identity**, with a small emblem beside it (â‰ˆ44px desktop / â‰ˆ36px mobile). Homepage uses a restrained emblem (not an oversized seal hero).

### Obsolete artwork (do not publish)

```text
branding/archive/obsolete-national-advisory-forum-logo.png
```

Contains â€œNational Advisory Forumâ€. Historical archive only â€” never copy into `docs/public/` or production builds.

### Open Graph / social card TODO

OG/Twitter currently reference the emblem PNG as a temporary image. A dedicated **1200Ã—630** social sharing card (emblem + Forum name + tagline + advisoryforum.in, undistorted) should be designed and placed at e.g. `docs/public/assets/og-card.png` before marketing launches that rely on link previews.

## Official links registry

```text
docs/.vitepress/data/regulators.ts
```

Do not hardcode uncertain official URLs across pages. Use TODO markers for unverified links.

## Documentation

- [DEPLOYMENT.md](./DEPLOYMENT.md)
- [CONTENT_GUIDELINES.md](./CONTENT_GUIDELINES.md)
- [branding/README.md](./branding/README.md)

## Licence / use

Website content is published for public-interest informational use. Official regulatory texts remain the property of their respective authorities.
