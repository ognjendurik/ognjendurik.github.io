<?php
require_once __DIR__ . '/data/content.php';
$page_title = 'Contact & Booking';
$page_desc  = 'Book your appointment at Vogue Nails & Spa, find our studio hours, address, and directions.';
$current    = 'contact.php';

$prefill_service = isset($_GET['service']) ? trim($_GET['service']) : '';
$today_name = date('l');

require __DIR__ . '/includes/header.php';
?>

<main>

  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Contact &amp; Booking</span>
      <h1 class="mt-16">Let's get you<br><em>in the chair.</em></h1>
      <p class="lede">Book online in under a minute, or call the studio directly — either way, we'll confirm your slot by text within the hour.</p>
    </div>
  </section>

  <section class="section-tight">
    <div class="container contact-layout">

      <!-- ============ BOOKING FORM ============ -->
      <div>
        <div class="booking-card">
          <h3>Request an appointment</h3>
          <p class="text-taupe mt-8" style="font-size:0.9rem;">We'll confirm availability by text or email — this holds your requested time, it doesn't guarantee it until confirmed.</p>

          <div class="form-status" id="formStatus" role="status" aria-live="polite"></div>

          <form id="bookingForm" action="booking-process.php" method="POST" novalidate>
            <!-- Honeypot: hidden from real visitors, catches basic bots -->
            <div style="position:absolute; left:-9999px; top:-9999px;" aria-hidden="true">
              <label for="website">Leave this field empty</label>
              <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>
            <div class="mt-24"></div>

            <div class="form-grid-2">
              <div class="form-row" data-field="name">
                <label for="name">Full name <span class="req">*</span></label>
                <input type="text" id="name" name="name" placeholder="Jane Doe" required>
                <span class="form-error">Please enter your name.</span>
              </div>
              <div class="form-row" data-field="phone">
                <label for="phone">Phone <span class="req">*</span></label>
                <input type="tel" id="phone" name="phone" placeholder="(310) 555-0148" required>
                <span class="form-error">Please enter a valid phone number.</span>
              </div>
            </div>

            <div class="form-row" data-field="email">
              <label for="email">Email <span class="req">*</span></label>
              <input type="email" id="email" name="email" placeholder="jane@email.com" required>
              <span class="form-error">Please enter a valid email address.</span>
            </div>

            <div class="form-row" data-field="service">
              <label for="service">Service <span class="req">*</span></label>
              <select id="service" name="service" required>
                <option value="" disabled <?= $prefill_service === '' ? 'selected' : '' ?>>Choose a service…</option>
                <?php foreach ($booking_services as $s): ?>
                  <option value="<?= htmlspecialchars($s) ?>" <?= $prefill_service === $s ? 'selected' : '' ?>><?= htmlspecialchars($s) ?></option>
                <?php endforeach; ?>
              </select>
              <span class="form-error">Please choose a service.</span>
            </div>

            <div class="form-row" data-field="date">
              <label for="date">Preferred date <span class="req">*</span></label>
              <input type="date" id="date" name="date" min="<?= date('Y-m-d') ?>" required>
              <span class="form-error">Please choose an upcoming date.</span>
            </div>

            <div class="form-row" data-field="time">
              <label>Preferred time <span class="req">*</span></label>
              <div class="slot-grid" id="timeSlots" role="group" aria-label="Preferred time">
                <?php foreach ($booking_times as $t): ?>
                  <button type="button" class="slot" data-time="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></button>
                <?php endforeach; ?>
              </div>
              <input type="hidden" id="time" name="time" required>
              <span class="form-error">Please select a preferred time.</span>
            </div>

            <div class="form-row">
              <label for="notes">Notes <span class="text-taupe" style="font-weight:500;">(optional)</span></label>
              <textarea id="notes" name="notes" placeholder="Inspiration photo details, allergies, or anything else we should know."></textarea>
              <span class="form-hint">We read every note before your appointment — no need to repeat it at check-in.</span>
            </div>

            <button type="submit" class="btn btn-primary btn-block" id="submitBtn">Request Appointment</button>
          </form>
        </div>
      </div>

      <!-- ============ INFO SIDEBAR ============ -->
      <div>
        <div class="info-block">
          <span class="info-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.9 17.2c0 .5-.1.9-.3 1.3-.2.4-.5.7-.9 1a5.7 5.7 0 0 1-3 .9c-1.9 0-3.9-.5-5.8-1.4a20 20 0 0 1-5.9-4.2A19.9 19.9 0 0 1 .8 8.8 9.9 9.9 0 0 1 3 3 4 4 0 0 1 5.8 1.6c.3 0 .6.1.9.3.3.2.5.4.6.8l1.5 3.5c.1.3.2.6.2.9 0 .3-.1.6-.3.8L7.6 9.1a15.6 15.6 0 0 0 6.5 6.5l1.2-1.1c.2-.2.5-.3.8-.3.3 0 .6 0 .9.2l3.5 1.5c.3.1.6.3.8.6.2.3.3.6.3.9Z"/></svg>
          </span>
          <div>
            <h4>Call the studio</h4>
            <p><a href="tel:<?= htmlspecialchars($site['phone_link']) ?>"><?= htmlspecialchars($site['phone']) ?></a></p>
          </div>
        </div>

        <div class="info-block">
          <span class="info-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z" opacity="0"/><path d="M3 6l9 6 9-6"/><rect x="3" y="4" width="18" height="16" rx="2"/></svg>
          </span>
          <div>
            <h4>Email us</h4>
            <p><a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a></p>
          </div>
        </div>

        <div class="info-block">
          <span class="info-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg>
          </span>
          <div>
            <h4>Visit the studio</h4>
            <p><?= htmlspecialchars($site['address_line1']) ?><br><?= htmlspecialchars($site['address_line2']) ?></p>
          </div>
        </div>

        <div class="mt-24" id="hours">
          <h4 style="margin-bottom:10px;">Studio Hours</h4>
          <div class="hours-table">
            <?php foreach ($hours as $h): ?>
              <div class="hours-row <?= $h['day'] === $today_name ? 'today' : '' ?>">
                <span><?= htmlspecialchars($h['day']) ?></span>
                <span><?= htmlspecialchars($h['time']) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="map-frame">
          <iframe
            src="https://www.google.com/maps?q=<?= htmlspecialchars($site['map_query']) ?>&output=embed"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Vogue Nails & Spa location map">
          </iframe>
        </div>
      </div>

    </div>
  </section>

  <!-- ============ FAQ ============ -->
  <section class="section" style="background:var(--white); border-top:1px solid var(--line);">
    <div class="container" style="max-width:820px;">
      <div class="section-head">
        <span class="eyebrow">Good to Know</span>
        <h2>Frequently asked questions</h2>
      </div>

      <div id="faqList">
        <?php foreach ($faqs as $i => $faq): ?>
          <div class="faq-item">
            <button class="faq-q" aria-expanded="false">
              <span><?= htmlspecialchars($faq['q']) ?></span>
              <span class="plus">+</span>
            </button>
            <div class="faq-a">
              <p><?= htmlspecialchars($faq['a']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
