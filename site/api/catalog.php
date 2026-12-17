<?php
declare(strict_types=1);

/**
 * api/catalog.php
 * Returns the ordering catalog with Square variation IDs + prices.
 * Visibility filtering is managed by admins at /admin/catalog.
 * Consumed by js/order.js on order.php.
 */

require __DIR__ . '/../admin/includes/config.php';
require __DIR__ . '/../admin/includes/db.php';

define('CAT_LOCATION_ID', 'LDXGPJP9X92MJ');
define('CAT_CACHE',       __DIR__ . '/../cache/catalog.json');
define('CAT_TTL',         0); // Live Square availability for each menu load

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

if (CAT_TTL > 0 && file_exists(CAT_CACHE) && (time() - filemtime(CAT_CACHE)) < CAT_TTL) {
    readfile(CAT_CACHE);
    exit;
}

function cat_sq_get(string $path): array
{
    $ch = curl_init('https://connect.squareup.com/v2' . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . SQ_CATALOG_TOKEN,
            'Square-Version: 2024-04-17',
            'Content-Type: application/json',
        ],
    ]);
    $body   = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err    = curl_error($ch);
    curl_close($ch);
    if ($err || $status !== 200) {
        if (file_exists(CAT_CACHE)) {
            header('X-Catalog-Source: stale-cache');
            readfile(CAT_CACHE);
            exit;
        }
        http_response_code(502);
        echo json_encode(['error' => $err ?: "Square API error $status"]);
        exit;
    }
    return json_decode($body, true) ?? [];
}

function cat_fetch_all(): array
{
    $objects = [];
    $cursor  = null;
    do {
        $params = array_filter(['types' => 'ITEM,CATEGORY,MODIFIER_LIST,IMAGE', 'cursor' => $cursor]);
        $data   = cat_sq_get('/catalog/list?' . http_build_query($params));
        foreach ($data['objects'] ?? [] as $obj) {
            $objects[] = $obj;
        }
        $cursor = $data['cursor'] ?? null;
    } while ($cursor);
    return $objects;
}

// Load admin-configured visibility from DB
$hiddenCats  = [];
$hiddenItems = [];
try {
    $rows = db()->query("SELECT sq_id, sq_type FROM catalog_visibility WHERE hidden = 1")->fetchAll(PDO::FETCH_OBJ);
    foreach ($rows as $row) {
        if ($row->sq_type === 'category') $hiddenCats[$row->sq_id]  = true;
        if ($row->sq_type === 'item')     $hiddenItems[$row->sq_id] = true;
    }
} catch (\Throwable $e) {
    // DB unavailable — show everything rather than breaking the page
}

function cat_at_location(array $obj, bool $defaultWhenUnspecified = false): bool
{
    $loc = CAT_LOCATION_ID;
    if ($obj['is_deleted'] ?? false) return false;
    if (in_array($loc, $obj['absent_at_location_ids'] ?? [], true)) return false;
    if ($obj['present_at_all_locations'] ?? false) return true;
    if (array_key_exists('present_at_location_ids', $obj)) {
        return in_array($loc, $obj['present_at_location_ids'] ?? [], true);
    }
    return $defaultWhenUnspecified;
}

function cat_variation_available(array $variation): bool
{
    if (!cat_at_location($variation, true)) return false;
    if ($variation['item_variation_data']['sellable'] ?? true) return true;
    return false;
}

function cat_modifiers(array $item, array $modifierListMap): array
{
    $groups = [];
    foreach ($item['item_data']['modifier_list_info'] ?? [] as $ref) {
        if (!($ref['enabled'] ?? true)) continue;
        $mlId = $ref['modifier_list_id'] ?? null;
        if (!$mlId || !isset($modifierListMap[$mlId])) continue;
        $ml      = $modifierListMap[$mlId];
        $name    = $ml['modifier_list_data']['name'] ?? '';
        $type    = $ml['modifier_list_data']['selection_type'] ?? 'SINGLE';
        $choices = [];
        foreach ($ml['modifier_list_data']['modifiers'] ?? [] as $m) {
            $modName = $m['modifier_data']['name'] ?? '';
            if (!$modName) continue;
            $modPrice  = $m['modifier_data']['price_money']['amount'] ?? 0;
            $choices[] = ['id' => $m['id'], 'name' => $modName, 'price' => $modPrice];
        }
        if ($name && $choices) {
            $groups[] = ['name' => $name, 'selection_type' => $type, 'choices' => $choices];
        }
    }
    return $groups;
}

function cat_fmt(?int $cents): string
{
    if ($cents === null) return '';
    $d = $cents / 100;
    return '$' . (floor($d) == $d ? number_format($d, 0) : number_format($d, 2));
}

// ── Fetch & build ──────────────────────────────────────────────────────────────
$objects = cat_fetch_all();

$categoryMap     = [];
$modifierListMap = [];
$imageMap        = [];
foreach ($objects as $obj) {
    if ($obj['type'] === 'CATEGORY')      $categoryMap[$obj['id']]     = $obj;
    if ($obj['type'] === 'MODIFIER_LIST') $modifierListMap[$obj['id']] = $obj;
    if ($obj['type'] === 'IMAGE')         $imageMap[$obj['id']]        = $obj['image_data']['url'] ?? null;
}

$items = array_filter($objects, fn($o) => $o['type'] === 'ITEM' && cat_at_location($o));

// Group items by category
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

// Deduplicate categories by name, apply admin visibility
$byName = [];
foreach ($itemsByCategory as $cid => $catItems) {
    // Skip categories hidden by admin
    if (isset($hiddenCats[$cid])) continue;

    $name    = trim($categoryMap[$cid]['category_data']['name'] ?? '');
    $keyFull = strtolower($name);
    $keyBase = trim(strtolower(preg_replace('/\s*\(.*\)/', '', $name)));
    $key     = $keyBase ?: $keyFull;

    if (!isset($byName[$key])) {
        $byName[$key] = ['name' => $name, 'items' => []];
    } else {
        if (strpos($name, '(') !== false && strpos($byName[$key]['name'], '(') === false) {
            $byName[$key]['name'] = $name;
        }
    }

    $existingIds = array_column($byName[$key]['items'], 'id');
    foreach ($catItems as $item) {
        if (!in_array($item['id'], $existingIds, true)) {
            $byName[$key]['items'][] = $item;
        }
    }
}

// Sort categories in a logical menu order
$categoryOrder = [
    'appetizers',
    'handhelds',
    'toasties',
    'flatbreads',
    'sides',
    'desserts',
];
uksort($byName, function ($a, $b) use ($categoryOrder) {
    $ai = array_search($a, $categoryOrder);
    $bi = array_search($b, $categoryOrder);
    $ai = $ai === false ? 999 : $ai;
    $bi = $bi === false ? 999 : $bi;
    return $ai !== $bi ? $ai - $bi : strcmp($a, $b);
});

// Sort items within each category alphabetically
foreach ($byName as &$cat) {
    usort($cat['items'], fn($a, $b) => strcmp(
        $a['item_data']['name'] ?? '',
        $b['item_data']['name'] ?? ''
    ));
}
unset($cat);

// Build output: only include items that have at least one priced variation
$categories = [];
foreach ($byName as $cat) {
    $mappedItems = [];
    foreach ($cat['items'] as $item) {
        // Skip items hidden by admin
        if (isset($hiddenItems[$item['id']])) continue;

        $variations = [];
        foreach ($item['item_data']['variations'] ?? [] as $v) {
            if (!cat_variation_available($v)) continue;
            $cents = $v['item_variation_data']['price_money']['amount'] ?? null;
            if ($cents === null) continue;
            $varName = $v['item_variation_data']['name'] ?? 'Regular';
            $variations[] = [
                'id'              => $v['id'],
                'name'            => $varName,
                'price'           => $cents,
                'price_formatted' => cat_fmt($cents),
            ];
        }
        if (!$variations) continue;

        $imageUrl = null;
        foreach ($item['item_data']['image_ids'] ?? [] as $imgId) {
            if (!empty($imageMap[$imgId])) { $imageUrl = $imageMap[$imgId]; break; }
        }
        $mappedItems[] = [
            'id'          => $item['id'],
            'name'        => $item['item_data']['name'] ?? '',
            'description' => $item['item_data']['description'] ?? '',
            'image_url'   => $imageUrl,
            'available'   => (bool)$variations,
            'variations'  => $variations,
            'modifiers'   => cat_modifiers($item, $modifierListMap),
        ];
    }
    if (!$mappedItems) continue;
    $categories[] = ['name' => $cat['name'], 'items' => $mappedItems];
}

$output = json_encode(
    ['categories' => $categories, 'generated_at' => date('c')],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

if (CAT_TTL > 0) {
    $dir = dirname(CAT_CACHE);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents(CAT_CACHE, $output);
}

echo $output;
