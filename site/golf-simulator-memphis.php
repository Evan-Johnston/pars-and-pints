<?php
$page_key         = 'golf';
$page_path        = '/golf-simulator-memphis';
$page_title       = 'Golf Simulator Near Memphis, TN | TrackMan Indoor Golf | Pars & Pints';
$page_description = 'Looking for a golf simulator near Memphis? Pars & Pints in Southaven, MS is just over the state line, with TrackMan bays from $25/hour, a full bar and 24/7 member access.';
$page_crumb       = 'Golf Simulator Near Memphis';
$page_faqs = [
    ['q' => 'How far is Pars & Pints from Memphis?',
     'a' => 'Southaven sits right on the Tennessee line, directly south of Memphis. Pars &amp; Pints is in Silo Square at 2842 May Boulevard, Suite 105, Southaven, MS 38672. <a href="/visit">Get directions</a>.'],
    ['q' => 'How much is a golf simulator near Memphis at Pars & Pints?',
     'a' => 'Bays are $25 per hour off-peak and $35 per hour at peak (1 PM to 10:30 PM). That\'s per bay, not per player, so it\'s easy to split with friends.'],
    ['q' => 'Do you use TrackMan?',
     'a' => 'Yes. Every bay runs on TrackMan, with full ball and club data and hundreds of famous courses.'],
    ['q' => 'Is there a membership?',
     'a' => 'Yes. Members get 24/7 access to the bays. <a href="/memberships">See membership options</a>.'],
];
include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero" style="--hero-img:url('/assets/logos/Bays.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">Just South of Memphis</div>
      <h1>Golf Simulator <em>Near Memphis</em></h1>
      <p class="page-hero-sub">TrackMan indoor golf, a full bar and live sports in Southaven's Silo Square, just over the state line. Bays from $<?= $PRICE_FROM ?> an hour.</p>
      <div class="hero-ctas">
        <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-primary">Book a Bay &raquo;</a>
        <a href="/visit" class="btn btn-ghost">Directions &raquo;</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container prose">
      <h2 class="section-title center">Worth the <em>Short Drive</em></h2>
      <p>If you live in Memphis, Whitehaven, Germantown, Collierville or Cordova, Pars &amp; Pints is one of the easiest golf simulator bars to get to. Southaven borders Memphis to the south, so you can be teeing off without a long trip.</p>
      <p>Every one of our three private bays runs on TrackMan, the launch monitor tour players use, with hundreds of famous courses and full shot data. Pricing is simple: from $<?= $PRICE_FROM ?> an hour for the whole bay, not per player. Book online, walk in during public hours, or become a member for 24/7 access.</p>
      <p>And because we're an Irish-inspired pub first, there's a full bar, a food menu and live sports on the TVs. It's a full night out, whether you're working on your swing or just looking for something fun to do with friends.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-label center">Why Memphis Golfers Drive Down</div>
      <h2 class="section-title center">Indoor Golf <em>Done Right</em></h2>
      <div class="card-grid card-grid-3">
        <div class="info-card"><h3>TrackMan in Every Bay</h3><p>Tour-grade ball and club data and real courses from around the world.</p></div>
        <div class="info-card"><h3>From $<?= $PRICE_FROM ?>/Hour</h3><p>Per bay, not per player. <a href="/indoor-golf#pricing" class="info-link">See pricing</a>.</p></div>
        <div class="info-card"><h3>24/7 for Members</h3><p>Play before work, after a late shift or any time in between. <a href="/memberships" class="info-link">Memberships</a>.</p></div>
        <div class="info-card"><h3>Full Bar &amp; Food</h3><p>Craft cocktails, cold beer and a full menu between shots.</p></div>
        <div class="info-card"><h3>Leagues &amp; Tournaments</h3><p>Compete all winter. <a href="/tournaments" class="info-link">See tournaments</a>.</p></div>
        <div class="info-card"><h3>Live Sports</h3><p>NFL, college football, PGA Tour and UFC on the TVs. <a href="/sports-bar" class="info-link">Sports bar</a>.</p></div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container container-narrow" style="text-align:center;">
      <h2 class="section-title center">Plan Your <em>Visit</em></h2>
      <p class="section-sub center">2842 May Boulevard, Suite 105, Southaven, MS 38672<br />Sunday&ndash;Thursday 12 PM&ndash;10 PM &middot; Friday &amp; Saturday 12 PM&ndash;12 AM &middot; Members 24/7</p>
      <div class="parallax-ctas" style="justify-content:center;">
        <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-primary btn-lg">Book a Bay &raquo;</a>
        <a href="/visit" class="btn btn-ghost btn-lg">Get Directions</a>
      </div>
    </div>
  </section>

<?php pp_faq_section($page_faqs, 'Good to Know', 'Memphis Guest <em>FAQs</em>'); ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
