<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/services_data.php';
require_once __DIR__ . '/config/locations_data.php';
require_once __DIR__ . '/config/faqs_data.php';
require_once __DIR__ . '/config/seo_keywords_data.php';
require_once __DIR__ . '/config/blog_data.php';
require_once __DIR__ . '/config/gallery_data.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/breadcrumbs.php';
require_once __DIR__ . '/includes/enquiry_handler.php';

/**
 * Determine clean requested route path relative to application base path.
 */
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = nivas_base_path();
if ($basePath !== '' && str_starts_with($requestPath, $basePath)) {
    $requestPath = substr($requestPath, strlen($basePath));
}
$rawRoute = '/' . ltrim($requestPath, '/');
$route = ($rawRoute === '/') ? '/' : rtrim($rawRoute, '/');
if ($route === '') {
    $route = '/';
}

// Block direct web access to private PHP internals, dotfiles, docs, storage, and config files
if (preg_match('#^/(\.(?!well-known(/|$))[^/]*|api|config|dist|docs|includes|node_modules|pages|src|storage)(/|$)#i', $rawRoute)
    || preg_match('#^/(Caddyfile|Dockerfile|README\.md|build-cloudflare\.php|package(-lock)?\.json|router\.php|vercel\.json|wrangler\.(jsonc|toml)|sitemap\.php|robots\.php)$#i', $rawRoute)
) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    exit('403 Forbidden');
}

// Allow ?route=... fallback if URL rewriting is disabled on a server
if (isset($_GET['route']) && is_string($_GET['route']) && $_GET['route'] !== '') {
    $route = '/' . trim($_GET['route'], '/');
}

// Normalize legacy /index.php path to /
if ($route === '/index.php') {
    $route = '/';
}

// Permanent 301 canonical redirects for short paths, workbook URLs, and trailing slashes (GET/HEAD only)
$httpMethod = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if (in_array($httpMethod, ['GET', 'HEAD'], true)) {
    $redirects = nivas_workbook_redirects();
    $redirects['/galleries'] = '/gallery';
    if (isset($redirects[$route])) {
        header('Location: ' . nivas_abs_url($redirects[$route]), true, 301);
        exit;
    }
    if ($rawRoute !== '/' && str_ends_with($rawRoute, '/') && !isset($_GET['route'])) {
        header('Location: ' . nivas_abs_url($route), true, 301);
        exit;
    }
}

// Serve dynamic XML sitemap and robots.txt even without Apache mod_rewrite
if ($route === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    exit;
}
if ($route === '/robots.txt') {
    require __DIR__ . '/robots.php';
    exit;
}
if ($route === '/apple-touch-icon.png' || $route === '/apple-touch-icon-precomposed.png') {
    $touchIconPath = __DIR__ . '/assets/images/apple-touch-icon.png';
    if (is_file($touchIconPath)) {
        header('Content-Type: image/png');
        header('Cache-Control: public, max-age=2592000');
        header('Content-Length: ' . (string) filesize($touchIconPath));
        if ($httpMethod !== 'HEAD') {
            readfile($touchIconPath);
        }
        exit;
    }
}
if ($route === '/site.webmanifest') {
    header('Content-Type: application/manifest+json; charset=UTF-8');
    header('Cache-Control: public, max-age=86400, s-maxage=86400');
    echo json_encode([
        'id' => nivas_url('/'),
        'name' => SITE_NAME . ' — ' . SITE_TAGLINE,
        'short_name' => SITE_SHORT_NAME,
        'description' => SITE_MOTTO . ' — Safety Nets, Pigeon Nets, Invisible Grills, Cloth Hangers, Sports Nets, Bird Nets, Bird Spikes & Shade Nets.',
        'start_url' => nivas_url('/'),
        'scope' => nivas_url('/'),
        'display' => 'standalone',
        'background_color' => '#FFFFFF',
        'theme_color' => THEME_COLOR,
        'icons' => [
            [
                'src' => nivas_url('/assets/images/favicon-96x96.png'),
                'sizes' => '96x96',
                'type' => 'image/png',
                'purpose' => 'any',
            ],
            [
                'src' => nivas_url('/assets/images/favicon-144x144.png'),
                'sizes' => '144x144',
                'type' => 'image/png',
                'purpose' => 'any',
            ],
            [
                'src' => nivas_url('/assets/images/icon-192x192.png'),
                'sizes' => '192x192',
                'type' => 'image/png',
                'purpose' => 'any',
            ],
            [
                'src' => nivas_url('/assets/images/icon-192x192.png'),
                'sizes' => '192x192',
                'type' => 'image/png',
                'purpose' => 'maskable',
            ],
            [
                'src' => nivas_url('/assets/images/icon-512x512.png'),
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'any',
            ],
            [
                'src' => nivas_url('/assets/images/icon-512x512.png'),
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'maskable',
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
if ($route === '/browserconfig.xml') {
    header('Content-Type: application/xml; charset=UTF-8');
    header('Cache-Control: public, max-age=86400, s-maxage=86400');
    $tileSrc = htmlspecialchars(nivas_url('/assets/images/mstile-150x150.png'), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $tileColor = htmlspecialchars(THEME_COLOR, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    echo "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n";
    echo "<browserconfig>\n";
    echo "  <msapplication>\n";
    echo "    <tile>\n";
    echo "      <square150x150logo src=\"{$tileSrc}\"/>\n";
    echo "      <TileColor>{$tileColor}</TileColor>\n";
    echo "    </tile>\n";
    echo "  </msapplication>\n";
    echo "</browserconfig>\n";
    exit;
}

// Start PHP session only on POST or routes rendering the enquiry form so informational pages remain edge-cacheable
$hasQuoteForm = (
    $httpMethod === 'POST'
    || $route === '/'
    || $route === '/contact-us'
    || str_starts_with($route, '/services/')
    || str_starts_with($route, '/locations/')
    || str_starts_with($route, '/blog/')
);

$enquiryResult = [
    'submitted' => false,
    'success' => false,
    'errors' => [],
    'ref_id' => '',
    'whatsapp_summary' => '',
    'old' => [
        'name' => '',
        'phone' => '',
        'email' => '',
        'service' => '',
        'sub_service' => '',
        'work_mode' => 'Material + Installation',
        'property_type' => 'Apartment',
        'city' => '',
        'width_ft' => '',
        'height_ft' => '',
        'details' => '',
    ],
];
if ($hasQuoteForm) {
    nivas_start_session();
    nivas_csrf_token();
    $enquiryResult = nivas_process_enquiry();
} else {
    header('Cache-Control: public, max-age=300, s-maxage=3600, stale-while-revalidate=86400');
}

$activeNav = '';
$pageTemplate = __DIR__ . '/pages/404.php';
$seo = [];

if ($route === '/') {
    $activeNav = 'home';
    $pageTemplate = __DIR__ . '/pages/home.php';
    $homeFaqs = array_slice(nivas_faqs(), 0, 6);
    $seo = [
        'title' => SITE_NAME . ' | Pigeon Nets India',
        'description' => 'Balcony safety nets, Garware pigeon nets, SS 316/304 invisible grills & shade nets from ' . SITE_NAME . '. Request a free quote.',
        'keywords' => nivas_keywords_for_route('/', 'Invisiline Invisible Grills & Safety Nets, Invisiline, safety nets India, pigeon nets India, invisible grills India, balcony safety nets, SS 316 invisible grill, bird protection nets, safety net installation India, Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Guntur, Vijayawada'),
        'canonical' => nivas_abs_url('/'),
        'preload_hero' => nivas_abs_url('/assets/images/hero-invisible-grill.jpg'),
        'faqs' => $homeFaqs,
    ];
    if (nivas_video_url() !== '') {
        $seo['video'] = [
            'name' => SITE_NAME . ' — Safety Nets, Pigeon Nets & Invisible Grills Showcase',
            'description' => 'Visual awareness video showcasing balcony safety nets, UV-stabilized Garware pigeon nets, stainless steel invisible grills, cloth hangers, sports nets and shade nets across India from ' . SITE_NAME . '.',
            'thumbnail' => nivas_abs_url('/assets/images/hero-invisible-grill.jpg'),
            'content_url' => nivas_abs_video_url(),
            'embed_url' => nivas_video_embed_url(),
            'upload_date' => '2026-12-04T00:00:00+05:30',
        ];
    }
} elseif ($route === '/about-us') {
    $activeNav = 'about';
    $pageTemplate = __DIR__ . '/pages/about.php';
    $seo = [
        'page_type' => 'AboutPage',
        'title' => 'About ' . SITE_NAME . ' | Bengaluru',
        'description' => 'About ' . SITE_NAME . ' in Yeshwanthpur, Bengaluru — Garware safety nets, SS 316/304 invisible grills & material supply.',
        'keywords' => 'about Invisiline Invisible Grills & Safety Nets, about Invisiline, safety and protection products India, safety net supplier Bengaluru, Garware netting company India',
        'geo_region' => 'IN-KA',
        'geo_placename' => 'Yeshwanthpur, Bengaluru, Karnataka',
        'og_image' => nivas_abs_url('/assets/images/service-invisible-grills.jpg'),
        'og_image_width' => 800,
        'og_image_height' => 597,
        'og_image_alt' => SITE_NAME . ' stainless steel invisible grill detail',
        'canonical' => nivas_abs_url('/about-us'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'About Us', 'path' => '/about-us'],
        ],
    ];
} elseif ($route === '/services') {
    $activeNav = 'services';
    $pageTemplate = __DIR__ . '/pages/services.php';
    $serviceItemList = array_map(
        static fn(array $s): array => [
            'name' => $s['name'],
            'url' => nivas_abs_url('/services/' . $s['slug']),
        ],
        array_values(nivas_all_services())
    );
    $seo = [
        'page_type' => 'CollectionPage',
        'title' => 'All 8 Protection Services | Invisiline Safety Nets',
        'description' => 'Discover balcony safety nets, pigeon nets, invisible grills, bird nets, sports nets, shade nets and more from ' . SITE_NAME . '.',
        'keywords' => 'Invisiline Invisible Grills & Safety Nets services, Invisiline services, balcony safety nets, pigeon nets, invisible grills, ceiling cloth hangers, sports nets, bird nets, bird spikes, shade nets, AC duct protection',
        'item_list' => $serviceItemList,
        'canonical' => nivas_abs_url('/services'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Services', 'path' => '/services'],
        ],
    ];


} elseif ($route === '/services/safety-nets/ahmedabad') {

    $service = nivas_get_service('safety-nets');
    $location = nivas_get_location('ahmedabad');

    $activeNav = 'services';
    $pageTemplate = __DIR__ . '/pages/balcony-safety-nets-in-ahmedabad.php';

    $seo = [
        'page_type' => 'WebPage',

        'title' => 'Balcony Safety Nets in Ahmedabad | ' . SITE_NAME,

        'description' => 'Enquire about balcony safety nets in Ahmedabad. Explore UV-stabilized HDPE and nylon safety net options for apartments, children, windows and terraces. Check availability and request a quote.',

        'keywords' => 'balcony safety nets Ahmedabad, balcony safety net supplier Ahmedabad, children safety nets Ahmedabad, apartment balcony nets Ahmedabad, HDPE safety nets Ahmedabad, nylon safety nets Ahmedabad, terrace safety nets Ahmedabad, Bopal safety nets, SG Highway safety nets, Prahlad Nagar safety nets, Satellite safety nets, Bodakdev safety nets',

        'canonical' => nivas_abs_url('/services/safety-nets/ahmedabad'),

        'og_image' => nivas_abs_url('/assets/images/service-safety-nets.jpg'),
        'og_image_width' => 800,
        'og_image_height' => 597,
        'og_image_alt' => 'Balcony safety nets for residential apartments',

        'geo_region' => 'IN-GJ',
        'geo_placename' => 'Ahmedabad, Gujarat',

        'service' => $service,
        'location' => $location,

        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Services', 'path' => '/services'],
            ['label' => 'Safety Nets', 'path' => '/services/safety-nets'],
            ['label' => 'Ahmedabad', 'path' => '/services/safety-nets/ahmedabad'],
        ],
    ];


} elseif (preg_match('#^/services/([a-z0-9-]+)$#', $route, $m)) {
    $service = nivas_get_service($m[1]);
    if ($service !== null) {
        $activeNav = 'services';
        $pageTemplate = __DIR__ . '/pages/service-detail.php';
        $seo = [
            'title' => $service['seo_title'],
            'description' => $service['seo_description'],
            'keywords' => nivas_keywords_for_route('/services/' . $service['slug'], $service['keywords']),
            'canonical' => nivas_abs_url('/services/' . $service['slug']),
            'og_image' => nivas_abs_url('/' . $service['image']),
            'og_image_width' => 800,
            'og_image_height' => 597,
            'og_image_alt' => $service['image_alt'],
            'service' => $service,
            'faqs' => $service['faqs'],
            'breadcrumbs' => [
                ['label' => 'Home', 'path' => '/'],
                ['label' => 'Services', 'path' => '/services'],
                ['label' => $service['name'], 'path' => '/services/' . $service['slug']],
            ],
        ];
    }
} elseif ($route === '/materials') {
    $activeNav = 'materials';
    $pageTemplate = __DIR__ . '/pages/materials.php';
    $seo = [
        'title' => 'Net & SS Grill Materials | Invisiline Safety Nets',
        'description' => 'Compare HDPE, nylon and stainless-steel materials, product specifications and suitable applications for protection solutions.',
        'keywords' => 'safety net materials, HDPE vs nylon safety net, Garware HDPE net, SS 316 invisible grill cable, SS 304 grill, polycarbonate bird spikes, Invisiline warranty',
        'canonical' => nivas_abs_url('/materials'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Materials & Specifications', 'path' => '/materials'],
        ],
    ];
} elseif ($route === '/gallery') {
    $activeNav = 'gallery';
    $pageTemplate = __DIR__ . '/pages/gallery.php';
    $seo = [
        'page_type' => 'CollectionPage',
        'title' => 'Photos & Installation Gallery | Invisiline Safety Nets',
        'description' => 'Browse photos and videos of balcony safety nets, Garware pigeon nets, SS 316/304 invisible grills, cloth hangers, sports nets & shade nets.',
        'keywords' => 'Invisiline gallery, Invisiline Invisible Grills & Safety Nets gallery, safety net photos, invisible grill videos, balcony pigeon net images, sports net photos',
        'canonical' => nivas_abs_url('/gallery'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Photos & Videos Gallery', 'path' => '/gallery'],
        ],
    ];
} elseif ($route === '/projects') {
    $activeNav = 'projects';
    $pageTemplate = __DIR__ . '/pages/projects.php';
    $seo = [
        'page_type' => 'CollectionPage',
        'title' => 'Installation Projects | Invisiline Safety Nets',
        'description' => 'Explore the safety net, pigeon net and invisible grill project portfolio and installation solutions from ' . SITE_NAME . '.',
        'keywords' => 'safety net installation projects, Invisiline gallery, invisible grill installation photos, balcony pigeon net solutions, box cricket net setup',
        'canonical' => nivas_abs_url('/projects'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Projects & Gallery', 'path' => '/projects'],
        ],
    ];
} elseif ($route === '/service-areas') {
    $activeNav = 'areas';
    $pageTemplate = __DIR__ . '/pages/service-areas.php';
    $locItemList = array_map(
        static fn(array $l): array => [
            'name' => $l['name'],
            'url' => nivas_abs_url('/locations/' . $l['slug']),
        ],
        array_values(nivas_locations())
    );
    $seo = [
        'page_type' => 'CollectionPage',
        'title' => 'Service Areas Across India | Invisiline Safety Nets',
        'description' => 'Bengaluru is the primary hub for ' . SITE_NAME . '. Check Hyderabad & Guntur coverage or material supply across India.',
        'keywords' => 'safety nets across India, invisible grills Bengaluru, safety nets Hyderabad, pigeon nets Chennai, invisible grills Pune, safety nets Mumbai, safety nets Kerala, Invisiline India',
        'item_list' => $locItemList,
        'canonical' => nivas_abs_url('/service-areas'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Service Areas', 'path' => '/service-areas'],
        ],
    ];
} elseif (preg_match('#^/locations/([a-z0-9-]+)$#', $route, $m)) {
    $location = nivas_get_location($m[1]);
    if ($location !== null) {
        $activeNav = 'areas';
        $pageTemplate = __DIR__ . '/pages/location-detail.php';
        $locOgImage = !empty($location['og_image'])
            ? nivas_abs_url('/' . ltrim($location['og_image'], '/'))
            : nivas_abs_url('/assets/images/hero-invisible-grill.jpg');
        $seo = [
            'title' => $location['seo_title'],
            'description' => $location['seo_description'],
            'keywords' => $location['keywords'] ?? ('safety nets ' . $location['name'] . ', pigeon nets ' . $location['name'] . ', invisible grills ' . $location['name']),
            'geo_region' => $location['geo_region'] ?? 'IN-AP',
            'geo_placename' => $location['geo_placename'] ?? ($location['name'] . ', ' . $location['state']),
            'og_image' => $locOgImage,
            'og_image_width' => $location['og_image_width'] ?? 1280,
            'og_image_height' => $location['og_image_height'] ?? 714,
            'og_image_alt' => $location['og_image_alt'] ?? ($location['headline'] . ' — ' . SITE_NAME),
            'location' => $location,
            'faqs' => $location['local_faqs'] ?? [],
            'canonical' => nivas_abs_url('/locations/' . $location['slug']),
            'breadcrumbs' => [
                ['label' => 'Home', 'path' => '/'],
                ['label' => 'Service Areas', 'path' => '/service-areas'],
                ['label' => $location['name'], 'path' => '/locations/' . $location['slug']],
            ],
        ];
    }
} elseif ($route === '/blog') {
    $activeNav = 'blog';
    $pageTemplate = __DIR__ . '/pages/blog.php';
    $blogItemList = array_map(
        static fn(array $p): array => [
            'name' => $p['headline'],
            'url' => nivas_abs_url('/blog/' . $p['slug']),
        ],
        array_values(nivas_blog_posts())
    );
    $seo = [
        'page_type' => 'CollectionPage',
        'title' => 'Safety Net & Grill Guides | Invisiline Safety Nets',
        'description' => 'Read expert guides on pigeon net pricing, SS 304 vs SS 316 invisible grills, child safety nets, AC duct protection, cloth hangers & shade nets.',
        'keywords' => 'pigeon net price India, SS 304 vs SS 316 invisible grill, balcony safety net guide, HDPE vs nylon net, Invisiline blog',
        'item_list' => $blogItemList,
        'canonical' => nivas_abs_url('/blog'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Knowledge Centre', 'path' => '/blog'],
        ],
    ];
} elseif (preg_match('#^/blog/([a-z0-9-]+)$#', $route, $m)) {
    $post = nivas_get_blog_post($m[1]);
    if ($post !== null) {
        $activeNav = 'blog';
        $pageTemplate = __DIR__ . '/pages/blog-post.php';
        $seo = [
            'og_type' => 'article',
            'title' => $post['title'],
            'description' => $post['meta_description'],
            'keywords' => nivas_keywords_for_route('/blog/' . $post['slug'], $post['primary_keyword'] . ', ' . $post['category'] . ', ' . SITE_NAME),
            'og_image' => nivas_abs_url('/' . $post['image']),
            'og_image_width' => 800,
            'og_image_height' => 597,
            'og_image_alt' => $post['image_alt'],
            'article' => $post,
            'faqs' => $post['faqs'] ?? [],
            'canonical' => nivas_abs_url('/blog/' . $post['slug']),
            'breadcrumbs' => [
                ['label' => 'Home', 'path' => '/'],
                ['label' => 'Knowledge Centre', 'path' => '/blog'],
                ['label' => $post['headline'], 'path' => '/blog/' . $post['slug']],
            ],
        ];
    }
} elseif ($route === '/faqs') {
    $activeNav = 'faqs';
    $pageTemplate = __DIR__ . '/pages/faqs.php';
    $allFaqs = nivas_faqs();
    $seo = [
        'page_type' => 'FAQPage',
        'title' => 'Safety Nets & Grills FAQs | Invisiline Safety Nets',
        'description' => 'Get answers about safety net materials, installation, pricing, product selection and warranty terms.',
        'keywords' => 'safety net FAQs, Invisiline FAQ, pigeon net vs safety net, invisible grill price factors, Garware net warranty, balcony safety net FAQ',
        'canonical' => nivas_abs_url('/faqs'),
        'faqs' => $allFaqs,
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'FAQs', 'path' => '/faqs'],
        ],
    ];
} elseif ($route === '/contact-us') {
    $activeNav = 'contact';
    $pageTemplate = __DIR__ . '/pages/contact.php';
    $seo = [
        'page_type' => 'ContactPage',
        'title' => 'Contact ' . SITE_NAME . ' | Quote',
        'description' => 'Contact ' . SITE_NAME . ' in Yeshwanthpur, Bengaluru for a site visit & quote or pan-India material supply.',
        'keywords' => 'contact Invisiline Invisible Grills & Safety Nets, contact Invisiline, request safety net quotation, +91 83747 18353, safety net area calculator, Bengaluru Yeshwanthpur, Hyderabad, Guntur',
        'geo_region' => 'IN-KA',
        'geo_placename' => 'Yeshwanthpur, Bengaluru, Karnataka & India Enquiries',
        'canonical' => nivas_abs_url('/contact-us'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Contact Us', 'path' => '/contact-us'],
        ],
    ];
} elseif ($route === '/privacy-policy') {
    $legalType = 'privacy';
    $pageTemplate = __DIR__ . '/pages/legal.php';
    $seo = [
        'title' => 'Privacy Policy | ' . SITE_NAME,
        'description' => 'How ' . SITE_NAME . ' handles enquiry details, contact numbers and uploaded site photos submitted via our website.',
        'canonical' => nivas_abs_url('/privacy-policy'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Privacy Policy', 'path' => '/privacy-policy'],
        ],
    ];
} elseif ($route === '/terms-and-conditions') {
    $legalType = 'terms';
    $pageTemplate = __DIR__ . '/pages/legal.php';
    $seo = [
        'title' => 'Terms & Conditions | ' . SITE_NAME,
        'description' => 'Quotation, material supply, installation, warranty and safety disclaimer terms for ' . SITE_NAME . '.',
        'canonical' => nivas_abs_url('/terms-and-conditions'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Terms & Conditions', 'path' => '/terms-and-conditions'],
        ],
    ];
}

if ($pageTemplate === __DIR__ . '/pages/404.php') {
    http_response_code(404);
    header('Cache-Control: no-store, no-cache, must-revalidate');
    $seo = [
        'title' => 'Page Not Found (404) | Invisiline Safety Nets',
        'description' => 'The requested page could not be found. Browse ' . SITE_NAME . ' protection services, pigeon nets and invisible grills.',
        'robots' => 'noindex, follow',
        'canonical' => '',
    ];
}

require __DIR__ . '/includes/header.php';
require $pageTemplate;
require __DIR__ . '/includes/footer.php';
