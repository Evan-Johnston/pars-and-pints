<?php
$page_key         = 'parties';
$page_path        = '/corporate-events';
$page_title       = 'Team Building & Corporate Events in Southaven, MS | Pars & Pints';
$page_description = 'Corporate events and team building on TrackMan golf simulators in Southaven, MS. Client outings, holiday parties and private tournaments with food and a full bar.';
$page_crumb       = 'Corporate Events';
$page_image       = '/assets/logos/Aarton%20Tournament.webp';
$page_faqs = [
    ['q' => 'Do employees need to know how to golf?',
     'a' => 'Not at all. TrackMan has easy game modes like closest to the pin, long drive and virtual mini golf, so first-timers can compete with your best golfer. That\'s what makes it great for team building.'],
    ['q' => 'Can we rent the whole place?',
     'a' => 'Ask us. We can reserve one bay, two, or all three for your group, and talk through private options for larger events. <a href="/visit?subject=Event+Booking#contact">Send us your date and headcount</a>.'],
    ['q' => 'Can you run a tournament for our company?',
     'a' => 'Yes. We can set up a private leaderboard competition for your team, clients or charity group. <a href="/tournaments">See how our tournaments work</a>.'],
    ['q' => 'Is food and drink available?',
     'a' => 'Yes. We have a full food menu and bar, including craft cocktails and beer, so you can make it lunch, happy hour or dinner.'],
    ['q' => 'Where are you located?',
     'a' => 'In Silo Square at 2842 May Boulevard, Suite 105, Southaven, MS, an easy drive for teams in Memphis, Olive Branch, Horn Lake, Hernando, Germantown and Collierville.'],
];
$page_schema = [[
    '@type'       => 'Service',
    'name'        => 'Corporate Events & Team Building',
    'serviceType' => 'Corporate event venue',
    'provider'    => ['@id' => 'https://www.parsandpints.com/#business'],
    'areaServed'  => ['Southaven, MS', 'Olive Branch, MS', 'Memphis, TN', 'Germantown, TN', 'Collierville, TN'],
    'description' => 'Team building, client entertainment, holiday parties and private tournaments on TrackMan golf simulators with food and a full bar.',
]];
include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero" style="--hero-img:url('/assets/logos/Aarton%20Tournament.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">Team Building &amp; Client Outings</div>
      <h1>Corporate Events <em>in Southaven</em></h1>
      <p class="page-hero-sub">Swap the conference room for a TrackMan golf simulator. Team building, client entertainment and holiday parties with food and a full bar.</p>
      <div class="hero-ctas">
        <a href="/visit?subject=Event+Booking#contact" class="btn btn-primary">Plan Your Event &raquo;</a>
        <a href="tel:6627336363" class="btn btn-ghost">(662) 733-6363</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container prose">
      <h2 class="section-title center">Team Building <em>People Look Forward To</em></h2>
      <p>The best team building activities get everyone involved, and golf simulators do exactly that. Your sales lead who plays every weekend and your new hire who has never held a club can both compete in a long-drive contest or a closest-to-the-pin challenge. It's friendly competition, easy conversation and a lot of laughs, without anyone needing to be good at golf.</p>
      <p>Pars &amp; Pints is in Silo Square in Southaven, a short drive for teams across DeSoto County and the Memphis area. Reserve one bay for a small team or all three for the whole department, and add food and drinks from our kitchen and bar.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-label center">Popular For</div>
      <h2 class="section-title center">Corporate Events <em>We Host</em></h2>
      <div class="card-grid card-grid-3">
        <div class="info-card"><h3>Team Building</h3><p>Mixed teams, simple games and a leaderboard. Great for new teams and quarterly outings.</p></div>
        <div class="info-card"><h3>Client Entertainment</h3><p>Take clients to play a famous course over drinks. Better than another steak dinner.</p></div>
        <div class="info-card"><h3>Holiday Parties</h3><p>A holiday party with something to do. Book the bays and let the competition start.</p></div>
        <div class="info-card"><h3>Private Tournaments</h3><p>Company or charity tournaments with a custom leaderboard and prizes.</p></div>
        <div class="info-card"><h3>Happy Hours</h3><p>After-work drinks with a bay or two for anyone who wants to swing.</p></div>
        <div class="info-card"><h3>Celebrations</h3><p>Retirements, promotions and big wins. Celebrate the team somewhere memorable.</p></div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container container-narrow" style="text-align:center;">
      <div class="section-label center">Let's Plan It</div>
      <h2 class="section-title center">Get <em>Event Options</em></h2>
      <p class="section-sub center">Tell us your date, headcount and what you have in mind. We'll follow up with availability and ideas for your group.</p>
      <div class="parallax-ctas" style="justify-content:center;">
        <a href="/visit?subject=Event+Booking#contact" class="btn btn-primary btn-lg">Inquire Now &raquo;</a>
        <a href="mailto:admin@parsandpints.com" class="btn btn-ghost btn-lg">admin@parsandpints.com</a>
      </div>
    </div>
  </section>

<?php pp_faq_section($page_faqs, 'Good to Know', 'Corporate Event <em>FAQs</em>'); ?>

  <section class="section">
    <div class="container">
      <h2 class="section-title center">Related <em>Events</em></h2>
      <div class="card-grid card-grid-3">
        <a href="/tournaments" class="info-card"><h3>Tournaments</h3><p>See upcoming tournaments or host your own.</p><span class="feature-tile-link">Tournaments &raquo;</span></a>
        <a href="/birthday-parties" class="info-card"><h3>Birthday Parties</h3><p>Kids and adult birthdays on the simulators.</p><span class="feature-tile-link">Birthday Parties &raquo;</span></a>
        <a href="/parties" class="info-card"><h3>All Parties &amp; Events</h3><p>Bachelor parties, family nights and more.</p><span class="feature-tile-link">See All Events &raquo;</span></a>
      </div>
    </div>
  </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
