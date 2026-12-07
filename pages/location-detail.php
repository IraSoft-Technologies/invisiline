<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/quote_widget.php';

/** @var array $location */
$allServices = nivas_all_services();
$allLocations = nivas_locations();
$waCityMsg = !empty($location['is_primary_hub']) || ($location['slug'] === 'bengaluru')
    ? ('Hello ' . SITE_NAME . ', I would like to request a site visit and installation quote in ' . $location['name'] . '.')
    : ('Hello ' . SITE_NAME . ', I would like to check service availability for invisible grills / safety nets in ' . $location['name'] . '.');
$isPrimaryHub = !empty($location['is_primary_hub']) || ($location['slug'] === 'bengaluru');
$ctaPrimaryLabel = $location['cta_primary_label'] ?? ($isPrimaryHub ? 'Request a Site Visit' : 'Check Service Availability');
$ctaSecondaryLabel = $location['cta_secondary_label'] ?? '';
$eyebrowText = str_contains($location['region'], $location['state'])
    ? $location['region']
    : ($location['region'] . ' • ' . $location['state']);
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow"><?= e($eyebrowText) ?></span>
    <h1><?= e($location['headline']) ?></h1>
    <p class="hero-lead"><?= e($location['intro']) ?></p>
    <div class="hero-actions">
      <a class="btn btn-gold" href="#city-quote"><?= e($ctaPrimaryLabel) ?></a>
      <?php if ($ctaSecondaryLabel !== ''): ?>
        <a class="btn btn-ghost-light" href="#city-quote"><?= e($ctaSecondaryLabel) ?></a>
      <?php endif; ?>
      <a class="btn btn-outline-light" href="<?= e(nivas_tel_link()) ?>">
        <?= nivas_icon('phone', 'icon-sm') ?>
        Call <?= e(SITE_PHONE_DISPLAY) ?>
      </a>
      <a class="btn btn-whatsapp" href="<?= e(nivas_whatsapp_link($waCityMsg)) ?>" target="_blank" rel="noopener noreferrer">
        <?= nivas_icon('whatsapp', 'icon-sm') ?>
        WhatsApp Quote
      </a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container detail-layout">
    <div class="detail-main" data-page-event="view_location" data-location-slug="<?= e($location['slug']) ?>">
      <h2>Local Property &amp; Material Guidance for <?= e($location['name']) ?></h2>
      <p><?= e($location['local_context']) ?></p>
      <?php if (!empty($location['city_overview']) && is_array($location['city_overview'])): ?>
        <?php foreach ($location['city_overview'] as $overviewPara): ?>
          <p><?= e($overviewPara) ?></p>
        <?php endforeach; ?>
      <?php endif; ?>
      <p><strong>Service Availability:</strong> <?= e($location['service_modes']) ?></p>

      <?php if (!empty($location['invisible_grill_section']) && is_array($location['invisible_grill_section'])): $ig = $location['invisible_grill_section']; ?>
        <h2><?= e($ig['heading']) ?></h2>
        <p><?= e($ig['intro']) ?></p>

        <?php if (!empty($ig['visual_image'])): ?>
          <figure class="city-visual-figure">
            <img
              src="<?= e(nivas_asset($ig['visual_image'])) ?>"
              alt="<?= e($ig['visual_alt'] ?? ('Invisible grills architectural finish in ' . $location['name'])) ?>"
              width="800"
              height="597"
              loading="lazy"
              decoding="async"
            >
            <?php if (!empty($ig['visual_caption'])): ?>
              <figcaption>
                <?= e($ig['visual_caption']) ?>
                <a href="<?= e(nivas_url('/gallery')) ?>">Browse Photo &amp; Video Gallery &rarr;</a>
              </figcaption>
            <?php endif; ?>
          </figure>
        <?php endif; ?>

        <?php if (!empty($ig['materials'])): ?>
          <div class="table-wrap">
            <table class="spec-table">
              <thead>
                <tr>
                  <th>Material / Component</th>
                  <th>Technical Characteristics</th>
                  <th>Best Fit in <?= e($location['name']) ?></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($ig['materials'] as $mat): ?>
                  <tr>
                    <td data-label="Material / Component"><strong><?= e($mat['name']) ?></strong></td>
                    <td data-label="Technical Characteristics"><?= e($mat['spec']) ?></td>
                    <td data-label="Best Fit in <?= e($location['name']) ?>"><?= e($mat['best_for']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>

        <?php if (!empty($ig['highlights'])): ?>
          <ul class="highlight-grid">
            <?php foreach ($ig['highlights'] as $hl): ?>
              <li><?= nivas_icon('check', 'icon-xs') ?> <span><?= e($hl) ?></span></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <div class="btn-row">
          <a class="btn btn-green" href="<?= e(nivas_url('/services/invisible-grills')) ?>">Explore SS 316 &amp; SS 304 Invisible Grills</a>
          <a class="btn btn-outline-green" href="<?= e(nivas_url('/materials')) ?>">Compare All Material Specs</a>
        </div>
      <?php endif; ?>

      <?php if (!empty($location['quotation_process']) && is_array($location['quotation_process'])): $qp = $location['quotation_process']; ?>
        <h2><?= e($qp['heading']) ?></h2>
        <p><?= e($qp['intro']) ?></p>

        <?php if (!empty($qp['steps'])): ?>
          <div class="steps-grid steps-4">
            <?php foreach ($qp['steps'] as $st): ?>
              <div class="step-card">
                <span class="step-num"><?= e($st['step']) ?></span>
                <h3><?= e($st['title']) ?></h3>
                <p><?= e($st['desc']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($qp['factors'])): ?>
          <h3>What Determines Your Quotation in <?= e($location['name']) ?></h3>
          <ul class="mini-check article-bullets">
            <?php foreach ($qp['factors'] as $factor): ?>
              <li><?= e($factor) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <p><?= $isPrimaryHub ? 'Ready for an exact measurement?' : 'Want to confirm service or material supply availability?' ?> <a href="#city-quote"><?= $isPrimaryHub ? ('Use the ' . e($location['name']) . ' quote estimator below') : ('Check availability for ' . e($location['name']) . ' below') ?></a> or visit our <a href="<?= e(nivas_url('/contact-us')) ?>">Contact Us page</a> for direct assistance.</p>
      <?php endif; ?>

      <?php if (!empty($location['show_bengaluru_localities'])): ?>
        <h2>Bengaluru Localities &amp; Zones (Subject to Availability)</h2>
        <p>From our primary Yeshwanthpur operating office, <?= e(SITE_NAME) ?> coordinates scheduled site visits, Garware net fitting and SS invisible grill installation across these <strong><?= count(nivas_bengaluru_localities_all()) ?> Bengaluru residential and commercial neighborhoods</strong> (subject to actual service and scheduling availability):</p>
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
      <?php elseif (!empty($location['area_groups']) && is_array($location['area_groups'])): ?>
        <h2><?= e($location['area_groups_heading'] ?? ('Selected Areas in ' . $location['name'] . ' (Subject to Availability)')) ?></h2>
        <p><?= e($location['area_groups_intro'] ?? ('Enquiries in ' . $location['name'] . ' are confirmed individually; site visits, measurements and installations are subject to location, scheduling and team availability:')) ?></p>
        <div class="locality-zones">
          <?php foreach ($location['area_groups'] as $groupTitle => $groupAreas): ?>
            <div class="zone-block">
              <h3><?= e($groupTitle) ?></h3>
              <div class="area-tags">
                <?php foreach ($groupAreas as $areaName): ?>
                  <span class="area-tag"><?= nivas_icon('map', 'icon-xs') ?> <?= e($areaName) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <h3><?= $isPrimaryHub ? 'Popular Localities &amp; Corridors Covered' : 'Selected Areas Where Enquiries Are Reviewed (Subject to Availability)' ?></h3>
        <?php if (!$isPrimaryHub): ?>
          <p><?= e(SITE_NAME) ?> operates primarily from Yeshwanthpur, Bengaluru and does not maintain a local office or branch in <?= e($location['name']) ?>. Enquiries from areas including those below are reviewed individually — any site visits, measurements or installations are subject to location, scheduling and operational feasibility:</p>
        <?php endif; ?>
        <div class="area-tags">
          <?php foreach ($location['areas_covered'] as $hood): ?>
            <span class="area-tag"><?= nivas_icon('map', 'icon-xs') ?> <?= e($hood) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <h2>Most Requested Services in <?= e($location['name']) ?></h2>
      <div class="service-grid service-grid-2">
        <?php foreach ($location['priority_services'] as $svcSlug): if (isset($allServices[$svcSlug])): $svc = $allServices[$svcSlug]; ?>
          <article class="service-card">
            <a class="service-thumb" href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>">
              <img src="<?= e(nivas_asset($svc['image'])) ?>" alt="<?= e($svc['image_alt']) ?>" width="800" height="597" loading="lazy" decoding="async">
            </a>
            <div class="service-body">
              <h3><a href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>"><?= e($svc['name']) ?> in <?= e($location['name']) ?></a></h3>
              <p><?= e($svc['tagline']) ?></p>
              <a class="card-link" href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>">Explore <?= e($svc['short_name']) ?> <?= nivas_icon('arrow', 'icon-xs') ?></a>
            </div>
          </article>
        <?php endif; endforeach; ?>
      </div>

      <h3><?= $isPrimaryHub ? ('All Available Services in ' . e($location['name'])) : ('Services Available for Enquiry in ' . e($location['name'])) ?></h3>
      <ul class="highlight-grid">
        <?php foreach ($allServices as $svc): ?>
          <li><?= nivas_icon('check', 'icon-xs') ?> <a href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>"><?= e($svc['name']) ?> in <?= e($location['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>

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

      <div class="cta-banner city-cta-banner">
        <div>
          <h2><?= e($location['cta_banner_heading'] ?? ($isPrimaryHub ? ('Request a Site Visit & Get Installation Quote in ' . $location['name']) : ('Check Service Availability in ' . $location['name']))) ?></h2>
          <p><?= e($location['cta_banner_copy'] ?? ($isPrimaryHub ? 'Compare SS 304/316 invisible grills, Garware pigeon nets and balcony safety nets. Available for Material Supply, Installation Only, or Turnkey execution.' : 'Enquiries are reviewed individually — on-site visits, measurements and installations are subject to location, scheduling and operational feasibility, alongside individually confirmed Material Supply Only enquiries.')) ?></p>
        </div>
        <div class="btn-row">
          <a class="btn btn-gold" href="#city-quote"><?= e($ctaPrimaryLabel) ?></a>
          <?php if ($ctaSecondaryLabel !== ''): ?>
            <a class="btn btn-ghost-light" href="#city-quote"><?= e($ctaSecondaryLabel) ?></a>
          <?php endif; ?>
          <a class="btn btn-outline-light" href="<?= e(nivas_tel_link()) ?>"><?= nivas_icon('phone', 'icon-sm') ?> Call Now</a>
          <a class="btn btn-whatsapp" href="<?= e(nivas_whatsapp_link($waCityMsg)) ?>" target="_blank" rel="noopener noreferrer"><?= nivas_icon('whatsapp', 'icon-sm') ?> WhatsApp</a>
        </div>
      </div>
    </div>

    <aside class="detail-sidebar" data-nosnippet>
      <div class="sidebar-card sidebar-highlight">
        <h3>Office &amp; Coverage</h3>
        <p><strong>Head Office:</strong> <?= e(SITE_OFFICE_FULL) ?></p>
        <p><strong>Phone:</strong> <a href="<?= e(nivas_tel_link()) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a></p>
        <p><strong>Emails:</strong><br><?= nivas_render_email_links('<br>') ?></p>
        <div class="sidebar-cta-stack">
          <a class="btn btn-green btn-full" href="<?= e(nivas_tel_link()) ?>"><?= nivas_icon('phone', 'icon-sm') ?> Call <?= e(SITE_PHONE_DISPLAY) ?></a>
          <a class="btn btn-gold btn-full" href="<?= e(nivas_whatsapp_link($waCityMsg)) ?>" target="_blank" rel="noopener noreferrer"><?= nivas_icon('whatsapp', 'icon-sm') ?> Chat on WhatsApp</a>
          <a class="btn btn-outline-green btn-full" href="<?= e(nivas_url('/contact-us')) ?>">Contact Us &amp; Office Info</a>
        </div>
      </div>

      <div class="sidebar-card">
        <h3>Helpful Resources</h3>
        <ul class="related-links">
          <li><a href="<?= e(nivas_url('/services/invisible-grills')) ?>">SS 316 &amp; 304 Invisible Grills &rarr;</a></li>
          <li><a href="<?= e(nivas_url('/services/safety-nets')) ?>">Balcony &amp; Child Safety Nets &rarr;</a></li>
          <li><a href="<?= e(nivas_url('/services/pigeon-nets')) ?>">Garware Pigeon Nets &rarr;</a></li>
          <li><a href="<?= e(nivas_url('/materials')) ?>">Material Specifications &rarr;</a></li>
          <li><a href="<?= e(nivas_url('/contact-us')) ?>">Contact Us &rarr;</a></li>
        </ul>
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
    <?php
      $firstPrioritySlug = $location['priority_services'][0] ?? 'invisible-grills';
      $defaultCitySvc = $allServices[$firstPrioritySlug]['name'] ?? 'Invisible Grills';
      $cityWidgetOptions = [
          'heading' => $location['quote_heading'] ?? ($isPrimaryHub ? ('Get Installation Quote in ' . $location['name']) : ('Check Service Availability in ' . $location['name'])),
          'intro' => $location['quote_intro'] ?? ($isPrimaryHub
              ? 'Select your service, property type and approximate opening size to request a site visit and installation quote.'
              : 'Share your area, service type and rough dimensions. Enquiries are reviewed individually — site visits, measurements and installations depend on location, scheduling and operational feasibility.'),
          'submit_label' => $location['quote_submit_label'] ?? ($isPrimaryHub ? 'Get Installation Quote' : 'Check Service Availability'),
      ];
      nivas_render_quote_widget($enquiryResult, $defaultCitySvc, $location['name'], $cityWidgetOptions);
    ?>
  </div>
</section>
