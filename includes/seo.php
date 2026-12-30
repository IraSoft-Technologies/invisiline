<?php
declare(strict_types=1);

/**
 * Technical SEO, Lead-Conversion Meta Tags, Geo Tags, Open Graph (WhatsApp/Facebook),
 * Twitter Cards, and Rich JSON-LD Schema.org @graph Generator.
 */

function nivas_build_schema_graph(array $seo): array
{
    $origin = nivas_origin_url();
    $canonical = array_key_exists('canonical', $seo) ? (string) $seo['canonical'] : nivas_abs_url('/');
    $pageUrl = $canonical !== '' ? $canonical : ($origin . '/404');
    $orgId = $origin . '/#organization';
    $localBizId = $origin . '/#localbusiness';
    $siteId = $origin . '/#website';
    $pageId = $pageUrl . '#webpage';
    $pageType = $seo['page_type'] ?? 'WebPage';
    $logoUrl = nivas_abs_url('/assets/images/brand-logo.png');

    $serviceNames = array_map(
        static fn(array $s): array => [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                'name' => $s['name'],
                'url' => nivas_abs_url('/services/' . $s['slug']),
            ],
        ],
        array_values(nivas_services())
    );

    $areas = [
        ['@type' => 'Country', 'name' => 'India'],
        ['@type' => 'State', 'name' => 'Karnataka'],
        ['@type' => 'City', 'name' => 'Bengaluru'],
        ['@type' => 'State', 'name' => 'Telangana'],
        ['@type' => 'City', 'name' => 'Hyderabad'],
        ['@type' => 'State', 'name' => 'Tamil Nadu'],
        ['@type' => 'City', 'name' => 'Chennai'],
        ['@type' => 'City', 'name' => 'Coimbatore'],
        ['@type' => 'State', 'name' => 'Maharashtra'],
        ['@type' => 'City', 'name' => 'Pune'],
        ['@type' => 'City', 'name' => 'Mumbai'],
        ['@type' => 'State', 'name' => 'Kerala'],
        ['@type' => 'City', 'name' => 'Kochi'],
        ['@type' => 'City', 'name' => 'Thiruvananthapuram'],
        ['@type' => 'City', 'name' => 'Kozhikode'],
        ['@type' => 'State', 'name' => 'Andhra Pradesh'],
        ['@type' => 'City', 'name' => 'Vijayawada'],
        ['@type' => 'City', 'name' => 'Visakhapatnam'],
        ['@type' => 'City', 'name' => 'Guntur'],
        ['@type' => 'City', 'name' => 'Tirupati'],
        ['@type' => 'City', 'name' => 'Nellore'],
        ['@type' => 'City', 'name' => 'Delhi NCR'],
        ['@type' => 'City', 'name' => 'Ahmedabad'],
        ['@type' => 'City', 'name' => 'Kolkata'],
        ['@type' => 'State', 'name' => 'Odisha'],
        ['@type' => 'City', 'name' => 'Bhubaneswar'],
    ];

    $localBizAreas = [
        ['@type' => 'City', 'name' => 'Bengaluru'],
        ['@type' => 'State', 'name' => 'Karnataka'],
        ['@type' => 'Country', 'name' => 'India'],
    ];

    $isNonBengaluruLocation = !empty($seo['location']) && (($seo['location']['slug'] ?? '') !== 'bengaluru');

    $knowsAbout = [
        'Invisible Grills',
        'SS 316 Marine-Grade Invisible Grills',
        'SS 304 Stainless Steel Invisible Grills',
        'Balcony Safety Nets',
        'Children Safety Nets',
        'Pigeon Nets',
        'Bird Protection Nets',
        'AC & Duct Protection Nets',
        'Ceiling Pulley Cloth Hangers',
        'Box Cricket & Sports Nets',
        'Anti-Bird Spikes',
        'HDPE Shade Nets',
    ];

    $graph = [
        [
            '@type' => 'Organization',
            '@id' => $orgId,
            'name' => SITE_NAME,
            'alternateName' => ['Invisiline', 'Invisiline Safety Nets', 'Invisiline Invisible Grills', 'invisiline.in'],
            'url' => $origin . '/',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $logoUrl,
                'width' => 607,
                'height' => 160,
            ],
            'image' => nivas_abs_url('/assets/images/icon-512x512.png'),
            'slogan' => SITE_TAGLINE,
            'description' => 'Safety nets, pigeon nets, invisible grills, bird protection and shade net solutions — headquartered in Yeshwanthpur, Bengaluru, with material supply and availability-confirmed enquiries across India.',
            'knowsAbout' => $knowsAbout,
            'telephone' => '+91' . SITE_PHONE_RAW,
            'email' => SITE_EMAIL,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => SITE_OFFICE_STREET,
                'addressLocality' => SITE_OFFICE_CITY,
                'addressRegion' => SITE_OFFICE_STATE,
                'addressCountry' => 'IN',
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+91' . SITE_PHONE_RAW,
                    'email' => SITE_EMAIL,
                    'contactType' => 'sales',
                    'areaServed' => 'IN',
                ],
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+91' . SITE_PHONE_RAW,
                    'email' => SITE_EMAIL_SECONDARY,
                    'contactType' => 'customer service',
                    'areaServed' => 'IN',
                ],
            ],
        ],
    ];

    if (!$isNonBengaluruLocation) {
        $graph[] = [
            '@type' => 'HomeAndConstructionBusiness',
            '@id' => $localBizId,
            'name' => SITE_NAME,
            'url' => $origin . '/',
            'logo' => $logoUrl,
            'image' => nivas_abs_url('/assets/images/hero-invisible-grill.jpg'),
            'priceRange' => '₹₹',
            'knowsAbout' => $knowsAbout,
            'description' => SITE_NAME . ' supplies and installs Garware pigeon nets, balcony safety nets, SS 316/304 invisible grills, AC and duct protection nets, ceiling cloth hangers, sports nets, bird nets, bird spikes and terrace shade nets from Yeshwanthpur, Bengaluru, with Material Supply Only enquiries confirmed individually.',
            'telephone' => '+91' . SITE_PHONE_RAW,
            'email' => SITE_EMAIL,
            'parentOrganization' => ['@id' => $orgId],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => SITE_OFFICE_STREET,
                'addressLocality' => SITE_OFFICE_CITY,
                'addressRegion' => SITE_OFFICE_STATE,
                'addressCountry' => 'IN',
            ],
            'areaServed' => $localBizAreas,
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Safety Netting & Invisible Grill Solutions',
                'itemListElement' => $serviceNames,
            ],
        ];
    }

    $graph[] = [
        '@type' => 'WebSite',
        '@id' => $siteId,
        'url' => $origin . '/',
        'name' => SITE_NAME,
        'alternateName' => ['Invisiline', 'Invisible Grills & Safety Nets', 'invisiline.in'],
        'publisher' => ['@id' => $orgId],
        'inLanguage' => 'en-IN',
    ];
    $graph[] = [
        '@type' => $pageType,
        '@id' => $pageId,
        'url' => $pageUrl,
        'name' => $seo['title'] ?? SITE_NAME,
        'description' => $seo['description'] ?? '',
        'primaryImageOfPage' => [
            '@type' => 'ImageObject',
            'url' => $seo['og_image'] ?? nivas_abs_url('/assets/images/hero-invisible-grill.jpg'),
        ],
        'isPartOf' => ['@id' => $siteId],
        'about' => ['@id' => $orgId],
        'inLanguage' => 'en-IN',
        'potentialAction' => [
            '@type' => 'CommunicateAction',
            'name' => 'Request a Free Quotation',
            'target' => nivas_abs_url('/contact-us#quote-estimator'),
        ],
    ];

    if (!empty($seo['breadcrumbs']) && is_array($seo['breadcrumbs'])) {
        $items = [];
        foreach ($seo['breadcrumbs'] as $index => $crumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['label'],
                'item' => nivas_abs_url($crumb['path']),
            ];
        }
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => $items,
        ];
    }

    if (!empty($seo['service']) && is_array($seo['service'])) {
        $svc = $seo['service'];
        $subOffers = array_map(
            static fn(array $sub): array => [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $sub['title'],
                    'description' => $sub['desc'],
                ],
            ],
            $svc['sub_services'] ?? []
        );

        $serviceNode = [
            '@type' => 'Service',
            '@id' => $canonical . '#service',
            'serviceType' => $svc['name'],
            'category' => $svc['name'],
            'name' => $svc['headline'],
            'description' => $svc['seo_description'],
            'brand' => [
                '@type' => 'Brand',
                'name' => SITE_NAME,
            ],
            'provider' => ['@id' => $orgId],
            'areaServed' => $areas,
            'url' => $canonical,
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => $svc['name'] . ' Applications',
                'itemListElement' => $subOffers,
            ],
            'potentialAction' => [
                '@type' => 'CommunicateAction',
                'name' => 'Request Quote for ' . $svc['name'],
                'target' => $canonical . '#service-quote',
            ],
        ];
        if (!empty($svc['image'])) {
            $serviceNode['image'] = nivas_abs_url('/' . ltrim($svc['image'], '/'));
        }
        if (!empty($seo['keywords'])) {
            $serviceNode['keywords'] = $seo['keywords'];
        }
        $graph[] = $serviceNode;
    }

    if (!empty($seo['location']) && is_array($seo['location'])) {
        $loc = $seo['location'];
        $allSvcMap = nivas_all_services();
        $locOffers = [];
        foreach ($loc['priority_services'] ?? [] as $pSlug) {
            if (isset($allSvcMap[$pSlug])) {
                $pSvc = $allSvcMap[$pSlug];
                $locOffers[] = [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => $pSvc['name'] . ' in ' . $loc['name'],
                        'url' => nivas_abs_url('/services/' . $pSvc['slug']),
                    ],
                ];
            }
        }
        $defaultSvcType = ($loc['coverage_tier'] ?? '') === 'enquiry'
            ? 'Safety Nets, Pigeon Nets & Invisible Grills (Enquiry-Based Coverage)'
            : 'Safety Nets, Pigeon Nets & Invisible Grills';
        $locServiceNode = [
            '@type' => 'Service',
            '@id' => $canonical . '#local-service',
            'serviceType' => $loc['schema_service_type'] ?? $defaultSvcType,
            'name' => $loc['headline'],
            'description' => $loc['seo_description'],
            'provider' => ['@id' => $orgId],
            'areaServed' => [
                '@type' => 'City',
                'name' => $loc['name'],
                'containedInPlace' => [
                    '@type' => 'State',
                    'name' => $loc['state'],
                ],
            ],
            'url' => $canonical,
            'potentialAction' => [
                '@type' => 'CommunicateAction',
                'name' => $loc['cta_primary_label'] ?? ('Check Service Availability in ' . $loc['name']),
                'target' => $canonical . '#city-quote',
            ],
        ];
        if (!empty($seo['og_image'])) {
            $locServiceNode['image'] = $seo['og_image'];
        }
        if ($locOffers !== []) {
            $locServiceNode['hasOfferCatalog'] = [
                '@type' => 'OfferCatalog',
                'name' => 'Protection Services in ' . $loc['name'],
                'itemListElement' => $locOffers,
            ];
        }
        $graph[] = $locServiceNode;
    }

    if (!empty($seo['item_list']) && is_array($seo['item_list'])) {
        $listItems = [];
        foreach ($seo['item_list'] as $idx => $entry) {
            $listItems[] = [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => $entry['name'],
                'url' => $entry['url'],
            ];
        }
        $graph[] = [
            '@type' => 'ItemList',
            '@id' => $canonical . '#itemlist',
            'itemListElement' => $listItems,
        ];
    }

    if (!empty($seo['faqs']) && is_array($seo['faqs'])) {
        $entities = [];
        foreach ($seo['faqs'] as $faq) {
            $entities[] = [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ];
        }
        if ($entities !== []) {
            $graph[] = [
                '@type' => 'FAQPage',
                '@id' => $canonical . '#faq',
                'mainEntity' => $entities,
            ];
        }
    }

    if (!empty($seo['article']) && is_array($seo['article'])) {
        $art = $seo['article'];
        $articleNode = [
            '@type' => 'Article',
            '@id' => $canonical . '#article',
            'headline' => $art['headline'],
            'description' => $art['description'] ?? ($art['meta_description'] ?? ($seo['description'] ?? '')),
            'author' => [
                '@type' => 'Organization',
                'name' => SITE_NAME,
            ],
            'publisher' => ['@id' => $orgId],
            'mainEntityOfPage' => $canonical,
            'datePublished' => $art['published_at'],
            'dateModified' => $art['modified_at'],
            'inLanguage' => 'en-IN',
        ];
        if (!empty($art['image'])) {
            $articleNode['image'] = [nivas_abs_url('/' . ltrim($art['image'], '/'))];
        }
        if (!empty($seo['keywords'])) {
            $articleNode['keywords'] = $seo['keywords'];
        }
        $graph[] = $articleNode;
    }

    if (!empty($seo['video']) && is_array($seo['video'])) {
        $vid = $seo['video'];
        $videoObj = [
            '@type' => 'VideoObject',
            '@id' => $canonical . '#awareness-video',
            'name' => $vid['name'],
            'description' => $vid['description'],
            'thumbnailUrl' => [$vid['thumbnail']],
            'contentUrl' => $vid['content_url'],
            'uploadDate' => $vid['upload_date'],
            'inLanguage' => 'en-IN',
            'publisher' => ['@id' => $orgId],
        ];
        if (!empty($vid['embed_url'])) {
            $videoObj['embedUrl'] = $vid['embed_url'];
        }
        if (!empty($vid['duration'])) {
            $videoObj['duration'] = $vid['duration'];
        }
        $graph[] = $videoObj;
    }

    return [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
}

function nivas_render_seo_head(array $seo): void
{
    $title = $seo['title'] ?? (SITE_NAME . ' | ' . SITE_TAGLINE);
    $description = $seo['description'] ?? 'Safety. Protection. Peace of Mind. Complete protection solutions across India — Garware safety nets, pigeon nets, invisible grills, cloth hangers, sports nets & shade nets.';
    $canonical = array_key_exists('canonical', $seo) ? (string) $seo['canonical'] : nivas_abs_url('/');
    $robots = $seo['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $ogType = $seo['og_type'] ?? 'website';
    $ogImage = $seo['og_image'] ?? nivas_abs_url('/assets/images/hero-invisible-grill.jpg');
    $ogImageType = str_ends_with(strtolower($ogImage), '.png') ? 'image/png' : (str_ends_with(strtolower($ogImage), '.webp') ? 'image/webp' : 'image/jpeg');
    $ogImageWidth = (string) ($seo['og_image_width'] ?? '1280');
    $ogImageHeight = (string) ($seo['og_image_height'] ?? '714');
    $ogImageAlt = $seo['og_image_alt'] ?? (SITE_NAME . ' safety net and invisible grill architectural installation');
    $keywords = $seo['keywords'] ?? 'Invisiline Invisible Grills & Safety Nets, safety nets India, pigeon nets India, invisible grills India, safety nets Bengaluru, invisible grills Hyderabad, safety nets Chennai, invisible grills Pune, safety nets Mumbai, safety nets Kerala';
    $geoRegion = $seo['geo_region'] ?? 'IN';
    $geoPlacename = $seo['geo_placename'] ?? 'Yeshwanthpur, Bengaluru, Karnataka & Pan-India Enquiries';
    $articleMeta = $seo['article'] ?? null;
    $seo['og_image'] = $ogImage;
    $schema = nivas_build_schema_graph($seo);
    ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<meta name="keywords" content="<?= e($keywords) ?>">
<meta name="robots" content="<?= e($robots) ?>">
<meta name="googlebot" content="<?= e($robots) ?>">
<meta name="author" content="<?= e(SITE_NAME) ?>">
<meta name="format-detection" content="telephone=yes">
<meta name="theme-color" content="<?= e(THEME_COLOR) ?>">
<?php if (GSC_SITE_VERIFICATION !== ''): ?>
<meta name="google-site-verification" content="<?= e(GSC_SITE_VERIFICATION) ?>">
<?php endif; ?>

<!-- Geographic & Local Search Signals -->
<meta name="geo.region" content="<?= e($geoRegion) ?>">
<meta name="geo.placename" content="<?= e($geoPlacename) ?>">
<meta name="coverage" content="<?= e(SITE_COVERAGE) ?>">
<meta name="distribution" content="global">
<meta name="rating" content="general">

<?php if ($canonical !== ''): ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="en-in" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($canonical) ?>">
<?php endif; ?>

<!-- Open Graph & WhatsApp / Facebook Rich Preview -->
<meta property="og:locale" content="en_IN">
<meta property="og:type" content="<?= e($ogType) ?>">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<?php if ($canonical !== ''): ?>
<meta property="og:url" content="<?= e($canonical) ?>">
<?php endif; ?>
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:secure_url" content="<?= e($ogImage) ?>">
<meta property="og:image:type" content="<?= e($ogImageType) ?>">
<meta property="og:image:width" content="<?= e($ogImageWidth) ?>">
<meta property="og:image:height" content="<?= e($ogImageHeight) ?>">
<meta property="og:image:alt" content="<?= e($ogImageAlt) ?>">
<?php if (is_array($articleMeta)): ?>
<meta property="article:published_time" content="<?= e($articleMeta['published_at']) ?>">
<meta property="article:modified_time" content="<?= e($articleMeta['modified_at']) ?>">
<?php endif; ?>
<meta property="business:contact_data:phone_number" content="+91<?= e(SITE_PHONE_RAW) ?>">
<meta property="business:contact_data:email" content="<?= e(SITE_EMAIL) ?>">
<meta property="business:contact_data:locality" content="<?= e(SITE_OFFICE_CITY) ?>">
<meta property="business:contact_data:region" content="<?= e(SITE_OFFICE_STATE) ?>">
<meta property="business:contact_data:country_name" content="India">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($description) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<meta name="twitter:image:alt" content="<?= e($ogImageAlt) ?>">

<!-- Icons & Manifest (Google Search compliant square 48px-multiple icons with stable URLs) -->
<link rel="icon" type="image/png" sizes="48x48" href="<?= e(nivas_abs_url('/assets/images/favicon-48x48.png')) ?>">
<link rel="icon" type="image/png" sizes="96x96" href="<?= e(nivas_abs_url('/assets/images/favicon-96x96.png')) ?>">
<link rel="icon" type="image/png" sizes="144x144" href="<?= e(nivas_abs_url('/assets/images/favicon-144x144.png')) ?>">
<link rel="icon" type="image/png" sizes="192x192" href="<?= e(nivas_abs_url('/assets/images/icon-192x192.png')) ?>">
<link rel="icon" href="<?= e(nivas_abs_url('/favicon.ico')) ?>" sizes="48x48">
<link rel="shortcut icon" href="<?= e(nivas_abs_url('/favicon.ico')) ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?= e(nivas_abs_url('/assets/images/apple-touch-icon.png')) ?>">
<link rel="manifest" href="<?= e(nivas_url('/site.webmanifest')) ?>">
<meta name="apple-mobile-web-app-title" content="<?= e(SITE_NAME) ?>">
<meta name="application-name" content="<?= e(SITE_NAME) ?>">
<meta name="msapplication-TileColor" content="<?= e(THEME_COLOR) ?>">
<meta name="msapplication-TileImage" content="<?= e(nivas_abs_url('/assets/images/mstile-150x150.png')) ?>">
<meta name="msapplication-config" content="<?= e(nivas_url('/browserconfig.xml')) ?>">

<!-- Typography & Styles (non-render-blocking font loading + preloaded LCP hero where set) -->
<?php if (!empty($seo['preload_hero'])): ?>
<link rel="preload" as="image" href="<?= e($seo['preload_hero']) ?>" fetchpriority="high">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet"></noscript>
<!-- Styles & Motion Progressive Class -->
<script>document.documentElement.classList.add('js-anim-ready');</script>
<link rel="stylesheet" href="<?= e(nivas_asset('assets/css/style.css')) ?>">
<?php if (!empty($seo['extra_stylesheets']) && is_array($seo['extra_stylesheets'])): ?>
<?php foreach ($seo['extra_stylesheets'] as $extraCss): ?>
<?php $extraCssStr = (string) $extraCss; $extraCssHref = preg_match('#^https?://#i', $extraCssStr) ? $extraCssStr : nivas_asset($extraCssStr); ?>
<link rel="stylesheet" href="<?= e($extraCssHref) ?>">
<?php endforeach; ?>
<?php endif; ?>
<?php if (!empty($seo['extra_scripts']) && is_array($seo['extra_scripts'])): ?>
<?php foreach ($seo['extra_scripts'] as $extraJs): ?>
<script src="<?= e(nivas_asset((string) $extraJs)) ?>" defer></script>
<?php endforeach; ?>
<?php endif; ?>

<!-- Structured Data JSON-LD -->
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<?php if (GA4_MEASUREMENT_ID !== ''): ?>
<!-- Google Analytics 4 (only loaded when GA4_MEASUREMENT_ID is configured) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(GA4_MEASUREMENT_ID) ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', <?= json_encode(GA4_MEASUREMENT_ID, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>, { anonymize_ip: true });
</script>
<?php endif; ?>
<?php
}
