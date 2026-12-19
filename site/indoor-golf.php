<?php
$page_key         = 'golf';
$page_path        = '/indoor-golf';
$page_title       = 'Indoor Golf in Southaven, MS | TrackMan Bays from $25/hr | Pars & Pints';
$page_description = 'Rent a private TrackMan golf simulator bay in Southaven, MS from $25/hour per bay. Play famous courses, practice, or play golf games. Open 24/7 to everyone.';
$page_crumb       = 'Indoor Golf';
$BOOK_URL_ATTR = 'https://yourgolfbooking.com/venues/pars-and-pints/booking';
$page_faqs = [
    ['q' => 'How much does it cost to rent a golf simulator in Southaven?',
     'a' => 'Monday to Thursday a bay is $25 per hour, or $35 from 1 PM to 10:30 PM. Friday is $25 before 10 AM, $40 until 4 PM and $55 after that. Saturday is $25 before 9 AM and $55 from then on. Sunday is $45 from 9 AM to 10 PM and $25 the rest of the day. The price is per bay, not per player.'],
    ['q' => 'How many people can play in one bay?',
     'a' => 'A bay works well for a group of friends taking turns. If you\'re bringing a bigger group, book two or all three bays, or <a href="/visit?subject=Event+Booking#contact">ask us about an event</a>.'],
    ['q' => 'Do I need my own clubs?',
     'a' => 'You\'re welcome to bring your own clubs. If you don\'t have any, give us a call before your visit at <a href="tel:6627336363">(662) 733-6363</a> and we\'ll help you get set up.'],
    ['q' => 'How long does 18 holes take on a golf simulator?',
     'a' => 'It depends on your group size, pace and settings like auto-putting. Solo players move much faster than on a real course. Groups of three or four usually book 2 hours or more for a full 18, or play 9 holes in a shorter session.'],
    ['q' => 'Can I walk in without a reservation?',
     'a' => 'Yes, walk-ins are welcome whenever the bar is open and a bay is free. Evenings and weekends fill up, so <a href="' . $BOOK_URL_ATTR . '" target="_blank" rel="noopener">booking online</a> guarantees your time.'],
    ['q' => 'Is Pars & Pints open 24/7?',
     'a' => 'Yes, golf is open 24/7 to everyone, and you don\'t need a membership. Book a bay online for any hour. Bar and walk-in hours are Sunday to Thursday 12 PM to 10 PM, and Friday and Saturday 12 PM to midnight.'],
];
$page_schema = [[
    '@type'       => 'Service',
    'name'        => 'Indoor Golf Simulator Bays',
    'serviceType' => 'Indoor golf simulator rental',
    'provider'    => ['@id' => 'https://www.parsandpints.com/#business'],
    'areaServed'  => 'Southaven, MS',
    'description' => 'Private TrackMan golf simulator bays, open 24/7 to everyone.',
]];
include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero" style="--hero-img:url('/assets/logos/Bays.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">Powered by TrackMan</div>
      <h1>Golf Simulators in <em>Southaven, MS</em></h1>
      <p class="page-hero-sub">Three private TrackMan golf simulator bays at Silo Square, from $<?= $PRICE_FROM ?> an hour per bay. Open 24/7 to everyone, in any weather.</p>
      <div class="hero-ctas">
        <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-primary">Book a Bay &raquo;</a>
        <a href="/memberships" class="btn btn-ghost">Memberships &raquo;</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container container-narrow">
      <h2 class="section-title center">Real Golf. <em>Any Weather.</em></h2>
      <p class="about-lead">Our simulators run on TrackMan, the same launch monitor technology tour pros use to dial in their game. Every swing is measured, so you see club speed, ball speed, launch angle, spin and carry the moment you hit. Use the practice range to work on your game, or play 18 on famous courses from around the world. The bays are open all year, 24/7.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-label center">Why Play Here</div>
      <h2 class="section-title center">Everything You Need to <em>Play Better</em></h2>
      <div class="card-grid card-grid-3">
        <div class="info-card">
          <h3>Open 24/7</h3>
          <p>Before work, after a late shift or at 2 AM. Anyone can book any hour, with no membership needed.</p>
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

  <section id="pricing" class="section">
    <div class="container">
      <div class="section-label center">Pricing</div>
      <h2 class="section-title center">Golf Simulator <em>Prices</em></h2>
      <p class="section-sub center">Prices are per bay, not per player. Bring your group and split it.</p>
      <table class="rate-table">
        <thead><tr><th scope="col">Day</th><th scope="col">Time</th><th scope="col">Per hour</th></tr></thead>
        <?php foreach ($BAY_RATES as $day => $rates): ?>
        <tbody>
          <?php foreach ($rates as $i => [$hours, $price]): ?>
          <tr>
            <?php if ($i === 0): ?><th scope="rowgroup" rowspan="<?= count($rates) ?>"><?= e($day) ?></th><?php endif; ?>
            <td><?= e($hours) ?></td>
            <td class="rate">$<?= $price ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <?php endforeach; ?>
      </table>
      <p class="rate-note">Book by the half hour. Holidays and special events can differ, so the <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="info-link">booking page</a> always has the final price. Play often? <a href="/memberships" class="info-link">See memberships</a>.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container container-narrow">
      <div class="section-label center">What You Can Play</div>
      <h2 class="section-title center">More Than a <em>Driving Range</em></h2>
      <p class="about-lead">Our TrackMan golf simulators turn each bay into a full golf course, a practice range and a game room. Play a round on famous courses from around the world, hit balls on the range with full shot data, or switch to games like closest to the pin, long drive and <a href="/mini-golf" class="info-link">virtual mini golf</a>. It's a great way for serious golfers to keep their game sharp through the winter, and an easy, fun night out for people who have never played.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-label center">How It Works</div>
      <h2 class="section-title center">Book in <em>Three Steps</em></h2>
      <ol class="steps">
        <li><span class="step-num">1</span><h3>Pick a time</h3><p>Choose a bay and time online. Every hour of the day is open.</p></li>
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
          <div class="section-label gold-on-dark">Play Often?</div>
          <h2>Memberships</h2>
          <p>If you're here most weeks, compare a membership with the hourly rate. The current options are on the memberships page.</p>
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

<?php pp_faq_section($page_faqs, 'Good to Know', 'Golf Simulator <em>FAQs</em>'); ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
