<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/quote_widget.php';

/** @var array $location */
$allServices = nivas_all_services();
$allLocations = nivas_locations();
$waCityMsg = 'Hello Invisiline, I am looking for safety nets / invisible grills in ' . $location['name'] . '.';
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow"><?= e($location['region']) ?> &bull; <?= e($location['state']) ?></span>
    <h1><?= e($location['headline']) ?></h1>
    <p class="hero-lead"><?= e($location['intro']) ?></p>
    <div class="hero-actions">
      <a class="btn btn-gold" href="#city-quote">Request Quote in <?= e($location['name']) ?></a>
      <a class="btn btn-outline-light" href="<?= e(nivas_whatsapp_link($waCityMsg)) ?>" target="_blank" rel="noopener noreferrer">
        <?= nivas_icon('whatsapp', 'icon-sm') ?>
        WhatsApp <?= e(SITE_PHONE_DISPLAY) ?>
      </a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container detail-layout">
    <div class="detail-main" data-page-event="view_location" data-location-slug="<?= e($location['slug']) ?>">
      <h2>Local Property &amp; Material Guidance for <?= e($location['name']) ?></h2>
      <p><?= e($location['local_context']) ?></p>
      <p><strong>Service Availability:</strong> <?= e($location['service_modes']) ?></p>

      <h3>Popular Localities &amp; Corridors Covered</h3>
      <div class="area-tags">
        <?php foreach ($location['areas_covered'] as $hood): ?>
          <span class="area-tag"><?= nivas_icon('map', 'icon-xs') ?> <?= e($hood) ?></span>
        <?php endforeach; ?>
      </div>

      <h2>Most Requested Services in <?= e($location['name']) ?></h2>
      <div class="service-grid service-grid-2">
        <?php foreach ($location['priority_services'] as $svcSlug): if (isset($allServices[$svcSlug])): $svc = $allServices[$svcSlug]; ?>
          <article class="service-card">
            <a class="service-thumb" href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>">
              <img src="<?= e(nivas_asset($svc['image'])) ?>" alt="<?= e($svc['image_alt']) ?>" width="800" height="597" loading="lazy">
            </a>
            <div class="service-body">
              <h3><a href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>"><?= e($svc['name']) ?> in <?= e($location['name']) ?></a></h3>
              <p><?= e($svc['tagline']) ?></p>
              <a class="card-link" href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>">Explore <?= e($svc['short_name']) ?> <?= nivas_icon('arrow', 'icon-xs') ?></a>
            </div>
          </article>
        <?php endif; endforeach; ?>
      </div>

      <h3>All Available Services in <?= e($location['name']) ?></h3>
      <ul class="highlight-grid">
        <?php foreach ($allServices as $svc): ?>
          <li><?= nivas_icon('check', 'icon-xs') ?> <a href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>"><?= e($svc['name']) ?> in <?= e($location['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>

      <?php if (!empty($location['show_bengaluru_localities'])): ?>
        <h2>Bengaluru Localities Covered Across All Zones</h2>
        <p>From our verified Yeshwanthpur office, Invisiline coordinates inspection, Garware net fitting and SS invisible grill installation across these <strong><?= count(nivas_bengaluru_localities_all()) ?> Bengaluru residential and commercial neighborhoods</strong> (subject to booking schedule):</p>
        <div class="locality-zones">
          <?php foreach (nivas_bengaluru_locality_zones() as $zoneTitle => $zoneAreas): ?>
            <div class="zone-block">
              <h3><?= e($zoneTitle) ?></h3>
              <div class="area-tags">
                <?php foreach ($zoneAreas as $areaName): ?>
                  <span class="area-tag"><?= nivas_icon('map', 'icon-xs') ?> <?= e($areaName) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($location['local_faqs'])): ?>
        <h2><?= e($location['name']) ?> Service FAQs</h2>
        <div class="faq-list" data-faq-accordion>
          <?php foreach ($location['local_faqs'] as $fIdx => $lFaq): ?>
            <details class="faq-item"<?= $fIdx === 0 ? ' open' : '' ?>>
              <summary><?= e($lFaq['q']) ?></summary>
              <div class="faq-answer"><p><?= e($lFaq['a']) ?></p></div>
            </details>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <aside class="detail-sidebar" data-nosnippet>
      <div class="sidebar-card sidebar-highlight">
        <h3>Office &amp; Coverage</h3>
        <p><strong>Head Office:</strong> <?= e(SITE_OFFICE_FULL) ?></p>
        <p><strong>Phone:</strong> <a href="<?= e(nivas_tel_link()) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a></p>
        <p><strong>Emails:</strong><br><?= nivas_render_email_links('<br>') ?></p>
        <a class="btn btn-gold btn-full" href="<?= e(nivas_whatsapp_link($waCityMsg)) ?>" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a>
      </div>

      <div class="sidebar-card">
        <h3>Other Service Cities</h3>
        <ul class="related-links">
          <?php foreach ($allLocations as $other): if ($other['slug'] !== $location['slug']): ?>
            <li><a href="<?= e(nivas_url('/locations/' . $other['slug'])) ?>"><?= e($other['name']) ?> &rarr;</a></li>
          <?php endif; endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>

<section class="section section-soft" id="city-quote">
  <div class="container narrow-quote">
    <?php nivas_render_quote_widget($enquiryResult, '', $location['name']); ?>
  </div>
</section>
