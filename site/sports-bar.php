<?php
$page_key         = 'golf';
$page_path        = '/sports-bar';
$page_title       = 'Sports Bar in Southaven, MS | Watch the Game at Silo Square | Pars & Pints';
$page_description = 'Irish-inspired sports bar in Southaven\'s Silo Square. Watch NFL, college football, PGA Tour, UFC and Premier League with craft cocktails, beer, wings and golf simulators.';
$page_crumb       = 'Sports Bar';
$page_image       = '/assets/logos/food-club-800.jpg';
$page_faqs = [
    ['q' => 'What games do you show?',
     'a' => 'We show the big ones on our TVs: NFL, college football, PGA Tour events and golf majors, UFC fight nights, Premier League soccer, NBA, MLB and the World Cup. Call <a href="tel:6627336363">(662) 733-6363</a> to check a specific game.'],
    ['q' => 'Do you have food?',
     'a' => 'Yes. Our menu has wings, appetizers and more, and you can <a href="/order">order online for pickup</a>. The bar has craft cocktails, local and domestic beer, whiskey and bourbon.'],
    ['q' => 'Can I golf during the game?',
     'a' => 'Yes. Book a golf simulator bay and play a round between quarters, or hit a few balls at halftime. It\'s what makes Pars &amp; Pints different from other bars in Southaven.'],
    ['q' => 'Can I host a watch party?',
     'a' => 'Yes. Reserve bays for your group and we\'ll help you plan it. <a href="/visit?subject=Event+Booking#contact">Tell us about your watch party</a>.'],
];
include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero" style="--hero-img:url('/assets/logos/food-club-800.jpg');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">Silo Square &middot; Southaven</div>
      <h1>The Sports Bar <em>Where You Can Play, Too</em></h1>
      <p class="page-hero-sub">Catch the game with cold beer, craft cocktails and wings, then step into a TrackMan golf simulator bay at halftime.</p>
      <div class="hero-ctas">
        <a href="/order" class="btn btn-primary">See the Menu &raquo;</a>
        <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-ghost">Book a Bay &raquo;</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container prose">
      <h2 class="section-title center">Game Day <em>at Pars &amp; Pints</em></h2>
      <p>Pars &amp; Pints is an Irish-inspired sports pub in the heart of Silo Square in Southaven. Grab a seat at the bar for Sunday football, a Saturday in the SEC, a UFC fight night or the final round of a major, with the game on our TVs and a pint in your hand.</p>
      <p>What makes us different from every other sports bar in Southaven is what's behind the bar: three TrackMan golf simulators. Book a bay for your group and play a round during the game, settle a halftime long-drive bet, or keep the party going after the final whistle.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-label center">On Our Screens</div>
      <h2 class="section-title center">Watch <em>the Game Here</em></h2>
      <div class="card-grid card-grid-3">
        <div class="info-card"><h3>Football</h3><p>NFL Sundays and college football Saturdays, all season long.</p></div>
        <div class="info-card"><h3>Golf</h3><p>PGA Tour events and every major. Then go play the course yourself.</p></div>
        <div class="info-card"><h3>UFC Fight Nights</h3><p>The big fights with a crowd and a full bar.</p></div>
        <div class="info-card"><h3>Soccer</h3><p>Premier League mornings and World Cup matches in a real pub atmosphere.</p></div>
        <div class="info-card"><h3>NBA &amp; MLB</h3><p>Basketball and baseball on the TVs most nights.</p></div>
        <div class="info-card"><h3>Watch Parties</h3><p>Reserve bays for your group for the big game. <a href="/parties" class="info-link">Plan a party</a>.</p></div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container container-narrow" style="text-align:center;">
      <div class="section-label center">Hours</div>
      <h2 class="section-title center">Come <em>Watch With Us</em></h2>
      <p class="section-sub center">Sunday&ndash;Thursday 12 PM&ndash;10 PM &middot; Friday &amp; Saturday 12 PM&ndash;12 AM<br />2842 May Boulevard, Suite 105, Southaven, MS 38672</p>
      <div class="parallax-ctas" style="justify-content:center;">
        <a href="/visit" class="btn btn-primary btn-lg">Get Directions &raquo;</a>
        <a href="/order" class="btn btn-ghost btn-lg">Order Food Online</a>
      </div>
    </div>
  </section>

<?php pp_faq_section($page_faqs, 'Good to Know', 'Sports Bar <em>FAQs</em>'); ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
