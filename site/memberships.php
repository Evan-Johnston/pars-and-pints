<?php
require_once __DIR__ . '/includes/memberships.php';
$membership = pp_membership_current();

$page_key         = 'memberships';
$page_path        = '/memberships';
$page_title       = 'Golf Simulator Memberships in Southaven, MS | Pars & Pints';
$page_description = 'Golf simulator memberships in Southaven, MS for people who play our TrackMan bays often. See current Pars & Pints membership options, perks and pricing.';
$page_crumb       = 'Memberships';
$page_faqs = [
    ['q' => 'What does a Pars & Pints membership include?',
     'a' => 'Plans change from time to time. This page and our booking site always have the current options, prices and perks.'],
    ['q' => 'Is a membership worth it?',
     'a' => 'It depends on how often you play. Compare the plan price with our <a href="/indoor-golf#pricing">hourly rates</a>. If you only play now and then, booking by the hour may suit you better.'],
    ['q' => 'Can I play without a membership?',
     'a' => 'Yes. The bays are open 24/7 to everyone, and anyone can book online.'],
    ['q' => 'How do I sign up?',
     'a' => 'Use the Sign Up Online button on this page, or ask our staff next time you visit. Questions? Call <a href="tel:6627336363">(662) 733-6363</a>.'],
];
include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero page-hero-short" style="--hero-img:url('/assets/logos/Bays.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">For Regulars</div>
      <h1>Golf Simulator <em>Memberships</em></h1>
      <p class="page-hero-sub">For golfers who play our TrackMan bays often. See the current plans, prices and perks.</p>
      <div class="hero-ctas">
        <a href="<?= $MEMBER_URL ?>" target="_blank" rel="noopener" class="btn btn-primary">Become a Member &raquo;</a>
        <?php if ($membership): ?><a href="#options" class="btn btn-ghost">See Options</a><?php endif; ?>
      </div>
    </div>
  </section>

  <section id="options" class="section">
    <div class="container">
      <?php if ($membership): ?>
        <div class="section-label center">Current Options</div>
        <h2 class="section-title center"><?= e($membership['title'] ?: 'Membership Options') ?></h2>

        <?php if ($membership['type'] === 'pdf'): ?>
          <div class="membership-doc">
            <object data="<?= e($membership['url']) ?>#view=FitH" type="application/pdf" aria-label="Membership options (PDF)">
              <p class="membership-fallback">Your browser can't show the PDF here. <a href="<?= e($membership['url']) ?>" target="_blank" rel="noopener" class="info-link">Open the membership options &raquo;</a></p>
            </object>
          </div>
          <p class="center-cta">
            <a href="<?= e($membership['url']) ?>" target="_blank" rel="noopener" class="btn btn-outline">Open PDF in New Tab</a>
          </p>
        <?php else: ?>
          <div class="membership-doc membership-doc-image">
            <a href="<?= e($membership['url']) ?>" target="_blank" rel="noopener">
              <img src="<?= e($membership['url']) ?>" alt="<?= e($membership['title'] ?: 'Pars & Pints membership options') ?>" loading="lazy" />
            </a>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="empty-state">
          <h2 class="section-title center">Membership <em>Options</em></h2>
          <p>See current membership plans, pricing and perks on our booking site, or give us a call and we'll walk you through them.</p>
        </div>
      <?php endif; ?>

      <div class="parallax-ctas" style="justify-content:center; margin-top:2rem;">
        <a href="<?= $MEMBER_URL ?>" target="_blank" rel="noopener" class="btn btn-primary btn-lg">Sign Up Online &raquo;</a>
        <a href="/visit?subject=Membership#contact" class="btn btn-ghost btn-lg">Ask a Question</a>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <h2 class="section-title center">Why <em>Become a Member</em></h2>
      <div class="card-grid card-grid-3">
        <div class="info-card"><h3>Play on Your Schedule</h3><p>The bays are open 24/7, so practice fits around work and family.</p></div>
        <div class="info-card"><h3>TrackMan Every Time</h3><p>Tour-grade shot data on every swing, so you can actually see your game improve.</p></div>
        <div class="info-card"><h3>Play Year-Round</h3><p>No weather delays and no off-season. Keep your swing sharp all year.</p></div>
      </div>
    </div>
  </section>

<?php pp_faq_section($page_faqs, 'Good to Know', 'Membership <em>FAQs</em>'); ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
