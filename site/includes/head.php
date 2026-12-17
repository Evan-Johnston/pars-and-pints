<?php
/**
 * Shared <head> for every page.
 *
 * Set these before including:
 *   $page_title        – full <title> text
 *   $page_description  – meta description (~150 chars)
 *   $page_path         – canonical path, e.g. '/leagues' ('/' for home)
 *   $page_key          – nav key for aria-current (home, golf, leagues, tournaments, parties, events, visit, about, faq)
 *   $page_body_class   – optional extra body class
 *   $page_schema       – optional extra JSON-LD array (merged into the page's @graph)
 *   $page_robots       – optional robots meta, e.g. 'noindex'
 *   $page_head_extra   – optional raw HTML added at the end of <head> (page CSS, SDK scripts)
 */
$SITE_URL  = 'https://www.parsandpints.com';
$BOOK_URL  = 'https://yourgolfbooking.com/venues/pars-and-pints/booking';
$MEMBER_URL = 'https://yourgolfbooking.com/venues/pars-and-pints/memberships';
$ASSET_V   = '20261217';

$page_title       = $page_title       ?? 'Pars & Pints | Indoor Golf in Southaven, MS';
$page_description = $page_description ?? 'Indoor golf in Southaven, MS with 24/7 access for members. 3 TrackMan golf simulator bays at Silo Square, plus leagues, tournaments, parties and a full bar.';
$page_path        = $page_path        ?? '/';
$page_key         = $page_key         ?? '';
$page_body_class  = $page_body_class  ?? '';
$canonical        = $SITE_URL . $page_path;
$og_image         = $SITE_URL . '/assets/logos/Header_Aaron%20Swing.webp';

if (!function_exists('e')) {
    function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
}

// Business details shared by every page's structured data
$business = [
    '@type'       => ['SportsActivityLocation', 'BarOrPub'],
    '@id'         => $SITE_URL . '/#business',
    'name'        => 'Pars & Pints',
    'description' => 'Indoor golf in Southaven, MS with 3 TrackMan golf simulator bays (24/7 access for members), leagues, tournaments, private parties and a full bar.',
    'url'         => $SITE_URL . '/',
    'image'       => $og_image,
    'logo'        => $SITE_URL . '/assets/logos/Pars%20Logo.svg',
    'telephone'   => '+1-662-733-6363',
    'email'       => 'admin@parsandpints.com',
    'priceRange'  => '$$',
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => '2842 May Boulevard, Suite 105',
        'addressLocality' => 'Southaven',
        'addressRegion'   => 'MS',
        'postalCode'      => '38672',
        'addressCountry'  => 'US',
    ],
    // Public hours (members have 24/7 golf access on top of these)
    'openingHoursSpecification' => [
        [
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Sunday','Monday','Tuesday','Wednesday','Thursday'],
            'opens'     => '12:00',
            'closes'    => '22:00',
        ],
        [
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Friday','Saturday'],
            'opens'     => '12:00',
            'closes'    => '23:59',
        ],
    ],
    'areaServed' => ['Southaven', 'Olive Branch', 'Horn Lake', 'DeSoto County', 'Memphis'],
    'sameAs'     => [
        'https://www.instagram.com/parsandpintsms/',
        'https://www.facebook.com/p/Pars-and-Pints-61581523955349/',
    ],
];
$graph = [$business];
if (!empty($page_schema) && is_array($page_schema)) {
    foreach ($page_schema as $node) $graph[] = $node;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_description) ?>" />
  <link rel="canonical" href="<?= e($canonical) ?>" />
  <meta name="theme-color" content="#1a3829" />
<?php if (!empty($page_robots)): ?>
  <meta name="robots" content="<?= e($page_robots) ?>" />
<?php endif; ?>

  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-9D6TEHKDCE"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-9D6TEHKDCE');
  </script>

  <link rel="icon" type="image/svg+xml" href="/assets/logos/Pars%20Logo.svg" />

  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Pars &amp; Pints" />
  <meta property="og:title" content="<?= e($page_title) ?>" />
  <meta property="og:description" content="<?= e($page_description) ?>" />
  <meta property="og:url" content="<?= e($canonical) ?>" />
  <meta property="og:image" content="<?= e($og_image) ?>" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= e($page_title) ?>" />
  <meta name="twitter:description" content="<?= e($page_description) ?>" />
  <meta name="twitter:image" content="<?= e($og_image) ?>" />

  <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/styles.css?v=<?= $ASSET_V ?>" />
  <link rel="stylesheet" href="/css/pages.css?v=<?= $ASSET_V ?>" />
<?= $page_head_extra ?? '' ?>
</head>
<body class="<?= e(trim(($page_key === 'home' ? 'landing-page' : 'inner-page') . ' ' . $page_body_class)) ?>">
<?php include __DIR__ . '/nav.php'; ?>
