<?php
declare(strict_types=1);

/**
 * Centralized Categorical Photo & Video Gallery Catalog for Invisiline Invisible Grills & Safety Nets.
 *
 * HOW TO POST UP TO 10+ PHOTOS OR VIDEOS PER SERVICE:
 * Option 1 (Recommended — Zero Code Edits):
 *   Drop .jpg / .jpeg / .png / .webp images or .mp4 / .webm videos into:
 *     assets/gallery/<service-slug>/
 *   Folders ready to use:
 *     assets/gallery/invisible-grills/
 *     assets/gallery/safety-nets/
 *     assets/gallery/pigeon-nets/
 *     assets/gallery/ac-duct-protection/
 *     assets/gallery/cloth-hangers/
 *     assets/gallery/sports-nets/
 *     assets/gallery/bird-nets/
 *     assets/gallery/bird-spikes/
 *     assets/gallery/shade-nets/
 *
 * Option 2 (Custom File Path or YouTube Embed):
 *   Add an entry below with 'category', 'media_type' ('image' | 'video' | 'youtube'), and 'src'.
 */
function nivas_gallery_category_order(): array
{
    return [
        'invisible-grills' => 'Invisible Grills',
        'safety-nets' => 'Safety Nets',
        'pigeon-nets' => 'Pigeon Nets',
        'ac-duct-protection' => 'AC & Duct Protection',
        'cloth-hangers' => 'Cloth Hangers',
        'sports-nets' => 'Sports Nets',
        'bird-nets' => 'Bird Nets',
        'bird-spikes' => 'Bird Spikes',
        'shade-nets' => 'Shade Nets',
    ];
}

function nivas_gallery_items(): array
{
    $categories = nivas_gallery_category_order();
    $allServices = nivas_all_services();

    $baseMedia = [
        // [
        //     'id' => 'video-brand-showcase',
        //     'media_type' => 'video',
        //     'src' => 'assets/videos/video1.mp4',
        //     'poster' => 'assets/images/hero-invisible-grill.jpg',
        //     'category' => 'invisible-grills',
        //     'category_label' => 'Invisible Grills',
        //     'alt' => SITE_NAME . ' video showcase',
        //     'width' => 1280,
        //     'height' => 720,
        // ],
        [
            'id' => 'photo-invisible-grill-1',
            'media_type' => 'image',
            'src' => 'assets/images/hero-invisible-grill.jpg',
            'category' => 'invisible-grills',
            'category_label' => 'Invisible Grills',
            'alt' => 'Vertical stainless steel balcony invisible grills — ' . SITE_NAME,
            'width' => 1280,
            'height' => 714,
        ],
        [
            'id' => 'photo-invisible-grill-2',
            'media_type' => 'image',
            'src' => 'assets/images/service-invisible-grills.jpg',
            'category' => 'invisible-grills',
            'category_label' => 'Invisible Grills',
            'alt' => 'SS 316 invisible grill cables in aluminium track — ' . SITE_NAME,
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-safety-nets-1',
            'media_type' => 'image',
            'src' => 'assets/images/service-safety-nets.jpg',
            'category' => 'safety-nets',
            'category_label' => 'Safety Nets',
            'alt' => 'Balcony and children safety net installation — ' . SITE_NAME,
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-pigeon-nets-1',
            'media_type' => 'image',
            'src' => 'assets/images/service-pigeon-nets.jpg',
            'category' => 'pigeon-nets',
            'category_label' => 'Pigeon Nets',
            'alt' => 'UV HDPE balcony pigeon net installation — ' . SITE_NAME,
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-ac-duct-1',
            'media_type' => 'image',
            'src' => 'assets/images/service-bird-nets.jpg',
            'category' => 'ac-duct-protection',
            'category_label' => 'AC & Duct Protection',
            'alt' => 'AC pocket and apartment shaft bird net installation — ' . SITE_NAME,
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-cloth-hangers-1',
            'media_type' => 'image',
            'src' => 'assets/images/service-cloth-hangers.jpg',
            'category' => 'cloth-hangers',
            'category_label' => 'Cloth Hangers',
            'alt' => 'Ceiling-mounted pulley cloth drying hanger — ' . SITE_NAME,
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-sports-nets-1',
            'media_type' => 'image',
            'src' => 'assets/images/service-sports-nets.jpg',
            'category' => 'sports-nets',
            'category_label' => 'Sports Nets',
            'alt' => 'Box cricket and turf sports net enclosure — ' . SITE_NAME,
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-bird-nets-1',
            'media_type' => 'image',
            'src' => 'assets/images/service-bird-nets.jpg',
            'category' => 'bird-nets',
            'category_label' => 'Bird Nets',
            'alt' => 'Anti-bird duct and skylight netting — ' . SITE_NAME,
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-bird-spikes-1',
            'media_type' => 'image',
            'src' => 'assets/images/service-bird-spikes.jpg',
            'category' => 'bird-spikes',
            'category_label' => 'Bird Spikes',
            'alt' => 'Stainless steel and polycarbonate bird spikes — ' . SITE_NAME,
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-shade-nets-1',
            'media_type' => 'image',
            'src' => 'assets/images/service-shade-nets.jpg',
            'category' => 'shade-nets',
            'category_label' => 'Shade Nets',
            'alt' => 'Rooftop terrace and parking HDPE shade net — ' . SITE_NAME,
            'width' => 800,
            'height' => 597,
        ],
    ];

    // Auto-discover uploaded files from assets/gallery/<service-slug>/
    $uploaded = [];
    $galleryDir = ROOT_DIR . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'gallery';
    if (is_dir($galleryDir)) {
        $imgExt = ['jpg', 'jpeg', 'png', 'webp'];
        $vidExt = ['mp4', 'webm'];
        foreach ($categories as $slug => $label) {
            $subDir = $galleryDir . DIRECTORY_SEPARATOR . $slug;
            if (!is_dir($subDir)) {
                continue;
            }
            $files = scandir($subDir) ?: [];
            natsort($files);
            foreach ($files as $file) {
                if ($file === '.' || $file === '..') {
                    continue;
                }
                $fullPath = $subDir . DIRECTORY_SEPARATOR . $file;
                if (!is_file($fullPath)) {
                    continue;
                }
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $isVid = in_array($ext, $vidExt, true);
                $isImg = in_array($ext, $imgExt, true);
                if (!$isVid && !$isImg) {
                    continue;
                }
                $imgW = $isVid ? 1280 : 800;
                $imgH = $isVid ? 720 : 600;
                if ($isImg) {
                    $sizeInfo = @getimagesize($fullPath);
                    if (is_array($sizeInfo) && !empty($sizeInfo[0]) && !empty($sizeInfo[1])) {
                        $imgW = (int) $sizeInfo[0];
                        $imgH = (int) $sizeInfo[1];
                    }
                }
                $stem = pathinfo($file, PATHINFO_FILENAME);
                $readable = ucwords(str_replace(['-', '_'], ' ', $stem));
                $readable = preg_replace('/\bAc\b/', 'AC', (string) $readable);
                $altText = $isImg
                    ? ($readable . ' — ' . SITE_NAME)
                    : ($label . ' installation media — ' . SITE_NAME);
                $svcPoster = $allServices[$slug]['image'] ?? 'assets/images/hero-invisible-grill.jpg';
                $uploaded[] = [
                    'id' => 'upload-' . $slug . '-' . substr(md5($file), 0, 8),
                    'media_type' => $isVid ? 'video' : 'image',
                    'src' => 'assets/gallery/' . $slug . '/' . $file,
                    'poster' => $isVid ? $svcPoster : '',
                    'category' => $slug,
                    'category_label' => $label,
                    'alt' => $altText,
                    'width' => $imgW,
                    'height' => $imgH,
                ];
            }
        }
    }

    // Group in canonical category order; show newly uploaded folder media first within each category
    $byCategory = [];
    foreach ($categories as $slug => $label) {
        $byCategory[$slug] = [];
    }
    foreach ($uploaded as $item) {
        $byCategory[$item['category']][] = $item;
    }
    foreach ($baseMedia as $item) {
        $slug = $item['category'];
        if (!isset($byCategory[$slug])) {
            $byCategory[$slug] = [];
        }
        $byCategory[$slug][] = $item;
    }

    $ordered = [];
    foreach ($byCategory as $slug => $list) {
        foreach ($list as $item) {
            $ordered[] = $item;
        }
    }

    return $ordered;
}

function nivas_gallery_sections(): array
{
    $categories = nivas_gallery_category_order();
    $allServices = nivas_all_services();
    $items = nivas_gallery_items();

    $sections = [];
    foreach ($categories as $slug => $label) {
        $sections[$slug] = [
            'slug' => $slug,
            'label' => $label,
            'service_url' => isset($allServices[$slug]) ? nivas_url('/services/' . $slug) : nivas_url('/services'),
            'items' => [],
        ];
    }

    foreach ($items as $item) {
        $slug = $item['category'];
        if (!isset($sections[$slug])) {
            $sections[$slug] = [
                'slug' => $slug,
                'label' => $item['category_label'],
                'service_url' => nivas_url('/services'),
                'items' => [],
            ];
        }
        $sections[$slug]['items'][] = $item;
    }

    return array_filter($sections, static fn(array $sec): bool => !empty($sec['items']));
}
