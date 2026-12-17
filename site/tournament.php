<?php
require_once __DIR__ . '/admin/includes/config.php';
require_once __DIR__ . '/admin/includes/db.php';

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function fmt_time(?string $t): string {
    if (!$t) return '';
    [$hr, $min] = explode(':', $t);
    $h = (int)$hr;
    $m = ltrim($min, '0') ?: ($min === '00' ? '' : $min);
    return ($h % 12 ?: 12) . ($m ? ":$m" : '') . ' ' . ($h < 12 ? 'AM' : 'PM');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: /calendar'); exit; }

$pdo  = db();
$stmt = $pdo->prepare("
    SELECT t.*,
           (SELECT COUNT(*) FROM rsvps WHERE tournament_id = t.id) AS rsvp_count
    FROM tournaments t
    WHERE t.id = ?
");
$stmt->execute([$id]);
$t = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$t) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}

$DAYS   = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
$MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];

$date    = new DateTimeImmutable($t['event_date']);
$dow     = (int)$date->format('w');
$label   = $DAYS[$dow] . ', ' . $MONTHS[(int)$date->format('n') - 1] . ' ' . $date->format('j') . ', ' . $date->format('Y');
$isPast  = $date < new DateTimeImmutable('today');

$page_key         = 'tournaments';
$page_path        = '/tournament?id=' . (int)$id;
$page_title       = $t['title'] . ' | Golf Tournament at Pars & Pints';
$page_description = $t['description']
    ? mb_strimwidth($t['description'], 0, 155, '…')
    : 'Golf simulator tournament at Pars & Pints, home of TrackMan indoor golf in Southaven, MS.';
$page_body_class  = 't-page';
$page_head_extra  = '  <link rel="stylesheet" href="/css/calendar.css?v=20261217" />' . "\n" . <<<'HTML'
  <style>
    /* ── hero ── */
    .t-hero {
      background: linear-gradient(160deg, #0d2018 0%, #122a1e 60%, #1a3829 100%);
      border-bottom: 1px solid rgba(201,168,76,0.2);
      padding: 5rem 1.5rem 3rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .t-hero::before {
      content: ''; position: absolute; top: -40%; left: 50%;
      transform: translateX(-50%); width: 600px; height: 400px;
      background: radial-gradient(ellipse, rgba(201,168,76,0.06) 0%, transparent 70%);
      pointer-events: none;
    }
    .t-eyebrow {
      font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
      letter-spacing: 0.15em; color: var(--gold); margin-bottom: 0.6rem;
    }
    .t-past-badge {
      display: inline-block; margin-bottom: 0.75rem;
      background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);
      border-radius: 20px; padding: 0.3rem 0.9rem;
      font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
      letter-spacing: 0.1em; color: var(--text-dim);
    }
    .t-hero h1 {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: clamp(1.8rem, 4vw, 2.8rem);
      color: var(--text); margin-bottom: 1rem; line-height: 1.2;
    }
    .t-hero-meta {
      display: flex; gap: 1.5rem; justify-content: center;
      flex-wrap: wrap;
    }
    .t-meta-item {
      font-size: 0.82rem; color: var(--text-muted);
      display: flex; align-items: center; gap: 0.4rem;
    }
    .t-meta-item .icon { color: var(--gold); font-style: normal; }

    /* ── content ── */
    .t-wrap {
      max-width: 780px; margin: 2.5rem auto 5rem; padding: 0 1.25rem;
    }
    .t-back {
      display: inline-flex; align-items: center; gap: 0.4rem;
      font-size: 0.78rem; font-weight: 600; color: var(--gold);
      text-decoration: none; text-transform: uppercase;
      letter-spacing: 0.08em; margin-bottom: 1.75rem;
      transition: color 0.15s;
    }
    .t-back:hover { color: var(--gold-light); }

    .t-card {
      background: #122a1e;
      border: 1px solid rgba(201,168,76,0.18);
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 4px 32px rgba(0,0,0,0.3);
    }
    .t-section {
      padding: 1.75rem 2rem;
      border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .t-section:last-child { border-bottom: none; }

    .t-section-label {
      font-size: 0.64rem; font-weight: 700; text-transform: uppercase;
      letter-spacing: 0.13em; color: var(--gold); margin-bottom: 0.9rem;
    }
    .t-desc {
      font-size: 0.95rem; color: var(--text-muted); line-height: 1.72;
    }

    .t-details-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 1.25rem;
    }
    .t-detail label {
      display: block; font-size: 0.66rem; font-weight: 700;
      text-transform: uppercase; letter-spacing: 0.1em;
      color: var(--text-dim); margin-bottom: 0.3rem;
    }
    .t-detail span {
      font-size: 0.92rem; color: var(--text); font-weight: 500;
    }

    .t-rsvp-section { background: rgba(201,168,76,0.04); }
    .t-rsvp-row { display: flex; align-items: center; gap: 2rem; flex-wrap: wrap; }
    .t-rsvp-num {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 2.8rem; font-weight: 700; color: var(--gold); line-height: 1;
    }
    .t-rsvp-sublabel {
      font-size: 0.78rem; color: var(--text-muted); margin-top: 0.15rem;
    }
    .t-rsvp-actions {
      display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;
      margin-top: 1.25rem;
    }
    .btn-register {
      display: inline-flex; align-items: center; gap: 0.35rem;
      background: var(--gold); color: #0d2018;
      font-family: 'Inter', sans-serif; font-size: 0.82rem;
      font-weight: 700; text-transform: uppercase; letter-spacing: 0.07em;
      text-decoration: none; padding: 0.8rem 1.5rem; border-radius: 6px;
      transition: background 0.2s;
    }
    .btn-register:hover { background: var(--gold-light); color: #0d2018; }

    .btn-bay-link {
      display: inline-flex; align-items: center; gap: 0.35rem;
      background: transparent; color: var(--text-muted);
      font-family: 'Inter', sans-serif; font-size: 0.82rem; font-weight: 600;
      text-decoration: none; padding: 0.8rem 1.25rem; border-radius: 6px;
      border: 1px solid rgba(201,168,76,0.25);
      transition: border-color 0.2s, color 0.2s;
    }
    .btn-bay-link:hover { border-color: var(--gold); color: var(--gold); }

    .t-past-note {
      font-size: 0.77rem; color: var(--text-dim);
      margin-top: 1rem; font-style: italic;
    }

    @media (max-width: 640px) {
      .t-hero  { padding: 5.5rem 1.25rem 2.5rem; }
      .t-section { padding: 1.25rem 1.25rem; }
      .t-rsvp-row { flex-direction: column; align-items: flex-start; gap: 0.5rem; }
    }
  </style>
HTML;
include __DIR__ . '/includes/head.php';
?>


  <!-- HERO -->
  <div class="t-hero">
    <p class="t-eyebrow">Pars &amp; Pints &middot; Tournament</p>
    <?php if ($isPast): ?><div class="t-past-badge">Past Event</div><?php endif; ?>
    <h1><?= h($t['title']) ?></h1>
    <div class="t-hero-meta">
      <div class="t-meta-item">
        <i class="icon">&#128197;</i>
        <span><?= h($label) ?></span>
      </div>
      <?php if ($t['start_time']): ?>
      <div class="t-meta-item">
        <i class="icon">&#9719;</i>
        <span><?= fmt_time($t['start_time']) ?><?= $t['end_time'] ? ' &ndash; ' . fmt_time($t['end_time']) : '' ?></span>
      </div>
      <?php endif; ?>
      <?php if ($t['rsvp_count'] > 0): ?>
      <div class="t-meta-item">
        <i class="icon">&#9733;</i>
        <span><?= (int)$t['rsvp_count'] ?> RSVP<?= $t['rsvp_count'] != 1 ? 's' : '' ?></span>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- BODY -->
  <div class="t-wrap">
    <a href="/calendar" class="t-back">&larr; Back to Calendar</a>

    <div class="t-card">

      <?php if ($t['description']): ?>
      <div class="t-section">
        <div class="t-section-label">About This Event</div>
        <p class="t-desc"><?= nl2br(h($t['description'])) ?></p>
      </div>
      <?php endif; ?>

      <div class="t-section">
        <div class="t-section-label">Event Details</div>
        <div class="t-details-grid">
          <div class="t-detail">
            <label>Date</label>
            <span><?= h($label) ?></span>
          </div>
          <?php if ($t['start_time']): ?>
          <div class="t-detail">
            <label>Time</label>
            <span><?= fmt_time($t['start_time']) ?><?= $t['end_time'] ? ' – ' . fmt_time($t['end_time']) : '' ?></span>
          </div>
          <?php endif; ?>
          <?php if ($t['max_players']): ?>
          <div class="t-detail">
            <label>Max Players</label>
            <span><?= (int)$t['max_players'] ?></span>
          </div>
          <?php endif; ?>
          <div class="t-detail">
            <label>Location</label>
            <span>Pars &amp; Pints, Southaven MS</span>
          </div>
        </div>
      </div>

      <div class="t-section t-rsvp-section">
        <div class="t-section-label">Registration</div>
        <?php if ($t['rsvp_count'] > 0): ?>
          <div class="t-rsvp-row">
            <div>
              <div class="t-rsvp-num"><?= (int)$t['rsvp_count'] ?></div>
              <div class="t-rsvp-sublabel">
                <?= $t['rsvp_count'] == 1 ? 'player registered' : 'players registered' ?>
                <?= $t['max_players'] ? ' &mdash; ' . (int)$t['max_players'] . ' spots total' : '' ?>
              </div>
            </div>
          </div>
        <?php else: ?>
          <p class="t-rsvp-sublabel">No RSVPs yet &mdash; be the first to sign up.</p>
        <?php endif; ?>

        <?php if (!$isPast): ?>
        <div class="t-rsvp-actions">
          <?php if ($t['trackman_url']): ?>
          <a href="<?= h($t['trackman_url']) ?>" target="_blank" rel="noopener" class="btn-register">
            Register on Trackman &rarr;
          </a>
          <?php endif; ?>
          <a href="https://yourgolfbooking.com/venues/pars-and-pints/booking" target="_blank" rel="noopener" class="btn-bay-link">
            Book a Bay
          </a>
        </div>
        <?php else: ?>
          <p class="t-past-note">Registration for this event has closed.</p>
        <?php endif; ?>
      </div>

    </div>
  </div>

  <!-- FOOTER -->
<?php include __DIR__ . '/includes/footer.php'; ?>
