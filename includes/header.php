<?php
declare(strict_types=1);

/**
 * Shared HTML5 <head>, utility bar, and responsive navigation header.
 * Expects $seo (array) and $activeNav (string) in scope.
 */
$seo = $seo ?? [];
$activeNav = $activeNav ?? '';
$navLocations = nivas_locations();
unset($navLocations['pan-india']);

$navCityNames = [
    'bengaluru' => 'Bangalore',
    'hyderabad' => 'Hyderabad',
];
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<?php nivas_render_seo_head($seo); ?>
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>

<div class="top-utility">
  <div class="container utility-inner">
    <div class="utility-left">
      <span class="utility-item">
        <?= nivas_icon('map', 'icon-xs') ?>
        <span><strong>Primary Hub: Bengaluru (Yeshwanthpur)</strong> &bull; Material Supply &amp; Project Enquiries Across India</span>
      </span>
      <span class="utility-sep" aria-hidden="true">|</span>
      <span class="utility-item">Material Supply &bull; Inspection &bull; Installation &bull; Complete Turnkey</span>
    </div>
    <div class="utility-right">
      <a class="utility-link" href="<?= e(nivas_tel_link()) ?>">
        <?= nivas_icon('phone', 'icon-xs') ?>
        <span><?= e(SITE_PHONE_DISPLAY) ?></span>
      </a>
      <a class="utility-link utility-mail" href="mailto:<?= e(SITE_EMAIL) ?>">
        <?= nivas_icon('mail', 'icon-xs') ?>
        <span><?= e(SITE_EMAIL) ?></span>
      </a>
    </div>
  </div>
</div>

<header class="site-header" id="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= e(nivas_url('/')) ?>" aria-label="<?= e(SITE_NAME) ?> — <?= e(SITE_TAGLINE) ?>">
      <img
        class="brand-logo-img"
        src="<?= e(nivas_asset('assets/images/brand-logo.png')) ?>"
        alt="<?= e(SITE_NAME) ?> — <?= e(SITE_TAGLINE) ?>"
        width="607"
        height="160"
      >
    </a>

    
<?php
// City list: exclude Pan India from city dropdowns
$navLocations = nivas_locations();
unset($navLocations['pan-india']);

$navCityNames = [
    'bengaluru' => 'Bangalore',
    'hyderabad' => 'Hyderabad',
];

// Service dropdown configuration
$serviceNavItems = [
    [
        'title' => 'Balcony Nets',
        'slug' => 'safety-nets',
        'id' => 'balcony',
        'label' => 'Balcony Safety Nets',
    ],
    [
        'title' => 'Invisible Grills',
        'slug' => 'invisible-grills',
        'id' => 'grills',
        'label' => 'Invisible Grills',
    ],
    [
        'title' => 'Duct Nets',
        'slug' => 'ac-duct-protection',
        'id' => 'duct',
        'label' => 'Duct Protection Nets',
    ],
    [
        'title' => 'Sports Nets',
        'slug' => 'sports-nets',
        'id' => 'sports',
        'label' => 'Sports Nets',
    ],
];
?>

<nav class="main-nav" id="primary-nav" aria-label="Primary navigation">

    <!-- HOME -->
    <div class="nav-dropdown">
        <div class="nav-dropdown-head">
            <a href="<?= e(nivas_url('/')) ?>"
               class="nav-dropdown-trigger<?= $activeNav === 'home' ? ' is-active' : '' ?>">
                Home
            </a>

            <button type="button"
                    class="nav-submenu-toggle"
                    aria-label="Toggle Home submenu"
                    aria-expanded="false"
                    aria-controls="home-dropdown-menu">
                <svg class="chevron-icon" viewBox="0 0 24 24"
                     width="16" height="16" fill="none"
                     stroke="currentColor" stroke-width="2.2"
                     stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <path d="m6 9 6 6 6-6"/>
                </svg>
            </button>
        </div>

        <div class="dropdown-menu" id="home-dropdown-menu" role="menu">
            <a role="menuitem" href="<?= e(nivas_url('/about-us')) ?>">
                <span>
                    <strong>About Us</strong>
                    <small>Know our company</small>
                </span>
            </a>

            <a role="menuitem" href="<?= e(nivas_url('/services')) ?>">
                <span>
                    <strong>Service</strong>
                    <small>Explore our services</small>
                </span>
            </a>

            <a role="menuitem" href="<?= e(nivas_url('/projects')) ?>">
                <span>
                    <strong>Our Projects</strong>
                    <small>Completed installations</small>
                </span>
            </a>

            <a role="menuitem" href="<?= e(nivas_url('/guide')) ?>">
                <span>
                    <strong>Guide</strong>
                    <small>Check in for Guidance</small>
                </span>
            </a>

            <a role="menuitem" href="<?= e(nivas_url('/service-areas')) ?>">
                <span>
                    <strong>Our Locations</strong>
                    <small>Explore service areas</small>
                </span>
            </a>
        </div>
    </div>

    <!-- SERVICE DROPDOWNS -->
    <?php foreach ($serviceNavItems as $navServiceItem): ?>

        <?php
            $menuId = $navServiceItem['id'] . '-dropdown-menu';
            $serviceUrl = '/services/' . $navServiceItem['slug'];
        ?>

        <div class="nav-dropdown">

            <div class="nav-dropdown-head">

                <a href="<?= e(nivas_url($serviceUrl)) ?>"
                   class="nav-dropdown-trigger">
                    <?= e($navServiceItem['title']) ?>
                </a>

                <button type="button"
                        class="nav-submenu-toggle"
                        aria-label="Toggle <?= e($navServiceItem['title']) ?> submenu"
                        aria-expanded="false"
                        aria-controls="<?= e($menuId) ?>">

                    <svg class="chevron-icon"
                         viewBox="0 0 24 24"
                         width="16" height="16"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>

                </button>

            </div>

            <div class="dropdown-menu"
                 id="<?= e($menuId) ?>"
                 role="menu">

                <div class="dropdown-heading">
                    <strong><?= e($navServiceItem['label']) ?></strong>
                    <small>Choose your city</small>
                </div>

                <?php foreach ($navLocations as $navLocSlug => $navLoc): ?>

                    <?php
                        $cityName = $navCityNames[$navLocSlug] ?? $navLoc['name'];
                        $cityUrl = $serviceUrl . '/' . $navLocSlug;
                    ?>

                    <a role="menuitem"
                       href="<?= e(nivas_url($cityUrl)) ?>">

                        <span>
                            <strong>
                                <?= e($navServiceItem['label']) ?> in <?= e($cityName) ?>
                            </strong>

                            <small>
                                <?= e($navLoc['state'] ?? '') ?>
                            </small>
                        </span>

                        <svg class="dropdown-link-arrow"
                             viewBox="0 0 24 24"
                             width="15" height="15"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>

                    </a>

                <?php endforeach; ?>

                <a role="menuitem"
                   class="dropdown-all"
                   href="<?= e(nivas_url($serviceUrl)) ?>">
                    View All <?= e($navServiceItem['title']) ?>
                    <span aria-hidden="true">→</span>
                </a>

            </div>
        </div>

    <?php endforeach; ?>

    <!-- Gallery -->
    <a href="<?= e(nivas_url('/gallery')) ?>"
       <?= $activeNav === 'gallery' ? 'aria-current="page" class="is-active"' : '' ?>>
        Gallery
    </a>

    <!-- CONTACT -->
    <a href="<?= e(nivas_url('/contact-us')) ?>"
       <?= $activeNav === 'contact' ? 'aria-current="page" class="is-active"' : '' ?>>
        Contact
    </a>

    <!-- MOBILE CTA -->
    <div class="mobile-nav-ctas">

        <a class="btn btn-gold"
           href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">
            Get a Free Quote
        </a>

        <a class="btn btn-outline-green"
           href="<?= e(nivas_tel_link()) ?>">
            <?= nivas_icon('phone', 'icon-sm') ?>
            Call Now
        </a>

        <a class="btn btn-whatsapp"
           href="<?= e(nivas_whatsapp_link()) ?>"
           target="_blank"
           rel="noopener noreferrer">
            <?= nivas_icon('whatsapp', 'icon-sm') ?>
            WhatsApp Us
        </a>

    </div>

</nav>


    <div class="header-controls">
      <div class="header-actions">
        <a class="btn btn-gold btn-sm" href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">Get a Free Quote</a>
      </div>
      <button class="menu-toggle" type="button" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="primary-nav">
        <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
      </button>
    </div>
  </div>
</header>

<main id="main-content" role="main">
