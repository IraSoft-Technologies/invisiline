<?php
declare(strict_types=1);

$posts = nivas_blog_posts();
$categories = array_values(array_unique(array_map(static fn(array $p): string => $p['category'], $posts)));
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">Knowledge Centre &amp; Buyer Guides</span>
    <h1>Safety Net, Pigeon Net &amp; Invisible Grill Guides Across India</h1>
    <p class="hero-lead">Practical material comparisons, installation guides, maintenance care and quotation cost breakdowns prepared by the <?= e(SITE_NAME) ?> Technical Team.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="filter-tabs" role="tablist" aria-label="Filter articles by topic category">
      <button type="button" class="filter-btn is-active" data-filter="all">All Guides (<?= count($posts) ?>)</button>
      <?php foreach ($categories as $cat): ?>
        <?php $catSlug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($cat))); ?>
        <button type="button" class="filter-btn" data-filter="<?= e($catSlug) ?>"><?= e($cat) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="gallery-grid" data-gallery-grid>
      <?php $idx = 0; foreach ($posts as $post): ?>
        <?php $catSlug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($post['category']))); ?>
        <article class="gallery-card" data-category="<?= e($catSlug) ?>" data-reveal="up" style="--delay: <?= ($idx % 3) * 70 ?>ms;">
          <a class="gallery-media" href="<?= e(nivas_url('/blog/' . $post['slug'])) ?>">
            <img
              src="<?= e(nivas_asset($post['image'])) ?>"
              alt="<?= e($post['image_alt']) ?>"
              width="800"
              height="597"
              loading="lazy"
              decoding="async"
            >
            <span class="gallery-tag"><?= e($post['category']) ?></span>
          </a>
          <div class="gallery-body">
            <h2><a href="<?= e(nivas_url('/blog/' . $post['slug'])) ?>"><?= e($post['headline']) ?></a></h2>
            <p><?= e($post['meta_description']) ?></p>
            <div class="gallery-meta">
              <span>Published <?= e(date('M j, Y', strtotime($post['published_at']))) ?> &bull; <?= e($post['reading_time']) ?></span>
            </div>
            <div class="btn-row">
              <a class="card-link" href="<?= e(nivas_url('/blog/' . $post['slug'])) ?>">Read Full Guide <?= nivas_icon('arrow', 'icon-xs') ?></a>
            </div>
          </div>
        </article>
      <?php $idx++; endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container cta-banner">
    <div>
      <h2>Need Guidance Choosing the Right Material?</h2>
      <p>Share your apartment opening photos or dimensions to compare Garware HDPE, nylon safety nets, and SS 316/304 invisible grills.</p>
    </div>
    <div class="btn-row">
      <a class="btn btn-gold" href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">Request a Free Quote</a>
      <a class="btn btn-green" href="<?= e(nivas_url('/materials')) ?>">Compare Material Specs</a>
    </div>
  </div>
</section>
