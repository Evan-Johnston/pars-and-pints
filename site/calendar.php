<?php
$page_key         = 'events';
$page_path        = '/calendar';
$page_title       = 'Events Calendar | Golf Tournaments & Specials | Pars & Pints';
$page_description = 'See upcoming golf simulator tournaments, drink specials and events at Pars & Pints, home of TrackMan indoor golf in Southaven, MS.';
$page_body_class  = 'cal-page';
$page_head_extra  = '  <link rel="stylesheet" href="/css/calendar.css?v=20261217" />' . "\n";
$page_scripts     = ['/js/calendar.js'];
include __DIR__ . '/includes/head.php';
?>


  <!-- ===== HERO ===== -->
  <div class="cal-hero">
    <p class="cal-hero-eyebrow">Pars &amp; Pints &middot; Southaven, MS</p>
    <h1>Events &amp; Calendar</h1>
    <div class="cal-hero-divider"></div>
    <p>Tournaments, drink specials, and what's on tap &mdash; all in one place.</p>
  </div>

  <!-- ===== CALENDAR ===== -->
  <section class="cal-wrap">

    <!-- Month navigation -->
    <div class="cal-nav">
      <button class="cal-nav-btn" id="cal-prev" aria-label="Previous month">&#8592;</button>
      <div class="cal-nav-title" id="cal-month-title">Loading…</div>
      <button class="cal-nav-btn" id="cal-next" aria-label="Next month">&#8594;</button>
    </div>

    <!-- Grid -->
    <div class="cal-grid">
      <div class="cal-weekdays">
        <div class="cal-weekday">Sun</div>
        <div class="cal-weekday">Mon</div>
        <div class="cal-weekday">Tue</div>
        <div class="cal-weekday">Wed</div>
        <div class="cal-weekday">Thu</div>
        <div class="cal-weekday">Fri</div>
        <div class="cal-weekday">Sat</div>
      </div>
      <div class="cal-days" id="cal-days">
        <div class="cal-loading">Loading…</div>
      </div>
    </div>

  </section>

  <!-- ===== DAY MODAL ===== -->
  <div id="cal-modal" class="cal-modal" role="dialog" aria-modal="true" aria-labelledby="cal-modal-date" hidden>
    <div class="cal-modal-backdrop" id="cal-modal-backdrop"></div>
    <div class="cal-modal-box">

      <div class="cal-modal-header">
        <div>
          <div class="cal-modal-date" id="cal-modal-date"></div>
          <div id="cal-modal-hours-wrap"></div>
        </div>
        <button class="cal-modal-close" id="cal-modal-close" aria-label="Close">&times;</button>
      </div>

      <div class="cal-modal-body" id="cal-modal-body"></div>

      <div class="cal-modal-footer">
        <a href="https://yourgolfbooking.com/venues/pars-and-pints/booking"
           target="_blank"
           rel="noopener"
           class="btn-book">
          Book a Tee Time &raquo;
        </a>
      </div>

    </div>
  </div>

  <!-- ===== FOOTER ===== -->
<?php include __DIR__ . '/includes/footer.php'; ?>
