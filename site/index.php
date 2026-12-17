<?php
$page_key         = 'home';
$page_path        = '/';
$page_title       = 'Pars & Pints | Indoor Golf & TrackMan Simulators in Southaven, MS | 24/7 for Members';
$page_description = 'Indoor golf in Southaven, MS with 24/7 access for members. Book one of 3 TrackMan golf simulator bays at Silo Square. Leagues, tournaments, parties and a full bar.';
include __DIR__ . '/includes/head.php';
?>

  <!-- HERO -->
  <section id="hero" class="parallax-hero">
    <div class="parallax-bg" data-parallax-speed="0.4"></div>
    <div class="hero-overlay"></div>
    <div class="hero-inner">
      <img src="/assets/logos/Pars%20Logo.svg" alt="Pars &amp; Pints logo" class="hero-logo" />
      <p class="hero-eyebrow">Silo Square &middot; Southaven, MS</p>
      <h1 class="hero-headline">Indoor Golf<br /><em>in Southaven</em></h1>
      <p class="hero-sub">
        <span>24/7 Member Access</span>
        <span class="hero-sub-dot">&middot;</span>
        <span>3 TrackMan Simulator Bays</span>
        <span class="hero-sub-dot">&middot;</span>
        <span>Leagues &amp; Tournaments</span>
        <span class="hero-sub-dot">&middot;</span>
        <span>Full Bar</span>
      </p>
      <div class="hero-ctas">
        <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-primary">Book a Bay &raquo;</a>
        <a href="/memberships" class="btn btn-ghost">Memberships &raquo;</a>
        <a href="/indoor-golf" class="btn btn-ghost">How It Works &raquo;</a>
      </div>
    </div>
    <a href="#features" class="hero-scroll" aria-label="Scroll down">
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" width="24" height="24">
        <polyline points="4,8 12,16 20,8" stroke="rgba(201,168,76,0.85)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </a>
  </section>

  <!-- FEATURE TILES -->
  <section id="features" class="section section-features">
    <div class="container">
      <div class="features-grid">

        <a href="/indoor-golf" class="feature-tile">
          <div class="feature-tile-bg" style="background-image:linear-gradient(135deg, rgba(26,56,41,0.6) 0%, rgba(13,32,24,0.95) 100%), url('/assets/logos/Bays.webp');"></div>
          <div class="feature-tile-content">
            <div class="feature-tile-label">Play</div>
            <h2 class="feature-tile-title">Indoor Golf</h2>
            <p>3 private TrackMan simulator bays, with 24/7 access for members. Play world-famous courses or dial in your swing in any weather.</p>
            <span class="feature-tile-link">See the Bays &raquo;</span>
          </div>
        </a>

        <a href="/leagues" class="feature-tile">
          <div class="feature-tile-bg" style="background-image:linear-gradient(135deg, rgba(26,56,41,0.6) 0%, rgba(13,32,24,0.95) 100%), url('/assets/logos/Aarton%20Tournament.webp');"></div>
          <div class="feature-tile-content">
            <div class="feature-tile-label">Compete</div>
            <h2 class="feature-tile-title">Leagues &amp; Tournaments</h2>
            <p>Weekly simulator leagues and regular tournaments for every skill level. Find your crew and climb the leaderboard.</p>
            <span class="feature-tile-link">Join a League &raquo;</span>
          </div>
        </a>

        <a href="/parties" class="feature-tile">
          <div class="feature-tile-bg" style="background-image:linear-gradient(135deg, rgba(26,56,41,0.6) 0%, rgba(13,32,24,0.95) 100%), url('/assets/logos/People.webp');"></div>
          <div class="feature-tile-content">
            <div class="feature-tile-label">Host</div>
            <h2 class="feature-tile-title">Parties &amp; Events</h2>
            <p>Birthdays, corporate outings and team nights built around the bays. Bring the group, we'll handle the rest.</p>
            <span class="feature-tile-link">Plan an Event &raquo;</span>
          </div>
        </a>

      </div>
    </div>
  </section>

  <!-- ABOUT TEASER -->
  <section id="about" class="section section-about">
    <div class="container container-narrow">
      <h2 class="section-title center">Golf Season <em>Never Ends Here.</em></h2>
      <p class="about-lead">Pars &amp; Pints is DeSoto County's home for indoor golf. Rain or shine, our TrackMan simulators give you tour-level ball data and hundreds of world-class courses. Practice your game, play a full 18 with friends, or join a league. When you're done, the bar is right there. Members can play 24/7.</p>
      <p class="center-cta"><a href="/about" class="info-link">Our story &raquo;</a></p>
    </div>
  </section>

  <!-- THE BAYS -->
  <section id="bays" class="parallax-section parallax-bays">
    <div class="parallax-bg" data-parallax-speed="0.3"></div>
    <div class="parallax-overlay"></div>
    <div class="parallax-content">
      <div class="container">
        <div class="parallax-text">
          <div class="section-label gold-on-dark">Powered by TrackMan</div>
          <h2>Tee Off Rain or Shine</h2>
          <p>Three private TrackMan bays with tour-grade shot data. Warm up before league night, grind on the practice range, or book a full round with friends. Reserve online in seconds.</p>
          <ul class="parallax-features">
            <li>24/7 access for members</li>
            <li>3 private TrackMan simulator bays</li>
            <li>Real-time shot tracking &amp; analytics</li>
            <li>Iconic course library &amp; practice range</li>
          </ul>
          <div class="parallax-ctas">
            <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-primary btn-lg">Book a Bay &raquo;</a>
            <a href="/indoor-golf" class="btn btn-ghost btn-lg">Learn More</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- COMPETE -->
  <section id="compete" class="section">
    <div class="container">
      <div class="section-label center">Compete</div>
      <h2 class="section-title center">Leagues &amp; <em>Tournaments</em></h2>
      <p class="section-sub center">Simulator golf is better with something on the line. Join a season-long league or enter one of our tournaments.</p>
      <div class="card-grid card-grid-2">
        <a href="/leagues" class="info-card">
          <h3>Golf Leagues</h3>
          <p>Season-long simulator play for teams and solo golfers. All skill levels welcome.</p>
          <span class="feature-tile-link">League Info &raquo;</span>
        </a>
        <a href="/tournaments" class="info-card">
          <h3>Tournaments</h3>
          <p>One-day TrackMan tournaments with leaderboards and prizes. See what's coming up and sign up.</p>
          <span class="feature-tile-link">Upcoming Tournaments &raquo;</span>
        </a>
      </div>
    </div>
  </section>

  <!-- PARTIES -->
  <section id="parties" class="parallax-section parallax-parties">
    <div class="parallax-bg" data-parallax-speed="0.3"></div>
    <div class="parallax-overlay"></div>
    <div class="parallax-content">
      <div class="container">
        <div class="parallax-text parallax-text-right">
          <div class="section-label gold-on-dark">Host With Us</div>
          <h2>Parties &amp; Events</h2>
          <p>Birthday celebrations, corporate outings, team building, bachelor parties: Pars &amp; Pints is built for groups. Reserve the bays and we'll make it happen.</p>
          <div class="parallax-ctas">
            <a href="/parties" class="btn btn-primary btn-lg">Plan an Event &raquo;</a>
            <a href="tel:6627336363" class="btn btn-ghost btn-lg">(662) 733-6363</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOD & DRINK (secondary) -->
  <section id="menu" class="section">
    <div class="container" style="text-align:center;">
      <div class="section-label center">Between Rounds</div>
      <h2 class="section-title center">Fuel Your Round</h2>
      <p class="section-sub center">Cold pints, craft cocktails and bar bites to enjoy between shots.</p>
      <a href="/order" class="btn btn-outline btn-lg">View Menu &amp; Order &raquo;</a>
    </div>
  </section>

  <!-- PRESS -->
  <section id="press" class="section section-press">
    <div class="container">
      <div class="section-label center">As Seen In</div>
      <div class="press-logo-bar">
        <a href="https://www.desototimes.com/news/pars-and-pints-bringing-irish-pub-and-golf-simulator-to-silo-square/article_bc5d6ecf-f50d-4710-942b-600cefe54e06.html" target="_blank" class="press-logo-link">
          <span class="press-logo-fallback">DeSoto Times</span>
        </a>
        <a href="https://desotocountynews.com/desoto-county-news/pars-and-pints-opens-at-silo-square/" target="_blank" class="press-logo-link">
          <span class="press-logo-fallback">DeSoto County News</span>
        </a>
        <a href="https://whatnow.com/memphis/restaurants/pars-and-pints-swinging-into-silo-square/" target="_blank" class="press-logo-link">
          <span class="press-logo-fallback">WhatNow Memphis</span>
        </a>
        <a href="https://memphis.kidsoutandabout.com/content/pars-pints" target="_blank" class="press-logo-link">
          <span class="press-logo-fallback">Kids Out &amp; About Memphis</span>
        </a>
      </div>

      <p class="center-cta"><a href="/about#press" class="info-link">Read the coverage &raquo;</a></p>
    </div>
  </section>

  <section id="social" class="section section-social">
    <div class="container">
      <div class="section-label center">Follow Along</div>
      <h2 class="section-title center">Stay in the Loop</h2>

      <div class="social-feeds-grid">
        <div class="social-feed-block">
          <div class="social-follow-card">
            <div class="sfc-icon-wrap">
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </div>
            <div class="sfc-handle">@parsandpintsms</div>
            <p class="sfc-tagline">Photos, tournament highlights, and behind-the-bar moments — follow us for the latest from Pars &amp; Pints.</p>
            <div class="social-embed-shell" data-social-embed data-platform="instagram" data-instagram-post="https://www.instagram.com/parsandpintsms/">
              <div class="social-embed-fallback">
                <strong>Latest from Instagram</strong>
                <span>Photos and reels from the bar open on Instagram.</span>
              </div>
            </div>
            <a href="https://www.instagram.com/parsandpintsms/" target="_blank" rel="noopener" class="sfc-btn sfc-btn--ig">
              Follow on Instagram
            </a>
          </div>
        </div>

        <div class="social-feed-block">
          <div class="social-follow-card">
            <div class="sfc-icon-wrap">
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </div>
            <div class="sfc-handle">Pars and Pints</div>
            <p class="sfc-tagline">Follow us on Facebook for event announcements, tournament sign-ups, and what's happening at the bar.</p>
            <div class="social-embed-shell" data-social-embed data-platform="facebook" data-facebook-url="https://www.facebook.com/p/Pars-and-Pints-61581523955349/">
              <div class="social-embed-fallback">
                <strong>Latest from Facebook</strong>
                <span>Events, tournament posts, and announcements load here.</span>
              </div>
            </div>
            <a href="https://www.facebook.com/p/Pars-and-Pints-61581523955349/" target="_blank" rel="noopener" class="sfc-btn sfc-btn--fb">
              Follow on Facebook
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- VISIT -->
  <section id="find-us" class="section section-find">
    <div class="container container-narrow" style="text-align:center;">
      <div class="section-label center">Hours &amp; Location</div>
      <h2 class="section-title center">Come Play</h2>
      <div class="hours-split">
        <div class="info-block"><h3 class="h4">Members</h3><p class="hours-text hours-big">24/7 Golf Access</p><p class="hours-text"><a href="/memberships" class="info-link">See memberships &raquo;</a></p></div>
        <div class="info-block"><h3 class="h4">Open to Everyone</h3><p class="hours-text">Mon&ndash;Thu &amp; Sun: 12pm &ndash; 10pm</p><p class="hours-text">Fri &amp; Sat: 12pm &ndash; 12am</p></div>
        <div class="info-block"><h3 class="h4">Address</h3><address>2842 May Boulevard, Suite 105<br />Southaven, MS 38672</address></div>
      </div>
      <div class="parallax-ctas" style="justify-content:center;">
        <a href="/visit" class="btn btn-outline">Directions &amp; Contact &raquo;</a>
        <a href="/faq" class="btn btn-ghost">FAQs</a>
      </div>
    </div>
  </section>

  <section id="newsletter" class="section-newsletter newsletter-popup" aria-labelledby="newsletter-title" hidden>
    <div class="newsletter-bg" style="background-image:url('/assets/logos/Header_Aaron%20Swing.webp');"></div>
    <div class="newsletter-overlay"></div>
    <div class="newsletter-inner" role="dialog" aria-modal="true" aria-describedby="newsletter-copy">
      <button type="button" class="newsletter-close" aria-label="Close newsletter signup">&times;</button>
      <div class="newsletter-text">
        <h2 id="newsletter-title">Pars &amp; Pints is in full swing!</h2>
        <p id="newsletter-copy">Join our mailing list and be in the know of all our exciting plans. Plus, get exclusive invites and offers to visit your Premier Golf Bar in Southaven, MS.</p>
        <p class="newsletter-tagline">You Bring the Swing &mdash; We'll Bring the Drinks!</p>
      </div>
      <div class="newsletter-form-wrap">
        <form id="newsletter-form" class="newsletter-form" novalidate>
          <input type="text" name="full_name" placeholder="Full name" class="newsletter-input" autocomplete="name" />
          <input type="email" name="email" placeholder="Email" class="newsletter-input" required autocomplete="email" />
          <input type="tel" name="phone" placeholder="Phone number" class="newsletter-input" autocomplete="tel" />
          <p class="newsletter-disclaimer">You may receive marketing and promotional materials. Contact the merchant for their privacy practices.</p>
          <button type="submit" class="newsletter-submit">Submit</button>
          <p class="newsletter-msg" aria-live="polite"></p>
        </form>
      </div>
    </div>
  </section>


<?php include __DIR__ . '/includes/footer.php'; ?>
