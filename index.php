<?php
require_once __DIR__ . '/data/content.php';
$page_title = 'Boutique Nail Salon';
$page_desc  = 'Vogue Nails & Spa is a boutique nail studio offering luxury manicures, custom gel nail art, and relaxing pedicures — with hospital-grade hygiene standards.';
$current    = 'index.php';
require __DIR__ . '/includes/header.php';
?>

<main>

  <!-- ============ HERO ============ -->
  <section class="hero">
    <div class="container hero-inner">
      <div class="hero-copy">
        <span class="eyebrow">Boutique Nail Studio</span>
        <h1>Nails, considered<br><em>down to the cuticle.</em></h1>
        <p class="lede">Luxury manicures, custom gel nail art, and relaxing pedicures — performed with hospital-grade tools and a level of finish you'll want to photograph.</p>
        <div class="hero-actions">
          <a href="contact.php" class="btn btn-primary">Book Appointment</a>
          <a href="services.php" class="btn btn-outline">View Services &amp; Pricing</a>
        </div>
        <div class="hero-trust">
          <span><strong>4.9★</strong> average rating</span>
          <span><strong>100%</strong> single-use tools</span>
          <span><strong>7 yrs</strong> in the neighborhood</span>
        </div>
      </div>

      <div class="hero-art nail-frame">
        <div class="ph ph-gold">
          <span class="ph-icon">
            <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
              <path d="M12 2c2.5 3 4 6.8 4 10.2A4 4 0 0 1 8 12.2C8 8.8 9.5 5 12 2Z"/>
              <path d="M8.5 19.5c1 .8 2.2 1.2 3.5 1.2s2.5-.4 3.5-1.2"/>
            </svg>
          </span>
          <span class="ph-label">Studio photography — coming soon</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ STRIP ============ -->
  <div class="strip" aria-hidden="true">
    <div class="strip-track">
      <span>Gel Manicures</span><span>Custom Nail Art</span><span>Luxury Pedicures</span><span>Chrome Finishes</span><span>Gel Extensions</span>
      <span>Gel Manicures</span><span>Custom Nail Art</span><span>Luxury Pedicures</span><span>Chrome Finishes</span><span>Gel Extensions</span>
    </div>
  </div>

  <!-- ============ ABOUT / HYGIENE ============ -->
  <section class="section" id="about">
    <div class="container grid-2">
      <div class="about-art nail-frame">
        <div class="ph ph-alt">
          <span class="ph-icon">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
              <rect x="4" y="3" width="16" height="18" rx="2"/>
              <path d="M9 8h6M9 12h6M9 16h3"/>
            </svg>
          </span>
          <span class="ph-label">Sterilization station — coming soon</span>
        </div>
      </div>

      <div>
        <span class="eyebrow">Why Clients Switch to Us</span>
        <h2 class="mt-16">Meticulous, by nature.</h2>
        <p class="lede mt-16">We built Vogue around one non-negotiable: a nail studio should be as clean as it is beautiful. Every station, every tool, every technician meets a standard most salons treat as optional.</p>

        <div class="hygiene-list">
          <?php foreach ($hygiene_points as $point): ?>
            <div class="hygiene-item">
              <span class="hygiene-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
              </span>
              <div>
                <h4><?= htmlspecialchars($point['title']) ?></h4>
                <p><?= htmlspecialchars($point['text']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <a href="contact.php" class="btn btn-blush mt-24">Book Appointment</a>
      </div>
    </div>
  </section>

  <!-- ============ TRENDING STYLES ============ -->
  <section class="section section-tight" style="background:var(--white); border-top:1px solid var(--line); border-bottom:1px solid var(--line);">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">On the Books This Season</span>
        <h2>Trending styles right now.</h2>
        <p class="lede">A rotating edit of what our artists are booking most — pulled straight from this month's appointment list.</p>
      </div>

      <div class="styles-grid">
        <?php foreach ($trending_styles as $style): ?>
          <div class="style-card reveal">
            <div class="style-thumb nail-frame tile">
              <div class="ph <?= htmlspecialchars($style['class']) ?>">
                <span class="ph-label"><?= htmlspecialchars($style['name']) ?></span>
              </div>
            </div>
            <h4><?= htmlspecialchars($style['name']) ?></h4>
            <p><?= htmlspecialchars($style['text']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <p class="center mt-24"><a href="gallery.php" class="btn btn-outline">See Full Gallery</a></p>
    </div>
  </section>

  <!-- ============ TESTIMONIALS ============ -->
  <section class="section" id="reviews">
    <div class="container">
      <div class="section-head center">
        <span class="eyebrow">Customer Love</span>
        <h2>Don't just take our word for it.</h2>
      </div>

      <div class="testi-grid">
        <?php foreach ($testimonials as $t): ?>
          <div class="testi-card reveal">
            <span class="stars">★★★★★</span>
            <p class="testi-quote">"<?= htmlspecialchars($t['quote']) ?>"</p>
            <div class="testi-person">
              <span class="testi-avatar"></span>
              <div>
                <strong><?= htmlspecialchars($t['name']) ?></strong>
                <span><?= htmlspecialchars($t['role']) ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ FINAL CTA ============ -->
  <section class="section-tight">
    <div class="container">
      <div class="cta-banner reveal">
        <span class="eyebrow" style="color:var(--blush-soft);">Limited Weekend Slots</span>
        <h2>Your hands deserve a standing appointment.</h2>
        <p class="lede center">Choose your service, pick a time, and walk in to a chair that's already sterilized and waiting.</p>
        <a href="contact.php" class="btn btn-blush">Book Appointment</a>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
