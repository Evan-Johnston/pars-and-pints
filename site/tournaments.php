<?php
$page_key         = 'tournaments';
$page_path        = '/tournaments';
$page_title       = 'Golf Simulator Tournaments in Southaven, MS | Pars & Pints';
$page_description = 'Upcoming indoor golf tournaments at Pars & Pints in Southaven, MS. Compete on TrackMan simulators for prizes and bragging rights. See dates and sign up.';

// ── Upcoming tournaments, rendered on the server so search engines can read them
$upcoming = [];
$db_file  = __DIR__ . '/admin/includes/db.php';
if (is_file($db_file)) {
    try {
        require_once $db_file;
        $stmt = db()->query(
            "SELECT t.id, t.title, t.description, t.event_date, t.start_time, t.end_time, t.max_players,
                    (SELECT COUNT(*) FROM rsvps r WHERE r.tournament_id = t.id) AS rsvp_count
             FROM tournaments t
             WHERE t.event_date >= CURDATE()
             ORDER BY t.event_date ASC, t.start_time ASC
             LIMIT 12"
        );
        $upcoming = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $upcoming = [];
    }
}

function pp_time(?string $t): string {
    if (!$t) return '';
    [$h, $m] = array_map('intval', explode(':', $t));
    return ($h % 12 ?: 12) . ($m ? ':' . str_pad((string)$m, 2, '0', STR_PAD_LEFT) : '') . ($h < 12 ? 'am' : 'pm');
}

// Event structured data for each upcoming tournament
$page_schema = [];
foreach ($upcoming as $t) {
    $start = $t['event_date'] . ($t['start_time'] ? 'T' . substr($t['start_time'], 0, 5) : '');
    $page_schema[] = [
        '@type'               => 'SportsEvent',
        'name'                => $t['title'],
        'startDate'           => $start,
        'eventStatus'         => 'https://schema.org/EventScheduled',
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        'url'                 => 'https://www.parsandpints.com/tournament?id=' . (int)$t['id'],
        'description'         => $t['description'] ?: 'Golf simulator tournament at Pars & Pints in Southaven, MS.',
        'location'            => ['@id' => 'https://www.parsandpints.com/#business'],
        'organizer'           => ['@id' => 'https://www.parsandpints.com/#business'],
    ];
}

include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero" style="--hero-img:url('/assets/logos/Aarton%20Tournament.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">Compete</div>
      <h1>Golf Simulator <em>Tournaments</em></h1>
      <p class="page-hero-sub">One-day TrackMan tournaments in Southaven with leaderboards, prizes and bragging rights. Every skill level is welcome.</p>
      <div class="hero-ctas">
        <a href="#upcoming" class="btn btn-primary">Upcoming Tournaments &raquo;</a>
        <a href="/leagues" class="btn btn-ghost">Leagues &raquo;</a>
      </div>
    </div>
  </section>

  <section id="upcoming" class="section">
    <div class="container">
      <div class="section-label center">On the Schedule</div>
      <h2 class="section-title center">Upcoming <em>Tournaments</em></h2>

      <?php if ($upcoming): ?>
      <div class="tourney-list">
        <?php foreach ($upcoming as $t):
          $d    = new DateTimeImmutable($t['event_date']);
          $time = trim(pp_time($t['start_time']) . ($t['end_time'] ? ' – ' . pp_time($t['end_time']) : ''));
          $max  = (int)$t['max_players'];
          $left = $max ? max(0, $max - (int)$t['rsvp_count']) : null;
        ?>
        <a class="tourney-card" href="/tournament?id=<?= (int)$t['id'] ?>">
          <div class="tourney-date">
            <span class="tourney-month"><?= $d->format('M') ?></span>
            <span class="tourney-day"><?= $d->format('j') ?></span>
          </div>
          <div class="tourney-body">
            <h3><?= e($t['title']) ?></h3>
            <p class="tourney-meta"><?= $d->format('l') ?><?= $time ? ' &middot; ' . e($time) : '' ?><?php if ($left !== null): ?> &middot; <?= $left ? $left . ' spots left' : 'Full' ?><?php endif; ?></p>
            <?php if (!empty($t['description'])): ?><p><?= e(mb_strimwidth($t['description'], 0, 180, '…')) ?></p><?php endif; ?>
          </div>
          <span class="feature-tile-link">Details &amp; Sign Up &raquo;</span>
        </a>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <div class="empty-state">
        <p>No tournaments are posted right now. New dates are added regularly. Check the events calendar or follow us on Facebook and Instagram for announcements.</p>
        <div class="parallax-ctas" style="justify-content:center;">
          <a href="/calendar" class="btn btn-outline">Events Calendar &raquo;</a>
          <a href="/visit?subject=Tournament+Inquiry#contact" class="btn btn-ghost">Get Notified</a>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-label center">How It Works</div>
      <h2 class="section-title center">Tournament <em>Day</em></h2>
      <div class="card-grid card-grid-3">
        <div class="info-card"><h3>Sign Up</h3><p>Pick a tournament above and reserve your spot. Spots are limited, so sign up early.</p></div>
        <div class="info-card"><h3>Play on TrackMan</h3><p>Every shot is measured by TrackMan, so scoring is fair and accurate for everyone.</p></div>
        <div class="info-card"><h3>Win</h3><p>Climb the leaderboard and celebrate at the bar after your round.</p></div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container container-narrow" style="text-align:center;">
      <h2 class="section-title center">Host a <em>Private Tournament</em></h2>
      <p class="section-sub center">Planning a company outing or a charity event? We can set up a private simulator tournament for your group.</p>
      <div class="parallax-ctas" style="justify-content:center;">
        <a href="/parties" class="btn btn-primary btn-lg">Group Events &raquo;</a>
      </div>
    </div>
  </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
