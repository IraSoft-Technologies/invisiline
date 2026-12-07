<?php
declare(strict_types=1);

$sections = nivas_gallery_sections();
$items = nivas_gallery_items();
$photoCount = count(array_filter($items, static fn(array $i): bool => $i['media_type'] === 'image'));
$videoCount = count(array_filter($items, static fn(array $i): bool => $i['media_type'] !== 'image'));
$totalCount = count($items);
?>
<section class="page-hero page-hero-compact">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <h1><?= e(SITE_NAME) ?> Service Gallery</h1>
    <p class="hero-lead">Select a service category to view photos and videos, or reach us directly via Call or WhatsApp.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="gallery-toolbar" data-gallery-toolbar>
      <div class="filter-group">
        <span class="filter-group-label">Service Category</span>
        <div class="filter-tabs" role="tablist" aria-label="Filter gallery by service category">
          <button type="button" class="filter-btn is-active" data-cat-filter="all">All Services (<?= $totalCount ?>)</button>
          <?php foreach ($sections as $catSlug => $sec): ?>
            <button type="button" class="filter-btn" data-cat-filter="<?= e($catSlug) ?>"><?= e($sec['label']) ?> (<?= count($sec['items']) ?>)</button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="filter-group">
        <span class="filter-group-label">Media Type</span>
        <div class="filter-tabs" role="tablist" aria-label="Filter gallery by media type">
          <button type="button" class="filter-btn is-active" data-media-filter="all">All (<?= $totalCount ?>)</button>
          <button type="button" class="filter-btn" data-media-filter="image">Photos (<?= $photoCount ?>)</button>
          <button type="button" class="filter-btn" data-media-filter="video">Videos (<?= $videoCount ?>)</button>
        </div>
      </div>
    </div>

    <div class="gallery-categories-wrap" data-gallery-categories>
      <?php foreach ($sections as $catSlug => $sec): ?>
        <?php
          $catLabel = $sec['label'];
          $waText = 'Hello ' . SITE_NAME . ', I saw your ' . $catLabel . ' photos in the gallery and would like a quote.';
          $waHref = nivas_whatsapp_link($waText);
          $telHref = nivas_tel_link();
        ?>
        <section class="gallery-cat-section" data-category-section="<?= e($catSlug) ?>">
          <div class="gallery-cat-head">
            <div class="gallery-cat-title-wrap">
              <h2><?= e($catLabel) ?></h2>
              <span class="gallery-cat-count" data-cat-count><?= count($sec['items']) ?></span>
            </div>
            <a class="gallery-cat-link" href="<?= e($sec['service_url']) ?>">View <?= e($catLabel) ?> Details &rarr;</a>
          </div>

          <div class="gallery-grid" data-media-gallery-grid>
            <?php foreach ($sec['items'] as $item): ?>
              <?php
                $isVideo = $item['media_type'] === 'video';
                $isYouTube = $item['media_type'] === 'youtube';
                $filterMediaKind = $item['media_type'] === 'image' ? 'image' : 'video';
              ?>
              <article
                class="gallery-card gallery-card-clean<?= ($isVideo || $isYouTube) ? ' gallery-card-video' : '' ?>"
                data-media-kind="<?= e($filterMediaKind) ?>"
                data-category="<?= e($catSlug) ?>"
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
                        title="<?= e($catLabel) ?>"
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
                      data-lightbox-title="<?= e($catLabel) ?>"
                      data-lightbox-wa="<?= e($waHref) ?>"
                      aria-label="View larger <?= e($catLabel) ?> photo"
                    >
                      <img
                        src="<?= e(nivas_asset($item['src'])) ?>"
                        alt="<?= e($item['alt']) ?>"
                        width="<?= (int) ($item['width'] ?? 800) ?>"
                        height="<?= (int) ($item['height'] ?? 600) ?>"
                        loading="lazy"
                        decoding="async"
                      >
                    </button>
                  <?php endif; ?>
                </div>

                <div class="gallery-card-bar">
                  <span class="gallery-service-name"><?= e($catLabel) ?></span>
                  <div class="gallery-card-actions">
                    <a class="gallery-action-btn gallery-action-call" href="<?= e($telHref) ?>" aria-label="Call <?= e(SITE_NAME) ?> for <?= e($catLabel) ?>">
                      <?= nivas_icon('phone', 'icon-xs') ?>
                      <span>Call</span>
                    </a>
                    <a class="gallery-action-btn gallery-action-wa" href="<?= e($waHref) ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp <?= e(SITE_NAME) ?> for <?= e($catLabel) ?>">
                      <?= nivas_icon('whatsapp', 'icon-xs') ?>
                      <span>WhatsApp</span>
                    </a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endforeach; ?>
    </div>

    <div class="gallery-empty-state is-hidden" id="gallery-empty-state" role="status">
      <p>No media matches this filter combination yet. Try selecting <strong>All</strong> or another service category.</p>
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
    <div class="lightbox-caption-bar lightbox-bar-compact">
      <h3 id="lightbox-title"></h3>
      <div class="gallery-card-actions lightbox-actions">
        <a class="gallery-action-btn gallery-action-call" id="lightbox-call-btn" href="<?= e(nivas_tel_link()) ?>">
          <?= nivas_icon('phone', 'icon-xs') ?>
          <span>Call Us</span>
        </a>
        <a class="gallery-action-btn gallery-action-wa" id="lightbox-wa-btn" href="<?= e(nivas_whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer">
          <?= nivas_icon('whatsapp', 'icon-xs') ?>
          <span>WhatsApp</span>
        </a>
      </div>
    </div>
  </div>
</div>
