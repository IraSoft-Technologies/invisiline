<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/services_data.php';
require_once __DIR__ . '/config/locations_data.php';
require_once __DIR__ . '/config/blog_data.php';

header('Content-Type: application/xml; charset=UTF-8');

$siteMod = '2026-12-06';
$urls = [
    ['loc' => nivas_abs_url('/'), 'lastmod' => $siteMod, 'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => nivas_abs_url('/services'), 'lastmod' => $siteMod, 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => nivas_abs_url('/about-us'), 'lastmod' => $siteMod, 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/materials'), 'lastmod' => $siteMod, 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/gallery'), 'lastmod' => $siteMod, 'priority' => '0.8', 'changefreq' => 'weekly'],
    ['loc' => nivas_abs_url('/projects'), 'lastmod' => $siteMod, 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/service-areas'), 'lastmod' => $siteMod, 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/blog'), 'lastmod' => $siteMod, 'priority' => '0.8', 'changefreq' => 'weekly'],
    ['loc' => nivas_abs_url('/faqs'), 'lastmod' => $siteMod, 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/contact-us'), 'lastmod' => $siteMod, 'priority' => '0.9', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/privacy-policy'), 'lastmod' => $siteMod, 'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => nivas_abs_url('/terms-and-conditions'), 'lastmod' => $siteMod, 'priority' => '0.3', 'changefreq' => 'yearly'],
];

foreach (nivas_all_services() as $svc) {
    $urls[] = [
        'loc' => nivas_abs_url('/services/' . $svc['slug']),
        'lastmod' => $siteMod,
        'priority' => '0.9',
        'changefreq' => 'weekly',
    ];
}

foreach (nivas_locations() as $loc) {
    $urls[] = [
        'loc' => nivas_abs_url('/locations/' . $loc['slug']),
        'lastmod' => $siteMod,
        'priority' => '0.8',
        'changefreq' => 'monthly',
    ];
}

foreach (nivas_blog_posts() as $post) {
    $urls[] = [
        'loc' => nivas_abs_url('/blog/' . $post['slug']),
        'lastmod' => $post['modified_at'],
        'priority' => '0.7',
        'changefreq' => 'monthly',
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $item): ?>
  <url>
    <loc><?= htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8') ?></loc>
    <lastmod><?= htmlspecialchars($item['lastmod'], ENT_XML1, 'UTF-8') ?></lastmod>
    <changefreq><?= $item['changefreq'] ?></changefreq>
    <priority><?= $item['priority'] ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
