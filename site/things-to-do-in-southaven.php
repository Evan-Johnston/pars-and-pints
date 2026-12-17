<?php
$page_key         = '';
$page_path        = '/things-to-do-in-southaven';
$page_title       = 'Things to Do in Southaven, MS | Date Night, Rainy Days & Groups | Pars & Pints';
$page_description = 'Looking for things to do in Southaven, MS? Golf simulators, virtual mini golf, live sports and craft cocktails at Silo Square, great for date night, families and groups.';
$page_crumb       = 'Things to Do in Southaven';
$page_faqs = [
    ['q' => 'What is there to do in Southaven at night?',
     'a' => 'Pars &amp; Pints is open until 10 PM Sunday to Thursday and midnight on Friday and Saturday, with golf simulators, live sports and a full bar. Members can golf 24/7.'],
    ['q' => 'What can you do in Southaven when it rains?',
     'a' => 'Head indoors to a TrackMan golf simulator. You can play a famous course, virtual mini golf or golf games in a climate-controlled bay, whatever the weather.'],
    ['q' => 'Is Pars & Pints good for a date night?',
     'a' => 'Yes. Book a bay for two, play a round or some mini golf, and share cocktails and food. It\'s a fun, low-pressure date even if neither of you golfs.'],
    ['q' => 'Is Pars & Pints family friendly?',
     'a' => 'Yes. Guests of all ages are welcome, and kids love the <a href="/mini-golf">virtual mini golf</a> and target games.'],
];
include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero" style="--hero-img:url('/assets/logos/Header_Aaron%20Swing.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">Silo Square &middot; Southaven, MS</div>
      <h1>Things to Do <em>in Southaven</em></h1>
      <p class="page-hero-sub">Date nights, rainy days, family outings and nights out with friends. Here's how to spend them at Pars &amp; Pints.</p>
      <div class="hero-ctas">
        <a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-primary">Book a Bay &raquo;</a>
        <a href="/visit" class="btn btn-ghost">Hours &amp; Directions &raquo;</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container prose">
      <p>Southaven has grown into one of the best places in the Mid-South to eat, shop and play, and Silo Square is right in the middle of it. If you're looking for something to do that isn't dinner and a movie again, here are a few ideas built around indoor golf, live sports and a good drink.</p>

      <h2>Date Night</h2>
      <p>Book a golf simulator bay for two. Play nine holes on a famous course, or keep it light with <a href="/mini-golf">virtual mini golf</a> and a closest-to-the-pin bet on who buys the next round. You don't need to know how to golf, and an hour in a bay starts at $<?= $PRICE_FROM ?>.</p>

      <h2>Rainy Day (or a 100-Degree Day)</h2>
      <p>Mississippi weather doesn't always cooperate. Our bays are indoors and climate controlled, so you can play a full round in January, in a thunderstorm or in the middle of July.</p>

      <h2>Family Outing</h2>
      <p>Pars &amp; Pints is family friendly. Kids can play mini golf and target games while the adults try a real course, and everyone can eat together. It's also a popular spot for <a href="/birthday-parties">kids' birthday parties</a>.</p>

      <h2>Game Day</h2>
      <p>Watch NFL, college football, the PGA Tour, UFC and Premier League on our TVs, then play during halftime. See our <a href="/sports-bar">sports bar</a> page for more.</p>

      <h2>Night Out With Friends</h2>
      <p>Grab a bay for the group, settle who has the longest drive and keep the drinks coming from the bar. Friday and Saturday we're open until midnight.</p>

      <h2>Work Outing</h2>
      <p>Skip the usual happy hour and bring the team for some friendly competition. Learn more about <a href="/corporate-events">corporate events and team building</a>.</p>

      <h2>Golfers Who Want to Get Better</h2>
      <p>Practice with TrackMan data on every swing, join a <a href="/leagues">league</a>, enter a <a href="/tournaments">tournament</a>, or become a <a href="/memberships">member</a> and play 24/7.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container container-narrow" style="text-align:center;">
      <h2 class="section-title center">Find Us in <em>Silo Square</em></h2>
      <p class="section-sub center">2842 May Boulevard, Suite 105, Southaven, MS 38672<br />Close to Olive Branch, Horn Lake, Hernando and Memphis.</p>
      <div class="parallax-ctas" style="justify-content:center;">
        <a href="/visit" class="btn btn-primary btn-lg">Get Directions &raquo;</a>
        <a href="tel:6627336363" class="btn btn-ghost btn-lg">(662) 733-6363</a>
      </div>
    </div>
  </section>

<?php pp_faq_section($page_faqs); ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
