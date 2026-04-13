# Phiotp

A photography portfolio site built on WordPress, exported to static HTML for deployment on Cloudflare Pages.

## Architecture

The project has two layers: a **WordPress backend** for content management (running locally via [Local](https://localwp.com/)) and a **static export** that gets deployed to Cloudflare Pages.

```
WordPress (local)                Static Export (production)
├── app/public/                  ├── static-site/
│   ├── wp-content/              │   ├── index.html
│   │   ├── themes/phiotp/       │   ├── hello-world/
│   │   └── plugins/             │   ├── assets/fonts.css + *.ttf
│   │       └── phiotp-manager/  │   ├── wp-content/themes/phiotp/
│   └── wp-includes/             │   ├── _headers / _redirects / 404.html
├── conf/nginx/                  │   └── ...
└── static-export.js             └── 23 files total (~2.4 MB)
```

Content is authored in WordPress, then `static-export.js` crawls the live local site and produces a self-contained static build in `static-site/`.

## Static Export

The export script (`static-export.js`) crawls all pages and downloads only the CSS, JS, images, and fonts each page actually uses. A post-processing step (`post-process.js`) downloads Google Fonts locally, rewrites external URLs, and generates Cloudflare Pages config files.

### Running the export

Make sure the local WordPress site is running in Local, then:

```bash
node static-export.js && node post-process.js
```

Output lands in `static-site/`. Upload that directory to Cloudflare Pages.

### What the export does

- Crawls all discoverable pages and saves each as `index.html` in its path directory
- Downloads only the assets referenced by those pages (theme CSS, JS, images)
- Downloads Google Fonts CSS and all font files, rewriting URLs to local paths
- Replaces all `http://localhost:10005` references with relative `/` paths
- Generates `_redirects`, `_headers`, and `404.html` for Cloudflare Pages

## Cloudflare Pages Configuration

| File | Purpose |
|------|---------|
| `_redirects` | Maps `/about` and `/contact` to homepage (these pages don't exist in WP) |
| `_headers` | Security headers on all routes; immutable cache on assets, CSS, and JS |
| `404.html` | Custom 404 page |

### Deployment

1. Push the `static-site/` directory to a GitHub repository
2. In Cloudflare Dashboard, create a Pages project connected to that repo
3. Set the **build output directory** to `static-site/`
4. No build command is needed

Alternatively, use **Direct Upload** from the Cloudflare Dashboard and upload the `static-site/` folder.

## WordPress Theme: Phiotp

A custom photography portfolio theme (`wp-content/themes/phiotp/`) with:

- **Design**: Editorial photography aesthetic with hero section, bento grid, masonry layout, FAQ accordion, and dark mode toggle
- **Typography**: Playfair Display (headings) + Inter (body), self-hosted in the static export
- **Templates**: `front-page.php`, `index.php`, `single.php`, `page.php`, `archive-artifact.php`, `single-artifact.php`, taxonomy templates
- **Customizer**: Hero section (title, subtitle, CTA), about section, social media links, footer text, accent color
- **Image sizes**: 10 custom sizes for hero, bento grid, masonry, and card layouts (defined in `functions.php:38-47`)

### Key template files

| File | Role |
|------|------|
| `functions.php` | Theme setup, enqueue, customizer, image sizes, body classes |
| `front-page.php` | Homepage with hero, featured work, about, FAQ, latest posts |
| `style.css` | All theme styles (1704 lines, CSS custom properties for theming) |
| `assets/js/main.js` | Dark mode toggle, mobile menu, scroll reveal, FAQ accordion, parallax |

## WordPress Plugin: Phiotp Manager

A custom plugin (`wp-content/plugins/phiotp-manager/`) for managing photography artifacts:

| Include | Purpose |
|---------|---------|
| `class-cpt-artifact.php` | Custom post type for artifacts |
| `class-taxonomies.php` | Artifact categories and tags |
| `class-meta-boxes.php` | Metadata fields for artifacts |
| `class-ajax-handlers.php` | AJAX CRUD operations |
| `class-rest-api.php` | REST API endpoints (requires authentication) |
| `class-admin-page.php` | Admin management page |
| `class-columns.php` | Custom admin list columns |

The plugin's REST API (`/wp-json/phiotp/v1/artifacts`) requires authentication and is excluded from the static export.

## Local Development

The WordPress site runs on [Local by Flywheel](https://localwp.com/) with:

- Nginx 1.26.1
- PHP 8.2.29
- MySQL
- Site URL: `http://localhost:10005` / `http://phiotp.local`

### Preview the static export locally

```bash
npx http-server static-site/ -p 8888
```

Then open `http://localhost:8888`.

## File Count Context

The WordPress installation contains ~3,300 files (core, admin, blocks, fonts, etc.). The static export reduces this to 23 files by including only what the front-end needs. Cloudflare Pages limits deployments to 1,000 files.
