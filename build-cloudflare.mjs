import fs from 'node:fs/promises';
import fsSync from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { PHP } from '@php-wasm/universal';
import { loadNodeRuntime, createNodeFsMountHandler } from '@php-wasm/node';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const DIST_DIR = path.join(__dirname, 'dist');
const CF_MAX_ASSET_BYTES = 26_000_000;

const IGNORED_ASSET_NAMES = new Set([
  '.ds_store',
  'thumbs.db',
  'desktop.ini',
  'video project 76.mp4',
  'hero-awareness.mp4',
  'video1.mp4',
]);

function buildEnvForPhp() {
  const env = {
    NIVAS_STATIC_EXPORT: '1',
  };
  for (const key of ['PRODUCTION_URL', 'GA4_MEASUREMENT_ID', 'GSC_SITE_VERIFICATION', 'CF_VIDEO_URL', 'VIDEO_URL']) {
    if (typeof process.env[key] === 'string' && process.env[key].trim() !== '') {
      env[key] = process.env[key].trim();
    }
  }
  return env;
}

async function copyStaticAssets() {
  const rootCopies = [
    ['favicon.ico', 'favicon.ico'],
    ['google1e83b5cc51e35c53.html', 'google1e83b5cc51e35c53.html'],
    ['assets/images/apple-touch-icon.png', 'apple-touch-icon.png'],
    ['assets/images/apple-touch-icon.png', 'apple-touch-icon-precomposed.png'],
  ];

  for (const [srcRel, destRel] of rootCopies) {
    const srcPath = path.join(__dirname, srcRel);
    const destPath = path.join(DIST_DIR, destRel);
    if (fsSync.existsSync(srcPath)) {
      await fs.mkdir(path.dirname(destPath), { recursive: true });
      await fs.copyFile(srcPath, destPath);
    }
  }

  const assetsSrc = path.join(__dirname, 'assets');
  const assetsDest = path.join(DIST_DIR, 'assets');
  let copiedCount = 0;
  const skippedLarge = [];

  async function walk(dir) {
    const entries = await fs.readdir(dir, { withFileTypes: true });
    for (const entry of entries) {
      const fullPath = path.join(dir, entry.name);
      if (entry.isDirectory()) {
        await walk(fullPath);
        continue;
      }
      if (!entry.isFile()) continue;
      if (IGNORED_ASSET_NAMES.has(entry.name.toLowerCase())) continue;

      const rel = path.relative(assetsSrc, fullPath);
      const stat = await fs.stat(fullPath);
      if (stat.size > CF_MAX_ASSET_BYTES) {
        skippedLarge.push(`assets/${rel.replace(/\\/g, '/')} (${(stat.size / (1024 * 1024)).toFixed(2)} MiB)`);
        continue;
      }
      const destPath = path.join(assetsDest, rel);
      await fs.mkdir(path.dirname(destPath), { recursive: true });
      await fs.copyFile(fullPath, destPath);
      copiedCount += 1;
    }
  }

  if (fsSync.existsSync(assetsSrc)) {
    await walk(assetsSrc);
  }
  return { copiedCount, skippedLarge };
}

async function main() {
  const phpEnv = buildEnvForPhp();
  const runtimeId = await loadNodeRuntime('8.4', {
    emscriptenOptions: { processId: 1 },
  });
  const php = new PHP(runtimeId);
  await php.mkdir('/app');
  await php.mount('/app', createNodeFsMountHandler(__dirname));
  php.chdir('/app');

  // 1. Discover routes & redirects directly from PHP configs
  const discoveryRes = await php.run({
    code: `<?php
      define('NIVAS_STATIC_EXPORT', true);
      require '/app/config/config.php';
      require '/app/config/services_data.php';
      require '/app/config/locations_data.php';
      require '/app/config/blog_data.php';
      require '/app/config/seo_keywords_data.php';
      require '/app/includes/converted_pages.php';

      $routes = [
        '/' => 'index.html',
        '/about-us' => 'about-us.html',
        '/services' => 'services.html',
        '/guide' => 'guide.html',
        '/services/safety-nets/ahmedabad' => 'services/safety-nets/ahmedabad.html',
        '/materials' => 'materials.html',
        '/gallery' => 'gallery.html',
        '/projects' => 'projects.html',
        '/service-areas' => 'service-areas.html',
        '/blog' => 'blog.html',
        '/faqs' => 'faqs.html',
        '/contact-us' => 'contact-us.html',
        '/privacy-policy' => 'privacy-policy.html',
        '/terms-and-conditions' => 'terms-and-conditions.html',
        '/sitemap.xml' => 'sitemap.xml',
        '/robots.txt' => 'robots.txt',
        '/site.webmanifest' => 'site.webmanifest',
        '/browserconfig.xml' => 'browserconfig.xml',
        '/__cf_404__' => '404.html',
      ];
      foreach (nivas_all_services() as $svc) {
        $routes['/services/' . $svc['slug']] = 'services/' . $svc['slug'] . '.html';
      }
      foreach (['safety-nets', 'invisible-grills', 'ac-duct-protection', 'sports-nets'] as $navSvcSlug) {
        foreach (nivas_locations() as $loc) {
          if ($loc['slug'] === 'pan-india') {
            continue;
          }
          $r = '/services/' . $navSvcSlug . '/' . $loc['slug'];
          if (!isset($routes[$r])) {
            $routes[$r] = 'services/' . $navSvcSlug . '/' . $loc['slug'] . '.html';
          }
        }
      }
      foreach (nivas_all_converted_routes() as $convRoute) {
        if ($convRoute === '/' || $convRoute === '') {
          continue;
        }
        $routes[$convRoute] = ltrim($convRoute, '/') . '.html';
      }
      foreach (nivas_locations() as $loc) {
        $routes['/locations/' . $loc['slug']] = 'locations/' . $loc['slug'] . '.html';
      }
      foreach (nivas_blog_posts() as $post) {
        $routes['/blog/' . $post['slug']] = 'blog/' . $post['slug'] . '.html';
      }
      $redirects = nivas_workbook_redirects();
      $redirects['/galleries'] = '/gallery';
      $redirects['/balcony-safety-nets'] = '/services/balcony-safety-nets';
      $redirects['/balcony-safety-nets.html'] = '/services/balcony-safety-nets';
      $redirects['/contact.html'] = '/contact-us';
      $redirects['/index.php'] = '/';

      echo json_encode(['routes' => $routes, 'redirects' => $redirects], JSON_UNESCAPED_SLASHES);
    `,
    env: phpEnv,
  });

  if (discoveryRes.exitCode !== 0) {
    throw new Error(`Route discovery failed (${discoveryRes.exitCode}): ${discoveryRes.errors}`);
  }
  const { routes, redirects } = JSON.parse(discoveryRes.text);

  // 2. Prepare clean dist/
  await fs.rm(DIST_DIR, { recursive: true, force: true });
  await fs.mkdir(DIST_DIR, { recursive: true });

  // 3. Render every route via /app/index.php
  let renderedCount = 0;
  for (const [route, relOut] of Object.entries(routes)) {
    const res = await php.run({
      scriptPath: '/app/index.php',
      relativeUri: route,
      method: 'GET',
      env: phpEnv,
      $_SERVER: {
        REQUEST_METHOD: 'GET',
        REQUEST_URI: route,
        SCRIPT_NAME: '/index.php',
        DOCUMENT_ROOT: '/app',
      },
    });
    if (res.exitCode !== 0 || !res.text || res.text.trim() === '') {
      throw new Error(`Route render failed (${route}, exit=${res.exitCode}): ${res.errors}`);
    }
    if (res.errors && res.errors.trim() !== '') {
      console.warn(`[warn ${route}] ${res.errors.trim()}`);
    }
    const outPath = path.join(DIST_DIR, relOut);
    await fs.mkdir(path.dirname(outPath), { recursive: true });
    await fs.writeFile(outPath, res.text, 'utf8');
    renderedCount += 1;
  }

  // 4. Copy static assets
  const { copiedCount, skippedLarge } = await copyStaticAssets();

  // 5. Write _redirects and _headers
  const redirectLines = Object.entries(redirects).map(([from, to]) => `${from} ${to} 301`);
  await fs.writeFile(path.join(DIST_DIR, '_redirects'), `${redirectLines.join('\n')}\n`, 'utf8');

  const headersText = [
    '/*',
    '  X-Content-Type-Options: nosniff',
    '  X-Frame-Options: SAMEORIGIN',
    '  Referrer-Policy: strict-origin-when-cross-origin',
    '  Permissions-Policy: geolocation=(), microphone=(), camera=()',
    '',
    '/assets/*',
    '  Cache-Control: public, max-age=2592000',
    '',
    '/favicon.ico',
    '  Cache-Control: public, max-age=2592000',
    '',
    '/apple-touch-icon*.png',
    '  Cache-Control: public, max-age=2592000',
    '',
    '/sitemap.xml',
    '  Content-Type: application/xml; charset=UTF-8',
    '  Cache-Control: public, max-age=3600',
    '',
    '/robots.txt',
    '  Content-Type: text/plain; charset=UTF-8',
    '  Cache-Control: public, max-age=3600',
    '',
    '/site.webmanifest',
    '  Content-Type: application/manifest+json; charset=UTF-8',
    '  Cache-Control: public, max-age=86400',
    '',
    '/browserconfig.xml',
    '  Content-Type: application/xml; charset=UTF-8',
    '  Cache-Control: public, max-age=86400',
    '',
  ].join('\n');
  await fs.writeFile(path.join(DIST_DIR, '_headers'), headersText, 'utf8');

  console.log(`Cloudflare static export complete: ${renderedCount} pages/endpoints rendered, ${copiedCount} assets copied to dist/.`);
  if (skippedLarge.length > 0) {
    console.log('Skipped files exceeding Cloudflare 25 MiB static asset limit:');
    for (const s of skippedLarge) {
      console.log(`  - ${s}`);
    }
  }
  try {
    await php.exit?.(0);
  } catch {
    // Ignore Emscripten exit teardown errors after all outputs are written
  }
  process.exit(0);
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
