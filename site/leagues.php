<?php
$page_key         = 'leagues';
$page_path        = '/leagues';
$page_title       = 'Golf Simulator League in Southaven, MS | Indoor Golf Leagues | Pars & Pints';
$page_description = 'Indoor golf leagues are coming to Pars & Pints in Southaven, MS. TrackMan simulator leagues for teams and solo golfers of every level. Get notified first.';
$page_crumb       = 'Golf Leagues';
$page_faqs = [
    ['q' => 'What is a golf simulator league?',
     'a' => 'Players or teams play scheduled rounds on TrackMan simulators over a season, with scores tracked on a leaderboard. It\'s a fun way to keep playing competitive golf all winter, whatever the weather.'],
    ['q' => 'Do I need a handicap or a team to join?',
     'a' => 'No. Our leagues are built for every level, and solo golfers are welcome. We\'ll share the format, schedule and pricing when sign-ups open.'],
    ['q' => 'When does the next league start?',
     'a' => 'League details are coming soon. <a href="/visit?subject=League+Inquiry#contact">Send us a message</a> and we\'ll let you know as soon as sign-ups open.'],
];
include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero" style="--hero-img:url('/assets/logos/Aarton%20Tournament.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">League Details Coming Soon</div>
      <h1>Indoor Golf <em>Leagues</em></h1>
      <p class="page-hero-sub">Season-long TrackMan simulator leagues in Southaven. Play every week, track your progress, and compete with golfers across DeSoto County.</p>
      <div class="hero-ctas">
        <a href="/visit?subject=League+Inquiry#contact" class="btn btn-primary">Get Notified &raquo;</a>
        <a href="/tournaments" class="btn btn-ghost">Tournaments &raquo;</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container container-narrow">
      <h2 class="section-title center">Golf Season <em>Never Ends</em></h2>
      <p class="about-lead">Weather doesn't cancel league night at Pars &amp; Pints. Our leagues are played on TrackMan simulators, so every shot is measured and every scorecard is accurate. Come with a team, sign up solo, or bring a partner. Leagues are a great way to keep your swing sharp through the off-season and meet other golfers.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-label center">How Leagues Work</div>
      <h2 class="section-title center">Built for <em>Every Golfer</em></h2>
      <div class="card-grid card-grid-3">
        <div class="info-card">
          <h3>Weekly Play</h3>
          <p>Play your league round each week in a private TrackMan bay, with standings updated as the season goes.</p>
        </div>
        <div class="info-card">
          <h3>Teams or Solo</h3>
          <p>Sign up with your crew or on your own. We'll help match solo golfers with a group.</p>
        </div>
        <div class="info-card">
          <h3>All Skill Levels</h3>
          <p>From weekend players to low handicappers, leagues are about good golf and a good time.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container container-narrow" style="text-align:center;">
      <div class="section-label center">Coming Soon</div>
      <h2 class="section-title center">League Details <em>Are On the Way</em></h2>
      <p class="section-sub center">We're finalizing the schedule, format and pricing for our league season. Send us your info and we'll let you know as soon as sign-ups open.</p>
      <div class="parallax-ctas" style="justify-content:center;">
        <a href="/visit?subject=League+Inquiry#contact" class="btn btn-primary btn-lg">Notify Me &raquo;</a>
        <a href="tel:6627336363" class="btn btn-ghost btn-lg">(662) 733-6363</a>
      </div>
    </div>
  </section>

<?php pp_faq_section($page_faqs, 'Good to Know', 'League <em>FAQs</em>'); ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
