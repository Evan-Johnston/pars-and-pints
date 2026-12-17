<?php
declare(strict_types=1);
require_once __DIR__ . '/../admin/includes/config.php';

/**
 * api/menu.php
 * Server-side Square Catalog proxy for Pars & Pints.
 *
 * - Token stays on the server — never exposed to visitors.
 * - Caches response to ../cache/menu.json for 1 hour.
 * - Returns JSON consumed by js/menu.js on the front end.
 */

// ── Config ────────────────────────────────────────────────────────────────────
define('SQUARE_TOKEN', SQ_CATALOG_TOKEN); // token lives in admin/includes/config.php (not in git)
const SQUARE_LOCATION_ID = 'LDXGPJP9X92MJ';
const CACHE_FILE         = __DIR__ . '/../cache/menu.json';
const CACHE_TTL          = 3600; // 1 hour

// ── Headers ───────────────────────────────────────────────────────────────────
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=3600');

// ── Serve from cache if fresh ─────────────────────────────────────────────────
if (file_exists(CACHE_FILE) && (time() - filemtime(CACHE_FILE)) < CACHE_TTL) {
    readfile(CACHE_FILE);
    exit;
}

// ── Square API helpers ────────────────────────────────────────────────────────
function square_get(string $path): array
{
    $ch = curl_init('https://connect.squareup.com/v2' . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . SQUARE_TOKEN,
            'Square-Version: 2024-04-17',
            'Content-Type: application/json',
        ],
    ]);
    $body   = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err    = curl_error($ch);
    curl_close($ch);

    if ($err || $status !== 200) {
        http_response_code(502);
        echo json_encode(['error' => $err ?: "Square returned HTTP $status"]);
        exit;
    }
    return json_decode($body, true) ?? [];
}

function fetch_all_objects(array $types): array
{
    $objects = [];
    $cursor  = null;
    do {
        $params = array_filter(['types' => implode(',', $types), 'cursor' => $cursor]);
        $data   = square_get('/catalog/list?' . http_build_query($params));
        foreach ($data['objects'] ?? [] as $obj) {
            $objects[] = $obj;
        }
        $cursor = $data['cursor'] ?? null;
    } while ($cursor);
    return $objects;
}

// ── Category lists ────────────────────────────────────────────────────────────
const EXCLUDE_CATEGORIES = [
    'happy hour', "master's specials", 'masters week',
    'st. patricks day specials', 'simulator', 'off peak', 'peak',
    'main menu', 'drinks', 'beer/ hard seltzers/ non carbonated',
    'bottled/ can beer', 'hard-seltzer', 'soda | juice | non - alcoholic',
    'wine/ champagne',
    // bar / in-person only — not available for online ordering
    'cocktails', 'signature drinks', 'draft beer', 'bottled beer',
    'bourbon', 'liquor', 'shots', 'champagne/wine', 'hard seltzers',
    'non-alcoholic drinks',
];

const DRINK_CATEGORIES = [
    'sodas & juices',
];

const DRINK_HINTS = [
    'sodas & juices' => 'Coke products, juices & more',
];

// ── Location filter ───────────────────────────────────────────────────────────
function is_at_location(array $item, string $locationId): bool
{
    if (in_array($locationId, $item['absent_at_location_ids'] ?? [], true)) return false;
    if ($item['present_at_all_locations'] ?? false) return true;
    return in_array($locationId, $item['present_at_location_ids'] ?? [], true);
}

// ── Price helpers ─────────────────────────────────────────────────────────────
function fmt_price(?int $cents): string
{
    if ($cents === null) return '';
    $d = $cents / 100;
    return '$' . (floor($d) == $d ? number_format($d, 0) : number_format($d, 2));
}

function item_price(array $item): string
{
    $variations = $item['item_data']['variations'] ?? [];
    $prices = array_filter(
        array_map(fn($v) => $v['item_variation_data']['price_money']['amount'] ?? null, $variations),
        fn($p) => $p !== null
    );
    if (!$prices) return '';
    $min = min($prices);
    $max = max($prices);
    return $min === $max ? fmt_price($min) : fmt_price($min) . ' – ' . fmt_price($max);
}

// ── Modifier options helper ───────────────────────────────────────────────────
function item_options(array $item, array $modifierListMap): array
{
    $options = [];
    foreach ($item['item_data']['modifier_list_info'] ?? [] as $ref) {
        if (!($ref['enabled'] ?? true)) continue;
        $mlId = $ref['modifier_list_id'] ?? null;
        if (!$mlId || !isset($modifierListMap[$mlId])) continue;
        $ml      = $modifierListMap[$mlId];
        $name    = $ml['modifier_list_data']['name'] ?? '';
        $choices = array_values(array_filter(array_map(
            fn($m) => $m['modifier_data']['name'] ?? '',
            $ml['modifier_list_data']['modifiers'] ?? []
        )));
        if ($name) $options[] = ['name' => $name, 'choices' => $choices];
    }
    return $options;
}

// ── Fetch & filter ────────────────────────────────────────────────────────────
$objects = fetch_all_objects(['ITEM', 'CATEGORY', 'MODIFIER_LIST']);

$categoryMap      = [];
$modifierListMap  = [];
foreach ($objects as $obj) {
    if ($obj['type'] === 'CATEGORY')      $categoryMap[$obj['id']]     = $obj;
    if ($obj['type'] === 'MODIFIER_LIST') $modifierListMap[$obj['id']] = $obj;
}

$items = array_filter($objects, fn($o) => $o['type'] === 'ITEM' && is_at_location($o, SQUARE_LOCATION_ID));

// Group by category (supports both old category_id and new categories array)
$itemsByCategory = [];
foreach ($items as $item) {
    $refs   = $item['item_data']['categories'] ?? [];
    $catIds = $refs
        ? array_column($refs, 'id')
        : array_filter([$item['item_data']['category_id'] ?? null]);
    foreach ($catIds as $cid) {
        if (isset($categoryMap[$cid])) $itemsByCategory[$cid][] = $item;
    }
}

// Deduplicate by name, apply exclusions
$byName = [];
foreach ($itemsByCategory as $cid => $catItems) {
    $name = trim($categoryMap[$cid]['category_data']['name'] ?? '');
    $key  = strtolower($name);
    if (in_array($key, EXCLUDE_CATEGORIES, true)) continue;
    if (!isset($byName[$key])) $byName[$key] = ['name' => $name, 'items' => []];
    $existingIds = array_column($byName[$key]['items'], 'id');
    foreach ($catItems as $item) {
        if (!in_array($item['id'], $existingIds, true)) $byName[$key]['items'][] = $item;
    }
}
ksort($byName);

// Sort items within each category
foreach ($byName as &$cat) {
    usort($cat['items'], fn($a, $b) => strcmp(
        $a['item_data']['name'] ?? '',
        $b['item_data']['name'] ?? ''
    ));
}
unset($cat);

// ── Build output ──────────────────────────────────────────────────────────────
$food   = [];
$drinks = [];

foreach ($byName as $key => $cat) {
    if (in_array($key, DRINK_CATEGORIES, true)) {
        $n    = count($cat['items']);
        $hint = str_replace('{{n}}', (string)$n, DRINK_HINTS[$key] ?? "$n options");
        $drinks[] = ['name' => $cat['name'], 'description' => $hint];
    } else {
        $food[] = [
            'name'  => $cat['name'],
            'items' => array_map(fn($item) => [
                'name'        => $item['item_data']['name'] ?? '',
                'description' => $item['item_data']['description'] ?? '',
                'price'       => item_price($item),
                'options'     => item_options($item, $modifierListMap),
            ], $cat['items']),
        ];
    }
}

$output = json_encode(
    ['food' => $food, 'drinks' => $drinks, 'cached_at' => date('c')],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

// Write cache
$dir = dirname(CACHE_FILE);
if (!is_dir($dir)) mkdir($dir, 0755, true);
file_put_contents(CACHE_FILE, $output);

echo $output;
