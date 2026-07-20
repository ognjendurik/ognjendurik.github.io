<?php
require_once __DIR__ . '/data/content.php';
$page_title = 'Gallery';
$page_desc  = 'Browse minimalist, chrome, and hand-painted nail art from Vogue Nails & Spa, plus our signature pedicure finishes.';
$current    = 'gallery.php';
require __DIR__ . '/includes/header.php';
?>

<main>

  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Gallery</span>
      <h1 class="mt-16">Work worth<br><em>screenshotting.</em></h1>
      <p class="lede">A running record of what's coming off our tables — minimalist lines, mirror chrome, and hand-painted detail. Filter by style, or scroll it all.</p>
    </div>
  </section>

  <section class="section-tight">
    <div class="container">

      <div class="filter-bar" id="filterBar" role="group" aria-label="Filter gallery by style">
        <?php foreach ($gallery_filters as $key => $label): ?>
          <button class="filter-btn <?= $key === 'all' ? 'active' : '' ?>" data-filter="<?= htmlspecialchars($key) ?>">
            <?= htmlspecialchars($label) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="gallery-grid" id="galleryGrid">
        <?php foreach ($gallery_items as $i => $item): ?>
          <button class="gallery-item nail-frame tile reveal" data-cat="<?= htmlspecialchars($item['cat']) ?>" data-index="<?= $i ?>">
            <span class="gallery-tag"><?= htmlspecialchars($gallery_filters[$item['cat']] ?? $item['cat']) ?></span>
            <div class="ph <?= htmlspecialchars($item['class']) ?>">
              <span class="ph-label"><?= htmlspecialchars($item['name']) ?></span>
            </div>
          </button>
        <?php endforeach; ?>
      </div>

      <p class="gallery-empty" id="galleryEmpty">No pieces in this category yet — check back soon, or browse another style above.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="cta-banner reveal">
        <span class="eyebrow" style="color:var(--blush-soft);">See Something You Like?</span>
        <h2>Bring the screenshot in.</h2>
        <p class="lede center">Show your artist any look from this gallery — or your own inspiration photo — and we'll build it on you.</p>
        <a href="contact.php" class="btn btn-blush">Book Appointment</a>
      </div>
    </div>
  </section>

</main>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Nail design preview">
  <div class="lightbox-inner">
    <button class="lightbox-close" id="lightboxClose" aria-label="Close preview">Close ✕</button>
    <button class="lightbox-nav prev" id="lightboxPrev" aria-label="Previous design">‹</button>
    <div class="nail-frame">
      <div class="ph" id="lightboxArt"><span class="ph-label" id="lightboxLabel"></span></div>
    </div>
    <button class="lightbox-nav next" id="lightboxNext" aria-label="Next design">›</button>
    <p class="lightbox-caption" id="lightboxCaption"></p>
  </div>
</div>

<?php
$gallery_items_json = json_encode($gallery_items);
?>
<script>
  window.GALLERY_ITEMS = <?= $gallery_items_json ?>;
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
