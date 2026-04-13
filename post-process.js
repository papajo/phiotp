const https = require('https');
const http = require('http');
const fs = require('fs');
const path = require('path');
const { URL } = require('url');

const OUTPUT_DIR = path.join(__dirname, 'static-site');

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
        resolve({ body: Buffer.concat(chunks), statusCode: res.statusCode });
      });
    });
    req.on('error', reject);
    req.on('timeout', () => { req.destroy(); reject(new Error('timeout')); });
  });
}

async function downloadFonts() {
  const fontsCssPath = path.join(OUTPUT_DIR, 'assets', 'fonts.css');
  let cssText = fs.readFileSync(fontsCssPath, 'utf-8');
  
  const fontUrlRegex = /url\(\s*(https:\/\/fonts\.gstatic\.com\/[^)]+)\)/gi;
  const fontUrls = [];
  let match;
  while ((match = fontUrlRegex.exec(cssText)) !== null) {
    fontUrls.push(match[1]);
  }
  
  const uniqueUrls = [...new Set(fontUrls)];
  console.log(`Found ${uniqueUrls.length} unique font files to download`);
  
  const fontsDir = path.join(OUTPUT_DIR, 'assets', 'fonts');
  if (!fs.existsSync(fontsDir)) {
    fs.mkdirSync(fontsDir, { recursive: true });
  }
  
  for (let i = 0; i < uniqueUrls.length; i++) {
    const url = uniqueUrls[i];
    const ext = path.extname(new URL(url).pathname) || '.ttf';
    const fileName = `font-${i}${ext}`;
    const localPath = path.join(fontsDir, fileName);
    const localUrl = `/assets/fonts/${fileName}`;
    
    try {
      console.log(`  Downloading font ${i + 1}/${uniqueUrls.length}: ${url.substring(0, 60)}...`);
      const { body, statusCode } = await fetchUrl(url);
      if (statusCode === 200) {
        fs.writeFileSync(localPath, body);
        cssText = cssText.split(url).join(localUrl);
        console.log(`  Saved: ${fileName} (${(body.length / 1024).toFixed(1)}KB)`);
      } else {
        console.log(`  Failed: ${statusCode}`);
      }
    } catch (err) {
      console.log(`  Error: ${err.message}`);
    }
  }
  
  fs.writeFileSync(fontsCssPath, cssText);
  console.log('Updated fonts.css with local font URLs');
}

function fixAllHtmlFiles() {
  function processDir(dir) {
    const entries = fs.readdirSync(dir, { withFileTypes: true });
    for (const entry of entries) {
      const fullPath = path.join(dir, entry.name);
      if (entry.isDirectory()) {
        processDir(fullPath);
      } else if (entry.name === 'index.html') {
        let html = fs.readFileSync(fullPath, 'utf-8');
        let changed = false;
        
        if (html.includes('fonts.googleapis.com/css')) {
          html = html.replace(
            /<link[^>]*href=["'][^"']*fonts\.googleapis\.com\/css[^"']*["'][^>]*\/?>/gi,
            '<link rel="stylesheet" href="/assets/fonts.css" />'
          );
          changed = true;
        }
        
        if (html.includes("dns-prefetch") && html.includes("fonts.googleapis.com")) {
          html = html.replace(/<link[^>]*dns-prefetch[^>]*fonts\.googleapis\.com[^>]*\/?>/gi, '');
          changed = true;
        }
        
        if (html.includes('about-placeholder.jpg')) {
          html = html.replace(
            /<img[^>]*src=["'][^"']*about-placeholder\.jpg["'][^>]*>/gi,
            '<div style="width:100%;height:300px;background:linear-gradient(135deg,#7a00df,#3a0a6e);display:flex;align-items:center;justify-content:center;color:white;font-size:1.5rem;border-radius:12px;">About Phiotp</div>'
          );
          changed = true;
        }
        
        html = html.replace(/<link[^>]*wp-json[^>]*>/gi, '');
        html = html.replace(/<link[^>]*xmlrpc[^>]*>/gi, '');
        html = html.replace(/<link[^>]*rsd[^>]*>/gi, '');
        
        if (html.includes('href="/feed/"') || html.includes('href="/comments/feed/"')) {
          html = html.replace(/<link[^>]*type="application\/rss\+xml"[^>]*>/gi, '');
        }
        
        if (changed) {
          fs.writeFileSync(fullPath, html);
          console.log(`  Fixed: ${path.relative(OUTPUT_DIR, fullPath)}`);
        }
      }
    }
  }
  
  console.log('Fixing HTML files...');
  processDir(OUTPUT_DIR);
}

function cleanUp() {
  const styleCss = path.join(OUTPUT_DIR, 'wp-content', 'themes', 'phiotp', 'style.css');
  if (fs.existsSync(styleCss)) {
    console.log('Removing unused theme style.css...');
    fs.unlinkSync(styleCss);
  }
  
  const themeDir = path.join(OUTPUT_DIR, 'wp-content', 'themes', 'phiotp');
  if (fs.existsSync(themeDir)) {
    const remaining = fs.readdirSync(themeDir, { recursive: true }).filter(f => {
      const fullPath = path.join(themeDir, f);
      return fs.statSync(fullPath).isFile();
    });
    if (remaining.length === 0 || (remaining.length === 1 && remaining[0].includes('hero-section'))) {
      // Keep the structure but it's minimal
    }
  }
}

async function main() {
  console.log('=== Post-processing static export ===\n');
  
  await downloadFonts();
  console.log('');
  
  fixAllHtmlFiles();
  console.log('');
  
  cleanUp();
  console.log('');
  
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
  
  const fileCount = countFiles(OUTPUT_DIR);
  console.log('=== Final Results ===');
  console.log('Total files:', fileCount);
  console.log('\nFile listing:');
  listFiles(OUTPUT_DIR, '');
}

main().catch(err => {
  console.error('Fatal error:', err);
  process.exit(1);
});
