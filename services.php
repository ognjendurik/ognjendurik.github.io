<?php
require_once __DIR__ . '/data/content.php';
$page_title = 'Services & Pricing';
$page_desc  = 'Full pricing for manicures, gel extensions, custom nail art, pedicures, and add-ons at Vogue Nails & Spa.';
$current    = 'services.php';
require __DIR__ . '/includes/header.php';
?>

<main>

  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Services &amp; Pricing</span>
      <h1 class="mt-16">Priced clearly.<br><em>Booked easily.</em></h1>
      <p class="lede">Every service below includes the same hospital-grade sterilization and single-use tools — no upcharge for clean. Prices reflect our standard rate; ask your artist about seasonal add-ons.</p>
      <div class="hero-actions mt-24">
        <a href="contact.php" class="btn btn-primary">Book Appointment</a>
      </div>
    </div>
  </section>

  <div class="container">
    <nav class="pricing-nav" aria-label="Jump to pricing category">
      <?php foreach ($pricing as $key => $cat): ?>
        <a href="#<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($cat['label']) ?></a>
      <?php endforeach; ?>
    </nav>
  </div>

  <div class="container">
    <?php foreach ($pricing as $key => $cat): ?>
      <section class="price-category" id="<?= htmlspecialchars($key) ?>">
        <div class="price-cat-head">
          <div>
            <h2><?= htmlspecialchars($cat['label']) ?></h2>
            <p><?= htmlspecialchars($cat['blurb']) ?></p>
          </div>
        </div>

        <div class="price-table">
          <?php foreach ($cat['items'] as $item): ?>
            <div class="price-row reveal">
              <div>
                <?php if (!empty($item['badge'])): ?>
                  <span class="price-badge"><?= htmlspecialchars($item['badge']) ?></span>
                <?php endif; ?>
                <div class="price-row-name"><?= htmlspecialchars($item['name']) ?></div>
                <div class="price-row-desc"><?= htmlspecialchars($item['desc']) ?></div>
              </div>
              <div class="price-row-amount">
                $<?= htmlspecialchars((string)$item['price']) ?>
                <span><?= htmlspecialchars($item['time']) ?></span>
              </div>
              <div class="price-row-book">
                <a href="contact.php?service=<?= urlencode($item['name']) ?>" class="btn btn-outline btn-sm">Book</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>

    <div class="price-note">
      Prices are our standard studio rates and may vary slightly for nail length, condition, or intricate custom art. Your artist will always confirm the total before starting a service.
    </div>
  </div>

  <section class="section">
    <div class="container">
      <div class="cta-banner reveal">
        <span class="eyebrow" style="color:var(--blush-soft);">Ready When You Are</span>
        <h2>Pick a service, pick a time.</h2>
        <p class="lede center">Booking takes under a minute — choose your appointment and we'll confirm by text.</p>
        <a href="contact.php" class="btn btn-blush">Book Appointment</a>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
