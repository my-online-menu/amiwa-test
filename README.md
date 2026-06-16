# AMIWA ITALIA — modern rebuild (dark / gold)

A clean, modern rebuild of the AMIWA ITALIA site in **pure HTML / CSS / JS** with an optional
**PHP** form backend. Dark & gold theme. No WordPress, no build step.

## Pages (same structure as the original)
| File | Menu item | Type | Purpose |
|------|-----------|------|---------|
| `index.html` | Home | static | Hero, offerte, athlete story, testimonial |
| `info.html` | Info | static | "Scopri AMIWA" — storia, chi siamo, eccellenza, valori |
| `carrozzine-ortopediche.html` | Carrozzine Ortopediche | static | T-LITE, X-CORE, B-ONE |
| `carrozzine-sportive.html` | Carrozzine Sportive | static | IL-AIR, ATP 1000, GLADIATOR |
| `contact.html` | Contatto | static | Contact info, map **and the contact form** |
| `submit.php` | — | PHP | Form handler (validates + saves + emails) |
| `dashboard.php` | — | PHP | Password-protected panel to read/export submissions |

All page text is copied 1:1 from the existing site; only the design is new. Every page links to
the contact form via multiple CTAs.

## How the contact form works
The form on `contact.html` posts to **`submit.php`**, which validates it, saves to
`data/submissions.json` and emails `info@amiwaitalia.com` (if `mail()` is available).

`assets/js/main.js` automatically detects **static hosting** (GitHub Pages or opening the file
directly). In that case PHP can't run, so the form is handled **client-side**: it validates,
shows the success message, and stores the entry in the browser (`localStorage` key
`amiwa_submissions`). On a real PHP host the normal `submit.php` flow is used instead.

## Deploy to GitHub Pages (demo)
1. Push the contents of this folder to a repo.
2. Settings → Pages → deploy from branch (root).
3. Open `index.html`. The whole site works as a static demo; the contact form shows success and
   saves entries in the browser. **`submit.php` and `dashboard.php` do not run on GitHub Pages**
   (Pages serves static files only).

## Deploy to a PHP host (real submissions)
Upload the whole folder to your web root. Make sure `data/` is **writable** by PHP.
- Form submissions are saved server-side via `submit.php`.
- View them at `dashboard.php` (default password `amiwa2025` — change it in
  `includes/config.php`, constant `DASHBOARD_PASSWORD`).
- `data/.htaccess` blocks public access to the stored messages on Apache.

## Run locally with PHP (to test the backend)
```bash
php -S localhost:8000
```
Then open http://localhost:8000/contact.html and http://localhost:8000/dashboard.php

## Theme & content
- Dark / gold palette is defined with CSS variables at the top of `assets/css/style.css`
  (`--gold`, `--bg`, `--surface`, …) — tweak there to restyle the whole site.
- Images are loaded from the original media CDN (`www-static.amiwaitalia.com`). Download them into
  `assets/img/` and update the paths if you want the site to be fully self-contained.
