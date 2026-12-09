<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/services_data.php';
require_once __DIR__ . '/config/locations_data.php';
require_once __DIR__ . '/config/blog_data.php';
require_once __DIR__ . '/config/gallery_data.php';

header('Content-Type: application/xml; charset=UTF-8');
header('Cache-Control: public, max-age=3600, s-maxage=3600');

$siteMod = '2026-12-07';
$urls = [
    ['loc' => nivas_abs_url('/'), 'lastmod' => $siteMod, 'priority' => '1.0', 'changefreq' => 'weekly', 'image' => nivas_abs_url('/assets/images/hero-invisible-grill.jpg'), 'image_title' => 'Safety Nets, Pigeon Nets & Invisible Grills Across India — ' . SITE_NAME],
    ['loc' => nivas_abs_url('/services'), 'lastmod' => $siteMod, 'priority' => '0.9', 'changefreq' => 'weekly', 'image' => nivas_abs_url('/assets/images/service-invisible-grills.jpg'), 'image_title' => 'Safety Net & Invisible Grill Services Across India'],
    ['loc' => nivas_abs_url('/about-us'), 'lastmod' => $siteMod, 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/materials'), 'lastmod' => $siteMod, 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/gallery'), 'lastmod' => $siteMod, 'priority' => '0.8', 'changefreq' => 'weekly', 'images' => array_values(array_map(static fn(array $g): array => ['loc' => nivas_abs_url('/' . ltrim($g['src'], '/')), 'title' => $g['alt'] ?? $g['category_label']], array_filter(nivas_gallery_items(), static fn(array $g): bool => ($g['media_type'] ?? '') === 'image')))],
    ['loc' => nivas_abs_url('/projects'), 'lastmod' => $siteMod, 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/service-areas'), 'lastmod' => $siteMod, 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/blog'), 'lastmod' => $siteMod, 'priority' => '0.8', 'changefreq' => 'weekly'],
    ['loc' => nivas_abs_url('/faqs'), 'lastmod' => $siteMod, 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/contact-us'), 'lastmod' => $siteMod, 'priority' => '0.9', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/privacy-policy'), 'lastmod' => $siteMod, 'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => nivas_abs_url('/terms-and-conditions'), 'lastmod' => $siteMod, 'priority' => '0.3', 'changefreq' => 'yearly'],
];

$allServicesForMap = nivas_all_services();
foreach ($allServicesForMap as $svc) {
    $urls[] = [
        'loc' => nivas_abs_url('/services/' . $svc['slug']),
        'lastmod' => $siteMod,
        'priority' => '0.9',
        'changefreq' => 'weekly',
        'image' => !empty($svc['image']) ? nivas_abs_url('/' . ltrim($svc['image'], '/')) : '',
        'image_title' => $svc['headline'] ?? $svc['name'],
    ];
}

$urls[] = [
    'loc' => nivas_abs_url('/services/safety-nets/ahmedabad'),
    'lastmod' => date('Y-m-d'),
    'priority' => '0.8',
    'changefreq' => 'monthly',
    'image' => nivas_abs_url('/assets/images/service-safety-nets.jpg'),
    'image_title' => 'Balcony Safety Nets in Ahmedabad',
];

foreach (nivas_locations() as $loc) {
    $firstPrioritySlug = $loc['priority_services'][0] ?? '';
    $locImagePath = $loc['og_image'] ?? ($allServicesForMap[$firstPrioritySlug]['image'] ?? 'assets/images/hero-invisible-grill.jpg');
    $urls[] = [
        'loc' => nivas_abs_url('/locations/' . $loc['slug']),
        'lastmod' => $siteMod,
        'priority' => '0.8',
        'changefreq' => 'monthly',
        'image' => nivas_abs_url('/' . ltrim($locImagePath, '/')),
        'image_title' => $loc['headline'] ?? $loc['name'],
    ];
}

foreach (nivas_blog_posts() as $post) {
    $urls[] = [
        'loc' => nivas_abs_url('/blog/' . $post['slug']),
        'lastmod' => $post['modified_at'],
        'priority' => '0.7',
        'changefreq' => 'monthly',
        'image' => !empty($post['image']) ? nivas_abs_url('/' . ltrim($post['image'], '/')) : '',
        'image_title' => $post['headline'],
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
<?php foreach ($urls as $item): ?>
  <url>
    <loc><?= htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8') ?></loc>
    <lastmod><?= htmlspecialchars($item['lastmod'], ENT_XML1, 'UTF-8') ?></lastmod>
    <changefreq><?= $item['changefreq'] ?></changefreq>
    <priority><?= $item['priority'] ?></priority>
<?php if (!empty($item['images']) && is_array($item['images'])): ?>
<?php foreach ($item['images'] as $gImg): ?>
    <image:image>
      <image:loc><?= htmlspecialchars($gImg['loc'], ENT_XML1, 'UTF-8') ?></image:loc>
<?php if (!empty($gImg['title'])): ?>
      <image:title><?= htmlspecialchars($gImg['title'], ENT_XML1, 'UTF-8') ?></image:title>
<?php endif; ?>
    </image:image>
<?php endforeach; ?>
<?php elseif (!empty($item['image'])): ?>
    <image:image>
      <image:loc><?= htmlspecialchars($item['image'], ENT_XML1, 'UTF-8') ?></image:loc>
<?php if (!empty($item['image_title'])): ?>
      <image:title><?= htmlspecialchars($item['image_title'], ENT_XML1, 'UTF-8') ?></image:title>
<?php endif; ?>
    </image:image>
<?php endif; ?>
  </url>
<?php endforeach; ?>
</urlset>
