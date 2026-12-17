<?php
$page_key         = 'golf';
$page_path        = '/indoor-golf';
$page_title       = 'Indoor Golf Simulator in Southaven, MS | TrackMan Bays | Pars & Pints';
$page_description = 'Play indoor golf on 3 private TrackMan golf simulators in Southaven, MS, with 24/7 access for members. Practice, play famous courses, and book a bay online.';
$page_schema = [[
    '@type'       => 'Service',
    'name'        => 'Indoor Golf Simulator Bays',
    'serviceType' => 'Indoor golf simulator rental',
    'provider'    => ['@id' => 'https://www.parsandpints.com/#business'],
    'areaServed'  => 'Southaven, MS',
    'description' => 'Private TrackMan golf simulator bays, with 24/7 access for members.',
]];
include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero" style="--hero-img:url('/assets/logos/Bays.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">Powered by TrackMan</div>
      <h1>Indoor Golf in <em>Southaven</em></h1>
      <p class="page-hero-sub">Three private TrackMan golf simulator bays at Silo Square. Play in any weather, all year long, and get 24/7 access as a member.</p>
      <div class="hero-ctas">
        <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-primary">Book a Bay &raquo;</a>
        <a href="/memberships" class="btn btn-ghost">Memberships &raquo;</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container container-narrow">
      <h2 class="section-title center">Real Golf. <em>Any Weather.</em></h2>
      <p class="about-lead">Our simulators run on TrackMan, the same launch monitor technology tour pros use to dial in their game. Every swing is measured, so you see club speed, ball speed, launch angle, spin and carry the moment you hit. Use the practice range to work on your game, or play 18 on famous courses from around the world. Golf isn't seasonal at Pars &amp; Pints, and for members it's 24/7.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-label center">Why Play Here</div>
      <h2 class="section-title center">Everything You Need to <em>Play Better</em></h2>
      <div class="card-grid card-grid-3">
        <div class="info-card">
          <h3>24/7 for Members</h3>
          <p>Early bird, night owl or shift worker: members can play any hour of the day. <a href="/memberships" class="info-link">See memberships</a>.</p>
        </div>
        <div class="info-card">
          <h3>TrackMan Technology</h3>
          <p>Tour-grade ball and club data on every shot, so you know exactly what your swing is doing.</p>
        </div>
        <div class="info-card">
          <h3>World-Class Courses</h3>
          <p>Play iconic courses from around the world without leaving DeSoto County.</p>
        </div>
        <div class="info-card">
          <h3>Practice Range</h3>
          <p>Work through your bag, test distances, and build a practice routine you can track over time.</p>
        </div>
        <div class="info-card">
          <h3>Private Bays</h3>
          <p>Each of our 3 bays is your own space. Bring friends, family or coworkers and play at your own pace.</p>
        </div>
        <div class="info-card">
          <h3>All Skill Levels</h3>
          <p>First swing or scratch golfer, the simulator adapts to you. Great for kids, beginners and serious players.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-label center">How It Works</div>
      <h2 class="section-title center">Book in <em>Three Steps</em></h2>
      <ol class="steps">
        <li><span class="step-num">1</span><h3>Pick a time</h3><p>Choose a bay and time online. Members can book any hour.</p></li>
        <li><span class="step-num">2</span><h3>Show up</h3><p>Head to Silo Square in Southaven. Your bay is ready.</p></li>
        <li><span class="step-num">3</span><h3>Play</h3><p>Grab a club and start swinging. The bar is right there when you want it.</p></li>
      </ol>
      <div class="parallax-ctas" style="justify-content:center;">
        <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-primary btn-lg">Book Your Bay &raquo;</a>
      </div>
    </div>
  </section>

  <section class="parallax-section parallax-bays">
    <div class="parallax-bg" data-parallax-speed="0.3"></div>
    <div class="parallax-overlay"></div>
    <div class="parallax-content">
      <div class="container">
        <div class="parallax-text">
          <div class="section-label gold-on-dark">Play More, Pay Less</div>
          <h2>Memberships</h2>
          <p>Members get 24/7 access to the bays. If you play regularly, it's the best way to get more time on TrackMan. See the current options and perks.</p>
          <div class="parallax-ctas">
            <a href="/memberships" class="btn btn-primary btn-lg">View Memberships &raquo;</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <h2 class="section-title center">Keep Your <em>Game Going</em></h2>
      <div class="card-grid card-grid-3">
        <a href="/leagues" class="info-card"><h3>Golf Leagues</h3><p>Season-long simulator leagues for every level.</p><span class="feature-tile-link">League Info &raquo;</span></a>
        <a href="/tournaments" class="info-card"><h3>Tournaments</h3><p>Compete for the top of the leaderboard.</p><span class="feature-tile-link">See Tournaments &raquo;</span></a>
        <a href="/parties" class="info-card"><h3>Group Events</h3><p>Rent the bays for birthdays and corporate outings.</p><span class="feature-tile-link">Plan an Event &raquo;</span></a>
      </div>
    </div>
  </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
