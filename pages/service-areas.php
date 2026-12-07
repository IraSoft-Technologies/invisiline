<?php
declare(strict_types=1);

$locations = nivas_locations();
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">Bengaluru Primary Hub &amp; Regional Enquiries</span>
    <h1>Service Areas &amp; Availability Across India</h1>
    <p class="hero-lead"><strong>Bengaluru</strong> is the primary operating and installation hub of <?= e(SITE_NAME) ?>. <a class="inline-hero-link" href="<?= e(nivas_url('/locations/hyderabad')) ?>">Hyderabad</a> and <a class="inline-hero-link" href="<?= e(nivas_url('/locations/guntur')) ?>">Guntur</a> offer limited coverage confirmed individually, while other regional pages provide enquiry-based coverage for <a class="inline-hero-link" href="<?= e(nivas_url('/services/invisible-grills')) ?>">SS 316 &amp; SS 304 invisible grills</a>, <a class="inline-hero-link" href="<?= e(nivas_url('/services/safety-nets')) ?>">balcony safety nets</a> and pigeon nets subject to location, scheduling and operational feasibility.</p>
    <div class="hero-actions">
      <a class="btn btn-gold" href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">Check Service Availability</a>
      <a class="btn btn-outline-light" href="<?= e(nivas_tel_link()) ?>"><?= nivas_icon('phone', 'icon-sm') ?> Call <?= e(SITE_PHONE_DISPLAY) ?></a>
      <a class="btn btn-whatsapp" href="<?= e(nivas_whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer"><?= nivas_icon('whatsapp', 'icon-sm') ?> WhatsApp Us</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="gallery-notice">
      <strong>Operating Model Note:</strong> Our primary operating office and local service hub at <?= e(SITE_NAME) ?> is in <strong>Yeshwanthpur, Bengaluru</strong>. <strong>Hyderabad</strong> and <strong>Guntur</strong> have limited service coverage confirmed individually, while all other regional pages represent enquiry-based coverage where site visits, measurements, installations and outstation <strong>Material Supply Only</strong> arrangements depend on location, scheduling and operational feasibility.
    </div>

    <div class="location-cards-grid">
      <?php $idx = 0; foreach ($locations as $loc):
        $isPrimaryLoc = !empty($loc['is_primary_hub']) || ($loc['slug'] === 'bengaluru');
        $tier = $loc['coverage_tier'] ?? ($isPrimaryLoc ? 'primary' : 'enquiry');
        $areasHeading = $tier === 'primary'
            ? 'Key Localities:'
            : ($tier === 'limited' ? 'Selected Areas (Limited Coverage):' : 'Enquiry Areas (Subject to Feasibility):');
      ?>
        <article class="location-card" data-reveal="up" style="--delay: <?= ($idx % 3) * 80 ?>ms;">
          <span class="loc-region"><?= e(str_contains($loc['region'], $loc['state']) ? $loc['region'] : ($loc['region'] . ' • ' . $loc['state'])) ?></span>
          <h2><a href="<?= e(nivas_url('/locations/' . $loc['slug'])) ?>"><?= e($loc['name']) ?></a></h2>
          <p><?= e($loc['intro']) ?></p>
          <p class="loc-areas"><strong><?= e($areasHeading) ?></strong> <?= e(implode(', ', array_slice($loc['areas_covered'], 0, 5))) ?><?= $isPrimaryLoc ? ' &amp; 50+ Bengaluru zones' : '' ?></p>
          <a class="card-link" href="<?= e(nivas_url('/locations/' . $loc['slug'])) ?>">
            <?= $isPrimaryLoc ? ('Request Site Visit &amp; Quote in ' . e($loc['name'])) : ('Check ' . e($loc['name']) . ' Availability') ?> <?= nivas_icon('arrow', 'icon-xs') ?>
          </a>
        </article>
      <?php $idx++; endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container cta-banner">
    <div>
      <h2>Check Service Availability or Request Material Supply</h2>
      <p>Share your city, locality and opening dimensions to confirm Bengaluru site visits, regional installation feasibility or Material Supply Only arrangements.</p>
    </div>
    <div class="btn-row">
      <a class="btn btn-gold" href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">Check Availability &amp; Quote</a>
      <a class="btn btn-outline-light" href="<?= e(nivas_tel_link()) ?>"><?= nivas_icon('phone', 'icon-sm') ?> Call Now</a>
    </div>
  </div>
</section>
