<?php
$page_key         = 'parties';
$page_path        = '/birthday-parties';
$page_title       = 'Birthday Party Places in Southaven, MS | Golf Simulator Parties | Pars & Pints';
$page_description = 'Plan a kids or adult birthday party in Southaven, MS on TrackMan golf simulators. Virtual mini golf, golf games, food and a full bar at Silo Square. Book today.';
$page_crumb       = 'Birthday Parties';
$page_image       = '/assets/logos/People.webp';
$page_faqs = [
    ['q' => 'Is Pars & Pints good for a kids birthday party?',
     'a' => 'Yes. We\'re family friendly and the simulators have easy, fun modes like virtual mini golf, closest to the pin and long drive, so kids who have never played golf still have a great time. Parents can relax with food and drinks nearby.'],
    ['q' => 'How much does a birthday party cost?',
     'a' => 'Bays run from $25 to $55 per hour depending on the day and time. Weekends cost more. The price is per bay, not per person. Food and drinks are extra. For larger parties, <a href="/visit?subject=Event+Booking#contact">send us your details</a> and we\'ll put together options.'],
    ['q' => 'How many kids can come?',
     'a' => 'One bay is great for a small group taking turns. For bigger parties, reserve two or all three bays so everyone gets plenty of swings.'],
    ['q' => 'Can we bring a cake?',
     'a' => 'Ask us when you book and we\'ll let you know what you can bring and how we can help with the celebration.'],
    ['q' => 'Do you host adult birthdays too?',
     'a' => 'Absolutely. Milestone birthdays, 21st birthdays and nights out with friends are some of our favorite parties, with a full bar and craft cocktails right next to the bays.'],
];
$page_schema = [[
    '@type'       => 'Service',
    'name'        => 'Birthday Parties',
    'serviceType' => 'Birthday party venue',
    'provider'    => ['@id' => 'https://www.parsandpints.com/#business'],
    'areaServed'  => ['Southaven, MS', 'Olive Branch, MS', 'Horn Lake, MS', 'Memphis, TN'],
    'description' => 'Kids and adult birthday parties on TrackMan golf simulators with virtual mini golf, golf games, food and drinks.',
]];
include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero" style="--hero-img:url('/assets/logos/People.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">Kids &amp; Adult Birthdays</div>
      <h1>Birthday Parties <em>in Southaven</em></h1>
      <p class="page-hero-sub">A birthday party everyone actually enjoys: private TrackMan golf simulator bays, virtual mini golf, food and drinks at Silo Square.</p>
      <div class="hero-ctas">
        <a href="/visit?subject=Event+Booking#contact" class="btn btn-primary">Plan a Party &raquo;</a>
        <a href="tel:6627336363" class="btn btn-ghost">(662) 733-6363</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container prose">
      <h2 class="section-title center">A Party Idea <em>That's Different</em></h2>
      <p>Looking for birthday party places in Southaven that aren't another bounce house or pizza buffet? At Pars &amp; Pints, the birthday crew gets their own TrackMan golf simulator bay. Kids can play virtual mini golf and closest-to-the-pin games, teens can see who hits the longest drive, and adults can play a real round on a famous course. Nobody needs to know how to golf, and everybody gets a turn.</p>
      <p>When the swinging is done, celebrate with food from our kitchen and drinks from the bar. We're indoors and climate controlled, so the party is on no matter how hot, cold or rainy it is in DeSoto County.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-label center">Why Families Choose Us</div>
      <h2 class="section-title center">Birthday Parties <em>Made Easy</em></h2>
      <div class="card-grid card-grid-3">
        <div class="info-card"><h3>Fun for Every Age</h3><p>Mini golf and target games for little ones, real courses for grown-ups. The simulator adjusts to every player.</p></div>
        <div class="info-card"><h3>Your Own Private Bay</h3><p>Your group gets its own space. Book one bay or all three for bigger parties.</p></div>
        <div class="info-card"><h3>Simple Pricing</h3><p>Bays from $<?= $PRICE_FROM ?> an hour per bay, not per child. Add food and drinks as you go.</p></div>
        <div class="info-card"><h3>Food &amp; Drinks</h3><p>Order from our menu for the kids, and the bar has cocktails and cold beer for the adults.</p></div>
        <div class="info-card"><h3>Rain or Shine</h3><p>Indoor and climate controlled, so you never need a backup plan.</p></div>
        <div class="info-card"><h3>Easy to Find</h3><p>In Silo Square, Southaven, close to Olive Branch, Horn Lake, Hernando and Memphis. <a href="/visit" class="info-link">Directions</a>.</p></div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-label center">How It Works</div>
      <h2 class="section-title center">Book a Party in <em>Three Steps</em></h2>
      <ol class="steps">
        <li><span class="step-num">1</span><h3>Tell us the plan</h3><p>Send your date, time and how many guests you're expecting.</p></li>
        <li><span class="step-num">2</span><h3>We hold your bays</h3><p>We'll confirm availability and help with food and drinks.</p></li>
        <li><span class="step-num">3</span><h3>Celebrate</h3><p>Show up, grab a club and let the birthday games begin.</p></li>
      </ol>
      <div class="parallax-ctas" style="justify-content:center;">
        <a href="/visit?subject=Event+Booking#contact" class="btn btn-primary btn-lg">Request a Party Date &raquo;</a>
        <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-ghost btn-lg">Book a Bay Online</a>
      </div>
    </div>
  </section>

<?php pp_faq_section($page_faqs, 'Good to Know', 'Birthday Party <em>FAQs</em>'); ?>

  <section class="section">
    <div class="container">
      <h2 class="section-title center">More Ways to <em>Celebrate</em></h2>
      <div class="card-grid card-grid-3">
        <a href="/mini-golf" class="info-card"><h3>Virtual Mini Golf</h3><p>Indoor putt-putt and golf games for all ages.</p><span class="feature-tile-link">Golf Games &raquo;</span></a>
        <a href="/corporate-events" class="info-card"><h3>Corporate Events</h3><p>Team building and office parties on TrackMan.</p><span class="feature-tile-link">Corporate Events &raquo;</span></a>
        <a href="/parties" class="info-card"><h3>All Parties &amp; Events</h3><p>Bachelor parties, private tournaments and more.</p><span class="feature-tile-link">See All Events &raquo;</span></a>
      </div>
    </div>
  </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
