<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/quote_widget.php';
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">Contact &amp; Free Estimates</span>
    <h1>Contact <?= e(SITE_NAME) ?></h1>
    <p class="hero-lead">Request a site visit and installation quote in Bengaluru (primary operating hub), or check availability for limited coverage in Hyderabad &amp; Guntur and enquiry-based coverage or Material Supply Only across other Indian cities (subject to feasibility).</p>
  </div>
</section>

<section class="section">
  <div class="container contact-split">
    <div class="contact-side-info" data-reveal="left">
      <h2>Direct Business Details</h2>
      <p>Share your property type, city and approximate measurements to receive clear material recommendations and a transparent estimate.</p>

      <div class="info-cards">
        <div class="info-row">
          <span class="info-icon"><?= nivas_icon('phone', 'icon-sm') ?></span>
          <div>
            <strong>Call / WhatsApp</strong>
            <a href="<?= e(nivas_tel_link()) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a>
          </div>
        </div>
        <div class="info-row">
          <span class="info-icon"><?= nivas_icon('mail', 'icon-sm') ?></span>
          <div>
            <strong>Email Addresses</strong>
            <?= nivas_render_email_links('<br>') ?>
          </div>
        </div>
        <div class="info-row">
          <span class="info-icon"><?= nivas_icon('map', 'icon-sm') ?></span>
          <div>
            <strong>Physical Office</strong>
            <span><?= e(SITE_OFFICE_FULL) ?></span>
          </div>
        </div>
        <div class="info-row">
          <span class="info-icon"><?= nivas_icon('shield', 'icon-sm') ?></span>
          <div>
            <strong>Service Coverage</strong>
            <span><?= e(SITE_COVERAGE) ?></span>
          </div>
        </div>
      </div>

      <div class="note-box">
        <strong>Work Types Supported:</strong>
        <ul class="mini-check" style="margin-top:0.5rem;">
          <li>Material Supply Only (Garware HDPE, Nylon, SS Grills, Spikes)</li>
          <li>Installation-Only Labour Support</li>
          <li>Complete Turnkey Material + Installation</li>
        </ul>
      </div>
    </div>

    <div data-reveal="right">
      <?php nivas_render_quote_widget($enquiryResult); ?>
    </div>
  </div>
</section>
