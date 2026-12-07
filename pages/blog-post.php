<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/quote_widget.php';

/** @var array $post */
$allPosts = nivas_blog_posts();
$allServices = nivas_all_services();
$relatedSvc = $allServices[$post['related_service']] ?? null;
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow"><?= e($post['category']) ?> &bull; <?= e($post['reading_time']) ?></span>
    <h1><?= e($post['headline']) ?></h1>
    <p class="hero-lead"><?= e($post['intro']) ?></p>
    <p class="article-byline" data-nosnippet>
      <span>By <strong><?= e(SITE_NAME) ?> Technical Team</strong></span>
      <span aria-hidden="true">&bull;</span>
      <span>Reviewed by <?= e(SITE_NAME) ?> Operations (Yeshwanthpur, Bengaluru)</span>
      <span aria-hidden="true">&bull;</span>
      <time datetime="<?= e($post['published_at']) ?>">Published <?= e(date('M j, Y', strtotime($post['published_at']))) ?></time>
      <?php if ($post['modified_at'] !== $post['published_at']): ?>
        <span aria-hidden="true">&bull;</span>
        <time datetime="<?= e($post['modified_at']) ?>">Updated <?= e(date('M j, Y', strtotime($post['modified_at']))) ?></time>
      <?php endif; ?>
    </p>
  </div>
</section>

<section class="section">
  <div class="container detail-layout">
    <article class="detail-main article-body">
      <div class="blog-cover">
        <img
          src="<?= e(nivas_asset($post['image'])) ?>"
          alt="<?= e($post['image_alt']) ?>"
          width="800"
          height="597"
          fetchpriority="high"
        >
      </div>

      <?php foreach ($post['sections'] as $sec): ?>
        <h2><?= e($sec['heading']) ?></h2>
        <?php foreach ($sec['paragraphs'] ?? [] as $para): ?>
          <p><?= e($para) ?></p>
        <?php endforeach; ?>
        <?php if (!empty($sec['bullets'])): ?>
          <ul class="mini-check article-bullets">
            <?php foreach ($sec['bullets'] as $bullet): ?>
              <li><?= e($bullet) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      <?php endforeach; ?>

      <div class="safety-callout" data-nosnippet>
        <strong>Specification &amp; Coverage Note:</strong> <?= e(SITE_NAME) ?> supplies Garware HDPE, nylon safety nets, stainless steel SS 316/304 invisible grills, and custom shade panels across India from our office in Yeshwanthpur, Bengaluru. Always share site measurements for a tailored written quote and applicable product-specific warranty terms.
      </div>

      <?php if (!empty($post['faqs'])): ?>
        <h2>Frequently Asked Questions</h2>
        <div class="faq-list" data-faq-accordion>
          <?php foreach ($post['faqs'] as $idx => $faq): ?>
            <details class="faq-item"<?= $idx === 0 ? ' open' : '' ?>>
              <summary><?= e($faq['q']) ?></summary>
              <div class="faq-answer"><p><?= e($faq['a']) ?></p></div>
            </details>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="btn-row">
        <?php if ($relatedSvc !== null): ?>
          <a class="btn btn-green" href="<?= e(nivas_url('/services/' . $relatedSvc['slug'])) ?>">Explore <?= e($relatedSvc['name']) ?></a>
        <?php endif; ?>
        <a class="btn btn-outline-green" href="<?= e(nivas_url('/materials')) ?>">Compare All Materials</a>
        <a class="btn btn-gold" href="#article-quote">Request a Free Quote</a>
      </div>
    </article>

    <aside class="detail-sidebar" data-nosnippet>
      <?php if ($relatedSvc !== null): ?>
        <div class="sidebar-card sidebar-highlight">
          <h3>Related Service</h3>
          <p><strong><?= e($relatedSvc['name']) ?></strong></p>
          <p class="small-muted"><?= e($relatedSvc['tagline']) ?></p>
          <a class="btn btn-green btn-full" href="<?= e(nivas_url('/services/' . $relatedSvc['slug'])) ?>">View <?= e($relatedSvc['short_name']) ?> Details</a>
        </div>
      <?php endif; ?>

      <div class="sidebar-card">
        <h3>Related Guides</h3>
        <ul class="related-links">
          <?php foreach ($post['related_blogs'] ?? [] as $rSlug): if (isset($allPosts[$rSlug])): ?>
            <li><a href="<?= e(nivas_url('/blog/' . $rSlug)) ?>"><?= e($allPosts[$rSlug]['headline']) ?> &rarr;</a></li>
          <?php endif; endforeach; ?>
          <li><a href="<?= e(nivas_url('/blog')) ?>">Browse All Knowledge Guides &rarr;</a></li>
        </ul>
      </div>

      <div class="sidebar-card">
        <h3>Regional Pages</h3>
        <ul class="related-links">
          <li><a href="<?= e(nivas_url('/locations/bengaluru')) ?>">Bengaluru (Yeshwanthpur HQ) &rarr;</a></li>
          <li><a href="<?= e(nivas_url('/locations/hyderabad')) ?>">Hyderabad &rarr;</a></li>
          <li><a href="<?= e(nivas_url('/locations/chennai')) ?>">Chennai &rarr;</a></li>
          <li><a href="<?= e(nivas_url('/locations/mumbai')) ?>">Mumbai &rarr;</a></li>
          <li><a href="<?= e(nivas_url('/service-areas')) ?>">View All Pan-India Cities &rarr;</a></li>
        </ul>
      </div>
    </aside>
  </div>
</section>

<section class="section section-soft" id="article-quote">
  <div class="container narrow-quote">
    <?php nivas_render_quote_widget($enquiryResult, $relatedSvc['name'] ?? ''); ?>
  </div>
</section>
