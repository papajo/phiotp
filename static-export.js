const http = require('http');
const https = require('https');
const fs = require('fs');
const path = require('path');
const { URL } = require('url');

const BASE_URL = 'http://localhost:10005';
const OUTPUT_DIR = path.join(__dirname, 'static-site');
const VISITED = new Set();
const QUEUE = [];
const DOWNLOADED = new Set();

function ensureDir(filePath) {
  const dir = path.dirname(filePath);
  if (!fs.existsSync(dir)) {
    fs.mkdirSync(dir, { recursive: true });
  }
}

function fetchUrl(url) {
  return new Promise((resolve, reject) => {
    const parsed = new URL(url);
    const mod = parsed.protocol === 'https:' ? https : http;
    const req = mod.get(url, { timeout: 15000 }, (res) => {
      if (res.statusCode >= 300 && res.statusCode < 400 && res.headers.location) {
        return fetchUrl(new URL(res.headers.location, url).href).then(resolve).catch(reject);
      }
      const chunks = [];
      res.on('data', chunk => chunks.push(chunk));
      res.on('end', () => {
        const body = Buffer.concat(chunks);
        resolve({ body, headers: res.headers, statusCode: res.statusCode });
      });
    });
    req.on('error', reject);
    req.on('timeout', () => { req.destroy(); reject(new Error('timeout')); });
  });
}

function isLocalUrl(url) {
  try {
    const parsed = new URL(url, BASE_URL);
    return parsed.hostname === 'localhost' || parsed.hostname === '127.0.0.1' || parsed.hostname === 'phiotp.local';
  } catch {
    return false;
  }
}

function normalizeUrl(url) {
  try {
    const parsed = new URL(url, BASE_URL);
    parsed.hash = '';
    parsed.searchParams.delete('ver');
    return parsed.href;
  } catch {
    return url;
  }
}

function isPageUrl(url) {
  try {
    const parsed = new URL(url, BASE_URL);
    const pathname = parsed.pathname;
    if (pathname.includes('/wp-content/') || pathname.includes('/wp-includes/') || pathname.includes('/wp-admin/')) return false;
    if (pathname.match(/\.(css|js|png|jpg|jpeg|gif|svg|ico|woff|woff2|ttf|eot|pdf|xml|mp4|webm|webp)$/i)) return false;
    if (pathname.includes('/feed/') || pathname.includes('/xmlrpc') || pathname.includes('/wp-json')) return false;
    return true;
  } catch {
    return false;
  }
}

function isAssetUrl(url) {
  try {
    const parsed = new URL(url, BASE_URL);
    const pathname = parsed.pathname;
    return pathname.match(/\.(css|js|png|jpg|jpeg|gif|svg|ico|woff|woff2|ttf|eot|webp)$/i) !== null;
  } catch {
    return false;
  }
}

function getLocalPath(url) {
  const parsed = new URL(url, BASE_URL);
  let pathname = parsed.pathname;
  if (pathname.endsWith('/')) {
    pathname = pathname + 'index.html';
  } else if (!path.extname(pathname)) {
    pathname = pathname + '/index.html';
  }
  return path.join(OUTPUT_DIR, pathname);
}

function getAssetLocalPath(url) {
  const parsed = new URL(url, BASE_URL);
  let pathname = parsed.pathname;
  pathname = pathname.replace(/^\/+/, '');
  return path.join(OUTPUT_DIR, pathname);
}

function rewriteHtmlUrls(html) {
  html = html.replace(/http:\/\/localhost:10005/g, '');
  html = html.replace(/http:\/\/phiotp\.local/g, '');
  html = html.replace(/href="\/\/"/g, 'href="/"');
  return html;
}

function rewriteCssUrls(css, cssUrl) {
  css = css.replace(/http:\/\/localhost:10005/g, '');
  css = css.replace(/http:\/\/phiotp\.local/g, '');
  return css;
}

function extractPageLinks(html, baseUrl) {
  const links = [];
  const hrefRegex = /href=["']([^"']+)["']/gi;
  let match;
  while ((match = hrefRegex.exec(html)) !== null) {
    const href = match[1];
    if (href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) continue;
    try {
      const fullUrl = new URL(href, baseUrl).href;
      if (isLocalUrl(fullUrl) && isPageUrl(fullUrl)) {
        links.push(normalizeUrl(fullUrl));
      }
    } catch {}
  }
  return [...new Set(links)];
}

function extractAssetLinks(text, baseUrl) {
  const assets = [];
  const patterns = [
    /src=["']([^"']+)["']/gi,
    /href=["']([^"']+\.css[^"']*)["']/gi,
    /href=["']([^"']+\.js[^"']*)["']/gi,
    /url\(\s*["']?([^"')]+)["']?\s*\)/gi,
    /srcset=["']([^"']+)["']/gi,
  ];
  
  for (const regex of patterns) {
    let match;
    while ((match = regex.exec(text)) !== null) {
      let value = match[1].trim();
      if (regex.source.includes('srcset')) {
        const urls = value.split(',').map(s => s.trim().split(/\s+/)[0]);
        urls.forEach(u => { if (u) assets.push(u); });
      } else {
        assets.push(value);
      }
    }
  }
  return [...new Set(assets)];
}

async function downloadAsset(url) {
  const norm = normalizeUrl(url);
  if (DOWNLOADED.has(norm)) return;
  DOWNLOADED.add(norm);
  
  try {
    const parsed = new URL(url, BASE_URL);
    const cleanUrl = parsed.origin + parsed.pathname;
    console.log('  Downloading asset:', cleanUrl);
    const { body, statusCode } = await fetchUrl(cleanUrl);
    if (statusCode !== 200) {
      console.log('  Failed:', statusCode, cleanUrl);
      return;
    }
    
    let content = body;
    if (cleanUrl.endsWith('.css')) {
      let cssText = body.toString('utf-8');
      cssText = rewriteCssUrls(cssText, cleanUrl);
      content = Buffer.from(cssText);
      
      const cssAssets = extractAssetLinks(cssText, cleanUrl);
      for (const asset of cssAssets) {
        try {
          const fullAssetUrl = new URL(asset, cleanUrl).href;
          if (isLocalUrl(fullAssetUrl) && isAssetUrl(fullAssetUrl)) {
            await downloadAsset(fullAssetUrl);
          }
        } catch {}
      }
    }
    
    const localPath = getAssetLocalPath(cleanUrl);
    ensureDir(localPath);
    fs.writeFileSync(localPath, content);
  } catch (err) {
    console.log('  Error downloading:', url, err.message);
  }
}

async function downloadGoogleFonts(html) {
  const fontCssMatch = html.match(/href=["']([^"']*fonts\.googleapis\.com\/css[^"']*)["']/);
  if (!fontCssMatch) {
    console.log('No Google Fonts found');
    return;
  }
  
  let fontUrl = fontCssMatch[1]
    .replace(/&#038;/g, '&')
    .replace(/&amp;/g, '&');
  
  if (!fontUrl.startsWith('http')) {
    fontUrl = 'https:' + fontUrl;
  }
  
  console.log('Downloading Google Fonts CSS:', fontUrl);
  
  try {
    const { body, statusCode } = await fetchUrl(fontUrl);
    if (statusCode !== 200) {
      console.log('  Failed to download Google Fonts CSS');
      return;
    }
    
    let cssText = body.toString('utf-8');
    const fontFileRegex = /url\(\s*["']?([^"')]+\.woff2[^"')]*?)["']?\s*\)/gi;
    const fontDownloads = [];
    let fontMatch;
    
    while ((fontMatch = fontFileRegex.exec(cssText)) !== null) {
      const fontFileUrl = fontMatch[1];
      fontDownloads.push({ original: fontFileUrl, cssRef: fontMatch[0] });
    }
    
    const fontsDir = path.join(OUTPUT_DIR, 'assets', 'fonts');
    if (!fs.existsSync(fontsDir)) {
      fs.mkdirSync(fontsDir, { recursive: true });
    }
    
    for (let i = 0; i < fontDownloads.length; i++) {
      const { original, cssRef } = fontDownloads[i];
      const fontFileName = `font-${i}.woff2`;
      const localFontPath = path.join(fontsDir, fontFileName);
      const localFontUrl = `/assets/fonts/${fontFileName}`;
      
      try {
        console.log('  Downloading font:', original.substring(0, 80) + '...');
        const { body: fontData, statusCode: fontStatus } = await fetchUrl(original);
        if (fontStatus === 200) {
          fs.writeFileSync(localFontPath, fontData);
          cssText = cssText.replace(original, localFontUrl);
        }
      } catch (err) {
        console.log('  Failed to download font:', err.message);
      }
    }
    
    const cssPath = path.join(OUTPUT_DIR, 'assets', 'fonts.css');
    ensureDir(cssPath);
    fs.writeFileSync(cssPath, cssText);
    
    return '/assets/fonts.css';
  } catch (err) {
    console.log('  Error with Google Fonts:', err.message);
    return null;
  }
}

async function crawlPage(url) {
  const norm = normalizeUrl(url);
  if (VISITED.has(norm)) return;
  VISITED.add(norm);
  
  const parsed = new URL(url, BASE_URL);
  const cleanUrl = parsed.origin + parsed.pathname;
  console.log('Crawling page:', cleanUrl);
  
  try {
    const { body, statusCode } = await fetchUrl(cleanUrl);
    if (statusCode !== 200) {
      console.log('  Failed:', statusCode);
      return;
    }
    
    let html = body.toString('utf-8');
    const localPath = getLocalPath(cleanUrl);
    ensureDir(localPath);
    
    html = rewriteHtmlUrls(html);
    fs.writeFileSync(localPath, html);
    
    const pageLinks = extractPageLinks(html, cleanUrl);
    for (const link of pageLinks) {
      if (!VISITED.has(normalizeUrl(link))) {
        QUEUE.push(link);
      }
    }
    
    const assetLinks = extractAssetLinks(html, cleanUrl);
    for (const asset of assetLinks) {
      try {
        const fullAssetUrl = new URL(asset, cleanUrl).href;
        if (isLocalUrl(fullAssetUrl) && isAssetUrl(fullAssetUrl)) {
          await downloadAsset(fullAssetUrl);
        }
      } catch {}
    }
  } catch (err) {
    console.log('  Error:', err.message);
  }
}

function countFiles(dir) {
  let count = 0;
  const entries = fs.readdirSync(dir, { withFileTypes: true });
  for (const entry of entries) {
    if (entry.isDirectory()) {
      count += countFiles(path.join(dir, entry.name));
    } else {
      count++;
    }
  }
  return count;
}

function listFiles(dir, prefix) {
  const entries = fs.readdirSync(dir, { withFileTypes: true });
  for (const entry of entries) {
    if (entry.isDirectory()) {
      listFiles(path.join(dir, entry.name), prefix + entry.name + '/');
    } else {
      console.log('  ' + prefix + entry.name);
    }
  }
}

async function main() {
  if (fs.existsSync(OUTPUT_DIR)) {
    fs.rmSync(OUTPUT_DIR, { recursive: true });
  }
  fs.mkdirSync(OUTPUT_DIR, { recursive: true });
  
  QUEUE.push(BASE_URL + '/');
  QUEUE.push(BASE_URL + '/hello-world/');
  QUEUE.push(BASE_URL + '/sample-page/');
  
  while (QUEUE.length > 0) {
    const url = QUEUE.shift();
    await crawlPage(url);
  }
  
  console.log('\nDownloading Google Fonts...');
  const indexPath = path.join(OUTPUT_DIR, 'index.html');
  if (fs.existsSync(indexPath)) {
    const indexHtml = fs.readFileSync(indexPath, 'utf-8');
    await downloadGoogleFonts(indexHtml);
    
    let updatedHtml = indexHtml;
    updatedHtml = updatedHtml.replace(
      /<link[^>]*href=["'][^"']*fonts\.googleapis\.com\/css[^"']*["'][^>]*\/?>/gi,
      '<link rel="stylesheet" href="/assets/fonts.css" />'
    );
    fs.writeFileSync(indexPath, updatedHtml);
  }
  
  console.log('\nAdding Cloudflare Pages config...');
  
  const redirectsContent = `/about / 301\n/contact / 301\n`;
  fs.writeFileSync(path.join(OUTPUT_DIR, '_redirects'), redirectsContent);
  
  const headersContent = `/*\n  X-Content-Type-Options: nosniff\n  X-Frame-Options: DENY\n  X-XSS-Protection: 1; mode=block\n  Referrer-Policy: strict-origin-when-cross-origin\n\n/assets/*\n  Cache-Control: public, max-age=31536000, immutable\n\n/*.css\n  Cache-Control: public, max-age=31536000, immutable\n\n/*.js\n  Cache-Control: public, max-age=31536000, immutable\n`;
  fs.writeFileSync(path.join(OUTPUT_DIR, '_headers'), headersContent);
  
  const notFoundHtml = `<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>404 - Page Not Found</title><style>body{font-family:Inter,sans-serif;display:flex;justify-content:center;align-items:center;min-height:100vh;margin:0;background:#f5f5f5;color:#333}h1{font-size:4rem;margin-bottom:0}p{color:#666}a{color:#7a00df;text-decoration:none}</style></head><body><div style="text-align:center"><h1>404</h1><p>Page not found</p><a href="/">Go home</a></div></body></html>`;
  fs.writeFileSync(path.join(OUTPUT_DIR, '404.html'), notFoundHtml);
  
  const fileCount = countFiles(OUTPUT_DIR);
  console.log('\n=== Export Complete ===');
  console.log('Output directory:', OUTPUT_DIR);
  console.log('Total files:', fileCount);
  console.log('\nFile listing:');
  listFiles(OUTPUT_DIR, '');
}

main().catch(err => {
  console.error('Fatal error:', err);
  process.exit(1);
});
