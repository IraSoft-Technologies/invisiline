<?php
declare(strict_types=1);
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">About <?= e(SITE_NAME) ?> &bull; <?= e(SITE_TAGLINE) ?></span>
    <h1><?= e(SITE_MOTTO) ?></h1>
    <p class="hero-lead">Primary operations and local installations in Bengaluru (Yeshwanthpur office), with custom material supply and availability-confirmed project enquiries across India.</p>
  </div>
</section>

<section class="section">
  <div class="container split-panel">
    <div class="split-copy" data-reveal="left">
      <h2>Who We Are</h2>
      <p><strong><?= e(SITE_NAME) ?></strong> specializes in residential, commercial and institutional protection installations — covering pigeon nets, children &amp; balcony safety nets, stainless-steel invisible grills, ceiling cloth hangers, sports practice nets, bird exclusion nets, bird spikes and terrace shade nets.</p>
      <p>Operating primarily from our office in <strong>Yeshwanthpur, Bengaluru</strong>, we serve Bengaluru neighborhoods with scheduled site visits and installation, provide limited coverage in <strong>Hyderabad and Guntur</strong> confirmed individually, and accept enquiry-based requests for Material Supply Only or project installation across other Indian cities subject to location, scheduling, transport feasibility and operational availability.</p>
      <h3>Our Products, Grades &amp; Supply Standards</h3>
      <p>Every installation and material bundle is matched to structural opening width, sunlight intensity, coastal salt exposure, and architectural society guidelines:</p>
      <ul class="check-list">
        <li><strong>Garware UV-Stabilized Netting</strong><span>We supply virgin HDPE monofilament pigeon nets, tight-mesh sparrow/bird exclusion nets, high-tenacity knotted nylon balcony and children safety nets, monkey safety nets, and cricket/sports practice enclosures.</span></li>
        <li><strong>SS 316 &amp; SS 304 Invisible Grills</strong><span>High-tensile multi-strand stainless steel cables tensioned inside powder-coated extruded aluminium tracks — with 2-inch child-safe spacing, horizontal cross-stiffeners on tall spans, and marine-grade SS 316 for coastal cities.</span></li>
        <li><strong>Utility &amp; Terrace Systems</strong><span>Rust-resistant stainless steel ceiling pulley cloth hangers, polycarbonate/SS pin anti-bird spikes, detachable AC compressor nets, and breathable 50%–90% UV HDPE shade nets.</span></li>
      </ul>
      <h3>What Sets Our Approach Apart</h3>
      <ul class="check-list">
        <li><strong>Zero Guesswork Grades</strong><span>We explain the real difference between pigeon nets, tighter bird nets and heavy balcony safety nets before quoting.</span></li>
        <li><strong>Three Flexible Work Models</strong><span>Material supply only, installation-only labour, or complete material + installation turnkey execution.</span></li>
        <li><strong>Honest Specification &amp; Warranty Policy</strong><span>We never bundle misleading universal warranties — each product quotation lists exact material grades and applicable terms.</span></li>
        <li><strong>Respectful Workmanship</strong><span>Clean perimeter anchoring, tidy cable tensioning and accessible AC/utility cutouts.</span></li>
      </ul>
    </div>

    <div class="split-card" data-reveal="right">
      <img
        class="rounded-img"
        src="<?= e(nivas_asset('assets/images/brand-banner.jpg')) ?>"
        alt="<?= e(SITE_NAME) ?> — <?= e(SITE_TAGLINE) ?> <?= e(SITE_MOTTO) ?>"
        width="1024"
        height="348"
        style="aspect-ratio: auto; object-fit: contain; background: #fff; padding: 0.6rem; border: 1px solid var(--line);"
        loading="lazy"
      >
      <div class="office-summary">
        <h3>Business Details</h3>
        <p><strong>Office:</strong> <?= e(SITE_OFFICE_FULL) ?></p>
        <p><strong>Service Region:</strong> <?= e(SITE_COVERAGE) ?></p>
        <p><strong>Phone / WhatsApp:</strong> <a href="<?= e(nivas_tel_link()) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a></p>
        <p><strong>Emails:</strong><br><?= nivas_render_email_links('<br>') ?></p>
        <div class="btn-row">
          <a class="btn btn-green" href="<?= e(nivas_url('/contact-us')) ?>">Request Free Quote</a>
          <a class="btn btn-gold" href="<?= e(nivas_url('/services')) ?>">Browse Services</a>
        </div>
      </div>
    </div>
  </div>
</section>
