<?php
declare(strict_types=1);

/**
 * Centralized Photo & Video Gallery Catalog for Invisiline.
 *
 * HOW TO POST NEW PHOTOS OR VIDEOS EASILY:
 * Option 1 (Recommended — No Code Edits):
 *   Drop .jpg / .jpeg / .png / .webp photos or .mp4 / .webm videos into:
 *   assets/gallery/<service-slug>/   (e.g. assets/gallery/invisible-grills/balcony-whitefield.jpg)
 *   Valid <service-slug> folders match any service slug in config/services_data.php:
 *   safety-nets, pigeon-nets, invisible-grills, cloth-hangers, sports-nets,
 *   bird-nets, bird-spikes, shade-nets, ac-duct-protection
 *
 * Option 2 (Custom Caption / Location / YouTube Link):
 *   Add an entry directly to the $curated array below with 'media_type' => 'image' | 'video' | 'youtube'.
 */
function nivas_gallery_items(): array
{
    $allServices = nivas_all_services();

    $curated = [
        [
            'id' => 'video-invisiline-showcase',
            'media_type' => 'video',
            'src' => 'assets/videos/video1.mp4',
            'poster' => 'assets/images/hero-invisible-grill.jpg',
            'category' => 'invisible-grills',
            'category_label' => 'Invisible Grills & Nets',
            'title' => 'Invisiline Installations Overview — Safety Nets, Pigeon Nets & Invisible Grills',
            'location' => 'Pan-India Showcase',
            'caption' => 'Visual overview showcasing clean balcony invisible grills, Garware pigeon nets, child safety nets and architectural protection installations across Indian apartments.',
            'alt' => 'Invisiline installation overview video frame',
            'width' => 1920,
            'height' => 1080,
            'featured' => true,
        ],
        [
            'id' => 'photo-hero-invisible-grill',
            'media_type' => 'image',
            'src' => 'assets/images/hero-invisible-grill.jpg',
            'category' => 'invisible-grills',
            'category_label' => 'Invisible Grills',
            'title' => 'Modern High-Rise Balcony Vertical Invisible Grill Finish',
            'location' => 'Bengaluru / Metro High-Rise',
            'caption' => 'Representative panoramic balcony secured with slender vertical SS 316/304 cables while keeping daylight and skyline views completely unobstructed.',
            'alt' => 'Sunlit Indian apartment balcony secured with sleek vertical stainless steel invisible grills',
            'width' => 1280,
            'height' => 714,
        ],
        [
            'id' => 'photo-service-invisible-grills',
            'media_type' => 'image',
            'src' => 'assets/images/service-invisible-grills.jpg',
            'category' => 'invisible-grills',
            'category_label' => 'Invisible Grills',
            'title' => 'Anodized Aluminium Channel & Nylon-Sheathed SS Cables',
            'location' => 'Bengaluru & Coastal Projects',
            'caption' => 'Close-up architectural detail of tensioned stainless steel cables anchored inside dark powder-coated aluminium perimeter tracks.',
            'alt' => 'Close-up of tensioned stainless steel invisible grill cables in dark architectural aluminium track',
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-service-safety-nets',
            'media_type' => 'image',
            'src' => 'assets/images/service-safety-nets.jpg',
            'category' => 'safety-nets',
            'category_label' => 'Safety Nets',
            'title' => 'Knotted Nylon Balcony & Children Safety Net',
            'location' => 'Apartments Across India',
            'caption' => 'Heavy-duty knotted safety net laced onto perimeter border ropes for added child, family and pet protection on upper-floor balconies.',
            'alt' => 'High-rise residential balcony protected with knotted nylon child safety net and anchored border rope',
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-service-pigeon-nets',
            'media_type' => 'image',
            'src' => 'assets/images/service-pigeon-nets.jpg',
            'category' => 'pigeon-nets',
            'category_label' => 'Pigeon Nets',
            'title' => 'Low-Visibility Garware UV HDPE Balcony Pigeon Net',
            'location' => 'Residential Apartments',
            'caption' => 'Taut monofilament UV-stabilized pigeon netting allowing bright natural breeze and daylight while excluding pigeons safely.',
            'alt' => 'Modern apartment balcony fitted with clean UV-stabilized pigeon protection netting',
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-service-ac-duct-bird-nets',
            'media_type' => 'image',
            'src' => 'assets/images/service-bird-nets.jpg',
            'category' => 'ac-duct-protection',
            'category_label' => 'AC & Duct Protection',
            'title' => 'Apartment Utility Shaft & Duct Pigeon Exclusion Netting',
            'location' => 'Multi-Storey Service Shafts',
            'caption' => 'Black UV-stabilized HDPE bird netting fitted cleanly across dim plumbing ducts and split-AC pockets without trapping condenser heat.',
            'alt' => 'Apartment ventilation shaft cleanly sealed with black UV-treated HDPE bird exclusion netting',
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-service-bird-nets-general',
            'media_type' => 'image',
            'src' => 'assets/images/service-bird-nets.jpg',
            'category' => 'bird-nets',
            'category_label' => 'Bird Nets',
            'title' => 'All-Species Fine-Aperture Duct & Warehouse Bird Net',
            'location' => 'Commercial & Residential Ducts',
            'caption' => 'Tailored 20–25 mm sparrow mesh and 38–50 mm pigeon/crow netting engineered for ventilated industrial shafts, sheds and skylights.',
            'alt' => 'Ventilation shaft sealed with black UV-resistant HDPE bird netting',
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-service-cloth-hangers',
            'media_type' => 'image',
            'src' => 'assets/images/service-cloth-hangers.jpg',
            'category' => 'cloth-hangers',
            'category_label' => 'Cloth Hangers',
            'title' => 'Ceiling-Mounted SS Pulley Cloth Drying Hanger',
            'location' => 'Utility Balconies',
            'caption' => 'Independent pulley-operated stainless steel rods keeping wet laundry neatly elevated overhead to free up balcony floor space.',
            'alt' => 'Modern apartment utility area with ceiling-mounted stainless steel pulley cloth drying hanger',
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-service-sports-nets',
            'media_type' => 'image',
            'src' => 'assets/images/service-sports-nets.jpg',
            'category' => 'sports-nets',
            'category_label' => 'Sports Nets',
            'title' => 'Box Cricket Turf & Practice Net Enclosure',
            'location' => 'Rooftops & Academies',
            'caption' => 'UV-stabilized Garware knotted sports netting rigged along tensioned GI wire ropes for high-impact box cricket and practice bays.',
            'alt' => 'Outdoor box cricket practice net enclosure with green turf and taut high-density netting',
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-service-bird-spikes',
            'media_type' => 'image',
            'src' => 'assets/images/service-bird-spikes.jpg',
            'category' => 'bird-spikes',
            'category_label' => 'Bird Spikes',
            'title' => 'Polycarbonate & SS 304 Pin Anti-Bird Ledge Spikes',
            'location' => 'Parapets, AC Tops & Sills',
            'caption' => 'Blunt-tipped humane spikes fitted neatly along exterior concrete ledges, window sills and signboard beams to prevent roosting.',
            'alt' => 'Clean stainless steel and polycarbonate bird deterrent spikes neatly installed on building ledge',
            'width' => 800,
            'height' => 597,
        ],
        [
            'id' => 'photo-service-shade-nets',
            'media_type' => 'image',
            'src' => 'assets/images/service-shade-nets.jpg',
            'category' => 'shade-nets',
            'category_label' => 'Shade Nets',
            'title' => 'UV-Stabilized 50%–90% HDPE Terrace & Parking Shade Net',
            'location' => 'Terraces & Parking Bays',
            'caption' => 'Breathable UV-resistant green HDPE canopy reducing harsh solar glare while letting hot air escape upward across roofs and gardens.',
            'alt' => 'Rooftop terrace canopy fitted with taut UV-resistant green HDPE shade netting on steel framing',
            'width' => 800,
            'height' => 597,
        ],
    ];

    // Include dedicated sub-service application illustrations under safety-nets
    if (isset($allServices['safety-nets']['sub_services'])) {
        foreach ($allServices['safety-nets']['sub_services'] as $sIdx => $sub) {
            if (!empty($sub['image'])) {
                $curated[] = [
                    'id' => 'sub-safety-' . $sIdx,
                    'media_type' => 'image',
                    'src' => $sub['image'],
                    'category' => 'safety-nets',
                    'category_label' => 'Safety Nets',
                    'title' => $sub['title'] . ' — Application Illustration',
                    'location' => 'Application Guide',
                    'caption' => $sub['desc'],
                    'alt' => $sub['image_alt'] ?? $sub['title'],
                    'width' => 800,
                    'height' => 600,
                ];
            }
        }
    }

    // Auto-discover any newly uploaded site photos or .mp4 videos in assets/gallery/<service-slug>/
    $galleryDir = ROOT_DIR . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'gallery';
    if (is_dir($galleryDir)) {
        $imgExt = ['jpg', 'jpeg', 'png', 'webp'];
        $vidExt = ['mp4', 'webm'];
        foreach ($allServices as $slug => $svc) {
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
                $humanTitle = ucwords(str_replace(['-', '_'], ' ', pathinfo($file, PATHINFO_FILENAME)));
                $curated[] = [
                    'id' => 'upload-' . $slug . '-' . substr(md5($file), 0, 8),
                    'media_type' => $isVid ? 'video' : 'image',
                    'src' => 'assets/gallery/' . $slug . '/' . $file,
                    'poster' => $isVid ? $svc['image'] : '',
                    'category' => $slug,
                    'category_label' => $svc['short_name'],
                    'title' => $humanTitle . ' — ' . $svc['short_name'],
                    'location' => 'Uploaded Site Media',
                    'caption' => 'Invisiline ' . $svc['name'] . ' installation & product media.',
                    'alt' => $humanTitle . ' — ' . $svc['name'] . ' by Invisiline',
                    'width' => $isVid ? 1280 : 800,
                    'height' => $isVid ? 720 : 600,
                ];
            }
        }
    }

    return $curated;
}
