<?php
declare(strict_types=1);

$items = nivas_gallery_items();
$allServices = nivas_all_services();
$photoCount = count(array_filter($items, static fn(array $i): bool => $i['media_type'] === 'image'));
$videoCount = count(array_filter($items, static fn(array $i): bool => $i['media_type'] !== 'image'));

$presentCats = [];
foreach ($items as $it) {
    $cat = $it['category'];
    if (!isset($presentCats[$cat])) {
        $presentCats[$cat] = $it['category_label'];
    }
}
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">Photos &amp; Videos Showcase</span>
    <h1>Invisiline Service Photo &amp; Video Gallery</h1>
    <p class="hero-lead">Explore photos and videos covering safety nets, pigeon nets, SS 316/304 invisible grills, AC &amp; duct netting, ceiling cloth hangers, sports nets, bird spikes and shade canopies across India.</p>
    <div class="hero-actions">
      <a class="btn btn-gold" href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">Request Similar Quote</a>
      <a class="btn btn-outline-light" href="<?= e(nivas_whatsapp_link('Hello Invisiline, I viewed your website gallery and would like a quotation.')) ?>" target="_blank" rel="noopener noreferrer">
        <?= nivas_icon('whatsapp', 'icon-sm') ?>
        WhatsApp Site Photos
      </a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="gallery-toolbar" data-gallery-toolbar>
      <div class="filter-group">
        <span class="filter-group-label">Media Type</span>
        <div class="filter-tabs" role="tablist" aria-label="Filter gallery by media type">
          <button type="button" class="filter-btn is-active" data-media-filter="all">All Media (<?= count($items) ?>)</button>
          <button type="button" class="filter-btn" data-media-filter="image">Photos (<?= $photoCount ?>)</button>
          <button type="button" class="filter-btn" data-media-filter="video">Videos (<?= $videoCount ?>)</button>
        </div>
      </div>

      <div class="filter-group">
        <span class="filter-group-label">Service Category</span>
        <div class="filter-tabs" role="tablist" aria-label="Filter gallery by service category">
          <button type="button" class="filter-btn is-active" data-cat-filter="all">All Services</button>
          <?php foreach ($presentCats as $catSlug => $catLabel): ?>
            <button type="button" class="filter-btn" data-cat-filter="<?= e($catSlug) ?>"><?= e($catLabel) ?></button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="gallery-grid" data-media-gallery-grid>
      <?php $idx = 0; foreach ($items as $item): ?>
        <?php
          $isVideo = $item['media_type'] === 'video';
          $isYouTube = $item['media_type'] === 'youtube';
          $filterMediaKind = $item['media_type'] === 'image' ? 'image' : 'video';
          $svcSlug = $item['category'];
          $svcLink = isset($allServices[$svcSlug]) ? nivas_url('/services/' . $svcSlug) : nivas_url('/services');
        ?>
        <article
          class="gallery-card<?= ($isVideo || $isYouTube) ? ' gallery-card-video' : '' ?>"
          data-media-kind="<?= e($filterMediaKind) ?>"
          data-category="<?= e($svcSlug) ?>"
          data-reveal="up"
          style="--delay: <?= ($idx % 3) * 65 ?>ms;"
        >
          <div class="gallery-media">
            <?php if ($isVideo): ?>
              <video
                class="gallery-video-el"
                controls
                playsinline
                preload="metadata"
                <?= !empty($item['poster']) ? 'poster="' . e(nivas_asset($item['poster'])) . '"' : '' ?>
                width="<?= (int) ($item['width'] ?? 1280) ?>"
                height="<?= (int) ($item['height'] ?? 720) ?>"
              >
                <source src="<?= e(nivas_asset($item['src'])) ?>" type="video/mp4">
                Your browser does not support embedded video playback.
              </video>
            <?php elseif ($isYouTube): ?>
              <div class="gallery-yt-wrap">
                <iframe
                  src="https://www.youtube-nocookie.com/embed/<?= e($item['src']) ?>?rel=0"
                  title="<?= e($item['title']) ?>"
                  loading="lazy"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen
                ></iframe>
              </div>
            <?php else: ?>
              <button
                type="button"
                class="gallery-zoom-trigger"
                data-lightbox-src="<?= e(nivas_asset($item['src'])) ?>"
                data-lightbox-title="<?= e($item['title']) ?>"
                data-lightbox-caption="<?= e($item['caption']) ?>"
                aria-label="Enlarge photo: <?= e($item['title']) ?>"
              >
                <img
                  src="<?= e(nivas_asset($item['src'])) ?>"
                  alt="<?= e($item['alt']) ?>"
                  width="<?= (int) ($item['width'] ?? 800) ?>"
                  height="<?= (int) ($item['height'] ?? 600) ?>"
                  loading="lazy"
                  decoding="async"
                >
                <span class="gallery-zoom-hint" aria-hidden="true">View Full Photo</span>
              </button>
            <?php endif; ?>
            <span class="gallery-tag"><?= $filterMediaKind === 'video' ? 'Video &bull; ' : '' ?><?= e($item['category_label']) ?></span>
          </div>

          <div class="gallery-body">
            <h2><?= e($item['title']) ?></h2>
            <p><?= e($item['caption']) ?></p>
            <?php if (!empty($item['location'])): ?>
              <div class="gallery-meta">
                <span><strong>Scope:</strong> <?= e($item['location']) ?></span>
              </div>
            <?php endif; ?>
            <div class="btn-row">
              <a class="card-link" href="<?= e($svcLink) ?>">View Service <?= nivas_icon('arrow', 'icon-xs') ?></a>
              <a class="card-link" href="<?= e(nivas_whatsapp_link('Hello Invisiline, I saw "' . $item['title'] . '" in your gallery and want a free quotation.')) ?>" target="_blank" rel="noopener noreferrer">Get Quote</a>
            </div>
          </div>
        </article>
      <?php $idx++; endforeach; ?>
    </div>

    <div class="gallery-empty-state is-hidden" id="gallery-empty-state" role="status">
      <p>No media items match this filter combination yet. Try selecting <strong>All Media</strong> or another service category.</p>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container cta-banner">
    <div>
      <h2>Share Your Balcony or Site Photo for an Instant Estimate</h2>
      <p>Upload site images directly in our quotation calculator or explore installation specifications across all 8 services.</p>
    </div>
    <div class="btn-row">
      <a class="btn btn-gold" href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">Upload Photo &amp; Get Quote</a>
      <a class="btn btn-green" href="<?= e(nivas_url('/projects')) ?>">View Service Showcase</a>
    </div>
  </div>
</section>

<div class="lightbox-modal" id="gallery-lightbox" role="dialog" aria-modal="true" aria-labelledby="lightbox-title" hidden>
  <div class="lightbox-backdrop" data-lightbox-close></div>
  <div class="lightbox-dialog">
    <button type="button" class="lightbox-close" id="lightbox-close-btn" data-lightbox-close aria-label="Close photo preview">&times;</button>
    <div class="lightbox-media-wrap">
      <img id="lightbox-img" src="" alt="">
    </div>
    <div class="lightbox-caption-bar">
      <h3 id="lightbox-title"></h3>
      <p id="lightbox-desc"></p>
    </div>
  </div>
</div>
