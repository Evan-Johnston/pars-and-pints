<?php
$nav_left = [
    'golf'        => ['/indoor-golf', 'Indoor Golf'],
    'leagues'     => ['/leagues',     'Leagues'],
    'tournaments' => ['/tournaments', 'Tournaments'],
    'menu'        => ['/order',       'Menu'],
];
$nav_right = [
    'memberships' => ['/memberships', 'Memberships'],
    'parties' => ['/parties',  'Parties'],
    'events'  => ['/calendar', 'Events'],
    'visit'   => ['/visit',    'Visit Us'],
];
function pp_nav_items(array $items, string $current): void {
    foreach ($items as $key => [$href, $label]) {
        $cur = $key === $current ? ' aria-current="page"' : '';
        echo '<li><a href="' . $href . '"' . $cur . '>' . $label . "</a></li>\n";
    }
}
?>
  <nav id="nav">
    <div class="nav-inner nav-inner-home">
      <div class="nav-links-wrap">
        <ul class="nav-links nav-links-left">
          <?php pp_nav_items($nav_left, $page_key); ?>
        </ul>
      </div>

      <a href="/" class="nav-logo" aria-label="Pars &amp; Pints — Home">
        <img src="/assets/logos/Pars%20Logo.svg" alt="Pars &amp; Pints" class="nav-logo-mark" />
      </a>

      <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>

      <div class="nav-links-wrap nav-links-wrap--right">
        <ul class="nav-links nav-links-right">
          <?php pp_nav_items($nav_right, $page_key); ?>
          <li><a href="<?= $BOOK_URL ?>" target="_blank" rel="noopener" class="btn btn-nav">Book Now &raquo;</a></li>
        </ul>
      </div>
    </div>
  </nav>
