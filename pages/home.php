<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/quote_widget.php';

$services = nivas_services();
$locations = nivas_locations();
$featuredBlogs = array_slice(nivas_blog_posts(), 0, 3);
$homeFaqs = array_slice(nivas_faqs(), 0, 6);
?>

<!-- LIVE VIDEO SECTION -->
<section class="live-video-section" aria-label="Safety Nets and Invisible Grills Awareness Video">
  <div class="live-video-wrap">
    <?php
      $heroYtId = nivas_video_youtube_id();
      $heroVideoSrc = nivas_video_url();
    ?>
    <?php if ($heroYtId !== ''): ?>
      <iframe
        id="hero-awareness-video"
        class="live-video-el live-video-iframe"
        src="<?= e($heroVideoSrc) ?>"
        title="<?= e(SITE_NAME) ?> — Safety Nets, Pigeon Nets &amp; Invisible Grills Showcase"
        loading="eager"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        referrerpolicy="strict-origin-when-cross-origin"
        allowfullscreen
      ></iframe>
    <?php elseif ($heroVideoSrc !== ''): ?>
      <video
        id="hero-awareness-video"
        class="live-video-el"
        autoplay
        muted
        loop
        playsinline
        webkit-playsinline
        disablepictureinpicture
        preload="metadata"
        poster="<?= e(nivas_asset('assets/images/hero-invisible-grill.jpg')) ?>"
        width="1920"
        height="1080"
      >
        <source src="<?= e($heroVideoSrc) ?>" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    <?php endif; ?>
    <button type="button" class="video-toggle-btn live-video-control" id="hero-video-toggle" aria-label="Pause awareness video" aria-pressed="false">
      <span class="vt-icon-pause" aria-hidden="true">&#10074;&#10074;</span>
      <span class="vt-icon-play" aria-hidden="true">&#9654;</span>
      <span class="vt-label">Pause</span>
    </button>
  </div>
</section>

<section class="hero">
  <div class="hero-ambient" aria-hidden="true"></div>
  <div class="container hero-grid">
    <div class="hero-content">
      <div class="hero-badge hero-anim" style="--hero-delay: 0ms;">
        <span class="pulse-dot" aria-hidden="true"></span>
        <span>Safety. Protection. Peace of Mind. &bull; Primary Hub: Bengaluru</span>
      </div>
      <h1 class="hero-anim" style="--hero-delay: 90ms;">Safety Nets, Pigeon Nets &amp; <span class="text-gold-accent">Invisible Grills Across India</span></h1>
      <p class="hero-lead hero-anim" style="--hero-delay: 180ms;">
        Quality-vetted <a class="inline-hero-link" href="<?= e(nivas_url('/services/pigeon-nets')) ?>">Garware pigeon nets</a>, <a class="inline-hero-link" href="<?= e(nivas_url('/services/safety-nets')) ?>">balcony &amp; children safety nets</a>, <a class="inline-hero-link" href="<?= e(nivas_url('/services/invisible-grills')) ?>">SS 316/304 invisible grills</a>, <a class="inline-hero-link" href="<?= e(nivas_url('/services/ac-duct-protection')) ?>">AC &amp; duct protection</a>, cloth hangers, sports nets and UV shade nets for homes and businesses.
      </p>
      <div class="hero-actions hero-anim" style="--hero-delay: 260ms;">
        <a class="btn btn-gold btn-shine" href="#quote-estimator">Get a Free Quote</a>
        <a class="btn btn-outline-light" href="<?= e(nivas_tel_link()) ?>">
          <?= nivas_icon('phone', 'icon-sm') ?>
          Call Now
        </a>
        <a class="btn btn-whatsapp" href="<?= e(nivas_whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer">
          <?= nivas_icon('whatsapp', 'icon-sm') ?>
          Chat on WhatsApp
        </a>
        <a class="btn btn-ghost-light" href="#services-overview">Explore Services</a>
      </div>
      <ul class="hero-pillars hero-anim" style="--hero-delay: 340ms;" aria-label="Service capabilities">
        <li><?= nivas_icon('check', 'icon-xs') ?> Material Supply Only</li>
        <li><?= nivas_icon('check', 'icon-xs') ?> Installation Only</li>
        <li><?= nivas_icon('check', 'icon-xs') ?> Material + Installation</li>
      </ul>

      <div class="hero-metrics hero-anim" style="--hero-delay: 420ms;" aria-label="<?= e(SITE_NAME) ?> Highlights">
        <div class="metric-chip">
          <strong data-counter="8" data-suffix="+">8+</strong>
          <span>Core Solutions</span>
        </div>
        <div class="metric-chip">
          <strong>Bengaluru</strong>
          <span>Primary Operating Hub</span>
        </div>
        <div class="metric-chip">
          <strong data-counter="3">3</strong>
          <span>Flexible Work Modes</span>
        </div>
      </div>
    </div>

    <div class="hero-media hero-anim" style="--hero-delay: 160ms;">
      <figure class="hero-figure">
        <img
          src="<?= e(nivas_asset('assets/images/hero-invisible-grill.jpg')) ?>"
          alt="Sunlit modern Indian apartment balcony secured with sleek vertical stainless steel invisible grills"
          width="1280"
          height="714"
          fetchpriority="high"
          loading="eager"
          decoding="async"
        >
        <figcaption class="hero-caption">
          <div>
            <strong>Architectural Protection Without Blocking Views</strong>
            <span>Representative invisible grill &amp; balcony protection finish — site-measured across India.</span>
          </div>
        </figcaption>
      </figure>
    </div>
  </div>
</section>

<section class="trust-strip" aria-label="Key business highlights">
  <div class="container trust-grid">
    <div class="trust-item" data-reveal="up" style="--delay: 0ms;">
      <span class="trust-icon"><?= nivas_icon('layers', 'icon-md') ?></span>
      <div>
        <strong>Garware &amp; Vetted Materials</strong>
        <span>UV-treated HDPE, knotted nylon &amp; SS 316/304 cables matched to each opening.</span>
      </div>
    </div>
    <div class="trust-item" data-reveal="up" style="--delay: 80ms;">
      <span class="trust-icon"><?= nivas_icon('shield', 'icon-md') ?></span>
      <div>
        <strong>All 3 Engagement Options</strong>
        <span>Choose material supply, skilled labour installation, or full turnkey delivery.</span>
      </div>
    </div>
    <div class="trust-item" data-reveal="up" style="--delay: 160ms;">
      <span class="trust-icon"><?= nivas_icon('map', 'icon-md') ?></span>
      <div>
        <strong>Bengaluru Hub &amp; India Supply</strong>
        <span>Primary local installations in Bengaluru; material supply &amp; availability-checked project enquiries across India.</span>
      </div>
    </div>
    <div class="trust-item" data-reveal="up" style="--delay: 240ms;">
      <span class="trust-icon"><?= nivas_icon('check', 'icon-md') ?></span>
      <div>
        <strong>Clear Quotation &amp; Warranty</strong>
        <span>Site-measured estimates with exact product-specific warranty terms.</span>
      </div>
    </div>
  </div>
</section>

<section class="section" id="services-overview">
  <div class="container">
    <div class="section-head" data-reveal="up">
      <span class="eyebrow">Complete Protection Solutions Across India</span>
      <h2>Safety Nets, Pigeon Nets, Invisible Grills &amp; More</h2>
      <p>Every opening has distinct structural, sunlight and safety demands. Explore our eight core categories below to find the right grade and installation method.</p>
    </div>

    <div class="brand-banner-showcase" data-reveal="scale">
      <img
        src="<?= e(nivas_asset('assets/images/brand-banner.jpg')) ?>"
        alt="<?= e(SITE_NAME) ?> — <?= e(SITE_TAGLINE) ?> <?= e(SITE_MOTTO) ?>"
        width="1024"
        height="348"
        loading="lazy"
        decoding="async"
      >
    </div>

    <div class="service-grid">
      <?php $idx = 0; foreach ($services as $svc): ?>
        <article class="service-card" data-reveal="up" style="--delay: <?= ($idx % 4) * 80 ?>ms;">
          <a class="service-thumb" href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>">
            <img
              src="<?= e(nivas_asset($svc['image'])) ?>"
              alt="<?= e($svc['image_alt']) ?>"
              width="800"
              height="597"
              loading="lazy"
              decoding="async"
            >
            <span class="service-badge"><?= nivas_icon($svc['icon'], 'icon-sm') ?></span>
          </a>
          <div class="service-body">
            <h3><a href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>"><?= e($svc['name']) ?></a></h3>
            <p><?= e($svc['tagline']) ?></p>
            <ul class="mini-subs">
              <?php foreach (array_slice($svc['sub_services'], 0, 3) as $sub): ?>
                <li><?= e($sub['title']) ?></li>
              <?php endforeach; ?>
            </ul>
            <a class="card-link" href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>">
              Explore <?= e($svc['short_name']) ?> <?= nivas_icon('arrow', 'icon-xs') ?>
            </a>
          </div>
        </article>
      <?php $idx++; endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container split-panel">
    <div class="split-copy" data-reveal="left">
      <span class="eyebrow">Honest Product Guidance</span>
      <h2>Pigeon Nets vs. Bird Nets vs. Safety Nets — Know the Difference</h2>
      <p>Many local listings treat every net as identical. In practice, twine thickness, mesh opening size, perimeter border rope and anchor spacing change completely depending on whether you need bird exclusion or residential child/balcony safety.</p>
      <div class="comparison-mini">
        <div class="cmp-row">
          <strong>Pigeon Nets</strong>
          <span>Lighter UV-stabilized HDPE (~38–50 mm mesh) keeping balconies bright while blocking pigeons.</span>
        </div>
        <div class="cmp-row">
          <strong>Bird Nets</strong>
          <span>Tailored tighter apertures (~20–25 mm+ for sparrows/small birds) for ducts, shafts &amp; warehouses.</span>
        </div>
        <div class="cmp-row">
          <strong>Safety Nets</strong>
          <span>Heavier knotted nylon or braided HDPE with reinforced border rope for child, pet &amp; site safety.</span>
        </div>
      </div>
      <div class="btn-row">
        <a class="btn btn-green" href="<?= e(nivas_url('/materials')) ?>">Compare Materials &amp; Specs</a>
        <a class="btn btn-outline-green" href="<?= e(nivas_url('/about-us')) ?>">About Us</a>
      </div>
    </div>

    <div class="split-card" data-reveal="right">
      <span class="eyebrow">Work Engagement Models</span>
      <h3>Flexible Service Built Around Your Project</h3>
      <ul class="check-list">
        <li>
          <strong>Complete Material + Installation</strong>
          <span>End-to-end measurement, Garware/SS material supply, clean anchoring and final inspection.</span>
        </li>
        <li>
          <strong>Material Supply Only</strong>
          <span>Custom-sized net bundles, invisible grill hardware, spikes or pulley dryer kits supplied for builders &amp; contractors.</span>
        </li>
        <li>
          <strong>Installation-Only Support</strong>
          <span>Already purchased netting or hangers? Book experienced technicians for neat, tensioned site fitting.</span>
        </li>
      </ul>
      <div class="safety-callout" data-nosnippet>
        <strong>Important Safety Note:</strong> Standard residential balcony nets offer practical perimeter caution and should not be treated as certified industrial fall-arrest equipment unless specifically tested and contracted as such.
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head" data-reveal="up">
      <span class="eyebrow">Simple &amp; Transparent Workflow</span>
      <h2>How We Work — From Enquiry to Clean Installation</h2>
      <p>No guesswork pricing. Every installation is quoted cleanly based on your actual dimensions, material grade and site access.</p>
    </div>

    <div class="steps-grid">
      <div class="step-card" data-reveal="up" style="--delay: 0ms;">
        <span class="step-num">01</span>
        <h3>Share Requirement</h3>
        <p>Call, WhatsApp or submit our quick estimator with your service type and opening photos.</p>
      </div>
      <div class="step-card" data-reveal="up" style="--delay: 75ms;">
        <span class="step-num">02</span>
        <h3>Material Matching</h3>
        <p>Discuss Garware HDPE, nylon, SS 316/304 or UV shade density matched to your environment.</p>
      </div>
      <div class="step-card" data-reveal="up" style="--delay: 150ms;">
        <span class="step-num">03</span>
        <h3>Measurement &amp; Quote</h3>
        <p>Confirm exact square footage via site visit or measurements and receive a clear written quote.</p>
      </div>
      <div class="step-card" data-reveal="up" style="--delay: 225ms;">
        <span class="step-num">04</span>
        <h3>Clean Installation</h3>
        <p>Technicians fit perimeter anchors, tension cables or nets cleanly with minimal wall marks.</p>
      </div>
      <div class="step-card" data-reveal="up" style="--delay: 300ms;">
        <span class="step-num">05</span>
        <h3>Final Inspection</h3>
        <p>Verify tension, AC unit access, edge clearance and applicable product warranty documentation.</p>
      </div>
    </div>
  </div>
</section>

<section class="section section-emerald">
  <div class="container">
    <div class="section-head section-head-light" data-reveal="up">
      <span class="eyebrow">Bengaluru Hub &amp; Regional Enquiries</span>
      <h2>Primary Service in Bengaluru &mdash; Enquiries Across India</h2>
      <p>Bengaluru is our primary operating and installation hub at <?= e(SITE_NAME) ?>. Hyderabad and Guntur have limited coverage confirmed individually, and other regional pages support enquiry-based feasibility checks and Material Supply Only.</p>
    </div>

    <div class="location-pills">
      <?php $lIdx = 0; foreach ($locations as $loc): ?>
        <a class="location-pill" data-reveal="scale" style="--delay: <?= ($lIdx % 6) * 55 ?>ms;" href="<?= e(nivas_url('/locations/' . $loc['slug'])) ?>">
          <?= nivas_icon('map', 'icon-xs') ?>
          <span><?= e($loc['name']) ?><?= $loc['slug'] === 'bengaluru' ? ' (Primary Hub)' : '' ?></span>
        </a>
      <?php $lIdx++; endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head" data-reveal="up">
      <span class="eyebrow">Knowledge Centre &amp; Buying Guides</span>
      <h2>Compare Materials, Costs &amp; Installation Best Practices</h2>
      <p>Practical homeowner &amp; buyer guides written by our technical team before you choose netting, invisible grills or bird deterrents.</p>
    </div>

    <div class="gallery-grid">
      <?php $bIdx = 0; foreach ($featuredBlogs as $bp): ?>
        <article class="gallery-card" data-reveal="up" style="--delay: <?= ($bIdx % 3) * 80 ?>ms;">
          <a class="gallery-media" href="<?= e(nivas_url('/blog/' . $bp['slug'])) ?>">
            <img src="<?= e(nivas_asset($bp['image'])) ?>" alt="<?= e($bp['image_alt']) ?>" width="800" height="597" loading="lazy" decoding="async">
            <span class="gallery-tag"><?= e($bp['category']) ?></span>
          </a>
          <div class="gallery-body">
            <h3><a href="<?= e(nivas_url('/blog/' . $bp['slug'])) ?>"><?= e($bp['headline']) ?></a></h3>
            <p><?= e($bp['meta_description']) ?></p>
            <a class="card-link" href="<?= e(nivas_url('/blog/' . $bp['slug'])) ?>">Read Guide <?= nivas_icon('arrow', 'icon-xs') ?></a>
          </div>
        </article>
      <?php $bIdx++; endforeach; ?>
    </div>

    <div class="center-cta" data-reveal="up">
      <a class="btn btn-green" href="<?= e(nivas_url('/blog')) ?>">Explore All <?= count(nivas_blog_posts()) ?> Knowledge Guides &rarr;</a>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container">
    <div class="section-head" data-reveal="up">
      <span class="eyebrow">Frequently Asked Questions</span>
      <h2>Answers Before You Request a Quote</h2>
      <p>Clear answers on material options, product distinctions, pricing factors and warranty terms.</p>
    </div>

    <div class="faq-list" data-faq-accordion data-reveal="up">
      <?php foreach ($homeFaqs as $index => $faq): ?>
        <details class="faq-item"<?= $index === 0 ? ' open' : '' ?>>
          <summary><?= e($faq['q']) ?></summary>
          <div class="faq-answer"><p><?= e($faq['a']) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>

    <div class="center-cta" data-reveal="up">
      <a class="btn btn-outline-green" href="<?= e(nivas_url('/faqs')) ?>">Read All FAQs &rarr;</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container contact-split">
    <div class="contact-side-info" data-reveal="left">
      <span class="eyebrow">Direct Support</span>
      <h2>Talk to <?= e(SITE_NAME) ?></h2>
      <p>Looking for pigeon nets, balcony safety nets, invisible grills or bulk material supply? Speak directly with our team for honest guidance and a tailored quotation.</p>

      <div class="info-cards">
        <div class="info-row">
          <span class="info-icon"><?= nivas_icon('phone', 'icon-sm') ?></span>
          <div>
            <strong>Phone &amp; WhatsApp</strong>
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
            <strong>Office Address</strong>
            <span><?= e(SITE_OFFICE_FULL) ?></span>
          </div>
        </div>
      </div>

      <div class="note-box">
        <strong>Service &amp; Supply Coverage:</strong> Primary operating hub and local site visits in Bengaluru (Yeshwanthpur office). Hyderabad and Guntur offer limited coverage confirmed individually; all other regional pages accept enquiry-based requests for Material Supply Only or installation subject to location, scheduling, transport feasibility and operational availability.
      </div>
      <div class="btn-row">
        <a class="btn btn-green" href="<?= e(nivas_tel_link()) ?>"><?= nivas_icon('phone', 'icon-sm') ?> Call <?= e(SITE_PHONE_DISPLAY) ?></a>
        <a class="btn btn-whatsapp" href="<?= e(nivas_whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer"><?= nivas_icon('whatsapp', 'icon-sm') ?> WhatsApp Us</a>
        <a class="btn btn-outline-green" href="<?= e(nivas_url('/contact-us')) ?>">Contact Us</a>
      </div>
    </div>

    <div data-reveal="right">
      <?php nivas_render_quote_widget($enquiryResult); ?>
    </div>
  </div>
</section>
