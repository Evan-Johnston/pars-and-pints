<?php
$page_key         = 'visit';
$page_path        = '/visit';
$page_title       = 'Hours & Directions | Pars & Pints, Silo Square, Southaven, MS';
$page_crumb       = 'Visit Us';
$page_description = 'Pars & Pints is at 2842 May Blvd, Suite 105 in Silo Square, Southaven, MS. Golf is open 24/7 to everyone. Get directions, hours and contact us.';
include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero page-hero-short" style="--hero-img:url('/assets/logos/Header_Aaron%20Swing.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">Silo Square &middot; Southaven, MS</div>
      <h1>Visit <em>Pars &amp; Pints</em></h1>
    </div>
  </section>

  <section id="find-us" class="section section-find">
    <div class="container">
      <div class="find-us-grid">
        <div class="find-us-info">
          <div class="section-label">Hours &amp; Location</div>
          <h2 class="section-title">Come Play</h2>
          <div class="info-block">
            <h3 class="h4">Golf</h3>
            <p class="hours-text hours-big">24/7, open to everyone</p>
            <p class="hours-text"><a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="info-link">Book a bay &raquo;</a></p>
          </div>
          <div class="info-block">
            <h3 class="h4">Bar &amp; Walk-Ins</h3>
            <p class="hours-text">Mon&ndash;Thu &amp; Sun: 12pm &ndash; 10pm</p>
            <p class="hours-text">Fri &amp; Sat: 12pm &ndash; 12am</p>
          </div>
          <div class="info-block">
            <h3 class="h4">Address</h3>
            <address>2842 May Boulevard, Suite 105<br />Southaven, MS 38672</address>
            <p>Located in Silo Square, minutes from Olive Branch, Horn Lake and Memphis.</p>
          </div>
          <div class="info-block">
            <h3 class="h4">Contact</h3>
            <p><a href="tel:6627336363" class="info-link">(662) 733-6363</a></p>
            <p><a href="mailto:admin@parsandpints.com" class="info-link">admin@parsandpints.com</a></p>
          </div>
          <div class="info-block">
            <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-primary">Book a Bay &raquo;</a>
          </div>
        </div>
        <div class="find-us-map" data-map-embed>
          <div class="map-placeholder">
            <div class="map-placeholder-inner">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="48" height="48">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                <circle cx="12" cy="10" r="3"/>
              </svg>
              <p><strong>2842 May Boulevard, Suite 105</strong><br />Southaven, MS 38672</p>
              <button type="button" class="btn btn-outline btn-sm" data-load-map>Load Map</button>
              <a href="https://maps.google.com/?q=2842+May+Blvd+Suite+105+Southaven+MS+38672" target="_blank" class="info-link" style="margin-top:0.5rem;">Open in Google Maps &raquo;</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="contact" class="section section-alt">
    <div class="container container-narrow">
      <div class="section-label center">Get in Touch</div>
      <h2 class="section-title center">Send Us a <em>Message</em></h2>
      <p class="section-sub center">Questions about tee times, leagues, tournaments, parties or memberships? Send a note and we'll get back to you.</p>
      <div class="contact-card">
        <form id="textus-form" class="textus-form" novalidate>
        <input type="text" name="name" placeholder="Name" class="textus-input" required autocomplete="name" />
        <input type="email" name="email" placeholder="Email" class="textus-input" required autocomplete="email" />
        <div class="textus-phone-row">
          <span class="textus-flag" aria-hidden="true">US</span>
          <input type="tel" name="phone" placeholder="Phone number" class="textus-input textus-input--phone" required autocomplete="tel" />
        </div>
        <select name="preferred_contact" class="textus-input" required>
          <option value="">Preferred contact method</option>
          <option value="Email">Email</option>
          <option value="Text">Text</option>
          <option value="Call">Call</option>
        </select>
        <select name="subject" class="textus-input" required>
          <option value="">What can we help with?</option>
          <option value="Tee Time Question">Tee Time Question</option>
          <option value="Event Booking">Party / Event Booking</option>
          <option value="League Inquiry">League Inquiry</option>
          <option value="Tournament Inquiry">Tournament Inquiry</option>
          <option value="Membership">Membership</option>
          <option value="General Question">General Question</option>
        </select>
        <textarea name="details" rows="4" maxlength="2000" placeholder="Details, like your date, time and group size (optional)" aria-label="Details (optional)" class="textus-input"></textarea>
        <p class="textus-disclaimer">If you choose text, your messaging app may open after this form saves so you can send details directly to Pars &amp; Pints.</p>
        <button type="submit" class="textus-submit">Submit</button>
        <div class="textus-result" hidden>
          <a class="textus-sms-link" href="#">Text Us Now</a>
          <p class="textus-desktop-fallback">Text us directly at <strong>(662) 733-6363</strong></p>
          <button type="button" class="textus-copy-phone">Copy Phone Number</button>
        </div>
        <p class="textus-msg" aria-live="polite"></p>
      </form>
      </div>
    </div>
  </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
