<?php
$page_key         = 'faq';
$page_path        = '/faq';
$page_title       = 'FAQs | Indoor Golf Questions | Pars & Pints Southaven, MS';
$page_description = 'Answers to common questions about indoor golf, 24/7 memberships, TrackMan simulator bays, booking, leagues, parties and the bar at Pars & Pints in Southaven, MS.';

// FAQs are edited in the admin panel. Render them on the server so Google can read them.
$faqs    = [];
$db_file = __DIR__ . '/admin/includes/db.php';
if (is_file($db_file)) {
    try {
        require_once $db_file;
        $faqs = db()->query(
            'SELECT question, answer FROM faqs WHERE active = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $faqs = [];
    }
}

if ($faqs) {
    $page_schema = [[
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(fn($f) => [
            '@type'          => 'Question',
            'name'           => $f['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
        ], $faqs),
    ]];
}

include __DIR__ . '/includes/head.php';
?>

  <section class="page-hero page-hero-short" style="--hero-img:url('/assets/logos/Bays.webp');">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
      <div class="section-label gold-on-dark">Good to Know</div>
      <h1>Frequently Asked <em>Questions</em></h1>
    </div>
  </section>

  <section id="faq" class="section section-faq">
    <div class="container container-narrow">
      <?php if ($faqs): ?>
      <div class="faq-list">
        <?php foreach ($faqs as $i => $f): ?>
        <details class="faq-item"<?= $i === 0 ? ' open' : '' ?>>
          <summary><?= e($f['question']) ?></summary>
          <div class="faq-answer"><?= nl2br(e($f['answer'])) ?></div>
        </details>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <!-- Fallback: load from the API in the browser -->
      <div id="faq-list" class="faq-list" aria-live="polite">
        <p class="faq-loading">Loading FAQs&hellip;</p>
      </div>
      <?php endif; ?>

      <div class="empty-state" style="margin-top:3rem;">
        <p>Still have a question? We're happy to help.</p>
        <div class="parallax-ctas" style="justify-content:center;">
          <a href="/visit#contact" class="btn btn-outline">Contact Us &raquo;</a>
          <a href="tel:6627336363" class="btn btn-ghost">(662) 733-6363</a>
        </div>
      </div>
    </div>
  </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
