<?php
declare(strict_types=1);

/**
 * Static site builder for Cloudflare Workers Static Assets + Worker form handler.
 * Usage: php build-cloudflare.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}

// Single-route render mode (invoked in a clean child process per route)
foreach ($argv as $arg) {
    if (str_starts_with($arg, '--render=')) {
        $route = substr($arg, strlen('--render='));
        if ($route === '') {
            $route = '/';
        }
        define('NIVAS_STATIC_EXPORT', true);
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = $route;
        $_SERVER['SCRIPT_NAME'] = '/index.php';
        require __DIR__ . '/index.php';
        exit(0);
    }
}

define('NIVAS_STATIC_EXPORT', true);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/services_data.php';
require_once __DIR__ . '/config/locations_data.php';
require_once __DIR__ . '/config/blog_data.php';
require_once __DIR__ . '/config/seo_keywords_data.php';

$distDir = __DIR__ . DIRECTORY_SEPARATOR . 'dist';

function cf_delete_dir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $items = scandir($dir);
    if ($items === false) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($path) && !is_link($path)) {
            cf_delete_dir($path);
        } else {
            @unlink($path);
        }
    }
    @rmdir($dir);
}

function cf_ensure_dir(string $dir): void
{
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        fwrite(STDERR, "Failed to create directory: {$dir}\n");
        exit(1);
    }
}

function cf_render_route(string $route): string
{
    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];
    $cmd = [PHP_BINARY, __FILE__, '--render=' . $route];
    $proc = proc_open($cmd, $descriptors, $pipes, __DIR__);
    if (!is_resource($proc)) {
        fwrite(STDERR, "Failed to spawn PHP process for route: {$route}\n");
        exit(1);
    }
    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($proc);

    if ($exitCode !== 0 || !is_string($stdout) || trim($stdout) === '') {
        fwrite(STDERR, "Route render failed ({$route}, exit={$exitCode}):\n{$stderr}\n");
        exit(1);
    }
    if (is_string($stderr) && trim($stderr) !== '') {
        fwrite(STDERR, "[warn {$route}] {$stderr}\n");
    }
    return $stdout;
}

// 1. Collect all routes to pre-render
$routes = [
    '/' => 'index.html',
    '/about-us' => 'about-us.html',
    '/services' => 'services.html',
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
    $slug = $svc['slug'];
    $routes['/services/' . $slug] = 'services/' . $slug . '.html';
}
foreach (nivas_locations() as $loc) {
    $slug = $loc['slug'];
    $routes['/locations/' . $slug] = 'locations/' . $slug . '.html';
}
foreach (nivas_blog_posts() as $post) {
    $slug = $post['slug'];
    $routes['/blog/' . $slug] = 'blog/' . $slug . '.html';
}

// 2. Prepare clean dist/ directory
cf_delete_dir($distDir);
cf_ensure_dir($distDir);

// 3. Render every route into dist/
$renderedCount = 0;
foreach ($routes as $route => $relOut) {
    $html = cf_render_route($route);
    $outPath = $distDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relOut);
    cf_ensure_dir(dirname($outPath));
    if (file_put_contents($outPath, $html) === false) {
        fwrite(STDERR, "Failed writing output file: {$outPath}\n");
        exit(1);
    }
    $renderedCount++;
}

// 4. Copy root public files
$rootCopies = [
    'favicon.ico' => 'favicon.ico',
    'google1e83b5cc51e35c53.html' => 'google1e83b5cc51e35c53.html',
    'assets/images/apple-touch-icon.png' => 'apple-touch-icon.png',
];
foreach ($rootCopies as $srcRel => $destRel) {
    $srcPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $srcRel);
    $destPath = $distDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $destRel);
    if (is_file($srcPath)) {
        cf_ensure_dir(dirname($destPath));
        copy($srcPath, $destPath);
    }
}
if (is_file($distDir . DIRECTORY_SEPARATOR . 'apple-touch-icon.png')) {
    copy(
        $distDir . DIRECTORY_SEPARATOR . 'apple-touch-icon.png',
        $distDir . DIRECTORY_SEPARATOR . 'apple-touch-icon-precomposed.png'
    );
}

// 5. Copy static assets/ while respecting Cloudflare's 25 MiB per-file asset limit
$ignoredAssetNames = ['.ds_store', 'thumbs.db', 'desktop.ini', 'video project 76.mp4', 'hero-awareness.mp4', 'video1.mp4'];
$assetsSrcRoot = __DIR__ . DIRECTORY_SEPARATOR . 'assets';
$assetsDestRoot = $distDir . DIRECTORY_SEPARATOR . 'assets';
$copiedAssets = 0;
$skippedLargeFiles = [];

if (is_dir($assetsSrcRoot)) {
    $iter = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($assetsSrcRoot, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::LEAVES_ONLY
    );
    foreach ($iter as $fileInfo) {
        if (!$fileInfo->isFile()) {
            continue;
        }
        $fileNameLower = strtolower($fileInfo->getFilename());
        if (in_array($fileNameLower, $ignoredAssetNames, true)) {
            continue;
        }
        $srcPath = $fileInfo->getPathname();
        $relPath = ltrim(substr($srcPath, strlen($assetsSrcRoot)), '/\\');
        $size = $fileInfo->getSize();
        if ($size > CF_MAX_ASSET_BYTES) {
            $skippedLargeFiles[] = 'assets/' . str_replace('\\', '/', $relPath) . ' (' . round($size / (1024 * 1024), 2) . ' MiB)';
            continue;
        }
        $destPath = $assetsDestRoot . DIRECTORY_SEPARATOR . $relPath;
        cf_ensure_dir(dirname($destPath));
        copy($srcPath, $destPath);
        $copiedAssets++;
    }
}

// 6. Generate Cloudflare _redirects from workbook redirects + legacy paths
$redirectLines = [];
foreach (nivas_workbook_redirects() as $from => $to) {
    $redirectLines[] = "{$from} {$to} 301";
}
$redirectLines[] = '/galleries /gallery 301';
$redirectLines[] = '/index.php / 301';
file_put_contents($distDir . DIRECTORY_SEPARATOR . '_redirects', implode("\n", $redirectLines) . "\n");

// 7. Generate Cloudflare _headers matching Caddyfile security & cache policies
$headersContent = <<<'HEADERS'
/*
  X-Content-Type-Options: nosniff
  X-Frame-Options: SAMEORIGIN
  Referrer-Policy: strict-origin-when-cross-origin
  Permissions-Policy: geolocation=(), microphone=(), camera=()

/assets/*
  Cache-Control: public, max-age=2592000

/favicon.ico
  Cache-Control: public, max-age=2592000

/apple-touch-icon*.png
  Cache-Control: public, max-age=2592000

/sitemap.xml
  Content-Type: application/xml; charset=UTF-8
  Cache-Control: public, max-age=3600

/robots.txt
  Content-Type: text/plain; charset=UTF-8
  Cache-Control: public, max-age=3600

/site.webmanifest
  Content-Type: application/manifest+json; charset=UTF-8
  Cache-Control: public, max-age=86400

/browserconfig.xml
  Content-Type: application/xml; charset=UTF-8
  Cache-Control: public, max-age=86400
HEADERS;
file_put_contents($distDir . DIRECTORY_SEPARATOR . '_headers', $headersContent . "\n");

echo "Cloudflare static export complete: {$renderedCount} pages/endpoints rendered, {$copiedAssets} assets copied to dist/.\n";
if ($skippedLargeFiles !== []) {
    echo "Skipped files exceeding Cloudflare 25 MiB static asset limit:\n";
    foreach ($skippedLargeFiles as $skipped) {
        echo "  - {$skipped}\n";
    }
    if (VIDEO_URL === '') {
        echo "Tip: Upload video1.mp4 to Cloudflare R2 and set CF_VIDEO_URL in Cloudflare Build Variables (or compress below 25 MiB).\n";
    }
}
