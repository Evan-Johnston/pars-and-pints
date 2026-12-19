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
 *   $page_crumb        – optional short page name for the breadcrumb (defaults to the H1-ish part of the title)
 *   $page_faqs         – optional [['q'=>..,'a'=>..], ...]; adds FAQPage data. Print them with pp_faq_section($page_faqs)
 *   $page_image        – optional share image path (defaults to the swing photo)
 */
require_once __DIR__ . '/seo.php';

$SITE_URL  = 'https://www.parsandpints.com';
$BOOK_URL  = 'https://yourgolfbooking.com/venues/pars-and-pints/booking';
$MEMBER_URL = 'https://yourgolfbooking.com/venues/pars-and-pints/memberships';
$ASSET_V   = '20261219';

// Bay prices per hour from the booking site (per bay, not per player). Update here if they change.
$PRICE_FROM = 25;   // lowest rate, any day
$PRICE_MAX  = 55;   // highest rate, Friday evening and Saturday
$BAY_RATES  = [     // day => [[hours, price per hour], ...]
    'Monday to Thursday' => [['1 PM to 10:30 PM', 35], ['All other hours', 25]],
    'Friday'             => [['Midnight to 10 AM', 25], ['10 AM to 4 PM', 40], ['4 PM to midnight', 55]],
    'Saturday'           => [['Midnight to 9 AM', 25], ['9 AM to midnight', 55]],
    'Sunday'             => [['9 AM to 10 PM', 45], ['All other hours', 25]],
];

$page_title       = $page_title       ?? 'Pars & Pints | Indoor Golf in Southaven, MS';
$page_description = $page_description ?? '24/7 indoor golf in Southaven, MS, open to everyone. 3 TrackMan golf simulator bays at Silo Square, plus leagues, tournaments, parties and a full bar.';
$page_path        = $page_path        ?? '/';
$page_key         = $page_key         ?? '';
$page_body_class  = $page_body_class  ?? '';
$canonical        = $SITE_URL . $page_path;
$og_image         = $SITE_URL . ($page_image ?? '/assets/logos/Header_Aaron%20Swing.webp');

if (!function_exists('e')) {
    function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
}

// Business details shared by every page's structured data
$business = [
    '@type'       => ['SportsActivityLocation', 'BarOrPub'],
    '@id'         => $SITE_URL . '/#business',
    'name'        => 'Pars & Pints',
    'alternateName' => ['Pars and Pints', 'Pars & Pints Golf Simulator Bar', 'Pars & Pints Southaven'],
    'description' => 'Golf simulator bar and indoor golf in Southaven, MS: 3 TrackMan golf simulator bays from $' . $PRICE_FROM . '/hour, open 24/7 to everyone, virtual mini golf, leagues, tournaments, birthday and corporate parties, live sports and a full bar at Silo Square.',
    'url'         => $SITE_URL . '/',
    'image'       => $og_image,
    'logo'        => $SITE_URL . '/assets/logos/pars-logo.svg',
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
    'geo'         => ['@type' => 'GeoCoordinates', 'latitude' => 34.9547, 'longitude' => -89.9426],
    'hasMap'      => 'https://www.google.com/maps/search/?api=1&query=Pars+%26+Pints+2842+May+Blvd+Southaven+MS',
    'currenciesAccepted' => 'USD',
    'publicAccess'       => true,
    'amenityFeature'     => array_map(fn($n) => ['@type' => 'LocationFeatureSpecification', 'name' => $n, 'value' => true], [
        'TrackMan golf simulators', '24/7 golf access', 'Full bar', 'Food menu',
        'Live sports on TV', 'Private event space', 'Family friendly', 'Walk-ins welcome',
    ]),
    'makesOffer'  => [[
        '@type'         => 'Offer',
        'name'          => 'Golf simulator bay rental',
        'url'           => $BOOK_URL,
        'priceSpecification' => [
            '@type'         => 'UnitPriceSpecification',
            'minPrice'      => $PRICE_FROM,
            'maxPrice'      => $PRICE_MAX,
            'priceCurrency' => 'USD',
            'unitText'      => 'per bay per hour',
        ],
    ]],
    // Bar and walk-in hours (golf bays can be booked online 24/7)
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
    'areaServed' => array_map(fn($c) => ['@type' => 'City', 'name' => $c], [
        'Southaven, MS', 'Olive Branch, MS', 'Horn Lake, MS', 'Hernando, MS', 'Memphis, TN', 'Germantown, TN', 'Collierville, TN',
    ]),
    'sameAs'     => [
        'https://www.instagram.com/parsandpintsms/',
        'https://www.facebook.com/p/Pars-and-Pints-61581523955349/',
    ],
];
$graph = [$business, [
    '@type'     => 'WebSite',
    '@id'       => $SITE_URL . '/#website',
    'name'      => 'Pars & Pints',
    'url'       => $SITE_URL . '/',
    'publisher' => ['@id' => $SITE_URL . '/#business'],
]];
if ($page_path !== '/' && empty($page_robots)) {
    $page_crumb = $page_crumb ?? trim(explode('|', $page_title)[0]);
    $graph[] = pp_breadcrumb_schema($SITE_URL, $page_path, $page_crumb);
}
if (!empty($page_faqs) && is_array($page_faqs)) {
    $graph[] = pp_faq_schema($page_faqs);
}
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

  <link rel="icon" type="image/svg+xml" href="/assets/logos/favicon.svg" />
  <link rel="apple-touch-icon" href="/assets/logos/apple-touch-icon.png" />

  <meta property="og:type" content="website" />
  <meta property="og:locale" content="en_US" />
  <meta property="og:site_name" content="Pars &amp; Pints" />
  <meta property="og:title" content="<?= e($page_title) ?>" />
  <meta property="og:description" content="<?= e($page_description) ?>" />
  <meta property="og:url" content="<?= e($canonical) ?>" />
  <meta property="og:image" content="<?= e($og_image) ?>" />
<?php if (empty($page_image)): ?>
  <meta property="og:image:width" content="2048" />
  <meta property="og:image:height" content="1152" />
<?php endif; ?>
  <meta property="og:image:alt" content="Golfer swinging on a TrackMan golf simulator at Pars &amp; Pints in Southaven, MS" />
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
