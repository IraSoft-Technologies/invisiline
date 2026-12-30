<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/services_data.php';
require_once __DIR__ . '/config/locations_data.php';
require_once __DIR__ . '/config/blog_data.php';
require_once __DIR__ . '/includes/converted_pages.php';

header('Content-Type: application/xml; charset=UTF-8');
header('Cache-Control: public, max-age=3600, s-maxage=3600');

$today = gmdate('Y-m-d');
$urls = [];
$seen = [];

$addUrl = static function (string $path, string $changefreq, string $priority, ?string $lastmod = null) use (&$urls, &$seen, $today): void {
    $loc = nivas_abs_url($path);
    if (isset($seen[$loc])) {
        return;
    }
    $seen[$loc] = true;
    $urls[] = [
        'loc' => $loc,
        'lastmod' => $lastmod ?? $today,
        'changefreq' => $changefreq,
        'priority' => $priority,
    ];
};

// Core fixed routes
$addUrl('/', 'weekly', '1.0');
$addUrl('/about-us', 'monthly', '0.8');
$addUrl('/services', 'weekly', '0.9');
$addUrl('/guide', 'monthly', '0.8');
$addUrl('/materials', 'monthly', '0.8');
$addUrl('/gallery', 'weekly', '0.8');
$addUrl('/projects', 'weekly', '0.8');
$addUrl('/service-areas', 'weekly', '0.9');
$addUrl('/blog', 'weekly', '0.8');
$addUrl('/faqs', 'monthly', '0.7');
$addUrl('/contact-us', 'monthly', '0.9');
$addUrl('/privacy-policy', 'yearly', '0.3');
$addUrl('/terms-and-conditions', 'yearly', '0.3');

// Service overview pages (core + specialty + /services/balcony-safety-nets)
$addUrl('/services/balcony-safety-nets', 'weekly', '0.9');
foreach (nivas_all_services() as $svc) {
    $addUrl('/services/' . $svc['slug'], 'weekly', '0.9');
}

// Primary Ahmedabad & navbar Service × City routes
$addUrl('/services/safety-nets/ahmedabad', 'weekly', '0.8');
$navServices = ['safety-nets', 'invisible-grills', 'ac-duct-protection', 'sports-nets'];
foreach ($navServices as $navSvcSlug) {
    foreach (nivas_locations() as $loc) {
        if ($loc['slug'] === 'pan-india') {
            continue;
        }
        $addUrl('/services/' . $navSvcSlug . '/' . $loc['slug'], 'monthly', '0.7');
    }
}

// Converted locality & HTML pages
foreach (nivas_all_converted_routes() as $convRoute) {
    $addUrl($convRoute, 'monthly', str_starts_with($convRoute, '/services/') ? '0.7' : '0.8');
}

// Pan-India city location pages
foreach (nivas_locations() as $loc) {
    $addUrl('/locations/' . $loc['slug'], 'weekly', !empty($loc['is_primary_hub']) ? '0.9' : '0.8');
}

// Blog articles
foreach (nivas_blog_posts() as $post) {
    $lastmod = !empty($post['modified_at']) ? substr((string) $post['modified_at'], 0, 10) : $today;
    $addUrl('/blog/' . $post['slug'], 'monthly', '0.7', $lastmod);
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($urls as $entry) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo '    <lastmod>' . htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
    echo '    <changefreq>' . htmlspecialchars($entry['changefreq'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</changefreq>\n";
    echo '    <priority>' . htmlspecialchars($entry['priority'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
