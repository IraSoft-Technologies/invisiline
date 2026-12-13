<?php
declare(strict_types=1);

/**
 * Core configuration for Invisiline Invisible Grills & Safety Nets standalone PHP website.
 * Update PRODUCTION_URL when deploying to your live domain.
 */

define('SITE_NAME', 'Invisiline Invisible Grills & Safety Nets');
define('SITE_SHORT_NAME', 'Invisiline');
define('SITE_TAGLINE', 'Safety. Protection. Peace of Mind.');
define('SITE_MOTTO', 'Complete Protection Solutions Across India');
define('SITE_PHONE_RAW', '8374718353');
define('SITE_PHONE_DISPLAY', '+91 83747 18353');
define('SITE_EMAIL', 'enquiry@invisiline.in');
define('SITE_EMAIL_SECONDARY', 'invisilinegrills@gmail.com');
define('SITE_WHATSAPP_NUMBER', '918374718353');
define('SITE_OFFICE_STREET', 'Yeshwanthpur');
define('SITE_OFFICE_CITY', 'Bengaluru');
define('SITE_OFFICE_STATE', 'Karnataka');
define('SITE_OFFICE_FULL', 'Yeshwanthpur, Bengaluru, Karnataka, India');
define('SITE_COVERAGE', 'Primary Hub: Bengaluru (Yeshwanthpur) — Material Supply & Availability-Checked Project Enquiries Across India');

/**
 * Set PRODUCTION_URL (in code or via Vercel Environment Variables) to override the live domain.
 * Otherwise production hosts (and CLI) automatically resolve to DEFAULT_PRODUCTION_URL
 * ('https://www.invisiline.in'), while localhost / 127.0.0.1 adapt for local XAMPP testing.
 */
define('DEFAULT_PRODUCTION_URL', 'https://www.invisiline.in');
$envProductionUrl = getenv('PRODUCTION_URL');
define('PRODUCTION_URL', is_string($envProductionUrl) ? trim($envProductionUrl) : '');

/**
 * Optional Google Analytics 4 (e.g. 'G-XXXXXXXXXX') and Google Search Console meta verification token.
 * Set directly here or via Vercel Environment Variables; never use fabricated placeholder IDs.
 */
$envGa4Id = getenv('GA4_MEASUREMENT_ID');
define('GA4_MEASUREMENT_ID', is_string($envGa4Id) ? trim($envGa4Id) : '');
$envGscToken = getenv('GSC_SITE_VERIFICATION');
define('GSC_SITE_VERIFICATION', is_string($envGscToken) ? trim($envGscToken) : '');

define('CF_MAX_ASSET_BYTES', 26000000);
define('SITE_HERO_YOUTUBE_ID', 'e_7Co19A0-Q');

if (!defined('NIVAS_STATIC_EXPORT') && getenv('NIVAS_STATIC_EXPORT') === '1') {
    define('NIVAS_STATIC_EXPORT', true);
}

$envVideoUrl = getenv('CF_VIDEO_URL');
if (!is_string($envVideoUrl) || trim($envVideoUrl) === '') {
    $envVideoUrl = getenv('VIDEO_URL');
}
define('VIDEO_URL', is_string($envVideoUrl) ? trim($envVideoUrl) : '');

define('ROOT_DIR', dirname(__DIR__));
$defaultStorageDir = ROOT_DIR . DIRECTORY_SEPARATOR . 'storage';
$isVercelRuntime = defined('NIVAS_VERCEL_RUNTIME') || getenv('VERCEL') === '1';
if ($isVercelRuntime || !is_dir($defaultStorageDir) || !is_writable($defaultStorageDir)) {
    $storageDir = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'invisiline-storage';
} else {
    $storageDir = $defaultStorageDir;
}
define('STORAGE_DIR', $storageDir);
define('LEADS_FILE', STORAGE_DIR . DIRECTORY_SEPARATOR . 'leads' . DIRECTORY_SEPARATOR . 'enquiries.jsonl');
define('UPLOADS_DIR', STORAGE_DIR . DIRECTORY_SEPARATOR . 'uploads');
define('THEME_COLOR', '#153B32');

/**
 * Compute base path automatically (e.g., '/nivas-enterprises' on XAMPP or '' on root domain).
 */
function nivas_base_path(): string
{
    static $basePath = null;
    if ($basePath !== null) {
        return $basePath;
    }

    if (PHP_SAPI === 'cli-server' || PHP_SAPI === 'cli' || defined('NIVAS_VERCEL_RUNTIME') || defined('NIVAS_STATIC_EXPORT')) {
        $basePath = '';
        return $basePath;
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = str_replace('\\', '/', dirname($scriptName));
    if ($dir === '/' || $dir === '.' || $dir === '\\') {
        $basePath = '';
    } else {
        $basePath = rtrim($dir, '/');
    }
    return $basePath;
}

/**
 * Return current scheme + host + base path (or PRODUCTION_URL if configured).
 */
function nivas_origin_url(): string
{
    if (PRODUCTION_URL !== '') {
        return rtrim(PRODUCTION_URL, '/');
    }

    $host = trim((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $hostOnly = strtolower((string) preg_replace('/:\d+$/', '', $host));
    $isLocalHost = in_array($hostOnly, ['localhost', '127.0.0.1', '[::1]'], true);

    if ($host === '' || !$isLocalHost) {
        return DEFAULT_PRODUCTION_URL;
    }

    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443')
        || (strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    );
    $scheme = $isHttps ? 'https' : 'http';

    return $scheme . '://' . $host . nivas_base_path();
}

/**
 * Build an internal URL safe for subfolder or root hosting.
 */
function nivas_url(string $path = '/'): string
{
    $base = nivas_base_path();
    $clean = '/' . ltrim($path, '/');
    if ($clean === '/') {
        return $base === '' ? '/' : $base . '/';
    }
    return $base . $clean;
}

/**
 * Build an absolute canonical URL.
 */
function nivas_abs_url(string $path = '/'): string
{
    $clean = '/' . ltrim($path, '/');
    $origin = nivas_origin_url();
    if ($clean === '/') {
        return $origin . '/';
    }
    return $origin . $clean;
}

/**
 * Build a versioned static asset URL for cache busting and PageSpeed optimization.
 */
function nivas_asset(string $relativePath): string
{
    $relative = ltrim($relativePath, '/');
    $diskPath = ROOT_DIR . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    $version = is_file($diskPath) ? (string) filemtime($diskPath) : '1';
    return nivas_url('/' . $relative) . '?v=' . $version;
}

/**
 * Return the homepage showcase YouTube video ID when no direct VIDEO_URL override is set.
 */
function nivas_video_youtube_id(): string
{
    if (VIDEO_URL !== '') {
        if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', VIDEO_URL, $m)) {
            return $m[1];
        }
        return '';
    }
    return SITE_HERO_YOUTUBE_ID;
}

/**
 * Return the homepage showcase video URL (YouTube embed URL by default, or direct VIDEO_URL override).
 */
function nivas_video_url(): string
{
    $ytId = nivas_video_youtube_id();
    if ($ytId !== '') {
        return 'https://www.youtube-nocookie.com/embed/' . $ytId
            . '?autoplay=1&mute=1&loop=1&playlist=' . $ytId
            . '&controls=0&disablekb=1&fs=0&iv_load_policy=3&playsinline=1&rel=0&enablejsapi=1';
    }
    return VIDEO_URL;
}

/**
 * Return the canonical watch/content URL for Schema.org VideoObject metadata.
 */
function nivas_abs_video_url(): string
{
    $ytId = nivas_video_youtube_id();
    if ($ytId !== '') {
        return 'https://www.youtube.com/watch?v=' . $ytId;
    }
    return VIDEO_URL;
}

/**
 * Return the embed URL for Schema.org VideoObject metadata when using YouTube.
 */
function nivas_video_embed_url(): string
{
    $ytId = nivas_video_youtube_id();
    if ($ytId !== '') {
        return 'https://www.youtube-nocookie.com/embed/' . $ytId;
    }
    return '';
}
