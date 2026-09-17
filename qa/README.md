# Pre-launch QA screenshots

Screenshots in this folder are for local review only. They are **not** included in the VitePress production build (`docs/.vitepress/dist/`).

## Captured files

| File | Intended view |
| --- | --- |
| `01-home-desktop-1440.png` | Homepage |
| `02-home-mobile-390.png` | Homepage mobile |
| `03-regulators-desktop.png` | Regulators index |
| `04-nursing-inc-desktop.png` | Nursing / INC page |
| `05-public-interest-desktop.png` | Public Interest |
| `06-about-desktop.png` | About |

Note: IDE browser captures may crop to the visible panel. Prefer the manual method below for exact viewport widths.

## Manual capture (recommended)

1. From the project root:

```bash
npm run build
npm run preview -- --host 127.0.0.1 --port 4173
```

2. Open http://127.0.0.1:4173/ in Chrome or Edge.

3. Use DevTools device toolbar and capture:

- Homepage at 1440px and 390px
- `/regulators/` at 1440px
- `/regulators/nursing/` at 1440px
- `/public-interest/` at 1440px
- `/about/` at 1440px

4. Save PNGs into `qa/screenshots/` using the filenames above.
