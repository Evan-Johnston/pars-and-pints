<?php
$page_key         = 'golf';
$page_path        = '/mini-golf';
$page_title       = 'Indoor Mini Golf & Golf Games in Southaven, MS | Virtual Putt-Putt | Pars & Pints';
$page_description = 'Play virtual mini golf and golf games on TrackMan simulators in Southaven, MS. Indoor putt-putt, long drive and closest-to-the-pin for all ages, from $25/hour per bay.';
$page_crumb       = 'Virtual Mini Golf';
$page_faqs = [
    ['q' => 'What is virtual mini golf?',
     'a' => 'It\'s putt-putt played on a TrackMan golf simulator. You putt a real ball on our hitting surface, and TrackMan plays it out on animated mini golf holes on the big screen. It\'s easy to pick up and fun for all ages.'],
    ['q' => 'Is it good for kids?',
     'a' => 'Yes. Kids love the mini golf and target games, and there\'s no long walk between holes. Pars &amp; Pints is family friendly and a popular spot for <a href="/birthday-parties">birthday parties</a>.'],
    ['q' => 'How much does it cost?',
     'a' => 'You rent the whole bay, not per player: from $25 per hour off-peak and $35 per hour at peak. Switch between mini golf, games and real courses as often as you like. <a href="/indoor-golf#pricing">See pricing</a>.'],
    ['q' => 'What other golf games can we play?',
     'a' => 'Closest to the pin, long drive contests, target challenges and full rounds on famous courses. Mix and match during your session.'],
];
$page_schema = [[
    '@type'       => 'Service',
    'name'        => 'Virtual Mini Golf & Golf Games',
    'serviceType' => 'Indoor mini golf',
    'provider'    => ['@id' => 'https://www.parsandpints.com/#business'],
    'areaServed'  => 'Southaven, MS',
    'description' => 'Virtual mini golf (putt-putt), closest to the pin, long drive and other golf games on TrackMan golf simulators.',
]];
include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero" style="--hero-img:url('/assets/logos/Bays.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">Fun for All Ages</div>
      <h1>Indoor Mini Golf <em>&amp; Golf Games</em></h1>
      <p class="page-hero-sub">Virtual putt-putt, long drive and closest-to-the-pin games on TrackMan simulators in Southaven. No golf experience needed.</p>
      <div class="hero-ctas">
        <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-primary">Book a Bay &raquo;</a>
        <a href="/indoor-golf#pricing" class="btn btn-ghost">See Pricing &raquo;</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container prose">
      <h2 class="section-title center">Mini Golf, <em>Reimagined</em></h2>
      <p>Our TrackMan golf simulators do a lot more than full rounds of golf. Pick virtual mini golf and your bay becomes an indoor putt-putt course, with creative holes on the big screen and a real ball and putter in your hands. It's simple enough for kids and first-timers and competitive enough to get the whole group talking trash.</p>
      <p>Want something different? Switch to a long drive contest, a closest-to-the-pin challenge or a target game, then try a hole at a famous course. You rent the whole bay by the hour, so you can play as many games as you like, with food and drinks steps away.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-label center">Pick Your Game</div>
      <h2 class="section-title center">Games on <em>TrackMan</em></h2>
      <div class="card-grid card-grid-3">
        <div class="info-card"><h3>Virtual Mini Golf</h3><p>Indoor putt-putt holes on the big screen. Perfect for families, dates and groups.</p></div>
        <div class="info-card"><h3>Closest to the Pin</h3><p>One shot, one target. Whoever lands nearest the flag wins the round.</p></div>
        <div class="info-card"><h3>Long Drive</h3><p>Grab the driver and find out who really hits it farthest, with TrackMan measuring every yard.</p></div>
        <div class="info-card"><h3>Target Challenges</h3><p>Score points by hitting targets. Easy to learn, hard to master.</p></div>
        <div class="info-card"><h3>Famous Courses</h3><p>Play real courses from around the world when you're ready for a full round.</p></div>
        <div class="info-card"><h3>Practice Range</h3><p>Hit balls with full shot data on ball speed, spin, launch and carry.</p></div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container container-narrow" style="text-align:center;">
      <h2 class="section-title center">Great For <em>Any Group</em></h2>
      <p class="section-sub center">Date nights, family outings, birthday parties, team building and rainy weekends. Bays start at $<?= $PRICE_FROM ?> an hour per bay.</p>
      <div class="parallax-ctas" style="justify-content:center;">
        <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-primary btn-lg">Book a Bay &raquo;</a>
        <a href="/birthday-parties" class="btn btn-ghost btn-lg">Birthday Parties</a>
      </div>
    </div>
  </section>

<?php pp_faq_section($page_faqs, 'Good to Know', 'Mini Golf <em>FAQs</em>'); ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
