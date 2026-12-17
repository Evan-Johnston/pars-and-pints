<?php /* Shared footer, floating Book Now button and scripts.
   $page_scripts      – array of extra JS paths
   $page_footer_extra – raw HTML printed before the scripts (e.g. inline config) */ ?>
  <footer id="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <img src="/assets/logos/pars-logo.svg" alt="Pars & Pints" class="footer-logo-mark" />
          <p class="footer-tagline">Golf Simulator Bar &middot; Southaven, MS<br />24/7 for Members</p>
          <div class="footer-socials">
            <a href="https://www.instagram.com/parsandpintsms/" target="_blank" rel="noopener" aria-label="Instagram">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </a>
            <a href="https://www.facebook.com/p/Pars-and-Pints-61581523955349/" target="_blank" rel="noopener" aria-label="Facebook">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
          </div>
        </div>
        <div class="footer-nav-row">
          <div class="footer-nav footer-nav-explore">
            <h5>Explore</h5>
            <ul>
              <li><a href="/indoor-golf">Golf Simulators</a></li>
              <li><a href="/leagues">Golf Leagues</a></li>
              <li><a href="/tournaments">Tournaments</a></li>
              <li><a href="/parties">Parties &amp; Events</a></li>
              <li><a href="/order">Food &amp; Drink</a></li>
              <li><a href="/calendar">Events Calendar</a></li>
              <li><a href="/about">About &amp; Press</a></li>
              <li><a href="/faq">FAQs</a></li>
            </ul>
          </div>
          <div class="footer-nav">
            <h5>Book &amp; Order</h5>
            <ul>
              <li><a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener">Book a Bay</a></li>
              <li><a href="/memberships">Memberships</a></li>
              <li><a href="/visit">Contact Us</a></li>
              <li><a href="/order">Order Online</a></li>
              <li><a href="tel:6627336363">(662) 733-6363</a></li>
              <li><a href="mailto:admin@parsandpints.com">admin@parsandpints.com</a></li>
            </ul>
          </div>
        </div>
        <div class="footer-nav">
          <h5>Location</h5>
          <address>2842 May Boulevard<br />Suite 105<br />Southaven, MS 38672</address>
          <a href="https://maps.google.com/?q=2842+May+Blvd+Suite+105+Southaven+MS+38672" target="_blank" rel="noopener" class="info-link footer-directions">Get Directions &raquo;</a>
          <h5 class="footer-subhead">Things to Do</h5>
          <ul>
            <li><a href="/birthday-parties">Birthday Parties</a></li>
            <li><a href="/corporate-events">Corporate Events</a></li>
            <li><a href="/mini-golf">Virtual Mini Golf</a></li>
            <li><a href="/sports-bar">Sports Bar</a></li>
            <li><a href="/things-to-do-in-southaven">Things to Do in Southaven</a></li>
            <li><a href="/golf-simulator-memphis">Golf Simulator Near Memphis</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Pars &amp; Pints. All rights reserved. &middot; Silo Square, Southaven, MS</p>
        <p>Designed &amp; Developed by <a href="https://evanjohnston.media" target="_blank" rel="noopener">Evan Johnston Media</a></p>
      </div>
    </div>
  </footer>

  <!-- Golf scroll animation widget (vertical) -->
  <div class="golf-widget" id="golfWidget" aria-hidden="true">
    <svg class="golf-svg" viewBox="0 0 36 220" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <radialGradient id="gfHoleGrad" cx="50%" cy="40%" r="60%">
          <stop offset="0%" stop-color="#020906"/>
          <stop offset="100%" stop-color="#0a1e12"/>
        </radialGradient>
        <clipPath id="gfGroundClip">
          <rect x="-5" y="-5" width="46" height="200"/>
        </clipPath>
      </defs>

      <!-- Fairway strip -->
      <rect x="15" y="10" width="6" height="192" fill="#1d4628" rx="3" opacity="0.7"/>

      <!-- Hole -->
      <ellipse cx="18" cy="197" rx="10" ry="3.5" fill="url(#gfHoleGrad)"/>
      <ellipse cx="18" cy="196" rx="10" ry="3.5" fill="none" stroke="#0a180d" stroke-width="0.5"/>

      <!-- Flag pole -->
      <rect x="27" y="165" width="1.6" height="30" fill="#a08050" rx="0.8"/>

      <!-- Flag -->
      <polygon id="gfFlag" points="28.6,165 36,171 28.6,177" fill="#c9a84c" stroke="#b89040" stroke-width="0.3"/>

      <!-- Ball shadow -->
      <ellipse id="gfShadow" cx="18" cy="198" rx="5" ry="2" fill="rgba(0,0,0,0.25)"/>

      <!-- Ball clipped so it vanishes into hole -->
      <g clip-path="url(#gfGroundClip)">
        <g id="gfBall" transform="translate(18,14)">
          <circle r="6.5" fill="white" stroke="#ddd" stroke-width="0.4"/>
          <circle cx="-2.4" cy="-2.1" r="1.3" fill="rgba(0,0,0,0.08)"/>
          <circle cx="2.1"  cy="-2.4" r="1.3" fill="rgba(0,0,0,0.08)"/>
          <circle cx="2.5"  cy="2.1"  r="1.3" fill="rgba(0,0,0,0.08)"/>
          <circle cx="-1.2" cy="2.7"  r="1.3" fill="rgba(0,0,0,0.08)"/>
          <circle cx="0.4"  cy="0"    r="1.1" fill="rgba(0,0,0,0.06)"/>
        </g>
      </g>

      <!-- Celebration sparks -->
      <g id="gfCelebration" opacity="0">
        <circle cx="6"  cy="178" r="2.5" fill="#c9a84c"/>
        <circle cx="30" cy="176" r="2"   fill="white"/>
        <circle cx="4"  cy="190" r="2"   fill="white"/>
        <circle cx="32" cy="165" r="2.5" fill="#c9a84c"/>
        <circle cx="5"  cy="165" r="1.5" fill="white"/>
        <line x1="7"  y1="181" x2="2"  y2="170" stroke="white"   stroke-width="1.5" stroke-linecap="round"/>
        <line x1="29" y1="179" x2="34" y2="168" stroke="#c9a84c" stroke-width="1.5" stroke-linecap="round"/>
        <line x1="18" y1="163" x2="18" y2="153" stroke="white"   stroke-width="1.5" stroke-linecap="round"/>
      </g>

      <!-- celebration text suppressed — sparks carry the moment -->
      <text id="gfText" opacity="0"></text>
    </svg>
  </div>

  <!-- Floating Book Now button (shines every ~15s) -->
  <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="float-book-btn" id="floatBook" aria-label="Book a golf bay now">
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    <span>Book Now</span>
  </a>

<?= $page_footer_extra ?? '' ?>
  <script src="/js/main.js?v=<?= $ASSET_V ?>"></script>
<?php foreach (($page_scripts ?? []) as $src): ?>
  <script src="<?= e($src) ?>?v=<?= $ASSET_V ?>"></script>
<?php endforeach; ?>
</body>
</html>
