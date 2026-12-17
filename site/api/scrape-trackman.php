<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST')    { http_response_code(405); echo json_encode(['error' => 'Method not allowed']); exit; }

$body = json_decode(file_get_contents('php://input'), true);
$url  = trim($body['url'] ?? '');

if (!$url) {
    echo json_encode(['error' => 'URL required']); exit;
}

// Validate URL — only allow http/https, no localhost or internal IPs
if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url)) {
    echo json_encode(['error' => 'Invalid URL']); exit;
}

$host = parse_url($url, PHP_URL_HOST);
if (!$host || preg_match('/^(localhost|127\.|10\.|192\.168\.|172\.(1[6-9]|2\d|3[01])\.)/i', $host)) {
    echo json_encode(['error' => 'URL not allowed']); exit;
}

// Fetch the page
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_MAXREDIRS      => 5,
    CURLOPT_TIMEOUT        => 10,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; ParsAndPints/1.0)',
    CURLOPT_HTTPHEADER     => ['Accept: text/html,application/xhtml+xml'],
]);
$html = curl_exec($ch);
$err  = curl_error($ch);
curl_close($ch);

if ($err || !$html) {
    echo json_encode(['error' => 'Could not fetch URL: ' . $err]); exit;
}

// Parse with DOMDocument — suppress malformed HTML warnings
libxml_use_internal_errors(true);
$dom = new DOMDocument();
$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
libxml_clear_errors();

$xpath = new DOMXPath($dom);

function getMeta(DOMXPath $xpath, string $attr, string $val): string {
    $nodes = $xpath->query("//meta[@{$attr}='{$val}']/@content");
    return $nodes && $nodes->length ? trim($nodes->item(0)->nodeValue) : '';
}

// Try title: og:title → twitter:title → <title>
$title = getMeta($xpath, 'property', 'og:title')
      ?: getMeta($xpath, 'name', 'twitter:title')
      ?: (($nodes = $xpath->query('//title')) && $nodes->length ? trim($nodes->item(0)->textContent) : '');

// Try description: og:description → meta description
$description = getMeta($xpath, 'property', 'og:description')
            ?: getMeta($xpath, 'name', 'description');

// Strip site name from title (e.g. "Tournament Name | Trackman")
if ($title && str_contains($title, '|')) {
    $title = trim(explode('|', $title)[0]);
}
if ($title && str_contains($title, ' - ')) {
    $parts = explode(' - ', $title);
    if (strlen($parts[0]) > 5) $title = trim($parts[0]);
}

echo json_encode([
    'title'       => $title ?: '',
    'description' => $description ?: '',
]);
