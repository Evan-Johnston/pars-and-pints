<?php
declare(strict_types=1);
require_once __DIR__ . '/../admin/includes/config.php';

/**
 * api/order-estimate.php
 * Calculates Square order totals before payment so checkout can show tax.
 */

define('ORD_TOKEN',       SQ_CATALOG_TOKEN); // token lives in admin/includes/config.php (not in git)
define('ORD_LOCATION_ID', 'LDXGPJP9X92MJ');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$body = json_decode(file_get_contents('php://input'), true);
if (!$body || !is_array($body)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON body']);
    exit;
}

$lineItems = $body['line_items'] ?? [];
$discountCode = strtoupper(trim((string)($body['discount_code'] ?? '')));

if (!$lineItems || !is_array($lineItems)) {
    http_response_code(400);
    echo json_encode(['error' => 'Cart is empty']);
    exit;
}

$sqLineItems = [];
foreach ($lineItems as $li) {
    $varId = trim((string)($li['variation_id'] ?? ''));
    $qty = max(1, (int)($li['quantity'] ?? 1));
    if (!$varId) continue;

    $mods = [];
    if (!empty($li['modifiers']) && is_array($li['modifiers'])) {
        foreach ($li['modifiers'] as $mod) {
            $modId = trim((string)($mod['id'] ?? ''));
            if ($modId) $mods[] = ['catalog_object_id' => $modId];
        }
    }

    $sqItem = [
        'quantity' => (string)$qty,
        'catalog_object_id' => $varId,
        'item_type' => 'ITEM',
    ];
    if ($mods) $sqItem['modifiers'] = $mods;
    $sqLineItems[] = $sqItem;
}

if (!$sqLineItems) {
    http_response_code(400);
    echo json_encode(['error' => 'No valid line items']);
    exit;
}

function sq_request(string $method, string $path, ?array $payload = null): array
{
    $ch = curl_init('https://connect.squareup.com/v2' . $path);
    $headers = [
        'Authorization: Bearer ' . ORD_TOKEN,
        'Square-Version: 2024-04-17',
        'Content-Type: application/json',
    ];
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_HTTPHEADER => $headers,
    ];
    if ($method === 'POST') {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = json_encode($payload);
    }
    curl_setopt_array($ch, $opts);
    $raw = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['status' => $status, 'body' => json_decode((string)$raw, true) ?? []];
}

/**
 * Compare codes ignoring case, spaces and punctuation, so a customer typing
 * ROCKFAMILYTOGO matches a Square discount named "Rock Family To-Go".
 */
function normalize_discount_code(string $code): string
{
    return preg_replace('/[^A-Z0-9]/', '', strtoupper($code)) ?? '';
}

function find_square_discount_id(string $code): ?string
{
    $code = normalize_discount_code($code);
    if ($code === '') return null;

    $cursor = '';
    do {
        $path = '/catalog/list?types=DISCOUNT';
        if ($cursor !== '') $path .= '&cursor=' . rawurlencode($cursor);

        $res = sq_request('GET', $path);
        if ($res['status'] !== 200) {
            throw new RuntimeException($res['body']['errors'][0]['detail'] ?? 'Could not verify discount code');
        }

        foreach (($res['body']['objects'] ?? []) as $obj) {
            if (($obj['type'] ?? '') !== 'DISCOUNT') continue;
            $name = normalize_discount_code((string)($obj['discount_data']['name'] ?? ''));
            if ($name !== '' && $name === $code) return (string)$obj['id'];
        }

        $cursor = (string)($res['body']['cursor'] ?? '');
    } while ($cursor !== '');

    return null;
}

$order = [
    'location_id' => ORD_LOCATION_ID,
    'line_items' => $sqLineItems,
    'pricing_options' => [
        'auto_apply_discounts' => true,
        'auto_apply_taxes' => true,
    ],
];

if ($discountCode !== '') {
    try {
        $discountId = find_square_discount_id($discountCode);
    } catch (Throwable $e) {
        http_response_code(502);
        echo json_encode(['error' => $e->getMessage()]);
        exit;
    }

    if (!$discountId) {
        http_response_code(400);
        echo json_encode(['error' => 'Discount code not found']);
        exit;
    }

    $order['discounts'] = [[
        'uid' => 'discount-' . substr(hash('sha256', $discountCode), 0, 16),
        'catalog_object_id' => $discountId,
        'scope' => 'ORDER',
    ]];
}

$res = sq_request('POST', '/orders/calculate', ['order' => $order]);
if ($res['status'] !== 200) {
    http_response_code(502);
    echo json_encode(['error' => $res['body']['errors'][0]['detail'] ?? 'Could not calculate order total']);
    exit;
}

$calcOrder = $res['body']['order'] ?? [];
$subtotal = 0;
foreach (($calcOrder['line_items'] ?? []) as $lineItem) {
    $subtotal += (int)($lineItem['gross_sales_money']['amount'] ?? 0);
}

echo json_encode([
    'success' => true,
    'subtotal' => $subtotal,
    'tax' => $calcOrder['total_tax_money']['amount'] ?? 0,
    'discount' => abs((int)($calcOrder['total_discount_money']['amount'] ?? 0)),
    'total' => $calcOrder['total_money']['amount'] ?? 0,
]);
