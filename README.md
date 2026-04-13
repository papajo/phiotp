# Phi OTP 🔐

A high-performance static website for Phi OTP, focused on providing secure, reliable, and accessible one-time password (OTP) services.

## 🚀 Deployment
This project is deployed via **Cloudflare Pages** using a Git-based workflow.

### Deployment Flow:
`Local Development` $\rightarrow$ `GitHub Repository` $\rightarrow$ `Cloudflare Pages`

Every push to the `main` branch automatically triggers a production build and deployment.

## 📁 Project Structure
- `/phiotp/static-site`: The core static assets, HTML, CSS, and JS.
- `/assets`: Optimized images and fonts.
- `_headers`: Cloudflare-specific security and cache headers.
- `_redirects`: URL routing and redirect rules for the production environment.

## 🛠️ Local Development
To view the site locally:
1. Clone the repository.
2. Open `index.html` in any modern browser.
3. For a local server experience, use:
   ```bash
   npx serve .
   ```

## 🌐 Infrastructure
- **Hosting:** Cloudflare Pages
- **DNS:** Cloudflare
- **Build Method:** Direct Upload / Git Integration
