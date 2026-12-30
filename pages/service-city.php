<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/quote_widget.php';

/**
 * Combined Service + City landing page template for navbar routes such as
 * /services/invisible-grills/bengaluru, /services/safety-nets/hyderabad, etc.
 *
 * @var array $service
 * @var array $location
 * @var array $seo
 * @var array $enquiryResult
 */
$allServices = nivas_all_services();
$allLocations = nivas_locations();
$cityName = (string) ($location['name'] ?? 'India');
$stateName = (string) ($location['state'] ?? '');
$svcName = (string) ($service['name'] ?? 'Safety Nets');
$svcSlug = (string) ($service['slug'] ?? 'safety-nets');
$citySlug = (string) ($location['slug'] ?? 'bengaluru');
$isPrimaryHub = !empty($location['is_primary_hub']) || ($citySlug === 'bengaluru');

$waMsg = $isPrimaryHub
    ? ('Hello ' . SITE_NAME . ', I would like to request a site visit and installation quote for ' . $svcName . ' in ' . $cityName . '.')
    : ('Hello ' . SITE_NAME . ', I would like to enquire about ' . $svcName . ' in ' . $cityName . ($stateName !== '' ? ', ' . $stateName : '') . '.');

$ctaPrimary = $isPrimaryHub ? ('Request a Site Visit in ' . $cityName) : ('Check Availability in ' . $cityName);
$navDropdownServices = ['safety-nets', 'invisible-grills', 'ac-duct-protection', 'sports-nets'];
$faqsToShow = array_values(array_slice(array_merge($location['local_faqs'] ?? [], $service['faqs'] ?? []), 0, 6));
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow"><?= e($svcName) ?> &bull; <?= e($cityName) ?><?= $stateName !== '' && $stateName !== $cityName ? ', ' . e($stateName) : '' ?></span>
    <h1><?= e($svcName) ?> in <?= e($cityName) ?></h1>
    <p class="hero-lead"><?= e($service['tagline'] ?? $service['summary'] ?? '') ?> <?= e($location['intro'] ?? '') ?></p>
    <div class="hero-actions">
      <a class="btn btn-gold" href="#service-city-quote"><?= e($ctaPrimary) ?></a>
      <a class="btn btn-outline-light" href="<?= e(nivas_tel_link()) ?>">
        <?= nivas_icon('phone', 'icon-sm') ?>
        Call <?= e(SITE_PHONE_DISPLAY) ?>
      </a>
      <a class="btn btn-whatsapp" href="<?= e(nivas_whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener noreferrer">
        <?= nivas_icon('whatsapp', 'icon-sm') ?>
        WhatsApp Quote
      </a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container detail-layout">
    <div class="detail-main" data-page-event="view_service_city" data-service-slug="<?= e($svcSlug) ?>" data-location-slug="<?= e($citySlug) ?>">
      <?php if (!empty($service['image'])): ?>
        <figure class="city-visual-figure">
          <img
            src="<?= e(nivas_asset((string) $service['image'])) ?>"
            alt="<?= e(($service['image_alt'] ?? $svcName) . ' in ' . $cityName) ?>"
            width="800"
            height="597"
            loading="eager"
            decoding="async"
          >
          <figcaption>
            <?= e($svcName) ?> specification preview for <?= e($cityName) ?> properties.
            <a href="<?= e(nivas_url('/services/' . $svcSlug)) ?>">View full <?= e($svcName) ?> details &rarr;</a>
          </figcaption>
        </figure>
      <?php endif; ?>

      <h2>Why Property Owners Choose <?= e($svcName) ?> in <?= e($cityName) ?></h2>
      <p><?= e($service['summary'] ?? '') ?></p>
      <?php if (!empty($location['local_context'])): ?>
        <p><?= e($location['local_context']) ?></p>
      <?php endif; ?>
      <p><strong>Service Availability in <?= e($cityName) ?>:</strong> <?= e($location['service_modes'] ?? 'Material Supply Only, Installation-Only and Complete Material + Installation confirmed per enquiry.') ?></p>

      <?php if (!empty($service['highlights'])): ?>
        <h2>Key Advantages &amp; Site Suitability</h2>
        <ul class="highlight-grid">
          <?php foreach ($service['highlights'] as $hl): ?>
            <li><?= nivas_icon('check', 'icon-xs') ?> <span><?= e((string) $hl) ?></span></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if (!empty($location['areas_covered'])): ?>
        <h2>Major <?= e($cityName) ?> Localities &amp; Enquirable Zones</h2>
        <p>We review <?= e($svcName) ?> requests across residential apartments, gated communities, independent homes and commercial properties in <?= e($cityName) ?>, including:</p>
        <div class="pill-cloud">
          <?php foreach ($location['areas_covered'] as $area): ?>
            <span class="area-pill"><?= e((string) $area) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($service['sub_services'])): ?>
        <h2>Applications of <?= e($svcName) ?> in <?= e($cityName) ?></h2>
        <div class="subservice-grid">
          <?php foreach ($service['sub_services'] as $sub): ?>
            <article class="subservice-card">
              <h3><?= e((string) $sub['title']) ?></h3>
              <p><?= e((string) $sub['desc']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($service['materials'])): ?>
        <h2>Recommended Material Grades for <?= e($cityName) ?></h2>
        <div class="table-wrap">
          <table class="spec-table">
            <thead>
              <tr>
                <th>Material / Option</th>
                <th>Key Characteristics</th>
                <th>Best Fit in <?= e($cityName) ?></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($service['materials'] as $mat): ?>
                <tr>
                  <td data-label="Material / Option"><strong><?= e((string) $mat['name']) ?></strong></td>
                  <td data-label="Key Characteristics"><?= e((string) $mat['spec']) ?></td>
                  <td data-label="Best Fit in <?= e($cityName) ?>"><?= e((string) $mat['best_for']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>

      <?php if (!empty($service['process'])): ?>
        <h2>Enquiry to Installation Workflow</h2>
        <div class="steps-grid steps-4">
          <?php foreach ($service['process'] as $pIdx => $st): ?>
            <div class="step-card" data-reveal="up" style="--delay: <?= $pIdx * 80 ?>ms;">
              <span class="step-num"><?= e((string) $st['step']) ?></span>
              <h3><?= e((string) $st['title']) ?></h3>
              <p><?= e((string) $st['desc']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($faqsToShow !== []): ?>
        <h2><?= e($svcName) ?> in <?= e($cityName) ?> — FAQs</h2>
        <div class="faq-list" data-faq-accordion>
          <?php foreach ($faqsToShow as $idx => $faq): ?>
            <details class="faq-item"<?= $idx === 0 ? ' open' : '' ?>>
              <summary><?= e((string) $faq['q']) ?></summary>
              <div class="faq-answer"><p><?= e((string) $faq['a']) ?></p></div>
            </details>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <aside class="detail-sidebar" data-nosnippet>
      <div class="sidebar-card">
        <h3>Services in <?= e($cityName) ?></h3>
        <ul class="sidebar-nav">
          <?php foreach ($navDropdownServices as $navSlug): if (isset($allServices[$navSlug])): $ns = $allServices[$navSlug]; ?>
            <li>
              <a href="<?= e(nivas_url('/services/' . $navSlug . '/' . $citySlug)) ?>"<?= $navSlug === $svcSlug ? ' class="is-current" aria-current="page"' : '' ?>>
                <?= nivas_icon($ns['icon'], 'icon-xs') ?>
                <span><?= e($ns['short_name']) ?> in <?= e($cityName) ?></span>
              </a>
            </li>
          <?php endif; endforeach; ?>
        </ul>
      </div>

      <div class="sidebar-card sidebar-highlight">
        <h3>Work Modes Available</h3>
        <ul class="mini-check">
          <li>Material Supply Only</li>
          <li>Installation Only</li>
          <li>Complete Material + Installation</li>
        </ul>
        <p class="small-muted">Coordinated from our verified operating office in Yeshwanthpur, Bengaluru. All <?= e($cityName) ?> schedules and supply logistics are confirmed individually.</p>
        <a class="btn btn-gold btn-full" href="<?= e(nivas_whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener noreferrer">
          <?= nivas_icon('whatsapp', 'icon-sm') ?>
          Chat on WhatsApp
        </a>
      </div>

      <div class="sidebar-card">
        <h3>Explore Nearby &amp; Hubs</h3>
        <ul class="related-links">
          <li><a href="<?= e(nivas_url('/locations/' . $citySlug)) ?>"><?= e($cityName) ?> City Guide &rarr;</a></li>
          <li><a href="<?= e(nivas_url('/services/' . $svcSlug)) ?>">All <?= e($svcName) ?> Details &rarr;</a></li>
          <li><a href="<?= e(nivas_url('/materials')) ?>">Material Grade Comparisons &rarr;</a></li>
          <li><a href="<?= e(nivas_url('/guide')) ?>">Installation &amp; Safety Guide &rarr;</a></li>
        </ul>
      </div>
    </aside>
  </div>
</section>

<section class="section section-soft" id="service-city-quote">
  <div class="container narrow-quote">
    <?php nivas_render_quote_widget($enquiryResult, $svcName, $cityName); ?>
  </div>
</section>
