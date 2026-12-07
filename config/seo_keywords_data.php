<?php
declare(strict_types=1);

/**
 * Reusable Invisiline SEO Keyword Cluster & Bengaluru Locality Registry.
 * Sourced from docs/seo/Nivas_Enterprises_SEO_Keyword_Master.xlsx (982 entries, all rebranded cleanly for Invisiline).
 * Note: All keyword search-volume metrics are marked 'Needs validation' pending verified Search Console / Keyword Planner data.
 */

function nivas_bengaluru_locality_zones(): array
{
    return [
        'West & North-West Bengaluru (Yeshwanthpur Office Zone)' => ['Yeshwanthpur', 'Rajajinagar', 'Malleshwaram', 'Mathikere', 'Jalahalli', 'Jalahalli East', 'Jalahalli West', 'Peenya', 'Dasarahalli', 'Mahalakshmi Layout', 'Basaveshwaranagar', 'Vijayanagar', 'Nagarbhavi'],
        'North Bengaluru & Airport Corridor' => ['Hebbal', 'RT Nagar', 'Sanjaynagar', 'Yelahanka', 'Vidyaranyapura', 'Sahakara Nagar', 'Thanisandra', 'Kalyan Nagar', 'Kammanahalli', 'Hennur', 'Banaswadi', 'Horamavu'],
        'Central & Old Bengaluru' => ['Seshadripuram', 'Sadashivanagar', 'Indiranagar', 'Domlur', 'CV Raman Nagar'],
        'East & IT Corridor Bengaluru' => ['Whitefield', 'Marathahalli', 'Bellandur', 'Sarjapur Road', 'KR Puram', 'Hoodi', 'Brookefield', 'Kadugodi', 'Mahadevapura'],
        'South Bengaluru & Electronic City' => ['Koramangala', 'HSR Layout', 'BTM Layout', 'Jayanagar', 'JP Nagar', 'Banashankari', 'Basavanagudi', 'Uttarahalli', 'RR Nagar', 'Kengeri', 'Bommanahalli', 'Bannerghatta Road', 'Electronic City'],
    ];
}

function nivas_bengaluru_localities_all(): array
{
    $all = [];
    foreach (nivas_bengaluru_locality_zones() as $zoneList) {
        foreach ($zoneList as $loc) {
            $all[] = $loc;
        }
    }
    return $all;
}

function nivas_keyword_clusters(): array
{
    return [
        '/' => [
            'groups' => ['Brand / general'],
            'workbook_urls' => ['/'],
            'total_mapped' => 10,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['Invisiline invisible grills', 'Invisiline pigeon nets', 'Invisiline safety nets', 'balcony safety net free quotation Bangalore', 'invisible grill contact number Bangalore', 'invisible grill free site visit Bangalore', 'pigeon net contact number Bangalore', 'pigeon net free site visit Bangalore', 'professional pigeon net installation company Bangalore', 'safety net installation contact number Bangalore'],
        ],
        '/blog/ac-outdoor-unit-pigeon-protection' => [
            'groups' => ['AC and duct protection'],
            'workbook_urls' => ['/blog/ac-outdoor-unit-pigeon-protection/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['how to protect AC outdoor unit from pigeons'],
        ],
        '/blog/balcony-safety-net-guide' => [
            'groups' => ['Balcony and general safety nets'],
            'workbook_urls' => ['/blog/best-balcony-safety-net/', '/blog/why-balcony-safety-nets/'],
            'total_mapped' => 2,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['best safety net for apartment balcony', 'why install balcony safety nets'],
        ],
        '/blog/best-pigeon-net-for-balcony' => [
            'groups' => ['Pigeon safety nets'],
            'workbook_urls' => ['/blog/best-pigeon-net-for-balcony/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['which pigeon net is best for balcony'],
        ],
        '/blog/ceiling-cloth-hanger-guide' => [
            'groups' => ['Ceiling cloth hangers'],
            'workbook_urls' => ['/blog/ceiling-cloth-hanger-guide/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['ceiling cloth hanger installation guide'],
        ],
        '/blog/child-safety-net-guide' => [
            'groups' => ['Balcony and general safety nets'],
            'workbook_urls' => ['/blog/child-safety-net-guide/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['how to choose child safety net for balcony'],
        ],
        '/blog/clean-pigeon-safety-nets' => [
            'groups' => ['Pigeon safety nets'],
            'workbook_urls' => ['/blog/clean-pigeon-safety-nets/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['how to clean pigeon safety nets'],
        ],
        '/blog/duct-pigeon-protection' => [
            'groups' => ['AC and duct protection'],
            'workbook_urls' => ['/blog/duct-pigeon-protection/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['how to protect apartment duct from pigeons'],
        ],
        '/blog/invisible-grill-maintenance' => [
            'groups' => ['Invisible grills'],
            'workbook_urls' => ['/blog/invisible-grill-maintenance/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['how to maintain invisible grills'],
        ],
        '/blog/invisible-grill-price-bangalore' => [
            'groups' => ['Invisible grills'],
            'workbook_urls' => ['/blog/invisible-grill-price-bangalore/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['invisible grill price in Bangalore'],
        ],
        '/blog/invisible-grill-safety' => [
            'groups' => ['Invisible grills'],
            'workbook_urls' => ['/blog/invisible-grill-safety/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['are invisible grills safe for balconies'],
        ],
        '/blog/invisible-grill-vs-traditional-grill' => [
            'groups' => ['Invisible grills'],
            'workbook_urls' => ['/blog/invisible-grill-vs-traditional-grill/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['invisible grill vs traditional grill'],
        ],
        '/blog/pet-safety-net-guide' => [
            'groups' => ['Balcony and general safety nets'],
            'workbook_urls' => ['/blog/pet-safety-net-guide/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['pet safety net for apartment balcony'],
        ],
        '/blog/pigeon-net-installation-cost' => [
            'groups' => ['Pigeon safety nets'],
            'workbook_urls' => ['/blog/pigeon-net-installation-cost/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['pigeon net installation cost in Bangalore'],
        ],
        '/blog/pigeon-net-lifespan' => [
            'groups' => ['Pigeon safety nets'],
            'workbook_urls' => ['/blog/pigeon-net-lifespan/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['how long do pigeon nets last'],
        ],
        '/blog/pigeon-net-vs-bird-spikes' => [
            'groups' => ['Pigeon safety nets'],
            'workbook_urls' => ['/blog/pigeon-net-vs-bird-spikes/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['pigeon net vs bird spikes'],
        ],
        '/blog/stop-pigeons-entering-balcony' => [
            'groups' => ['Bird protection nets', 'Pigeon safety nets'],
            'workbook_urls' => ['/blog/balcony-bird-problem-solutions/', '/blog/stop-pigeons-entering-balcony/'],
            'total_mapped' => 2,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['balcony bird problem solutions', 'how to stop pigeons from entering balcony'],
        ],
        '/blog/terrace-cricket-practice-net' => [
            'groups' => ['Sports nets'],
            'workbook_urls' => ['/blog/terrace-cricket-practice-net/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['cricket practice net installation for terrace'],
        ],
        '/blog/what-are-invisible-grills' => [
            'groups' => ['Invisible grills'],
            'workbook_urls' => ['/blog/what-are-invisible-grills/'],
            'total_mapped' => 1,
            'high_priority' => 0,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['what are invisible grills'],
        ],
        '/services/ac-duct-protection' => [
            'groups' => ['AC and duct protection'],
            'workbook_urls' => ['/ac-duct-pigeon-nets-bangalore/'],
            'total_mapped' => 123,
            'high_priority' => 25,
            'locality_variants' => 106,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['AC outdoor unit pigeon net Bangalore', 'AC pigeon protection net', 'bird protection net for duct', 'duct area pigeon net installation', 'duct pigeon safety net', 'pigeon net for AC unit', 'pigeon net for apartment duct', 'pigeon net for duct area Bangalore', 'ventilation duct bird net', 'AC compressor pigeon net', 'AC outdoor bird protection net', 'building duct bird protection', 'duct mesh installation Bangalore', 'pigeon net for open duct area', 'pigeon net for service duct', 'pigeon net for ventilation windows', 'pigeon protection for AC compressor'],
        ],
        '/services/bird-nets' => [
            'groups' => ['Bird protection nets'],
            'workbook_urls' => ['/bird-protection-nets-bangalore/'],
            'total_mapped' => 137,
            'high_priority' => 35,
            'locality_variants' => 106,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['anti bird net Bangalore', 'anti bird net installation', 'bird control net', 'bird net Bangalore', 'bird net for AC outdoor unit', 'bird net for balcony', 'bird net for buildings', 'bird net for terrace', 'bird net for windows', 'bird net installation Bangalore', 'bird net installation charges', 'bird net installer near me', 'bird net near me', 'bird net price', 'bird net quotation', 'bird nets Bangalore', 'bird proof balcony', 'bird protection net Bangalore', 'bird protection net installation', 'bird deterrent net', 'bird droppings prevention balcony', 'bird exclusion net', 'bird nesting prevention net', 'bird net for apartment', 'bird net for commercial buildings', 'bird net for duct area', 'bird net for open spaces', 'bird net for residential buildings', 'bird protection solutions Bangalore', 'prevent birds entering balcony', 'prevent pigeons nesting'],
        ],
        '/services/cloth-hangers' => [
            'groups' => ['Ceiling cloth hangers'],
            'workbook_urls' => ['/ceiling-cloth-hangers-bangalore/'],
            'total_mapped' => 24,
            'high_priority' => 14,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['balcony cloth hanger', 'ceiling cloth drying hanger', 'ceiling cloth hanger Bangalore', 'ceiling cloth hanger for balcony', 'ceiling cloth hanger installation', 'ceiling cloth hanger installation charges', 'ceiling cloth hanger installer Bangalore', 'ceiling cloth hanger price', 'ceiling cloth hanger quotation', 'ceiling clothes drying hanger', 'ceiling mounted clothes hanger', 'cloth hanger installation Bangalore', 'clothes drying system for balcony', 'pulley cloth hanger Bangalore', 'apartment cloth hanger', 'automatic cloth hanger', 'clothes drying hanger installation', 'clothes drying rack Bangalore', 'foldable clothes hanger', 'manual ceiling cloth hanger', 'modern ceiling cloth hanger', 'retractable clothes hanger', 'space saving cloth hanger', 'wall mounted cloth hanger'],
        ],
        '/services/invisible-grills' => [
            'groups' => ['Invisible grills'],
            'workbook_urls' => ['/invisible-grills-bangalore/'],
            'total_mapped' => 251,
            'high_priority' => 55,
            'locality_variants' => 212,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['SS invisible grill', 'balcony invisible grill', 'invisible balcony protection', 'invisible grill Bangalore', 'invisible grill contractor Bangalore', 'invisible grill cost', 'invisible grill dealers Bangalore', 'invisible grill for apartment balcony', 'invisible grill for balcony', 'invisible grill for high rise apartments', 'invisible grill for windows', 'invisible grill installation', 'invisible grill installation Bangalore', 'invisible grill installer near me', 'invisible grill near me', 'invisible grill price', 'invisible grill price Bangalore', 'invisible grill price per sqft', 'invisible grill quotation', 'invisible grill quotation Bangalore', 'invisible grill service provider Bangalore', 'invisible grills Bangalore', 'stainless steel invisible grill', '304 stainless steel invisible grill', '316 stainless steel invisible grill', 'affordable invisible grills Bangalore', 'child safety invisible grill', 'high tensile invisible grill wire', 'invisible grill company Bangalore', 'invisible grill experts Bangalore', 'invisible grill for bedroom windows', 'invisible grill for flat balcony', 'invisible grill for kitchen windows', 'invisible grill for open balcony', 'invisible grill for sliding windows', 'invisible grill installation charges', 'invisible grill maintenance', 'premium invisible grills Bangalore', 'rust resistant invisible grills'],
        ],
        '/services/pigeon-nets' => [
            'groups' => ['Pigeon safety nets'],
            'workbook_urls' => ['/pigeon-safety-nets-bangalore/'],
            'total_mapped' => 252,
            'high_priority' => 56,
            'locality_variants' => 212,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['balcony pigeon net', 'balcony pigeon protection net', 'pigeon net Bangalore', 'pigeon net contractor Bangalore', 'pigeon net cost', 'pigeon net for AC outdoor unit', 'pigeon net for apartment', 'pigeon net for balcony', 'pigeon net for duct area', 'pigeon net for terrace', 'pigeon net for windows', 'pigeon net installation Bangalore', 'pigeon net installation near me', 'pigeon net installer Bangalore', 'pigeon net installer near me', 'pigeon net near me', 'pigeon net price', 'pigeon net price Bangalore', 'pigeon net price per sqft', 'pigeon net quotation', 'pigeon net quotation Bangalore', 'pigeon nets Bangalore', 'pigeon protection net', 'pigeon safety net Bangalore', 'AC pigeon net price', 'pigeon control net Bangalore', 'pigeon net for balcony ceiling', 'pigeon net for bathroom window', 'pigeon net for commercial building', 'pigeon net for kitchen duct', 'pigeon net for laundry area', 'pigeon net for parking area', 'pigeon net for rooftop', 'pigeon net for utility area', 'pigeon net for ventilation area', 'pigeon net for warehouse', 'pigeon net installation charges', 'pigeon problem solution for balcony', 'terrace pigeon net cost', 'window pigeon net price'],
        ],
        '/services/safety-nets' => [
            'groups' => ['Balcony and general safety nets'],
            'workbook_urls' => ['/balcony-safety-nets-bangalore/'],
            'total_mapped' => 144,
            'high_priority' => 38,
            'locality_variants' => 106,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['apartment safety nets Bangalore', 'balcony net installation Bangalore', 'balcony protection net', 'balcony safety net contractor', 'balcony safety net cost', 'balcony safety net for apartment', 'balcony safety net for child safety', 'balcony safety net for pets', 'balcony safety net installation Bangalore', 'balcony safety net installation charges', 'balcony safety net installer', 'balcony safety net installer near me', 'balcony safety net near me', 'balcony safety net price', 'balcony safety net price per sqft', 'balcony safety net quotation', 'balcony safety nets Bangalore', 'child safety net for balcony', 'kids safety net Bangalore', 'pet safety net for balcony', 'terrace safety net Bangalore', 'window safety net Bangalore', 'HDPE safety net Bangalore', 'UV resistant safety net', 'baby safety net for balcony', 'cat safety net for balcony', 'commercial safety net installation', 'customized safety net Bangalore', 'dog safety net for balcony', 'duct safety net', 'high rise balcony safety net', 'nylon safety net Bangalore', 'pet protection net Bangalore', 'residential safety net installation', 'safety net price per sqft', 'staircase safety net', 'stairwell safety net', 'toddler balcony safety net'],
        ],
        '/services/sports-nets' => [
            'groups' => ['Sports nets'],
            'workbook_urls' => ['/sports-nets-bangalore/'],
            'total_mapped' => 21,
            'high_priority' => 11,
            'locality_variants' => 0,
            'research_status' => 'Needs validation',
            'curated_keywords' => ['badminton court net Bangalore', 'cricket net for academy', 'cricket net for school', 'cricket net for terrace', 'cricket net installation Bangalore', 'cricket net price', 'cricket practice net Bangalore', 'football ground net Bangalore', 'sports net Bangalore', 'sports net installation Bangalore', 'sports net supplier Bangalore', 'cricket practice net installation', 'custom sports net Bangalore', 'football boundary net', 'indoor sports net Bangalore', 'outdoor sports net Bangalore', 'playground safety net', 'sports enclosure net', 'sports net quotation Bangalore', 'tennis court net', 'volleyball court net'],
        ],
    ];
}

function nivas_workbook_redirects(): array
{
    return [
        '/invisible-grills-bangalore' => '/services/invisible-grills',
        '/pigeon-safety-nets-bangalore' => '/services/pigeon-nets',
        '/bird-protection-nets-bangalore' => '/services/bird-nets',
        '/balcony-safety-nets-bangalore' => '/services/safety-nets',
        '/ac-duct-pigeon-nets-bangalore' => '/services/ac-duct-protection',
        '/ceiling-cloth-hangers-bangalore' => '/services/cloth-hangers',
        '/sports-nets-bangalore' => '/services/sports-nets',
        '/blog/best-balcony-safety-net' => '/blog/balcony-safety-net-guide',
        '/blog/why-balcony-safety-nets' => '/blog/balcony-safety-net-guide',
        '/blog/balcony-bird-problem-solutions' => '/blog/stop-pigeons-entering-balcony',
        '/about' => '/about-us',
        '/contact' => '/contact-us',
        '/locations' => '/service-areas',
        '/location' => '/service-areas',
    ];
}

function nivas_keywords_for_route(string $route, string $baseKeywords = ''): string
{
    $clusters = nivas_keyword_clusters();
    $merged = [];
    $seen = [];

    $appendList = static function (array $items) use (&$merged, &$seen): void {
        foreach ($items as $kw) {
            $clean = trim((string) $kw);
            if ($clean === '') {
                continue;
            }
            $lower = strtolower($clean);
            if (!isset($seen[$lower])) {
                $seen[$lower] = true;
                $merged[] = $clean;
            }
        }
    };

    if ($baseKeywords !== '') {
        $appendList(explode(',', $baseKeywords));
    }
    if (isset($clusters[$route]['curated_keywords']) && is_array($clusters[$route]['curated_keywords'])) {
        $appendList($clusters[$route]['curated_keywords']);
    }

    return implode(', ', array_slice($merged, 0, 28));
}
